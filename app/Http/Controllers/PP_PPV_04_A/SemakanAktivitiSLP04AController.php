<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;   // Expected: applications with uuid...
// use App\Models\PP_PPV_04_A\kelulusan_04a;    // Holds SLP decision + review (columns: uuid, perlu_SLP, semakan_SLP, ulasan_SLP)
// use App\Models\PP_PPV_04_A\aktiviti_slp_04a; // Holds activities (columns: kelulusan_uuid, bil, tujuan, dari, ke)


use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselSlp;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class SemakanAktivitiSLP04AController extends Controller
{
    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where the application type code might not exist (important for robustness)
        if (is_null($ppv04aBdnCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m5s2_semakan-aktiviti.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aBdnCodeId)
            ->where('sequence_no', '118')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s2_semakan-aktiviti.index', compact('applications'));
    }

    public function review_SLP($id)
    {
        $application = ppv04aVesselApplication::with(['user', 'vessel', 'slp'])->findOrFail($id);

        // $log = ppv04aVesselLog::where('application_id', $id)
        //     ->where('application_status_id', $application->application_status_id)
        //     ->where('is_active', 0)
        //     ->orderBy('created_at', 'desc')
        //     ->first(); // Update to 106 if minute meeting is ok

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $slp = $application->slp;

        $aktivitiList = collect();

        if ($slp) {
            $aktivitiList = collect([
                (object) [
                    'bil' => 1,
                    'tujuan' => $slp->activity_name,
                    'dari' => $slp->place_from,
                    'ke' => $slp->place_to,
                ],
            ]);
        }

        $reviewFlag = data_get($logs, 'review_flag');

        if (!is_null($reviewFlag)) {
            $semakanSlp = $reviewFlag ? 'Perlu' : 'Tidak Perlu';
        } elseif ($slp && !is_null($slp->need_slp)) {
            $semakanSlp = $slp->need_slp ? 'Perlu' : 'Tidak Perlu';
        } else {
            $semakanSlp = null;
        }

        $kelulusan = (object) [
            'uuid' => $application->id,
            'semakan_SLP' => $semakanSlp,
            'ulasan_SLP' => data_get($logs, 'remarks'),
        ];

        return view('app.application.PP_PPV_04_A.semakan_aktivitiSLP', compact('application', 'log', 'kelulusan', 'aktivitiList','logs'));
    }

    public function save(Request $request)
    {
        $validated = $request->validate([
            'uuid' => 'required|exists:ppv04a_vessel_application,id',
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $application = ppv04aVesselApplication::findOrFail($validated['uuid']);

        try {
            $existingDraft = ppv04aVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0,
            ])->latest('created_at')->first();

            if ($existingDraft) {
                $existingDraft->update([
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => (int) $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            } else {
                ppv04aVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 0, // Draft
                    'application_status_id' => $application->application_status_id,
                    'review_flag' => (int) $validated['review_status'],
                    'sequence_no' => '118',
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            }

            return redirect()->route('permohonan-vesel.semakan-aktiviti.index')->with('success', 'Draf berjaya disimpan!');

        } catch (\Exception $e) {
            Log::error('Error saving SLP review draft: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Ralat berlaku semasa menyimpan draf.'], 500);
        }
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'uuid' => 'required|exists:ppv04a_vessel_application,id',
            'review_status' => 'required|in:1,0',
            'ulasan' => 'required|string|max:255',
        ]);

        $application = ppv04aVesselApplication::findOrFail($validated['uuid']);
        $needSlp = (int) $validated['review_status'] === 1;

        $log = ppv04aVesselLog::where('application_id', $application->id)
            ->orderByDesc('created_at')
            ->first();

        $logData = [
            'application_status_id' => $application->application_status_id,
            'review_flag' => $needSlp,
            'remarks' => $validated['ulasan'],
            'is_active' => 1,
            'created_at' => now(),
        ];

        if ($log) {
            $log->update($logData);
        } else {
            ppv04aVesselLog::create(array_merge($logData, [
                'application_id' => $application->id,
                'created_by' => Auth::id(),
            ]));
        }

        $statusCode = $needSlp ? '119' : '129';
        $statusLabel = $needSlp ? 'Aktiviti SLP Diisi' : 'Aktiviti SLP Tidak Lengkap';

        $status = CodeMaster::where('code', $statusCode)
            ->where('type', 'ppv04a-BDN')
            ->first();

        $application->update([
            'application_status_id' => optional($status)->id,
            'updated_at' => now(),
            'sequence_no' => $statusCode,
            'status' => $statusLabel,
        ]);

        return redirect()
            ->route('permohonan-vesel.semakan-aktiviti.index')
            ->with('success', 'Semakan berjaya disimpan!');
    }

}








