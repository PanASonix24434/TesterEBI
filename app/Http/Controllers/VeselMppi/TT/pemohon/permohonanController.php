<?php

namespace App\Http\Controllers\VeselMppi\TT\pemohon;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class permohonanController extends Controller
{

public function index()
    {

        // 1. Get the ID of the 'PPV05B' code from CodeMaster
        // Use value('id') to get just the ID, and first() for a single record.
        // Handle case where 'PPV05B' code might not exist.
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // If the CodeMaster entry doesn't exist, return an empty paginated collection
        // or handle the error as appropriate for your application.
        if (is_null($mppiTtCodeId)) {
            // Log::error("Code 'PPV05B' not found in CodeMaster table."); // Example for logging
            $applications = ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Returns an empty paginated collection
            $statuses = collect(); // Returns an empty collection for statuses
            return view('app.VeselMppi.TT.pemohon.1_permohonan.index', compact('applications', 'statuses'));
        }

        // 2. Build the main query for applications
        $applicationsQuery = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            // Filter by the correct foreign key linking to CodeMaster (e.g., 'application_type_id')
            ->where('application_type_id', $mppiTtCodeId)
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc');

        // 3. Conditionally filter by authenticated user (if it's a "pemohon" view)
        // If this is an admin view showing ALL applications of this type, remove this block.
        $userId = Auth::id();
        // if ($userId) {
            // $applicationsQuery->where('user_id', $userId);
        // }

        // 4. Apply pagination to the filtered and eager-loaded query
        $applications = $applicationsQuery->paginate(10);

        // 5. Get distinct statuses (consider if you need statuses for only PPV05B applications or all)
        // If statuses are relevant only to 'PPV05B' applications:
        $statuses = ZonABVesselApplication::where('application_type_id', $mppiTtCodeId)
                                      ->select('status')
                                      ->distinct()
                                      ->pluck('status');

        // If you need statuses from ALL applications, regardless of type, then:
        // $statuses = ZonABVesselApplication::select('status')->distinct()->pluck('status');


        return view('app.VeselMppi.TT.pemohon.1_permohonan.index1', compact('applications', 'statuses'));
    }

    public function create()
    {
        $user = Auth::user();
        
        // Get vessels for the dropdown
        $vessels = Vessel::where('is_active', true)->get();
        
        // Get shipyard proposals (you may need to adjust this based on your data structure)
        $shipyardProposals = collect([
            (object)['value' => 'Klang', 'label' => 'Klang'],
            (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
            (object)['value' => 'Kuala Berang', 'label' => 'Kuala Berang'],
            // Add more shipyards as needed
        ]);

        return view('app.VeselMppi.TT.pemohon.1_permohonan.create1', compact(
            'user',
            'vessels',
            'shipyardProposals'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $authUserId = Auth::id();

        // 1. Validate the input
        $validated = $request->validate([
            'geran_vesel_file'       => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_jual_beli_file'   => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_kelulusan_file'   => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'vessel_id'              => 'required|exists:vessels,id',
            'kelulusan_no'           => 'required|string|max:255',
            'shipyard_proposal'      => 'required|string|max:255',
        ]);

        // 2. Handle file uploads
        $files = [
            'general_arrangement_path'          => 'geran_vesel_file',
            'appointment_shipyard_letter_path'  => 'surat_jual_beli_file',
            'ship_surveyor_path'                => 'surat_kelulusan_file',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }

        // 3. Get vessel details
        $vessel = Vessel::findOrFail($validated['vessel_id']);
        
        // 4. Store the application
        $application = ZonABVesselApplication::create([
            'user_id'                    => $authUserId,
            'application_type_id'        => CodeMaster::where('code', 'PPV05B')->first()->id,
            'application_status_id'      => CodeMaster::where('code', '101')->where('type', 'PPV05B')->first()->id,
            'ref_no'                     => "PRK.ML.{$vessel->no_pendaftaran}",
            'vessel_id'                  => $validated['vessel_id'], // Store vessel ID
            'approval_no'                => $validated['kelulusan_no'],
            'created_by'                 => $authUserId,
            'updated_by'                 => $authUserId,
            'sequence_no'                => 101,
            'status'                     => 'Permohonan Diterima',

            'general_arrangement_path'       => $filePaths['general_arrangement_path'],
            'appointment_shipyard_letter_path' => $filePaths['appointment_shipyard_letter_path'],
            'ship_surveyor_path'                => $filePaths['ship_surveyor_path'],
            'shipyard'                      => $validated['shipyard_proposal'],

            'is_appeal'                 => false,
            'is_approved'               => false,
            'is_active'                 => true,
        ]);

        // --- ADD THIS DD() LINE ---
        // dd($application);
        // --- END DD() LINE ---

        // This line will only be hit if dd($application) is commented out
        return redirect()->route('ppv-mppi-tt.form.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}






