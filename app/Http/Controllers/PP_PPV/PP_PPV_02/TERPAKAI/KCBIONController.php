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
    CreatesApplicationLog
};

use App\Models\LPI\{
    LpiInspection,
    LpiEquipment,
    LpiEquipmentItem,
    LpiEngine,
    LpiFishingGear,
    LpiFishingEquipment,
    LpiInlandFishingEquipment,
    LpiInlandFishingEquipmentItem,
    LpiVessel,
    LpiSafetyEquipment,
    LpiInspectionItem,
    LpiNavigationEquipment
};

use App\Models\{
    User,
    Application,
    ApplicationDocument,
    Codemaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem,
    ApplicationPin,
    HobInspection,
    PP_PVP_Application,
    QuestionHob,
    Slp
};

class KCBIONController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PPV-02';
    protected array $negativeFeedback = [];
    protected array $positiveFeedback = ['126', '127', '129', '130'];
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

        return view('app.PP_PPV_02.TERPAKAI.KCBION.index', compact(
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

            in_array($code, ['126'], true) => 'skrin_semakan_patuh',

            default => 'skrin_semakan_dokumen',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP_PPV_02.TERPAKAI.KCBION.show', compact(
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
            'inspections'
        ));
    }

    public function store(Request $request)
    {

        $tab = $request->input('current_tab');

        $applicationId = $request->query('application_id');

        $application = Application::with('procurement.procurementTypeCodemaster')->findOrFail($applicationId);

        DB::beginTransaction();

        try {

            if ($tab === 'SEMAKAN DOKUMEN SAHAJA') {

                $data = $request->validate([

                    'review_flag' => ['required', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                $applicationStatusCode = $reviewComplete ? '56' : '0';

                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

            } elseif ($tab === 'SEMAKAN ULASAN') {

                $data = $request->validate([
                    'review_flag' => ['required'],
                    'remarks' => ['required', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['review_flag']) === '1';

                $applicationStatusCode =
                    ($application->applicationStatus->code === '115')
                    ? ($reviewComplete
                        ? (($application->procurement->procurementTypeCodemaster->code === 'TDN')
                            ? '117' : '119')
                        : '114')
                    : ($reviewComplete ? '111' : '46');

                $reviewStatusFinal = $request->reviewFlag === '1'
                    ? ApplicationLog::ACT_LENGKAP
                    : ApplicationLog::ACT_TIDAK_LENGKAP;

            } elseif ($tab === 'SEMAKAN_AKTIVITI') {

                $data = $request->validate([

                    'officer_slp_required' => ['required'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'officer_slp_required.required' => 'Sila pilih status keperluan SLP.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $reviewComplete = ($data['officer_slp_required']) === '1';

                $applicationStatusCode = '123';

                $reviewStatusFinal = $reviewComplete
                    ? ApplicationLog::ACT_PERLU
                    : ApplicationLog::ACT_TIDAK_PERLU;

            } elseif ($tab === 'SEMAKAN_PEMATUHAN') {

                $data = $request->validate([
                    'review_flag' => ['required', 'in:0,1'], // 0 = Tidak Lengkap, 1 = Lengkap
                    'compliance_flag' => ['required_if:review_flag,1', 'in:0,1'],
                    'remarks' => ['required', 'string', 'max:hob0'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'compliance_flag.required_if' => 'Sila pilih status pematuhan apabila semakan adalah Lengkap.',
                    'remarks.required' => 'Sila masukkan ulasan.',
                ]);

                $reviewComplete = $data['review_flag'] === '1';
                $verificationValue = $reviewComplete ? ($data['compliance_flag'] ?? null) : null;

                $reviewStatusFinal = !$reviewComplete
                    ? ApplicationLog::ACT_TIDAK_PATUH
                    : ($verificationValue === '1'
                        ? ApplicationLog::ACT_PATUH
                        : ApplicationLog::ACT_TIDAK_PATUH);

                $applicationStatusCode = !$reviewComplete
                    ? '127'
                    : ($verificationValue === '1'
                        ? '129'
                        : '127');

            } else {
                throw new \RuntimeException('Tab tidak sah.');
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
            return to_route('PP-PPV-02.KCBION.INDEX')->with('success', 'Berjaya disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    public function inspection_hob(Request $request)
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

            in_array($code, ['126'], true) => 'skrin_semakan_patuh',

            default => 'skrin_semakan_dokumen',
        };

        // $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        $vesselBuildQuestions = QuestionHob::where('tab', 'vessel_build_structure')
            ->where('is_active', true)
            ->orderBy('number')
            ->get();

        $equipmentQuestions = QuestionHob::where('tab', 'equipment')
            ->where('is_active', true)
            ->orderBy('number')
            ->get();

        return view('app.PP_PPV_02.TERPAKAI.KCBION.inspection_hob', compact(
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
            // 'inspections',
            'vesselBuildQuestions',
            'equipmentQuestions'
        ));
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

                    $applicationStatusCode = $application->applicationStatus->code === '130'
                        ? '133'
                        : '130';

                    // $applicationStatusCode = $application->applicationStatus->code === '131' ? '133' : '131';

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
