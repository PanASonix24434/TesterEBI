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

class SokonganUlasan3Controller extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan3.index', compact(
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

        // // Ensure status 234 exists
        // CodeMaster::seed('ppv04b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
        // $status234Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '234')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns
        // $applications = collect();
        // if ($applicationTypeId && $status234Id) {
        //     $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status234Id)
        //         ->whereHas('user', function ($query) use ($user) {
        //             $query->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();





        // Ensure status 234 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
        $status234Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '234')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns
        $applications = collect();
        if ($applicationTypeId && $status234Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status234Ids);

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

        // return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan3.index', compact(
        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan3.index', compact(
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

        $sessionKey = 'ppv04b.sokongan_ulasan3.application_id';
        $applicationId = (string) (
            $request->query('application')
            ?? $request->query('ppv04b_id')
            ?? session($sessionKey, '')
        );
        $applicationId = trim($applicationId);

        if ($applicationId === '') {
            return redirect()
                ->route('PP-PPV-04-B.SokonganUlasan-3.index')
                ->with('error', 'Sila pilih permohonan sebelum meneruskan sokongan & ulasan.');
        }

        $application = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
            ->find($applicationId);

        if (!$application) {
            session()->forget($sessionKey);
            abort(404);
        }

        session([$sessionKey => $applicationId]);

        $stage1DocumentReview = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->id)->first()
            : null;

        $showAsalStage1 = true;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan3.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'applicationId',
            'application',
            'stage1DocumentReview',
            'showAsalStage1',

        ));
    }


    public function store(Request $request)
    {
        $sessionKey = 'ppv04b.sokongan_ulasan3.application_id';
        $ppv04bIdFromRequest = trim((string) $request->input('ppv04b_id', ''));
        if ($ppv04bIdFromRequest === '' && session()->has($sessionKey)) {
            $request->merge(['ppv04b_id' => session($sessionKey)]);
        }

        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'support_review_flag_stage1' => ['required', 'in:0,1'],
            'support_flag_stage1' => [
                Rule::requiredIf(fn() => (int) $request->input('support_review_flag_stage1', 0) === 1),
                'nullable',
                'in:0,1',
            ],
            'support_remarks_stage1' => ['required', 'string', 'max:2000'],
        ]);

        $user = Auth::user();
        $userId = (string) $user->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];
        $payloadLog = $request->except(['_token']);

        // Ensure both statuses exist
        CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2) - Positif', 'Semakan susulan oleh PPN/JPLS (positif)', 218);
        CodeMaster::seed('ppv04b-TT', '243', 'PPN/JPLS Semakan (2) - Negatif', 'Semakan susulan oleh PPN/JPLS (negatif)', 243);

        $status218 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '218')->firstOrFail();
        $status243 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '243')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04bId, $data, $userId, $status218, $status243, $applicationType) {
                $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $existingReview = Ppv04bCheckDocumentTwo::where('ppv04b_id', $ppv04bId)->first();

                $creatorId = $existingReview?->created_by
                    ?? (string) ($application->created_by ?? $userId);

                $requiresSupport = (int) $data['support_review_flag_stage1'] === 1;

                // Save these fields, but they DO NOT control the flow
                $supportFlag = $requiresSupport && array_key_exists('support_flag_stage1', $data)
                    ? ($data['support_flag_stage1'] === null ? null : (bool) ((int) $data['support_flag_stage1']))
                    : null;

                Ppv04bCheckDocumentTwo::updateOrCreate(
                    ['ppv04b_id' => $ppv04bId],
                    [
                        'support_review_flag_stage1' => (bool) ((int) $data['support_review_flag_stage1']),
                        'support_flag_stage1' => $supportFlag,
                        'asal_flag_stage1' => null,
                        'support_remarks_stage1' => $data['support_remarks_stage1'],
                        'support_reviewer_id_stage1' => $userId,
                        'support_reviewed_at_stage1' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // === FLOW ===
                // 1 => 218 (positif), 0 => 243 (negatif)
                $statusToApply = $requiresSupport ? $status218 : $status243;

                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $statusToApply->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            });
        } catch (\Throwable $e) {
            Log::error('SokonganUlasan3 submission failed', [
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
            ->route('PP-PPV-04-B.SokonganUlasan-3.index')
            ->with('success', 'Semakan berjaya disimpan.');
    }
}




//backup
// public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'                 => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag_stage1' => ['required', 'in:0,1'],
//             'support_flag_stage1'        => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag_stage1', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'asal_flag_stage1'           => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag_stage1', 0) === 1 && $request->has('asal_flag_stage1')),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'support_remarks_stage1'     => ['required', 'string', 'max:2000'],
//         ]);

//         $user       = Auth::user();
//         $userId     = (string) $user->getAuthIdentifier();
//         $ppv04bId   = (string) $data['ppv04b_id'];
//         $payloadLog = $request->except(['_token']);

//         CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);

//         $status218 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '218')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->firstOrFail();

//         try {
//             DB::transaction(function () use (
//                 $ppv04bId,
//                 $data,
//                 $userId,
//                 $status218,
//                 $applicationType
//             ) {
//                 $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//                 $existingReview = Ppv04bCheckDocumentTwo::where('ppv04b_id', $ppv04bId)->first();

//                 $creatorId = $existingReview?->created_by
//                     ?? (string) ($application->created_by ?? $userId);

//                 $requiresSupport = (int) $data['support_review_flag_stage1'] === 1;

//                 $supportFlag = $requiresSupport && array_key_exists('support_flag_stage1', $data)
//                     ? ($data['support_flag_stage1'] === null
//                         ? null
//                         : (bool) ((int) $data['support_flag_stage1']))
//                     : null;

//                 $asalFlag = $requiresSupport && array_key_exists('asal_flag_stage1', $data)
//                     ? ($data['asal_flag_stage1'] === null
//                         ? null
//                         : (bool) ((int) $data['asal_flag_stage1']))
//                     : null;

//                 Ppv04bCheckDocumentTwo::updateOrCreate(
//                     ['ppv04b_id' => $ppv04bId],
//                     [
//                         'support_review_flag_stage1' => (bool) ((int) $data['support_review_flag_stage1']),
//                         'support_flag_stage1'        => $supportFlag,
//                         'asal_flag_stage1'           => $asalFlag,
//                         'support_remarks_stage1'     => $data['support_remarks_stage1'],
//                         'support_reviewer_id_stage1' => $userId,
//                         'support_reviewed_at_stage1' => now(),
//                         'created_by'                 => $creatorId,
//                         'updated_by'                 => $userId,
//                     ]
//                 );

//                 $application->application_type_cm_id   = $applicationType->id;
//                 $application->application_status_cm_id = $status218->id;
//                 $application->status                   = Ppv04b::STATUS_PENDING;
//                 $application->updated_by               = $userId;
//                 $application->save();
//             });
//         } catch (\Throwable $e) {
//             Log::error('SokonganUlasan3 submission failed', [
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
//         return back()->with('success', 'Sokongan & ulasan PPN/JPLS berjaya disimpan.');
//     }
// }
