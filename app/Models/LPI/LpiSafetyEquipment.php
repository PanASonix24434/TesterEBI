<?php

namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;

class LpiSafetyEquipment extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_safety_equipments';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',
        'jacket_status',
        'jacket_quantity',
        'jacket_condition',
        'bouya_status',
        'bouya_quantity',
        'bouya_condition',
        'fire_extinguisher_status',
        'fire_extinguisher_quantity',
        'fire_extinguisher_condition',
        'wireless_radio_status',
        'wireless_radio_quantity',
        'wireless_radio_condition',
        'safety_raft',
        'safety_raft_quantity',
        'safety_raft_condition',
        'jacket_picture_path',
        'raft_picture_path',
        'fire_extinguisher_picture_path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'jacket_status' => 'bool',
        'jacket_quantity' => 'integer',
        'jacket_condition' => 'bool',
        'bouya_status' => 'bool',
        'bouya_quantity' => 'integer',
        'bouya_condition' => 'bool',
        'fire_extinguisher_status' => 'bool',
        'fire_extinguisher_quantity' => 'integer',
        'fire_extinguisher_condition' => 'bool',
        'wireless_radio_status' => 'bool',
        'wireless_radio_quantity' => 'integer',
        'wireless_radio_condition' => 'bool',
        'safety_raft' => 'bool',
        'safety_raft_quantity' => 'integer',
        'safety_raft_condition' => 'bool',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function inspection()
    {
        return $this->belongsTo(LpiInspection::class, 'lpi_inspection_id', 'id');
    }
}
