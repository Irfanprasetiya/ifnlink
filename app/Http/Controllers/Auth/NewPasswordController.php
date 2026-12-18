<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class NewPasswordController extends Controller
{
    public function create(Request $request, $token)
    {
        $username = trim((string) $request->query('username'));
        $email = null;
        $namaToko = null;

        if ($username !== '') {
            $user = User::where('username', $username)->first();

            if ($user && $user->tenant_id) {
                $tenant = Tenant::where('id_tenant', $user->tenant_id)->first();
                $namaToko = $tenant?->nama_toko;
                $email = $tenant?->email;
            }
        }

        return view('auth.reset-password', compact('token', 'username', 'email', 'namaToko'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'username' => 'required|string|exists:users,username',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('username', trim($request->username))->first();

        if (!$user) {
            return back()->with('error', 'Akun tidak ditemukan.');
        }

        // Cari token berdasarkan username (sesuai yang disimpan oleh PasswordResetLinkController)
        $resetToken = DB::table('password_reset_tokens')
            ->where('email', $user->username)
            ->first();

        if (!$resetToken) {
            return back()->with('error', 'Token reset tidak valid atau sudah digunakan.');
        }

        // Bandingkan token plain text dengan hash di database
        if (!Hash::check($request->token, $resetToken->token)) {
            return back()->with('error', 'Token reset tidak valid.');
        }

        // Cek masa berlaku token (60 menit)
        $tokenCreatedAt = Carbon::parse($resetToken->created_at);
        if ($tokenCreatedAt->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')
                ->where('email', $user->username)
                ->delete();

            return back()->with('error', 'Link reset password sudah kedaluwarsa. Silakan minta link baru.');
        }

        // Update password & hapus token dalam satu transaksi
        DB::transaction(function () use ($user, $request) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            DB::table('password_reset_tokens')
                ->where('email', $user->username)
                ->delete();
        });

        Log::info('Password berhasil direset', ['username' => $user->username]);

        return redirect()->route('login')
            ->with('status', 'Password berhasil direset. Silakan masuk dengan password baru.');
    }
}