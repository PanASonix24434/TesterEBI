<?php

namespace App\Models\LicenseApplication;

use App\Models\Kru\NelayanMarin;
use App\Models\Vessel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FishermanMerit extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'vessel_id',
        'issue_date',
        'desc_method',
        'section_method',
        'merits',
        'result'
    ];

    public function vessel()
    {
        return $this->hasOne(Vessel::class);
    }
}
