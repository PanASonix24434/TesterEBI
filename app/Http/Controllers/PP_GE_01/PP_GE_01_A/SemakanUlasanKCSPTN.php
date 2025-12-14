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

class SemakanUlasanKCSPTN extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails;

    protected $applicationType = 'PP-GE-01-A';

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

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.SemakanUlasanKCSPTN.index', compact(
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

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.SemakanUlasanKCSPTN.create', compact(
            'user',
            'roleName',
            'application',
            'applicationType',
            'applicationTypeId',
            'moduleName',

        ));
    }

    public function store(Request $request)
    {

        DB::beginTransaction();

        // dd($request->all());

        try {
            // Validate per Blade fields
            $data = $request->validate([
                'application_id' => ['required', 'exists:applications,id'],
                'support_review_flag' => ['required', 'in:0,1'],              // 1 = Lengkap, 0 = Tidak Lengkap
                'reinspect_flag' => ['required_if:support_review_flag,1', 'in:0,1'],
                'inspection_date_new' => ['required_if:reinspect_flag,1', 'nullable', 'date'],
                'inspection_time_new' => ['required_if:reinspect_flag,1', 'nullable'],
                'inspection_place_new' => ['required_if:reinspect_flag,1', 'nullable', 'string', 'max:255'],

                'assigned_internal_fixed' => ['required_if:reinspect_flag,1', 'array', 'size:2'],
                'assigned_internal_fixed.0.role_key' => ['required_if:reinspect_flag,1', 'string'],
                'assigned_internal_fixed.0.user_id' => ['required_if:reinspect_flag,1'],
                'assigned_internal_fixed.1.role_key' => ['required_if:reinspect_flag,1', 'string'],
                'assigned_internal_fixed.1.user_id' => ['required_if:reinspect_flag,1'],

                'assigned_internal_extra' => ['nullable', 'array'],
                'assigned_internal_extra.*.role_key' => ['required_with:assigned_internal_extra,reinspect_flag,1', 'string'],
                'assigned_internal_extra.*.user_id' => ['required_with:assigned_internal_extra,reinspect_flag,1'],

                'inspection_change_remarks' => ['required_if:reinspect_flag,1', 'string', 'max:2000'],
            ], [
                'support_review_flag.required' => 'Sila pilih status semakan.',
                'reinspect_flag.required_if' => 'Sila pilih status semakan.',
                'inspection_confirm_flag.required_if' => 'Sila pilih status semakan.',
                'inspection_date_new.required_if' => 'Sila pilih tarikh semakan.',
                'inspection_time_new.required_if' => 'Sila pilih masa semakan.',
                'inspection_place_new.required_if' => 'Sila pilih lokasi semakan.',
                'inspection_change_remarks.required' => 'Sila nyatakan ulasan.',
            ]);
            // Load application
            $application = Application::findOrFail($data['application_id']);

            // Branching from Blade’s radios
            $reviewComplete = ((int) $data['support_review_flag']) === 1;              // lengkap?
            $supportFlag = isset($data['support_flag']) ? (int) $data['support_flag'] : null;

            if ($data['reinspect_flag'] === '1') {
                $application->appointments()->create([
                    'appointment_type' => 'LPI_Marine',
                    'appointment_date' => $data['inspection_date_new'],
                    'appointment_time' => $data['inspection_time_new'],
                    'location' => $data['inspection_place_new'],
                    'created_by' => auth()->id(),
                ]);

                $applicationStatusCode = '5';
                $this->emailInspectionRecipients($request);

                $reviewStatusFinal = ApplicationLog::ACT_SAH_PINDA;
            }
            else {
            // Flow codes (adjust if your codes differ)
            $applicationStatusCode = $reviewComplete ? '18' : '28';
            // Log action
            $reviewStatusFinal = !$reviewComplete
                ? ApplicationLog::ACT_TIDAK_LENGKAP
                : ($supportFlag === 1
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP);
            }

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
                remarks: $data['inspection_change_remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
            return to_route('PP-GE-01-A.SemakanUlasanKCSPTN.index')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }
}
