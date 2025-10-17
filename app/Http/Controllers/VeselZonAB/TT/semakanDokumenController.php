<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class semakanDokumenController extends Controller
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
            ->where('sequence_no', '107')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.5_semakanDokumen.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();

        return view('app.VeselZonAB.TT.pegawai.5_semakanDokumen.create', compact('application', 'laporan'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $validated = $request->validate([
            'remarks' => 'nullable|string',
            'review_status' => 'required',
        ]);

        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'review_flag'           => $request->input('review_status'), // match form input name
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $application->sequence_no, // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $application->status = ' Laporan Disemak oleh PPL/PPLD'; // Reviewed
        $application->sequence_no++;
        $application->save();

        return redirect()->route('mppi-vessel-application-veselzonab-tt.review-doc.index')->with('success', 'Semakan Dokumen Berjaya');
    }
}
