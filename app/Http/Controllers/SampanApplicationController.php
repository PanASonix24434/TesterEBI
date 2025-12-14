<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ApplicationSampan;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Enums\SampanApplication\ApplicationStatus;
use App\Mail\SampanApplicationEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\ApplicationSampanPaymentReceiptItem; // Updated model name
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\ApplicationSampanLog as ApplicationLog; // Updated model name
use App\Models\ApplicationSampanLpi;
use App\Models\ApplicationSampanLpiPeralatan;

class SampanApplicationController extends Controller
{
    public function application_form()
    {
        return view('app.sampan_application.applicant.application_form');
    }

    public function store_application_form(Request $request)
    {
        $isBaru = $request->hasFile('resit_pembelian_enjin') && $request->hasFile('resit_pembelian_bot');
        $isTerpakai = $request->hasFile('dokumen_jual_beli');
    
        if (!$isBaru && !$isTerpakai) {
            return redirect()->back()->with('sa_error', 'Sila pilih salah satu tab dan isikan medan yang diperlukan.');
        }
    
        $rules = [];
        if ($isBaru) {
            $rules = [
                'resit_pembelian_enjin' => 'required|file|mimes:pdf,jpg,jpeg,png',
                'resit_pembelian_bot' => 'required|file|mimes:pdf,jpg,jpeg,png',
                'nama_limbungan' => 'required|string',
            ];
        } elseif ($isTerpakai) {
            $rules = [
                'dokumen_jual_beli' => 'required|file|mimes:pdf,jpg,jpeg,png',
                'nombor_vesel_terpakai' => 'required|string',
            ];
        }
    
        $rules = array_merge($rules, [
            'panjang' => 'nullable|string',
            'lebar' => 'nullable|string',
            'dalam' => 'nullable|string',
            'tanan' => 'nullable|string',
            'jenama' => 'nullable|string',
            'model' => 'nullable|string',
            'kuasa_kuda' => 'nullable|string',
            'no_enjin' => 'nullable|string',
            'turbo' => 'nullable|string',
            'keadaan_enjin' => 'nullable|string',
            'penandaan_pev' => 'nullable|string',
            'no_pev' => 'nullable|string',
            'tangki_minyak_unit' => 'nullable|string',
            'tangki_minyak_liter' => 'nullable|string',
            'generator_kk' => 'nullable|string',
            'generator_kw' => 'nullable|string',
        ]);
    
        $validator = Validator::make($request->all(), $rules);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        $validated = $validator->validated();
    
        DB::beginTransaction();
        try {
            $app = new ApplicationSampan();
    
            if ($isBaru) {
                if ($request->hasFile('resit_pembelian_enjin')) {
                    $path = $request->file('resit_pembelian_enjin')->store('public/permohonan_sampan');
                    $app->resit_pembelian_enjin = $path;
                }
    
                if ($request->hasFile('resit_pembelian_bot')) {
                    $path = $request->file('resit_pembelian_bot')->store('public/permohonan_sampan');
                    $app->resit_pembelian_bot = $path;
                }
    
                $app->nama_limbungan = $validated['nama_limbungan'];
            }
    
            if ($isTerpakai) {
                if ($request->hasFile('dokumen_jual_beli')) {
                    $path = $request->file('dokumen_jual_beli')->store('public/permohonan_sampan');
                    $app->dokumen_jual_beli = $path;
                }
    
                $app->nombor_vesel_terpakai = $validated['nombor_vesel_terpakai'];
            }
    
            $app->panjang = $validated['panjang'] ?? null;
            $app->lebar = $validated['lebar'] ?? null;
            $app->dalam = $validated['dalam'] ?? null;
            $app->tanan = $validated['tanan'] ?? null;
    
            $app->jenama = $validated['jenama'] ?? null;
            $app->model = $validated['model'] ?? null;
            $app->kuasa_kuda = $validated['kuasa_kuda'] ?? null;
            $app->no_enjin = $validated['no_enjin'] ?? null;
            $app->turbo = $validated['turbo'] ?? null;
            $app->keadaan_enjin = $validated['keadaan_enjin'] ?? null;
            $app->penandaan_pev = $validated['penandaan_pev'] ?? null;
            $app->no_pev = $validated['no_pev'] ?? null;
            $app->tangki_minyak_unit = $validated['tangki_minyak_unit'] ?? null;
            $app->tangki_minyak_liter = $validated['tangki_minyak_liter'] ?? null;
            $app->generator_kk = $validated['generator_kk'] ?? null;
            $app->generator_kw = $validated['generator_kw'] ?? null;
    
            $app->created_by = $request->user()->id ?? null;
            $app->updated_by = $request->user()->id ?? null;
    
            $app->save();

            // Create status log
            ApplicationLog::create([
                'application_id' => $app->id,
                'status' => ApplicationStatus::DIBUAT_PEMOHON,
                'created_by' => $request->user()->id ?? null,
            ]);
    
            DB::commit();
            return redirect()->route('sampan-application.index')->with('sa_success', 'Permohonan berjaya dihantar!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function review_comment(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));

        // Dummy fallback
        $application->no_fail_ga = 'GA123456';
        $application->ship_surveyor = 'Encik Ahmad Bin Ali';
        $application->surat_tempahan = 'Surat Tempahan #001';
        $application->cadangan_shipyard = 'ABC Ship Builders Sdn Bhd';

        return view('app.sampan_application.staff.fad.review_comment_document', [
            'application' => $application
        ]);
    }

    public function store_review_comment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'fad_approval' => 'required|in:0,1',
            'fad_comment' => 'nullable|string',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            $application->fad_approval = $request->fad_approval;
            $application->fad_comment = $request->fad_comment ?? null;
            $application->status = ApplicationStatus::DISEMAK_FAD; // your status 1
            
            // Create application log 
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::DISEMAK_FAD,
                'created_by' => $request->user()->id ?? null,
            ]);

