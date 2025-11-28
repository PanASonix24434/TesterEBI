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

class SokonganUlasanRayuanPPN_JPLS extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails;

    protected $applicationType = 'PP-GE-01-C';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['27'];

    protected $appealFeedback = [];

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

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SokonganUlasanRayuanPPN_JPLS.index', compact(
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

        $application = Application::find($request->query('application_id'));

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.SokonganUlasanRayuanPPN_JPLS.create', compact(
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
            // Validate per Blade fields
            $data = $request->validate([
                'application_id' => ['required', 'exists:applications,id'],
                'support_review_flag' => ['required', 'in:0,1'],              // 1 = Lengkap, 0 = Tidak Lengkap
                'support_flag' => ['required_if:support_review_flag,1', 'nullable', 'in:0,1'],
                'support_remarks' => ['required', 'string', 'max:2000'],
            ], [
                'support_review_flag.required' => 'Sila pilih status semakan.',
                'support_flag.required_if' => 'Sila pilih sokongan apabila semakan lengkap.',
                'support_remarks.required' => 'Sila nyatakan ulasan.',
            ]);

            // Load application
            $application = Application::findOrFail($data['application_id']);

            // Branching from Blade’s radios
            $reviewComplete = ((int) $data['support_review_flag']) === 1;              // lengkap?
            $supportFlag = isset($data['support_flag']) ? (int) $data['support_flag'] : null;

            // Flow codes (adjust if your codes differ)
            $applicationStatusCode = $reviewComplete ? '18' : '28';

            // Log action
            $reviewStatusFinal = !$reviewComplete
                ? ApplicationLog::ACT_TIDAK_LENGKAP
                : ($supportFlag === 1
                    ? ApplicationLog::ACT_SOKONG
                    : ApplicationLog::ACT_TIDAK_SOKONG);

            // Resolve status_flow id (your helper/trait/static)
            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');
            if (!$applicationStatus || !$applicationStatus->id) {
                throw new \RuntimeException('Kod status tidak sah.');
            }

            $application->update([
                'application_status_id' =>  $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application:  $application->id,
                applicationStatusId:  $applicationStatus->id,
                remarks: $data['support_remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
            return to_route('PP-GE-01-C.SokonganUlasanRayuanPPN_JPLS.index')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    
    }
}
