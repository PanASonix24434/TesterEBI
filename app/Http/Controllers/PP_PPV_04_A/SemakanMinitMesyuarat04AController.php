<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Log;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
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

class SemakanMinitMesyuarat04AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m2s5_semakan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '106')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m2s5_semakan.index', compact('applications'));
    }

    public function check_kickoff($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $minuteMeeting = ppv04aVesselMinuteMeeting::where('application_id', $id)->first();

        $perutusan = ppv04aVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        $discussion = ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $minuteMeeting->id)->get();

        $otherMatters = ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $minuteMeeting->id)->get();

        $postponement = ppv04aVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first(); // Update to 106 if minute meeting is ok

        return view('app.application.PP_PPV_04_A.semakanmesyuarat_kickoff', compact('application', 'minuteMeeting', 'perutusan', 'discussion', 'otherMatters', 'postponement', 'log','logs'));
    }

    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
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
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        } else {
            ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'sequence_no' => '106',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        return redirect()->route('permohonan-vesel.semakan-ulasan.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        // // $log = ppv04aVesselLog::where([
        // //     'application_id' => $application->id,
        // //     'is_active' => 0,
        // // ])->first();

        // // if ($log) {
        // //     $log->update([
        // //         'application_status_id' => $application->application_status_id,
        // //         'review_flag' => $validated['review_status'],
        // //         'remarks' => $validated['ulasan'],
        // //         'created_at' => now(),
        // //     ]);
        // // } else {
        // //     $log = ppv04aVesselLog::create([
        //         DB::beginTransaction();

        try {
            // $log = ppv04aVesselLog::where([
            //     'application_id' => $application->id,
            //     // 'created_by' => Auth::user()->id,
            //     // 'is_active' => 1,
            //     // 'application_status_id' => $application->application_status_id,
            //     // 'review_flag' => $validated['review_status'],
            //     // 'remarks' => $validated['ulasan'],
            //     // 'created_at' => now(),
            //     'is_active' => 0,
            // ])->first();

            // if ($log) {
            //     $log->update([
            //         'application_status_id' => $application->application_status_id,
            //         'review_flag' => $validated['review_status'],
            //         'remarks' => $validated['ulasan'],
            //         'created_at' => now(),
            //     ]);
            // } else {
            //     $log = ppv04aVesselLog::create([
            $nextStatus = CodeMaster::where('code', '107')
                ->where('type', 'ppv04a-BDN')
                ->first();

            $failStatus = CodeMaster::where('code', '134')
                ->where('type', 'ppv04a-BDN')
                ->first();

            if (!$failStatus) {
                CodeMaster::seed(
                    'ppv04a-BDN',
                    '134',
                    'Tidak Lengkap - Semakan Ulasan',
                    'Tidak Lengkap - Semakan Ulasan',
                    134
                );

                $failStatus = CodeMaster::where('code', '134')
                    ->where('type', 'ppv04a-BDN')
                    ->first();
            }

            DB::transaction(function () use ($application, $validated, $nextStatus, $failStatus) {
                $sequenceNo = $validated['review_status'] === '1' ? '107' : '134';

                $log = ppv04aVesselLog::where([
                    'application_id' => $application->id,
                    //         'created_by' => Auth::user()->id,
                    //         'is_active' => 1,
                    //         'application_status_id' => $application->application_status_id,
                    //         'review_flag' => $validated['review_status'],
                    //         'remarks' => $validated['ulasan'],
                    //         'created_at' => now(),
                    //     ]);
                    // }

                    // if ($validated['review_status'] == '1') {
                    //     $application->update([
                    //         'application_status_id' => CodeMaster::where('code', '107')->where('type', 'ppv04a-BDN')->first()->id,
                    //         'updated_at' => now(),
                    //         'sequence_no' => '107',
                    //         'status' => 'Semakan Berjaya',
                    //     ]);
                    // } else {
                    //     $application->update([
                    //         // Do NOT update application_status_id
                    //         'updated_at' => now(),
                    //         'status' => 'Tidak Lengkap',
                    //     ]);
                    // }

                    // DB::commit();
                    'is_active' => 0,
                ])->first();

                if ($log) {
                    $log->update([
                        'application_status_id' => $application->application_status_id,
                        'review_flag' => $validated['review_status'],
                        'remarks' => $validated['ulasan'],
                        'sequence_no' => $sequenceNo,
                        'created_at' => now(),
                    ]);
                } else {
                    ppv04aVesselLog::create([
                        'application_id' => $application->id,
                        'created_by' => Auth::user()->id,
                        'is_active' => 1,
                        'application_status_id' => $application->application_status_id,
                        'review_flag' => $validated['review_status'],
                        'remarks' => $validated['ulasan'],
                        'sequence_no' => $sequenceNo,
                        'created_at' => now(),
                    ]);
                }

                if ($validated['review_status'] == '1') {
                    // $application->update([
                    //     'application_status_id' => CodeMaster::where('code', '107')->where('type', 'ppv04a-BDN')->first()->id,
                    $updateData = [
                        'updated_at' => now(),
                        'sequence_no' => '107',
                        'status' => 'Semakan Berjaya',
                    ];

                    if ($nextStatus) {
                        $updateData['application_status_id'] = $nextStatus->id;
                    } else {
                        Log::warning(
                            "CodeMaster status 107 for ppv04a-BDN not found during Semakan submit",
                            ['application_id' => $application->id]
                        );
                    }

                    $application->update($updateData);
                } else {
                    $updateData = [
                        'updated_at' => now(),
                        'sequence_no' => '134',
                        'status' => 'Tidak Lengkap - Semakan Ulasan',
                    ];

                    if ($failStatus) {
                        $updateData['application_status_id'] = $failStatus->id;
                    } else {
                        Log::warning(
                            "CodeMaster status 134 for ppv04a-BDN not found during Semakan submit",
                            ['application_id' => $application->id]
                        );
                    }

                    $application->update($updateData);
                }
            });

            return redirect()->route('permohonan-vesel.semakan-ulasan.index')
                ->with('success', 'Semakan berjaya disimpan!');
        } catch (\Throwable $e) {
            // DB::rollBack();
            Log::error('Failed to submit minute meeting review', [
                'request' => $request->all(),
                'exception' => $e,
            ]);
            // }

            // if ($validated['review_status'] == '1') {
            //     $application->update([
            //         'application_status_id' => CodeMaster::where('code', '107')->where('type', 'ppv04a-BDN')->first()->id,
            //         'updated_at' => now(),
            //         'sequence_no' => '107',
            //         'status' => 'Semakan Berjaya',
            //     ]);
            // } else {
            //     $application->update([
            //         // Do NOT update application_status_id
            //         'updated_at' => now(),
            //         'status' => 'Tidak Lengkap',
            //     ]);

            return back()
                ->withInput()
                ->with('error', 'Semakan gagal disimpan.');
        }

        // // return redirect()->route('permohonan-vesel.semakan-ulasan.index')->with('success', 'Semakan berjaya disimpan!');
        // return redirect()->route('permohonan-vesel.semakan-ulasan.index')
        //     ->with('success', 'Semakan berjaya disimpan!');        
    }

    // Route helper for POST /tarikh-kickoff/semakan/submit
    // Delegates to submit($request) using id from the form payload
    public function store(Request $request, $id = null)
    {
        // Fallback to request payload if no route param provided
        $forwardId = $id ?? $request->id;
        return $this->submit($request, $forwardId);
    }

    // Route helper for POST /tarikh-kickoff/semakan/saveDraft
    // Delegates to save($request)
    public function saveDraft(Request $request)
    {
        return $this->save($request, null);
    }
}






