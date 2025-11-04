<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VesselLicenseApplicationTrail extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'vessel_license_application_trails';

    protected $fillable = [
        'vessel_license_app_id',
        'user_id',
        'action',
        'review',
    ];

    public function vesselLicenseApplication()
    {
        return $this->belongsTo(VesselLicenseApplication::class, 'vessel_license_app_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public const ACTION_LABELS = [
        'submit'                     => 'Permohonan Dihantar',
        'checked'                    => 'Permohonan Disemak oleh PPT',
        'document_rejected'          => 'Dokumen Ditolak oleh PPT',
        'asign_interview'            => 'Telah menetapkan tarikh temuduga',
        'accept_interview'           => 'Telah menerima tawaran temuduga',
        'reject_interview'           => 'Telah menolak tawaran temuduga',
        'confirm_interview'          => 'Mengesahkan sesi temuduga',
        'unconfirm'                  => 'Tidak Mengesahkan sesi temuduga',
        'interview_result_updated'   => 'Keputusan Mesyuarat Temuduga',
        'interview_result_confirmed' => 'Keputusan Mesyuarat Temuduga Disahkan',
        'offer_accepted'             => 'Syarat Permohonan Diterima',
        'offer_rejected'             => 'Syarat Permohonan Ditolak',
        'accept_interview_result'    => 'Keputusan Mesyuarat Temuduga Disahkan',
        'accept_offer'               => 'Tawaran Diterima',
        'reject_offer'               => 'Pertukaran Syarat',
        'reschedule_interview'       => 'Telah menetapkan semula tarikh temuduga',
        'support_kct'                => 'Pertukaran Syarat Disokong',
        'reject_support_kct'         => 'Pertukaran Syarat Ditolak',
        'invalid_information'        => 'Pertukaran Syarat Tidak Lengkap',
        'ppt_change_approved'        => 'Pertukaran Syarat Disahkan',
        'ppt_change_rejected'        => 'Pertukaran Syarat Ditolak',
        'appr_letter_kp'             => 'Pertukaran Syarat Diluluskan',
    ];


    public const ACTION_CLASSES = [
        'submit'                     => 'badge bg-success',
        'checked'                    => 'badge bg-primary',
        'document_rejected'          => 'badge bg-danger',
        'asign_interview'            => 'badge bg-info',
        'accept_interview'           => 'badge bg-success',
        'reject_interview'           => 'badge bg-warning',
        'confirm_interview'          => 'badge bg-success',
        'unconfirm'                  => 'badge bg-danger',
        'interview_result_updated'   => 'badge bg-primary',
        'interview_result_confirmed' => 'badge bg-success',
        'offer_accepted'             => 'badge bg-success',
        'offer_rejected'             => 'badge bg-danger',
        'accept_interview_result'    => 'badge bg-success',
        'accept_offer'               => 'badge bg-success',
        'reject_offer'               => 'badge bg-info',
        'reschedule_interview'       => 'badge bg-info',
        'support_kct'                => 'badge bg-success',
        'reject_support_kct'         => 'badge bg-danger',
        'invalid_information'        => 'badge bg-warning',
        'ppt_change_approved'        => 'badge bg-success',
        'ppt_change_rejected'        => 'badge bg-danger',
        'appr_letter_kp'             => 'badge bg-success',
    ];
}
