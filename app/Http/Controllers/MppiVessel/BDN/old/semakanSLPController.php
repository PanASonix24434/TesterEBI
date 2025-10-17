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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Http\Request;

class semakanSLPController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Mengisi SLP')
            ->where('sequence_no', '120')
            // ->where('user_id', $userId)
            ->get();


        return view('app.mppiVessel.BDN.pegawai.15_semakanSLP.index', compact('applications'));
    }

    public function create($id)
    {
        $applications = MppiVesselApplication::where('id', $id)->first();

        $slp = MppiVesselSlp::where('application_id', $id)->first();

        return view('app.mppiVessel.BDN.pegawai.15_semakanSLP.create', compact('applications', 'slp'));
    }

    public function submit(Request $request, $id)
    {
        $applications = MppiVesselApplication::find($id);

        $validated = $request->validate([
            "status_semakan" => "required",
            "ulasan" => "required",
        ]);

        // dd($validated, $id);

        if ($validated['status_semakan'] == 0){
            $log = MppiVesselLog::create([
                'application_id'        => $id,
                'remarks'               => $validated['ulasan'],
                'sequence_no'           => $applications->sequence_no,        // match form input name
                'review_flag'           => $validated['status_semakan'], // match form input name
                'created_by'            => auth()->id(),
                'is_active'             => 1,
            ]);

            $applications->status = 'Ditolak';
            $applications->save();
        }else {
            $log = MppiVesselLog::create([
                'application_id'        => $id,
                'remarks'               => $validated['ulasan'],
                'sequence_no'           => $applications->sequence_no,        // match form input name
                'review_flag'           => $validated['status_semakan'], // match form input name
                'created_by'            => auth()->id(),
                'is_active'             => 1,
            ]);

            $applications->sequence_no++;
            $applications->status = 'Semakan SLP - FA(D)';
            $applications->save();
        }

        return redirect()->route('vessel-application-bic.slp-activity-review.index')->with('success', 'Semakan & Ulasan berjaya disimpan.');
    }
}