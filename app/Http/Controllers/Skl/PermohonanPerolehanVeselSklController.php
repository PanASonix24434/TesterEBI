<?php

namespace App\Http\Controllers\Skl;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Models\PermohonanPerolehanVeselSkl;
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
use App\Models\darat_user_fisherman_info;
use App\Models\darat_base_jetties;
use App\Models\darat_application_approved;
use App\Models\darat_user_equipment;
use App\Models\darat_application;

use App\Models\darat_vessel;
use App\Models\darat_vessel_engine;
use App\Models\darat_vessel_hull;
use App\Models\darat_fault_record;


use App\Models\SubsistenceAllowance\SubApplication;
use App\Models\CodeMaster;
use Illuminate\Validation\Rule;




use Auth;
use Audit;
use Hash;
use DB;
use Exception;
use Carbon\Carbon;
use PDF;
use Storage;
use Image;
use Helper;
use Log;

class PermohonanPerolehanVeselSklController extends Controller
{
    // public function index()
    // {
    //     // return view('permohonanperolehanveselskl.index');
    //     // dd('Hello World');
    // }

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
        
        // Get existing SKL applications for this user
        $skl_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get user's SKL licenses from the skl table
        $user_skl_licenses = Skl::where('user_id', $user_id)
            ->active()
            ->with('vessels')
            ->get();
        
        // Get ALL applications for this user (including completed ones) with pagination
        $all_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
            ->whereNotNull('submitted_at') // Only submitted applications
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Debug: Log the applications to see what we're getting
        \Log::info('All applications for user ' . $user_id, [
            'total_count' => $all_applications->count(),
            'applications' => $all_applications->map(function($app) {
                return [
                    'id' => $app->application_id,
                    'submitted_at' => $app->submitted_at?->format('Y-m-d H:i:s'),
                    'status' => $app->status,
                    'pk_spt_status' => $app->pk_spt_status,
                    'surat_keputusan_number' => $app->surat_keputusan_number,
                    'current_status' => $app->current_status
                ];
            })
        ]);
            
        // Get applications that are marked as "tidak_lengkap" from ANY review level for reapplication
        $incomplete_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
            ->where(function($query) {
                // Check ALL review levels that can mark applications as "tidak_lengkap"
                $query->where('status', 'rejected') // FAD level - rejected applications
                      ->orWhere('kdp_status', 'tidak_lengkap') // KDP level
                      ->orWhere('ppw_status', 'tidak_lengkap') // PPW level  
                      ->orWhere('kcspt_status', 'tidak_lengkap') // KCSPT level
                      ->orWhere('ppn_jpls_status', 'tidak_lengkap') // PPN/JPLS level
                      ->orWhere('ppl_status', 'tidak_lengkap') // PPL level
                      ->orWhere('kcl_status', 'tidak_lengkap') // KCL level
                      ->orWhere('pk_spt_status', 'tidak_disokong') // PK-SPT level - tidak disokong
                      ->orWhere('pk_spt_status', 'tidak_lengkap'); // PK-SPT level - tidak lengkap
            })
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get applications that have generated Surat Keputusan (approved applications)
        $approved_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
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

