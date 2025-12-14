<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ZonABVesselMeeting extends Model
{
    use SoftDeletes;

    // Guna UUID sebagai PK
    protected $table = 'meetings';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
        'reference_no',
        'title',
        'date',
        'time',
        'note_taker',
        'location',
        'mc',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // Auto-generate UUID bila create
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }


    public function attendees()
    {
        return $this->hasMany(ZonABVesselMeetingAttendee::class);
    }

    public function contents()
    {
        return $this->hasMany(ZonABVesselMeetingContent::class);
    }

    // Generate reference number method

    public static function GenerateReferenceNumber()
    {
        $prefix = 'MM1';
        $date = now()->format('dmy');
        $sequence = self::whereDate('created_at', now()->toDateString())->count() + 1;
        return $prefix . '-'. $date. '-'. str_pad($sequence, 2, '0', STR_PAD_LEFT);
    }

}
