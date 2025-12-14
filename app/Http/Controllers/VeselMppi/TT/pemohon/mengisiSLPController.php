<?php

namespace App\Http\Controllers\VeselMppi\TT\pemohon;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class mengisiSLPController extends Controller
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
            ->where('sequence_no', '117')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pemohon.6_aktivitiSLP.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        return view('app.VeselMppi.TT.pemohon.6_aktivitiSLP.create1', compact('application'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $today = date('Y-m-d');

        $request->validate([
            'keperluan_SLP' => 'required|in:Perlu,Tidak Perlu',
            'tujuan_aktiviti' => 'nullable|string|max:255',
            'destinasi_dari' => 'nullable|string|max:255',
            'destinasi_ke' => 'nullable|string|max:255',
        ]);
        
        try {
            DB::beginTransaction();

            // Convert keperluan_SLP to 1/0 for database
            $needSlp = ($request->keperluan_SLP === 'Perlu') ? 1 : 0;

            // Save SLP data
            ZonABVesselSlp::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'need_slp' => $needSlp,
                    'activity_name' => $request->tujuan_aktiviti,
                    'place_from' => $request->destinasi_dari,
                    'place_to' => $request->destinasi_ke,
                    'created_by' => Auth::id(),
                ]
            );

            DB::commit();

            // Redirect based on SLP requirement
            if ($request->keperluan_SLP === 'Tidak Perlu') {
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '119')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '119',
                    'status' => 'Aktiviti SLP Diisi',
                    'updated_at' => now(),
                ]);
                return redirect()->route('ppv-mppi-tt.vessel-inspection-meeting.create', $application->id)
                    ->with('success', 'Deklarasi aktiviti SLP telah berjaya dihantar. Sistem akan meneruskan ke pemeriksaan vesel.');
            } else {

                $application->update([
                    'application_status_id' => CodeMaster::where('code', '118')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '118',
                    'status' => 'Aktiviti SLP Didaftarkan',
                    'updated_at' => now(),
                ]);
                // If SLP is needed, redirect to SLP review or next step
                return redirect()->route('ppv-mppi-tt.slp-activity-declaration.index')
                    ->with('success', 'Deklarasi aktiviti SLP telah berjaya dihantar.');
            }

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error submitting SLP activity declaration: ' . $e->getMessage());
            
            return back()->withInput()->with('error', 'Ralat berlaku semasa menghantar deklarasi aktiviti SLP. Sila cuba lagi.');
        }
    }
}






