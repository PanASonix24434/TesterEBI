<?php

namespace App\Models\NelayanDarat;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class nelayan_darat_card extends Model
{
    use SoftDeletes;

    protected $table = 'nelayan_darat_cards';

    // UUID primary key
    protected $keyType   = 'string';
    public $incrementing = false;

    protected $fillable = [
        'card_number',
        'user_id',
        'application_id',
        'issued_at',
        'card_expiry_date',
        'status',
        'print_reason',
        'printed_by',
        'template_version',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'issued_at'        => 'datetime',
        'card_expiry_date' => 'date',
        'is_active'        => 'boolean',
    ];

    // Status constants
    public const STATUS_NOT_PRINTED = 'not_printed';
    public const STATUS_PRINTED     = 'printed';
    public const STATUS_REPRINTED   = 'reprinted';
    public const STATUS_VOIDED      = 'voided';

    // Reason constants
    public const REASON_INITIAL     = 'initial';
    public const REASON_REPRINT     = 'reprint';
    public const REASON_REPLACEMENT = 'replacement';

    protected static function booted()
    {
        static::creating(function ($model) {
            $now = Carbon::now();

            // Auto UUID
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }

            // Default active
            if (is_null($model->is_active)) {
                $model->is_active = true;
            }

            // created_by
            if (auth()->check() && is_null($model->created_by)) {
                $model->created_by = auth()->id();
            }

            // Auto card number
            if (empty($model->card_number)) {
                $model->card_number = self::generateCardNumberIncremental();
            }

            // issued_at default
            if (empty($model->issued_at)) {
                $model->issued_at = $now;
            }

            // expiry = 6 months after issued_at
            if (empty($model->card_expiry_date)) {
                $model->card_expiry_date = Carbon::parse($model->issued_at)
                    ->addMonthsNoOverflow(6)
                    ->toDateString();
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
                $model->saveQuietly();
            }
        });
    }

    /**
     * Generate a unique card number by incrementing sequence until free.
     * Format: NDC-YYYYMM-##### (e.g., NDC-202508-00001)
     */
    public static function generateCardNumberIncremental(): string
    {
        $prefix   = 'NDC';
        $datePart = now()->format('Ym'); // e.g., 202508
        $base     = "{$prefix}-{$datePart}-";

        // Find highest sequence this month
        $latest = self::where('card_number', 'LIKE', $base . '%')
            ->orderBy('card_number', 'desc')
            ->value('card_number');

        $nextSeq = 1;
        if ($latest) {
            $lastFive = substr($latest, -5);
            $nextSeq  = (ctype_digit($lastFive) ? (int) $lastFive : 0) + 1;
        }

        // Increment until unique
        do {
            $candidate = $base . str_pad($nextSeq, 5, '0', STR_PAD_LEFT);
            if (! self::where('card_number', $candidate)->exists()) {
                return $candidate;
            }
            $nextSeq++;
        } while (true);
    }

    // Scopes
    public function scopeActive($q)
    {return $q->where('is_active', true);}

    // Audit relationships
    public function creator()
    {return $this->belongsTo(\App\Models\User::class, 'created_by');}
    public function updater()
    {return $this->belongsTo(\App\Models\User::class, 'updated_by');}
    public function deleter()
    {return $this->belongsTo(\App\Models\User::class, 'deleted_by');}
}
