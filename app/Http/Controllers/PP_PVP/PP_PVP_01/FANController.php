<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_01;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

use App\Support\{BuildsApplicationTimeline, CreatesApplicationLog};

use App\Models\{Application, ApplicationDocument, CodeMaster, Vessel, ApplicationLog, Inspection};

class FANController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-01';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['4','25'];
    protected array $appealFeedback = [];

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
        // ->first();

        // dd($applications->status_application);

        $sets = [
            // 'appeal'   => $this->appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP-PVP.PP_PVP_01.FAN.index', compact(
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

        // First-true-wins mapping
        $screenKey = match (true) {
            in_array($code, ['16', '17'], true) => 'skrin_semakan_ulasan',
            in_array($code, ['1', '2', '3'], true) => 'skrin_pinda_penetapan_pemeriksaan',
            in_array($code, ['10'], true) => 'skrin_resit_bayaran',
            default => 'skrin_semakan_dokumen',
        };

          $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_01.FAN.show', compact(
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

            'review_flag'    => ['required','in:0,1'],          // radio: 1=Lengkap, 0=Tidak Lengkap
            'remarks'        => ['required','string','max:2000'],
        ], [
            'review_flag.required' => 'Sila pilih status semakan.',
            'remarks.required'     => 'Ulasan diperlukan.',
        ]);

        $applicationId = $request->query('application_id');

        // 2) Load application
        $application = Application::findOrFail($applicationId);

        // 3) Branching
        $reviewComplete       = ((int) $data['review_flag']) === 1;
$applicationStatusCode = $reviewComplete ? '27' : '26'; // adjust to your codes
        $reviewStatusFinal     = $reviewComplete
            ? ApplicationLog::ACT_LENGKAP
            : ApplicationLog::ACT_TIDAK_LENGKAP;

        // 4) Resolve status id

         $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

        if (!$applicationStatus->id) {
            throw new \RuntimeException('Kod status tidak sah.');
        }

        // 5) Update application
        $application->update([
            'application_status_id' => $applicationStatus->id,
            'updated_by'            => auth()->id(),
        ]);

        // 6) Log (your trait)
        $this->createApplicationLog(
            application:         (int) $application->id,
            applicationStatusId: (int) $applicationStatus->id,
            remarks:             $data['remarks'],
            reviewStatus:        $reviewStatusFinal,
        );

        DB::commit();
        return to_route('PP-PVP-01.fad.index')->with('success', 'Berjaya disimpan.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. '.$e->getMessage());
    }
}

}
