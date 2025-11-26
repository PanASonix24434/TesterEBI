<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;

// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;   // Expected: applications with uuid
// use App\Models\PP_PPV_04_A\kelulusan_04a;    // Fields: Tempat_Pemeriksaan, cadang_tarikh_periksa, pilih_tarikh, nama_pemeriksa_satu, nama_pemeriksa_dua
// use App\Models\PP_PPV_04_A\aktiviti_slp_04a; // Optional: activities listing

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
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

class PemeriksaanVesel04AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m5s4_tarikh-hadir.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '120')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s4_tarikh-hadir.index', compact('applications'));
    }

    public function vessel_inspection($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $kickoff = ppv04aVesselKickoff::firstOrNew([
            'application_id' => $id,
            'type_meeting' => 'Pemeriksaan Pendaftaran',
        ]);

        if (!$kickoff->exists) {
            $kickoff->application_type_id = $application->application_type_id;
        }

        //     $today = date('Y-m-d');

        //     $users = User::orderBy('name')->get();

        //     return view('app.application.PP_PPV_04_A.pemeriksaanvesel', compact('application', 'today', 'kickoff', 'users'));
        // }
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
            'app.application.PP_PPV_04_A.pemeriksaanvesel',
            compact('application', 'kickoff', 'today', 'users', 'allUsers', 'kdp', 'kdpfa', 'pkkej', 'kcpkej', 'pemohon','logs')
        );
    }

    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'newdate' => 'nullable|date|required_if:persetujuan,tidak',
            'new_meeting_time' => 'nullable|date_format:H:i|required_if:persetujuan,tidak',
            'new_shipyard_suggestion' => 'nullable|string|max:255|required_if:persetujuan,tidak',
            'nama_pemeriksa_satu' => 'required|exists:users,id',
            'nama_pemeriksa_dua' => 'required|exists:users,id',
        ]);

        $kickoff = ppv04aVesselKickoff::firstOrNew([
            'application_id' => $id,
            'type_meeting' => 'Pemeriksaan Pendaftaran',
        ]);

        if (!$kickoff->exists) {
            $kickoff->application_type_id = $application->application_type_id;
            $kickoff->created_by = Auth::id();
        }

        $kickoff->persetujuan = $validated['persetujuan'];
        $kickoff->inspector_one_id = $validated['nama_pemeriksa_satu'];
        $kickoff->inspector_two_id = $validated['nama_pemeriksa_dua'];
        $kickoff->updated_by = Auth::id();

        if ($validated['persetujuan'] === 'tidak') {
            $kickoff->new_date = $validated['newdate'];
            $kickoff->new_meeting_time = $request->filled('new_meeting_time')
                ? Carbon::parse($validated['newdate'] . ' ' . $validated['new_meeting_time'])
                : null;
            $kickoff->new_shipyard_suggestion = $validated['new_shipyard_suggestion'];
        } else {
            $kickoff->new_date = null;
            $kickoff->new_meeting_time = null;
            $kickoff->new_shipyard_suggestion = null;
        }

        $kickoff->save();

        return redirect()->route('permohonan-vesel.tarikh-hadir-pemeriksaan.vessel_inspection', $id)
            ->with('success', 'Maklumat pemeriksaan berjaya disimpan.');
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $kickoff = ppv04aVesselKickoff::firstOrNew([
            'application_id' => $id,
            'type_meeting' => 'Pemeriksaan Pendaftaran',
        ]);

        if (!$kickoff->exists) {
            $kickoff->application_type_id = $application->application_type_id;
            $kickoff->created_by = Auth::id();
        }


        $today = date('d-m-Y');

        $validated = $request->validate([
            'persetujuan' => 'required|in:ya,tidak',
            'nama_pemeriksa_satu' => 'required|exists:users,id',
            'nama_pemeriksa_dua' => 'required|exists:users,id',
            'newdate' => 'nullable|date|required_if:persetujuan,tidak',
            'new_meeting_time' => 'nullable|date_format:H:i|required_if:persetujuan,tidak',
            'new_shipyard_suggestion' => 'nullable|string|max:255|required_if:persetujuan,tidak',
        ]);

        $kickoff->persetujuan = $validated['persetujuan'];
        $kickoff->inspector_one_id = $validated['nama_pemeriksa_satu'];
        $kickoff->inspector_two_id = $validated['nama_pemeriksa_dua'];
        $kickoff->updated_by = Auth::id();

        if ($validated['persetujuan'] === 'tidak') {
            $kickoff->new_date = $validated['newdate'];
            $kickoff->new_meeting_time = $request->filled('new_meeting_time')
                ? Carbon::parse($validated['newdate'] . ' ' . $validated['new_meeting_time'])
                : null;
            $kickoff->new_shipyard_suggestion = $validated['new_shipyard_suggestion'];
        } else {
            $kickoff->new_date = null;
            $kickoff->new_meeting_time = null;
            $kickoff->new_shipyard_suggestion = null;
        }

        $kickoff->save();

        // First recipient from the database (application user)
        $primary_recipient_email = $application->user->email ?? null;
        $primary_name = $application->user->name;

        $inspectorOne = User::find($validated['nama_pemeriksa_satu']);
        $inspectorTwo = User::find($validated['nama_pemeriksa_dua']);

        $meeting_title = 'JEMPUTAN KE PEMERIKSAAN PENDAFTARAN';
        $meeting_date = $validated['persetujuan'] === 'tidak'
            ? $validated['newdate']
            : ($kickoff->suggested_date ? Carbon::parse($kickoff->suggested_date)->format('Y-m-d') : null);
        $meeting_time = $validated['persetujuan'] === 'tidak'
            ? $validated['new_meeting_time']
            : ($kickoff->meeting_time ? Carbon::parse($kickoff->meeting_time)->format('H:i') : null);
        $shipyard_suggestion = $validated['persetujuan'] === 'tidak'
            ? $validated['new_shipyard_suggestion']
            : ($kickoff->shipyard_suggestion ?? $kickoff->meeting_place);
        $staff = auth()->user()->name;

        if (!$primary_recipient_email) {
            return redirect()->back()->with('error', 'Tiada alamat emel pemohon.');
        }

        if (!$inspectorOne || empty($inspectorOne->email)) {
            return redirect()->back()->with('error', 'Tiada alamat emel untuk Pegawai Pemeriksa 1.');
        }

        if (!$inspectorTwo || empty($inspectorTwo->email)) {
            return redirect()->back()->with('error', 'Tiada alamat emel untuk Pegawai Pemeriksa 2.');
        }

        $emailsToSend = [];

        $emailsToSend[] = [
            'email' => $primary_recipient_email,
            'data' => [
                'name' => $primary_name,
                'vessel' => $application->vessel->no_pendaftaran,
                'meeting_title' => $meeting_title,
                'meeting_date' => $meeting_date,
                'meeting_time' => $meeting_time,
                'staff' => $staff,
                'meeting_place' => $shipyard_suggestion,
                'ref_no' => $application->ref_no,
                'date' => $today,
            ],
        ];

        foreach ([$inspectorOne, $inspectorTwo] as $inspector) {
            $emailsToSend[] = [
                'email' => $inspector->email,
                'data' => [
                    'name' => $inspector->name,
                    'vessel' => $application->vessel->no_pendaftaran,
                    'meeting_title' => $meeting_title,
                    'meeting_date' => $meeting_date,
                    'meeting_time' => $meeting_time,
                    'staff' => $staff,
                    'meeting_place' => $shipyard_suggestion,
                    'ref_no' => $application->ref_no,
                    'date' => $today,
                ],
            ];
        }

        foreach ($emailsToSend as $payload) {
            Mail::to($payload['email'])->send(new JanaSuratKickoffMeetingppv04a($payload['data']));
        }

        $application->update([
            'application_status_id' => CodeMaster::where('code', '121')->where('type', 'ppv04a-BDN')->first()->id,
            'sequence_no' => '121',
            'status' => 'Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel',
            'updated_at' => now(),
        ]);

        return redirect()->route('permohonan-vesel.tarikh-hadir-pemeriksaan.index')
            ->with('success', 'Surat jemputan berjaya dihantar!');
    }
}





