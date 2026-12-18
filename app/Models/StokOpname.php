<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokOpname extends Model
{
    use HasFactory, BelongsToTenant;
    protected $table = 'stok_opnames';

    protected $guarded = ['id'];

    protected $fillable = [
        'kode_opname',
        'tenant_id',
        'cabang_id',
        'user_id',
        'tanggal_opname',
        'catatan',
    ];

    protected $casts = [
        'tanggal_opname' => 'date',
        'approved_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id', 'id_tenant');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details()
    {
        return $this->hasMany(StokOpnameDetail::class);
    }
}