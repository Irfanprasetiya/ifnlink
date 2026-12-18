<?php

namespace App\Http\Controllers;

use App\Models\AkunPengeluaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AkunPengeluaranController extends Controller
{
    public function index()
    {
        $tenantId = Auth::user()->tenant_id;

        $akunPengeluarans = AkunPengeluaran::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN tenant_id IS NULL THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_akun', 'asc')
            ->get();

        return view('data_master.akun_pengeluaran.index', compact('akunPengeluarans'));
    }

    public function store(Request $request)
    {
        $tenantId = Auth::user()->tenant_id;

        $request->merge([
            'nama_akun' => trim((string) $request->nama_akun),
        ]);

        // Cek case-insensitive terhadap nama akun master
        $masterNames = ['pdam', 'listrik', 'internet'];
        $isMasterDb = AkunPengeluaran::whereNull('tenant_id')
            ->whereRaw('LOWER(TRIM(nama_akun)) = ?', [strtolower($request->nama_akun)])
            ->exists();

        if (in_array(strtolower($request->nama_akun), $masterNames) || $isMasterDb) {
            return back()->with('error', 'Akun "' . $request->nama_akun . '" adalah data master dan tidak dapat dibuat ulang.')
                ->withInput();
        }

        $request->validate([
            'nama_akun' => [
                'required',
                'string',
                'max:255',
                Rule::unique('akun_pengeluarans', 'nama_akun')->where(fn($q) => $q->where('tenant_id', $tenantId)),
            ],
            'keterangan' => 'nullable|string|max:255',
        ]);

        AkunPengeluaran::create([
            'tenant_id' => $tenantId,
            'nama_akun' => $request->nama_akun,
            'keterangan' => $request->keterangan ?: '-',
            'datetime' => now(),
        ]);

        return redirect()->route('data_master.akun_pengeluaran.index')
            ->with('success', 'Akun pengeluaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant_id;

        $akun = AkunPengeluaran::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })->findOrFail($id);

        if (is_null($akun->tenant_id)) {
            return back()->with('error', 'Akun "' . $akun->nama_akun . '" adalah data master dan tidak dapat diubah.');
        }

        $request->merge([
            'nama_akun' => trim((string) $request->nama_akun),
        ]);

        $masterNames = ['pdam', 'listrik', 'internet'];
        if (in_array(strtolower($request->nama_akun), $masterNames)) {
            return back()->with('error', 'Nama "' . $request->nama_akun . '" hanya untuk data master.')
                ->withInput();
        }

        $request->validate([
            'nama_akun' => [
                'required',
                'string',
                'max:255',
                Rule::unique('akun_pengeluarans', 'nama_akun')
                    ->where(fn($q) => $q->where('tenant_id', $tenantId))
                    ->ignore($akun->id),
            ],
            'keterangan' => 'nullable|string|max:255',
        ]);

        $akun->update([
            'nama_akun' => $request->nama_akun,
            'keterangan' => $request->keterangan ?: '-',
        ]);

        return redirect()->route('data_master.akun_pengeluaran.index')
            ->with('success', 'Akun pengeluaran berhasil diupdate.');
    }

    public function destroy($id)
    {
        $tenantId = Auth::user()->tenant_id;

        $akun = AkunPengeluaran::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })->findOrFail($id);

        if (is_null($akun->tenant_id)) {
            return back()->with('error', 'Akun "' . $akun->nama_akun . '" adalah data master dan tidak dapat dihapus.');
        }

        try {
            $akun->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Akun pengeluaran tidak dapat dihapus karena masih digunakan dalam riwayat pengeluaran.');
        }

        return redirect()->route('data_master.akun_pengeluaran.index')
            ->with('success', 'Akun pengeluaran berhasil dihapus.');
    }
}