<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
// use App\Models\PP_PPV_04_A\kelulusan_04a;
// use App\Models\PP_PPV_04_A\aktiviti_slp_04a;
// use App\Models\PP_PPV_04_A\laporan_lpi_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Str;
// use Illuminate\Support\Facades\Log;


use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLpi;
use App\Models\PP_PPV_04_A\ppv04aVesselLpiPeralatan;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Mail\JanaSuratKickoffMeetingppv04a;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;


class LaporanLPI04AController extends Controller
{


    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m5s5_laporan-lpi.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '121')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s5_laporan-lpi.index', compact('applications'));
    }

    public function report_lpi($uuid)
    {
        $application = ppv04aVesselApplication::findOrFail($uuid);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        // Get existing LPI data if it exists
        $lpiData = ppv04aVesselLpi::where('application_id', $application->id)->first();

        // Get existing fishing equipment data if it exists
        $fishingEquipment = ppv04aVesselLpiPeralatan::where('application_id', $application->id)->get();

        return view('app.application.PP_PPV_04_A.laporanLPI', compact('application', 'lpiData', 'logs','fishingEquipment'));
    }

    public function save(Request $request, $uuid)
    {
        $validated = $this->validateLpi($request);
        $application = ppv04aVesselApplication::findOrFail($uuid);

        DB::beginTransaction();

        try {
            $this->persistLpiData($application, $validated, $request);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Borang LPI berjaya disimpan.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[LaporanLPI04AController@save] gagal menyimpan borang LPI', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan borang: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function submit(Request $request, $uuid)
    {
        $validated = $this->validateLpi($request);
        $application = ppv04aVesselApplication::findOrFail($uuid);

        DB::beginTransaction();

        try {
            $this->persistLpiData($application, $validated, $request);

            $nextStatus = CodeMaster::where('type', 'ppv04a-BDN')
                ->where('code', '122')
                ->first();

            $application->update([
                'application_status_id' => optional($nextStatus)->id,
                'sequence_no' => '122',
                'status' => optional($nextStatus)->name ?? 'Menunggu Semakan Lesen',
                'updated_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Borang LPI berjaya dihantar.',
                'redirect_url' => route('permohonan-vesel.laporan-lpi.index'),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[LaporanLPI04AController@submit] gagal menghantar borang LPI', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menghantar borang: ' . $e->getMessage(),
            ], 500);
        }
    }

    protected function validateLpi(Request $request): array
    {
        return $request->validate([
            // Maklumat Vesel
            'ditebuk' => 'nullable|in:0,1',
            'dicat_terang_vesel' => 'nullable|in:0,1',
            'ulasan_vesel' => 'nullable|string|max:1000',
            'dicat_betul' => 'nullable|in:0,1',
            'dicat_terang' => 'nullable|in:0,1',
            'kod_zon' => 'nullable|in:0,1',
            'huruf_kod_zon' => 'nullable|string|max:50',
            'di_atas_bumbung' => 'nullable|in:0,1',
            'rumah_kemudi_ulasan' => 'nullable|string|max:1000',
            'paku_penanda_lebar' => 'nullable|in:0,1',
            'paku_penanda_lebar_ulasan' => 'nullable|string|max:1000',
            'tanda_di_bahagian_laluan' => 'nullable|in:0,1',
            'huruf_kod_tanda' => 'nullable|string|max:50',
            'tanda_penukul_besi_ulasan' => 'nullable|string|max:1000',
            'tin_plate_ada' => 'nullable|in:0,1',
            'no_tin_plate' => 'nullable|string|max:100',
            'tin_plate_ulasan' => 'nullable|string|max:1000',
            'dipasang' => 'nullable|in:0,1',
            'imbasan' => 'nullable|in:0,1',
            'gambar_kod_qr' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'ulasan_qr' => 'nullable|string|max:1000',
            'jalur_putih' => 'nullable|in:0,1',
            'dicat_terang_kemudi' => 'nullable|in:0,1',
            'bilangan_net_drum' => 'nullable|string|max:100',
            'ulasan_kemudi' => 'nullable|string|max:1000',
            'panjang' => 'nullable|numeric|min:0',
            'lebar' => 'nullable|numeric|min:0',
            'dalam' => 'nullable|numeric|min:0',
            'muatan' => 'nullable|numeric|min:0',
            'ukuran_a' => 'nullable|string|max:100',
            'ukuran_b' => 'nullable|string|max:100',
            'ukuran_c' => 'nullable|string|max:100',
            'ukuran_d' => 'nullable|string|max:100',
            'ukuran_e' => 'nullable|string|max:100',
            'ukuran_f' => 'nullable|string|max:100',
            'gambar_keseluruhan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_sisi_kiri' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_sisi_kanan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_hadapan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_belakang' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Maklumat Enjin
            'jenama' => 'nullable|string|max:100',
            'model' => 'nullable|string|max:100',
            'turbo' => 'nullable|in:0,1',
            'kuasa_kuda' => 'nullable|string|max:100',
            'no_enjin' => 'nullable|string|max:100',
            'penandaan_pev' => 'nullable|in:0,1',
            'no_pev' => 'nullable|string|max:100',
            'gambar_enjin' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_no_enjin' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_penanda_pev' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_turbo' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_generator' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Peralatan Pelayaran
            'status_lampu' => 'nullable|in:0,1',
            'kuantiti_lampu' => 'nullable|numeric|min:0',
            'keadaan_lampu' => 'nullable|in:0,1',
            'status_mtu' => 'nullable|in:0,1',
            'kuantiti_mtu' => 'nullable|numeric|min:0',
            'keadaan_mtu' => 'nullable|in:0,1',
            'status_ais' => 'nullable|in:0,1',
            'kuantiti_ais' => 'nullable|numeric|min:0',
            'keadaan_ais' => 'nullable|in:0,1',
            'status_gps' => 'nullable|in:0,1',
            'kuantiti_gps' => 'nullable|numeric|min:0',
            'keadaan_gps' => 'nullable|in:0,1',
            'status_cctv' => 'nullable|in:0,1',
            'kuantiti_cctv' => 'nullable|numeric|min:0',
            'keadaan_cctv' => 'nullable|in:0,1',
            'gambar_mtu_ais' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_lampu' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_cctv' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Peralatan Keselamatan
            'status_jaket' => 'nullable|in:0,1',
            'kuantiti_jaket' => 'nullable|numeric|min:0',
            'keadaan_jaket' => 'nullable|in:0,1',
            'status_boya' => 'nullable|in:0,1',
            'kuantiti_boya' => 'nullable|numeric|min:0',
            'keadaan_boya' => 'nullable|in:0,1',
            'status_alat' => 'nullable|in:0,1',
            'kuantiti_alat' => 'nullable|numeric|min:0',
            'keadaan_alat' => 'nullable|in:0,1',
            'status_rakit' => 'nullable|in:0,1',
            'kuantiti_rakit' => 'nullable|numeric|min:0',
            'keadaan_rakit' => 'nullable|in:0,1',
            'status_radio' => 'nullable|in:0,1',
            'kuantiti_radio' => 'nullable|numeric|min:0',
            'keadaan_radio' => 'nullable|in:0,1',
            'gambar_jaket_keselamatan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_alat_pemadam_api' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Kelengkapan Menangkap Ikan
            'echo_sounder' => 'nullable|in:0,1',
            'sonar' => 'nullable|in:0,1',
            'net_hauler' => 'nullable|in:0,1',
            'power_block' => 'nullable|in:0,1',
            'petak_ikan' => 'nullable|string|max:100',
            'rsw' => 'nullable|in:0,1',

            // Butiran Pemeriksaan
            'keadaan_vesel' => 'nullable|string|in:baik,sederhana,buruk',
            'ketulinan_vesel' => 'nullable|in:1,0',
            'jenis_kulit' => 'nullable|string|in:kayu,keluli,gentiankaca',
            'jenis_vesel' => 'nullable|string|in:binabarutempatan,binabaruluar,terpakaitempatan,terpakailuar',
            'tarikh_pemeriksaan' => 'nullable|date',
            'lokasi' => 'nullable|string|max:255',
            'borang_kehadiran' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:2048',
            'gambar_vesel_semak' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_pemeriksa_pemilik' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',

            // Fishing Equipment
            'tools_found' => 'nullable|in:0,1',
            'equipment_items' => 'nullable|array',
            'equipment_items.*.equipment_name' => 'nullable|string|max:255',
            'equipment_items.*.equipment_type' => 'nullable|string|max:255',
            'equipment_items.*.quantity' => 'nullable|integer|min:1',
            'equipment_items.*.notes' => 'nullable|string|max:1000',
        ]);
    }

    protected function persistLpiData(ppv04aVesselApplication $application, array $validated, Request $request): ppv04aVesselLpi
    {
        $lpi = ppv04aVesselLpi::firstOrNew(['application_id' => $application->id]);

        if (!$lpi->exists) {
            $lpi->application_id = $application->id;
            $lpi->created_by = Auth::id();
        }

        // Maklumat Vesel
        $lpi->registration_number_is_punch = $validated['ditebuk'] ?? null;
        $lpi->registration_number_is_paint = $validated['dicat_terang_vesel'] ?? null;
        $lpi->registration_number_comment = $validated['ulasan_vesel'] ?? null;
        $lpi->pilot_house_paint_true = $validated['dicat_betul'] ?? null;
        $lpi->pilot_house_paint_bright = $validated['dicat_terang'] ?? null;
        $lpi->pilot_house_has_zone_code = $validated['kod_zon'] ?? null;
        $lpi->pilot_house_alphabet = $validated['huruf_kod_zon'] ?? null;
        $lpi->pilot_house_on_roof = $validated['di_atas_bumbung'] ?? null;
        $lpi->pilot_house_comment = $validated['rumah_kemudi_ulasan'] ?? null;
        $lpi->width_marker_nail = $validated['paku_penanda_lebar'] ?? null;
        $lpi->width_marker_nail_comment = $validated['paku_penanda_lebar_ulasan'] ?? null;
        $lpi->iron_hammer_marker = $validated['tanda_di_bahagian_laluan'] ?? null;
        $lpi->iron_hammer_alphabet = $validated['huruf_kod_tanda'] ?? null;
        $lpi->iron_hammer_comment = $validated['tanda_penukul_besi_ulasan'] ?? null;
        $lpi->has_tin_plate = $validated['tin_plate_ada'] ?? null;
        $lpi->tin_plate_no = $validated['no_tin_plate'] ?? null;
        $lpi->tin_plate_comment = $validated['tin_plate_ulasan'] ?? null;
        $lpi->has_qr_code = $validated['dipasang'] ?? null;
        $lpi->qr_code_is_working = $validated['imbasan'] ?? null;
        $lpi->qr_picture_comment = $validated['ulasan_qr'] ?? null;
        $lpi->has_white_stripes = $validated['jalur_putih'] ?? null;
        $lpi->white_stripes_is_bright = $validated['dicat_terang_kemudi'] ?? null;
        $lpi->net_drum_quantity = $validated['bilangan_net_drum'] ?? null;
        $lpi->pukat_tunda_comment = $validated['ulasan_kemudi'] ?? null;
        $lpi->length_udv = $validated['panjang'] ?? null;
        $lpi->width_udv = $validated['lebar'] ?? null;
        $lpi->depth_udv = $validated['dalam'] ?? null;
        $lpi->grt_total = $validated['muatan'] ?? null;
        $lpi->ugv_a = $validated['ukuran_a'] ?? null;
        $lpi->ugv_b = $validated['ukuran_b'] ?? null;
        $lpi->ugv_c = $validated['ukuran_c'] ?? null;
        $lpi->ugv_d = $validated['ukuran_d'] ?? null;
        $lpi->ugv_e = $validated['ukuran_e'] ?? null;
        $lpi->ugv_f = $validated['ukuran_f'] ?? null;

        // Maklumat Enjin
        $lpi->engine_brand = $validated['jenama'] ?? null;
        $lpi->engine_model = $validated['model'] ?? null;
        $lpi->engine_has_turbo = $validated['turbo'] ?? null;
        $lpi->turbo_hp = $validated['kuasa_kuda'] ?? null;
        $lpi->engine_no = $validated['no_enjin'] ?? null;
        $lpi->has_pev = $validated['penandaan_pev'] ?? null;
        $lpi->pev_no = $validated['no_pev'] ?? null;

        // Peralatan Pelayaran
        $lpi->shipping_lights_status = $validated['status_lampu'] ?? null;
        $lpi->shipping_lights_quantity = $validated['kuantiti_lampu'] ?? null;
        $lpi->shipping_lights_condition = $validated['keadaan_lampu'] ?? null;
        $lpi->mtu_status = $validated['status_mtu'] ?? null;
        $lpi->mtu_quantity = $validated['kuantiti_mtu'] ?? null;
        $lpi->mtu_condition = $validated['keadaan_mtu'] ?? null;
        $lpi->ais_status = $validated['status_ais'] ?? null;
        $lpi->ais_quantity = $validated['kuantiti_ais'] ?? null;
        $lpi->ais_condition = $validated['keadaan_ais'] ?? null;
        $lpi->gps_status = $validated['status_gps'] ?? null;
        $lpi->gps_quantity = $validated['kuantiti_gps'] ?? null;
        $lpi->gps_condition = $validated['keadaan_gps'] ?? null;
        $lpi->cctv_status = $validated['status_cctv'] ?? null;
        $lpi->cctv_quantity = $validated['kuantiti_cctv'] ?? null;
        $lpi->cctv_condition = $validated['keadaan_cctv'] ?? null;

        // Peralatan Keselamatan
        $lpi->jacket_status = $validated['status_jaket'] ?? null;
        $lpi->jacket_quantity = $validated['kuantiti_jaket'] ?? null;
        $lpi->jacket_condition = $validated['keadaan_jaket'] ?? null;
        $lpi->bouya_status = $validated['status_boya'] ?? null;
        $lpi->bouya_quantity = $validated['kuantiti_boya'] ?? null;
        $lpi->bouya_condition = $validated['keadaan_boya'] ?? null;
        $lpi->fire_extinguisher_status = $validated['status_alat'] ?? null;
        $lpi->fire_extinguisher_quantity = $validated['kuantiti_alat'] ?? null;
        $lpi->fire_extinguisher_condition = $validated['keadaan_alat'] ?? null;
        $lpi->life_raft_status = $validated['status_rakit'] ?? null;
        $lpi->life_raft_quantity = $validated['kuantiti_rakit'] ?? null;
        $lpi->life_raft_condition = $validated['keadaan_rakit'] ?? null;
        $lpi->wireless_radio_status = $validated['status_radio'] ?? null;
        $lpi->wireless_radio_quantity = $validated['kuantiti_radio'] ?? null;
        $lpi->wireless_radio_condition = $validated['keadaan_radio'] ?? null;

        // Kelengkapan Menangkap Ikan
        $lpi->has_echo_sounder = $validated['echo_sounder'] ?? null;
        $lpi->has_sonar = $validated['sonar'] ?? null;
        $lpi->has_net_hauler = $validated['net_hauler'] ?? null;
        $lpi->has_power_block = $validated['power_block'] ?? null;
        $lpi->fish_compartment_quantity = $validated['petak_ikan'] ?? null;
        $lpi->has_rsw = $validated['rsw'] ?? null;

        // Butiran Pemeriksaan
        $lpi->vessel_condition = $validated['keadaan_vesel'] ?? null;
        if (array_key_exists('ketulinan_vesel', $validated) && $validated['ketulinan_vesel'] !== null && $validated['ketulinan_vesel'] !== '') {
            $lpi->vessel_purity = in_array($validated['ketulinan_vesel'], [1, '1', true], true) ? 1 : 0;
        } else {
            $lpi->vessel_purity = null;
        }
        $lpi->vessel_skin_type = $validated['jenis_kulit'] ?? null;
        $lpi->vessel_skin_status = $validated['jenis_vesel'] ?? null;
        $lpi->inspection_date = $validated['tarikh_pemeriksaan'] ?? null;
        $lpi->inspection_location = $validated['lokasi'] ?? null;

        // Handle file uploads
        if ($request->hasFile('gambar_kod_qr')) {
            $lpi->qr_picture_path = $request->file('gambar_kod_qr')->store('lpi/qr', 'public');
        }
        if ($request->hasFile('gambar_keseluruhan')) {
            $lpi->vessel_picture_overall_path = $request->file('gambar_keseluruhan')->store('lpi/vessel', 'public');
        }
        if ($request->hasFile('gambar_sisi_kiri')) {
            $lpi->vessel_picture_left_path = $request->file('gambar_sisi_kiri')->store('lpi/vessel', 'public');
        }
        if ($request->hasFile('gambar_sisi_kanan')) {
            $lpi->vessel_picture_right_path = $request->file('gambar_sisi_kanan')->store('lpi/vessel', 'public');
        }
        if ($request->hasFile('gambar_hadapan')) {
            $lpi->vessel_picture_front_path = $request->file('gambar_hadapan')->store('lpi/vessel', 'public');
        }
        if ($request->hasFile('gambar_belakang')) {
            $lpi->vessel_picture_back_path = $request->file('gambar_belakang')->store('lpi/vessel', 'public');
        }
        if ($request->hasFile('gambar_enjin')) {
            $lpi->engine_picture_path = $request->file('gambar_enjin')->store('lpi/engine', 'public');
        }
        if ($request->hasFile('gambar_no_enjin')) {
            $lpi->engine_no_picture_path = $request->file('gambar_no_enjin')->store('lpi/engine', 'public');
        }
        if ($request->hasFile('gambar_penanda_pev')) {
            $lpi->pev_no_picture_comment = $request->file('gambar_penanda_pev')->store('lpi/engine', 'public');
        }
        if ($request->hasFile('gambar_turbo')) {
            $lpi->turbo_picture_path = $request->file('gambar_turbo')->store('lpi/engine', 'public');
        }
        if ($request->hasFile('gambar_generator')) {
            $lpi->generator_picture_path = $request->file('gambar_generator')->store('lpi/engine', 'public');
        }
        if ($request->hasFile('gambar_mtu_ais')) {
            $lpi->mtu_ais_picture_path = $request->file('gambar_mtu_ais')->store('lpi/equipment', 'public');
        }
        if ($request->hasFile('gambar_lampu')) {
            $lpi->shipping_lights_picture_path = $request->file('gambar_lampu')->store('lpi/equipment', 'public');
        }
        if ($request->hasFile('gambar_cctv')) {
            $lpi->cctv_picture_path = $request->file('gambar_cctv')->store('lpi/equipment', 'public');
        }
        if ($request->hasFile('gambar_jaket_keselamatan')) {
            $lpi->jacket_picture_path = $request->file('gambar_jaket_keselamatan')->store('lpi/safety', 'public');
        }
        if ($request->hasFile('gambar_alat_pemadam_api')) {
            $lpi->fire_extinguisher_picture_path = $request->file('gambar_alat_pemadam_api')->store('lpi/safety', 'public');
        }
        if ($request->hasFile('borang_kehadiran')) {
            $lpi->inspection_form_path = $request->file('borang_kehadiran')->store('lpi/inspection', 'public');
        }
        if ($request->hasFile('gambar_vesel_semak')) {
            $lpi->vessel_picture_during_path = $request->file('gambar_vesel_semak')->store('lpi/inspection', 'public');
        }
        if ($request->hasFile('gambar_pemeriksa_pemilik')) {
            $lpi->inspector_owner_picture_path = $request->file('gambar_pemeriksa_pemilik')->store('lpi/inspection', 'public');
        }

        $lpi->updated_by = Auth::id();
        $lpi->save();

        $this->syncFishingEquipment($application, $validated);

        return $lpi;
    }

    protected function syncFishingEquipment(ppv04aVesselApplication $application, array $validated): void
    {
        if (isset($validated['tools_found']) && (int) $validated['tools_found'] === 1) {
            ppv04aVesselLpiPeralatan::where('application_id', $application->id)->delete();

            if (isset($validated['equipment_items']) && is_array($validated['equipment_items'])) {
                foreach ($validated['equipment_items'] as $item) {
                    if (!empty($item['equipment_name'])) {
                        $equipment = new ppv04aVesselLpiPeralatan();
                        $equipment->application_id = $application->id;
                        $equipment->tools_found = true;
                        $equipment->equipment_name = $item['equipment_name'];
                        $equipment->equipment_type = $item['equipment_type'] ?? null;
                        $equipment->quantity = $item['quantity'] ?? 1;
                        $equipment->notes = $item['notes'] ?? null;
                        $equipment->created_by = Auth::id();
                        $equipment->updated_by = Auth::id();
                        $equipment->save();
                    }
                }
            }
        } else {
            ppv04aVesselLpiPeralatan::where('application_id', $application->id)->delete();
        }
    }

}








//     public function index()
//     {
//         // Migration-safe: render even if tables/models are not ready
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@index] permohonan_04a unavailable: '.$e->getMessage());
//             $applications = collect([
//                 (object) [
//                     'uuid' => 'DEMO-UUID-001',
//                     'no_kelulusan_perolehan' => 'KEL-001',
//                     'no_pendaftaran_vesel' => 'VES-001',
//                     'no_rujukan' => 'VSL-2025-0001',
//                     'status_permohonan' => 'Dalam Proses',
//                     'jenis_permohonan' => 'Permohonan Baru',
//                     'tarikh_permohonan' => now()->toDateString(),
//                 ],
//             ]);
//         }

