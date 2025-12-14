<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselCompanyAssets extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_company_assets';

    protected $guarded = [];

    protected $fillable = [
        'vessel_license_app_id',
        'year',
        'asset_type',
        'asset_amount',
    ];
}
