<?php

namespace App\Http\Controllers;

use App\Models\AkunPengeluaran;
use App\Models\Bank;
use App\Models\HargaCabang;
use App\Models\InjectVoucher;
use App\Models\JenisTransaksi;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\TransaksiBank;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InjectVoucherController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $hariIni = now()->toDateString();

        $serverBanks = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })
            ->whereRaw('LOWER(nama_bank) != ?', ['kas'])
            ->orderByRaw("CASE WHEN kategori = 'server_pulsa' THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_bank', 'asc')
            ->get();

        $saldoServerMap = $this->hitungSaldoHariIni($tenantId, $cabangId, $user->id, $hariIni);

        $voucherKosongans = ProdukKonter::with('voucher')
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->whereHas('voucher', fn($q) => $q->where('jenis_produk', 'voucher_kosongan'))
            ->get();

        $voucherJadis = Voucher::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })
            ->where('jenis_produk', 'voucher_jadi')
            ->orderBy('nama_produk', 'asc')
            ->get();

        $stokJadiMap = ProdukKonter::where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->whereIn('voucher_id', $voucherJadis->pluck('id'))
            ->pluck('stok', 'voucher_id')
            ->toArray();

        $hargaCustomMap = HargaCabang::forCabang($cabangId)
            ->aktif()
            ->pluck('harga_jual', 'voucher_id')
            ->toArray();

        foreach ($voucherJadis as $vj) {
            $vj->stok_cabang = $stokJadiMap[$vj->id] ?? 0;
            $vj->harga_jual_aktif = $hargaCustomMap[$vj->id] ?? $vj->harga_jual;
        }

        $riwayats = InjectVoucher::with(['bank', 'voucherJadi'])
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->whereDate('created_at', $hariIni)
            ->orderBy('id', 'desc')
            ->get();

        return view('frontend.inject_voucher.index', compact(
            'serverBanks',
            'saldoServerMap',
            'voucherKosongans',
            'voucherJadis',
            'riwayats'
        ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'modal_server_satuan' => (float) preg_replace('/\D/', '', $request->modal_server_satuan ?? '0'),
            'harga_jual_satuan' => (float) preg_replace('/\D/', '', $request->harga_jual_satuan ?? '0'),
            'bayar_pelanggan' => (float) preg_replace('/\D/', '', $request->bayar_pelanggan ?? '0'),
        ]);

        $request->validate([
            'metode_output' => 'required|in:simpan_stok,langsung_lunas,masuk_keranjang',
            'bank_id' => 'required|exists:banks,id',
            'voucher_kosongan_id' => 'required|exists:vouchers,id',
            'voucher_jadi_id' => 'required_without:nama_voucher_jadi_baru|nullable|exists:vouchers,id',
            'nama_voucher_jadi_baru' => 'required_without:voucher_jadi_id|nullable|string|max:255',
            'qty' => 'required|integer|min:1|max:500',
            'modal_server_satuan' => 'required|numeric|min:1',
            'harga_jual_satuan' => 'nullable|numeric|min:0',
            'bayar_pelanggan' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'voucher_kosongan_id.required' => 'Pilih voucher kosongan terlebih dahulu.',
            'voucher_jadi_id.required_without' => 'Pilih atau buat voucher jadi terlebih dahulu.',
            'nama_voucher_jadi_baru.required_without' => 'Isi nama voucher jadi baru.',
        ]);

        if ($request->filled('nama_voucher_jadi_baru') && (float) $request->harga_jual_satuan <= 0) {
            return back()->with('error', 'Harga jual wajib diisi untuk voucher jadi baru.')->withInput();
        }

        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $hariIni = now()->toDateString();
        $metode = $request->metode_output;
        $qty = (int) $request->qty;
        $modalServerSatuan = (float) $request->modal_server_satuan;
        $totalModalServer = $modalServerSatuan * $qty;

        $serverBank = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->findOrFail($request->bank_id);

        if (strtolower(trim($serverBank->nama_bank)) === 'kas') {
            return back()->with('error', 'Akun Kas tidak bisa dipakai sebagai server.')->withInput();
        }

        $jenisPenguranganSaldo = JenisTransaksi::where('nama_transaksi', 'Pengurangan Saldo')->first();

        if (!$jenisPenguranganSaldo) {
            return back()->with('error', 'Jenis transaksi "Pengurangan Saldo" belum ada.')->withInput();
        }

        $akunInject = AkunPengeluaran::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->whereRaw('LOWER(nama_akun) = ?', ['inject voucher'])->first();

        if (!$akunInject) {
            $akunInject = AkunPengeluaran::forceCreate([
                'tenant_id' => null,
                'nama_akun' => 'Inject Voucher',
                'datetime' => now(),
            ]);
        }

        DB::beginTransaction();

        try {
            // ✅ Lock baris bank server & cek saldo di dalam transaction (anti-race condition)
            Bank::where('id', $serverBank->id)->lockForUpdate()->first();

            $saldoMap = $this->hitungSaldoHariIni($tenantId, $cabangId, $user->id, $hariIni);
            $sisaSaldoServer = $saldoMap[$serverBank->id] ?? 0;

            if ($sisaSaldoServer < $totalModalServer) {
                throw new \Exception("Saldo {$serverBank->nama_bank} kurang (Sisa: Rp " . number_format($sisaSaldoServer, 0, ',', '.') . ").");
            }

            $kodeInject = 'INJ-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $voucherKosongan = Voucher::where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            })->where('jenis_produk', 'voucher_kosongan')->findOrFail($request->voucher_kosongan_id);

            $stokKosongan = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $cabangId)
                ->where('voucher_id', $voucherKosongan->id)
                ->lockForUpdate()
                ->first();

            if (!$stokKosongan || $stokKosongan->stok < $qty) {
                $sisa = $stokKosongan->stok ?? 0;
                throw new \Exception("Stok {$voucherKosongan->nama_produk} kurang (Sisa: {$sisa} pcs).");
            }

            $hppKosongan = (float) $voucherKosongan->hargaBeliUntukCabang($cabangId);
            $hppBaruSatuan = $hppKosongan + $modalServerSatuan;

            // Ambil atau buat otomatis Voucher Jadi jika input baru
            if ($request->filled('nama_voucher_jadi_baru')) {
                $namaBaru = trim($request->nama_voucher_jadi_baru);
                $voucherJadi = Voucher::where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                })
                    ->where('jenis_produk', 'voucher_jadi')
                    ->whereRaw('LOWER(nama_produk) = ?', [strtolower($namaBaru)])
                    ->first();

                if (!$voucherJadi) {
                    $voucherJadi = Voucher::create([
                        'nama_produk' => $namaBaru,
                        'harga_beli' => round($hppBaruSatuan, 2),
                        'harga_jual' => (float) $request->harga_jual_satuan,
                        'kategori_id' => $voucherKosongan->kategori_id,
                        'jenis_produk' => 'voucher_jadi',
                        'keterangan' => '-',
                        'tenant_id' => $tenantId,
                    ]);
                }
            } else {
                $voucherJadi = Voucher::where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                })->where('jenis_produk', 'voucher_jadi')->findOrFail($request->voucher_jadi_id);
            }

            $stokJadi = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $cabangId)
                ->where('voucher_id', $voucherJadi->id)
                ->lockForUpdate()
                ->first();

            $stokJadiLama = $stokJadi ? (int) $stokJadi->stok : 0;
            $hppJadiLama = (float) $voucherJadi->hargaBeliUntukCabang($cabangId);

            $hppRataRata = ($stokJadiLama > 0 && $hppJadiLama > 0)
                ? (($stokJadiLama * $hppJadiLama) + ($qty * $hppBaruSatuan)) / ($stokJadiLama + $qty)
                : $hppBaruSatuan;

            if ($voucherJadi->tenant_id === $tenantId) {
                $voucherJadi->update(['harga_beli' => round($hppRataRata, 2)]);
            }

            $stokKosongan->decrement('stok', $qty);
            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $cabangId,
                'voucher_id' => $voucherKosongan->id,
                'jenis' => 'keluar',
                'qty' => $qty,
                'keterangan' => "Bahan Inject ({$kodeInject}) -> {$voucherJadi->nama_produk}",
                'user_id' => $user->id,
            ]);

            if ($stokJadi) {
                $stokJadi->increment('stok', $qty);
            } else {
                $stokJadi = ProdukKonter::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $cabangId,
                    'voucher_id' => $voucherJadi->id,
                    'stok' => $qty,
                    'keterangan' => 'Stok hasil inject voucher',
                ]);
            }

            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $cabangId,
                'voucher_id' => $voucherJadi->id,
                'jenis' => 'masuk',
                'qty' => $qty,
                'keterangan' => "Hasil Inject ({$kodeInject}) dari {$voucherKosongan->nama_produk}",
                'user_id' => $user->id,
            ]);

            TransaksiBank::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $cabangId,
                'user_id' => $user->id,
                'bank_id' => $serverBank->id,
                'jenis_transaksi_id' => $jenisPenguranganSaldo->id,
                'akun_pengeluaran_id' => $akunInject->id,
                'nominal' => $totalModalServer,
                'bayar' => $totalModalServer,
                'debit' => 0,
                'kredit' => $totalModalServer,
                'saldo_awal' => $sisaSaldoServer,
                'saldo_akhir' => $sisaSaldoServer - $totalModalServer,
                'is_saldo_awal' => 0,
                'waktu_transaksi' => now(),
                'keterangan' => "Inject {$voucherJadi->nama_produk} ({$qty} pcs) [{$kodeInject}]",
            ]);

            $hargaJualAktif = (float) ($request->harga_jual_satuan > 0
                ? $request->harga_jual_satuan
                : $voucherJadi->hargaJualUntukCabang($cabangId));

            $penjualanId = null;
            $kodeStruk = null;

            if ($metode === 'langsung_lunas') {
                $totalJual = $hargaJualAktif * $qty;
                $bayarPelanggan = (float) ($request->bayar_pelanggan >= $totalJual ? $request->bayar_pelanggan : $totalJual);
                $kodeStruk = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(6));

                $penjualan = Penjualan::create([
                    'kode_transaksi' => $kodeStruk,
                    'user_id' => $user->id,
                    'tenant_id' => $tenantId,
                    'cabang_id' => $cabangId,
                    'total_harga' => $totalJual,
                    'diskon' => 0,
                    'total_setelah_diskon' => $totalJual,
                    'bayar' => $bayarPelanggan,
                    'kembalian' => $bayarPelanggan - $totalJual,
                    'status' => 'lunas',
                ]);

                PenjualanDetail::create([
                    'penjualan_id' => $penjualan->id,
                    'tenant_id' => $tenantId,
                    'cabang_id' => $cabangId,
                    'voucher_id' => $voucherJadi->id,
                    'qty' => $qty,
                    'harga_satuan' => $hargaJualAktif,
                    'subtotal' => $totalJual,
                    'diskon' => 0,
                    'total_setelah_diskon' => $totalJual,
                ]);

                $stokJadi->decrement('stok', $qty);
                StokHistory::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $cabangId,
                    'voucher_id' => $voucherJadi->id,
                    'jenis' => 'keluar',
                    'qty' => $qty,
                    'keterangan' => 'Penjualan Langsung Inject #' . $kodeStruk,
                    'user_id' => $user->id,
                ]);

                $penjualanId = $penjualan->id;
            }

            InjectVoucher::create([
                'kode_inject' => $kodeInject,
                'tenant_id' => $tenantId,
                'cabang_id' => $cabangId,
                'user_id' => $user->id,
                'bank_id' => $serverBank->id,
                'voucher_kosongan_id' => $voucherKosongan->id,
                'voucher_jadi_id' => $voucherJadi->id,
                'metode_output' => $metode,
                'qty' => $qty,
                'hpp_kosongan' => $hppKosongan,
                'modal_server_satuan' => $modalServerSatuan,
                'total_modal_server' => $totalModalServer,
                'hpp_jadi_satuan' => round($hppBaruSatuan, 2),
                'harga_jual_satuan' => $hargaJualAktif,
                'penjualan_id' => $penjualanId,
                'keterangan' => $request->keterangan,
            ]);

            DB::commit();

            if ($metode === 'masuk_keranjang') {
                return redirect()->route('pos.index')
                    ->with('auto_add_cart', [
                        'voucher_id' => $voucherJadi->id,
                        'qty' => $qty,
                        'nama' => $voucherJadi->nama_produk,
                    ]);
            }

            if ($metode === 'langsung_lunas' && $kodeStruk) {
                return back()
                    ->with('success', "Inject & penjualan {$voucherJadi->nama_produk} ({$qty} pcs) lunas.")
                    ->with('struk_kode', $kodeStruk);
            }

            return back()->with('success', "Inject {$voucherJadi->nama_produk} ({$qty} pcs) masuk ke stok.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    private function hitungSaldoHariIni($tenantId, $cabangId, $userId, $tanggal)
    {
        $transaksis = TransaksiBank::with(['jenis_transaksi', 'bank'])
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [$tanggal . ' 00:00:00', $tanggal . ' 23:59:59'])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $kasBankId = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->whereRaw('LOWER(nama_bank) = ?', ['kas'])->value('id');

        $saldoByBankId = [];

        foreach ($transaksis as $trx) {
            $bankId = $trx->bank_id;
            $bankName = strtolower(trim($trx->bank->nama_bank ?? 'unknown'));
            $jenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));
            $nominal = (float) ($trx->nominal ?? 0);
            $bayar = (float) ($trx->bayar ?? 0);

            if ($bankName === 'kas' && in_array($jenis, ['transfer', 'numpang transfer', 'tarik tunai'])) {
                continue;
            }

            if (!isset($saldoByBankId[$bankId])) {
                $saldoByBankId[$bankId] = 0;
            }

            if ($trx->is_saldo_awal) {
                $saldoByBankId[$bankId] = $nominal;
                continue;
            }

            if ($bankName === 'kas') {
                if ($jenis === 'penambahan kas') {
                    $saldoByBankId[$bankId] += $nominal;
                } elseif ($jenis === 'pengurangan kas') {
                    $saldoByBankId[$bankId] -= $nominal;
                }
            } else {
                if ($jenis === 'tarik tunai') {
                    $saldoByBankId[$bankId] += $nominal;
                    if ($kasBankId) {
                        $saldoByBankId[$kasBankId] = ($saldoByBankId[$kasBankId] ?? 0) - $bayar;
                    }
                } elseif (in_array($jenis, ['transfer', 'numpang transfer'])) {
                    if ($jenis !== 'numpang transfer') {
                        $saldoByBankId[$bankId] -= $nominal;
                    }
                    if ($kasBankId) {
                        $saldoByBankId[$kasBankId] = ($saldoByBankId[$kasBankId] ?? 0) + $bayar;
                    }
                } elseif ($jenis === 'penambahan saldo') {
                    $saldoByBankId[$bankId] += $nominal;
                } elseif ($jenis === 'pengurangan saldo') {
                    $saldoByBankId[$bankId] -= $nominal;
                }
            }
        }

        return $saldoByBankId;
    }
}