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
    ApplicationLicense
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


class KeputusanRayuanPKSPT extends Controller
{
    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-C';

    protected $negativeFeedback = [];

    protected $positiveFeedback = ['7'];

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

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.KeputusanRayuanPKSPT.index', compact(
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

        return view('app.PP_GE_01.PP_GE_01_C.Pegawai.KeputusanRayuanPKSPT.create', compact(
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

        // dd(1, $request->all());

        try {
            $tab = strtoupper((string) $request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            $data = $request->validate([
                'decision_review_flag' => ['required', 'in:0,1'],
                'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'],
                'remarks' => ['required', 'string', 'max:2000'],
            ], [
                'decision_review_flag.required' => 'Sila pilih status semakan.',
                'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
                'remarks.required' => 'Sila nyatakan ulasan.',
            ]);

            $reviewComplete = (int) $data['decision_review_flag'] === 1;
            $decisionFlag = isset($data['decision_flag']) ? (int) $data['decision_flag'] : null;

            $applicationStatusCode = $reviewComplete ? '21' : '32';

            $reviewStatusFinal = !$reviewComplete
                ? ApplicationLog::ACT_TIDAK_LENGKAP
                : ($decisionFlag === 1
                    ? ApplicationLog::ACT_LULUS
                    : ApplicationLog::ACT_TIDAK_LULUS);

            if ($reviewComplete && $decisionFlag === 1) {
                $resultMessage = 'DILULUSKAN.';

                $pin = ApplicationPin::setRandomPinForApplication($application, 6, now()->addDays(7));
            } else {
                $resultMessage = $reviewComplete
                    ? 'TIDAK LULUS.'
                    : 'Semakan tidak lengkap. Sila lengkapkan maklumat yang diperlukan.';
                $pin = null; // no PIN
            }

            $entityName = $user->entityUser->entity_name ?? 'Pejabat';

            $officerDetails = auth()->user();

            $resultDetails = [
                'no_rujukan' => $application->reference_no,
                'applicant_icno' => $user->username,
                'application_type' => $application->applicationType->name ?? 'Tidak Diketahui',
                'generate_date' => now()->format('d-m-Y'),
                'ulasan' => $resultMessage,
                'pin_number' => $pin,
                'applicant_name' => $application->user->name ?? 'Pemohon',
                'phone_number' => $officerDetails->contact_number ?? '-',
                'address' => $userDetails->address ?? '-',
                'office_address' => $entityName,
            ];

            try {
                Mail::to($user->email)->send(new ApplicationResultNotification($resultDetails));
            } catch (\Throwable $e) {
                return back()->withInput()->with('error', 'Email gagal dihantar. ' . $e->getMessage());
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
        return to_route('PP-GE-01-C.KeputusanRayuanPKSPT.index')->with('success', 'Berjaya disimpan.');
    } catch (\Throwable $e) {
        DB::rollBack();
        return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
    }
    }
}
