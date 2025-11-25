<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Skl extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'skl';

    protected $fillable = [
        'user_id',
        'no_lesen_skl',
        'keluasan',
        'sijil_skl',
        'jenis_sistem_kultur_laut',
        'jenis_ternakan',
        'tarikh_keluar',
        'tarikh_tamat',
        'lokasi',
        'status_lesen',
        'kuota_maksimum',
        'created_by',
        'deleted_by'
    ];

    protected $casts = [
        'tarikh_keluar' => 'date',
        'tarikh_tamat' => 'date',
        'keluasan' => 'decimal:2',
        'kuota_maksimum' => 'integer'
    ];

    /**
     * Get the user that owns the SKL license
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vessels associated with this SKL license
     */
    public function vessels()
    {
        return $this->hasMany(\App\Models\Vessel::class, 'skl_id');
    }

    /**
     * Get the creator of this SKL record
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who deleted this SKL record
     */
    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    /**
     * Scope to get only active licenses
     */
    public function scopeActive($query)
    {
        return $query->where('status_lesen', 'aktif');
    }

    /**
     * Get current vessel count for this SKL license
     */
    public function getCurrentVesselCount()
    {
        return $this->vessels()->count();
    }

    /**
     * Get remaining quota for this SKL license
     */
    public function getRemainingQuota()
    {
        return $this->kuota_maksimum - $this->getCurrentVesselCount();
    }

    /**
     * Check if quota is full
     */
    public function isQuotaFull()
    {
        return $this->getCurrentVesselCount() >= $this->kuota_maksimum;
    }

    /**
     * Get quota display format (used/total)
     */
    public function getQuotaDisplayAttribute()
    {
        return $this->getCurrentVesselCount() . '/' . $this->kuota_maksimum;
    }
}
