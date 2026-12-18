<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\MutasiStok;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MutasiStokController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $query = MutasiStok::with(['voucher', 'cabangAsal', 'cabangTujuan', 'user'])
            ->where('tenant_id', $tenantId);

        if ($request->filled('cabang_asal_id')) {
            $query->where('cabang_asal_id', $request->cabang_asal_id);
        }

        if ($request->filled('cabang_tujuan_id')) {
            $query->where('cabang_tujuan_id', $request->cabang_tujuan_id);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $today = Carbon::today()->toDateString();
            $query->whereDate('tanggal', $today);
            $request->merge(['tanggal' => $today]);
        }

        $mutasiStoks = $query->latest()->get();

        $cabangs = Cabang::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        $vouchers = Voucher::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        // Peta stok aktif per cabang & produk untuk preview otomatis di modal
        $stokMap = ProdukKonter::where('tenant_id', $tenantId)
            ->get()
            ->mapWithKeys(fn($item) => ["{$item->cabang_id}_{$item->voucher_id}" => (int) $item->stok]);

        return view('mutasi_stok.index', compact(
            'mutasiStoks',
            'cabangs',
            'vouchers',
            'stokMap'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'voucher_id' => [
                'required',
                Rule::exists((new Voucher)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'cabang_asal_id' => [
                'required',
                Rule::exists((new Cabang)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'cabang_tujuan_id' => [
                'required',
                'different:cabang_asal_id',
                Rule::exists((new Cabang)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'qty' => ['required', 'integer', 'min:1'],
            'tanggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'cabang_tujuan_id.different' => 'Cabang tujuan tidak boleh sama dengan cabang asal.',
        ]);

        DB::beginTransaction();

        try {
            $qty = (int) $request->qty;

            // 1. Kunci stok cabang asal
            $produkAsal = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $request->cabang_asal_id)
                ->where('voucher_id', $request->voucher_id)
                ->lockForUpdate()
                ->first();

            $stokSaatIni = $produkAsal?->stok ?? 0;
            if (!$produkAsal || $stokSaatIni < $qty) {
                DB::rollBack();

                return back()->with('error', "Stok di cabang asal tidak mencukupi (tersedia: {$stokSaatIni}).");
            }

            // 2. Kurangi stok cabang asal
            $produkAsal->decrement('stok', $qty);

            // 3. Siapkan & tambah stok cabang tujuan
            $produkTujuan = ProdukKonter::firstOrCreate(
                [
                    'tenant_id' => $tenantId,
                    'cabang_id' => $request->cabang_tujuan_id,
                    'voucher_id' => $request->voucher_id,
                ],
                [
                    'stok' => 0,
                    'keterangan' => null,
                ]
            );
            $produkTujuan = ProdukKonter::whereKey($produkTujuan->id)->lockForUpdate()->first();
            $produkTujuan->increment('stok', $qty);

            // 4. Generate kode mutasi (contoh: MTS-20261208-0001)
            $prefix = 'MTS-' . now()->format('Ymd') . '-';
            $lastMutasi = MutasiStok::where('tenant_id', $tenantId)
                ->where('kode_mutasi', 'like', $prefix . '%')
                ->latest('id')
                ->first();
            $nextSeq = $lastMutasi ? ((int) substr($lastMutasi->kode_mutasi, -4)) + 1 : 1;
            $kodeMutasi = $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

            // 5. Simpan transaksi mutasi stok
            $mutasi = MutasiStok::create([
                'kode_mutasi' => $kodeMutasi,
                'tenant_id' => $tenantId,
                'voucher_id' => $request->voucher_id,
                'cabang_asal_id' => $request->cabang_asal_id,
                'cabang_tujuan_id' => $request->cabang_tujuan_id,
                'qty' => $qty,
                'tanggal' => $request->tanggal ?: now()->toDateString(),
                'keterangan' => trim((string) $request->keterangan) ?: null,
                'user_id' => $user->id,
            ]);

            $cabangAsal = Cabang::find($request->cabang_asal_id);
            $cabangTujuan = Cabang::find($request->cabang_tujuan_id);
            $catatanTambahan = $mutasi->keterangan ? " - {$mutasi->keterangan}" : '';

            // 6. Catat 2 kartu stok (keluar di asal, masuk di tujuan)
            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $request->cabang_asal_id,
                'voucher_id' => $request->voucher_id,
                'jenis' => 'keluar',
                'qty' => $qty,
                'keterangan' => "Mutasi stok ke {$cabangTujuan?->nama_cabang} ({$kodeMutasi}){$catatanTambahan}",
                'user_id' => $user->id,
            ]);

            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $request->cabang_tujuan_id,
                'voucher_id' => $request->voucher_id,
                'jenis' => 'masuk',
                'qty' => $qty,
                'keterangan' => "Mutasi stok dari {$cabangAsal?->nama_cabang} ({$kodeMutasi}){$catatanTambahan}",
                'user_id' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('mutasi_stok.index')
                ->with('success', "Mutasi stok {$kodeMutasi} berhasil diproses.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses mutasi stok: ' . $e->getMessage());
        }
    }

    public function destroy(MutasiStok $mutasiStok)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        abort_if($mutasiStok->tenant_id !== $tenantId, 403);

        DB::beginTransaction();

        try {
            $qty = (int) $mutasiStok->qty;

            // Pastikan stok di cabang tujuan masih cukup untuk ditarik kembali
            $produkTujuan = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $mutasiStok->cabang_tujuan_id)
                ->where('voucher_id', $mutasiStok->voucher_id)
                ->lockForUpdate()
                ->first();

            if (!$produkTujuan || $produkTujuan->stok < $qty) {
                DB::rollBack();

                return back()->with('error', 'Mutasi tidak dapat dibatalkan karena sebagian stok di cabang tujuan sudah terjual.');
            }

            $produkTujuan->decrement('stok', $qty);

            $produkAsal = ProdukKonter::firstOrCreate(
                [
                    'tenant_id' => $tenantId,
                    'cabang_id' => $mutasiStok->cabang_asal_id,
                    'voucher_id' => $mutasiStok->voucher_id,
                ],
                [
                    'stok' => 0,
                    'keterangan' => null,
                ]
            );
            $produkAsal = ProdukKonter::whereKey($produkAsal->id)->lockForUpdate()->first();
            $produkAsal->increment('stok', $qty);

            $cabangAsal = Cabang::find($mutasiStok->cabang_asal_id);
            $cabangTujuan = Cabang::find($mutasiStok->cabang_tujuan_id);

            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $mutasiStok->cabang_tujuan_id,
                'voucher_id' => $mutasiStok->voucher_id,
                'jenis' => 'keluar',
                'qty' => $qty,
                'keterangan' => "Pembatalan mutasi {$mutasiStok->kode_mutasi} (kembali ke {$cabangAsal?->nama_cabang})",
                'user_id' => $user->id,
            ]);

            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $mutasiStok->cabang_asal_id,
                'voucher_id' => $mutasiStok->voucher_id,
                'jenis' => 'masuk',
                'qty' => $qty,
                'keterangan' => "Pengembalian pembatalan mutasi {$mutasiStok->kode_mutasi} dari {$cabangTujuan?->nama_cabang}",
                'user_id' => $user->id,
            ]);

            $kode = $mutasiStok->kode_mutasi;
            $mutasiStok->delete();

            DB::commit();

            return redirect()->route('mutasi_stok.index')
                ->with('success', "Mutasi stok {$kode} berhasil dibatalkan dan stok dikembalikan.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membatalkan mutasi: ' . $e->getMessage());
        }
    }
}