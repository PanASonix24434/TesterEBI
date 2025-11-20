<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicensePrintLog extends Model
{
    use HasFactory;

    protected $table = 'tz_license_print_logs';

    protected $fillable = [
        'permohonan_id',
        'serial_number',
        'result',
        'defect_reason',
        'notes',
        'recorded_by',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

