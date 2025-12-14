<?php

namespace App\Http\Controllers\VeselZonAB\TT\pemohon;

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

class tarikh100pembinaanController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV03B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV03B')->value('id');

        // Handle case where 'PPV03B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV03B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '111')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV03B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pemohon.4_100mesyuarat.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $today = date('Y-m-d');

        return view('app.VeselZonAB.TT.pemohon.4_100mesyuarat.create1', compact('application', 'today'));
    }

    public function submit(Request $request, $id)
    {

        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'meeting_date' => 'nullable|date',
            'meeting_time' => 'nullable|date_format:H:i',
            'shipyard_suggestion' => 'nullable|string|max:255',
            'vessel_pic_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_pic_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_pic_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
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
            'type_meeting' => '100% Pembinaan',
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
            'application_status_id' => CodeMaster::where('code', '112')->where('type', 'PPV03B')->first()->id,
            'sequence_no' => '112',
            'status' => 'Tarikh Diterima',
            'updated_at' => now(),
        ]);

        return redirect()->route('ppv-ab-tt.form.index')->with('success', 'Tarikh mesyuarat 100% pembinaan vesel MPPI berjaya dihantar.');

    }
}
