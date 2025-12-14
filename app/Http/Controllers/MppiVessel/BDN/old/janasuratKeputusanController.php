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

class janasuratKeputusanController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Semakan dan Ulasan KCL/KCLD')
            ->where('sequence_no', '117')
            // ->where('user_id', $userId)
            ->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.14_suratKeputusan.index', compact('applications'));
    }

    public function create($id)
    {
        $applications = MppiVesselApplication::find($id);

        $applicationLogs = MppiVesselLog::where('application_id', $id)->get();

        // dd($applications);

        return view('app.mppiVessel.BDN.pegawai.14_suratKeputusan.create', compact('applications', 'applicationLogs'));
    }

    public function submit(Request $request, $id)
    {
         $validated = $request->validate([
        'review_status' => 'required',
        'ulasan' => 'nullable|string|max:1000',
    ]);

        $application = MppiVesselApplication::find($id);

    // Example: When "Tidak Lengkap", force decision_flag to 0 (tidak lulus)
        if ($validated['review_status'] == '-1') {
            $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
        ]);
            $application->sequence_no++;
            $application->is_approved = 0;
            $application->status = 'Ditolak';
            $application->save();
       } elseif ($validated['review_status'] == '0') {
            $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
            ]);
            $application->sequence_no++;
            $application->is_approved = 0;
            $application->status = 'Tidak Lengkap ';
            $application->save();
       
        } elseif ($validated['review_status'] == '1') {
            $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $validated['ulasan'],
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
            ]);
            $application->sequence_no++;
            $application->status = 'Penjanaan Surat Keputusan';
            $application->is_approved = 1;
            $application->save();
        } else {
            // For 0, you may choose what to do
            $log = MppiVesselLog::create([
            'application_id'        => $id,
            'application_status_id' => null, // or set a status if needed
            'remarks'               => $request->$validated('ulasan'),
            'sequence_no'           => $application->sequence_no,        // match form input name
            'confirmation_flag'     => $validated['review_status'], // match form input name
            'created_by'            => auth()->id(),
            'is_active'             => 1,
             ]);
        }

        return redirect()->route('vessel-application-bic.result-letter-generation.index')->with('success', 'Semakan & Ulasan berjaya disimpan.');
    }


}