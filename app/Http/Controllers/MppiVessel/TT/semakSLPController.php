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

class semakSLPController extends Controller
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
            ->where('sequence_no', '109')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.TT.pegawai.7_semakslp.index', compact('reviews'));
    }
    public function create($id)
    {
        $applications = MppiVesselApplication::where('id', $id)->first();

        $slp = MppiVesselSlp::where('application_id', $id)->first();

        return view('app.mppiVessel.TT.pegawai.7_semakslp.create', compact('applications', 'slp'));
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::where('id', $id)->first();

        $validated = $request->validate([
            'status_semakan' => 'required',
            'ulasan' => 'required',
        ]);

        $log = MppiVesselLog::create([
            'application_id' => $id,
            'remarks' => $validated['ulasan'],
            'sequence_no' => $applications->sequence_no,
            'review_flag' => $validated['status_semakan'],
            'created_by' => auth()->id(),
            'is_active' => 1,
        ]);

        $applications->status = 'Semakan Aktiviti SLP';
        $applications->sequence_no++;
        $applications->save();

        return redirect()->route('mppi-vessel-application-tt.slp-activity-review.index', $id)->with('success', 'Semakan SLP Berjaya!');
    }
}