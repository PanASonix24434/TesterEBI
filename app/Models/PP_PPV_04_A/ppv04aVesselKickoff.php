<?php

namespace App\Models\PP_PPV_04_A;
use App\Models\User;
use App\Models\Vessel;
use App\Models\CodeMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class ppv04aVesselKickoff extends Model
{
    // Table name (optional since Laravel will infer it, but explicit for clarity)
    protected $table = 'ppv04a_vessel_kickoff';

    // Timestamps
    public $timestamps = false;

    // Primary key setup
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    // Mass assignment fields
    protected $fillable = [
        'application_id',
        'application_type_id',
        'type_meeting',
        'meeting_place',
        'suggested_date',
        'new_date',
        'meeting_time',
        'new_meeting_time',
        'shipyard_suggestion',
        'new_shipyard_suggestion',
        'persetujuan',
        'inspector_one_id',
        'inspector_two_id',
        'vessel_pic_1_path',
        'vessel_pic_2_path',
        'vessel_pic_3_path',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Dates mutator (if you'd like Carbon instances for date fields)
    protected $dates = [
        'suggested_date',
        'new_date',
    ];

    protected $casts = [
        'meeting_time' => 'datetime', // This is the key change!
        'new_meeting_time' => 'datetime',
        // ... any other casts you might have
    ];

    // Relationships

    public function application()
    {
        return $this->belongsTo(ppv04aVesselApplication::class, 'application_id');
    }

    public function typeMeeting()
    {
        return $this->belongsTo(CodeMaster::class, 'application_type_id');
    }

    public function inspectorOne()
    {
        return $this->belongsTo(User::class, 'inspector_one_id');
    }

    public function inspectorTwo()
    {
        return $this->belongsTo(User::class, 'inspector_two_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
