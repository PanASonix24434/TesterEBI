<?php

namespace App\Models\TukarZon;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanDocument extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_documents';

    protected $fillable = [
        'permohonan_id',
        'original_name',
        'stored_name',
        'stored_disk',
        'size',
        'mime_type',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }
}

