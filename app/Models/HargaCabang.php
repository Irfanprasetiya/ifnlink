<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HargaCabang extends Model
{
    use HasFactory, SoftDeletes, BelongsToTenant;

    protected $table = 'harga_cabang';

    protected $fillable = [
        'tenant_id',
        'cabang_id',
        'voucher_id',
        'harga_jual',
        'harga_beli',
        'tanggal_mulai',
        'tanggal_berakhir',
        'is_active',
        'catatan',
    ];

    protected $casts = [
        'harga_jual' => 'decimal:2',
        'harga_beli' => 'decimal:2',
        'tanggal_mulai' => 'date:Y-m-d',
        'tanggal_berakhir' => 'date:Y-m-d',
        'is_active' => 'boolean',
    ];

    // ========== RELATIONSHIPS ==========

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'cabang_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id_tenant');
    }

    // ========== SCOPES ==========

    /**
     * Scope: hanya harga yang aktif (is_active + dalam rentang tanggal hari ini)
     */
    public function scopeAktif($query, ?string $tanggal = null)
    {
        $targetDate = $tanggal ?: Carbon::today('Asia/Jakarta')->toDateString();

        return $query->where('is_active', true)
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('tanggal_mulai')
                    ->orWhereDate('tanggal_mulai', '<=', $targetDate);
            })
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('tanggal_berakhir')
                    ->orWhereDate('tanggal_berakhir', '>=', $targetDate);
            });
    }

    /**
     * Scope: filter per cabang
     */
    public function scopeForCabang($query, $cabangId)
    {
        return $query->where('cabang_id', $cabangId);
    }

    /**
     * Scope: filter per tenant
     */
    public function scopeForTenant($query, $tenantId)
    {
        return $query->where('tenant_id', $tenantId);
    }

    // ========== HELPERS ==========

    /**
     * Cek apakah harga masih berlaku pada tanggal tertentu (default hari ini)
     */
    public function isBerlaku(?string $tanggal = null): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $targetDate = Carbon::parse($tanggal ?: Carbon::today('Asia/Jakarta')->toDateString(), 'Asia/Jakarta')->startOfDay();

        if ($this->tanggal_mulai && $this->tanggal_mulai->copy()->startOfDay()->gt($targetDate)) {
            return false;
        }

        if ($this->tanggal_berakhir && $this->tanggal_berakhir->copy()->startOfDay()->lt($targetDate)) {
            return false;
        }

        return true;
    }

    /**
     * Ambil harga efektif untuk cabang tertentu
     */
    public static function getHarga($cabangId, $voucherId, ?string $tanggal = null)
    {
        $harga = self::forCabang($cabangId)
            ->where('voucher_id', $voucherId)
            ->aktif($tanggal)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->first();

        if ($harga) {
            return [
                'harga_jual' => (float) $harga->harga_jual,
                'harga_beli' => $harga->harga_beli !== null ? (float) $harga->harga_beli : 0,
                'sumber' => 'custom',
                'harga_cabang_id' => $harga->id,
            ];
        }

        $voucher = Voucher::find($voucherId);

        return [
            'harga_jual' => (float) ($voucher?->harga_jual ?? 0),
            'harga_beli' => (float) ($voucher?->harga_beli ?? 0),
            'sumber' => 'master',
            'harga_cabang_id' => null,
        ];
    }
}