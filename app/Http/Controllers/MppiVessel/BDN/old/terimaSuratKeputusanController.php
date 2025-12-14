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

class terimaSuratKeputusanController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Penjanaan Surat Keputusan')
            ->where('sequence_no', '118')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pemohon.5_suratKeputusan.index', compact('applications'));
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

        return view('app.mppiVessel.BDN.pemohon.5_suratKeputusan.create', compact('applications', 'laporan'));
    }

    public function submit($id)
    {
        $applications = MppiVesselApplication::findOrFail($id);

        $applications->status = 'Terima Surat Keputusan';
        $applications->sequence_no++;
        $applications->save();

         return redirect()->route('vessel-application-bic.acceptance-letter.index');
    }
}