            $application->updated_by = $request->user()->id ?? null;

            $application->save();
    
            DB::commit();
            return redirect()->route('sampan-application.fad.review_comment.index')->with('sa_success', 'Semakan dan ulasan berjaya disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to store sampan application FAD review comment.', [
                'error_message' => $e->getMessage(),
                'stack_trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'user_id' => $request->user()->id ?? null,
            ]);
            return redirect()->back()
                ->withInput()->with('sa_error', 'Error: ' . $e->getMessage());
        }
    }
    
    

    public function letter_of_undertaking(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.applicant.letter_of_undertaking', compact('application'));
    }

    public function store_letter_of_undertaking(Request $request)
    {
        //This method updates the applicant request lpi col to 1, and the status col to the enum of Pemeriksaan Pendaftaran Dimohon
        $validator = Validator::make($request->all(), [
            'akuan' => 'accepted',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Sila tandakan akuan sebelum menghantar.');
        }
    
        DB::beginTransaction();
        try {
            $id = $request->query('id');
    
            $application = ApplicationSampan::findOrFail($id);
    
            $application->applicant_request_lpi = 1;
            $application->status = ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON;

            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON,
                'created_by' => $request->user()->id ?? null,
            ]);

            $application->updated_by = $request->user()->id ?? null;

            // Reset appeal made field (for appeals)
            $application->appeal_made = 0;
    
            $application->save();
    
            DB::commit();
            return redirect()->route('sampan-application.index')->with('sa_success', 'Akujanji berjaya dihantar!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function lpi_date(Request $request)
    {
        $applicationId = $request->query('id'); // passed as ?id=xxx
        $application = ApplicationSampan::findOrFail($applicationId);

        return view('app.sampan_application.staff.fad.lpi_date', compact('application'));
    }

    public function store_lpi_date(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
            'lpi_date' => 'required|date|after_or_equal:today',
        ]);

        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
            $application->lpi_set_date = $request->lpi_date;
            $application->status = ApplicationStatus::TARIKH_LPI_DITETAPKAN;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::TARIKH_LPI_DITETAPKAN,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->save();

            DB::commit();
            return redirect()->route('sampan-application.fad.lpi_date.index')
                ->with('sa_success', 'Tarikh LPI berjaya ditetapkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    


    public function lpi_date_verification(Request $request)
    {
        $applicationId = $request->query('id'); // make sure you pass ?id=xxx in your link
        $application = ApplicationSampan::findOrFail($applicationId);

        // $fadUsers = User::where('role', 'FAD')->get(); // adapt role column if different
        $fadUsers = User::all();//Dummy, need to update to only retrieve that district's fad later

        return view('app.sampan_application.staff.fad_kdp.lpi_date_verification', compact('application', 'fadUsers'));
    }

    public function store_lpi_date_verification(Request $request)
    {
        $request->validate([
            'application_id'   => 'required|exists:application_sampans,id',
            'inspection_confirm_flag' => 'required|in:sah,pinda',
            'inspection_date_new' => 'nullable|date|after_or_equal:today',
            'inspection_time_new' => 'nullable',
            'lokasi_confirm_flag' => 'required|in:sah,pinda',
            'inspection_place_new' => 'nullable|string',
            'inspection_change_remarks' => 'required|string',
            'assigned_internal_fixed' => 'required|array|min:2',
            'assigned_internal_fixed.*.user_id' => 'required|exists:users,id',
            'assigned_internal_extra' => 'nullable|array',
            'assigned_external_extra' => 'nullable|array',
        ]);
    
        DB::beginTransaction();
    
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            // Handle date change
            if ($request->inspection_confirm_flag === 'pinda' && $request->inspection_date_new) {
                $dateTime = $request->inspection_date_new;
                if ($request->inspection_time_new) {
                    $dateTime .= ' ' . $request->inspection_time_new;
                }
                $application->lpi_set_date = $dateTime;
            }

            // Handle location change - store in fad_comment for now until migration is created
            if ($request->lokasi_confirm_flag === 'pinda' && $request->inspection_place_new) {
                $application->fad_comment = ($application->fad_comment ?? '') . ' | Lokasi: ' . $request->inspection_place_new;
            }

            // Store remarks in fad_comment for now
            if ($request->inspection_change_remarks) {
                $application->fad_comment = ($application->fad_comment ?? '') . ' | Ulasan: ' . $request->inspection_change_remarks;
            }

            // Assign first pegawai pemeriksa (for backward compatibility)
            if (isset($request->assigned_internal_fixed[0]['user_id'])) {
                $application->assigned_fad_id = $request->assigned_internal_fixed[0]['user_id'];
            }

            // TODO: Store other assigned officers in separate table if needed
            // For now, we just store the primary officer

            $application->status = ApplicationStatus::TARIKH_LPI_DISAHKAN;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::TARIKH_LPI_DISAHKAN,
                'created_by' => $request->user()->id ?? null,
            ]);            
    
            $application->save();
    
            DB::commit();
    
            return redirect()->route('sampan-application.fad_kdp.lpi_date_verification.index')->with('sa_success', 'Tarikh LPI dan Pegawai FAD berjaya disahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }
    


    public function lpi_form(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        $brands = ['Yanmar', 'Suzuki', 'Honda', 'Tohatsu', 'Mercury'];

        //Dummy data 
        $pangkalan = "Pangkalan ABC (Dummy)";
        $nama_pemilik = "Encik Blabla (Dummy)";
        $no_kp = "AB 123 (Dummy)";

        // Get existing LPI data if it exists
        $lpiData = ApplicationSampanLpi::where('application_id', $application->id)->first();

        
        // Get existing fishing equipment data if it exists
        $fishingEquipment = ApplicationSampanLpiPeralatan::where('application_id', $application->id)->get();

        // Fishing equipment groups (dummy data)
        $fishingEquipmentsGroup = [
            'PUKAT' => 'Pukat',
            'JARING' => 'Jaring',
            'PANCING' => 'Pancing',
            'PERANGKAP' => 'Perangkap',
            'LAIN_LAIN' => 'Lain-lain',
        ];

        return view('app.sampan_application.staff.fad_kdp.lpi_form_new', compact('application', 'lpiData', 'fishingEquipment', 'fishingEquipmentsGroup', 'brands', 'pangkalan', 'nama_pemilik', 'no_kp'));
    }

    public function store_lpi_form(Request $request, $id)
    {
         try {
            $validated = $request->validate([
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
                'status_cctv' => 'nullable|in:0,1',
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

            $application = ApplicationSampan::findOrFail($id);
            
            // Find existing LPI record or create new one
            $lpi = ApplicationSampanLpi::where('application_id', $application->id)->first();
            if (!$lpi) {
                $lpi = new ApplicationSampanLpi();
                $lpi->application_id = $application->id;
                $lpi->created_by = Auth::id();
            }
            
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
            $lpi->cctv_status = $validated['status_cctv'] ?? null;
            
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
            // Convert ketulinan_vesel string to boolean: 'asal' = 1, 'bukanasal' = 0
            if (isset($validated['ketulinan_vesel'])) {
                $lpi->vessel_purity = $validated['ketulinan_vesel'] === 'asal' ? 1 : 0;
            } else {
                $lpi->vessel_purity = null;
            }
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
                ApplicationSampanLpiPeralatan::where('application_id', $application->id)->delete();

                // Save new equipment items
                if (isset($validated['equipment_items']) && is_array($validated['equipment_items'])) {
                    foreach ($validated['equipment_items'] as $item) {
                        if (!empty($item['equipment_name'])) {
                            $equipment = new ApplicationSampanLpiPeralatan();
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
                ApplicationSampanLpiPeralatan::where('application_id', $application->id)->delete();
            }

            //Update status 
                
            // Update the main application status
            $application->status = ApplicationStatus::LAPORAN_LPI_DIISI;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::LAPORAN_LPI_DIISI,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->lpi_date = $validated['tarikh_pemeriksaan'] ?? now();
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    

            return response()->json(['success' => true, 'message' => 'Borang LPI berjaya disimpan']);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Ralat: ' . $e->getMessage()]);
        }
    }
    
    public function review_support(Request $request)
    {
        $application = ApplicationSampan::with('logs')->findOrFail($request->query('id'));
        return view('app.sampan_application.staff.kdp.review_support', compact('application'));
    }

    public function store_review_support(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'semakan' => 'required|in:1,0',
            'sokongan' => 'required|in:1,0',
            'ulasan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }

        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);

            $application->kdp_review = $request->semakan;
            $application->kdp_support = $request->sokongan;
            $application->kdp_comment = $request->ulasan ?? null;
            $application->review_support_date_kdp = now();
            $application->status = ApplicationStatus::DISEMAK_KDP;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::DISEMAK_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->updated_by = $request->user()->id ?? null;

            // Save the vesssel no only if the application is both reviewed and supported
            if($application->kdp_support && $application->kdp_review && $application->generated_vessel_no == null){
                // Generate unique vessel number: ABC1234
                do {
                    $letters = '';
                    $pool = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                    for ($i = 0; $i < 3; $i++) {
                        $letters .= $pool[random_int(0, strlen($pool) - 1)];
                    }

                    $numbers = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT); // 4-digit number
                    $vesselNo = $letters . $numbers;

                    $exists = ApplicationSampan::where('generated_vessel_no', $vesselNo)->exists();
                } while ($exists);

                $application->generated_vessel_no = $vesselNo;
            }
    


            $application->save();

            DB::commit();
            return redirect()->route('sampan-application.kdp.review_support.index')->with('sa_success', 'Semakan Sokongan berjaya disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }


    public function vessel_no_agreement(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.applicant.vessel_no_agreement', compact('application'));
    }

    public function store_vessel_no_agreement(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'persetujuan' => 'required|in:0,1',
            'akuan' => 'accepted',
        ]);
    
        if ($validator->fails()) {
            return redirect()->route('sampan-application.index')
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
            $application->applicant_agree_vessel_no = $request->persetujuan;
            $application->status = ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    
            DB::commit();
            return redirect()->route('sampan-application.index')->with('sa_success', 'Persetujuan nombor vesel telah dikemaskini.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }
    

    public function generate_decision_letter(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        $namaPemilik = 'Ali Bin Abu (Dummy)';
        $noKp = '900101-14-5678 (Dummy)';
        $namaPermohonan = 'Permohonan Lesen Sampan (Dummy)';
        $noRujukan = 'RUJ123456 (Dummy)';
        $tarikhPermohonan = \Carbon\Carbon::now();

        return view('app.sampan_application.staff.ppn.decision_letter', compact(
            'application',
            'noKp',
            'namaPermohonan',
            'noRujukan',
            'tarikhPermohonan'
        ));
    }

    public function store_decision_letter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'keputusan' => 'required|in:1,0,-1',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            $application->ppn_decision = $request->keputusan;
    
            if ($request->keputusan == 1) {
                // Generate random 6-digit pin number if approved
                $application->pin_number = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            }
            else{
                $application->pin_number = null;
            }
    
            $application->status = ApplicationStatus::KEPUTUSAN_PPN;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::KEPUTUSAN_PPN,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    
            DB::commit();
            return redirect()->back()->with('sa_success', 'Keputusan permohonan berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function print_decision_letter($id)
    {
        $application = ApplicationSampan::findOrFail($id);

        return view('mail.ppn_decision_letter', [
            'application' => $application
        ]);
    }

    public function send_decision_letter(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
        ]);
    
        $application = ApplicationSampan::findOrFail($request->application_id);
    
        if (is_null($application->ppn_decision)) {
            return redirect()->back()
                ->with('sa_error', 'Ralat: Keputusan permohonan belum ditetapkan.');
        }

        // Get the user who created this application
        $user = \App\Models\User::find($application->created_by);

        if (!$user || empty($user->email)) {
            return redirect()->back()
                ->with('sa_error', 'Ralat: Tiada emel pemohon dijumpai.');
        }

        // Send email
        Mail::to($user->email)->queue(new SampanApplicationEmail([
            'application' => $application,
        ]));

        $application->status = ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN,
                'created_by' => $request->user()->id ?? null,
            ]);            
        $application->save();
    
        return redirect()->route('sampan-application.ppn.decision_letter.index')->with('sa_success', 'Surat keputusan telah dihantar kepada pemohon.');
    }
    
    public function ssd_number(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        $namaPemilik = 'Ali Bin Abu (Dummy)';
        $noKp = '900101-14-5678 (Dummy)';
        $namaPermohonan = 'Permohonan Lesen Sampan (Dummy)';
        $noRujukan = 'RUJ123456 (Dummy)';
        $tarikhPermohonan = \Carbon\Carbon::now();

        return view('app.sampan_application.staff.kdp.ssd_number', compact(
            'application',
            'noKp',
            'namaPermohonan',
            'noRujukan',
            'tarikhPermohonan'
        ));
    }

    public function store_ssd_number(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'ssd_lesen' => 'required|string|max:255',
            'ssd_geran' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat SSD tidak lengkap atau tidak sah.');
        }

        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);

            $application->license_ssd_no = $request->ssd_lesen;
            $application->status = ApplicationStatus::NO_SSD_DISERAH_KDP;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::NO_SSD_DISERAH_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->grant_ssd_no = $request->ssd_geran;
            $application->updated_by = $request->user()->id ?? null;

            $application->save();

            DB::commit();
            return redirect()->route('sampan-application.kdp.ssd_number.index')->with('sa_success', 'Maklumat SSD berjaya disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }


    public function payment_receipt_no(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.staff.fad.payment_receipt_no', compact('application'));
    }

    public function store_payment_receipt_no(Request $request)
    {
        // Validate multi-receipt format
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'receipts' => 'required|array|min:1',
            'receipts.*.no' => 'required|string|max:255',
            'receipts.*.date' => 'required|date',
            'receipts.*.total' => 'required|numeric|min:0',
            'receipts.*.file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
            'receipts.*.items' => 'required|array|min:1',
            'receipts.*.items.*.desc' => 'required|string|max:255',
            'receipts.*.items.*.amount' => 'required|numeric|min:0|max:9999999999999.99',
        ]);
    
        if ($validator->fails()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Maklumat tidak lengkap atau tidak sah.',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        DB::beginTransaction();
    
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            // Store all receipts - using first receipt for main application fields
            $receipts = $request->input('receipts');
            $firstReceipt = $receipts[0];
            
            // Store the first receipt file
            if ($request->hasFile('receipts.0.file')) {
                $filePath = $request->file('receipts.0.file')->store('public/permohonan_sampan');
            } else {
                throw new \Exception('Fail resit pertama tidak ditemui.');
            }
    
            // Update Application record with first receipt info
            $application->payment_receipt_no = $firstReceipt['no'];
            $application->payment_receipt_path = $filePath;
            $application->status = ApplicationStatus::RESIT_BAYARAN_FAD;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::RESIT_BAYARAN_FAD,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    
            // Save all items from all receipts
            foreach ($receipts as $receiptIndex => $receipt) {
                // You can optionally store additional receipt files here if needed
                // For now, we combine all items from all receipts
                
                foreach ($receipt['items'] as $item) {
                    ApplicationSampanPaymentReceiptItem::create([
                        'id' => Str::uuid(),
                        'application_id' => $application->id,
                        'item_name' => strtoupper($item['desc']), // Uppercase as per frontend
                        'item_cost' => $item['amount'],
                    ]);
                }
            }
    
            DB::commit();
    
            // Return appropriate response based on request type
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Resit bayaran dan senarai item berjaya disimpan.'
                ]);
            }
    
            return redirect()->route('sampan-application.fad.payment_receipt_no.index')
                ->with('sa_success', 'Resit bayaran dan senarai item berjaya disimpan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'Ralat: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function payment_verification(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.staff.kdp.payment_verification', compact('application'));
    }

    public function store_payment_verification(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
            'support_review_flag' => 'required|in:0,1',
            'payment_confirmation' => 'required_if:support_review_flag,1|nullable|in:0,1',
            'support_remarks' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $application = \App\Models\ApplicationSampan::findOrFail($request->application_id);

            // Store review and payment confirmation status
            $application->payment_receipt_complete_status = $request->support_review_flag;
            
            // Store remarks in kdp_comment (temporarily until we add dedicated columns)
            $remarks = $request->support_remarks;
            
            // Append payment confirmation status to remarks if review is complete
            if ($request->support_review_flag == 1 && $request->has('payment_confirmation')) {
                $confirmationText = $request->payment_confirmation == 1 ? 'Sah' : 'Tidak Sah';
                $remarks = "Pengesahan: {$confirmationText} | " . $remarks;
            }
            
            $application->kdp_comment = $remarks;
            $application->updated_by = $request->user()->id ?? null;
            $application->status = ApplicationStatus::BAYARAN_DISAHKAN_KDP;
            
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::BAYARAN_DISAHKAN_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);            
            
            $application->save();

            DB::commit();

            return redirect()->route('sampan-application.kdp.payment_verification.index')
                ->with('sa_success', 'Pengesahan bayaran berjaya disimpan!');
                
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }


    public function card_print(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        $nomborPin = '12345';
        $permohonanId = $application->id ?? 'AV12313213';
        return view('app.sampan_application.staff.kdp.card_print', compact('application', 'nomborPin', 'permohonanId'));
    }

    public function check_pin(Request $request)
    {
        $request->validate([
            'permohonan_id' => 'required|exists:application_sampans,id',
            'pin' => 'required|string',
        ]);
    
        $application = ApplicationSampan::findOrFail($request->permohonan_id);
    
        if ($application->pin_number === $request->pin) {
            return response()->json(['status' => 'success'], 200);
        }
    
        return response()->json(['status' => 'unauthorized'], 401);
    }

    public function print_card(Request $request, $id)
    {
        $application = ApplicationSampan::findOrFail($id);

        // $application->status < ApplicationStatus::KAD_DICETAK_KDP ? $application->status = ApplicationStatus::KAD_DICETAK_KDP : '';
        
        if ($application->status < ApplicationStatus::KAD_DICETAK_KDP) {
            $application->status = ApplicationStatus::KAD_DICETAK_KDP;

            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::KAD_DICETAK_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);
}
        $application->save(); // ✅ persist to DB
        
        return view('app.sampan_application.print_templates.kdp_print_card', [
            'application' => $application,
        ]);
    }

    
    public function save_card_print_ssd(Request $request)
    {
        $request->validate([
            'permohonan_id' => 'required|exists:application_sampans,id',
            'new_ssd_no' => 'required|string',
        ]);
    
        $application = ApplicationSampan::findOrFail($request->permohonan_id);
        $application->new_ssd_license_no = $request->new_ssd_no;
        $application->status < ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP ? $application->status = ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP : '';
        if($application->status < ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP) {
            $application->status = ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);
        }
        $application->save();
    
        return response()->json(['message' => 'SSD saved'], 200);
    }
    
    public function finish_application(Request $request)
    {
        $request->validate([
            'permohonan_id' => 'required|exists:application_sampans,id',
        ]);
    
        $application = ApplicationSampan::findOrFail($request->permohonan_id);
        // Add any extra status update logic here if needed
        $application->status = ApplicationStatus::PERMOHONAN_SELESAI;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::PERMOHONAN_SELESAI,
                'created_by' => $request->user()->id ?? null,
            ]);
        $application->save();
    
        return redirect()->route('sampan-application.kdp.card_print.index')->with('sa_success', 'Permohonan ditanda selesai!');
    }

    /**
     * Save license print record
     */
    public function save_license_print_record(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
            'serial_no' => 'required|string|max:255',
            'result' => 'required|in:lulus,rosak',
            'defect_reason' => 'nullable|required_if:result,rosak|string|max:255',
            'defect_note' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $record = \App\Models\LicensePrintRecord::create([
                'id' => \Illuminate\Support\Str::uuid(),
                'application_id' => $request->application_id,
                'serial_no' => $request->serial_no,
                'result' => $request->result,
                'defect_reason' => $request->defect_reason,
                'defect_note' => $request->defect_note,
                'created_by' => $request->user()->id ?? null,
            ]);

            // If result is "lulus", update the application with the serial number
            if ($request->result === 'lulus') {
                $application = ApplicationSampan::findOrFail($request->application_id);
                $application->license_ssd_no = $request->serial_no;
                $application->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rekod cetakan berjaya disimpan.',
                'record' => $record
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Ralat menyimpan rekod: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get license print history
     */
    public function get_license_print_history(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
        ]);

        $records = \App\Models\LicensePrintRecord::where('application_id', $request->application_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'records' => $records
        ], 200);
    }

    
    public function appeal(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));

        if ($application->ppn_decision !== 0
        ) {
            abort(403, 'Rayuan tidak dibenarkan untuk permohonan ini.');
        }

        return view('app.sampan_application.applicant.appeal', compact('application'));
    }

    public function store_appeal(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));

        //Commented as multiple appeals can be made (if the lpi is invalid)
        // Optional: Prevent duplicate appeals
        // if ($application->appeal_made) {
        //     return redirect()->back()->with('sa_error', 'Rayuan telah dibuat sebelum ini.');
        // }

        $application->status = ApplicationStatus::RAYUAN_DIBUAT_PEMOHON;
        ApplicationLog::create([
            'application_id' => $application->id,
            'status' => ApplicationStatus::RAYUAN_DIBUAT_PEMOHON,
            'created_by' => $request->user()->id ?? null,
        ]);
        $application->appeal_made = true;

        // Clear PPL fields
        $application->ppl_review = null;
        $application->ppl_support = null;
        $application->ppl_comment = null;

        // Clear KCL fields
        $application->kcl_review = null;
        $application->kcl_support = null;
        $application->kcl_comment = null;

        // Clear PKSPT field
        $application->pkspt_decision = null;

        $application->save();
        
        return redirect()
            ->route('sampan-application.index')
            ->with('sa_success', 'Rayuan telah dihantar.');
    }

    public function ppl_review_support(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.staff.ppl.review_support', compact('application'));
    }

    public function store_ppl_review_support(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'semakan' => 'required|in:1,0',
            'sokongan' => 'required|in:1,0',
            'ulasan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }

        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);

            $application->ppl_review = $request->semakan;
            $application->ppl_support = $request->sokongan;
            $application->ppl_comment = $request->ulasan ?? null;
            $application->status = ApplicationStatus::RAYUAN_DISEMAK_PPL;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::RAYUAN_DISEMAK_PPL,
                'created_by' => $request->user()->id ?? null,
            ]);
            $application->updated_by = $request->user()->id ?? null;

            $application->save();

            DB::commit();
            return redirect()->route('sampan-application.ppl.review_support.index')->with('sa_success', 'Semakan Sokongan berjaya disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }



    public function kcl_review_support(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.staff.kcl.review_support', compact('application'));
    }

    public function store_kcl_review_support(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'semakan' => 'required|in:1,0',
            'sokongan' => 'required|in:1,0',
            'ulasan' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }

        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);

            $application->kcl_review = $request->semakan;
            $application->kcl_support = $request->sokongan;
            $application->kcl_comment = $request->ulasan ?? null;
            $application->status = ApplicationStatus::RAYUAN_DISEMAK_KCL;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::RAYUAN_DISEMAK_KCL,
                'created_by' => $request->user()->id ?? null,
            ]);
            $application->updated_by = $request->user()->id ?? null;

            $application->save();

            DB::commit();
            return redirect()->route('sampan-application.kcl.review_support.index')->with('sa_success', 'Semakan Sokongan berjaya disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }

    public function pkspt_decision_letter(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
    
        $namaPemilik = $application->applicant->name ?? '-';
        $noKp = $application->applicant->ic_number ?? '-';
        $namaPermohonan = 'Permohonan Lesen Sampan';
        $noRujukan = $application->application_no ?? '-';
        $tarikhPermohonan = $application->created_at;
    
        return view('app.sampan_application.staff.pkspt.decision_letter', compact(
            'application',
            'namaPemilik',
            'noKp',
            'namaPermohonan',
            'noRujukan',
            'tarikhPermohonan'
        ));
    }
    
    public function store_pkspt_decision_letter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'keputusan' => 'required|in:1,0,-1',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
        }
    
        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            $application->pkspt_decision = $request->keputusan;
            $application->status = ApplicationStatus::KEPUTUSAN_PKSPT;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::KEPUTUSAN_PKSPT,
                'created_by' => $request->user()->id ?? null,
            ]);
            $application->updated_by = $request->user()->id ?? null;

            if ($request->keputusan == 1) {
                // Generate random 6-digit pin number if approved
                $application->pin_number = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            }
            else{
                $application->pin_number = null;
            }

            $application->save();
    
            DB::commit();
            return redirect()->route('sampan-application.pkspt.decision_letter.index')->with('sa_success', 'Keputusan permohonan PK(SPT) berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
        }
    }
    
    public function print_pkspt_decision_letter($id)
    {
        $application = ApplicationSampan::findOrFail($id);
    
        return view('mail.pkspt_decision_letter', [
            'application' => $application
        ]);
    }
    
    public function send_pkspt_decision_letter(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:application_sampans,id',
        ]);
    
        $application = ApplicationSampan::findOrFail($request->application_id);
    
        if (is_null($application->pkspt_decision)) {
            return redirect()->back()
                ->with('sa_error', 'Ralat: Keputusan permohonan belum ditetapkan.');
        }
    
        $user = \App\Models\User::find($application->created_by);
    
        if (!$user || empty($user->email)) {
            return redirect()->back()
                ->with('sa_error', 'Ralat: Tiada emel pemohon dijumpai.');
        }
    
        Mail::to($user->email)->queue(new SampanApplicationEmail([
            'application' => $application,
        ], 'mail.pkspt_decision_letter'));
    
        $application->status = ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PKSPT;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PKSPT,
                'created_by' => $request->user()->id ?? null,
            ]);
        $application->save();
    
        return redirect()->route('sampan-application.pkspt.decision_letter.index')
            ->with('sa_success', 'Surat keputusan telah dihantar kepada pemohon.');
    }


    public function ppn_review_support(Request $request)
    {
        $application = ApplicationSampan::findOrFail($request->query('id'));
        return view('app.sampan_application.staff.ppn.review_support', compact('application'));
    }

    public function store_ppn_review_support(Request $request)
    {
            $validator = Validator::make($request->all(), [
                'application_id' => 'required|exists:application_sampans,id',
                'semakan' => 'required|in:1,0',
                'sokongan' => 'required|in:1,0',
                'ulasan' => 'nullable|string',
            ]);
    
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('sa_error', 'Maklumat tidak lengkap atau tidak sah.');
            }
    
            DB::beginTransaction();
            try {
                $application = ApplicationSampan::findOrFail($request->application_id);
    
                $application->ppn_review = $request->semakan;
                $application->ppn_support = $request->sokongan;
                $application->ppn_comment = $request->ulasan ?? null;
                $application->status = ApplicationStatus::RAYUAN_DISEMAK_PPN;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::RAYUAN_DISEMAK_PPN,
                'created_by' => $request->user()->id ?? null,
            ]);
                $application->updated_by = $request->user()->id ?? null;
    
                $application->save();
    
                DB::commit();
                return redirect()->route('sampan-application.ppn.review_support.index')->with('sa_success', 'Semakan Sokongan berjaya disimpan!');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('sa_error', 'Ralat: ' . $e->getMessage());
            }
        }
        




  // List pages
    public function applicant_applications_list()
    {
        $userId = Auth::id();

        $applications = ApplicationSampan::where('created_by', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.sampan_application.applicant.applications_list', compact('applications'));
    }

    public function review_comment_list()
    {
        $applications = ApplicationSampan::where(function ($query) {
            $query->where('status', \App\Enums\SampanApplication\ApplicationStatus::DIBUAT_PEMOHON)
                  ->orWhere(function ($q) {
                      $q->where('status', \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_KDP)
                        ->where(function ($subQ) {
                            $subQ->where('kdp_review', 0)
                                 ->orWhere('kdp_support', 0);
                        });
                  });
        })->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.fad.review_comment_list', compact('applications'));
    }

    
    public function lpi_date_list()
    {
        $applications = ApplicationSampan::where('status', \App\Enums\SampanApplication\ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON)
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('app.sampan_application.staff.fad.lpi_date_list', compact('applications'));
    }
    

    public function lpi_date_verification_list()
    {
        $applications = ApplicationSampan::where('status', \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DITETAPKAN)
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('app.sampan_application.staff.fad_kdp.lpi_date_verification_list', compact('applications'));
    }
    
    
    

    public function lpi_form_list()
    {
        $applications = ApplicationSampan::where('status', \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DISAHKAN)
            ->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.fad_kdp.lpi_form_list', compact('applications'));
    }
    

    public function review_support_list()
    {
        $applications = ApplicationSampan::where(function ($query) {
            $query->where('status', \App\Enums\SampanApplication\ApplicationStatus::LAPORAN_LPI_DIISI)
                  ->orWhere(function ($q) {
                      $q->where('status', \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_FAD)
                        ->whereNotNull('lpi_date');
                  });
        })->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.kdp.review_support_list', compact('applications'));
    }

    
    
    public function decision_letter_list()
    {
        $applications = ApplicationSampan::where(function ($query) {
            $query->where('status', \App\Enums\SampanApplication\ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON)
                  ->where('applicant_agree_vessel_no', 1)
                  ->orWhere(function ($q) {
                      $q->where('status', \App\Enums\SampanApplication\ApplicationStatus::KEPUTUSAN_PPN)
                        ->whereNotNull('ppn_decision');
                  });
        })->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.ppn.decision_letter_list', compact('applications'));
    }
    
    public function ssd_number_list()
    {
        $applications = ApplicationSampan::where(function ($query) {
                $query->where(function ($q) {
                    $q->where('status', \App\Enums\SampanApplication\ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN)
                      ->where('ppn_decision', 1);
                })->orWhere(function ($q) {
                    $q->where('status', \App\Enums\SampanApplication\ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PKSPT)
                      ->where('pkspt_decision', 1);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('app.sampan_application.staff.kdp.ssd_number_list', compact('applications'));
    }
    


    public function payment_receipt_no_list()
    {
        $applications = ApplicationSampan::where('status', \App\Enums\SampanApplication\ApplicationStatus::NO_SSD_DISERAH_KDP)
            ->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.fad.payment_receipt_no_list', compact('applications'));
    }
    
    public function payment_verification_list()
    {
        $applications = ApplicationSampan::where('status', \App\Enums\SampanApplication\ApplicationStatus::RESIT_BAYARAN_FAD)
            ->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.kdp.payment_verification_list', compact('applications'));
    }
    
    public function card_print_list()
    {
        $applications = ApplicationSampan::whereIn('status', [
            \App\Enums\SampanApplication\ApplicationStatus::BAYARAN_DISAHKAN_KDP,
            \App\Enums\SampanApplication\ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP,
            \App\Enums\SampanApplication\ApplicationStatus::KAD_DICETAK_KDP
        ])->orderBy('created_at', 'desc')->get();
    
        return view('app.sampan_application.staff.kdp.card_print_list', compact('applications'));
    }
    

    // --- PPL Methods ---
    public function ppl_review_support_list()
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);
    
        $applications = ApplicationSampan::where(function ($query) use ($sixMonthsAgo) {
            $query->where('appeal_made', true)
                  ->where('lpi_date', '>=', $sixMonthsAgo)
                  ->whereNull('ppl_review')
                  ->whereNull('ppl_support');
        })
        ->orWhere(function ($query) {
            $query->where('status', ApplicationStatus::RAYUAN_DISEMAK_PPN)
                  ->where('ppn_review', 1)
                  ->where('ppn_support', 1);
        })
        ->orWhere(function ($query) {
            $query->where('status', ApplicationStatus::RAYUAN_DISEMAK_KCL)
                ->where(function ($subQuery) {
                    $subQuery->where('kcl_review', 0)
                            ->orWhere('kcl_support', 0);
                });
        })

        ->get();
        
        //ApplicationStatus enum isnt used here as might have logic errors due to invalid lpi_date.
    
    
        return view('app.sampan_application.staff.ppl.review_support_list', compact('applications'));
    }

    // --- KCL Methods ---
    public function kcl_review_support_list()
    {
        $applications = ApplicationSampan::where(function ($query) {
                $query->where('appeal_made', true)
                    ->where('ppl_review', true)
                    ->where('ppl_support', true)
                    ->where('status', ApplicationStatus::RAYUAN_DISEMAK_PPL);
            })
            ->orWhere(function ($query) {
                $query->where('appeal_made', true)
                ->where('status', ApplicationStatus::KEPUTUSAN_PKSPT)
                    ->where('pkspt_decision', '!=', 1);
            })
            ->get();


        return view('app.sampan_application.staff.kcl.review_support_list', compact('applications'));
    }


    // --- PK(SPT) Methods ---
    public function pkspt_decision_letter_list()
    {
        $applications = ApplicationSampan::where('appeal_made', true)
            ->where('status', ApplicationStatus::RAYUAN_DISEMAK_KCL)
            ->orWhere(function ($query) {
                $query->where('status', ApplicationStatus::KEPUTUSAN_PKSPT)
                    ->where('pkspt_decision', 1);
            })
            ->get();
    
        return view('app.sampan_application.staff.pkspt.decision_letter_list', compact('applications'));
    }
        

    //Development purpose page only, can view all applications
    public function application_list()
    {
        $applications = ApplicationSampan::with('paymentReceiptItems')
        ->orderBy('created_at', 'desc')
        ->get();
    
        return view('app.sampan_application.dev_application_list', compact('applications'));
    }

    public function ppn_review_support_list()
    {
        $applications = ApplicationSampan::where('status', ApplicationStatus::RAYUAN_DISEMAK_PPL)
            ->where('ppl_support', 0)
            ->get();
    
        return view('app.sampan_application.staff.ppn.review_support_list', compact('applications'));
    }
    


}
