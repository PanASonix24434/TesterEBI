<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLpi;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Mail\JanaSuratKickoffMeeting;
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

class semakanLpiController extends Controller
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
            ->where('sequence_no', '122')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.18_semakanLPI.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);
        
        // Get existing LPI data if it exists
        $lpiData = ZonABVesselLpi::where('application_id', $application->id)->first();

        $log = ZonABVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '122',
            'is_active' => 0,
        ])->first();

        return view('app.VeselMppi.TT.pegawai.18_semakanLPI.create1', compact('application', 'lpiData', 'log'));
    }

    public function save(Request $request, $id)
    {
        
        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ZonABVesselLog::updateOrCreate(
            [
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Only one draft per user per application
            ],
            [
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'sequence_no' => '122',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]
        );

        return redirect()->route('ppv-mppi-tt.lpi-review.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request)
    {

        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ZonABVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '122',
            'is_active' => 0,
        ])->first();
        
        if ($log) {
            $log->update([
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'is_active' => 1,
                'created_at' => now(),
            ]);
        } else {
            $log = ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1,
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        if ($validated['review_status'] == '1') {
            $application->update([
                'application_status_id' => CodeMaster::where('code', '123')->where('type', 'PPV05B')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '123',
                'status' => 'Semakan Berjaya',
            ]);
        } else {
            $application->update([
                // Do NOT update application_status_id
                'updated_at' => now(),
                'sequence_no' => '100', // or your chosen value for 'incomplete'
                'status' => 'Tidak Lengkap',
            ]);
        }

        return redirect()->route('ppv-mppi-tt.lpi-review.index')->with('success', 'Semakan berjaya disimpan!');
    }

    // Save Maklumat Vesel (Tab 2)
    public function saveMaklumatVesel(Request $request, $id)
    {
        try {
            // 1. Validate file fields
            $validated = $request->validate([
                'qr_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'vessel_picture_left_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'vessel_picture_right_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'vessel_picture_front_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'vessel_picture_back_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'vessel_picture_overall_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ]);

            // 2. Prepare file mapping
            $fileFields = [
                'qr_picture_path' => 'qr_picture_path',
                'vessel_picture_left_path' => 'vessel_picture_left_path',
                'vessel_picture_right_path' => 'vessel_picture_right_path',
                'vessel_picture_front_path' => 'vessel_picture_front_path',
                'vessel_picture_back_path' => 'vessel_picture_back_path',
                'vessel_picture_overall_path' => 'vessel_picture_overall_path',
            ];
            $filePaths = [];
            foreach ($fileFields as $dbField => $folder) {
                if ($request->hasFile($dbField)) {
                    $filePaths[$dbField] = $request->file($dbField)->store('semakan_lpi', 'public');
                } else {
                    $filePaths[$dbField] = null;
                }
            }

            // 3. Update or create the record
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                array_merge([
                    'width_marker_nail' => $request->input('width_marker_nail'),
                    'width_marker_nail_comment' => $request->input('width_marker_nail_comment'),
                    'pilot_house_paint_true' => $request->input('pilot_house_paint_true'),
                    'pilot_house_paint_bright' => $request->input('pilot_house_paint_bright'),
                    'pilot_house_has_zone_code' => $request->input('pilot_house_has_zone_code'),
                    'pilot_house_alphabet' => $request->input('pilot_house_alphabet'),
                    'pilot_house_on_roof' => $request->input('pilot_house_on_roof'),
                    'pilot_house_comment' => $request->input('pilot_house_comment'),
                    'iron_hammer_marker' => $request->input('iron_hammer_marker'),
                    'iron_hammer_alphabet' => $request->input('iron_hammer_alphabet'),
                    'iron_hammer_comment' => $request->input('iron_hammer_comment'),
                    'registration_number_is_punch' => $request->input('registration_number_is_punch'),
                    'registration_number_is_paint' => $request->input('registration_number_is_paint'),
                    'registration_number_comment' => $request->input('registration_number_comment'),
                    'has_qr_code' => $request->input('has_qr_code'),
                    'qr_picture_path' => $filePaths['qr_picture_path'],
                    'qr_code_is_working' => $request->input('qr_code_is_working'),
                    'qr_picture_comment' => $request->input('qr_picture_comment'),
                    'has_white_stripes' => $request->input('has_white_stripes'),
                    'white_stripes_is_bright' => $request->input('white_stripes_is_bright'),
                    'net_drum_quantity' => $request->input('net_drum_quantity'),
                    'pukat_tunda_comment' => $request->input('pukat_tunda_comment'),
                    'length_udv' => $request->input('length_udv'),
                    'width_udv' => $request->input('width_udv'),
                    'depth_udv' => $request->input('depth_udv'),
                    'grt_total' => $request->input('grt_total'),
                    'ugv_a' => $request->input('ugv_a'),
                    'ugv_b' => $request->input('ugv_b'),
                    'ugv_c' => $request->input('ugv_c'),
                    'ugv_d' => $request->input('ugv_d'),
                    'ugv_e' => $request->input('ugv_e'),
                    'ugv_f' => $request->input('ugv_f'),
                    'vessel_picture_left_path' => $filePaths['vessel_picture_left_path'],
                    'vessel_picture_right_path' => $filePaths['vessel_picture_right_path'],
                    'vessel_picture_front_path' => $filePaths['vessel_picture_front_path'],
                    'vessel_picture_back_path' => $filePaths['vessel_picture_back_path'],
                    'vessel_picture_overall_path' => $filePaths['vessel_picture_overall_path'],
                    'created_by' => Auth::id(),
                ], $filePaths)
            );

            $lpi->save();

            return response()->json(['success' => true, 'message' => 'Maklumat Vesel berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Maklumat Vesel: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Maklumat Enjin (Tab 3)
    public function saveMaklumatEnjin(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'engine_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'engine_no_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'pev_no_picture_comment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'turbo_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'generator_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ]);
            $fileFields = [
                'engine_picture_path' => 'engine_picture_path',
                'engine_no_picture_path' => 'engine_no_picture_path',
                'pev_no_picture_comment' => 'pev_no_picture_comment',
                'turbo_picture_path' => 'turbo_picture_path',
                'generator_picture_path' => 'generator_picture_path',
            ];
            $filePaths = [];
            foreach ($fileFields as $dbField => $folder) {
                if ($request->hasFile($dbField)) {
                    $filePaths[$dbField] = $request->file($dbField)->store($folder, 'public');
                } else {
                    $filePaths[$dbField] = null;
                }
            }
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                array_merge([
                    'engine_brand' => $request->input('engine_brand'),
                    'engine_model' => $request->input('engine_model'),
                    'engine_has_turbo' => $request->input('engine_has_turbo'),
                    'turbo_hp' => $request->input('turbo_hp'),
                    'engine_no' => $request->input('engine_no'),
                    'has_pev' => $request->input('has_pev'),
                    'pev_no' => $request->input('pev_no'),
                    'engine_picture_path' => $filePaths['engine_picture_path'],
                    'engine_no_picture_path' => $filePaths['engine_no_picture_path'],
                    'pev_no_picture_comment' => $filePaths['pev_no_picture_comment'],
                    'turbo_picture_path' => $filePaths['turbo_picture_path'],
                    'generator_picture_path' => $filePaths['generator_picture_path'],
                    'created_by' => Auth::id(),
                ], $filePaths)
            );
            $lpi->save();
            return response()->json(['success' => true, 'message' => 'Maklumat Enjin berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Maklumat Enjin: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Peralatan Pelayaran (Tab 4)
    public function savePeralatanPelayaran(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'mtu_ais_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'shipping_lights_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ]);
            $fileFields = [
                'mtu_ais_picture_path' => 'mtu_ais_picture_path',
                'shipping_lights_picture_path' => 'shipping_lights_picture_path',
            ];
            $filePaths = [];
            foreach ($fileFields as $dbField => $folder) {
                if ($request->hasFile($dbField)) {
                    $filePaths[$dbField] = $request->file($dbField)->store($folder, 'public');
                } else {
                    $filePaths[$dbField] = null;
                }
            }
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                array_merge([
                    'shipping_lights_status' => $request->input('shipping_lights_status'),
                    'shipping_lights_quantity' => $request->input('shipping_lights_quantity'),
                    'shipping_lights_condition' => $request->input('shipping_lights_condition'),
                    'mtu_status' => $request->input('mtu_status'),
                    'mtu_quantity' => $request->input('mtu_quantity'),
                    'mtu_condition' => $request->input('mtu_condition'),
                    'ais_status' => $request->input('ais_status'),
                    'ais_quantity' => $request->input('ais_quantity'),
                    'ais_condition' => $request->input('ais_condition'),
                    'gps_status' => $request->input('gps_status'),
                    'gps_quantity' => $request->input('gps_quantity'),
                    'gps_condition' => $request->input('gps_condition'),
                    'mtu_ais_picture_path' => $filePaths['mtu_ais_picture_path'],
                    'shipping_lights_picture_path' => $filePaths['shipping_lights_picture_path'],
                    'created_by' => Auth::id(),
                ], $filePaths)
            );
            $lpi->save();
            return response()->json(['success' => true, 'message' => 'Peralatan Pelayaran berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Peralatan Pelayaran: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Peralatan Keselamatan (Tab 5)
    public function savePeralatanKeselamatan(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'jacket_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'fire_extinguisher_picture_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ]);
            $fileFields = [
                'jacket_picture_path' => 'jacket_picture_path',
                'fire_extinguisher_picture_path' => 'fire_extinguisher_picture_path',
            ];
            $filePaths = [];
            foreach ($fileFields as $dbField => $folder) {
                if ($request->hasFile($dbField)) {
                    $filePaths[$dbField] = $request->file($dbField)->store($folder, 'public');
                } else {
                    $filePaths[$dbField] = null;
                }
            }
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                array_merge([
                    'jacket_status' => $request->input('jacket_status'),
                    'jacket_quantity' => $request->input('jacket_quantity'),
                    'jacket_condition' => $request->input('jacket_condition'),
                    'bouya_status' => $request->input('bouya_status'),
                    'bouya_quantity' => $request->input('bouya_quantity'),
                    'bouya_condition' => $request->input('bouya_condition'),
                    'fire_extinguisher_status' => $request->input('fire_extinguisher_status'),
                    'fire_extinguisher_quantity' => $request->input('fire_extinguisher_quantity'),
                    'fire_extinguisher_condition' => $request->input('fire_extinguisher_condition'),
                    'life_raft_status' => $request->input('life_raft_status'),
                    'life_raft_quantity' => $request->input('life_raft_quantity'),
                    'life_raft_condition' => $request->input('life_raft_condition'),
                    'wireless_radio_status' => $request->input('wireless_radio_status'),
                    'wireless_radio_quantity' => $request->input('wireless_radio_quantity'),
                    'wireless_radio_condition' => $request->input('wireless_radio_condition'),
                    'jacket_picture_path' => $filePaths['jacket_picture_path'],
                    'fire_extinguisher_picture_path' => $filePaths['fire_extinguisher_picture_path'],
                    'created_by' => Auth::id(),
                ], $filePaths)
            );
            $lpi->save();
            return response()->json(['success' => true, 'message' => 'Peralatan Keselamatan berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Peralatan Keselamatan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Kelengkapan Menangkap Ikan (Tab 6)
    public function saveKelengkapanMenangkapIkan(Request $request, $id)
    {
        try {
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                [
                    'has_echo_sounder' => $request->input('has_echo_sounder'),
                    'has_sonar' => $request->input('has_sonar'),
                    'has_net_hauler' => $request->input('has_net_hauler'),
                    'has_power_block' => $request->input('has_power_block'),
                    'fish_compartment_quantity' => $request->input('fish_compartment_quantity'),
                    'has_rsw' => $request->input('has_rsw'),
                    'created_by' => Auth::id(),
                ]
            );
            $lpi->save();

            return response()->json(['success' => true, 'message' => 'Kelengkapan Menangkap Ikan berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Kelengkapan Menangkap Ikan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Butiran Pemeriksaan (Tab 7)
    public function saveButiranPemeriksaan(Request $request, $id)
    {
        try {
            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                [
                    'vessel_authenticity' => $request->input('ketulinan_vesel') === 'asal',
                    'skin_type' => $request->input('jenis_kulit'),
                    'vessel_type' => $request->input('jenis_vesel'),
                    'inspection_date' => $request->input('tarikh_pemeriksaan'),
                    'location' => $request->input('lokasi'),
                    'created_by' => Auth::id(),
                ]
            );

            // Handle file uploads if needed
            if ($request->hasFile('borang_kehadiran')) {
                $lpi->attendance_form = true;
                // Add file upload logic here
            }

            $lpi->save();

            return response()->json(['success' => true, 'message' => 'Butiran Pemeriksaan berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Butiran Pemeriksaan: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }

    // Save Semakan LPI (New Tab 8)
    public function saveSemakanLpi(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'review_status' => 'required|in:1,0',
                'ulasan' => 'nullable|string|max:255',
                'semakan_dokumen' => 'nullable|string',
                'semakan_fizikal' => 'nullable|string',
                'semakan_keselamatan' => 'nullable|string',
                'semakan_peralatan' => 'nullable|string',
                'semakan_kelengkapan' => 'nullable|string',
                'semakan_butiran' => 'nullable|string',
                'keputusan_semakan' => 'required|in:lulus,tidak_lulus,perlu_tambah_baik',
                'cadangan_tindakan' => 'nullable|string',
            ]);

            $lpi = ZonABVesselLpi::updateOrCreate(
                ['application_id' => $id],
                [
                    'review_status' => $validated['review_status'],
                    'ulasan' => $validated['ulasan'],
                    'semakan_dokumen' => $validated['semakan_dokumen'],
                    'semakan_fizikal' => $validated['semakan_fizikal'],
                    'semakan_keselamatan' => $validated['semakan_keselamatan'],
                    'semakan_peralatan' => $validated['semakan_peralatan'],
                    'semakan_kelengkapan' => $validated['semakan_kelengkapan'],
                    'semakan_butiran' => $validated['semakan_butiran'],
                    'keputusan_semakan' => $validated['keputusan_semakan'],
                    'cadangan_tindakan' => $validated['cadangan_tindakan'],
                    'created_by' => Auth::id(),
                ]
            );

            $lpi->save();

            return response()->json(['success' => true, 'message' => 'Semakan LPI berjaya disimpan']);
        } catch (\Exception $e) {
            Log::error('Error saving Semakan LPI: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat semasa menyimpan data'], 500);
        }
    }
}






