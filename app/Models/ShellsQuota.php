<?php
// In App\Models\ShellsQuota.php

namespace App\Models;

use App\Models\Vessel;
use App\Traits\UuidKey;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Kyslik\ColumnSortable\Sortable;

class ShellsQuota extends Model
{
    use HasFactory, UuidKey, SoftDeletes, Sortable;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'location' => 'array',
        'skl_license_date' => 'date',
        'skl_expiry_date' => 'date',
        'license_start_date' => 'date',
        'license_end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $table = 'shells_quota';

    public function calculateTotalShell()
    {
        $seedSize = $this->seeds_size ?? 0;
        $landArea = $this->land_area ?? 0;

        if ($seedSize >= 4.0 && $seedSize <= 7.9) {
            $kgPerHektar = 51;
        } elseif ($seedSize >= 8.0 && $seedSize <= 9.9) {
            $kgPerHektar = 300;
        } elseif ($seedSize >= 10.0) {
            $kgPerHektar = 2220;
        } else {
            $kgPerHektar = 0;
        }

        $totalQuota = $kgPerHektar * $landArea;

        return $totalQuota;
    }

    public function scopeFilterByStatus($query, $code, $operator = "=")
    {
        if (is_array($code)) {
            return $query->whereIn('status_id', CodeMaster::getCodeMasterIdByTypeCode('shell_quota_status', $code));
        } else {
            return $query->where('status_id', $operator, CodeMaster::getCodeMasterIdByTypeCode('shell_quota_status', $code));
        }
    }

    public function scopeFilterBySearch($query, $name, $icno)
    {
        return $query->when($name || $icno, function ($q) use ($name, $icno) {
            $q->whereHas('user', function ($userQuery) use ($name, $icno) {
                $userQuery->where(function ($query) use ($name, $icno) {
                    if (!empty($name)) {
                        $query->where('name', 'like', "%$name%");
                    }
                    if (!empty($icno)) {
                        $query->orWhere('username', 'like', "%$icno%");
                    }
                });
            });
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function status()
    {
        return $this->belongsTo(CodeMaster::class, 'status_id', 'id');
    }

    public function history()
    {
        return $this->hasMany(ShellsQuotaHistory::class, 'shells_quota_id')->orderBy('created_at', 'ASC');
    }

    public function payment()
    {
        return $this->hasMany(ShellsQuotaPayment::class, 'shells_quota_id');
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id', 'id');
    }

    // Optional mutator: set license_end_date automatically as 1 year minus 1 day from license_start_date
    public function setLicenseStartDateAttribute($value)
    {
        $this->attributes['license_start_date'] = $value;
        if ($value) {
            $this->attributes['license_end_date'] = date('Y-m-d', strtotime("$value +1 year -1 day"));
        } else {
            $this->attributes['license_end_date'] = null;
        }
    }
}
