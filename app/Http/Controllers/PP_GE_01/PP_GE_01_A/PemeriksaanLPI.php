<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_A;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\{
    DB,
    Storage,
    Auth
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
    ApplicationReceiptItem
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
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\{
    BuildsApplicationTimeline,
    CreatesApplicationLog,
    SendsInspectionEmails,
    GeneratesLicenseNumber
};
use App\Mail\ApplicationResultNotification;

class PemeriksaanLPI extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-A';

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

        // dd(1, $statusIds);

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

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PemeriksaanLPI.index', compact(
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

        // Load existing LPI data if available
        [$inspection, $lpi] = $this->ensureParents((int) $application->id, 'LPI');
        
        $lpiVessel = LpiVessel::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEngine = LpiEngine::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEquipment = LpiEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEquipmentItems = LpiEquipmentItem::where('lpi_inspection_id', $lpi->id)->get();
        $lpiNavigation = LpiNavigationEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiSafety = LpiSafetyEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiFishingGear = LpiFishingGear::where('lpi_inspection_id', $lpi->id)->first();

        return view('app.PP_GE_01.PP_GE_01_A.Pegawai.PemeriksaanLPI.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'application',
            'moduleName',
            'lpi',
            'lpiVessel',
            'lpiEngine',
            'lpiEquipment',
            'lpiEquipmentItems',
            'lpiNavigation',
            'lpiSafety',
            'lpiFishingGear'
        ));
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
            ]
        );

        [$inspection, $lpi] = $this->ensureParents((int) $application->id, 'LPI');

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

        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
            'engine_brand' => ['required', 'string', 'max:100'],
            'engine_model' => ['required', 'string', 'max:150'],
            'engine_has_turbo' => ['required', 'in:0,1'],
            'turbo_hp' => ['required', 'integer', 'min:0'],
            'engine_no' => ['required', 'string', 'max:150'],
            'has_pev' => ['nullable', 'in:0,1'],
            'pev_no' => ['required_if:has_pev,1', 'nullable', 'string', 'max:150'],
            'pev_no_picture_path' => ['required_if:has_pev,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_picture_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_no_picture_path' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'turbo_picture_path' => ['required_if:engine_has_turbo,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'generator_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'is_additional_engine' => ['nullable', 'in:0,1'],
            'engine_brand_additional' => ['required_if:is_additional_engine,1', 'nullable', 'string', 'max:100'],
            'engine_model_additional' => ['required_if:is_additional_engine,1', 'nullable', 'string', 'max:150'],
            'engine_has_turbo_additional' => ['required_if:is_additional_engine,1', 'nullable', 'in:0,1'],
            'turbo_hp_additional' => ['required_if:is_additional_engine,1', 'nullable', 'integer', 'min:0'],
            'engine_no_additional' => ['required_if:is_additional_engine,1', 'nullable', 'string', 'max:150'],
            'has_pev_additional' => ['nullable', 'in:0,1'],
            'pev_no_additional' => ['required_if:has_pev_additional,1', 'nullable', 'string', 'max:150'],
            'pev_no_picture_path_additional' => ['required_if:has_pev_additional,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_picture_path_additional' => ['required_if:is_additional_engine,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_no_picture_path_additional' => ['required_if:is_additional_engine,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'turbo_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'generator_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        // dd('2',$request->all());

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $fileKeys = [
            'engine_picture_path',
            'engine_no_picture_path',
            'pev_no_picture_path',
            'turbo_picture_path',
            'generator_picture_path',
            'engine_picture_path_additional',
            'engine_no_picture_path_additional',
            'pev_no_picture_path_additional',
            'turbo_picture_path_additional',
            'generator_picture_path_additional',
        ];

        $uploaded = [];
        foreach ($fileKeys as $k) {
            $m = $this->saveUpload($request, $k, $folder);
            if (!empty($m['path']))
                $uploaded[$k] = $m['path'];
        }

        try {
            DB::transaction(function () use ($data, $lpi, $uploaded) {
                $payload = [
                    'engine_brand' => $data['engine_brand'],
                    'engine_model' => $data['engine_model'],
                    'engine_has_turbo' => (int) $data['engine_has_turbo'] === 1,
                    'turbo_hp' => $data['turbo_hp'],
                    'engine_no' => $data['engine_no'],
                    'has_pev' => array_key_exists('has_pev', $data) ? (int) $data['has_pev'] === 1 : null,
                    'pev_no' => $data['pev_no'] ?? null,
                    'engine_brand_additional' => $data['engine_brand_additional'] ?? null,
                    'engine_model_additional' => $data['engine_model_additional'] ?? null,
                    'engine_has_turbo_additional' => array_key_exists('engine_has_turbo_additional', $data) ? (int) $data['engine_has_turbo_additional'] === 1 : null,
                    'turbo_hp_additional' => $data['turbo_hp_additional'] ?? null,
                    'engine_no_additional' => $data['engine_no_additional'] ?? null,
                    'has_pev_additional' => array_key_exists('has_pev_additional', $data) ? (int) $data['has_pev_additional'] === 1 : null,
                    'pev_no_additional' => $data['pev_no_additional'] ?? null,
                    'updated_by' => auth()->id(),
                ];

                $engine = LpiEngine::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    array_merge($payload, $uploaded, ['id' => (string) Str::uuid(), 'created_by' => auth()->id()])
                );

                if ($engine->wasRecentlyCreated === false && isset($payload['created_by'])) {
                    unset($payload['created_by']);
                }
            });

            return back()->with('success', 'Maklumat enjin berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ($uploaded as $path) {
                Storage::disk('public')->delete($path);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan maklumat enjin. ' . $e->getMessage());
        }
    }

    public function storeInspection_Equipment(Request $request)
    {

        $applicationId = $request->query('application_id');

        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
            'ada_item' => ['required'],

            // Only when ada_item = ya, rows are required
            'kumpulan_peralatan' => ['required_if:ada_item,ya', 'array'],
            'kumpulan_peralatan.*' => ['nullable', 'string', 'max:255'],
            'nama_peralatan' => ['required_if:ada_item,ya', 'array'],
            'nama_peralatan.*' => ['nullable', 'string', 'max:255'],
            'kuantiti' => ['required_if:ada_item,ya', 'array'],
            'kuantiti.*' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'array'],
            'catatan.*' => ['nullable', 'string', 'max:2000'],
        ], [
            'kumpulan_peralatan.required_if' => 'Sila isi senarai peralatan.',
            'nama_peralatan.required_if' => 'Sila isi senarai peralatan.',
            'kuantiti.required_if' => 'Sila isi senarai peralatan.',
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        // Build detail rows (skip empty lines)
        $rows = [];
        if (($data['ada_item'] ?? 'tidak') === 'ya') {
            $groups = $data['kumpulan_peralatan'] ?? [];
            $names = $data['nama_peralatan'] ?? [];
            $qtys = $data['kuantiti'] ?? [];
            $notes = $data['catatan'] ?? [];

            $count = max(count($groups), count($names), count($qtys), count($notes));
            for ($i = 0; $i < $count; $i++) {
                $groupId = $groups[$i] ?? null;
                $equipId = $names[$i] ?? null;
                $qty = $qtys[$i] ?? null;
                $note = $notes[$i] ?? null;

                // keep a row only if there is a selected equipment or non-null quantity
                if (empty($equipId) && is_null($qty)) {
                    continue;
                }

                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'lpi_inspection_id' => $lpi->id,
                    'group_id' => $groupId ?: null,
                    'equipment_id' => $equipId ?: null,
                    'quantity' => is_null($qty) ? null : (int) $qty,
                    'note' => $note,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::transaction(function () use ($data, $lpi, $rows) {
            // Header (1–1)
            LpiEquipment::updateOrCreate(
                ['lpi_inspection_id' => $lpi->id],
                [
                    'id' => (string) Str::uuid(),
                    'main_equipment_id' => $data['main_equipment_id'] ?? null,
                    'additional_equipment_id' => $data['additional_equipment_id'] ?? null,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]
            );

            // Replace details atomically
            LpiEquipmentItem::where('lpi_inspection_id', $lpi->id)->delete();
            if (!empty($rows)) {
                LpiEquipmentItem::insert($rows);
            }
        });

        return back()->with('success', 'Maklumat peralatan berjaya disimpan.');
    }

    public function storeInspection_Navigation(Request $request)
    {
        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
            'shipping_lights_status' => ['nullable', 'in:0,1'],
            'shipping_lights_quantity' => ['nullable', 'integer', 'min:0'],
            'shipping_lights_condition' => ['nullable', 'in:0,1'],
            'gps_status' => ['nullable', 'in:0,1'],
            'gps_quantity' => ['nullable', 'integer', 'min:0'],
            'gps_condition' => ['nullable', 'in:0,1'],
            'shipping_lights_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $pic = $this->saveUpload($request, 'shipping_lights_picture_path', 'inspection/lpi');

        try {
            DB::transaction(function () use ($data, $lpi, $pic) {
                LpiNavigationEquipment::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    [
                        'id' => (string) Str::uuid(),
                        'shipping_lights_status' => (int) $data['shipping_lights_status'] === 1,
                        'shipping_lights_quantity' => $data['shipping_lights_quantity'] ?? null,
                        'shipping_lights_condition' => isset($data['shipping_lights_condition']) ? ((int) $data['shipping_lights_condition'] === 1) : null,
                        'gps_status' => isset($data['gps_status']) ? ((int) $data['gps_status'] === 1) : null,
                        'gps_quantity' => $data['gps_quantity'] ?? null,
                        'gps_condition' => isset($data['gps_condition']) ? ((int) $data['gps_condition'] === 1) : null,
                        'shipping_lights_picture_path' => $pic['path'] ?? null,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]
                );
            });

            return back()->with('success', 'Maklumat peralatan pelayaran berjaya disimpan.');
        } catch (\Throwable $e) {
            if (!empty($pic['path'])) {
                Storage::disk('public')->delete($pic['path']);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan peralatan pelayaran. ' . $e->getMessage());
        }
    }

    public function storeInspection_Safety(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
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
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $jacketPic = $this->saveUpload($request, 'jacket_picture_path', $folder);
        $extPic = $this->saveUpload($request, 'fire_extinguisher_picture_path', $folder);

        try {
            DB::transaction(function () use ($data, $lpi, $jacketPic, $extPic) {
                $toBool = fn($v) => is_null($v) ? null : ((string) $v === '1');

                LpiSafetyEquipment::updateOrCreate(
                    ['lpi_inspection_id' => $lpi->id],
                    [

                        'jacket_status' => $toBool($data['jacket_status'] ?? null),
                        'jacket_quantity' => $data['jacket_quantity'] ?? null,
                        'jacket_condition' => $toBool($data['jacket_condition'] ?? null),

                        'bouya_status' => $toBool($data['bouya_status'] ?? null),
                        'bouya_quantity' => $data['bouya_quantity'] ?? null,
                        'bouya_condition' => $toBool($data['bouya_condition'] ?? null),

                        'fire_extinguisher_status' => $toBool($data['fire_extinguisher_status'] ?? null),
                        'fire_extinguisher_quantity' => $data['fire_extinguisher_quantity'] ?? null,
                        'fire_extinguisher_condition' => $toBool($data['fire_extinguisher_condition'] ?? null),

                        'wireless_radio_status' => $toBool($data['wireless_radio_status'] ?? null),
                        'wireless_radio_quantity' => $data['wireless_radio_quantity'] ?? null,
                        'wireless_radio_condition' => $toBool($data['wireless_radio_condition'] ?? null),

                        'jacket_picture_path' => $jacketPic['path'] ?? null,
                        'fire_extinguisher_picture_path' => $extPic['path'] ?? null,

                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]
                );
            });

            return back()->with('success', 'Maklumat peralatan keselamatan berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$jacketPic, $extPic] as $m) {
                if (!empty($m['path']))
                    Storage::disk('public')->delete($m['path']);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan peralatan keselamatan. ' . $e->getMessage());
        }
    }

    public function storeInspection_FishingGear(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
            'has_echo_sounder' => ['nullable', 'in:0,1'],
            'has_sonar' => ['nullable', 'in:0,1'],
            'has_net_hauler' => ['nullable', 'in:0,1'],
            'has_power_block' => ['nullable', 'in:0,1'],
            'fish_compartment_quantity' => ['nullable', 'integer', 'min:0'],
            'has_rsw' => ['nullable', 'in:0,1'],
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $toBool = fn($v) => is_null($v) ? null : ((string) $v === '1');

        try {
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

    public function storeInspection_Detail(Request $request)
    {

        $applicationId = $request->query('application_id');
        Application::query()->findOrFail($applicationId);

        $data = $request->validate([
            'keadaan_pemilik' => ['required', 'in:sihat,tidahSuhat'],
            'keadaan_vesel' => ['required', 'in:baik,sederhana,buruk'],
            'ketulinan_vesel' => ['required', 'in:asal,bukanasal'],
            'jenis_kulit' => ['required', 'in:kayu,keluli,gentiankaca'],
            'jenis_vesel' => ['required', 'in:binabarutempatan,binabaruluar,terpakaitempatan,terpakailuar'],
            'tarikh_pemeriksaan' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:255'],
            'borang_kehadiran' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'gambar_vesel_semak' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'gambar_pemeriksa_pemilik' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $f1 = $this->saveUpload($request, 'borang_kehadiran', $folder);
        $f2 = $this->saveUpload($request, 'gambar_vesel_semak', $folder);
        $f3 = $this->saveUpload($request, 'gambar_pemeriksa_pemilik', $folder);

        try {
            DB::transaction(function () use ($data, $lpi, $f1, $f2, $f3, $applicationId) {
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

                // Finalize application
                $application = Application::findOrFail($applicationId);
                $applicationStatusCode = '6';
                $applicationStatusId = Codemaster::where('type', 'application_status_flow')
                    ->where('code', $applicationStatusCode)
                    ->value('id');

                $application->update([
                    'application_status_id' => $applicationStatusId,
                    'updated_by' => auth()->id(),
                ]);

                $this->createApplicationLog(
                    application: $applicationId,
                    applicationStatusId: $applicationStatusId,
                    remarks: null,
                    reviewStatus: null,
                );
            });

            return to_route('PP-GE-01-A.PemeriksaanLPI.index')->with('success', 'Pemeriksaan LPI lengkap dan dihantar.');
        } catch (\Throwable $e) {
            foreach ([$f1, $f2, $f3] as $m) {
                if (!empty($m['path']))
                    Storage::disk('public')->delete($m['path']);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan butiran pemeriksaan. ' . $e->getMessage());
        }
    }

    public function finalizeInspectionLPI(Request $request)
    {

        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);
        

        [$inspection, $lpi] = $this->ensureParents((int) $application->id, 'LPI');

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
            DB::transaction(function () use ($request, $application, $applicationId) {

                $applicationStatusCode = '6';
                $applicationStatusId = Codemaster::where('type', 'application_status_flow')
                    ->where('code', $applicationStatusCode)
                    ->value('id');

                $application->update([
                    'application_status_id' => $applicationStatusId,
                    'updated_by' => auth()->id(),
                ]);

                $application->appointments()->create([
                    'appointment_type' => 'LPI_Marine',
                    'appointment_date' => $request->input('inspection_date'),
                    'appointment_time' => $request->input('inspection_time'),
                    'location' => $request->string('inspection_place'),
                    'created_by' => auth()->id(),
                ]);

                $this->createApplicationLog(
                    application: $applicationId,
                    applicationStatusId: $applicationStatusId,
                    remarks: $request->remarks,
                    reviewStatus: null,
                );
            });

            return to_route('PP-GE-01-A.PemeriksaanLPI-2.index')->with('success', 'Pemeriksaan LPI lengkap dan dihantar.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Gagal disimpan. Sila cuba lagi. ' . $e->getMessage());
        }
    }

    private function ensureParents(int $applicationId, string $type): array
    {
        $inspection = Inspection::firstOrCreate(
            ['application_id' => $applicationId, 'type' => $type],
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

}
