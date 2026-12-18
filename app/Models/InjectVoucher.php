<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InjectVoucher extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'kode_inject',
        'tenant_id',
        'cabang_id',
        'user_id',
        'bank_id',
        'voucher_kosongan_id',
        'voucher_jadi_id',
        'metode_output',
        'qty',
        'hpp_kosongan',
        'modal_server_satuan',
        'total_modal_server',
        'hpp_jadi_satuan',
        'harga_jual_satuan',
        'penjualan_id',
        'nomor_tujuan',
        'keterangan',
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function voucherKosongan()
    {
        return $this->belongsTo(Voucher::class, 'voucher_kosongan_id');
    }

    public function voucherJadi()
    {
        return $this->belongsTo(Voucher::class, 'voucher_jadi_id');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class);
    }
}