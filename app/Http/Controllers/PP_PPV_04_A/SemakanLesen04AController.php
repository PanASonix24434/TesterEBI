<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;    // Applications (uuid, etc.)
// use App\Models\PP_PPV_04_A\kelulusan_04a;     // Holds semakan_lesen, sokongan_lesen, ulasan_lesen
// use App\Models\PP_PPV_04_A\aktiviti_slp_04a;  // Optional activities list for context
// use App\Models\PP_PPV_04_A\laporan_lpi_04a;   // LPI report data displayed on review page

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLpi;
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


class SemakanLesen04AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m5s6_semakan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '122')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s6_semakan.index', compact('applications'));
    }

    public function review($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        // Get existing LPI data if it exists
        $lpiData = ppv04aVesselLpi::where('application_id', $application->id)->first();

        // $log = ppv04aVesselLog::where([
        //     'application_id' => $application->id,
        //     'sequence_no' => '122',
        //     'is_active' => 0,
        // ])->first();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        return view('app.application.PP_PPV_04_A.m5s6_semakan.review', compact('application', 'lpiData', 'logs'));
    }

    public function save(Request $request, $id)
    {

        $application = ppv04aVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ppv04aVesselLog::updateOrCreate(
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

        return redirect()->route('permohonan-vesel.semakan-ulasan-kpp.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function store(Request $request)
    {
        return $this->submit($request);
    }

    public function submit(Request $request)
    {

        $application = ppv04aVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'sequence_no' => '122',
            'is_active' => 0,
        ])->first();

        if ($validated['review_status'] === '1') {
            $nextStatus = $this->getCodeMasterStatus('123', 'Semakan Lengkap', 123);

            if (!$nextStatus) {
                Log::error(
                    "CodeMaster entry missing for code '123' and type 'ppv04a-BDN'. Unable to progress application {$application->id}."
                );

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Kod status semakan tidak ditemui. Sila hubungi pentadbir sistem.');
            }

            $logPayload = [
                'application_status_id' => $nextStatus->id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'sequence_no' => $nextStatus->code,
                'is_active' => 1,
            ];

            if ($log) {
                $log->update(array_merge($logPayload, [
                    'updated_at' => now(),
                ]));
            } else {
                $log = ppv04aVesselLog::create(array_merge($logPayload, [
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                ]));
            }

            $application->update([
                'application_status_id' => $nextStatus->id,
                'updated_at' => now(),
                'sequence_no' => $nextStatus->code,
                'status' => $nextStatus->name ?? 'Semakan Lengkap',
            ]);
        } else {
            $nextStatus = $this->getCodeMasterStatus('138', 'Semakan Tidak Lengkap', 138);

            if (!$nextStatus) {
                Log::error(
                    "CodeMaster entry missing for code '138' and type 'ppv04a-BDN'. Unable to regress application {$application->id}."
                );

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Kod status semakan tidak ditemui. Sila hubungi pentadbir sistem.');
            }

            $logPayload = [
                'application_status_id' => $nextStatus->id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'sequence_no' => $nextStatus->code,
                'is_active' => 1,
            ];

            if ($log) {
                $log->update(array_merge($logPayload, [
                    'updated_at' => now(),
                ]));
            } else {
                $log = ppv04aVesselLog::create(array_merge($logPayload, [
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                ]));
            }

            $application->update([
                'application_status_id' => $nextStatus->id,
                'updated_at' => now(),
                'sequence_no' => $nextStatus->code,
                'status' => $nextStatus->name ?? 'Semakan Tidak Lengkap',
            ]);
        }

        return redirect()->route('permohonan-vesel.semakan-ulasan-kpp.index')->with('success', 'Semakan berjaya disimpan!');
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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
                    'cctv_status' => $request->input('cctv_status'),
                    'cctv_quantity' => $request->input('cctv_quantity'),
                    'cctv_condition' => $request->input('cctv_condition'),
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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
            $lpi = ppv04aVesselLpi::updateOrCreate(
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

            $lpi = ppv04aVesselLpi::updateOrCreate(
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
    private function getCodeMasterStatus(string $code, string $name, ?int $order = null): ?CodeMaster
    {
        $status = CodeMaster::where('type', 'ppv04a-BDN')
            ->where('code', $code)
            ->first();

        if (!$status) {
            // Ensure the missing status is created (or restored if soft-deleted)
            return CodeMaster::ensureCode('ppv04a-BDN', $code, $name, $order, $name);
        }

        $hasUpdates = false;

        if (is_null($status->name_ms)) {
            $status->name_ms = $name;
            $hasUpdates = true;
        }

        if (!is_null($order) && $status->order !== $order) {
            $status->order = $order;
            $hasUpdates = true;
        }

        if ($hasUpdates) {
            $status->save();
        }

        return $status;
    }
}




//     public function index()
//     {
//         // Migration-safe: render even without DB tables
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('[SemakanLesen04AController@index] permohonan_04a unavailable: '.$e->getMessage());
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
//         return view('app.application.PP_PPV_04_A.m5s6_semakan.index', compact('applications'));
//     }

//     public function review($uuid)
//     {
//         $application = null;
//         $kelulusan = null;
//         $aktivitiList = collect();
//         $lpiData = null;
//         $kelulusanLoaded = false;

//         // Load application
//         try { $application = permohonan_04a::where('uuid', $uuid)->first(); } catch (\Throwable $e) {
//             Log::info('[SemakanLesen04AController@review] permohonan_04a unavailable: '.$e->getMessage());
//         }

//         // Load kelulusan record
//         try {
//             $kelulusan = kelulusan_04a::where('uuid', $uuid)->first();
//             $kelulusanLoaded = (bool) $kelulusan;
//         } catch (\Throwable $e) {
//             Log::info('[SemakanLesen04AController@review] kelulusan_04a unavailable: '.$e->getMessage());
//         }
//         if (!$kelulusan) { $kelulusan = (object) ['uuid' => $uuid, 'ulasan_SLP' => 'OK']; }

//         // Enforce gating only when actual DB record is present
//         if ($kelulusanLoaded && empty($kelulusan->ulasan_SLP)) {
//             return redirect()->route('kelulusan-vesel.semakan-aktiviti.index')
//                 ->with('error', 'Sila lengkapkan Perlu SLP terlebih dahulu.');
//         }

//         // Load optional data
//         try { $aktivitiList = aktiviti_slp_04a::where('kelulusan_uuid', $uuid)->get(); } catch (\Throwable $e) {}
//         try {
//             $lpiData = laporan_lpi_04a::where('kelulusan_uuid', $uuid)->first();
//             if (!$lpiData) { $lpiData = new laporan_lpi_04a(); $lpiData->kelulusan_uuid = $uuid; }
//         } catch (\Throwable $e) {
//             Log::info('[SemakanLesen04AController@review] laporan_lpi_04a unavailable: '.$e->getMessage());
//             $lpiData = new laporan_lpi_04a();
//             $lpiData->kelulusan_uuid = $uuid;
//         }

//         return view('app.application.PP_PPV_04_A.m5s6_semakan.review', compact('application', 'kelulusan', 'aktivitiList', 'lpiData'));
//     }

//     public function store(Request $request)
//     {
//         // Migration-safe validation
//         $request->validate([
//             'uuid' => 'required|string',
//             'semakan_lesen' => 'required|string',
//             'sokongan_lesen' => 'required|string',
//             'ulasan_lesen' => 'required|string',
//         ]);

//         try {
//             $kelulusan = null;
//             try { $kelulusan = kelulusan_04a::firstOrCreate(['uuid' => $request->uuid]); }
//             catch (\Throwable $e) { Log::warning('[SemakanLesen04AController@store] create skipped: '.$e->getMessage()); }

//             if ($kelulusan) {
//                 $kelulusan->semakan_lesen = $request->semakan_lesen;
//                 $kelulusan->sokongan_lesen = $request->sokongan_lesen;
//                 $kelulusan->ulasan_lesen = $request->ulasan_lesen;
//                 try { $kelulusan->save(); } catch (\Throwable $e) { Log::warning('[SemakanLesen04AController@store] save skipped: '.$e->getMessage()); }
//             }

//             return redirect()->route('permohonan-vesel.semakan-ulasan-kpp.index')
//                 ->with('success', 'Semakan berjaya disimpan. (Mode migrasi: penyimpanan DB mungkin belum aktif)');
//         } catch (\Throwable $e) {
//             Log::error('[SemakanLesen04AController@store] Error: '.$e->getMessage());
//             return back()->withInput()->with('error', 'Ralat semasa menyimpan semakan.');
//         }
//     }

// }
