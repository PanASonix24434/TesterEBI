<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseInterview extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_license_interview';

    protected $fillable = [
        'vessel_license_app_id',
        'location',
        'date',
        'is_accept',
        'interview_letter',
        'reason',
        'is_confirm',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }

}
