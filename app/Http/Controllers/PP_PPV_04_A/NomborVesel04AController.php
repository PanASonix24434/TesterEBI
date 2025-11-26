<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;

class NomborVesel04AController extends Controller
{

    public function index()
    {

        $applications = permohonan_04a::latest()->get();
        return view('app.application.PP_PPV_04_A.m3s3_persetujuan.index', compact('applications'));
    }
    public function agree($uuid)
    {
        
    $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
        $mesyuarat50 = mesyuarat_50_04a::where('uuid', $uuid)->firstOrFail();
        $users = User::all();

        if (!$mesyuarat50->kc_kej_p_kej) {
            return redirect()->route('tarikh-50.surat-jemputan.index')
                ->with('error', 'Sila lengkapkan Tarikh dan Jana Surat terlebih dahulu.');
        }

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        return view('app.application.PP_PPV_04_A.persetujuan_NoVesel', compact('application', 'mesyuarat50', 'logs','users'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string|exists:mesyuarat_50_04a,uuid',
            'setuju_pemilik' => 'required|string|in:Setuju,Tidak_Setuju',
            'akuan_permohon' => 'required|boolean',
        ]);

        $mesyuarat50 = mesyuarat_50_04a::where('uuid', $request->uuid)->firstOrFail();
        $mesyuarat50->setuju_pemilik = $request->setuju_pemilik;
        $mesyuarat50->akuan_permohon = $request->akuan_permohon;
        $mesyuarat50->save();

        return redirect()->route('tarikh-50.persetujuan.index')
            ->with('success', 'Maklumat pengesahan tarikh mesyuarat berjaya disimpan.');
    }

}
