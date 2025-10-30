<?php

namespace App\Models\PP_PPV_04_A;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselMinuteOtherMatters extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ppv04a_vessel_minute_other_matters';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'minute_meeting_id',
        'issue',
        'action',
        'created_by',
        'updated_by',
    ];

    public function meeting()
    {
        return $this->belongsTo(ppv04aVesselMinuteMeeting::class, 'minute_meeting_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }
}
