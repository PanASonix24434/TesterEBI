<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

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

class semakanSlpController extends Controller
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
            ->where('sequence_no', '118')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.15_semakanSLP.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'slp'])->findOrFail($id);

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first(); // Update to 106 if minute meeting is ok
        
        return view('app.VeselMppi.TT.pegawai.15_semakanSLP.create1', compact('application', 'log'));
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'required|string|max:255',
        ]);

        try {
            $existingDraft = ZonABVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0,
            ])->latest('created_at')->first();

            if ($existingDraft) {
                $existingDraft->update([
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            } else {
                ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 0,
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'sequence_no' => '118',
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            }

            return redirect()->route('ppv-mppi-tt.slp-activity-review.index')->with('success', 'Draf semakan SLP berjaya disimpan!');

        } catch (\Exception $e) {
            Log::error('Error saving SLP review draft: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menyimpan draf. Sila cuba lagi.')->withInput();
        }
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'required|string|max:255',
        ]);

        try {
            $log = ZonABVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0,
            ])->latest('created_at')->first();

            if ($log) {
                $log->update([
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            } else {
                ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => $validated['review_status'],
                    'sequence_no' => '118',
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            }

            if ($validated['review_status'] == '1') {
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '119')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '119',
                    'status' => 'Semakan SLP Berjaya',
                    'updated_at' => now(),
                ]);
            } else {
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '119')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '119',
                    'status' => 'Semakan SLP Berjaya',
                    'updated_at' => now(),
                ]);
            }

            return redirect()->route('ppv-mppi-tt.slp-activity-review.index')->with('success', 'Semakan SLP berjaya dihantar!');

        } catch (\Exception $e) {
            Log::error('Error submitting SLP review: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar semakan. Sila cuba lagi.')->withInput();
        }
    }
}






