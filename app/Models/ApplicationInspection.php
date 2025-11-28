<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ApplicationInspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'application_inspection';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'inspection_type',
        'inspection_date',
        'inspection_time',
        'inspection_location',
        'inspection_result',
        'inspection_officer',
        'inspection_officer_position',
        'inspection_officer_location',
        'engine_brand',
        'engine_module',
        'engine_horsepower',
        'engine_number',
        'engine_has_turbo',
        'engine_condition',
        'engine_has_pev',
        'engine_pev_number',
        'engine_oil_tanks',
        'engine_oil_capacity',
        'generator_horsepower',
        'generator_power',
        'engine_picture_path',
        'engine_no_picture_path',
        'pev_no_picture_path',
        'turbo_picture_path',
        'generator_picture_path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    /**
     * Auto-generate UUID when creating a new record.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    /**
     * Example: relationship with Application model
     */
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }
}
