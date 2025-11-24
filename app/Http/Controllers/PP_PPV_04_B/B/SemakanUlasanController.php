<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bCheck212;
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentTwo;
use App\Models\PP_PPV_04_B\Ppv04bCheckGaDocument;


class SemakanUlasanController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFlowCodes = ['243', '244', '245', '246'];

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    //     public function index()
// {
//     $user     = Auth::user();
//     $roleName = $user->roles()->pluck('name')->first();

    //     // Resolve application type (PP-PPV-04-B)
//     $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
//     $applicationTypeId = optional($applicationType)->id
//         ?? CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->value('id');

    //     // Ensure status 211 exists, then resolve its id
//     CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
//     $status211Id = CodeMaster::where('type', 'ppv04b-TT')
//         ->where('code', '211')
//         ->value('id');

    //     // Pull PPV04B applications using CM id columns (type/status)
//     $applications = collect();
//     if ($applicationTypeId && $status211Id) {
//         $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
//             ->where('application_type_cm_id',  $applicationTypeId)
//             ->where('application_status_cm_id', $status211Id)
//             // mirror original entity scoping
//             ->whereHas('user', function ($q) use ($user) {
//                 $q->where('entity_id', $user->entity_id);
//             })
//             ->orderBy('created_at', 'desc')
//             ->get();
//     }

    //     $segment1       = request()->segment(1);
//     $segment2       = request()->segment(2);
//     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     $positiveFeedback = $this->positiveFeedback;
//     $negativeFeedback = $this->negativeFeedback;

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan.index', compact(
//         'applications',
//         'positiveFeedback',
//         'negativeFeedback',
//         'applicationType',
//         'moduleName',
//         'roleName'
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

        // // Ensure statuses exist, then resolve their IDs
        // CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
        // CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);

        // $statusIds = CodeMaster::where('type', 'ppv04b-TT')
        //     ->whereIn('code', ['211','217'])
        //     ->pluck('id')
        //     ->filter()
        //     ->values();

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $statusIds->isNotEmpty()) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->whereIn('application_status_cm_id', $statusIds)
        //         // mirror original entity scoping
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



        //     // Ensure statuses 211 & 217 exist and capture *all* matching IDs (seed may create duplicates)
// CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
// CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);

        // $statusIds = CodeMaster::where('type', 'ppv04b-TT')
