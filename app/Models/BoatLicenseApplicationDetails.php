<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoatLicenseApplicationDetails extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'boat_license_application_details';

    protected $fillable = [
        'boat_app_id',
        'skin_type',
        'equipment_type',
        'length',
        'width',
        'depth',
        'load',
        'engine_brand',
        'engine_type',
        'engine_model',
        'engine_power',
        'engine_no',
    ];

    /**
     * Relation: Detail belongs to a Boat License Application
     */
    public function application()
    {
        return $this->belongsTo(BoatLicenseApplication::class, 'boat_app_id');
    }
}
