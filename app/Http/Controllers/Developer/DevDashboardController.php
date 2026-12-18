<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Tenant;
use App\Models\TransaksiBank;
use App\Models\User;
use Illuminate\Http\Request;

class DevDashboardController extends Controller
{
    public function index()
    {
        $awalBulan = now()->startOfMonth();
        $hariIni = today();

        // 1. Pendapatan SaaS (Langganan Lunas via Midtrans)
        $pendapatanBulanIni = Pembayaran::where('status', 'confirmed')
            ->whereRaw('COALESCE(tanggal_konfirmasi, created_at) >= ?', [$awalBulan])
            ->sum('jumlah');

        $totalPendapatanSaas = Pembayaran::where('status', 'confirmed')
            ->sum('jumlah');

        $pembayaranLunasBulanIni = Pembayaran::where('status', 'confirmed')
            ->whereRaw('COALESCE(tanggal_konfirmasi, created_at) >= ?', [$awalBulan])
            ->count();

        // 2. Laba Kotor & Volume Transaksi Agen Bulan Ini (hemat memori dengan chunk)
        $totalLabaAgen = 0;
        TransaksiBank::with('jenis_transaksi')
            ->where('waktu_transaksi', '>=', $awalBulan)
            ->whereHas('bank', fn($q) => $q->whereRaw("LOWER(nama_bank) != 'kas'"))
            ->chunk(500, function ($rows) use (&$totalLabaAgen) {
                foreach ($rows as $trx) {
                    $jenis = strtolower($trx->jenis_transaksi->nama_transaksi ?? '');
                    $nominal = $trx->nominal ?? 0;
                    $bayar = $trx->bayar ?? 0;

                    if ($jenis === 'tarik tunai') {
                        $totalLabaAgen += ($nominal - $bayar);
                    } elseif ($jenis === 'transfer') {
                        $totalLabaAgen += ($bayar - $nominal);
                    } elseif ($jenis === 'numpang transfer') {
                        $totalLabaAgen += $bayar;
                    }
                }
            });

        $volumeTransaksi = TransaksiBank::where('waktu_transaksi', '>=', $awalBulan)
            ->whereHas('jenis_transaksi', fn($q) => $q->whereIn('nama_transaksi', ['Transfer', 'Tarik Tunai', 'Numpang Transfer']))
            ->count();

        // 3. Hitung Status Agen Selaras dengan Standar endOfDay()
        $activeAgen = Tenant::where('status_langganan', 'active')
            ->where(function ($q) use ($hariIni) {
                $q->whereNull('tanggal_berakhir')
                    ->orWhereDate('tanggal_berakhir', '>=', $hariIni);
            })
            ->count();

        $expiredAgen = Tenant::where(function ($q) use ($hariIni) {
            $q->where('status_langganan', 'expired')
                ->orWhere(function ($sub) use ($hariIni) {
                    $sub->where('status_langganan', 'active')
                        ->whereNotNull('tanggal_berakhir')
                        ->whereDate('tanggal_berakhir', '<', $hariIni);
                });
        })->count();

        $trialAgen = Tenant::where('status_langganan', 'trial')->count();
        $pendingAgen = Tenant::where('status_langganan', 'pending')->count();

        // 4. Ringkasan Statistik
        $stats = [
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
            'total_pendapatan_saas' => $totalPendapatanSaas,
            'pembayaran_lunas_bulan_ini' => $pembayaranLunasBulanIni,
            'omzet_global' => $totalLabaAgen,
            'volume_transaksi' => $volumeTransaksi,
            'total_agen' => Tenant::count(),
            'active_agen' => $activeAgen,
            'trial_agen' => $trialAgen,
            'pending_agen' => $pendingAgen,
            'expired_agen' => $expiredAgen,
            'total_cabang' => Cabang::count(),
            'total_users' => User::count(),
            'total_transaksi' => TransaksiBank::count(),
            'total_pengeluaran' => Pengeluaran::sum('nominal'),
            'new_this_month' => Tenant::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];

        // 5. Agen Terbaru
        $agen_terbaru = Tenant::with('plan')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('developer.dashboard', compact('stats', 'agen_terbaru'));
    }
}