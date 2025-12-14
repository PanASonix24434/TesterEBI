<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vessel extends Model
{
    use HasFactory;

    protected $table = 'tz_vessels';

    protected $fillable = [
        'user_id',
        'registration_no',
        'name',
        'type',
        'class',
        'license_status',
        'zone',
        'year_built',
    ];

    protected $casts = [
        'year_built' => 'integer',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function permohonans(): HasMany
    {
        return $this->hasMany(Permohonan::class);
    }
}