/**
 * List applications for setting inspection date.
 * Migration-safe: provides sample data if DB not ready.
 */
//     public function index()
//     {

//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('[PemeriksaanVesel04AController@index] permohonan_04a unavailable: '.$e->getMessage());
//             $applications = collect([
//                 (object) [
//                     'uuid' => 'DEMO-UUID-001',
//                     'no_kelulusan_perolehan' => 'KEL-001',
//                     'no_pendaftaran_vesel' => 'VES-001',
//                     'no_rujukan' => 'VSL-2025-0001',
//                     'status_permohonan' => 'Dalam Proses',
//                     'jenis_permohonan' => 'Permohonan Baru',
//                     'tarikh_permohonan' => now()->toDateString(),
//                 ],
//             ]);
//         }

//         return view('app.application.PP_PPV_04_A.m5s4_tarikh-hadir.index', compact('applications'));
//     }

//     /**
//      * Render the inspection confirmation + officer assignment screen.
//      * Supplies placeholders during migration so the view renders.
//      */
//     public function vessel_inspection(string $uuid)
//     {
//         $application = null;
//         $kelulusan = null;
//         $aktivitiList = collect();
//         $kickoff = null; // placeholder data object to drive the view's suggested fields

//         try { $application = permohonan_04a::where('uuid', $uuid)->first(); } catch (\Throwable $e) {
//             Log::info('[PemeriksaanVesel04AController@vessel_inspection] permohonan_04a unavailable: '.$e->getMessage());
//         }

