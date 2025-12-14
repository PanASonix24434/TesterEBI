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

class LaporanPemeriksaan100 extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['90'];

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

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.PindaTarikh100.index', compact(
            'applications',
            'positiveFeedback',
            'appealFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));

    }

    public function create()
    {
        $user     = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $application = Application::find(request()->query('application_id'));

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.LaporanPemeriksaan100.create', compact(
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
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $application = Application::find(request()->query('application_id'));

        try {

            $tab = strtoupper((string) $request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            $applicationId = $request->query('application_id');
                $application = Application::findOrFail($applicationId);
                $user = $application->user;

                $data = $request->validate([
                    'inspection_date'            => ['required', 'date'],
                    'inspection_time'            => ['required'],
                    'inspection_place'           => ['required', 'string'],
                    'base_id'                    => ['required', 'string'],
                    'inspector_name'             => ['required', 'string'],
                    'engine_brand'               => ['nullable', 'string'],
                    'engine_model'               => ['nullable', 'string'],
                    'horsepower'                 => ['nullable', 'numeric'],
                    'engine_no'                  => ['nullable', 'string'],
                    'has_turbo'                  => ['nullable', 'boolean'],
                    'is_brand_new'               => ['nullable', 'boolean'],
                    'engine_pev'                 => ['nullable', 'boolean'],
                    'engine_pev_no'              => ['nullable', 'string', 'required_if:engine_pev,1'],
                    'fueltank_unit'              => ['nullable', 'integer'],
                    'fueltank_capacity'          => ['nullable', 'numeric'],
                    'generator_hp'               => ['nullable', 'numeric'],
                    'generator_power'            => ['nullable', 'numeric'],
                    'engine_pic_path'            => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
                    'engine_no_pic_path'         => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
                    'engine_pev_no_pic_path'     => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240', 'required_if:engine_pev,1'],
                    'engine_turbo_pic_path'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240', 'required_if:has_turbo,1'],
                    'engine_generator_pic_path'  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
                    'can_sail'                   => ['required', 'string', 'in:yes,no'],
                    'inspection_remarks'         => ['required', 'string'],
                    'confirm_inspection'         => ['accepted'],
                    'support_review_flag'        => ['nullable', 'boolean'],
                ]);

                $reviewComplete = (int) ($data['support_review_flag'] ?? 0) === 1;

                $task = ApplicationTask::findOrFail($application->id);

                // 2. Update ONLY the flag for the LPI task.
                $task->is_first_status_completed = true;


                $task->save(); // Final Merged Status

                // 4. Check the result and update the main application status.
                if ($task->is_completed) {
                // This block will NOT run yet, because the second task is still pending.
                $applicationStatusCode = '56'; // Final Merged Status
                } else {
                // This block WILL run.
                $applicationStatusCode = $reviewComplete ? '90' : '12';
                }
                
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
                return to_route('PP-GE-01-B.PengesahanBayaran.index')->with('success', 'Berjaya disimpan.');
            } catch (\Throwable $e) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
            }

       
    }
}
