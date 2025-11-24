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
use App\Models\PP_PPV_04_B\Ppv04bCheckGaDocument;

class SemakanUlasan3Controller extends Controller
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

        // // Ensure status 232 exists
        // CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);
        // $status232Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '232')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns
        // $applications = collect();
        // if ($applicationTypeId && $status232Id) {
        //     $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->where('application_status_cm_id', $status232Id)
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




        // Ensure status 232 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);
        $status232Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '232')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns
        $applications = collect();
        if ($applicationTypeId && $status232Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status232Ids);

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

        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan3.index', compact(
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

        $ppv04bCheckGaDocument = $application
            ? Ppv04bCheckGaDocument::where('ppv04b_id', $application->id)->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.SemakanUlasan3.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'ppv04bCheckGaDocument',

        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'review_flag_2' => ['required', 'in:0,1'],
            'remarks_2' => ['required', 'string', 'max:2000'],
        ]);

        $userId = (string) Auth::id();
        $ppv04bId = (string) $data['ppv04b_id'];
        $flag = (int) $data['review_flag_2'];

        // Ensure both statuses exist (safe to call repeatedly)
        CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan (Positif)', 'Semakan keseluruhan oleh PKEJ', 216);
        CodeMaster::seed('ppv04b-TT', '242', 'PKEJ Semakan (Negatif)', 'Semakan keseluruhan tidak lengkap/negatif oleh PKEJ', 242);

        $status216 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '216')->firstOrFail();
        $status242 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '242')->firstOrFail();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->firstOrFail();

        DB::transaction(function () use ($data, $userId, $ppv04bId, $flag, $status216, $status242, $applicationType) {
            $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

            $existingCheck = Ppv04bCheckGaDocument::where('ppv04b_id', $ppv04bId)->first();

            $creatorId = $existingCheck?->created_by
                ?? (string) ($application->created_by ?? $userId);

            Ppv04bCheckGaDocument::updateOrCreate(
                ['ppv04b_id' => $ppv04bId],
                [
                    'review_flag_2' => $flag === 1,
                    'remarks_2' => $data['remarks_2'],
                    'created_by' => $creatorId,
                    'updated_by' => $userId,
                ]
            );

            // Flow: 1 => 216 (positif), 0 => 242 (negatif)
            $statusToApply = $flag === 1 ? $status216 : $status242;

            $application->application_type_cm_id = $applicationType->id;
            $application->application_status_cm_id = $statusToApply->id;
            $application->status = Ppv04b::STATUS_PENDING;
            $application->updated_by = $userId;
            $application->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.SemakanUlasan-3.index', ['application' => $ppv04bId])
            ->with('success', 'Semakan & ulasan GA berjaya disimpan.');
    }

}



// backup
//     public function store(Request $request)
//     {
//         $data = $request->validate([
//             'ppv04b_id'     => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'review_flag_2' => ['required', 'in:0,1'],
//             'remarks_2'     => ['required', 'string', 'max:2000'],
//         ]);

//         $userId   = (string) Auth::id();
//         $ppv04bId = (string) $data['ppv04b_id'];
//         $flag     = (int) $data['review_flag_2'];

//         CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);

//         $status = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '216')
//             ->firstOrFail();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->firstOrFail();

//         DB::transaction(function () use ($data, $userId, $ppv04bId, $flag, $status, $applicationType) {
//             $application = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

//             $existingCheck = Ppv04bCheckGaDocument::where('ppv04b_id', $ppv04bId)->first();

//             $creatorId = $existingCheck?->created_by
//                 ?? (string) ($application->created_by ?? $userId);

//             Ppv04bCheckGaDocument::updateOrCreate(
//                 ['ppv04b_id' => $ppv04bId],
//                 [
//                     'review_flag_2' => $flag === 1,
//                     'remarks_2'     => $data['remarks_2'],
//                     'created_by'    => $creatorId,
//                     'updated_by'    => $userId,
//                 ]
//             );

//             $application->application_type_cm_id   = $applicationType->id;
//             $application->application_status_cm_id = $status->id;
//             $application->status                   = Ppv04b::STATUS_PENDING;
//             $application->updated_by               = $userId;
//             $application->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.SemakanUlasan-3.index', ['application' => $ppv04bId])
//             ->with('success', 'Semakan & ulasan GA berjaya disimpan.');
//     }
// }


