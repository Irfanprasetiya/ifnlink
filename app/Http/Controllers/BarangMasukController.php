<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Cabang;
use App\Models\ProdukKonter;
use App\Models\StokHistory;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        $query = BarangMasuk::with(['produk_konter.voucher', 'produk_konter.cabang'])
            ->where('tenant_id', $tenantId);

        if ($request->filled('cabang_id')) {
            $query->whereHas('produk_konter', function ($q) use ($request) {
                $q->where('cabang_id', $request->cabang_id);
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        } else {
            $today = Carbon::today()->toDateString();
            $query->whereDate('tanggal', $today);
            $request->merge(['tanggal' => $today]);
        }

        $barangMasuks = $query->latest()->get();

        $produkKonters = ProdukKonter::with(['voucher', 'cabang'])
            ->where('tenant_id', $tenantId)
            ->get();

        $cabangs = Cabang::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        $vouchers = Voucher::where(function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
        })->get();

        return view('barang_masuk.index', compact('barangMasuks', 'produkKonters', 'cabangs', 'vouchers'));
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
            'cabang_id' => [
                'required',
                Rule::exists((new Cabang)->getTable(), 'id')->where(function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId)->orWhereNull('tenant_id');
                }),
            ],
            'qty' => ['required', 'integer', 'min:1'],
            'tanggal' => ['nullable', 'date'],
        ]);

        DB::beginTransaction();

        try {
            // 1. Cari atau buat data stok produk pada cabang tujuan
            $produk = ProdukKonter::firstOrCreate(
                [
                    'voucher_id' => $request->voucher_id,
                    'cabang_id' => $request->cabang_id,
                    'tenant_id' => $tenantId,
                ],
                [
                    'stok' => 0,
                    'keterangan' => null,
                ]
            );

            // Kunci baris produk selama transaksi untuk mencegah race condition
            $produk = ProdukKonter::whereKey($produk->id)->lockForUpdate()->first();
            $produk->increment('stok', $request->qty);

            // 2. Catat transaksi barang masuk
            BarangMasuk::create([
                'produk_konter_id' => $produk->id,
                'qty' => $request->qty,
                'tanggal' => $request->tanggal ?: now()->toDateString(),
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
            ]);

            // 3. Catat mutasi ke kartu stok
            StokHistory::create([
                'tenant_id' => $tenantId,
                'cabang_id' => $request->cabang_id,
                'voucher_id' => $request->voucher_id,
                'jenis' => 'masuk',
                'qty' => $request->qty,
                'keterangan' => 'Barang masuk',
                'user_id' => $user->id,
            ]);

            DB::commit();

            return redirect()->route('barang_masuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menyimpan barang masuk: ' . $e->getMessage());
        }
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        abort_if($barangMasuk->tenant_id !== $tenantId, 403);

        $request->validate([
            'produk_konter_id' => [
                'required',
                Rule::exists((new ProdukKonter)->getTable(), 'id')->where('tenant_id', $tenantId),
            ],
            'qty' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
        ]);

        DB::beginTransaction();

        try {
            $qtyLama = (int) $barangMasuk->qty;
            $qtyBaru = (int) $request->qty;
            $produkLamaId = (int) $barangMasuk->produk_konter_id;
            $produkBaruId = (int) $request->produk_konter_id;

            if ($produkLamaId === $produkBaruId) {
                // Produk & cabang tetap sama, hitung selisih qty saja
                $produk = ProdukKonter::whereKey($produkLamaId)->lockForUpdate()->firstOrFail();
                $selisih = $qtyBaru - $qtyLama;

                if ($selisih < 0 && $produk->stok < abs($selisih)) {
                    DB::rollBack();

                    return back()->with('error', "Stok saat ini ({$produk->stok}) tidak mencukupi untuk dikurangi sebesar " . abs($selisih) . '.');
                }

                if ($selisih > 0) {
                    $produk->increment('stok', $selisih);
                    StokHistory::create([
                        'tenant_id' => $tenantId,
                        'cabang_id' => $produk->cabang_id,
                        'voucher_id' => $produk->voucher_id,
                        'jenis' => 'masuk',
                        'qty' => $selisih,
                        'keterangan' => "Penyesuaian edit barang masuk (+{$selisih})",
                        'user_id' => $user->id,
                    ]);
                } elseif ($selisih < 0) {
                    $kurang = abs($selisih);
                    $produk->decrement('stok', $kurang);
                    StokHistory::create([
                        'tenant_id' => $tenantId,
                        'cabang_id' => $produk->cabang_id,
                        'voucher_id' => $produk->voucher_id,
                        'jenis' => 'keluar',
                        'qty' => $kurang,
                        'keterangan' => "Penyesuaian edit barang masuk (-{$kurang})",
                        'user_id' => $user->id,
                    ]);
                }
            } else {
                // Produk atau cabang dipindah: tarik stok lama & tambah ke produk baru
                $produkLama = ProdukKonter::whereKey($produkLamaId)->lockForUpdate()->firstOrFail();

                if ($produkLama->stok < $qtyLama) {
                    DB::rollBack();

                    return back()->with('error', "Stok produk sebelumnya ({$produkLama->stok}) sudah terpakai dan tidak bisa ditarik sebesar {$qtyLama}.");
                }

                $produkLama->decrement('stok', $qtyLama);
                StokHistory::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $produkLama->cabang_id,
                    'voucher_id' => $produkLama->voucher_id,
                    'jenis' => 'keluar',
                    'qty' => $qtyLama,
                    'keterangan' => 'Pemindahan item barang masuk',
                    'user_id' => $user->id,
                ]);

                $produkBaru = ProdukKonter::whereKey($produkBaruId)->lockForUpdate()->firstOrFail();
                $produkBaru->increment('stok', $qtyBaru);
                StokHistory::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $produkBaru->cabang_id,
                    'voucher_id' => $produkBaru->voucher_id,
                    'jenis' => 'masuk',
                    'qty' => $qtyBaru,
                    'keterangan' => 'Barang masuk (hasil pemindahan)',
                    'user_id' => $user->id,
                ]);
            }

            $barangMasuk->update([
                'produk_konter_id' => $produkBaruId,
                'qty' => $qtyBaru,
                'tanggal' => $request->tanggal,
            ]);

            DB::commit();

            return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;

        abort_if($barangMasuk->tenant_id !== $tenantId, 403);

        DB::beginTransaction();

        try {
            $produk = ProdukKonter::whereKey($barangMasuk->produk_konter_id)->lockForUpdate()->first();

            if ($produk) {
                if ($produk->stok < $barangMasuk->qty) {
                    DB::rollBack();

                    return back()->with('error', "Gagal menghapus: stok saat ini ({$produk->stok}) lebih kecil dari qty barang masuk ({$barangMasuk->qty}) karena sebagian sudah terjual.");
                }

                $produk->decrement('stok', $barangMasuk->qty);

                StokHistory::create([
                    'tenant_id' => $tenantId,
                    'cabang_id' => $produk->cabang_id,
                    'voucher_id' => $produk->voucher_id,
                    'jenis' => 'keluar',
                    'qty' => $barangMasuk->qty,
                    'keterangan' => 'Pembatalan / hapus data barang masuk',
                    'user_id' => $user->id,
                ]);
            }

            $barangMasuk->delete();

            DB::commit();

            return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil dihapus dan stok telah disesuaikan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}