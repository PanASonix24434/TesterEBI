<?php

namespace App\Models;

use App\Models\LPI\LpiInspection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'inspections';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'application_id',
        'vessel_id',
        'type',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'inspection_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id', 'id');
    }

    // Many LPIs per inspection
    public function lpiInspections()
    {
        return $this->hasOne(LpiInspection::class, 'inspection_id');
    }

    public function lpiInspection()
    {
        return $this->hasOne(LpiInspection::class, 'inspection_id');
    }

    // Singleton latest LPI
    public function latestLpiInspection()
    {
        return $this->hasOne(LpiInspection::class, 'inspection_id')
            ->latestOfMany('inspection_date'); // or ->latestOfMany()
    }
}
