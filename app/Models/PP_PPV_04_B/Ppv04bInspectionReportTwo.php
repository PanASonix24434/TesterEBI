<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bInspectionReportTwo extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_inspection_report_two';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'ppv04b_id',
        'udv_length_two',
        'udv_width_two',
        'udv_depth_two',
        'udv_tonnage_two',
        'ugv_a_two',
        'ugv_b_two',
        'ugv_c_two',
        'ugv_d_two',
        'ugv_e_two',
        'ugv_f_two',
        'vessel_picture_right_path_two',
        'vessel_picture_left_path_two',
        'vessel_picture_front_path_two',
        'vessel_picture_back_path_two',
        'vessel_picture_overall_path_two',
        'engine_brand_two',
        'engine_model_two',
        'horsepower_two',
        'engine_no_two',
        'has_turbo_two',
        'is_brand_new_two',
        'engine_pev_two',
        'engine_pev_no_two',
        'fueltank_unit_two',
        'fueltank_capacity_two',
        'generator_hp_two',
        'generator_power_two',
        'engine_pic_path_two',
        'engine_no_pic_path_two',
        'engine_pev_no_pic_path_two',
        'engine_turbo_pic_path_two',
        'engine_generator_pic_path_two',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'udv_length_two' => 'float',
        'udv_width_two' => 'float',
        'udv_depth_two' => 'float',
        'udv_tonnage_two' => 'float',
        'ugv_a_two' => 'float',
        'ugv_b_two' => 'float',
        'ugv_c_two' => 'float',
        'ugv_d_two' => 'float',
        'ugv_e_two' => 'float',
        'ugv_f_two' => 'float',
        'horsepower_two' => 'float',
        'has_turbo_two' => 'boolean',
        'is_brand_new_two' => 'boolean',
        'engine_pev_two' => 'boolean',
        'fueltank_unit_two' => 'integer',
        'fueltank_capacity_two' => 'float',
        'generator_hp_two' => 'float',
        'generator_power_two' => 'float',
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