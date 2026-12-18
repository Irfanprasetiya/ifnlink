<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPlanLimit
{
    public function handle(Request $request, Closure $next, ?string $menuKey = null): Response
    {
        $user = $request->user();

        if (!$user || $user->role === 'developer' || !$user->tenant) {
            return $next($request);
        }

        $tenant = $user->tenant;
        $targetRedirect = $tenant->is_expired ? 'status.langganan' : 'upgrade';

        // 1. Blokir aksi tulis (POST/PUT/DELETE) jika masa aktif habis
        if ($tenant->isLocked() && !$request->isMethod('GET')) {
            return redirect()->route($targetRedirect)
                ->with('error', 'Masa aktif paket Anda telah berakhir. Silakan perpanjang atau upgrade paket.');
        }

        // 2. Cek akses menu spesifik (misal: plan.limit:laba_rugi)
        if ($menuKey && !$tenant->hasMenu($menuKey)) {
            return redirect()->route($targetRedirect)
                ->with('error', 'Fitur atau menu ini tidak tersedia pada paket Anda saat ini. Silakan upgrade paket.');
        }

        // 3. Cek batas transaksi bank harian (role admin/super_admin & role user/kasir)
        if ($request->routeIs('trx-bank.store', 'transaksi_banks.store')) {
            if (!$tenant->canAddTransaction()) {
                $limitTrx = $tenant->getLimitTransaksiHarian() ?? 10;

                return back()->with(
                    'error',
                    "Batas transaksi bank harian paket Anda ({$limitTrx} transaksi/hari) sudah tercapai. Upgrade paket untuk transaksi tanpa batas."
                );
            }
        }

        // 4. Cek batas jumlah cabang
        if ($request->routeIs('data_master.cabang.store')) {
            if (!$tenant->canAddCabang()) {
                $limitCabang = $tenant->getLimitCabang() ?? 1;

                return back()->with(
                    'error',
                    "Kuota cabang paket Anda sudah penuh ({$tenant->cabang()->count()}/{$limitCabang}). Upgrade paket untuk menambah cabang."
                );
            }
        }

        // 5. Cek batas jumlah user/operator
        if ($request->routeIs('users.register')) {
            if (!$tenant->canAddUser()) {
                $limitUser = $tenant->getLimitUser() ?? 1;

                return back()->with(
                    'error',
                    "Kuota user/operator paket Anda sudah penuh ({$tenant->users()->count()}/{$limitUser}). Upgrade paket untuk menambah user."
                );
            }
        }

        // 6. Cek batas jumlah akun bank / e-wallet
        if ($request->routeIs('data_master.daftar_bank.store')) {
            if (!$tenant->canAddBank()) {
                $limitBank = $tenant->getLimitBank() ?? 2;

                return back()->with(
                    'error',
                    "Kuota akun bank/e-wallet paket Anda sudah penuh ({$tenant->daftarBanks()->count()}/{$limitBank}). Upgrade paket untuk menambah rekening."
                );
            }
        }

        // 7. Cek batas jumlah produk POS / konter
        if ($request->routeIs('data_master.vouchers.store', 'data_master.produk_konter.store')) {
            if (!$tenant->canAddProduk()) {
                $limitProduk = $tenant->getLimitProduk() ?? 15;

                return back()->with(
                    'error',
                    "Kuota katalog produk POS paket Anda sudah penuh ({$tenant->produks()->count()}/{$limitProduk}). Upgrade paket untuk menambah produk."
                );
            }
        }

        return $next($request);
    }
}