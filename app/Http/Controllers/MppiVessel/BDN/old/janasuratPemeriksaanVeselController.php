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

class janasuratPemeriksaanVeselController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $userId = Auth::id();

        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Penetapan Tarikh Pemeriksaan Vesel')
            ->where('sequence_no', '122')
            ->get();

        return view('app.mppiVessel.BDN.pegawai.16_sahPemeriksaan.index', compact('applications'));
    }

    public function create($id)
    {
        // Find by application_id
        $kickoff = MppiVesselKickoff::where('application_id', $id)
        ->where('type_meeting', 'pemeriksaanvesel')
        ->where('application_type', 'BDN')
        ->first();

        $application = MppiVesselApplication::with([
                'user',                 // Applicant details
                'vessel',               // Vessel details
                'applicationStatus',    // Current status name
                // Add any other relationships needed to display files or other form data
                // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        // Prefer new_date if exists, otherwise suggested_date
        $meeting_date = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null
        ;

        $nama = User::all();

        return view('app.mppiVessel.BDN.pegawai.16_sahPemeriksaan.create', [
            'id'           => $id,
            'meeting_date' => $meeting_date,
            'nama'         => $nama,
            'today'        => now()->toDateString(),
            'application'  => $application,])
        ;
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        // First recipient from the database (application user)
        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        // Second recipient from the request input
        $second_name = $request->input('nama_pengerusi');
        $second_recipient_email = User::where('name', $second_name)->first()->email;
    
        $meeting_title  = 'Mesyuarat Pemeriksaan Vesel'; // Change to dynamic if needed
        $meeting_date   = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null;
        $staff          = auth()->user()->name;

            // Protect against missing email
        if (!$primary_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        if (!$second_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

            // Pack all required data for the email
            $data1 = [
                'name' => $primary_name,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'staff' => $staff,
            ];

            $data2 = [
                'name' => $second_name,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'staff' => $staff,
            ];

            // Send email using your mailable (make sure mailable accepts $data array)
            Mail::to($primary_recipient_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data1)
            );
            Mail::to($second_recipient_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data2)
            );


        $application->sequence_no++;
        $application->status = 'Pemeriksaan Vesel';
        $application->save();

        return redirect()->route('vessel-application-bic.vessel-inspection-meeting-decision.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar!');
}
}