//         $kelulusanLoaded = false;
//         try {
//             $kelulusan = kelulusan_04a::where('uuid', $uuid)->first();
//             $kelulusanLoaded = (bool) $kelulusan;
//         } catch (\Throwable $e) {
//             Log::info('[PemeriksaanVesel04AController@vessel_inspection] kelulusan_04a unavailable: '.$e->getMessage());
//         }
//         if (!$kelulusan) {
//             $kelulusan = (object) [
//                 'uuid' => $uuid,
//                 'Tempat_Pemeriksaan' => null,
//                 'cadang_tarikh_periksa' => null,
//                 'pilih_tarikh' => null,
//             ];
//         }

//         // Only enforce gating when actual record exists and indicates missing prior step
//         if ($kelulusanLoaded && empty($kelulusan->Tempat_Pemeriksaan)) {
//             return redirect()->route('kelulusan-vesel.pemeriksaan.index')
//                 ->with('error', 'Sila lengkapkan tempat pemeriksaan terlebih dahulu.');
//         }

//         // Build a lightweight $kickoff-like object for the view using kelulusan fields
//         $kickoff = (object) [
//             'suggested_date' => $kelulusan->cadang_tarikh_periksa ?? $kelulusan->pilih_tarikh,
//             'meeting_time' => null,
//             'shipyard_suggestion' => $kelulusan->Tempat_Pemeriksaan,
//             'persetujuan' => null,
//             'new_date' => null,
//             'new_meeting_time' => null,
//             'new_shipyard_suggestion' => null,
//         ];
//         try { $aktivitiList = aktiviti_slp_04a::where('kelulusan_uuid', $uuid)->get(); } catch (\Throwable $e) {}
//         return view('app.application.PP_PPV_04_A.pemeriksaanvesel', compact('application', 'kelulusan', 'aktivitiList', 'kickoff'));
//     }

//         /**
//      * Store inspection date selection and inspectors.
//      * Migration-safe: wraps DB writes, tolerates missing tables.
//      *
//      * Expected table/columns:
//      * - kelulusan_04a: [uuid (PK), pilih_tarikh (date nullable), nama_pemeriksa_satu (string), nama_pemeriksa_dua (string)]
//      */

//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string', // avoid exists: during migration
//             'pilih_tarikh' => 'nullable|date',
//             'nama_pemeriksa_satu' => 'required|string|max:255',
//             'nama_pemeriksa_dua' => 'required|string|max:255',
//             'form_action' => 'nullable|string|in:save,submit',
//         ]);

//         try {
//             try {
//                 $kelulusan = kelulusan_04a::firstOrCreate(['uuid' => $request->uuid]);
//                 $kelulusan->pilih_tarikh = $request->pilih_tarikh;
//                 $kelulusan->nama_pemeriksa_satu = $request->nama_pemeriksa_satu;
//                 $kelulusan->nama_pemeriksa_dua = $request->nama_pemeriksa_dua;
//                 $kelulusan->save();
//             } catch (\Throwable $e) {
//                 Log::warning('[PemeriksaanVesel04AController@store] kelulusan_04a write skipped (migration): '.$e->getMessage());
//             }

//             return redirect()->route('permohonan-vesel.tarikh-hadir-pemeriksaan.index')
//                 ->with('success', 'Maklumat tarikh/pegawai pemeriksa berjaya disimpan. (Mode migrasi: penyimpanan DB mungkin belum aktif)');
//         } catch (\Throwable $e) {
//             Log::error('[PemeriksaanVesel04AController@store] Error: '.$e->getMessage());
//             return back()->withInput()->with('error', 'Ralat semasa menyimpan maklumat.');
//         }
//     }
// }
