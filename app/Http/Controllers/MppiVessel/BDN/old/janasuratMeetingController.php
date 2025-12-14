<?php

namespace App\Http\Controllers\MppiVessel\BDN;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class janasuratMeetingController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', 'Tarikh Kickoff Disahkan')
            ->where('sequence_no', '105')   
            ->get();

        return view('app.mppiVessel.BDN.pegawai.4_janasuratMeeting.index', compact('applications'));
    }

    public function create($id)
    {
        // Find by application_id
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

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
            : null;
        
        $users = User::all();

        return view('app.mppiVessel.BDN.pegawai.4_janasuratMeeting.create', [
            'id'           => $id,
            'users' => $users,
            'meeting_date' => $meeting_date,
            'today'        => now()->toDateString(),
            'application'  => $application,]);
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);
        
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        $recipient_email = $application->user->email ?? null;
        $name           = $application->user->name;;
        $meeting_title  = 'Mesyuarat Kick-off Pembinaan Vesel MPPI'; // Change to dynamic if needed
        $meeting_date   = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null;
        $staff          = auth()->user()->name;

        // Protect against missing email
        if (!$recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        // Pack all required data for the email
        $data = [
            'name' => $name,
            'meeting_title' => $meeting_title,
            'meeting_date' => $meeting_date,
            'staff' => $staff,
        ];

        // Send email using your mailable (make sure mailable accepts $data array)
        Mail::to($recipient_email)->send(
            new \App\Mail\JanaSuratKickoffMeeting($data)
        );

        $application->sequence_no++;
        $application->status = 'Mula Mesyuarat Kickoff';
        $application->save();

        return redirect()->route('vessel-application-bic.letter-meeting-generation.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar!');
    }
}