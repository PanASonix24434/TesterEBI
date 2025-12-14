<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class semakandanSokonganController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Semakan Laporan 100% Pembinaan Vesel')
            ->where('sequence_no', '116')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.index', compact('applications'));
    }

    public function create($id)
    {
        $applications = MppiVesselApplication::with([
            'user',                 // Applicant details
            'vessel',               // Vessel details
            'applicationStatus',    // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.create', compact('applications'));
    }

    public function viewReport($id)
    {
        $applications = MppiVesselApplication::with([
            'user',                 // Applicant details
            'vessel',               // Vessel details
            'applicationStatus',    // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        $laporan = MppiVesselLaporan::where('application_id', $id)->first();

        return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.view', [
            'applications' => $applications,
            'laporan' => $laporan
        ]);
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_flag' => 'required',        // change to your actual input name if different
            'support_flag' => 'required',
            'remarks'        => 'nullable|string', // change to 'remarks' if form field name is different
        ]);

        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $applications->sequence_no,        // match form input name
            'review_flag'           => $request->input('review_flag'), // match form input name
            'support_flag'          => $request->input('support_flag'),
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $applications->update([
            'sequence_no' => $applications->sequence_no + 1,
            'status' => 'Semakan dan Ulasan KCL/KCLD',
        ]);
        $applications->save();

        return redirect()->route('vessel-application-bic.review-and-support.index')->with('success', 'Semakan & Ulasan berjaya disimpan.');

    }




    
}