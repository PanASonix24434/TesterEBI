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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class sokonganUlasanController extends Controller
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
            ->where('sequence_no', '103') // Sokongan Ulasan is at sequence 103
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.2_sokonganUlasan.index', compact('reviews'));
    }

    public function review($id)
    {
        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $vessels = Vessel::where('id', $application->vessel_id)->first();

        // Get existing log for this application
        $log = ZonABVesselLog::where('application_id', $id)
            ->where('sequence_no', '103')
            ->first();

        return view('app.VeselZonAB.TT.pegawai.2_sokonganUlasan.create', compact('application', 'vessels', 'log'));
    }

    public function submit(Request $request, $id)
    {
        $validated = $request->validate([
            'support_status' => 'required|in:0,1',        // 0 = Tidak Sokong, 1 = Sokong
            'ulasan'        => 'nullable|string',         // Ulasan if tidak sokong
            'additional_files' => 'nullable|array',
            'additional_files.*.file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
            'additional_files.*.name' => 'nullable|string|max:255',
        ]);

        // Handle file uploads
        $uploadedFiles = [];
        if ($request->has('additional_files')) {
            foreach ($request->additional_files as $index => $fileData) {
                if (isset($fileData['file']) && $fileData['file']->isValid()) {
                    $file = $fileData['file'];
                    $fileName = $fileData['name'] ?? $file->getClientOriginalName();
                    $path = $file->store('mppi-vessel-tt/sokongan-ulasan/' . $id, 'public');
                    
                    $uploadedFiles[] = [
                        'name' => $fileName,
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType(),
                    ];
                }
            }
        }

        // Save to log
        $log = ZonABVesselLog::updateOrCreate(
            [
                'application_id' => $id,
                'sequence_no' => 103,
            ],
            [
                'application_status_id' => null,
                'remarks' => $request->input('ulasan'),
                'support_flag' => $request->input('support_status'),
                'additional_files' => json_encode($uploadedFiles), // Store file info as JSON
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]
        );

        $application = ZonABVesselApplication::find($id);
        if ($application) {
            if ($request->input('support_status') == 0) {
                $application->status = 'Tidak Disokong'; // Not Supported
                $application->sequence_no = 100; // Reset to initial state
            } elseif ($request->input('support_status') == 1) {
                $application->status = 'Disokong oleh FA(D)'; // Supported by FA(D)
                $application->sequence_no = 104; // Move to next step (vessel inspection meeting)
            }
            $application->save();
        }   

        return redirect()
            ->route('mppi-vessel-application-veselzonab-tt.sokongan-ulasan.index')
            ->with('success', 'Sokongan Ulasan berjaya disimpan.');
    }
}
