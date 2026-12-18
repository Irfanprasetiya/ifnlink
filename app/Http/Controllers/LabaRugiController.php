<?php

namespace App\Http\Controllers;

use App\Exports\LabaRugiExport;
use App\Models\AkunPengeluaran;
use App\Models\Cabang;
use App\Models\TransaksiBank;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LabaRugiController extends Controller
{
    private function isProTenant(): bool
    {
        $tenant = Auth::user()?->tenant;
        return $tenant && $tenant->plan && $tenant->plan->harga > 0;
    }

    public function index(Request $request)
    {
        if (!$this->isProTenant()) {
            return redirect()->route('upgrade')
                ->with('error', '⚠️ Fitur Laba/Rugi hanya untuk paket PRO. Pilih paket di bawah ini.');
        }

        $data = $this->getLabaRugiData($request);
        return view('laba_rugi.index', $data);
    }

    public function exportPdf(Request $request)
    {
        if (!$this->isProTenant()) {
            return redirect()->route('upgrade')
                ->with('error', '⚠️ Fitur export Laba/Rugi hanya untuk paket PRO.');
        }

        $data = $this->getLabaRugiData($request);
        $pdf = Pdf::loadView('laba_rugi.pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->download('laba-rugi-' . $data['tanggalAwal'] . '-sd-' . $data['tanggalAkhir'] . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        if (!$this->isProTenant()) {
            return redirect()->route('upgrade')
                ->with('error', '⚠️ Fitur export Laba/Rugi hanya untuk paket PRO.');
        }

        $data = $this->getLabaRugiData($request);
        return Excel::download(new LabaRugiExport($data), 'laba-rugi-' . $data['tanggalAwal'] . '-sd-' . $data['tanggalAkhir'] . '.xlsx');
    }

    private function getLabaRugiData(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date',
            'cabang_id' => 'nullable|integer',
        ]);

        $tenantId = Auth::user()->tenant_id;
        $tanggalAwal = $request->tanggal_awal ?? now()->startOfMonth()->toDateString();
        $tanggalAkhir = $request->tanggal_akhir ?? now()->toDateString();
        $cabang_id = $request->cabang_id;

        $startAt = Carbon::parse($tanggalAwal)->startOfDay();
        $endAt = Carbon::parse($tanggalAkhir)->endOfDay();

        // Cabang: tenant + data master (Gudang)
        $allCabangs = Cabang::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN tenant_id IS NULL THEN 1 ELSE 0 END ASC")
            ->orderBy('nama_cabang', 'asc')
            ->get();

        $cabangs = $cabang_id
            ? $allCabangs->where('id', (int) $cabang_id)->values()
            : $allCabangs;

        // Ambil semua ID "Oper Saldo" untuk di-skip dari pengeluaran
        $operSaldoIds = AkunPengeluaran::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->whereRaw('LOWER(TRIM(nama_akun)) = ?', ['oper saldo'])->pluck('id');

        // Ambil user & transaksi dalam sekali query agar tidak terjadi N+1 query
        $usersByCabang = User::where('tenant_id', $tenantId)
            ->whereIn('cabang_id', $cabangs->pluck('id'))
            ->get()
            ->groupBy('cabang_id');

        $allUserIds = $usersByCabang->flatten()->pluck('id');

        $trxByUser = TransaksiBank::with(['jenis_transaksi', 'bank'])
            ->where('tenant_id', $tenantId)
            ->whereIn('user_id', $allUserIds)
            ->whereBetween('waktu_transaksi', [$startAt, $endAt])
            ->get()
            ->groupBy('user_id');

        $labaKotor = [];
        $pengeluaran = [];
        $labaBersih = [];

        foreach ($cabangs as $cabang) {
            $users = $usersByCabang->get($cabang->id, collect());
            $totalLabaKotorCabang = 0;

            foreach ($users as $user) {
                $trxList = $trxByUser->get($user->id, collect());

                foreach ($trxList as $trx) {
                    $bankName = strtolower(trim($trx->bank->nama_bank ?? ''));
                    $jenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));

                    if ($bankName === 'kas' || in_array($jenis, ['penambahan saldo', 'penambahan kas', 'saldo awal', 'pengurangan kas', 'pengurangan saldo'])) {
                        continue;
                    }

                    $nominal = (float) ($trx->nominal ?? 0);
                    $bayar = (float) ($trx->bayar ?? 0);

                    if ($jenis === 'tarik tunai') {
                        $totalLabaKotorCabang += ($nominal - $bayar);
                    } elseif ($jenis === 'transfer') {
                        $totalLabaKotorCabang += ($bayar - $nominal);
                    } elseif ($jenis === 'numpang transfer') {
                        $totalLabaKotorCabang += $bayar;
                    }
                }
            }

            $labaKotor[$cabang->id] = $totalLabaKotorCabang;

            $pengeluaranOperasional = TransaksiBank::where('tenant_id', $tenantId)
                ->whereNotNull('akun_pengeluaran_id')
                ->when($operSaldoIds->isNotEmpty(), function ($q) use ($operSaldoIds) {
                    return $q->whereNotIn('akun_pengeluaran_id', $operSaldoIds);
                })
                ->where('cabang_id', $cabang->id)
                ->whereBetween('waktu_transaksi', [$startAt, $endAt])
                ->sum('nominal');

            $pengeluaran[$cabang->id] = $pengeluaranOperasional;
            $labaBersih[$cabang->id] = $labaKotor[$cabang->id] - $pengeluaran[$cabang->id];
        }

        return [
            'cabangs' => $cabangs,
            'allCabangs' => $allCabangs,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'cabang_id' => $cabang_id,
            'labaKotor' => $labaKotor,
            'pengeluaran' => $pengeluaran,
            'labaBersih' => $labaBersih,
            'totalLabaKotor' => array_sum($labaKotor),
            'totalPengeluaran' => array_sum($pengeluaran),
            'totalLabaBersih' => array_sum($labaBersih),
        ];
    }
}