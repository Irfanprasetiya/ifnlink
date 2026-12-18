<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'penjualan_id',
        'tenant_id',
        'cabang_id',
        'voucher_id',
        'qty',
        'harga_satuan',
        'subtotal',
        'diskon', // ✅
        'total_setelah_diskon', // ✅
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id_tenant');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }
}