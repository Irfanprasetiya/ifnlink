<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bank;
use App\Models\Cabang;
use App\Models\JenisTransaksi;
use App\Models\Tenant;
use App\Models\TransaksiBank;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TransaksiBankController extends Controller
{
    private const ALLOWED_JENIS = ['Tarik Tunai', 'Transfer', 'Numpang Transfer'];

    /**
     * Ambil bank yang valid milik tenant aktif (atau bank global) dan bukan Kas.
     */
    private function findAuthorizedBank($bankId, $tenantId): Bank
    {
        $bank = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->findOrFail($bankId);

        if (strtolower(trim($bank->nama_bank)) === 'kas') {
            abort(404);
        }

        return $bank;
    }

    /**
     * Cache daftar jenis transaksi yang diizinkan di form (jarang berubah).
     */
    private function getAllowedJenisTransaksis()
    {
        return Cache::remember('jenis_transaksi_bank_allowed', 3600, function () {
            return JenisTransaksi::whereIn('nama_transaksi', self::ALLOWED_JENIS)->get();
        });
    }

    /**
     * Hitung saldo bank pada tanggal berjalan dengan rumus yang sama persis seperti index().
     */
    private function getSaldoHariIniBank($tenantId, $cabangId, $userId, Bank $bank, $tanggal = null): float
    {
        $tanggal = $tanggal ?? now()->toDateString();

        $transaksis = TransaksiBank::with(['jenis_transaksi', 'bank'])
            ->where('bank_id', $bank->id)
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [
                $tanggal . ' 00:00:00',
                $tanggal . ' 23:59:59',
            ])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $saldoPerBank = $this->hitungSaldoPerBank($transaksis);
        $bankName = strtolower(trim($bank->nama_bank));

        return (float) ($saldoPerBank[$bankName] ?? 0);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $userId = $user->id;
        $tanggal = $request->tanggal ?? now()->toDateString();

        if (
            ($request->filled('cabang_id') && (int) $request->cabang_id !== (int) $cabangId) ||
            ($request->filled('user_id') && (int) $request->user_id !== (int) $userId)
        ) {
            return redirect()->route('transaksi-bank', ['tanggal' => $tanggal])
                ->with('error', 'Akses ditolak: Anda hanya dapat melihat transaksi milik cabang dan akun Anda sendiri.');
        }

        $banks = Cache::remember("banks_tenant_{$tenantId}", 300, function () use ($tenantId) {
            return Bank::where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            })
                ->orderByRaw("CASE WHEN nama_bank = 'Kas' THEN 1 ELSE 0 END, nama_bank ASC")
                ->get();
        });

        $transaksis = TransaksiBank::with(['jenis_transaksi', 'bank'])
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [
                $tanggal . ' 00:00:00',
                $tanggal . ' 23:59:59',
            ])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $saldoPerBank = $this->hitungSaldoPerBank($transaksis);

        $data = $banks->map(function ($bank) use ($saldoPerBank) {
            $bankName = strtolower($bank->nama_bank);
            return [
                'id' => $bank->id,
                'nama' => $bank->nama_bank,
                'saldo' => $saldoPerBank[$bankName] ?? 0,
            ];
        });

        // Hitung sekali di controller agar Blade tidak query ulang
        $tenant = $user->tenant;
        $isFreePlan = $tenant && $tenant->plan && $tenant->plan->harga == 0;
        $todayCount = $isFreePlan
            ? intdiv(
                TransaksiBank::where('tenant_id', $tenantId)
                    ->whereBetween('waktu_transaksi', [now()->startOfDay(), now()->endOfDay()])
                    ->count(),
                2
            )
            : 0;

        $cabangs = Cabang::where('tenant_id', $tenantId)
            ->where('id', $cabangId)
            ->get();

        $users = User::where('tenant_id', $tenantId)
            ->where('id', $userId)
            ->get();

        return view('frontend.transaksi_bank.index', compact('data', 'tanggal', 'cabangs', 'users', 'userId', 'todayCount'));
    }

    private function hitungSaldoPerBank($transaksis, $saldoAwal = [])
    {
        $saldoPerBank = $saldoAwal;

        foreach ($transaksis as $trx) {
            $bankName = strtolower(trim($trx->bank->nama_bank ?? 'unknown'));
            $jenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));
            $nominal = (float) ($trx->nominal ?? 0);
            $bayar = (float) ($trx->bayar ?? 0);

            if ($bankName === 'kas' && in_array($jenis, ['transfer', 'numpang transfer', 'tarik tunai'])) {
                continue;
            }

            if (!isset($saldoPerBank[$bankName])) {
                $saldoPerBank[$bankName] = 0;
            }

            if ($trx->is_saldo_awal) {
                $saldoPerBank[$bankName] = $nominal;
                continue;
            }

            if ($bankName === 'kas') {
                if ($jenis === 'penambahan kas') {
                    $saldoPerBank[$bankName] += $nominal;
                } elseif ($jenis === 'pengurangan kas') {
                    $saldoPerBank[$bankName] -= $nominal;
                }
            } else {
                if ($jenis === 'tarik tunai') {
                    $saldoPerBank[$bankName] += $nominal;
                    $saldoPerBank['kas'] = ($saldoPerBank['kas'] ?? 0) - $bayar;
                } elseif (in_array($jenis, ['transfer', 'numpang transfer'])) {
                    if ($jenis !== 'numpang transfer') {
                        $saldoPerBank[$bankName] -= $nominal;
                    }
                    $saldoPerBank['kas'] = ($saldoPerBank['kas'] ?? 0) + $bayar;
                } elseif ($jenis === 'penambahan saldo') {
                    $saldoPerBank[$bankName] += $nominal;
                } elseif ($jenis === 'pengurangan saldo') {
                    $saldoPerBank[$bankName] -= $nominal;
                }
            }
        }

        return $saldoPerBank;
    }

    public function create($bank_id)
    {
        $user = Auth::user();
        $bank = $this->findAuthorizedBank($bank_id, $user->tenant_id);

        $saldoBank = $this->getSaldoHariIniBank($user->tenant_id, $user->cabang_id, $user->id, $bank);
        if ($saldoBank <= 0) {
            return redirect()->route('transaksi-bank')
                ->with('error', 'Saldo ' . $bank->nama_bank . ' belum tersedia atau kosong. Silakan input saldo awal terlebih dahulu.');
        }

        $jenisTransaksis = $this->getAllowedJenisTransaksis();

        return view('frontend.transaksi_bank.form', compact('bank', 'jenisTransaksis'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $userId = $user->id;

        $request->merge([
            'nominal' => $request->filled('nominal') ? preg_replace('/\D/', '', (string) $request->nominal) : null,
            'bayar' => $request->filled('bayar') ? preg_replace('/\D/', '', (string) $request->bayar) : null,
        ]);

        $request->validate([
            'bank_id' => 'required|integer',
            'jenis_transaksi_id' => 'required|integer|exists:jenis_transaksis,id',
            'bayar' => 'required|numeric|min:1',
            'nominal' => 'nullable|numeric|min:1',
            'no_tujuan' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $bank = $this->findAuthorizedBank($request->bank_id, $tenantId);

        $jenis = $this->getAllowedJenisTransaksis()->firstWhere('id', (int) $request->jenis_transaksi_id);
        if (!$jenis) {
            abort(404);
        }

        $isNumpangTransfer = $jenis->nama_transaksi === 'Numpang Transfer';

        if (!$isNumpangTransfer && (empty($request->nominal) || $request->nominal < 1)) {
            return back()->with('error', 'Nominal transaksi wajib diisi.')->withInput();
        }

        $nominal = $isNumpangTransfer ? 0 : (float) ($request->nominal ?? 0);
        $bayar = (float) $request->bayar;
        $bankId = $bank->id;

        $kasBank = Bank::whereRaw('LOWER(TRIM(nama_bank)) = ?', ['kas'])
            ->where(function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
            })
            ->first();

        if (!$kasBank) {
            return back()->with('error', 'Rekening Kas tidak ditemukan untuk toko ini.')->withInput();
        }

        $kasId = $kasBank->id;

        if (!$isNumpangTransfer) {
            if ($jenis->nama_transaksi === 'Tarik Tunai' && $nominal < $bayar) {
                return back()->with('error', 'Tarik Tunai, Nominal harus lebih besar dari Bayar')->withInput();
            }
            if ($jenis->nama_transaksi === 'Transfer' && $nominal > $bayar) {
                return back()->with('error', 'Transfer, Nominal harus lebih kecil dari Bayar')->withInput();
            }
        }

        $waktu = now();
        $bankDebit = $bankKredit = $kasDebit = $kasKredit = 0;

        if ($jenis->nama_transaksi == 'Transfer') {
            $bankKredit = $nominal;
            $kasDebit = $bayar;
        } elseif ($jenis->nama_transaksi == 'Tarik Tunai') {
            $bankDebit = $nominal;
            $kasKredit = $bayar;
        } elseif ($jenis->nama_transaksi == 'Numpang Transfer') {
            $kasDebit = $bayar;
        }

        $hasil = DB::transaction(function () use ($bank, $bankId, $kasId, $userId, $jenis, $nominal, $bayar, $bankDebit, $bankKredit, $kasDebit, $kasKredit, $request, $waktu, $cabangId, $tenantId) {
            $tenant = Tenant::with('plan')->lockForUpdate()->find($tenantId);

            if ($tenant && $tenant->plan && $tenant->plan->harga == 0) {
                $todayCount = TransaksiBank::where('tenant_id', $tenantId)
                    ->whereBetween('waktu_transaksi', [
                        now()->toDateString() . ' 00:00:00',
                        now()->toDateString() . ' 23:59:59',
                    ])
                    ->count();

                if ($todayCount >= 20) {
                    return ['status' => 'limit'];
                }
            }

            Bank::where('id', $bankId)->lockForUpdate()->first();

            $saldoBank = $this->getSaldoHariIniBank($tenantId, $cabangId, $userId, $bank);
            if ($saldoBank <= 0) {
                return ['status' => 'saldo_kosong'];
            }

            if ($jenis->nama_transaksi === 'Transfer' && $nominal > $saldoBank) {
                return ['status' => 'saldo_kurang', 'saldo' => $saldoBank];
            }

            TransaksiBank::create([
                'bank_id' => $bankId,
                'user_id' => $userId,
                'jenis_transaksi_id' => $jenis->id,
                'nominal' => $nominal,
                'bayar' => $bayar,
                'debit' => $bankDebit,
                'kredit' => $bankKredit,
                'saldo_awal' => 0,
                'saldo_akhir' => 0,
                'keterangan' => $request->keterangan,
                'no_tujuan' => $request->no_tujuan,
                'waktu_transaksi' => $waktu,
                'cabang_id' => $cabangId,
                'tenant_id' => $tenantId,
                'is_saldo_awal' => 0,
            ]);

            TransaksiBank::create([
                'bank_id' => $kasId,
                'user_id' => $userId,
                'jenis_transaksi_id' => $jenis->id,
                'nominal' => $nominal,
                'bayar' => $bayar,
                'debit' => $kasDebit,
                'kredit' => $kasKredit,
                'saldo_awal' => 0,
                'saldo_akhir' => 0,
                'keterangan' => $request->keterangan,
                'waktu_transaksi' => $waktu,
                'cabang_id' => $cabangId,
                'tenant_id' => $tenantId,
                'is_saldo_awal' => 0,
            ]);

            return ['status' => 'ok'];
        });

        if ($hasil['status'] === 'limit') {
            return back()->with('error', '⚠️ Paket Gratis hanya 20 transaksi/hari. Upgrade ke PRO!')->withInput();
        }

        if ($hasil['status'] === 'saldo_kosong') {
            return redirect()->route('transaksi-bank')
                ->with('error', 'Saldo ' . $bank->nama_bank . ' belum tersedia atau kosong. Silakan input saldo awal terlebih dahulu.');
        }

        if ($hasil['status'] === 'saldo_kurang') {
            return back()
                ->with('error', 'Saldo ' . $bank->nama_bank . ' tidak mencukupi (Sisa: Rp ' . number_format($hasil['saldo'], 0, ',', '.') . ').')
                ->withInput();
        }

        ActivityLog::log('create', 'transaksi', 'Transaksi baru - Rp ' . number_format($bayar));

        return redirect()->route('transaksi-bank')->with('success', 'Transaksi berhasil disimpan');
    }

    public function detail($bank_id, Request $request)
    {
        $tanggal = $request->tanggal ?? now()->toDateString();
        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $cabangId = $user->cabang_id;
        $userId = $user->id;

        $bank = $this->findAuthorizedBank($bank_id, $tenantId);
        $bankName = strtolower(trim($bank->nama_bank));

        // 1x query saja untuk transaksi hari ini (tidak dobel dengan getSaldoHariIniBank)
        $transaksis = TransaksiBank::with('jenis_transaksi')
            ->where('bank_id', $bank->id)
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->where('user_id', $userId)
            ->whereBetween('waktu_transaksi', [
                $tanggal . ' 00:00:00',
                $tanggal . ' 23:59:59',
            ])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Hitung saldo hari ini sekaligus running saldo per baris dalam satu loop
        $saldoHariIni = 0.0;
        foreach ($transaksis as $trx) {
            $jenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));
            $nominal = (float) ($trx->nominal ?? 0);
            $bayar = (float) ($trx->bayar ?? 0);

            if ($trx->is_saldo_awal) {
                $saldoHariIni = $nominal;
            } elseif ($jenis === 'tarik tunai' || $jenis === 'penambahan saldo') {
                $saldoHariIni += $nominal;
            } elseif ($jenis === 'transfer' || $jenis === 'pengurangan saldo') {
                $saldoHariIni -= $nominal;
            }

            $trx->saldo_akhir_hitung = $saldoHariIni;
            $trx->saldo_kas_hitung = $saldoHariIni;
        }

        if ($saldoHariIni <= 0) {
            return redirect()->route('transaksi-bank')
                ->with('error', 'Saldo ' . $bank->nama_bank . ' belum tersedia atau kosong. Silakan input saldo awal terlebih dahulu.');
        }

        $saldo = $saldoHariIni;
        $jenisTransaksis = $this->getAllowedJenisTransaksis();

        return view('frontend.transaksi_bank.detail', compact(
            'bank',
            'transaksis',
            'saldo',
            'jenisTransaksis',
            'tanggal'
        ));
    }
}