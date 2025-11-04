<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseShareholder extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_app_id',
        'name',
        'ic_no',
        'share_percentage',
        'share_value_rm',
        'is_citizen',
    ];

    protected $casts = [
        'share_percentage' => 'decimal:2',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }
}
