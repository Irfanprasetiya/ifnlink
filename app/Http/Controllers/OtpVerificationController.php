<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OtpVerificationController extends Controller
{
    /**
     * Masa berlaku OTP (menit) dan jeda kirim ulang (detik).
     */
    private const OTP_EXPIRE_MINUTES = 5;
    private const OTP_COOLDOWN_SECONDS = 60;

    /**
     * Tampilkan halaman input kode OTP.
     */
    public function show(Request $request)
    {
        $user = $request->user();
        $tenant = $user->tenant;

        if ($user->hasVerifiedEmail()) {
            session()->forget('from_pending_dashboard');
            return $this->redirectAfterVerified($tenant);
        }

        return view('auth.verify-otp', [
            'email' => $tenant?->email ?? '-',
            'cooldownSeconds' => $this->getRemainingCooldown($user),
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

        // Cek masa berlaku OTP (5 menit) terlebih dahulu
        if (!$user->otp_expires_at || now()->greaterThan($user->otp_expires_at)) {
            $user->forceFill([
                'otp_code' => null,
                'otp_expires_at' => null,
            ])->save();

            return back()->withErrors([
                'otp' => 'Kode OTP sudah kedaluwarsa. Silakan klik kirim ulang kode baru.',
            ]);
        }

        // Cek kecocokan kode OTP
        if (!$user->otp_code || !hash_equals((string) $user->otp_code, (string) $request->otp)) {
            return back()->withErrors([
                'otp' => 'Kode OTP yang Anda masukkan salah.',
            ]);
        }

        // Tandai email terverifikasi & bersihkan data OTP
        $user->forceFill([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();

        session()->forget('from_pending_dashboard');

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
            session()->forget('from_pending_dashboard');
            return $this->redirectAfterVerified($tenant);
        }

        if (!$tenant || empty($tenant->email)) {
            return back()->with('error', 'Alamat email toko tidak ditemukan.');
        }

        // Proteksi cooldown 60 detik di sisi backend
        $remaining = $this->getRemainingCooldown($user);
        if ($remaining > 0) {
            return back()->with('error', "Tunggu {$remaining} detik sebelum meminta kode OTP baru.");
        }

        $otp = (string) random_int(100000, 999999);

        // Kirim email dulu sebelum menimpa OTP lama di database
        try {
            Mail::to($tenant->email)->send(new OtpVerificationMail($otp));
        } catch (\Throwable $e) {
            Log::error('Gagal kirim ulang OTP: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim ulang kode OTP. Silakan coba beberapa saat lagi.');
        }

        $user->forceFill([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(self::OTP_EXPIRE_MINUTES),
        ])->save();

        return back()->with('status', 'Kode OTP baru telah dikirim ke ' . $tenant->email);
    }

    /**
     * Hitung sisa waktu tunggu (detik) sebelum user boleh resend OTP.
     */
    private function getRemainingCooldown($user): int
    {
        if (!$user->otp_expires_at) {
            return 0;
        }

        $sentAt = Carbon::parse($user->otp_expires_at)->subMinutes(self::OTP_EXPIRE_MINUTES);
        $cooldownEnd = $sentAt->copy()->addSeconds(self::OTP_COOLDOWN_SECONDS);

        return max(0, (int) now()->diffInSeconds($cooldownEnd, false));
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

        // Fallback jika plan_id kosong/null
        if (!$tenant->plan_id) {
            return redirect()->route('landing.pricing')
                ->with('info', 'Email berhasil diverifikasi. Silakan pilih paket terlebih dahulu.');
        }

        // Paket Berbayar (status pending -> lanjut ke checkout Midtrans)
        session(['pending_tenant_id' => $tenant->id_tenant]);

        return redirect()->route('checkout', $tenant->plan_id)
            ->with('info', 'Email berhasil diverifikasi. Silakan selesaikan pembayaran.');
    }
}
