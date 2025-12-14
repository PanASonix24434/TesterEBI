<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseBeneficialOwner extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_app_id',
        'name',
        'ic_no',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }
}
