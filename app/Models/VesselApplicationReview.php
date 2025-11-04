<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VesselApplicationReview extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_application_review';

    protected $fillable = [
        'vessel_license_app_id',
        'user_id',
        'is_doc_complete',
        'review',
    ];

    protected $casts = [
        'is_doc_complete' => 'boolean',
    ];


    public function application()
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
