<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_01;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Mail\ApplicationResultNotification;
use Illuminate\Support\Facades\Mail;

use App\Support\{BuildsApplicationTimeline, CreatesApplicationLog};

use App\Models\{Application, ApplicationDocument, CodeMaster, Vessel, ApplicationLog, Inspection, ApplicationPin};

class PPNJPLSController extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected $applicationType = 'PP-PVP-01';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['18'];

    protected $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status_flow') // adjust 'type' if needed
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = "/{$segment1}/{$segment2}";

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        abort_if(!$applicationType, 404, 'Application type not found');

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::query()
            ->where('application_type_id', $applicationType->id)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            // 'appeal'   => $this->appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP-PVP.PP_PVP_01.PPN_JPLS.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));
    }

    public function show(Request $request)
    {
       $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('id', $application->vessel_id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);


        // Resolve code from CodeMaster (type = application_status_flow)
        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)      // UUID id
            ->where('type', 'application_status_flow')
            ->value('code');                                     // e.g. '1','2','3','10','16','17'

        // Normalize
        $code = trim((string) ($statusCode ?? ''));

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_01.PPN_JPLS.show', compact(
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
            'inspections'
        ));
    }
 
    public function store(Request $request)
    {

        // Validate exactly what your Blade posts
        $data = $request->validate([
            'application_id' => ['required',   'exists:applications,id'],
            'decision_review_flag' => ['required', 'in:0,1'],                    // 1=Lengkap, 0=Tidak Lengkap
            'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'], // required only if lengkap
            'remarks' => ['required', 'string', 'max:2000'],
        ], [
            'decision_review_flag.required' => 'Sila pilih status semakan.',
            'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
            'remarks.required' => 'Sila nyatakan ulasan.',
        ]);

        $application = Application::findOrFail($data['application_id']);

        // Derive decisions
        $reviewComplete = ($data['decision_review_flag']) === 1;
        $decisionFlag = isset($data['decision_flag']) ? $data['decision_flag'] : null;

        // Flow code mapping (adjust if your codes differ)
        $applicationStatusCode = $reviewComplete ? '9' : '21';

        // Log action mapping
        $reviewStatusFinal = !$reviewComplete
            ? ApplicationLog::ACT_TIDAK_LENGKAP
            : ($decisionFlag === 1
                ? ApplicationLog::ACT_LULUS
                : ApplicationLog::ACT_TIDAK_LULUS);

        // Prepare email payload & optional PIN (only when Lulus)
        $user = $application->user;
        $userDetails = $user->userDetails ?? null;
        $officer = auth()->user();
        $entityName = $user->entityUser->entity_name ?? 'Pejabat';

        $resultMessage = !$reviewComplete
            ? 'Semakan tidak lengkap. Sila lengkapkan maklumat yang diperlukan.'
            : ($decisionFlag === 1 ? 'DILULUSKAN.' : 'TIDAK LULUS.');

        // We’ll generate PIN if approved inside the transaction, but send the email after commit
        $pinValue = null;

        DB::beginTransaction();
        try {
            // Resolve status_flow id
            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');
            if (!$applicationStatus || !$applicationStatus->id) {
                throw new \RuntimeException('Kod status tidak sah.');
            }

            // If Lulus, create/generate a PIN (adjust helper to your implementation)
            if ($reviewComplete && $decisionFlag === 1) {
                $pinValue = ApplicationPin::setRandomPinForApplication($application, 6, now()->addDays(7));
            }

            // Update application
            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => $officer->id,
            ]);

            // Log (trait)
            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }

        // Send email AFTER commit (so email failure doesn’t roll back DB)
        try {
            $resultDetails = [
                'no_rujukan' => $application->reference_no,
                'applicant_icno' => $user->username,
                'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                'generate_date' => now()->format('d-m-Y'),
                'ulasan' => $resultMessage,
                'pin_number' => $pinValue,
                'applicant_name' => $user->name ?? 'Pemohon',
                'phone_number' => $officer->contact_number ?? '-',
                'address' => $userDetails->address ?? '-',
                'office_address' => $entityName,
            ];

             Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
        } catch (\Throwable $e) {
             return to_route('PP-PVP-01.ppnjpls.index')
                ->with('success', 'Berjaya disimpan, tetapi e-mel gagal dihantar: ' . $e->getMessage());
        }

        return to_route('PP-PVP-01.ppnjpls.index')->with('success', 'Berjaya disimpan.');
    }

}
