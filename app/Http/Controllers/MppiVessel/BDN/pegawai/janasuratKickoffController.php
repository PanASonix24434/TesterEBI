<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselMinuteMeeting;
use App\Models\MPPI_Vessel\MppiVesselMeetingAttendance;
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

class janasuratKickoffController extends Controller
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
            ->where('sequence_no', '104')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.3_sahMeeting.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $today = date('Y-m-d');

        $users = User::all();

        return view('app.mppiVessel.BDN.pegawai.3_sahMeeting.create1', compact('application', 'kickoff', 'today', 'users'));
    }

    public function save($id, Request $request)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'meeting_place' => 'required|string|max:255',
            'newdate' => 'nullable|date',
            'new_meeting_time' => 'nullable|date_format:H:i',
        ]);

        $kickoff->update([
            'meeting_place' => $request->meeting_place,
            'new_date' => $request->newdate,
            'new_meeting_time' => $request->new_meeting_time,
        ]);

        $kickoff->save();

        // For draft saves, we don't create minute meeting records yet
        // They will be created when the form is finally submitted

        return redirect()->route('mppi-vessel-application-bdn.confirm-meeting.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit($id, Request $request)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $kickoff = MppiVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $request->validate([
            'persetujuan' => 'nullable',
            'meeting_place' => 'required|string|max:255',
            'newdate' => 'nullable',
            'new_meeting_time' => 'nullable',
            'pk_spt_id' => 'required',
            'kcld_kcl_id' => 'required',
            'ppn_id' => 'required',
            'pkej_id' => 'required',
            'kdp_fa_daerah_id' => 'required',
            'kdp_fa_limbungan_id' => 'required',
            'kc_kej_daerah_id' => 'required',
            'kc_kej_limbungan_id' => 'required',
        ]);

        if ($request->persetujuan === 'tidak') {
            $kickoff->update([
                'new_date' => $request->newdate,
                'new_meeting_time' => $request->new_meeting_time,
            ]);
            $kickoff->save();
        }

        // Create minute meeting record
        // $minuteMeeting = MppiVesselMinuteMeeting::create([
        //     'application_id' => $application->id,
        //     'meeting_title' => 'JEMPUTAN KE MESYUARAT KICKOFF',
        //     'meeting_date' => $kickoff->new_date ?? $kickoff->meeting_date,
        //     'meeting_time' => $kickoff->new_meeting_time ?? $kickoff->meeting_time,
        //     // 'meeting_location' => $kickoff->meeting_place ?? 'Jabatan Perikanan Malaysia',
        //     'chairperson_name' => Auth::user()->name,
        //     'secretary_name' => Auth::user()->name,
        //     'reference_number' => MppiVesselMinuteMeeting::generateReferenceNumber(),
        //     'created_by' => Auth::user()->id,
        // ]);

        // Save attendance records for all selected participants
        $positions = [
            'pk_spt_id' => 'PK SPT',
            'pkej_id' => 'PK KEJ',
            'kcld_kcl_id' => 'KCL/KCLD',
            'ppn_id' => 'KC(KEJ)/P(KEJ)',
            'kdp_fa_daerah_id' => 'PPN (Pangkalan)',
            'kdp_fa_limbungan_id' => 'PPN (Limbungan)',
            'kc_kej_daerah_id' => 'KDP/ FA (Pangkalan)',
            'kc_kej_limbungan_id' => 'KDP/ FA (Limbungan)',
        ];

        $attendanceCount = 0;
        foreach ($positions as $field => $position) {
            if ($request->has($field) && $request->$field) {
                try {
                    MppiVesselMeetingAttendance::create([
                        'minute_meeting_id' => $minuteMeeting->id,
                        'user_id' => $request->$field,
                        'position' => $position,
                        'is_present' => false, // Will be updated when meeting is conducted
                    ]);
                    $attendanceCount++;
                } catch (\Exception $e) {
                    Log::error('Error creating attendance record for user ' . $request->$field . ': ' . $e->getMessage());
                }
            }
        }

        // Log::info('Created minute meeting ' . $minuteMeeting->id . ' with ' . $attendanceCount . ' attendance records');

        // Gather all selected participant IDs
        $recipientIds = [
            $request->pk_spt_id,
            $request->kcld_kcl_id,
            $request->ppn_id,
            $request->pkej_id,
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
        $meeting_title = 'JEMPUTAN KE MESYUARAT KICKOFF'; // or get from $kickoff if dynamic
        $meeting_date = $kickoff->new_date ?? $kickoff->meeting_date;
        $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
        $meeting_place = $kickoff->meeting_place ?? 'Jabatan Perikanan Malaysia';
        $vessel = $application->vessel->no_pendaftaran;
        $staff = Auth::user()->name; // or set as needed
        $ref_no = $application->ref_no ?? '-';
        $date = Carbon::now()->format('d/m/Y');

        // Send to all participants
        foreach ($recipients as $recipient) {
            Mail::to($recipient->email)->send(new JanaSuratKickoffMeeting([
                'name' => $recipient->name,
                'vessel' => $vessel,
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
                'vessel' => $vessel,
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
            'application_status_id' => CodeMaster::where('code', '105')->where('type', 'MPPI-BDN')->first()->id,
            'sequence_no' => '105',
            'meeting_date' => $meeting_date,
            'status' => 'Surat Dihantar',
            'updated_at' => now(),
        ]);

        return redirect()->route('mppi-vessel-application-bdn.confirm-meeting.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

    }


}