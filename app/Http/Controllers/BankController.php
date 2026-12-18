<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BankController extends Controller
{
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $banks = Bank::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN nama_bank = 'Kas' THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_bank', 'asc')
            ->get()
            ->map(function ($item) {
                $item->created_at_format = Carbon::parse($item->created_at)
                    ->locale('id')
                    ->translatedFormat('d F Y H:i');
                return $item;
            });

        return view('data_master.daftar_bank.index', compact('banks'));
    }

    public function store(Request $request)
    {
        $tenantId = auth()->user()->tenant_id;

        $request->merge([
            'nama_bank' => trim((string) $request->nama_bank),
        ]);

        if (strtolower($request->nama_bank) === 'kas') {
            return back()->with('error', 'Nama "Kas" sudah tersedia sebagai data master sistem.')
                ->withInput();
        }

        $request->validate([
            'nama_bank' => [
                'required',
                'string',
                'max:255',
                Rule::unique('banks', 'nama_bank')->where(fn($q) => $q->where('tenant_id', $tenantId)),
            ],
            'kategori' => 'required|in:bank,ewallet,server_pulsa',
        ]);

        Bank::create([
            'nama_bank' => $request->nama_bank,
            'kategori' => $request->kategori,
            'tenant_id' => $tenantId,
        ]);

        return back()->with('success', 'Bank berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $tenantId = auth()->user()->tenant_id;
        $bank = Bank::findOrFail($id);

        if (is_null($bank->tenant_id)) {
            return back()->with('error', 'Data master sistem tidak boleh diubah.');
        }

        if ($bank->tenant_id != $tenantId) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        $request->merge([
            'nama_bank' => trim((string) $request->nama_bank),
        ]);

        if (strtolower($request->nama_bank) === 'kas') {
            return back()->with('error', 'Nama "Kas" hanya untuk data master sistem.')
                ->withInput();
        }

        $request->validate([
            'nama_bank' => [
                'required',
                'string',
                'max:255',
                Rule::unique('banks', 'nama_bank')
                    ->where(fn($q) => $q->where('tenant_id', $tenantId))
                    ->ignore($bank->id),
            ],
            'kategori' => 'required|in:bank,ewallet,server_pulsa',
        ]);

        $bank->update($request->only('nama_bank', 'kategori'));

        return back()->with('success', 'Bank berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tenantId = auth()->user()->tenant_id;
        $bank = Bank::findOrFail($id);

        if (is_null($bank->tenant_id)) {
            return back()->with('error', 'Data master sistem tidak boleh dihapus.');
        }

        if ($bank->tenant_id != $tenantId) {
            abort(403, 'Aksi tidak diizinkan.');
        }

        try {
            $bank->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Bank tidak dapat dihapus karena masih memiliki riwayat transaksi terkait.');
        }

        return back()->with('success', 'Bank berhasil dihapus.');
    }
}