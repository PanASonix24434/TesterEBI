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

class semakSokonganController extends Controller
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
            ->where('sequence_no', '108')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.6_semakSokongan.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();

        $applicationLogs = ZonABVesselLog::where('application_id', $id)->get();

        return view('app.VeselZonAB.TT.pegawai.6_semakSokongan.create', compact('application', 'laporan', 'applicationLogs'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // dd($application);

        $validated = $request->validate([
            'remarks' => 'required',
            'review_status' => 'required',
            'support_flag' => 'required',
        ]);


        $log = ZonABVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $application->sequence_no,        // match form input name
            'review_flag'           => $request->input('review_status'), // match form input name
            'support_flag'          => $request->input('support_flag'), // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        if ($application) {
            if ($request->input('review_status') == 0) {
                $application->status = 'Ditolak'; // Rejected
                $application->sequence_no=100;
            } else {
                $application->status = 'Disokong oleh PPL/PPLD'; // Reviewed
                $application->sequence_no++;
            }
            $application->save();
        }   
        return redirect()->route('mppi-vessel-application-veselzonab-tt.review-and-support.index')->with('success', 'Semakan dan Sokongan Berjaya Disimpan.');
    }
}
