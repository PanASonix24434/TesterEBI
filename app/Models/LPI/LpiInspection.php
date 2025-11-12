<?php

namespace App\Models\LPI;

use App\Models\Inspection;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LpiInspection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lpi_inspections';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'inspection_id',
        'remarks',
        'fishery_type',
        'owner_health',
        'vessel_condition',
        'vessel_originality',
        'hull_type',
        'vessel_type',
        'inspection_date',
        'end_date',
        'location',
        'attandane_form',
        'vessel_picture',
        'owner_inspector_picture',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'inspection_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function booted(): void
    {
        // Assign UUID
        static::creating(function (self $model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }

            // Auto-calc end_date if not set
            if ($model->inspection_date && empty($model->end_date)) {
                $model->end_date = $model->inspection_date->copy()->addMonthsNoOverflow(6);
            }
        });

        // If inspection_date changes later, keep end_date in sync
        static::updating(function (self $model) {
            if ($model->isDirty('inspection_date') && $model->inspection_date) {
                $model->end_date = $model->inspection_date->copy()->addMonthsNoOverflow(6);
            }
        });
    }

    public function getInspectionValidUntilAttribute(): ?Carbon
    {
        return $this->inspection_date?->copy()->addMonthsNoOverflow(6);
    }

    public function inspection()
    {
        return $this->belongsTo(Inspection::class, 'inspection_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    public function vesselDetail()
    {
        return $this->hasOne(LpiVessel::class,   'lpi_inspection_id');
    }

    public function engineDetail()
    {
        return $this->hasOne(LpiEngine::class,   'lpi_inspection_id');
    }

    public function equipmentDetail()
    {
        return $this->hasOne(LpiEquipment::class,   'lpi_inspection_id');
    }
}
