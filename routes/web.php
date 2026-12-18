<?php

use App\Http\Controllers\AdminStokController;
use App\Http\Controllers\Developer\PembayaranController;
use App\Http\Controllers\HargaCabangController;
use Illuminate\Support\Facades\Route;

// ==================== Controllers: Public & Auth ====================
use App\Http\Controllers\LandingController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;

// ==================== Controllers: Developer ====================
use App\Http\Controllers\Developer\ActivityLogController;
use App\Http\Controllers\Developer\BackupController;
use App\Http\Controllers\Developer\DevDashboardController;
use App\Http\Controllers\Developer\PelangganController;
use App\Http\Controllers\Developer\TicketController as DeveloperTicketController;
use App\Http\Controllers\Developer\PlanController as DeveloperPlanController;

// ==================== Controllers: Admin & Super Admin ====================
use App\Http\Controllers\AkunPengeluaranController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\BankSaldoController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JenisTransaksiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LabaRugiController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\LaporanBankAdminController;
use App\Http\Controllers\LaporanSaldoController;
use App\Http\Controllers\PengeluaranKasController;
use App\Http\Controllers\ProdukKonterController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\SaldoAwalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\VoucherController;

// ==================== Controllers: User ====================
use App\Http\Controllers\detailKonterController;
use App\Http\Controllers\Developer\MaintenanceController;
use App\Http\Controllers\Developer\QrisVerificationController;
use App\Http\Controllers\InjectVoucherController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\laporanKonterController;
use App\Http\Controllers\LaporanBankController;
use App\Http\Controllers\MainPageController;
use App\Http\Controllers\MutasiStokController;
use App\Http\Controllers\OtpVerificationController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\TransaksiBankController;

// ==================== Controllers: Profile ====================
use App\Http\Controllers\ProfileController;

// ==================== Controllers: Unused (keep for auth.php) ====================
use App\Http\Controllers\PlanController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProfileTokoController;
use App\Http\Controllers\QrisManualController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\SaldoGudangController;
use App\Http\Controllers\StokHistoryController;
use App\Http\Controllers\StokOpnameController;
use App\Http\Controllers\TicketController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing.index');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');
Route::get('/kebijakan-privasi', function () {
    return view('legal.kebijakan-privasi');
})->name('kebijakan-privasi');
Route::get('/syarat-ketentuan', function () {
    return view('legal.syarat-ketentuan');
})->name('syarat-ketentuan');

// Registrasi Tenant (Hanya Guest)
Route::middleware('guest')->group(function () {
    Route::get('/register-agen', [TenantController::class, 'showRegister'])->name('agen.register');
    Route::post('/register-agen', [TenantController::class, 'storeRegister'])->name('agen.store');
});

// Pembayaran Midtrans (Terkunci sebelum OTP terverifikasi)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/checkout/{plan}', [PaymentController::class, 'checkout'])->name('checkout');
    Route::post('/pay', [PaymentController::class, 'pay'])->name('pay');
    Route::get('/pay', function (\Illuminate\Http\Request $request) {
        $tenant = $request->user()->tenant;

        return $tenant && $tenant->plan_id
            ? redirect()->route('checkout', $tenant->plan_id)
            : redirect()->route('landing.pricing');
    });
    Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
});

// Webhook Midtrans (Tetap terbuka tanpa auth, verified, & CSRF)
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard/pending', function () {
        $user = auth()->user();
        $tenant = $user?->tenant;

        if (!$tenant) {
            return redirect()->route('login');
        }

        if (!$tenant->isLocked() && in_array($tenant->status_langganan, ['active', 'trial'], true)) {
            return redirect()->route('dashboard');
        }

        session(['from_pending_dashboard' => true]);
        $tenant->loadMissing('plan');

        $pendingQris = \App\Models\Pembayaran::where('tenant_id', $tenant->id_tenant)
            ->where('metode', 'qris_manual')
            ->whereIn('status', ['menunggu_verifikasi', 'pending', 'rejected'])
            ->latest()
            ->first();

        return view('dashboard.pending', compact('tenant', 'pendingQris'));
    })->name('dashboard.pending');
});

