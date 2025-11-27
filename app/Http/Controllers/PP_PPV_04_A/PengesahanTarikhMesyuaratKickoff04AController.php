<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
use App\Models\User;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;


use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMeetingAttendance;
use App\Mail\JanaSuratKickoffMeetingppv04a;
use App\Models\Vessel;

use App\Models\CodeMaster;
use App\Models\ProfileUsers;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\Entity;


class PengesahanTarikhMesyuaratKickoff04AController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m2s2_pinda.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '104')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m2s2_pinda.index', compact('applications'));
    }

    // public function date_approvalkickoff($id)
    // {
    //     $application = ppv04aVesselApplication::findOrFail($id);

    //     $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

    //     $today = date('Y-m-d');

    //     // $users = User::all();   coont be use becauase error Allowed memory size of 134217728 bytes exhausted (tried to allocate 23085056 bytes)

    //     $users = User::where('id', $application->user_id);

    //     $entities = DB::table('entities')
    //         ->select('id')
    //         ->where('entity_level', 2)
    //         ->get();

    //     $userCollections = [];

    //     foreach ($entities as $entity) {
    //         $users = DB::table('users')
    //             ->select('id','name')
    //             ->where('entity_id', $entity->id)
    //             ->get();

    //         // Skip if not a collection or empty
    //         if ($users instanceof \Illuminate\Support\Collection && $users->isNotEmpty()) {
    //             $userCollections[] = $users;
    //         }
    //     }

    //     $allUsers = collect($userCollections)->collapse()->values();

    //     //KDP
    //     $entities = DB::table('entities')
    //         ->select('id')
    //         ->where('entity_level', 4)
    //         ->get();

    //     $kdpUserCollections = [];

    //     foreach ($entities as $entity) {
    //         $users = DB::table('users')
    //             ->select('id','name')
    //             ->where('entity_id', $entity->id)
    //             ->get();

    //         // Skip if not a collection or empty
    //         if ($users instanceof \Illuminate\Support\Collection && $users->isNotEmpty()) {
    //             $kdpUserCollections[] = $users;
    //         }
    //     }

    //     $kdp = collect($kdpUserCollections)->collapse()->values();

    //     //KDP/FA
    //     $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
    //     $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
    //     $kdpfa = User::where('entity_id', $entity_level->id) -> get();

    //     //PK(KEJ)
    //     $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
    //     $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
    //     $pkkej = User::where('entity_id', $entity_level->id) -> get();

    //     //KC/P(KEJ)
    //     $entity_vessel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
    //     $entity_level = Entity::where('id', $entity_vessel->entity_id) ->where('entity_level', '4') -> latest() -> first();
    //     $kcpkej = User::where('entity_id', $entity_level->id) -> get();

    //     //PEMOHON
    //     $vesel = Vessel::where('id', $application->vessel_id) -> latest() -> first();
    //     $pemohon = User::where('id', $vesel->user_id) -> latest() -> get(); 

    //     return view('app.application.PP_PPV_04_A.pengesahantarikh_kickoff', compact('application', 'kickoff', 'today', 'users','allUsers','kdp', 'kdpfa', 'pkkej','kcpkej', 'pemohon'));
    // }

    // public function date_approvalkickoff($id)
// {
//     $application = ppv04aVesselApplication::findOrFail($id);

    //     $kickoff = ppv04aVesselKickoff::where('application_id', $id)
//         ->where('type_meeting', 'Kick-off Pembinaan')
//         ->first();

    //     $today = now()->toDateString();

    //     // Get the vessel related to the application
//     $vessel = Vessel::findOrFail($application->vessel_id);

    //     /**
//      * Small helper: fetch users by entity_level using Eloquent joins
//      */
//     $getUsersByEntityLevel = function (int $level) {
//         return User::select('users.id', 'users.name')
//             ->join('entities', 'entities.id', '=', 'users.entity_id')
//             ->where('entities.entity_level', $level)
//             ->orderBy('users.name')
//             ->get();
//     };

    //     // ===== USERS (Entity Level 2) =====
//     $allUsers = $getUsersByEntityLevel(2);

    //     // ===== KDP (Entity Level 4) =====
//     $kdp = $getUsersByEntityLevel(4);

    //     // ===== Vessel’s entity users (using Eloquent relationships) =====
//     $entityId = $vessel->entity_id;

    //     // Fetch users that belong to the same entity as the vessel
//     $vesselEntityUsers = User::select('id', 'name')
//         ->where('entity_id', $entityId)
//         ->orderBy('name')
//         ->get();

    //     // Assign same pool for KDP/FA, PK(KEJ), and KC/P(KEJ)