        return view('app.skl.permohonan', [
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

    public function senarai(Request $request)
    {
        $user_id = Auth::id();

        \Log::info('Senarai Method Called', [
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
            $skl_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
                ->where('skl_id', $request->skl_id)
                ->whereNotNull('submitted_at') // Only submitted applications
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            \Log::info('SKL Senarai Debug', [
                'skl_id' => $request->skl_id,
                'selected_skl' => $selected_skl->toArray(),
                'applications_count' => $skl_applications->count()
            ]);

            return view('app.skl.senarai-permohonan', [
                'skl_applications' => $skl_applications,
                'selected_skl' => $selected_skl,
            ]);
        } else {
            // OLD: Show all applications
            $all_applications = PermohonanPerolehanVeselSkl::where('user_id', $user_id)
                ->whereNotNull('submitted_at') // Only submitted applications
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('app.skl.senarai-permohonan', [
                'all_applications' => $all_applications,
            ]);
        }
    }

    public function getSklVessels($sklId)
    {
        try {
            $skl = Skl::findOrFail($sklId);

            // Verify the SKL belongs to the authenticated user
            if ($skl->user_id != Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Get vessels under this SKL from vessels table
            $vessels = \App\Models\Vessel::where('skl_id', $sklId)
                ->get()
                ->map(function($vessel) use ($skl) {
                    return [
                        'id' => $vessel->id,
                        'no_pendaftaran' => $vessel->no_pendaftaran ?? '-',
                        'keluasan_projek' => $skl->keluasan ?? 0, // Use SKL's keluasan as project area
                    ];
                });

            // Add dummy data if no vessels exist (for testing)
            if ($vessels->isEmpty()) {
                $vessels = collect([
                    [
                        'id' => 'dummy-1',
                        'no_pendaftaran' => 'PKFA 9581',
                        'keluasan_projek' => $skl->keluasan ?? 6100,
                    ],
                    [
                        'id' => 'dummy-2',
                        'no_pendaftaran' => 'KLN 2441-U',
                        'keluasan_projek' => $skl->keluasan ?? 6100,
                    ],
                ]);
            }

            return response()->json([
                'success' => true,
                'vessels' => $vessels
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat mendapatkan data vesel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function addVessel(Request $request)
    {
        try {
            $request->validate([
                'skl_id' => 'required|uuid|exists:skl,id',
                'no_pendaftaran' => 'required|string|max:255',
                'keluasan_projek' => 'required|numeric|min:0'
            ]);

            $skl = Skl::findOrFail($request->skl_id);
            
            // Verify the SKL belongs to the authenticated user
            if ($skl->user_id != Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Check if quota is available
            if ($skl->isQuotaFull()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuota vesel untuk lesen SKL ini telah penuh.'
                ]);
            }

            // Check if vessel registration number already exists for this SKL
            $existingVessel = $skl->vessels()->where('no_pendaftaran', $request->no_pendaftaran)->first();
            if ($existingVessel) {
                return response()->json([
                    'success' => false,
                    'message' => 'No. pendaftaran vesel ini sudah wujud untuk lesen SKL ini.'
                ]);
            }

            // Create new vessel record
            $vessel = new \App\Models\Vessel();
            $vessel->skl_id = $request->skl_id;
            $vessel->no_pendaftaran = $request->no_pendaftaran;
            $vessel->keluasan_projek = $request->keluasan_projek;
            $vessel->user_id = Auth::id();
            $vessel->save();

            return response()->json([
                'success' => true,
                'message' => 'Vesel berjaya ditambah.',
                'vessel' => $vessel
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat menambah vesel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function removeVessel($vesselId)
    {
        try {
            $vessel = \App\Models\Vessel::findOrFail($vesselId);
            
            // Verify the vessel belongs to the authenticated user
            if ($vessel->user_id != Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $vessel->delete();

            return response()->json([
                'success' => true,
                'message' => 'Vesel berjaya dipadam.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat memadam vesel: ' . $e->getMessage()
            ], 500);
        }
    }

    public function create(Request $request)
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

        // Get user's SKL licenses
        $user_skl_licenses = Skl::where('user_id', Auth::id())
            ->active()
            ->with('vessels')
            ->get();

        // Get selected or latest SKL for pre-filling form
        $selected_skl = null;
        if ($request->has('skl_id') && $request->skl_id) {
            $selected_skl = Skl::where('id', $request->skl_id)
                ->where('user_id', Auth::id())
                ->first();
        } elseif ($user_skl_licenses->count() > 0) {
            // Use the latest SKL if no specific one is selected
            $selected_skl = $user_skl_licenses->sortByDesc('created_at')->first();
        }

        // Prepare SKL profile data in the same format as permohonan method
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

        // Get engine brands and types from database with no duplicates
        $engine_brands = DB::table('enjin')
            ->select('jenama')
            ->distinct()
            ->whereNotNull('jenama')
            ->where('jenama', '!=', '')
            ->orderBy('jenama')
            ->get();

        // Engine types are predefined, not from database
        $engine_types = [
            ['value' => 'enjin_dalam', 'label' => 'Enjin Dalam (Zon C2/C3)'],
            ['value' => 'enjin_sangkut', 'label' => 'Enjin Sangkut (Zon A)'],
            ['value' => 'tanpa_enjin', 'label' => 'Tanpa Enjin (Sampan)']
        ];

        return view('app.skl.create', [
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
            // User profile data
            'user' => $user,
            'user_profile' => $user_profile,
            'company_profile' => $company_profile,
            'company_maklumat' => $company_maklumat,
            'company_pendaftaran' => $company_pendaftaran,
            // SKL data
            'user_skl_licenses' => $user_skl_licenses,
            'selected_skl' => $selected_skl,
            'skl_profile_data' => $skl_profile_data,
            // Engine data
            'engine_brands' => $engine_brands,
            'engine_types' => $engine_types,
        ]);
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // Get step parameter to determine which tab is being submitted
            $step = $request->input('step', 'maklumat_pemohon');
            
            // Basic validation for all steps
            $rules = [
                'jenis_pemilikan' => 'required|in:individu,syarikat',
            ];

            // Check quota blocking for existing SKL selection
            if ($step === 'maklumat_permohonan' && $request->has('selected_skl_id') && $request->selected_skl_id) {
                $selectedSkl = Skl::find($request->selected_skl_id);
                if ($selectedSkl && $selectedSkl->isQuotaFull()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kuota vesel untuk lesen SKL ini telah penuh. Sila pilih lesen SKL lain atau daftar lesen SKL baru.'
                    ], 422);
                }
            }

            // Step-specific validation
            if ($step === 'maklumat_pemohon') {
                if ($request->jenis_pemilikan === 'individu') {
                    $rules = array_merge($rules, [
                        'nama_pemilik_individu' => 'required|string|max:255',
                        'no_kad_pengenalan' => 'required|string|max:20',
                        'alamat_1' => 'required|string',
                        'alamat_2' => 'nullable|string',
                        'umur' => 'required|integer|min:18|max:100',
                        'jantina' => 'required|in:LELAKI,PEREMPUAN',
                        'telefon_bimbit' => 'required|string|max:20',
                        'telefon_pejabat' => 'nullable|string|max:20',
                        'poskod' => 'required|string|max:10',
                        'daerah' => 'required|string',
                        'negeri' => 'required|string',
                        'status_bumiputera' => 'required|in:ya,tidak',
                        'bangsa' => 'required|string',
                        'agama' => 'required|string',
                        'alamat_emel_individu' => 'required|email|max:255',
                    ]);
                } else {
                    $rules = array_merge($rules, [
                        'nama_pemilik_vesel_syarikat' => 'required|string|max:255',
                        'kategori_pemilikan' => 'required|in:pemilikan_tunggal,perkongsian,sdn_bhd,plt,individu,persatuan,koperasi',
                        'alamat_semasa_syarikat' => 'required|string',
                        'status_bumiputera_syarikat' => 'required|in:ya,tidak',
                        'no_telefon_bimbit_syarikat' => 'required|string|max:20',
                        'no_telefon_pejabat_syarikat' => 'required|string|max:20',
                        'poskod_syarikat' => 'required|string|max:10',
                        'no_faks_syarikat' => 'nullable|string|max:20',
                        'alamat_emel_pejabat_syarikat' => 'required|email|max:255',
                        'daerah_syarikat' => 'required|string',
                        'negeri_syarikat' => 'required|string',
                        
                        // Sijil Pendaftaran
                        'no_pendaftaran_perniagaan_syarikat' => 'nullable|string|max:50',
                        'tarikh_pendaftaran_syarikat' => 'nullable|date',
                        'tarikh_luput_pendaftaran' => 'nullable|date',
                        'status_perniagaan_semasa' => 'nullable|in:aktif,tidak_aktif',
                        
                        // Butiran Kewangan
                        'nama_bank' => 'nullable|string',
                        'penyata_untung_rugi' => 'nullable|string',
                        'aset_syarikat' => 'nullable|numeric|min:0',
                        'bulan_1' => 'nullable|string',
                        'penyata_akaun_1' => 'nullable|numeric|min:0',
                        'bulan_2' => 'nullable|string',
                        'penyata_akaun_2' => 'nullable|numeric|min:0',
                        'bulan_3' => 'nullable|string',
                        'penyata_akaun_3' => 'nullable|numeric|min:0',
                        'rekod_transaksi_bulanan' => 'nullable|in:aktif,tidak_aktif',
                    ]);
                }
            } elseif ($step === 'maklumat_permohonan') {
                // Validation for vessel details
                $rules = array_merge($rules, [
                    // Limbungan fields
                    'nama_limbungan' => 'nullable|string|max:255',
                    'daerah_limbungan' => 'nullable|string|max:255',
                    'negeri_limbungan' => 'nullable|string|max:255',
                    'alamat_limbungan' => 'nullable|string',
                    'poskod_limbungan' => 'nullable|string|max:10',
                    
                    // Butiran Projek & Vesel fields
                    'no_lesen_skl' => 'nullable|string|max:50',
                    'anggaran_kos_projek' => 'nullable|numeric|min:0',
                    'punca_kewangan' => 'nullable|in:pinjaman,sendiri,pinjaman_sendiri',
                    
                    // Vesel Bina Baru fields
                    'jenis_vesel' => 'nullable|string|max:100',
                    'jenis_kulit' => 'nullable|string|max:100',
                    'panjang_vesel' => 'nullable|numeric|min:0|max:15',
                    'lebar_vesel' => 'nullable|numeric|min:0',
                    'dalam_vesel' => 'nullable|numeric|min:0',
                    'muatan_vesel' => 'nullable|numeric|min:0|max:40',

                    // Maklumat Enjin fields
                    'jenama_enjin' => 'nullable|string|max:100',
                    'jenis_enjin' => 'nullable|string|max:100',
                    'model_enjin' => 'nullable|string|max:100',
                    'no_siri_enjin' => 'nullable|string|max:100',
                    'no_enjin' => 'nullable|string|max:100',
                    'kuasa_enjin' => 'nullable|numeric|min:0|max:250',
                    'kuasa_kuda' => 'nullable|numeric|min:0|max:250',
                    'tahun_dibuat_enjin' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
                ]);
            } elseif ($step === 'dokumen_permohonan') {
                // Validation for documents
                $rules = array_merge($rules, [
                    'dokumen_surat_pengesahan_pembinaan' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                    'dokumen_lesen_pendudukan_sementara' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                    'dokumen_lesen_skl' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                ]);
            } elseif ($step === 'perakuan') {
                // Validation for declaration
                $rules = array_merge($rules, [
                    'perakuan_agreement' => 'accepted',
                ]);
            }

            // Add custom validation for GRT based on jenis_ternakan
            if ($step === 'maklumat_permohonan') {
                $jenisSystemKulturLaut = $request->input('jenis_sistem_kultur_laut');
                $jenisTeranakan = $request->input('jenis_ternakan');
                $muatanVesel = $request->input('muatan_vesel');

                // Apply GRT validation for kerang and siput sudu (stricter limit)
                if (in_array($jenisTeranakan, ['kerang', 'siput sudu']) && $muatanVesel > 20.0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Muatan vesel tidak boleh melebihi 20.0 GRT untuk ternakan kerang dan siput sudu.'
                    ], 422);
                }

                // General GRT validation for all other vessel types
                if ($muatanVesel > 40.0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Muatan vesel tidak boleh melebihi 40.0 GRT.'
                    ], 422);
                }
            }

            $validated = $request->validate($rules);

            // Prepare data for storing
            $data = [
                'user_id' => (string) Auth::id(),
                'jenis_pemilikan' => $validated['jenis_pemilikan'],
                'status' => $request->input('status', 'draft'), // Allow status override

                // SKL ID from the form (hidden field: selected_skl_id)
                'skl_id' => $request->input('selected_skl_id') ?? null,
            ];

            // If final submission, add timestamp
            if ($request->input('status') === 'submitted') {
                $data['submitted_at'] = now();
            }

            // Add validated fields to data
            foreach ($validated as $key => $value) {
                if ($key !== 'jenis_pemilikan') {
                    $data[$key] = $value;
                }
            }
            
            // Handle file uploads for step 3
            if ($step === 'dokumen_permohonan') {
                $documentFields = ['dokumen_surat_pengesahan_pembinaan', 'dokumen_lesen_pendudukan_sementara', 'dokumen_lesen_skl'];
                
                \Log::info('Processing file uploads for step 3', [
                    'request_files' => $request->allFiles(),
                    'document_fields' => $documentFields
                ]);
                
                foreach ($documentFields as $field) {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        $filename = time() . '_' . str_replace('dokumen_', '', $field) . '.' . $file->getClientOriginalExtension();
                        $path = $file->storeAs('skl-documents', $filename, 'public');
                        $data[$field] = $path;
                        
                        \Log::info('File uploaded successfully', [
                            'field' => $field,
                            'filename' => $filename,
                            'path' => $path
                        ]);
                    } else {
                        \Log::info('No file found for field: ' . $field);
                    }
                }
            }

            // Handle JSON fields for syarikat
            if ($request->jenis_pemilikan === 'syarikat') {
                // Process Pemegang Saham
                if ($request->has('pemegang_saham') && is_array($request->pemegang_saham)) {
                    $pemegangSaham = [];
                    foreach ($request->pemegang_saham as $item) {
                        if (is_array($item) && !empty($item['nama']) && !empty($item['no_kad'])) {
                            $pemegangSaham[] = [
                                'nama' => $item['nama'],
                                'no_kad' => $item['no_kad'],
                                'peratus' => $item['peratus'] ?? null,
                            ];
                        }
                    }
                    if (!empty($pemegangSaham)) {
                        $data['pemegang_saham'] = $pemegangSaham;
                    }
                }

                // Process Pengarah Syarikat
                if ($request->has('pengarah_syarikat') && is_array($request->pengarah_syarikat)) {
                    $pengarahSyarikat = [];
                    foreach ($request->pengarah_syarikat as $item) {
                        if (is_array($item) && !empty($item['nama']) && !empty($item['no_kad'])) {
                            $pengarahSyarikat[] = [
                                'nama' => $item['nama'],
                                'no_kad' => $item['no_kad'],
                            ];
                        }
                    }
                    if (!empty($pengarahSyarikat)) {
                        $data['pengarah_syarikat'] = $pengarahSyarikat;
                    }
                }

                // Process Pemunya Benefisial
                if ($request->has('pemunya_benefisial') && is_array($request->pemunya_benefisial)) {
                    $pemunyaBenefisial = [];
                    foreach ($request->pemunya_benefisial as $item) {
                        if (is_array($item) && !empty($item['nama']) && !empty($item['no_kad'])) {
                            $pemunyaBenefisial[] = [
                                'nama' => $item['nama'],
                                'no_kad' => $item['no_kad'],
                            ];
                        }
                    }
                    if (!empty($pemunyaBenefisial)) {
                        $data['pemunya_benefisial'] = $pemunyaBenefisial;
                    }
                }

                // Process multiple banks
                if ($request->has('nama_bank')) {
                    if (is_array($request->nama_bank)) {
                        $data['nama_bank'] = array_filter($request->nama_bank);
                        $data['penyata_untung_rugi'] = array_filter($request->penyata_untung_rugi ?? []);
                    } elseif (is_string($request->nama_bank) && !empty($request->nama_bank)) {
                        $data['nama_bank'] = [$request->nama_bank];
                        $data['penyata_untung_rugi'] = [$request->penyata_untung_rugi ?? ''];
                    }
                }
            }

            // Check if application already exists for this user
            $application = PermohonanPerolehanVeselSkl::where('user_id', Auth::id())
                ->where('status', 'draft')
                ->first();

            if ($application) {
                // Update existing draft
                $application->update($data);
            } else {
                // Create new application
                $application = PermohonanPerolehanVeselSkl::create($data);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berjaya disimpan sebagai draf.',
                'application_id' => $application->application_id,
                'redirect' => route('skl.permohonan')
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            
            // Log the detailed error for debugging
            \Log::error('SKL Form Submission Error: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'request_data' => $request->all(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage(),
                'debug_info' => [
                    'line' => $e->getLine(),
                    'file' => basename($e->getFile())
                ]
            ], 500);
        }
    }

    public function submit(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            if ($application->status !== 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan ini tidak boleh dihantar.'
                ], 400);
            }

            // Check quota if using existing SKL
            if ($application->selected_skl_id) {
                $selectedSkl = Skl::find($application->selected_skl_id);
                if ($selectedSkl && $selectedSkl->isQuotaFull()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kuota vesel untuk lesen SKL ini telah penuh. Permohonan tidak dapat dihantar.'
                    ], 422);
                }
            }

