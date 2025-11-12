<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bInspectionReportOne extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_inspection_report_one';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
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
        'vessel_picture_right_path',
        'vessel_picture_left_path',
        'vessel_picture_front_path',
        'vessel_picture_back_path',
        'vessel_picture_overall_path',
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
        'engine_pic_path',
        'engine_no_pic_path',
        'engine_pev_no_pic_path',
        'engine_turbo_pic_path',
        'engine_generator_pic_path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'udv_length' => 'float',
        'udv_width' => 'float',
        'udv_depth' => 'float',
        'udv_tonnage' => 'float',
        'ugv_a' => 'float',
        'ugv_b' => 'float',
        'ugv_c' => 'float',
        'ugv_d' => 'float',
        'ugv_e' => 'float',
        'ugv_f' => 'float',
        'horsepower' => 'float',
        'has_turbo' => 'boolean',
        'is_brand_new' => 'boolean',
        'engine_pev' => 'boolean',
        'fueltank_unit' => 'integer',
        'fueltank_capacity' => 'float',
        'generator_hp' => 'float',
        'generator_power' => 'float',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $model): void {
            if (! $model->getKey()) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function ppv04b()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }
}