//         return view('app.application.PP_PPV_04_A.m5s5_laporan-lpi.index', compact('applications'));
//     }
//     public function report_lpi($uuid)
//     {
//         // Migration-safe data loading
//         $application = null;
//         $kelulusan = null;
//         $aktivitiList = collect();
//         $kelulusanLoaded = false;

//         try { $application = permohonan_04a::where('uuid', $uuid)->first(); } catch (\Throwable $e) {
//             Log::info('[LaporanLPI04AController@report_lpi] permohonan_04a unavailable: '.$e->getMessage());
//         }

//         try {
//             $kelulusan = kelulusan_04a::where('uuid', $uuid)->first();
//             $kelulusanLoaded = (bool) $kelulusan;
//         } catch (\Throwable $e) {
//             Log::info('[LaporanLPI04AController@report_lpi] kelulusan_04a unavailable: '.$e->getMessage());
//         }
//         if (!$kelulusan) {
//             $kelulusan = (object) [
//                 'uuid' => $uuid,
//                 'nama_pemeriksa_satu' => 'DEMO',
//             ];
//         }

//         if ($kelulusanLoaded && empty($kelulusan->nama_pemeriksa_satu)) {
//             return redirect()->route('kelulusan-vesel.tarikh-hadir.index')
//                 ->with('error', 'Sila lengkapkan Perlu SLP terlebih dahulu.');
//         }

