<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InspectionDateTracking extends Model
{
    use HasFactory;

    protected $table = 'inspection_date_tracking';

    protected $fillable = [
        'application_id',
        'fa_submitted_date',
        'fa_submitted_by',
        'fa_submitted_at',
        'kdp_confirmed_date',
        'kdp_confirmed_by',
        'kdp_confirmed_at',
        'ketua_daerah_perikanan_id',
        'pembantu_perikanan_daerah_id',
        'assigned_officers',
        'kdp_notes',
        'inspection_invitation_ref',
        'inspection_invitation_generated_at'
    ];

    protected $dates = [
        'fa_submitted_date',
        'fa_submitted_at',
        'kdp_confirmed_date',
        'kdp_confirmed_at',
        'inspection_invitation_generated_at'
    ];

    protected $casts = [
        'assigned_officers' => 'array'
    ];

    // Relationships
    public function application()
    {
        return $this->belongsTo(PermohonanPerolehanVeselSklTerpakai::class, 'application_id');
    }

    public function faSubmittedBy()
    {
        return $this->belongsTo(User::class, 'fa_submitted_by');
    }

    public function kdpConfirmedBy()
    {
        return $this->belongsTo(User::class, 'kdp_confirmed_by');
    }

    public function ketuaDaerahPerikanan()
    {
        return $this->belongsTo(User::class, 'ketua_daerah_perikanan_id');
    }

    public function pembantuPerikananDaerah()
    {
        return $this->belongsTo(User::class, 'pembantu_perikanan_daerah_id');
    }
}
