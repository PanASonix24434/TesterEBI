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
use PHPUnit\Framework\Attributes\BackupGlobals;

class PengesahanGAController extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanGA.index', compact(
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

        // // Ensure status 214 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
        // $status214Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '214')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $status214Id) {
        //     $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status214Id)
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at','desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 214 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
        $status214Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '214')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status214Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status214Ids);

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

        return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanGA.index', compact(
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

        $applicationId = $request->input('application');
        $application = $applicationId ? Ppv04b::find($applicationId) : null;
        $checkGa = $application ? Ppv04bCheckGaDocument::where('ppv04b_id', $application->id)->first() : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.PengesahanGA.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'checkGa'

        ));
    }


    //store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'review_flag_1' => ['required', 'in:0,1'],
            'verification_flag_1' => ['nullable', 'in:0,1', 'required_if:review_flag_1,1'],
            'remarks_1' => ['required', 'string', 'max:2000'],
        ], [
            'verification_flag_1.required_if' => 'Sila pilih status pengesahan apabila semakan lengkap.',
        ]);

        // Ensure verification is cleared if semakan tidak lengkap
        if ((int) $validated['review_flag_1'] === 0) {
            $validated['verification_flag_1'] = null;
        }

        $userId = (string) Auth::id();

        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationType)
            ->first();

        // Seed the two statuses that this screen can set
        CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA (Perlukan GA Baru)', 'Pengesahan GA: perlukan GA baru', 215);
        CodeMaster::seed('ppv04b-TT', '251', 'PKEJ Pengesahan GA (Tidak Perlu GA Baru)', 'Pengesahan GA: tidak perlu GA baru', 251);

        $status215 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '215')->first();
        $status251 = CodeMaster::where('type', 'ppv04b-TT')->where('code', '251')->first();

        try {
            DB::transaction(function () use ($validated, $userId, $applicationType, $status215, $status251) {
                $record = Ppv04bCheckGaDocument::where('ppv04b_id', $validated['ppv04b_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$record) {
                    $record = new Ppv04bCheckGaDocument();
                    $record->ppv04b_id = $validated['ppv04b_id'];
                    $record->created_by = $userId;
                }

                $record->fill([
                    'review_flag_1' => (int) $validated['review_flag_1'],
                    'verification_flag_1' => isset($validated['verification_flag_1']) ? (int) $validated['verification_flag_1'] : null,
                    'remarks_1' => $validated['remarks_1'],
                    'updated_by' => $userId,
                ]);
                $record->save();

                $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);

                if ($applicationType) {
                    $application->application_type_cm_id = $applicationType->id;
                }

                // === FLOW CONTROLLED ONLY BY VERIFICATION ===
                // When Semakan = Lengkap, set:
                //   verification_flag_1 = 1 (Perlukan GA Baru)   -> 215
                //   verification_flag_1 = 0 (Tidak perlu GA Baru)-> 251
                // When Semakan = Tidak Lengkap, do not touch status here.
                if ((int) $validated['review_flag_1'] === 1 && isset($validated['verification_flag_1'])) {
                    $needsNewGa = (int) $validated['verification_flag_1'] === 1;
                    $statusToApply = $needsNewGa ? $status215 : $status251;

                    if ($statusToApply) {
                        $application->application_status_cm_id = $statusToApply->id;
                    }
                }

                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            });
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Maklumat pengesahan gagal disimpan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.PengesahanGA.index')
            ->with('success', 'Maklumat pengesahan GA berjaya disimpan.');
    }

}





// Backup
//public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'          => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'review_flag_1'      => ['required', 'in:0,1'],
//             'verification_flag_1' => ['nullable', 'in:0,1', 'required_if:review_flag_1,1'],
//             'remarks_1'          => ['required', 'string', 'max:2000'],
//         ], [
//             'verification_flag_1.required_if' => 'Sila pilih status pengesahan apabila semakan lengkap.',
//         ]);

//         if ((int) $validated['review_flag_1'] === 0) {
//             $validated['verification_flag_1'] = null;
//         }

//         $userId = (string) Auth::id();

//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->first();

//         CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);

//         $status215 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '215')
//             ->first();

//         try {
//             DB::transaction(function () use ($validated, $userId, $applicationType, $status215) {
//                 $record = Ppv04bCheckGaDocument::where('ppv04b_id', $validated['ppv04b_id'])
//                     ->lockForUpdate()
//                     ->first();

//                 if (! $record) {
//                     $record             = new Ppv04bCheckGaDocument();
//                     $record->ppv04b_id  = $validated['ppv04b_id'];
//                     $record->created_by = $userId;
//                 }

//                 $record->fill([
//                     'review_flag_1'       => (int) $validated['review_flag_1'],
//                     'verification_flag_1' => isset($validated['verification_flag_1']) ? (int) $validated['verification_flag_1'] : null,
//                     'remarks_1'           => $validated['remarks_1'],
//                     'updated_by'          => $userId,
//                 ]);

//                 $record->save();

//                 $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);

//                 if ($applicationType) {
//                     $application->application_type_cm_id = $applicationType->id;
//                 }

//                 if ($status215) {
//                     $application->application_status_cm_id = $status215->id;
//                 }

//                 $application->status     = Ppv04b::STATUS_PENDING;
//                 $application->updated_by = $userId;
//                 $application->save();
//             });
//         } catch (\Throwable $e) {
//             report($e);

//             return back()
//                 ->withInput()
//                 ->with('error', 'Maklumat pengesahan gagal disimpan. Sila cuba lagi.');
//         }

//         return redirect()
//             ->route('PP-PPV-04-B.PengesahanGA.index')
//             ->with('success', 'Maklumat pengesahan GA berjaya disimpan.');
//     }
// }
