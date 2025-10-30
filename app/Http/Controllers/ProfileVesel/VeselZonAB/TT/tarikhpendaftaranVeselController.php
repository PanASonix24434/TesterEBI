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
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class tarikhpendaftaranVeselController extends Controller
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
            ->where('sequence_no', '112')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pemohon.4_tarikhpendaftaran.index', compact('reviews'));
    }

    public function create($id)
    {
        return view('app.VeselZonAB.TT.pemohon.4_tarikhpendaftaran.create',['id'=>$id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::find($id);

        $validated = $request->validate([
            'meeting_date' => 'required', // change to 'remarks' if form field name is different
            'meeting_time' => 'required', // change to 'remarks' if form field name is different
            'shipyard_suggestion' => 'required', // change to 'remarks' if form field name is different
        ]);

        // Get the application_type_id for 'VeselZonAB-TT' from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        $log = ZonABVesselKickoff::create([
            'application_id' => $id,
            'application_type_id' => $mppiTtCodeId,
            'type_meeting' => 'pendaftaranvesel',
            'suggested_date' => $request->input('meeting_date'),
            'meeting_time' => $request->input('meeting_time'),
            'shipyard_suggestion' => $request->input('shipyard_suggestion'),
            'created_by' => auth()->id(),
        ]);

        $application->sequence_no++;
        $application->status = 'Penetapan Tarikh Pendaftaran Vesel';
        $application->save();

        return redirect()->route('mppi-vessel-application-veselzonab-tt.inspection-meeting.index')
            ->with('success', 'Pengesahan berjaya disimpan.');
    }
}
