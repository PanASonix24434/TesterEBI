<?php
namespace App\Http\Controllers\PP_PPV_08_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\PP_PPV_08_B\Ppv04b;
use App\Models\PP_PPV_08_B\ppv04b_supporting_doc;
use App\Models\PP_PPV_08_B\ppv04b_supporting_doc_attachment;
use App\Models\PP_PPV_08_B\ppv04b_check_document;

use Illuminate\Support\Facades\Log;


class SokonganUlasanController extends Controller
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

    //     return view('app.application.PP_PPV_08_B.B.Pegawai.SokonganUlasan.index', compact(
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

        // Resolve the two CodeMaster IDs we must match
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        $status202 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '202') // "Permohonan Diterima"
            ->firstOrFail();

        // Only read rows from Ppv04b that match both IDs
        $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'vessel', 'user'])
            ->where('application_type_cm_id', $applicationType->id)
            ->where('application_status_cm_id', $status202->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Module title lookup (keeps your existing UI header behavior)
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Reuse your arrays (empty for now)
        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_08_B.B.Pegawai.SokonganUlasan.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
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

        // Resolve selected application from query param `id` or `ppv04b_id`
        $selectedId = $request->query('id') ?: $request->query('ppv04b_id');
        $application = null;
        if ($selectedId) {
            $application = Ppv04b::with(['applicationType', 'applicationStatus', 'vessel', 'user'])
                ->findOrFail($selectedId);
        }

        // Some partials use `$row`, ensure it is available
        $row = $application;

        return view('app.application.PP_PPV_08_B.B.Pegawai.SokonganUlasan.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'row',
        ));
    }

    //store
    public function store(Request $request)
    {
        // 1) Validate input (KDP fields)
        $data = $request->validate([
            'ppv04b_id' => 'required|uuid|exists:ppv04bs,id',
            'support_review_flag' => 'required|in:0,1',                // lengkap(1)/tidak lengkap(0)
            'support_flag' => 'nullable|in:0,1|required_if:support_review_flag,1',
            'asal_flag' => 'nullable|in:0,1',
            'support_remarks' => 'required|string|max:2000',
        ]);

        $userId = (string) Auth::user()->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];

        // 2) Resolve CodeMaster statuses
        // Positif flow (lengkap) -> 203
        $status203 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '203')
            ->firstOrFail();

        // Negatif flow (tidak lengkap) -> 240 (ensure exists, then fetch)
        CodeMaster::seed('ppv08b-TT', '240', 'Pemohon Lengkapkan Semula (2)', 'Pemohon perlu lengkapkan semula maklumat (susulan)', 240);
        $status240 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '240')
            ->firstOrFail();

        // Ensure application type is PP-PPV-04-B
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        // Choose next status based on LENGKAP/TIDAK LENGKAP
        $nextStatus = ((int) $data['support_review_flag'] === 1) ? $status203 : $status240;

        // 3) Save transactionally
        try {
            DB::transaction(function () use ($data, $userId, $nextStatus, $applicationType, $ppv04bId) {
                // a) Lock application row
                $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

                $creatorId = $app->wasRecentlyCreated
                    ? $userId
                    : (string) ($app->created_by ?? $userId);

                $supportFlag = isset($data['support_flag'])
                    ? (bool) ((int) $data['support_flag'])
                    : null;

                $asalFlag = isset($data['asal_flag'])
                    ? (bool) ((int) $data['asal_flag'])
                    : null;

                // b) Upsert KDP review fields
                ppv04b_check_document::updateOrCreate(
                    ['ppv04b_id' => (string) $app->getKey()],
                    [
                        'support_review_flag' => (bool) ((int) $data['support_review_flag']), // lengkap / tidak lengkap
                        'support_flag' => $supportFlag,                                // sokong / tidak sokong
                        'asal_flag' => $asalFlag,
                        'support_remarks' => $data['support_remarks'],
                        'kdp_reviewer_id' => $userId,
                        'kdp_reviewed_at' => now(),
                        'created_by' => $creatorId,
                        'updated_by' => $userId,
                    ]
                );

                // c) Update application status -> 203 (lengkap) OR 240 (tidak lengkap)
                $app->application_type_cm_id = $applicationType->id;
                $app->application_status_cm_id = $nextStatus->id;
                $app->status = Ppv04b::STATUS_PENDING;
                $app->updated_by = $userId;
                $app->save();
            });
        } catch (\Throwable $e) {
            Log::error('PPV04B Sokongan Ulasan submission failed', [
                'user_id' => $userId,
                'ppv04b_id' => $ppv04bId,
                'request_data' => $request->except(['support_remarks']),
                'exception' => $e,
            ]);

            return back()->withInput()->with('error', 'Semakan dokumen (KDP) gagal disimpan. Sila cuba lagi.');
        }

        // 4) Done
        return redirect()
            ->route('PP-PPV-04-B.SokonganUlasan.index')
            ->with('success', 'Semakan dokumen berjaya disimpan.');
    }




    // public function store(Request $request)
