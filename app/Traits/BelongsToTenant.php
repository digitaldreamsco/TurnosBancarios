<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    /**
     * Boot del trait
     */
    protected static function bootBelongsToTenant()
    {
        // Al crear un nuevo registro, asignar automáticamente el tenant_id
        static::creating(function ($model) {
            if (!$model->tenant_id && app()->bound('tenant')) {
                $model->tenant_id = app('tenant')->id;
            }
        });

        // Filtrar automáticamente por tenant_id en todas las consultas
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (app()->bound('tenant')) {
                $builder->where('tenant_id', app('tenant')->id);
            }
        });
    }

    /**
     * Relación con el tenant
     */
    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }
}
