<?php

namespace App\Http\Controllers\PP_PPV_08_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Route as RouteFacade;
// use App\Models\PP_PPV_08_A\permohonan_04a;
// use App\Models\PP_PPV_08_A\mesyuarat_100_04a;
// use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_08_A\ppv04aVesselApplication;
use App\Models\PP_PPV_08_A\ppv04aVesselLog;
use App\Models\PP_PPV_08_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_08_A\ppv04aVesselLaporan;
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
use Illuminate\Validation\Rule;

class SemakanSokongan04AController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'ppv08a-BDN' application type from CodeMaster
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv08a-BDN')->value('id');

        // Handle case where the application type code might not exist (important for robustness)
        if (is_null($ppv04aBdnCodeId)) {
            Log::error("Code 'ppv08a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_08_A.m4s5_semakan-fa.index', compact('applications'));
        }

        // Collect the CodeMaster IDs for the statuses we want to display (131 & 136)
        $statusCodes = CodeMaster::where('type', 'ppv08a-BDN')
            ->whereIn('code', ['131', '136'])
            ->pluck('id', 'code');

        if ($statusCodes->isEmpty()) {
            Log::warning("Status codes 131/136 for 'ppv08a-BDN' not found. Listing will be empty.");
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aBdnCodeId)
            ->when($statusCodes->isNotEmpty(), function ($query) use ($statusCodes) {
                $query->whereIn('application_status_id', $statusCodes->values());
            })
            ->whereIn('sequence_no', ['131', '136'])
            // ->whereIn('sequence_no', ['131'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_08_A.m4s5_semakan-fa.index', compact('applications'));
    }

    public function review_support($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();

        $log = ppv04aVesselLog::where('application_id', $id)
            ->where('application_status_id', $application->application_status_id)
            ->where('is_active', 0)
            ->first();

        $negativeFeedbackLog = ppv04aVesselLog::where('application_id', $id)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereIn('review_flag', ['0', 0])
                    ->orWhereIn('support_flag', ['0', 0]);
            })
            ->latest('created_at')
            ->first();

        return view('app.application.PP_PPV_08_A.semakansokongan', compact('application', 'laporan', 'log', 'negativeFeedbackLog'));
    }

    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => ['nullable', Rule::in(['0', '1'])],
            'support_flag' => ['nullable', Rule::in(['0', '1']), 'required_if:review_status,1'],
            'remarks' => 'nullable|string|max:1000',
        ]);

        $supportFlag = $request->review_status === '1'
            ? $request->input('support_flag')
            : null;

        $existingDraft = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '114',
                'review_flag' => $request->review_status,
                'support_flag' => $supportFlag,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        } else {
            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '114',
                'review_flag' => $request->review_status,
                'support_flag' => $supportFlag,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('special-vessel-application-new.semakan-ulasan-fa.index')->with('success', 'Semakan Laporan berjaya disimpan.');
    }

    //     public function submit(Request $request, $id)
//     {
//         $application = ppv04aVesselApplication::findOrFail($id);

    //         $validated = $request->validate([
//             'review_status' => ['required', Rule::in(['0', '1'])],
//             'support_flag' => ['nullable', Rule::in(['0', '1']), 'required_if:review_status,1'],
//             'remarks' => 'nullable|string|max:1000',
//         ]);

    //         // $approvedStatus = CodeMaster::ensureCode('ppv08a-BDN', '115', 'Semakan Laporan', 115);
//         // $negativeStatus = CodeMaster::ensureCode('ppv08a-BDN', '143', 'Semakan Laporan Tidak Lengkap', 143);


    //         DB::transaction(function () use ($application, $request, $approvedStatus, $negativeStatus) {
//             $supportFlag = $request->review_status === '1'
//                 ? $request->input('support_flag')
//                 : null;
//             $existingDraft = ppv04aVesselLog::where([
//                 'application_id' => $application->id,
//                 'created_by' => Auth::user()->id,
//                 'is_active' => 0,
//             ])->latest('created_at')->first();

    //             if ($existingDraft) {
