<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class mengisiSLPController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Terima Surat Keputusan')
            ->where('sequence_no', '119')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pemohon.6_aktivitiSLP.index', compact('applications'));
    }
    public function create($id)
    {
        return view('app.mppiVessel.BDN.pemohon.6_aktivitiSLP.create', compact('id'));
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'keperluan_SLP'   => 'required',
            'tujuan_aktiviti' => 'required_if:keperluan_SLP,Perlu|max:255',
            'destinasi_dari'  => 'required_if:keperluan_SLP,Perlu|max:255',
            'destinasi_ke'    => 'required_if:keperluan_SLP,Perlu|max:255',
        ], [
            'tujuan_aktiviti.required_if' => 'Wajib diisi jika SLP diperlukan.',
            'destinasi_dari.required_if' => 'Wajib diisi jika SLP diperlukan.',
            'destinasi_ke.required_if' => 'Wajib diisi jika SLP diperlukan.',
        ]);

        // dd($validated);

        $need_slp = $validated['keperluan_SLP'] === 'Perlu';

        MppiVesselSlp::create([
            'application_id' => $id,
            'need_slp'       => $need_slp,
            'activity_name'  => $need_slp ? $validated['tujuan_aktiviti'] : null,
            'place_from'     => $need_slp ? $validated['destinasi_dari'] : null,
            'place_to'       => $need_slp ? $validated['destinasi_ke'] : null,
            'created_by'     => auth()->id(),
        ]);

            $applications->status = 'Mengisi SLP';
            $applications->sequence_no++;
            $applications->save();

            return redirect()
            ->route('vessel-application-bic.slp-activity-declaration.index') // Adjust as needed
            ->with('success', 'Aktiviti SLP berjaya disimpan.');

    }
}