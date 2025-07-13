<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SampanApplicationController extends Controller
{
    //
    public function application_form()
    {
        return view('app.sampan_application.applicant.application_form');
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
}
    
    


   
