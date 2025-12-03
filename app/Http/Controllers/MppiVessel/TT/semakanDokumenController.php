<?php

namespace App\Http\Controllers\MppiVessel\TT;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class semakanDokumenController extends Controller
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
            ->where('sequence_no', '105')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.TT.pegawai.4_semakanDokumen.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $laporan = MppiVesselLaporan::where('application_id', $id)->first();

        return view('app.mppiVessel.TT.pegawai.4_semakanDokumen.create', compact('application', 'laporan'));
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $validated = $request->validate([
            'remarks' => 'nullable|string',
            'review_status' => 'required',
        ]);

        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = MppiVesselLog::create([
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

        return redirect()->route('mppi-vessel-application-tt.review-doc.index')->with('success', 'Semakan Dokumen Berjaya');
    }
}