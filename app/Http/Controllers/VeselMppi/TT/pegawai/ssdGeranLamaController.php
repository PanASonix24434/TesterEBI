<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLpi;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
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

class ssdGeranLamaController extends Controller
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
            ->where('sequence_no', '123')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.19_ssdLama.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::find($id);

        $logs = \App\Models\VeselZonAB\ZonABVesselLog::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc') // <-- This ensures newest first!
            ->get();

        return view('app.VeselMppi.TT.pegawai.19_ssdLama.create1', compact('application', 'logs'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::find($id);

        $validated = $request->validate([
            'no_ssd_lesen' => 'required|string|max:255',
            'no_ssd_geran' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            // Assuming these columns exist on the ZonABVesselApplication table
            $application->update([
                'old_ssd_license' => $validated['no_ssd_lesen'],
                'old_ssd_grant' => $validated['no_ssd_geran'],
                'application_status_id' => CodeMaster::where('code', '124')->where('type', 'PPV05B')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '124',
                'status' => 'Maklumat SSD Lama Telah Diterima',
            ]);

            DB::commit();

            return redirect()->route('ppv-mppi-tt.payment-filling.create', $application->id)->with('success', 'Maklumat SSD lama berjaya dihantar.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting old SSD: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar maklumat. Sila cuba lagi.')->withInput();
        }
    }
}






