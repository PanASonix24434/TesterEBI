<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselMesyuarat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ZonABVesselMesyuaratLog extends Model
{
    use HasFactory, SoftDeletes;
    
    // Table name (since it's not the plural Eloquent expects)
    protected $table = 'mppi_vessel_mesyuarat_log';

    // Primary key (type is char(36) UUID)
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Allow mass assignment for these fields
    protected $fillable = [
        'id',
        'mesyuarat_id',
        'remarks',
        'review_flag',
        'support_flag',
        'decision_flag',
        'confirmation_flag',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_active',
    ];

    // Let Laravel manage timestamps
    public $timestamps = true;

    // Use soft deletes
    protected $dates = ['deleted_at'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Example relationship: A log belongs to a Mesyuarat
    public function mesyuarat()
    {
        return $this->belongsTo(ZonABVesselMesyuarat::class, 'mesyuarat_id', 'id');
    }
}
