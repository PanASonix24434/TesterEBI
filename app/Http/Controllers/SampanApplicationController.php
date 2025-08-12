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
            'date_option'      => 'required|in:proceed,override',
            'new_lpi_date'     => 'nullable|date|after_or_equal:today',
            'assigned_fad_id'  => 'required|exists:users,id',
        ]);
    
        DB::beginTransaction();
    
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            if ($request->date_option === 'override') {
                $application->lpi_set_date = $request->new_lpi_date !== null ? $request->new_lpi_date : $application->lpi_set_date;
            }
    
            $application->assigned_fad_id = $request->assigned_fad_id;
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

        return view('app.sampan_application.staff.fad_kdp.lpi_form', compact('application', 'brands', 'pangkalan', 'nama_pemilik', 'no_kp'));
    }

    public function store_lpi_form(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
    
            // Required files
            'vessel_pic_leftside' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'vessel_pic_overall' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
    
            // Optional files
            'vessel_pic_rightside' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'vessel_pic_front' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'vessel_pic_back' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gambar_enjin' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gambar_no_enjin' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gambar_pev' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gambar_turbo' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'gambar_generator' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'mtu_ais_pic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'lampu_pic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'qr_pic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'jaket_pic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pemadam_pic' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
    
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('sa_error', 'Sila isi maklumat yang diperlukan.');
        }
    
        DB::beginTransaction();
        try {
            $application = ApplicationSampan::findOrFail($request->application_id);
    
            // Create the LPI Report
            $report = \App\Models\LpiReport::create([
                'application_sampan_id' => $application->id,
            ]);
    
            $fileFields = [
                'vessel_pic_leftside',
                'vessel_pic_overall',
                'vessel_pic_rightside',
                'vessel_pic_front',
                'vessel_pic_back',
                'gambar_enjin',
                'gambar_no_enjin',
                'gambar_pev',
                'gambar_turbo',
                'gambar_generator',
                'mtu_ais_pic',
                'lampu_pic',
                'qr_pic',
                'jaket_pic',
                'pemadam_pic',
            ];
    
            // Save uploaded files with FULL relative path
            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $storedPath = $request->file($field)->store('public/permohonan_sampan');
                    \App\Models\LpiField::create([
                        'lpi_report_id' => $report->id,
                        'field_name' => $field,
                        'value' => $storedPath, // store full path like 'public/permohonan_sampan/xyz.png'
                        'is_file' => true,
                    ]);
                } else {
                    // If file input not uploaded, still save record as NULL
                    \App\Models\LpiField::create([
                        'lpi_report_id' => $report->id,
                        'field_name' => $field,
                        'value' => null,
                        'is_file' => true,
                    ]);
                }
            }
    
            // Save ALL other fields, even if null
            $exclude = array_merge(['_token', 'application_id'], $fileFields);
            foreach ($request->except($exclude) as $field => $value) {
                \App\Models\LpiField::create([
                    'lpi_report_id' => $report->id,
                    'field_name' => $field,
                    'value' => $value,
                    'is_file' => false,
                ]);
            }
    
            // Update the main application status
            $application->status = ApplicationStatus::LAPORAN_LPI_DIISI;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::LAPORAN_LPI_DIISI,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->lpi_date = now();
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    
            DB::commit();
            return redirect()->route('sampan-application.fad_kdp.lpi_form.index')->with('sa_success', 'Laporan LPI berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('sa_error', 'Ralat: ' . $e->getMessage());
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
        $validator = Validator::make($request->all(), [
            'application_id' => 'required|exists:application_sampans,id',
            'payment_receipt_no' => 'required|string|max:255',
            'payment_receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string|max:255',
            'items.*.cost' => 'required|numeric|min:0|max:9999999999999.99',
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
    
            // Store the uploaded receipt file in storage/app/public/payment_receipts
            $filePath = $request->file('payment_receipt')->store('public/permohonan_sampan');
    
            // Update Application record
            $application->payment_receipt_no = $request->payment_receipt_no;
            $application->payment_receipt_path = $filePath;
            $application->status = ApplicationStatus::RESIT_BAYARAN_FAD;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::RESIT_BAYARAN_FAD,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->updated_by = $request->user()->id ?? null;
            $application->save();
    
            // Save each payment item row
            foreach ($request->items as $item) {
                ApplicationSampanPaymentReceiptItem::create([
                    'id' => Str::uuid(),
                    'application_id' => $application->id,
                    'item_name' => $item['name'],
                    'item_cost' => $item['cost'],
                ]);
            }
    
            DB::commit();
    
            return redirect()->route('sampan-application.fad.payment_receipt_no.index')->with('sa_success', 'Resit bayaran dan senarai item berjaya disimpan.');
        } catch (\Exception $e) {
            DB::rollBack();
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
            'payment_receipt_status' => 'required|in:0,1',
            'new_ssd_license_no' => 'required|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            $application = \App\Models\ApplicationSampan::findOrFail($request->application_id);

            $application->payment_receipt_complete_status = $request->payment_receipt_status;
            $application->new_ssd_license_no = $request->new_ssd_license_no;
            $application->updated_by = $request->user()->id ?? null;
            $application->status = ApplicationStatus::BAYARAN_DISAHKAN_KDP;
            ApplicationLog::create([
                'application_id' => $application->id,
                'status' => ApplicationStatus::BAYARAN_DISAHKAN_KDP,
                'created_by' => $request->user()->id ?? null,
            ]);            
            $application->save();

            DB::commit();

            return redirect()->route('sampan-application.kdp.payment_verification.index')->with('sa_success', 'Pengesahan bayaran berjaya disimpan!');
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