//         try { $aktivitiList = aktiviti_slp_04a::where('kelulusan_uuid', $uuid)->get(); } catch (\Throwable $e) {}

//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $uuid]);
//             $laporanlpi->kelulusan_uuid = $uuid;
//         } catch (\Throwable $e) {
//             Log::info('[LaporanLPI04AController@report_lpi] laporan_lpi_04a unavailable: '.$e->getMessage());
//             $laporanlpi = (object) ['kelulusan_uuid' => $uuid];
//         }

//         return view('app.application.PP_PPV_04_A.laporanLPI', compact('application', 'kelulusan', 'aktivitiList', 'laporanlpi'));
//     }

//     public function submit1(Request $request)
//     {
//         // Migration-safe validation: flexible, avoid exists:
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Paku_Pena_Leb' => 'nullable|string',
//             'Paku_Pena_Leb_ulasan' => 'nullable|string',
//             'cat_deng_betu' => 'nullable|string',
//             'cat_deng_tera' => 'nullable|string',
//             'kod_zon' => 'nullable|string',
//             'Huru_Kod_Zon' => 'nullable|string',
//             'Di_atas_bumb' => 'nullable|string',
//             'ruma_kemu_ulasan' => 'nullable|string',
//             'Besi_Tand_di_Baha_Lalu' => 'nullable|string',
//             'Besi_Huru_Kod_Tand' => 'nullable|string',
//             'Besi_ulasan' => 'nullable|string',
//             'Pendaftaran_Vese_Dite' => 'nullable|string',
//             'Pendaftaran_Vese_Dicat_Deng_Tera' => 'nullable|string',
//             'Pendaftaran_Vese_ulasan' => 'nullable|string',
//             'QR_Code_Dipa' => 'nullable|string',
//             'QR_Code_imba' => 'nullable|string',
//             'QR_Code_ulasan' => 'nullable|string',
//             'vese_puka_Jalu_Puti' => 'nullable|string',
//             'vese_puka_Dicat_Deng_Tera' => 'nullable|string',
//             'vese_puka_Bila_Net_Drum' => 'nullable|string',
//             'vese_puka_ulasan' => 'nullable|string',
//             'panjang' => 'nullable',
//             'lebar' => 'nullable',
//             'dalam' => 'nullable',
//             'muatan' => 'nullable',
//             'ukuran_a' => 'nullable',
//             'ukuran_b' => 'nullable',
//             'ukuran_c' => 'nullable',
//             'ukuran_d' => 'nullable',
//             'ukuran_e' => 'nullable',
//             'ukuran_f' => 'nullable',
//             'Gam_Sis_Kir' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Sis_Kan' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Hada' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Bela' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Kese' => 'nullable|file|mimes:pdf,jpg,png',
//         ]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);

