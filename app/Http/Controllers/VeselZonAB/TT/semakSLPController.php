<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\VeselZonAB\ZonABVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class semakSLPController extends Controller
{
    public function index()
    {

        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        // Handle case where 'VeselZonAB-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '111')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.7_semakslp.index', compact('reviews'));
    }
    public function create($id)
    {
        $applications = ZonABVesselApplication::where('id', $id)->first();

        $slp = ZonABVesselSlp::where('application_id', $id)->first();

        return view('app.VeselZonAB.TT.pegawai.7_semakslp.create', compact('applications', 'slp'));
    }

    public function submit(Request $request, $id)
    {
        $applications = ZonABVesselApplication::where('id', $id)->first();

        $validated = $request->validate([
            'status_semakan' => 'required',
            'ulasan' => 'required',
        ]);

        $log = ZonABVesselLog::create([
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

        return redirect()->route('mppi-vessel-application-veselzonab-tt.slp-activity-review.index', $id)->with('success', 'Semakan SLP Berjaya!');
    }
}
