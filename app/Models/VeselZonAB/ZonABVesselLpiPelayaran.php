<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiPelayaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_pelayaran';

    protected $fillable = [
        'application_id',
        
        // Shipping Lights
        'shipping_lights_status',
        'shipping_lights_quantity',
        'shipping_lights_condition',
        
        // MTU
        'mtu_status',
        'mtu_quantity',
        'mtu_condition',
        
        // AIS
        'ais_status',
        'ais_quantity',
        'ais_condition',
        
        // GPS
        'gps_status',
        'gps_quantity',
        'gps_condition',
        
        // CCTV
        'cctv_status',
        'cctv_quantity',
        'cctv_condition',
        
        // Pictures
        'mtu_ais_picture_path',
        'shipping_lights_picture_path',
        'cctv_picture_path',
        
        // Audit fields
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'application_id' => 'string',
        'created_by' => 'string',
        'updated_by' => 'string',
        'deleted_by' => 'string',
        
        // Boolean fields
        'shipping_lights_status' => 'boolean',
        'shipping_lights_condition' => 'boolean',
        'mtu_status' => 'boolean',
        'mtu_condition' => 'boolean',
        'ais_status' => 'boolean',
        'ais_condition' => 'boolean',
        'gps_status' => 'boolean',
        'gps_condition' => 'boolean',
        'cctv_status' => 'boolean',
        'cctv_condition' => 'boolean',
        
        // Numeric fields
        'shipping_lights_quantity' => 'integer',
        'mtu_quantity' => 'integer',
        'ais_quantity' => 'integer',
        'gps_quantity' => 'integer',
        'cctv_quantity' => 'integer',
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
