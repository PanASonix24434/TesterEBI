<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanRayuan extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_rayuans';

    protected $fillable = [
        'permohonan_id',
        'user_id',
        'justification',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(PermohonanRayuanDocument::class, 'permohonan_rayuan_id');
    }
}

