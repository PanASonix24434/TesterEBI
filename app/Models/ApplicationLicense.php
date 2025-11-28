<?php

// app/Models/ApplicationLicense.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Support\LicenseNumberGenerator;

class ApplicationLicense extends Model
{
    use HasUuids, LicenseNumberGenerator;

    protected $table = 'application_licenses';
    protected $primaryKey = 'application_id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
        'record_type',
        'vessel_id',
        'no_ssd',
        'license_no',
        'status',
        'issued_at',
        'expires_at',
    ];

    protected $casts = [
        'issued_at'  => 'date',
        'expires_at' => 'date',
    ];

}
