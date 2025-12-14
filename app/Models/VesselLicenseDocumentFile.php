<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VesselLicenseDocumentFile extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'vessel_license_document_id',
        'type',
        'file_path',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(VesselLicenseDocument::class);
    }
}
