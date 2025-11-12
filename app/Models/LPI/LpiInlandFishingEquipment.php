<?php

namespace App\LPI\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;


class LpiInlandFishingEquipment extends Model
{
    protected $table = 'lpi_inland_fishing_equipments';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'full_inspection_lpi_id',
        'main_equipment_cm_id',
        'extra_equipment_1_cm_id',
        'extra_equipment_2_cm_id',
        'extra_equipment_3_cm_id',
        'extra_equipment_4_cm_id',
        'extra_equipment_5_cm_id',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
       
    ];

    protected static function booted()
    {
        // Auto-generate UUID
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }

            // Enforce the "1 main (required)" rule at the model layer
            if (empty($model->main_equipment_cm_id)) {
                throw new \InvalidArgumentException('main_equipment_cm_id is required.');
            }
        });

        // Hide soft-deleted rows by default
        static::addGlobalScope('not_soft_deleted', function (Builder $builder) {
            $builder->where('softdelete', false);
        });
    }
}
