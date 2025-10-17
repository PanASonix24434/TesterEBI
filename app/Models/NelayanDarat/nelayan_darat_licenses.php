<?php

namespace App\Models\NelayanDarat;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class nelayan_darat_licenses extends Model
{
    use SoftDeletes;

    protected $table = 'nelayan_darat_licenses';

    // UUID PK
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'application_id',
         'user_id',
        'license_number',
        'issued_at',
        'license_expiry_date',
        'status',
        'status_reason',
        'suspended_from',
        'suspended_to',
        'revoked_at',
        'ssd_number',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'issued_at'           => 'datetime',
        'license_expiry_date' => 'date',
        'suspended_from'      => 'date',
        'suspended_to'        => 'date',
        'revoked_at'          => 'date',
        'is_active'           => 'boolean',
    ];

    // Status constants
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_EXPIRED   = 'expired';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_REVOKED   = 'revoked';

    // Default validity (months) if not set in config/licenses.php
    protected static int $defaultValidityMonths = 6;

    protected static function booted()
    {
        static::creating(function ($model) {
            $now = Carbon::now();

            // Auto UUID
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }

            // Default is_active
            if (is_null($model->is_active)) {
                $model->is_active = true;
            }

            // created_by
            if (auth()->check() && is_null($model->created_by)) {
                $model->created_by = auth()->id();
            }

            // Auto license number
            if (empty($model->license_number)) {
                $model->license_number = self::generateLicenseNumberIncremental();
            }

            // issued_at default
            if (empty($model->issued_at)) {
                $model->issued_at = $now;
            }

            // expiry = issued_at + validity months
            if (empty($model->license_expiry_date)) {
                $months = (int) config('licenses.valid_months', static::$defaultValidityMonths);
                $model->license_expiry_date = Carbon::parse($model->issued_at)
                    ->addMonthsNoOverflow($months)
                    ->toDateString();
            }

            // default status
            if (empty($model->status)) {
                $model->status = self::STATUS_ACTIVE;
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->id();
            }
        });

        static::deleting(function ($model) {
            if (auth()->check()) {
                $model->deleted_by = auth()->id();
                $model->saveQuietly(); // save deleted_by before soft delete sets deleted_at
            }
        });
    }

    /**
     * Generate a unique license number by incrementing sequence until free.
     * Format: LIC-YYYYMM-##### (e.g., LIC-202508-00001)
     */
    public static function generateLicenseNumberIncremental(): string
    {
        $prefix   = 'NDL';
        $datePart = now()->format('Ym');
        $base     = "{$prefix}-{$datePart}-";

        // Find highest existing sequence for this month
        $latest = self::where('license_number', 'LIKE', $base.'%')
            ->orderBy('license_number', 'desc')
            ->value('license_number');

        $nextSeq = 1;
        if ($latest) {
            $lastFive = substr($latest, -5);
            $nextSeq  = (ctype_digit($lastFive) ? (int)$lastFive : 0) + 1;
        }

        // Keep incrementing until unique
        do {
            $candidate = $base . str_pad($nextSeq, 5, '0', STR_PAD_LEFT);
            if (! self::where('license_number', $candidate)->exists()) {
                return $candidate;
            }
            $nextSeq++;
        } while (true);
    }

    /** Scopes */
    public function scopeActive($q)   { return $q->where('is_active', true); }
    public function scopeCurrent($q)  { return $q->where('status', self::STATUS_ACTIVE); }
    public function scopeExpired($q)  { return $q->where('status', self::STATUS_EXPIRED); }

    /** Optional relationship if you keep application_id (adjust namespace) */
    public function application()
    {
        return $this->belongsTo(\App\Models\Application::class, 'application_id');
    }
}
