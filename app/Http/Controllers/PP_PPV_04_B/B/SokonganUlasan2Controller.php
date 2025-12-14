<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Schema;


use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentOne;

class SokonganUlasan2Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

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

        // // Ensure status 207 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '207', 'KCSPT Semakan', 'Semakan oleh KCSPT', 207);
        // $status207Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '207')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $status207Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status207Id)
        //         ->where('user_id', $user->id) // maintain original user scoping
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Ensure status 207 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '207', 'KCSPT Semakan', 'Semakan oleh KCSPT', 207);
        $status207Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '207')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status207Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status207Ids);

            // Officers should see applications within their entity, not only their own submissions.
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            // If you must restrict *applicants* to their own records, keep this role-gated scope:
            // if (in_array($roleName, ['Pemohon', 'Applicant'], true)) {
            //     $query->where('user_id', $user->id);
            // }

            $applications = $query
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan2.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }


    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = (string) $request->query('application', '');
        $application = $applicationId
            ? Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])->find($applicationId)
            : null;

        if ($applicationId && !$application) {
            abort(404);
        }

        $documentReview = $application
            ? Ppv04bCheckDocumentOne::where('ppv04b_id', $application->id)->first()
            : null;


        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan2.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'documentReview'

        ));
    }


    //store
    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'support_review_flag' => ['required', 'in:0,1'], // 1=Lengkap, 0=Tidak Lengkap
            'support_flag' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'asal_flag' => [
                // HOB choice only when Lengkap
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'support_remarks' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];
        $payloadLog = $request->except(['_token']);

        // Ensure the 3 statuses exist
        CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan (Lengkap + Perlu HOB)', 'Semakan oleh PPN/JPLS', 208);
        CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (Lengkap + Tidak Perlu HOB)', 'Semakan susulan oleh PPN/JPLS', 218);
        CodeMaster::seed('ppv04b-TT', '250', 'PPN/JPLS Semakan (Tidak Lengkap)', 'Semakan tidak lengkap oleh PPN/JPLS', 250);

        $status208 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '208')->firstOrFail();
        $status218 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '218')->firstOrFail();
        $status250 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '250')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $applicationType, $status208, $status218, $status250, $data, $userId) {
                $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = $app->wasRecentlyCreated
                    ? $userId
                    : (string) ($app->created_by ?? $userId);

                $reviewIsLengkap = (int) $data['support_review_flag'] === 1;

                // Keep saving these fields, but they DON'T affect flow
                $supportFlag = $reviewIsLengkap && array_key_exists('support_flag', $data)
                    ? ($data['support_flag'] === null ? null : (bool) ((int) $data['support_flag']))
                    : null;

                $asalFlag = $reviewIsLengkap && array_key_exists('asal_flag', $data)
                    ? ($data['asal_flag'] === null ? null : (bool) ((int) $data['asal_flag']))
                    : null;

                Ppv04bCheckDocumentOne::updateOrCreate(
                    ['ppv04b_id' => (string) $app->getKey()],
                    [
                        'support_review_flag' => (bool) ((int) $data['support_review_flag']), // lengkap / tidak lengkap
                        'support_flag' => $supportFlag, // ignored for flow
                        'asal_flag' => $asalFlag,    // used only when lengkap
                        'support_remarks' => $data['support_remarks'],
                        'support_reviewer_id' => $userId,
                        'support_reviewed_at' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // === STATUS MAPPING ===
                // Tidak Lengkap => 250
                // Lengkap + Perlu HOB (asal=1/true) => 208
                // Lengkap + Tidak Perlu HOB (asal=0/false) => 218
                if (!$reviewIsLengkap) {
                    $statusToApply = $status250;
                } else {
                    // asal_flag is required when lengkap, so safe to cast
                    $asalIsPerlu = (int) ($data['asal_flag'] ?? 0) === 1;
                    $statusToApply = $asalIsPerlu ? $status208 : $status218;
                }

                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $statusToApply->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('SokonganUlasan2 submission failed', [
                'message' => $e->getMessage(),
                'ppv04b_id' => $ppv04bId,
                'user_id' => $userId,
                'payload' => $payloadLog,
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'exception' => $e,
            ]);

            return back()
                ->withInput()
                ->withErrors(['general' => 'Sokongan & ulasan gagal disimpan. Sila cuba lagi.'])
                ->with('error', 'Sokongan & ulasan gagal disimpan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.SokonganUlasan-2.index')
            ->with('success', 'Semakan berjaya disimpan.');
    }

}




//backup
// public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'           => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag' => ['required', 'in:0,1'],
//             'support_flag'        => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'asal_flag'           => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'support_remarks'     => ['required', 'string', 'max:2000'],
//         ]);

//         $user       = Auth::user();
//         $userId     = (string) $user->getAuthIdentifier();
//         $ppv04bId   = (string) $data['ppv04b_id'];
//         $payloadLog = $request->except(['_token']);

//         CodeMaster::seed('ppv04b-TT', '208', 'PPN/JPLS Semakan', 'Semakan oleh PPN/JPLS', 208);
//         CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);

//         $status208 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '208')
//             ->firstOrFail();

//         $status218 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '218')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', 'PP-PPV-04-B')
//             ->firstOrFail();



//         try {
//             DB::transaction(function () use (
//                 $ppv04bId,
//                 $applicationType,
//                 $status208,
//                 $status218,
//                 $data,
//                 $userId
//             ) {
//                 $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//                 $creatorId = $app->wasRecentlyCreated
//                     ? $userId
//                     : (string) ($app->created_by ?? $userId);

//                 $requiresSupport = (int) $data['support_review_flag'] === 1;

//                 $supportFlag = $requiresSupport && array_key_exists('support_flag', $data)
//                     ? ($data['support_flag'] === null
//                         ? null
//                         : (bool) ((int) $data['support_flag']))
//                     : null;

//                 $asalFlag = $requiresSupport && array_key_exists('asal_flag', $data)
//                     ? ($data['asal_flag'] === null
//                         ? null
//                         : (bool) ((int) $data['asal_flag']))
//                     : null;

//                 Ppv04bCheckDocumentOne::updateOrCreate(
//                     ['ppv04b_id' => (string) $app->getKey()],
//                     [
//                         'support_review_flag' => (bool) ((int) $data['support_review_flag']),
//                         'support_flag'        => $supportFlag,
//                         'asal_flag'           => $asalFlag,
//                         'support_remarks'     => $data['support_remarks'],
//                         'support_reviewer_id' => $userId,
//                         'support_reviewed_at' => now(),
//                         'created_by'          => $creatorId,
//                         'updated_by'          => $userId,
//                     ]
//                 );

//                 // $statusToApply = $status208;

//                 // if ($requiresSupport && $asalFlag === false) {
//                 //     $statusToApply = $status218;
//                 // }
//                 // Positive flow (Lengkap) -> 218, Negative flow (Tidak Lengkap) -> 208
//                 $statusToApply = $requiresSupport ? $status218 : $status208;


//                 $app->application_type_cm_id   = $applicationType->id;
//                 $app->application_status_cm_id = $statusToApply->id;
//                 $app->status                   = Ppv04b::STATUS_PENDING;
//                 $app->updated_by               = $userId;
//                 $app->save();
//             });
//         } catch (\Throwable $e) {

//             Log::error('SokonganUlasan2 submission failed', [
//                 'message'    => $e->getMessage(),
//                 'ppv04b_id'  => $ppv04bId,
//                 'user_id'    => $userId,
//                 'payload'    => $payloadLog,
//                 'url'        => $request->fullUrl(),
//                 'ip'         => $request->ip(),
//                 'user_agent' => $request->userAgent(),
//                 'exception'  => $e,
//             ]);

//             return back()
//                 ->withInput()
//                 ->withErrors(['general' => 'Sokongan & ulasan gagal disimpan. Sila cuba lagi.'])
//                 ->with('error', 'Sokongan & ulasan gagal disimpan. Sila cuba lagi.');
//         }

//         return back()->with('success', 'Semakan PPN/JPLS berjaya disimpan.');
//     }


// }
