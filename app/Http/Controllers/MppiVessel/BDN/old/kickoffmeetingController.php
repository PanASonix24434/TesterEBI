<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class kickoffmeetingController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Disahkan oleh P(KEJ)')
            ->where('sequence_no', '103')
            ->get();

        return view('app.mppiVessel.BDN.pemohon.2_kickoff.index', compact('applications'));
    }
    public function create($id)
    {
        return view('app.mppiVessel.BDN.pemohon.2_kickoff.create',['id'=>$id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        
        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
        ]);

        $log = MppiVesselKickoff::create([
            'application_id'        => $id,
            'suggested_date'        => $request->input('meeting_date'),
            'created_by'            => auth()->id(),
        ]);

        $application = MppiVesselApplication::find($id);
        $application->sequence_no++;
        $application->status = 'Kickoff Meeting';
        $application->save();

        return redirect()
            ->route('vessel-application-bic.kickoff-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');

    }
}