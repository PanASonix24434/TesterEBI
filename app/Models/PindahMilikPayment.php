<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PindahMilikPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pindah_milik_payments';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'application_id',
        'payment_type',
        'payment_code',
        'payment_description',
        'payment_amount',
        'payment_method',
        'payment_status',
        'receipt_no',
        'receipt_date',
        'receipt_file_path',
        'is_verified',
        'verified_by',
        'verified_date',
        'verification_remarks',
        'confirmation_uploaded',
        'confirmation_upload_date',
        'confirmation_file_path',
        'confirmation_uploaded_by',
        'payment_receipt_id',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'confirmation_uploaded' => 'boolean',
        'is_active' => 'boolean',
        'payment_amount' => 'decimal:2',
        'receipt_date' => 'date',
        'verified_date' => 'date',
        'confirmation_upload_date' => 'date',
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

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function confirmationUploader()
    {
        return $this->belongsTo(User::class, 'confirmation_uploaded_by');
    }

    public function paymentReceipt()
    {
        return $this->belongsTo(darat_payment_receipt::class, 'payment_receipt_id');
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
