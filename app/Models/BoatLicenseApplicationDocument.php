<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoatLicenseApplicationDocument extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'boat_license_application_document';

    protected $fillable = [
        'boat_app_id',
        'retirement_statement',
        'copy_aid_document',
        'health_status_document',
    ];

    public function application()
    {
        return $this->belongsTo(BoatLicenseApplication::class, 'boat_app_id');
    }
}
