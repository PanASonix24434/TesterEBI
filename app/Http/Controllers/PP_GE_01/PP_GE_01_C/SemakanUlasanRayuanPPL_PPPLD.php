<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_C;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\{Mail, Auth, DB};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};

use App\Models\{
    Application,
    ApplicationDocument,
    Codemaster,
    Vessel,
    ApplicationLog,
    ApplicationAppointment,
    Role,
    User_Roles,
    Inspection,
    ApplicationLegacy,
    PP_PVP_Application,
    ApplicationReceipt,
    ApplicationPin,
    ApplicationLicense
};
use App\Mail\ApplicationResultNotification;

class SemakanUlasanRayuanPPL_PPPLD extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected string $applicationType = 'PP-GE-01-C';
    protected array $negativeFeedback = ['26'];
    protected array $positiveFeedback = ['4', '25'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = Codemaster::where('type', 'application_status_flow') // adjust 'type' if needed
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = "/{$segment1}/{$segment2}";

        $applicationType = Codemaster::getApplicationTypeByCode($this->applicationType);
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

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SemakanUlasanRayuanPPL_PPPLD.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));

    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::find(request()->query('application_id'));

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SemakanUlasanRayuanPPL_PPPLD.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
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
        $applicationStatusCode = $reviewComplete ? '27' : '20'; // adjust to your codes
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
        return to_route('PP-GE-01-C.SemakanUlasanRayuanPPL_PPPLD.index')->with('success', 'Berjaya disimpan.');

    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. '.$e->getMessage());
    }
}
}
