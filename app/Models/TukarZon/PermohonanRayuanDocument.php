<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanRayuanDocument extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_rayuan_documents';

    protected $fillable = [
        'permohonan_rayuan_id',
        'description',
        'original_name',
        'stored_name',
        'stored_disk',
        'size',
        'mime_type',
    ];

    public function rayuan(): BelongsTo
    {
        return $this->belongsTo(PermohonanRayuan::class, 'permohonan_rayuan_id');
    }
}

