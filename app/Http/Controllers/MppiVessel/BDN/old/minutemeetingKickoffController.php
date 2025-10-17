<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselMesyuarat;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class minutemeetingKickoffController extends Controller
{
    public function index()
    {
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Mula Mesyuarat Kickoff')
            ->where('sequence_no', '106')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.5_minutemeetingKickoff.index', compact('applications'));
    }

    public function create($id)
    {
        $namaLimbunganList = User::all();

        return view('app.mppiVessel.BDN.pegawai.5_minutemeetingKickoff.create', compact('id', 'namaLimbunganList'));
    }

    public function submit(Request $request, $id)
    {

        
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();
        $application = MppiVesselApplication::find($id);

        // dd($request->all(), $kickoff, $application);


        $user = Auth::user();

        // Get current user ID from Auth (default User model)
        $authUserId = Auth::id();

        $validated = $request->validate([

            'dokumen_minit' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'no_rujukan_minit' => 'required',
            'tarikh_minit' => 'required',
            'nama_limbungan' => 'required',
            'lokasi_limbungan' => 'required',
            'daerah_limbungan' => 'required',
            'negeri_limbungan' => 'required',
            'tarikh_mula_projek' => 'required',
            'tarikh_siap_projek' => 'required',
            'tempoh_projek' => 'required',
        ]);

        $file = $request->file('dokumen_minit');
        $filePaths = $request->file('dokumen_minit')->store('dokumen_minit', 'public');

        // dd($validated);

        $applications = MppiVesselMesyuarat::create([
            'application_id' => $application->id,
            'kickoff_id' => $kickoff->id,

            'dokumen_minit_path' => $filePaths,
            'reference_no' => $validated['no_rujukan_minit'],
            'mesyuarat_date' => $validated['tarikh_minit'],

            'limbungan_name' => $validated['nama_limbungan'],
            'limbungan_location' => $validated['lokasi_limbungan'],
            'limbungan_district' => $validated['daerah_limbungan'],
            'limbungan_state' => $validated['negeri_limbungan'],
            'start_project' => $validated['tarikh_mula_projek'],
            'end_project' => $validated['tarikh_siap_projek'],
            'duration' => $validated['tempoh_projek'],

            'created_by' => $authUserId,
            'created_at' => now(),

        ]);

        $application->status = 'Pengisian Minute Mesyuarat';
        $application->sequence_no++;
        $application->save();

        return redirect()->route('vessel-application-bic.kickoff-minute-meeting.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}