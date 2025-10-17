<?php

namespace App\Models\VeselZonAB;

use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Custom pivot model for the mppi_vessel_meeting_attendance table.
 */
class ZonABVesselMeetingAttendance extends Pivot
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mppi_vessel_meeting_attendance';

    /**
     * Indicates if the IDs are auto-incrementing.
     * Pivot tables without a dedicated 'id' column should have this set to false.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'minute_meeting_id',
        'user_id',
        'name',
        'position',
        'is_present',
        'created_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_present' => 'boolean',
    ];

    /**
     * Get the meeting that this attendance record belongs to.
     */
    public function minuteMeeting(): BelongsTo
    {
        // Assuming the model is named ZonABVesselMinuteMeeting
        return $this->belongsTo(ZonABVesselMinuteMeeting::class, 'minute_meeting_id');
    }

    /**
     * Get the user that this attendance record belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