//         // $laporanlpi = laporan_lpi_04a::firstOrCreate(
//         // ['kelulusan_uuid' => $request->kelulusan_uuid],
//         // ['kelulusan_uuid' => $request->kelulusan_uuid]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew([
//         // 'kelulusan_uuid' => $request->kelulusan_uuid]);
//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Paku_Pena_Leb = $request->Paku_Pena_Leb;
//             $laporanlpi->Paku_Pena_Leb_ulasan = $request->Paku_Pena_Leb_ulasan;
//             $laporanlpi->cat_deng_betu = $request->cat_deng_betu;
//             $laporanlpi->cat_deng_tera = $request->cat_deng_tera;
//             $laporanlpi->kod_zon = $request->kod_zon;
//             $laporanlpi->Huru_Kod_Zon = $request->Huru_Kod_Zon;
//             $laporanlpi->Di_atas_bumb = $request->Di_atas_bumb;
//             $laporanlpi->ruma_kemu_ulasan = $request->ruma_kemu_ulasan;
//             $laporanlpi->Besi_Tand_di_Baha_Lalu = $request->Besi_Tand_di_Baha_Lalu;
//             $laporanlpi->Besi_Huru_Kod_Tand = $request->Besi_Huru_Kod_Tand;
//             $laporanlpi->Besi_ulasan = $request->Besi_ulasan;
//             $laporanlpi->Pendaftaran_Vese_Dite = $request->Pendaftaran_Vese_Dite;
//             $laporanlpi->Pendaftaran_Vese_Dicat_Deng_Tera = $request->Pendaftaran_Vese_Dicat_Deng_Tera;
//             $laporanlpi->Pendaftaran_Vese_ulasan = $request->Pendaftaran_Vese_ulasan;
//             $laporanlpi->QR_Code_Dipa = $request->QR_Code_Dipa;
//             $laporanlpi->QR_Code_imba = $request->QR_Code_imba;
//             $laporanlpi->QR_Code_ulasan = $request->QR_Code_ulasan;
//             $laporanlpi->vese_puka_Jalu_Puti = $request->vese_puka_Jalu_Puti;
//             $laporanlpi->vese_puka_Dicat_Deng_Tera = $request->vese_puka_Dicat_Deng_Tera;
//             $laporanlpi->vese_puka_Bila_Net_Drum = $request->vese_puka_Bila_Net_Drum;
//             $laporanlpi->vese_puka_ulasan = $request->vese_puka_ulasan;
//             $laporanlpi->panjang = $request->panjang;
//             $laporanlpi->lebar = $request->lebar;
//             $laporanlpi->dalam = $request->dalam;
//             $laporanlpi->muatan = $request->muatan;
//             $laporanlpi->ukuran_a = $request->ukuran_a;
//             $laporanlpi->ukuran_b = $request->ukuran_b;
//             $laporanlpi->ukuran_c = $request->ukuran_c;
//             $laporanlpi->ukuran_d = $request->ukuran_d;
//             $laporanlpi->ukuran_e = $request->ukuran_e;
//             $laporanlpi->ukuran_f = $request->ukuran_f;
//             if ($request->hasFile('Gam_Sis_Kir')) { $laporanlpi->Gam_Sis_Kir = $request->file('Gam_Sis_Kir')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Sis_Kan')) { $laporanlpi->Gam_Sis_Kan = $request->file('Gam_Sis_Kan')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Hada')) { $laporanlpi->Gam_Hada = $request->file('Gam_Hada')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Bela')) { $laporanlpi->Gam_Bela = $request->file('Gam_Bela')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Kese')) { $laporanlpi->Gam_Kese = $request->file('Gam_Kese')->store('laporan_lpi_04a', 'public'); }
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit1] write skipped (migration): '.$e->getMessage());
//         }

