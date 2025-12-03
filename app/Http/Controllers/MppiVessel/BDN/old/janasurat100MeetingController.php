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

class janasurat100MeetingController extends Controller
{
    public function index()
    {
        // Fetch applications, adjust relationships as you need (with user, status, etc)
        $applications = MppiVesselApplication::with(['user', 'applicationStatus'])
            ->orderBy('created_at', 'desc')
            ->where('status', '100% Pembinaan Vesel')
            ->where('sequence_no', '113')   
            ->get();

        return view('app.mppiVessel.BDN.pegawai.10_sah100mesyuarat.index', compact('applications'));
    }
    public function create($id)
    {
        // Find by application_id
        $kickoff = MppiVesselKickoff::where('application_id', $id)
        ->where('type_meeting', '100pembinaanvesel')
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

        $users = User::all();

        return view('app.mppiVessel.BDN.pegawai.10_sah100mesyuarat.create', [
            'id'           => $id,
            'meeting_date' => $meeting_date,
            'users'        => $users,
            'today'        => now()->toDateString(),
            'application'  => $application,])
        ;
    }
    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();
        $log = MppiVesselKickoff::where('application_id', $id)->first();

        $recipient_email = $application->user->email ?? null;
        $name           = $application->user->name;;
        $meeting_title  = 'Mesyuarat 100% Pembinaan Vesel'; // Change to dynamic if needed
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

        $log->updated_by = Auth::user()->id;
        $log->save();

        $application->sequence_no++;
        $application->status = 'Permulaan 100% Pembinaan Vesel';
        $application->save();

        return redirect()->route('vessel-application-bic.100-vessel-construction-confirmation.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar!');
    }
}