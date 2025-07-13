<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\ApplicationSampan;
use Illuminate\Support\Str;

class SampanApplicationController extends Controller
{
    //
    public function application_form()
    {
        return view('app.sampan_application.applicant.application_form');
    }

    public function store_application_form(Request $request)
    {
        // Determine which tab is active based on which required fields are present
        $isBaru = $request->hasFile('resit_pembelian_enjin') && $request->hasFile('resit_pembelian_bot');
        $isTerpakai = $request->hasFile('dokumen_jual_beli');

        if (!$isBaru && !$isTerpakai) {
            return redirect()->back()->with('t_error', 'Sila pilih salah satu tab dan isikan medan yang diperlukan.');
        }

        // Validate based on selected tab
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

        // Common optional fields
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

        $validated = $request->validate($rules);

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

            // Common fields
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

            DB::commit();
            return redirect()->back()->with('alert', 'Permohonan berjaya dihantar!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('t_error', 'Ralat: '.$e->getMessage());
        }
    }

    public function review_comment()
    {
        return view('app.sampan_application.staff.fad.review_comment_document');
    }

    public function letter_of_undertaking(){
        return view('app.sampan_application.applicant.letter_of_undertaking');
    }

    public function lpi_form()
    {
        $brands = ['Yanmar', 'Suzuki', 'Honda', 'Tohatsu', 'Mercury']; // Example array
    
        return view('app.sampan_application.staff.fad_kdp.lpi_form', [
            'brands' => $brands
        ]);
    }

    public function review_support()
    {
        return view('app.sampan_application.staff.kdp.review_support');
    }

    public function vessel_no_agreement()
    {
        $veselNo = "EgNo123";
        return view('app.sampan_application.applicant.vessel_no_agreement', [
            'veselNo' => $veselNo
        ]);
    }

    public function generate_decision_letter()
    {
        // Declare and initialize dummy values
        $namaPemilik = 'Ali Bin Abu';
        $noKp = '900101-14-5678';
        $namaPermohonan = 'Permohonan Lesen Sampan';
        $noRujukan = 'RUJ123456';
        $tarikhPermohonan = \Carbon\Carbon::now();

        $noPendaftaran = 'VES1234';
    
        // You can process them here if needed
        // Example: $namaPemilik = strtoupper($namaPemilik);
    
        // Return the view with compact variables
        return view('app.sampan_application.staff.ppn.decision_letter', compact(
            'namaPemilik',
            'noKp',
            'namaPermohonan',
            'noRujukan',
            'tarikhPermohonan',
            'noPendaftaran'
        ));
    }
    
    public function ssd_number()
    {
        // Declare and initialize dummy values
        $namaPemilik = 'Ali Bin Abu';
        $noKp = '900101-14-5678';
        $namaPermohonan = 'Permohonan Lesen Sampan';
        $noRujukan = 'RUJ123456';
        $tarikhPermohonan = \Carbon\Carbon::now();

        $noPendaftaran = 'VES1234';
    
        // You can process them here if needed
        // Example: $namaPemilik = strtoupper($namaPemilik);
    
        // Return the view with compact variables
        return view('app.sampan_application.staff.kdp.ssd_number', compact(
            'namaPemilik',
            'noKp',
            'namaPermohonan',
            'noRujukan',
            'tarikhPermohonan',
            'noPendaftaran'
        ));
    }

    public function payment_receipt_no()
    {    
        return view('app.sampan_application.staff.fad.payment_receipt_no');
    }

    public function payment_verification()
    {
        // Declare and initialize dummy values
        $paymentReceiptNo = "eg12345";
    
        // You can process them here if needed
        // Example: $namaPemilik = strtoupper($namaPemilik);
    
        // Return the view with compact variables
        return view('app.sampan_application.staff.kdp.payment_verification', compact('paymentReceiptNo'));
    }

    public function card_print()
    {
        // Declare and initialize dummy values
        $nomborPin = "12345";
        $permohonanId = "AV12313213";
    
        // Return the view with compact variables
        return view('app.sampan_application.staff.kdp.card_print', compact('nomborPin','permohonanId'));
    }

    public function application_list()
    {
        $applications = ApplicationSampan::orderBy('created_at', 'desc')->get();

        return view('app.sampan_application.application_list', compact('applications'));
    }
}
    
    


   
