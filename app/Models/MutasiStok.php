<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiStok extends Model
{
    protected $table = 'mutasi_stoks';

    protected $fillable = [
        'kode_mutasi',
        'tenant_id',
        'voucher_id',
        'cabang_asal_id',
        'cabang_tujuan_id',
        'qty',
        'tanggal',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty' => 'integer',
    ];

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function cabangAsal()
    {
        return $this->belongsTo(Cabang::class, 'cabang_asal_id');
    }

    public function cabangTujuan()
    {
        return $this->belongsTo(Cabang::class, 'cabang_tujuan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}