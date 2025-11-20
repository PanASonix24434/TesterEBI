<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermohonanInspection extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_inspections';

    protected $fillable = [
        'permohonan_id',
        'inspection_date',
        'inspection_place',
    ];

    protected $casts = [
        'inspection_date' => 'date',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(PermohonanInspectionAssignment::class, 'permohonan_inspection_id');
    }
}

