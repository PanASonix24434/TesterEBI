<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselRegistered extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_registered';

    protected $fillable = [
        'id',
        'vessel_license_app_id',
        'vessel_reg_no',
        'zone'
    ];
}
