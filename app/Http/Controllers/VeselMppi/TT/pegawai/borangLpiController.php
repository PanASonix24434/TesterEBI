<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLpi;
use App\Models\VeselZonAB\ZonABVesselLpiPeralatan;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use App\Models\VeselZonAB\ZonABVesselLpiVesel;
use App\Models\VeselZonAB\ZonABVesselLpiEnjin;
use App\Models\VeselZonAB\ZonABVesselLpiPelayaran;
use App\Models\VeselZonAB\ZonABVesselLpiKeselamatan;
use App\Models\VeselZonAB\ZonABVesselLpiPerikanan;
use App\Models\VeselZonAB\ZonABVesselLpiPemeriksaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class borangLpiController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '121')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.17_borangLpi.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // Get existing LPI data if it exists
        $lpiData = ZonABVesselLpi::where('application_id', $application->id)->first();
        
        // Get existing fishing equipment data if it exists
        $fishingEquipment = ZonABVesselLpiPeralatan::where('application_id', $application->id)->get();

        return view('app.VeselMppi.TT.pegawai.17_borangLpi.create1', compact('application', 'lpiData', 'fishingEquipment'));
    }

    public function submit(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                // Maklumat Vesel
                'ditebuk' => 'required|in:0,1',
                'dicat_terang_vesel' => 'required|in:0,1',
                'ulasan_vesel' => 'nullable|string|max:1000',
                'dicat_betul' => 'required|in:0,1',
                'dicat_terang' => 'required|in:0,1',
                'kod_zon' => 'required|in:0,1',
                'huruf_kod_zon' => 'required|string|max:50',
                'di_atas_bumbung' => 'required|in:0,1',
                'rumah_kemudi_ulasan' => 'nullable|string|max:1000',
                'paku_penanda_lebar' => 'required|in:0,1',
                'paku_penanda_lebar_ulasan' => 'nullable|string|max:1000',
                'tanda_di_bahagian_laluan' => 'required|in:0,1',
                'huruf_kod_tanda' => 'nullable|string|max:50',
                'tanda_penukul_besi_ulasan' => 'nullable|string|max:1000',
                'tin_plate_ada' => 'required|in:0,1',
                'no_tin_plate' => 'nullable|string|max:100',
                'tin_plate_ulasan' => 'nullable|string|max:1000',
                'dipasang' => 'required|in:0,1',
                'imbasan' => 'nullable|in:0,1',
                'gambar_kod_qr' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'ulasan_qr' => 'nullable|string|max:1000',
                'jalur_putih' => 'nullable|in:0,1',
                'dicat_terang_kemudi' => 'nullable|in:0,1',
                'bilangan_net_drum' => 'nullable|string|max:100',
                'ulasan_kemudi' => 'nullable|string|max:1000',
                'panjang' => 'required|numeric|min:0',
                'lebar' => 'required|numeric|min:0',
                'dalam' => 'required|numeric|min:0',
                'muatan' => 'nullable|numeric|min:0',
                'ukuran_a' => 'required|string|max:100',
                'ukuran_b' => 'required|string|max:100',
                'ukuran_c' => 'required|string|max:100',
                'ukuran_d' => 'required|string|max:100',
                'ukuran_e' => 'required|string|max:100',
                'ukuran_f' => 'required|string|max:100',
                'gambar_keseluruhan' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
                'gambar_sisi_kiri' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
                'gambar_sisi_kanan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'gambar_hadapan' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'gambar_belakang' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                
                // Maklumat Enjin
                'jenama' => 'required|string|max:100',
                'model' => 'required|string|max:100',
                'turbo' => 'required|in:0,1',
                'kuasa_kuda' => 'nullable|string|max:100',
                'no_enjin' => 'required|string|max:100',
                'penandaan_pev' => 'required|in:0,1',
                'no_pev' => 'nullable|string|max:100',
                'gambar_enjin' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
                'gambar_no_enjin' => 'required|file|mimes:jpeg,png,jpg,gif|max:2048',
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
                'ketulinan_vesel' => 'nullable|string|in:asal,bukanasal',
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

            $application = ZonABVesselApplication::findOrFail($id);
            
            // Get or create LPI record
            $lpi = ZonABVesselLpi::firstOrCreate(
                ['application_id' => $application->id],
                [
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Update all fields from all tabs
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
            $lpi->vessel_purity = $validated['ketulinan_vesel'] ?? null;
            $lpi->vessel_skin_type = $validated['jenis_kulit'] ?? null;
            $lpi->vessel_skin_status = $validated['jenis_vesel'] ?? null;
            $lpi->inspection_date = $validated['tarikh_pemeriksaan'] ?? null;
            $lpi->inspection_location = $validated['lokasi'] ?? null;
            
            // Handle file uploads
            if (isset($validated['gambar_kod_qr'])) {
                $lpi->qr_picture_path = $validated['gambar_kod_qr']->store('lpi/qr', 'public');
            }
            if (isset($validated['gambar_keseluruhan'])) {
                $lpi->vessel_picture_overall_path = $validated['gambar_keseluruhan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_sisi_kiri'])) {
                $lpi->vessel_picture_left_path = $validated['gambar_sisi_kiri']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_sisi_kanan'])) {
                $lpi->vessel_picture_right_path = $validated['gambar_sisi_kanan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_hadapan'])) {
                $lpi->vessel_picture_front_path = $validated['gambar_hadapan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_belakang'])) {
                $lpi->vessel_picture_back_path = $validated['gambar_belakang']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_enjin'])) {
                $lpi->engine_picture_path = $validated['gambar_enjin']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_no_enjin'])) {
                $lpi->engine_no_picture_path = $validated['gambar_no_enjin']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_penanda_pev'])) {
                $lpi->pev_no_picture_comment = $validated['gambar_penanda_pev']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_turbo'])) {
                $lpi->turbo_picture_path = $validated['gambar_turbo']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_generator'])) {
                $lpi->generator_picture_path = $validated['gambar_generator']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_mtu_ais'])) {
                $lpi->mtu_ais_picture_path = $validated['gambar_mtu_ais']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_lampu'])) {
                $lpi->shipping_lights_picture_path = $validated['gambar_lampu']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_cctv'])) {
                $lpi->cctv_picture_path = $validated['gambar_cctv']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_jaket_keselamatan'])) {
                $lpi->jacket_picture_path = $validated['gambar_jaket_keselamatan']->store('lpi/safety', 'public');
            }
            if (isset($validated['gambar_alat_pemadam_api'])) {
                $lpi->fire_extinguisher_picture_path = $validated['gambar_alat_pemadam_api']->store('lpi/safety', 'public');
            }
            if (isset($validated['borang_kehadiran'])) {
                $lpi->inspection_form_path = $validated['borang_kehadiran']->store('lpi/inspection', 'public');
            }
            if (isset($validated['gambar_vesel_semak'])) {
                $lpi->vessel_picture_during_path = $validated['gambar_vesel_semak']->store('lpi/inspection', 'public');
            }
            if (isset($validated['gambar_pemeriksa_pemilik'])) {
                $lpi->inspector_owner_picture_path = $validated['gambar_pemeriksa_pemilik']->store('lpi/inspection', 'public');
            }
            
            $lpi->updated_by = Auth::id();
            $lpi->save();

            // Handle fishing equipment
            if (isset($validated['tools_found']) && $validated['tools_found'] == 1) {
                // Delete existing equipment records for this application
                ZonABVesselLpiPeralatan::where('application_id', $application->id)->delete();
                
                // Save new equipment items
                if (isset($validated['equipment_items']) && is_array($validated['equipment_items'])) {
                    foreach ($validated['equipment_items'] as $item) {
                        if (!empty($item['equipment_name'])) {
                            $equipment = new ZonABVesselLpiPeralatan();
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
                // If no tools found, delete all equipment records
                ZonABVesselLpiPeralatan::where('application_id', $application->id)->delete();
            }
            
            $application->sequence_no = '122';
            $application->status = 'LPI Form Completed';
            $application->updated_by = Auth::id();
            $application->save();
            
            return response()->json(['success' => true, 'message' => 'Borang LPI berjaya dihantar dan workflow berjaya diadvance']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Ralat: ' . $e->getMessage()]);
        }
    }

    /**
     * Save LPI form data without changing sequence_no
     */
    public function save(Request $request, $id)
    {
        try {
            $application = ZonABVesselApplication::findOrFail($id);
            
            // Use nullable validation for save - allows saving partial data without validation
            $validated = $request->validate([
                // Maklumat Vesel - All fields nullable for save (no validation required)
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
                'ketulinan_vesel' => 'nullable|string|in:asal,bukanasal',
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

            // Get or create LPI record
            $lpi = ZonABVesselLpi::firstOrCreate(
                ['application_id' => $application->id],
                [
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Update all fields from all tabs (same as submit method)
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
            $lpi->vessel_purity = $validated['ketulinan_vesel'] ?? null;
            $lpi->vessel_skin_type = $validated['jenis_kulit'] ?? null;
            $lpi->vessel_skin_status = $validated['jenis_vesel'] ?? null;
            $lpi->inspection_date = $validated['tarikh_pemeriksaan'] ?? null;
            $lpi->inspection_location = $validated['lokasi'] ?? null;
            
            // Handle file uploads (same as submit method)
            if (isset($validated['gambar_kod_qr'])) {
                $lpi->qr_picture_path = $validated['gambar_kod_qr']->store('lpi/qr', 'public');
            }
            if (isset($validated['gambar_keseluruhan'])) {
                $lpi->vessel_picture_overall_path = $validated['gambar_keseluruhan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_sisi_kiri'])) {
                $lpi->vessel_picture_left_path = $validated['gambar_sisi_kiri']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_sisi_kanan'])) {
                $lpi->vessel_picture_right_path = $validated['gambar_sisi_kanan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_hadapan'])) {
                $lpi->vessel_picture_front_path = $validated['gambar_hadapan']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_belakang'])) {
                $lpi->vessel_picture_back_path = $validated['gambar_belakang']->store('lpi/vessel', 'public');
            }
            if (isset($validated['gambar_enjin'])) {
                $lpi->engine_picture_path = $validated['gambar_enjin']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_no_enjin'])) {
                $lpi->engine_no_picture_path = $validated['gambar_no_enjin']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_penanda_pev'])) {
                $lpi->pev_no_picture_comment = $validated['gambar_penanda_pev']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_turbo'])) {
                $lpi->turbo_picture_path = $validated['gambar_turbo']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_generator'])) {
                $lpi->generator_picture_path = $validated['gambar_generator']->store('lpi/engine', 'public');
            }
            if (isset($validated['gambar_mtu_ais'])) {
                $lpi->mtu_ais_picture_path = $validated['gambar_mtu_ais']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_lampu'])) {
                $lpi->shipping_lights_picture_path = $validated['gambar_lampu']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_cctv'])) {
                $lpi->cctv_picture_path = $validated['gambar_cctv']->store('lpi/equipment', 'public');
            }
            if (isset($validated['gambar_jaket_keselamatan'])) {
                $lpi->jacket_picture_path = $validated['gambar_jaket_keselamatan']->store('lpi/safety', 'public');
            }
            if (isset($validated['gambar_alat_pemadam_api'])) {
                $lpi->fire_extinguisher_picture_path = $validated['gambar_alat_pemadam_api']->store('lpi/safety', 'public');
            }
            if (isset($validated['borang_kehadiran'])) {
                $lpi->inspection_form_path = $validated['borang_kehadiran']->store('lpi/inspection', 'public');
            }
            if (isset($validated['gambar_vesel_semak'])) {
                $lpi->vessel_picture_during_path = $validated['gambar_vesel_semak']->store('lpi/inspection', 'public');
            }
            if (isset($validated['gambar_pemeriksa_pemilik'])) {
                $lpi->inspector_owner_picture_path = $validated['gambar_pemeriksa_pemilik']->store('lpi/inspection', 'public');
            }
            
            $lpi->updated_by = Auth::id();
            $lpi->save();
            
            // Handle fishing equipment (same as submit method)
            if (isset($validated['tools_found']) && $validated['tools_found'] == 1) {
                // Delete existing equipment records for this application
                ZonABVesselLpiPeralatan::where('application_id', $application->id)->delete();
                
                // Save new equipment items
                if (isset($validated['equipment_items']) && is_array($validated['equipment_items'])) {
                    foreach ($validated['equipment_items'] as $item) {
                        if (!empty($item['equipment_name'])) {
                            $equipment = new ZonABVesselLpiPeralatan();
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
                // If no tools found, delete all equipment records
                ZonABVesselLpiPeralatan::where('application_id', $application->id)->delete();
            }
            
            // IMPORTANT: Do NOT change sequence_no - just save the data
            return response()->json(['success' => true, 'message' => 'Borang LPI berjaya disimpan']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Ralat: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Save data to section-based tables
     */
    private function saveToSectionTables($applicationId, $validated, $files)
    {
        try {
            // Save to ZonABVesselLpiVesel table
            $vesel = ZonABVesselLpiVesel::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'vessel_name' => $validated['vessel_name'] ?? null,
                    'vessel_registration' => $validated['vessel_registration'] ?? null,
                    'vessel_type' => $validated['vessel_type'] ?? null,
                    'vessel_length' => $validated['vessel_length'] ?? null,
                    'vessel_width' => $validated['vessel_width'] ?? null,
                    'vessel_depth' => $validated['vessel_depth'] ?? null,
                    'vessel_tonnage' => $validated['vessel_tonnage'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Save to ZonABVesselLpiEnjin table
            $enjin = ZonABVesselLpiEnjin::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'engine_type' => $validated['engine_type'] ?? null,
                    'engine_power' => $validated['engine_power'] ?? null,
                    'engine_serial' => $validated['engine_serial'] ?? null,
                    'engine_condition' => $validated['engine_condition'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Save to ZonABVesselLpiPelayaran table
            $pelayaran = ZonABVesselLpiPelayaran::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'navigation_equipment' => $validated['navigation_equipment'] ?? null,
                    'communication_equipment' => $validated['communication_equipment'] ?? null,
                    'gps_status' => $validated['gps_status'] ?? null,
                    'radio_status' => $validated['radio_status'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Save to ZonABVesselLpiKeselamatan table
            $keselamatan = ZonABVesselLpiKeselamatan::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'safety_equipment' => $validated['safety_equipment'] ?? null,
                    'life_jackets' => $validated['life_jackets'] ?? null,
                    'fire_extinguishers' => $validated['fire_extinguishers'] ?? null,
                    'emergency_equipment' => $validated['emergency_equipment'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Save to ZonABVesselLpiPerikanan table
            $perikanan = ZonABVesselLpiPerikanan::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'fishing_equipment' => $validated['fishing_equipment'] ?? null,
                    'fishing_gear' => $validated['fishing_gear'] ?? null,
                    'fishing_license' => $validated['fishing_license'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            // Save to ZonABVesselLpiPemeriksaan table
            $pemeriksaan = ZonABVesselLpiPemeriksaan::updateOrCreate(
                ['application_id' => $applicationId],
                [
                    'inspection_date' => $validated['inspection_date'] ?? null,
                    'inspector_name' => $validated['inspector_name'] ?? null,
                    'inspection_notes' => $validated['inspection_notes'] ?? null,
                    'inspection_status' => $validated['inspection_status'] ?? null,
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            return [
                'vesel' => $vesel,
                'enjin' => $enjin,
                'pelayaran' => $pelayaran,
                'keselamatan' => $keselamatan,
                'perikanan' => $perikanan,
                'pemeriksaan' => $pemeriksaan,
            ];

        } catch (\Exception $e) {
            Log::error('Error saving to section tables: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteFile(Request $request, $id)
    {
        try {
            $fileType = $request->input('file_type');
            $lpi = ZonABVesselLpi::where('application_id', $id)->first();
            
            if (!$lpi) {
                return response()->json(['success' => false, 'message' => 'LPI data not found']);
            }

            // Map of file types to database columns
            $fileColumns = [
                'gambar_kod_qr' => 'qr_picture_path',
                'gambar_keseluruhan' => 'vessel_picture_overall_path',
                'gambar_sisi_kiri' => 'vessel_picture_left_path',
                'gambar_sisi_kanan' => 'vessel_picture_right_path',
                'gambar_hadapan' => 'vessel_picture_front_path',
                'gambar_belakang' => 'vessel_picture_back_path',
                'gambar_enjin' => 'engine_picture_path',
                'gambar_no_enjin' => 'engine_no_picture_path',
                'gambar_penanda_pev' => 'pev_no_picture_comment',
                'gambar_turbo' => 'turbo_picture_path',
                'gambar_generator' => 'generator_picture_path',
                'gambar_mtu_ais' => 'mtu_ais_picture_path',
                'gambar_lampu' => 'shipping_lights_picture_path',
                'gambar_cctv' => 'cctv_picture_path',
                'gambar_jaket_keselamatan' => 'jacket_picture_path',
                'gambar_alat_pemadam_api' => 'fire_extinguisher_picture_path',
                'borang_kehadiran' => 'inspection_form_path',
                'gambar_vesel_semak' => 'vessel_picture_during_path',
                'gambar_pemeriksa_pemilik' => 'inspector_owner_picture_path',
            ];

            if (isset($fileColumns[$fileType])) {
                $column = $fileColumns[$fileType];
                $filePath = $lpi->$column;
                
                if ($filePath) {
                    // Delete from storage
                    Storage::disk('public')->delete($filePath);
                    
                    // Update database
                    $lpi->$column = null;
                    $lpi->save();
                    
                    return response()->json(['success' => true, 'message' => 'File deleted successfully']);
                }
            }

            return response()->json(['success' => false, 'message' => 'File not found']);
            
        } catch (\Exception $e) {
            Log::error('Error deleting file: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting file'], 500);
        }
    }
    
}






