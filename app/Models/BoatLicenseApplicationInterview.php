<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BoatLicenseApplicationInterview extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'boat_license_application_interview';

    protected $fillable = [
        'boat_app_id',
        'interview_no',
        'interview_status',
        'interview_date',
        'is_confirm',
        'remarks',
        'interview_letter',
        'is_accepted',
        'reject_reason',
        'reschedule_date',
        'interview_result',
        'interview_docs',
        'interview_remarks_fa',
        'interview_result_ppn',
        'interview_remarks_ppn',
        'approval_letter',
        'final_result',
        'final_remarks',
        'application_list',
        'app_ref_no',
        'interview_result_ppw',
        'interview_result_ppw_remarks',
        'interview_result_ppl',
        'interview_result_ppl_remarks',
        'is_ppw_result_completed',
        'is_ppl_result_completed',
        'is_ppn_result_completed',
        'is_fa_result_completed',
        'is_kcl_result_completed',
        'interview_result_kcl',
        'interview_result_kcl_remarks',
    ];

    protected $casts = [
        'interview_date' => 'datetime',
        'reschedule_date' => 'datetime',
    ];

    public function application()
    {
        return $this->belongsTo(BoatLicenseApplication::class, 'boat_app_id');
    }
}
