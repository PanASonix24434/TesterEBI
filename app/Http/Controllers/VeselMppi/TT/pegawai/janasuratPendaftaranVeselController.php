<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\Entity;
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
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '120')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.16_sahPemeriksaan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'Pemeriksaan Pendaftaran')->first();

        $today = date('Y-m-d'); 

        $users = User::all();

        //PEGAWAI 1
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $pegawai1 = User::where('entity_id', $entity_level->id) -> get();

        //PEGAWAI 2
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $pegawai2 = User::where('entity_id', $entity_level->id) -> get();

        //PEGAWAI 3
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $pegawai3 = User::where('entity_id', $entity_level->id) -> get();

        return view('app.VeselMppi.TT.pegawai.16_sahPemeriksaan.create1', compact('application', 'today', 'kickoff', 'users', 'pegawai1', 'pegawai2', 'pegawai3'));
    }

    public function save($id, Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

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

        return redirect()->route('ppv-mppi-tt.vessel-inspection-meeting-decision.index', $id)
        ->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->first();

        $today = date('d-m-Y');

        $validated = $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'nama_pengerusi' => 'required|exists:users,id',
            'nama_pengerusi_2' => 'required|exists:users,id',
            'nama_pengerusi_3' => 'nullable|exists:users,id',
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

        // Second recipient from the request input (Pegawai Pemeriksa 1)
        $pemeriksa1 = User::find($validated['nama_pengerusi']);
        $pemeriksa1_name = $pemeriksa1->name;
        $pemeriksa1_email = $pemeriksa1->email;

        // Third recipient from the request input (Pegawai Pemeriksa 2)
        $pemeriksa2 = User::find($validated['nama_pengerusi_2']);
        $pemeriksa2_name = $pemeriksa2->name;
        $pemeriksa2_email = $pemeriksa2->email;

        // Fourth recipient from the request input (Pegawai Pemeriksa 3) - Optional
        $pemeriksa3 = null;
        $pemeriksa3_name = null;
        $pemeriksa3_email = null;
        
        if (!empty($validated['nama_pengerusi_3'])) {
            $pemeriksa3 = User::find($validated['nama_pengerusi_3']);
            $pemeriksa3_name = $pemeriksa3->name;
            $pemeriksa3_email = $pemeriksa3->email;
        }

    
        $meeting_title  = 'JEMPUTAN KE PEMERIKSAAN PENDAFTARAN'; // Change to dynamic if needed
        $meeting_date   = $validated['newdate'] ?? $kickoff->suggested_date;
        $meeting_time   = $validated['new_meeting_time'] ?? $kickoff->meeting_time;
        $shipyard_suggestion = $validated['new_shipyard_suggestion'] ?? $kickoff->shipyard_suggestion;
        $staff          = auth()->user()->name;

            // Protect against missing email
        if (!$primary_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        if (!$pemeriksa1_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel Pegawai Pemeriksa 1.');
        }

        if (!$pemeriksa2_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel Pegawai Pemeriksa 2.');
        }

        // Only check email if Pegawai Pemeriksa 3 is provided
        if (!empty($validated['nama_pengerusi_3']) && !$pemeriksa3_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel Pegawai Pemeriksa 3.');
        }

            // Pack all required data for the email
            $data1 = [
                'name' => $primary_name,
                'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            $data2 = [
                'name' => $pemeriksa1_name,
                'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            $data3 = [
                'name' => $pemeriksa2_name,
                'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            $data4 = [
                'name' => $pemeriksa3_name,
                'vessel' => $application->vessel->no_pendaftaran ?? 'N/A',
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ];

            // Send email using your mailable (make sure mailable accepts $data array)
            Mail::to($primary_recipient_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data1)
            );
            Mail::to($pemeriksa1_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data2)
            );
            Mail::to($pemeriksa2_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data3)
            );
            // Only send email to Pegawai Pemeriksa 3 if they are provided
            if (!empty($validated['nama_pengerusi_3'])) {
                Mail::to($pemeriksa3_email)->send(
                    new \App\Mail\JanaSuratKickoffMeeting($data4)
                );
            }

        $application->update([
            'application_status_id' => CodeMaster::where('code', '121')->where('type', 'PPV05B')->first()->id,
            'sequence_no' => '121',
            'status' => 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel',
            'updated_at' => now(),
        ]);

        return redirect()->route('ppv-mppi-tt.vessel-inspection-meeting-decision.index', $id)
        ->with('success', 'Surat jemputan berjaya dihantar kepada pemohon dan 3 pegawai pemeriksa!');
    }
}






