<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\VeselZonAB\ZonABVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class janasuratPendaftaranVeselController extends Controller
{
    public function index()
    {

        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        // Handle case where 'VeselZonAB-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'VeselZonAB-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '113')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.8_tarikhPendaftaran.index', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::where('id', $id)->first();

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'pendaftaranvesel')->first();

        $users = User::all();
        
        return view('app.VeselZonAB.TT.pegawai.8_tarikhPendaftaran.create', compact('application', 'kickoff', 'users'), ['id' => $id, 'today' => now()->toDateString()]);
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);
        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'pendaftaranvesel')->first();

        // First recipient from the database (application user)
        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        $second_recipient_id = $request->input('pengerusi_id');

        // Second recipient from the request input
        $second_recipient_email = User::where('id', $second_recipient_id)->first()->email;
        $second_name = User::where('id', $second_recipient_id)->first()->name; 
    
        $meeting_title  = 'Mesyuarat Pendaftaran Vesel'; // Change to dynamic if needed
        // Use new date/time/place if provided, else fallback
        $meeting_date   = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null;
        $meeting_time   = $request->input('new_time') ?? ($kickoff ? $kickoff->meeting_time : null);
        $meeting_place  = $request->input('new_place') ?? ($kickoff ? $kickoff->shipyard_suggestion : null);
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
            'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
            'meeting_title' => $meeting_title,
            'meeting_date' => $meeting_date,
            'meeting_time' => $meeting_time,
            'meeting_place' => $meeting_place,
            'staff' => $staff,
            'ref_no' => $application->ref_no ?? '-',
            'date' => \Carbon\Carbon::now()->format('d/m/Y'),
        ];

        $data2 = [
            'name' => $second_name,
            'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
            'meeting_title' => $meeting_title,
            'meeting_date' => $meeting_date,
            'meeting_time' => $meeting_time,
            'meeting_place' => $meeting_place,
            'staff' => $staff,
            'ref_no' => $application->ref_no ?? '-',
            'date' => \Carbon\Carbon::now()->format('d/m/Y'),
        ];

        // Optionally update the kickoff record with new time/place if provided
        if ($kickoff) {
            if ($request->filled('new_time')) {
                $kickoff->meeting_time = $request->input('new_time');
            }
            if ($request->filled('new_place')) {
                $kickoff->shipyard_suggestion = $request->input('new_place');
            }
            $kickoff->save();
        }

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

        return redirect()->route('mppi-vessel-application-veselzonab-tt.inspection-meeting-decision.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar!');
    }
}