//     $kdpfa = $vesselEntityUsers->isNotEmpty() ? $vesselEntityUsers : $kdp;
//     $pkkej  = $vesselEntityUsers->isNotEmpty() ? $vesselEntityUsers : $kdp;
//     $kcpkej = $vesselEntityUsers->isNotEmpty() ? $vesselEntityUsers : $kdp;

    //     // ===== PEMOHON =====
//     $pemohon = User::select('id', 'name')
//         ->where('id', $vessel->user_id)
//         ->limit(100)
//         ->get();

    //     return view(
//         'app.application.PP_PPV_04_A.pengesahantarikh_kickoff',
//         compact('application', 'kickoff', 'today', 'allUsers', 'kdp', 'kdpfa', 'pkkej', 'kcpkej', 'pemohon')
//     );
// }


    public function date_approvalkickoff($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);
        

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $kickoff = ppv04aVesselKickoff::where('application_id', $id)
            ->where('type_meeting', 'Kick-off Pembinaan')
            ->first();

        $today = date('Y-m-d');

        // Always pass a concrete object for `$users` so header.blade.php doesn't crash
        $users = User::select('id', 'name')->whereKey($application->user_id)->first();

        if (!$users) {
            // fallback to authenticated user if available
            $users = auth()->user();
        }

        if (!$users) {
            // final fallback: a stub user so $users->name exists
            $users = new \stdClass();
            $users->id = 0;
            $users->name = 'Guest'; // or '—'
        }

        // Ensure Auth::user() is never null for the layout
        if (!Auth::check()) {
            // Try to use the application owner as the "current" user for this page
            $owner = User::select('id', 'name')->find($application->user_id);

            if ($owner) {
                // Log in for this request (no "remember me")
                Auth::login($owner, false);
            } else {
                // Last-resort: set a temporary in-memory user so Auth::user()->name exists
                $guest = new User();
                $guest->id = 0;
                $guest->name = 'Guest';
                Auth::setUser($guest);
            }
        }



        // ===== Entities level 2 -> $allUsers =====
        $entities = Entity::select('id')
            ->where('entity_level', 2)
            ->get();

        $userCollections = [];
        foreach ($entities as $entity) {
            $users2 = User::select('id', 'name')
                ->where('entity_id', $entity->id)
                ->get();

            if ($users2->isNotEmpty()) {
                $userCollections[] = $users2;
            }
        }
        $allUsers = collect($userCollections)->collapse()->values();

        // ===== KDP (entities level 4) -> $kdp =====
        $entities = Entity::select('id')
            ->where('entity_level', 4)
            ->get();

        $kdpUserCollections = [];
        foreach ($entities as $entity) {
            $users4 = User::select('id', 'name')
                ->where('entity_id', $entity->id)
                ->get();

            if ($users4->isNotEmpty()) {
                $kdpUserCollections[] = $users4;
            }
        }
        $kdp = collect($kdpUserCollections)->collapse()->values();

        // ===== Resolve vessel & its level-4 entity =====
        $entity_vessel = Vessel::findOrFail($application->vessel_id); // safer than ->first()

        $entity_level = Entity::select('id', 'parent_id', 'entity_level')
            ->find($entity_vessel->entity_id);

        if (!$entity_level || (int) $entity_level->entity_level !== 4) {
            $current = $entity_level;
            $hops = 0;
            while ($current && (int) $current->entity_level !== 4 && $hops < 8) {
                $current = $current->parent_id
                    ? Entity::select('id', 'parent_id', 'entity_level')->find($current->parent_id)
                    : null;
                $hops++;
            }
            $entity_level = $current;
        }

        $level4UsersForVessel = $entity_level
            ? User::select('id', 'name')->where('entity_id', $entity_level->id)->get()
            : collect();

        // ===== KDP/FA, PK(KEJ), KC/P(KEJ) =====
        $kdpfa = $level4UsersForVessel->isNotEmpty() ? $level4UsersForVessel : $kdp;
        $pkkej = $kdpfa;
        $kcpkej = $kdpfa;

        // ===== PEMOHON =====
        $vesel = Vessel::findOrFail($application->vessel_id);
        $pemohon = User::select('id', 'name')
            ->where('id', $vesel->user_id)
            ->get();

        return view(
            'app.application.PP_PPV_04_A.pengesahantarikh_kickoff',
            compact('application', 'kickoff', 'today', 'users', 'allUsers', 'kdp', 'kdpfa', 'pkkej', 'kcpkej', 'pemohon','logs')
        );
    }















    public function save($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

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

        return redirect()->route('permohonan-vesel.tarikh-kickoff-pinda.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', 'Kick-off Pembinaan')->first();

        $request->validate([
            'persetujuan' => 'nullable|in:ya,tidak',
            'meeting_place' => 'required|string|max:255',
            'newdate' => 'nullable|date|required_if:persetujuan,tidak',
            'new_meeting_time' => 'nullable|date_format:H:i|required_if:persetujuan,tidak',
            'new_shipyard_suggestion' => 'nullable|string|max:255|required_if:persetujuan,tidak',
            'pk_spt_id' => 'required',
            'kcld_kcl_id' => 'required',
            'ppn_id' => 'required',
            'pkej_id' => 'required',
            'kdp_fa_daerah_id' => 'required',
            'kdp_fa_limbungan_id' => 'required',
            'kc_kej_daerah_id' => 'required',
            'kc_kej_limbungan_id' => 'required',
        ]);

        $newMeetingTime = null;
        if ($request->persetujuan === 'tidak' && $request->filled('newdate') && $request->filled('new_meeting_time')) {
            $newMeetingTime = Carbon::parse("{$request->newdate} {$request->new_meeting_time}");
        }

        $kickoff->update([
            'meeting_place' => $request->meeting_place ?? $kickoff->meeting_place,
            'persetujuan' => $request->persetujuan,
            'new_date' => $request->persetujuan === 'tidak' ? $request->newdate : null,
            'new_meeting_time' => $newMeetingTime,
            'new_shipyard_suggestion' => $request->persetujuan === 'tidak' ? $request->new_shipyard_suggestion : null,
        ]);

        $kickoff->refresh();

        // Create minute meeting record
        $minuteMeeting = ppv04aVesselMinuteMeeting::create([
            'application_id' => $application->id,
            'meeting_title' => 'JEMPUTAN KE MESYUARAT KICKOFF',
            'meeting_date' => $kickoff->new_date ?? $kickoff->suggested_date,
            'meeting_time' => $kickoff->new_meeting_time ?? $kickoff->meeting_time,
            'meeting_location' => $request->meeting_place ?? 'Jabatan Perikanan Malaysia',
            'chairperson_name' => Auth::user()->name,
            'secretary_name' => Auth::user()->name,
            'reference_number' => ppv04aVesselMinuteMeeting::generateReferenceNumber(),
            'attendance' => implode(', ', \App\Models\User::whereIn('id', [
                $request->pk_spt_id,
                $request->pkej_id,
                $request->kcld_kcl_id,
                $request->ppn_id,
                $request->kdp_fa_daerah_id,
                $request->kdp_fa_limbungan_id,
                $request->kc_kej_daerah_id,
                $request->kc_kej_limbungan_id,
            ])->pluck('name')->toArray()),
            'absentees' => '',
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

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
                    ppv04aVesselMeetingAttendance::create([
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

        Log::info('Created minute meeting ' . $minuteMeeting->id . ' with ' . $attendanceCount . ' attendance records');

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
        $meeting_date = $kickoff->new_date ?? $kickoff->suggested_date;
        $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
        $meeting_place = $kickoff->new_shipyard_suggestion
            ?? ($request->meeting_place ?? $kickoff->meeting_place ?? 'Jabatan Perikanan Malaysia');
        $vessel = $application->vessel->no_pendaftaran;
        $staff = Auth::user()->name; // or set as needed
        $ref_no = $application->ref_no ?? '-';
        $date = Carbon::now()->format('d/m/Y');

        // Send to all participants (non-fatal if mail fails)
        foreach ($recipients as $recipient) {
            try {
                Mail::to($recipient->email)->send(new JanaSuratKickoffMeetingppv04a([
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
            } catch (\Throwable $e) {
                Log::warning('Mail send failed to ' . $recipient->email . ': ' . $e->getMessage());
            }
        }

        // Send to applicant if not already in recipients
        if ($applicant && !$recipients->contains('id', $applicant->id)) {
            try {
                Mail::to($applicant->email)->send(new JanaSuratKickoffMeetingppv04a([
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
            } catch (\Throwable $e) {
                Log::warning('Mail send failed to applicant ' . $applicant->email . ': ' . $e->getMessage());
            }
        }

        $nextStatusId = CodeMaster::where('code', '105')->where('type', 'ppv04a-BDN')->value('id');
        $update = [
            'sequence_no' => '105',
            'meeting_date' => $meeting_date,
            'status' => 'Surat Dihantar',
            'updated_at' => now(),
        ];
        if (!is_null($nextStatusId)) {
            $update['application_status_id'] = $nextStatusId;
        }
        $application->update($update);

        return redirect()->route('permohonan-vesel.tarikh-kickoff-pinda.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

    }

    // Added to satisfy Route::post('/submit', ... 'store') mapping
    public function store(Request $request)
    {
        // Accept either 'application_id' (preferred) or legacy 'uuid' carrying the PK string
        $appId = $request->input('application_id') ?? $request->input('uuid');

        if (!$appId) {
            return back()->withErrors(['msg' => 'Ralat: ID permohonan tidak dihantar.'])->withInput();
        }

        // Delegate to existing submit() which handles validation and saving.
        // Pass the id directly; submit() does findOrFail and will 404 if invalid.
        return $this->submit($appId, $request);
    }


}

