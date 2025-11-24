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
use Illuminate\Support\Facades\Log;
use App\Models\PP_PPV_04_B\Ppv04bHobReportTwo;
use Illuminate\Support\Arr;
use Throwable;

class LaporanHOB2Controller extends Controller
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

    //     return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB2.index', compact(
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

        // // Ensure statuses exist
        // CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
        // CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
        // CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
        // CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);

        // // Resolve IDs for all seeded statuses
        // $statusIds = CodeMaster::where('type', 'ppv04b-TT')
        //     ->whereIn('code', ['214','215','216','232'])
        //     ->pluck('id')
        //     ->filter()
        //     ->values();

        // // Query Ppv04b applications
        // $applications = collect();
        // if ($applicationTypeId && $statusIds->isNotEmpty()) {
        //     $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
        //         ->where('application_type_cm_id', $applicationTypeId)
        //         ->whereIn('application_status_cm_id', $statusIds)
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




        // Ensure statuses exist and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '214', 'PKEJ Laporan Vessel', 'PKEJ sediakan laporan vesel (GA)', 214);
        CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
        CodeMaster::seed('ppv04b-TT', '216', 'PKEJ Semakan', 'Semakan keseluruhan oleh PKEJ', 216);
        CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);

        $statusIds = CodeMaster::where('type', 'ppv04b-TT')
            ->whereIn('code', ['214', '215', '216', '232'])
            ->pluck('id')
            ->filter()
            ->values();

        // Query Ppv04b applications
        $applications = collect();
        if ($applicationTypeId && $statusIds->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $statusIds);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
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

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB2.index', compact(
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
            ? Ppv04bHobReportTwo::where('ppv04b_id', $ppv04bId)->first()
            : null;

        return view('app.application.PP_PPV_04_B.B.Pegawai.LaporanHOB2.create', compact(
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
                $report = Ppv04bHobReportTwo::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportTwo([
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
            ->route('PP-PPV-04-B.LaporanHOB-2.create', ['application' => $validated['ppv04b_id']])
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
                $report = Ppv04bHobReportTwo::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportTwo([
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
            ->route('PP-PPV-04-B.LaporanHOB-2.create', ['application' => $validated['ppv04b_id']])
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
                $report = Ppv04bHobReportTwo::lockForUpdate()
                    ->where('ppv04b_id', $validated['ppv04b_id'])
                    ->first();

                if (!$report) {
                    $report = new Ppv04bHobReportTwo([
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

                CodeMaster::seed('ppv04b-TT', '217', 'KCBIO HOB 2', 'HOB siri 2 oleh KCBIO', 217);

                $status217 = CodeMaster::where('type', 'ppv04b-TT')
                    ->where('code', '217')
                    ->firstOrFail();

                $applicationType = CodeMaster::where('type', 'application_type')
                    ->where('code', $this->applicationType)
                    ->firstOrFail();

                $application = Ppv04b::lockForUpdate()->findOrFail($validated['ppv04b_id']);
                $application->application_type_cm_id = $applicationType->id;
                $application->application_status_cm_id = $status217->id;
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
            ->route('PP-PPV-04-B.LaporanHOB-2.index')
            ->with('success', 'Perakuan pegawai berjaya dihantar.');
    }
}
