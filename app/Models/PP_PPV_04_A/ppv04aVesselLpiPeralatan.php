<?php

namespace App\Models\PP_PPV_04_A;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselLpiPeralatan extends Model
{
    protected $table = 'ppv04a_vessel_lpi_peralatan';

    // Timestamps
    public $timestamps = true;

    // Primary key setup
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Mass assignment fields
    protected $fillable = [
        'application_id',
        'tools_found',
        'equipment_name',
        'equipment_type',
        'quantity',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tools_found' => 'boolean',
        'quantity' => 'integer',
    ];

    public function application()
    {
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
