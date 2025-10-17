<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class janasuratPendaftaranVeselController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        // Handle case where 'MPPI-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '120')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.16_sahPemeriksaan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->where('type_meeting', 'Pemeriksaan Pendaftaran')->first();

        $today = date('Y-m-d'); 

        $users = User::all();

        return view('app.mppiVessel.BDN.pegawai.16_sahPemeriksaan.create1', compact('application', 'today', 'kickoff', 'users'));
    }

    public function save($id, Request $request)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'newdate' => 'nullable|date',
            'new_meeting_time' => 'nullable|date_format:H:i',
            'new_shipyard_suggestion' => 'nullable|string|max:255',
        ]);

        $kickoff->update([
            'new_date' => $request->newdate,
            'new_meeting_time' => $request->new_meeting_time,
            'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
        ]);

        // dd($kickoff);

        $kickoff->save();

        return redirect()->route('mppi-vessel-application-bdn.vessel-inspection-meeting-decision.index', $id)
        ->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        $today = date('d-m-Y');

        $validated = $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'nama_pengerusi' => 'required|string|max:255',
            'newdate' => 'nullable|date',
            'new_meeting_time' => 'nullable|date_format:H:i',
            'new_shipyard_suggestion' => 'nullable|string|max:255',
        ]);

        if ($validated['persetujuan'] == 'tidak') {
            $kickoff->update([
                'new_date' => $validated['newdate'],
                'new_meeting_time' => $validated['new_meeting_time'],
                'new_shipyard_suggestion' => $validated['new_shipyard_suggestion'],
            ]);
        }

        // First recipient from the database (application user)
        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        // Second recipient from the request input
        $second_name = User::where('id', $validated['nama_pengerusi'])->first()->name;
        $second_recipient_email = User::where('name', $second_name)->first()->email;

    
        $meeting_title  = 'JEMPUTAN KE PEMERIKSAAN PENDAFTARAN'; // Change to dynamic if needed
        $meeting_date   = $validated['new_date'] ?? $kickoff->suggested_date;
        $meeting_time   = $validated['new_time'] ?? $kickoff->meeting_time;
        $shipyard_suggestion = $validated['new_shipyard_suggestion'] ?? $kickoff->shipyard_suggestion;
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
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            $data2 = [
                'name' => $second_name,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            // Send email using your mailable (make sure mailable accepts $data array)
            // Mail::to($primary_recipient_email)->send(
            //     new \App\Mail\JanaSuratKickoffMeeting($data1)
            // );
            // Mail::to($second_recipient_email)->send(
            //     new \App\Mail\JanaSuratKickoffMeeting($data2)
            // );

        $application->update([
            'application_status_id' => CodeMaster::where('code', '121')->where('type', 'MPPI-BDN')->first()->id,
            'sequence_no' => '121',
            'status' => 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel',
            'updated_at' => now(),
        ]);

        return redirect()->route('mppi-vessel-application-bdn.vessel-inspection-meeting-decision.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar!');
    }
}