<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\VeselZonAB\ZonABVesselApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ZonABVesselLog extends Model
{
    use SoftDeletes;

    protected $table = 'mppi_vessel_log';

    // UUIDs as primary key
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Mass assignment
    protected $fillable = [
        'application_id',
        'application_status_id',
        'remarks',
        'sequence_no',
        'review_flag',
        'support_flag',
        'decision_flag',
        'confirmation_flag',
        'payment_flag',
        'additional_files',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_active',
    ];

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    // Automatically generate UUID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    /*
     * Relationships
     */

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id');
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
}
