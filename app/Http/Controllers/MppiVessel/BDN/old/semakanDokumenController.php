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

class semakanDokumenController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Pengisian Laporan Mesyuarat 100% Pembinaan Vesel')
            ->where('sequence_no', '115')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.12_semakanLaporan.index', compact('applications'));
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

        $laporan = MppiVesselLaporan::where('application_id', $id)->first();

        return view('app.mppiVessel.BDN.pegawai.12_semakanLaporan.create', compact('applications', 'laporan'));
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::with([
            'user',                 // Applicant details
            'vessel',               // Vessel details
            'applicationStatus',    // Current status name
            // Add any other relationships needed to display files or other form data
            // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required',        // change to your actual input name if different
            'remarks'        => 'nullable|string', // change to 'remarks' if form field name is different
        ]);

        // Save to log (review_flag = review_status, remarks = ulasan)
        $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->input('remarks'),
            'sequence_no'           => $applications->sequence_no,         // match form input name
            'review_flag'           => $request->input('review_status'), // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);

        $applications->status = 'Semakan Laporan 100% Pembinaan Vesel';
        $applications->sequence_no++;
        $applications->save();

        return redirect()->route('vessel-application-bic.review-doc.index')->with('success', 'Permohonan berjaya dihantar!');
    }

}