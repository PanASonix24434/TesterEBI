<?php

namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class LpiEquipmentItem extends Model
{
    use SoftDeletes, HasUuids;

    protected $table = 'lpi_equipment_items';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',
        'group_id',
        'equipment_id',
        'quantity',
        'note',
        'created_by','updated_by','deleted_by',
    ];

    protected $casts = [
        'group_id'    => 'integer',
        'equipment_id'=> 'integer',
        'quantity'    => 'integer',
    ];

    public function inspection()
    {
        return $this->belongsTo(LpiInspection::class, 'lpi_inspection_id', 'id');
    }

    // Convenience back-reference to header via lpi_inspection_id
    public function equipmentHeader()
    {
        return $this->belongsTo(LpiEquipment::class, 'lpi_inspection_id', 'lpi_inspection_id');
    }

    public function scopeForInspection($query, string $inspectionId)
    {
        return $query->where('lpi_inspection_id', $inspectionId);
    }
}
