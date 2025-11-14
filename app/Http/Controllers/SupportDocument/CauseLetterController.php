<?php

namespace App\Http\Controllers\SupportDocument;

use App\Http\Controllers\Controller;
use App\Models\Vessel;
use Illuminate\Http\Request;

class CauseLetterController extends Controller
{
    public function index()
    {
        return view('app.support_document.cause-letter.index');
    }

    public function show($vessel, $source)
    {
        return view('app.support_document.cause-letter.show', [
            'id' => $vessel,
            'source' => $source
        ]);
    }
}
