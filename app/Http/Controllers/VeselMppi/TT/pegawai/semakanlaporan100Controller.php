<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class semakanlaporan100Controller extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '114')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.12_semakanLaporan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();

        return view('app.VeselMppi.TT.pegawai.12_semakanLaporan.create1', compact('application', 'laporan', 'log'));
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $existingDraft = ZonABVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '114',
                'review_flag' => $request->review_status,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '114',
                'review_flag' => $request->review_status,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('ppv-mppi-tt.100-vessel-construction-report-review.index')->with('success', 'Semakan Laporan berjaya disimpan.');
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required',
            'remarks' => 'required|string|max:1000',
        ]);

        // Create final log entry
        ZonABVesselLog::create([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 1, // Final
            'application_status_id' => $application->application_status_id,
            'sequence_no' => '114',
            'review_flag' => $request->review_status,
            'remarks' => $request->remarks,
            'created_at' => now(),
        ]);

        // Update application status based on review
        if ($request->review_status === '1') {
            $application->update([
                'application_status_id' => CodeMaster::where('code', '116')->where('type', 'PPV05B')->first()->id,
                'sequence_no' => '115',
                'status' => 'Laporan 100% Pembinaan Vesel Diluluskan',
                'updated_at' => now(),
            ]);
        } else {
            $application->update([
                'application_status_id' => CodeMaster::where('code', '113')->where('type', 'PPV05B')->first()->id,
                'sequence_no' => '113',
                'status' => 'Laporan 100% Pembinaan Vesel Ditolak',
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('ppv-mppi-tt.100-vessel-construction-report-review.index')->with('success', 'Semakan Laporan berjaya dihantar.');
    }
}






