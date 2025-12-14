<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselMeetingAttendance;
use App\Models\VeselZonAB\ZonABVesselMeetingInvitation;
use App\Models\VeselZonAB\ZonABVesselMeetingAttendee;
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
use App\Models\Entity;

class janasuratKickoffController extends Controller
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
            ->where('sequence_no', '104')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.3_sahMeeting.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $today = date('Y-m-d');

        $users = User::where('id', $application->user_id);

        $entities = DB::table('entities')
            ->select('id')
            ->where('entity_level', 2)
            ->get();

        $userCollections = [];

        foreach ($entities as $entity) {
            $users = DB::table('users')
                ->select('id','name')
                ->where('entity_id', $entity->id)
                ->get();

            // Skip if not a collection or empty
            if ($users instanceof \Illuminate\Support\Collection && $users->isNotEmpty()) {
                $userCollections[] = $users;
            }
        }

        $pkspt = collect($userCollections)->collapse()->values();

        //KCLD/KCL
        $entities = DB::table('entities')
            ->select('id')
            ->where('entity_level', 4)
            ->get();

        $kdpUserCollections = [];

        foreach ($entities as $entity) {
            $users = DB::table('users')
                ->select('id','name')
                ->where('entity_id', $entity->id)
                ->get();

            // Skip if not a collection or empty
            if ($users instanceof \Illuminate\Support\Collection && $users->isNotEmpty()) {
                $kdpUserCollections[] = $users;
            }
        }

        $kcl = collect($kdpUserCollections)->collapse()->values();

        //PPN
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $ppn = User::where('entity_id', $entity_level->id) -> get();

        //KDP/FA(Daerah)
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $kdpfa = User::where('entity_id', $entity_level->id) -> get();

        //PK(KEJ)
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $pkkej = User::where('entity_id', $entity_level->id) -> get();

        //KC(KEJ)/P(KEJ)
        $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
        $kcpkej = User::where('entity_id', $entity_level->id) -> get();

        //PEMOHON
        $vesel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
        $pemohon = User::where('id', $vesel->user_id) -> latest() -> get(); 
    
        return view('app.VeselMppi.TT.pegawai.3_sahMeeting.create1', compact('application', 'kickoff', 'today', 'users','pkspt', 'kcl', 'ppn', 'kdpfa', 'pkkej','kcpkej', 'pemohon'));
    }

    public function save($id, Request $request)
    {
        try {
            $application = ZonABVesselApplication::findOrFail($id);

            $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

            $request->validate([
                'persetujuan' => 'required|in:ya,tidak',
                'meeting_place' => 'required|string|max:255',
                'newdate' => 'nullable|date',
                'new_meeting_time' => 'nullable|date_format:H:i',
            ], [
                'persetujuan.required' => 'Persetujuan diperlukan.',
                'persetujuan.in' => 'Persetujuan mestilah Ya atau Tidak.',
                'meeting_place.required' => 'Tempat mesyuarat diperlukan.',
                'newdate.date' => 'Format tarikh baru tidak sah.',
                'new_meeting_time.date_format' => 'Format masa baru tidak sah.',
            ]);

            $kickoff->update([
                'meeting_place' => $request->meeting_place,
                'new_date' => $request->newdate,
                'new_meeting_time' => $request->new_meeting_time,
            ]);

            $kickoff->save();

            // For draft saves, we don't create minute meeting records yet
            // They will be created when the form is finally submitted

            return redirect()->route('ppv-mppi-tt.confirm-meeting.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Sila semak maklumat yang dimasukkan.');
        } catch (\Exception $e) {
            Log::error('Error in save method: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa menyimpan draf. Sila cuba lagi.');
        }
    }

    public function submit($id, Request $request)
    {
        try {
            $application = ZonABVesselApplication::findOrFail($id);

            $kickoff = ZonABVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

            $request->validate([
                'persetujuan' => 'nullable',
                'meeting_place' => 'required|string|max:255',
                'newdate' => 'nullable',
                'new_meeting_time' => 'nullable',
                'pkspt_id' => 'required',
                'kcld_kcl_id' => 'required',
                'ppn_id' => 'required',
                'kdpfa_id' => 'required',
                'pkkej_id' => 'required',
                'kcpkej_id' => 'required',
                'pemohon_id' => 'required',
            ], [
                'meeting_place.required' => 'Tempat mesyuarat diperlukan.',
                'pkspt_id.required' => 'PK(SPT) diperlukan.',
                'kcld_kcl_id.required' => 'KCLD/KCL diperlukan.',
                'ppn_id.required' => 'PPN diperlukan.',
                'kdpfa_id.required' => 'KDP/FA(Daerah) diperlukan.',
                'pkkej_id.required' => 'PK(KEJ) diperlukan.',
                'kcpkej_id.required' => 'KC(KEJ)/P(KEJ) diperlukan.',
                'pemohon_id.required' => 'Pemohon diperlukan.',
            ]);

            // dd($request);

        if ($request->persetujuan === 'tidak') {
            $kickoff->update([
                'new_date' => $request->newdate,
                'new_meeting_time' => $request->new_meeting_time,
            ]);
            $kickoff->save();
        }

        // Note: Meeting records will be created when user fills in the minute meeting kickoff form
        // This step only confirms the meeting schedule and sends invitations

        // Gather all selected participant IDs
        $recipientIds = [
            $request->pkspt_id,
            $request->kcld_kcl_id,
            $request->ppn_id,
            $request->kdpfa_id,
            $request->pkkej_id,
            $request->kcpkej_id,
            $request->pemohon_id,
        ];
        $recipientIds = array_unique(array_filter($recipientIds));
        $recipients = User::whereIn('id', $recipientIds)->get();
        $applicant = $application->user;

        

        // Save meeting attendees to meeting_attendees table with null status
        // This will be updated later in the minute meeting kickoff page
        $attendeePositions = [
            'pkspt_id' => 'PK(SPT)',
            'kcld_kcl_id' => 'KCLD/KCL', 
            'ppn_id' => 'PPN',
            'kdpfa_id' => 'KDP/FA(Daerah)',
            'pkkej_id' => 'PK(KEJ)',
            'kcpkej_id' => 'KC(KEJ)/P(KEJ)',
            'pemohon_id' => 'Pemohon'
        ];

        // dd('bodo');

        

        // Clear existing attendees for this application to avoid duplicates
        ZonABVesselMeetingAttendee::where('application_id', $application->id)->delete();

        // Save each attendee
        foreach ($attendeePositions as $field => $position) {
            if ($request->has($field) && $request->$field) {
                $user = User::find($request->$field);
                if ($user) {
                    ZonABVesselMeetingAttendee::create([
                        'application_id' => $application->id,
                        'meeting_id' => null, // Will be set when meeting is created
                        'name' => $user->name,
                        'position' => $position,
                        'type' => 'fixed',
                        'status' => null, // Status will be updated in minute meeting page
                        'display_order' => array_search($field, array_keys($attendeePositions)) + 1,
                    ]);
                }
            }
        }


        // Prepare meeting info
        $meeting_title = 'JEMPUTAN KE MESYUARAT KICKOFF'; // or get from $kickoff if dynamic
        $meeting_date = $kickoff->new_date ?? $kickoff->suggested_date;
        $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
        $meeting_place = $kickoff->meeting_place ?? 'Jabatan Perikanan Malaysia';
        $vessel = $application->vessel->no_pendaftaran;
        $staff = Auth::user()->name; // or set as needed
        $ref_no = $application->ref_no ?? '-';
        $date = Carbon::now()->format('d/m/Y');

        // Send to all participants
        foreach ($recipients as $recipient) {
            try {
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
            } catch (\Exception $e) {
                Log::error('Failed to send email to ' . $recipient->email . ': ' . $e->getMessage());
                // Continue processing even if email fails
            }
        }

        // Send to applicant if not already in recipients
        if (!$recipients->contains('id', $applicant->id)) {
            try {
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
            } catch (\Exception $e) {
                Log::error('Failed to send email to applicant ' . $applicant->email . ': ' . $e->getMessage());
                // Continue processing even if email fails
            }
        }

        // Get the CodeMaster record safely
        $codeMaster = CodeMaster::where('code', '105')->where('type', 'PPV05B')->first();
        if (!$codeMaster) {
            Log::error('CodeMaster record with code 105 and type PPV05B not found');
            throw new \Exception('Application status configuration not found');
        }

        $application->update([
            'application_status_id' => $codeMaster->id,
            'sequence_no' => '105',
            'meeting_date' => $meeting_date,
            'status' => 'Surat Dihantar',
            'updated_at' => now(),
        ]);

            return redirect()->route('ppv-mppi-tt.confirm-meeting.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('error', 'Sila semak maklumat yang dimasukkan.');
        } catch (\Exception $e) {
            Log::error('Error in submit method: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa memproses permohonan. Sila cuba lagi.');
        }
    }


}