//                 $existingDraft->update([
//                     'application_status_id' => $application->application_status_id,
//                     'sequence_no' => '114',
//                     'review_flag' => $request->review_status,
//                     'support_flag' => $supportFlag,
//                     'remarks' => $request->remarks,
//                     'created_at' => now(),
//                 ]);
//             } else {
//                 ppv04aVesselLog::create([
//                     'application_id' => $application->id,
//                     'created_by' => Auth::user()->id,
//                     'is_active' => 0,
//                     'application_status_id' => $application->application_status_id,
//                     'sequence_no' => '114',
//                     'review_flag' => $request->review_status,
//                     'support_flag' => $supportFlag,
//                     'remarks' => $request->remarks,
//                     'created_at' => now(),
//                 ]);
//             }

    //             // Determine the next status first so both the application and log share the same context
//             if ($request->review_status === '1' && $supportFlag === '1') {
//                 $nextStatus = $approvedStatus;
//                 $nextSequence = '115';
//                 $statusName = $approvedStatus->name ?? 'Semakan Laporan';
//                 $isComplete = true;
//             } else {
//                 $nextStatus = $negativeStatus;
//                 $nextSequence = '143';
//                 $statusName = $negativeStatus->name ?? 'Semakan Laporan Tidak Lengkap';
//                 $isComplete = $request->review_status === '1';
//             }

    //             $application->update([
//                 'application_status_id' => $nextStatus->id,
//                 'sequence_no' => $nextSequence,
//                 'status' => $statusName,
//                 'is_complete' => $isComplete,
//                 'updated_at' => now(),
//             ]);

    //             $application->refresh();

    //             // Create final log entry that captures the decision made by the FA officer using the updated application context
//             ppv04aVesselLog::create([
//                 'application_id' => $application->id,
//                 'created_by' => Auth::user()->id,
//                 'is_active' => 1, // Final
//                 'application_status_id' => $application->application_status_id,
//                 'sequence_no' => $application->sequence_no,
//                 'review_flag' => $request->review_status,
//                 'support_flag' => $supportFlag,
//                 'remarks' => $request->remarks,
//                 'created_at' => now(),
//             ]);
//         });

    //         return redirect()->route('special-vessel-application-new.semakan-ulasan-fa.index')->with('success', 'Semakan Laporan berjaya dihantar.');
