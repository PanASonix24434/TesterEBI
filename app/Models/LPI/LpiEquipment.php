<?php

namespace App\Models\LPI;

use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LpiEquipment extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_equipments';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',
        'main_equipment_id',
        'additional_equipment_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function inspection()
    {
        return $this->belongsTo(LpiInspection::class, 'lpi_inspection_id', 'id');
    }

    // Items are keyed by the same lpi_inspection_id
    public function items()
    {
        return $this->hasMany(LpiEquipmentItem::class, 'lpi_inspection_id', 'lpi_inspection_id');
    }

    public function scopeForInspection($query, string $inspectionId)
    {
        return $query->where('lpi_inspection_id', $inspectionId);
    }

    public function codeMasterMain()
    {
        return $this->hasMany(CodeMaster::class, 'main_equipment_id', 'id');
    }

    public function codeMasterAdd()
    {
        return $this->hasMany(CodeMaster::class, 'additional_equipment_id', 'id');
    }
}
