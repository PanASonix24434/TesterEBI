<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\VeselZonAB\ZonABVesselApplication;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ZonABVesselMesyuarat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_mesyuarat';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'mesyuarat_type_id',
        'reference_no',
        'mesyuarat_date',
        'limbungan_name',
        'limbungan_location',
        'limbungan_district',
        'limbungan_state',
        'start_project',
        'end_project',
        'duration',
        'is_reviewed',
        'reviewed_by',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Assign UUID automatically if not set
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Relationships

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id', 'id');
    }

    public function mesyuaratType()
    {
        return $this->belongsTo(CodeMaster::class, 'mesyuarat_type_id', 'id');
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
