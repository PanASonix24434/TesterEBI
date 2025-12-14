<?php

namespace App\Models\PP_PPV_08_B;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Ppv04bPrintLicenseGrant extends Model
{
    use SoftDeletes;

    protected $table = 'ppv04b_print_license_grant';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'ppv04b_id',
        'receipt_number',
        'receipt_date',
        'receipt_file_path',
        'receipt_total_amount',
        'receipt_items',
        'support_review_flag',
        'support_reviewed_by',
        'support_reviewed_at',
        'payment_confirmation_flag',
        'payment_confirmed_by',
        'payment_confirmed_at',
        'support_remarks',
        'pin_reference_last4',
        'pin_verified_by',
        'pin_verified_at',
        'license_number',
        'license_serial_number',
        'license_status',
        'license_printed_by',
        'license_printed_at',
        'license_defect_reason',
        'license_defect_notes',
        'license_print_history',
        'grant_number',
        'grant_serial_number',
        'grant_status',
        'grant_printed_by',
        'grant_printed_at',
        'grant_defect_reason',
        'grant_defect_notes',
        'grant_print_history',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'receipt_date' => 'date',
        'receipt_items' => 'array',
        'support_review_flag' => 'boolean',
        'payment_confirmation_flag' => 'boolean',
        'support_reviewed_at' => 'datetime',
        'payment_confirmed_at' => 'datetime',
        'pin_verified_at' => 'datetime',
        'license_printed_at' => 'datetime',
        'license_print_history' => 'array',
        'grant_printed_at' => 'datetime',
        'grant_print_history' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function application()
    {
        return $this->belongsTo(Ppv04b::class, 'ppv04b_id');
    }
}