//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'maklumatveselLPI');

//     }

//     public function submit2(Request $request)
//     {
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Jenama' => 'nullable|string',
//             'Model' => 'nullable|string',
//             'Turbo' => 'nullable|string',
//             'kua_kuda' => 'nullable|string',
//             'No_Enjin' => 'nullable|string',
//             'Pena_Enj_Ves' => 'nullable|string',
//             'No_PEV' => 'nullable|string',
//             'Gam_Enjin' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_No_Enjin' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Pena_Enjin_Ves' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Tur' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Gene' => 'nullable|file|mimes:pdf,jpg,png',

//         ]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);

//         // $laporanlpi = laporan_lpi_04a::firstOrNew([
//         //     'kelulusan_uuid' => $request->kelulusan_uuid
//         // ]);
//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Jenama = $request->Jenama;
//             $laporanlpi->Model = $request->Model;
//             $laporanlpi->Turbo = $request->Turbo;
//             $laporanlpi->kua_kuda = $request->kua_kuda;
//             $laporanlpi->No_Enjin = $request->No_Enjin;
//             $laporanlpi->Pena_Enj_Ves = $request->Pena_Enj_Ves;
//             $laporanlpi->No_PEV = $request->No_PEV;
//             if ($request->hasFile('Gam_Enjin')) { $laporanlpi->Gam_Enjin = $request->file('Gam_Enjin')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_No_Enjin')) { $laporanlpi->Gam_No_Enjin = $request->file('Gam_No_Enjin')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Pena_Enjin_Ves')) { $laporanlpi->Gam_Pena_Enjin_Ves = $request->file('Gam_Pena_Enjin_Ves')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Tur')) { $laporanlpi->Gam_Tur = $request->file('Gam_Tur')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Gene')) { $laporanlpi->Gam_Gene = $request->file('Gam_Gene')->store('laporan_lpi_04a', 'public'); }
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit2] write skipped (migration): '.$e->getMessage());
//         }

