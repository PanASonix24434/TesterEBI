<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class pengesahanminuteMesyuaratController extends Controller
{
    public function index()
    {
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Semakan Minute Mesyuarat')
            ->where('sequence_no', '108')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.7_sahminuteMeeting.index', compact('applications'));
    }

    public function create($id)
    {
        $applications = MppiVesselMesyuarat::where('application_id', $id)->first();
        return view('app.mppiVessel.BDN.pegawai.7_sahminuteMeeting.create', compact('applications'));
    }

    public function submit(Request $request, $id)
    {

        // dd($request->all());

        // The $id you pass in is (likely) application_id
        $application = MppiVesselApplication::where('id', $id)->first();

        $mesyuarat = MppiVesselMesyuarat::where('application_id', $application->id)->first();

        $validated = $request->validate([
            'confirmation_status' => 'required',
            'ulasan' => 'required',
        ]);

        // dd($application, $request->all());

        $mesyuarat = MppiVesselMesyuaratLog::create([
            'mesyuarat_id' => $mesyuarat->id,
            'decision_flag' => $request->has('confirmation_status') ? 1 : 0,
            'remarks' => $validated['ulasan'],

            'created_by'  => auth()->id(),
        ]);

        
        $application->status = 'Pengesahan Minute Mesyuarat';
        $application->sequence_no++;
        $application->save();

        return redirect()->route('vessel-application-bic.kickoff-minute-decision.index')->with('success', 'Permohonan berjaya dihantar!');

    }
}