<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Cabang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TenantController extends Controller
{
    public function showRegister()
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('harga', 'asc')
            ->get();

        return view('auth.register_tenant', compact('plans'));
    }

    public function storeRegister(Request $request)
    {
        if ($request->filled('no_hp')) {
            $request->merge([
                'no_hp' => preg_replace('/\D+/', '', (string) $request->input('no_hp')),
            ]);
        }

        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'nama_pemilik' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants,email',
            'no_hp' => 'required|regex:/^[0-9]+$/|min:8|max:15',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|min:6|confirmed',
            'plan_id' => 'required|exists:plans,id',
        ], [
            'no_hp.required' => 'Nomor handphone wajib diisi.',
            'no_hp.regex' => 'Nomor handphone hanya boleh berisi angka.',
            'no_hp.min' => 'Nomor handphone minimal 8 digit.',
            'no_hp.max' => 'Nomor handphone maksimal 15 digit.',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);
        $isFree = (float) $plan->harga === 0.0;
        $otp = (string) random_int(100000, 999999);

        DB::beginTransaction();
        try {
            // 1. Simpan ke tb_tenant
            $tenant = Tenant::create([
                'nama_toko' => $validated['nama_toko'],
                'nama_pemilik' => $validated['nama_pemilik'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'plan_id' => $plan->id,
                'status_langganan' => $isFree ? 'active' : 'pending',
                'tanggal_berakhir' => $isFree ? now()->addDays(14) : null,
                'max_user' => $plan->max_user ?? ($isFree ? 3 : 10),
            ]);

            // Ambil cabang master Gudang (tenant_id NULL)
            $cabangGudang = Cabang::whereNull('tenant_id')
                ->where('nama_cabang', 'Gudang')
                ->first() ?? Cabang::whereNull('tenant_id')->first();

            // 2. Simpan ke tb_user (dilengkapi OTP & cabang Gudang)
            $user = User::create([
                'tenant_id' => $tenant->id_tenant,
                'cabang_id' => $cabangGudang?->id,
                'name' => $validated['nama_pemilik'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'role' => 'super_admin',
                'otp_code' => $otp,
                'otp_expires_at' => now()->addMinutes(5),
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal registrasi tenant: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses pendaftaran. Silakan coba lagi.');
        }

        // 3. Login-kan user & kirim OTP ke email tenant di luar transaksi DB
        Auth::login($user);
        session(['from_register' => true]);

        if (!$isFree) {
            session(['pending_tenant_id' => $tenant->id_tenant]);
        }

        try {
            Mail::to($tenant->email)->send(new OtpVerificationMail($otp));
            $statusMsg = 'Kode OTP telah dikirim ke ' . $tenant->email;
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP: ' . $e->getMessage());
            $statusMsg = 'Akun berhasil dibuat, namun pengiriman email OTP tertunda. Silakan klik kirim ulang OTP.';
        }

        return redirect()->route('verification.notice')
            ->with('status', $statusMsg);
    }
}