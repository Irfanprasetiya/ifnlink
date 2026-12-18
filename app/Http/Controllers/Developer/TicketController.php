<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    private function authorizeDeveloper(): void
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'developer') {
            abort(403, 'Akses ditolak: Halaman ini khusus Developer.');
        }
    }

    public function index(Request $request)
    {
        $this->authorizeDeveloper();

        $tenantKey = (new Tenant)->getKeyName();

        $query = Ticket::with([
            "tenant:{$tenantKey},nama_toko",
            'user:id,name,username,role',
        ])
            ->latest();

        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }

        if ($request->filled('status') && in_array($request->status, ['menunggu', 'diproses', 'selesai'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori') && in_array($request->kategori, ['bug', 'selisih_data', 'request_fitur', 'lainnya'], true)) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $search = trim($request->q);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhere('halaman', 'like', "%{$search}%");
            });
        }

        $tickets = $query->paginate(12)->withQueryString();
        $tenants = Tenant::select($tenantKey, 'nama_toko')->orderBy('nama_toko')->get();

        $stats = [
            'total' => Ticket::count(),
            'menunggu' => Ticket::where('status', 'menunggu')->count(),
            'diproses' => Ticket::where('status', 'diproses')->count(),
            'selesai' => Ticket::where('status', 'selesai')->count(),
        ];

        return view('developer.bantuan.index', compact('tickets', 'tenants', 'stats'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $this->authorizeDeveloper();

        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
            'balasan_admin' => 'nullable|string|max:3000',
        ], [
            'status.required' => 'Status tiket wajib dipilih.',
            'balasan_admin.max' => 'Balasan maksimal 3000 karakter.',
        ]);

        try {
            $balasan = trim((string) ($validated['balasan_admin'] ?? ''));

            $ticket->update([
                'status' => $validated['status'],
                'balasan_admin' => $balasan !== '' ? $balasan : null,
                'dibalas_pada' => $balasan !== '' ? now() : $ticket->dibalas_pada,
            ]);

            return back()->with('success', "Tiket #{$ticket->id} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal memperbarui status atau balasan tiket.');
        }
    }

    public function destroy(Ticket $ticket)
    {
        $this->authorizeDeveloper();

        try {
            if (!empty($ticket->lampiran)) {
                Storage::disk('public')->delete($ticket->lampiran);
            }

            $ticket->delete();

            return back()->with('success', 'Tiket berhasil dihapus.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal menghapus tiket.');
        }
    }
}