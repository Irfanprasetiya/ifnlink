<?php

namespace App\Http\Controllers;

use App\Exports\LaporanSetoranExport;
use App\Models\Bank;
use App\Models\Penjualan;
use App\Models\TransaksiBank;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class LaporanBankController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tanggal = $this->normalizeTanggal($request->tanggal);

        $transaksis = $this->ambilTransaksiHariIni($user, $tanggal);
        ['transaksis' => $filteredTransaksis] = $this->hitungSaldoPerBaris($transaksis);

        return view('frontend.laporan_bank.index', [
            'transaksis' => $filteredTransaksis,
            'tanggal' => $tanggal,
        ]);
    }

    public function rekap(Request $request)
    {
        $data = $this->getLaporanData($request);
        return view('frontend.laporan_bank.rekap', $data);
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getLaporanData($request);
        $pdf = Pdf::loadView('frontend.laporan_bank.pdf', $data)->setPaper('a4', 'portrait');
        return $pdf->download('laporan-setoran-' . $data['tanggal'] . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getLaporanData($request);
        return Excel::download(new LaporanSetoranExport($data), 'laporan-setoran-' . $data['tanggal'] . '.xlsx');
    }

    private function normalizeTanggal(?string $tanggal): string
    {
        if (!$tanggal) {
            return Carbon::today('Asia/Jakarta')->toDateString();
        }

        try {
            return Carbon::parse($tanggal, 'Asia/Jakarta')->toDateString();
        } catch (\Throwable $e) {
            return Carbon::today('Asia/Jakarta')->toDateString();
        }
    }

    private function getLaporanData(Request $request)
    {
        $user = Auth::user();
        $tanggal = $this->normalizeTanggal($request->tanggal);

        $transaksis = $this->ambilTransaksiHariIni($user, $tanggal);
        $hasil = $this->hitungSaldoPerBaris($transaksis);
        $metrics = $this->hitungMetricCards($transaksis, (int) $user->tenant_id);
        $posData = $this->ambilDataPosHariIni($user, $tanggal);

        return [
            'transaksis' => $hasil['transaksis'],
            'tanggal' => $tanggal,
            'user' => $user,
            'saldoAwalKas' => $metrics['saldoAwalKas'],
            'tambahanKas' => $metrics['tambahanKas'],
            'penguranganKas' => $metrics['penguranganKas'],
            'totalTransfer' => $metrics['totalTransfer'],
            'totalTarikTunai' => $metrics['totalTarikTunai'],
            'saldoAkhirKas' => $hasil['saldoPerBank']['kas'] ?? 0,
            'saldoBank' => $hasil['saldoPerBank'],
            'posPenjualans' => $posData['posPenjualans'],
            'totalPosNota' => $posData['totalPosNota'],
            'totalPosItem' => $posData['totalPosItem'],
            'totalPosDiskon' => $posData['totalPosDiskon'],
            'totalPosPenjualan' => $posData['totalPosPenjualan'],
        ];
    }

    private function ambilDataPosHariIni($user, string $tanggal): array
    {
        $start = Carbon::parse($tanggal, 'Asia/Jakarta')->startOfDay();
        $end = Carbon::parse($tanggal, 'Asia/Jakarta')->endOfDay();

        $posPenjualans = Penjualan::with(['details.voucher.kategori'])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->where('user_id', $user->id)
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'asc')
            ->get();

        return [
            'posPenjualans' => $posPenjualans,
            'totalPosNota' => $posPenjualans->count(),
            'totalPosItem' => $posPenjualans->sum(fn($p) => $p->details->sum('qty')),
            'totalPosDiskon' => (float) $posPenjualans->sum('diskon'),
            'totalPosPenjualan' => (float) $posPenjualans->sum('total_setelah_diskon'),
        ];
    }

    private function hitungMetricCards($transaksis, int $tenantId): array
    {
        $kasId = Cache::remember("kas_bank_id_{$tenantId}", 3600, function () use ($tenantId) {
            return Bank::where('tenant_id', $tenantId)
                ->whereRaw('LOWER(TRIM(nama_bank)) = ?', ['kas'])
                ->value('id')
                ?? Bank::whereRaw('LOWER(TRIM(nama_bank)) = ?', ['kas'])->value('id');
        });

        $saldoAwalKas = 0;
        $tambahanKas = 0;
        $penguranganKas = 0;
        $totalTransfer = 0;
        $totalTarikTunai = 0;

        foreach ($transaksis as $t) {
            $jenis = strtolower(trim($t->jenis_transaksi->nama_transaksi ?? ''));
            $isKas = $kasId !== null && (int) $t->bank_id === (int) $kasId;

            if ($t->is_saldo_awal && $isKas) {
                $saldoAwalKas += (float) $t->nominal;
                continue;
            }

            if ($t->is_saldo_awal) {
                continue;
            }

            if ($isKas) {
                if ($jenis === 'penambahan kas') {
                    $tambahanKas += (float) $t->nominal;
                } elseif ($jenis === 'pengurangan kas') {
                    $penguranganKas += (float) $t->nominal;
                }
                continue;
            }

            if (in_array($jenis, ['transfer', 'numpang transfer'], true)) {
                $totalTransfer += (float) $t->bayar;
            } elseif ($jenis === 'tarik tunai') {
                $totalTarikTunai += (float) $t->bayar;
            }
        }

        return [
            'saldoAwalKas' => $saldoAwalKas,
            'tambahanKas' => $tambahanKas,
            'penguranganKas' => $penguranganKas,
            'totalTransfer' => $totalTransfer,
            'totalTarikTunai' => $totalTarikTunai,
        ];
    }

    private function ambilTransaksiHariIni($user, string $tanggal)
    {
        return TransaksiBank::with([
            'jenis_transaksi:id,nama_transaksi',
            'bank:id,nama_bank',
        ])
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $user->cabang_id)
            ->where('user_id', $user->id)
            ->whereBetween('waktu_transaksi', [
                $tanggal . ' 00:00:00',
                $tanggal . ' 23:59:59',
            ])
            ->orderBy('waktu_transaksi', 'asc')
            ->orderBy('id', 'asc')
            ->get();
    }

    private function hitungSaldoPerBaris($transaksis)
    {
        $saldoPerBank = [];
        $filteredTransaksis = collect();
        $runningKas = 0;

        $sorted = $transaksis->sortBy(function ($trx) {
            $ts = $trx->waktu_transaksi instanceof \DateTimeInterface
                ? $trx->waktu_transaksi->format('Y-m-d H:i:s')
                : (string) $trx->waktu_transaksi;

            return sprintf('%d-%s-%020d', $trx->is_saldo_awal ? 0 : 1, $ts, $trx->id);
        })->values();

        foreach ($sorted as $trx) {
            $bankName = strtolower(trim($trx->bank->nama_bank ?? 'unknown'));
            $jenis = strtolower(trim($trx->jenis_transaksi->nama_transaksi ?? ''));
            $nominal = (float) ($trx->nominal ?? 0);
            $bayar = (float) ($trx->bayar ?? 0);

            $isKas = $bankName === 'kas';

            if ($isKas && in_array($jenis, ['transfer', 'numpang transfer', 'tarik tunai'], true)) {
                continue;
            }

            if (!isset($saldoPerBank[$bankName])) {
                $saldoPerBank[$bankName] = 0;
            }

            if ($trx->is_saldo_awal) {
                $saldoPerBank[$bankName] = $nominal;
            } else {
                if ($isKas) {
                    if ($jenis === 'penambahan kas') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif ($jenis === 'pengurangan kas') {
                        $saldoPerBank[$bankName] -= $nominal;
                    }
                } else {
                    if ($jenis === 'tarik tunai') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif ($jenis === 'transfer') {
                        $saldoPerBank[$bankName] -= $nominal;
                    } elseif ($jenis === 'penambahan saldo') {
                        $saldoPerBank[$bankName] += $nominal;
                    } elseif ($jenis === 'pengurangan saldo') {
                        $saldoPerBank[$bankName] -= $nominal;
                    }
                }
            }

            if ($trx->is_saldo_awal && $isKas) {
                $runningKas = $nominal;
            } elseif (!$trx->is_saldo_awal) {
                if ($isKas) {
                    if ($jenis === 'penambahan kas') {
                        $runningKas += $nominal;
                    } elseif ($jenis === 'pengurangan kas') {
                        $runningKas -= $nominal;
                    }
                } else {
                    if ($jenis === 'tarik tunai') {
                        $runningKas -= $bayar;
                    } elseif (in_array($jenis, ['transfer', 'numpang transfer'], true)) {
                        $runningKas += $bayar;
                    }
                }
            }

            $trx->saldo_akhir = $saldoPerBank[$bankName];
            $trx->saldo_kas = $runningKas;
            $trx->is_kas_row = $isKas;

            $filteredTransaksis->push($trx);
        }

        return [
            'transaksis' => $filteredTransaksis,
            'saldoPerBank' => array_merge($saldoPerBank, ['kas' => $runningKas]),
        ];
    }
}