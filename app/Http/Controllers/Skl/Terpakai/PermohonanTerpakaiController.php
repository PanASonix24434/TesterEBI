<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use App\Models\InspectionDateTracking;
use App\Models\Skl;
use App\Models\User;
use App\Models\ProfileUsers;
use App\Models\ProfileCompany;
use App\Models\ProfileCompanyAlp;
use App\Models\ProfileCompanyAsset;
use App\Models\ProfileCompanyAccount;
use App\Models\MaklumatSyarikat;
use App\Models\PendaftaranPerniagaan;
use App\Models\PenglibatanSyarikat;
use App\Models\Parliament;
use App\Models\ParliamentSeat;
use Illuminate\Validation\Rule;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;
use Helper;

class PermohonanTerpakaiController extends Controller
{
    public function index(Request $request)
    {
        $user_id = Auth::id();

        \Log::info('Index Method Called', [
            'has_skl_id' => $request->has('skl_id'),
            'skl_id_value' => $request->get('skl_id'),
            'user_id' => $user_id
        ]);

        // Check if filtering by SKL ID
        if ($request->has('skl_id')) {
            \Log::info('Inside skl_id filter block');

            // NEW: Filtered by SKL ID
            $selected_skl = Skl::where('id', $request->skl_id)
                ->where('user_id', $user_id)
                ->first();

            \Log::info('After SKL query', [
                'found' => $selected_skl ? 'YES' : 'NO',
                'skl_data' => $selected_skl ? $selected_skl->toArray() : 'NULL'
            ]);

            if (!$selected_skl) {
                \Log::warning('SKL not found - redirecting back');
                return back()->with('error', 'Lesen SKL tidak dijumpai.');
            }

            // Get applications for this specific SKL
            $skl_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
                ->where('skl_id', $request->skl_id)
                ->whereNotNull('submitted_at') // Only submitted applications
                ->leftJoin('inspection_date_tracking', 'permohonan_perolehan_vesel_skl_terpakai.id', '=', 'inspection_date_tracking.application_id')
                ->select(
                    'permohonan_perolehan_vesel_skl_terpakai.*',
                    'inspection_date_tracking.kdp_confirmed_at',
                    'inspection_date_tracking.inspection_invitation_ref',
                    'inspection_date_tracking.inspection_invitation_generated_at',
                    'inspection_date_tracking.assigned_officers'
                )
                ->orderBy('permohonan_perolehan_vesel_skl_terpakai.created_at', 'desc')
                ->paginate(10);

            \Log::info('SKL Senarai Debug', [
                'skl_id' => $request->skl_id,
                'selected_skl' => $selected_skl->toArray(),
                'applications_count' => $skl_applications->count()
            ]);

            return view('app.skl.terpakai.senarai-permohonan', [
                'skl_applications' => $skl_applications,
                'selected_skl' => $selected_skl,
            ]);
        } else {
            // OLD: Show all applications
            $all_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
                ->whereNotNull('submitted_at') // Only submitted applications
                ->leftJoin('inspection_date_tracking', 'permohonan_perolehan_vesel_skl_terpakai.id', '=', 'inspection_date_tracking.application_id')
                ->select(
                    'permohonan_perolehan_vesel_skl_terpakai.*',
                    'inspection_date_tracking.kdp_confirmed_at',
                    'inspection_date_tracking.inspection_invitation_ref',
                    'inspection_date_tracking.inspection_invitation_generated_at',
                    'inspection_date_tracking.assigned_officers'
                )
                ->orderBy('permohonan_perolehan_vesel_skl_terpakai.created_at', 'desc')
                ->paginate(10);

            return view('app.skl.terpakai.senarai-permohonan', [
                'all_applications' => $all_applications,
            ]);
        }
    }

