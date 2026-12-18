<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use SoftDeletes;

    protected $table = 'tenants';
    protected $primaryKey = 'id_tenant';

    protected $fillable = [
        'nama_toko',
        'nama_pemilik',
        'email',
        'no_hp',
        'alamat',
        'logo',
        'domain',
        'plan_id',
        'status_langganan',
        'status_data',
        'tanggal_berakhir',
        'max_user',
        'max_cabang',
        'churned_at',
        'churn_reason',
        'deleted_by',
        'delete_reason',
    ];

    protected $casts = [
        'tanggal_berakhir' => 'datetime',
        'churned_at' => 'datetime',
        'max_user' => 'integer',
        'max_cabang' => 'integer',
    ];

    protected $appends = [
        'status_langganan_efektif',
        'is_expired',
        'is_trial',
    ];

    // ==================== Relasi ====================

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'tenant_id', 'id_tenant');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiBank::class, 'tenant_id', 'id_tenant');
    }

    public function cabang()
    {
        return $this->hasMany(Cabang::class, 'tenant_id', 'id_tenant');
    }

    public function daftarBanks()
    {
        return $this->hasMany(DaftarBank::class, 'tenant_id', 'id_tenant');
    }

    public function produks()
    {
        return $this->hasMany(Voucher::class, 'tenant_id', 'id_tenant');
    }

    // ==================== Accessor Status ====================

    public function getStatusLanggananEfektifAttribute(): string
    {
        $status = $this->status_langganan ?? 'unknown';

        if (in_array($status, ['active', 'trial'], true)) {
            if ($this->tanggal_berakhir && now()->greaterThan($this->tanggal_berakhir)) {
                return 'expired';
            }
        }

        return $status;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status_langganan_efektif === 'expired';
    }

    public function getIsTrialAttribute(): bool
    {
        return $this->status_langganan_efektif === 'trial';
    }

    // ==================== Cek Limit & Fitur ====================

    public function isSubscriptionActive(): bool
    {
        return in_array($this->status_langganan_efektif, ['active', 'trial'], true);
    }

    public function getLimitUser(): ?int
    {
        $limit = $this->plan ? $this->plan->max_user : $this->max_user;
        return ($limit === null || $limit === 0) ? null : (int) $limit;
    }

    public function getLimitCabang(): ?int
    {
        $limit = $this->plan ? $this->plan->max_cabang : $this->max_cabang;
        return ($limit === null || $limit === 0) ? null : (int) $limit;
    }

    public function getLimitBank(): ?int
    {
        $limit = $this->plan?->max_bank;
        return ($limit === null || $limit === 0) ? null : (int) $limit;
    }

    public function getLimitProduk(): ?int
    {
        $limit = $this->plan?->max_produk;
        return ($limit === null || $limit === 0) ? null : (int) $limit;
    }

    public function getLimitTransaksiHarian(): ?int
    {
        $limit = $this->plan?->max_transaksi_harian;
        return ($limit === null || $limit === 0) ? null : (int) $limit;
    }

    public function canAddUser(): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $limit = $this->getLimitUser();
        return is_null($limit) || $this->users()->count() < $limit;
    }

    public function canAddCabang(): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $limit = $this->getLimitCabang();
        return is_null($limit) || $this->cabang()->count() < $limit;
    }

    public function canAddBank(): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $limit = $this->getLimitBank();
        return is_null($limit) || $this->daftarBanks()->count() < $limit;
    }

    public function canAddProduk(): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $limit = $this->getLimitProduk();
        return is_null($limit) || $this->produks()->count() < $limit;
    }

    public function hasMenu(string $menuKey): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $allowed = $this->plan?->allowed_menus;

        if (is_null($allowed)) {
            return true;
        }

        return in_array($menuKey, $allowed, true);
    }

    public function canAddTransaction(): bool
    {
        if (!$this->isSubscriptionActive()) {
            return false;
        }

        $limitHarian = $this->getLimitTransaksiHarian();

        if (is_null($limitHarian)) {
            return true;
        }

        $todayRecords = $this->transaksi()
            ->whereDate('waktu_transaksi', today())
            ->count();

        return $todayRecords < ($limitHarian * 2);
    }

    public function getSisaTransaksiAttribute()
    {
        $limitHarian = $this->getLimitTransaksiHarian();

        if (is_null($limitHarian)) {
            return 'Unlimited';
        }

        $todayRecords = $this->transaksi()
            ->whereDate('waktu_transaksi', today())
            ->count();

        return max(0, $limitHarian - (int) floor($todayRecords / 2));
    }

    public function hasLabaRugiFeature(): bool
    {
        return $this->hasMenu('laba_rugi');
    }

    public function getOwnerUserAttribute()
    {
        return $this->users()->where('role', 'super_admin')->first();
    }

    // ==================== Scope & Locked ====================

    public function scopeActive($query)
    {
        return $query->whereIn('status_langganan', ['active', 'trial'])
            ->where(function ($q) {
                $q->whereNull('tanggal_berakhir')
                    ->orWhere('tanggal_berakhir', '>=', now());
            });
    }

    public function isLocked(): bool
    {
        return !$this->isSubscriptionActive();
    }
}