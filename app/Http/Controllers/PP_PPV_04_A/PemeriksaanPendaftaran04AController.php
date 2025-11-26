<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;   // Expected: applications with uuid
// use App\Models\PP_PPV_04_A\kelulusan_04a;    // Holds pemeriksaan fields (uuid, cadang_tarikh_periksa, Tempat_Pemeriksaan)
// use App\Models\PP_PPV_04_A\aktiviti_slp_04a; // Optional: show related activities

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class PemeriksaanPendaftaran04AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m5s3_pemeriksaan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            // ->where('sequence_no', '119')
            ->whereIn('sequence_no', ['119', '138'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m5s3_pemeriksaan.index', compact('applications'));
    }

    public function register_inspection(string $uuid)
    {
        $application = ppv04aVesselApplication::with(['vessel', 'user'])->findOrFail($uuid);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $kickoff = ppv04aVesselKickoff::where('application_id', $application->id)
            ->where('type_meeting', 'Pemeriksaan Pendaftaran')
            ->latest('id')
            ->first();

        $today = now()->toDateString();

        return view('app.application.PP_PPV_04_A.pemeriksaanpendaftaran', compact('application', 'today', 'kickoff','logs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|uuid|exists:ppv04a_vessel_application,id',
            'meeting_date' => 'required|date',
            'meeting_time' => 'required|date_format:H:i',
            'meeting_place' => 'required|string|max:255',
        ]);

        try {
            $application = ppv04aVesselApplication::withTrashed()->findOrFail($validated['application_id']);

            $meetingDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $validated['meeting_date'] . ' ' . $validated['meeting_time']);

            $kickoff = ppv04aVesselKickoff::firstOrNew([
                'application_id' => $application->id,
                'type_meeting' => 'Pemeriksaan Pendaftaran',
            ]);

            if (!$kickoff->exists) {
                $kickoff->created_by = Auth::id();
            }

            $kickoff->fill([
                'application_type_id' => $application->application_type_id,
                'meeting_place' => $validated['meeting_place'],
                'suggested_date' => $validated['meeting_date'],
                'meeting_time' => $meetingDateTime,
                'shipyard_suggestion' => $validated['meeting_place'],
            ]);
            $kickoff->updated_by = Auth::id();
            $kickoff->save();

            $nextStatusId = CodeMaster::where('code', '120')
                ->where('type', 'ppv04a-BDN')
                ->value('id');

            if ($nextStatusId) {
                $application->application_status_id = $nextStatusId;
            }

            $application->sequence_no = '120';
            $application->status = 'Tarikh Diterima';
            $application->updated_by = Auth::id();
            $application->updated_at = now();
            $application->save();

            return redirect()
                ->route('permohonan-vesel.permohonan.index')
                ->with('success', 'Maklumat pemeriksaan pendaftaran berjaya dihantar.');
        } catch (\Throwable $e) {
            Log::error('[PemeriksaanPendaftaran04AController@store] ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return back()
                ->withInput()
                ->with('error', 'Ralat semasa menyimpan maklumat pemeriksaan. Sila cuba lagi.');
        }

    }
}



/**
 * List applications that can register inspection.
 * Migration-safe: provides sample data if DB is not ready.
 */
//     public function index()
//     {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('[PemeriksaanPendaftaran04AController@index] permohonan_04a unavailable: '.$e->getMessage());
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

//         return view('app.application.PP_PPV_04_A.m5s3_pemeriksaan.index', compact('applications'));
//     }

//     /**
//      * Render the inspection registration form.
//      * Allows rendering during migration if tables are missing.
//      */
//     public function register_inspection(string $uuid)
//     {
//         $application = null;
//         $kelulusan = null;
//         $aktivitiList = collect();

//         try { $application = permohonan_04a::where('uuid', $uuid)->first(); } catch (\Throwable $e) {
//             Log::info('[PemeriksaanPendaftaran04AController@register_inspection] permohonan_04a unavailable: '.$e->getMessage());
//         }

//         $kelulusanLoaded = false;
//         try {
//             $kelulusan = kelulusan_04a::where('uuid', $uuid)->first();
//             $kelulusanLoaded = (bool) $kelulusan;
//         } catch (\Throwable $e) {
//             Log::info('[PemeriksaanPendaftaran04AController@register_inspection] kelulusan_04a unavailable: '.$e->getMessage());
//         }
//         if (!$kelulusan) {
//             $kelulusan = (object) [
//                 'uuid' => $uuid,
//                 'cadang_tarikh_periksa' => null,
//                 'Tempat_Pemeriksaan' => null,
//                 'ulasan_SLP' => 'Perlu', // assume review done so page can proceed during migration
//             ];
//         }

//         // Only enforce gating when actual record was loaded and indicates missing review
//         if ($kelulusanLoaded && empty($kelulusan->ulasan_SLP)) {
//             return redirect()->route('kelulusan-vesel.semakan-aktiviti.index')
//                 ->with('error', 'Sila lengkapkan Perlu SLP terlebih dahulu.');
//         }

//         try { $aktivitiList = aktiviti_slp_04a::where('kelulusan_uuid', $uuid)->get(); } catch (\Throwable $e) {}

//         return view('app.application.PP_PPV_04_A.pemeriksaanpendaftaran', compact('application', 'kelulusan', 'aktivitiList'));
//     }

//     /**
//      * Persist inspection proposal (date/place).
//      * Migration-safe: attempts DB writes and tolerates failures with logs.
//      *
//      * Expected tables/columns:
//      * - kelulusan_04a: [uuid (PK), cadang_tarikh_periksa (date nullable), Tempat_Pemeriksaan (string)]
//      */
//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string', // avoid exists: during migration
//             'cadang_tarikh_periksa' => 'nullable|date',
//             'Tempat_Pemeriksaan' => 'required|string|max:255',
//         ]);

//         try {
//             try {
//                 $kelulusan = kelulusan_04a::firstOrCreate(['uuid' => $request->uuid]);
//                 $kelulusan->cadang_tarikh_periksa = $request->cadang_tarikh_periksa;
//                 $kelulusan->Tempat_Pemeriksaan = $request->Tempat_Pemeriksaan;
//                 $kelulusan->save();
//             } catch (\Throwable $e) {
//                 Log::warning('[PemeriksaanPendaftaran04AController@store] kelulusan_04a write skipped (migration): '.$e->getMessage());
//             }

//             return redirect()->route('permohonan-vesel.pemeriksaan-pendaftaran.index')
//                 ->with('success', 'Maklumat pemeriksaan berjaya disimpan. (Mode migrasi: penyimpanan pangkalan data mungkin belum aktif)');
//         } catch (\Throwable $e) {
//             Log::error('[PemeriksaanPendaftaran04AController@store] Error: '.$e->getMessage());
//             return back()->withInput()->with('error', 'Ralat semasa menyimpan maklumat pemeriksaan.');
//         }
//     }
// }
