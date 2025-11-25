<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class VesselLicenseTerminationReview extends Model
{
    use HasUuids;

    protected $table = 'vessel_license_termination_reviews';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'termination_id','reviewer_id','reviewer_role',
        'review_status','support_status','decision','comments','state',
    ];

    public function termination() { return $this->belongsTo(\App\Models\VesselLicenseTermination::class, 'termination_id'); }
    public function reviewer()    { return $this->belongsTo(\App\Models\User::class, 'reviewer_id'); }
}
