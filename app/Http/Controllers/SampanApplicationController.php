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
    
        return view('app.sampan_application.staff.fad.lpi_form', [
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
    


}
