<?php

namespace App\Http\Controllers\MppiVessel\TT;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class tarikhpendaftaranVeselController extends Controller
{
    public function index()
    {

        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'MPPI-TT')->value('id');

        // Handle case where 'MPPI-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '110')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.TT.pemohon.4_tarikhpendaftaran.index', compact('reviews'));
    }

    public function create($id)
    {
        return view('app.mppiVessel.TT.pemohon.4_tarikhpendaftaran.create',['id'=>$id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::find($id);

        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
            'meeting_time' => 'required', // change to 'remarks' if form field name is different
            'shipyard_suggestion' => 'required', // change to 'remarks' if form field name is different
        ]);

        $log = MppiVesselKickoff::create([
            'application_id' => $id,
            'application_type' => 'TT',
            'type_meeting' => 'pendaftaranvesel',
            'suggested_date' => $request->input('meeting_date'),
            'meeting_time' => $request->input('meeting_time'),
            'shipyard_suggestion' => $request->input('shipyard_suggestion'),
            'created_by' => auth()->id(),
        ]);

        $application->sequence_no++;
        $application->status = 'Penetapan Tarikh Pendaftaran Vesel';
        $application->save();

        return redirect()->route('mppi-vessel-application-tt.inspection-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');
    }
}