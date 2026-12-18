<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;

class LanggananController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tenant = $user->tenant()->with('plan')->first();

        if (!$tenant) {
            return redirect()->route('login')
                ->with('error', 'Data tenant tidak ditemukan.');
        }

        // Blokir tenant baru yang belum menyelesaikan pembayaran pertama
        if ($tenant->status_langganan === 'pending') {
            return $tenant->plan_id
                ? redirect()->route('checkout', $tenant->plan_id)
                : redirect()->route('landing.pricing');
        }

        $pembayarans = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where(function ($query) {
                $query->where('status', '!=', 'cancelled')
                    ->orWhere('metode', '!=', 'midtrans');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $hasPendingPayment = $pembayarans->where('status', 'pending')->count() > 0;

        // Aktif hingga pukul 23:59:59 pada tanggal_berakhir (standar SaaS)
        $isExpired = $tenant->status_langganan === 'expired'
            || ($tenant->status_langganan === 'active'
                && $tenant->tanggal_berakhir
                && now()->greaterThan(Carbon::parse($tenant->tanggal_berakhir)->endOfDay()));

        return view('status_langganan.index', compact(
            'tenant',
            'pembayarans',
            'hasPendingPayment',
            'isExpired'
        ));
    }

    /**
     * API untuk polling status pembayaran
     */
    public function cekStatus()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return response()->json(['has_pending' => false, 'data' => []]);
        }

        $pembayarans = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->orderBy('created_at', 'desc')
            ->get(['id', 'order_id', 'status', 'metode', 'jumlah', 'created_at']);

        $hasPending = $pembayarans->where('status', 'pending')->count() > 0;

        return response()->json([
            'has_pending' => $hasPending,
            'data' => $pembayarans->map(function ($p) {
                return [
                    'id' => $p->id,
                    'order_id' => $p->order_id,
                    'status' => $p->status,
                    'metode' => $p->metode,
                    'jumlah' => $p->jumlah,
                    'tanggal' => $p->created_at->locale('id')->translatedFormat('d M Y H:i'),
                ];
            }),
        ]);
    }

    public function upgrade()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('login')
                ->with('error', 'Data tenant tidak ditemukan.');
        }

        $plans = Plan::where('is_active', true)->where('harga', '>', 0)->orderBy('harga', 'asc')->get();
        return view('status_langganan.upgrade', compact('tenant', 'plans'));
    }

    public function prosesUpgrade(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|integer|exists:plans,id',
        ]);

        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('login')
                ->with('error', 'Data tenant tidak ditemukan.');
        }

        $plan = Plan::where('is_active', true)
            ->where('harga', '>', 0)
            ->findOrFail($request->plan_id);

        session([
            'pending_tenant_id' => $tenant->id_tenant,
            'upgrade_plan_id' => $plan->id,
        ]);

        return redirect()->route('checkout', $plan->id);
    }

    /**
     * Perpanjang langganan — redirect ke checkout
     */
    public function perpanjang()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('login')
                ->with('error', 'Data tenant tidak ditemukan.');
        }

        if (!$tenant->plan || $tenant->plan->harga <= 0) {
            return back()->with('error', 'Paket gratis tidak perlu diperpanjang.');
        }

        if (!$tenant->plan->is_active) {
            return redirect()->route('upgrade')
                ->with('error', 'Paket lama Anda sudah tidak tersedia. Silakan pilih paket aktif lainnya.');
        }

        $existingPending = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($existingPending) {
            session([
                'pending_tenant_id' => $tenant->id_tenant,
                'upgrade_plan_id' => $existingPending->plan_id,
                'pending_order_id' => $existingPending->order_id,
            ]);

            return redirect()->route('checkout', $existingPending->plan_id)
                ->with('info', 'Anda sudah memiliki tagihan yang belum dibayar.');
        }

        session([
            'pending_tenant_id' => $tenant->id_tenant,
            'upgrade_plan_id' => $tenant->plan_id,
        ]);

        return redirect()->route('checkout', $tenant->plan_id);
    }

    public function downloadInvoice($id)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('login')
                ->with('error', 'Data tenant tidak ditemukan.');
        }

        $pembayaran = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('status', 'confirmed')
            ->findOrFail($id);

        $pdf = \PDF::loadView('status_langganan.invoice', compact('pembayaran', 'tenant'));
        return $pdf->download('invoice-' . ($pembayaran->order_id ?? $pembayaran->id) . '.pdf');
    }

    /**
     * Batalkan tagihan pending (tanpa menghapus jejak transaksi di database)
     */
    public function batalkan()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return back()->with('error', 'Data tenant tidak ditemukan.');
        }

        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production');

        $pendingPayments = Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('status', 'pending')
            ->get();

        foreach ($pendingPayments as $payment) {
            if ($payment->order_id) {
                try {
                    $midtransStatus = Transaction::status($payment->order_id);
                    $txStatus = $midtransStatus->transaction_status ?? 'pending';
                    $fraudStatus = $midtransStatus->fraud_status ?? null;

                    if (in_array($txStatus, ['settlement', 'capture']) && $fraudStatus !== 'deny') {
                        return redirect()->route('payment.finish', ['order_id' => $payment->order_id]);
                    }

                    Transaction::cancel($payment->order_id);
                } catch (\Exception $e) {
                    Log::info('Skip Midtrans cancel saat batalkan tagihan: ' . $e->getMessage());
                }
            }

            $payment->update([
                'status' => 'cancelled',
                'keterangan' => 'Dibatalkan oleh pengguna - Order: ' . ($payment->order_id ?? $payment->id),
            ]);
        }

        session()->forget([
            'pending_tenant_id',
            'pending_snap_token',
            'pending_order_id',
            'upgrade_plan_id',
        ]);

        return redirect()->route('status.langganan')
            ->with('success', 'Tagihan berhasil dibatalkan.');
    }
}