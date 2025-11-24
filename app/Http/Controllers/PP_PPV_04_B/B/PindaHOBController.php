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
use App\Models\PP_PPV_04_B\Ppv04bApplyDateHobOne;

use Illuminate\Support\Facades\Log;

use App\Mail\ppv04b\JanaSuratKickoffMeetingppv04b;

class PindaHOBController extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB.index', compact(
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
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure status 209 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
        // $status209Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '209')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $status209Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status209Id)
        //         // mirror your original scoping by user's entity_id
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

        // $positiveFeedback = $this->positiveFeedback;
        // $negativeFeedback = $this->negativeFeedback;






        // Ensure status 209 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '209', 'KCSPT Input Pemeriksaan HOB', 'KCSPT cadang/susun HOB', 209);
        $status209Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '209')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status209Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status209Ids);

            // Scope by user's entity when available (prevents cross-entity leakage)
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;


        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB.index', compact(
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
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $ppv04bId = request()->query('ppv04b_id') ?: request()->query('application');

        $pindaHob = null;

        if ($ppv04bId) {
            $pindaHob = Ppv04bApplyDateHobOne::where('ppv04b_id', $ppv04bId)->first();
        }

        $usersList = User::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        return view('app.application.PP_PPV_04_B.B.Pegawai.PindaTarikhHOB.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'pindaHob',
            'usersList',

        ));
    }


    //store 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'inspection_confirm_flag' => ['required', 'in:sah,pinda'],
            'inspection_date_new' => ['nullable', 'date', 'after_or_equal:today', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_time_new' => ['nullable', 'date_format:H:i', 'required_if:inspection_confirm_flag,pinda'],
            'inspection_location_new' => ['nullable', 'string', 'max:255', 'required_if:inspection_confirm_flag,pinda'],
            // 'kc_bio_id'               => ['required', 'uuid', 'exists:users,id'],
            'final_remarks' => ['nullable', 'string', 'max:1000'],
        ]);

        $userId = (string) Auth::id();

        CodeMaster::seed('ppv04b-TT', '210', 'KCBIO Sah Tarikh HOB', 'KCBIO sahkan tarikh HOB', 210);

        $status210 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '210')->firstOrFail();
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        $application = null;
        $pindaHobRecord = null;

        try {
            DB::transaction(function () use ($validated, $userId, $status210, $applicationType, &$application, &$pindaHobRecord) {
                $record = Ppv04bApplyDateHobOne::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                $existingInspectionDate = optional($record)->inspection_date;
                $existingInspectionTime = optional($record)->inspection_time;
                $existingInspectionLocation = optional($record)->inspection_location;

                if (!$record) {
                    $record = new Ppv04bApplyDateHobOne();
                    $record->ppv04b_id = $validated['ppv04b_id'];
                    $record->created_by = $userId;
                }

                $inspectionDateNew = $validated['inspection_date_new'];
                $inspectionTimeNew = $validated['inspection_time_new'];
                $inspectionLocationNew = $validated['inspection_location_new'];

                if ($validated['inspection_confirm_flag'] !== 'pinda') {
                    $inspectionDateNew = $existingInspectionDate ?? $inspectionDateNew;
                    $inspectionTimeNew = $existingInspectionTime ?? $inspectionTimeNew;
                    $inspectionLocationNew = $existingInspectionLocation ?? $inspectionLocationNew;
                }

                $record->fill([
                    'inspection_confirm_flag' => $validated['inspection_confirm_flag'],
                    'inspection_date_new' => $inspectionDateNew,
                    'inspection_time_new' => $inspectionTimeNew,
                    'inspection_location_new' => $inspectionLocationNew,
                    // 'kc_bio_id'               => $validated['kc_bio_id'],
                    'final_remarks' => $validated['final_remarks'] ?? null,
                    'updated_by' => $userId,
                ]);

                if ($validated['inspection_confirm_flag'] === 'pinda') {
                    $record->inspection_date = $validated['inspection_date_new'];
                }

                $record->save();

                $app = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $status210->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();

                $application = $app;
                $pindaHobRecord = $record;
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Pinda Tarikh HOB submission failed', [
                'user_id' => $userId,
                'ppv04b_id' => $validated['ppv04b_id'] ?? null,
                'request_method' => $request->method(),
                'request_url' => $request->fullUrl(),
                'request_ip' => $request->ip(),
                'session_id' => optional($request->session())->getId(),
                'request_payload' => $request->except(['_token']),
                'user_agent' => $request->userAgent(),
                'exception' => $e,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pindaan tarikh HOB gagal disimpan. Sila cuba lagi.');
        }

        if ($application && $pindaHobRecord) {
            $application = $application->fresh(['user', 'vessel']);
            $pindaHobRecord = $pindaHobRecord->fresh();

            if ($application && $pindaHobRecord) {
                $this->sendInspectionNotification($application, $pindaHobRecord);
            }
        }

        return redirect()
            ->route('PP-PPV-04-B.PindaHOB.index', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'application' => $validated['ppv04b_id'],
            ])
            ->with('success', 'Maklumat pindaan tarikh HOB berjaya disimpan.');
    }

    public function sendInspectionNotification(Ppv04b $application, Ppv04bApplyDateHobOne $pindaHob): void
    {
        $authUser = Auth::user();
        $recipientEmail = optional($authUser)->email;

        if (!$recipientEmail) {
            Log::warning('PPV04B HOB inspection email skipped: missing recipient email', [
                'ppv04b_id' => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
            ]);

            return;
        }

        $meetingDate = $pindaHob->inspection_date_new ?? $pindaHob->inspection_date;
        $meetingTime = $pindaHob->inspection_time_new;
        $meetingPlace = $pindaHob->inspection_location_new;

        if (!$meetingDate || !$meetingTime || !$meetingPlace) {
            Log::warning('PPV04B HOB inspection email skipped: incomplete meeting details', [
                'ppv04b_id' => $application->getKey(),
                'meeting_date' => $meetingDate,
                'meeting_time' => $meetingTime,
                'meeting_place' => $meetingPlace,
            ]);

            return;
        }

        $data = [
            'meeting_title' => 'JEMPUTAN KE PEMERIKSAAN HOB',
            'meeting_date' => $meetingDate,
            'meeting_time' => $meetingTime,
            'meeting_place' => $meetingPlace,
            'vessel' => optional($application->vessel)->no_pendaftaran ?? '-',
            'staff' => optional($authUser)->name ?? 'Jabatan Perikanan Malaysia',
            'ref_no' => $application->reference_no ?? '-',
            'date' => now()->format('d/m/Y'),
        ];

        try {
            Mail::to($recipientEmail)->send(new JanaSuratKickoffMeetingppv04b($data));
        } catch (\Throwable $e) {
            Log::error('PPV04B HOB inspection email failed to send', [
                'ppv04b_id' => $application->getKey(),
                'auth_user_id' => optional($authUser)->getKey(),
                'email' => $recipientEmail,
                'exception' => $e,
            ]);
        }
    }
}
