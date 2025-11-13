<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VesselLicenseApplication extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'ref_no',
        'vessel_owner_name',
        'vessel_company_name',
        'office_email',
        'current_address',
        'is_address_same',
        'company_address',
        'postcode',
        'company_postcode',
        'district',
        'company_district',
        'city',
        'company_city',
        'ownership_category',
        'is_bumiputera',
        'mobile_no',
        'office_no',
        'fax_no',
        'office_email',
        'company_reg_no',
        'company_reg_date',
        'company_expiry_date',
        'business_type',
        'paid_modal',
        'accepted_modal',
        'txn_status',
        'company_status',
        'is_involve_in_industries',
        'total_registered_vessels',
        'involved_industries',
        'estimated_project_cost',
        'source_of_fund',
        'is_vessel_same_location',
        'vessel_base_name',
        'vessel_base_district',
        'vessel_base_city',
        'status',
        'stage',
        'ref_no',
        'application_date',
        'is_accepted',
        'accept_remarks',
        'appr_letter_kp',
        'appr_letter_ref_no',
        'appr_kp_remarks',
        'ppt_change_approved',
        'ppt_change_remarks',
        'industry_other',
        'fishing_area',
        'app_entities_id',
    ];

    protected $casts = [
        'is_bumiputera' => 'boolean',
        'company_reg_date' => 'date',
        'company_expiry_date' => 'date',
        'company_status' => 'boolean',
        'is_involve_in_industries' => 'boolean',
        'involved_industries' => 'array',
        'is_vessel_same_location' => 'boolean',
        'application_date' => 'datetime',
    ];
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->ref_no = self::generateUniqueRefNo();
        });
    }

    private static function generateUniqueRefNo()
    {
        do {
            $randomNumber = mt_rand(100000, 999999);
            $date = now()->format('dmY');
            $refNo = "PLV-{$randomNumber}-{$date}";
        } while (self::where('ref_no', $refNo)->exists());

        return $refNo;
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shareholders(): HasMany
    {
        return $this->hasMany(VesselLicenseShareholder::class, 'vessel_license_app_id');
    }

    public function directors(): HasMany
    {
        return $this->hasMany(VesselLicenseDirector::class, 'vessel_license_app_id');
    }

    public function beneficialOwners(): HasMany
    {
        return $this->hasMany(VesselLicenseBeneficialOwner::class, 'vessel_license_app_id');
    }

    public function banks(): HasMany
    {
        return $this->hasMany(VesselLicenseBank::class, 'vessel_license_app_id');
    }

    public function bankStatements(): HasManyThrough
    {
        return $this->hasManyThrough(
            VesselBankStatement::class,
            VesselLicenseBank::class,
            'vessel_license_app_id',
            'vessel_bank_id',
            'id',
            'id'
        );
    }

    public function vessels(): HasMany
    {
        return $this->hasMany(VesselLicenseVessel::class, 'vessel_license_app_id');
    }

    public function registeredVessels(): HasMany
    {
        return $this->hasMany(VesselRegistered::class, 'vessel_license_app_id');
    }

    public function assets(): HasMany
    {
        return $this->hasMany(VesselCompanyAssets::class, 'vessel_license_app_id');
    }

    public function financialStatements(): HasMany
    {
        return $this->hasMany(VesselAuditedFinancialStatement::class, 'vessel_license_app_id');
    }

    public function documents(): HasOne
    {
        return $this->hasOne(VesselLicenseDocument::class, 'vessel_license_app_id');
    }


    const STATUS_PROCESS = 0;
    const STATUS_SUBMITTED = 1;
    const STATUS_PROCESSING = 2;
    const STATUS_REJECTED_DOCUMENT = 3;
    const STATUS_PENGESAHAN_TEMUDUGA = 4;
    const STATUS_TERIMA_TEMUDUGA = 5;
    const STATUS_MENOLAK_TAWARAN_TEMUDUGA = 6;
    const STATUS_TEMUDUGA_DISAHKAN_KCT = 7;
    const STATUS_TEMUDUGA_DIBATALKAN_KCT = 8;
    const STATUS_KEPUTUSAN_MESYUARAT_DIHANTAR = 9;
    const STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_KCT = 10;
    const STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_PK = 11;
    const STATUS_TAWARAN_DITERIMA = 12;
    const STATUS_TAWARAN_DITOLAK = 13;
    const STATUS_PPT_DISOKONG = 14;
    const STATUS_PPT_DITOLAK = 15;
    const STATUS_PERTUKARAN_SYARAT_DISOKONG = 16;
    const STATUS_PERTUKARAN_SYARAT_DITOLAK = 17;
    const STATUS_PERTUKARAN_SYARAT_TIDAK_LENGKAP = 18;
    const STATUS_LULUS_PERTUKARAN_SYARAT = 19;

    public static function statusDescriptionsInternal()
    {
        return [
            self::STATUS_PROCESS => 'Draft',
            self::STATUS_SUBMITTED => 'Permohonan Dihantar',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_REJECTED_DOCUMENT => 'Permohonan Tidak Lengkap',
            self::STATUS_PENGESAHAN_TEMUDUGA => 'Pengesahan Temuduga',
            self::STATUS_TERIMA_TEMUDUGA => 'Terima Temuduga',
            self::STATUS_MENOLAK_TAWARAN_TEMUDUGA => 'Menolak Tawaran Temuduga',
            self::STATUS_TEMUDUGA_DISAHKAN_KCT => 'Temuduga Disahkan KCT',
            self::STATUS_TEMUDUGA_DIBATALKAN_KCT => 'Temuduga Dibatalkan KCT',
            self::STATUS_KEPUTUSAN_MESYUARAT_DIHANTAR => 'Keputusan Mesyuarat Telah dihantar',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_KCT => 'Keputusan Mesyuarat Telah disahkan KCT',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_PK => 'Keputusan Mesyuarat Disahkan PK',
            self::STATUS_TAWARAN_DITERIMA => 'Tawaran Diterima',
            self::STATUS_TAWARAN_DITOLAK => 'Pertukaran Syarat',
            self::STATUS_PPT_DISOKONG => 'Pertukaran Syarat Disokong (PPT)',
            self::STATUS_PPT_DITOLAK => 'Pertukaran Syarat Ditolak (PPT)',
            self::STATUS_PERTUKARAN_SYARAT_DISOKONG => 'Pertukaran Syarat Disokong',
            self::STATUS_PERTUKARAN_SYARAT_DITOLAK => 'Pertukaran Syarat Ditolak',
            self::STATUS_PERTUKARAN_SYARAT_TIDAK_LENGKAP => 'Pertukaran Syarat Tidak Lengkap',
            self::STATUS_LULUS_PERTUKARAN_SYARAT => 'Pertukaran Syarat Diluluskan',
        ];
    }
    public static function statusDescriptionsApplicant()
    {
        return [
            self::STATUS_PROCESS => 'Draft',
            self::STATUS_SUBMITTED => 'Permohonan Dihantar',
            self::STATUS_PROCESSING => 'Sedang Diproses',
            self::STATUS_REJECTED_DOCUMENT => 'Maklumat Tidak Lengkap',
            self::STATUS_PENGESAHAN_TEMUDUGA => 'Pengesahan Temuduga',
            self::STATUS_TERIMA_TEMUDUGA => 'Terima Temuduga',
            self::STATUS_MENOLAK_TAWARAN_TEMUDUGA => 'Menolak Tawaran Temuduga',
            self::STATUS_TEMUDUGA_DISAHKAN_KCT => 'Temuduga Disahkan',
            self::STATUS_TEMUDUGA_DIBATALKAN_KCT => 'Temuduga Dibatalkan',
            self::STATUS_KEPUTUSAN_MESYUARAT_DIHANTAR => 'Sedang Diproses',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_KCT => 'Sedang Diproses',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_PK => 'Keputusan Permohonan',
            self::STATUS_TAWARAN_DITERIMA => 'Tawaran Diterima',
            self::STATUS_TAWARAN_DITOLAK => 'Pertukaran Syarat',
            self::STATUS_PPT_DISOKONG => 'Pertukaran Syarat Sedang Diproses',
            self::STATUS_PPT_DITOLAK => 'Maklumat Tidak Lengkap',
            self::STATUS_PERTUKARAN_SYARAT_DISOKONG => 'Pertukaran Syarat Sedang Diproses',
            self::STATUS_PERTUKARAN_SYARAT_DITOLAK => 'Pertukaran Syarat Ditolak',
            self::STATUS_PERTUKARAN_SYARAT_TIDAK_LENGKAP => 'Maklumat Tidak Lengkap',
            self::STATUS_LULUS_PERTUKARAN_SYARAT => 'Pertukaran Syarat Diluluskan',
        ];
    }
    public static function statusBadgeClassInternal()
    {
        return [
            self::STATUS_PROCESS => 'badge bg-secondary',
            self::STATUS_SUBMITTED => 'badge bg-info',
            self::STATUS_PROCESSING => 'badge bg-primary',
            self::STATUS_REJECTED_DOCUMENT => 'badge bg-danger',
            self::STATUS_PENGESAHAN_TEMUDUGA => 'badge bg-success',
            self::STATUS_TERIMA_TEMUDUGA => 'badge bg-success',
            self::STATUS_MENOLAK_TAWARAN_TEMUDUGA => 'badge bg-warning',
            self::STATUS_TEMUDUGA_DISAHKAN_KCT => 'badge bg-success',
            self::STATUS_TEMUDUGA_DIBATALKAN_KCT => 'badge bg-danger',
            self::STATUS_KEPUTUSAN_MESYUARAT_DIHANTAR => 'badge bg-info',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_KCT => 'badge bg-info',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_PK => 'badge bg-info',
            self::STATUS_TAWARAN_DITERIMA => 'badge bg-success',
            self::STATUS_TAWARAN_DITOLAK => 'badge bg-info',
            self::STATUS_PPT_DISOKONG => 'badge bg-info',
            self::STATUS_PPT_DITOLAK => 'badge bg-danger',
            self::STATUS_PERTUKARAN_SYARAT_DISOKONG => 'badge bg-info',
            self::STATUS_PERTUKARAN_SYARAT_DITOLAK => 'badge bg-danger',
            self::STATUS_PERTUKARAN_SYARAT_TIDAK_LENGKAP => 'badge bg-warning',
            self::STATUS_LULUS_PERTUKARAN_SYARAT => 'badge bg-success',
        ];
    }

    public static function statusBadgeClassApplicant()
    {
        return [
            self::STATUS_PROCESS => 'badge bg-secondary',
            self::STATUS_SUBMITTED => 'badge bg-info',
            self::STATUS_PROCESSING => 'badge bg-primary',
            self::STATUS_REJECTED_DOCUMENT => 'badge bg-danger',
            self::STATUS_PENGESAHAN_TEMUDUGA => 'badge bg-success',
            self::STATUS_TERIMA_TEMUDUGA => 'badge bg-success',
            self::STATUS_MENOLAK_TAWARAN_TEMUDUGA => 'badge bg-warning',
            self::STATUS_TEMUDUGA_DISAHKAN_KCT => 'badge bg-success',
            self::STATUS_TEMUDUGA_DIBATALKAN_KCT => 'badge bg-danger',
            self::STATUS_KEPUTUSAN_MESYUARAT_DIHANTAR => 'badge bg-info',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_KCT => 'badge bg-success',
            self::STATUS_KEPUTUSAN_MESYUARAT_DISAHKAN_PK => 'badge bg-success',
            self::STATUS_TAWARAN_DITERIMA => 'badge bg-success',
            self::STATUS_TAWARAN_DITOLAK => 'badge bg-info',
            self::STATUS_PPT_DISOKONG => 'badge bg-success',
            self::STATUS_PPT_DITOLAK => 'badge bg-danger',
            self::STATUS_PERTUKARAN_SYARAT_DISOKONG => 'badge bg-info',
            self::STATUS_PERTUKARAN_SYARAT_DITOLAK => 'badge bg-info',
            self::STATUS_PERTUKARAN_SYARAT_TIDAK_LENGKAP => 'badge bg-info',
            self::STATUS_LULUS_PERTUKARAN_SYARAT => 'badge bg-success',
        ];
    }

    public static function renderStatusBadgeInternal($status): string
    {
        $label = self::statusDescriptionsInternal()[$status] ?? 'Tidak diketahui';
        $class = self::statusBadgeClassInternal()[$status] ?? 'badge bg-dark';

        return "<span class=\"{$class}\">{$label}</span>";
    }

    public static function renderStatusBadgeApplicant($status): string
    {
        $label = self::statusDescriptionsApplicant()[$status] ?? 'Tidak diketahui';
        $class = self::statusBadgeClassApplicant()[$status] ?? 'badge bg-dark';

        return "<span class=\"{$class}\">{$label}</span>";
    }

    public function getStageRouteName(): string
    {
        return match ($this->stage) {
            0 => 'kpv0102.permohonanLesenVesel.step-1.edit',
            2 => 'kpv0102.permohonanLesenVesel.step2',
            3 => 'kpv0102.permohonanLesenVesel.step3',
            4 => 'kpv0102.permohonanLesenVesel.step4',
            default => 'kpv0102.permohonanLesenVesel.step-1.edit',
        };
    }

    public function getApplicantRouteName(): string
    {
        return match ($this->status) {
            1, 10, 6 => 'kpv0102.permohonanLesenVesel.step-1.view',
            4 => 'kpv0102.permohonanLesenVesel.interview',
            5, 7, 8 => 'kpv0102.permohonanLesenVesel.interview.view',
            11, 12, 13, 14, 15, 17, 18 => 'kpv0102.permohonanLesenVesel.interview.result.view',
            19 => 'kpv0102.permohonanLesenVesel.change.condition.approve',
            default => 'kpv0102.permohonanLesenVesel.step-1.view',
        };
    }

    public function getNextRouteStatusName(): string
    {
        return match ($this->status) {
            6 => 'kpv0102.permohonanLesenVesel.internal.interview.reschedule',
            7 => 'kpv0102.permohonanLesenVesel.internal.interview.action',
            9 => 'kpv0102.permohonanLesenVesel.internal.check.interview.result',
            10 => 'kpv0102.permohonanLesenVesel.internal.interview.result',
            13 => 'kpv0102.permohonanLesenVesel.internal.ppt.change.condition',
            14 => 'kpv0102.permohonanLesenVesel.internal.offer.reject',
            default => 'kpv0102.permohonanLesenVesel.internal.review.action',
        };
    }

    public function getNextRouteName(): string
    {
        return match ($this->status) {
            6 => 'kpv0102.permohonanLesenVesel.internal.interview.reschedule',
            7 => 'kpv0102.permohonanLesenVesel.internal.interview.action',
            9 => 'kpv0102.permohonanLesenVesel.internal.check.interview.result',
            10 => 'kpv0102.permohonanLesenVesel.internal.interview.result',
            13 => 'kpv0102.permohonanLesenVesel.internal.ppt.change.condition',
            14 => 'kpv0102.permohonanLesenVesel.internal.offer.reject',
            16 => 'kpv0102.permohonanLesenVesel.internal.offer.pk',
            default => 'kpv0102.permohonanLesenVesel.internal.review.pemohon',
        };
    }
}
