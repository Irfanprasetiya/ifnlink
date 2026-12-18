<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluars';

    protected $fillable = [
        'kode_keluar',
        'tenant_id',
        'produk_konter_id',
        'kategori',
        'qty',
        'tanggal',
        'keterangan',
        'user_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty' => 'integer',
    ];

    public const KATEGORI_LIST = [
        'rusak' => 'Barang Rusak / Cacat',
        'hilang' => 'Hilang / Selisih Opname',
        'retur' => 'Retur ke Supplier',
        'operasional' => 'Pemakaian Internal Toko',
        'kadaluarsa' => 'Kadaluarsa / Expired',
    ];

    public function getKategoriLabelAttribute(): string
    {
        return self::KATEGORI_LIST[$this->kategori] ?? ucfirst($this->kategori);
    }

    public function produk_konter()
    {
        return $this->belongsTo(ProdukKonter::class, 'produk_konter_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}