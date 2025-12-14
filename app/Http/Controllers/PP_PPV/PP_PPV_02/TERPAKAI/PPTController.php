<?php

namespace App\Http\Controllers\PP_PPV\PP_PPV_02\TERPAKAI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Mail\ApplicationResultNotification;

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth,
    Mail
};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog
};

use App\Models\LPI\{
    LpiInspection,
    LpiEquipment,
    LpiEquipmentItem,
    LpiEngine,
    LpiFishingGear,
    LpiFishingEquipment,
    LpiInlandFishingEquipment,
    LpiInlandFishingEquipmentItem,
    LpiVessel,
    LpiSafetyEquipment,
    LpiInspectionItem,
    LpiNavigationEquipment
};

use App\Models\{
    User,
    Application,
    ApplicationDocument,
    Codemaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin,
    PP_PVP_Application,
    Slp
};

class PPTController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PPV-02';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['1', '45', '115', '122'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::query()
            ->where('type', 'application_status_flow')
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationTypeCodes = ['PP-PPV-02-C', 'PP-PPV-02-D'];

        $applicationTypes = CodeMaster::query()
            ->where('type', 'application_type')
            ->whereIn('code', $applicationTypeCodes)
            ->get();

        abort_if($applicationTypes->isEmpty(), 404, 'Application type not found');

        $applicationTypeIds = $applicationTypes->pluck('id')->all();

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationTypeIds)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type', 'procurement', 'user'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];
        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType); // single type

        return view('app.PP_PPV_02.TERPAKAI.PPT.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationTypes',
            'moduleName',
            'roleName',
            'user',
            'generalApplicationType'
        ));
    }

    public function show(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::with('procurement')->findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('user_id', $user->id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);

        $statusCode = Codemaster::query()
            ->whereKey($application->application_status_id)
            ->where('type', 'application_status_flow')
            ->value('code');

        $code = trim(($statusCode ?? ''));

        $screenKey = match (true) {

            in_array($code, ['1'], true) => 'skrin_semakan_dokumen_sahaja',
            in_array($code, ['45', '115'], true) => 'skrin_semakan_ulasan',
            in_array($code, ['122'], true) => 'skrin_semakan_ulasan_aktiviti',
            default => 'skrin_semakan_dokumen',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        $slp = Slp::where('application_id', $application->id)->latest()->first();

        return view('app.PP_PPV_02.TERPAKAI.PPT.show', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'vessel',
            'vessels',
            'documents',
            'timeline',
            'screenKey',
            'inspections',
            'slp'
        ));
    }

    public function store(Request $request)
    {
        $tab = $request->input('current_tab');

        $applicationId = $request->query('application_id');

        $application = Application::with('procurement.procurementTypeCodemaster')->findOrFail($applicationId);

        DB::beginTransaction();

        try {

            if ($tab === 'SEMAKAN DOKUMEN SAHAJA') {

                $data = $request->validate([

                    'review_flag' => ['required', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                $applicationStatusCode = $reviewComplete ? '56' : '0';

                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

            } elseif ($tab === 'SEMAKAN ULASAN') {

                $data = $request->validate([
                    'review_flag' => ['required'],
                    'remarks' => ['required', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                $applicationStatusCode =
                    ($application->applicationStatus->code === '115')
                    ? ($reviewComplete
                        ? (($application->procurement->procurementTypeCodemaster->code === 'TDN')
                            ? '117' : '119')
                        : '114')
                    : ($reviewComplete ? '111' : '46');

                $reviewStatusFinal = $request->reviewFlag === '1'
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

            } elseif ($tab === 'SEMAKAN_AKTIVITI') {

                $data = $request->validate([

                    'officer_slp_required' => ['required'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'officer_slp_required.required' => 'Sila pilih status keperluan SLP.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['officer_slp_required']) === '1';

                $applicationStatusCode = '123';

                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_PERLU
                    : ApplicationLog::ACT_TIDAK_PERLU;

            } else {
                throw new \RuntimeException('Tab tidak sah.');
            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
            return to_route('PP-PPV-02.PPT.INDEX')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

}