// {
//     // 1) Validate input (KDP fields)
//     $data = $request->validate([
//         'ppv04b_id'          => 'required|uuid|exists:ppv04bs,id',
//         'support_review_flag'=> 'required|in:0,1',   // radio: lengkap/tidak lengkap
//         'support_flag'       => 'required|in:0,1',   // radio: sokong/tidak sokong
//         'support_remarks'    => 'required|string|max:2000',
//     ]);

    //     $userId   = (string) Auth::user()->getAuthIdentifier();
//     $ppv04bId = (string) $data['ppv04b_id'];

    //     // 2) Resolve CodeMaster status (ppv08b-TT:203)
//     $status203 = CodeMaster::where('type', 'ppv08b-TT')
//         ->where('code', '203')
//         ->firstOrFail();

    //     // Ensure application type is PP-PPV-04-B
//     $applicationType = CodeMaster::where('type', 'application_type')
//         ->where('code', 'PP-PPV-04-B')
//         ->firstOrFail();

    //     // 3) Save transactionally
//     Try {
//         DB::transaction(function () use ($data, $userId, $status203, $applicationType, $ppv04bId) {
//             // a) Lock application row
//             $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //             $creatorId = $app->wasRecentlyCreated
//                 ? $userId
//                 : (string) ($app->created_by ?? $userId);

    //             // b) Upsert KDP review fields
//             ppv04b_check_document::updateOrCreate(
//                 ['ppv04b_id' => (string) $app->getKey()],
//                 [
//                     'support_review_flag' => (bool) ((int) $data['support_review_flag']),
//                     'support_flag'        => (bool) ((int) $data['support_flag']),
//                     'support_remarks'     => $data['support_remarks'],
//                     'kdp_reviewer_id'     => $userId,
//                     'kdp_reviewed_at'     => now(),
//                     'created_by'          => $creatorId,
//                     'updated_by'          => $userId,
//                 ]
//             );

    //             // c) Update application status to 203
//             $app->application_type_cm_id   = $applicationType->id;
//             $app->application_status_cm_id = $status203->id;
//             $app->status                   = Ppv04b::STATUS_PENDING;
//             $app->updated_by               = $userId;
//             $app->save();
//         });
//     } catch (\Throwable $e) {
//         Log::error('PPV04B Sokongan Ulasan submission failed', [
//             'user_id'      => $userId,
//             'ppv04b_id'    => $ppv04bId,
//             'request_data' => $request->except(['support_remarks']),
//             'exception'    => $e,
//         ]);

    //         return back()->withInput()->with('error', 'Semakan dokumen (KDP) gagal disimpan. Sila cuba lagi.');
//     }
//     // 4) Done
//         return redirect()
//             ->route('PP-PPV-04-B.SokonganUlasan.index')
//             ->with('success', 'Semakan dokumen  berjaya disimpan.');
//     }
//     // 4) Reload data for index view
//     $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
//         ->where('application_type_cm_id', $applicationType->id)
//         ->where('application_status_cm_id', $status203->id)
//         ->orderBy('created_at','desc')
//         ->get();

    //     $positiveFeedback = $this->positiveFeedback ?? [];
//     $negativeFeedback = $this->negativeFeedback ?? [];
//     $roleName         = Auth::user()->roles()->pluck('name')->first();

    //     $segment1       = request()->segment(1);
//     $segment2       = request()->segment(2);
//     $currentUrlPath = '/' . $segment1 . '/' . $segment2;
//     $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     return view('app.application.PP_PPV_08_B.B.Pegawai.SemakanDokumen.index', compact(
//         'applications',
//         'positiveFeedback',
//         'negativeFeedback',
//         'applicationType',
//         'moduleName',
//         'roleName'
//     ))->with('success', 'Semakan dokumen (KDP) berjaya disimpan.');

    // }


}
