<?php

namespace App\Http\Controllers\PP_PPV\PP_PPV_02\TERPAKAI;

use App\Http\Controllers\Controller;
use App\Mail\ApplicationResultNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Mail\{
    InspectionNotification,
    RegistrationApprovalResult
};

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth,
    Mail
};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    GeneratesVesselNumber,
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
    Procurement,
    PP_PPV_Application
};

class KPPController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, GeneratesVesselNumber;

    protected string $applicationType = 'PP-PPV-02';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['51', '138', '85'];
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

        return view('app.PP_PPV_02.TERPAKAI.KPP.index', compact(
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

            in_array($code, ['51', '138'], true) => 'skrin_keputusan',
            in_array($code, ['85'], true) => 'skrin_keputusan_atf_pendaftaran',

            default => 'skrin_semakan_dokumen',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        $ppvDetail = PP_PPV_Application::where('applications_id', $application->id)->latest()->first();

        return view('app.PP_PPV_02.TERPAKAI.KPP.show', compact(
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
            'ppvDetail'
        ));
    }

    public function store(Request $request)
    {

        $tab = $request->input('current_tab');

        $applicationId = $request->query('application_id');

        $application = Application::with('procurement.codeMaster')->findOrFail($applicationId);

        $user = $application->user;

        DB::beginTransaction();

        try {

            if ($tab === 'KEPUTUSAN') {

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

                $applicationStatusCode = $reviewComplete ? ($decisionFlag
                    ? ($application->applicationStatus->code === '138'
                        ? '140' : '53') : '9')
                    : ($application->applicationStatus->code === '138' ? '139' : '50');

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($decisionFlag === '1'
                        ? ApplicationLog::ACT_LULUS
                        : ApplicationLog::ACT_TIDAK_LULUS);

                if ($applicationStatusCode === '140') {

                    $stateCode = $application->procurement->codeMaster->state_code;

                    $stateName = CodeMaster::where('type', 'state')
                        ->where('code', $stateCode)
                        ->value('name');

                    $vesselNumber = $this->generateVesselNumber($stateName);

                    $vessel = Vessel::firstOrCreate(
                        [
                            'user_id' => $application->user_id,
                            'state_id' => $application->procurement->codeMaster->id,
                            'fishery_type' => 'marine',
                            'registration_no' => $vesselNumber,
                            'in_country' => true,
                            'zone' => $application->procurement->zone,
                            'main_landing_base_id' => 'N/A',
                            'is_active' => true,
                            'created_by' => auth()->id(),
                        ]
                    );

                    $application->update([
                        'vessel_id' => $vessel->id,
                    ]);

                    // NOTE: decision_flag coming from request is usually string ('0'/'1')
                    if ($reviewComplete && $decisionFlag === '1') {
                        $resultMessage = 'DILULUSKAN.';

                        $pin = ApplicationPin::setRandomPinForApplication(
                            $application,
                            6,
                            now()->addDays(7)
                        );
                    } else {
                        $resultMessage = $reviewComplete
                            ? 'TIDAK LULUS.'
                            : 'Semakan tidak lengkap. Sila lengkapkan maklumat yang diperlukan.';

                        $pin = null; // no PIN
                    }

                    $entityName = $user->entityUser->entity_name ?? 'Pejabat';
                    $officerDetails = auth()->user();
                    $userDetails = $user; // if you meant to use $user here

                    $resultDetails = [
                        'no_rujukan' => $application->reference_no,
                        'applicant_icno' => $user->username,
                        'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                        'generate_date' => now()->format('d-m-Y'),
                        'ulasan' => $resultMessage,
                        'pin_number' => $pin,
                        'applicant_name' => $application->user->name ?? 'Pemohon',
                        'phone_number' => $officerDetails->contact_number ?? '-',
                        'address' => $userDetails->address ?? '-',
                        'office_address' => $entityName,
                    ];

                    try {
                        Mail::to($user->email)->send(new RegistrationApprovalResult());
                    } catch (\Throwable $e) {
                        return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
                    }
                } else {

                    try {
                        Mail::to($user->email)->send(new InspectionNotification());
                    } catch (\Throwable $e) {
                        return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
                    }
                }
            } elseif ($tab === 'KEPUTUSAN_ATF_PENDAFTARAN') {

                dd('test');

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

                $applicationStatusCode = $reviewComplete ? '87' : '86';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($decisionFlag === '1'
                        ? ApplicationLog::ACT_LULUS
                        : ApplicationLog::ACT_TIDAK_LULUS);

            } else {
                throw new \RuntimeException('Tab tidak sah.');
            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);

          $test =   $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

        
            DB::commit();
            return to_route('PP-PPV-02.KPP.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }
}
