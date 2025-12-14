<?php

namespace App\Models\PP_PPV_04_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\CodeMaster;
use App\Models\Vessel;
use App\Models\User;

class Ppv04b extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04bs';

    // UUID primary key
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'vessel_id',
        'application_type_cm_id',
        'application_status_cm_id',
        'status',
        'reference_no',
        'is_active',
        'is_appeal',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_appeal' => 'boolean',
    ];

    // Optional: handy status constants
    public const STATUS_DRAFT    = 'draft';
    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // UUID primary key
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }

            // Auto-generate reference_no if not provided (fits VARCHAR(20))
            if (empty($model->reference_no)) {
                $model->reference_no = self::generateReferenceNo();
            }

            // Ensure default status aligns with migration default
            if (empty($model->status)) {
                $model->status = self::STATUS_DRAFT;
            }
        });

        // Track deleter on soft delete; clear on restore
        static::deleting(function ($model) {
            if (method_exists($model, 'isForceDeleting') && ! $model->isForceDeleting()) {
                $model->deleted_by = auth()->id();
                $model->saveQuietly();
            }
        });

        static::restoring(function ($model) {
            $model->deleted_by = null;
            $model->saveQuietly();
        });
    }

    /**
     * Generate a unique daily reference number in the format:
     * PPV04B-YYYYMMDD-0001 (max length 20 to match the migration)
     * Uses a DB transaction + row lock to avoid race conditions.
     */
    protected static function generateReferenceNo(): string
    {
        $prefix = 'PPV04B-' . now()->format('Ymd') . '-';

        return DB::transaction(function () use ($prefix) {
            $last = self::where('reference_no', 'like', $prefix . '%')
                ->lockForUpdate()
                ->orderBy('reference_no', 'desc')
                ->first();

            if ($last) {
                $lastNumber = (int) substr($last->reference_no, -4);
                $next       = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $next = '0001';
            }

            return $prefix . $next;
        });
    }

    /* -------------------- Relationships (optional) -------------------- */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function vessel()
    {
        return $this->belongsTo(Vessel::class, 'vessel_id');
    }

    public function applicationType()
    {
        return $this->belongsTo(CodeMaster::class, 'application_type_cm_id');
    }

    public function applicationStatus()
    {
        return $this->belongsTo(CodeMaster::class, 'application_status_cm_id');
    }

    /* -------------------- Query Scopes -------------------- */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAppeal($query)
    {
        return $query->where('is_appeal', true);
    }

    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

        public function printLicenseGrant()
    {
        return $this->hasOne(Ppv04bPrintLicenseGrant::class, 'ppv04b_id');
    }

    public function noPin()
    {
        return $this->hasOne(Ppv04bNoPin::class, 'ppv04b_id');
    }

    

}