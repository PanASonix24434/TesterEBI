<?php

namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateLpi;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class SahTarikhLpi2Controller extends Controller
{
    protected string $applicationType = 'PP-PPV-04-B';

    protected array $negativeFeedback = [];

    protected array $positiveFeedback = [];

    protected array $appealFeedback = [];

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);

        $statusId = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '235')
            ->value('id');

        $applications = collect();
        if ($applicationTypeId && $statusId) {
            $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->where('application_status_cm_id', $statusId)
                ->whereHas('user', function ($q) use ($user) {
                    $q->where('entity_id', $user->entity_id);
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $segment1       = request()->segment(1);
        $segment2       = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SahTarikhLPI2.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = request()->query('ppv04b_id') ?: request()->query('application');

        $applyDateLpi = null;

        $usersList = User::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        if ($ppv04bId) {
            $applyDateLpi = Ppv04bApplyDateLpi::where('ppv04b_id', $ppv04bId)->first();
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.SahTarikhLPI2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'applyDateLpi',
            'usersList',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id'                     => ['required', 'uuid', 'exists:ppv04bs,id'],
            'inspection_confirm_flag_two'   => ['required', 'in:sah,pinda'],
            'inspection_date_new_two'       => ['nullable', 'date', 'after_or_equal:today', 'required_if:inspection_confirm_flag_two,pinda'],
            'inspection_time_new_two'       => ['nullable', 'date_format:H:i', 'required_if:inspection_confirm_flag_two,pinda'],
            'inspection_location_new_two'   => ['nullable', 'string', 'max:255', 'required_if:inspection_confirm_flag_two,pinda'],
        //     'inspection_officer_one'        => ['nullable', 'uuid', 'exists:users,id', 'required_if:inspection_confirm_flag_two,pinda'],
        //     'inspection_officer_two'        => ['nullable', 'uuid', 'exists:users,id', 'required_if:inspection_confirm_flag_two,pinda'],
        //     'inspection_officer_three'      => ['nullable', 'uuid', 'exists:users,id', 'required_if:inspection_confirm_flag_two,pinda'],
        //     'inspection_change_remarks_two' => ['required', 'string', 'max:1000'],
            
        // ]);

        
        'inspection_change_remarks_two' => ['required', 'string', 'max:1000'],

        ]);

        $validated['inspection_officer_one']   = null;
        $validated['inspection_officer_two']   = null;
        $validated['inspection_officer_three'] = null;



        if ($validated['inspection_confirm_flag_two'] !== 'pinda') {
            $validated['inspection_date_new_two']     = null;
            $validated['inspection_time_new_two']     = null;
            $validated['inspection_location_new_two'] = null;
            $validated['inspection_officer_one']      = null;
            $validated['inspection_officer_two']      = null;
            $validated['inspection_officer_three']    = null;
        }

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '238', 'FA Sah Tarikh LPI (2)', 'FA sahkan tarikh pemeriksaan LPI (2)', 238);

        $status238 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '238')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $application = null;
        $applyDateLpi = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status238, $applicationType, &$application, &$applyDateLpi) {
                $applyDateLpi = Ppv04bApplyDateLpi::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $applyDateLpi) {
                    $applyDateLpi             = new Ppv04bApplyDateLpi();
                    $applyDateLpi->ppv04b_id  = $validated['ppv04b_id'];
                    $applyDateLpi->created_by = $userId;
                }

                $applyDateLpi->fill([
                    'inspection_confirm_flag_two'   => $validated['inspection_confirm_flag_two'],
                    'inspection_date_new_two'       => $validated['inspection_date_new_two'],
                    'inspection_time_new_two'       => $validated['inspection_time_new_two'],
                    'inspection_location_new_two'   => $validated['inspection_location_new_two'],
                    'inspection_officer_one'        => $validated['inspection_officer_one'],
                    'inspection_officer_two'        => $validated['inspection_officer_two'],
                    'inspection_officer_three'      => $validated['inspection_officer_three'],
                    'inspection_change_remarks_two' => $validated['inspection_change_remarks_two'],
                    'updated_by'                    => $userId,
                ]);

                $applyDateLpi->save();

                $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $application->application_type_cm_id   = $applicationType->id;
                $application->application_status_cm_id = $status238->id;
                $application->status                   = Ppv04b::STATUS_PENDING;
                $application->updated_by               = $userId;
                $application->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Sah Tarikh LPI 2 submission failed', [
                'user_id'         => $userId,
                'ppv04b_id'       => $validated['ppv04b_id'] ?? null,
                'request_method'  => $request->method(),
                'request_url'     => $request->fullUrl(),
                'request_ip'      => $request->ip(),
                'session_id'      => optional($request->session())->getId(),
                'request_payload' => $request->except(['_token']),
                'user_agent'      => $request->userAgent(),
                'exception'       => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pengesahan tarikh LPI gagal disimpan. Sila cuba lagi.');
        }

        if ($application && $applyDateLpi) {
            $application  = $application->fresh(['user', 'vessel']);
            $applyDateLpi = $applyDateLpi->fresh();

            if ($application && $applyDateLpi) {
                $this->sendInspectionNotification($application, $applyDateLpi);
            }
        }
        return redirect()
            ->route('PP-PPV-04-B.SahTarikhLPI-2.index', [
                'ppv04b_id'   => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Maklumat pengesahan tarikh LPI berjaya disimpan.');
    }

    public function sendInspectionNotification(Ppv04b $application, Ppv04bApplyDateLpi $applyDateLpi): void
    {
        $authUser = Auth::user();

    $applyDateLpi = $applyDateLpi->fresh();

    //     $recipientIds = collect([
    //         optional($applyDateLpi)->inspection_officer_one,
    //         optional($applyDateLpi)->inspection_officer_two,
    //         optional($applyDateLpi)->inspection_officer_three,
    //     ])->filter()->unique()->values();

    //     if ($recipientIds->isEmpty()) {
    //         Log::warning('PPV04B LPI 2 inspection email skipped: no inspection officers selected', [
    //             'ppv04b_id'    => $application->getKey(),
    //             'auth_user_id' => optional($authUser)->getKey(),
    //         ]);

    //         return;
    //     }

    //     $recipients = User::query()
    //         ->select(['id', 'name', 'email'])
    //         ->whereIn('id', $recipientIds)
    //         ->get();

    // $missingRecipients = $recipientIds->diff($recipients->pluck('id'));
    //     if ($missingRecipients->isNotEmpty()) {
    //         Log::warning('PPV04B LPI 2 inspection email recipients missing from database', [
    //             'ppv04b_id'            => $application->getKey(),
    //             'missing_recipient_id' => $missingRecipients->all(),
    //         ]);
    //     }

    //     $recipientEmails = $recipients
    //         ->pluck('email', 'id')
    //         ->filter()
    //         ->unique()
    //         ->values();

    //     if ($recipientEmails->isEmpty()) {
    //         Log::warning('PPV04B LPI 2 inspection email skipped: inspection officers missing email', [
    //             'ppv04b_id'    => $application->getKey(),
    //             'recipient_id' => $recipients->pluck('id')->all(),
    //         ]);

    //         return;
    //     }

        $recipientEmails = collect();

        $meetingDate = optional($applyDateLpi)->inspection_date_new_two
            ?? optional($applyDateLpi)->inspection_date_new_one;

        $meetingTime = optional($applyDateLpi)->inspection_time_new_two
            ?? optional($applyDateLpi)->inspection_time_new_one;

        $meetingPlace = optional($applyDateLpi)->inspection_location_new_two
            ?? optional($applyDateLpi)->inspection_location_one;

        if (! $meetingDate || ! $meetingTime || ! $meetingPlace) {
            Log::warning('PPV04B LPI 2 inspection email skipped: incomplete meeting details', [
                'ppv04b_id'     => $application->getKey(),
                'meeting_date'  => $meetingDate,
                'meeting_time'  => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN PENDAFTARAN',
            'meeting_date'  => $meetingDate,
            'meeting_time'  => $meetingTime,
            'meeting_place' => $meetingPlace,
            'vessel'        => optional($application->vessel)->no_pendaftaran ?? '-',
            'staff'         => optional($authUser)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no'        => $application->reference_no ?? '-',
            'date'          => now()->format('d/m/Y'),
        ];
        if ($recipientEmails->isEmpty()) {
            return;
        }
        
        try {
            Mail::to($recipientEmails->all())->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $e) {
            Log::error('PPV04B LPI 2 inspection email failed to send', [
                'ppv04b_id'    => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'emails'       => $recipientEmails->all(),
                'exception'    => $e,
            ]);
        }
    }
}