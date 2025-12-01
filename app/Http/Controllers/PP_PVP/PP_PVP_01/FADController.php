<?php

namespace App\Http\Controllers\PP_PVP\PP_PVP_01;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth,
    Log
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
    CodeMaster,
    Vessel,
    ApplicationLog,
    Inspection,
    FishingEquipmentLpi,
    ApplicationReceipt,
    ApplicationReceiptItem
};

class FADController extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog;

    protected string $applicationType = 'PP-PVP-01';
    protected array $negativeFeedback = ['12',];
    protected array $positiveFeedback = ['1', '2', '5', '10', '16'];
    protected array $appealFeedback = [];

    public function index()
    {

        $user = Auth::user();
        $roleName = $user->roles->pluck('name')->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;
        $statusCodes = array_merge($positiveFeedback, $negativeFeedback);

        $statusIds = CodeMaster::where('type', 'application_status_flow') // adjust 'type' if needed
            ->whereIn('code', $statusCodes)
            ->pluck('id')
            ->all();

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = "/{$segment1}/{$segment2}";

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        abort_if(!$applicationType, 404, 'Application type not found');

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applications = Application::query()
            ->where('application_type_id', $applicationType->id)
            ->when(!empty($statusIds), fn($q) => $q->whereIn('application_status_id', $statusIds))
            ->with(['vessel', 'status_application', 'type'])
            ->latest('updated_at')
            ->get();

        $sets = [
            'positive' => $positiveFeedback,
            'negative' => $negativeFeedback,
        ];

        $applications->each->withStatusSets($sets);

        return view('app.PP-PVP.PP_PVP_01.FAD.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));
    }

    public function show(Request $request)
    {

        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

        $user = $application->user;
        $roleName = $user->roles->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $vessel = Vessel::where('id', $application->vessel_id)->latest()->first();

        $vessels = Vessel::where('id', $application->vessel_id)->get();

        $documents = ApplicationDocument::where('application_id', $applicationId)->get();

        $timeline = $this->buildApplicationTimeline($applicationId);

        // Resolve code from CodeMaster (type = application_status_flow)
        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)      // UUID id
            ->where('type', 'application_status_flow')
            ->value('code');

        // Normalize
        $code = trim(($statusCode ?? ''));

        // First-true-wins mapping
        $screenKey = match (true) {
            in_array($code, ['16', '17'], true) => 'skrin_semakan_ulasan',
            in_array($code, ['1', '2', '3'], true) => 'skrin_pinda_penetapan_pemeriksaan',
            in_array($code, ['10'], true) => 'skrin_resit_bayaran',
            in_array($code, ['16'], true) => 'skrin_semakan_dokumen_sahaja',
            default => 'skrin_pinda_penetapan_pemeriksaan',
        };

        $inspections = Inspection::with('application', 'lpiInspection')->where('application_id', $applicationId)->get();

        return view('app.PP-PVP.PP_PVP_01.FAD.show', compact(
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

    public function inspection(Request $request)
    {
        $applicationId = $request->query('application_id');

        $application = Application::findOrFail($applicationId);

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

        // $timeline = $this->buildApplicationTimeline($applicationId);

        // Resolve code from CodeMaster (type = application_status_flow)
        $statusCode = CodeMaster::query()
            ->whereKey($application->application_status_id)      // UUID id
            ->where('type', 'application_status_flow')
            ->value('code');

        $fishingEquipmentsGroup = FishingEquipmentLpi::where('type', 'group')->pluck('name', 'id');

        $groups = FishingEquipmentLpi::with('children')
            ->where('type', 'group')
            ->get();

        $fishingEquipments = FishingEquipmentLpi::where('type', 'equipment')
            ->get();

        $inspectionScreen = $vessel->zone;

        return view('app.PP-PVP.PP_PVP_01.FAD.inspection', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'vessel',
            'vessels',
            'documents',
            'groups',
            'inspectionScreen',
            'fishingEquipmentsGroup',
            'fishingEquipments'
        ));
    }

    public function store(Request $request)
    {

        $applicationId = $request->query('application_id');
        $application = Application::findOrFail($applicationId);

        DB::beginTransaction();

        try {

            $tab = strtoupper($request->input('current_tab'));

            $applicationStatusCode = null;
            $reviewStatusFinal = null;
            $remarks = null;

            if ($tab === 'SEMAKAN DOKUMEN + CADANG') {

                $request->validate([
                    'review_flag' => ['required'],
                    'inspection_date' => ['exclude_unless:review_flag,1', 'required'],
                    'inspection_time' => ['exclude_unless:review_flag,1', 'required'],
                    'inspection_place' => ['exclude_unless:review_flag,1', 'required'],
                    'remarks' => ['required', 'string', 'max:2000'],
                ], [
                    'review_flag.required' => 'Sila pilih status semakan.',
                    'inspection_date.required' => 'Tarikh diperlukan.',
                    'inspection_time.required' => 'Masa diperlukan.',
                    'inspection_place.required' => 'Lokasi diperlukan.',
                    'remarks.required' => 'Ulasan diperlukan.',
                ]);

                $applicationStatusCode = $request->input('review_flag') ? '4' : '1';

                $reviewFlag       = $request->input('review_flag') === '1';

                $reviewStatusFinal = $reviewFlag ? ApplicationLog::ACT_LENGKAP : ApplicationLog::ACT_TIDAK_LENGKAP;

                if ($request->review_flag === '1') {
                    $application->appointments()->create([
                        'appointment_type' => 'LPI_Marine',
                        'appointment_date' => $request->date('inspection_date'),
                        'appointment_time' => $request->input('inspection_time'),
                        'location' => $request->input('inspection_place'),
                        'created_by' => auth()->id(),
                    ]);
                }
            } elseif ($tab === 'RESIT BAYARAN') {

                $result = $this->processReceipts($request, $application);

                $applicationStatusCode = '11';
                $reviewStatusFinal = ApplicationLog::ACT_REKOD_RESIT;
            }

            $applicationStatusId = CodeMaster::where('type', 'application_status_flow')->where('code', $applicationStatusCode)->value('id');

            $application->update([
                'application_status_id' => $applicationStatusId,
                'updated_by' => auth()->id(),
            ]);

            $this->createApplicationLog(
                application: $applicationId,
                applicationStatusId: $applicationStatusId,
                remarks: $request->input('remarks') ?? null,
                reviewStatus: $reviewStatusFinal,
            );

            DB::commit();

            return to_route('PP-PVP-01.fad.index')->with('success', 'Berjaya disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Permohonan gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    public function storeInspection_Vessel(Request $request)
    {

        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        $data = $request->validate(
            [
                'registration_number_is_punch' => ['required', 'boolean'],
                'registration_number_is_paint' => ['required', 'boolean'],
                'registration_number_comment' => ['nullable', 'string', 'max:2000'],
                'length_udv' => ['required', 'numeric', 'min:0'],
                'width_udv' => ['required', 'numeric', 'min:0'],
                'depth_udv' => ['required', 'numeric', 'min:0'],
                'grt_total' => ['required', 'numeric', 'min:0'],
                'vessel_picture_overall_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_left_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_right_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ],
            [
                'vessel_picture_overall_path.required' => 'Sila muat naik gambar keseluruhan vesel.',
                'grt_total.required' => 'Sila masukkan semula nilai UDV.',
            ]
        );

        [$inspection, $lpi] = $this->ensureParents($application->id, 'LPI');

        $folder = 'inspection/lpi';
        $overallMeta = $this->saveUpload($request, 'vessel_picture_overall_path', $folder);
        $leftMeta = $this->saveUpload($request, 'vessel_picture_left_path', $folder);
        $rightMeta = $this->saveUpload($request, 'vessel_picture_right_path', $folder);

        try {
            DB::transaction(function () use ($data, $lpi, $overallMeta, $leftMeta, $rightMeta) {
                LpiVessel::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    [
                        'registration_number_is_punch' => $data['registration_number_is_punch'],
                        'registration_number_is_paint' => $data['registration_number_is_paint'],
                        'registration_number_comment' => $data['registration_number_comment'] ?? null,
                        'length_udv' => $data['length_udv'],
                        'width_udv' => $data['width_udv'],
                        'depth_udv' => $data['depth_udv'],
                        'grt_total' => $data['grt_total'],
                        'vessel_picture_overall_path' => $overallMeta['path'] ?? null,
                        'vessel_picture_left_path' => $leftMeta['path'] ?? null,
                        'vessel_picture_right_path' => $rightMeta['path'] ?? null,
                    ]
                );
            });

            return back()->with('success', 'Maklumat vesel berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$overallMeta, $leftMeta, $rightMeta] as $m) {
                if (!empty($m['path'])) {
                    Storage::disk('public')->delete($m['path']);
                }
            }
            return back()->withInput()->with('error', 'Gagal menyimpan vesel. ' . $e->getMessage());
        }
    }

    public function storeInspection_Engine(Request $request)
    {

        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        $modeRaw = $request->input('current_tab'); // e.g. FULL_LPI or HALF
        $isFull = strtoupper($modeRaw) === 'FULL_LPI';
        try {
            // ------------------ 1) Validation ------------------
            $baseRules = [
                'engine_brand' => ['required', 'max:100'],
                'engine_model' => ['required', 'max:150'],
                'engine_has_turbo' => ['required'],
                'turbo_hp' => ['required'],
                'engine_no' => ['required', 'max:150'],

                'has_pev' => ['nullable'],
                'pev_no' => ['required_if:has_pev,1', 'nullable', 'max:150'],

                'engine_picture_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'engine_no_picture_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'pev_no_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'turbo_picture_path' => ['required_if:engine_has_turbo,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'generator_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ];

            $fullOnlyRules = [
                'engine_brand_additional' => ['sometimes', 'required', 'max:100'],
                'engine_model_additional' => ['sometimes', 'required', 'max:150'],
                'engine_has_turbo_additional' => ['sometimes', 'required'],
                'turbo_hp_additional' => ['sometimes', 'required'],
                'engine_no_additional' => ['sometimes', 'required', 'max:150'],
                'has_pev_additional' => ['nullable'],
                'pev_no_additional' => ['required_if:has_pev_additional,1', 'nullable', 'max:150'],

                'engine_picture_path_additional' => ['sometimes', 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'engine_no_picture_path_additional' => ['sometimes', 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'pev_no_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'turbo_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'generator_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ];

            $rules = $isFull ? ($baseRules + $fullOnlyRules) : $baseRules;

            $data = $request->validate($rules);

            // ------------------ 2) Parents ------------------
            [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

            // ------------------ 3) Uploads ------------------
            $folder = 'inspection/lpi';

            $baseFiles = [
                'engine_picture_path',
                'engine_no_picture_path',
                'pev_no_picture_path',
                'turbo_picture_path',
                'generator_picture_path',
            ];
            $fullFiles = [
                'engine_picture_path_additional',
                'engine_no_picture_path_additional',
                'pev_no_picture_path_additional',
                'turbo_picture_path_additional',
                'generator_picture_path_additional',
            ];

            $fileKeys = $isFull ? array_merge($baseFiles, $fullFiles) : $baseFiles;

            $uploaded = [];
            foreach ($fileKeys as $k) {
                $meta = $this->saveUpload($request, $k, $folder); // ['path' => ...] or null
                if (!empty($meta['path'])) {
                    $uploaded[$k] = $meta['path'];
                }
            }

            // ------------------ 4) Payload ------------------
            $payload = [
                'engine_brand' => $data['engine_brand'],
                'engine_model' => $data['engine_model'],
                'engine_has_turbo' => $data['engine_has_turbo'] === '1',
                'turbo_hp' => $data['turbo_hp'],
                'engine_no' => $data['engine_no'],

                'has_pev' => array_key_exists('has_pev', $data) ? ($data['has_pev'] === '1') : null,
                'pev_no' => $data['pev_no'] ?? null,

                'updated_by' => auth()->id(),
                'created_by' => auth()->id(),
            ];

            if ($isFull) {
                $payload += [
                    'engine_brand_additional' => $data['engine_brand_additional'] ?? null,
                    'engine_model_additional' => $data['engine_model_additional'] ?? null,
                    'engine_has_turbo_additional' => array_key_exists('engine_has_turbo_additional', $data) ? ($data['engine_has_turbo_additional'] === '1') : null,
                    'turbo_hp_additional' => $data['turbo_hp_additional'] ?? null,
                    'engine_no_additional' => $data['engine_no_additional'] ?? null,
                    'has_pev_additional' => array_key_exists('has_pev_additional', $data) ? ($data['has_pev_additional'] === '1') : null,
                    'pev_no_additional' => $data['pev_no_additional'] ?? null,

                ];
            }

            // ------------------ 5) Persist ------------------

            DB::transaction(function () use ($lpi, $payload, $uploaded) {
                $test = LpiEngine::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    array_merge($payload, $uploaded)
                );
            });

            return back()->with('success', 'Maklumat enjin berjaya disimpan.');
        } catch (\Throwable $e) {
            // cleanup uploads on failure
            foreach ($uploaded as $path) {
                Storage::disk('public')->delete($path);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan maklumat enjin. ' . $e->getMessage());
        }
    }

    // public function storeInspection_Equipment(Request $request)
    // {

    //     $applicationId = $request->query('application_id');

    //     Application::query()->findOrFail($applicationId);

    //     $data = $request->validate([
    //         'main_equipment_id' => ['required'],
    //         'additional_equipment_id' => ['sometimes', 'required', 'string'],
    //         'ada_item' => ['required'],

    //         // Only when ada_item = ya, rows are required
    //         'kumpulan_peralatan' => ['required_if:ada_item,ya', 'array'],
    //         'kumpulan_peralatan.*' => ['nullable', 'integer'],
    //         'nama_peralatan' => ['required_if:ada_item,ya', 'array'],
    //         'nama_peralatan.*' => ['nullable', 'integer'],
    //         'kuantiti' => ['required_if:ada_item,ya', 'array'],
    //         'kuantiti.*' => ['nullable', 'integer', 'min:0'],
    //         'catatan' => ['nullable', 'array'],
    //         'catatan.*' => ['nullable', 'string', 'max:2000'],
    //     ], [
    //         'main_equipment_id.required' => 'Sila pilih peralatan utama.',
    //         'additional_equipment_id.required' => 'Sila pilih peralatan tambahan.',
    //         'kumpulan_peralatan.required_if' => 'Sila isi senarai peralatan.',
    //         'nama_peralatan.required_if' => 'Sila isi senarai peralatan.',
    //         'kuantiti.required_if' => 'Sila isi senarai peralatan.',
    //     ]);

    //     [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

    //     // Build detail rows (skip empty lines)
    //     $rows = [];
    //     if (($data['ada_item'] ?? 'tidak') === 'ya') {
    //         $groups = $data['kumpulan_peralatan'] ?? [];
    //         $names = $data['nama_peralatan'] ?? [];
    //         $qtys = $data['kuantiti'] ?? [];
    //         $notes = $data['catatan'] ?? [];

    //         $count = max(count($groups), count($names), count($qtys), count($notes));
    //         for ($i = 0; $i < $count; $i++) {
    //             $groupId = $groups[$i] ?? null;
    //             $equipId = $names[$i] ?? null;
    //             $qty = $qtys[$i] ?? null;
    //             $note = $notes[$i] ?? null;

    //             // keep a row only if there is a selected equipment or non-null quantity
    //             if (empty($equipId) && is_null($qty)) {
    //                 continue;
    //             }

    //             $rows[] = [
    //                 'id' => Str::uuid(),
    //                 'lpi_inspection_id' => $lpi->id,
    //                 'group_id' => $groupId ?: null,
    //                 'equipment_id' => $equipId ?: null,
    //                 'quantity' => is_null($qty) ? null : (int) $qty,
    //                 'note' => $note,
    //                 'created_by' => auth()->id(),
    //                 'updated_by' => auth()->id(),
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ];
    //         }
    //     }

    //     DB::transaction(function () use ($data, $lpi, $rows) {
    //         // Header (1�1)
    //         LpiEquipment::updateOrCreate(
    //             ['lpi_inspection_id' => $lpi->id],
    //             [
    //                 'id' => Str::uuid(),
    //                 'main_equipment_id' => $data['main_equipment_id'],
    //                 'additional_equipment_id' => $data['additional_equipment_id'] ?? null,
    //                 'created_by' => auth()->id(),
    //                 'updated_by' => auth()->id(),
    //             ]
    //         );

    //         // Replace details atomically
    //         LpiEquipmentItem::where('lpi_inspection_id', $lpi->id)->delete();
    //         if (!empty($rows)) {
    //             LpiEquipmentItem::insert($rows);
    //         }
    //     });

    //     return back()->with('success', 'Maklumat peralatan berjaya disimpan.');
    // }

    public function storeInspection_Equipment(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);
        try {
            $data = $request->validate([
                'main_equipment_id'       => ['required', 'string'],
                'additional_equipment_id' => ['sometimes', 'nullable', 'string'],
                'ada_item'                => ['required', 'in:ya,tidak'],

                // only when ada_item = ya
                'kumpulan_peralatan'      => ['required_if:ada_item,ya', 'array'],
                'kumpulan_peralatan.*'    => ['nullable', 'string'],
                'nama_peralatan'          => ['required_if:ada_item,ya', 'array'],
                'nama_peralatan.*'        => ['nullable', 'string'],
                'kuantiti'                => ['required_if:ada_item,ya', 'array'],
                'kuantiti.*'              => ['nullable', 'integer', 'min:0'],
                'catatan'                 => ['nullable', 'array'],
                'catatan.*'               => ['nullable', 'max:2000'],
            ], [
                'main_equipment_id.required'       => 'Sila pilih peralatan utama.',
                'additional_equipment_id.required' => 'Sila pilih peralatan tambahan.',
                'kumpulan_peralatan.required_if'   => 'Sila isi senarai peralatan.',
                'nama_peralatan.required_if'       => 'Sila isi senarai peralatan.',
                'kuantiti.required_if'             => 'Sila isi senarai peralatan.',
            ]);

            [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

            // Build detail rows (skip empty lines)
            $rows = [];
            if (($data['ada_item'] ?? 'tidak') === 'ya') {
                $groups = $data['kumpulan_peralatan'] ?? [];
                $names  = $data['nama_peralatan'] ?? [];
                $qtys   = $data['kuantiti'] ?? [];
                $notes  = $data['catatan'] ?? [];

                $count = max(count($groups), count($names), count($qtys), count($notes));

                for ($i = 0; $i < $count; $i++) {
                    $groupId = $groups[$i] ?? null;
                    $equipId = $names[$i] ?? null;
                    $qty     = $qtys[$i] ?? null;
                    $note    = $notes[$i] ?? null;

                    // keep row only if equipment selected or qty provided
                    if (empty($equipId) && is_null($qty)) {
                        continue;
                    }

                    $rows[] = [
                        'id'                => Str::uuid(),
                        'lpi_inspection_id' => $lpi->id,
                        'group_id'          => $groupId ?: null,
                        'equipment_id'      => $equipId ?: null,
                        'quantity'          => is_null($qty) ? null : (int) $qty,
                        'note'              => $note,
                        'created_by'        => auth()->id(),
                        'updated_by'        => auth()->id(),
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }
            }

            DB::transaction(function () use ($data, $lpi, $rows) {

                // ===== Header (1–1) =====
                $header = LpiEquipment::where('lpi_inspection_id', $lpi->id)->first();

                if ($header) {
                    // UPDATE ONLY (do not touch id/created_by)
                    $header->update([
                        'main_equipment_id'       => $data['main_equipment_id'],
                        'additional_equipment_id' => $data['additional_equipment_id'] ?? null,
                        'updated_by'              => auth()->id(),
                    ]);
                } else {
                    // CREATE
                    LpiEquipment::create([
                        'id'                      => Str::uuid(),
                        'lpi_inspection_id'       => $lpi->id,
                        'main_equipment_id'       => $data['main_equipment_id'],
                        'additional_equipment_id' => $data['additional_equipment_id'] ?? null,
                        'created_by'              => auth()->id(),
                        'updated_by'              => auth()->id(),
                    ]);
                }

                // ===== Detail rows (replace atomically) =====
                LpiEquipmentItem::where('lpi_inspection_id', $lpi->id)->delete();

                if (!empty($rows)) {
                    LpiEquipmentItem::insert($rows);
                }
            });

            return back()->with('success', 'Maklumat peralatan berjaya disimpan.');
        } catch (\Throwable $e) {
            Log::error('storeInspection_Equipment failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan maklumat peralatan. Sila cuba lagi.');
        }
    }

    // public function storeInspection_Navigation(Request $request)
    // {
    //     $applicationId = $request->query('application_id');
    //     Application::query()->findOrFail($applicationId);

    //     $data = $request->validate([
    //         'shipping_lights_status' => ['required', 'in:0,1'],
    //         'shipping_lights_quantity' => ['nullable', 'integer', 'min:0'],
    //         'shipping_lights_condition' => ['nullable', 'in:0,1'],
    //         'gps_status' => ['nullable', 'in:0,1'],
    //         'gps_quantity' => ['nullable', 'integer', 'min:0'],
    //         'gps_condition' => ['nullable', 'in:0,1'],
    //         'shipping_lights_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //     ]);

    //     [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

    //     $pic = $this->saveUpload($request, 'shipping_lights_picture_path', 'inspection/lpi');

    //     try {
    //         DB::transaction(function () use ($data, $lpi, $pic) {
    //             LpiNavigationEquipment::updateOrCreate(
    //                 ['lpi_inspection_id' => $lpi->id],
    //                 [
    //                     'id' => Str::uuid(),
    //                     'shipping_lights_status' => (int) $data['shipping_lights_status'] === '1',
    //                     'shipping_lights_quantity' => $data['shipping_lights_quantity'] ?? null,
    //                     'shipping_lights_condition' => isset($data['shipping_lights_condition']) ? ((int) $data['shipping_lights_condition'] === '1') : null,
    //                     'gps_status' => isset($data['gps_status']) ? ((int) $data['gps_status'] === '1') : null,
    //                     'gps_quantity' => $data['gps_quantity'] ?? null,
    //                     'gps_condition' => isset($data['gps_condition']) ? ((int) $data['gps_condition'] === '1') : null,
    //                     'shipping_lights_picture_path' => $pic['path'] ?? null,
    //                     'created_by' => auth()->id(),
    //                     'updated_by' => auth()->id(),
    //                 ]
    //             );
    //         });

    //         return back()->with('success', 'Maklumat peralatan pelayaran berjaya disimpan.');
    //     } catch (\Throwable $e) {
    //         if (!empty($pic['path'])) {
    //             Storage::disk('public')->delete($pic['path']);
    //         }
    //         return back()->withInput()->with('error', 'Gagal menyimpan peralatan pelayaran. ' . $e->getMessage());
    //     }
    // }

    public function storeInspection_Navigation(Request $request)
    {
        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        $modeRaw = $request->input('current_tab');           // e.g. FULL_LPI or HALF
        $isFull = strtoupper($modeRaw) === 'FULL_LPI';
        try {
            // 1) Validation
            $baseRules = [
                // Shipping lights
                'shipping_lights_status' => ['required', 'in:0,1'],
                'shipping_lights_quantity' => ['nullable', 'integer', 'min:0'],
                'shipping_lights_condition' => ['nullable', 'in:0,1'],
                'shipping_lights_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

                // EMS/CCTV
                'ems_status' => ['nullable', 'in:0,1'],
                'ems_quantity' => ['nullable', 'integer', 'min:0'],
                'ems_condition' => ['nullable', 'in:0,1'],
                'ems_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

                // MTU
                'mtu_status' => ['nullable', 'in:0,1'],
                'mtu_serial_no' => ['nullable', 'string', 'max:100'],
                'mtu_active' => ['nullable', 'in:0,1'],
                'mtu_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

                // AIS
                'ais_status' => ['nullable', 'in:0,1'],
                'ais_serial_no' => ['nullable', 'string', 'max:100'],
                'ais_active' => ['nullable', 'in:0,1'],
                'ais_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

                // GPS
                'gps_status' => ['nullable', 'in:0,1'],
                'gps_serial_no' => ['nullable', 'string', 'max:100'],
                'gps_condition' => ['nullable', 'in:0,1'],
            ];

            // In FULL_LPI: enforce pictures & serials when device is present
            $fullOnlyRules = [
                'mtu_picture_path' => ['required_if:mtu_status,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'mtu_serial_no' => ['required_if:mtu_status,1', 'nullable', 'string', 'max:100'],

                'ais_picture_path' => ['required_if:ais_status,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'ais_serial_no' => ['required_if:ais_status,1', 'nullable', 'string', 'max:100'],
            ];

            $rules = $isFull ? ($baseRules + $fullOnlyRules) : $baseRules;
            $data = $request->validate($rules);

            // 2) Ensure parents
            [$inspection, $lpi] = $this->ensureParents($application->id, 'LPI');

            // 3) Upload files
            $folder = 'inspection/lpi';
            $fileKeys = [
                'shipping_lights_picture_path',
                'ems_picture_path',
                'mtu_picture_path',
                'ais_picture_path',
            ];

            $uploaded = [];
            foreach ($fileKeys as $key) {
                $meta = $this->saveUpload($request, $key, $folder); // returns ['path' => ...] or null
                if (!empty($meta['path'])) {
                    $uploaded[$key] = $meta['path'];
                }
            }

            // 4) Build payload (cast to correct types; use isset() as requested)
            $payload = [
                // Shipping lights
                'shipping_lights_status' => isset($data['shipping_lights_status']) ? ($data['shipping_lights_status'] === '1') : null,
                'shipping_lights_quantity' => $data['shipping_lights_quantity'] ?? null,
                'shipping_lights_condition' => isset($data['shipping_lights_condition']) ? ($data['shipping_lights_condition'] === '1') : null,

                // EMS/CCTV
                'ems_status' => isset($data['ems_status']) ? ($data['ems_status'] === '1') : null,
                'ems_quantity' => $data['ems_quantity'] ?? null,
                'ems_condition' => isset($data['ems_condition']) ? ($data['ems_condition'] === '1') : null,

                // MTU
                'mtu_status' => isset($data['mtu_status']) ? ($data['mtu_status'] === '1') : null,
                'mtu_serial_no' => $data['mtu_serial_no'] ?? null,
                'mtu_active' => isset($data['mtu_active']) ? ($data['mtu_active'] === '1') : null,

                // AIS
                'ais_status' => isset($data['ais_status']) ? ($data['ais_status'] === '1') : null,
                'ais_serial_no' => $data['ais_serial_no'] ?? null,
                'ais_active' => isset($data['ais_active']) ? ($data['ais_active'] === '1') : null,

                // GPS
                'gps_status' => isset($data['gps_status']) ? ($data['gps_status'] === '1') : null,
                'gps_serial_no' => $data['gps_serial_no'] ?? null,
                'gps_condition' => isset($data['gps_condition']) ? ($data['gps_condition'] === '1') : null,

                'updated_by' => auth()->id(),
            ];

            // 5) Persist

            DB::transaction(function () use ($lpi, $payload, $uploaded) {
                LpiNavigationEquipment::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    array_merge($payload, $uploaded)
                );
            });

            return back()->with('success', 'Maklumat peralatan pelayaran berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ($uploaded as $path) {
                Storage::disk('public')->delete($path);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan peralatan pelayaran. ' . $e->getMessage());
        }
    }

    // public function storeInspection_Safety(Request $request)
    // {

    //     $applicationId = $request->query('application_id');
    //     Application::query()->findOrFail($applicationId);

    //     $data = $request->validate([
    //         'jacket_status' => ['nullable', 'in:0,1'],
    //         'jacket_quantity' => ['nullable', 'integer', 'min:0'],
    //         'jacket_condition' => ['nullable', 'in:0,1'],

    //         'bouya_status' => ['nullable', 'in:0,1'],
    //         'bouya_quantity' => ['nullable', 'integer', 'min:0'],
    //         'bouya_condition' => ['nullable', 'in:0,1'],

    //         'fire_extinguisher_status' => ['nullable', 'in:0,1'],
    //         'fire_extinguisher_quantity' => ['nullable', 'integer', 'min:0'],
    //         'fire_extinguisher_condition' => ['nullable', 'in:0,1'],

    //         'wireless_radio_status' => ['nullable', 'in:0,1'],
    //         'wireless_radio_quantity' => ['nullable', 'integer', 'min:0'],
    //         'wireless_radio_condition' => ['nullable', 'in:0,1'],

    //         'jacket_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //         'fire_extinguisher_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //     ]);

    //     [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

    //     $folder = 'inspection/lpi';
    //     $jacketPic = $this->saveUpload($request, 'jacket_picture_path', $folder);
    //     $extPic = $this->saveUpload($request, 'fire_extinguisher_picture_path', $folder);

    //     try {
    //         DB::transaction(function () use ($data, $lpi, $jacketPic, $extPic) {
    //             $toBool = fn($v) => is_null($v) ? null : ($v === '1');

    //             LpiSafetyEquipment::updateOrCreate(
    //                 ['lpi_inspection_id' => $lpi->id],
    //                 [

    //                     'jacket_status' => $toBool($data['jacket_status'] ?? null),
    //                     'jacket_quantity' => $data['jacket_quantity'] ?? null,
    //                     'jacket_condition' => $toBool($data['jacket_condition'] ?? null),

    //                     'bouya_status' => $toBool($data['bouya_status'] ?? null),
    //                     'bouya_quantity' => $data['bouya_quantity'] ?? null,
    //                     'bouya_condition' => $toBool($data['bouya_condition'] ?? null),

    //                     'fire_extinguisher_status' => $toBool($data['fire_extinguisher_status'] ?? null),
    //                     'fire_extinguisher_quantity' => $data['fire_extinguisher_quantity'] ?? null,
    //                     'fire_extinguisher_condition' => $toBool($data['fire_extinguisher_condition'] ?? null),

    //                     'wireless_radio_status' => $toBool($data['wireless_radio_status'] ?? null),
    //                     'wireless_radio_quantity' => $data['wireless_radio_quantity'] ?? null,
    //                     'wireless_radio_condition' => $toBool($data['wireless_radio_condition'] ?? null),

    //                     'jacket_picture_path' => $jacketPic['path'] ?? null,
    //                     'fire_extinguisher_picture_path' => $extPic['path'] ?? null,

    //                     'created_by' => auth()->id(),
    //                     'updated_by' => auth()->id(),
    //                 ]
    //             );
    //         });

    //         return back()->with('success', 'Maklumat peralatan keselamatan berjaya disimpan.');
    //     } catch (\Throwable $e) {
    //         foreach ([$jacketPic, $extPic] as $m) {
    //             if (!empty($m['path']))
    //                 Storage::disk('public')->delete($m['path']);
    //         }
    //         return back()->withInput()->with('error', 'Gagal menyimpan peralatan keselamatan. ' . $e->getMessage());
    //     }
    // }

    public function storeInspection_Safety(Request $request)
    {
        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        $mode = $request->input('current_tab'); // FULL_LPI or HALF
        $isFull = strtoupper($mode) === 'FULL_LPI';
        try {
            $baseRules = [
                'jacket_status' => ['nullable', 'in:0,1'],
                'jacket_quantity' => ['nullable', 'integer', 'min:0'],
                'jacket_condition' => ['nullable', 'in:0,1'],

                'bouya_status' => ['nullable', 'in:0,1'],
                'bouya_quantity' => ['nullable', 'integer', 'min:0'],
                'bouya_condition' => ['nullable', 'in:0,1'],

                'fire_extinguisher_status' => ['nullable', 'in:0,1'],
                'fire_extinguisher_quantity' => ['nullable', 'integer', 'min:0'],
                'fire_extinguisher_condition' => ['nullable', 'in:0,1'],

                'wireless_radio_status' => ['nullable', 'in:0,1'],
                'wireless_radio_quantity' => ['nullable', 'integer', 'min:0'],
                'wireless_radio_condition' => ['nullable', 'in:0,1'],

                'jacket_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'fire_extinguisher_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'raft_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ];

            $fullOnlyRules = [
                'safety_raft' => ['nullable', 'in:0,1'],
                'safety_raft_quantity' => ['nullable', 'integer', 'min:0'],
                'safety_raft_condition' => ['nullable', 'in:0,1'],
            ];

            $rules = $isFull ? ($baseRules + $fullOnlyRules) : $baseRules;
            $data = $request->validate($rules);

            [$inspection, $lpi] = $this->ensureParents($application->id, 'LPI');

            $folder = 'inspection/lpi';
            $jacket = $this->saveUpload($request, 'jacket_picture_path', $folder);
            $ext = $this->saveUpload($request, 'fire_extinguisher_picture_path', $folder);
            $raft = $this->saveUpload($request, 'raft_picture_path', $folder);

            DB::transaction(function () use ($data, $lpi, $jacket, $ext, $raft) {
                LpiSafetyEquipment::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    [
                        'jacket_status' => isset($data['jacket_status']) ? ($data['jacket_status'] === 1) : null,
                        'jacket_quantity' => $data['jacket_quantity'] ?? null,
                        'jacket_condition' => isset($data['jacket_condition']) ? ($data['jacket_condition'] === 1) : null,

                        'bouya_status' => isset($data['bouya_status']) ? ($data['bouya_status'] === 1) : null,
                        'bouya_quantity' => $data['bouya_quantity'] ?? null,
                        'bouya_condition' => isset($data['bouya_condition']) ? ($data['bouya_condition'] === 1) : null,

                        'fire_extinguisher_status' => isset($data['fire_extinguisher_status']) ? ($data['fire_extinguisher_status'] === 1) : null,
                        'fire_extinguisher_quantity' => $data['fire_extinguisher_quantity'] ?? null,
                        'fire_extinguisher_condition' => isset($data['fire_extinguisher_condition']) ? ($data['fire_extinguisher_condition'] === 1) : null,

                        'wireless_radio_status' => isset($data['wireless_radio_status']) ? ($data['wireless_radio_status'] === 1) : null,
                        'wireless_radio_quantity' => $data['wireless_radio_quantity'] ?? null,
                        'wireless_radio_condition' => isset($data['wireless_radio_condition']) ? ($data['wireless_radio_condition'] === 1) : null,

                        'safety_raft' => isset($data['safety_raft']) ? ($data['safety_raft'] === 1) : null,
                        'safety_raft_quantity' => $data['safety_raft_quantity'] ?? null,
                        'safety_raft_condition' => isset($data['safety_raft_condition']) ? ($data['safety_raft_condition'] === 1) : null,

                        'jacket_picture_path' => $jacket['path'] ?? null,
                        'fire_extinguisher_picture_path' => $ext['path'] ?? null,
                        'raft_picture_path' => $raft['path'] ?? null,

                        'updated_by' => auth()->id(),
                    ] + ['created_by' => auth()->id()]
                );
            });

            return back()->with('success', 'Maklumat peralatan keselamatan berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$jacket, $ext, $raft] as $m) {
                if (!empty($m['path'])) {
                    Storage::disk('public')->delete($m['path']);
                }
            }
            return back()->withInput()->with('error', 'Gagal menyimpan peralatan keselamatan. ' . $e->getMessage());
        }
    }

    // public function storeInspection_FishingGear(Request $request)
    // {

    //     $applicationId = $request->query('application_id');
    //     Application::query()->findOrFail($applicationId);

    //     $data = $request->validate([
    //         'has_echo_sounder' => ['nullable', 'in:0,1'],
    //         'has_sonar' => ['nullable', 'in:0,1'],
    //         'has_net_hauler' => ['nullable', 'in:0,1'],
    //         'has_power_block' => ['nullable', 'in:0,1'],
    //         'fish_compartment_quantity' => ['nullable', 'integer', 'min:0'],
    //         'has_rsw' => ['nullable', 'in:0,1'],
    //     ]);

    //     [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

    //     $toBool = fn($v) => is_null($v) ? null : ($v === '1');

    //     try {
    //         DB::transaction(function () use ($data, $lpi, $toBool) {
    //             LpiFishingGear::updateOrCreate(
    //                 ['lpi_inspection_id' => $lpi->id],
    //                 [
    //                     'has_echo_sounder' => $toBool($data['has_echo_sounder'] ?? null),
    //                     'has_sonar' => $toBool($data['has_sonar'] ?? null),
    //                     'has_net_hauler' => $toBool($data['has_net_hauler'] ?? null),
    //                     'has_power_block' => $toBool($data['has_power_block'] ?? null),
    //                     'fish_compartment_quantity' => $data['fish_compartment_quantity'] ?? null,
    //                     'has_rsw' => $toBool($data['has_rsw'] ?? null),
    //                     'created_by' => auth()->id(),
    //                     'updated_by' => auth()->id(),
    //                 ]
    //             );
    //         });

    //         return back()->with('success', 'Kelengkapan menangkap ikan berjaya disimpan.');
    //     } catch (\Throwable $e) {
    //         return back()->withInput()->with('error', 'Gagal menyimpan kelengkapan menangkap ikan. ' . $e->getMessage());
    //     }
    // }

    public function storeInspection_FishingGear(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);

        try {
            $data = $request->validate([
                'has_echo_sounder' => ['nullable'],
                'has_sonar' => ['nullable'],
                'has_net_hauler' => ['nullable'],
                'has_power_block' => ['nullable'],
                'fish_compartment_quantity' => ['nullable'],
                'has_rsw' => ['nullable'],
            ]);

            [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

            $toBool = fn($v) => is_null($v) ? null : ($v === '1');

            DB::transaction(function () use ($data, $lpi, $toBool) {
                LpiFishingGear::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    [
                        'has_echo_sounder' => $toBool($data['has_echo_sounder'] ?? null),
                        'has_sonar' => $toBool($data['has_sonar'] ?? null),
                        'has_net_hauler' => $toBool($data['has_net_hauler'] ?? null),
                        'has_power_block' => $toBool($data['has_power_block'] ?? null),
                        'fish_compartment_quantity' => $data['fish_compartment_quantity'] ?? null,
                        'has_rsw' => $toBool($data['has_rsw'] ?? null),
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]
                );
            });

            return back()->with('success', 'Kelengkapan menangkap ikan berjaya disimpan.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan kelengkapan menangkap ikan. ' . $e->getMessage());
        }
    }

    // public function storeInspection_Detail(Request $request)
    // {

    //     $applicationId = $request->query('application_id');
    //     Application::query()->findOrFail($applicationId);

    //     $data = $request->validate([
    //         'keadaan_vesel' => ['required', 'in:baik,sederhana,buruk'],
    //         'ketulinan_vesel' => ['required', 'in:asal,bukanasal'],
    //         'jenis_kulit' => ['required', 'in:kayu,keluli,gentiankaca'],
    //         'jenis_vesel' => ['required', 'in:binabarutempatan,binabaruluar,terpakaitempatan,terpakailuar'],
    //         'tarikh_pemeriksaan' => ['required', 'date'],
    //         'lokasi' => ['required', 'string', 'max:255'],
    //         'borang_kehadiran' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //         'gambar_vesel_semak' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //         'gambar_pemeriksa_pemilik' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
    //     ]);

    //     [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

    //     $folder = 'inspection/lpi';
    //     $f1 = $this->saveUpload($request, 'borang_kehadiran', $folder);
    //     $f2 = $this->saveUpload($request, 'gambar_vesel_semak', $folder);
    //     $f3 = $this->saveUpload($request, 'gambar_pemeriksa_pemilik', $folder);

    //     try {
    //         DB::transaction(function () use ($data, $lpi, $f1, $f2, $f3) {
    //             $lpi->fill([
    //                 'vessel_condition' => $data['keadaan_vesel'],
    //                 'vessel_originality' => $data['ketulinan_vesel'],
    //                 'hull_type' => $data['jenis_kulit'],
    //                 'vessel_type' => $data['jenis_vesel'],
    //                 'inspection_date' => $data['tarikh_pemeriksaan'],
    //                 'location' => $data['lokasi'],
    //                 'attandane_form' => $f1['path'] ?? $lpi->attandane_form,
    //                 'vessel_picture' => $f2['path'] ?? $lpi->vessel_picture,
    //                 'owner_inspector_picture' => $f3['path'] ?? $lpi->owner_inspector_picture,
    //                 'updated_by' => auth()->id(),
    //             ])->save();
    //         });

    //         return back()->with('success', 'Butiran pemeriksaan berjaya disimpan.');
    //     } catch (\Throwable $e) {
    //         foreach ([$f1, $f2, $f3] as $m) {
    //             if (!empty($m['path']))
    //                 Storage::disk('public')->delete($m['path']);
    //         }
    //         return back()->withInput()->with('error', 'Gagal menyimpan butiran pemeriksaan. ' . $e->getMessage());
    //     }
    // }

    public function storeInspection_Detail(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);
        try {
            $data = $request->validate(rules: [
                'keadaan_pemilik' => ['nullable', 'string', 'max:50'],
                'keadaan_vesel' => ['required', 'in:baik,sederhana,buruk'],
                'ketulinan_vesel' => ['required', 'in:asal,bukanasal'],
                'jenis_kulit' => ['required', 'in:kayu,keluli,gentiankaca'],
                'jenis_vesel' => ['required', 'in:binabarutempatan,binabaruluar,terpakaitempatan,terpakailuar'],
                'tarikh_pemeriksaan' => ['required', 'date'],
                'lokasi' => ['required', 'max:255'],
                'borang_kehadiran' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'gambar_vesel_semak' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'gambar_pemeriksa_pemilik' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            ]);

            [$inspection, $lpi] = $this->ensureParents($applicationId, 'LPI');

            $folder = 'inspection/lpi';
            $f1 = $this->saveUpload($request, 'borang_kehadiran', $folder);
            $f2 = $this->saveUpload($request, 'gambar_vesel_semak', $folder);
            $f3 = $this->saveUpload($request, 'gambar_pemeriksa_pemilik', $folder);

            DB::transaction(function () use ($data, $lpi, $f1, $f2, $f3) {
                $lpi->fill([
                    'owner_health' => $data['keadaan_pemilik'],
                    'vessel_condition' => $data['keadaan_vesel'],
                    'vessel_originality' => $data['ketulinan_vesel'],
                    'hull_type' => $data['jenis_kulit'],
                    'vessel_type' => $data['jenis_vesel'],
                    'inspection_date' => $data['tarikh_pemeriksaan'],
                    'location' => $data['lokasi'],
                    'attandane_form' => $f1['path'] ?? $lpi->attandane_form,
                    'vessel_picture' => $f2['path'] ?? $lpi->vessel_picture,
                    'owner_inspector_picture' => $f3['path'] ?? $lpi->owner_inspector_picture,
                    'updated_by' => auth()->id(),
                ])->save();
            });

            return back()->with('success', 'Butiran pemeriksaan berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$f1, $f2, $f3] as $m) {
                if (!empty($m['path']))
                    Storage::disk('public')->delete($m['path']);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan butiran pemeriksaan. ' . $e->getMessage());
        }
    }

    // public function finalizeInspectionLPI(Request $request)
    // {
    //     $applicationId = $request->query('application_id');
    //     $application = Application::query()->findOrFail($applicationId);

    //     [$inspection, $lpi] = $this->ensureParents($application->id, 'LPI');

    //     $checks = [
    //         'vessel' => fn() => LpiVessel::where('lpi_inspection_id', $lpi->id)->exists(),
    //         'engine' => fn() => LpiEngine::where('lpi_inspection_id', $lpi->id)->exists(),
    //         'navigation' => fn() => LpiNavigationEquipment::where('lpi_inspection_id', $lpi->id)->exists(),
    //         'safety' => fn() => LpiSafetyEquipment::where('lpi_inspection_id', $lpi->id)->exists(),
    //         'fishing_gear' => fn() => LpiFishingGear::where('lpi_inspection_id', $lpi->id)->exists(),
    //         'details' => fn() => !empty($lpi->inspection_date) && !empty($lpi->location),
    //     ];

    //     $missing = [];
    //     foreach ($checks as $key => $fn) {
    //         if (!$fn())
    //             $missing[] = $key;
    //     }

    //     if (!empty($missing)) {
    //         return back()->withInput()->with([
    //             'error' => 'Tidak boleh hantar. Sila lengkapkan tab berikut: ' . implode(', ', $missing),
    //             'lpi_missing_tabs' => $missing,
    //         ]);
    //     }

    //     try {
    //         DB::transaction(function () use ($request, $application, $applicationId) {

    //             $applicationStatusCode = '6';
    //             $applicationStatusId = CodeMaster::where('type', 'application_status_flow')
    //                 ->where('code', $applicationStatusCode)
    //                 ->value('id');

    //             $application->update([
    //                 'application_status_id' => $applicationStatusId,
    //                 'updated_by' => auth()->id(),
    //             ]);

    //             $this->createApplicationLog(
    //                 application: $applicationId,
    //                 applicationStatusId: $applicationStatusId,
    //                 remarks: $request->remarks,
    //                 reviewStatus: null,
    //             );
    //         });

    //         return to_route('PP-PVP-01.fad.index')->with('Pemeriksaan LPI lengkap dan dihantar.');
    //     } catch (\Throwable $e) {
    //         return back()->withInput()->with('error', 'Gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
    //     }
    // }

    public function finalizeInspectionLPI(Request $request)
    {
        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        $inspection = Inspection::where('application_id', $application->id)
            ->where('type', 'LPI')
            ->first();

        $sarawakId = CodeMaster::where('type', 'state')->where('code', '13')->value('id');

        $lpiInspection = $inspection->lpiInspection;

        $vessel = $application->vessel;

        [$inspection, $lpi] = $this->ensureParents($application->id, 'LPI');

        $checks = [
            'vessel' => fn() => LpiVessel::where('lpi_inspection_id', $lpi->id)->exists(),
            'engine' => fn() => LpiEngine::where('lpi_inspection_id', $lpi->id)->exists(),
            'navigation' => fn() => LpiNavigationEquipment::where('lpi_inspection_id', $lpi->id)->exists(),
            'safety' => fn() => LpiSafetyEquipment::where('lpi_inspection_id', $lpi->id)->exists(),
            'fishing_gear' => fn() => LpiFishingGear::where('lpi_inspection_id', $lpi->id)->exists(),
            'details' => fn() => !empty($lpi->inspection_date) && !empty($lpi->location),
        ];

        $missing = [];
        foreach ($checks as $key => $fn) {
            if (!$fn())
                $missing[] = $key;
        }

        if (!empty($missing)) {
            return back()->withInput()->with([
                'error' => 'Tidak boleh hantar. Sila lengkapkan tab berikut: ' . implode(', ', $missing),
                'lpi_missing_tabs' => $missing,
            ]);
        }
        try {
            DB::transaction(function () use ($request, $application, $applicationId, $lpiInspection, $vessel) {

                $applicationStatusCode = '6';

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

            return to_route('PP-PVP-01.fad.index')->with('success', 'Pemeriksaan LPI lengkap dan dihantar.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    private function ensureParents($applicationId, string $type): array
    {

        $application = Application::where('id', $applicationId)->latest()->first();

        $inspection = Inspection::firstOrCreate(
            ['application_id' => $applicationId, 'type' => $type, 'vessel_id' => $application->vessel_id],
            ['created_by' => auth()->id()]
        );

        $lpi = LpiInspection::firstOrCreate(
            ['inspection_id' => $inspection->id],
            ['created_by' => auth()->id()]
        );

        return [$inspection, $lpi];
    }

    private function saveUpload(Request $request, string $field, string $baseDir): ?array
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $originalName = $file->getClientOriginalName();
        $base = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) ?: 'document';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = "{$base}_" . now()->format('Ymd_His') . ".{$ext}";

        $storedPath = $file->storeAs($baseDir, $filename, 'public');

        return [
            'path' => $storedPath,
            'original_name' => $originalName,
            'filename' => $filename,
            'url' => Storage::disk('public')->url($storedPath),
        ];
    }

    private function processReceipts(Request $request, Application $application): array
    {
        $data = $request->validate([
            'receipts' => ['required', 'array', 'min:1'],
            'receipts.*.id' => ['nullable', 'uuid'],
            'receipts.*.no' => ['required', 'string', 'max:100'],
            'receipts.*.date' => ['required', 'date'],
            'receipts.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],

            'receipts.*.items' => ['required', 'array', 'min:1'],
            'receipts.*.items.*.desc' => ['required', 'string', 'max:255'],
            'receipts.*.items.*.amount' => ['required', 'numeric', 'min:0'],

        ], [
            'receipts.required' => 'Sila tambah sekurang-kurangnya satu resit.',
            'receipts.*.no.required' => 'No. resit diperlukan.',
            'receipts.*.date.required' => 'Tarikh resit diperlukan.',
            'receipts.*.items.required' => 'Sila tambah sekurang-kurangnya satu item.',
            'receipts.*.items.*.desc.required' => 'Perihal item diperlukan.',
            'receipts.*.items.*.amount.required' => 'Amaun item diperlukan.',

        ]);

        $keptIds = [];
        $grandTotal = 0.0;

        foreach ($data['receipts'] as $idx => $rcp) {
            // Upsert header
            $receipt = !empty($rcp['id'])
                ? ApplicationReceipt::firstOrNew([
                    'id' => $rcp['id'],
                    'application_id' => $application->id,
                ])
                : new ApplicationReceipt([
                    'id' => Str::uuid(),
                    'application_id' => $application->id,
                    'created_by' => auth()->id(),
                ]);

            $receipt->receipt_no = $rcp['no'];
            $receipt->receipt_date = $rcp['date'] ?? null;
            $receipt->updated_by = auth()->id();

            // Optional file
            if ($request->hasFile("receipts.$idx.file")) {
                $file = $request->file("receipts.$idx.file");
                $path = $file->store("applications/{$application->id}/receipts", 'public');
                $receipt->attachment_path = $path;
            }

            $receipt->save();

            // Replace items
            ApplicationReceiptItem::where('application_receipt_id', $receipt->id)->delete();

            $total = 0.0;
            foreach ($rcp['items'] as $it) {
                $amount = (float) $it['amount'];
                $total += $amount;

                ApplicationReceiptItem::create([
                    'id' => Str::uuid(),
                    'application_receipt_id' => $receipt->id,
                    'description' => $it['desc'],
                    'amount' => $amount,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }

            $receipt->total_amount = $total;
            $receipt->save();

            $keptIds[] = $receipt->id;
            $grandTotal += $total;
        }

        // Prune removed receipts
        if (!empty($keptIds)) {
            ApplicationReceipt::where('application_id', $application->id)
                ->whereNotIn('id', $keptIds)
                ->delete();
        }

        return [
            'kept_ids' => $keptIds,
            'grand_total' => $grandTotal,

        ];
    }
}
