<?php

namespace App\Http\Controllers\MppiVessel\TT;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class janasuratPemeriksaanController extends Controller
{
    public function index()
    {

        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'MPPI-TT')->value('id');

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
            ->where('sequence_no', '103')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.TT.pegawai.2_pengesahanTarikh.index', compact('reviews'));
    }

     public function create($id)
    {
        // Find by application_id
        $kickoff = MppiVesselKickoff::where('application_id', $id)
        ->where('type_meeting', 'pemeriksaanvesel')
        ->where('application_type', 'TT')
        ->first();

        $application = MppiVesselApplication::with([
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

        return view('app.mppiVessel.TT.pegawai.2_pengesahanTarikh.create', [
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
        $application = MppiVesselApplication::findOrFail($id);
        $kickoff = MppiVesselKickoff::where('application_id', $id)->first();

        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        $meeting_title  = 'Mesyuarat Pemeriksaan Vesel'; // Change to dynamic if needed
        $meeting_date   = $kickoff
            ? ($kickoff->new_date ?? $kickoff->suggested_date)
            : null;
        $meeting_time = $kickoff->meeting_time ?? null;
        $shipyard_suggestion = $kickoff->shipyard_suggestion ?? null;
        $staff          = auth()->user()->name;

        if (!$primary_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        $data = [
                'name' => $primary_name,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'shipyard_suggestion' => $shipyard_suggestion,
                'staff' => $staff,
            ];
        
        Mail::to($primary_recipient_email)->send(
                new \App\Mail\JanaSuratKickoffMeeting($data)
            );
        
        $application->sequence_no++;
        $application->status = 'Pemeriksaan Vesel';
        $application->save();

        return redirect()->route('mppi-vessel-application-tt.vessel-inspection-meeting-decision.index')->with('success', 'Jana surat mesyuarat pemeriksaan vesel telah dihantar.');
    }
}