<?php

namespace App\Http\Controllers\PP_PPV_08_A;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PP_PPV_08_A\permohonan_04a;
use App\Models\PP_PPV_08_A\mesyuarat_100_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class SemakanKcpl04AController extends Controller
{
    public function index()
    {
        $applications = permohonan_04a::latest()->get();
        return view('app.application.PP_PPV_08_A.m4s9_semakan.index', compact('applications'));
    }

    public function review($uuid)
    {

        $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
        $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

        if (!$mesyuarat100->ulasan_ppl) {
            return redirect()->route('permohonan-vesel.semakan-ulasan-ppl.index')
                ->with('error', 'Sila lengkapkan Semakan terlebih dahulu.');
        }

        return view('app.application.PP_PPV_08_A.m4s9_semakan.review', compact('application', 'mesyuarat100'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
            'semakan_kcpl' => 'required|string|in:Lengkap,Tidak Lengkap',
            'sokongan_kcpl' => 'required|string|in:Sokong,Tidak Sokong',
            'ulasan_kcpl' => 'required|string|max:255',
        ]);

        $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
        $mesyuarat100->semakan_kcpl = $request->semakan_kcpl;
        $mesyuarat100->sokongan_kcpl = $request->sokongan_kcpl;
        $mesyuarat100->ulasan_kcpl = $request->ulasan_kcpl;
        $mesyuarat100->save();


        return redirect()->route('permohonan-vesel.semakan-ulasan-kcpl.index')
            ->with('success', 'Data Berjaya Disimpan.');
    }

}