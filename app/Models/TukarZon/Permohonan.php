<?php

namespace App\Models\TukarZon;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Permohonan extends Model
{
    use HasFactory;

    protected $table = 'tz_permohonans';

    protected $with = [
        'vessel',
        'pemohonProfile',
    ];

    protected $fillable = [
        'user_id',
        'vessel_id',
        'reference_no',
        'zone',
        'zone_requested',
        'reasons',
        'application_date',
        'status',
        'submitted_at',
        'pin_number',
        'payment_receipt_no',
        'payment_receipt_date',
        'payment_receipt_amount',
        'payment_receipt_attachment',
        'payment_receipt_attachment_name',
        'license_print_serial',
        'license_print_result',
        'license_printed_at',
    ];

    protected $casts = [
        'application_date' => 'date',
        'submitted_at' => 'datetime',
        'payment_receipt_date' => 'date',
        'payment_receipt_amount' => 'decimal:2',
        'license_printed_at' => 'datetime',
    ];

    public function documents(): HasMany
    {
        return $this->hasMany(PermohonanDocument::class);
    }

    public function vesselInspections(): HasMany
    {
        return $this->hasMany(VesselInspection::class);
    }

    public function lpiInspections(): HasMany
    {
        return $this->vesselInspections()->where('inspection_type', 'LPI');
    }

    public function engineeringInspections(): HasMany
    {
        return $this->vesselInspections()->where('inspection_type', 'KEJURUTERAAN');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(PermohonanReceipt::class);
    }

    public function rayuans(): HasMany
    {
        return $this->hasMany(PermohonanRayuan::class);
    }

    public function latestRayuan(): HasOne
    {
        return $this->hasOne(PermohonanRayuan::class)->latestOfMany();
    }

    public function licensePrintLogs(): HasMany
    {
        return $this->hasMany(LicensePrintLog::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(PermohonanStatusHistory::class)->orderBy('happened_at');
    }

    public function inspection(): HasOne
    {
        return $this->hasOne(PermohonanInspection::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function vessel(): BelongsTo
    {
        return $this->belongsTo(Vessel::class);
    }

    public function pemohonProfile(): HasOne
    {
        return $this->hasOne(PemohonProfile::class, 'user_id', 'user_id');
    }

    public function getAttribute($key)
    {
        if (in_array($key, self::PROFILE_COLUMNS, true)) {
            return $this->pemohonProfile?->$key;
        }

        if ($key === 'vessel_no') {
            return $this->vessel?->registration_no;
        }

        if ($key === 'zone') {
            return $this->attributes['zone'] ?? $this->vessel?->zone;
        }

        if (array_key_exists($key, self::VESSEL_COLUMN_MAP)) {
            $attribute = self::VESSEL_COLUMN_MAP[$key];

            return $this->vessel?->$attribute;
        }

        return parent::getAttribute($key);
    }

    private const PROFILE_COLUMNS = [
        'pengurus_nama',
        'pemohon_nama',
        'pemohon_nokp',
        'pemohon_umur',
        'pemohon_jantina',
        'pemohon_agama',
        'pemohon_bangsa',
        'pemohon_status_perkahwinan',
        'pemohon_status_oku',
        'pemohon_status_bumiputera',
        'pemohon_telefon',
        'pemohon_telefon_kedua',
        'pemohon_telefon_pejabat',
        'pemohon_emel',
        'pemohon_alamat',
        'pemohon_alamat_kediaman',
        'pemohon_poskod_kediaman',
        'pemohon_daerah_kediaman',
        'pemohon_negeri_kediaman',
        'pemohon_parlimen',
        'pemohon_kerusi_parlimen',
        'pemohon_alamat_surat',
        'pemohon_poskod_surat',
        'pemohon_daerah_surat',
        'pemohon_negeri_surat',
    ];

    private const VESSEL_COLUMN_MAP = [
        'vessel_name' => 'name',
        'vessel_type' => 'type',
        'vessel_class' => 'class',
        'vessel_license_status' => 'license_status',
        'vessel_year_built' => 'year_built',
    ];
}

