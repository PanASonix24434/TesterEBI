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
    PP_PVP_Application
};

class KCTController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PPV-02';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['111', '117', '119', '47', '84'];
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

        return view('app.PP_PPV_02.TERPAKAI.KCT.index', compact(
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

            in_array($code, ['111'], true) => 'skrin_semakan_ulasan',
            in_array($code, ['117', '119'], true) => 'skrin_keputusan',
            in_array($code, ['47'], true) => 'skrin_sokongan_ulasan',
            in_array($code, ['84'], true) => 'skrin_semakan_atf',
            default => 'skrin_semakan_dokumen',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP_PPV_02.TERPAKAI.KCT.show', compact(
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
            'inspections'
        ));
    }

    public function store(Request $request)
    {
        $tab = $request->input('current_tab');

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;

        DB::beginTransaction();

        try {

            if ($tab === 'SEMAKAN ULASAN') {

                $data = $request->validate([
                    'review_flag' => ['required'],
                    'remarks' => ['required', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                $applicationStatusCode = $reviewComplete ? '49' : '112';

                $reviewStatusFinal = $request->reviewFlag === '1'
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;
            } elseif ($tab === 'SOKONGAN ULASAN') {
                $data = $request->validate([
                    'support_review_flag' => ['required', 'in:0,1'],
                    'support_flag' => ['required_if:support_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'support_review_flag.required' => 'Sila pilih status semakan.',
                    'support_flag.required_if' => 'Sila pilih sokongan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['support_review_flag'] === '1';
                $supportFlag = isset($data['support_flag']) ? $data['support_flag'] : null;

                $applicationStatusCode = $reviewComplete ? '136' : '135';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($supportFlag === '1'
                        ? ApplicationLog::ACT_SOKONG
                        : ApplicationLog::ACT_TIDAK_SOKONG);
            } elseif ($tab === 'KEPUTUSAN') {

                $data = $request->validate([
                    'decision_review_flag' => ['required', 'in:0,1'],
                    'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'decision_review_flag.required' => 'Sila pilih status semakan.',
                    'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['decision_review_flag'] === '1';
                $decisionFlag = isset($data['decision_flag']) ? $data['decision_flag'] : null;

                $applicationStatusCode = '121';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($decisionFlag === '1'
                        ? ApplicationLog::ACT_LULUS
                        : ApplicationLog::ACT_TIDAK_LULUS);
            } elseif ($tab === 'SEMAKAN ATF') {

                $data = $request->validate([
                    'atf_condition' => ['required'],
                    'kawasan_penangkapan_ikan' => ['nullable', 'string', 'max:255', 'required_if:atf_condition,tukar'],
                    'spesies_ikan' => ['nullable', 'string', 'max:255', 'required_if:atf_condition,tukar'],
                    'remarks' => ['required', 'string', 'max:5000'],
                ]);

                if ($request->input('atf_condition') === 'tukar') {
                    PP_PVP_Application::updateOrCreate(
                        ['application_id' => $application->id],
                        [
                            'health_declaration' => $request->input('perakuan'),
                            'atf_area' => $request->input('kawasan_penangkapan_ikan'),
                            'atf_species' => $request->input('spesies_ikan'),
                            'updated_by' => auth()->id(),
                        ]
                    );
                }

                $applicationStatusCode = '101';

                $reviewStatusFinal = ApplicationLog::ACT_LENGKAP;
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
            return to_route('PP-PPV-02.KCT.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }
}
