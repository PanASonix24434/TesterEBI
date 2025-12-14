<?php

namespace App\Http\Controllers\VeselMppi\TT\pemohon;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class tarikh50pembinaanController extends Controller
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
            ->where('sequence_no', '108')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pemohon.3_50mesyuarat.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $today = date('Y-m-d');

        return view('app.VeselMppi.TT.pemohon.3_50mesyuarat.create1', compact('application', 'today'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'meeting_date' => 'nullable|date',
            'meeting_time' => 'nullable|date_format:H:i',
            'shipyard_suggestion' => 'nullable|string|max:255',
            'vessel_pic_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
            'vessel_pic_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
            'vessel_pic_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
        ]);

        $files = [
            'vessel_pic_1_path' => 'vessel_pic_1',
            'vessel_pic_2_path' => 'vessel_pic_2',
            'vessel_pic_3_path' => 'vessel_pic_3',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }

        $kickoff = ZonABVesselKickoff::create([
            'application_id' => $application->id,
            'application_type_id' => $application->application_type_id,
            'type_meeting' => '50% Pembinaan',
            'suggested_date' => $validated['meeting_date'],
            'meeting_time' => $validated['meeting_time'],
            'shipyard_suggestion' => $validated['shipyard_suggestion'],
            'vessel_pic_1_path' => $filePaths['vessel_pic_1_path'],
            'vessel_pic_2_path' => $filePaths['vessel_pic_2_path'],
            'vessel_pic_3_path' => $filePaths['vessel_pic_3_path'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        $application->update([
            'application_status_id' => CodeMaster::where('code', '109')->where('type', 'PPV05B')->first()->id,
            'sequence_no' => '109',
            'status' => 'Tarikh Diterima',
            'updated_at' => now(),
        ]);

        return redirect()->route('ppv-mppi-tt.form.index')->with('success', 'Tarikh mesyuarat 50% pembinaan vesel MPPI berjaya dihantar.');

    }
}






