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

use Illuminate\Support\Facades\Log;
use App\Models\PP_PPV_04_B\Ppv04bHobReportOne;
use Illuminate\Support\Arr;
use Throwable;

class LaporanHOBController extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB.index', compact(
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

        // // Ensure status 236 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);
        // $status236Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '236')
        //     ->value('id');

        // // Pull PPV04B applications using CM id columns (type/status)
        // $applications = collect();
        // if ($applicationTypeId && $status236Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status236Id)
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







        // Ensure status 236 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '236', 'KCSPT Jana Surat HOB 1', 'KCSPT jana surat HOB 1', 236);
        $status236Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '236')
            ->pluck('id');

        // Pull PPV04B applications using CM id columns (type/status)
        $applications = collect();
        if ($applicationTypeId && $status236Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status236Ids);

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


        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB.index', compact(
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

        $ppv04bId = request()->query('ppv04b_id')
            ?? request()->query('ppv04b')
            ?? request()->query('application');
        $application = $ppv04bId ? Ppv04b::find($ppv04bId) : null;
        $hobReport = $ppv04bId
            ? Ppv04bHobReportOne::where('ppv04b_id', $ppv04bId)->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04bId',
            'application',
            'hobReport',

        ));
    }


    //store 1 
    public function storeStrukturBinaan(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'patuh_11' => ['required', 'string'],
            'catat_11' => ['nullable', 'string'],
            'patuh_12' => ['required', 'string'],
            'catat_12' => ['nullable', 'string'],
            'patuh_13' => ['required', 'string'],
            'catat_13' => ['nullable', 'string'],
            'patuh_14' => ['required', 'string'],
            'catat_14' => ['nullable', 'string'],
            'patuh_15' => ['required', 'string'],
            'catat_15' => ['nullable', 'string'],
            'patuh_16' => ['required', 'string'],
            'catat_16' => ['nullable', 'string'],
            'patuh_17' => ['required', 'string'],
            'catat_17' => ['nullable', 'string'],
            'patuh_18' => ['required', 'string'],
            'catat_18' => ['nullable', 'string'],
            'patuh_19' => ['required', 'string'],
            'catat_19' => ['nullable', 'string'],
            'patuh_110' => ['required', 'string'],
            'catat_110' => ['nullable', 'string'],
            'patuh_111' => ['required', 'string'],
            'catat_111' => ['nullable', 'string'],
            'patuh_112' => ['required', 'string'],
            'catat_112' => ['nullable', 'string'],
            'patuh_113' => ['required', 'string'],
            'catat_113' => ['nullable', 'string'],
        ]);

        $userId = (string) Auth::id();

        try {
            DB::transaction(function () use ($validated, $userId): void {
                $report = Ppv04bHobReportOne::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportOne([
                        'ppv04b_id' => $validated['ppv04b_id'],
                    ]);
                    $report->created_by = $userId;
                }

                $report->fill(Arr::except($validated, ['ppv04b_id']));
                $report->updated_by = $userId;
                $report->save();
            });
        } catch (Throwable $exception) {
            Log::error('PPV04B HOB struktur binaan store failed', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'user_id' => $userId,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('active_tab', 'struktur-binaan')
                ->with('error', 'Tidak dapat menyimpan maklumat struktur binaan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.LaporanHOB.create', ['application' => $validated['ppv04b_id']])
            ->with('success', 'Maklumat struktur binaan berjaya disimpan.')
            ->with('active_tab', 'struktur-binaan');
    }

    //store 2
    public function storePeralatan(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'patuh_21' => ['required', 'string'],
            'catat_21' => ['nullable', 'string'],
            'patuh_22' => ['required', 'string'],
            'catat_22' => ['nullable', 'string'],
            'patuh_23' => ['required', 'string'],
            'catat_23' => ['nullable', 'string'],
            'patuh_24' => ['required', 'string'],
            'catat_24' => ['nullable', 'string'],
            'patuh_25' => ['required', 'string'],
            'catat_25' => ['nullable', 'string'],
            'patuh_26' => ['required', 'string'],
            'catat_26' => ['nullable', 'string'],
            'patuh_27' => ['required', 'string'],
            'catat_27' => ['nullable', 'string'],
            'patuh_28' => ['required', 'string'],
            'catat_28' => ['required', 'string'],
        ]);

        $userId = (string) Auth::id();

        try {
            DB::transaction(function () use ($validated, $userId): void {
                $report = Ppv04bHobReportOne::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportOne([
                        'ppv04b_id' => $validated['ppv04b_id'],
                    ]);
                    $report->created_by = $userId;
                }

                $report->fill(Arr::except($validated, ['ppv04b_id']));
                $report->updated_by = $userId;
                $report->save();
            });
        } catch (Throwable $exception) {
            Log::error('PPV04B HOB peralatan store failed', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'user_id' => $userId,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('active_tab', 'peralatan')
                ->with('error', 'Tidak dapat menyimpan maklumat peralatan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.LaporanHOB.create', ['application' => $validated['ppv04b_id']])
            ->with('success', 'Maklumat peralatan berjaya disimpan.')
            ->with('active_tab', 'peralatan');
    }

    //store 3
    public function storePerakuan(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'declaration_1' => ['required', 'string'],
            'declaration_2' => ['required', 'accepted'],
        ]);

        $userId = (string) Auth::id();

        try {
            DB::transaction(function () use ($validated, $userId): void {
                $report = Ppv04bHobReportOne::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportOne([
                        'ppv04b_id' => $validated['ppv04b_id'],
                    ]);
                    $report->created_by = $userId;
                }

                $report->fill([
                    'declaration_1' => $validated['declaration_1'],
                    'declaration_2' => true,
                ]);
                $report->updated_by = $userId;
                $report->save();

                CodeMaster::seed('ppv04b-TT', '211', 'KCBIO HOB 1', 'HOB siri 1 oleh KCBIO', 211);

                $status211 = CodeMaster::where('type', 'ppv04b-TT')
                    ->where('code', '211')
                    ->firstOrFail();

                $applicationType = CodeMaster::where('type', 'application_type')
                    ->where('code', $this->applicationType)
                    ->firstOrFail();

                $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $status211->id;
                $application->status = Ppv04b::STATUS_PENDING;
                $application->updated_by = $userId;
                $application->save();
            });
        } catch (Throwable $exception) {
            Log::error('PPV04B HOB perakuan store failed', [
                'ppv04b_id' => $validated['ppv04b_id'],
                'user_id' => $userId,
                'message' => $exception->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('active_tab', 'perakuan')
                ->with('error', 'Tidak dapat menghantar perakuan. Sila cuba lagi.');
        }

        return redirect()
            ->route('PP-PPV-04-B.LaporanHOB.index')
            ->with('success', 'Laporan HOB berjaya disimpan.');
    }
}
