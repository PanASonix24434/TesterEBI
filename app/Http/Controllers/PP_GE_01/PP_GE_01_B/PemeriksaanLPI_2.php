<?php
namespace App\Http\Controllers\PP_GE_01\PP_GE_01_B;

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

class PemeriksaanLPI_2 extends Controller
{

    use BuildsApplicationTimeline, CreatesApplicationLog, SendsInspectionEmails, GeneratesLicenseNumber;

    protected $applicationType = 'PP-GE-01-B';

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

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.PemeriksaanLPI_2.index', compact(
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

        $fishingEquipmentsGroup = FishingEquipmentLpi::where('type', 'group')->pluck('name', 'id');

        // Load existing LPI data if available
        [$inspection, $lpi] = $this->ensureParents((int) $application->id, 'LPI');
        
        $lpiVessel = LpiVessel::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEngine = LpiEngine::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEquipment = LpiEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiEquipmentItems = LpiEquipmentItem::where('lpi_inspection_id', $lpi->id)->get();
        $lpiNavigation = LpiNavigationEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiSafety = LpiSafetyEquipment::where('lpi_inspection_id', $lpi->id)->first();
        $lpiFishingGear = LpiFishingGear::where('lpi_inspection_id', $lpi->id)->first();

        return view('app.PP_GE_01.PP_GE_01_B.Pegawai.PemeriksaanLPI_2.create', compact(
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
            'lpiFishingGear',
            'fishingEquipmentsGroup'
        ));
    }

    public function storeInspection_Vessel(Request $request)
    {

        $applicationId = $request->query('application_id');
        $application = Application::query()->findOrFail($applicationId);

        // dd($request->all());

        $data = $request->validate(
            [
                'width_marker_nail' => ['required', 'in:0,1'],
                'width_marker_nail_comment' => ['nullable', 'string', 'max:2000'],

                'pilot_house_paint_true' => ['required', 'in:0,1'],
                'pilot_house_paint_bright' => ['required', 'in:0,1'],
                'pilot_house_has_zone_code' => ['required', 'in:0,1'],
                'pilot_house_alphabet' => ['nullable', 'string', 'max:25'],
                'pilot_house_on_roof' => ['required', 'in:0,1'],
                'pilot_house_comment' => ['nullable', 'string', 'max:2000'],

                'iron_hammer_marker' => ['required', 'in:0,1'],
                'iron_hammer_alphabet' => ['nullable', 'string', 'max:25'],
                'iron_hammer_comment' => ['nullable', 'string', 'max:2000'],

                'registration_number_is_punch' => ['required', 'in:0,1'],
                'registration_number_is_paint' => ['required', 'in:0,1'],
                'registration_number_comment' => ['nullable', 'string', 'max:2000'],

                'has_qr_code' => ['required', 'in:0,1'],
                'qr_code_is_working' => ['required', 'in:0,1'],
                'qr_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'qr_picture_comment' => ['nullable', 'string', 'max:2000'],

                'has_white_stripes' => ['required', 'in:0,1'],
                'white_stripes_is_bright' => ['required', 'in:0,1'],
                'net_drum_quantity' => ['nullable', 'integer', 'min:0'],
                'pukat_tunda_comment' => ['nullable', 'string', 'max:2000'],

                'length_udv' => ['required', 'numeric', 'min:0'],
                'width_udv' => ['required', 'numeric', 'min:0'],
                'depth_udv' => ['required', 'numeric', 'min:0'],
                'grt_total' => ['nullable', 'numeric', 'min:0'],
                'gt_total' => ['nullable', 'numeric', 'min:0'],

                'ugv_a' => ['nullable', 'numeric'],
                'ugv_b' => ['nullable', 'numeric'],
                'ugv_c' => ['nullable', 'numeric'],
                'ugv_d' => ['nullable', 'numeric'],
                'ugv_e' => ['nullable', 'numeric'],
                'ugv_f' => ['nullable', 'numeric'],

                'vessel_picture_overall_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_left_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_right_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_front_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'vessel_picture_back_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'tinplate_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
                'tinplate' => ['nullable', 'in:0,1'],
                'tinplate_no' => ['nullable', 'string', 'max:255'],
            ],
            [
                'vessel_picture_overall_path.required' => 'Sila muat naik gambar keseluruhan vesel.',
            ]
        );

        [$inspection, $lpi] = $this->ensureParents((int) $application->id, 'LPI');

        $folder = 'inspection/lpi';
        $fileFields = [
            'vessel_picture_overall_path',
            'vessel_picture_left_path',
            'vessel_picture_right_path',
            'vessel_picture_front_path',
            'vessel_picture_back_path',
            'qr_picture_path',
            'tinplate_path',
        ];

        $uploads = [];
        foreach ($fileFields as $field) {
            $meta = $this->saveUpload($request, $field, $folder);
            if ($meta) {
                $uploads[$field] = $meta;
            }
        }

        try {
            DB::transaction(function () use ($data, $lpi, $uploads) {
                $vessel = LpiVessel::firstOrNew(['lpi_inspection_id' => $lpi->id]);

                $bool = static fn($value) => is_null($value) ? null : ((int) $value === 1);

                $payload = [
                    'width_marker_nail' => $bool($data['width_marker_nail'] ?? null),
                    'width_marker_nail_comment' => $data['width_marker_nail_comment'] ?? null,

                    'pilot_house_paint_true' => $bool($data['pilot_house_paint_true'] ?? null),
                    'pilot_house_paint_bright' => $bool($data['pilot_house_paint_bright'] ?? null),
                    'pilot_house_has_zone_code' => $bool($data['pilot_house_has_zone_code'] ?? null),
                    'pilot_house_alphabet' => $data['pilot_house_alphabet'] ?? null,
                    'pilot_house_on_roof' => $bool($data['pilot_house_on_roof'] ?? null),
                    'pilot_house_comment' => $data['pilot_house_comment'] ?? null,

                    'iron_hammer_marker' => $bool($data['iron_hammer_marker'] ?? null),
                    'iron_hammer_alphabet' => $data['iron_hammer_alphabet'] ?? null,
                    'iron_hammer_comment' => $data['iron_hammer_comment'] ?? null,

                    'registration_number_is_punch' => $bool($data['registration_number_is_punch'] ?? null),
                    'registration_number_is_paint' => $bool($data['registration_number_is_paint'] ?? null),
                    'registration_number_comment' => $data['registration_number_comment'] ?? null,

                    'has_qr_code' => $bool($data['has_qr_code'] ?? null),
                    'qr_code_is_working' => $bool($data['qr_code_is_working'] ?? null),
                    'qr_picture_comment' => $data['qr_picture_comment'] ?? null,

                    'has_white_stripes' => $bool($data['has_white_stripes'] ?? null),
                    'white_stripes_is_bright' => $bool($data['white_stripes_is_bright'] ?? null),
                    'net_drum_quantity' => $data['net_drum_quantity'] !== null ? (int) $data['net_drum_quantity'] : null,
                    'length_udv' => $data['length_udv'],
                    'width_udv' => $data['width_udv'],
                    'depth_udv' => $data['depth_udv'],
                    'grt_total' => $data['grt_total'] ?? null,
                    'ugv_a' => $data['ugv_a'] ?? null,
                    'ugv_b' => $data['ugv_b'] ?? null,
                    'ugv_c' => $data['ugv_c'] ?? null,
                    'ugv_d' => $data['ugv_d'] ?? null,
                    'ugv_e' => $data['ugv_e'] ?? null,
                    'ugv_f' => $data['ugv_f'] ?? null,
                    'updated_by' => auth()->id(),
                ];

                if (!$vessel->exists) {
                    $payload['created_by'] = auth()->id();
                }

                if (array_key_exists('pukat_tunda_comment', $data)) {
                    $payload['trawl_net_comment'] = $data['pukat_tunda_comment'];
                }

                if (array_key_exists('tinplate', $data)) {
                    $payload['tinplate'] = $bool($data['tinplate']);
                }

                if (array_key_exists('tinplate_no', $data)) {
                    $payload['tinplate_no'] = $data['tinplate_no'];
                }

                $vessel->fill($payload);

                foreach ($uploads as $field => $meta) {
                    switch ($field) {
                        case 'qr_picture_path':
                            $vessel->qr_picture_path = $meta['path'];
                            break;
                        case 'tinplate_path':
                            $vessel->tinplate_path = $meta['path'];
                            break;
                        default:
                            $vessel->{$field} = $meta['path'];
                            break;
                    }
                }

                $vessel->save();
            });

            return back()->with('success', 'Maklumat vesel berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ($uploads as $meta) {
                if (!empty($meta['path'])) {
                    Storage::disk('public')->delete($meta['path']);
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
            'pev_no_picture_path' => ['nullable'], // kept for backward compatibility
            'pev_no_picture_comment' => ['required_if:has_pev,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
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
            'pev_no_picture_path_additional' => ['nullable'],
            'pev_no_picture_comment_additional' => ['required_if:has_pev_additional,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_picture_path_additional' => ['required_if:is_additional_engine,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'engine_no_picture_path_additional' => ['required_if:is_additional_engine,1', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'turbo_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'generator_picture_path_additional' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'has_generator' => ['nullable', 'in:0,1'],
            'generator_units' => ['nullable', 'integer', 'min:1', 'max:12'],
            'generators' => ['nullable', 'array'],
            'generators.*.engine_brand' => ['nullable', 'string', 'max:100'],
            'generators.*.engine_model' => ['nullable', 'string', 'max:150'],
            'generators.*.engine_has_turbo' => ['nullable', 'in:0,1'],
            'generators.*.engine_hp' => ['nullable', 'integer', 'min:0'],
            'generators.*.engine_no' => ['nullable', 'string', 'max:150'],
            'generators.*.has_pev' => ['nullable', 'in:0,1'],
            'generators.*.pev_no' => ['nullable', 'string', 'max:150'],
        ]);

        // dd('2',$request->all());

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $fileMap = [
            'engine_picture_path' => 'engine_picture_path',
            'engine_no_picture_path' => 'engine_no_picture_path',
            'pev_no_picture_path' => 'pev_no_picture_path',
            'pev_no_picture_path (comment)' => 'pev_no_picture_comment',
            'turbo_picture_path' => 'turbo_picture_path',
            'generator_picture_path' => 'generator_picture_path',
            'engine_picture_path_additional' => 'engine_picture_path_additional',
            'engine_no_picture_path_additional' => 'engine_no_picture_path_additional',
            'pev_no_picture_path_additional' => 'pev_no_picture_path_additional',
            'pev_no_picture_path_additional (comment)' => 'pev_no_picture_comment_additional',
            'turbo_picture_path_additional' => 'turbo_picture_path_additional',
            'generator_picture_path_additional' => 'generator_picture_path_additional',
        ];

        $uploads = [];
        foreach ($fileMap as $column => $inputKey) {
            $meta = $this->saveUpload($request, $inputKey, $folder);
            if ($meta) {
                // Normalise pseudo keys back to column names
                $normalisedColumn = str_contains($column, ' (comment)') ? Str::before($column, ' (comment)') : $column;
                $uploads[$normalisedColumn] = $meta['path'];
            }
        }

        try {
            DB::transaction(function () use ($data, $lpi, $uploads) {
                $engine = LpiEngine::firstOrNew(['lpi_inspection_id' => $lpi->id]);

                $bool = static fn($value) => is_null($value) ? null : ((int) $value === 1);

                $payload = [
                    'engine_brand' => $data['engine_brand'],
                    'engine_model' => $data['engine_model'],
                    'engine_has_turbo' => $bool($data['engine_has_turbo'] ?? null),
                    'turbo_hp' => $data['turbo_hp'],
                    'engine_no' => $data['engine_no'],
                    'has_pev' => $bool($data['has_pev'] ?? null),
                    'pev_no' => $data['pev_no'] ?? null,
                    'engine_brand_additional' => $data['engine_brand_additional'] ?? null,
                    'engine_model_additional' => $data['engine_model_additional'] ?? null,
                    'engine_has_turbo_additional' => $bool($data['engine_has_turbo_additional'] ?? null),
                    'turbo_hp_additional' => $data['turbo_hp_additional'] ?? null,
                    'engine_no_additional' => $data['engine_no_additional'] ?? null,
                    'has_pev_additional' => $bool($data['has_pev_additional'] ?? null),
                    'pev_no_additional' => $data['pev_no_additional'] ?? null,
                    'updated_by' => auth()->id(),
                ];

                if (!$engine->exists) {
                    $payload['created_by'] = auth()->id();
                    $engine->id = (string) Str::uuid();
                }

                $engine->fill($payload);

                foreach ($uploads as $column => $path) {
                    $engine->{$column} = $path;
                }

                $engine->save();
            });

            return back()->with('success', 'Maklumat enjin berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ($uploads as $path) {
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
            'main_equipment_id' => ['nullable', 'string', 'max:255'],
            'additional_equipment_id' => ['nullable', 'string', 'max:255'],
            'equipment_marker' => ['nullable', 'in:0,1'],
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
            $equipment = LpiEquipment::firstOrNew(['lpi_inspection_id' => $lpi->id]);
            $equipment->fill([
                'main_equipment_id' => $data['main_equipment_id'] ?? null,
                'additional_equipment_id' => $data['additional_equipment_id'] ?? null,
                'updated_by' => auth()->id(),
            ]);

            if (!$equipment->exists) {
                $equipment->id = (string) Str::uuid();
                $equipment->created_by = auth()->id();
            }

            if (array_key_exists('equipment_marker', $data)) {
                $equipment->equipment_marker = (int) $data['equipment_marker'] === 1;
            }

            $equipment->save();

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

            'mtu_status' => ['nullable', 'in:0,1'],
            'mtu_condition' => ['nullable', 'in:0,1'],
            'MTU_no' => ['nullable', 'string', 'max:1000'],

            'ais_status' => ['nullable', 'in:0,1'],
            'ais_quantity' => ['nullable', 'integer', 'min:0'],
            'ais_condition' => ['nullable', 'in:0,1'],
            'ais_no' => ['nullable', 'string', 'max:1000'],

            'gps_status' => ['nullable', 'in:0,1'],
            'gps_quantity' => ['nullable', 'integer', 'min:0'],
            'gps_condition' => ['nullable', 'in:0,1'],

            'EMS_status' => ['nullable', 'in:0,1'],
            'EMS_quantity' => ['nullable', 'integer', 'min:0'],
            'EMS_condition' => ['nullable', 'in:0,1'],

            'shipping_lights_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'mtu_ais_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'EMS_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $picShipping = $this->saveUpload($request, 'shipping_lights_picture_path', $folder);
        $picMtuAis = $this->saveUpload($request, 'mtu_ais_picture_path', $folder);
        $picEms = $this->saveUpload($request, 'EMS_picture_path', $folder);

        try {
            DB::transaction(function () use ($data, $lpi, $picShipping, $picMtuAis, $picEms) {
                $record = LpiNavigationEquipment::firstOrNew(['lpi_inspection_id' => $lpi->id]);

                $bool = static fn($value) => is_null($value) ? null : ((int) $value === 1);

                $payload = [
                    'shipping_lights_status' => $bool($data['shipping_lights_status'] ?? null),
                    'shipping_lights_quantity' => $data['shipping_lights_quantity'] ?? null,
                    'shipping_lights_condition' => $bool($data['shipping_lights_condition'] ?? null),

                    'mtu_status' => $bool($data['mtu_status'] ?? null),
                    'mtu_condition' => $bool($data['mtu_condition'] ?? null),
                    'mtu_serial_no' => $data['MTU_no'] ?? null,

                    'ais_status' => $bool($data['ais_status'] ?? null),
                    'ais_quantity' => $data['ais_quantity'] ?? null,
                    'ais_condition' => $bool($data['ais_condition'] ?? null),
                    'ais_serial_no' => $data['ais_no'] ?? null,

                    'gps_status' => $bool($data['gps_status'] ?? null),
                    'gps_quantity' => $data['gps_quantity'] ?? null,
                    'gps_condition' => $bool($data['gps_condition'] ?? null),

                    'ems_status' => $bool($data['EMS_status'] ?? null),
                    'ems_quantity' => $data['EMS_quantity'] ?? null,
                    'ems_condition' => $bool($data['EMS_condition'] ?? null),
                    'updated_by' => auth()->id(),
                ];

                if (!$record->exists) {
                    $record->id = (string) Str::uuid();
                    $record->created_by = auth()->id();
                }

                $record->fill($payload);

                if ($picShipping) {
                    $record->shipping_lights_picture_path = $picShipping['path'];
                }

                if ($picMtuAis) {
                    $record->mtu_picture_path = $picMtuAis['path'];
                    $record->ais_picture_path = $picMtuAis['path'];
                }

                if ($picEms) {
                    $record->ems_picture_path = $picEms['path'];
                }

                $record->save();
            });

            return back()->with('success', 'Maklumat peralatan pelayaran berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$picShipping, $picMtuAis, $picEms] as $meta) {
                if (!empty($meta['path'])) {
                    Storage::disk('public')->delete($meta['path']);
                }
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

            'safety_raft' => ['nullable', 'in:0,1'],
            'safety_raft_quantity' => ['nullable', 'integer', 'min:0'],
            'safety_raft_condition' => ['nullable', 'in:0,1'],

            'jacket_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'raft_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'fire_extinguisher_picture_path' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        [$inspection, $lpi] = $this->ensureParents((int) $applicationId, 'LPI');

        $folder = 'inspection/lpi';
        $jacketPic = $this->saveUpload($request, 'jacket_picture_path', $folder);
        $raftPic = $this->saveUpload($request, 'raft_picture_path', $folder);
        $extPic = $this->saveUpload($request, 'fire_extinguisher_picture_path', $folder);

        try {
            DB::transaction(function () use ($data, $lpi, $jacketPic, $raftPic, $extPic) {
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

                        'safety_raft' => $toBool($data['safety_raft'] ?? null),
                        'safety_raft_quantity' => $data['safety_raft_quantity'] ?? null,
                        'safety_raft_condition' => $toBool($data['safety_raft_condition'] ?? null),

                        'jacket_picture_path' => $jacketPic['path'] ?? null,
                        'raft_picture_path' => $raftPic['path'] ?? null,
                        'fire_extinguisher_picture_path' => $extPic['path'] ?? null,

                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]
                );
            });

            return back()->with('success', 'Maklumat peralatan keselamatan berjaya disimpan.');
        } catch (\Throwable $e) {
            foreach ([$jacketPic, $raftPic, $extPic] as $m) {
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

            return to_route('PP-GE-01-B.PemeriksaanLPI.index')->with('success', 'Pemeriksaan LPI lengkap dan dihantar.');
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
                $applicationStatusCode = '90'; // Intermediate LPI Status 
                }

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

            return to_route('PP-GE-01-B.PemeriksaanLPI.index')->with('success', 'Pemeriksaan LPI lengkap dan dihantar.');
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
