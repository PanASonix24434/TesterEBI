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

class SokonganUlasan4Controller extends Controller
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

        // // Ensure status 218 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
        // $status218Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '218')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status218Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status218Id)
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


        // Ensure status 218 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
        $status218Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '218')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status218Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status218Ids);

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

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan4.index', compact(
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

        $stage2DocumentReview = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->id)->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan4.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'stage2DocumentReview'

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'support_review_flag_stage2' => ['required', 'in:0,1'],
            'support_flag_stage2' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag_stage2', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'asal_flag_stage2' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag_stage2', 0) === 1 && $request->has('asal_flag_stage2')),
                'nullable',
                'in:0,1',
            ],
            'support_remarks_stage2' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];
        $payloadLog = $request->except(['_token']);

        // Ensure both statuses exist
        CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan (Positif)', 'Semakan oleh PPL', 219);
        CodeMaster::seed('ppv04b-TT', '244', 'PPL Semakan (Negatif)', 'Semakan oleh PPL (negatif)', 244);

        $status219 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '219')->firstOrFail();
        $status244 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '244')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $applicationType, $status219, $status244, $data, $userId) {
                $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = $app->wasRecentlyCreated
                    ? $userId
                    : (string) ($app->created_by ?? $userId);

                $isPositive = (int) $data['support_review_flag_stage2'] === 1;

                // Save flags (do not affect flow)
                $supportFlag = $isPositive && array_key_exists('support_flag_stage2', $data)
                    ? ($data['support_flag_stage2'] === null ? null : (bool) ((int) $data['support_flag_stage2']))
                    : null;

                $asalFlag = $isPositive && array_key_exists('asal_flag_stage2', $data)
                    ? ($data['asal_flag_stage2'] === null ? null : (bool) ((int) $data['asal_flag_stage2']))
                    : null;

                Ppv04bCheckDocumentTwo::updateOrCreate(
                    ['ppv04b_id' => (string) $app->getKey()],
                    [
                        'support_review_flag_stage2' => (bool) ((int) $data['support_review_flag_stage2']),
                        'support_flag_stage2' => $supportFlag,
                        'asal_flag_stage2' => $asalFlag,
                        'support_remarks_stage2' => $data['support_remarks_stage2'],
                        'support_reviewer_id_stage2' => $userId,
                        'support_reviewed_at_stage2' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // === FLOW: 1 => 219, 0 => 244 ===
                $statusToApply = $isPositive ? $status219 : $status244;

                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $statusToApply->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('SokonganUlasan4 submission failed', [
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
            ->route('PP-PPV-04-B.SokonganUlasan-4.index')
            ->with('success', 'Semakan PPL berjaya disimpan.');
    }

}





//backup
// public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'                  => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag_stage2' => ['required', 'in:0,1'],
//             'support_flag_stage2'        => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag_stage2', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'asal_flag_stage2' => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag_stage2', 0) === 1 && $request->has('asal_flag_stage2')),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'support_remarks_stage2' => ['required', 'string', 'max:2000'],
//         ]);

//         $user       = Auth::user();
//         $userId     = (string) $user->getAuthIdentifier();
//         $ppv04bId   = (string) $data['ppv04b_id'];
//         $payloadLog = $request->except(['_token']);

//         CodeMaster::seed('ppv04b-TT', '219', 'PPL Semakan', 'Semakan oleh PPL', 219);

//         $status219 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '219')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', 'PP-PPV-04-B')
//             ->firstOrFail();

//         try {
//             DB::transaction(function () use (
//                 $ppv04bId,
//                 $applicationType,
//                 $status219,
//                 $data,
//                 $userId
//             ) {
//                 $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//                 $creatorId = $app->wasRecentlyCreated
//                     ? $userId
//                     : (string) ($app->created_by ?? $userId);

//                 $requiresSupport = (int) $data['support_review_flag_stage2'] === 1;

//                 $supportFlag = $requiresSupport && array_key_exists('support_flag_stage2', $data)
//                     ? ($data['support_flag_stage2'] === null
//                         ? null
//                         : (bool) ((int) $data['support_flag_stage2']))
//                     : null;

//                 $asalFlag = $requiresSupport && array_key_exists('asal_flag_stage2', $data)
//                     ? ($data['asal_flag_stage2'] === null
//                         ? null
//                         : (bool) ((int) $data['asal_flag_stage2']))
//                     : null;

//                 Ppv04bCheckDocumentTwo::updateOrCreate(
//                     ['ppv04b_id' => (string) $app->getKey()],
//                     [
//                         'support_review_flag_stage2' => (bool) ((int) $data['support_review_flag_stage2']),
//                         'support_flag_stage2'        => $supportFlag,
//                         'asal_flag_stage2'           => $asalFlag,
//                         'support_remarks_stage2'     => $data['support_remarks_stage2'],
//                         'support_reviewer_id_stage2' => $userId,
//                         'support_reviewed_at_stage2' => now(),
//                         'created_by'                 => $creatorId,
//                         'updated_by'                 => $userId,
//                     ]
//                 );

//                 $app->application_type_cm_id   = $applicationType->id;
//                 $app->application_status_cm_id = $status219->id;
//                 $app->status                   = Ppv04b::STATUS_PENDING;
//                 $app->updated_by               = $userId;
//                 $app->save();
//             });
//         } catch (\Throwable $e) {
//             Log::error('SokonganUlasan4 submission failed', [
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
//         return back()->with('success', 'Semakan PPL berjaya disimpan.');
//     }
// }