<?php

namespace App\Models\VeselZonAB;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ZonABVesselMeetingContent extends Model
{
    use SoftDeletes;

    // UUID primary key
    protected $table = 'meeting_contents';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'meeting_id',
        'section',       // pengerusi | perbincangan | hal | penutup
        'perkara',
        'tindakan',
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

    public function meeting()
    {
        return $this->belongsTo(ZonABVesselMeeting::class);
    }
}
