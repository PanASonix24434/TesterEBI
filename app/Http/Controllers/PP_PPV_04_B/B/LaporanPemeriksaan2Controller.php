<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\FishingEquipmentLpi;
use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\Ppv04bInspectionLpi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Throwable;


class LaporanPemeriksaan2Controller extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    private const TAB_DATA_FIELDS = [
        'vesel' => [
            'width_marker_nail',
            'width_marker_nail_comment',
            'pilot_house_paint_true',
            'pilot_house_paint_bright',
            'pilot_house_has_zone_code',
            'pilot_house_alphabet',
            'pilot_house_on_roof',
            'pilot_house_comment',
            'iron_hammer_marker',
            'iron_hammer_alphabet',
            'iron_hammer_comment',
            'registration_number_is_punch',
            'registration_number_is_paint',
            'registration_number_comment',
            'has_qr_code',
            'qr_code_is_working',
            'qr_picture_comment',
            'has_white_stripes',
            'white_stripes_is_bright',
            'net_drum_quantity',
            'pukat_tunda_comment',
            'length_udv',
            'width_udv',
            'depth_udv',
            'grt_total',
            'ugv_a',
            'ugv_b',
            'ugv_c',
            'ugv_d',
            'ugv_e',
            'ugv_f',
            'tinplate',
            'tinplate_no',
            'gt_total',
        ],
        'enjin' => [
            'engine_brand',
            'engine_model',
            'engine_has_turbo',
            'turbo_hp',
            'engine_no',
            'has_pev',
            'pev_no',
            'engine_brand_additional',
            'engine_model_additional',
            'engine_has_turbo_additional',
            'turbo_hp_additional',
            'engine_no_additional',
            'has_pev_additional',
            'pev_no_additional',
            'has_generator',
            'generator_units',
            'generators',
        ],
        'peralatan' => [
            'main_equipment_id',
            'additional_equipment_id',
            'equipment_marker',
            'ada_item',
            'equipment_items',
        ],
        'pelayaran' => [
            'shipping_lights_status',
            'shipping_lights_quantity',
            'shipping_lights_condition',
            'mtu_status',
            'mtu_quantity',
            'mtu_condition',
            'ais_status',
            'ais_quantity',
            'ais_condition',
            'gps_status',
            'gps_quantity',
            'gps_condition',
            'mtu_no',
            'ais_no',
            'ems_status',
            'ems_quantity',
            'ems_condition',
        ],
        'keselamatan' => [
            'jacket_status',
            'jacket_quantity',
            'jacket_condition',
            'bouya_status',
            'bouya_quantity',
            'bouya_condition',
            'fire_extinguisher_status',
            'fire_extinguisher_quantity',
            'fire_extinguisher_condition',
            'wireless_radio_status',
            'wireless_radio_quantity',
            'wireless_radio_condition',
            'safety_raft_status',
            'safety_raft_quantity',
            'safety_raft_condition',
        ],
        'kelengkapan' => [
            'has_echo_sounder',
            'has_sonar',
            'has_net_hauler',
            'has_power_block',
            'has_rsw',
            'fish_compartment_quantity',
        ],
        'pemeriksaan' => [
            'keadaan_vesel',
            'ketulinan_vesel',
            'jenis_kulit',
            'jenis_vesel',
            'tarikh_pemeriksaan',
            'lokasi',
        ],
    ];

    private const TAB_FILE_FIELDS = [
        'vesel' => [
            'qr_picture_path',
            'vessel_picture_left_path',
            'vessel_picture_right_path',
            'vessel_picture_front_path',
            'vessel_picture_back_path',
            'vessel_picture_overall_path',
            'tinplate_path',
        ],
        'enjin' => [
            'engine_picture_path',
            'engine_no_picture_path',
            'pev_no_picture_comment',
            'turbo_picture_path',
            'generator_picture_path',
            'engine_picture_path_additional',
            'engine_no_picture_path_additional',
            'pev_no_picture_comment_additional',
            'turbo_picture_path_additional',
        ],
        'peralatan' => [],
        'pelayaran' => [
            'mtu_ais_picture_path',
            'shipping_lights_picture_path',
            'ems_picture_path',
        ],
        'keselamatan' => [
            'jacket_picture_path',
            'fire_extinguisher_picture_path',
            'raft_picture_path',
        ],
        'kelengkapan' => [],
        'pemeriksaan' => [
            'borang_kehadiran',
            'gambar_vesel_semak',
            'gambar_pemeriksa_pemilik',
        ],
    ];

    private const TAB_BOOLEAN_FIELDS = [
        'vesel' => [
            'width_marker_nail',
            'pilot_house_paint_true',
            'pilot_house_paint_bright',
            'pilot_house_has_zone_code',
            'pilot_house_on_roof',
            'iron_hammer_marker',
            'registration_number_is_punch',
            'registration_number_is_paint',
            'has_qr_code',
            'qr_code_is_working',
            'has_white_stripes',
            'white_stripes_is_bright',
            'tinplate',
        ],
        'enjin' => [
            'engine_has_turbo',
            'has_pev',
            'engine_has_turbo_additional',
            'has_pev_additional',
            'has_generator',
        ],
        'peralatan' => [
            'equipment_marker',
        ],
        'pelayaran' => [
            'shipping_lights_status',
            'shipping_lights_condition',
            'mtu_status',
            'mtu_condition',
            'ais_status',
            'ais_condition',
            'gps_status',
            'gps_condition',
            'ems_status',
            'ems_condition',
        ],
        'keselamatan' => [
            'jacket_status',
            'jacket_condition',
            'bouya_status',
            'bouya_condition',
            'fire_extinguisher_status',
            'fire_extinguisher_condition',
            'wireless_radio_status',
            'wireless_radio_condition',
            'safety_raft_status',
            'safety_raft_condition',
        ],
        'kelengkapan' => [
            'has_echo_sounder',
            'has_sonar',
            'has_net_hauler',
            'has_power_block',
            'has_rsw',
        ],
        'pemeriksaan' => [],
    ];

    private const TAB_RULES = [
        'vesel' => [
            'width_marker_nail' => 'required|in:0,1',
            'width_marker_nail_comment' => 'nullable|string|max:1000',
            'pilot_house_paint_true' => 'required|in:0,1',
            'pilot_house_paint_bright' => 'required|in:0,1',
            'pilot_house_has_zone_code' => 'required|in:0,1',
            'pilot_house_alphabet' => 'nullable|string|max:255',
            'pilot_house_on_roof' => 'required|in:0,1',
            'pilot_house_comment' => 'nullable|string|max:1000',
            'iron_hammer_marker' => 'required|in:0,1',
            'iron_hammer_alphabet' => 'nullable|string|max:255',
            'iron_hammer_comment' => 'nullable|string|max:1000',
            'registration_number_is_punch' => 'required|in:0,1',
            'registration_number_is_paint' => 'required|in:0,1',
            'registration_number_comment' => 'nullable|string|max:1000',
            'has_qr_code' => 'required|in:0,1',
            'qr_code_is_working' => 'required|in:0,1',
            'qr_picture_comment' => 'nullable|string|max:1000',
            'has_white_stripes' => 'required|in:0,1',
            'white_stripes_is_bright' => 'required|in:0,1',
            'net_drum_quantity' => 'nullable|integer|min:0',
            'pukat_tunda_comment' => 'nullable|string|max:1000',
            'length_udv' => 'nullable|numeric|min:0',
            'width_udv' => 'nullable|numeric|min:0',
            'depth_udv' => 'nullable|numeric|min:0',
            'grt_total' => 'nullable|numeric|min:0',
            'gt_total' => 'nullable|numeric|min:0',
            'ugv_a' => 'nullable|numeric|min:0',
            'ugv_b' => 'nullable|numeric|min:0',
            'ugv_c' => 'nullable|numeric|min:0',
            'ugv_d' => 'nullable|numeric|min:0',
            'ugv_e' => 'nullable|numeric|min:0',
            'ugv_f' => 'nullable|numeric|min:0',
            'tinplate' => 'required|in:0,1',
            'tinplate_no' => 'required|string|max:255',
            'qr_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'vessel_picture_left_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'vessel_picture_right_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'vessel_picture_front_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'vessel_picture_back_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'vessel_picture_overall_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'tinplate_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ],
        'enjin' => [
            'engine_brand' => 'required|string|max:255',
            'engine_model' => 'required|string|max:255',
            'engine_has_turbo' => 'required|in:0,1',
            'turbo_hp' => 'nullable|numeric|min:0',
            'engine_no' => 'required|string|max:255',
            'has_pev' => 'nullable|in:0,1',
            'pev_no' => 'nullable|string|max:255',
            'engine_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_no_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'pev_no_picture_comment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'turbo_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'generator_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_brand_additional' => 'nullable|string|max:255',
            'engine_model_additional' => 'nullable|string|max:255',
            'engine_has_turbo_additional' => 'nullable|in:0,1',
            'turbo_hp_additional' => 'nullable|numeric|min:0',
            'engine_no_additional' => 'nullable|string|max:255',
            'has_pev_additional' => 'nullable|in:0,1',
            'pev_no_additional' => 'nullable|string|max:255',
            'engine_picture_path_additional' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'engine_no_picture_path_additional' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'pev_no_picture_comment_additional' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'turbo_picture_path_additional' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'has_generator' => 'nullable|in:0,1',
            'generator_units' => 'nullable|integer|min:1|max:12',
            'generators' => 'nullable|array',
            'generators.*.engine_brand' => 'nullable|string|max:255',
            'generators.*.engine_model' => 'nullable|string|max:255',
            'generators.*.engine_has_turbo' => 'nullable|in:0,1',
            'generators.*.engine_hp' => 'nullable|numeric|min:0',
            'generators.*.engine_no' => 'nullable|string|max:255',
            'generators.*.has_pev' => 'nullable|in:0,1',
            'generators.*.pev_no' => 'nullable|string|max:255',
        ],
        'peralatan' => [
            'main_equipment_id' => 'required|string|max:255',
            'additional_equipment_id' => 'nullable|string|max:255',
            'equipment_marker' => 'required|in:0,1',
            'ada_item' => 'required|in:ya,tidak',
            'kumpulan_peralatan' => 'nullable|array',
            'kumpulan_peralatan.*' => 'nullable|uuid|exists:fishing_equipment_lpis,id',
            'nama_peralatan' => 'nullable|array',
            'nama_peralatan.*' => 'nullable|uuid|exists:fishing_equipment_lpis,id',
            'kuantiti' => 'nullable|array',
            'kuantiti.*' => 'nullable|integer|min:0',
            'catatan' => 'nullable|array',
            'catatan.*' => 'nullable|string|max:255',
        ],
        'pelayaran' => [
            'shipping_lights_status' => 'required|in:0,1',
            'shipping_lights_quantity' => 'nullable|integer|min:0',
            'shipping_lights_condition' => 'nullable|in:0,1',
            'mtu_status' => 'nullable|in:0,1',
            'mtu_quantity' => 'nullable|integer|min:0',
            'mtu_condition' => 'nullable|in:0,1',
            'ais_status' => 'nullable|in:0,1',
            'ais_quantity' => 'nullable|integer|min:0',
            'ais_condition' => 'nullable|in:0,1',
            'gps_status' => 'nullable|in:0,1',
            'gps_quantity' => 'nullable|integer|min:0',
            'gps_condition' => 'nullable|in:0,1',
            'mtu_ais_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'shipping_lights_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'mtu_no' => 'nullable|string|max:1000',
            'ais_no' => 'nullable|string|max:1000',
            'ems_status' => 'nullable|in:0,1',
            'ems_quantity' => 'nullable|integer|min:0',
            'ems_condition' => 'nullable|in:0,1',
            'ems_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ],
        'keselamatan' => [
            'jacket_status' => 'nullable|in:0,1',
            'jacket_quantity' => 'nullable|integer|min:0',
            'jacket_condition' => 'nullable|in:0,1',
            'bouya_status' => 'nullable|in:0,1',
            'bouya_quantity' => 'nullable|integer|min:0',
            'bouya_condition' => 'nullable|in:0,1',
            'fire_extinguisher_status' => 'nullable|in:0,1',
            'fire_extinguisher_quantity' => 'nullable|integer|min:0',
            'fire_extinguisher_condition' => 'nullable|in:0,1',
            'wireless_radio_status' => 'nullable|in:0,1',
            'wireless_radio_quantity' => 'nullable|integer|min:0',
            'wireless_radio_condition' => 'nullable|in:0,1',
            'jacket_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'fire_extinguisher_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'safety_raft_status' => 'nullable|in:0,1',
            'safety_raft_quantity' => 'nullable|integer|min:0',
            'safety_raft_condition' => 'nullable|in:0,1',
            'raft_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ],
        'kelengkapan' => [
            'has_echo_sounder' => 'nullable|in:0,1',
            'has_sonar' => 'nullable|in:0,1',
            'has_net_hauler' => 'nullable|in:0,1',
            'has_power_block' => 'nullable|in:0,1',
            'has_rsw' => 'nullable|in:0,1',
            'fish_compartment_quantity' => 'nullable|integer|min:0',
        ],
        'pemeriksaan' => [
            'keadaan_vesel' => 'nullable|string|max:50',
            'ketulinan_vesel' => 'nullable|string|max:50',
            'jenis_kulit' => 'nullable|string|max:50',
            'jenis_vesel' => 'nullable|string|max:50',
            'tarikh_pemeriksaan' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'borang_kehadiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'gambar_vesel_semak' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
            'gambar_pemeriksa_pemilik' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ],
    ];

    private const REQUIRED_FILE_MAP = [
        'vesel' => [
            'qr_picture_path' => 'Sila muat naik gambar QR.',
            'tinplate_path' => 'Sila muat naik gambar tinplate.',
        ],
        'enjin' => [
            'engine_picture_path' => 'Sila muat naik gambar enjin.',
            'engine_no_picture_path' => 'Sila muat naik gambar nombor enjin.',
        ],
        'peralatan' => [],
        'pelayaran' => [],
        'keselamatan' => [],
        'kelengkapan' => [],
        'pemeriksaan' => [],
    ];

    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve application type (PP-PPV-04-B)
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // // Ensure status 222 exists, then resolve its id
        // CodeMaster::seed('ppv04b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);
        // $status222Id = CodeMaster::where('type', 'ppv04b-TT')
        //     ->where('code', '222')
        //     ->value('id');

        // // Query PPV04B using CM id columns (type/status) + entity scoping
        // $applications = collect();
        // if ($applicationTypeId && $status222Id) {
        //     $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
        //         ->where('application_type_cm_id',  $applicationTypeId)
        //         ->where('application_status_cm_id', $status222Id)
        //         ->whereHas('user', function ($q) use ($user) {
        //             $q->where('entity_id', $user->entity_id);
        //         })
        //         ->orderBy('created_at', 'desc')
        //         ->get();
        // }

        // $segment1       = request()->segment(1);
        // $segment2       = request()->segment(2);
        // $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        // $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();



        // Ensure status 222 exists and capture *all* matching IDs (seed may create duplicates)
        CodeMaster::seed('ppv04b-TT', '222', 'KDP Sah Laporan', 'KDP sahkan laporan (LPI-2)', 222);
        $status222Ids = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '222')
            ->pluck('id');

        // Query PPV04B using CM id columns (type/status) + entity scoping
        $applications = collect();
        if ($applicationTypeId && $status222Ids->isNotEmpty()) {
            $query = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereIn('application_status_cm_id', $status222Ids);

            // Scope by user's entity when available (avoid cross-entity leakage)
            // if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'entity_id') && !empty($user->entity_id)) {
            //     $query->whereHas('user', function ($q) use ($user) {
            //         $q->where('entity_id', $user->entity_id);
            //     });
            // }

            $applications = $query->orderBy('created_at', 'desc')->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;

        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();


        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pegawai.PemeriksaanLPI.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }


    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = $request->input('application');
        $application = $applicationId ? Ppv04b::find($applicationId) : null;
        $inspectionLpi = $application ? Ppv04bInspectionLpi::where('ppv04b_id', $application->id)->first() : null;

        $fishingEquipmentsGroup = FishingEquipmentLpi::groups()
            ->orderBy('name')
            ->pluck('name', 'id');

        return view('app.application.PP_PPV_04_B.B.Pegawai.PemeriksaanLPI.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'inspectionLpi',
            'fishingEquipmentsGroup',

        ));
    }

    public function getEquipment(Request $request): JsonResponse
    {
        $equipments = FishingEquipmentLpi::equipments()
            ->when($request->query('group_id'), function ($query, $groupId) {
                $query->where('parent_id', $groupId);
            })
            ->orderBy('name')
            ->pluck('name', 'id');

        return response()->json($equipments);
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'vesel');
    }

    public function store1(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'vesel');
    }

    public function store2(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'enjin');
    }

    public function store3(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'peralatan');
    }

    public function store4(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'pelayaran');
    }

    public function store5(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'keselamatan');
    }

    public function store6(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'kelengkapan');
    }

    public function store7(Request $request): RedirectResponse
    {
        return $this->handleTabStore($request, 'pemeriksaan');
    }

    protected function handleTabStore(Request $request, string $tab): RedirectResponse
    {
        if (!array_key_exists($tab, self::TAB_DATA_FIELDS)) {
            abort(404);
        }

        $user = Auth::user();
        $ppv04bId = $request->input('ppv04b_id');
        $existingInspection = $ppv04bId ? Ppv04bInspectionLpi::where('ppv04b_id', $ppv04bId)->first() : null;

        $fileKeys = array_keys($request->allFiles());
        $safePayload = Arr::except($request->all(), $fileKeys);

        $action = $request->input('submit_action', 'save');

        $validator = Validator::make(
            $request->all(),
            ['ppv04b_id' => 'required|exists:ppv04bs,id'] + $this->rulesForTab($tab)
        );

        $this->appendFilePresenceChecks($validator, $tab, $request, $existingInspection);
        $this->appendTabSpecificChecks($validator, $tab, $request);

        try {
            $validated = $validator->validate();
        } catch (ValidationException $exception) {
            session()->flash('active_tab', $tab);

            Log::warning('Laporan Pemeriksaan 2 validation failed', [
                'tab' => $tab,
                'ppv04b_id' => $ppv04bId,
                'user_id' => optional($user)->id,
                'errors' => $exception->errors(),
            ]);

            throw $exception;
        }

        $inspectionData = Arr::only($validated, $this->dataFieldsForTab($tab));
        $inspectionData = $this->transformTabData($tab, $inspectionData, $request, $validated);
        foreach ($inspectionData as $field => $value) {
            if ($value === '') {
                $inspectionData[$field] = null;
            }
        }

        $this->castBooleanFields($inspectionData, $this->booleanFieldsForTab($tab), $validated);

        DB::beginTransaction();

        try {
            $inspection = Ppv04bInspectionLpi::firstOrNew([
                'ppv04b_id' => $validated['ppv04b_id'],
            ]);

            foreach ($this->fileFieldsForTab($tab) as $field) {
                if ($request->hasFile($field)) {
                    $inspectionData[$field] = $request->file($field)->store('ppv04b/inspection-lpi', 'public');
                } elseif ($inspection->exists && $inspection->{$field}) {
                    $inspectionData[$field] = $inspection->{$field};
                }
            }

            if (!$inspection->exists) {
                $inspection->created_by = optional($user)->id;
            }

            $inspection->fill($inspectionData);
            $inspection->updated_by = optional($user)->id;
            $inspection->save();

            if ($tab === 'pemeriksaan' && $action === 'submit') {
                $this->progressApplicationStatus($validated['ppv04b_id'], optional($user)->id);
            }

            DB::commit();

            if ($tab === 'pemeriksaan' && $action === 'submit') {
                return redirect()
                    ->route('PP-PPV-04-B.LaporanPemeriksaan-2.index')
                    ->with('success', 'Laporan LPI berjaya dihantar.');
            }

            return redirect()
                ->route('PP-PPV-04-B.LaporanPemeriksaan-2.create', ['application' => $validated['ppv04b_id']])
                ->with('success', 'Data telah disimpan.')
                ->with('active_tab', $tab);
        } catch (Throwable $exception) {
            DB::rollBack();

            Log::error('Laporan Pemeriksaan 2 submission error', [
                'tab' => $tab,
                'ppv04b_id' => $ppv04bId,
                'user_id' => optional($user)->id,
                'message' => $exception->getMessage(),
                'payload' => $safePayload,
            ]);

            report($exception);

            return back()
                ->withInput()
                ->with('active_tab', $tab)
                ->with('error', 'Tidak dapat menyimpan maklumat. Sila cuba lagi.');
        }
    }

    protected function rulesForTab(string $tab): array
    {
        return self::TAB_RULES[$tab] ?? [];
    }

    protected function dataFieldsForTab(string $tab): array
    {
        return self::TAB_DATA_FIELDS[$tab] ?? [];
    }

    protected function fileFieldsForTab(string $tab): array
    {
        return self::TAB_FILE_FIELDS[$tab] ?? [];
    }

    protected function booleanFieldsForTab(string $tab): array
    {
        return self::TAB_BOOLEAN_FIELDS[$tab] ?? [];
    }

    protected function requiredFilesForTab(string $tab): array
    {
        return self::REQUIRED_FILE_MAP[$tab] ?? [];
    }

    protected function castBooleanFields(array &$data, array $booleanFields, array $validated): void
    {
        foreach ($booleanFields as $field) {
            if (array_key_exists($field, $data)) {
                $value = $validated[$field] ?? null;
                if ($value === null || $value === '') {
                    $data[$field] = null;
                } else {
                    $data[$field] = (bool) $value;
                }
            }
        }
    }

    protected function appendFilePresenceChecks($validator, string $tab, Request $request, ?Ppv04bInspectionLpi $existing = null): void
    {
        $requiredFiles = $this->requiredFilesForTab($tab);

        if (!$requiredFiles) {
            return;
        }

        $validator->after(function ($validator) use ($requiredFiles, $request, $existing) {
            foreach ($requiredFiles as $field => $message) {
                $hasExisting = $existing && $existing->{$field};
                if (!$request->hasFile($field) && !$hasExisting) {
                    $validator->errors()->add($field, $message);
                }
            }
        });
    }

    protected function appendTabSpecificChecks($validator, string $tab, Request $request): void
    {
        if ($tab === 'enjin') {
            $validator->after(function ($validator) use ($request) {
                if ($request->input('has_generator') !== '1') {
                    return;
                }

                $generators = $request->input('generators');
                $units = $request->input('generator_units');

                if ($units === null || $units === '') {
                    $validator->errors()->add('generator_units', 'Sila masukkan bilangan generator.');
                }

                if (!is_array($generators) || count($generators) === 0) {
                    $validator->errors()->add('generators', 'Sila isikan maklumat generator.');
                    return;
                }

                foreach ($generators as $index => $generator) {
                    $row = is_array($generator) ? $generator : [];
                    $requiredFields = [
                        'engine_brand',
                        'engine_model',
                        'engine_has_turbo',
                        'engine_hp',
                        'engine_no',
                    ];

                    foreach ($requiredFields as $field) {
                        if (($row[$field] ?? '') === '') {
                            $validator->errors()->add("generators.$index.$field", 'Maklumat generator tidak lengkap.');
                        }
                    }

                    if (($row['has_pev'] ?? '') === '1' && ($row['pev_no'] ?? '') === '') {
                        $validator->errors()->add("generators.$index.pev_no", 'Sila masukkan nombor PEV generator.');
                    }
                }
            });
        }

        if ($tab === 'peralatan') {
            $validator->after(function ($validator) use ($request) {
                if ($request->input('ada_item') !== 'ya') {
                    return;
                }

                $names = $request->input('nama_peralatan', []);
                $quantities = $request->input('kuantiti', []);

                $hasValidRow = false;
                foreach ((array) $names as $index => $name) {
                    $quantity = $quantities[$index] ?? null;
                    if ($name && $quantity !== null && $quantity !== '') {
                        $hasValidRow = true;
                        break;
                    }
                }

                if (!$hasValidRow) {
                    $validator->errors()->add('nama_peralatan.0', 'Sila masukkan sekurang-kurangnya satu peralatan.');
                }
            });
        }
    }

    protected function transformTabData(string $tab, array $data, Request $request, array $validated): array
    {
        if ($tab === 'enjin') {
            $generators = [];

            if (!empty($validated['generators']) && is_array($validated['generators'])) {
                foreach ($validated['generators'] as $generator) {
                    if (!is_array($generator)) {
                        continue;
                    }

                    $engineBrand = $generator['engine_brand'] ?? null;
                    $engineModel = $generator['engine_model'] ?? null;
                    $engineNo = $generator['engine_no'] ?? null;
                    $hasTurbo = $generator['engine_has_turbo'] ?? null;
                    $engineHp = $generator['engine_hp'] ?? null;
                    $hasPev = $generator['has_pev'] ?? null;
                    $pevNo = $generator['pev_no'] ?? null;

                    if ($engineBrand === null && $engineModel === null && $engineNo === null && $engineHp === null && $hasTurbo === null && $hasPev === null && $pevNo === null) {
                        continue;
                    }

                    $generators[] = [
                        'engine_brand' => $engineBrand,
                        'engine_model' => $engineModel,
                        'engine_has_turbo' => $hasTurbo === null || $hasTurbo === '' ? null : (bool) $hasTurbo,
                        'engine_hp' => $engineHp === null || $engineHp === '' ? null : (float) $engineHp,
                        'engine_no' => $engineNo,
                        'has_pev' => $hasPev === null || $hasPev === '' ? null : (bool) $hasPev,
                        'pev_no' => $pevNo,
                    ];
                }
            }

            $data['generators'] = $generators ?: null;

            $hasGenerator = $data['has_generator'] ?? null;
            if (!in_array($hasGenerator, [true, 1, '1'], true)) {
                $data['generator_units'] = null;
                $data['generators'] = null;
            }
        }

        if ($tab === 'peralatan') {
            $items = [];
            $groups = $validated['kumpulan_peralatan'] ?? [];
            $names = $validated['nama_peralatan'] ?? [];
            $quantities = $validated['kuantiti'] ?? [];
            $notes = $validated['catatan'] ?? [];

            $max = max(
                count((array) $groups),
                count((array) $names),
                count((array) $quantities),
                count((array) $notes)
            );

            for ($index = 0; $index < $max; $index++) {
                $groupId = $groups[$index] ?? null;
                $equipmentId = $names[$index] ?? null;
                $quantity = $quantities[$index] ?? null;
                $note = $notes[$index] ?? null;

                if (!$equipmentId && ($quantity === null || $quantity === '')) {
                    continue;
                }

                $items[] = [
                    'group_id' => $groupId,
                    'equipment_id' => $equipmentId,
                    'quantity' => $quantity === null || $quantity === '' ? null : (int) $quantity,
                    'note' => $note,
                ];
            }

            $data['equipment_items'] = $items ?: null;

            if (($data['ada_item'] ?? null) !== 'ya') {
                $data['equipment_items'] = null;
            }
        }

        return $data;
    }

    protected function progressApplicationStatus($ppv04bId, $userId): void
    {
        CodeMaster::seed('ppv04b-TT', '223', 'FAD Laporan LPI', 'FAD hasilkan laporan LPI', 223);

        $statusId = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '223')
            ->value('id');

        if (!$statusId) {
            return;
        }

        $application = Ppv04b::find($ppv04bId);

        if (!$application) {
            return;
        }

        $application->application_status_cm_id = $statusId;
        $application->updated_by = $userId;
        $application->save();
    }
}
