<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\VeselZonAB\ZonABVesselMeetingInvitation;

class ZonABVesselMinuteMeeting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mppi_vessel_minute_meeting';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'application_id',
        'meeting_title',
        'meeting_date',
        'meeting_time',
        'meeting_location',
        'chairperson_name',
        'secretary_name',
        'reference_number',
        'attendance',
        'absentees',
        'discussion_items',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'meeting_date',
    ];

    protected $casts = [
        'meeting_time' => 'string',
        'discussion_items' => 'array',
    ];

    protected static function boot()
{
    parent::boot();

    static::creating(function ($model) {
        $model->{$model->getKeyName()} = (string) Str::uuid();
    });
}

    public function application()
    {
        return $this->belongsTo(ZonABVesselApplication::class, 'application_id');
    }

    public static function generateReferenceNumber()
    {
        $today = Carbon::now()->format('Ymd');
        $prefix = "KM-{$today}-";
        
        // Get the last reference number for today
        $lastRecord = self::where('reference_number', 'like', $prefix . '%')
            ->orderBy('reference_number', 'desc')
            ->first();
        
        if ($lastRecord) {
            // Extract the sequential number and increment it
            $lastNumber = (int) substr($lastRecord->reference_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format the sequential number with leading zeros
        $sequentialNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        return $prefix . $sequentialNumber;
    }

    public function messages()
    {
        return $this->hasMany(ZonABVesselMinuteMessage::class, 'minute_meeting_id');
    }
    public function discussions()
    {
        return $this->hasMany(ZonABVesselMinuteDiscussion::class, 'minute_meeting_id');
    }
    public function attendance()
    {
        return $this->hasMany(ZonABVesselMeetingAttendance::class, 'minute_meeting_id');
    }

    public function invitations()
    {
        return $this->hasMany(ZonABVesselMeetingInvitation::class, 'minute_meeting_id');
    }

    /**
     * Update attendance and absentees based on invitation data
     */
    public function updateAttendanceFromInvitations()
    {
        $invitations = $this->invitations()->with('user')->get();
        
        $attendanceIds = [];
        $absenteesIds = [];
        
        foreach ($invitations as $invitation) {
            if ($invitation->user) {
                // For now, we'll assume all invited are present
                // This can be updated when attendance is actually taken
                $attendanceIds[] = $invitation->user->id;
            }
        }
        
        $this->update([
            'attendance' => implode(',', $attendanceIds),
            'absentees' => implode(',', $absenteesIds),
        ]);
    }
}
