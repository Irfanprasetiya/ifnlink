<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Penjualan;
use App\Models\TransaksiBank;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tanggal = $request->tanggal ?? Carbon::today('Asia/Jakarta')->toDateString();
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $yesterday = Carbon::yesterday('Asia/Jakarta')->toDateString();

        $startTanggal = $tanggal . ' 00:00:00';
        $endTanggal = $tanggal . ' 23:59:59';
        $startToday = $today . ' 00:00:00';
        $endToday = $today . ' 23:59:59';
        $startYesterday = $yesterday . ' 00:00:00';
        $endYesterday = $yesterday . ' 23:59:59';

        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $userId = $user->id;

        // Stok masuk
        $stokMasuk = BarangMasuk::whereHas('produk_konter', fn($q) => $q->where('cabang_id', $cabangId))
            ->whereBetween('created_at', [$startTanggal, $endTanggal])
            ->sum('qty');

        // Stok keluar & Omset (1 query)
        $penjualanStats = Penjualan::where('user_id', $userId)
            ->whereBetween('created_at', [$startTanggal, $endTanggal])
            ->selectRaw('COALESCE(SUM(qty), 0) as total_qty, COALESCE(SUM(total_harga), 0) as total_omset')
            ->first();

        $stokKeluar = (int) ($penjualanStats->total_qty ?? 0);
        $omset = (float) ($penjualanStats->total_omset ?? 0);

        // Keuntungan
        $keuntungan = DB::table('penjualans')
            ->join('produk_konter', 'penjualans.produk_konter_id', '=', 'produk_konter.id')
            ->join('vouchers', 'produk_konter.voucher_id', '=', 'vouchers.id')
            ->where('penjualans.user_id', $userId)
            ->whereBetween('penjualans.created_at', [$startTanggal, $endTanggal])
            ->select(DB::raw('SUM(penjualans.total_harga - (penjualans.qty * vouchers.harga_beli)) AS total_keuntungan'))
            ->value('total_keuntungan');

        // Query transaksi disamakan dengan halaman transaksi-bank
        $transaksis = TransaksiBank::with([
            'jenis_transaksi:id,nama_transaksi',
            'bank:id,nama_bank',
        ])
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [$startTanggal, $endTanggal])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Hitung saldo per bank (gunakan $this->hitungSaldoPerBank($transaksis) jika method tersebut ada di controller ini)
        $saldoPerBank = [];
        foreach ($transaksis as $trx) {
            $bankName = strtolower($trx->bank->nama_bank ?? 'unknown');
            $jenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
            $nominal = $trx->nominal ?? 0;
            $bayar = $trx->bayar ?? 0;

            if (!isset($saldoPerBank[$bankName])) {
                $saldoPerBank[$bankName] = $trx->is_saldo_awal ? $nominal : 0;
            }

            if (!$trx->is_saldo_awal) {
                if ($bankName === 'kas') {
                    if ($jenis === 'tarik tunai') {
                        $saldoPerBank[$bankName] -= $bayar;
                    } elseif (in_array($jenis, ['transfer', 'numpang transfer'])) {
                        $saldoPerBank[$bankName] += $bayar;
                    } elseif ($trx->jenis_transaksi->nama_transaksi === 'Penambahan Kas') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif ($trx->jenis_transaksi->nama_transaksi === 'Pengurangan Kas') {
                        $saldoPerBank[$bankName] -= $nominal;
                    }
                } else {
                    if ($jenis === 'tarik tunai') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif (in_array($jenis, ['transfer', 'numpang transfer'])) {
                        $saldoPerBank[$bankName] -= $nominal;
                    } elseif ($trx->jenis_transaksi->nama_transaksi === 'Penambahan Saldo') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif ($trx->jenis_transaksi->nama_transaksi === 'Pengurangan Saldo') {
                        $saldoPerBank[$bankName] -= $nominal;
                    }
                }
            }

            $trx->saldo_akhir = $saldoPerBank[$bankName];
        }

        // Samakan Saldo Kas Utama dengan saldo akun 'kas' di halaman transaksi-bank
        $saldoAkhirKas = (float) ($saldoPerBank['kas'] ?? 0);

        // Data pendukung (ringkasan)
        $saldoAwalKas = $transaksis->where('keterangan', 'Kas Awal')->sum('nominal');

        $tambahanKas = $transaksis
            ->where('jenis_transaksi.nama_transaksi', 'Penambahan Kas')
            ->where('keterangan', '!=', 'Kas Awal')
            ->sum('nominal');

        $penguranganKas = $transaksis
            ->where('jenis_transaksi.nama_transaksi', 'Pengurangan Kas')
            ->sum('nominal');

        $totalTransfer = $transaksis
            ->filter(function ($trx) {
                $bankName = strtolower($trx->bank->nama_bank ?? '');
                $jenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
                return $bankName !== 'kas' && in_array($jenis, ['transfer', 'numpang transfer']);
            })
            ->sum('bayar');

        $totalTarikTunai = $transaksis
            ->filter(function ($trx) {
                $bankName = strtolower($trx->bank->nama_bank ?? '');
                $jenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
                return $bankName !== 'kas' && $jenis === 'tarik tunai';
            })
            ->sum('bayar');

        // Data Ringkasan Hari Ini
        $todayTransaksis = ($tanggal === $today)
            ? $transaksis
            : TransaksiBank::with([
                'jenis_transaksi:id,nama_transaksi',
                'bank:id,nama_bank',
            ])
                ->where('tenant_id', $tenantId)
                ->where('cabang_id', $cabangId)
                ->where('user_id', $userId)
                ->whereBetween('waktu_transaksi', [$startToday, $endToday])
                ->orderBy('waktu_transaksi', 'asc')
                ->orderBy('id', 'asc')
                ->get();

        $todayTrx = $todayTransaksis->filter(function ($trx) {
            $bankName = strtolower($trx->bank->nama_bank ?? '');
            if ($bankName !== 'kas') {
                return true;
            }
            $jenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
            return !in_array($jenis, ['transfer', 'tarik tunai', 'numpang transfer']);
        })->count();

        $yesterdayTrx = TransaksiBank::where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [$startYesterday, $endYesterday])
            ->whereNotIn('jenis_transaksi_id', [2, 3, 4, 5, 6])
            ->count();

        $posSummary = Penjualan::where('user_id', $userId)
            ->whereBetween('created_at', [$startToday, $endToday])
            ->selectRaw('COUNT(*) as total_count, COALESCE(SUM(total_setelah_diskon), 0) as total_omzet')
            ->first();

        $todayPos = (int) ($posSummary->total_count ?? 0);
        $todayPosTotal = (float) ($posSummary->total_omzet ?? 0);

        return view('main', compact(
            'stokMasuk',
            'stokKeluar',
            'omset',
            'keuntungan',
            'transaksis',
            'saldoAwalKas',
            'tambahanKas',
            'penguranganKas',
            'totalTransfer',
            'totalTarikTunai',
            'saldoAkhirKas',
            'saldoPerBank',
            'todayTrx',
            'yesterdayTrx',
            'todayPos',
            'todayPosTotal'
        ));
    }
}