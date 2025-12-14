<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class pengesahanController extends Controller
{
    public function index()
    {
    // Fetch logs that are ready for this stage, eager load Application and User
    $logs = MppiVesselLog::with([
            'application.user',
            'application.vessel',
            'application.applicationStatus'
        ])
        ->where('sequence_no', 102)
        ->where('review_flag', 1)
        ->whereHas('application', function ($query) {
            $query->where('status', 'Disemak oleh PPL/PPLD');
        })
        ->get();

    return view('app.mppiVessel.BDN.pegawai.2_pengesahanGA.index', compact('logs'));
    }
        public function review($id)
    {
        // Find the application by its ID, or fail with a 404 error if not found.
        // Eager load necessary relationships for the review page.
        $application = MppiVesselApplication::with([
            'user',                 // Applicant details
            'vessel',               // Vessel details
            'applicationStatus',    // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        // Pass the application data to your review blade view.
        // Make sure the view path matches where you saved your review.blade.php file.
        // Assuming your review blade is at:
        // resources/views/app/mppiVessel/BDN/pegawai/1_semakanDokumen/review.blade.php
        return view('app.mppiVessel.BDN.pegawai.2_pengesahanGA.create', compact('application'));
    }
        public function submit(Request $request, $id)
    {
        

        $validated = $request->validate([
            'confirmtion_status' => 'nullable',  
            'akuan_benar'        => 'nullable',      // change to your actual input name if different
            'ulasan'             => 'nullable|string', // change to 'remarks' if form field name is different
        ]);

        // dd($request->all());
        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'review_flag'           => 1,
            'remarks'               => $request->input('ulasan'),
            'sequence_no'           => 103,      // match form input name
            'confirmation_flag'     => $request->input('confirmation_status'), // match form input name
            'decision_flag'         => $request->input('akuan_benar'),
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $application = MppiVesselApplication::find($id);
        if ($application) {
            if ($request->input('confirmation_status') == 0) {
                $application->status = 'Ditolak'; // Rejected
            } elseif ($application->status == 'Disemak oleh PPL/PPLD') {
                $application->status = 'Disahkan oleh P(KEJ)'; // Reviewed
                $application->sequence_no++;
            }
            $application->save();
        }

        return redirect()
            ->route('vessel-application-bic.ga-review.index')
            ->with('success', 'Pengesahan berjaya disimpan.');

    }
}