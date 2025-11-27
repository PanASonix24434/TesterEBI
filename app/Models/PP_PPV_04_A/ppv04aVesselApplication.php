<?php

namespace App\Models\PP_PPV_04_A;

use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\PP_PPV_04_A\ppv04aVesselExtraFile;
use Illuminate\Support\Str;

class ppv04aVesselApplication extends Model
{
    use HasFactory, SoftDeletes;

    // The table associated with the model
    protected $table = 'ppv04a_vessel_application';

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
        'shipyard',
        'pin_no',
        'ssd_no',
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
        return $this->hasOne(ppv04aVesselSlp::class, 'application_id');
    }

    public function extraFiles()
{
    return $this->hasMany(ppv04aVesselExtraFile::class, 'application_id');
}

}