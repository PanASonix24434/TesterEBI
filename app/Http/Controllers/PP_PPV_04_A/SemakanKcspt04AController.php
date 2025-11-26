<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Route as RouteFacade;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
// use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteDiscussion;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMessage;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteOtherMatters;
use App\Models\PP_PPV_04_A\ppv04aVesselMinutePostponement;
use App\Models\PP_PPV_04_A\ppv04aVesselPemantauan;
use App\Models\PP_PPV_04_A\ppv04aVesselLaporan;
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

class SemakanKcspt04AController extends Controller
{

    // public function index()
    // {
    //     // Get the ID for the 'ppv04a-BDN' application type from CodeMaster
    //     $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');


    //     if (is_null($ppv04aBdnCodeId)) {
    //         return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
    //     }

    //     $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
    //         ->where('application_type_id', $ppv04aBdnCodeId)
    //         ->where('sequence_no', '115')
    //         ->orderBy('created_at', 'desc')
    //         ->paginate(10);

    //     return view('app.application.PP_PPV_04_A.m4s6_semakan.index', compact('reviews'));
    // }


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
            return view('app.application.PP_PPV_04_A.m4s6_semakan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            // ->where('sequence_no', '113')
            ->whereIn('sequence_no', ['115', '137'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m4s6_semakan.index', compact('applications'));
    }

    public function review($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $mesyuarat = ppv04aVesselMinuteMeeting::where('application_id', $id)->first();
        $message = collect();
        $discussion = collect();
        $otherMatters = collect();
        $postponement = collect();

        if ($mesyuarat) {
            $message = ppv04aVesselMinuteMessage::where('minute_meeting_id', $mesyuarat->id)->get();
            $discussion = ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get();
            $otherMatters = ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get();
            $postponement = ppv04aVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get();
        }
        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();
        $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();
        // $logs = ppv04aVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();
        $newlog = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        $negativeFeedbackLog = ppv04aVesselLog::where('application_id', $id)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereIn('review_flag', ['0', 0])
                    ->orWhereIn('support_flag', ['0', 0]);
            })
            ->latest('created_at')
            ->first();

        return view('app.application.PP_PPV_04_A.m4s6_semakan.review', compact('application', 'laporan', 'logs', 'newlog', 'mesyuarat', 'message', 'discussion', 'otherMatters', 'postponement', 'pemantauan', 'negativeFeedbackLog','logs'));
    }

    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $existingDraft = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '115',
                'review_flag' => $request->review_status,
                'support_flag' => $request->support_status,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        } else {
            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'sequence_no' => '115',
                'review_flag' => $request->review_status,
                'support_flag' => $request->support_status,
                'remarks' => $request->remarks,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('permohonan-vesel.semakan-ulasan-kcspt.index')->with('success', 'Semakan Laporan berjaya disimpan.');
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        if ($request->review_status === '1') {
            $request->validate([
                'support_status' => 'required|in:1,0',
            ]);
        }

        // Create final log entry
        ppv04aVesselLog::create([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 1, // Final
            'application_status_id' => $application->application_status_id,
            'sequence_no' => '115',
            'review_flag' => $request->review_status,
            'support_flag' => $request->review_status === '1' ? $request->support_status : null,
            'remarks' => $request->remarks,
            'created_at' => now(),
        ]);

        // Update application status based on review and support
        $code136Id = CodeMaster::where('code', '136')->where('type', 'ppv04a-BDN')->value('id');
        $code116Id = CodeMaster::where('code', '116')->where('type', 'ppv04a-BDN')->value('id');

        if (is_null($code136Id)) {
            abort(500, 'Kod status 136 tidak dijumpai dalam CodeMaster.');
        }

        if ($request->review_status === '0') {
            $application->update([
                'application_status_id' => $code136Id,
                'sequence_no' => '136',
                'status' => 'Tidak Lengkap - Semakan Ulasan KCSPT',
                'updated_at' => now(),
            ]);
        } elseif ($request->support_status === '1') {
            // If Sokong (Support = 1), application is approved regardless of review status
            if (is_null($code116Id)) {
                abort(500, 'Kod status 116 tidak dijumpai dalam CodeMaster.');
            }

            $application->update([
                'application_status_id' => $code116Id,
                'sequence_no' => '116',
                'status' => 'Diluluskan',
                'updated_at' => now(),
            ]);
        } else {
            // If Tidak Sokong (Support = 0), application follows the negative flow
            $application->update([
                'application_status_id' => $code136Id,
                'sequence_no' => '136',
                'status' => 'Permohonan Ditolak',
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('permohonan-vesel.semakan-ulasan-kcspt.index')->with('success', 'Semakan Laporan berjaya dihantar.');
    }
} 


//     public function index()
//     {
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\CodeMaster::class)) {
//             $typeId = \App\Models\CodeMaster::where('code','MPPI-BDN')->value('id');
//             if (is_null($typeId)) {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::whereRaw('0=1')->paginate(10);
//             } else {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])
//                     ->where('application_type_id', $typeId)
//                     ->where('sequence_no', '115')
//                     ->orderBy('created_at','desc')->paginate(10);
//             }
//             if (view()->exists('app.mppiVessel.BDN.pegawai.13_semakandansokongan.index1')) {
//                 return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.index1', compact('reviews'));
//             }
//         }
//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m4s6_semakan.index', compact('applications'));
//     }
//     //     return view('app.application.PP_PPV_04_A.m4s6_semakan.index', compact('applications'));
//     // }
//     public function review($uuid)
//     {

//         //     return view('app.application.PP_PPV_04_A.m4s6_semakan.review', []);
//         // }

//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->first();
//         $mesyuarat = null; $message = collect(); $discussion = collect(); $otherMatters = collect(); $postponement = collect();
//         $pemantauan = null; $laporan = null; $logs = collect(); $newlog = null;
//         return view('app.application.PP_PPV_04_A.m4s6_semakan.review', compact(
//             'application','mesyuarat100','mesyuarat','message','discussion','otherMatters','postponement','pemantauan','laporan','logs','newlog'
//         ));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'semakan_kcspt' => 'required|string|in:Lengkap,Tidak Lengkap',
//             'sokongan_kcspt' => 'required|string|in:Sokong,Tidak Sokong',
//             'ulasan_kcspt' => 'required|string|max:255',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->semakan_kcspt = $request->semakan_kcspt;
//         $mesyuarat100->sokongan_kcspt = $request->sokongan_kcspt;
//         $mesyuarat100->ulasan_kcspt = $request->ulasan_kcspt;
//         $mesyuarat100->save();


//         return redirect()->route('tarikh-100.semakan-kcspt.index')
//             ->with('success', 'Data Berjaya Disimpan.');
//     }

//     // MPPI helpers (optional, guarded by class_exists)
//     public function create($id)
//     {
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)) {
//             $application = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])->find($id);
//             if ($application && view()->exists('app.mppiVessel.BDN.pegawai.13_semakandansokongan.create1')) {
//                 $mesyuarat = class_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteMeeting::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselMinuteMeeting::where('application_id', $id)->first() : null;
//                 $message = $mesyuarat && class_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteMessage::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselMinuteMessage::where('minute_meeting_id', $mesyuarat->id)->get() : collect();
//                 $discussion = $mesyuarat && class_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteDiscussion::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get() : collect();
//                 $otherMatters = $mesyuarat && class_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteOtherMatters::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get() : collect();
//                 $postponement = $mesyuarat && class_exists(\App\Models\MPPI_Vessel\MppiVesselMinutePostponement::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get() : collect();
//                 $pemantauan = class_exists(\App\Models\MPPI_Vessel\MppiVesselPemantauan::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselPemantauan::where('application_id', $id)->first() : null;
//                 $laporan = class_exists(\App\Models\MPPI_Vessel\MppiVesselLaporan::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselLaporan::where('application_id', $id)->first() : null;
//                 $logs = class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class)
//                     ? \App\Models\MPPI_Vessel\MppiVesselLog::where('application_id', $id)->orderBy('created_at','desc')->get() : collect();
//                 $newlog = class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class) && $application
//                     ? \App\Models\MPPI_Vessel\MppiVesselLog::where('application_id', $id)
//                         ->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first() : null;
//                 return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.create1', compact('application','mesyuarat','message','discussion','otherMatters','postponement','pemantauan','laporan','logs','newlog'));
//             }
//         }
//         return redirect()->back();
//     }

//     public function save(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Draf Semakan & Sokongan (stub) disimpan.');
//         }
//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);
//         $request->validate([
//             'review_status' => 'nullable|in:1,0',
//             'support_status' => 'nullable|in:1,0',
//             'remarks' => 'nullable|string|max:1000',
//         ]);
//         $existing = \App\Models\MPPI_Vessel\MppiVesselLog::where([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ])->latest('created_at')->first();
//         $payload = [
//             'application_status_id' => $application->application_status_id,
//             'sequence_no' => '115',
//             'review_flag' => $request->input('review_status'),
//             'support_flag' => $request->input('support_status'),
//             'remarks' => $request->input('remarks'),
//             'created_at' => now(),
//         ];
//         if ($existing) { $existing->update($payload); }
//         else { \App\Models\MPPI_Vessel\MppiVesselLog::create($payload + [
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 0,
//         ]); }
//         if (RouteFacade::has('mppi-vessel-application-bdn.review-and-support.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.review-and-support.index')->with('success', 'Semakan Laporan berjaya disimpan.');
//         }
//         return back()->with('success', 'Semakan Laporan berjaya disimpan.');
//     }

//     public function submit(Request $request, $id)
//     {
//         if (!(class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselLog::class))) {
//             return back()->with('success', 'Semakan Laporan (stub) dihantar.');
//         }
//         $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);
//         $request->validate([
//             'review_status' => 'required|in:1,0',
//             'support_status' => 'required|in:1,0',
//             'remarks' => 'nullable|string|max:1000',
//         ]);
//         \App\Models\MPPI_Vessel\MppiVesselLog::create([
//             'application_id' => $application->id,
//             'created_by' => Auth::id(),
//             'is_active' => 1,
//             'application_status_id' => $application->application_status_id,
//             'sequence_no' => '115',
//             'review_flag' => $request->input('review_status'),
//             'support_flag' => $request->input('support_status'),
//             'remarks' => $request->input('remarks'),
//             'created_at' => now(),
//         ]);
//         if (class_exists(\App\Models\CodeMaster::class)) {
//             if ($request->input('support_status') === '1') {
//                 $approved = \App\Models\CodeMaster::where('code','116')->where('type','MPPI-BDN')->first();
//                 if ($approved) { $application->update(['application_status_id' => $approved->id, 'sequence_no' => '116', 'status' => 'Diluluskan', 'updated_at' => now()]); }
//             } else {
//                 $rejected = \App\Models\CodeMaster::where('code','113')->where('type','MPPI-BDN')->first();
//                 if ($rejected) { $application->update(['application_status_id' => $rejected->id, 'sequence_no' => '100', 'status' => 'Permohonan Ditolak', 'updated_at' => now()]); }
//             }
//         }
//         if (RouteFacade::has('mppi-vessel-application-bdn.review-and-support.index')) {
//             return redirect()->route('mppi-vessel-application-bdn.review-and-support.index')->with('success', 'Semakan Laporan berjaya dihantar.');
//         }
//         return back()->with('success', 'Semakan Laporan berjaya dihantar.');
//     }


// }
