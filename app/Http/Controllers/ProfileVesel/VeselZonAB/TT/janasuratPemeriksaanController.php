<?php

namespace App\Http\Controllers\VeselZonAB\TT;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class janasuratPemeriksaanController extends Controller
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
            ->where('sequence_no', '105')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.TT.pegawai.4_pengesahanTarikh.index', compact('reviews'));
    }

     public function create($id)
    {
        // Get the application_type_id for 'VeselZonAB-TT' from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-TT')->value('id');

        // Find by application_id
        $kickoff = ZonABVesselKickoff::where('application_id', $id)
        ->where('type_meeting', 'pemeriksaanvesel')
        ->where('application_type_id', $mppiTtCodeId)
        ->first();

        $application = ZonABVesselApplication::with([
                'user',                 // Applicant details
                'vessel',               // Vessel details
                'applicationStatus',    // Current status name
                // Add any other relationships needed to display files or other form data
                // e.g., 'uploadedDocuments', 'reviewDetails' if review is a separate model
        ])->findOrFail($id);

        $meeting_date = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null
        ;


        $users = User::all();

        return view('app.VeselZonAB.TT.pegawai.4_pengesahanTarikh.create', [
            'id'           => $id,
            'users'         => $users,
            'kickoff'      => $kickoff,
            'meeting_date' => $meeting_date,
            'today'        => now()->toDateString(),
            'application'  => $application,])
        ;
    }

    public function submit(Request $request, $id)
    {
        // Validate the form data
        $validated = $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'tarikh_baru' => 'nullable|date|after_or_equal:today',
            'masa_baru' => 'nullable|date_format:H:i',
        ]);

        $application = ZonABVesselApplication::findOrFail($id);
        $kickoff = ZonABVesselKickoff::where('application_id', $id)->first();

        // If "Tidak" is selected and new date/time provided, update the kickoff record
        if ($validated['persetujuan'] === 'tidak' && $validated['tarikh_baru']) {
            if ($kickoff) {
                $kickoff->update([
                    'new_date' => $validated['tarikh_baru'],
                    'new_meeting_time' => $validated['masa_baru'],
                ]);
            }
        }

        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        $meeting_title  = 'Mesyuarat Pemeriksaan Vesel'; // Change to dynamic if needed
        $meeting_date   = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null;
        $meeting_time = $kickoff
            ? ($kickoff->new_meeting_time ?? $kickoff->meeting_time)
            : null;
        $shipyard_suggestion = $kickoff->shipyard_suggestion ?? null;
        $staff          = auth()->user()->name;

        if (!$primary_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        $data = [
                'name' => $primary_name,
                'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'meeting_place' => $shipyard_suggestion,
                'staff' => $staff,
                'ref_no' => $application->ref_no ?? '-',
                'date' => \Carbon\Carbon::now()->format('d/m/Y'),
            ];
        
        Mail::to($primary_recipient_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data)
            );
        
        $application->sequence_no++;
        $application->status = 'Pemeriksaan Vesel';
        $application->save();

        return redirect()->route('mppi-vessel-application-veselzonab-tt.vessel-inspection-meeting-decision.index')->with('success', 'Jana surat mesyuarat pemeriksaan vesel telah dihantar.');
    }
}