//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'maklumatenjin');
//     }

//     public function submit3(Request $request)
//     {
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Lam_Pela_status' => 'nullable|string',
//             'Lam_Pela_kuantiti' => 'nullable|string',
//             'Lam_Pela_keadaan' => 'nullable|string',
//             'MTU_status' => 'nullable|string',
//             'MTU_kuantiti' => 'nullable|string',
//             'MTU_keadaan' => 'nullable|string',
//             'AIS_status' => 'nullable|string',
//             'AIS_kuantiti' => 'nullable|string',
//             'AIS_keadaan' => 'nullable|string',
//             'GPS_status' => 'nullable|string',
//             'GPS_kuantiti' => 'nullable|string',
//             'GPS_keadaan' => 'nullable|string',
//             'Gam_MTU_AIS' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Lamp_Pela' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_QR_Code' => 'nullable|file|mimes:pdf,jpg,png',

//         ]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);

//         // $laporanlpi = laporan_lpi_04a::firstOrNew([
//         //     'kelulusan_uuid' => $request->kelulusan_uuid
//         // ]);
//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Lam_Pela_status = $request->Lam_Pela_status;
//             $laporanlpi->Lam_Pela_kuantiti = $request->Lam_Pela_kuantiti;
//             $laporanlpi->Lam_Pela_keadaan = $request->Lam_Pela_keadaan;
//             $laporanlpi->MTU_status = $request->MTU_status;
//             $laporanlpi->MTU_kuantiti = $request->MTU_kuantiti;
//             $laporanlpi->MTU_keadaan = $request->MTU_keadaan;
//             $laporanlpi->AIS_status = $request->AIS_status;
//             $laporanlpi->AIS_kuantiti = $request->AIS_kuantiti;
//             $laporanlpi->AIS_keadaan = $request->AIS_keadaan;
//             $laporanlpi->GPS_status = $request->GPS_status;
//             $laporanlpi->GPS_kuantiti = $request->GPS_kuantiti;
//             $laporanlpi->GPS_keadaan = $request->GPS_keadaan;
//             if ($request->hasFile('Gam_MTU_AIS')) { $laporanlpi->Gam_MTU_AIS = $request->file('Gam_MTU_AIS')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Lamp_Pela')) { $laporanlpi->Gam_Lamp_Pela = $request->file('Gam_Lamp_Pela')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_QR_Code')) { $laporanlpi->Gam_QR_Code = $request->file('Gam_QR_Code')->store('laporan_lpi_04a', 'public'); }
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit3] write skipped (migration): '.$e->getMessage());
//         }
//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'alatpelayaran');
//     }

