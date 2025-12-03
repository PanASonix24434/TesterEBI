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

class tarikhpemeriksaanVeselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Semakan SLP - FA(D)')
            ->where('sequence_no', '121')
            // ->where('user_id', $userId)
            ->get();

        return view('app.mppiVessel.BDN.pemohon.7_periksavesel.index', compact('applications'));
    }

    public function create($id)
    {
        return view('app.mppiVessel.BDN.pemohon.7_periksavesel.create',['id'=>$id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        
        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
        ]);

        $log = MppiVesselKickoff::create([
            'application_id'        => $id,
            'application_type'  => 'BDN',
            'type_meeting' => 'pemeriksaanvesel',
            'suggested_date'        => $request->input('meeting_date'),

            'created_by'            => auth()->id(),
        ]);

        $application = MppiVesselApplication::find($id);
        $application->sequence_no++;
        $application->status = 'Penetapan Tarikh Pemeriksaan Vesel';
        $application->save();

        return redirect()
            ->route('vessel-application-bic.vessel-inspection-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');

    }
}