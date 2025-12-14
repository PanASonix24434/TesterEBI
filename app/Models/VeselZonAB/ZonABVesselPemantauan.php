<?php

namespace App\Models\VeselZonAB;


use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\VeselZonAB\ZonABVesselApplication;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ZonABVesselPemantauan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_pemantauan';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'application_id',

        'engine_brand',
        'engine_model',
        'horsepower',
        'engine_no',
        'has_turbo',
        'engine_pev',
        'engine_pev_no',

        'vessel_picture_1_path',
        'vessel_picture_2_path',
        'vessel_picture_3_path',

        'engine_pic_path',
        'engine_no_pic_path',
        'engine_pev_no_pic_path',
        'engine_turbo_pic_path',
        'engine_generator_pic_path',

        'is_confirm',

        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'has_turbo' => 'boolean',
        'engine_pev' => 'boolean',
        'is_confirm' => 'boolean',
    ];

    protected $dates = [
        'deleted_at',
        'created_at',
        'updated_at'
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

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id', 'id');
    }
}
