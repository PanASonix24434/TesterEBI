<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_A;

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

class PengesahanBayaran extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected string $applicationType = 'PP-GE-01-A';
    protected array $negativeFeedback = ['26'];
    protected array $positiveFeedback = ['4', '6', '21', '10', '11', '13'];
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

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PengesahanBayaran.index', compact(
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

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PengesahanBayaran.create', compact(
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
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;

        DB::beginTransaction();

        try {

            $tab = strtoupper((string) $request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            $applicationId = $request->query('application_id');
                $application = Application::findOrFail($applicationId);
                $user = $application->user;

                $data = $request->validate([
                    'support_review_flag' => ['required', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                    'payment_confirmation' => ['nullable', 'in:0,1'],
                ], [
                    'support_review_flag.required' => 'Sila pilih semakan (Lengkap / Tidak Lengkap).',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = (int) $data['support_review_flag'] === 1;
                $applicationStatusCode = $reviewComplete ? '13' : '12';
                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

                if ($reviewComplete) {
                    if (!$application->license) {
                        $this->ensureLicenseFor($application);
                    }
                }

                $applicationStatusId = Codemaster::where('type', 'application_status_flow')
                ->where('code', $applicationStatusCode)
                ->value('id');

            if ($applicationStatusId === null) {
                DB::rollBack();

                return back()
                    ->withErrors(['application_status_id' => 'Status permohonan tidak sah atau tidak ditemui.'])
                    ->withInput();
            }
            
                $application->update([
                    'application_status_id' => $applicationStatusId,
                    'updated_by' => auth()->id(),
                ]);
    
                $this->createApplicationLog(
                    application: $applicationId,
                    applicationStatusId: $applicationStatusId,
                    remarks: $request->input('remarks'),
                    reviewStatus: $reviewStatusFinal,
                );
    
                DB::commit();
                return to_route('PP-GE-01-A.PengesahanBayaran.index')->with('success', 'Berjaya disimpan.');
            } catch (\Throwable $e) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
            }
    }
}
