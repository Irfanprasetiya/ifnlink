<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\StokOpname;
use App\Models\StokOpnameDetail;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class StokOpnameController extends Controller
{
    /**
     * Daftar sesi stok opname
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $hasHargaColumns = $this->hasHargaColumns();

        $query = StokOpname::with(['cabang', 'user', 'approver'])
            ->withCount([
                'details',
                'details as selisih_count' => fn($q) => $q->where('selisih', '!=', 0),
            ])
            ->where('tenant_id', $user->tenant_id);

        if ($hasHargaColumns) {
            $query->withSum('details as total_nilai_selisih', 'nilai_selisih');
        }

        if ($request->filled('cabang_id') && $request->cabang_id !== 'semua') {
            $query->where('cabang_id', $request->cabang_id);
        }

        if ($request->filled('status') && in_array($request->status, ['draft', 'approved'])) {
            $query->where('status', $request->status);
        }

        $opnames = $query->latest('tanggal_opname')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $cabangs = Cabang::where('tenant_id', $user->tenant_id)->get();

        return view('stok_opname.index', compact('opnames', 'cabangs'));
    }

    /**
     * Form pembuatan sesi opname baru
     */
    public function create()
    {
        $user = Auth::user();
        $cabangs = Cabang::where('tenant_id', $user->tenant_id)->get();

        return view('stok_opname.create', compact('cabangs'));
    }

    /**
     * Tahap 1: Buat sesi opname (Draft) & ambil snapshot stok + harga modal
     */
    public function store(Request $request)
    {
        $request->validate([
            'cabang_id' => 'required|exists:cabangs,id',
            'tanggal_opname' => 'required|date',
            'catatan' => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        $existingDraft = StokOpname::where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $request->cabang_id)
            ->where('status', 'draft')
            ->first();

        if ($existingDraft) {
            return redirect()
                ->route('data_master.stok_opname.edit', $existingDraft->kode_opname)
                ->with('error', "Cabang ini masih memiliki sesi Draft ({$existingDraft->kode_opname}). Selesaikan atau batalkan sesi tersebut terlebih dahulu.");
        }

        $produks = ProdukKonter::with('voucher')
            ->where('tenant_id', $user->tenant_id)
            ->where('cabang_id', $request->cabang_id)
            ->get();

        if ($produks->isEmpty()) {
            return back()->with('error', 'Belum ada data produk di cabang yang dipilih.');
        }

        $hasHargaColumns = $this->hasHargaColumns();

        DB::beginTransaction();

        try {
            $opname = StokOpname::create([
                'kode_opname' => 'OPN-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'tenant_id' => $user->tenant_id,
                'cabang_id' => $request->cabang_id,
                'user_id' => $user->id,
                'tanggal_opname' => $request->tanggal_opname,
                'catatan' => $request->catatan,
                'status' => 'draft',
            ]);

            $now = now();
            $detailsPayload = [];

            foreach ($produks as $produk) {
                $row = [
                    'stok_opname_id' => $opname->id,
                    'voucher_id' => $produk->voucher_id,
                    'stok_sistem' => (int) $produk->stok,
                    'stok_aktual' => null,
                    'selisih' => 0,
                    'keterangan' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if ($hasHargaColumns) {
                    $row['harga_modal'] = $this->resolveHargaModal($produk->voucher);
                    $row['nilai_selisih'] = 0;
                }

                $detailsPayload[] = $row;
            }

            StokOpnameDetail::insert($detailsPayload);

            DB::commit();

            return redirect()
                ->route('data_master.stok_opname.edit', $opname->kode_opname)
                ->with('success', 'Sesi Stok Opname dibuat (Draft). Cetak Kertas Kerja (KKSO) lalu input hasil hitungan fisik.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat sesi opname: ' . $e->getMessage());
        }
    }

    /**
     * Tahap 2: Halaman input hitungan fisik & recount item berselisih
     */
    public function edit($kode)
    {
        $user = Auth::user();

        $opname = StokOpname::with(['cabang', 'user', 'approver', 'details.voucher'])
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        if ($opname->status === 'approved') {
            return view('stok_opname.show', compact('opname'));
        }

        return view('stok_opname.edit', compact('opname'));
    }

    /**
     * Simpan progres hitungan fisik (Draft) & hitung selisih qty + rupiah
     */
    public function update(Request $request, $kode)
    {
        $user = Auth::user();

        $opname = StokOpname::with('details.voucher')
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        if ($opname->status === 'approved') {
            return back()->with('error', 'Dokumen opname sudah disahkan.');
        }

        $request->validate([
            'catatan' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.detail_id' => 'required|exists:stok_opname_details,id',
            'items.*.stok_aktual' => 'nullable|integer|min:0',
            'items.*.keterangan' => 'nullable|string|max:255',
        ]);

        $hasHargaColumns = $this->hasHargaColumns();
        $detailsMap = $opname->details->keyBy('id');

        DB::beginTransaction();

        try {
            $opname->catatan = $request->catatan;
            $opname->save();

            foreach ($request->items as $row) {
                $detailId = (int) ($row['detail_id'] ?? 0);
                $detail = $detailsMap->get($detailId);

                if (!$detail) {
                    continue;
                }

                $hasInput = isset($row['stok_aktual']) && $row['stok_aktual'] !== '' && $row['stok_aktual'] !== null;
                $stokAktual = $hasInput ? (int) $row['stok_aktual'] : null;
                $selisih = $hasInput ? ($stokAktual - (int) $detail->stok_sistem) : 0;

                $detail->stok_aktual = $stokAktual;
                $detail->selisih = $selisih;
                $detail->keterangan = $row['keterangan'] ?? null;

                if ($hasHargaColumns) {
                    $hargaModal = $this->resolveHargaModal($detail->voucher, $detail->harga_modal ?? 0);
                    $detail->harga_modal = $hargaModal;
                    $detail->nilai_selisih = $hasInput ? ($selisih * $hargaModal) : 0;
                }

                $detail->save();
            }

            DB::commit();

            return back()->with('success', 'Progres hitungan fisik berhasil disimpan. Cek item yang berselisih sebelum pengesahan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan hitungan: ' . $e->getMessage());
        }
    }

    /**
     * Tahap 3: Sahkan opname (Final) -> Update stok master, hitung rugi/surplus, & catat StokHistory
     */
    public function approve(Request $request, $kode)
    {
        $user = Auth::user();

        $opname = StokOpname::with('details.voucher')
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        if ($opname->status === 'approved') {
            return redirect()
                ->route('data_master.stok_opname.show', $opname->kode_opname)
                ->with('error', 'Dokumen ini sudah disahkan sebelumnya.');
        }

        if ($opname->details->isEmpty()) {
            return back()->with('error', 'Tidak ada daftar produk pada sesi opname ini.');
        }

        $hasHargaColumns = $this->hasHargaColumns();
        $detailsMap = $opname->details->keyBy('id');

        DB::beginTransaction();

        try {
            // 1. Simpan angka terbaru dari form jika tombol Sahkan diklik langsung
            if ($request->has('items') && is_array($request->items)) {
                if ($request->has('catatan')) {
                    $opname->catatan = $request->catatan;
                }

                foreach ($request->items as $row) {
                    $detailId = (int) ($row['detail_id'] ?? 0);
                    $detail = $detailsMap->get($detailId);

                    if (!$detail) {
                        continue;
                    }

                    $hasInput = isset($row['stok_aktual']) && $row['stok_aktual'] !== '' && $row['stok_aktual'] !== null;
                    $stokAktual = $hasInput ? (int) $row['stok_aktual'] : null;
                    $selisih = $hasInput ? ($stokAktual - (int) $detail->stok_sistem) : 0;

                    $detail->stok_aktual = $stokAktual;
                    $detail->selisih = $selisih;
                    $detail->keterangan = $row['keterangan'] ?? null;

                    if ($hasHargaColumns) {
                        $hargaModal = $this->resolveHargaModal($detail->voucher, $detail->harga_modal ?? 0);
                        $detail->harga_modal = $hargaModal;
                        $detail->nilai_selisih = $hasInput ? ($selisih * $hargaModal) : 0;
                    }

                    $detail->save();
                }

                $opname->load('details.voucher');
            }

            // 2. Validasi seluruh produk sudah diisi stok fisiknya
            $belumDihitung = $opname->details->whereNull('stok_aktual')->count();
            if ($belumDihitung > 0) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->with('error', "Gagal mengesahkan: masih ada {$belumDihitung} produk yang belum diisi stok fisiknya.");
            }

            // 3. Sinkronkan stok master ProdukKonter & catat mutasi selisih ke StokHistory
            foreach ($opname->details as $detail) {
                $produk = ProdukKonter::where('tenant_id', $user->tenant_id)
                    ->where('cabang_id', $opname->cabang_id)
                    ->where('voucher_id', $detail->voucher_id)
                    ->lockForUpdate()
                    ->first();

                $stokSistemSaatIni = $produk ? (int) $produk->stok : (int) $detail->stok_sistem;
                $stokAktual = (int) $detail->stok_aktual;
                $selisihAktual = $stokAktual - $stokSistemSaatIni;

                $hargaModal = $this->resolveHargaModal(
                    $detail->voucher,
                    $hasHargaColumns ? ($detail->harga_modal ?? 0) : 0
                );
                $nilaiSelisih = $selisihAktual * $hargaModal;

                $detail->stok_sistem = $stokSistemSaatIni;
                $detail->selisih = $selisihAktual;

                if ($hasHargaColumns) {
                    $detail->harga_modal = $hargaModal;
                    $detail->nilai_selisih = $nilaiSelisih;
                }

                $detail->save();

                if ($produk) {
                    $produk->update(['stok' => $stokAktual]);
                } else {
                    ProdukKonter::create([
                        'tenant_id' => $user->tenant_id,
                        'cabang_id' => $opname->cabang_id,
                        'voucher_id' => $detail->voucher_id,
                        'stok' => $stokAktual,
                    ]);
                }

                if ($selisihAktual !== 0) {
                    $tanda = $selisihAktual > 0 ? '+' : '';
                    $catatanItem = $detail->keterangan ? " ({$detail->keterangan})" : '';
                    $infoNilai = $hargaModal > 0
                        ? ' | Nilai: ' . ($nilaiSelisih > 0 ? '+' : '-') . 'Rp ' . number_format(abs($nilaiSelisih), 0, ',', '.')
                        : '';

                    StokHistory::create([
                        'tenant_id' => $user->tenant_id,
                        'cabang_id' => $opname->cabang_id,
                        'voucher_id' => $detail->voucher_id,
                        'jenis' => 'opname',
                        'qty' => abs($selisihAktual),
                        'keterangan' => "Opname #{$opname->kode_opname} | Sistem: {$stokSistemSaatIni} -> Fisik: {$stokAktual} ({$tanda}{$selisihAktual}){$infoNilai}{$catatanItem}",
                        'user_id' => $user->id,
                    ]);
                }
            }

            // 4. Kunci status dokumen menjadi approved
            $opname->status = 'approved';
            $opname->approved_by = $user->id;
            $opname->approved_at = now();
            $opname->save();

            DB::commit();

            return redirect()
                ->route('data_master.stok_opname.show', $opname->kode_opname)
                ->with('success', 'Stok opname berhasil disahkan dan stok produk telah diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal mengesahkan opname: ' . $e->getMessage());
        }
    }

    /**
     * Batalkan / hapus sesi opname berstatus Draft
     */
    public function destroy($kode)
    {
        $user = Auth::user();

        $opname = StokOpname::where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        if ($opname->status !== 'draft') {
            return back()->with('error', 'Dokumen opname yang sudah disahkan tidak boleh dihapus.');
        }

        $opname->delete();

        return redirect()
            ->route('data_master.stok_opname.index')
            ->with('success', "Draft opname {$kode} berhasil dibatalkan.");
    }

    /**
     * Get produk by cabang (AJAX)
     */
    public function getProdukByCabang($cabangId)
    {
        $user = Auth::user();

        $produks = ProdukKonter::with('voucher')
            ->where('cabang_id', $cabangId)
            ->where('tenant_id', $user->tenant_id)
            ->get();

        return response()->json($produks);
    }

    /**
     * Cetak Kertas Kerja Stock Opname (KKSO) untuk dibawa petugas ke rak
     */
    public function kertasKerja(Request $request, $kode)
    {
        $user = Auth::user();
        $tenant = Tenant::find($user->tenant_id);

        $opname = StokOpname::with(['cabang', 'user', 'details.voucher'])
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        $blindMode = $request->boolean('blind', true);

        $pdf = \PDF::loadView('stok_opname.kertas_kerja_pdf', compact('opname', 'blindMode', 'tenant'));

        return $pdf->stream('KKSO-' . $opname->kode_opname . '.pdf');
    }

    /**
     * Detail hasil opname final
     */
    public function show($kode)
    {
        $user = Auth::user();

        $opname = StokOpname::with(['cabang', 'user', 'approver', 'details.voucher'])
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        return view('stok_opname.show', compact('opname'));
    }

    /**
     * Download Berita Acara Resmi Hasil Stok Opname (PDF)
     */
    public function pdf($kode)
    {
        $user = Auth::user();
        $tenant = Tenant::find($user->tenant_id);

        $opname = StokOpname::with(['cabang', 'user', 'approver', 'details.voucher'])
            ->where('tenant_id', $user->tenant_id)
            ->where('kode_opname', $kode)
            ->firstOrFail();

        $pdf = \PDF::loadView('stok_opname.pdf', compact('opname', 'tenant'));

        return $pdf->download('Berita-Acara-Opname-' . $opname->kode_opname . '.pdf');
    }

    /**
     * Cek apakah kolom harga_modal & nilai_selisih sudah tersedia di tabel stok_opname_details
     */
    private function hasHargaColumns(): bool
    {
        return Schema::hasColumn('stok_opname_details', 'harga_modal')
            && Schema::hasColumn('stok_opname_details', 'nilai_selisih');
    }

    /**
     * Ambil harga modal dari voucher (mendukung beberapa variasi nama kolom HPP/beli)
     */
    private function resolveHargaModal($voucher, int $fallback = 0, ?int $cabangId = null): int
    {
        if (!$voucher) {
            return $fallback;
        }

        if ($cabangId && method_exists($voucher, 'hargaBeliUntukCabang')) {
            return (int) ($voucher->hargaBeliUntukCabang($cabangId) ?? $fallback);
        }

        return (int) ($voucher->harga_beli ?? $fallback);
    }
}