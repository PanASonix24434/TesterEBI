<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentTwo;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SokonganUlasan5Controller extends Controller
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

        // // Ensure status 219 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);
        // $status219Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '219')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status219Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status219Id)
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



        // Ensure status 219 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);
        $status219Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '219')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status219Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status219Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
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

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan5.index', compact(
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

        $documentReviewStage3 = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->id)->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan5.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'documentReviewStage3'

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'support_review_flag_stage3' => ['required', 'in:0,1'],
            'support_flag_stage3' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag_stage3', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'asal_flag_stage3' => ['nullable', 'in:0,1'],
            'support_remarks_stage3' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];
        $payloadLog = $request->except(['_token']);

        // Ensure both statuses exist
        CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan (Positif)', 'Sokongan oleh KCPL', 220);
        CodeMaster::seed('ppv04b-TT', '245', 'KCPL Sokongan (Negatif)', 'Sokongan oleh KCPL (negatif)', 245);

        $status220 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '220')->firstOrFail();
        $status245 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '245')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $applicationType, $status220, $status245, $data, $userId) {
                $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = $app->wasRecentlyCreated
                    ? $userId
                    : (string) ($app->created_by ?? $userId);

                $isPositive = (int) $data['support_review_flag_stage3'] === 1;

                // Save flags (don’t affect flow)
                $supportFlag = $isPositive && array_key_exists('support_flag_stage3', $data)
                    ? ($data['support_flag_stage3'] === null ? null : (bool) ((int) $data['support_flag_stage3']))
                    : null;

                $asalFlag = array_key_exists('asal_flag_stage3', $data)
                    ? ($data['asal_flag_stage3'] === null ? null : (bool) ((int) $data['asal_flag_stage3']))
                    : null;

                Ppv04bCheckDocumentTwo::updateOrCreate(
                    ['ppv04b_id' => (string) $app->getKey()],
                    [
                        'support_review_flag_stage3' => (bool) ((int) $data['support_review_flag_stage3']),
                        'support_flag_stage3' => $supportFlag,
                        'asal_flag_stage3' => $asalFlag,
                        'support_remarks_stage3' => $data['support_remarks_stage3'],
                        'support_reviewer_id_stage3' => $userId,
                        'support_reviewed_at_stage3' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // === FLOW: 1 => 220 (positif), 0 => 245 (negatif) ===
                $statusToApply = $isPositive ? $status220 : $status245;

                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $statusToApply->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('SokonganUlasan5 submission failed', [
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
            ->route('PP-PPV-04-B.SokonganUlasan-5.index')
            ->with('success', 'Sokongan berjaya disimpan.');
    }
}




//backup
// public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'                 => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag_stage3' => ['required', 'in:0,1'],
//             'support_flag_stage3'        => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag_stage3', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'asal_flag_stage3' => ['nullable', 'in:0,1'],
//             'support_remarks_stage3' => ['required', 'string', 'max:2000'],
//         ]);

//         $user       = Auth::user();
//         $userId     = (string) $user->getAuthIdentifier();
//         $ppv04bId   = (string) $data['ppv04b_id'];
//         $payloadLog = $request->except(['_token']);

//         CodeMaster::seed('ppv04b-TT', '220', 'KCPL Sokongan', 'Sokongan oleh KCPL', 220);

//         $status220 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '220')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->firstOrFail();

//         try {
//             DB::transaction(function () use (
//                 $ppv04bId,
//                 $applicationType,
//                 $status220,
//                 $data,
//                 $userId
//             ) {
//                 $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//                 $creatorId = $app->wasRecentlyCreated
//                     ? $userId
//                     : (string) ($app->created_by ?? $userId);

//                 $requiresSupport = (int) $data['support_review_flag_stage3'] === 1;

//                 $supportFlag = $requiresSupport && array_key_exists('support_flag_stage3', $data)
//                     ? ($data['support_flag_stage3'] === null
//                         ? null
//                         : (bool) ((int) $data['support_flag_stage3']))
//                     : null;

//                 $asalFlag = $requiresSupport && array_key_exists('asal_flag_stage3', $data)
//                     ? ($data['asal_flag_stage3'] === null
//                         ? null
//                         : (bool) ((int) $data['asal_flag_stage3']))
//                     : null;

//                 Ppv04bCheckDocumentTwo::updateOrCreate(
//                     ['ppv04b_id' => (string) $app->getKey()],
//                     [
//                         'support_review_flag_stage3' => (bool) ((int) $data['support_review_flag_stage3']),
//                         'support_flag_stage3'        => $supportFlag,
//                         'asal_flag_stage3'           => $asalFlag,
//                         'support_remarks_stage3'     => $data['support_remarks_stage3'],
//                         'support_reviewer_id_stage3' => $userId,
//                         'support_reviewed_at_stage3' => now(),
//                         'created_by'                 => $creatorId,
//                         'updated_by'                 => $userId,
//                     ]
//                 );

//                 $app->application_type_cm_id   = $applicationType->id;
//                 $app->application_status_cm_id = $status220->id;
//                 $app->status                   = Ppv04b::STATUS_PENDING;
//                 $app->updated_by               = $userId;
//                 $app->save();
//             });
//         } catch (\Throwable $e) {
//             Log::error('SokonganUlasan5 submission failed', [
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

//         return back()->with('success', 'Sokongan KCPL berjaya disimpan.');
//     }

// }