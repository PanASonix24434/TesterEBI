<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PindahMilikAtfCondition extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pindah_milik_atf_conditions';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'application_id',
        'atf_certificate_no',
        'atf_issue_date',
        'atf_expiry_date',
        'atf_status',
        'fat_reviewed',
        'fat_reviewed_by',
        'fat_reviewed_date',
        'fat_remarks',
        'fat_decision',
        'ppt_kct_reviewed',
        'ppt_kct_reviewed_by',
        'ppt_kct_reviewed_date',
        'ppt_kct_remarks',
        'ppt_kct_decision',
        'kpp_approved',
        'kpp_approved_by',
        'kpp_approved_date',
        'kpp_remarks',
        'kpp_decision',
        'conditions',
        'special_conditions',
        'fishing_zone_allowed',
        'fishing_gear_allowed',
        'condition_valid_from',
        'condition_valid_until',
        'certificate_printed',
        'certificate_printed_date',
        'certificate_printed_by',
        'certificate_file_path',
        'certificate_signed',
        'certificate_signed_by',
        'certificate_signed_date',
        'new_owner_acknowledged',
        'new_owner_acknowledged_date',
        'new_owner_signature_path',
        'payment_required',
        'payment_amount',
        'payment_completed',
        'payment_date',
        'payment_receipt_no',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'fat_reviewed' => 'boolean',
        'ppt_kct_reviewed' => 'boolean',
        'kpp_approved' => 'boolean',
        'certificate_printed' => 'boolean',
        'certificate_signed' => 'boolean',
        'new_owner_acknowledged' => 'boolean',
        'payment_required' => 'boolean',
        'payment_completed' => 'boolean',
        'is_active' => 'boolean',
        'atf_issue_date' => 'date',
        'atf_expiry_date' => 'date',
        'fat_reviewed_date' => 'date',
        'ppt_kct_reviewed_date' => 'date',
        'kpp_approved_date' => 'date',
        'condition_valid_from' => 'date',
        'condition_valid_until' => 'date',
        'certificate_printed_date' => 'date',
        'certificate_signed_date' => 'date',
        'new_owner_acknowledged_date' => 'date',
        'payment_date' => 'date',
        'payment_amount' => 'decimal:2',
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

    // Relationships
    public function application()
    {
        return $this->belongsTo(darat_application::class, 'application_id');
    }

    public function fatReviewer()
    {
        return $this->belongsTo(User::class, 'fat_reviewed_by');
    }

    public function pptKctReviewer()
    {
        return $this->belongsTo(User::class, 'ppt_kct_reviewed_by');
    }

    public function kppApprover()
    {
        return $this->belongsTo(User::class, 'kpp_approved_by');
    }

    public function certificatePrinter()
    {
        return $this->belongsTo(User::class, 'certificate_printed_by');
    }

    public function certificateSigner()
    {
        return $this->belongsTo(User::class, 'certificate_signed_by');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
