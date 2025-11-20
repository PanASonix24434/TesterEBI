<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermohonanInspectionAssignment extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonan_inspection_assignments';

    protected $fillable = [
        'permohonan_inspection_id',
        'role_key',
        'assignment_type',
        'user_id',
        'email',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(PermohonanInspection::class, 'permohonan_inspection_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