    public function permohonan(Request $request)
    {
        $user = User::where('id', Auth::id())->first();
        $user_roles_skl = Auth::user()->hasRole('PENGUSAHA SKL');
        $user_roles_pentadbir_harta = Auth::user()->hasRole('PENTADBIR HARTA');
        $user_roles_darat = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)');
        $user_roles_laut = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN LAUT)');

        // Fetch user profile data
        $user_profile = ProfileUsers::where('user_id', Auth::id())->first();
        $company_profile = ProfileCompany::where('user_id', Auth::id())->first();
        $company_maklumat = MaklumatSyarikat::where('user_id', Auth::id())->first();

        // Get company registration through company_maklumat relationship
        $company_pendaftaran = null;
        if ($company_maklumat) {
            $company_pendaftaran = PendaftaranPerniagaan::where('company_id', $company_maklumat->id)->first();
        }

        // Get all parliaments
        $parliaments = \App\Models\Parliament::with('seats')->get();

        // Initialize duns as an empty array
        $duns = [];

        // If a parliament is selected in the request, get the corresponding seats (duns)
        if ($request->has('parliament') && $request->parliament) {
            $duns = \App\Models\ParliamentSeat::where('parliament_id', $request->parliament)->get();
        }

        // Get states with related districts (using the new relationship)
        $states = \App\Models\CodeMaster::where('type', 'state')->with('districts')->get();

        // Initialize districts based on selected state
        $districts = [];
        $selectedState = null;

        if ($request->has('negeri') && $request->negeri) {
            $selectedState = \App\Models\CodeMaster::where('type', 'state')
                            ->where('code', $request->negeri)
                            ->first();

            if ($selectedState) {
                $districts = \App\Models\CodeMaster::where('type', 'district')
                            ->where('parent_id', $selectedState->id)
                            ->get();
            }
        }

        // Fetch SKL data for the current user
        $user_id = Auth::id();

        // Get existing Terpakai applications for this user
        $skl_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's SKL licenses from the skl table
        $user_skl_licenses = Skl::where('user_id', $user_id)
            ->active()
            ->with('vessels')
            ->get();

        // Get ALL applications for this user (including completed ones) with pagination
        $all_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
            ->whereNotNull('submitted_at') // Only submitted applications
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Debug: Log the applications to see what we're getting
        \Log::info('All Terpakai applications for user ' . $user_id, [
            'total_count' => $all_applications->count(),
            'applications' => $all_applications->map(function($app) {
                return [
                    'id' => $app->id,
                    'submitted_at' => $app->submitted_at?->format('Y-m-d H:i:s'),
                    'status' => $app->status,
                    'pk_spt_status' => $app->pk_spt_status,
                    'surat_keputusan_number' => $app->surat_keputusan_number ?? null,
                ];
            })
        ]);

        // Get applications that are marked as "tidak_lengkap" from ANY review level for reapplication
        $incomplete_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
            ->where(function($query) {
                // Check ALL review levels that can mark applications as "tidak_lengkap"
                $query->where('status', 'rejected') // FA level - rejected applications
                      ->orWhere('kdp_status', 'tidak_lengkap') // KDP level
                      ->orWhere('ppw_status', 'tidak_lengkap') // PPW level
                      ->orWhere('kcspt_status', 'tidak_lengkap') // KCSPT level
                      ->orWhere('ppn_status', 'tidak_lengkap') // PPN level
                      ->orWhere('jpls_status', 'tidak_lengkap') // JPLS level
                      ->orWhere('ppl_status', 'tidak_lengkap') // PPL level
                      ->orWhere('kcl_status', 'tidak_lengkap') // KCL level
                      ->orWhere('pk_spt_status', 'tidak_disokong') // PK-SPT level - tidak disokong
                      ->orWhere('pk_spt_status', 'tidak_lengkap'); // PK-SPT level - tidak lengkap
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Get applications that have generated Surat Keputusan (approved applications)
        $approved_applications = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
            ->whereNotNull('surat_keputusan_number')
            ->where('pk_spt_status', 'disokong')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get SKL licenses from SKL table for current user
        $user_skl_licenses = Skl::where('user_id', $user_id)
            ->active()
            ->with('vessels')
            ->get();

        // Prepare SKL profile data with real quota and vessel information from SKL table
        $skl_profile_data = [];

        foreach ($user_skl_licenses as $skl) {
            $skl_profile_data[] = [
                'id' => $skl->id,
                'no_lesen_skl' => $skl->no_lesen_skl,
                'status_lesen' => $skl->status_lesen,
                'tarikh_keluar' => $skl->tarikh_keluar ? $skl->tarikh_keluar->format('d/m/Y') : '-',
                'tarikh_tamat' => $skl->tarikh_tamat ? $skl->tarikh_tamat->format('d/m/Y') : '-',
                'keluasan' => $skl->keluasan ? number_format($skl->keluasan, 2) . ' m²' : '-',
                'jenis_sistem_kultur_laut' => $skl->jenis_sistem_kultur_laut ?? '-',
                'jenis_ternakan' => $skl->jenis_ternakan ?? '-',
                'lokasi' => $skl->lokasi ?? '-',
                'quota' => $skl->quota_display,
                'quota_used' => $skl->getCurrentVesselCount(),
                'quota_total' => $skl->kuota_maksimum,
                'quota_remaining' => $skl->getRemainingQuota(),
                'is_quota_full' => $skl->isQuotaFull(),
                'vessels' => $skl->vessels->map(function($vessel) {
                    return [
                        'id' => $vessel->id,
                        'no_pendaftaran' => $vessel->vessel_no,
                        'created_at' => $vessel->created_at
                    ];
                })->toArray()
            ];
        }

        return view('app.skl.terpakai.permohonan', [
            'userTypes' => Helper::getCodeMastersByType('user_type'),
            'race' => Helper::getCodeMastersByTypeOrder('race'),
            'state' => $states,  // Send states with districts
            'gender' => Helper::getCodeMastersByType('gender'),
            'religion' => Helper::getCodeMastersByTypeOrder('religion'),
            'marital_status' => Helper::getCodeMastersByTypeOrder('marital_status'),
            'user_roles_skl' => $user_roles_skl,
            'user_roles_darat' => $user_roles_darat,
            'user_roles_laut' => $user_roles_laut,
            'parliaments' => $parliaments,
            'duns' => $duns,
            'districts' => $districts,  // Send districts related to selected state
            'selectedState' => $request->negeri ?? null,
            'skl_applications' => $skl_applications,
            'user_skl_licenses' => $user_skl_licenses,
            'all_applications' => $all_applications,
            'incomplete_applications' => $incomplete_applications,
            'approved_applications' => $approved_applications,
            'skl_profile_data' => $skl_profile_data,
            // User profile data
            'user' => $user,
            'user_profile' => $user_profile,
            'company_profile' => $company_profile,
            'company_maklumat' => $company_maklumat,
            'company_pendaftaran' => $company_pendaftaran,
        ]);
    }

    public function create(Request $request)
    {
        try {
            $user = User::where('id', Auth::id())->first();
            $user_roles_skl = Auth::user()->hasRole('PENGUSAHA SKL');
            $user_roles_pentadbir_harta = Auth::user()->hasRole('PENTADBIR HARTA');
            $user_roles_darat = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)');
            $user_roles_laut = Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN LAUT)');

            // Fetch user profile data
            $user_profile = ProfileUsers::where('user_id', Auth::id())->first();
            $company_profile = ProfileCompany::where('user_id', Auth::id())->first();
            $company_maklumat = MaklumatSyarikat::where('user_id', Auth::id())->first();

            // Get company registration through company_maklumat relationship
            $company_pendaftaran = null;
            if ($company_maklumat) {
                $company_pendaftaran = PendaftaranPerniagaan::where('company_id', $company_maklumat->id)->first();
            }

            // Get SKL profile data from user's registered SKL licenses
            $skl_profile_data = [];
            $user_skl_licenses = Skl::where('user_id', Auth::id())
                ->where('status_lesen', 'aktif')
                ->get();

            if ($user_skl_licenses->count() > 0) {
                foreach ($user_skl_licenses as $skl) {
                    $skl_profile_data[] = [
                        'no_lesen_skl' => $skl->no_lesen_skl,
                        'jenis_sistem_kultur_laut' => $skl->jenis_sistem_kultur_laut,
                        'jenis_ternakan' => $skl->jenis_ternakan,
                        'tarikh_tamat' => $skl->tarikh_tamat,
                        'keluasan' => $skl->keluasan,
                        'lokasi' => $skl->lokasi
                    ];
                }
            }

            // Get engine brands from database with fallback to default list
            try {
                $engine_brands = DB::table('enjin')
                    ->select('jenama')
                    ->distinct()
                    ->whereNotNull('jenama')
                    ->where('jenama', '!=', '')
                    ->orderBy('jenama')
                    ->get();
            } catch (Exception $e) {
                // Fallback to default engine brands if table doesn't exist
                $engine_brands = collect([
                    (object) ['jenama' => 'Yamaha'],
                    (object) ['jenama' => 'Honda'],
                    (object) ['jenama' => 'Suzuki'],
                    (object) ['jenama' => 'Mercury'],
                    (object) ['jenama' => 'Evinrude'],
                    (object) ['jenama' => 'Tohatsu'],
                    (object) ['jenama' => 'Johnson'],
                    (object) ['jenama' => 'Mariner']
                ]);
            }

            // Engine types are predefined, not from database
            $engine_types = [
                ['value' => 'enjin_dalam', 'label' => 'Enjin Dalam (Zon C2/C3)'],
                ['value' => 'enjin_sangkut', 'label' => 'Enjin Sangkut (Zon A)'],
                ['value' => 'tanpa_enjin', 'label' => 'Tanpa Enjin (Sampan)']
            ];

            // Get selected SKL from skl_id parameter or session
            $selected_skl = null;
            $skl_id = $request->get('skl_id');

            // Check if skl_id is an application ID (for editing) or SKL license ID (for new application)
            $existing_application = null;
            if ($skl_id) {
                // Try to find an existing application first
                $existing_application = PermohonanPerolehanVeselSklTerpakai::where('id', $skl_id)
                    ->where('user_id', Auth::id())
                    ->first();

                if ($existing_application) {
                    // If it's an existing application, get the associated SKL
                    if ($existing_application->skl_id) {
                        $selected_skl = $user_skl_licenses->where('id', $existing_application->skl_id)->first();
                    }
                } else {
                    // If not an application, treat it as SKL license ID
                    $selected_skl = $user_skl_licenses->where('id', $skl_id)->first();
                }
            }

            if (!$selected_skl) {
                $selected_skl = session('selected_skl');
            }

            return view('app.skl.terpakai.create', [
                'userTypes' => Helper::getCodeMastersByType('user_type'),
                'race' => Helper::getCodeMastersByTypeOrder('race'),
                'religion' => Helper::getCodeMastersByTypeOrder('religion'),
                'state' => Helper::getCodeMastersByTypeOrder('state'),
                'nationality' => Helper::getCodeMastersByTypeOrder('nationality'),
                'user' => $user,
                'user_profile' => $user_profile,
                'company_profile' => $company_profile,
                'company_maklumat' => $company_maklumat,
                'company_pendaftaran' => $company_pendaftaran,
                'user_roles_skl' => $user_roles_skl,
                'user_roles_pentadbir_harta' => $user_roles_pentadbir_harta,
                'user_roles_darat' => $user_roles_darat,
                'user_roles_laut' => $user_roles_laut,
                'skl_profile_data' => $skl_profile_data,
                'user_skl_licenses' => $user_skl_licenses,
                'engine_brands' => $engine_brands,
                'engine_types' => $engine_types,
                'selected_skl' => $selected_skl,
                'selected_skl_id' => $skl_id,
                'existing_application' => $existing_application
            ]);
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat borang permohonan: ' . $e->getMessage());
        }
    }

    public function saveApplicantDetails(Request $request)
    {
        try {
            $user = Auth::user();

            // Debug logging
            \Log::info('Terpakai Save Applicant Details Request:', [
                'jenis_pemilikan' => $request->jenis_pemilikan,
                'all_data' => $request->all()
            ]);

            // Basic validation for applicant details only - step 1
            $rules = [
                'jenis_pemilikan' => 'required|in:individu,syarikat',
            ];

            // Add applicant validation based on ownership type (matching Bina Baru field names)
            if ($request->jenis_pemilikan === 'individu') {
                $rules = array_merge($rules, [
                    'nama_pemilik_individu' => 'required|string|max:255',
                    'no_kad_pengenalan' => 'required|string|max:20',
                    'alamat_1' => 'required|string',
                    'umur' => 'nullable|integer|min:18|max:100', // Make optional for now
                    'jantina' => 'nullable|in:LELAKI,PEREMPUAN', // Make optional for now
                    'telefon_bimbit' => 'nullable|string|max:20', // Make optional for now
                    'poskod' => 'required|string|max:10',
                    'daerah' => 'required|string',
                    'negeri' => 'required|string',
                    'status_bumiputera' => 'nullable|in:ya,tidak', // Make optional for now
                    'bangsa' => 'nullable|string', // Make optional for now
                    'agama' => 'nullable|string', // Make optional for now
                    'alamat_emel_individu' => 'nullable|email|max:255', // Make optional for now
                ]);
            } else {
                $rules = array_merge($rules, [
                    'nama_pemilik_vesel_syarikat' => 'required|string|max:255',
                    'kategori_pemilikan' => 'nullable|in:pemilikan_tunggal,perkongsian,sdn_bhd,plt,individu,persatuan,koperasi',
                    'alamat_semasa_syarikat' => 'required|string',
                    'status_bumiputera_syarikat' => 'nullable|in:ya,tidak',
                    'poskod_syarikat' => 'required|string|max:10',
                    'daerah_syarikat' => 'required|string',
                    'negeri_syarikat' => 'required|string',
                ]);
            }

            $request->validate($rules);

            DB::beginTransaction();

            // Create or update application with applicant details only
            // Map form fields (Malay) to database fields (English)
            $requestData = $request->all();

            $applicationData = [
                'user_id' => $user->id,
                'status' => 'draft',
                'jenis_pemilikan' => $requestData['jenis_pemilikan'] ?? null,
            ];

            // Map individual applicant fields (Malay form fields → English database fields)
            if ($request->jenis_pemilikan === 'individu') {
                // Convert race and religion IDs to text values
                $raceName = null;
                $religionName = null;

                if (!empty($requestData['bangsa'])) {
                    $raceRecord = \App\Models\CodeMaster::find($requestData['bangsa']);
                    $raceName = $raceRecord ? $raceRecord->name_ms : null;
                }

                if (!empty($requestData['agama'])) {
                    $religionRecord = \App\Models\CodeMaster::find($requestData['agama']);
                    $religionName = $religionRecord ? $religionRecord->name_ms : null;
                }

                $applicationData = array_merge($applicationData, [
                    'applicant_name' => $requestData['nama_pemilik_individu'] ?? null,
                    'ic' => $requestData['no_kad_pengenalan'] ?? null,
                    'race' => $raceName,
                    'religion' => $religionName,
                    'phone' => $requestData['telefon_bimbit'] ?? null,
                    'email' => $requestData['alamat_emel_individu'] ?? null,
                    'alamat_1' => $requestData['alamat_1'] ?? null,
                    'alamat_2' => $requestData['alamat_2'] ?? null,
                    'poskod' => $requestData['poskod'] ?? null,
                    'daerah' => $requestData['daerah'] ?? null,
                    'negeri' => $requestData['negeri'] ?? null,
                ]);
            } else {
                // Map company fields (Malay form fields → English database fields)
                $applicationData = array_merge($applicationData, [
                    'nama_syarikat' => $requestData['nama_pemilik_vesel_syarikat'] ?? null,
                    'alamat_semasa_syarikat' => $requestData['alamat_semasa_syarikat'] ?? null,
                    'poskod_syarikat' => $requestData['poskod_syarikat'] ?? null,
                    'daerah_syarikat' => $requestData['daerah_syarikat'] ?? null,
                    'negeri_syarikat' => $requestData['negeri_syarikat'] ?? null,
                ]);
            }

            \Log::info('Creating Terpakai application with mapped fields', [
                'mapped_data' => $applicationData
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::create($applicationData);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Maklumat pemohon berjaya disimpan',
                'application_id' => $application->id,
                'no_rujukan' => $application->no_rujukan
            ]);

        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menyimpan maklumat pemohon: ' . $e->getMessage()
            ], 422);
        }
    }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();
            $step = $request->input('step', 'maklumat_permohonan');

            // Step-based validation rules
            if ($step === 'maklumat_pemohon') {
                // Step 1: Applicant information validation
                $rules = [
                    'jenis_pemilikan' => 'required|in:individu,syarikat',
                    // Individual applicant fields (when jenis_pemilikan is 'individu')
                    'nama_pemilik_individu' => 'required_if:jenis_pemilikan,individu|string|max:255',
                    'no_kad_pengenalan' => 'required_if:jenis_pemilikan,individu|string|max:20',
                    'bangsa' => 'nullable|string|max:50',
                    'agama' => 'nullable|string|max:50',
                    'telefon_bimbit' => 'nullable|string|max:20',
                    'alamat_emel_individu' => 'nullable|email|max:255',
                    // Address fields
                    'alamat_1' => 'nullable|string|max:255',
                    'alamat_2' => 'nullable|string|max:255',
                    'poskod' => 'nullable|string|max:10',
                    'daerah' => 'nullable|string|max:100',
                    'negeri' => 'nullable|string|max:100',
                ];
            } elseif ($step === 'maklumat_permohonan') {
                // Step 2: Application details validation
                $rules = [
                    'jenis_pemilikan' => 'required|in:individu,syarikat',
                    'no_lesen_skl' => 'required|string',
                    'anggaran_kos_projek' => 'required|numeric|min:0',
                    'punca_kewangan' => 'required|string',
                    // 'bilangan_vesel' => 'required|integer|min:1|max:2',

                    // Vessel 1 (always required for Terpakai)
                    // 'jenis_vesel_1' => 'required|string',
                    // 'no_pendaftaran_vesel_1' => 'required|string',
                    // 'negeri_asal_vesel_1' => 'required|string',
                    // 'pelabuhan_asal_vesel_1' => 'required|string',
                    // 'panjang_vesel_1' => 'required|numeric|min:0',
                    // 'lebar_vesel_1' => 'required|numeric|min:0',
                    // 'dalam_vesel_1' => 'required|numeric|min:0',
                    // 'kuasa_enjin_1' => 'required|numeric|min:0',
                    // 'muatan_vesel_1' => 'required|numeric|min:0',

                    // LPI validation - required for Terpakai
                    // 'lpi_1_ref_number' => 'required|string',
                    // 'lpi_1_inspection_date' => 'required|date',
                ];

                // // Add vessel 2 validation if applicable
                // if ($request->bilangan_vesel > 1) {
                //     $rules['jenis_vesel_2'] = 'required|string';
                //     $rules['no_pendaftaran_vesel_2'] = 'required|string';
                //     $rules['negeri_asal_vesel_2'] = 'required|string';
                //     $rules['pelabuhan_asal_vesel_2'] = 'required|string';
                //     $rules['lpi_2_ref_number'] = 'required|string';
                //     $rules['lpi_2_inspection_date'] = 'required|date';
                // }

            } elseif ($step === 'dokumen_permohonan') {
                // Step 3: Document upload validation
                $rules = [
                    'dokumen_1' => 'nullable|file|max:10240', // 10MB max
                    'dokumen_2' => 'nullable|file|max:10240',
                    'dokumen_3' => 'nullable|file|max:10240',
                ];
            } elseif ($step === 'perakuan') {
                // Step 4: Declaration validation
                $rules = [
                    'perakuan_agreement' => 'required|accepted',
                ];
            } else {
                // Default: Full validation for final submission
                $rules = [
                    'jenis_pemilikan' => 'required|in:individu,syarikat',
                    'no_lesen_skl' => 'required|string',
                    'anggaran_kos_projek' => 'required|numeric|min:0',
                    'punca_kewangan' => 'required|string',
                    'bilangan_vesel' => 'required|integer|min:1|max:2',

                    // Vessel 1 (always required for Terpakai)
                    'jenis_vesel_1' => 'required|string',
                    'no_pendaftaran_vesel_1' => 'required|string',
                    'negeri_asal_vesel_1' => 'required|string',
                    'pelabuhan_asal_vesel_1' => 'required|string',
                    'jenis_kulit_1' => 'required|string',
                    'panjang_vesel_1' => 'required|numeric|min:0',
                    'lebar_vesel_1' => 'required|numeric|min:0',
                    'kedalaman_vesel_1' => 'required|numeric|min:0',
                    'muatan_vesel_1' => 'required|numeric|min:0',

                    // LPI validation - required for Terpakai
                    'lpi_1_ref_number' => 'required|string',
                    'lpi_1_inspection_date' => 'required|date',
                ];
            }

            try {
                $request->validate($rules);
            } catch (\Illuminate\Validation\ValidationException $e) {
                \Log::error('Terpakai store validation failed', [
                    'step' => $step,
                    'errors' => $e->errors(),
                    'input' => $request->all(),
                    'rules' => $rules
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed for step: ' . $step,
                    'errors' => $e->errors()
                ], 422);
            }

            DB::beginTransaction();

            // Handle application creation/update
            $requestData = $request->all();

            // DEBUG: Log all form data received
            \Log::info('Terpakai form data received', [
                'step' => $step,
                'all_data' => $requestData,
                'individual_fields' => [
                    'nama_pemilik_individu' => $requestData['nama_pemilik_individu'] ?? 'NOT_SET',
                    'no_kad_pengenalan' => $requestData['no_kad_pengenalan'] ?? 'NOT_SET',
                    'bangsa' => $requestData['bangsa'] ?? 'NOT_SET',
                    'agama' => $requestData['agama'] ?? 'NOT_SET',
                    'telefon_bimbit' => $requestData['telefon_bimbit'] ?? 'NOT_SET',
                    'alamat_emel_individu' => $requestData['alamat_emel_individu'] ?? 'NOT_SET',
                    'alamat_2' => $requestData['alamat_2'] ?? 'NOT_SET',
                ]
            ]);

            // Map form fields to database fields
            $applicationData = [
                'user_id' => $user->id,
                'jenis_pemilikan' => $requestData['jenis_pemilikan'] ?? null,

                // SKL ID from the form (hidden field: selected_skl_id)
                'skl_id' => $requestData['selected_skl_id'] ?? null,

                // Individual applicant fields mapping - Malay form fields → English database fields
                'applicant_name' => $requestData['nama_pemilik_individu'] ?? null,
                'ic' => $requestData['no_kad_pengenalan'] ?? null,
                'nationality' => 'Malaysia',
                'race' => $requestData['bangsa'] ?? null,
                'religion' => $requestData['agama'] ?? null,
                'phone' => $requestData['telefon_bimbit'] ?? null,
                'email' => $requestData['alamat_emel_individu'] ?? null,
                'alamat_1' => $requestData['alamat_1'] ?? null,
                'alamat_2' => $requestData['alamat_2'] ?? null,
                'poskod' => $requestData['poskod'] ?? null,
                'daerah' => $requestData['daerah'] ?? null,
                'negeri' => $requestData['negeri'] ?? null,

                // Company fields mapping
                'nama_syarikat' => $requestData['nama_pemilik_vesel_syarikat'] ?? null,
                'alamat_semasa_syarikat' => $requestData['alamat_semasa_syarikat'] ?? null,
                'poskod_syarikat' => $requestData['poskod_syarikat'] ?? null,
                'daerah_syarikat' => $requestData['daerah_syarikat'] ?? null,
                'negeri_syarikat' => $requestData['negeri_syarikat'] ?? null,
                'telefon_syarikat' => $requestData['no_telefon_bimbit_syarikat'] ?? null,
                'faks_syarikat' => $requestData['no_faks_syarikat'] ?? null,
                'email_syarikat' => $requestData['alamat_emel_pejabat_syarikat'] ?? null,
                'tarikh_daftar_syarikat' => $requestData['tarikh_pendaftaran_syarikat'] ?? null,
                'no_pendaftaran_syarikat' => $requestData['no_pendaftaran_perniagaan_syarikat'] ?? null,
                'status_syarikat' => $requestData['status_perniagaan_semasa'] ?? null,
                'pemegang_saham' => isset($requestData['pemegang_saham']) ? json_encode($requestData['pemegang_saham']) : null,
                'pengarah_syarikat' => isset($requestData['pengarah_syarikat']) ? json_encode($requestData['pengarah_syarikat']) : null,

                // Application details
                'no_lesen_skl' => $requestData['no_lesen_skl'] ?? null,
                'application_type' => 'Permohonan Perolehan Vesel SKL (Terpakai)',
                'anggaran_kos_projek' => $requestData['anggaran_kos_projek'] ?? null,
                'punca_kewangan' => $requestData['punca_kewangan'] ?? null,
                'bilangan_vesel' => 1, // Default to 1 vessel for Terpakai applications

                // Vessel registration fields
                'vesel_pernah_berdaftar' => $requestData['vesel_pernah_berdaftar'] ?? null,
                'no_pendaftaran_asal' => $requestData['no_pendaftaran_asal'] ?? null,
                'tahun_pembinaan' => $requestData['tahun_pembinaan'] ?? null,

                // Vessel 1 details - corrected field mapping from form
                'jenis_vesel_1' => $requestData['jenis_kulit'] ?? null, // Form shows "Jenis Kulit" but used for vessel type
                'status_vesel_1' => 'terpakai',
                'no_pendaftaran_vesel_1' => $requestData['no_pendaftaran_vesel'] ?? null,
                'negeri_asal_vesel_1' => $requestData['negeri_asal_vesel_didaftarkan'] ?? null,
                'pelabuhan_asal_vesel_1' => $requestData['pelabuhan_pangkalan'] ?? null,
                'jenis_kulit_1' => $requestData['jenis_kulit'] ?? null,
                'panjang_vesel_1' => $requestData['panjang_vesel'] ?? null,
                'lebar_vesel_1' => $requestData['lebar_vesel'] ?? null,
                'kedalaman_vesel_1' => $requestData['dalam_vesel'] ?? null,
                'muatan_vesel_1' => $requestData['muatan_vesel'] ?? null,
                'jenis_enjin_1' => $requestData['jenis_enjin'] ?? null,
                'model_enjin_1' => $requestData['model_enjin'] ?? null,
                'kuasa_kuda_1' => $requestData['kuasa_kuda'] ?? null,
                'no_enjin_1' => $requestData['no_enjin'] ?? null,
                'jenama_enjin_1' => $requestData['jenama_enjin'] ?? null,

                // Terpakai only handles 1 vessel, no vessel 2 details needed

                // Document uploads for Terpakai - will be processed below

                // Status and metadata
                'status' => 'draft',
            ];

            // Handle file uploads for terpakai documents
            $documentFields = ['dokumen_surat_jual_beli', 'dokumen_salinan_lesen_skl', 'dokumen_buku_lesen_geran'];

            foreach ($documentFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . str_replace('dokumen_', '', $field) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('skl-terpakai-documents', $filename, 'public');
                    $applicationData[$field] = $path;

                    \Log::info('Terpakai file uploaded successfully', [
                        'field' => $field,
                        'filename' => $filename,
                        'path' => $path
                    ]);
                } else {
                    // Keep existing file path if no new file uploaded
                    $applicationData[$field] = $requestData[$field] ?? null;
                }
            }

            // LPI validation will be handled by FA during semakan process
            // No need to validate LPI at initial submission

            // Handle 4-tab system: Create new record only for first tab, update existing for others
            if ($step === 'maklumat_pemohon') {
                // First tab - create new application
                \Log::info('Creating new application for maklumat_pemohon step', [
                    'step' => $step,
                    'application_data' => $applicationData
                ]);

                $application = PermohonanPerolehanVeselSklTerpakai::create($applicationData);

                \Log::info('New application created', [
                    'id' => $application->id,
                    'applicant_fields_saved' => [
                        'applicant_name' => $application->applicant_name,
                        'ic' => $application->ic,
                        'race' => $application->race,
                        'religion' => $application->religion,
                        'phone' => $application->phone,
                        'email' => $application->email,
                        'alamat_2' => $application->alamat_2,
                    ]
                ]);
            } else {
                // Other tabs - find existing application by user and update it
                $application = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user->id)
                    ->where('status', 'draft')
                    ->latest()
                    ->first();

                if (!$application) {
                    throw new Exception('Permohonan tidak dijumpai. Sila mulakan semula dari langkah pertama.');
                }

                // Update existing application with new data
                $filteredData = array_filter($applicationData, function($value) {
                    return $value !== null;
                });

                \Log::info('Updating application with filtered data', [
                    'application_id' => $application->id,
                    'step' => $step,
                    'filtered_data' => $filteredData
                ]);

                $application->update($filteredData);

                // If this is the final perakuan step, mark as submitted
                if ($step === 'perakuan' && $request->has('status') && $request->status === 'submitted') {
                    $application->update([
                        'status' => 'submitted',
                        'submitted_at' => Carbon::now()
                    ]);
                }
            }

            // DEBUG: Log what was actually saved to database
            $application->refresh();
            \Log::info('Application after save', [
                'id' => $application->id,
                'step' => $step,
                'applicant_fields' => [
                    'applicant_name' => $application->applicant_name,
                    'ic' => $application->ic,
                    'race' => $application->race,
                    'religion' => $application->religion,
                    'phone' => $application->phone,
                    'email' => $application->email,
                    'alamat_2' => $application->alamat_2,
                ]
            ]);

            DB::commit();

            // Determine redirect URL based on whether skl_id was provided
            $redirectUrl = route('permohonanperolehanveselskl.terpakai.senarai');

            // Get skl_id from the application's skl_id field
            if ($application->skl_id) {
                $redirectUrl .= '?skl_id=' . $application->skl_id;
            }

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Permohonan telah berjaya disimpan dengan No. Rujukan: ' . $application->no_rujukan,
                    'application_id' => $application->id,
                    'no_rujukan' => $application->no_rujukan,
                    'redirect' => $redirectUrl
                ]);
            }

            return redirect($redirectUrl)
                ->with('success', 'Permohonan telah berjaya disimpan dengan No. Rujukan: ' . $application->no_rujukan);

        } catch (Exception $e) {
            DB::rollback();

            // Check if request is AJAX
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ralat semasa menyimpan permohonan: ' . $e->getMessage()
                ], 422);
            }

            return back()->withInput()->with('error', 'Ralat semasa menyimpan permohonan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::byUser($user->id)->findOrFail($id);

            return view('app.skl.terpakai.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::byUser($user->id)->findOrFail($id);

            // Check if application can be edited
            if ($application->status !== 'draft') {
                return back()->with('error', 'Permohonan ini tidak boleh diubah suai.');
            }

            $userProfile = ProfileUsers::where('user_id', $user->id)->first();
            $companyProfile = ProfileCompany::where('user_id', $user->id)->first();

            return view('app.skl.terpakai.edit', compact('application', 'userProfile', 'companyProfile'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::byUser($user->id)->findOrFail($id);

            // Check if application can be updated
            if ($application->status !== 'draft') {
                return back()->with('error', 'Permohonan ini tidak boleh diubah suai.');
            }

            // Similar validation as store method
            $rules = [
                'jenis_pemilikan' => 'required|in:individu,syarikat',
                'no_lesen_skl' => 'required|string',
                'anggaran_kos_projek' => 'required|numeric|min:0',
                'punca_kewangan' => 'required|string',
                'bilangan_vesel' => 'required|integer|min:1|max:2',
                'lpi_1_ref_number' => 'required|string',
                'lpi_1_inspection_date' => 'required|date|after_or_equal:' . Carbon::now()->subMonths(6)->format('Y-m-d'),
            ];

            $request->validate($rules);

            DB::beginTransaction();

            $applicationData = $request->all();

            // Update LPI validity
            $applicationData['lpi_1_valid'] = Carbon::parse($request->lpi_1_inspection_date)->greaterThan(Carbon::now()->subMonths(6));
            if ($request->bilangan_vesel > 1) {
                $applicationData['lpi_2_valid'] = Carbon::parse($request->lpi_2_inspection_date)->greaterThan(Carbon::now()->subMonths(6));
            }

            $application->update($applicationData);

            DB::commit();

            return redirect()->route('skl.terpakai.index')
                ->with('success', 'Permohonan telah berjaya dikemaskini.');

        } catch (Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', 'Ralat semasa mengemaskini permohonan: ' . $e->getMessage());
        }
    }

    public function submit($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::byUser($user->id)->findOrFail($id);

            // Check if application can be submitted
            if (!$application->canSubmit()) {
                return back()->with('error', 'Permohonan tidak dapat dihantar. Sila pastikan semua maklumat telah lengkap.');
            }

            DB::beginTransaction();

            $application->update([
                'status' => 'submitted',
                'submitted_at' => Carbon::now()
            ]);

            DB::commit();

            return redirect()->route('skl.terpakai.index')
                ->with('success', 'Permohonan telah berjaya dihantar untuk semakan.');

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menghantar permohonan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::byUser($user->id)->findOrFail($id);

            // Check if application can be deleted
            if ($application->status !== 'draft') {
                return back()->with('error', 'Permohonan ini tidak boleh dipadam.');
            }

            $application->delete();

            return redirect()->route('skl.terpakai.index')
                ->with('success', 'Permohonan telah berjaya dipadam.');

        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memadam permohonan: ' . $e->getMessage());
        }
    }

    // LPI validation helper method
    public function validateLpi(Request $request)
    {
        try {
            $refNumber = $request->lpi_ref_number;
            $inspectionDate = Carbon::parse($request->inspection_date);
            $sixMonthsAgo = Carbon::now()->subMonths(6);

            $isValid = $inspectionDate->greaterThan($sixMonthsAgo);

            return response()->json([
                'valid' => $isValid,
                'message' => $isValid ? 'LPI masih sah' : 'LPI telah tamat tempoh. Sila kemaskini LPI.',
                'days_remaining' => $isValid ? $inspectionDate->addMonths(6)->diffInDays(Carbon::now()) : 0
            ]);

        } catch (Exception $e) {
            return response()->json([
                'valid' => false,
                'message' => 'Ralat semasa mengesahkan LPI: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download inspection invitation letter
     */
    public function downloadInspectionInvitation($id)
    {
        try {
            $user_id = Auth::id();

            // Get application with tracking data
            $application = PermohonanPerolehanVeselSklTerpakai::where('user_id', $user_id)
                ->where('id', $id)
                ->first();

            if (!$application) {
                return back()->with('error', 'Permohonan tidak dijumpai.');
            }

            // Get tracking data
            $tracking = InspectionDateTracking::where('application_id', $application->id)
                ->whereNotNull('inspection_invitation_ref')
                ->whereNotNull('inspection_invitation_generated_at')
                ->first();

            if (!$tracking) {
                return back()->with('error', 'Surat jemputan pemeriksaan belum dijana.');
            }

            // For now, return JSON with invitation details (can be replaced with actual PDF generation)
            $response = [
                'success' => true,
                'invitation_ref' => $tracking->inspection_invitation_ref,
                'generated_at' => $tracking->inspection_invitation_generated_at,
                'inspection_date' => $tracking->kdp_confirmed_date,
                'assigned_officers' => $tracking->assigned_officers,
                'application' => [
                    'no_rujukan' => $application->no_rujukan,
                    'applicant_name' => $application->applicant_name ?? $application->nama_syarikat,
                    'vessel_no' => $application->no_pendaftaran_vesel_1
                ]
            ];

            // Create a simple HTML view for the invitation letter
            return view('app.skl.terpakai.inspection-invitation', [
                'application' => $application,
                'tracking' => $tracking,
                'invitation_ref' => $tracking->inspection_invitation_ref,
                'inspection_date' => \Carbon\Carbon::parse($tracking->kdp_confirmed_date),
                'assigned_officers' => is_string($tracking->assigned_officers) ?
                    json_decode($tracking->assigned_officers, true) : $tracking->assigned_officers
            ]);

        } catch (Exception $e) {
            \Log::error('Download inspection invitation error: ' . $e->getMessage());
            return back()->with('error', 'Ralat semasa memuat turun surat jemputan: ' . $e->getMessage());
        }
    }

    /**
     * Handle appeal request for rejected applications
     */

    /**
     * Generate Surat Keputusan for completed applications
     */
    public function generateSuratKeputusan($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            // Check if PK-SPT has made decision
            if (!in_array($application->pk_spt_status, ['disokong', 'tidak_disokong'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keputusan PK-SPT belum dibuat untuk permohonan ini.'
                ]);
            }

            // Check if Surat Keputusan already generated
            if ($application->surat_keputusan_number) {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat Keputusan telah dijana untuk permohonan ini.'
                ]);
            }

            // Generate Surat Keputusan number
            $year = date('Y');
            $month = date('m');
            $sequence = PermohonanPerolehanVeselSklTerpakai::whereYear('created_at', $year)
                ->whereNotNull('surat_keputusan_number')
                ->count() + 1;

            $suratKeputusanNumber = sprintf('SKL/TPK/%s/%s/%04d', $month, $year, $sequence);

            // Update application with Surat Keputusan details
            $application->update([
                'surat_keputusan_number' => $suratKeputusanNumber,
                'surat_keputusan_generated_at' => now(),
                'surat_keputusan_generated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Surat Keputusan berjaya dijana.',
                'surat_keputusan_number' => $suratKeputusanNumber
            ]);

        } catch (Exception $e) {
            \Log::error('Generate Surat Keputusan error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menjana Surat Keputusan: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Print application status for terpakai applications
     */
    public function cetakStatusPermohonan($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::with([
                'user',
                'faReviewer',
                'kdpReviewer',
                'ppwReviewer',
                'ppnReviewer',
                'kcsptReviewer',
                'jplsReviewer',
                'pplReviewer',
                'kclReviewer',
                'pkSptReviewer'
            ])->where('id', $id)->firstOrFail();

            // Note: No permission check for cetak status as it's read-only and should be accessible to government reviewers

            // Determine current status and stage
            $currentStatus = $this->getCurrentStatusForPrint($application);

            return view('app.skl.terpakai.cetak-status-permohonan', compact('application', 'currentStatus'));

        } catch (Exception $e) {
            \Log::error('Error printing terpakai application status', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return back()->with('error', 'Ralat semasa mencetak status permohonan: ' . $e->getMessage());
        }
    }

    /**
     * Get current status and stage for printing
     */
    private function getCurrentStatusForPrint($application)
    {
        // Determine current stage and status
        if ($application->status === 'draft') {
            return [
                'stage' => 'FAD',
                'status' => 'Draf',
                'class' => 'secondary'
            ];
        } elseif ($application->pk_spt_status === 'disokong') {
            return [
                'stage' => 'PK-SPT',
                'status' => 'Diluluskan',
                'class' => 'success'
            ];
        } elseif ($application->pk_spt_status === 'tidak_disokong') {
            return [
                'stage' => 'PK-SPT',
                'status' => 'Tidak Diluluskan',
                'class' => 'danger'
            ];
        } elseif (!$application->fa_status || $application->fa_status === 'pending') {
            return [
                'stage' => 'FAD',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->fa_status === 'disokong' && !$application->kdp_status) {
            return [
                'stage' => 'KDP',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->kdp_status === 'disokong' && !$application->ppw_status && !$application->ppn_status) {
            return [
                'stage' => 'PPW/PPN',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif (($application->ppw_status === 'disokong' || $application->ppn_status === 'disokong') && !$application->kcspt_status) {
            return [
                'stage' => 'KC(SPT)',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->kcspt_status === 'disokong' && !$application->jpls_status) {
            return [
                'stage' => 'JPLS',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->jpls_status === 'disokong' && !$application->ppl_status) {
            return [
                'stage' => 'PPL',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->ppl_status === 'disokong' && !$application->kcl_status) {
            return [
                'stage' => 'KCL',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } elseif ($application->kcl_status === 'disokong' && !$application->pk_spt_status) {
            return [
                'stage' => 'PK-SPT',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        } else {
            return [
                'stage' => 'PK-SPT',
                'status' => 'Dalam Proses',
                'class' => 'info'
            ];
        }
    }

    /**
     * Show appeal form for terpakai application
     */
    public function appealForm($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)->firstOrFail();

            // Check if user has permission to appeal this application
            if ($application->user_id != $user->id) {
                return back()->with('error', 'Anda tidak mempunyai kebenaran untuk membuat rayuan bagi permohonan ini.');
            }

            // Check if application is in rejected status
            if ($application->pk_spt_status !== 'tidak_disokong') {
                return back()->with('error', 'Rayuan hanya boleh dibuat untuk permohonan yang tidak diluluskan.');
            }

            // Check if appeal already submitted (not just requested)
            if ($application->rayuan_requested && $application->rayuan_submitted_at) {
                return back()->with('error', 'Rayuan telah dibuat untuk permohonan ini.');
            }

            return view('app.skl.terpakai.appeal-form', compact('application'));

        } catch (Exception $e) {
            \Log::error('Error showing terpakai appeal form', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return back()->with('error', 'Ralat berlaku: ' . $e->getMessage());
        }
    }

    /**
     * Submit appeal for terpakai application
     */
    public function submitAppeal(Request $request, $id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)->firstOrFail();

            // Check if user has permission to appeal this application
            if ($application->user_id != $user->id) {
                return back()->with('error', 'Anda tidak mempunyai kebenaran untuk membuat rayuan bagi permohonan ini.');
            }

            // Check if application is in rejected status
            if ($application->pk_spt_status !== 'tidak_disokong') {
                return back()->with('error', 'Rayuan hanya boleh dibuat untuk permohonan yang tidak diluluskan.');
            }

            // Validate form input
            $validated = $request->validate([
                'rayuan_justification' => 'required|string|max:2000',
            ]);

            // Check LPI validity before processing appeal
            $lpiValid = $this->checkLpiValidity($application);

            if (!$lpiValid) {
                // If LPI not valid, user must fill form again
                return back()->with('error', 'LPI tidak sah. Sila kemaskini dan isi borang permohonan semula.');
            }

            // If LPI valid, determine the next semakan stage based on vessel location
            $nextStage = $this->determineNextSemakanStage($application);

            // Update application with appeal request
            $updateData = [
                'rayuan_requested' => true,
                'rayuan_justification' => $validated['rayuan_justification'],
                'rayuan_submitted_at' => now(),
                'rayuan_status' => 'pending',
                'status' => 'submitted'
            ];

            // Reset semakan process based on vessel location
            if ($nextStage === 'ppw') {
                // Sarawak vessel - go to PPW semakan
                $updateData['fa_status'] = 'disokong';
                $updateData['kdp_status'] = 'disokong';
                $updateData['ppw_status'] = null;
                $updateData['ppw_reviewed_at'] = null;
                $updateData['ppw_reviewer_id'] = null;
            } else {
                // Non-Sarawak vessel - go to PPL semakan
                $updateData['fa_status'] = 'disokong';
                $updateData['kdp_status'] = 'disokong';
                $updateData['ppn_status'] = 'disokong';
                $updateData['kcspt_status'] = 'disokong';
                $updateData['jpls_status'] = 'disokong';
                $updateData['ppl_status'] = null;
                $updateData['ppl_reviewed_at'] = null;
                $updateData['ppl_reviewer_id'] = null;
            }

            $application->update($updateData);

            \Log::info('Appeal submitted for terpakai application', [
                'application_id' => $application->id,
                'user_id' => $user->id,
                'submitted_at' => now(),
                'justification' => $validated['rayuan_justification'],
                'lpi_valid' => $lpiValid,
                'next_stage' => $nextStage
            ]);

            $message = $nextStage === 'ppw'
                ? 'Rayuan telah berjaya diserahkan. Permohonan rayuan akan dikaji semula oleh PPW.'
                : 'Rayuan telah berjaya diserahkan. Permohonan rayuan akan dikaji semula oleh PPL.';

            return redirect()->route('terpakai.senarai.show', $application->id)
                ->with('success', $message);

        } catch (Exception $e) {
            \Log::error('Error submitting terpakai application appeal', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return back()->with('error', 'Ralat berlaku semasa mengemukakan rayuan: ' . $e->getMessage());
        }
    }

    /**
     * Check if LPI is still valid
     */
    private function checkLpiValidity($application)
    {
        if (!$application->lpi_1_inspection_date) {
            return false;
        }

        $inspectionDate = Carbon::parse($application->lpi_1_inspection_date);
        $sixMonthsAgo = Carbon::now()->subMonths(6);

        return $inspectionDate->greaterThan($sixMonthsAgo);
    }

    /**
     * Determine next semakan stage based on vessel location
     */
    private function determineNextSemakanStage($application)
    {
        // Check if vessel is from Sarawak
        $vesselState = $application->negeri_asal_vesel_1;

        if (strtolower($vesselState) === 'sarawak' || $vesselState === '13') {
            return 'ppw'; // Sarawak vessel goes to PPW
        } else {
            return 'ppl'; // Non-Sarawak vessel goes to PPL
        }
    }

    /**
     * Get application display status for applicant view
     * Returns: DIPROSES DAERAH, DIPROSES NEGERI, TIDAK LULUS, or DILULUSKAN
     */
    public static function getApplicationDisplayStatus($application)
    {
        // Check if draft
        if ($application->status === 'draft') {
            return [
                'label' => 'Draf',
                'class' => 'status-draf',
                'stage' => 'draft'
            ];
        }

        // Check final status from PK-SPT
        if ($application->pk_spt_status === 'disokong') {
            return [
                'label' => 'DILULUSKAN',
                'class' => 'status-diluluskan',
                'stage' => 'approved'
            ];
        }

        if ($application->pk_spt_status === 'tidak_disokong') {
            return [
                'label' => 'TIDAK LULUS',
                'class' => 'status-tidak-lulus',
                'stage' => 'rejected'
            ];
        }

        // Check for tidak_lengkap status at any stage
        $statusesToCheck = [
            $application->fa_status,
            $application->kdp_status,
            $application->ppw_status,
            $application->ppn_status,
            $application->kcspt_status,
            $application->jpls_status,
            $application->ppl_status,
            $application->kcl_status
        ];

        foreach ($statusesToCheck as $status) {
            if ($status === 'tidak_lengkap') {
                return [
                    'label' => 'TIDAK LENGKAP',
                    'class' => 'status-tidak-lengkap',
                    'stage' => 'incomplete'
                ];
            }
        }

        // Determine if at DAERAH or NEGERI level
        // DAERAH level: FA, KDP, PPW
        // NEGERI level: PPN, KCSPT, JPLS, PPL, KCL, PK-SPT

        // Check if still at DAERAH level (FA, KDP, PPW stages)
        if (!$application->fa_status || $application->fa_status === 'pending' || $application->fa_status === 'dalam_semakan') {
            return [
                'label' => 'DIPROSES DAERAH',
                'class' => 'status-diproses-daerah',
                'stage' => 'district',
                'current_stage' => 'FA'
            ];
        }

        if (!$application->kdp_status || $application->kdp_status === 'pending' || $application->kdp_status === 'dalam_semakan') {
            return [
                'label' => 'DIPROSES DAERAH',
                'class' => 'status-diproses-daerah',
                'stage' => 'district',
                'current_stage' => 'KDP'
            ];
        }

        // Check if Sarawak vessel (goes to PPW instead of PPN)
        $vesselState = strtolower($application->negeri_asal_vesel_1 ?? '');
        $isSarawak = $vesselState === 'sarawak' || $application->negeri_asal_vesel_1 === '13';

        if ($isSarawak) {
            if (!$application->ppw_status || $application->ppw_status === 'pending' || $application->ppw_status === 'dalam_semakan') {
                return [
                    'label' => 'DIPROSES DAERAH',
                    'class' => 'status-diproses-daerah',
                    'stage' => 'district',
                    'current_stage' => 'PPW'
                ];
            }
        }

        // If passed DAERAH level, now at NEGERI level
        return [
            'label' => 'DIPROSES NEGERI',
            'class' => 'status-diproses-negeri',
            'stage' => 'state'
        ];
    }
}
