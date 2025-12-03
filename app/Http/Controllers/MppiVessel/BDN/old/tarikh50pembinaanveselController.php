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

class tarikh50pembinaanveselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Pengesahan Minute Mesyuarat')
            ->where('sequence_no', '109')
            // ->where('user_id', $userId)
            ->get();

        return view('app.mppiVessel.BDN.pemohon.3_50mesyuarat.index', compact('applications'));
    }

    public function create($id)
    {

        return view('app.mppiVessel.BDN.pemohon.3_50mesyuarat.create',['id'=>$id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        
        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
        ]);

        $log = MppiVesselKickoff::create([
            'application_id'        => $id,
            'application_type'  => 'BDN',
            'type_meeting' => '50pembinaanvesel',
            'suggested_date'        => $request->input('meeting_date'),

            'created_by'            => auth()->id(),
        ]);

        $application = MppiVesselApplication::find($id);
        $application->sequence_no++;
        $application->status = '50% Pembinaan Vesel';
        $application->save();

        return redirect()
            ->route('vessel-application-bic.50-vessel-construction-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');

    }
}