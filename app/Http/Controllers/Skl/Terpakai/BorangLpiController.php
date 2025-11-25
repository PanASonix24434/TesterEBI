<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use App\Models\BorangLpiTerpakai;
use App\Models\InspectionDateTracking;
use Illuminate\Support\Str;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;
use Storage;

class BorangLpiController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Find or create LPI record by application ID
     */
    private function findOrCreateLpiRecord($applicationId)
    {
        $lpiRecord = BorangLpiTerpakai::where('application_id', $applicationId)->first();
        if (!$lpiRecord) {
            $lpiRecord = BorangLpiTerpakai::create([
                'application_id' => $applicationId,
                'inspector_id' => Auth::id(),
                'status' => 'draft'
            ]);
        }
        return $lpiRecord;
    }

    /**
     * Display listing of applications requiring LPI inspection
     */
    public function index()
    {
        \Log::info('BorangLpiController@index called - START');
        \Log::info('Request URL: ' . request()->url());
        \Log::info('User ID: ' . (Auth::check() ? Auth::id() : 'Not authenticated'));

        try {
            // Get applications that need LPI inspection (approved by FA only)
            $reviews = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer'])
                ->where('fa_status', 'lengkap') // Approved by FA
                ->whereNotNull('submitted_at')
                ->orderBy('submitted_at', 'desc')
                ->paginate(10);

            \Log::info('Found ' . $reviews->count() . ' reviews - returning view');
            \Log::info('About to return view: app.skl.terpakai.borang-lpi.lpi');

            $result = view('app.skl.terpakai.borang-lpi.index', compact('reviews'));
            \Log::info('View created successfully, returning response');

            return $result;
        } catch (Exception $e) {
            \Log::error('BorangLpiController@index error: ' . $e->getMessage());
            \Log::error('BorangLpiController@index trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    /**
     * Show LPI form for specific application
     */
    public function create($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->findOrFail($id);

            // Check if application is eligible for LPI input by FA
            // FA can input inspection date when application is submitted and ready for review
            // Also allow applications that have been processed by KDP (kdp_status = 'officer_assigned')
            $validStatuses = ['submitted', 'fa_review', 'kdp_review', 'ppw_review', 'kcspt_review'];
            $hasValidFaStatus = ($application->fa_status === 'lengkap');
            $isEligibleForLpi = in_array($application->status, $validStatuses) || $hasValidFaStatus;

            if (!$isEligibleForLpi) {
                return back()->with('error', 'Permohonan ini belum layak untuk pemeriksaan LPI.');
            }

            // Get or create LPI record
            $lpiRecord = BorangLpiTerpakai::where('application_id', $application->id)->first();
            if (!$lpiRecord) {
                $lpiRecord = BorangLpiTerpakai::create([
                    'application_id' => $application->id,
                    'ref_no' => $this->generateLpiRefNumber(),
                    'inspector_id' => Auth::id(),
                    'status' => 'draft'
                ]);
            }

            return view('app.skl.terpakai.borang-lpi.create', compact('application', 'lpiRecord'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat borang LPI: ' . $e->getMessage());
        }
    }

    /**
     * Save vessel information section
     */
    public function saveMaklumatVesel(Request $request, $id)
    {
        try {
            $lpiRecord = $this->findOrCreateLpiRecord($id);

            $data = $request->validate([
                // NO. TETAP VESEL Section (BRS Compliant)
                'no_tetap_vesel_ditebuk' => 'nullable|string|in:ya,tidak',
                'no_tetap_vesel_dicat_terang' => 'nullable|string|in:ya,tidak',
                'no_tetap_vesel_di_bumbung' => 'nullable|string|in:ya,tidak',
                'no_tetap_vesel_comment' => 'nullable|string',

                // TANDA PENUKUL BESI Section (BRS Compliant)
                'tanda_penukul_besi' => 'nullable|string|in:ada,tiada',
                'tanda_penukul_besi_text' => 'nullable|string',
                'tanda_penukul_besi_comment' => 'nullable|string',

                // TIN PLATE Section (BRS Compliant)
                'tin_plate' => 'nullable|string|in:ada,tiada',
                'tin_plate_text' => 'nullable|string',
                'tin_plate_comment' => 'nullable|string',

                // RUMAH KEMUDI Section (BRS Compliant)
                'rumah_kemudi' => 'nullable|string|in:ada,tiada',
                'rumah_kemudi_jenis' => 'nullable|string|in:terbuka,tertutup,separa_tertutup',
                'rumah_kemudi_comment' => 'nullable|string',

                // BUTIRAN UKURAN VESEL & ENJIN Section (BRS Compliant)
                'panjang_semasa_pemeriksaan' => 'nullable|numeric|min:0',
                'panjang_catatan' => 'nullable|string',
                'lebar_semasa_pemeriksaan' => 'nullable|numeric|min:0',
                'lebar_catatan' => 'nullable|string',
                'dalam_semasa_pemeriksaan' => 'nullable|numeric|min:0',
                'dalam_catatan' => 'nullable|string',
                'muatan_semasa_pemeriksaan' => 'nullable|numeric|min:0',
                'muatan_catatan' => 'nullable|string',
                'kuasa_enjin_semasa_pemeriksaan' => 'nullable|numeric|min:0',
                'kuasa_enjin_catatan' => 'nullable|string',
                'no_siri_enjin_semasa_pemeriksaan' => 'nullable|string',
                'no_siri_enjin_catatan' => 'nullable|string',
                // Vessel picture files
                'vessel_picture_left_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'vessel_picture_right_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'vessel_picture_front_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'vessel_picture_back_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'vessel_picture_overall_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // Format decimal values to 2 decimal places
            $decimalFields = [
                'panjang_semasa_pemeriksaan',
                'lebar_semasa_pemeriksaan',
                'dalam_semasa_pemeriksaan',
                'muatan_semasa_pemeriksaan',
                'kuasa_enjin_semasa_pemeriksaan'
            ];

            foreach ($decimalFields as $field) {
                if (isset($data[$field]) && $data[$field] !== null) {
                    $data[$field] = number_format((float)$data[$field], 2, '.', '');
                }
            }

            // Handle file uploads
            $fileFields = [
                'vessel_picture_left_path',
                'vessel_picture_right_path',
                'vessel_picture_front_path',
                'vessel_picture_back_path',
                'vessel_picture_overall_path'
            ];

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('lpi/vessel-images', $filename, 'public');
                    $data[$field] = $path;
                }
            }

            $lpiRecord->update($data);

            // Log success with saved data
            \Log::info('Maklumat vesel successfully saved', [
                'lpi_record_id' => $lpiRecord->id,
                'saved_data' => $data,
                'updated_at' => $lpiRecord->updated_at
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Maklumat vesel berjaya disimpan',
                'data_saved' => count($data) . ' fields saved',
                'record_id' => $lpiRecord->id
            ]);

        } catch (Exception $e) {
            \Log::error('saveMaklumatVesel error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save engine information section
     */
    public function saveMaklumatEnjin(Request $request, $id)
    {
        try {
            $lpiRecord = $this->findOrCreateLpiRecord($id);

            $data = $request->validate([
                'engine_type' => 'nullable|string',
                'engine_model' => 'nullable|string',
                'engine_power_hp' => 'nullable|numeric|min:0',
                'engine_number' => 'nullable|string',
                'pev_no' => 'nullable|string',
                'engine_condition' => 'nullable|string',
                'engine_comment' => 'nullable|string',
                // Engine picture files (static validation like working method)
                'engine_picture_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'engine_no_picture_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'pev_no_picture_comment' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'turbo_picture_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'generator_picture_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ]);

            // Format engine power to 2 decimal places
            if (isset($data['engine_power_hp']) && $data['engine_power_hp'] !== null) {
                $data['engine_power_hp'] = number_format((float)$data['engine_power_hp'], 2, '.', '');
            }

            // Handle file uploads for engine pictures (follow same pattern as working uploads)
            $enginePictureFields = [
                'engine_picture_path',
                'engine_no_picture_path',
                'pev_no_picture_comment',
                'turbo_picture_path',
                'generator_picture_path'
            ];

            foreach ($enginePictureFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();

                    // Save to storage/app/public/lpi/ directory (same as working uploads)
                    $path = $file->storeAs('lpi', $filename, 'public');
                    $data[$field] = $path;
                }
            }

            $lpiRecord->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Maklumat enjin berjaya disimpan'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save navigation equipment section
     */
    public function savePeralatanPelayaran(Request $request, $id)
    {
        try {
            $lpiRecord = $this->findOrCreateLpiRecord($id);

            $data = $request->validate([
                'has_gps' => 'nullable|string',
                'has_echo_sounder' => 'nullable|string',
                'has_radar' => 'nullable|string',
                'has_sat_navigation' => 'nullable|string',
                'has_sonar' => 'nullable|string',
                'has_fish_finder' => 'nullable|string',
                'has_radio_wireless' => 'nullable|string',
                'has_atur' => 'nullable|string',
                'navigation_comment' => 'nullable|string',
            ]);

            // Convert string values to boolean for database columns
            $booleanFields = ['has_gps', 'has_echo_sounder', 'has_radar', 'has_sat_navigation',
                             'has_sonar', 'has_fish_finder', 'has_radio_wireless', 'has_atur'];

            foreach ($booleanFields as $field) {
                if (isset($data[$field])) {
                    $data[$field] = $data[$field] === 'ada' ? 1 : 0;
                }
            }

            $lpiRecord->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Peralatan pelayaran berjaya disimpan'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save safety equipment section
     */
    public function savePeralatanKeselamatan(Request $request, $id)
    {
        try {
            $lpiRecord = $this->findOrCreateLpiRecord($id);

            $data = $request->validate([
                'life_jacket_qty' => 'nullable|integer|min:0',
                'life_jacket_condition' => 'nullable|string',
                'life_buoy_qty' => 'nullable|integer|min:0',
                'life_buoy_condition' => 'nullable|string',
                'fire_extinguisher_qty' => 'nullable|integer|min:0',
                'fire_extinguisher_condition' => 'nullable|string',
                'navigation_lights_qty' => 'nullable|integer|min:0',
                'navigation_lights_condition' => 'nullable|string',
                'life_raft_qty' => 'nullable|integer|min:0',
                'life_raft_condition' => 'nullable|string',
                'safety_comment' => 'nullable|string',
            ]);

            $lpiRecord->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Peralatan keselamatan berjaya disimpan'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save fishing equipment section
     */
    public function saveKelengkapanMenangkapIkan(Request $request, $id)
    {
        try {
            $lpiRecord = $this->findOrCreateLpiRecord($id);

            $data = $request->validate([
                'has_echo_sounder' => 'nullable|string',
                'has_sonar' => 'nullable|string',
                'has_net_hauler' => 'nullable|string',
                'has_power_block' => 'nullable|string',
                'petak_ikan' => 'nullable|string',
                'has_rsw' => 'nullable|string',
                'fishing_equipment_comment' => 'nullable|string',
            ]);

            // Convert string values to boolean for database columns
            if (isset($data['has_echo_sounder'])) {
                $data['has_echo_sounder'] = $data['has_echo_sounder'] === 'ada' ? 1 : 0;
            }
            if (isset($data['has_sonar'])) {
                $data['has_sonar'] = $data['has_sonar'] === 'ada' ? 1 : 0;
            }
            if (isset($data['has_net_hauler'])) {
                $data['has_net_hauler'] = $data['has_net_hauler'] === 'ada' ? 1 : 0;
            }
            if (isset($data['has_power_block'])) {
                $data['has_power_block'] = $data['has_power_block'] === 'ada' ? 1 : 0;
            }
            if (isset($data['has_rsw'])) {
                $data['has_rsw'] = $data['has_rsw'] === 'ada' ? 1 : 0;
            }

            // Map equipment status to main_fishing_gear (store as summary using original string values)
            $equipmentSummary = [];
            if ($request->has_echo_sounder) $equipmentSummary[] = 'Echo Sounder: ' . $request->has_echo_sounder;
            if ($request->has_sonar) $equipmentSummary[] = 'Sonar: ' . $request->has_sonar;
            if ($request->has_net_hauler) $equipmentSummary[] = 'Net Hauler: ' . $request->has_net_hauler;
            if ($request->has_power_block) $equipmentSummary[] = 'Power Block: ' . $request->has_power_block;
            if ($request->petak_ikan) $equipmentSummary[] = 'Petak Ikan: ' . $request->petak_ikan;
            if ($request->has_rsw) $equipmentSummary[] = 'RSW: ' . $request->has_rsw;

            $data['main_fishing_gear'] = implode(', ', $equipmentSummary);

            $lpiRecord->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Kelengkapan menangkap ikan berjaya disimpan'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save inspection details and complete LPI
     */
    public function saveButiranPemeriksaan(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $lpiRecord = $this->findOrCreateLpiRecord($id);

            // Check if this is final submission or intermediate save
            $isFinalSubmission = $request->input('final_submission', false);

            $validationRules = [
                'vessel_condition' => 'nullable|string',
                'vessel_origin' => 'nullable|string',
                'hull_material' => 'nullable|string',
                'vessel_type' => 'nullable|string',
                'inspection_date' => 'nullable|date',
                'inspection_location' => 'nullable|string',
                'attendance_form' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
                'vessel_inspection_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
                'inspector_owner_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
                'inspection_result' => $isFinalSubmission ? 'required|in:lulus,tidak_lulus' : 'nullable|in:lulus,tidak_lulus',
                'inspector_notes' => 'nullable|string',
                'inspector_recommendation' => 'nullable|string',
                'officer_acknowledgment' => 'nullable|boolean',
                'applicant_acknowledgment' => 'nullable|boolean',
            ];

            $data = $request->validate($validationRules);

            // Handle boolean conversions
            $data['officer_acknowledgment'] = $request->has('officer_acknowledgment') ? true : false;
            $data['applicant_acknowledgment'] = $request->has('applicant_acknowledgment') ? true : false;

            // Handle file uploads
            $fileFields = ['attendance_form', 'vessel_inspection_picture', 'inspector_owner_picture'];
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '.' . $file->getClientOriginalExtension();

                    // Save to storage/app/public/lpi/ directory
                    $path = $file->storeAs('lpi', $filename, 'public');
                    $data[$field] = $path;
                }
            }


            if ($isFinalSubmission) {
                $data['status'] = 'completed';
                $data['completed_at'] = now();
            }
            $data['inspector_id'] = Auth::id();

            $lpiRecord->update($data);

            // Update the main application with LPI results if final submission
            if ($isFinalSubmission) {
                $application = $lpiRecord->application;
                $inspectionResult = $data['inspection_result'] ?? null;

                if ($inspectionResult === 'lulus') {
                    // LPI passed - Forward to KDP for semakan
                    $application->update([
                        'lpi_1_ref_number' => $lpiRecord->ref_no,
                        'lpi_1_inspection_date' => $data['inspection_date'] ?? null,
                        'lpi_1_valid' => true,
                        'lpi_1_status' => 'lulus',
                        // Forward to KDP - Reset FA status and prepare for KDP review
                        'fa_status' => 'lengkap', // Keep FA as complete
                        'fa_reviewed_at' => now(),
                        'fa_reviewer_id' => Auth::id(),
                        'status' => 'fa_review', // Move to next stage (KDP can now review)
                        'kdp_status' => null, // Reset KDP status for new review
                        'kdp_reviewed_at' => null,
                        'kdp_reviewer_id' => null,
                        'kdp_notes' => null,
                    ]);

                    \Log::info("LPI PASSED - Application {$application->id} forwarded to KDP for semakan");

                } elseif ($inspectionResult === 'tidak_lulus') {
                    // LPI failed - Reject application
                    $application->update([
                        'lpi_1_ref_number' => $lpiRecord->ref_no,
                        'lpi_1_inspection_date' => $data['inspection_date'] ?? null,
                        'lpi_1_valid' => false,
                        'lpi_1_status' => 'tidak_lulus',
                        // Reject application - Pemohon must register new application
                        'status' => 'rejected',
                        'fa_status' => 'lengkap',
                        'fa_reviewed_at' => now(),
                        'fa_reviewer_id' => Auth::id(),
                        'rejection_reason' => 'LPI tidak memenuhi syarat. Sila daftar permohonan baru.',
                        'rejected_at' => now(),
                    ]);

                    \Log::info("LPI FAILED - Application {$application->id} rejected, pemohon must register new application");

                } else {
                    // Draft or incomplete
                    $application->update([
                        'lpi_1_ref_number' => $lpiRecord->ref_no,
                        'lpi_1_inspection_date' => $data['inspection_date'] ?? null,
                        'lpi_1_valid' => false,
                        'lpi_1_status' => 'draft',
                        'fa_status' => 'lengkap',
                        'fa_reviewed_at' => now(),
                        'fa_reviewer_id' => Auth::id(),
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan LPI berjaya diselesaikan'
            ]);

        } catch (Exception $e) {
            DB::rollback();
            \Log::error('saveButiranPemeriksaan error', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'application_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate LPI reference number
     */
    private function generateLpiRefNumber()
    {
        $year = date('y');
        $month = date('m');

        $lastLpi = BorangLpiTerpakai::where('ref_no', 'like', "LPI-SKL-{$year}-{$month}%")
            ->orderBy('ref_no', 'desc')
            ->first();

        if ($lastLpi && $lastLpi->ref_no) {
            preg_match('/LPI-SKL-\d{2}-\d{2}(\d{4})/', $lastLpi->ref_no, $matches);
            $sequence = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('LPI-SKL-%s-%s%04d', $year, $month, $sequence);
    }

    /**
     * Show completed LPI report
     */
    public function show($id)
    {
        try {
            $lpiRecord = BorangLpiTerpakai::with(['application.user', 'inspector'])
                ->findOrFail($id);

            return view('app.skl.terpakai.borang-lpi.show', compact('lpiRecord'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat laporan LPI: ' . $e->getMessage());
        }
    }

    /**
     * Print LPI report
     */
    public function print($id)
    {
        try {
            $lpiRecord = BorangLpiTerpakai::with(['application.user', 'inspector'])
                ->findOrFail($id);

            return view('app.skl.terpakai.borang-lpi.print', compact('lpiRecord'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa mencetak laporan LPI: ' . $e->getMessage());
        }
    }

    /**
     * Submit inspection date by FA to KDP for confirmation
     */
    public function submitInspectionDate(Request $request)
    {
        try {
            $request->validate([
                'application_id' => 'required|exists:permohonan_perolehan_vesel_skl_terpakai,id',
                'inspection_date' => 'required|date|after:now'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($request->application_id);

            // Update application with FA proposed inspection date
            $application->update([
                'lpi_1_inspection_date' => $request->inspection_date,
                'lpi_1_status' => 'pending_kdp_confirmation'
            ]);

            // Create or update tracking record
            InspectionDateTracking::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'fa_submitted_date' => $request->inspection_date,
                    'fa_submitted_by' => Auth::id(),
                    'fa_submitted_at' => now()
                ]
            );

            \Log::info("FA submitted inspection date for application {$application->id}: {$request->inspection_date}");

            return response()->json([
                'success' => true,
                'message' => 'Tarikh pemeriksaan berjaya dihantar ke KDP untuk pengesahan'
            ]);

        } catch (Exception $e) {
            \Log::error('submitInspectionDate error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menghantar tarikh: ' . $e->getMessage()
            ], 500);
        }
    }
}