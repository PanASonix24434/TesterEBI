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
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentOne;


class SokonganUlasan1Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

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

    //     // Ensure status 206 exists, then resolve its id
//     CodeMaster::seed('ppv04b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);
//     $status206Id = CodeMaster::where('type', 'ppv04b-TT')
//         ->where('code', '206')
//         ->value('id');

    //     // Pull PPV04B applications using CM id columns (type/status)
//     $applications = collect();
//     if ($applicationTypeId && $status206Id) {
//         $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
//             ->where('application_type_cm_id',  $applicationTypeId)
//             ->where('application_status_cm_id', $status206Id)
//             ->where('user_id', $user->id) // keep user scoping like original
//             ->orderBy('created_at', 'desc')
//             ->get();
//     }

    //     $segment1       = request()->segment(1);
//     $segment2       = request()->segment(2);
//     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     $positiveFeedback = $this->positiveFeedback;
//     $negativeFeedback = $this->negativeFeedback;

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

        // Ensure status 206 exists and capture *all* matching IDs (seed keeps creating duplicates)
        CodeMaster::seed('ppv04b-TT', '206', 'PKEJ Laporan Pemeriksaan', 'PKEJ sediakan laporan pemeriksaan', 206);
        $status206Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '206')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status206Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status206Ids);

            // Officers should see applications within their entity, not only their own submissions.
            // if (Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            // If you really need to restrict *applicants* to their own records, uncomment:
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

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan1.index', compact(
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

        return view('app.application.PP_PPV_04_B.B.Pegawai.SokonganUlasan1.create', compact(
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
//     public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'           => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'support_review_flag' => ['required', 'in:0,1'],
//             'support_flag'        => [
//                 Rule::requiredIf(fn () => (int) $request->input('support_review_flag', 0) === 1),
//                 'nullable',
//                 'in:0,1',
//             ],
//             'support_remarks'     => ['required', 'string', 'max:2000'],
//         ]);

    //         $userId   = (string) Auth::user()->getAuthIdentifier();
//         $ppv04bId = (string) $data['ppv04b_id'];

    //         $status207 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '207')
//             ->firstOrFail();

    //         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', 'PP-PPV-04-B')
//             ->firstOrFail();

    //         DB::transaction(function () use ($data, $userId, $status207, $applicationType, $ppv04bId) {
//             $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //             $creatorId = $app->wasRecentlyCreated
//                 ? $userId
//                 : (string) ($app->created_by ?? $userId);

    //             $supportFlag = (int) $data['support_review_flag'] === 1 && array_key_exists('support_flag', $data)
//                 ? ($data['support_flag'] === null
//                     ? null
//                     : (bool) ((int) $data['support_flag']))
//                 : null;

    //             Ppv04bCheckDocumentOne::updateOrCreate(
//                 ['ppv04b_id' => (string) $app->getKey()],
//                 [
//                     'support_review_flag' => (bool) ((int) $data['support_review_flag']),
//                     'support_flag'        => $supportFlag,
//                     'support_remarks'     => $data['support_remarks'],
//                     'support_reviewer_id' => $userId,
//                     'support_reviewed_at' => now(),
//                     'created_by'          => $creatorId,
//                     'updated_by'          => $userId,
//                 ]
//             );

    //             $app->application_type_cm_id   = $applicationType->id;
//             $app->application_status_cm_id = $status207->id;
//             $app->status                   = Ppv04b::STATUS_PENDING;
//             $app->updated_by               = $userId;
//             $app->save();
//         });

    //         return back()->with('success', 'Sokongan & ulasan berjaya disimpan.');
//     }
// }


    public function store(Request $request)
    {
        if (!$request->has('review_flag') && $request->has('support_review_flag')) {
            $request->merge(['review_flag' => $request->input('support_review_flag')]);
        }

        if (!$request->has('review_remarks') && $request->has('support_remarks')) {
            $request->merge(['review_remarks' => $request->input('support_remarks')]);
        }

        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'review_flag' => ['required', 'in:0,1'], // 1=Lengkap, 0=Tidak Lengkap
            'review_remarks' => ['required', 'string', 'max:2000'],
        ]);

        $userId = (string) Auth::user()->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];

        // Ensure both statuses exist (safe to call repeatedly)
        CodeMaster::seed('ppv04b-TT', '207', 'Semakan Lengkap (Peringkat 1)', 'Semakan lengkap oleh PPN/JPLS (S1)', 207);
        CodeMaster::seed('ppv04b-TT', '241', 'Semakan Tidak Lengkap (Peringkat 1)', 'Semakan tidak lengkap oleh PPN/JPLS (S1)', 241);

        $status207 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '207')->firstOrFail();
        $status241 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '241')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        DB::transaction(function () use ($data, $userId, $status207, $status241, $applicationType, $ppv04bId) {
            $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

            $creatorId = $app->wasRecentlyCreated
                ? $userId
                : (string) ($app->created_by ?? $userId);

            Ppv04bCheckDocumentOne::updateOrCreate(
                ['ppv04b_id' => (string) $app->getKey()],
                [
                    'review_flag' => (bool) ((int) $data['review_flag']),
                    'review_remarks' => $data['review_remarks'],
                    'review_reviewer_id' => $userId,
                    'review_reviewed_at' => now(),
                    'created_by' => $creatorId,
                    'updated_by' => $userId,
                ]
            );

            // === FLOW ===
            // Lengkap -> 207, Tidak Lengkap -> 241
            $reviewIsLengkap = (int) $data['review_flag'] === 1;
            $statusToApply = $reviewIsLengkap ? $status207 : $status241;

            $app->application_type_cm_id = $applicationType->id;
            $app->application_status_cm_id = $statusToApply->id;
            $app->status = Ppv04b::STATUS_PENDING;
            $app->updated_by = $userId;
            $app->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.SokonganUlasan-1.index')
            ->with('success', 'Sokongan & ulasan berjaya disimpan.');
    }

}