//     /**
//      * List applications awaiting SLP review.
//      * Renders even if tables/models are not yet present (migration-safe).
//      */
//     public function index()
//     {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('[SemakanAktivitiSLP04AController@index] permohonan_04a unavailable during migration: '.$e->getMessage());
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

//         return view('app.application.PP_PPV_04_A.m5s2_semakan-aktiviti.index', compact('applications'));
//     }

//     /**
//      * Review screen for a specific UUID.
//      * Provides placeholders if database is not ready yet.
//      */
//     public function review_SLP(string $uuid)
//     {
//         $application = null;
//         $kelulusan = null;
//         $aktivitiList = collect();

//         // Load application (optional during migration)
//         try { $application = permohonan_04a::where('uuid', $uuid)->first(); } catch (\Throwable $e) {
//             Log::info('[SemakanAktivitiSLP04AController@review_SLP] permohonan_04a unavailable: '.$e->getMessage());
//         }

//         // Load kelulusan; if missing DB, supply placeholder
//         $kelulusanLoaded = false;
//         try {
//             $kelulusan = kelulusan_04a::where('uuid', $uuid)->first();
//             $kelulusanLoaded = (bool) $kelulusan;
//         } catch (\Throwable $e) {
//             Log::info('[SemakanAktivitiSLP04AController@review_SLP] kelulusan_04a unavailable: '.$e->getMessage());
//         }
//         if (!$kelulusan) {
//             $kelulusan = (object) [
//                 'uuid' => $uuid,
//                 'perlu_SLP' => 'Perlu', // assume Perlu to allow review during migration
//                 'semakan_SLP' => null,
//                 'ulasan_SLP' => null,
//             ];
//         }

//         // If DB available and perlu_SLP not set/false, you may redirect; during migration skip this gate
//         if ($kelulusanLoaded && empty($kelulusan->perlu_SLP)) {
//             return redirect()->route('kelulusan-vesel.borang-aktiviti.index')
//                 ->with('error', 'Sila lengkapkan Perlu SLP terlebih dahulu.');
//         }

//         // Load activities (optional during migration)
//         try { $aktivitiList = aktiviti_slp_04a::where('kelulusan_uuid', $uuid)->get(); } catch (\Throwable $e) {}

//         return view('app.application.PP_PPV_04_A.semakan_aktivitiSLP', compact('application', 'kelulusan', 'aktivitiList'));
//     }

//     /**
//      * Store review decision and remarks.
//      * Migration-safe: writes are attempted but failures are tolerated with logs.
//      *
//      * Expected tables/columns:
//      * - kelulusan_04a: [uuid (PK), perlu_SLP, semakan_SLP, ulasan_SLP]
//      */
//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string', // avoid exists: during migration
//             'semakan_SLP' => 'required|string|in:Perlu,Tidak Perlu',
//             'ulasan_SLP' => 'required|string|max:255',
//         ]);

//         try {
//             // Upsert (or update) review fields
//             try {
//                 $kelulusan = kelulusan_04a::firstOrCreate(['uuid' => $request->uuid]);
//                 $kelulusan->semakan_SLP = $request->semakan_SLP;
//                 $kelulusan->ulasan_SLP = $request->ulasan_SLP;
//                 $kelulusan->save();
//             } catch (\Throwable $e) {
//                 Log::warning('[SemakanAktivitiSLP04AController@store] kelulusan_04a write skipped (migration): '.$e->getMessage());
//             }

//             return redirect()->route('kelulusan-vesel.semakan-aktiviti.index')
//                 ->with('success', 'Semakan SLP berjaya disimpan. (Mode migrasi: penyimpanan pangkalan data mungkin belum aktif)');
//         } catch (\Throwable $e) {
//             Log::error('[SemakanAktivitiSLP04AController@store] Error: '.$e->getMessage());
//             return back()->withInput()->with('error', 'Ralat semasa menyimpan semakan.');
//         }
//     }
// }
