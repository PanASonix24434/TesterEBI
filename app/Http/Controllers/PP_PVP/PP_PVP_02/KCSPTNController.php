<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_02;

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
    CodeMaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin
};

class KCSPTNController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-02';
    protected array $negativeFeedback = ['71'];
    protected array $positiveFeedback = ['37', '70'];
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

        return view('app.PP-PVP.PP_PVP_02.KCSPTN.index', compact(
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

        $code = ($statusCode ?? '');

        $screenKey = match (true) {

            in_array($code, ['37', '71', '70'], true) => 'skrin_sokongan_ulasan',
            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_02.KCSPTN.show', compact(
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

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $vessel = $application->vessel;

        $user = $application->user;

        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

        DB::beginTransaction();

        try {

            $tab = strtoupper($request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'SOKONGAN ULASAN') {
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

                $applicationStatusCode = $reviewComplete
                    ? ($vessel->zone === 'C'
                        ? '39'
                        : ($vessel->zone === 'C3' ? '43' : '43'))
                    : (
                        ($vessel->zone === 'C' && $vessel->state_id === $sarawakId) ? '41'
                        : ($vessel->zone === 'C3' ? '35'
                            : ($vessel->state_id !== $sarawakId ? '31' : '31'))
                    );

                if ($application->is_appeal && $vessel->zone === 'A') {
                    $applicationStatusCode = $reviewComplete ? '78' : '71';

                } else {
                    $applicationStatusCode = $reviewComplete ? '64' : '71';
                }

              
                $applicationStatusCode = '64';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($supportFlag === '1'
                        ? ApplicationLog::ACT_SOKONG
                        : ApplicationLog::ACT_TIDAK_SOKONG);
            }

            $applicationStatusId = CodeMaster::where('type', 'application_status_flow')->where('code', $applicationStatusCode)->value('id');

            $application->update([
                'application_status_id' => $applicationStatusId,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId,
                remarks: $request->input('remarks') ?? null,
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();

            return to_route('PP-PVP-02.KCSPTN.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

}
