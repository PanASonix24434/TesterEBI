<?php

namespace App\Models\PP_PPV_08_A;

use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use App\Models\PP_PPV_08_A\ppv04aVesselApplication;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselPemantauan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04a_vessel_pemantauan';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'application_id',

        'inspection_date',
        'inspection_time',
        'inspection_place',
        'base_id',
        'inspector_name',
        'inspector_workplace',
        'inspector_position',

        'engine_brand',
        'engine_model',
        'horsepower',
        'engine_no',
        'has_turbo',
        'engine_pev',
        'engine_pev_no',
        'is_brand_new',
        'fueltank_unit',
        'fueltank_capacity',
        'generator_hp',
        'generator_power',

        'udv_length',
        'udv_width',
        'udv_depth',
        'udv_tonnage',
        'ugv_a',
        'ugv_b',
        'ugv_c',
        'ugv_d',
        'ugv_e',
        'ugv_f',

        'remarks',

        'vessel_picture_1_path',
        'vessel_picture_2_path',
        'vessel_picture_3_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',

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
        'inspection_date' => 'date',
        'has_turbo' => 'boolean',
        'engine_pev' => 'boolean',
        'is_brand_new' => 'boolean',
        'is_confirm' => 'boolean',
        'fueltank_unit' => 'integer',
        'fueltank_capacity' => 'decimal:2',
        'generator_hp' => 'decimal:2',
        'generator_power' => 'decimal:2',
        'udv_length' => 'decimal:2',
        'udv_width' => 'decimal:2',
        'udv_depth' => 'decimal:2',
        'udv_tonnage' => 'decimal:2',
        'ugv_a' => 'decimal:2',
        'ugv_b' => 'decimal:2',
        'ugv_c' => 'decimal:2',
        'ugv_d' => 'decimal:2',
        'ugv_e' => 'decimal:2',
        'ugv_f' => 'decimal:2',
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
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id', 'id');
    }
}