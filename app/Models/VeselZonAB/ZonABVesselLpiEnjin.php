<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiEnjin extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_enjin';

    protected $fillable = [
        'application_id',
        
        // Engine Specifications
        'engine_brand',
        'engine_model',
        'engine_has_turbo',
        'turbo_hp',
        'engine_no',
        
        // PEV Section
        'has_pev',
        'pev_no',
        
        // Engine Pictures
        'engine_picture_path',
        'engine_no_picture_path',
        'pev_no_picture_path',
        'turbo_picture_path',
        'generator_picture_path',
        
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
        'engine_has_turbo' => 'boolean',
        'has_pev' => 'boolean',
        
        // Numeric fields
        'turbo_hp' => 'integer',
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
