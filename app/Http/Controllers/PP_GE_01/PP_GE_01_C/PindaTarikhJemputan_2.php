<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_C;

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
    ApplicationTask,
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

class PindaTarikhJemputan_2 extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-C';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['4'];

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

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.PindaTarikhJemputan_2.index', compact(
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

        $application = Application::find(request()->query('application_id'));
        $applicationTypeCode = $this->applicationType;
        $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.PindaTarikhJemputan_2.create', compact(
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

                // dd(1, $request->all());

                $data = $request->validate([
                    'current_tab' => ['nullable'],
                    'inspection_confirm_flag' => ['required', 'in:sah,pinda'],
                    'lokasi_confirm_flag' => ['required', 'in:sah,pinda'],
                    'inspection_date_new' => ['required_if:inspection_confirm_flag,pinda', 'nullable', 'date'],
                    'inspection_time_new' => ['required_if:inspection_confirm_flag,pinda', 'nullable'],
                    'inspection_place_new' => ['required_if:lokasi_confirm_flag,pinda', 'nullable', 'string', 'max:255'],

                    'assigned_internal_fixed' => ['required', 'array', 'size:2'],
                    'assigned_internal_fixed.0.role_key' => ['required', 'string'],
                    'assigned_internal_fixed.0.user_id' => ['required'],
                    'assigned_internal_fixed.1.role_key' => ['required', 'string'],
                    'assigned_internal_fixed.1.user_id' => ['required'],

                    'assigned_internal_extra' => ['nullable', 'array'],
                    'assigned_internal_extra.*.role_key' => ['required_with:assigned_internal_extra', 'string'],
                    'assigned_internal_extra.*.user_id' => ['required_with:assigned_internal_extra'],

                    'assigned_external_extra' => ['nullable', 'array'],
                    'assigned_external_extra.*.role_key' => ['required_with:assigned_external_extra', 'string'],
                    'assigned_external_extra.*.user_name' => ['required_with:assigned_external_extra.*.role_key', 'string', 'max:150'],
                    'assigned_external_extra.*.email' => ['required_with:assigned_external_extra.*.role_key', 'email', 'max:150'],

                    'inspection_change_remarks' => ['required', 'string', 'max:2000'],
                ]);

                $appointment = $application->appointments()->latest()->firstOrFail();
                $appointmentAttrs = ['updated_by' => auth()->id()];

                if ($data['inspection_confirm_flag'] === 'pinda') {
                    $appointmentAttrs['appointment_date'] = $request->date('inspection_date_new');
                    $appointmentAttrs['appointment_time'] = $request->input('inspection_time_new');
                }
                if ($data['lokasi_confirm_flag'] === 'pinda') {
                    $appointmentAttrs['location'] = (string) $request->string('inspection_place_new');
                }
                $this->emailInspectionRecipients($request);

                $appointment->update($appointmentAttrs);

                $applicationStatusfirst = '5';
                $applicationStatussecond = '125';
                
                $applicationStatusCode = '90';
                $reviewStatusFinal = ApplicationLog::ACT_SAH_PINDA;

                ApplicationTask::updateOrCreate(
                    [
                        'application_id' => $application->id, // This is the key to find the record
                    ],
                    [
                        'first_application_status_id'  => $applicationStatusfirst = Codemaster::where('type', 'application_status_flow')
                                                            ->where('code', $applicationStatusfirst)
                                                            ->value('id'),   // The status ID for LPI
                        'is_first_status_completed'    => false, // Starts as incomplete
                        'second_application_status_id' => $applicationStatussecond = Codemaster::where('type', 'application_status_flow')
                                                            ->where('code', $applicationStatussecond)
                                                            ->value('id'), // The status ID for Pemeriksaan
                        'is_second_status_completed'   => false, // Starts as incomplete
                    ]
                );
 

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
            return to_route('PP-GE-01-C.PindaTarikhJemputan_2.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }
}
