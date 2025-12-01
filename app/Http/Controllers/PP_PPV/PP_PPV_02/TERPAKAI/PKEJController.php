<?php

namespace App\Http\Controllers\PP_PPV\PP_PPV_02\TERPAKAI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Mail\ApplicationResultNotification;

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth,
    Mail
};

use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};

use App\Models\inspection_100\{
    inspection_100Inspection,
    inspection_100Equipment,
    inspection_100EquipmentItem,
    inspection_100Engine,
    inspection_100FishingGear,
    inspection_100FishingEquipment,
    inspection_100InlandFishingEquipment,
    inspection_100InlandFishingEquipmentItem,
    inspection_100Vessel,
    inspection_100SafetyEquipment,
    inspection_100InspectionItem,
    inspection_100NavigationEquipment
};

use App\Models\{
    User,
    Application,
    ApplicationDocument,
    Codemaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentinspection_100,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin,
    PP_PPV_Application,
    ApplicationAppointment,
    Role,
    VesselInspection,
    VesselInspectionEngine,
    VesselInspectionVessel,
    FishingEquipmentLpi,
    HobInspection
};

class PKEJController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails;

    protected string $applicationType = 'PP-PPV-02';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['56', '113', '124', '125', '129', '130','131'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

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

        $applicationTypeCodes = ['PP-PPV-02-C', 'PP-PPV-02-D'];

        $applicationTypes = CodeMaster::query()
            ->where('type', 'application_type')
            ->whereIn('code', $applicationTypeCodes)
            ->get();

        abort_if($applicationTypes->isEmpty(), 404, 'Application type not found');

        $applicationTypeIds = $applicationTypes->pluck('id')->all();

        $applications = Application::query()
            ->whereIn('application_type_id', $applicationTypeIds)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type', 'procurement', 'user'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];
        $applications->each->withStatusSets($sets);

        $generalApplicationType = CodeMaster::getApplicationTypeByCode($this->applicationType); // single type

        return view('app.PP_PPV_02.TERPAKAI.PKEJ.index', compact(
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

        $application = Application::with('procurement')->findOrFail($applicationId);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('user_id', $user->id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);

        $statusCode = Codemaster::query()
            ->whereKey($application->application_status_id)
            ->where('type', 'application_status_flow')
            ->value('code');

        $code = trim(($statusCode ?? ''));

        $screenKey = match (true) {

            in_array($code, ['56', '113'], true) => 'skrin_semakan_pengesahan',
            in_array($code, ['124'], true) => 'skrin_pinda_penetapan_pemeriksaan',
            default => 'skrin_semakan_dokumen',
        };

        // $inspections = Inspection::with('application', 'inspection_100Inspection')->where('application_id', $applicationId)->get();
        $inspections = Inspection::with('application')->where('application_id', $applicationId)->get();

        $appointment = ApplicationAppointment::where('application_id', $application->id)->latest()->first();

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

        return view('app.PP_PPV_02.TERPAKAI.PKEJ.show', compact(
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
            'inspections',
            'appointment',
            'roles',
            'usersByRole',
            'inspection_officer'
        ));
    }

    public function inspection_100(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::with('user.entityUser', 'user')->findOrFail($applicationId);

        $userRole = $application->user->roles()->where('name', '!=', 'PEMERIKSA')->first();

        $userEnity = $application->user->entityUser->entity_name;

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $statusCode = Codemaster::query()
            ->whereKey($application->application_status_id)      // UUID id
            ->where('type', 'application_status_flow')
            ->value('code');

        $fishingEquipmentsGroup = FishingEquipmentLpi::where('type', 'group')->pluck('name', 'id');

        return view('app.PP_PPV_02.TERPAKAI.PKEJ.inspection_100', compact(
            'userRole',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'vessel',
            'fishingEquipmentsGroup',
            'userEnity'
        ));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            $applicationId = $request->query('application_id');

            $application = Application::findOrFail($applicationId);

            $user = $application->user;

            $tab = $request->input('current_tab');
            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'SEMAKAN PENGESAHAN') {
                $data = $request->validate([
                    'current_tab' => ['nullable', 'string', 'max:100'],
                    'review_flag' => ['required', 'in:0,1'],
                    'verification_flag' => ['nullable', 'in:0,1', 'required_if:review_flag,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'review_flag.in' => 'Nilai semakan tidak sah.',
                    'verification_flag.required_if' => 'Sila pilih status pengesahan.',
                    'verification_flag.in' => 'Nilai pengesahan tidak sah.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $applicationId = $request->query('application_id');

                $application = Application::with('applicationStatus')->findOrFail($applicationId);

                $reviewComplete = $data['review_flag'] === '1';
                $verificationValue = $reviewComplete ? ($data['verification_flag'] ?? null) : null;

                $applicationStatusCode = $application->applicationStatus->code === '113' ? '115' : ($reviewComplete ? '45' : '57');

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_LENGKAP
                    : ($verificationValue === '1'
                        ? ApplicationLog::ACT_SAH
                        : ApplicationLog::ACT_TIDAK_SAH);

            } elseif ($tab === 'SAH/PINDA') {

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

                $applicationStatusCode = '126';
                $reviewStatusFinal = ApplicationLog::ACT_SAH_PINDA;

            }

            $applicationStatus = CodeMaster::getApplicationStatusFlowByCode($applicationStatusCode, 'single');

            $application->update([
                'application_status_id' => $applicationStatus->id,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $application->id,
                applicationStatusId: $applicationStatus->id,
                remarks: $data['remarks'],
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();
            return to_route('PP-PPV-02.PKEJ.INDEX')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    public function inspection_hob_store(Request $request)
    {
        $applicationId = $request->query('application_id');
        $application = Application::findOrFail($applicationId);
        $tab = $request->input('inspection_tab');

        $type = 'PEMERIKSAAN_HOB';

        try {
            if ($tab === 'inspection__hob_submit') {

                [$inspection] = $this->ensureParents($application->id, $type);

                $checks = [
                    // At least one answered question for tab vessel_build_structure
                    'inspection_hob_build' => fn() =>
                        HobInspection::where('inspection_id', $inspection->id)
                            ->whereHas('question', function ($q) {
                                $q->where('tab', 'vessel_build_structure');
                            })
                            ->exists(),

                    // At least one answered question for tab equipment
                    'inspection_hob_equipment' => fn() =>
                        HobInspection::where('inspection_id', $inspection->id)
                            ->whereHas('question', function ($q) {
                                $q->where('tab', 'equipment');
                            })
                            ->exists(),

                    'inspection_hob_validation' => fn() =>
                        Inspection::where('id', $inspection->id)
                            ->whereNotNull('remarks')
                            ->where('remarks', '!=', '')
                            ->exists(),
                ];

                // Labels for nicer error message
                $labels = [
                    'inspection_hob_build' => 'HOB: Struktur Binaan Vesel',
                    'inspection_hob_equipment' => 'HOB: Peralatan',
                    'inspection_hob_validation' => 'HOB: Ulasan Pemeriksaan',
                ];

                $missing = [];
                foreach ($checks as $key => $fn) {
                    if (!$fn()) {
                        $missing[] = $key;
                    }
                }

                if (!empty($missing)) {
                    $missingForMessage = array_map(
                        fn($key) => $labels[$key] ?? $key,
                        $missing
                    );

                    return back()->withInput()->with([
                        'error' => 'Tidak boleh hantar. Sila lengkapkan tab berikut: ' . implode(', ', $missingForMessage),
                        'lpi_missing_tabs' => $missing, // raw keys if you need to highlight tabs
                    ]);
                }

                DB::transaction(function () use ($request, $application, $applicationId) {

                    $application = Application::findOrFail($applicationId);

                    $applicationStatusCode = $application->applicationStatus->code === '131'
                        ? '133'
                        : '131';

                    $applicationStatusId = CodeMaster::where('type', 'application_status_flow')
                        ->where('code', $applicationStatusCode)
                        ->value('id');

                    $application->update([
                        'application_status_id' => $applicationStatusId,
                        'updated_by' => auth()->id(),
                    ]);

                    $this->createApplicationLog(
                        application: $applicationId,
                        applicationStatusId: $applicationStatusId,
                        remarks: $request->remarks,
                        reviewStatus: null,
                    );
                });

                return to_route('PP-PPV-02.KCBION.INDEX')->with('success', 'Pemeriksaan HOB lengkap dan dihantar.');
            }

            // Normal tabs
            $successMessage = DB::transaction(function () use ($request, $application, $type, $tab) {

                switch ($tab) {

                    case 'inspection_hob_build': {
                        $validated = $request->validate([
                            'answers' => 'required|array',
                            'answers.*.compliance' => 'required|string|in:COMPLY,NOT_COMPLY,NA',
                            'answers.*.notes' => 'nullable|string|max:1000',
                        ], [
                            'answers.required' => 'Sila isi semua pematuhan.',
                            'answers.array' => 'Format data pematuhan tidak sah.',

                            'answers.*.compliance.required' => 'Sila pilih pematuhan bagi setiap keperluan.',
                            'answers.*.compliance.in' => 'Nilai pematuhan tidak sah. Sila pilih pilihan yang disediakan.',

                            'answers.*.notes.string' => 'Catatan mesti dalam bentuk teks.',
                            'answers.*.notes.max' => 'Catatan tidak boleh melebihi 1000 aksara.',
                        ]);

                        [$inspection] = $this->ensureParents($application->id, $type);

                        $answers = $validated['answers'] ?? [];

                        DB::transaction(function () use ($answers, $inspection) {
                            foreach ($answers as $questionId => $answer) {
                                $compliance = $answer['compliance'] ?? null;
                                $notes = $answer['notes'] ?? null;

                                // skip completely empty rows
                                if (is_null($compliance) && ($notes === null || $notes === '')) {
                                    continue;
                                }

                                HobInspection::updateOrCreate(
                                    [
                                        'inspection_id' => $inspection->id,
                                        'question_id' => $questionId,
                                    ],
                                    [
                                        'compliance' => $compliance,
                                        'notes' => $notes,
                                        'created_by' => auth()->id(),
                                        'updated_by' => auth()->id(),
                                    ]
                                );
                            }
                        });

                        return 'Maklumat pemeriksaan (struktur vesel)  berjaya disimpan.';
                    }

                    case 'inspection_hob_equipment': {
                        $validated = $request->validate([
                            'answers' => 'required|array',
                            'answers.*.compliance' => 'required|string|in:COMPLY,NOT_COMPLY,NA',
                            'answers.*.notes' => 'nullable|string|max:1000',
                        ], [
                            'answers.required' => 'Sila isi semua pematuhan.',
                            'answers.array' => 'Format data pematuhan tidak sah.',

                            'answers.*.compliance.required' => 'Sila pilih pematuhan bagi setiap keperluan.',
                            'answers.*.compliance.in' => 'Nilai pematuhan tidak sah. Sila pilih pilihan yang disediakan.',

                            'answers.*.notes.string' => 'Catatan mesti dalam bentuk teks.',
                            'answers.*.notes.max' => 'Catatan tidak boleh melebihi 1000 aksara.',
                        ]);

                        [$inspection] = $this->ensureParents($application->id, $type);

                        $answers = $validated['answers'] ?? [];

                        DB::transaction(function () use ($answers, $inspection) {
                            foreach ($answers as $questionId => $answer) {
                                $compliance = $answer['compliance'] ?? null;
                                $notes = $answer['notes'] ?? null;

                                // skip completely empty rows
                                if (is_null($compliance) && ($notes === null || $notes === '')) {
                                    continue;
                                }

                                HobInspection::updateOrCreate(
                                    [
                                        'inspection_id' => $inspection->id,
                                        'question_id' => $questionId,
                                    ],
                                    [
                                        'compliance' => $compliance,
                                        'notes' => $notes,
                                        'created_by' => auth()->id(),
                                        'updated_by' => auth()->id(),
                                    ]
                                );
                            }
                        });

                        return 'Maklumat pemeriksaan (peralatan) berjaya disimpan.';
                    }

                    case 'inspection_hob_validation': {
                        $validated = $request->validate([
                            'inspection_remarks' => ['required', 'string', 'max:2000'],
                            'confirm_inspection' => ['accepted'],
                        ], [
                            'inspection_remarks.required' => 'Sila masukkan ulasan pemeriksaan.',
                            'inspection_remarks.string' => 'Ulasan pemeriksaan mesti dalam bentuk teks.',
                            'inspection_remarks.max' => 'Ulasan pemeriksaan tidak boleh melebihi 2000 aksara.',

                            'confirm_inspection.accepted' => 'Sila sahkan bahawa semua maklumat pemeriksaan adalah benar dan tepat.',
                        ]);

                        [$inspection] = $this->ensureParents($application->id, $type);

                        Inspection::updateOrCreate(
                            ['id' => $inspection->id],
                            [
                                'remarks' => $validated['inspection_remarks'],
                                'updated_by' => auth()->id(),
                            ]
                        );

                        return 'Maklumat perakuan berjaya disimpan.';
                    }

                }

                abort(422, 'Tab tidak sah.');
            });

            return back()->with('success', $successMessage);

        } catch (\Throwable $e) {
            $label = match ($tab) {
                'inspection_info' => 'pemeriksaan',
                'inspection_vessel' => 'vesel',
                'inspection_engine' => 'enjin',
                'inspection_validation' => 'perakuan',
                default => 'pemeriksaan',
            };

            return back()->withInput()->with('error', 'Gagal simpan ' . $label . '. ' . $e->getMessage());
        }
    }

    private function ensureParents($applicationId, string $type): array
    {

        $inspection = Inspection::firstOrCreate(
            ['application_id' => $applicationId, 'type' => $type],
            ['created_by' => auth()->id()]
        );

        return [$inspection];
    }

}