//     public function index()
//     {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a not ready for semakan index(): ' . $e->getMessage());
//             $applications = collect($this->fakeApplications());
//         }
//         return view('app.application.PP_PPV_04_A.m2s5_semakan.index', compact('applications'));
//     }
//     public function check_kickoff($uuid) {
//         // Load records with tolerant fallback during migration
//         $application = null; $kickoff = null;
//         try {
//             $application = permohonan_04a::where('uuid', $uuid)->first();
//             $kickoff = mesyuarat_kickoff_04a::where('uuid', $uuid)->first();
//         } catch (\Throwable $e) {
//             Log::warning('Kickoff lookup failed in semakan check_kickoff(): ' . $e->getMessage());
//         }

//         if (empty($application)) {
//             $application = $this->makeFakeApplication($uuid);
//         }
//         if (empty($kickoff)) {
//             $kickoff = $this->makeFakeKickoff($uuid);
//         }

//         // Only gate forward if the property exists and is falsy
//         if (property_exists($kickoff, 'tempoh_masa_projek') && !$kickoff->tempoh_masa_projek) {
//             return redirect()->route('tarikh-kickoff.keputusan-minit.index')
//                              ->with('error', 'Sila lengkapkan Keputusan Minit Mesyuarat terlebih dahulu.');
//         }

//         // Provide placeholder minute meeting data to allow the blade to render
//         // When migrating the full module, replace this with actual model lookups
//         // Suggested tables:
//         //   minute_meetings (id, application_id, meeting_title, meeting_date, meeting_time,
//         //                   meeting_location, chairperson_name, secretary_name, reference_number, ...)
//         //   minute_meeting_messages / discussions / other_matters / postponements linked by minute_meeting_id
//         $minuteMeeting = (object) [
//             'id'                => 0,
//             'meeting_title'     => $kickoff->meeting_title ?? null,
//             'meeting_date'      => $kickoff->tarikh_minit ?? ($kickoff->cadangan_tarikh_mesyuarat_baru ?? null),
//             'meeting_time'      => $kickoff->meeting_time ?? null,
//             'meeting_location'  => $kickoff->meeting_location ?? null,
//             'chairperson_name'  => null,
//             'secretary_name'    => null,
//             'reference_number'  => $kickoff->nombor_rujukan_minit ?? null,
//             'attendance'        => null,
//             'absentees'         => null,
//             'messages'          => collect(),
//             'discussions'       => collect(),
//             'otherMatters'      => collect(),
//             'postponements'     => collect(),
//         ];

