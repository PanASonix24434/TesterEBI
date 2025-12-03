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

class tarikh100pembinaanveselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Pengisian Minute Mesyuarat 50% Pembinaan Vessel')
            ->where('sequence_no', '112')
            // ->where('user_id', $userId)
            ->get();

        return view('app.mppiVessel.BDN.pemohon.4_100mesyuarat.index', compact('applications'));
    }

    public function create($id)
    {

        $users = User::all();

        return view('app.mppiVessel.BDN.pemohon.4_100mesyuarat.create',['id'=>$id, 'users' => $users, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        
        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
        ]);

        $log = MppiVesselKickoff::create([
            'application_id'        => $id,
            'application_type'  => 'BDN',
            'type_meeting' => '100pembinaanvesel',
            'suggested_date'        => $request->input('meeting_date'),

            'created_by'            => auth()->id(),
        ]);

        $application = MppiVesselApplication::find($id);
        $application->sequence_no++;
        $application->status = '100% Pembinaan Vesel';
        $application->save();

        return redirect()
            ->route('vessel-application-bic.100-vessel-construction-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');

    }
}