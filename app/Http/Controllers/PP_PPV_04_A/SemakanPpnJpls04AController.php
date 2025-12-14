<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class SemakanPpnJpls04AController extends Controller
{
    public function index()
    {
        $applications = permohonan_04a::latest()->get();
        return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
    }
    //     return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
    // }
    
    public function review($uuid)
    {

        //     return view('app.application.PP_PPV_04_A.m4s7_semakan.review', []);
        // }
        $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
        $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

        if (!$mesyuarat100->ulasan_kcspt) {
            return redirect()->route('permohonan-vesel.semakan-ulasan-kcspt.index')
                ->with('error', 'Sila lengkapkan Semakan terlebih dahulu.');
        }

        return view('app.application.PP_PPV_04_A.m4s7_semakan.review', compact('application', 'mesyuarat100'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
            'semakan_ppn_jlps' => 'required|string|in:Lengkap,Tidak Lengkap',
            'sokongan_ppn_jlps' => 'required|string|in:Sokong,Tidak Sokong',
            'ulasan_ppn_jlps' => 'required|string|max:255',
        ]);

        $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
        $mesyuarat100->semakan_ppn_jlps = $request->semakan_ppn_jlps;
        $mesyuarat100->sokongan_ppn_jlps = $request->sokongan_ppn_jlps;
        $mesyuarat100->ulasan_ppn_jlps = $request->ulasan_ppn_jlps;
        $mesyuarat100->save();


        return redirect()->route('permohonan-vesel.semakan-ulasan-ppn-jpls.index')
            ->with('success', 'Data Berjaya Disimpan.');
    }



}
