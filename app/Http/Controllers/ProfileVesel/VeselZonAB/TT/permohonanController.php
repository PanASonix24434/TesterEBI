<?php

namespace App\Http\Controllers\VeselZonAB\TT;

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

        // 1. Get the ID of the 'VeselZonAB-TT' code from CodeMaster
        // Use value('id') to get just the ID, and first() for a single record.
        // Handle case where 'VeselZonAB-TT' code might not exist.
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        // If the CodeMaster entry doesn't exist, return an empty paginated collection
        // or handle the error as appropriate for your application.
        if (is_null($mppiTtCodeId)) {
            // Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table."); // Example for logging
            $applications = ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Returns an empty paginated collection
            $statuses = collect(); // Returns an empty collection for statuses
            return view('app.VeselZonAB.TT.pemohon.1_permohonan.index', compact('applications', 'statuses'));
        }

        // 2. Build the main query for applications
        $applicationsQuery = ZonABVesselApplication::with(['user'])
            // Filter by the correct foreign key linking to CodeMaster (e.g., 'application_type_id')
            ->where('application_type_id', $mppiTtCodeId)
            ->orderBy('created_at', 'desc');

        // 3. Conditionally filter by authenticated user (if it's a "pemohon" view)
        // If this is an admin view showing ALL applications of this type, remove this block.
        $userId = Auth::id();
        // if ($userId) {
            // $applicationsQuery->where('user_id', $userId);
        // }

        // 4. Apply pagination to the filtered and eager-loaded query
        $applications = $applicationsQuery->paginate(10);

        // 5. Get distinct statuses (consider if you need statuses for only VeselZonAB-TT applications or all)
        // If statuses are relevant only to 'VeselZonAB-TT' applications:
        $statuses = ZonABVesselApplication::where('application_type_id', $mppiTtCodeId)
                                      ->select('status')
                                      ->distinct()
                                      ->pluck('status');

        // If you need statuses from ALL applications, regardless of type, then:
        // $statuses = ZonABVesselApplication::select('status')->distinct()->pluck('status');


        return view('app.VeselZonAB.TT.pemohon.1_permohonan.index', compact('applications', 'statuses'));
    }


public function create()
    {
        $user = Auth::user();

        // Get current user ID from Auth (default User model)
        $authUserId = Auth::id();

        // Assuming 'profile_user_id' is referenced in User or you have a way to link them
         $profileUser = ProfileUsers::where('user_id', $authUserId)->first();

        // Now use Eloquent relationship
         $vessels = $profileUser->vessels;

        $managedVessels = $profileUser->managedVessels; // Only managed and verified

        $limbungan = [
            (object)['value' => 'Rembau', 'label' => 'Rembau'],
            (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
        ];

        return view('app.VeselZonAB.TT.pemohon.1_permohonan.create', compact(
            'user',
            'vessels',
            'limbungan',
            'managedVessels',
        ));
    }

public function store(Request $request)
    {
       $user = Auth::user();
        $authUserId = Auth::id();

        $profileUser = ProfileUsers::where('user_id', $authUserId)->first();
        // You don't actually need $vessels = $profileUser->vessels; here for ref_no,
        // as you're using $selectedVessel, but it's not hurting anything.

        // 1. Validate the input
        $validated = $request->validate([
            'geran_vesel_file'      => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_jual_beli_file'  => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_kelulusan_file'  => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'vessel_id'             => 'required|exists:vessels,id',
            'kelulusan_no'          => 'required',
        ]);

        // Get the specific Vessel model that was selected
        $selectedVessel = Vessel::find($validated['vessel_id']);

        if (!$selectedVessel) {
            // This should ideally not happen due to the 'exists' validation rule
            return redirect()->back()->with('error', 'Vesel yang dipilih tidak sah.');
        }

        // 2. Handle file uploads
        $files = [
            'general_arrangement_path'       => 'geran_vesel_file',
            'appointment_shipyard_letter_path' => 'surat_jual_beli_file',
            'ship_surveyor_path'             => 'surat_kelulusan_file',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }

        // 3. Store the application
        $application = ZonABVesselApplication::create([
            'user_id'                    => $authUserId,
            'application_type_id'        => CodeMaster::where('code', 'VeselZonAB-TT')->first()->id,
            'application_status_id'      => null,
            'ref_no'                     => "PRK.ML.{$selectedVessel->no_pendaftaran}", // This line should now work correctly
            'vessel_id'                  => $validated['vessel_id'],
            'approval_no'                => $selectedVessel->approval_no,
            'created_by'                 => $authUserId,
            'updated_by'                 => $authUserId,
            'sequence_no'                => 101,
            'status'                     => 'Dalam Proses',

            'general_arrangement_path'       => $filePaths['general_arrangement_path'],
            'appointment_shipyard_letter_path' => $filePaths['appointment_shipyard_letter_path'],
            'ship_surveyor_path'             => $filePaths['ship_surveyor_path'],

            'is_appeal'                 => false,
            'is_approved'               => false,
            'is_active'                 => true,
        ]);

        // --- ADD THIS DD() LINE ---
        // dd($application);
        // --- END DD() LINE ---

        // This line will only be hit if dd($application) is commented out
        return redirect()->route('mppi-vessel-application-veselzonab-tt.form.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}
