<?php

namespace App\Http\Controllers\VeselZonAB\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\Entity;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Carbon\Carbon;

class janasurat100pembinaanController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'VeselZonAB-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'VeselZonAB-BDN')->value('id');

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
            ->where('sequence_no', '122')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselZonAB.BDN.pegawai.10_sah100mesyuarat.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', '100% Pembinaan')->first();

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


        return view('app.VeselZonAB.BDN.pegawai.8_sah50mesyuarat.create1', compact('application', 'kickoff', 'today', 'users', 'pegawai1', 'pegawai2', 'pegawai3'));
    }

    public function save($id, Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', '100% Pembinaan')->first();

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

        return redirect()->route('mppi-vessel-application-veselzonab.100-vessel-construction-confirmation.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit($id, Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', '100% Pembinaan')->first();

        // dd($request->all());

        $request->validate([
            'persetujuan' => 'nullable',
            'newdate' => 'nullable',
            'new_meeting_time' => 'nullable',
            'new_shipyard_suggestion' => 'nullable',

            'pk_spt_id' => 'required',
            'kcld_kcl_id' => 'required',
            'ppn_id' => 'required',
            'kdp_fa_daerah_id' => 'required',
            'kdp_fa_limbungan_id' => 'required',
            'kc_kej_daerah_id' => 'required',
            'kc_kej_limbungan_id' => 'required',
        ]);

        // dd($request->all());

        if ($request->persetujuan === 'tidak') {
            $kickoff->update([
                'new_date' => $request->newdate,
                'new_meeting_time' => $request->new_meeting_time,
                'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
            ]);
            $kickoff->save();
        }

        // Gather all selected participant IDs
        $recipientIds = [
            $request->pk_spt_id,
            $request->kcld_kcl_id,
            $request->ppn_id,
            $request->kdp_fa_daerah_id,
            $request->kdp_fa_limbungan_id,
            $request->kc_kej_daerah_id,
            $request->kc_kej_limbungan_id,
        ];
        $recipientIds = array_unique(array_filter($recipientIds));
        $recipients = User::whereIn('id', $recipientIds)->get();
        $applicant = $application->user;

        // dd($recipients);

        // Prepare meeting info
        $meeting_title = 'JEMPUTAN KE MESYUARAT 100% PEMBINAAN'; // or get from $kickoff if dynamic
        $meeting_date = $kickoff->new_date ?? $kickoff->meeting_date;
        $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
        $meeting_place = $kickoff->new_shipyard_suggestion ?? $kickoff->shipyard_suggestion ?? 'Jabatan Perikanan Malaysia';
        $staff = Auth::user()->name; // or set as needed
        $ref_no = $application->ref_no ?? '-';
        $date = Carbon::now()->format('d/m/Y');

        // Send to all participants
        foreach ($recipients as $recipient) {
            Mail::to($recipient->email)->send(new JanaSuratKickoffMeeting([
                'name' => $recipient->name,
                'vessel' => $application->vessel->no_pendaftaran,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'meeting_place' => $meeting_place,
                'staff' => $staff,
                'ref_no' => $ref_no,
                'date' => $date,
            ]));
        }

        // Send to applicant if not already in recipients
        if (!$recipients->contains('id', $applicant->id)) {
            Mail::to($applicant->email)->send(new JanaSuratKickoffMeeting([
                'name' => $applicant->name,
                'vessel' => $application->vessel->no_pendaftaran,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'meeting_place' => $meeting_place,
                'staff' => $staff,
                'ref_no' => $ref_no,
                'date' => $date,
            ]));
        }

        $application->update([
            'application_status_id' => CodeMaster::where('code', '113')->where('type', 'VeselZonAB-BDN')->first()->id,
            'sequence_no' => '113',
            'status' => 'Surat Dihantar',
            'updated_at' => now(),
        ]);

        return redirect()->route('mppi-vessel-application-veselzonab.100-vessel-construction-confirmation.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

    }
}