/*
|--------------------------------------------------------------------------
| DEVELOPER ROUTES (Tanpa check.tenant.active)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:developer'])->prefix('developer')->name('developer.')->group(function () {
    Route::get('/dashboard', [DevDashboardController::class, 'index'])->name('dashboard');

    Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('log.index');
    Route::delete('/log-aktivitas/clear', [ActivityLogController::class, 'clear'])->name('log.clear');

    Route::prefix('paket')->name('paket.')->group(function () {
        Route::get('/', [DeveloperPlanController::class, 'index'])->name('index');
        Route::post('/', [DeveloperPlanController::class, 'store'])->name('store');
        Route::put('/{plan}', [DeveloperPlanController::class, 'update'])->name('update');
        Route::delete('/{plan}', [DeveloperPlanController::class, 'destroy'])->name('destroy');
        Route::patch('/{plan}/toggle', [DeveloperPlanController::class, 'toggleActive'])->name('toggle');
    });

    Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
        Route::get('/', [PelangganController::class, 'index'])->name('index');
        Route::get('/{id}', [PelangganController::class, 'show'])->name('show');
        Route::put('/{id}/status', [PelangganController::class, 'updateStatus'])->name('status');
        Route::post('/{id}/login-as', [PelangganController::class, 'loginAs'])->name('login-as');
        Route::post('/logout-impersonate', [PelangganController::class, 'logoutImpersonate'])->name('logout-impersonate');
        Route::post('/{id}/restore', [PelangganController::class, 'restore'])->name('restore');
        Route::delete('/{id}', [PelangganController::class, 'destroy'])->name('destroy');
        Route::delete('/{id}/force', [PelangganController::class, 'forceDelete'])->name('force-delete');
    });

    // Riwayat Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/export/pdf', [PembayaranController::class, 'exportPdf'])->name('pembayaran.export.pdf');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');

    //masukan dan bantuan
    Route::get('/masukan-bantuan', [DeveloperTicketController::class, 'index'])->name('bantuan.index');
    Route::put('/masukan-bantuan/{ticket}/reply', [DeveloperTicketController::class, 'reply'])->name('bantuan.reply');
    Route::delete('/masukan-bantuan/{ticket}', [DeveloperTicketController::class, 'destroy'])->name('bantuan.destroy');

    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::get('/backup/download', [BackupController::class, 'download'])->name('backup.download');
    Route::post('/backup/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::delete('/backup/{filename}', [BackupController::class, 'delete'])->name('backup.delete');
    Route::get('/backup/file/{filename}', [BackupController::class, 'downloadFile'])->name('backup.file');

    // Maintenance Mode
    Route::get('/maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::post('/maintenance/enable', [MaintenanceController::class, 'enable'])->name('maintenance.enable');
    Route::post('/maintenance/disable', [MaintenanceController::class, 'disable'])->name('maintenance.disable');
    Route::post('/maintenance/toggle', [MaintenanceController::class, 'toggle'])->name('maintenance.toggle');
});

/*
|--------------------------------------------------------------------------
| SUPER ADMIN ONLY (DENGAN check.tenant.active & plan.limit)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'check.pending', 'check.tenant.active', 'role:super_admin', 'prevent-back'])->group(function () {
    Route::get('/laporan-saldo', [LaporanSaldoController::class, 'index'])
        ->middleware('plan.limit:laporan_saldo')
        ->name('laporan_saldo.index');

    Route::get('/profile-toko', [ProfileTokoController::class, 'index'])->name('profile-toko.index');
    Route::put('/profile-toko', [ProfileTokoController::class, 'update'])->name('profile-toko.update');
    Route::post('/profile-toko/logo', [ProfileTokoController::class, 'uploadLogo'])->name('profile-toko.logo');
});

/*
|--------------------------------------------------------------------------
| ADMIN & SUPER ADMIN ROUTES (DENGAN check.tenant.active & plan.limit)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'check.pending', 'check.tenant.active', 'role:super_admin,admin', 'plan.limit', 'prevent-back'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Status Langganan & Upgrade
    Route::get('/status-langganan', [LanggananController::class, 'index'])->name('status.langganan');
    Route::get('/status-langganan/cek-status', [LanggananController::class, 'cekStatus'])
        ->name('status.langganan.cek');
    Route::get('/status-langganan/perpanjang', [LanggananController::class, 'perpanjang'])->name('status.perpanjang');
    Route::get('/status-langganan/invoice/{id}', [LanggananController::class, 'downloadInvoice'])->name('status.invoice');
    Route::post('/status-langganan/batalkan', [LanggananController::class, 'batalkan'])->name('status.batalkan');
    Route::get('/upgrade', [LanggananController::class, 'upgrade'])->name('upgrade');
    Route::post('/upgrade/proses', [LanggananController::class, 'prosesUpgrade'])->name('status.upgrade-proses');

    // Saldo Awal
    Route::get('/saldo-awal', [SaldoAwalController::class, 'index'])->name('saldo.index');
    Route::post('/simpan-saldo-baru', [SaldoAwalController::class, 'store'])->name('saldo.store');
    Route::get('/saldo-awal/cek/{cabang_id}/{user_id}', [SaldoAwalController::class, 'cekSaldoAwal'])->name('saldo.cek');

    // Transaksi Bank
    Route::get('/trx-bank', [BankSaldoController::class, 'index'])->name('trx-bank.index');
    Route::post('/trx-bank', [BankSaldoController::class, 'store'])->name('trx-bank.store');
    Route::post('/trx-bank/transfer', [BankSaldoController::class, 'transferAntarCabang'])->name('trx-bank.transfer');
    Route::delete('/trx-bank/{bankSaldo}', [BankSaldoController::class, 'destroy'])->name('trx-bank.destroy');
    Route::get('/get-users-by-cabang/{cabang_id}', [BankSaldoController::class, 'getUsersByCabang'])->name('get.users.by.cabang');
    Route::post('/cek-saldo-awal-bank', [BankSaldoController::class, 'cekSaldoAwal'])->name('cek.saldo.awal.bank');

    // Stok Produk
    Route::get('/admin/stok', [AdminStokController::class, 'index'])->name('admin.stok.index');
    Route::get('/admin/stok/create', [AdminStokController::class, 'create'])->name('admin.stok.create');
    Route::post('/admin/stok', [AdminStokController::class, 'store'])->name('admin.stok.store');
    Route::get('/admin/stok/riwayat', [AdminStokController::class, 'riwayat'])->name('admin.stok.riwayat');

    // Manajemen Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/register', [UserRegisterController::class, 'store'])->name('users.register');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{userId}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');

    // Manajemen Cabang
    Route::get('/cabang', [CabangController::class, 'index'])->name('data_master.cabang.index');
    Route::post('/cabang', [CabangController::class, 'store'])->name('data_master.cabang.store');
    Route::put('/cabang/{id}', [CabangController::class, 'update'])->name('cabang.update');
    Route::delete('/cabang/{id}', [CabangController::class, 'destroy'])->name('cabang.destroy');

    // Data Master
    Route::prefix('data_master')->name('data_master.')->group(function () {
        Route::resource('vouchers', VoucherController::class);
        Route::resource('kategoris', KategoriController::class)->only(['index', 'store', 'update', 'edit', 'destroy']);
        Route::resource('produk_konter', ProdukKonterController::class);

        Route::get('daftar_bank', [BankController::class, 'index'])->name('daftar_bank.index');
        Route::post('daftar_bank', [BankController::class, 'store'])->name('daftar_bank.store');
        Route::put('daftar_bank/{id}', [BankController::class, 'update'])->name('daftar_bank.update');
        Route::delete('daftar_bank/{id}', [BankController::class, 'destroy'])->name('daftar_bank.destroy');

        Route::controller(AkunPengeluaranController::class)->group(function () {
            Route::get('/akun-pengeluaran', 'index')->name('akun_pengeluaran.index');
            Route::post('/akun-pengeluaran', 'store')->name('akun_pengeluaran.store');
            Route::put('/akun-pengeluaran/{akun}', 'update')->name('akun_pengeluaran.update');
            Route::delete('/akun-pengeluaran/{akun}', 'destroy')->name('akun_pengeluaran.destroy');
            Route::get('akun-pengeluaran/check/{nama}', function ($nama) {
                return response()->json(['exists' => \App\Models\AkunPengeluaran::where('nama_akun', $nama)->exists()]);
            });
        });

        // Stok Opname (Menu Pro)
        Route::middleware('plan.limit:stok_opname')->prefix('stok-opname')->name('stok_opname.')->group(function () {
            Route::get('/', [StokOpnameController::class, 'index'])->name('index');
            Route::get('/create', [StokOpnameController::class, 'create'])->name('create');
            Route::post('/', [StokOpnameController::class, 'store'])->name('store');
            Route::get('/produk-by-cabang/{cabangId}', [StokOpnameController::class, 'getProdukByCabang'])->name('produk_by_cabang');

            Route::get('/{kode}', [StokOpnameController::class, 'show'])->name('show');
            Route::get('/{kode}/edit', [StokOpnameController::class, 'edit'])->name('edit');
            Route::put('/{kode}', [StokOpnameController::class, 'update'])->name('update');
            Route::match(['post', 'put'], '/{kode}/approve', [StokOpnameController::class, 'approve'])->name('approve');
            Route::delete('/{kode}', [StokOpnameController::class, 'destroy'])->name('destroy');

            Route::get('/{kode}/kertas-kerja', [StokOpnameController::class, 'kertasKerja'])->name('kertas_kerja');
            Route::get('/{kode}/pdf', [StokOpnameController::class, 'pdf'])->name('pdf');
        });
    });

    Route::prefix('mutasi-stok')->name('mutasi_stok.')->group(function () {
        Route::get('/', [MutasiStokController::class, 'index'])->name('index');
        Route::post('/', [MutasiStokController::class, 'store'])->name('store');
        Route::delete('/{mutasiStok}', [MutasiStokController::class, 'destroy'])->name('destroy');
    });

    // Pengeluaran Kas
    Route::get('/pengeluaran', [PengeluaranKasController::class, 'index'])->name('pengeluaran.index');
    Route::post('/pengeluaran', [PengeluaranKasController::class, 'store'])->name('pengeluaran.store');
    Route::put('/pengeluaran/{id}', [PengeluaranKasController::class, 'update'])->name('pengeluaran.update');
    Route::delete('/pengeluaran/{id}', [PengeluaranKasController::class, 'destroy'])->name('pengeluaran.destroy');

    // Barang Masuk
    Route::resource('barang_masuk', BarangMasukController::class)->except(['show']);

    // Barang Keluar
    Route::prefix('barang-keluar')->name('barang_keluar.')->group(function () {
        Route::get('/', [BarangKeluarController::class, 'index'])->name('index');
        Route::post('/', [BarangKeluarController::class, 'store'])->name('store');
        Route::delete('/{barangKeluar}', [BarangKeluarController::class, 'destroy'])->name('destroy');
    });

    Route::get('/admin/pos/laporan', [PosController::class, 'adminLaporan'])->name('admin.pos.laporan');
    Route::get('/admin/pos/laporan/pdf', [PosController::class, 'adminLaporanPdf'])->name('admin.pos.laporan.pdf');
    Route::get('/admin/pos/laporan/excel', [PosController::class, 'adminLaporanExcel'])->name('admin.pos.laporan.excel');
    Route::delete('/admin/pos/{id}', [PosController::class, 'destroy'])->name('admin.pos.destroy');
    Route::get('/admin/pos/{id}/edit', [PosController::class, 'edit'])->name('admin.pos.edit');
    Route::put('/admin/pos/{id}/update', [PosController::class, 'update'])->name('admin.pos.update');

    // Riwayat & Laporan Stok (Menu Pro)
    Route::get('/stok-history', [StokHistoryController::class, 'index'])
        ->middleware('plan.limit:riwayat_stok')
        ->name('stok_history.index');
    Route::get('/stok-laporan', [StokHistoryController::class, 'laporan'])
        ->middleware('plan.limit:laporan_stok')
        ->name('stok_history.laporan');
    Route::get('/stok-menipis', [StokHistoryController::class, 'halamanMenipis'])->name('stok_history.menipis');
    Route::get('/api/stok-menipis', [StokHistoryController::class, 'stokMenipis'])->name('stok_history.api-menipis');

    // Multi-Harga per Cabang
    Route::get('/harga-cabang', [HargaCabangController::class, 'index'])->name('harga-cabang.index');
    Route::post('/harga-cabang', [HargaCabangController::class, 'store'])->name('harga-cabang.store');
    Route::put('/harga-cabang/{id}', [HargaCabangController::class, 'update'])->name('harga-cabang.update');
    Route::delete('/harga-cabang/{id}', [HargaCabangController::class, 'destroy'])->name('harga-cabang.destroy');

    // Laporan Bank Admin
    Route::get('/laporan-bank-admin', [LaporanBankAdminController::class, 'index'])->name('laporan-bank.admin.index');
    Route::get('/laporan_bank/rekap', [LaporanBankAdminController::class, 'rekap'])->name('laporan_bank.rekap');
    Route::get('/laporan-bank-admin/get-users-by-cabang/{cabangId}', [LaporanBankAdminController::class, 'getUsersByCabang']);
    Route::put('/laporan-bank/{id}', [LaporanBankAdminController::class, 'update'])->name('laporan-bank.update');
    Route::delete('/laporan-bank/{id}', [LaporanBankAdminController::class, 'destroy'])->name('laporan-bank.destroy');
    Route::get('/laporan-bank/rekap/pdf', [LaporanBankAdminController::class, 'exportRekapPdf'])->name('laporan-bank.rekap.pdf');
    Route::get('/laporan-bank/rekap/excel', [LaporanBankAdminController::class, 'exportRekapExcel'])->name('laporan-bank.rekap.excel');

    // Laba Rugi (Menu Pro)
    Route::middleware('plan.limit:laba_rugi')->group(function () {
        Route::get('/laba-rugi', [LabaRugiController::class, 'index'])->name('laba_rugi.index');
        Route::get('/laba-rugi/pdf', [LabaRugiController::class, 'exportPdf'])->name('laba_rugi.pdf');
        Route::get('/laba-rugi/excel', [LabaRugiController::class, 'exportExcel'])->name('laba_rugi.excel');
    });

    // Rekap (Menu Pro)
    Route::middleware('plan.limit:rekap')->group(function () {
        Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
        Route::get('/rekap/pdf', [RekapController::class, 'exportPdf'])->name('rekap.pdf');
        Route::get('/rekap/excel', [RekapController::class, 'exportExcel'])->name('rekap.excel');
    });

    // Retur Admin
    Route::get('/admin/retur', [ReturController::class, 'index'])->name('admin.retur.index');
    Route::get('/admin/retur/{id}', [ReturController::class, 'show'])->name('admin.retur.show');
    Route::post('/admin/retur/{id}/approve', [ReturController::class, 'approve'])->name('admin.retur.approve');
    Route::post('/admin/retur/{id}/reject', [ReturController::class, 'reject'])->name('admin.retur.reject');
});

/*
|--------------------------------------------------------------------------
| MASUKAN & BANTUAN (SEMUA ROLE: SUPER ADMIN, ADMIN, & USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.pending', 'role:super_admin,admin,user', 'prevent-back'])->group(function () {
    Route::get('/masukan-bantuan', [TicketController::class, 'index'])->name('bantuan.index');
    Route::post('/masukan-bantuan', [TicketController::class, 'store'])->name('bantuan.store');
});

/*
|--------------------------------------------------------------------------
| USER ROUTES (DENGAN check.tenant.active & plan.limit)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user', 'check.tenant.active', 'plan.limit', 'prevent-back'])->group(function () {
    Route::get('/main', [LandingPageController::class, 'index'])->name('main');

    Route::get('/transaksi-konter', [MainPageController::class, 'index'])->name('vouchers');
    Route::get('/transaksi-konter/{id}', [detailKonterController::class, 'show'])->name('transaksi.konter.detail');
    Route::get('/detail', [detailKonterController::class, 'index'])->name('detail');
    Route::get('/detail/{id}', [detailKonterController::class, 'show'])->name('detail.show');
    Route::get('/laporanKonter', [laporanKonterController::class, 'index'])->name('laporan_konter');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

    Route::get('/transaksi-bank', [TransaksiBankController::class, 'index'])->name('transaksi-bank');
    Route::post('/transaksi-bank', [TransaksiBankController::class, 'store'])->name('transaksi_banks.store');
    Route::get('/transaksi-bank/detail/{bank_id}', [TransaksiBankController::class, 'detail'])->name('transaksi_banks.detail');

    // POS Routes
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/laporan', [PosController::class, 'laporan'])->name('pos.laporan');
    Route::get('/pos/laporan/pdf', [PosController::class, 'laporanPdf'])->name('pos.laporan.pdf');
    Route::get('/pos/struk/{kode}', [PosController::class, 'struk'])->name('pos.struk');

    // Inject Voucher
    Route::get('/inject-voucher', [InjectVoucherController::class, 'index'])->name('inject-voucher.index');
    Route::post('/inject-voucher', [InjectVoucherController::class, 'store'])->name('inject-voucher.store');

    // Retur Routes
    Route::get('/retur/create', [ReturController::class, 'create'])->name('retur.create');
    Route::post('/retur', [ReturController::class, 'store'])->name('retur.store');
    Route::get('/retur/riwayat', [ReturController::class, 'riwayat'])->name('retur.riwayat');

    Route::get('/laporanBank', [LaporanBankController::class, 'index'])->name('laporan-bank');
    Route::get('/laporan-bank/rekap', [LaporanBankController::class, 'rekap'])->name('laporan-bank.rekap');
    Route::get('/laporan-setoran/pdf', [LaporanBankController::class, 'exportPdf'])->name('laporan-setoran.pdf');
    Route::get('/laporan-setoran/excel', [LaporanBankController::class, 'exportExcel'])->name('laporan-setoran.excel');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

/*
|--------------------------------------------------------------------------
| PROFILE ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'prevent-back'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('web')->group(function () {
    require __DIR__ . '/auth.php';
});

Route::middleware('auth')->group(function () {
    Route::get('/verify-otp', [OtpVerificationController::class, 'show'])->name('verification.notice');
    Route::post('/verify-otp', [OtpVerificationController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('otp.verify');
    Route::post('/verify-otp/resend', [OtpVerificationController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('otp.resend');
});

Route::post('/deploy', function () {
    $secret = config('app.deploy_secret');
    $signature = (string) request()->header('X-Hub-Signature-256');
    $expected = 'sha256=' . hash_hmac('sha256', request()->getContent(), (string) $secret);

    if (!$secret || !hash_equals($expected, $signature)) {
        return response()->json(['error' => 'Invalid signature'], 403);
    }

    exec('nohup /var/www/deploy.sh > /var/www/deploy.log 2>&1 &');

    return response()->json(['status' => 'Deploy started']);
});