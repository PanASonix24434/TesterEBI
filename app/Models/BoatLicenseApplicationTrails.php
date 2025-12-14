<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoatLicenseApplicationTrails extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'boat_license_application_trails';

    protected $fillable = [
        'boat_app_id',
        'user_id',
        'action',
        'review',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(BoatLicenseApplication::class);
    }

    public const ACTION_LABELS = [
        'submit' => 'Permohonan Dihantar',
    ];

    public const ACTION_CLASSES = [
        'submit' => 'badge bg-success',
    ];
}
