<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokOpnameDetail extends Model
{
    protected $guarded = ['id'];

    public function opname()
    {
        return $this->belongsTo(StokOpname::class, 'stok_opname_id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function getNamaProdukAttribute(): string
    {
        return $this->voucher->nama_produk ?? ('Produk #' . $this->voucher_id);
    }

    public function getKodeProdukAttribute(): string
    {
        return $this->voucher->kode_produk
            ?? $this->voucher->kode_voucher
            ?? $this->voucher->kode
            ?? '';
    }
}