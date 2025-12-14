<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiKeselamatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_keselamatan';

    protected $fillable = [
        'application_id',
        
        // Life Jacket
        'jacket_status',
        'jacket_quantity',
        'jacket_condition',
        
        // Bouy
        'bouya_status',
        'bouya_quantity',
        'bouya_condition',
        
        // Fire Extinguisher
        'fire_extinguisher_status',
        'fire_extinguisher_quantity',
        'fire_extinguisher_condition',
        
        // Life Raft
        'life_raft_status',
        'life_raft_quantity',
        'life_raft_condition',
        
        // Wireless Radio
        'wireless_radio_status',
        'wireless_radio_quantity',
        'wireless_radio_condition',
        
        // Pictures
        'jacket_picture_path',
        'fire_extinguisher_picture_path',
        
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
        'jacket_status' => 'boolean',
        'jacket_condition' => 'boolean',
        'bouya_status' => 'boolean',
        'bouya_condition' => 'boolean',
        'fire_extinguisher_status' => 'boolean',
        'fire_extinguisher_condition' => 'boolean',
        'life_raft_status' => 'boolean',
        'life_raft_condition' => 'boolean',
        'wireless_radio_status' => 'boolean',
        'wireless_radio_condition' => 'boolean',
        
        // Numeric fields
        'jacket_quantity' => 'integer',
        'bouya_quantity' => 'integer',
        'fire_extinguisher_quantity' => 'integer',
        'life_raft_quantity' => 'integer',
        'wireless_radio_quantity' => 'integer',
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
