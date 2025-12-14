<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class semakanController extends Controller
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
            ->where('sequence_no', '101')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.1_semakpermohonan.index', compact('reviews'));
    }

    public function review($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $vessels = Vessel::where('id', $application->vessel_id)->first();

        // dd($application, $vessels);

        return view('app.VeselZonAB.TT.pegawai.1_semakpermohonan.create', compact('application', 'vessels'));
    }
    public function submit(Request $request, $id)
    {
        $validated = $request->validate([
            'review_status' => 'required',        // change to your actual input name if different
            'ulasan'        => 'nullable|string', // change to 'remarks' if form field name is different
        ]);

        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->input('ulasan'),
            'sequence_no'           => 102,         // match form input name
            'review_flag'           => $request->input('review_status'), // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $application = ZonABVesselApplication::find($id);
        if ($application) {
            if ($request->input('review_status') == 0) {
                $application->status = 'Ditolak'; // Rejected
                $application->sequence_no=100;
            } elseif ($application->status === 'Dalam Proses') {
                $application->status = 'Disemak oleh PPL/PPLD'; // Reviewed
                $application->sequence_no = 103; // Move to sokongan ulasan step
            }
            $application->save();
        }   

        return redirect()
            ->route('mppi-vessel-application-veselzonab-tt.form-review.index')
            ->with('success', 'Semakan & Ulasan berjaya disimpan.');

    }
}