//     ->whereIn('code', ['211', '217'])
//     ->pluck('id')
//     ->filter()
//     ->values();


        // Ensure statuses exist and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);
        CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
        CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
        CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
        CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);
        CodeMaster::seed('ppv04b-TT', '243', 'PPN/JPLS Semakan (2) - Negatif', 'Semakan susulan oleh PPN/JPLS (negatif)', 243);
        CodeMaster::seed('ppv04b-TT', '244', 'PPL Semakan (Negatif)', 'Semakan oleh PPL (negatif)', 244);
        CodeMaster::seed('ppv04b-TT', '245', 'KCPL Sokongan (Negatif)', 'Sokongan oleh KCPL (negatif)', 245);
        CodeMaster::seed('ppv04b-TT', '246', 'PKSPT Keputusan (Negatif)', 'Keputusan oleh PKSPT (negatif)', 246);
        CodeMaster::seed('ppv04b-TT', '251', 'PKEJ Pengesahan GA (Tidak Perlu GA Baru)', 'Pengesahan GA: tidak perlu GA baru', 251);

        $statusIds = CodeMaster::where('type', 'ppv04b-TT')
            ->whereIn('code', ['211', '214', '215', '216', '217', '243', '244', '245', '246', '251'])
            ->pluck('id')
            ->filter()
            ->values();

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $statusIds->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $statusIds);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            // If you must restrict *applicants* to their own records, keep this role-gated scope:
            // if (in_array($roleName, ['Pemohon', 'Applicant'], true)) {
            //     $query->where('user_id', $user->id);
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;


        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan.index', compact(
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

        $ppv04bCheck212 = $application
            ? Ppv04bCheck212::where('ppv04b_id', $application->id)->first()
            : null;

        $gaReview = $application
            ? Ppv04bCheckGaDocument::where('ppv04b_id', $application->id)->first()
            : null;

        $documentReview = $application
            ? Ppv04bCheckDocumentTwo::where('ppv04b_id', $application->id)->first()
            : null;

        $negativeRemarkBlocks = $this->buildNegativeRemarkBlocks($gaReview, $documentReview);
        $activeNegativeCode = $this->resolveActiveNegativeCode($request, $application);

        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'ppv04bCheck212',
            'negativeRemarkBlocks',
            'activeNegativeCode'

        ));
    }


    //store
    //if lengkap 218 if not lengkap 212
    // public function store(Request $request)
    // {
    //     $data = $request->validate([
    //         'ppv04b_id'  => ['required', 'uuid', 'exists:ppv04bs,id'],
    //         'review_flag' => ['required', 'in:0,1'],
    //         'remarks'    => ['required', 'string', 'max:2000'],
    //     ]);

    //     $userId   = (string) Auth::user()->getAuthIdentifier();
    //     $ppv04bId = (string) $data['ppv04b_id'];
    //     $flag     = (int) $data['review_flag'];

    //     if ($flag === 1) {
    //         CodeMaster::seed('ppv04b-TT', '218', 'PPN/JPLS Semakan (2)', 'Semakan susulan oleh PPN/JPLS', 218);
    //     } else {
    //         CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
    //     }

    //     $status = CodeMaster::where('type', 'ppv04b-TT')
    //         ->where('code', $flag === 1 ? '218' : '212')
    //         ->firstOrFail();

    //     $applicationType = CodeMaster::where('type', 'application_type')
    //         ->where('code', 'PP-PPV-04-B')
    //         ->firstOrFail();

    //     DB::transaction(function () use ($data, $userId, $ppv04bId, $flag, $status, $applicationType) {
    //         $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //         $creatorId = $application->wasRecentlyCreated
    //             ? $userId
    //             : (string) ($application->created_by ?? $userId);

    //         Ppv04bCheck212::updateOrCreate(
    //             ['ppv04b_id' => (string) $application->getKey()],
    //             [
    //                 'review_flag_1' => $flag === 1,
    //                 'review_flag_2' => $flag === 0,
    //                 'remarks'       => $data['remarks'],
    //                 'created_by'    => $creatorId,
    //                 'updated_by'    => $userId,
    //             ]
    //         );

    //         $application->application_type_cm_id   = $applicationType->id;
    //         $application->application_status_cm_id = $status->id;
    //         $application->status                   = Ppv04b::STATUS_PENDING;
    //         $application->updated_by               = $userId;
    //         $application->save();
    //     });

    //     return redirect()
    //         ->route('PP-PPV-04-B.SemakanUlasan.index', ['application' => $ppv04bId])
    //         ->with('success', 'Semakan & ulasan berjaya disimpan.');
    // }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'review_flag' => ['required', 'in:0,1'],
            'remarks' => ['required', 'string', 'max:2000'],
        ]);

        $userId = (string) Auth::user()->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];
        $flag = (int) $data['review_flag'];

        if ($flag === 1) {
            // Changed from 218 → 234
            CodeMaster::seed('ppv04b-TT', '234', 'KCSPT Lengkap Semakan 2', 'KCSPT melengkapkan semakan susulan 2', 234);
        } else {
            CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
        }

        $status = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', $flag === 1 ? '234' : '212') // Updated here too
            ->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        DB::transaction(function () use ($data, $userId, $ppv04bId, $flag, $status, $applicationType) {
            $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

            $creatorId = $application->wasRecentlyCreated
                ? $userId
                : (string) ($application->created_by ?? $userId);

            Ppv04bCheck212::updateOrCreate(
                ['ppv04b_id' => (string) $application->getKey()],
                [
                    'review_flag_1' => $flag === 1,
                    'review_flag_2' => $flag === 0,
                    'remarks' => $data['remarks'],
                    'created_by' => $creatorId,
                    'updated_by' => $userId,
                ]
            );

            $application->application_type_cm_id = $applicationType->id;
            $application->application_status_cm_id = $status->id;
            $application->status = Ppv04b::STATUS_PENDING;
            $application->updated_by = $userId;
            $application->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.SemakanUlasan.index', ['application' => $ppv04bId])
            ->with('success', 'Semakan & ulasan berjaya disimpan.');
    }

    /**
     * Build remark metadata for each stage when it was submitted through the negative flow.
     */
    protected function buildNegativeRemarkBlocks(?Ppv04bCheckGaDocument $gaReview, ?Ppv04bCheckDocumentTwo $documentReview): array
    {
        $blocks = [];

        $stage1Remarks = trim((string) optional($documentReview)->support_remarks_stage1);
        $blocks['stage1'] = [
            'title' => 'Sokongan & Ulasan ',   //(Stage 1)
            'code' => '243',
            'remarks' => $stage1Remarks,
            'shouldRender' => $stage1Remarks !== ''
                && $documentReview
                && $documentReview->support_review_flag_stage1 === false,
        ];

        $stage2Remarks = trim((string) optional($documentReview)->support_remarks_stage2);
        $blocks['stage2'] = [
            'title' => 'Sokongan & Ulasan ',     //(Stage 2)
            'code' => '244',
            'remarks' => $stage2Remarks,
            'shouldRender' => $stage2Remarks !== ''
                && $documentReview
                && $documentReview->support_review_flag_stage2 === false,
        ];

        $stage3Remarks = trim((string) optional($documentReview)->support_remarks_stage3);
        $blocks['stage3'] = [
            'title' => 'Sokongan & Ulasan ',    //(Stage 3)
            'code' => '245',
            'remarks' => $stage3Remarks,
            'shouldRender' => $stage3Remarks !== ''
                && $documentReview
                && $documentReview->support_review_flag_stage3 === false,
        ];

        $stage4Remarks = trim((string) optional($documentReview)->decision_remarks_stage4);
        $blocks['stage4'] = [
            'title' => 'Keputusan ',    //PKSPT
            'code' => '246',
            'remarks' => $stage4Remarks,
            'shouldRender' => $stage4Remarks !== ''
                && $documentReview
                && $documentReview->decision_review_flag_stage4 === false,
        ];

        return $blocks;
    }

    protected function resolveActiveNegativeCode(Request $request, ?Ppv04b $application): ?string
    {
        $requestedCode = (string) $request->query('code', '');
        if ($requestedCode !== '' && in_array($requestedCode, $this->negativeFlowCodes, true)) {
            return $requestedCode;
        }

        $statusCode = optional(optional($application)->applicationStatus)->code;
        if ($statusCode && in_array((string) $statusCode, $this->negativeFlowCodes, true)) {
            return (string) $statusCode;
        }

        return null;
    }
}
