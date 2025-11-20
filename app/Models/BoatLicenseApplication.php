<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoatLicenseApplication extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'boat_license_applications';

    protected $fillable = [
        'owner_name',
        'owner_ic',
        'owner_age',
        'owner_email',
        'owner_gender',
        'owner_phone',
        'owner_office_phone',
        'is_bumiputera',
        'race',
        'religion',
        'is_oku',
        'marital_status',
        'owner_addr_1',
        'owner_addr_2',
        'owner_postcode',
        'owner_district',
        'owner_state',
        'status',
        'current_step',
        'fisherman_status',
        'total_income',
        'retirement_status',
        'permanent_job',
        'boat_ownership',
        'experience',
        'applicant_is_bumiputera',
        'aid_receipent',
        'registered_awak',
        'agree_terms',
        'user_fk_id',
        'doc_completed',
        'review',
        'mailing_addr_1',
        'mailing_addr_2',
        'mailing_postcode',
        'mailing_district',
        'mailing_state',
        'app_approval_letter',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_fk_id');
    }

    public function details()
    {
        return $this->hasOne(BoatLicenseApplicationDetails::class, 'boat_app_id');
    }

    public function documents()
    {
        return $this->hasOne(BoatLicenseApplicationDocument::class, 'boat_app_id');
    }

    public function interview()
    {
        return $this->hasOne(BoatLicenseApplicationInterview::class, 'boat_app_id');
    }

    public function trails()
    {
        return $this->hasMany(BoatLicenseApplicationTrails::class, 'boat_app_id');
    }

    protected static function booted()
    {
        static::creating(function ($application) {
            if (! $application->ref_no) {
                $latest = self::orderByDesc('created_at')->first();
                $number = $latest ? (int) str_replace('PRL.', '', $latest->ref_no) + 1 : 1000001;
                $application->ref_no = 'PRL.'.str_pad($number, 7, '0', STR_PAD_LEFT);
            }
        });
    }

    public static function getStatusBadge($status)
    {
        switch ($status) {
            case 0:
                return ['label' => 'Draf', 'class' => 'badge bg-secondary'];
            case 1:
                return ['label' => 'Permohonan Dihantar', 'class' => 'badge bg-success'];
            case 2:
                return ['label' => 'Permohonan Disemak', 'class' => 'badge bg-success'];
            case 3:
                return ['label' => 'Permohonan Disemak', 'class' => 'badge bg-success'];
            case 4:
                return ['label' => 'Temuduga Ditetapkan', 'class' => 'badge bg-success'];
            case 5:
                return ['label' => 'Temuduga Diterima', 'class' => 'badge bg-success'];
            case 6:
                return ['label' => 'Permohonan Diproses Daerah', 'class' => 'badge bg-info'];
            case 7:
                return ['label' => 'Permohonan Diproses Daerah', 'class' => 'badge bg-info'];
            case 8:
                return ['label' => 'Permohonan Diproses Daerah', 'class' => 'badge bg-info'];
            case 9:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-info'];
            case 10:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-info'];
            case 11:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-info'];
            case 12:
                return ['label' => 'Permohonan Diluluskan', 'class' => 'badge bg-info'];
            case 13:
                return ['label' => 'Permohonan Ditolak', 'class' => 'badge bg-info'];
            case 14:
                return ['label' => 'Permohonan Diluluskan (Simpanan)', 'class' => 'badge bg-info'];
            case 15:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-success'];
            case 17:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-success'];
            case 18:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-success'];
            case 16:
                return ['label' => 'Permohonan Diproses Negeri', 'class' => 'badge bg-danger'];
            case 97:
                return ['label' => 'Temuduga Ditolak (Jadual Semula)', 'class' => 'badge bg-warning'];
            case 98:
                return ['label' => 'Permohonan Diproses Daerah', 'class' => 'badge bg-success'];
            case 99:
                return ['label' => 'Dokumen Tidak Lengkap', 'class' => 'badge bg-danger'];
            default:
                return ['label' => $status, 'class' => 'badge bg-info'];
        }
    }

    public static function getStatusBadgeInternal($status, $role = 'default')
    {
        switch ($role) {
            // Handle role status dekat sini
            case 'role_1':
                switch ($status) {
                    default:
                        return ['label' => $status, 'class' => 'badge bg-info'];
                }

            default:
                switch ($status) {
                    case 0:
                        return ['label' => 'Draf', 'class' => 'badge bg-dark'];
                    case 1:
                        return ['label' => 'Permohonan Diterima', 'class' => 'badge bg-primary'];
                    case 2:
                        return ['label' => 'Permohonan Disahkan - Daerah', 'class' => 'badge bg-success'];
                    case 3:
                        return ['label' => 'Temuduga Ditetapkan - Daerah', 'class' => 'badge bg-success'];
                    case 4:
                        return ['label' => 'Temuduga Disahkan - Daerah', 'class' => 'badge bg-primary'];
                    case 5:
                        return ['label' => 'Temuduga Diterima - Daerah', 'class' => 'badge bg-success'];
                    case 6:
                        return ['label' => 'Temuduga Disokong - Daerah', 'class' => 'badge bg-success'];
                    case 7:
                        return ['label' => 'Temuduga Ditolak - Daerah', 'class' => 'badge bg-danger'];
                    case 8:
                        return ['label' => 'Temuduga Disokong. Simpanan - Daerah', 'class' => 'badge bg-info'];
                    case 9:
                        return ['label' => 'Temuduga Disokong - Negeri', 'class' => 'badge bg-success'];
                    case 10:
                        return ['label' => 'Temuduga Ditolak - Negeri', 'class' => 'badge bg-danger'];
                    case 11:
                        return ['label' => 'Temuduga Disokong Simpanan - Negeri', 'class' => 'badge bg-info'];
                    case 12:
                        return ['label' => 'Permohonan Diluluskan', 'class' => 'badge bg-success'];
                    case 13:
                        return ['label' => 'Permohonan Ditolak', 'class' => 'badge bg-error'];
                    case 14:
                        return ['label' => 'Permohonan Diluluskan, Simpanan', 'class' => 'badge bg-error'];
                    case 15:
                        return ['label' => 'Permohonan Disokong - Negeri (PPL)', 'class' => 'badge bg-success'];
                    case 16:
                        return ['label' => 'Permohonan Tidak Disokong - Negeri (PPL)', 'class' => 'badge bg-danger'];
                    case 17:
                        return ['label' => 'Permohonan Disokong - Negeri (KCL)', 'class' => 'badge bg-success'];
                    case 18:
                        return ['label' => 'Permohonan Tidak Disokong - Negeri (KCL)', 'class' => 'badge bg-danger'];
                    case 97:
                        return ['label' => 'Tawaran Temuduga Ditolak - Daerah', 'class' => 'badge bg-warning'];
                    case 98:
                        return ['label' => 'Temuduga Ditolak', 'class' => 'badge bg-error'];
                    case 99:
                        return ['label' => 'Dokumen Tidak Lengkap', 'class' => 'badge bg-danger'];
                    default:
                        return ['label' => $status, 'class' => 'badge bg-info'];
                }
        }
    }

    const STATUS_PROCESS = 0;

    const STATUS_SUBMITTED = 1;

    const STATUS_APPROVED_DOC = 2;

    const STATUS_INTERVIEW_SCHEDULED = 3;

    const STATUS_INTERVIEW_CONFIRMED = 4;

    const STATUS_ACCEPT_INTERVIEW = 5;

    const STATUS_SUPPORTED_FA = 6;

    const STATUS_REJECTED_FA = 7;

    const STATUS_SUPPORTED_RESERVE_FA = 8;

    const STATUS_SUPPORTED_PPN = 9;

    const STATUS_REJECTED_PPN = 10;

    const STATUS_SUPPORTED_RESERVE_PPN = 11;

    const STATUS_APPROVED_PPL = 15;

    const STATUS_REJECTED_PPL = 16;

    const STATUS_APPROVED_KCL = 17;

    const STATUS_REJECTED_KCL = 18;

    const STATUS_RESCHEDULE_INTERVIEW = 97;

    const STATUS_INTERVIEW_REJECTED = 98;

    const STATUS_REJECTED = 99;

    public static function statusDescriptionsInternal()
    {
        return [
            self::STATUS_PROCESS => 'In Progress',
            self::STATUS_SUBMITTED => 'Dihantar',
            self::STATUS_APPROVED_DOC => 'Permohonan Disahkan',
            self::STATUS_INTERVIEW_SCHEDULED => 'Temuduga Ditetapkan',
            self::STATUS_INTERVIEW_CONFIRMED => 'Temuduga Disahkan',
            self::STATUS_ACCEPT_INTERVIEW => 'Temuduga Diterima',
            self::STATUS_SUPPORTED_FA => 'Temuduga Disokong (FA)',
            self::STATUS_REJECTED_FA => 'Temuduga Ditolak (FA)',
            self::STATUS_SUPPORTED_RESERVE_FA => 'Temuduga Disokong Simpanan (FA)',
            self::STATUS_SUPPORTED_PPN => 'Temuduga Disokong (PPN)',
            self::STATUS_REJECTED_PPN => 'Temuduga Ditolak (PPN)',
            self::STATUS_SUPPORTED_RESERVE_PPN => 'Temuduga Disokong, Simpanan (PPN)',
            self::STATUS_RESCHEDULE_INTERVIEW => 'Tawaran Temuduga Ditolak (Reschedule)',
            self::STATUS_INTERVIEW_REJECTED => 'Temuduga Ditolak',
            self::STATUS_REJECTED => 'Dokumen Tidak Lengkap',
            self::STATUS_APPROVED_PPL => 'Permohonan Disahkan',
            self::STATUS_REJECTED_PPL => 'Permohonan Tidak Disokong',
            self::STATUS_APPROVED_KCL => 'Permohonan Disahkan (KCL)',
            self::STATUS_REJECTED_KCL => 'Permohonan Tidak Disokong (KCL)',
        ];
    }

    public static function statusDescriptionsApplicant()
    {
        return [
            self::STATUS_PROCESS => 'In Progress',
            self::STATUS_SUBMITTED => 'Permohonan Dihantar',
            self::STATUS_APPROVED_DOC => 'Permohonan Disemak',
            self::STATUS_INTERVIEW_SCHEDULED => 'Temuduga Ditetapkan',
            self::STATUS_INTERVIEW_CONFIRMED => 'Temuduga Disahkan',
            self::STATUS_ACCEPT_INTERVIEW => 'Temuduga Diterima',
            self::STATUS_SUPPORTED_FA => 'Temuduga Sedang Diproses',
            self::STATUS_REJECTED_FA => 'Temuduga Sedang Diproses',
            self::STATUS_SUPPORTED_RESERVE_FA => 'Temuduga Sedang Diproses',
            self::STATUS_SUPPORTED_PPN => 'Temuduga Sedang Diproses',
            self::STATUS_REJECTED_PPN => 'Temuduga Sedang Diproses',
            self::STATUS_SUPPORTED_RESERVE_PPN => 'Temuduga Sedang Diproses',
            self::STATUS_RESCHEDULE_INTERVIEW => 'Temuduga Sedang Diproses',
            self::STATUS_INTERVIEW_REJECTED => 'Temuduga Sedang Diproses',
            self::STATUS_REJECTED => 'Dokumen Tidak Lengkap',
            self::STATUS_APPROVED_PPL => 'Permohonan Sedang Diproses',
            self::STATUS_REJECTED_PPL => 'Permohonan Sedang Diproses',
            self::STATUS_APPROVED_KCL => 'Permohonan Sedang Diproses',
            self::STATUS_REJECTED_KCL => 'Permohonan Sedang Diproses',
        ];
    }

    public static function statusBadgeClassInternal()
    {
        return [
            self::STATUS_PROCESS => 'badge bg-secondary',
            self::STATUS_SUBMITTED => 'badge bg-info',
            self::STATUS_APPROVED_DOC => 'badge bg-success',
            self::STATUS_INTERVIEW_SCHEDULED => 'badge bg-primary',
            self::STATUS_INTERVIEW_CONFIRMED => 'badge bg-primary',
            self::STATUS_ACCEPT_INTERVIEW => 'badge bg-success',
            self::STATUS_SUPPORTED_FA => 'badge bg-success',
            self::STATUS_REJECTED_FA => 'badge bg-danger',
            self::STATUS_SUPPORTED_RESERVE_FA => 'badge bg-warning',
            self::STATUS_SUPPORTED_PPN => 'badge bg-success',
            self::STATUS_REJECTED_PPN => 'badge bg-danger',
            self::STATUS_SUPPORTED_RESERVE_PPN => 'badge bg-warning',
            self::STATUS_RESCHEDULE_INTERVIEW => 'badge bg-warning',
            self::STATUS_INTERVIEW_REJECTED => 'badge bg-danger',
            self::STATUS_REJECTED => 'badge bg-danger',
            self::STATUS_APPROVED_PPL => 'badge bg-success',
            self::STATUS_REJECTED_PPL => 'badge bg-danger',
            self::STATUS_APPROVED_KCL => 'badge bg-success',
            self::STATUS_REJECTED_KCL => 'badge bg-danger',
        ];
    }
}
