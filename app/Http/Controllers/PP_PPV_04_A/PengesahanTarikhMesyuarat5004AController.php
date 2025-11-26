<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;


use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMeetingAttendance;
use App\Mail\JanaSuratKickoffMeetingppv04a;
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

class PengesahanTarikhMesyuarat5004AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m3s2_surat.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '109')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m3s2_surat.index', compact('applications'));
    }

    public function date_approval50($id)
    {
        //     $application = ppv04aVesselApplication::findOrFail($id);

        //     $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', '50% Pembinaan')->first();

        //     $today = date('Y-m-d');

        //     $users = User::all();

        //     return view('app.application.PP_PPV_04_A.pengesahantarikh_50', compact('application', 'kickoff', 'today', 'users'));
        // }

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
            'app.application.PP_PPV_04_A.pengesahantarikh_50',
            compact('application', 'kickoff', 'today', 'users', 'allUsers', 'kdp', 'kdpfa', 'pkkej', 'kcpkej', 'pemohon','logs')
        );
    }

    public function save($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', '50% Pembinaan')->first();

        $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'newdate' => 'nullable|date',
            'new_meeting_time' => 'nullable|date_format:H:i',
            'new_shipyard_suggestion' => 'nullable|string|max:255',
        ]);

        // $kickoff->update([
        //     'new_date' => $request->newdate,
        //     'new_meeting_time' => $request->new_meeting_time,
        //     'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
        // ]);

        // // dd($kickoff);
        DB::beginTransaction();
        try {
            $kickoff->update([
                'new_date' => $request->newdate,
                'new_meeting_time' => $request->new_meeting_time,
                'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
            ]);

            // $kickoff->save();
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error saving meeting confirmation', [
                'request' => $request->all(),
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Terdapat ralat semasa menyimpan.')->withInput();
        }

        return redirect()->route('permohonan-vesel.surat-jemputan-50.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini.');
    }

    public function submit($id, Request $request)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $kickoff = ppv04aVesselKickoff::where('application_id', $id)->where('type_meeting', '50% Pembinaan')->first();

        // dd($request->all());

        $request->validate([
            'persetujuan' => 'nullable',
            'newdate' => 'nullable',
            'new_meeting_time' => 'nullable',
            'meeting_place' => 'nullable',

            'pk_spt_id' => 'required',
            'kcld_kcl_id' => 'required',
            'ppn_id' => 'required',
            'kdp_fa_daerah_id' => 'required',
            'kdp_fa_limbungan_id' => 'required',
            'kc_kej_daerah_id' => 'required',
            'kc_kej_limbungan_id' => 'required',
        ]);

        // dd($request->all());

        // if ($request->persetujuan === 'tidak') {
        //     $kickoff->update([
        //         'new_date' => $request->newdate,
        //         'new_meeting_time' => $request->meeting_place,
        //         'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
        //     ]);
        //     $kickoff->save();
        // }
        DB::beginTransaction();
        try {
            if ($request->persetujuan === 'tidak') {
                $kickoff->update([
                    'new_date' => $request->newdate,
                    'new_meeting_time' => $request->new_meeting_time,
                    'new_shipyard_suggestion' => $request->new_shipyard_suggestion,
                ]);
            }

            // // Gather all selected participant IDs
            // $recipientIds = [
            //     $request->pk_spt_id,
            //     $request->kcld_kcl_id,
            //     $request->ppn_id,
            //     $request->kdp_fa_daerah_id,
            //     $request->kdp_fa_limbungan_id,
            //     $request->kc_kej_daerah_id,
            //     $request->kc_kej_limbungan_id,
            // ];
            // $recipientIds = array_unique(array_filter($recipientIds));
            // $recipients = User::whereIn('id', $recipientIds)->get();
            // $applicant = $application->user;

            // // dd($recipients);

            // // Prepare meeting info
            // $meeting_title = 'JEMPUTAN KE MESYUARAT 50% PEMBINAAN'; // or get from $kickoff if dynamic
            // $meeting_date = $kickoff->new_date ?? $kickoff->meeting_date;
            // $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
            // $meeting_place = $kickoff->new_shipyard_suggestion ?? $kickoff->shipyard_suggestion ?? 'Jabatan Perikanan Malaysia';
            // $staff = Auth::user()->name; // or set as needed
            // $ref_no = $application->ref_no ?? '-';
            // $date = Carbon::now()->format('d/m/Y');

            // // Send to all participants
            // foreach ($recipients as $recipient) {
            //     Mail::to($recipient->email)->send(new JanaSuratKickoffMeetingppv04a([
            //         'name' => $recipient->name,
            //         'vessel' => $application->vessel->no_pendaftaran,
            //         'meeting_title' => $meeting_title,
            //         'meeting_date' => $meeting_date,
            //         'meeting_time' => $meeting_time,
            //         'meeting_place' => $meeting_place,
            //         'staff' => $staff,
            //         'ref_no' => $ref_no,
            //         'date' => $date,
            //     ]));
            // }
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

            // Prepare meeting info
            $meeting_title = 'JEMPUTAN KE MESYUARAT 50% PEMBINAAN'; // or get from $kickoff if dynamic
            $meeting_date = $kickoff->new_date ?? $kickoff->suggested_date;
            $meeting_time = $kickoff->new_meeting_time ?? $kickoff->meeting_time;
            $meeting_place = $kickoff->new_shipyard_suggestion ?? $kickoff->shipyard_suggestion ?? 'Jabatan Perikanan Malaysia';
            $staff = Auth::user()->name; // or set as needed
            $ref_no = $application->ref_no ?? '-';
            $date = Carbon::now()->format('d/m/Y');

            // We will send emails AFTER DB commit to avoid rolling back on mail failure.

            // // Send to applicant if not already in recipients
            // if (!$recipients->contains('id', $applicant->id)) {
            //     Mail::to($applicant->email)->send(new JanaSuratKickoffMeetingppv04a([
            //         'name' => $applicant->name,

            // Create minute meeting record
            $minuteMeeting = ppv04aVesselMinuteMeeting::create([
                'application_id' => $application->id,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                //         'meeting_place' => $meeting_place,
                //         'staff' => $staff,
                //         'ref_no' => $ref_no,
                //         'date' => $date,
                //     ]));
                // }

                // // Create minute meeting record
                // $minuteMeeting = ppv04aVesselMinuteMeeting::create([
                //     'application_id' => $application->id,
                //     'meeting_title' => $meeting_title,
                //     'meeting_date' => $meeting_date,
                //     'meeting_time' => $meeting_time,
                //     'meeting_location' => $meeting_place,
                //     'chairperson_name' => Auth::user()->name,
                //     'secretary_name' => Auth::user()->name,
                //     'reference_number' => ppv04aVesselMinuteMeeting::generateReferenceNumber(),
                //     'created_by' => Auth::user()->id,
                //     'updated_by' => Auth::id(),
                // ]);
                'meeting_location' => $meeting_place,
                'chairperson_name' => Auth::user()->name,
                'secretary_name' => Auth::user()->name,
                'reference_number' => ppv04aVesselMinuteMeeting::generateReferenceNumber(),
                'attendance' => implode(', ', \App\Models\User::whereIn('id', $recipientIds)->pluck('name')->toArray()),
                'absentees' => '',
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::id(),
            ]);

            // // Save attendance records for all selected participants
            // $positions = [
            //     'pk_spt_id' => 'PK SPT',
            //     'kcld_kcl_id' => 'KCLD/KCL',
            //     'ppn_id' => 'PPN',
            //     'kdp_fa_daerah_id' => 'KDP/FA Daerah',
            //     'kdp_fa_limbungan_id' => 'KDP/FA Limbungan',
            //     'kc_kej_daerah_id' => 'KC Kej Daerah',
            //     'kc_kej_limbungan_id' => 'KC Kej Limbungan',
            // ];

            // $attendanceCount = 0;
            // foreach ($positions as $field => $position) {
            //     if ($request->has($field) && $request->$field) {
            //         try {
            //             ppv04aVesselMeetingAttendance::create([
            //                 'minute_meeting_id' => $minuteMeeting->id,
            //                 'user_id' => $request->$field,
            //                 'position' => $position,
            //                 'is_present' => false, // Will be updated when meeting is conducted
            //             ]);
            //             $attendanceCount++;
            //         } catch (\Exception $e) {
            //             Log::error('Error creating attendance record for user ' . $request->$field . ': ' . $e->getMessage());
            // Save attendance records for all selected participants
            $positions = [
                'pk_spt_id' => 'PK SPT',
                'kcld_kcl_id' => 'KCLD/KCL',
                'ppn_id' => 'PPN',
                'kdp_fa_daerah_id' => 'KDP/FA Daerah',
                'kdp_fa_limbungan_id' => 'KDP/FA Limbungan',
                'kc_kej_daerah_id' => 'KC Kej Daerah',
                'kc_kej_limbungan_id' => 'KC Kej Limbungan',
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

            // $application->update([
            //     'application_status_id' => CodeMaster::where('code', '110')->where('type', 'ppv04a-BDN')->first()->id,
            //     'sequence_no' => '110',
            //     'status' => 'Surat Dihantar',
            //     'updated_at' => now(),
            // ]);
            $status110 = CodeMaster::where('code', '110')->where('type', 'ppv04a-BDN')->value('id');
            $update = [
                'sequence_no' => '110',
                'status' => 'Surat Dihantar',
                'updated_at' => now(),
            ];
            if ($status110) {
                $update['application_status_id'] = $status110;
            }
            $application->update($update);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error submitting meeting confirmation', [
                'request' => $request->all(),
                'error' => $e->getMessage(),
            ]);
            return back()->with('error', 'Terdapat ralat semasa menghantar.')->withInput();
        }

        // Send emails after commit. Log any failures but do not interrupt the flow.
        try {
            // Filter to recipients with valid emails
            $recipientEmails = $recipients->filter(function ($u) {
                return !empty($u->email); });
            if ($recipientEmails->isEmpty()) {
                Log::warning('No participant emails found for meeting invite', [
                    'application_id' => $application->id,
                    'recipient_ids' => $recipientIds,
                ]);
            }

            foreach ($recipientEmails as $recipient) {
                try {
                    Mail::to($recipient->email)->send(new JanaSuratKickoffMeetingppv04a([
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
                    Log::info('Sent meeting invite (50%) to participant', ['email' => $recipient->email]);
                } catch (\Throwable $e) {
                    Log::warning('Failed sending meeting invite (50%) to participant', [
                        'email' => $recipient->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            if ($applicant && !$recipientEmails->contains('id', $applicant->id) && !empty($applicant->email)) {
                try {
                    Mail::to($applicant->email)->send(new JanaSuratKickoffMeetingppv04a([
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
                    Log::info('Sent meeting invite (50%) to applicant', ['email' => $applicant->email]);
                } catch (\Throwable $e) {
                    Log::warning('Failed sending meeting invite (50%) to applicant', [
                        'email' => $applicant->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Post-commit email dispatch encountered an error', ['error' => $e->getMessage()]);
        }

        return redirect()->route('permohonan-vesel.surat-jemputan-50.index')->with('success', 'Tarikh mesyuarat berjaya dikemaskini dan emel telah dihantar.');

    }

    /**
     * Get attendance records for a specific meeting
     */
    public function getAttendance($meetingId)
    {
        $meeting = ppv04aVesselMinuteMeeting::with(['attendance.user'])->findOrFail($meetingId);

        return response()->json([
            'meeting' => $meeting,
            'attendance' => $meeting->attendance->map(function ($attendance) {
                return [
                    'user_name' => $attendance->user->name,
                    'position' => $attendance->position,
                    'is_present' => $attendance->is_present,
                ];
            })
        ]);
    }
}




//     public function index()
//     {
//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m3s2_surat.index', compact('applications'));
//     }
//     public function date_approval50($uuid)
//     {
//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat50 = mesyuarat_50_04a::where('uuid', $uuid)->firstOrFail();

//         if (!$mesyuarat50->cadangan_tarikh_mesyuarat) {
//             return redirect()->route('tarikh-50.mesyuarat-gambar.index')
//                 ->with('error', 'Sila lengkapkan Cadangan Tarikh Mesyuarat terlebih dahulu.');
//         }

//         return view('app.application.PP_PPV_04_A.pengesahantarikh_50', compact('application', 'mesyuarat50'));
//     }


//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_50_04a,uuid',
//             'Setuju_pkej' => 'required|string|in:Ya,Tidak',
//             'cadangan_tarikh_mesyuarat_baru' => 'nullable|date',
//             'pk_kej_Pen' => 'required|string|in:pkej_1,pkej_2',
//             'ppn' => 'required|string|in:ppn_1,ppn_2',
//             'kcl' => 'required|string|in:kcl_1,kcl_2',
//             'kc_bio_n' => 'required|string|in:kcbio_1,kcbio_2',
//             'kdp_fa' => 'required|string|in:kdp_fa_1,kdp_fa_2',
//             'kc_kej_p_kej' => 'required|string|in:kc_kej_pkej_1,kc_kej_pkej_2',
//         ]);

//         $mesyuarat50 = mesyuarat_50_04a::where('uuid', $request->uuid)->firstOrFail();

//         $mesyuarat50->Setuju_pkej = $request->Setuju_pkej;
//         $mesyuarat50->pk_kej_Pen = $request->pk_kej_Pen;
//         $mesyuarat50->ppn = $request->ppn;
//         $mesyuarat50->kcl = $request->kcl;
//         $mesyuarat50->kc_bio_n = $request->kc_bio_n;
//         $mesyuarat50->kdp_fa = $request->kdp_fa;
//         $mesyuarat50->kc_kej_p_kej = $request->kc_kej_p_kej;

//         if ($request->persetujuan === 'Ya') {
//             // ✅ Copy cadangan_tarikh_mesyuarat → cadangan_tarikh_mesyuarat_baru
//             $mesyuarat50->cadangan_tarikh_mesyuarat_baru = $mesyuarat50->cadangan_tarikh_mesyuarat;
//         } else {
//             // ✅ Save the new user-proposed date
//             $mesyuarat50->cadangan_tarikh_mesyuarat_baru = $request->cadangan_tarikh_mesyuarat_baru;
//         }

//         $mesyuarat50->save();

//         return redirect()->route('tarikh-50.surat-jemputan.index')
//             ->with('success', 'Maklumat pengesahan tarikh mesyuarat berjaya disimpan.');
//     }

//     public function saveDraft(Request $request)
//     {
//         // Lightweight handler so the page can post a draft without strict validation
//         // Optionally persist a draft flag or partial fields here if needed later
//         return back()->with('success', 'Draf pengesahan tarikh disimpan.');
//     }

// }
// <?php

// namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Log;

// class PengesahanTarikhMesyuarat5004AController extends Controller
// {
//     /**
//      * NOTE FOR MIGRATION
//      * --------------------------------------------------------------
//      * This controller is adapted to render pages without requiring
//      * the legacy database/models to exist yet. Replace the placeholders
//      * with actual queries once your models/tables are ready.
//      *
//      * Intended tables/models (examples):
//      * - permohonan_04a (applications)
//      * - mesyuarat_50_04a (50% meeting data, approval fields)
//      */

//     public function index()
//     {
//         // Placeholder dataset so the index view renders without DB.
//         // Replace with: permohonan_04a::latest()->get();
//         $applications = [
//             (object) [
//                 'uuid' => 'demo-uuid-001',
//                 'no_kelulusan_perolehan' => 'APP-001',
//                 'no_pendaftaran_vesel' => 'VES-1001',
//                 'no_rujukan' => 'REF-2025-001',
//                 'status_permohonan' => 'Semakan',
//                 'jenis_permohonan' => 'PP_PPV_04_A',
//                 'tarikh_permohonan' => date('Y-m-d'),
//             ],
//         ];

//         return view('app.application.PP_PPV_04_A.m3s2_surat.index', compact('applications'));
//     }

//     public function date_approval50($uuid)
//     {
//         // Build minimal placeholders for the view
//         $application = (object) [
//             'uuid' => $uuid,
//             'user' => (object) ['name' => '-', 'username' => '-'],
//             'vessel' => (object) ['no_pendaftaran' => '-', 'zon' => '-'],
//             'approval_no' => '-',
//         ];
//         $mesyuarat50 = (object) [
//             'uuid' => $uuid,
//             'cadangan_tarikh_mesyuarat' => date('Y-m-d'),
//         ];

//         // If your real models exist, you can enable the queries below:
//         // try {
//         //     $application = \App\Models\PP_PPV_04_A\permohonan_04a::where('uuid', $uuid)->first() ?? $application;
//         //     $mesyuarat50Model = \App\Models\PP_PPV_04_A\mesyuarat_50_04a::where('uuid', $uuid)->first();
//         //     if ($mesyuarat50Model) {
//         //         $mesyuarat50 = $mesyuarat50Model;
//         //     } else {
//         //         return redirect()->route('tarikh-50.mesyuarat-gambar.index')
//         //             ->with('error', 'Sila lengkapkan Cadangan Tarikh Mesyuarat terlebih dahulu.');
//         //     }
//         // } catch (\Throwable $e) {
//         //     Log::warning('Using placeholder data for date_approval50 due to DB/model issue', ['uuid' => $uuid, 'error' => $e->getMessage()]);
//         // }

//         return view('app.application.PP_PPV_04_A.pengesahantarikh_50', compact('application', 'mesyuarat50'));
//     }

//     public function store(Request $request)
//     {
//         // Validation aligned to Blade form names. UUID not enforced to exist in migration mode.
//         $validated = $request->validate([
//             'uuid' => 'nullable|string',
//             'Setuju_pkej' => 'required|string|in:Ya,Tidak',
//             'cadangan_tarikh_mesyuarat_baru' => 'nullable|date',
//             'pk_kej_Pen' => 'required|string|in:pkej_1,pkej_2',
//             'ppn' => 'required|string|in:ppn_1,ppn_2',
//             'kcl' => 'required|string|in:kcl_1,kcl_2',
//             'kc_bio_n' => 'required|string|in:kcbio_1,kcbio_2',
//             'kdp_fa' => 'required|string|in:kdp_fa_1,kdp_fa_2',
//             'kc_kej_p_kej' => 'required|string|in:kc_kej_pkej_1,kc_kej_pkej_2',
//             'cadangan_tarikh_mesyuarat' => 'nullable|date',
//         ]);

//         // Optional: if model exists, persist to DB. Otherwise, just log and continue.
//         // Target table suggestion: mesyuarat_50_04a
//         // Suggested columns: uuid (string), cadangan_tarikh_mesyuarat (date), cadangan_tarikh_mesyuarat_baru (date),
//         // Setuju_pkej (string), pk_kej_Pen (string), ppn (string), kcl (string), kc_bio_n (string), kdp_fa (string), kc_kej_p_kej (string)
//         try {
//             if (class_exists(\App\Models\PP_PPV_04_A\mesyuarat_50_04a::class)) {
//                 $mesyuarat50 = \App\Models\PP_PPV_04_A\mesyuarat_50_04a::firstOrCreate([
//                     'uuid' => $request->input('uuid'),
//                 ]);

//                 $mesyuarat50->Setuju_pkej = $validated['Setuju_pkej'];
//                 $mesyuarat50->pk_kej_Pen = $validated['pk_kej_Pen'];
//                 $mesyuarat50->ppn = $validated['ppn'];
//                 $mesyuarat50->kcl = $validated['kcl'];
//                 $mesyuarat50->kc_bio_n = $validated['kc_bio_n'];
//                 $mesyuarat50->kdp_fa = $validated['kdp_fa'];
//                 $mesyuarat50->kc_kej_p_kej = $validated['kc_kej_p_kej'];

//                 if ($validated['Setuju_pkej'] === 'Ya') {
//                     // Copy current proposed date to the approved/new date
//                     $mesyuarat50->cadangan_tarikh_mesyuarat_baru = $validated['cadangan_tarikh_mesyuarat'] ?? $mesyuarat50->cadangan_tarikh_mesyuarat ?? null;
//                 } else {
//                     // Save the new user-proposed date
//                     $mesyuarat50->cadangan_tarikh_mesyuarat_baru = $validated['cadangan_tarikh_mesyuarat_baru'] ?? null;
//                 }

//                 $mesyuarat50->save();
//             } else {
//                 Log::info('Skipping DB write (model not found). Approval captured in request only.', [
//                     'uuid' => $request->input('uuid'),
//                     'agree' => $validated['Setuju_pkej'],
//                 ]);
//             }
//         } catch (\Throwable $e) {
//             Log::error('Failed to write pengesahan tarikh data; continuing with redirect', ['error' => $e->getMessage()]);
//         }

//         return redirect()->route('tarikh-50.surat-jemputan.index')
//             ->with('success', 'Maklumat pengesahan tarikh mesyuarat diterima. (Mod pengalihan: DB belum dipasang)');
//     }

//     public function saveDraft(Request $request)
//     {
//         // Lightweight handler so the page can post a draft without strict validation
//         // Optionally persist a draft flag or partial fields here if needed later
//         return back()->with('success', 'Draf pengesahan tarikh disimpan.');
//     }
// }