//         // Placeholder review log structure used by the blade
//         $log = (object) [
//             'review_flag' => null,
//             'remarks'     => null,
//         ];

//         return view(
//             'app.application.PP_PPV_04_A.semakanmesyuarat_kickoff',
//             compact('application', 'kickoff', 'minuteMeeting', 'log')
//         );

//     }

//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'uuid'          => 'required|string',
//             'review_status' => 'required|in:1,0',
//             'ulasan'        => 'nullable|string|max:255',
//         ]);

//         try {
//             DB::beginTransaction();
//             try {
//                 $kickoff = mesyuarat_kickoff_04a::where('uuid', $validated['uuid'])->first();
//                 if ($kickoff) {
//                     // Optionally set a simple flag if column exists in your table later on
//                     // Example:
//                     // if (Schema::hasColumn('mesyuarat_kickoff_04a', 'checkbox_kcspt_n')) {
//                     //     $kickoff->checkbox_kcspt_n = (int) ($validated['review_status'] == '1');
//                     // }
//                     $kickoff->save();
//                 }
//                 DB::commit();
//             } catch (\Throwable $e) {
//                 DB::rollBack();
//                 Log::warning('Skipping DB write in semakan store(); table may be missing: ' . $e->getMessage());
//             }

//             return redirect()->route('tarikh-kickoff.semakan.index')
//                              ->with('success', 'Semakan minit disimpan (stub).');
//         } catch (\Throwable $e) {
//             Log::error('Error in SemakanMinitMesyuarat04AController@store: ' . $e->getMessage());
//             return back()->with('error', 'Ralat semasa menyimpan.')->withInput();
//         }
//     }

//     public function previewFile(Request $request)
//     {
//     $uuid = $request->query('uuid');
//     $field = $request->query('field'); // e.g. 'general_arrangement_file' or 'surat_tempahan_file'

//     if (!$uuid || !$field) {
//         abort(400, 'Parameter tidak lengkap.');
//     }

//     $application = mesyuarat_kickoff_04a::where('uuid', $uuid)->firstOrFail();
//     $filePath = ltrim($application->{$field}, '/'); // remove leading slash if any

//     if (!$filePath || !Storage::disk('public')->exists($filePath)) {
//         abort(404, 'Fail tidak dijumpai dalam storan.');
//     }

//     $mimeType = Storage::disk('public')->mimeType($filePath);
//     $fileName = basename($filePath);

//     $response = new StreamedResponse(function () use ($filePath) {
//         $stream = Storage::disk('public')->readStream($filePath);
//         while ($chunk = fread($stream, 1024 * 1024)) {
//             echo $chunk;
//             flush();
//         }
//         fclose($stream);
//     }, 200, [
//         'Content-Type' => $mimeType,
//         'Content-Disposition' => 'inline; filename="' . $fileName . '"',
//     ]);

//     if (ob_get_level()) {
//         ob_end_clean();
//     }

//     return $response;
//     }

//     // --- Helpers ---------------------------------------------------------
//     protected function makeFakeApplication($uuid = null)
//     {
//         return (object) [
//             'uuid' => $uuid ?: 'DUMMY-UUID',
//             'user' => (object) ['name' => 'Nama Pemohon', 'username' => '900101-01-0101'],
//             'vessel' => (object) ['no_pendaftaran' => 'TR-1234', 'zon' => 'A'],
//             'approval_no' => 'APP-'.mt_rand(1000,9999),
//         ];
//     }
//     protected function makeFakeKickoff($uuid = null)
//     {
//         return (object) [
//             'uuid' => $uuid ?: 'DUMMY-UUID',
//             'meeting_title' => 'Kickoff Projek',
//             'tarikh_minit' => now()->toDateString(),
//             'nombor_rujukan_minit' => 'RUJ-'.mt_rand(1000,9999),
//             'meeting_time' => '10:00 AM',
//             'meeting_location' => 'Bilik Mesyuarat',
//             'tempoh_masa_projek' => 1,
//         ];
//     }
//     protected function fakeApplications($count = 5)
//     {
//         $items = [];
//         for ($i=0;$i<$count;$i++) $items[] = $this->makeFakeApplication('UUID-'.mt_rand(100000,999999));
//         return $items;
//     }
// }
