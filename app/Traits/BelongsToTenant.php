<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        // Otomatis isi tenant_id saat membuat record baru
        static::creating(function ($model) {
            if (empty($model->tenant_id) && auth()->check() && auth()->user()->tenant_id) {
                $model->tenant_id = auth()->user()->tenant_id;
            }
        });

        // Otomatis filter semua query berdasarkan tenant_id user yang login
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (auth()->check() && auth()->user()->tenant_id) {
                $table = $builder->getModel()->getTable();
                $builder->where("{$table}.tenant_id", auth()->user()->tenant_id);
            }
        });
    }
}