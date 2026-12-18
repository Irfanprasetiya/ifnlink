<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Cabang;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $query = BarangKeluar::with(['produk_konter.voucher', 'produk_konter.cabang', 'user'])
            ->where('tenant_id', $tenantId);

        if ($request->filled('cabang_id')) {
            $query->whereHas('produk_konter', function ($q) use ($request) {
                $q->where('cabang_id', $request->cabang_id);
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $today = Carbon::today()->toDateString();
            $query->whereDate('tanggal', $today);
            $request->merge(['tanggal' => $today]);
        }

        $barangKeluars = $query->latest()->get();

        $cabangs = Cabang::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        $vouchers = Voucher::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        $stokMap = ProdukKonter::where('tenant_id', $tenantId)
            ->get()
            ->mapWithKeys(fn($item) => ["{$item->cabang_id}_{$item->voucher_id}" => (int) $item->stok]);

        $kategoriList = BarangKeluar::KATEGORI_LIST;

        return view('barang_keluar.index', compact(
            'barangKeluars',
            'cabangs',
            'vouchers',
            'stokMap',
            'kategoriList'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $request->validate([
            'cabang_id' => [
                'required',
                Rule::exists((new Cabang)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'voucher_id' => [
                'required',
                Rule::exists((new Voucher)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'kategori' => ['required', Rule::in(array_keys(BarangKeluar::KATEGORI_LIST))],
            'qty' => ['required', 'integer', 'min:1'],
            'tanggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::beginTransaction();

        try {
            $qty = (int) $request->qty;

            // 1. Kunci stok produk pada cabang yang dipilih
            $produk = ProdukKonter::where('tenant_id', $tenantId)
                ->where('cabang_id', $request->cabang_id)
                ->where('voucher_id', $request->voucher_id)
                ->lockForUpdate()
                ->first();

            $stokSaatIni = $produk?->stok ?? 0;
            if (!$produk || $stokSaatIni < $qty) {
                DB::rollBack();

                return back()->with('error', "Stok produk di cabang tersebut tidak mencukupi (tersedia: {$stokSaatIni}).");
            }

            // 2. Kurangi stok aktif cabang
            $produk->decrement('stok', $qty);

            // 3. Generate kode barang keluar (contoh: BKL-20261208-0001)
            $prefix = 'BKL-' . now()->format('Ymd') . '-';
            $lastRecord = BarangKeluar::where('tenant_id', $tenantId)
                ->where('kode_keluar', 'like', $prefix . '%')
                ->latest('id')
                ->first();
            $nextSeq = $lastRecord ? ((int) substr($lastRecord->kode_keluar, -4)) + 1 : 1;
            $kodeKeluar = $prefix . str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

            // 4. Simpan transaksi barang keluar
            $barangKeluar = BarangKeluar::create([
                'kode_keluar' => $kodeKeluar,
                'tenant_id' => $tenantId,
                'produk_konter_id' => $produk->id,
                'kategori' => $request->kategori,
                'qty' => $qty,
                'tanggal' => $request->tanggal ?: now()->toDateString(),
                'keterangan' => trim((string) $request->keterangan) ?: null,
                'user_id' => $user->id,
            ]);

            // 5. Catat mutasi ke kartu stok
            $labelKategori = BarangKeluar::KATEGORI_LIST[$request->kategori] ?? $request->kategori;
            $catatanTambahan = $barangKeluar->keterangan ? " - {$barangKeluar->keterangan}" : '';

            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $request->cabang_id,
                'voucher_id' => $request->voucher_id,
                'jenis' => 'keluar',
                'qty' => $qty,
                'keterangan' => "Barang keluar: {$labelKategori} ({$kodeKeluar}){$catatanTambahan}",
                'user_id' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('barang_keluar.index')
                ->with('success', "Barang keluar {$kodeKeluar} berhasil dicatat dan stok telah dikurangi.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal mencatat barang keluar: ' . $e->getMessage());
        }
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        abort_if($barangKeluar->tenant_id !== $tenantId, 403);

        DB::beginTransaction();

        try {
            $qty = (int) $barangKeluar->qty;
            $produk = ProdukKonter::whereKey($barangKeluar->produk_konter_id)
                ->lockForUpdate()
                ->first();

            if ($produk) {
                $produk->increment('stok', $qty);

                StokHistory::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $produk->cabang_id,
                    'voucher_id' => $produk->voucher_id,
                    'jenis' => 'masuk',
                    'qty' => $qty,
                    'keterangan' => "Pembatalan barang keluar {$barangKeluar->kode_keluar} (stok dikembalikan)",
                    'user_id' => $user->id,
                ]);
            }

            $kode = $barangKeluar->kode_keluar;
            $barangKeluar->delete();

            DB::commit();

            return redirect()->route('barang_keluar.index')
                ->with('success', "Data barang keluar {$kode} dibatalkan dan stok dikembalikan.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal membatalkan data barang keluar: ' . $e->getMessage());
        }
    }
}