<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\User;


class ZonABVesselMeetingInvitation extends Model
{
    use HasFactory, SoftDeletes;

    // Table name
    protected $table = 'mppi_vessel_meeting_invitation';

    // Primary key configuration
    protected $keyType = 'string';
    public $incrementing = false;

    // Mass assignment fields
    protected $fillable = [
        'id',
        'minute_meeting_id',
        'user_id',
        'name',
        'position',
        'attendance',
    ];

    // Auto-generate UUID on creation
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
    public function minuteMeeting()
    {
        return $this->belongsTo(ZonABVesselMinuteMeeting::class, 'minute_meeting_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id');
    }
}
