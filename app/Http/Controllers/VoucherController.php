<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class VoucherController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Voucher::with('kategori')
            ->where(function ($q) use ($user) {
                $q->where('tenant_id', $user->tenant_id)
                    ->orWhereNull('tenant_id');
            });

        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('jenis_produk')) {
            $query->where('jenis_produk', $request->jenis_produk);
        }

        $vouchers = $query->orderBy('id', 'desc')->get();

        $kategoris = Kategori::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)
                ->orWhereNull('tenant_id');
        })->get();

        return view('data_master.vouchers.index', compact('vouchers', 'kategoris'));
    }

    public function create()
    {
        $user = Auth::user();

        $kategoris = Kategori::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)
                ->orWhereNull('tenant_id');
        })->get();

        return view('data_master.vouchers.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // ✅ Sanitasi format ribuan di backend
        $request->merge([
            'harga_beli' => $request->filled('harga_beli') ? preg_replace('/\D/', '', (string) $request->harga_beli) : null,
            'harga_jual' => $request->filled('harga_jual') ? preg_replace('/\D/', '', (string) $request->harga_jual) : null,
        ]);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'kategori_id' => [
                'required',
                Rule::exists('kategoris', 'id')->where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
                }),
            ],
            'jenis_produk' => 'required|in:reguler,voucher_kosongan,voucher_jadi',
            'keterangan' => 'nullable|string|max:255',
        ]);

        Voucher::create([
            'nama_produk' => $request->nama_produk,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'kategori_id' => $request->kategori_id,
            'jenis_produk' => $request->jenis_produk,
            'keterangan' => $request->keterangan ?? '-',
            'tenant_id' => $user->tenant_id,
        ]);

        return redirect()->route('data_master.vouchers.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Voucher $voucher)
    {
        $user = Auth::user();

        // ✅ Cegah akses edit ke produk milik tenant lain maupun master sistem
        if ($voucher->tenant_id === null) {
            return back()->with('error', 'Data master bawaan sistem tidak dapat diubah.');
        }

        if ($voucher->tenant_id !== $user->tenant_id) {
            abort(404);
        }

        $kategoris = Kategori::where(function ($q) use ($user) {
            $q->where('tenant_id', $user->tenant_id)
                ->orWhereNull('tenant_id');
        })->get();

        return view('data_master.vouchers.edit', compact('voucher', 'kategoris'));
    }

    public function update(Request $request, Voucher $voucher)
    {
        $user = Auth::user();

        if ($voucher->tenant_id === null) {
            return back()->with('error', 'Data master bawaan sistem tidak dapat diubah.');
        }

        if ($voucher->tenant_id !== $user->tenant_id) {
            abort(404);
        }

        // ✅ Sanitasi format ribuan di backend
        $request->merge([
            'harga_beli' => $request->filled('harga_beli') ? preg_replace('/\D/', '', (string) $request->harga_beli) : null,
            'harga_jual' => $request->filled('harga_jual') ? preg_replace('/\D/', '', (string) $request->harga_jual) : null,
        ]);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'kategori_id' => [
                'required',
                Rule::exists('kategoris', 'id')->where(function ($q) use ($user) {
                    $q->where('tenant_id', $user->tenant_id)->orWhereNull('tenant_id');
                }),
            ],
            'jenis_produk' => 'required|in:reguler,voucher_kosongan,voucher_jadi',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $voucher->update([
            'nama_produk' => $request->nama_produk,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'kategori_id' => $request->kategori_id,
            'jenis_produk' => $request->jenis_produk,
            'keterangan' => $request->keterangan ?? '-',
        ]);

        return redirect()->route('data_master.vouchers.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Voucher $voucher)
    {
        $user = Auth::user();

        if ($voucher->tenant_id === null) {
            return back()->with('error', 'Data master bawaan sistem tidak dapat dihapus.');
        }

        if ($voucher->tenant_id !== $user->tenant_id) {
            abort(404);
        }

        $voucher->delete();
        return redirect()->route('data_master.vouchers.index')->with('success', 'Produk berhasil dihapus.');
    }
}