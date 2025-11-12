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

class ppv04aVesselLaporan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04a_vessel_laporan';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'application_id',

        'date_meeting',
        'time_meeting',
        'location',
        'base',
        'officer_incharge',
        'officer_position',
        'place_incharge',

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

        'GA_no',
        'GA_date',

        'engine_brand',
        'engine_model',
        'horsepower',
        'engine_no',
        'has_turbo',
        'is_brand_new',
        'engine_pev',
        'engine_pev_no',
        'fueltank_unit',
        'fueltank_capacity',
        'generator_hp',
        'generator_power',

        'vessel_picture_right_path',
        'vessel_picture_left_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',

        'engine_pic_path',
        'engine_no_pic_path',
        'engine_pev_no_pic_path',
        'engine_turbo_pic_path',
        'engine_generator_pic_path',

        'created_by',
        'remarks',
        'is_confirm',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'has_turbo' => 'boolean',
        'engine_pev' => 'boolean',
        'is_confirm' => 'boolean',
        'is_brand_new' => 'boolean',
        'time_meeting' => 'datetime',
    ];

    protected $dates = [
        'GA_date',
        'deleted_at',
        'created_at',
        'updated_at',
        'date_meeting'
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