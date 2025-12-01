<?php
namespace App\Http\Controllers\PP_PVP\PP_PVP_02;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\{Mail, Auth, DB};

use App\Mail\ApplicationResultNotification;

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};

use App\Models\{
    Application,
    ApplicationDocument,
    CodeMaster,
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

class KDPController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected string $applicationType = 'PP-PVP-02';
    protected array $negativeFeedback = ['26', '73'];
    protected array $positiveFeedback = ['4', '6', '21', '11', '13', '31', '72'];
    protected array $appealFeedback = [];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::query()
            ->where('type', 'application_status_flow')
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationTypeCodes = ['PP-PVP-02-A', 'PP-PVP-02-B', 'PP-PVP-02-C', 'PP-PVP-02-D'];

        $applicationTypes = CodeMaster::query()
            ->where('type', 'application_type')
            ->whereIn('code', $applicationTypeCodes)
            ->get();

        abort_if($applicationTypes->isEmpty(), 404, 'Application type not found');

        $applicationTypeIds = $applicationTypes->pluck('id')->all();

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationTypeIds)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];
        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType); // single type

        return view('app.PP-PVP.PP_PVP_02.KDP.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationTypes',
            'moduleName',
            'roleName',
            'user',
            'generalApplicationType'
        ));
    }

    public function show(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::with('license')->findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('user_id', $user->id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);

        $appointment = ApplicationAppointment::where('application_id', $application->id)->latest()->first();

        // Resolve code from CodeMaster (type = application_status_flow)
        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)      // UUID id
            ->where('type', 'application_status_flow')
            ->value('code');                                     // e.g. '1','2','3','10','16','17'

        // Normalize
        $code = ($statusCode ?? '');

        // First-true-wins mapping
        $screenKey = match (true) {
            in_array($code, ['16', '17', '6'], true) => 'skrin_keputusan',
            in_array($code, ['11'], true) => 'skrin_pengesahan_bayaran',
            in_array($code, ['13'], true) => 'skrin_cetak_lesen_main',
            in_array($code, ['21'], true) => 'skrin_serah_lesen_sahaja',
            in_array($code, ['31', '73', '72'], true) => 'skrin_sokongan_ulasan',
            in_array($code, ['4'], true) => 'skrin_pinda_penetapan_pemeriksaan',
            default => 'skrin_pinda_penetapan_pemeriksaan',
        };
        // 1) Get the latest "PEGAWAI PEMERIKSA" role (or null)
        $role = Role::query()
            ->where('name', 'PEMERIKSA')
            ->latest('created_at')
            ->first();

        // 2) Users for that role, null-safe => empty collection if role missing
        $inspection_officer = $role?->users()
            ->select('users.id', 'users.name', 'users.email')
            ->distinct()
            ->get() ?? collect();

        // 3) Roles keyed by name => id (null-safe, skip null name/id)
        $roles = Role::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->filter(fn($r) => filled($r->name) && filled($r->id))
            ->unique('name') // in case of duplicates
            ->mapWithKeys(fn($r) => [$r->name => $r->id]);

        // (Alternative, simpler if you don't need dedupe beyond DB): 
        // $roles = Role::query()->whereNotNull('name')->pluck('id', 'name');   

        // 4) Roles with users (null-safe mapping)
        $rolesWithUsers = Role::query()
            ->with(['users:id,name,email'])
            ->select('id', 'name')
            ->get();

        // 5) usersByRole: { role_id: [ {id,name,email}, ... ] }, safe for nulls
        $usersByRole = $rolesWithUsers->mapWithKeys(function ($r) {
            $users = ($r->users ?? collect())
                ->filter(fn($u) => filled($u->id) && filled($u->name)) // keep valid rows
                ->map(fn($u) => [
                    'id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email ?? null,
                ])
                ->values();

            // If role id is null, use 0 as safe key; you can also skip these by returning [] when !$r->id
            return $r->id ? [$r->id => $users] : [0 => $users];
        });

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        $receipts = ApplicationReceipt::with('items', 'application')->where('application_id', $application->id)->get();

        $grandTotal = $application->receiptsGrandTotal();

        $license = ApplicationLicense::where('application_id', $application->id)->latest()->first();

        $licenseNo = optional($application->license)->license_no ?? '—';

        return view('app.PP-PVP.PP_PVP_02.KDP.show', compact(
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
            'appointment',
            'inspection_officer',
            'roles',
            'usersByRole',
            'inspections',
            'receipts',
            'grandTotal',
            'license',
            'licenseNo'
        ));

    }

    public function store(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;

        $vessel = $application->vessel;

        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

        DB::beginTransaction();

        try {

            $tab = $request->input('current_tab');
            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'SAH/PINDA') {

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

                    'remarks' => ['required', 'string', 'max:2000'],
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

                $applicationStatusCode = '5';
                $reviewStatusFinal = ApplicationLog::ACT_SAH_PINDA;

            } elseif ($tab === 'KEPUTUSAN') {

                $data = $request->validate([
                    'decision_review_flag' => ['required', 'in:0,1'],
                    'decision_flag' => ['required_if:decision_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'decision_review_flag.required' => 'Sila pilih status semakan.',
                    'decision_flag.required_if' => 'Sila pilih keputusan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['decision_review_flag'] === '1';
                $decisionFlag = isset($data['decision_flag']) ? $data['decision_flag'] : null;

                $applicationStatusCode = $reviewComplete ? '21' : '9';

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($decisionFlag === '1'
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

            } elseif ($tab === 'SEMAKAN BAYARAN') {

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

                $reviewComplete = $data['support_review_flag'] === '1';
                $applicationStatusCode = $reviewComplete ? '13' : '12';
                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

                if ($reviewComplete) {
                    if (!$application->license) {
                        $this->ensureLicenseFor($application);
                    }
                }

            } elseif ($tab === 'LESEN LAMA') {

                $data = $request->validate([
                    'old_license_no' => ['required', 'string', 'max:100'],

                ], [
                    'old_license_no.required' => 'Sila masukkan nombor lesen lama.',

                ]);

                $legacy = ApplicationLegacy::firstOrNew(['application_id' => $application->id]);
                $legacy->old_license_number = $data['old_license_no'];
                if (!$legacy->exists) {
                    $legacy->created_by = auth()->id();
                }
                $legacy->updated_by = auth()->id();
                $legacy->save();

                // 2) Kemas kini status kesihatan (application details)
                $detail = PP_PVP_Application::firstOrNew(['application_id' => $application->id]);
                if (!$detail->exists) {
                    $detail->created_by = auth()->id();
                }

                $detail->updated_by = auth()->id();
                $detail->save();

                $applicationStatusCode = '10';
                $reviewStatusFinal = null;

            } elseif ($tab === 'SOKONGAN ULASAN') {

                $data = $request->validate([
                    'support_review_flag' => ['required', 'in:0,1'],
                    'support_flag' => ['required_if:support_review_flag,1', 'nullable', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'support_review_flag.required' => 'Sila pilih status semakan.',
                    'support_flag.required_if' => 'Sila pilih sokongan apabila semakan lengkap.',
                    'remarks.required' => 'Sila nyatakan ulasan.',
                ]);

                $reviewComplete = $data['support_review_flag'] === '1';
                $supportFlag = isset($data['support_flag']) ? $data['support_flag'] : null;

                $zone = $vessel->zone;
                $stateId = $vessel->state_id;

                if (!$reviewComplete) {
                    $applicationStatusCode = '12';
                } elseif ($zone === 'B') {
                    $applicationStatusCode = ($stateId === $sarawakId) ? '33' : '35';
                } elseif (in_array($zone, ['C', 'C2'], true)) {
                    $applicationStatusCode = ($stateId === $sarawakId) ? '41' : '37';
                } else {
                    $applicationStatusCode = '35';
                }

                if ($application->is_appeal && in_array($vessel->zone, ['A', 'B', 'C', 'SKL', 'MPPI'], true)) {

                    $applicationStatusCode = $reviewComplete ? (($stateId === $sarawakId) ? '23' : '25') : '22';

                } elseif ($application->is_appeal && $application->zone === 'C3') {

                    $applicationStatusCode = $reviewComplete ? '75' : '72';
                }

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($supportFlag === '1'
                        ? ApplicationLog::ACT_SOKONG
                        : ApplicationLog::ACT_TIDAK_SOKONG);

            } elseif ($tab === 'CETAK LESEN') {

                $data = $request->validate([
                    'application_id' => ['required', 'uuid'],
                    'logs' => ['required', 'array', 'min:1'],
                    'logs.*.printed_at' => ['required', 'date_format:Y-m-d H:i:s'],
                    'logs.*.ssd_no' => ['required', 'string', 'max:100'],
                    'logs.*.result' => ['required', 'in:ok,defect'],
                    'logs.*.defect_type' => ['nullable', 'string', 'max:50'],
                    'logs.*.reason' => ['nullable', 'string', 'max:255'],
                ]);

                $applicationId = $data['application_id'];
                $logs = collect($data['logs']);
                $defectRows = $logs->where('result', 'defect')->values();
                $okRows = $logs->where('result', 'ok')->values();

                DB::transaction(function () use ($applicationId, $defectRows, $okRows) {
                    // 1) Save all defect rows to print logs
                    foreach ($defectRows as $row) {
                        \App\Models\ApplicationLicensePrintLog::create([
                            'ssd_no' => $row['ssd_no'],
                            'defect_type' => $row['defect_type'] ?? null,
                            'reason' => $row['reason'] ?? null,
                            'created_at' => \Illuminate\Support\Carbon::parse($row['printed_at']),
                            'updated_at' => now(),
                        ]);
                    }

                    // 2) For every OK row: update ONLY ssd_no in application_licenses
                    foreach ($okRows as $row) {
                        ApplicationLicense::updateOrCreate(
                            ['application_id' => $applicationId], // key
                            ['ssd_no' => $row['ssd_no']]          // ONLY this column updated
                        );
                    }
                });

                $applicationStatusCode = '14';

            } else {
                abort(422, 'Tab tidak sah.');
            }

            $applicationStatusId = CodeMaster::where('type', 'application_status_flow')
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
            return to_route('PP-PVP-02.KDP.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

}
