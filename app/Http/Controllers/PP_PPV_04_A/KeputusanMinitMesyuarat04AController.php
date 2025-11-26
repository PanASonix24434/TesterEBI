<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

use Illuminate\Validation\ValidationException;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteDiscussion;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMessage;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteOtherMatters;
use App\Models\PP_PPV_04_A\ppv04aVesselMinutePostponement;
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
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KeputusanMinitMesyuarat04AController extends Controller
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
            return view('app.application.PP_PPV_04_A.m2s4_keputusan.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->whereIn('sequence_no', ['105', '134', '135'])
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m2s4_keputusan.index', compact('applications'));
    }

    public function result_kickoff($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        // Get the most recent minute meeting for this application
        $minuteMeeting = ppv04aVesselMinuteMeeting::where('application_id', $id)
            ->orderBy('created_at', 'desc')
            ->first();

        // Get attendance records if meeting exists
        $attendanceRecords = collect();
        if ($minuteMeeting) {
            $attendanceRecords = ppv04aVesselMeetingAttendance::with('user')
                ->where('minute_meeting_id', $minuteMeeting->id)
                ->get();
        }

        $semakanLog = null;

        $currentSequence = (string) ($application->sequence_no ?? '');

        if (in_array($currentSequence, ['134', '135'], true)) {
            $semakanLog = ppv04aVesselLog::where('application_id', $application->id)
                ->where('sequence_no', $currentSequence)
                ->whereNotNull('review_flag')
                ->orderByDesc('is_active')
                ->orderByDesc('created_at')
                ->first();

            if (!$semakanLog) {
                $semakanLog = ppv04aVesselLog::where('application_id', $application->id)
                    ->whereNotNull('review_flag')
                    ->orderByDesc('is_active')
                    ->orderByDesc('created_at')
                    ->first();
            }
        }

        return view(
            'app.application.PP_PPV_04_A.keputusanmesyuarat_kickoff',
            compact('application', 'attendanceRecords', 'logs','semakanLog')
        );
    }

    public function submit(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $application = ppv04aVesselApplication::findOrFail($id);

            // dd(request()->all());

            $validate = $request->validate([
                'meeting_title' => 'required|string|max:255',
                'meeting_date' => 'required|date',
                'meeting_time' => 'required|date_format:H:i',
                'meeting_location' => 'required|string|max:255',
                'chairperson_name' => 'required|string|max:255',
                'secretary_name' => 'required|string|max:255',
                'reference_number' => 'required|string|max:255',
                'attendance' => 'nullable',
                'absentees' => 'nullable',

                // Attendance validation
                'attendees' => 'nullable|array',
                'attendees.*.status' => 'nullable|in:hadir,tidak_hadir',
                'attendees.*.user_id' => 'nullable|string',
                'attendees.*.position' => 'nullable|string',

                // New attendance validation
                'new_attendees' => 'nullable|array',
                'new_attendees.*.name' => 'nullable|string',
                'new_attendees.*.position' => 'nullable|string',
                'new_attendees.*.status' => 'nullable|in:hadir,tidak_hadir',

                // Updated validation for array-of-objects structure - made nullable
                'perutusan' => 'nullable|array',
                'perutusan.*.issue' => 'nullable|string',
                'perutusan.*.action' => 'nullable|string',

                'discussion' => 'nullable|array',
                'discussion.*.issue' => 'nullable|string',
                'discussion.*.action' => 'nullable|string',

                'other_matters' => 'nullable|array',
                'other_matters.*.issue' => 'nullable|string',
                'other_matters.*.action' => 'nullable|string',

                'meeting_postponement' => 'nullable|array',
                'meeting_postponement.*.issue' => 'nullable|string',
            ]);

            // Build simple attendance/absentees strings to satisfy NOT NULL column
            $attendanceNames = [];
            $absenteeNames = [];

            $attendanceNameColumnExists = false;
            try {
                $attendanceNameColumnExists = Schema::hasColumn('ppv04a_vessel_meeting_attendance', 'name');
            } catch (\Throwable $e) {
                $attendanceNameColumnExists = false;
            }

            // From existing attendees (linked users)
            if (!empty($validate['attendees'])) {
                foreach ($validate['attendees'] as $row) {
                    $status = $row['status'] ?? null;
                    $userId = $row['user_id'] ?? null;
                    if ($userId) {
                        $user = User::find($userId);
                        $name = $user->name ?? null;
                        if ($name) {
                            if ($status === 'tidak_hadir') {
                                $absenteeNames[] = $name;
                            } else {
                                $attendanceNames[] = $name;
                            }
                        }
                    }
                }
            }

            // From new attendees (free-text name)
            if (!empty($validate['new_attendees'])) {
                foreach ($validate['new_attendees'] as $newAttendee) {
                    $name = $newAttendee['name'] ?? null;
                    if ($name) {
                        if (($newAttendee['status'] ?? null) === 'tidak_hadir') {
                            $absenteeNames[] = $name;
                        } else {
                            $attendanceNames[] = $name;
                        }
                    }
                }
            }

            $attendanceStr = implode(', ', $attendanceNames);
            $absenteesStr = implode(', ', $absenteeNames);

            $meeting = ppv04aVesselMinuteMeeting::create([
                'application_id' => $application->id,
                'meeting_title' => $validate['meeting_title'],
                'meeting_date' => $validate['meeting_date'],
                'meeting_time' => $validate['meeting_time'],
                'meeting_location' => $validate['meeting_location'],
                'chairperson_name' => $validate['chairperson_name'],
                'secretary_name' => $validate['secretary_name'],
                'reference_number' => $validate['reference_number'],
                // Column 'attendance' is NOT NULL in schema; default to built string (may be empty)
                'attendance' => $attendanceStr,
                'absentees' => $absenteesStr ?: null,
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::id(),
            ]);

            // Attach attendance for existing attendees to the NEW meeting
            if (!empty($validate['attendees'])) {
                foreach ($validate['attendees'] as $row) {
                    $userId = $row['user_id'] ?? null;
                    $position = trim((string) ($row['position'] ?? ''));
                    $status = $row['status'] ?? null;
                    if ($userId) {
                        $data = [
                            'minute_meeting_id' => $meeting->id,
                            'user_id' => $userId,
                            'position' => $position !== '' ? $position : 'N/A',
                            'is_present' => ($status === 'hadir'),
                        ];

                        if ($attendanceNameColumnExists) {
                            $user = User::find($userId);
                            $data['name'] = optional($user)->name;
                        }

                        ppv04aVesselMeetingAttendance::create($data);
                    }
                }
            }


            // Save new attendance records if provided
            if (!empty($validate['new_attendees'])) {
                foreach ($validate['new_attendees'] as $newAttendee) {
                    $name = trim((string) ($newAttendee['name'] ?? ''));
                    $position = trim((string) ($newAttendee['position'] ?? ''));

                    if ($name === '' && $position === '') {
                        continue;
                    }

                    $data = [
                        'minute_meeting_id' => $meeting->id,
                        'user_id' => null, // New person, not linked to existing user
                        'position' => $position !== '' ? $position : 'N/A',
                        'is_present' => (($newAttendee['status'] ?? null) === 'hadir'),
                    ];

                    if ($attendanceNameColumnExists) {
                        $data['name'] = $name !== '' ? $name : null;
                    }

                    ppv04aVesselMeetingAttendance::create($data);
                }
            }

            // Save perutusan (messages) - handle nullable case
            if (!empty($validate['perutusan'])) {
                foreach ($validate['perutusan'] as $row) {
                    $issue = trim((string) ($row['issue'] ?? ''));
                    $action = trim((string) ($row['action'] ?? ''));
                    if ($issue !== '' || $action !== '') {
                        ppv04aVesselMinuteMessage::create([
                            'minute_meeting_id' => $meeting->id,
                            'issue' => $issue,
                            'action' => $action,
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Save discussion - handle nullable case
            if (!empty($validate['discussion'])) {
                foreach ($validate['discussion'] as $row) {
                    $issue = trim((string) ($row['issue'] ?? ''));
                    $action = trim((string) ($row['action'] ?? ''));
                    if ($issue !== '' || $action !== '') {
                        ppv04aVesselMinuteDiscussion::create([
                            'minute_meeting_id' => $meeting->id,
                            'issue' => $issue,
                            'action' => $action,
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Save other matters - handle nullable case
            if (!empty($validate['other_matters'])) {
                foreach ($validate['other_matters'] as $row) {
                    $issue = trim((string) ($row['issue'] ?? ''));
                    $action = trim((string) ($row['action'] ?? ''));
                    if ($issue !== '' || $action !== '') {
                        ppv04aVesselMinuteOtherMatters::create([
                            'minute_meeting_id' => $meeting->id,
                            'issue' => $issue,
                            'action' => $action,
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Save postponement (can be nullable)
            if (!empty($validate['meeting_postponement'])) {
                foreach ($validate['meeting_postponement'] as $row) {
                    $issue = trim((string) ($row['issue'] ?? ''));
                    if ($issue !== '') {
                        ppv04aVesselMinutePostponement::create([
                            'minute_meeting_id' => $meeting->id,
                            'issue' => $issue,
                            'created_by' => Auth::user()->id,
                            'updated_by' => Auth::id(),
                        ]);
                    }
                }
            }

            // Advance to Semakan Minit (sequence 106) and set status id if available
            $status106 = CodeMaster::where('code', '106')->where('type', 'ppv04a-BDN')->value('id');
            $update = [
                'sequence_no' => '106',
                'status' => 'Minit Mesyuarat',
                'updated_at' => now(),
            ];
            if ($status106) {
                $update['application_status_id'] = $status106;
            }
            $application->update($update);
            DB::commit();

            // Success
            //     return redirect()
            //         ->route('permohonan-vesel.keputusan-minit-mesyuarat.index')
            //         ->with('success', 'Minit mesyuarat berjaya dihantar');

            // } catch (ValidationException $e) {
            //     // Let the user see validation errors inline
            //     return back()->withErrors($e->errors())->withInput();
            // } catch (\Throwable $e) {
            //     Log::error('Error in minitMesyuaratController submit: ' . $e->getMessage(), [
            //         'application_id' => $id,
            //         'user_id'        => Auth::id(),
            //         'request_data'   => $request->all(),
            //         'trace'          => $e->getTraceAsString(),
            //     ]);

            //     // Send the exception message (safe to expose in debug; generic otherwise)
            //     $msg = 'Ralat berlaku semasa menghantar minit mesyuarat. Sila cuba lagi atau hubungi pentadbir sistem.';
            //     if (config('app.debug')) {
            //         $msg .= ' [' . $e->getMessage() . ']';
            //     }
            return redirect()
                ->route('permohonan-vesel.keputusan-minit-mesyuarat.index')
                ->with('success', 'Minit mesyuarat berjaya dihantar');

        } catch (ValidationException $e) {
            DB::rollBack();
            // Let the user see validation errors inline
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Kickoff submit failed', ['errors' => $e->getMessage(), 'request' => $request->all()]);

            // Send the exception message (safe to expose in debug; generic otherwise)
            $msg = 'Ralat berlaku semasa menghantar minit mesyuarat. Sila cuba lagi atau hubungi pentadbir sistem.';
            if (config('app.debug')) {
                $msg .= ' [' . $e->getMessage() . ']';
            }

            // return back()->withInput()->with('error', $msg);
            return back()->withInput()->with('error', $msg);
        }
    }


    // // Route helper for POST /tarikh-kickoff/keputusan-minit/submit
    // // Delegates to submit($request, $id) using application id from the form
    // public function store(Request $request)
    // {
    //     if (!$request->filled('application_id')) {
    //         Log::warning('KeputusanMinitMesyuarat04AController@store missing application_id', [
    //             'payload' => $request->all(),
    //             'user_id' => Auth::id(),
    //         ]);
    //     }

    //     $request->validate([
    //         'application_id' => 'required|exists:ppv04a_vessel_applications,id',
    //     ]);

    //     return $this->submit($request, $request->input('application_id'));
    // }

    public function preview(Request $request, $id)
    {

        // dd($request->all());
        try {
            $application = ppv04aVesselApplication::findOrFail($id);

            $validate = $request->validate([
                'meeting_title' => 'nullable',
                'meeting_date' => 'nullable',
                'meeting_time' => 'nullable',
                'meeting_location' => 'nullable',
                'chairperson_name' => 'nullable',
                'secretary_name' => 'nullable',
                'reference_number' => 'nullable',
                'attendance' => 'nullable',
                'absentees' => 'nullable',

                // Attendance validation
                'attendees' => 'nullable|array',
                'attendees.*.status' => 'nullable|in:hadir,tidak_hadir',

                // New attendance validation
                'new_attendees' => 'nullable|array',
                'new_attendees.*.name' => 'nullable|string',
                'new_attendees.*.position' => 'nullable|string',
                'new_attendees.*.status' => 'nullable|in:hadir,tidak_hadir',

                // Updated validation for array-of-objects structure - made nullable
                'perutusan' => 'nullable|array',
                'perutusan.*.issue' => 'nullable|string',
                'perutusan.*.action' => 'nullable|string',

                'discussion' => 'nullable|array',
                'discussion.*.issue' => 'nullable|string',
                'discussion.*.action' => 'nullable|string',

                'other_matters' => 'nullable|array',
                'other_matters.*.issue' => 'nullable|string',
                'other_matters.*.action' => 'nullable|string',

                'meeting_postponement' => 'nullable|array',
                'meeting_postponement.*.issue' => 'nullable|string',
            ]);

            // Prepare data for preview
            $meetingData = (object) [
                'title' => $validate['meeting_title'] ?? 'Minit Mesyuarat Kick-off Pembinaan Vesel ppv04a',
                'ref_number' => $application->approval_no ?? '',
                'date' => $validate['meeting_date'] ? Carbon::parse($validate['meeting_date']) : null,
                'time' => $validate['meeting_time'] ?? '',
                'venue' => $validate['meeting_location'] ?? '',
                'chairman' => $validate['chairperson_name'] ?? '',
                'secretary' => $validate['secretary_name'] ?? '',
                'file_ref' => $validate['reference_number'] ?? '',
                'procurement_code' => $application->approval_no ?? '',
            ];

            // Prepare attendance data
            $attendees = [];
            $absentees = [];

            // Get existing attendance records from database
            $existingMinuteMeeting = ppv04aVesselMinuteMeeting::where('application_id', $id)
                ->orderBy('created_at', 'desc')
                ->first();

            if ($existingMinuteMeeting) {
                $attendanceRecords = ppv04aVesselMeetingAttendance::with('user')
                    ->where('minute_meeting_id', $existingMinuteMeeting->id)
                    ->get();

                // Process existing attendees with status from form
                foreach ($attendanceRecords as $index => $attendance) {
                    $status = 'hadir'; // default status

                    // Get status from form if available
                    if (isset($validate['attendees'][$index]['status'])) {
                        $status = $validate['attendees'][$index]['status'];
                    }

                    $attendeeData = [
                        'name' => $attendance->user->name ?? $attendance->name ?? 'N/A',
                        'position' => $attendance->position ?? 'N/A'
                    ];

                    if ($status === 'hadir') {
                        $attendees[] = $attendeeData;
                    } else {
                        $absentees[] = $attendeeData;
                    }
                }
            }

            // Process new attendees from form
            if (!empty($validate['new_attendees'])) {
                foreach ($validate['new_attendees'] as $newAttendee) {
                    if (!empty($newAttendee['name']) && !empty($newAttendee['position'])) {
                        $attendeeData = [
                            'name' => $newAttendee['name'],
                            'position' => $newAttendee['position']
                        ];

                        if ($newAttendee['status'] === 'hadir') {
                            $attendees[] = $attendeeData;
                        } else {
                            $absentees[] = $attendeeData;
                        }
                    }
                }
            }

            $meetingData->attendees = $attendees;
            $meetingData->absentees = $absentees;

            // Prepare chairman remarks (perutusan)
            $chairmanRemarks = [];
            if (!empty($validate['perutusan'])) {
                foreach ($validate['perutusan'] as $row) {
                    if (!empty($row['issue']) || !empty($row['action'])) {
                        $chairmanRemarks[] = [
                            'matter' => $row['issue'] ?? '',
                            'action' => $row['action'] ?? ''
                        ];
                    }
                }
            }
            $meetingData->chairman_remarks = $chairmanRemarks;

            // Prepare discussion items
            $discussionItems = [];
            if (!empty($validate['discussion'])) {
                foreach ($validate['discussion'] as $row) {
                    if (!empty($row['issue']) || !empty($row['action'])) {
                        $discussionItems[] = [
                            'title' => 'Perbincangan',
                            'points' => [
                                [
                                    'matter' => $row['issue'] ?? '',
                                    'action' => $row['action'] ?? ''
                                ]
                            ]
                        ];
                    }
                }
            }
            $meetingData->discussion_items = $discussionItems;

            // Prepare other matters
            $otherMatters = [];
            if (!empty($validate['other_matters'])) {
                foreach ($validate['other_matters'] as $row) {
                    if (!empty($row['issue']) || !empty($row['action'])) {
                        $otherMatters[] = [
                            'matter' => $row['issue'] ?? '',
                            'action' => $row['action'] ?? ''
                        ];
                    }
                }
            }
            $meetingData->other_matters = $otherMatters;

            // Prepare postponement
            $postponement = '';
            if (!empty($validate['meeting_postponement'])) {
                $postponementItems = [];
                foreach ($validate['meeting_postponement'] as $row) {
                    if (!empty($row['issue'])) {
                        $postponementItems[] = $row['issue'];
                    }
                }
                $postponement = implode(', ', $postponementItems);
            }
            $meetingData->adjourned_at = $postponement;

            // Prepare signature data
            $meetingData->prepared_by = [
                'name' => Auth::user()->name ?? '',
                'position' => 'Pencatit Minit'
            ];
            $meetingData->approved_by = [
                'name' => $validate['chairperson_name'] ?? '',
                'position' => 'Pengerusi'
            ];

            return view('app.application.PP_PPV_04_A.m2s4_keputusan.MinuteMeeting', compact('meetingData'));

        } catch (\Exception $e) {
            Log::error('Error in minitMesyuaratController preview: ' . $e->getMessage(), [
                'application_id' => $id,
                'user_id' => Auth::user()->id ?? null,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa memaparkan preview. Sila cuba lagi atau hubungi pentadbir sistem.');
        }
    }


    public function previewFile(Request $request)
    {
        $id = $request->query('id');
        if ($id) {
            return $this->preview($request, $id);
        }

        // Build meetingData from query params so the view has all expected keys
        $meetingData = (object) [
            'procurement_code' => $request->query('procurement_code', ''),
            'title' => $request->query('meeting_title', ''),
            'ref_number' => $request->query('reference_number', ''),
            'date' => $request->query('meeting_date') ? Carbon::parse($request->query('meeting_date')) : null,
            'time' => $request->query('meeting_time', ''),
            'venue' => $request->query('meeting_location', ''),
            'chairman' => $request->query('chairperson_name', ''),
            'secretary' => $request->query('secretary_name', ''),
            'attendees' => [],
            'absentees' => [],
            'messages' => [],
            'discussion_items' => [],
            'other_matters' => [],
            'chairman_remarks' => [],
            'prepared_by' => ['name' => Auth::user()->name ?? '', 'position' => 'Pencatit Minit'],
            'approved_by' => ['name' => $request->query('chairperson_name', ''), 'position' => 'Pengerusi'],
            'adjourned_at' => '',
        ];

        return view('app.application.PP_PPV_04_A.m2s4_keputusan.MinuteMeeting', compact('meetingData'));
    }

}



//     use \App\Http\Controllers\PP_PPV_04_A\KeputusanKickoffHelpers;

//     public function index()
//     {
//         try {
//             $applications = permohonan_04a::latest()->get();
//         } catch (\Throwable $e) {
//             Log::warning('permohonan_04a not ready for keputusan index(): ' . $e->getMessage());
//             $applications = collect($this->fakeApplications());
//         }
//         return view('app.application.PP_PPV_04_A.m2s4_keputusan.index', compact('applications'));
//     }

//     public function result_kickoff($uuid) {
//         // Tolerant loading during migration
//         $application = null; $kickoff = null;
//         try {
//             $application = permohonan_04a::where('uuid', $uuid)->first();
//             $kickoff = mesyuarat_kickoff_04a::where('uuid', $uuid)->first();
//         } catch (\Throwable $e) {
//             Log::warning('Kickoff lookup failed in keputusan result_kickoff(): ' . $e->getMessage());
//         }

//         if (empty($application)) {
//             $application = $this->makeFakeApplication($uuid);
//         }
//         if (empty($kickoff)) {
//             $kickoff = $this->makeFakeKickoff($uuid);
//         }

//         // Generate a temporary reference number so the page can render
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteMeeting::class)
//             && method_exists(\App\Models\MPPI_Vessel\MppiVesselMinuteMeeting::class, 'generateReferenceNumber')) {
//             $referenceNumber = \App\Models\MPPI_Vessel\MppiVesselMinuteMeeting::generateReferenceNumber();
//         } else {
//             $referenceNumber = 'MM-' . date('Ymd') . '-' . strtoupper(substr(uniqid('', true), -6));
//         }

//         // Optional gating: only when property exists and falsy
//         if (property_exists($kickoff, 'kc_kej_p_kej') && !$kickoff->kc_kej_p_kej) {
//             return redirect()->route('tarikh-kickoff.jemputan.index')
//                              ->with('error', 'Sila lengkapkan Surat Jemputan terlebih dahulu.');
//         }

//         return view('app.application.PP_PPV_04_A.keputusanmesyuarat_kickoff', compact('application', 'kickoff', 'referenceNumber'));
//     }

//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'uuid' => 'required|string',
//             'dokumen_minit_mesyuarat' => 'nullable|file|mimes:pdf,jpg,png|max:25600',
//             'nombor_rujukan_minit' => 'nullable|string|max:255',
//             'tarikh_minit' => 'nullable|string|max:255',
//             'nama_limbungan' => 'nullable|string',
//             'lokasi_limbungan' => 'nullable|string',
//             'daerah_limbungan' => 'nullable|string',
//             'negeri_limbungan' => 'nullable|string',
//             'tarikh_mula_projek' => 'nullable|string|max:255',
//             'tarikh_jangka_siap' => 'nullable|string|max:255',
//             'tempoh_masa_projek' => 'nullable|string|max:255',
//         ]);

//         try {
//             DB::beginTransaction();
//             try {
//                 $kickoff = mesyuarat_kickoff_04a::where('uuid', $validated['uuid'])->first();
//                 if ($kickoff) {
//                     if ($request->hasFile('dokumen_minit_mesyuarat')) {
//                         try {
//                             $kickoff->dokumen_minit_mesyuarat = $request->file('dokumen_minit_mesyuarat')->store('mesyuarat_kickoff_04a', 'public');
//                         } catch (\Throwable $e) {
//                             Log::warning('Failed to store dokumen_minit_mesyuarat: ' . $e->getMessage());
//                         }
//                     }

//                     $kickoff->nombor_rujukan_minit = $validated['nombor_rujukan_minit'] ?? $kickoff->nombor_rujukan_minit;
//                     $kickoff->tarikh_minit = $validated['tarikh_minit'] ?? $kickoff->tarikh_minit;
//                     $kickoff->nama_limbungan = $validated['nama_limbungan'] ?? $kickoff->nama_limbungan;
//                     $kickoff->lokasi_limbungan = $validated['lokasi_limbungan'] ?? $kickoff->lokasi_limbungan;
//                     $kickoff->daerah_limbungan = $validated['daerah_limbungan'] ?? $kickoff->daerah_limbungan;
//                     $kickoff->negeri_limbungan = $validated['negeri_limbungan'] ?? $kickoff->negeri_limbungan;
//                     $kickoff->tarikh_mula_projek = $validated['tarikh_mula_projek'] ?? $kickoff->tarikh_mula_projek;
//                     $kickoff->tarikh_jangka_siap = $validated['tarikh_jangka_siap'] ?? $kickoff->tarikh_jangka_siap;
//                     $kickoff->tempoh_masa_projek = $validated['tempoh_masa_projek'] ?? $kickoff->tempoh_masa_projek;
//                     $kickoff->save();
//                 }
//                 DB::commit();
//             } catch (\Throwable $e) {
//                 DB::rollBack();
//                 Log::warning('Skipping DB write in keputusan store(); tables may be missing: ' . $e->getMessage());
//             }

//             return redirect()->route('tarikh-kickoff.keputusan-minit.index')
//                              ->with('success', 'Maklumat keputusan minit disimpan (stub).');
//         } catch (\Throwable $e) {
//             Log::error('Error in KeputusanMinitMesyuarat04AController@store: ' . $e->getMessage());
//             return back()->with('error', 'Ralat semasa menyimpan.')->withInput();
//         }
//     }

//  public function previewFile(Request $request)
// {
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
// }








// }

// // --- Helpers ---------------------------------------------------------
// namespace App\Http\Controllers\PP_PPV_04_A {
//     trait KeputusanKickoffHelpers {
//         protected function makeFakeApplication($uuid = null) {
//             return (object) [
//                 'uuid' => $uuid ?: 'DUMMY-UUID',
//                 'user' => (object) ['name' => 'Nama Pemohon', 'username' => '900101-01-0101'],
//                 'vessel' => (object) ['no_pendaftaran' => 'TR-1234', 'zon' => 'A'],
//                 'approval_no' => 'APP-'.mt_rand(1000,9999),
//             ];
//         }
//         protected function makeFakeKickoff($uuid = null) {
//             return (object) [
//                 'uuid' => $uuid ?: 'DUMMY-UUID',
//                 'kc_kej_p_kej' => 1,
//                 'nombor_rujukan_minit' => 'RUJ-'.mt_rand(1000,9999),
//             ];
//         }
//         protected function fakeApplications($count = 5) {
//             $items = [];
//             for ($i=0;$i<$count;$i++) $items[] = $this->makeFakeApplication('UUID-'.mt_rand(100000,999999));
//             return $items;
//         }
//     }
// }
