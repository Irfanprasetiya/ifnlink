<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class OtpVerificationController extends Controller
{
    /**
     * Tampilkan halaman input kode OTP.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $tenant = $user->tenant;

        if ($user->hasVerifiedEmail()) {
            return $this->redirectAfterVerified($tenant);
        }

        // Hitung sisa waktu tunggu 60 detik dari waktu OTP terakhir dikirim
        $cooldownSeconds = 0;
        if ($user->otp_expires_at) {
            $cooldownEnd = Carbon::parse($user->otp_expires_at)->timestamp - 240; // 300 detik (5 menit) - 60 detik
            $cooldownSeconds = max(0, $cooldownEnd - now()->timestamp);
        }

        return view('auth.verify-otp', [
            'email' => $tenant?->email ?? '-',
            'cooldownSeconds' => $cooldownSeconds,
        ]);
    }

    /**
     * Proses validasi 6 digit kode OTP yang diinput user.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            session()->forget('from_pending_dashboard');
            return $this->redirectAfterVerified($user->tenant);
        }

        // Cek kecocokan kode OTP
        if (!$user->otp_code || !hash_equals((string) $user->otp_code, (string) $request->otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP yang Anda masukkan salah.',
            ]);
        }

        // Cek masa berlaku OTP (5 menit)
        if (!$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan klik kirim ulang kode baru.',
            ]);
        }

        // Tandai email terverifikasi & bersihkan data OTP
        $user->forceFill([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();

        return $this->redirectAfterVerified($user->tenant);
    }

    /**
     * Kirim ulang kode OTP baru ke email tenant.
     */
    public function resend(Request $request)
    {
        $user = $request->user();
        $tenant = $user->tenant;

        if ($user->hasVerifiedEmail()) {
            return $this->redirectAfterVerified($tenant);
        }

        if (!$tenant || empty($tenant->email)) {
            return back()->with('error', 'Alamat email toko tidak ditemukan.');
        }

        $otp = (string) random_int(100000, 999999);

        $user->forceFill([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(5),
        ])->save();

        try {
            Mail::to($tenant->email)->send(new OtpVerificationMail($otp));
        } catch (\Throwable $e) {
            Log::error('Gagal kirim ulang OTP: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim ulang kode OTP. Silakan coba beberapa saat lagi.');
        }

        return back()->with('status', 'Kode OTP baru telah dikirim ke ' . $tenant->email);
    }

    /**
     * Arahkan user setelah verifikasi berhasil berdasarkan jenis paket.
     */
    private function redirectAfterVerified($tenant)
    {
        if (!$tenant) {
            return redirect('/dashboard');
        }

        // Paket Gratis (status langsung active saat register)
        if ($tenant->status_langganan === 'active') {
            return redirect('/dashboard')
                ->with('success', 'Email berhasil diverifikasi! Selamat datang di Omzetly.id.');
        }

        // Paket Berbayar (status pending -> lanjut ke checkout Midtrans)
        session(['pending_tenant_id' => $tenant->id_tenant]);

        return redirect()->route('checkout', $tenant->plan_id)
            ->with('info', 'Email berhasil diverifikasi. Silakan selesaikan pembayaran.');
    }
}