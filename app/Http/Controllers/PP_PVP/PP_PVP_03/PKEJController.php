<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_03;

use App\Http\Controllers\Controller;
use App\Mail\ApprovalLetter;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationLog;
use App\Models\ApplicationPin;
use App\Models\CodeMaster;
use App\Models\Inspection;
use App\Models\Vessel;
use App\Support\BuildsApplicationTimeline;
use App\Support\CreatesApplicationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PKEJController extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-03';

    protected array $negativeFeedback = [];

    protected array $positiveFeedback = ['56','90'];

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

        $applicationTypeCodes = ['PP-PVP-03-A', 'PP-PVP-03-B'];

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

        return view('app.PP-PVP.PP_PVP_03.PKEJ.index', compact(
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

            in_array($code, ['56'], true) => 'skrin_semakan_pengesahan',

            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_03.PKEJ.show', compact(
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

            $data = $request->validate([
                'current_tab' => ['nullable', 'string', 'max:100'],
                'review_flag' => ['required', 'in:0,1'],
                'verification_flag' => ['nullable', 'in:0,1', 'required_if:review_flag,1'],
                'remarks' => ['required', 'string', 'max:2000'],
            ], [
                'review_flag.required' => 'Sila pilih status semakan.',
                'review_flag.in' => 'Nilai semakan tidak sah.',
                'verification_flag.required_if' => 'Sila pilih status pengesahan.',
                'verification_flag.in' => 'Nilai pengesahan tidak sah.',
                'remarks.required' => 'Ulasan diperlukan.',
            ]);

            $applicationId = $request->query('application_id');

            $application = Application::findOrFail($applicationId);

            $vessel = $application->vessel;
            $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

            $reviewComplete = $data['review_flag'] === '1';
            $verificationValue = $reviewComplete ? ($data['verification_flag'] ?? null) : null;

            // $applicationStatusCode = $reviewComplete ? '31' : '55';

            $applicationStatusCode = $reviewComplete ? '93' : '55';


            $reviewStatusFinal = !$reviewComplete
                ? ApplicationLog::ACT_TIDAK_LENGKAP
                : ($verificationValue === '1'
                    ? ApplicationLog::ACT_SAH
                    : ApplicationLog::ACT_TIDAK_SAH);

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            if (!$applicationStatus || !$applicationStatus->id) {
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
            return to_route('PP-PVP-03.PKEJ.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }
}
