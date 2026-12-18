<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'kategori',
        'judul',
        'halaman',
        'deskripsi',
        'lampiran',
        'status',
        'balasan_admin',
        'dibalas_pada',
    ];

    protected $casts = [
        'dibalas_pada' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori) {
            'bug' => 'Bug / Error Sistem',
            'selisih_data' => 'Selisih Saldo / Transaksi',
            'request_fitur' => 'Request Menu / Fitur',
            default => 'Pertanyaan / Lainnya',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diproses' => 'Diproses',
            'selesai' => 'Selesai',
            default => 'Menunggu',
        };
    }
}