//     }
// }



    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => ['required', Rule::in(['0', '1'])],
            'support_flag' => ['nullable', Rule::in(['0', '1']), 'required_if:review_status,1'],
            'remarks' => 'nullable|string|max:1000',
        ]);

        // --- Fetch (and seed if missing) CodeMaster rows ---
        // Positive / Approved: 115
        $approvedStatusId = CodeMaster::where('code', '115')
            ->where('type', 'ppv08a-BDN')
            ->value('id');

        if (!$approvedStatusId) {
            // Seed and re-fetch
            CodeMaster::seed('ppv08a-BDN', '115', 'Semakan Laporan', 'Semakan Laporan', 115);
            $approvedStatusId = CodeMaster::where('code', '115')
                ->where('type', 'ppv08a-BDN')
                ->value('id');
        }

        // Negative / Not complete: 143
        $negativeStatus = CodeMaster::where('type', 'ppv08a-BDN')
            ->where('code', '143')
            ->first();

        if (!$negativeStatus) {
            // Seed and re-fetch (use your wording)
            CodeMaster::seed('ppv08a-BDN', '143', 'Laporan Tidak Lengkap', 'Laporan Tidak Lengkap', 143);
            $negativeStatus = CodeMaster::where('type', 'ppv08a-BDN')
                ->where('code', '143')
                ->first();
        }

        // Final guard: if still missing, fail early
        if (!$approvedStatusId || !$negativeStatus) {
            throw new \RuntimeException('CodeMaster rows for ppv08a-BDN (115/143) are missing.');
        }

        DB::transaction(function () use ($application, $request, $approvedStatusId, $negativeStatus) {
            $supportFlag = $request->review_status === '1'
                ? $request->input('support_flag')
                : null;

            // Upsert the draft (is_active = 0)
            $existingDraft = ppv04aVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0,
            ])->latest('created_at')->first();

            if ($existingDraft) {
                $existingDraft->update([
                    'application_status_id' => $application->application_status_id,
                    'sequence_no' => '114',
                    'review_flag' => $request->review_status,
                    'support_flag' => $supportFlag,
                    'remarks' => $request->remarks,
                    'created_at' => now(),
                ]);
            } else {
                ppv04aVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 0,
                    'application_status_id' => $application->application_status_id,
                    'sequence_no' => '114',
                    'review_flag' => $request->review_status,
                    'support_flag' => $supportFlag,
                    'remarks' => $request->remarks,
                    'created_at' => now(),
                ]);
            }

            // Decide next status
            if ($request->review_status === '1' && $supportFlag === '1') {
                // Approved path (115)
                $nextStatusId = $approvedStatusId;
                $nextSequence = '115';
                $statusName = 'Semakan Laporan';
                $isComplete = true;
            } else {
                // Negative / not complete (143)
                $nextStatusId = $negativeStatus->id;
                $nextSequence = '143';
                $statusName = $negativeStatus->name ?? 'Laporan Tidak Lengkap';
                $isComplete = $request->review_status === '1';
            }

            // Update application
            $application->update([
                'application_status_id' => $nextStatusId,
                'sequence_no' => $nextSequence,
                'status' => $statusName,
                'is_complete' => $isComplete,
                'updated_at' => now(),
            ]);

            $application->refresh();

            // Final log (is_active = 1)
            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1, // Final
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'review_flag' => $request->review_status,
                'support_flag' => $supportFlag,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        });

        return redirect()
            ->route('special-vessel-application-new.semakan-ulasan-fa.index')
            ->with('success', 'Semakan Laporan berjaya dihantar.');
    }

}

//     public function index()
//     {
//         // Prefer MPPI models + view when available; fallback to 04A
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\CodeMaster::class)) {
//             $mppiTypeId = \App\Models\CodeMaster::where('code', 'MPPI-BDN')->value('id');
//             if (is_null($mppiTypeId)) {
//                 Log::error("Code 'MPPI-BDN' not found in CodeMaster.");
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::whereRaw('0=1')->paginate(10);
//             } else {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])
//                     ->where('application_type_id', $mppiTypeId)
//                     ->where('sequence_no', '114')
//                     ->orderBy('created_at','desc')
//                     ->paginate(10);
//             }
//             return view('app.mppiVessel.BDN.pegawai.12_semakanLaporan.index1', compact('reviews'));
//         }

//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_08_A.m4s5_semakan-fa.index', compact('applications'));
//     }
//     public function review_support($uuid) {
//         // Load application; required for view context
//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();

//         // Try load mesyuarat_100; if missing, provide a lightweight stub so the view can render
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->first();
//         if (!$mesyuarat100) {
//             $mesyuarat100 = new mesyuarat_100_04a([ 'uuid' => $uuid ]);
//             // Note: not persisted; this only allows the page to display.
//         }

//         // Previously gated on akuan_kcbio; allow access and optionally warn instead of redirecting
//         // if (!$mesyuarat100->akuan_kcbio) {
//         //     return redirect()->route('tarikh-100.hob.index')
//         //         ->with('error', 'Sila lengkapkan Persetujuan terlebih dahulu.');
//         // }

//         return view('app.application.PP_PPV_08_A.semakansokongan', compact('application', 'mesyuarat100'));
//     }

// public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'semakan_hob' => 'required|string|in:Lengkap,Tidak Lengkap',
//             'ulasan_hob' => 'required|string|max:255',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->semakan_hob = $request->semakan_hob;
//         $mesyuarat100->ulasan_hob = $request->ulasan_hob;
//         $mesyuarat100->save();


//         return redirect()->route('tarikh-100.semakan-fa.index')
//             ->with('success', 'Data Berjaya Disimpan.');
//     }

//     /**
//      * MPPI flow: render create page for review (optional; used if your MPPI routes are active).
//      */
//     public function create($id)
//     {
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)) {
//             $application = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])->find($id);
//             $laporan = class_exists(\App\Models\MPPI_Vessel\MppiVesselLaporan::class)
//                 ? \App\Models\MPPI_Vessel\MppiVesselLaporan::where('application_id', $id)->first() : null;
//             $log = class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class) && $application
//                 ? \App\Models\MPPI_Vessel\MppiVesselLog::where('application_id', $id)
//                     ->where('application_status_id', $application->application_status_id)
//                     ->where('is_active', 0)->first() : null;

//             if ($application && view()->exists('app.mppiVessel.BDN.pegawai.12_semakanLaporan.create1')) {
//                 return view('app.mppiVessel.BDN.pegawai.12_semakanLaporan.create1', compact('application','laporan','log'));
//             }
//         }

//         // Fallback (04A view already handled by review_support via uuid)
//         return redirect()->back();
//     }

//     /**
//      * MPPI flow: save review draft.
//      */
//     public function save(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Draf semakan (stub) disimpan. Model MPPI belum dimigrasikan.');
//         }

//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);
//         $request->validate([
//             'review_status' => 'nullable',
//             'remarks' => 'nullable|string|max:1000',
//         ]);

//         $existingDraft = \App\Models\MPPI_Vessel\MppiVesselLog::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ])->latest('created_at')->first();

//         $payload = [
//             'application_status_id' => $application->application_status_id,
//             'sequence_no' => '114',
//             'review_flag' => $request->input('review_status'),
//             'remarks' => $request->input('remarks'),
//             'created_at' => now(),
//         ];

//         if ($existingDraft) { $existingDraft->update($payload); }
//         else { \App\Models\MPPI_Vessel\MppiVesselLog::create($payload + [
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ]); }

