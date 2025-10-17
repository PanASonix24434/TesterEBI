<?php

namespace App\Http\Controllers\MppiVessel\BDN\pemohon;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use App\Models\ProfileUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;


class permohonanController extends Controller
{

public function index()
    {

        // 1. Get the ID of the 'MPPI-TT' code from CodeMaster
        // Use value('id') to get just the ID, and first() for a single record.
        // Handle case where 'MPPI-TT' code might not exist.
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        // If the CodeMaster entry doesn't exist, return an empty paginated collection
        // or handle the error as appropriate for your application.
        if (is_null($mppiTtCodeId)) {
            // Log::error("Code 'MPPI-TT' not found in CodeMaster table."); // Example for logging
            $applications = MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Returns an empty paginated collection
            $statuses = collect(); // Returns an empty collection for statuses
            return view('app.mppiVessel.BDN.pemohon.1_permohonan.index', compact('applications', 'statuses'));
        }

        // 2. Build the main query for applications
        $applicationsQuery = MppiVesselApplication::with(['user'])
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

        // 5. Get distinct statuses (consider if you need statuses for only MPPI-TT applications or all)
        // If statuses are relevant only to 'MPPI-TT' applications:
        $statuses = MppiVesselApplication::where('application_type_id', $mppiTtCodeId)
                                      ->select('status')
                                      ->distinct()
                                      ->pluck('status');

        // If you need statuses from ALL applications, regardless of type, then:
        // $statuses = MppiVesselApplication::select('status')->distinct()->pluck('status');


        return view('app.mppiVessel.BDN.pemohon.1_permohonan.index1', compact('applications', 'statuses'));
    }

    public function create()
    {
        $user = Auth::user();

        // Get current user ID from Auth (default User model)
        $authUserId = Auth::id();

        // Assuming 'profile_user_id' is referenced in User or you have a way to link them
        $profileUser = ProfileUsers::where('user_id', $authUserId)->first();

	    $vesselTest = Vessel::where('user_id', $authUserId)->get();

     

        // Now use Eloquent relationship
         $vessels = $vesselTest ;

        //  dd($vessels);

	

        // $managedVessels = $profileUser->managedVessels; // Only managed and verified

        $shipyardProposals = [
            (object)['value' => 'Rembau', 'label' => 'Rembau'],
            (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
        ];
        // dd($vessels);

        return view('app.mppiVessel.BDN.pemohon.1_permohonan.create1', compact(
            'user',
            'vessels',
            'shipyardProposals',
            // 'managedVessels',
        ));
    }

//     public function create()
// {
//     $user = Auth::user();
//     $authUserId = Auth::id();

//     // Find the ProfileUsers row linked to this auth user
//     $profileUser = ProfileUsers::where('user_id', $authUserId)->first();

//     if (!$profileUser) {
//         return redirect()->back()->with('error', 'Profile not found for the current user.');
//     }

//     // Get all vessels linked via the pivot (with role & status on the pivot)
//     $vessels = $profileUser->vessels()
//         ->withPivot('role', 'status')
//         ->get();

//     // Only managed & verified vessels (via pivot filters)
//     $managedVessels = $profileUser->vessels()
//         ->wherePivot('role', 'manager')
//         ->wherePivot('status', 'verified')
//         ->get();

//     $shipyardProposals = [
//         (object)['value' => 'Rembau', 'label' => 'Rembau'],
//         (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
//     ];

//     return view(
//         'app.mppiVessel.BDN.pemohon.1_permohonan.create1',
//         compact('user', 'vessels', 'shipyardProposals', 'managedVessels')
//     );
// }
// public function create()
// {

//     $user = Auth::user();
//     $authUserId = Auth::id();

//     $profileUser = ProfileUser::where('user_id', $authUserId)->first(); // ✅ singular


//     if (!$profileUser) {
//         return redirect()->back()->with('error', 'Profile not found for the current user.');
//     }

//     $vessels = $profileUser->vessels()
//         ->withPivot('role', 'status')
//         ->get();

//     $managedVessels = $profileUser->vessels()
//         ->wherePivot('role', 'manager')
//         ->wherePivot('status', 'verified')
//         ->get();

//     $shipyardProposals = [
//         (object)['value' => 'Rembau', 'label' => 'Rembau'],
//         (object)['value' => 'Putrajaya', 'label' => 'Putrajaya'],
//     ];

//     return view(
//         'app.mppiVessel.BDN.pemohon.1_permohonan.create1',
//         compact('user', 'vessels', 'shipyardProposals', 'managedVessels')
//     );
// }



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
            'vessel_id'             => 'required|exists:vessels,id',
            'kelulusan_no'          => 'required',
            'shipyard_proposal'     => 'required',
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
        $application = MppiVesselApplication::create([
            'user_id'                    => $authUserId,
            'application_type_id'        => CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id,
            'application_status_id'      => CodeMaster::where('code', '101')->where('type', 'MPPI-BDN')->first()->id,
            // 'ref_no'                     => "PRK.ML.{$selectedVessel->vessel_no}", // This line should now work correctly
            'vessel_id'                  => $validated['vessel_id'],
            // 'approval_no'                => $selectedVessel->vessel_no, //check balik
            'created_by'                 => $authUserId,
            'updated_by'                 => $authUserId,
            'sequence_no'                => 101,
            'status'                     => 'Permohonan Diterima',

            'general_arrangement_path'       => $filePaths['general_arrangement_path'],
            'appointment_shipyard_letter_path' => $filePaths['appointment_shipyard_letter_path'],
            'ship_surveyor_path'                      =>$validated['shipyard_proposal'],

           

            'is_appeal'                 => false,
            'is_approved'               => false,
            'is_active'                 => true,
        ]);

        // --- ADD THIS DD() LINE ---
        // dd($application);
        // --- END DD() LINE ---

        // This line will only be hit if dd($application) is commented out
        return redirect()->route('mppi-vessel-application-bdn.form.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}