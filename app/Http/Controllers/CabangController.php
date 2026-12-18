<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CabangController extends Controller
{
    public function index()
    {
        $tenantId = Auth::user()->tenant_id;

        // Ambil data milik tenant ATAU data master (tenant_id IS NULL)
        // Diurutkan: Data Master (Gudang) dulu paling atas, sisanya sesuai abjad
        $cabangs = Cabang::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN tenant_id IS NULL THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_cabang', 'asc')
            ->get();

        return view('data_master.cabang.index', compact('cabangs'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $tenantId = $user->tenant_id;
        $tenant = $user->tenant()->with('plan')->first();

        // Cek kuota maksimal cabang jika diatur pada paket langganan
        $maxCabang = $tenant?->plan?->max_cabang ?? $tenant?->plan?->maksimal_cabang ?? null;
        if (!is_null($maxCabang)) {
            $jumlahCabang = Cabang::where('tenant_id', $tenantId)->count();
            if ($jumlahCabang >= $maxCabang) {
                return back()->with('error', 'Kuota cabang untuk paket Anda sudah mencapai batas maksimal. Silakan upgrade paket.')
                    ->withInput();
            }
        }

        $request->merge([
            'nama_cabang' => trim((string) $request->nama_cabang),
        ]);

        $request->validate([
            'nama_cabang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cabangs', 'nama_cabang')->where(fn($query) => $query->where('tenant_id', $tenantId)),
            ],
            'alamat_cabang' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Cegah buat cabang dengan nama "Gudang"
        if (strtolower($request->nama_cabang) === 'gudang') {
            return back()->with('error', 'Nama cabang "Gudang" sudah digunakan untuk Saldo Pusat.')
                ->withInput();
        }

        $data = $request->only('nama_cabang', 'alamat_cabang', 'keterangan');
        $data['tenant_id'] = $tenantId;

        if (empty($data['keterangan'])) {
            $data['keterangan'] = '-';
        }

        Cabang::create($data);

        return redirect()->route('data_master.cabang.index')
            ->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $tenantId = Auth::user()->tenant_id;

        // Cari cabang: bisa milik tenant atau data master
        $cabang = Cabang::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })->findOrFail($id);

        // Cegah edit cabang data master (tenant_id = NULL)
        if (is_null($cabang->tenant_id)) {
            return back()->with('error', 'Cabang Gudang (Saldo Pusat) adalah data master dan tidak dapat diubah.');
        }

        $request->merge([
            'nama_cabang' => trim((string) $request->nama_cabang),
        ]);

        $request->validate([
            'nama_cabang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cabangs', 'nama_cabang')
                    ->where(fn($query) => $query->where('tenant_id', $tenantId))
                    ->ignore($cabang->id),
            ],
            'alamat_cabang' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Cegah ubah nama jadi "Gudang"
        if (strtolower($request->nama_cabang) === 'gudang') {
            return back()->with('error', 'Nama cabang "Gudang" hanya untuk Saldo Pusat.')
                ->withInput();
        }

        $data = $request->only('nama_cabang', 'alamat_cabang', 'keterangan');
        if (empty($data['keterangan'])) {
            $data['keterangan'] = '-';
        }

        $cabang->update($data);

        return redirect()->route('data_master.cabang.index')
            ->with('success', 'Cabang berhasil diupdate.');
    }

    public function destroy($id)
    {
        $tenantId = Auth::user()->tenant_id;

        // Cari cabang: bisa milik tenant atau data master
        $cabang = Cabang::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })->findOrFail($id);

        // Cegah hapus data master
        if (is_null($cabang->tenant_id)) {
            return back()->with('error', 'Cabang Gudang (Saldo Pusat) adalah data master dan tidak dapat dihapus.');
        }

        // Cek apakah masih ada user di cabang ini
        if ($cabang->users()->count() > 0) {
            return back()->with('error', 'Cabang masih memiliki user. Pindahkan user terlebih dahulu.');
        }

        try {
            $cabang->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Cabang tidak dapat dihapus karena masih memiliki riwayat transaksi terkait.');
        }

        return redirect()->route('data_master.cabang.index')
            ->with('success', 'Cabang berhasil dihapus.');
    }
}