//         if (RouteFacade::has('mppi-vessel-application-bdn.100-vessel-construction-report-review.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report-review.index')->with('success', 'Semakan Laporan berjaya disimpan.');
//         }
//         return back()->with('success', 'Semakan Laporan berjaya disimpan.');
//     }

//     /**
//      * MPPI flow: final submit review and update status accordingly.
//      */
//     public function submit(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Semakan Laporan (stub) dihantar. Model MPPI belum dimigrasikan.');
//         }

//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);
//         $request->validate([
//             'review_status' => 'required',
//             'remarks' => 'nullable|string|max:1000',
//         ]);

//         // Final log
//         \App\Models\MPPI_Vessel\MppiVesselLog::create([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 1,
//             'application_status_id' => $application->application_status_id,
//             'sequence_no' => '114',
//             'review_flag' => $request->input('review_status'),
//             'remarks' => $request->input('remarks'),
//             'created_at' => now(),
//         ]);

//         // Advance or rollback status via CodeMaster when available
//         if (class_exists(\App\Models\CodeMaster::class)) {
//             if ($request->input('review_status') === '1') {
//                 $approved = \App\Models\CodeMaster::where('code','116')->where('type','MPPI-BDN')->first();
//                 if ($approved) { $application->update(['application_status_id' => $approved->id, 'sequence_no' => '115', 'status' => 'Laporan 100% Pembinaan Vesel Diluluskan', 'updated_at' => now()]); }
//             } else {
//                 $rework = \App\Models\CodeMaster::where('code','113')->where('type','MPPI-BDN')->first();
//                 if ($rework) { $application->update(['application_status_id' => $rework->id, 'sequence_no' => '113', 'status' => 'Laporan 100% Pembinaan Vesel Ditolak', 'updated_at' => now()]); }
//             }
//         }

//         if (RouteFacade::has('mppi-vessel-application-bdn.100-vessel-construction-report-review.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-report-review.index')->with('success', 'Semakan Laporan berjaya dihantar.');
//         }
//         return back()->with('success', 'Semakan Laporan berjaya dihantar.');
//     }
// }
