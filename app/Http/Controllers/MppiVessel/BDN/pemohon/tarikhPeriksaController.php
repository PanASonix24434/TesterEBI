<?php

namespace App\Http\Controllers\MppiVessel\BDN\pemohon;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class tarikhPeriksaController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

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
            ->where('sequence_no', '119')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pemohon.7_periksavesel.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $today = date('Y-m-d');

        return view('app.mppiVessel.BDN.pemohon.7_periksavesel.create1', compact('application', 'today'));
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'meeting_date' => 'required|date',
            'meeting_time' => 'required|date_format:H:i',
            'shipyard_suggestion' => 'required|string|max:255',
        ]);

        $kickoff = MppiVesselKickoff::create([
            'application_id' => $application->id,
            'application_type_id' => $application->application_type_id,
            'type_meeting' => 'Pemeriksaan Pendaftaran',
            'suggested_date' => $validated['meeting_date'],
            'meeting_time' => $validated['meeting_time'],
            'shipyard_suggestion' => $validated['shipyard_suggestion'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        $application->update([
            'application_status_id' => CodeMaster::where('code', '120')->where('type', 'MPPI-BDN')->first()->id,
            'sequence_no' => '120',
            'status' => 'Tarikh Diterima',
            'updated_at' => now(),
        ]);

        return redirect()->route('mppi-vessel-application-bdn.vessel-inspection-meeting.index')->with('success', 'Tarikh mesyuarat kick-off pembinaan vesel MPPI berjaya dihantar.');

    }
}