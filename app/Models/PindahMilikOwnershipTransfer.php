<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class PindahMilikOwnershipTransfer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pindah_milik_ownership_transfers';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $fillable = [
        'application_id',
        'old_owner_id',
        'old_owner_name',
        'old_owner_ic',
        'old_owner_address',
        'old_owner_phone',
        'old_owner_email',
        'new_owner_id',
        'new_owner_name',
        'new_owner_ic',
        'new_owner_address',
        'new_owner_phone',
        'new_owner_email',
        'new_owner_status',
        'vessel_id',
        'vessel_no_pendaftaran',
        'vessel_nama',
        'vessel_zone',
        'vessel_kategori',
        'old_ssd_no',
        'old_ssd_tarikh_luput',
        'old_ssd_status',
        'new_ssd_no',
        'new_ssd_tarikh_mula',
        'new_ssd_tarikh_luput',
        'new_ssd_status',
        'transfer_reason',
        'transfer_details',
        'transfer_date',
        'transfer_amount',
        'old_license_received',
        'old_license_received_date',
        'old_license_received_by',
        'requires_hebahan',
        'hebahan_start_date',
        'hebahan_end_date',
        'hebahan_status',
        'tempoh_edah_valid',
        'tempoh_edah_remarks',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'old_license_received' => 'boolean',
        'requires_hebahan' => 'boolean',
        'tempoh_edah_valid' => 'boolean',
        'is_active' => 'boolean',
        'old_ssd_tarikh_luput' => 'date',
        'new_ssd_tarikh_mula' => 'date',
        'new_ssd_tarikh_luput' => 'date',
        'transfer_date' => 'date',
        'old_license_received_date' => 'date',
        'hebahan_start_date' => 'date',
        'hebahan_end_date' => 'date',
        'transfer_amount' => 'decimal:2',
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

    public function oldOwner()
    {
        return $this->belongsTo(User::class, 'old_owner_id');
    }

    public function newOwner()
    {
        return $this->belongsTo(User::class, 'new_owner_id');
    }

    public function vessel()
    {
        return $this->belongsTo(darat_vessel::class, 'vessel_id');
    }

    public function oldLicenseReceivedBy()
    {
        return $this->belongsTo(User::class, 'old_license_received_by');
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

    public function hebahan()
    {
        return $this->hasOne(PindahMilikHebahanRecord::class, 'application_id', 'application_id');
    }
}
