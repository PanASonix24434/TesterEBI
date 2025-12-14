<?php

namespace App\Http\Controllers\SupportDocument;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FastCertificateController extends Controller
{
    public function index()
    {
        return view('app.support_document.fast_certificate.index');
    }
}