//     public function submit4(Request $request)
//     {
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Jake_kese_status' => 'nullable|string',
//             'Jake_kese_kuantiti' => 'nullable|string',
//             'Jake_kese_keadaan' => 'nullable|string',
//             'Boya_kese_status' => 'nullable|string',
//             'Boya_kese_kuantiti' => 'nullable|string',
//             'Boya_kese_keadaan' => 'nullable|string',
//             'pema_api_status' => 'nullable|string',
//             'pema_api_kuantiti' => 'nullable|string',
//             'pema_api_keadaan' => 'nullable|string',
//             'Rakit_Kese_status' => 'nullable|string',
//             'Rakit_Kese_kuantiti' => 'nullable|string',
//             'Rakit_Kese_keadaan' => 'nullable|string',
//             'Radio_Wire_status' => 'nullable|string',
//             'Radio_Wire_kuantiti' => 'nullable|string',
//             'Radio_Wire_keadaan' => 'nullable|string',
//             'Gam_Jaket_Kese' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Alat_Pema_Api' => 'nullable|file|mimes:pdf,jpg,png',

//         ]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);

//         // $laporanlpi = laporan_lpi_04a::firstOrNew([
//         //     'kelulusan_uuid' => $request->kelulusan_uuid
//         // ]);
//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Jake_kese_status = $request->Jake_kese_status;
//             $laporanlpi->Jake_kese_kuantiti = $request->Jake_kese_kuantiti;
//             $laporanlpi->Jake_kese_keadaan = $request->Jake_kese_keadaan;
//             $laporanlpi->Boya_kese_status = $request->Boya_kese_status;
//             $laporanlpi->Boya_kese_kuantiti = $request->Boya_kese_kuantiti;
//             $laporanlpi->Boya_kese_keadaan = $request->Boya_kese_keadaan;
//             $laporanlpi->pema_api_status = $request->pema_api_status;
//             $laporanlpi->pema_api_kuantiti = $request->pema_api_kuantiti;
//             $laporanlpi->pema_api_keadaan = $request->pema_api_keadaan;
//             $laporanlpi->Rakit_Kese_status = $request->Rakit_Kese_status;
//             $laporanlpi->Rakit_Kese_kuantiti = $request->Rakit_Kese_kuantiti;
//             $laporanlpi->Rakit_Kese_keadaan = $request->Rakit_Kese_keadaan;
//             $laporanlpi->Radio_Wire_status = $request->Radio_Wire_status;
//             $laporanlpi->Radio_Wire_kuantiti = $request->Radio_Wire_kuantiti;
//             $laporanlpi->Radio_Wire_keadaan = $request->Radio_Wire_keadaan;
//             if ($request->hasFile('Gam_Jaket_Kese')) { $laporanlpi->Gam_Jaket_Kese = $request->file('Gam_Jaket_Kese')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Alat_Pema_Api')) { $laporanlpi->Gam_Alat_Pema_Api = $request->file('Gam_Alat_Pema_Api')->store('laporan_lpi_04a', 'public'); }
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit4] write skipped (migration): '.$e->getMessage());
//         }
//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'alatkeselamatan');
//     }

