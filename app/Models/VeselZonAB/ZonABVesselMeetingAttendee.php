<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ZonABVesselMeetingAttendee extends Model
{
    use SoftDeletes;

    protected $table = 'meeting_attendees';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'meeting_id',
        'application_id',
        'name',
        'position',
        'type',          // fixed | extra
        'status',        // hadir | tidak_hadir
        'display_order',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    // Hubungan ke parent Meeting (tiada constraint ke users/application)
    public function meeting()
    {
        return $this->belongsTo(ZonABVesselMeeting::class);
    }
}
