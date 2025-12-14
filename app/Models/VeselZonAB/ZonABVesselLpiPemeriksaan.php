<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\User;

class ZonABVesselLpiPemeriksaan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_lpi_pemeriksaan';

    protected $fillable = [
        'application_id',
        
        // Inspection Details
        'inspection_date',
        'inspection_notes',
        'attendance_form_path',
        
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
        
        // Date fields
        'inspection_date' => 'date',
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
