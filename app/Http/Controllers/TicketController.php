<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    private function isManager($user): bool
    {
        return in_array($user->role, ['super_admin', 'admin'], true);
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $isManager = $this->isManager($user);

        $baseQuery = Ticket::where('tenant_id', $user->tenant_id);

        if (!$isManager) {
            $baseQuery->where('user_id', $user->id);
        }

        $query = (clone $baseQuery)
            ->with('user:id,name,username,role')
            ->latest();

        if ($request->filled('status') && in_array($request->status, ['menunggu', 'diproses', 'selesai'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && in_array($request->kategori, ['bug', 'selisih_data', 'request_fitur', 'lainnya'], true)) {
            $query->where('kategori', $request->kategori);
        }

        $tickets = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'menunggu' => (clone $baseQuery)->where('status', 'menunggu')->count(),
            'diproses' => (clone $baseQuery)->where('status', 'diproses')->count(),
            'selesai' => (clone $baseQuery)->where('status', 'selesai')->count(),
        ];

        return view('bantuan.index', compact('tickets', 'stats'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'kategori' => 'required|in:bug,selisih_data,request_fitur,lainnya',
            'judul' => 'required|string|max:150',
            'halaman' => 'nullable|string|max:100',
            'deskripsi' => 'required|string|max:3000',
            'lampiran' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'kategori.required' => 'Pilih jenis masukan atau kendala terlebih dahulu.',
            'judul.required' => 'Ringkasan judul wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'deskripsi.required' => 'Detail kendala atau usulan fitur wajib diisi.',
            'lampiran.image' => 'Lampiran harus berupa file gambar.',
            'lampiran.mimes' => 'Format gambar yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'lampiran.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $lampiranPath = null;

        try {
            if ($request->hasFile('lampiran')) {
                $lampiranPath = $request->file('lampiran')->store("tickets/tenant_{$user->tenant_id}", 'public');
            }

            Ticket::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'kategori' => $validated['kategori'],
                'judul' => $validated['judul'],
                'halaman' => $validated['halaman'] ?? null,
                'deskripsi' => $validated['deskripsi'],
                'lampiran' => $lampiranPath,
                'status' => 'menunggu',
            ]);

            return redirect()
                ->route('bantuan.index')
                ->with('success', 'Laporan berhasil dikirim. Tim Omzetly akan segera menindaklanjuti.');
        } catch (\Throwable $e) {
            if (!empty($lampiranPath)) {
                Storage::disk('public')->delete($lampiranPath);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal mengirim laporan. Silakan coba beberapa saat lagi.');
        }
    }
}