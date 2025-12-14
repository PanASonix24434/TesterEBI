<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselLicenseAppIvResult extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_license_app_iv_result';

    protected $fillable = [
        'vessel_license_app_id',
        'meeting_result',
        'remarks',
        'check_is_passed',
        'check_remarks',
        'is_approved',
        'approved_remarks',
    ];

    public function application()
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id', 'id');
    }
}
