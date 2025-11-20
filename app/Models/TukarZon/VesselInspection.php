<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselInspection extends Model
{
    use HasFactory;

    protected $table = 'tz_vessel_inspections';

    protected $fillable = [
        'permohonan_id',
        'inspection_type',
        'no_pendaftaran',
        'tarikh_pemeriksaan',
        'tarikh_sah',
        'pegawai',
        'status',
        'report_path',
        'draft_data',
        'uploaded_files',
    ];

    protected $casts = [
        'tarikh_pemeriksaan' => 'date',
        'tarikh_sah' => 'date',
        'draft_data' => 'array',
        'uploaded_files' => 'array',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }
}

