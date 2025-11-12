<?php

namespace App\Models\LPI;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LpiNavigationEquipment extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'lpi_navigations';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'lpi_inspection_id',

        // Lampu Pelayaran
        'shipping_lights_status',
        'shipping_lights_quantity',
        'shipping_lights_condition',
        'shipping_lights_picture_path',

        // EMS/CCTV
        'ems_status',
        'ems_quantity',
        'ems_condition',
        'ems_picture_path',

        // MTU
        'mtu_status',
        'mtu_serial_no',
        'mtu_active',
        'mtu_picture_path',

        // AIS
        'ais_status',
        'ais_serial_no',
        'ais_active',
        'ais_picture_path',

        // GPS
        'gps_status',
        'gps_serial_no',
        'gps_condition',
    ];

    protected $casts = [
        'lpi_inspection_id'           => 'string',

        'shipping_lights_status'      => 'boolean',
        'shipping_lights_quantity'    => 'integer',
        'shipping_lights_condition'   => 'boolean',

        'ems_status'                  => 'boolean',
        'ems_quantity'                => 'integer',
        'ems_condition'               => 'boolean',

        'mtu_status'                  => 'boolean',
        'mtu_active'                  => 'boolean',

        'ais_status'                  => 'boolean',
        'ais_active'                  => 'boolean',

        'gps_status'                  => 'boolean',
        'gps_condition'               => 'boolean',
    ];

    public function lpiInspection(): BelongsTo
    {
        return $this->belongsTo(LpiInspection::class, 'lpi_inspection_id', 'id');
    }

    public function scopeForInspection($query, string $inspectionId)
    {
        return $query->where('lpi_inspection_id', $inspectionId);
    }
}
