<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_02;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth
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
    CodeMaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin
};

class FANController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-02';
    protected array $negativeFeedback = ['12', '26'];
    protected array $positiveFeedback = ['1', '2', '5', '10', '16', '9', '35', '25'];
    protected array $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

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

        $applicationTypeCodes = ['PP-PVP-02-A', 'PP-PVP-02-B', 'PP-PVP-02-C', 'PP-PVP-02-D'];

        $applicationTypes = CodeMaster::query()
            ->where('type', 'application_type')
            ->whereIn('code', $applicationTypeCodes)
            ->get();

        abort_if($applicationTypes->isEmpty(), 404, 'Application type not found');

        $applicationTypeIds = $applicationTypes->pluck('id')->all();

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationTypeIds)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];
        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType); // single type

        return view('app.PP-PVP.PP_PVP_02.FAN.index', compact(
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

        $application = Application::findOrFail($applicationId);

        $user = $application->user;
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('id', $application->vessel_id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);


        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)
            ->where('type', 'application_status_flow')
            ->value('code');

        $code = trim(($statusCode ?? ''));

        $screenKey = match (true) {
            in_array($code, ['16', '17', '35', '26', '25'], true) => 'skrin_semakan_ulasan',

            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_02.FAN.show', compact(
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

        DB::beginTransaction();

        try {
            // 1) Validate
            $data = $request->validate([

                'review_flag' => ['required', 'in:0,1'],          // radio: 1=Lengkap, 0=Tidak Lengkap
                'remarks' => ['required', 'string', 'max:2000'],
            ], [
                'review_flag.required' => 'Sila pilih status semakan.',
                'remarks.required' => 'Ulasan diperlukan.',
            ]);

            $applicationId = $request->query('application_id');

            // 2) Load application
            $application = Application::findOrFail($applicationId);

            $vessel = $application->vessel;
            $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

            // 3) Branching
            $reviewComplete = ($data['review_flag']) === '1';

            $applicationStatusCode = !$reviewComplete
                ? '39'
                : (
                    ($vessel->zone === 'B' && $vessel->state_id === $sarawakId)
                    ? '33'
                    : ($vessel->zone === 'C3' ? '37' : '31')
                );

            if ($application->is_appeal && in_array($vessel->zone, ['A', 'B', 'C', 'SKL', 'MPPI', 'C3'], true)) {
                // $applicationStatusCode = $reviewComplete ? '70' : '72';

            }
            $zone = $vessel->zone;
            $group = ['A', 'B', 'C', 'C2', 'SKL', 'MPPI'];

            if ($application->is_appeal && in_array($zone, array_merge($group, ['C3']), true)) {
                if ($reviewComplete) {
                    $applicationStatusCode = '70';                 // all listed zones when complete
                } elseif (in_array($zone, $group, true)) {
                    $applicationStatusCode = '72';                 // not complete, group zones
                } elseif ($zone === 'C3') {
                    $applicationStatusCode = '77';                 // not complete, C3
                }
            }

            $reviewStatusFinal = $reviewComplete
                ? ApplicationLog::ACT_LENGKAP
                : ApplicationLog::ACT_TIDAK_LENGKAP;

            // 4) Resolve status id

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            if (!$applicationStatusCode) {
                throw new \RuntimeException('Kod status tidak sah.');
            }

            // 5) Update application
            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);

            // 6) Log (your trait)
            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
            return to_route('PP-PVP-02.FAN.INDEX')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

}
