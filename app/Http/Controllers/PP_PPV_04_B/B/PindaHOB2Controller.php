<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateTwo;
use Illuminate\Support\Facades\Log;

use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;

class PindaHOB2Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    // public function index()
    // {
    //     $user     = Auth::user();
    //     $roleName = $user->roles()->pluck('name')->first();

    //     $positiveFeedback = $this->positiveFeedback;
    //     $negativeFeedback = $this->negativeFeedback;
    //     $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

    //     $statusIds = CodeMaster::where('type', 'application_status')
    //         ->whereIn('code', $statusCodes)
    //         ->pluck('id');

    //     $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
    //         ->whereIn('application_status_id', $statusIds)
    //         ->whereHas('applicationType', function ($query) {
    //             $query->where('code', $this->applicationType);
    //         })
    //         ->whereHas('user', function ($query) {
    //             $query->where('entity_id', auth()->user()->entity_id);
    //         })
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     $segment1       = request()->segment(1);
    //     $segment2       = request()->segment(2);
    //     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB2.index', compact(
    //         'applications',
    //         'positiveFeedback',
    //         'negativeFeedback',
    //         'applicationType',
    //         'moduleName',
    //         'roleName',

    //     ));
    // }

    public function index()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure status 233 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);
        // $status233Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '233')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $status233Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status233Id)
        //         // mirror your original entity scoping
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();




        // Ensure status 233 exists and capture *all* matching IDs (seed may create duplicates)
CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);
$status233Ids = CodeMaster::where('type', 'ppv04b-TT')
    ->where('code', '233')
    ->pluck('id');

// Pull PPV04B applications using CM id columns (type/status)
$applications = collect();
if ($applicationTypeId && $status233Ids->isNotEmpty()) {
    $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        ->where('application_type_cm_id', $applicationTypeId)
        ->whereIn('application_status_cm_id', $status233Ids);

    // Scope by user's entity when available (avoid cross-entity leakage)
    if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
        $query->whereHas('user', function ($q) use ($user) {
            $q->where('entity_id', $user->entity_id);
        });
    }

    $applications = $query->orderBy('created_at', 'desc')->get();
}

$segment1       = request()->segment(1);
$segment2       = request()->segment(2);
$currentUrlPath = '/' . $segment1 . '/' . $segment2;

$moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB2.index', compact(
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

        $pindaHobTwo = null;

        if ($ppv04bId) {
            $pindaHobTwo = Ppv04bApplyDateTwo::where('ppv04b_id', $ppv04bId)->first();
        }

        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'pindaHobTwo',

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
            'inspection_change_remarks_two' => ['required', 'string', 'max:1000'],
        ]);

        if ($validated['inspection_confirm_flag_two'] !== 'pinda') {
            $validated['inspection_date_new_two']     = null;
            $validated['inspection_time_new_two']     = null;
            $validated['inspection_location_new_two'] = null;
        }

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '213', 'PKEJ Sah Tarikh HOB', 'PKEJ sahkan/susun tarikh HOB', 213);

        $status213 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '213')
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();
        
        $application = null;
        $pindaHobTwoRecord = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status213, $applicationType, &$application, &$pindaHobTwoRecord) {
                $record = Ppv04bApplyDateTwo::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $record) {
                    $record             = new Ppv04bApplyDateTwo();
                    $record->ppv04b_id  = $validated['ppv04b_id'];
                    $record->created_by = $userId;
                }

                $record->fill([
                    'inspection_confirm_flag_two'   => $validated['inspection_confirm_flag_two'],
                    'inspection_date_new_two'       => $validated['inspection_date_new_two'],
                    'inspection_time_new_two'       => $validated['inspection_time_new_two'],
                    'inspection_location_new_two'   => $validated['inspection_location_new_two'],
                    'inspection_change_remarks_two' => $validated['inspection_change_remarks_two'],
                    'updated_by'                    => $userId,
                ]);

                $record->save();

                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $app->application_type_cm_id   = $applicationType->id;
                $app->application_status_cm_id = $status213->id;
                $app->status                   = Ppv04b::STATUS_PENDING;
                $app->updated_by               = $userId;
                $app->save();

                $application       = $app;
                $pindaHobTwoRecord = $record;
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Pinda Tarikh HOB 2 submission failed', [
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
                ->with('error', 'Maklumat pindaan tarikh HOB gagal disimpan. Sila cuba lagi.');
        }

        if ($application && $pindaHobTwoRecord) {
            $application       = $application->fresh(['user', 'vessel']);
            $pindaHobTwoRecord = $pindaHobTwoRecord->fresh();

            if ($application && $pindaHobTwoRecord) {
                $this->sendInspectionNotification($application, $pindaHobTwoRecord);
            }
        }

        return redirect()
            ->route('PP-PPV-04-B.PindaHOB-2.index', [
                'ppv04b_id'   => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Maklumat pindaan tarikh HOB berjaya disimpan.');
    }

    public function sendInspectionNotification(Ppv04b $application, Ppv04bApplyDateTwo $pindaHobTwo): void
    {
        $authUser = Auth::user();
        $recipientEmail = optional($authUser)->email;

        if (! $recipientEmail) {
            Log::warning('PPV04B HOB 2 inspection email skipped: missing recipient email', [
                'ppv04b_id'    => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
            ]);

            return;
        }

        $meetingDate  = $pindaHobTwo->inspection_date_new_two;
        $meetingTime  = $pindaHobTwo->inspection_time_new_two;
        $meetingPlace = $pindaHobTwo->inspection_location_new_two;

        if (! $meetingDate || ! $meetingTime || ! $meetingPlace) {
            Log::warning('PPV04B HOB 2 inspection email skipped: incomplete meeting details', [
                'ppv04b_id'     => $application->getKey(),
                'meeting_date'  => $meetingDate,
                'meeting_time'  => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN VESEL DAN HOB',
            'meeting_date'  => $meetingDate,
            'meeting_time'  => $meetingTime,
            'meeting_place' => $meetingPlace,
            'vessel'        => optional($application->vessel)->no_pendaftaran ?? '-',
            'staff'         => optional($authUser)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no'        => $application->reference_no ?? '-',
            'date'          => now()->format('d/m/Y'),
        ];

        try {
            Mail::to($recipientEmail)->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $e) {
            Log::error('PPV04B HOB 2 inspection email failed to send', [
                'ppv04b_id'    => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'email'        => $recipientEmail,
                'exception'    => $e,
            ]);
        }
    }

}
