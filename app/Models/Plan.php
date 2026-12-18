<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'nama_paket',
        'slug',
        'harga',
        'harga_normal',
        'durasi_hari',
        'max_user',
        'max_cabang',
        'max_bank',
        'max_produk',
        'max_transaksi_harian',
        'fitur',
        'allowed_menus',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'harga_normal' => 'decimal:2',
        'durasi_hari' => 'integer',
        'max_user' => 'integer',
        'max_cabang' => 'integer',
        'max_bank' => 'integer',
        'max_produk' => 'integer',
        'max_transaksi_harian' => 'integer',
        'fitur' => 'array',
        'allowed_menus' => 'array',
        'is_active' => 'boolean',
    ];

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'plan_id', 'id');
    }

    public function tenants()
    {
        return $this->hasMany(Tenant::class, 'plan_id', 'id');
    }

    public function getDisplayFeaturesAttribute(): array
    {
        $autoFeatures = [];

        // 1. Gabungan Cabang & User
        $cabangText = is_null($this->max_cabang)
            ? 'Multi-Cabang Unlimited'
            : ($this->max_cabang === 1 ? '1 Outlet Utama' : "{$this->max_cabang} Cabang Outlet");

        $userText = is_null($this->max_user)
            ? 'Akun Kasir Unlimited'
            : ($this->max_user === 1 ? '1 Akun Pemilik' : "{$this->max_user} Akun (Pemilik & Kasir)");

        $autoFeatures[] = "{$cabangText} · {$userText}";

        // 2. Gabungan Transaksi Harian & Akun Bank
        $trxText = is_null($this->max_transaksi_harian)
            ? 'Transaksi Harian Unlimited'
            : "{$this->max_transaksi_harian} Transaksi BRILink / Hari";

        $bankText = is_null($this->max_bank)
            ? 'Bank & E-Wallet Unlimited'
            : "{$this->max_bank} Rekening Bank / E-Wallet";

        $autoFeatures[] = "{$trxText} & {$bankText}";

        // 3. Katalog Produk
        $autoFeatures[] = is_null($this->max_produk)
            ? 'Katalog Produk & Voucher Unlimited'
            : "Hingga {$this->max_produk} Katalog Produk & Voucher";

        // 4. Modul Lanjutan (jika ada menu Pro yang aktif)
        if (is_null($this->allowed_menus)) {
            $autoFeatures[] = 'Semua Modul Pro: Laba Rugi, Stok Opname & Rekap';
        } elseif (!empty($this->allowed_menus)) {
            $menuLabels = [
                'stok_opname' => 'Stok Opname',
                'riwayat_stok' => 'Riwayat Stok',
                'laporan_stok' => 'Laporan Stok',
                'laporan_saldo' => 'Laporan Saldo',
                'laba_rugi' => 'Laba Rugi',
                'rekap' => 'Rekap Laporan',
            ];
            $aktif = collect($this->allowed_menus)
                ->map(fn($key) => $menuLabels[$key] ?? null)
                ->filter()
                ->implode(', ');

            if ($aktif !== '') {
                $autoFeatures[] = "Termasuk Modul: {$aktif}";
            }
        }

        // Gabungkan dengan fitur manual dari textarea (tanpa duplikat)
        $manualFeatures = is_array($this->fitur) ? $this->fitur : [];

        return array_values(array_unique(array_merge($autoFeatures, $manualFeatures)));
    }
}