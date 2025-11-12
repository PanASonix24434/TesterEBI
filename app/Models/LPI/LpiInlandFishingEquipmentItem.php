<?php

namespace App\LPI\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;


class LpiInlandFishingEquipmentItem extends Model
{
    protected $table = 'lpi_inland_fishing_equipment_items';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'full_inspection_lpi_id',
        'equipment_id',
        'type',       // main | extra
        'quantity',
        'condition',  // 1=Baik, 0=Rosak
        'position',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'condition' => 'integer',
        'position' => 'integer',
       
    ];

    protected static function booted()
    {
        // Auto-generate UUID
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });

        // Exclude soft-deleted by default
        static::addGlobalScope('not_soft_deleted', function (Builder $builder) {
            $builder->where('softdelete', false);
        });
    }

    /** Scopes */
    public function scopeMain(Builder $q): Builder
    {
        return $q->where('type', 'main');
    }

    public function scopeExtra(Builder $q): Builder
    {
        return $q->where('type', 'extra');
    }
}
