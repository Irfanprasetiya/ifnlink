<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\HargaCabang;
use App\Models\Kategori;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokHistoryController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $startDate = $request->start_date ?? now()->toDateString();
        $endDate = $request->end_date ?? now()->toDateString();

        $query = StokHistory::with(['voucher', 'cabang', 'user'])
            ->where('tenant_id', $user->tenant_id)
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ]);

        if ($request->jenis) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->cabang_id) {
            $query->where('cabang_id', $request->cabang_id);
        }

        $histories = $query->orderBy('created_at', 'desc')->paginate(30);

        $cabangs = Cabang::where('tenant_id', $user->tenant_id)
            ->orWhereNull('tenant_id')
            ->get();

        $stokMenipis = ProdukKonter::with(['voucher', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->where('stok', '<=', 5)
            ->get();

        return view('stok_history.index', compact('histories', 'cabangs', 'startDate', 'endDate', 'stokMenipis'));
    }

    /**
     * Laporan posisi stok, valuasi aset (HPP & jual), dan rekap mutasi periode
     */
    public function laporan(Request $request)
    {
        $user = Auth::user();
        $tab = $request->get('tab', 'posisi');
        $cabangId = $request->get('cabang_id');
        $kategoriId = $request->get('kategori_id');
        $statusStok = $request->get('status_stok');
        $search = trim((string) $request->get('search', ''));
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $cabangs = Cabang::where('tenant_id', $user->tenant_id)
            ->orderBy('nama_cabang')
            ->get();

        $kategoris = Kategori::where('tenant_id', $user->tenant_id)
            ->orderBy('nama_kategori')
            ->get();

        // Ambil harga aktif per cabang sekaligus untuk mencegah N+1 query
        $hargaCabangMap = HargaCabang::where('tenant_id', $user->tenant_id)
            ->aktif()
            ->orderByDesc('tanggal_mulai')
            ->get()
            ->groupBy(fn($item) => $item->cabang_id . '-' . $item->voucher_id)
            ->map(fn($group) => $group->first());

        $query = ProdukKonter::with(['voucher.kategori', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->whereHas('voucher', function ($q) use ($kategoriId, $search) {
                if ($kategoriId) {
                    $q->where('kategori_id', $kategoriId);
                }
                if ($search !== '') {
                    $q->where('nama_produk', 'like', '%' . $search . '%');
                }
            });

        if ($cabangId) {
            $query->where('cabang_id', $cabangId);
        }

        if ($statusStok === 'habis') {
            $query->where('stok', '<=', 0);
        } elseif ($statusStok === 'menipis') {
            $query->where('stok', '>', 0)->where('stok', '<=', 5);
        } elseif ($statusStok === 'kritis') {
            $query->where('stok', '<=', 5);
        } elseif ($statusStok === 'aman') {
            $query->where('stok', '>', 5);
        }

        $rawStoks = $query->orderBy('cabang_id')
            ->orderBy('voucher_id')
            ->get();

        // Hitung valuasi modal & estimasi omzet jual per item
        $stoks = $rawStoks->map(function ($item) use ($hargaCabangMap) {
            $key = $item->cabang_id . '-' . $item->voucher_id;
            $custom = $hargaCabangMap->get($key);

            $hargaBeli = ($custom && $custom->harga_beli !== null)
                ? (float) $custom->harga_beli
                : (float) ($item->voucher->harga_beli ?? 0);

            $hargaJual = ($custom && $custom->harga_jual !== null)
                ? (float) $custom->harga_jual
                : (float) ($item->voucher->harga_jual ?? 0);

            $qty = (int) $item->stok;
            $nilaiModal = $qty * $hargaBeli;
            $nilaiJual = $qty * $hargaJual;

            $item->harga_beli_efektif = $hargaBeli;
            $item->harga_jual_efektif = $hargaJual;
            $item->is_harga_custom = (bool) $custom;
            $item->nilai_modal = $nilaiModal;
            $item->nilai_jual = $nilaiJual;
            $item->potensi_laba = $nilaiJual - $nilaiModal;

            return $item;
        });

        // Ringkasan KPI
        $totalProduk = $stoks->count();
        $totalStok = $stoks->sum('stok');
        $totalNilaiModal = $stoks->sum('nilai_modal');
        $totalNilaiJual = $stoks->sum('nilai_jual');
        $stokHabis = $stoks->where('stok', '<=', 0)->count();
        $stokMenipis = $stoks->where('stok', '<=', 5)->count();

        // Rekap Mutasi Stok (Tab 2)
        $mutasiRows = collect();
        if ($tab === 'mutasi') {
            $historyQuery = StokHistory::where('tenant_id', $user->tenant_id)
                ->where('created_at', '>=', $startDate . ' 00:00:00');

            if ($cabangId) {
                $historyQuery->where('cabang_id', $cabangId);
            }

            $allHistories = $historyQuery->get();
            $endBoundary = $endDate . ' 23:59:59';

            $historiesInPeriod = $allHistories->filter(fn($h) => $h->created_at <= $endBoundary)
                ->groupBy(fn($h) => $h->cabang_id . '-' . $h->voucher_id);

            $historiesAfterPeriod = $allHistories->filter(fn($h) => $h->created_at > $endBoundary)
                ->groupBy(fn($h) => $h->cabang_id . '-' . $h->voucher_id);

            $mutasiRows = $stoks->map(function ($item) use ($historiesInPeriod, $historiesAfterPeriod) {
                $key = $item->cabang_id . '-' . $item->voucher_id;
                $stokLive = (int) $item->stok;

                // Hitung mutasi setelah endDate untuk mendapatkan saldo akhir per endDate
                $netAfter = 0;
                foreach ($historiesAfterPeriod->get($key, []) as $hAfter) {
                    $netAfter += $this->parseSignedQty($hAfter)['signed'];
                }
                $stokAkhir = $stokLive - $netAfter;

                // Rincian mutasi dalam periode startDate - endDate
                $masuk = 0;
                $keluar = 0;
                $retur = 0;
                $opname = 0;

                foreach ($historiesInPeriod->get($key, []) as $h) {
                    $parsed = $this->parseSignedQty($h);
                    if ($parsed['kategori'] === 'masuk') {
                        $masuk += $parsed['signed'];
                    } elseif ($parsed['kategori'] === 'keluar') {
                        $keluar += abs($parsed['signed']);
                    } elseif ($parsed['kategori'] === 'retur') {
                        $retur += $parsed['signed'];
                    } else {
                        $opname += $parsed['signed'];
                    }
                }

                $netPeriod = $masuk - $keluar + $retur + $opname;
                $stokAwal = $stokAkhir - $netPeriod;

                return (object) [
                    'nama_produk' => $item->voucher->nama_produk ?? '-',
                    'nama_kategori' => $item->voucher->kategori->nama_kategori ?? '-',
                    'nama_cabang' => $item->cabang->nama_cabang ?? '-',
                    'stok_awal' => $stokAwal,
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'retur' => $retur,
                    'opname' => $opname,
                    'stok_akhir' => $stokAkhir,
                ];
            });
        }

        return view('stok_history.laporan', compact(
            'stoks',
            'cabangs',
            'kategoris',
            'tab',
            'startDate',
            'endDate',
            'totalProduk',
            'totalStok',
            'totalNilaiModal',
            'totalNilaiJual',
            'stokHabis',
            'stokMenipis',
            'mutasiRows'
        ));
    }

    /**
     * Cek stok menipis (untuk dashboard/badge)
     */
    public function stokMenipis()
    {
        $user = Auth::user();

        $stoks = ProdukKonter::with(['voucher', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->where('stok', '<=', 5)
            ->get();

        return response()->json([
            'count' => $stoks->count(),
            'items' => $stoks->map(function ($s) {
                return [
                    'nama_produk' => $s->voucher->nama_produk ?? '-',
                    'cabang' => $s->cabang->nama_cabang ?? '-',
                    'stok' => $s->stok,
                ];
            }),
        ]);
    }

    /**
     * Halaman stok menipis
     */
    public function halamanMenipis()
    {
        $user = Auth::user();

        $stokMenipis = ProdukKonter::with(['voucher', 'cabang'])
            ->where('tenant_id', $user->tenant_id)
            ->where('stok', '<=', 5)
            ->get();

        return view('stok_history.menipis', compact('stokMenipis'));
    }

    /**
     * Menentukan kategori mutasi & nilai bertanda (+/-) dari catatan StokHistory
     */
    private function parseSignedQty($history): array
    {
        $jenis = strtolower((string) $history->jenis);
        $qty = (int) $history->qty;

        if (in_array($jenis, ['masuk', 'pembelian', 'tambah', 'stok_masuk'])) {
            return ['kategori' => 'masuk', 'signed' => abs($qty)];
        }

        if (in_array($jenis, ['keluar', 'penjualan', 'terjual', 'pos', 'transaksi', 'stok_keluar'])) {
            return ['kategori' => 'keluar', 'signed' => -abs($qty)];
        }

        if (str_contains($jenis, 'retur')) {
            $isKurang = str_contains(strtolower((string) $history->keterangan), 'supplier') || $qty < 0;
            return ['kategori' => 'retur', 'signed' => $isKurang ? -abs($qty) : abs($qty)];
        }

        $ket = (string) $history->keterangan;
        $isKurang = $qty < 0 || str_contains($ket, '(-');

        return ['kategori' => 'opname', 'signed' => $isKurang ? -abs($qty) : abs($qty)];
    }
}