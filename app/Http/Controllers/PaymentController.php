<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Plan;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Generate Order ID dengan format OMZ
     */
    private function generateOrderId($tenantId)
    {
        return 'OMZ-' . $tenantId . '-' . time() . '-' . strtoupper(Str::random(6));
    }

    /**
     * Cek apakah tenant sudah bayar dalam 30 hari terakhir
     */
    private function getPembayaranAktif($tenantId)
    {
        return Pembayaran::where('tenant_id', $tenantId)
            ->where('status', 'confirmed')
            ->where('tanggal_konfirmasi', '>=', now()->subDays(30))
            ->latest('tanggal_konfirmasi')
            ->first();
    }

    /**
     * Hitung tanggal berakhir baru (sisa hari tidak hangus jika perpanjang paket sama, aktif sampai 23:59:59)
     */
    private function hitungTanggalBerakhirBaru(Tenant $tenant, $newPlanId, ?Plan $plan = null)
    {
        $endSaatIni = $tenant->tanggal_berakhir
            ? Carbon::parse($tenant->tanggal_berakhir)->endOfDay()
            : null;

        $masihAktifPaketSama = $tenant->status_langganan === 'active'
            && $tenant->plan_id == $newPlanId
            && $endSaatIni
            && $endSaatIni->isFuture();

        $baseDate = $masihAktifPaketSama ? $endSaatIni->copy() : now();
        $durasiHari = (int) ($plan?->durasi_hari ?? 30);

        return $baseDate->addDays($durasiHari)->endOfDay();
    }

    /**
     * Aktifkan langganan tenant secara aman (mendukung max_user nullable maupun NOT NULL)
     */
    private function activateTenantPlan(Tenant $tenant, ?int $newPlanId, ?Plan $plan): void
    {
        $durasiPlan = (int) ($plan?->durasi_hari ?? 30);
        $ambangAktif = max(1, $durasiPlan - 5);

        $sudahAktif = $tenant->status_langganan === 'active'
            && $tenant->plan_id == $newPlanId
            && $tenant->tanggal_berakhir
            && Carbon::parse($tenant->tanggal_berakhir)->endOfDay()->gt(now()->addDays($ambangAktif));

        if ($sudahAktif) {
            return;
        }

        $maxUserCol = collect(Schema::getColumns('tenants'))->firstWhere('name', 'max_user');
        $allowNullMaxUser = $maxUserCol['nullable'] ?? false;

        $resolvedMaxUser = $plan
            ? ($plan->max_user ?? ($allowNullMaxUser ? null : 0))
            : $tenant->max_user;

        $updatePayload = [
            'status_langganan' => 'active',
            'plan_id' => $newPlanId ?? $tenant->plan_id,
            'tanggal_berakhir' => $this->hitungTanggalBerakhirBaru($tenant, $newPlanId, $plan),
            'max_user' => $resolvedMaxUser,
        ];

        if (Schema::hasColumn('tenants', 'max_cabang')) {
            $updatePayload['max_cabang'] = $plan ? $plan->max_cabang : $tenant->max_cabang;
        }

        $tenant->update($updatePayload);
    }

    // Halaman Checkout (sebelum bayar)
    public function checkout($planId)
    {
        $plan = Plan::findOrFail($planId);

        if (!$plan->is_active || $plan->harga <= 0) {
            return redirect()->route('landing.pricing')
                ->with('error', 'Paket yang dipilih tidak tersedia untuk pembayaran online.');
        }

        $tenant = auth()->user()?->tenant;

        if (!$tenant) {
            return redirect()->route('landing.pricing')
                ->with('error', 'Akun tidak terhubung dengan data toko.');
        }

        session(['pending_tenant_id' => $tenant->id_tenant]);

        $isUpgrade = $tenant->plan_id != $planId;
        $sudahBayar = $tenant->status_langganan === 'active';
        $pembayaranAktif = $this->getPembayaranAktif($tenant->id_tenant);

        if (!$isUpgrade && $pembayaranAktif && $sudahBayar && $tenant->tanggal_berakhir && Carbon::parse($tenant->tanggal_berakhir)->endOfDay()->gt(now()->addDays(7))) {
            return redirect()->route('status.langganan')
                ->with('success', 'Pembayaran Anda sudah selesai. Akun aktif sampai '
                    . Carbon::parse($tenant->tanggal_berakhir)->locale('id')->translatedFormat('d F Y'));
        }

        $existingPayment = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($existingPayment && $existingPayment->order_id) {
            try {
                $midtransStatus = Transaction::status($existingPayment->order_id);
                $txStatus = $midtransStatus->transaction_status ?? 'pending';
                $fraudStatus = $midtransStatus->fraud_status ?? null;

                if (in_array($txStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny') {
                    return redirect()->route('payment.finish', ['order_id' => $existingPayment->order_id]);
                }

                if (in_array($txStatus, ['expire', 'cancel', 'deny', 'failure'])) {
                    $existingPayment->update([
                        'status' => $txStatus === 'expire' ? 'expired' : 'cancelled',
                        'keterangan' => 'Pembayaran ' . $txStatus . ' - Order: ' . $existingPayment->order_id,
                    ]);
                    $existingPayment = null;
                }
            } catch (\Exception $e) {
                // Jika 404 (user baru buka popup belum pilih metode), biarkan tetap pending
            }
        }

        $orderId = ($existingPayment && $existingPayment->order_id && $existingPayment->plan_id == $planId)
            ? $existingPayment->order_id
            : null;

        $existingToken = null;
        if ($orderId) {
            $existingToken = ($existingPayment->snap_token ?? null)
                ?: (session('pending_order_id') === $orderId ? session('pending_snap_token') : null);
        }

        session([
            'upgrade_plan_id' => $planId,
            'pending_order_id' => $orderId,
            'pending_snap_token' => $existingToken,
        ]);

        return view('payment.checkout', compact('plan', 'tenant', 'existingToken', 'orderId'));
    }

    // Generate Snap Token
    public function pay(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        $plan = Plan::findOrFail($request->plan_id);

        if (!$plan->is_active || $plan->harga <= 0) {
            return redirect()->route('landing.pricing')
                ->with('error', 'Paket yang dipilih tidak tersedia untuk pembayaran online.');
        }

        $tenant = auth()->user()?->tenant;

        if (!$tenant) {
            return redirect()->route('landing.pricing')
                ->with('error', 'Akun tidak terhubung dengan data toko.');
        }

        $isUpgrade = $tenant->plan_id != $plan->id;

        $pembayaranAktif = $this->getPembayaranAktif($tenant->id_tenant);
        if (!$isUpgrade && $pembayaranAktif && $tenant->status_langganan === 'active' && $tenant->tanggal_berakhir && Carbon::parse($tenant->tanggal_berakhir)->endOfDay()->gt(now()->addDays(7))) {
            return redirect()->route('status.langganan')
                ->with('success', 'Pembayaran Anda sudah selesai.');
        }

        $cancelledPayments = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('status', 'pending')
            ->get();

        foreach ($cancelledPayments as $cancelled) {
            try {
                Transaction::cancel($cancelled->order_id);
            } catch (\Exception $e) {
                // Abaikan jika transaksi di Midtrans belum dipilih metodenya / sudah kedaluwarsa
            }

            $cancelled->update([
                'status' => 'cancelled',
                'keterangan' => 'Dibatalkan - Order baru dibuat. Order lama: ' . $cancelled->order_id,
            ]);
        }

        session()->forget('pending_snap_token');
        $orderId = $this->generateOrderId($tenant->id_tenant);

        $pembayaran = Pembayaran::create([
            'tenant_id' => $tenant->id_tenant,
            'plan_id' => $plan->id,
            'order_id' => $orderId,
            'jumlah' => $plan->harga,
            'status' => 'pending',
            'metode' => 'midtrans',
            'keterangan' => 'Menunggu pembayaran - ' . $plan->nama_paket,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $plan->harga,
            ],
            'item_details' => [
                [
                    'id' => $plan->id,
                    'price' => (int) $plan->harga,
                    'quantity' => 1,
                    'name' => 'Langganan ' . $plan->nama_paket,
                ],
            ],
            'customer_details' => [
                'first_name' => $tenant->nama_pemilik,
                'email' => $tenant->email,
                'phone' => $tenant->no_hp ?? '',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            if (Schema::hasColumn('pembayarans', 'snap_token')) {
                $pembayaran->forceFill(['snap_token' => $snapToken])->save();
            }

            session([
                'pending_tenant_id' => $tenant->id_tenant,
                'pending_order_id' => $orderId,
                'pending_snap_token' => $snapToken,
                'upgrade_plan_id' => $plan->id,
            ]);

            return view('payment.pay', compact('snapToken', 'plan', 'tenant', 'orderId'));
        } catch (\Exception $e) {
            $pembayaran->update([
                'status' => 'cancelled',
                'keterangan' => 'Gagal membuat Snap Token Midtrans',
            ]);

            Log::error('Midtrans Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghubungkan ke layanan pembayaran. Silakan coba lagi.');
        }
    }

    /**
     * NOTIFICATION (Webhook Midtrans)
     */
    public function notification(Request $request)
    {
        try {
            $payload = $request->all();
            Log::info('Midtrans Notification:', $payload);

            $orderId = $payload['order_id'] ?? null;
            $transactionId = $payload['transaction_id'] ?? $orderId;
            $statusCode = $payload['status_code'] ?? null;
            $grossAmount = $payload['gross_amount'] ?? null;
            $signatureKey = $payload['signature_key'] ?? null;
            $transactionStatus = $payload['transaction_status'] ?? null;
            $paymentType = $payload['payment_type'] ?? null;
            $fraudStatus = $payload['fraud_status'] ?? null;
            $merchantId = $payload['merchant_id'] ?? null;
            $vaNumber = $payload['va_numbers'][0]['va_number'] ?? null;
            $bank = $payload['va_numbers'][0]['bank'] ?? $payload['bank'] ?? null;

            if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
                Log::warning('Notification missing required security fields', $payload);
                return response()->json(['status' => 'invalid payload'], 400);
            }

            $expectedMerchantId = config('midtrans.merchant_id');
            if ($expectedMerchantId && $merchantId && $merchantId !== $expectedMerchantId) {
                Log::warning('Invalid merchant_id', [
                    'order_id' => $orderId,
                    'received' => $merchantId,
                    'expected' => $expectedMerchantId,
                ]);
                return response()->json(['status' => 'invalid merchant'], 403);
            }

            $serverKey = config('midtrans.server_key');
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

            if (!hash_equals($expectedSignature, (string) $signatureKey)) {
                Log::warning('Invalid signature', [
                    'order_id' => $orderId,
                    'status_code' => $statusCode,
                    'gross_amount' => $grossAmount,
                ]);
                return response()->json(['status' => 'invalid signature'], 403);
            }

            return DB::transaction(function () use ($orderId, $transactionId, $grossAmount, $transactionStatus, $paymentType, $fraudStatus, $vaNumber, $bank) {
                $pembayaran = Pembayaran::where('order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$pembayaran) {
                    Log::warning('Payment not found', ['order_id' => $orderId]);
                    return response()->json(['status' => 'payment not found'], 404);
                }

                if ((int) round((float) $grossAmount) !== (int) $pembayaran->jumlah) {
                    Log::warning('Gross amount mismatch', [
                        'order_id' => $orderId,
                        'expected' => $pembayaran->jumlah,
                        'received' => $grossAmount,
                    ]);
                    return response()->json(['status' => 'invalid amount'], 400);
                }

                if ($pembayaran->status === 'confirmed') {
                    Log::info('Notification already processed, skip:', [
                        'order_id' => $orderId,
                        'transaction_id' => $transactionId,
                    ]);
                    return response()->json(['status' => 'already processed']);
                }

                $tenant = Tenant::lockForUpdate()->find($pembayaran->tenant_id);

                if (in_array($transactionStatus, ['settlement', 'capture'])) {
                    if ($fraudStatus === 'deny') {
                        $pembayaran->update([
                            'transaction_id' => $transactionId,
                            'status' => 'cancelled',
                            'metode' => $paymentType,
                            'keterangan' => 'Ditolak oleh fraud detection | Order: ' . $orderId,
                        ]);

                        return response()->json(['status' => 'success']);
                    }

                    if ($tenant) {
                        $newPlanId = $pembayaran->plan_id ?? $this->getPlanIdFromAmount($grossAmount);
                        $plan = $newPlanId ? Plan::find($newPlanId) : null;

                        $this->activateTenantPlan($tenant, $newPlanId, $plan);

                        Log::info('Tenant activated via notification:', [
                            'tenant_id' => $tenant->id_tenant,
                            'order_id' => $orderId,
                            'plan_id' => $newPlanId,
                        ]);
                    }

                    $keterangan = 'Pembayaran berhasil';
                    if ($bank) {
                        $keterangan .= ' via ' . strtoupper($bank);
                    } elseif ($paymentType) {
                        $keterangan .= ' via ' . strtoupper($paymentType);
                    }
                    if ($vaNumber) {
                        $keterangan .= ' - VA: ' . $vaNumber;
                    }
                    $keterangan .= ' | Order: ' . $orderId;

                    $pembayaran->update([
                        'transaction_id' => $transactionId,
                        'status' => 'confirmed',
                        'metode' => $paymentType,
                        'keterangan' => $keterangan,
                        'tanggal_bayar' => now(),
                        'tanggal_konfirmasi' => now(),
                    ]);
                } elseif ($transactionStatus === 'pending') {
                    $pembayaran->update([
                        'transaction_id' => $transactionId,
                        'status' => 'pending',
                        'metode' => $paymentType,
                        'keterangan' => 'Menunggu pembayaran - ' . strtoupper($paymentType ?? 'Midtrans') . ' | Order: ' . $orderId,
                    ]);
                } elseif (in_array($transactionStatus, ['expire', 'cancel', 'deny', 'failure'])) {
                    $pembayaran->update([
                        'transaction_id' => $transactionId,
                        'status' => $transactionStatus === 'expire' ? 'expired' : 'cancelled',
                        'metode' => $paymentType,
                        'keterangan' => 'Pembayaran ' . $transactionStatus . ' - Order: ' . $orderId,
                    ]);
                }

                return response()->json(['status' => 'success']);
            });
        } catch (\Exception $e) {
            Log::error('Notification error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all(),
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
            ], 500);
        }
    }

    /**
     * FINISH - Verifikasi langsung ke Server Midtrans
     */
    public function finish(Request $request)
    {
        try {
            $orderId = $request->input('order_id');
            $authTenantId = auth()->user()?->tenant_id;

            if (!$orderId || !$authTenantId) {
                return redirect()->route('status.langganan')
                    ->with('error', 'Data transaksi tidak valid.');
            }

            $pembayaran = Pembayaran::where('order_id', $orderId)
                ->where('tenant_id', $authTenantId)
                ->first();

            if (!$pembayaran) {
                return redirect()->route('status.langganan')
                    ->with('error', 'Transaksi tidak ditemukan.');
            }

            $midtransStatus = Transaction::status($orderId);

            $transactionId = $midtransStatus->transaction_id ?? $orderId;
            $transactionStatus = $midtransStatus->transaction_status ?? 'pending';
            $paymentType = $midtransStatus->payment_type ?? $pembayaran->metode;
            $fraudStatus = $midtransStatus->fraud_status ?? null;
            $grossAmount = $midtransStatus->gross_amount ?? null;

            if ($grossAmount && (int) round((float) $grossAmount) !== (int) $pembayaran->jumlah) {
                Log::warning('Finish amount mismatch:', [
                    'order_id' => $orderId,
                    'expected' => $pembayaran->jumlah,
                    'received' => $grossAmount,
                ]);
                return redirect()->route('status.langganan')
                    ->with('error', 'Nominal pembayaran tidak sesuai.');
            }

            DB::transaction(function () use ($orderId, $transactionId, $transactionStatus, $paymentType, $fraudStatus) {
                $lockedPayment = Pembayaran::where('order_id', $orderId)
                    ->lockForUpdate()
                    ->first();

                if (!$lockedPayment || $lockedPayment->status === 'confirmed') {
                    return;
                }

                if (in_array($transactionStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny') {
                    $lockedPayment->update([
                        'transaction_id' => $transactionId,
                        'status' => 'confirmed',
                        'metode' => $paymentType,
                        'tanggal_bayar' => now(),
                        'tanggal_konfirmasi' => now(),
                        'keterangan' => 'Pembayaran berhasil via ' . strtoupper($paymentType ?? 'Midtrans') . ' | Order: ' . $orderId,
                    ]);

                    $tenant = Tenant::lockForUpdate()->find($lockedPayment->tenant_id);

                    if ($tenant) {
                        $newPlanId = $lockedPayment->plan_id;
                        $plan = $newPlanId ? Plan::find($newPlanId) : null;

                        $this->activateTenantPlan($tenant, $newPlanId, $plan);
                    }

                    session()->forget([
                        'pending_tenant_id',
                        'pending_order_id',
                        'upgrade_plan_id',
                        'pending_snap_token',
                        'from_pending_dashboard',
                    ]);
                } elseif ($transactionStatus === 'pending') {
                    $lockedPayment->update([
                        'transaction_id' => $transactionId,
                        'status' => 'pending',
                        'metode' => $paymentType,
                        'keterangan' => 'Menunggu pembayaran - ' . strtoupper($paymentType ?? 'Midtrans'),
                    ]);
                } else {
                    $lockedPayment->update([
                        'transaction_id' => $transactionId,
                        'status' => $transactionStatus === 'expire' ? 'expired' : 'cancelled',
                        'metode' => $paymentType,
                        'keterangan' => 'Pembayaran dibatalkan - ' . $transactionStatus,
                    ]);
                }
            });

            $pembayaran->refresh();

            if ($pembayaran->status === 'confirmed') {
                if (session()->pull('from_register')) {
                    if (Auth::check()) {
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()->route('login')
                        ->with('status', 'Pembayaran berhasil! Akun Anda sudah aktif, silakan login.');
                }

                return redirect()->route('status.langganan')
                    ->with('success', 'Pembayaran berhasil dikonfirmasi. Paket Anda sudah aktif.');
            }

            if ($pembayaran->status === 'pending') {
                return redirect()->route('checkout', $pembayaran->plan_id)
                    ->with('info', 'Pembayaran Anda masih menunggu penyelesaian.');
            }

            return redirect()->route('checkout', $pembayaran->plan_id)
                ->with('error', 'Pembayaran dibatalkan atau kedaluwarsa. Silakan ulangi transaksi.');
        } catch (\Exception $e) {
            Log::error('Finish error: ' . $e->getMessage());
            return redirect()->route('status.langganan')
                ->with('error', 'Gagal memverifikasi status pembayaran ke Midtrans.');
        }
    }

    private function getPlanIdFromAmount($amount)
    {
        if (!$amount) {
            return null;
        }
        return Plan::where('harga', $amount)->where('is_active', true)->first()?->id;
    }
}