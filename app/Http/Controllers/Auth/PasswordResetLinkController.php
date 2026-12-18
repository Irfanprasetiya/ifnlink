<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PasswordResetLinkController extends Controller
{
    public function create()
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request)
    {
        $request->validate([
            'login' => 'required|string|max:150',
        ]);

        $login = Str::lower(trim($request->input('login')));

        // 1. Cari user berdasarkan username (case-insensitive)
        $user = User::whereRaw('LOWER(username) = ?', [$login])->first();

        // 2. Jika tidak ketemu, cari lewat email tenant
        if (!$user) {
            $tenant = Tenant::whereRaw('LOWER(email) = ?', [$login])->first();

            if ($tenant) {
                $user = User::where('tenant_id', $tenant->id_tenant)
                    ->where('role', 'super_admin')
                    ->first()
                    ?? User::where('tenant_id', $tenant->id_tenant)->first();
            }
        }

        // Di local tetap beri feedback jelas; di production pakai pesan seragam
        if (!$user) {
            if (app()->environment('local')) {
                return back()->with('error', 'Username atau email tidak terdaftar.');
            }

            return back()->with('status', 'Jika akun terdaftar, link reset password telah dikirim ke email pemilik toko.');
        }

        // Generate & simpan token ter-hash
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->username],
            [
                'token' => Hash::make($token),
                'created_at' => now(),
            ]
        );

        $resetLink = url('/reset-password/' . $token . '?username=' . urlencode($user->username));

        // Mode Local: tampilkan link langsung untuk testing
        if (app()->environment('local')) {
            return back()->with([
                'status' => 'Link reset berhasil dibuat!',
                'reset_link' => $resetLink,
                'user_info' => "User: {$user->name} (Username: {$user->username})",
            ]);
        }

        // Mode Production: kirim email ke email tenant
        $tenant = $user->tenant ?? Tenant::where('id_tenant', $user->tenant_id)->first();
        $email = $tenant->email ?? null;

        if (!$email) {
            Log::warning('Password reset gagal: tenant tidak memiliki email', [
                'user_id' => $user->id,
                'tenant_id' => $user->tenant_id,
            ]);
            return back()->with('error', 'Email pemilik toko belum diatur. Hubungi admin untuk reset manual.');
        }

        try {
            $body = "Halo {$user->name},\n\n"
                . "Kami menerima permintaan reset password untuk akun Omzetly.id (Username: {$user->username}).\n"
                . "Klik tautan berikut untuk membuat password baru (berlaku 60 menit):\n\n"
                . "{$resetLink}\n\n"
                . "Jika Anda tidak merasa meminta reset password, abaikan email ini.";

            Mail::raw($body, function ($message) use ($email) {
                $message->to($email)->subject('Reset Password - Omzetly.id');
            });

            return back()->with('status', 'Jika akun terdaftar, link reset password telah dikirim ke email pemilik toko.');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email reset password', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Gagal mengirim email reset password. Coba lagi beberapa saat.');
        }
    }
}