<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Cabang;
use App\Models\JenisTransaksi;
use App\Models\TransaksiBank;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaldoAwalController extends Controller
{
    public function index(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;
        $today = now()->toDateString();

        $cabangs = Cabang::with([
            'akuns' => function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId)->orderBy('name', 'asc');
            }
        ])
            ->where(function ($query) use ($tenantId) {
                $query->where('tenant_id', $tenantId)
                    ->orWhereNull('tenant_id');
            })
            ->orderByRaw("CASE WHEN tenant_id IS NULL THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_cabang', 'asc')
            ->get();

        $banks = Bank::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN nama_bank = 'Kas' THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_bank', 'asc')
            ->get();

        // Ambil semua status saldo awal hari ini dalam 1 query
        $savedPairs = TransaksiBank::where('tenant_id', $tenantId)
            ->where('is_saldo_awal', 1)
            ->whereDate('waktu_transaksi', $today)
            ->get(['cabang_id', 'user_id'])
            ->mapWithKeys(fn($row) => [$row->cabang_id . ':' . $row->user_id => true])
            ->all();

        foreach ($cabangs as $cabang) {
            foreach ($cabang->akuns as $akun) {
                $key = $cabang->id . ':' . $akun->id;
                $akun->status_saldo_awal = isset($savedPairs[$key]) ? 'tersimpan' : 'belum_diisi';
            }
        }

        return view('transaksi_bank.saldo_awal', compact('cabangs', 'banks'));
    }

    public function getUsersByCabang($cabangId)
    {
        $tenantId = Auth::user()->tenant_id;

        $users = User::where('tenant_id', $tenantId)
            ->where('cabang_id', $cabangId)
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        return response()->json($users);
    }

    public function cekSaldoAwal($cabang_id, $user_id)
    {
        $tenantId = Auth::user()->tenant_id;
        $hariIni = now()->toDateString();

        $validCabang = Cabang::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->where('id', $cabang_id)->exists();

        if (!$validCabang) {
            return response()->json(['message' => 'Cabang tidak valid.'], 403);
        }

        $targetUser = User::where('tenant_id', $tenantId)->findOrFail($user_id);

        if ((string) $targetUser->cabang_id !== (string) $cabang_id) {
            return response()->json(['message' => 'Akun tidak terdaftar pada cabang yang dipilih.'], 403);
        }

        $savedToday = TransaksiBank::where('tenant_id', $tenantId)
            ->where('cabang_id', $cabang_id)
            ->where('user_id', $targetUser->id)
            ->where('is_saldo_awal', 1)
            ->whereDate('waktu_transaksi', $hariIni)
            ->orderBy('id', 'asc')
            ->get(['bank_id', 'nominal'])
            ->groupBy('bank_id')
            ->map(fn($items) => (int) $items->last()->nominal)
            ->toArray();

        $lastTrxBeforeToday = TransaksiBank::where('tenant_id', $tenantId)
            ->where('cabang_id', $cabang_id)
            ->where('user_id', $targetUser->id)
            ->where('waktu_transaksi', '<', $hariIni . ' 00:00:00')
            ->orderBy('waktu_transaksi', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if (!$lastTrxBeforeToday) {
            return response()->json([
                'is_first_time' => true,
                'last_date' => null,
                'saved_today' => $savedToday,
                'autofill' => [],
            ]);
        }

        $lastDate = Carbon::parse($lastTrxBeforeToday->waktu_transaksi)->toDateString();
        $lastDateFormatted = Carbon::parse($lastDate)->locale('id')->translatedFormat('d F Y');

        $lastDayTransaksis = TransaksiBank::with(['jenis_transaksi', 'bank'])
            ->where('tenant_id', $tenantId)
            ->where('cabang_id', $cabang_id)
            ->where('user_id', $targetUser->id)
            ->whereBetween('waktu_transaksi', [
                $lastDate . ' 00:00:00',
                $lastDate . ' 23:59:59',
            ])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $kasBankId = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->whereRaw('LOWER(nama_bank) = ?', ['kas'])->value('id');

        $saldoByBankId = $this->hitungSaldoAkhirByBankId($lastDayTransaksis, $kasBankId);

        $autofill = [];
        foreach ($saldoByBankId as $bId => $nilai) {
            if (array_key_exists($bId, $savedToday)) {
                continue;
            }
            $nilaiBulat = max(0, (int) round($nilai));
            if ($nilaiBulat > 0) {
                $autofill[$bId] = $nilaiBulat;
            }
        }

        return response()->json([
            'is_first_time' => false,
            'last_date' => $lastDateFormatted,
            'saved_today' => $savedToday,
            'autofill' => $autofill,
        ]);
    }

    private function hitungSaldoAkhirByBankId($transaksis, $kasBankId = null)
    {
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

    public function store(Request $request)
    {
        $request->validate([
            'cabang_user' => 'required|string',
            'saldo' => 'nullable|array',
        ]);

        if (!str_contains($request->cabang_user, '|')) {
            return back()->with('error', 'Format cabang dan akun tidak valid.');
        }

        [$cabangId, $userId] = explode('|', $request->cabang_user, 2);
        $tenantId = Auth::user()->tenant_id;
        $hariIni = now()->toDateString();
        $waktuSimpan = now();

        $validCabang = Cabang::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->where('id', $cabangId)->exists();

        if (!$validCabang) {
            abort(403, 'Cabang tidak valid.');
        }

        $jenisSaldoAwal = JenisTransaksi::where('nama_transaksi', 'Saldo Awal')->first();

        if (!$jenisSaldoAwal) {
            return back()->with('error', 'Jenis transaksi "Saldo Awal" belum ada di master data. Silakan tambahkan terlebih dahulu.');
        }

        $allowedBankIds = Bank::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->pluck('id')->map(fn($id) => (int) $id)->all();

        $tersimpan = 0;

        DB::transaction(function () use ($request, $allowedBankIds, $tenantId, $cabangId, $userId, $hariIni, $waktuSimpan, $jenisSaldoAwal, &$tersimpan) {
            $targetUser = User::where('tenant_id', $tenantId)
                ->lockForUpdate()
                ->findOrFail($userId);

            if ((string) $targetUser->cabang_id !== (string) $cabangId) {
                abort(403, 'Akun tidak terdaftar pada cabang yang dipilih.');
            }

            $bankSudahAda = TransaksiBank::where('tenant_id', $tenantId)
                ->where('cabang_id', $cabangId)
                ->where('user_id', $targetUser->id)
                ->where('is_saldo_awal', 1)
                ->whereDate('waktu_transaksi', $hariIni)
                ->pluck('bank_id')
                ->map(fn($id) => (int) $id)
                ->all();

            foreach ($request->saldo ?? [] as $bankId => $nominal) {
                $bId = (int) $bankId;
                if (!in_array($bId, $allowedBankIds, true) || in_array($bId, $bankSudahAda, true)) {
                    continue;
                }

                $nominalBersih = (int) preg_replace('/\D/', '', (string) ($nominal ?? ''));
                if ($nominalBersih <= 0) {
                    continue;
                }

                TransaksiBank::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $cabangId,
                    'user_id' => $targetUser->id,
                    'bank_id' => $bId,
                    'jenis_transaksi_id' => $jenisSaldoAwal->id,
                    'nominal' => $nominalBersih,
                    'bayar' => $nominalBersih,
                    'debit' => $nominalBersih,
                    'kredit' => 0,
                    'saldo_awal' => 0,
                    'saldo_akhir' => $nominalBersih,
                    'is_saldo_awal' => 1,
                    'keterangan' => 'Saldo Awal',
                    'waktu_transaksi' => $waktuSimpan,
                ]);

                $tersimpan++;
            }
        });

        if ($tersimpan === 0) {
            return back()->with('error', 'Tidak ada saldo baru yang disimpan (semua bank sudah tersimpan hari ini atau nominal kosong).');
        }

        return back()->with('success', $tersimpan . ' saldo awal berhasil disimpan.');
    }
}