            $application->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berjaya dihantar untuk semakan.',
                'redirect' => route('skl.permohonan')
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage()
            ], 500);
        }
    }

    // API Methods
    public function index(Request $request)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function show($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function showApplication($id)
    {
        try {
            $user = Auth::user();
            $application = PermohonanPerolehanVeselSkl::where('id', $id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            // Get user profile
            $user_profile = ProfileUsers::where('user_id', $user->id)->first();

            // Get company profile if syarikat
            $company_profile = null;
            $company_maklumat = null;
            $company_pendaftaran = null;

            if ($application->jenis_pemilikan === 'syarikat') {
                $company_profile = ProfileCompany::where('user_id', $user->id)->first();
                $company_maklumat = MaklumatSyarikat::where('user_id', $user->id)->first();
                if ($company_maklumat) {
                    $company_pendaftaran = PendaftaranPerniagaan::where('company_id', $company_maklumat->id)->first();
                }
            }

            // Determine if approved or rejected
            $isApproved = in_array($application->pk_spt_status, ['disokong', 'diluluskan']);
            $isRejected = in_array($application->pk_spt_status, ['tidak_disokong']);

            // Get current status
            $currentStatus = $application->status;

            return view('app.skl.show', compact(
                'application',
                'isApproved',
                'isRejected',
                'currentStatus',
                'user_profile',
                'company_profile',
                'company_maklumat',
                'company_pendaftaran'
            ));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            if ($application->status !== 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan ini tidak boleh dikemaskini.'
                ], 400);
            }

            // Use the same validation as store method
            $rules = ['jenis_pemilikan' => 'required|in:individu,syarikat'];
            // Add other validation rules here...

            $validated = $request->validate($rules);
            $application->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berjaya dikemaskini.',
                'data' => $application
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            if ($application->status !== 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Permohonan ini tidak boleh dipadam.'
                ], 400);
            }

            $application->delete();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan berjaya dipadam.'
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getAllApplications(Request $request)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function getApplicationsByStatus(Request $request, $status)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->byStatus($status)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function getUserApplications(Request $request, $userId)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    // FAD Review Methods
    public function fadSenaraiTindakan(Request $request)
    {
        // Get applications that are submitted and ready for FAD review
        $pending_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->whereIn('status', ['submitted'])
            ->whereNotNull('submitted_at')
            ->whereNull('reviewed_at') // Not yet reviewed by FAD
            ->orderBy('submitted_at', 'desc')
            ->paginate(10);

        // Get applications that have been approved by FAD and have Surat Keputusan available
        $approved_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('status', 'approved')
            ->whereNotNull('reviewed_at')
            ->whereNotNull('surat_keputusan_number')
            ->orderBy('surat_keputusan_generated_at', 'desc')
            ->paginate(10);

        return view('app.skl.fad-semakan.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function fadSemakanPermohonan(Request $request, $id)
    {
        // Get the specific application for FAD review
        $application = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('application_id', $id)
            ->where('status', 'submitted')
            ->whereNotNull('submitted_at')
            ->whereNull('reviewed_at')
            ->firstOrFail();

        return view('app.skl.fad-semakan.semakan', compact('application'));
    }

    public function fadUpdateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'status' => 'required|in:approved,rejected',
                'review_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'reviewed_by' => Auth::id(),
                'review_notes' => $validated['review_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set reviewed_at yet
                $message = 'Ulasan FAD berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['status'] = $validated['status'];
                $updateData['reviewed_at'] = now();
                
                if ($validated['status'] === 'approved') {
                    $message = 'Permohonan berjaya diluluskan oleh FAD.';
                } else {
                    $message = 'Permohonan ditolak oleh FAD.';
                }
            }

            $application->update($updateData);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (Exception $e) {
            \Log::error('Error updating FAD application status', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage()
            ], 500);
        }
    }

    public function appealApplication(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->whereIn('pk_spt_status', ['tidak_disokong', 'tidak_diluluskan'])
                ->whereNotNull('pk_spt_reviewed_at')
                ->first();

            if (!$application) {
                return redirect()->back()->with('error', 'Permohonan tidak dijumpai atau tidak layak untuk rayuan.');
            }

            // Check if already appealed
            if ($application->appeal_status) {
                return redirect()->back()->with('warning', 'Rayuan telah dikemukakan untuk permohonan ini.');
            }

            // Mark as appealed and reset workflow back to FAD for review
            $application->update([
                'appeal_status' => 'pending',
                'appeal_submitted_at' => now(),
                'appeal_notes' => 'Rayuan dikemukakan oleh pemohon selepas keputusan PK-SPT.',
                
                // Reset all statuses back to pending for re-review
                'status' => 'pending',
                'fad_status' => null,
                'fad_reviewed_at' => null,
                'fad_notes' => null,
                'kdp_status' => null,
                'kdp_reviewed_at' => null,
                'kdp_notes' => null,
                'ppw_status' => null,
                'ppw_reviewed_at' => null,
                'ppw_notes' => null,
                'kcspt_status' => null,
                'kcspt_reviewed_at' => null,
                'kcspt_notes' => null,
                'ppn_jpls_status' => null,
                'ppn_jpls_reviewed_at' => null,
                'ppn_jpls_notes' => null,
                'ppl_status' => null,
                'ppl_reviewed_at' => null,
                'ppl_notes' => null,
                'kcl_status' => null,
                'kcl_reviewed_at' => null,
                'kcl_notes' => null,
                
                // Keep PK-SPT decision for reference but mark as appealed
                'pk_spt_appeal_original_status' => $application->pk_spt_status,
                'pk_spt_appeal_original_notes' => $application->pk_spt_notes,
                'pk_spt_status' => null,
                'pk_spt_reviewed_at' => null,
                'pk_spt_notes' => 'Rayuan dikemukakan. Status asal: ' . $application->pk_spt_status,
            ]);

            // Log the appeal
            \Log::info('Application appeal submitted', [
                'application_id' => $id,
                'user_id' => auth()->id(),
                'original_pk_spt_status' => $application->pk_spt_status,
                'appeal_submitted_at' => now()
            ]);

            // Send notifications to all review levels about the appeal
            // This will restart the workflow from FAD
            
            return redirect()->back()->with('success', 'Rayuan telah berjaya dikemukakan. Permohonan akan dikaji semula bermula dari peringkat FAD.');

        } catch (Exception $e) {
            \Log::error('Appeal application error', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->back()->with('error', 'Ralat berlaku semasa mengemukakan rayuan: ' . $e->getMessage());
        }
    }

    public function viewStatus($id)
    {
        try {
            // Get the application with PK-SPT decision and Surat Keputusan
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', auth()->id()) // Ensure user can only view their own applications
                ->whereIn('pk_spt_status', ['disokong', 'tidak_disokong', 'diluluskan', 'tidak_diluluskan'])
                ->whereNotNull('pk_spt_reviewed_at')
                ->whereNotNull('surat_keputusan_number')
                ->first();

            if (!$application) {
                return redirect()->route('skl.permohonan')->with('error', 'Permohonan tidak dijumpai atau belum mempunyai keputusan.');
            }

            // Get current status
            $currentStatus = $application->current_status;
            
            // Determine if approved or rejected
            $isApproved = in_array($application->pk_spt_status, ['disokong', 'diluluskan']);
            
            return view('app.skl.status', compact('application', 'currentStatus', 'isApproved'));

        } catch (Exception $e) {
            \Log::error('View application status error', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->route('skl.permohonan')->with('error', 'Ralat berlaku: ' . $e->getMessage());
        }
    }

    public function appealForm($id)
    {
        try {
            // Get the application that can be appealed
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', auth()->id()) // Ensure user can only appeal their own applications
                ->whereIn('pk_spt_status', ['tidak_disokong', 'tidak_diluluskan'])
                ->whereNotNull('pk_spt_reviewed_at')
                ->whereNotNull('surat_keputusan_number')
                ->first();

            if (!$application) {
                return redirect()->route('skl.permohonan')->with('error', 'Permohonan tidak dijumpai atau tidak layak untuk rayuan.');
            }

            // Check if already appealed
            if ($application->appeal_status) {
                return redirect()->route('skl.permohonan')->with('warning', 'Rayuan telah dikemukakan untuk permohonan ini.');
            }

            return view('app.skl.appeal-form', compact('application'));

        } catch (Exception $e) {
            \Log::error('Appeal form error', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->route('skl.permohonan')->with('error', 'Ralat berlaku: ' . $e->getMessage());
        }
    }

    public function submitAppeal(Request $request, $id)
    {
        try {
            // Validate the appeal form
            $request->validate([
                'appeal_justification' => 'required|string|min:50',
                'supporting_documents.*' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240' // 10MB max
            ]);

            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('user_id', auth()->id())
                ->whereIn('pk_spt_status', ['tidak_disokong', 'tidak_diluluskan'])
                ->whereNotNull('pk_spt_reviewed_at')
                ->first();

            if (!$application) {
                return redirect()->route('skl.permohonan')->with('error', 'Permohonan tidak dijumpai atau tidak layak untuk rayuan.');
            }

            // Check if already appealed
            if ($application->appeal_status) {
                return redirect()->route('skl.permohonan')->with('warning', 'Rayuan telah dikemukakan untuk permohonan ini.');
            }

            // Handle file uploads
            $uploadedFiles = [];
            if ($request->hasFile('supporting_documents')) {
                foreach ($request->file('supporting_documents') as $file) {
                    if ($file->isValid()) {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $path = $file->storeAs('appeals/' . $id, $filename, 'public');
                        $uploadedFiles[] = $path;
                    }
                }
            }

            // Update application with appeal details and reset workflow
            $application->update([
                'appeal_status' => 'pending',
                'appeal_submitted_at' => now(),
                'appeal_justification' => $request->appeal_justification,
                'appeal_documents' => json_encode($uploadedFiles),
                
                // Reset all statuses back to under_review for re-review
                'status' => 'under_review', // This makes it appear in FA queue
                'reviewed_at' => null, // Reset main FAD review timestamp
                'review_notes' => null, // Reset main FAD review notes
                'reviewed_by' => null, // Reset main FAD reviewer
                'fad_status' => null,
                'fad_reviewed_at' => null,
                'fad_notes' => null,
                'kdp_status' => null,
                'kdp_reviewed_at' => null,
                'kdp_notes' => null,
                'ppw_status' => null,
                'ppw_reviewed_at' => null,
                'ppw_notes' => null,
                'kcspt_status' => null,
                'kcspt_reviewed_at' => null,
                'kcspt_notes' => null,
                'ppn_jpls_status' => null,
                'ppn_jpls_reviewed_at' => null,
                'ppn_jpls_notes' => null,
                'ppl_status' => null,
                'ppl_reviewed_at' => null,
                'ppl_notes' => null,
                'kcl_status' => null,
                'kcl_reviewed_at' => null,
                'kcl_notes' => null,
                
                // Keep original PK-SPT decision for reference
                'pk_spt_appeal_original_status' => $application->pk_spt_status,
                'pk_spt_appeal_original_notes' => $application->pk_spt_notes,
                'pk_spt_status' => null,
                'pk_spt_reviewed_at' => null,
                'pk_spt_notes' => null,
            ]);

            // Log the appeal submission
            \Log::info('Appeal submitted with form data', [
                'application_id' => $id,
                'user_id' => auth()->id(),
                'justification_length' => strlen($request->appeal_justification),
                'documents_count' => count($uploadedFiles),
                'original_pk_spt_status' => $application->pk_spt_appeal_original_status,
                'appeal_submitted_at' => now()
            ]);

            return redirect()->route('skl.permohonan')->with('success', 'Rayuan telah berjaya dikemukakan. Permohonan akan dikaji semula bermula dari peringkat FAD.');

        } catch (Exception $e) {
            \Log::error('Submit appeal error', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar rayuan: ' . $e->getMessage());
        }
    }

    /**
     * API endpoint to check license quota
     */
    public function checkLicenseQuota($no_lesen)
    {
        try {
            // Get license info from lesen table
            $license = DB::table('lesen')
                ->select('no_lesen', 'status_lesen')
                ->where('no_lesen', $no_lesen)
                ->first();

            if (!$license) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesen tidak dijumpai'
                ]);
            }

            // Get vessel count for this license
            $vessel_count = DB::table('lesen')
                ->where('no_lesen', $no_lesen)
                ->whereNotNull('no_pendaftaran')
                ->count();

            // Get vessel details - only show Bil and No Pendaftaran
            $vessels = DB::table('lesen')
                ->select('no_pendaftaran', 'created_at')
                ->where('no_lesen', $no_lesen)
                ->whereNotNull('no_pendaftaran')
                ->get();

            $max_quota = 5; // Dummy value since kuota_maksimum field doesn't exist in lesen table
            $remaining = $max_quota - $vessel_count;

            return response()->json([
                'success' => true,
                'quota' => [
                    'used' => $vessel_count,
                    'total' => $max_quota,
                    'remaining' => $remaining,
                    'status' => $license->status_lesen ?? 'Aktif'
                ],
                'vessels' => $vessels
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat sistem: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API endpoint to get detailed license quota information
     */
    public function getLicenseQuotaDetails($no_lesen)
    {
        try {
            // Get license info
            $license = DB::table('lesen')
                ->select('no_lesen', 'status_lesen', 'tarikh_keluar', 'tarikh_tamat')
                ->where('no_lesen', $no_lesen)
                ->first();

            if (!$license) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lesen tidak dijumpai'
                ]);
            }

            // Get all vessels for this license - only show Bil and No Pendaftaran
            $vessels = DB::table('lesen')
                ->select('no_pendaftaran', 'created_at')
                ->where('no_lesen', $no_lesen)
                ->whereNotNull('no_pendaftaran')
                ->orderBy('created_at', 'desc')
                ->get();

            $vessel_count = $vessels->count();
            $max_quota = 5; // Dummy value since kuota_maksimum field doesn't exist in lesen table
            $remaining = $max_quota - $vessel_count;

            return response()->json([
                'success' => true,
                'license' => [
                    'no_lesen' => $license->no_lesen,
                    'status' => $license->status_lesen ?? 'Aktif',
                    'tarikh_keluar' => $license->tarikh_keluar ? date('d/m/Y', strtotime($license->tarikh_keluar)) : null,
                    'tarikh_tamat' => $license->tarikh_tamat ? date('d/m/Y', strtotime($license->tarikh_tamat)) : null,
                ],
                'quota' => [
                    'used' => $vessel_count,
                    'total' => $max_quota,
                    'remaining' => $remaining
                ],
                'vessels' => $vessels
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat sistem: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create new SKL license
     */
    public function createSkl(Request $request)
    {
        try {
            $validated = $request->validate([
                'no_lesen_skl' => 'required|string|unique:skl,no_lesen_skl',
                'keluasan' => 'required|numeric|min:0',
                'jenis_sistem_kultur_laut' => 'required|string',
                'jenis_ternakan' => 'required|string',
                'tarikh_keluar' => 'required|date',
                'tarikh_tamat' => 'required|date|after:tarikh_keluar',
                'lokasi' => 'required|string',
                'sijil_skl' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240'
            ]);

            $validated['user_id'] = auth()->id();
            $validated['created_by'] = auth()->id();
            $validated['status_lesen'] = 'aktif';
            $validated['kuota_maksimum'] = 3; // Default quota

            // Handle file upload
            if ($request->hasFile('sijil_skl')) {
                $file = $request->file('sijil_skl');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('skl/sijil', $filename, 'public');
                $validated['sijil_skl'] = $path;
            }

            $skl = Skl::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'SKL license created successfully',
                'skl' => $skl
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add vessel to SKL license
     */
    public function addVesselToSkl(Request $request)
    {
        try {
            $validated = $request->validate([
                'skl_id' => 'required|exists:skl,id',
                'vessel_no' => 'required|string|unique:vessels,vessel_no',
                'area' => 'required|numeric|min:0'
            ]);

            // Check if SKL belongs to current user
            $skl = Skl::where('id', $validated['skl_id'])
                     ->where('user_id', auth()->id())
                     ->first();

            if (!$skl) {
                return response()->json([
                    'success' => false,
                    'message' => 'SKL license not found or access denied'
                ], 404);
            }

            // Check quota
            if ($skl->isQuotaFull()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuota vesel untuk lesen SKL ini telah penuh'
                ], 400);
            }

            // Create vessel (assuming Vessel model exists)
            $vesselData = [
                'user_id' => auth()->id(),
                'skl_id' => $skl->id,
                'vessel_no' => $validated['vessel_no'],
                'zone' => null, // Set default or get from request
                'entity_id' => auth()->user()->entity_id ?? null,
                'created_by' => auth()->id(),
                'is_active' => true
            ];

            // Note: You may need to adjust this based on your actual vessels table structure
            $vessel = DB::table('vessels')->insert($vesselData);

            return response()->json([
                'success' => true,
                'message' => 'Vessel added successfully',
                'remaining_quota' => $skl->getRemainingQuota() - 1
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ralat sistem: ' . $e->getMessage()
            ], 500);
        }
    }
}
