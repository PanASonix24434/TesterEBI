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

class semakanminuteMeetingController extends Controller
{
    public function index()
    {
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Pengisian Minute Mesyuarat')
            ->where('sequence_no', '107')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.6_semakminuteMeeting.index', compact('applications'));
    }

    public function create($id)
    {
        $applications = MppiVesselMesyuarat::where('application_id', $id)->first();
        
        return view('app.mppiVessel.BDN.pegawai.6_semakminuteMeeting.create', compact('applications'));
    }

    public function submit(Request $request, $id)
    {

        // The $id you pass in is (likely) application_id
        $application = MppiVesselApplication::where('id', $id)->first();

        $mesyuarat = MppiVesselMesyuarat::where('application_id', $application->id)->first();

        $validated = $request->validate([
            'perakuanBetul' => 'required',
        ]);

        // dd($application, $request->all());

        $mesyuarat = MppiVesselMesyuaratLog::create([
            'mesyuarat_id' => $mesyuarat->id,
            'review_flag' => $request->has('perakuanBetul') ? 1 : 0,
            'created_by'  => auth()->id(),
        ]);

        
        $application->status = 'Semakan Minute Mesyuarat';
        $application->sequence_no++;
        $application->save();

        return redirect()->route('vessel-application-bic.kickoff-minute-review.index')->with('success', 'Permohonan berjaya dihantar!');

    }
}