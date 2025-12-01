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
    ApplicationPin,
    PP_PVP_Application
};

class PPTController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-02';
    protected array $negativeFeedback = ['48', '65'];
    protected array $positiveFeedback = ['45', '60', '84', '87'];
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

        return view('app.PP-PVP.PP_PVP_02.PPT.index', compact(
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

            in_array($code, ['45', '60'], true) => 'skrin_semakan_ulasan',
            in_array($code, ['84'], true) => 'skrin_semakan_atf',
            in_array($code, ['87'], true) => 'skrin_cetak_fat',
            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_02.PPT.show', compact(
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

        $userId = auth()->id();

        $vessel = $application->vessel;

        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

        DB::beginTransaction();

        try {

            if ($tab === 'SEMAKAN ATF') {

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
                            'updated_by' => $userId,
                        ]
                    );

                }

                $applicationStatusCode = '49';

                $reviewStatusFinal = ApplicationLog::ACT_LENGKAP;

            } else if ($tab === 'SEMAKAN DOKUMEN') {

                $data = $request->validate([

                    'review_flag' => ['required', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                if ($application->is_appeal) {
                    $applicationStatusCode = $application->is_appeal
                        ? ($reviewComplete ? '62' : '65')
                        : ($reviewComplete ? '47' : '2');
                } else {
                    $applicationStatusCode = '49';
                }

                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

            } else if ($tab === 'SOKONGAN ATF') {

                $data = $request->validate([
                    'signed_atf_certificate' => ['required', 'file', 'max:10240', 'mimetypes:application/pdf,image/jpeg,image/png'],
                    'decision_flag' => ['required'],
                    'remarks' => ['nullable', 'string', 'max:5000'],
                ], [
                    'signed_atf_certificate.mimetypes' => 'Fail mesti PDF, JPG atau PNG.',
                    'signed_atf_certificate.max' => 'Saiz maksimum fail adalah 10MB.',
                ]);

                // 2) Store file
                if ($request->hasFile('signed_atf_certificate')) {

                    $file = $request->file('signed_atf_certificate');

                    $filename = time() . '-' . $file->getClientOriginalName();
                    $path = $file->storeAs('doc/atf_certificates', $filename, 'public');
                }
 
               PP_PVP_Application::updateOrCreate(
                    ['application_id' => $application->id],
                    [
                        'atf_certificate_path' => $path,
                        'updated_by' => $userId,
                    ]

                );

               $applicationStatusCode  = '88';

                $reviewStatusFinal = ApplicationLog::ACT_LENGKAP;

            } else {
                throw new \RuntimeException('Tab tidak sah.');
            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            if (!$applicationStatus->id) {
                throw new \RuntimeException('Kod status tidak sah.');
            }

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
            return to_route('PP-PVP-02.PPT.INDEX')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

}
