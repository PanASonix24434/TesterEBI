<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteDiscussion;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMessage;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteOtherMatters;
use App\Models\PP_PPV_04_A\ppv04aVesselMinutePostponement;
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



class PengesahanMinitMesyuarat04AController extends Controller {
    
    
    public function index()
    {
        // 1. Get the ID for the 'ppv04a-TT' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-TT' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m2s6_pengesahan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])

            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '107')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        // return view('app.application.PP_PPV_04_A.m2s6_pengesahan.index', compact('reviews'));
        return view('app.application.PP_PPV_04_A.m2s6_pengesahan.index', compact('applications'));
    }



    public function approval_kickoff($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $minuteMeeting = ppv04aVesselMinuteMeeting::where('application_id', $id)->first();

        $perutusan = ppv04aVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        $discussion = ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $minuteMeeting->id)->get();

        $otherMatters = ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $minuteMeeting->id)->get();

        $postponement = ppv04aVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

        return view('app.application.PP_PPV_04_A.pengesahanmesyuarat_kickoff', compact('application', 'minuteMeeting', 'perutusan', 'discussion', 'otherMatters', 'postponement', 'log'));
    }

    public function save(Request $request, $id)
    {
        // $application = ppv04aVesselApplication::findOrFail($request->id);
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $existingDraft = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        } else {
            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $validated['review_status'],
                'sequence_no' => '106',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        return redirect()->route('permohonan-vesel.pengesahan-minit-mesyuarat.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request, $id)
        {
            $validated = $request->validate([
                'review_status' => 'required|in:1,0,-1',
                'ulasan' => 'nullable|string|max:255',
            ]);

            try {
                DB::transaction(function () use ($id, $validated) {
                    $application = ppv04aVesselApplication::findOrFail($id);

                    $isPositiveFeedback = ((int) $validated['review_status']) === 1;
                    $sequenceNo = $isPositiveFeedback ? '108' : '135';
                    $statusText = $isPositiveFeedback ? 'Minit Disahkan' : 'Minit Tidak Disahkan';

                    $positiveStatusId = CodeMaster::where('code', '108')
                        ->where('type', 'ppv04a-BDN')
                        ->value('id');

                    $negativeStatus = CodeMaster::where('type', 'ppv04a-BDN')
                        ->where('code', '135')
                        ->first();

                    if (!$negativeStatus && !$isPositiveFeedback) {
                        CodeMaster::seed('ppv04a-BDN', '135', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 135);
                        $negativeStatus = CodeMaster::where('type', 'ppv04a-BDN')->where('code', '135')->first();
                    }

                    $targetStatusId = $isPositiveFeedback
                        ? $positiveStatusId
                        : optional($negativeStatus)->id;

                    $logPayload = [
                        'application_status_id' => $targetStatusId ?? $application->application_status_id,
                        'confirmation_flag' => $validated['review_status'],
                        'remarks' => $validated['ulasan'],
                        'sequence_no' => $sequenceNo,
                        'created_at' => now(),
                    ];

                    $existingDraft = ppv04aVesselLog::where([
                        'application_id' => $application->id,
                        'created_by' => Auth::user()->id,
                        'is_active' => 0,
                    ])->latest('created_at')->first();

                    if ($existingDraft) {
                        $existingDraft->update($logPayload);
                    } else {
                        ppv04aVesselLog::create(array_merge($logPayload, [
                            'application_id' => $application->id,
                            'created_by' => Auth::user()->id,
                            'is_active' => 0,
                        ]));
                    }

                    $application->update(array_filter([
                        'application_status_id' => $targetStatusId,
                        'sequence_no' => $sequenceNo,
                        'status' => $statusText,
                        'updated_at' => now(),
                    ], function ($value) {
                        return !is_null($value);
                    }));
                });

                return redirect()
                    ->route('permohonan-vesel.pengesahan-minit-mesyuarat.index')
                    ->with('success', 'Semakan berjaya disimpan!');
            } catch (\Throwable $e) {
                Log::error('Pengesahan minit mesyuarat submission failed', [
                    'error' => $e->getMessage(),
                    'application_id' => $id,
                    'request' => $request->all(),
                ]);

                return back()->withInput()->with('error', 'Semakan tidak dapat disimpan. Sila cuba lagi.');
            }
        }
    }    



//        public function submit(Request $request, $id)
//     {
//         try {
//             DB::beginTransaction();

//             $application = ppv04aVesselApplication::findOrFail($id);        
//             $validated = $request->validate([
//                 'review_status' => 'required|in:1,0,-1',
//                 'ulasan' => 'nullable|string|max:255',        
//             ]);
//             $existingDraft = ppv04aVesselLog::where([        
//                 'application_id' => $application->id,
//                 'created_by' => Auth::user()->id,
//                 'is_active' => 0,
//             ])->latest('created_at')->first();
//             if ($existingDraft) {
//                 $existingDraft->update([
//                     'application_status_id' => $application->application_status_id,
//                     'confirmation_flag' => $validated['review_status'],
//                     'remarks' => $validated['ulasan'],
//                     'created_at' => now(),
//                 ]);
//             } else {
//                 // Create a fresh log row for this submission (not active draft)
//                 ppv04aVesselLog::create([
//                     'application_id' => $application->id,
//                     'created_by' => Auth::user()->id,
//                     'is_active' => 0,
//                     'application_status_id' => $application->application_status_id,
//                     'confirmation_flag' => $validated['review_status'],
//                     'sequence_no' => '106',
//                     'remarks' => $validated['ulasan'],
//                     'created_at' => now(),
//                 ]);
//             }
//             $status108 = CodeMaster::where('code', '108')->where('type', 'ppv04a-BDN')->value('id');
//             $status106 = CodeMaster::where('code', '106')->where('type', 'ppv04a-BDN')->value('id');
//             $status100 = CodeMaster::where('code', '100')->where('type', 'ppv04a-BDN')->value('id');

//             if ($validated['review_status'] == 1) {
//                 // Sah
//                 $update = [
//                     'sequence_no' => '108',
//                     'status' => 'Minit Disahkan',
//                     'updated_at' => now(),
//                 ];
//                 if ($status108) { $update['application_status_id'] = $status108; }
//                 $application->update($update);
//             } elseif ($validated['review_status'] == -1) {
//                 // Tidak Sah
//                 $update = [
//                     'sequence_no' => '100',
//                     'status' => 'Tidak Sah',
//                     'updated_at' => now(),
//                 ];
//                 if ($status100) { $update['application_status_id'] = $status100; }
//                 $application->update($update);
//             } elseif ($validated['review_status'] === '0') {
//                 // Tidak Lengkap
//                 $cm = CodeMaster::where('type', 'ppv04a-BDN')->where('code', '135')->first();
//                 if (!$cm) {
//                     CodeMaster::seed('ppv04a-BDN', '135', 'Minit Tidak Disahkan', 'Minit Tidak Disahkan', 135);
//                     $cm = CodeMaster::where('type', 'ppv04a-BDN')->where('code', '135')->first();
//                 }
//                 $application->update([
//                     'application_status_id' => optional($cm)->id,
//                     'sequence_no' => '135',
//                     'status' => 'Minit Tidak Disahkan',
//                     'updated_at' => now(),
//                 ]);
//             }
//             DB::commit();

//             return redirect()->route('permohonan-vesel.pengesahan-minit-mesyuarat.index')->with('success', 'Semakan berjaya disimpan!');
//         } catch (\Throwable $e) {
//             DB::rollBack();
//             Log::error('Pengesahan minit mesyuarat submission failed', [
//                 'error' => $e->getMessage(),
//                 'application_id' => $id,
//                 'request' => $request->all(),                
//             ]);
//             return back()->withInput()->with('error', 'Semakan tidak dapat disimpan. Sila cuba lagi.');        
//         }
//     }
// }    
    
    
    



    