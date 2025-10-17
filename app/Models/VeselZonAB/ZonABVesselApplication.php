<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\VeselZonAB\ZonABVesselSlp;
use App\Models\VeselZonAB\ZonABVesselLpiPeralatan;
use App\Models\VeselZonAB\ZonABVesselLpiVesel;
use App\Models\VeselZonAB\ZonABVesselLpiEnjin;
use App\Models\VeselZonAB\ZonABVesselLpiPelayaran;
use App\Models\VeselZonAB\ZonABVesselLpiKeselamatan;
use App\Models\VeselZonAB\ZonABVesselLpiPerikanan;
use App\Models\VeselZonAB\ZonABVesselLpiPemeriksaan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ZonABVesselApplication extends Model
{
    use HasFactory, SoftDeletes;

    // The table associated with the model
    protected $table = 'mppi_vessel_application';

    // The "type" of the primary key ID
    protected $keyType = 'string';

    // The primary key is NOT auto-incrementing because it is a uuid
    public $incrementing = false;

    protected $fillable = [
        'id',
        'user_id',
        'ref_no',
        'application_type_id',
        'application_status_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_ganti_kulit',
        'sequence_no',
        'status',
        'vessel_id',
        'approval_no',
        'general_arrangement_path',
        'approval_ga_no',
        'appointment_shipyard_letter_path',
        'ship_surveyor_path',
        'shipyard',
        'pin_no',
        'old_ssd_license',
        'old_ssd_grant',
        'is_appeal',
        'is_complete',
        'is_approved',
        'is_active',
    ];

    protected $casts = [
        'is_ganti_kulit' => 'boolean',
        'is_appeal' => 'boolean',
        'is_complete' => 'boolean',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function users()
    {
        return $this->belongsTo(ProfileUsers::class);
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id', 'id'); // Assume vessel UUID PK
    }

    public function applicationType()
    {
        return $this->belongsTo(CodeMaster::class, 'application_type_id');
    }

    public function applicationStatus()
    {
        return $this->belongsTo(CodeMaster::class, 'application_status_id');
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

    public function slp()
    {
        return $this->hasOne(ZonABVesselSlp::class, 'application_id');
    }

    // New LPI Section Relationships
    public function lpiVesel()
    {
        return $this->hasOne(ZonABVesselLpiVesel::class, 'application_id');
    }

    public function lpiEnjin()
    {
        return $this->hasOne(ZonABVesselLpiEnjin::class, 'application_id');
    }

    public function lpiPelayaran()
    {
        return $this->hasOne(ZonABVesselLpiPelayaran::class, 'application_id');
    }

    public function lpiKeselamatan()
    {
        return $this->hasOne(ZonABVesselLpiKeselamatan::class, 'application_id');
    }

    public function lpiPerikanan()
    {
        return $this->hasOne(ZonABVesselLpiPerikanan::class, 'application_id');
    }

    public function lpiPemeriksaan()
    {
        return $this->hasOne(ZonABVesselLpiPemeriksaan::class, 'application_id');
    }

    public function lpiPeralatan()
    {
        return $this->hasMany(ZonABVesselLpiPeralatan::class, 'application_id');
    }
}
