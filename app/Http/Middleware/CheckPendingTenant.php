<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPendingTenant
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Developer tidak dikunci
        if ($user && $user->role === 'developer') {
            return $next($request);
        }

        if (!$user || !$user->tenant) {
            return $next($request);
        }

        $tenant = $user->tenant;
        $statusEfektif = $tenant->status_langganan_efektif;

        // 1. Status PENDING (belum bayar pendaftaran awal)
        if ($statusEfektif === 'pending') {
            $allowedPending = [
                'dashboard.pending',
                'pay.again',
                'status.langganan',
                'status.perpanjang',
                'status.upload-bukti',
                'checkout',
                'pay',
                'payment.finish',
                'logout',
                'profile.edit',
                'profile.update',
            ];

            if ($request->routeIs($allowedPending) || $request->is('dashboard/pending')) {
                return $next($request);
            }

            return redirect()->route('dashboard.pending');
        }

        // 2. Status EXPIRED (masa trial / langganan habis)
        if ($statusEfektif === 'expired') {
            if ($tenant->status_langganan !== 'expired') {
                $tenant->update(['status_langganan' => 'expired']);
            }

            $allowedExpired = [
                'status.langganan',
                'status.perpanjang',
                'status.upload-bukti',
                'checkout',
                'pay',
                'pay.again',
                'payment.finish',
                'logout',
            ];

            if ($request->routeIs($allowedExpired)) {
                return $next($request);
            }

            return redirect()->route('status.langganan')
                ->with('error', 'Masa trial / langganan Anda telah berakhir. Silakan upgrade paket untuk membuka kembali semua fitur.');
        }

        // 3. Status lain yang bukan 'active' (misal suspended/nonaktif) tetap dikunci
        if ($tenant->isLocked()) {
            $allowedOther = [
                'status.langganan',
                'checkout',
                'pay',
                'payment.finish',
                'logout',
            ];

            if ($request->routeIs($allowedOther)) {
                return $next($request);
            }

            return redirect()->route('status.langganan')
                ->with('error', 'Akun langganan Anda sedang tidak aktif. Silakan cek status langganan.');
        }

        return $next($request);
    }
}