//     public function submit5(Request $request)
//     {
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Echo_Sound' => 'nullable|string',
//             'Sonar' => 'nullable|string',
//             'Net_Hauler' => 'nullable|string',

//             'Power_Block' => 'nullable|string',
//             'Bila_Peta_Ikan' => 'nullable|string',
//             'RSW' => 'nullable|string',

//         ]);
//         // $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);

//         // $laporanlpi = laporan_lpi_04a::firstOrNew([
//         //     'kelulusan_uuid' => $request->kelulusan_uuid
//         // ]);
//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Echo_Sound = $request->Echo_Sound;
//             $laporanlpi->Sonar = $request->Sonar;
//             $laporanlpi->Net_Hauler = $request->Net_Hauler;
//             $laporanlpi->Power_Block = $request->Power_Block;
//             $laporanlpi->Bila_Peta_Ikan = $request->Bila_Peta_Ikan;
//             $laporanlpi->RSW = $request->RSW;
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit5] write skipped (migration): '.$e->getMessage());
//         }
//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'kelengkapan');
//     }

//     public function submit6(Request $request)
//     {
//         $request->validate([
//             'kelulusan_uuid' => 'required|string',
//             'Keadaan_ves' => 'nullable|string',
//             'Ketulenan_Ves' => 'nullable|string',
//             'Jenis_kulit' => 'nullable|string',
//             'Status_Kulit' => 'nullable|string',
//             'Tarikh_pemerik' => 'nullable|string',
//             'Loka_Pemeriksa_Ves' => 'nullable|string',
//             'Borang_hadir' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Ves_Sem_Pemerik' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Pemeriksa_Pemilik' => 'nullable|file|mimes:pdf,jpg,png',

//         ]);

//         try {
//             $laporanlpi = laporan_lpi_04a::firstOrNew(['kelulusan_uuid' => $request->kelulusan_uuid]);
//             $laporanlpi->Keadaan_ves = $request->Keadaan_ves;
//             $laporanlpi->Ketulenan_Ves = $request->Ketulenan_Ves;
//             $laporanlpi->Jenis_kulit = $request->Jenis_kulit;
//             $laporanlpi->Status_Kulit = $request->Status_Kulit;
//             $laporanlpi->Tarikh_pemerik = $request->Tarikh_pemerik;
//             $laporanlpi->Loka_Pemeriksa_Ves = $request->Loka_Pemeriksa_Ves;
//             if ($request->hasFile('Borang_hadir')) { $laporanlpi->Borang_hadir = $request->file('Borang_hadir')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Ves_Sem_Pemerik')) { $laporanlpi->Gam_Ves_Sem_Pemerik = $request->file('Gam_Ves_Sem_Pemerik')->store('laporan_lpi_04a', 'public'); }
//             if ($request->hasFile('Gam_Pemeriksa_Pemilik')) { $laporanlpi->Gam_Pemeriksa_Pemilik = $request->file('Gam_Pemeriksa_Pemilik')->store('laporan_lpi_04a', 'public'); }
//             $laporanlpi->save();
//         } catch (\Throwable $e) {
//             Log::warning('[LaporanLPI04AController@submit6] write skipped (migration): '.$e->getMessage());
//         }
//         // return back()->with('success', 'Laporan LPI berjaya disimpan.');
//         return back()
//             ->with('success', 'Laporan LPI berjaya disimpan.')
//             ->with('active_tab', 'butiranpemeriksaan');
//     }

// }
