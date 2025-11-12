<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_B;

use App\Http\Controllers\Controller;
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
    ApplicationLicense,
    ApplicationTask
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Mail, Auth, DB};
use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};
use App\Mail\ApplicationResultNotification;

class PematuhanPelesenan extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['56'];

    protected $draftFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $appealFeedback = $this->appealFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback, $appealFeedback);

        $statusIds = CodeMaster::where('type', 'application_status_flow')
            ->whereIn('code', $statusCodes)
            ->pluck('id');

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::where('application_type_id', $applicationType->id)
            ->where('user_id', $user->id)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['status_application'])
            ->latest()
            ->get();

        $sets = [
            'appeal' => $appealFeedback,
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.PengesahanPematuhanPelesenan.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));


    }

    public function create(Request $request)
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationId = $request->query('application_id') ?? $request->input('application_id');
        $application = Application::findOrFail($applicationId);

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.PengesahanPematuhanPelesenan.create', compact(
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
        $applicationId = $request->query('application_id') ?? $request->input('application_id');

        $application = Application::findOrFail($applicationId);

        $data = $request->validate([
            'review_flag' => ['required', 'in:0,1'],
            'compliance_flag' => ['required_if:review_flag,1', 'nullable', 'in:0,1'],
            'remarks' => ['required', 'string', 'max:2000'],
        ], [
            'review_flag.required' => 'Sila pilih status semakan.',
            'compliance_flag.required_if' => 'Sila pilih status pematuhan.',
            'remarks.required' => 'Sila masukkan ulasan.',
        ]);

        DB::beginTransaction();

        try {
            $task = ApplicationTask::findOrFail($application->id);

            $reviewComplete = (int) $data['review_flag'] === 1;
            $compliancePass = $reviewComplete && (int) ($data['compliance_flag'] ?? 0) === 1;

            $task->is_second_status_completed = $compliancePass;
            $task->save();

            if ($task->is_completed) {
                $applicationStatusCode = '56';
            } else {
                $applicationStatusCode = $compliancePass ? '90' : '12';
            }

            $applicationStatusId = Codemaster::where('type', 'application_status_flow')
                ->where('code', $applicationStatusCode)
                ->value('id');

            if (!$applicationStatusId) {
                DB::rollBack();

                return back()
                    ->withErrors(['application_status_id' => 'Status permohonan tidak sah atau tidak ditemui.'])
                    ->withInput();
            }

            $application->update([
                'application_status_id' => $applicationStatusId,
                'updated_by' => auth()->id(),
            ]);

            if ($task->is_completed) {
                $this->ensureLicenseFor($application);
            }

            $reviewStatusFinal = $compliancePass
                ? ApplicationLog::ACT_LENGKAP
                : ApplicationLog::ACT_TIDAK_LENGKAP;

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatusId,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();

            return to_route('PP-GE-01-B.PengesahanPematuhanPelesenan.index')
                ->with('success', 'Pengesahan pematuhan berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengesahan. ' . $e->getMessage());
        }
    }
}
