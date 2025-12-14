<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiPerikanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_perikanan';

    protected $fillable = [
        'application_id',
        
        // Fishing Equipment
        'has_echo_sounder',
        'has_sonar',
        'has_net_hauler',
        'has_power_block',
        'fish_compartment_quantity',
        'has_rsw',
        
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
        'has_echo_sounder' => 'boolean',
        'has_sonar' => 'boolean',
        'has_net_hauler' => 'boolean',
        'has_power_block' => 'boolean',
        'has_rsw' => 'boolean',
        
        // Numeric fields
        'fish_compartment_quantity' => 'integer',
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
