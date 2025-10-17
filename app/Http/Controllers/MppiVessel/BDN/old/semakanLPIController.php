<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
use App\Models\MPPI_Vessel\MppiVesselMesyuaratLog;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class semakanLPIController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Pengisian Borang LPI')
            ->where('sequence_no', '124')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.18_semakanLPI.index', compact('applications'));
    }

        public function create($id)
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

        $user = MppiVesselApplication::find($id)->user;

        $profileUser = ProfileUsers::where('user_id', $user->id)->first();

        $vessels = $profileUser->vessels;

        $registration_number = Vessel::where('id', $vessels)->first();

        return view('app.mppiVessel.BDN.pegawai.18_semakanLPI.create', compact('application', 'user', 'vessels', 'registration_number'));
    }
}