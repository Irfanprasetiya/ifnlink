<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Cabang;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class UserRegisterController extends Controller
{
    /**
     * Tampilkan form registrasi dengan daftar cabang milik tenant yang login
     */
    public function create(): View
    {
        if (!auth()->check()) {
            abort(403);
        }

        $tenantId = auth()->user()->tenant_id;

        // Ambil cabang milik tenant ATAU data master (tenant_id NULL)
        $cabangs = Cabang::where(function ($query) use ($tenantId) {
            $query->where('tenant_id', $tenantId)
                ->orWhereNull('tenant_id');
        })
            ->orderByRaw("CASE WHEN tenant_id IS NULL THEN 0 ELSE 1 END ASC")
            ->orderBy('nama_cabang', 'asc')
            ->get();

        return view('auth.register', compact('cabangs'));
    }

    /**
     * Simpan data user baru dengan proteksi tenant_id, cabang_id, role, dan kuota paket
     */
    public function store(Request $request): RedirectResponse
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $authUser = auth()->user();
        $tenantId = $authUser->tenant_id;

        if ($authUser->tenant && $authUser->tenant->status_langganan === 'pending') {
            return redirect()->route('checkout', $authUser->tenant->plan_id)
                ->with('info', 'Silakan selesaikan pembayaran terlebih dahulu.');
        }

        if (!$tenantId) {
            return back()->with('error', 'Akun tidak terhubung ke tenant.');
        }

        $tenant = Tenant::with('plan')->find($tenantId);

        if (!$tenant) {
            return back()->with('error', 'Tenant tidak ditemukan.');
        }

        // Cek kuota maksimal user jika diatur pada paket langganan
        $maxUsers = $tenant->plan?->max_users ?? $tenant->plan?->maksimal_user ?? null;
        if (!is_null($maxUsers)) {
            $currentUsers = User::where('tenant_id', $tenantId)
                ->where('role', '!=', 'developer')
                ->count();

            if ($currentUsers >= $maxUsers) {
                return back()->with('error', 'Kuota akun pengguna untuk paket Anda sudah penuh. Silakan upgrade paket.');
            }
        }

        // Admin biasa hanya boleh membuat role admin atau user (kasir)
        $allowedRoles = in_array($authUser->role, ['super_admin', 'admin'], true)
            ? ['super_admin', 'admin', 'user']
            : ['admin', 'user'];

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', Rule::in($allowedRoles)],
            'cabang_id' => [
                'required',
                // Kunci agar cabang hanya boleh milik tenant sendiri atau master (NULL)
                function ($attribute, $value, $fail) use ($tenantId) {
                    $exists = Cabang::where('id', $value)
                        ->where(function ($query) use ($tenantId) {
                            $query->where('tenant_id', $tenantId)
                                ->orWhereNull('tenant_id');
                        })
                        ->exists();

                    if (!$exists) {
                        $fail('Cabang yang dipilih tidak valid.');
                    }
                },
            ],
        ]);

        $newUser = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'cabang_id' => $request->cabang_id,
            'tenant_id' => $tenantId,
        ]);

        // Tandai terverifikasi karena dibuat langsung oleh admin toko tanpa registrasi email publik
        $newUser->forceFill(['email_verified_at' => now()])->save();

        ActivityLog::log('create', 'user', "Tambah user {$newUser->name} di {$tenant->nama_toko}");

        return redirect()->back()->with('success', 'User berhasil ditambahkan.');
    }
}