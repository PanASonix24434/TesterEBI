<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselKickoff;
use App\Models\MPPI_Vessel\MppiVesselMinuteMeeting;
use App\Models\MPPI_Vessel\MppiVesselMinuteDiscussion;
use App\Models\MPPI_Vessel\MppiVesselMinuteMessage;
use App\Models\MPPI_Vessel\MppiVesselMinuteOtherMatters;
use App\Models\MPPI_Vessel\MppiVesselMinutePostponement;
use App\Models\MPPI_Vessel\MppiVesselMeetingAttendance;
use App\Mail\JanaSuratKickoffMeeting;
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

class minitMesyuaratController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'MPPI-TT' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        // Handle case where 'MPPI-TT' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-TT' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '105')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.5_minutemeetingKickoff.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        // Get the most recent minute meeting for this application
        $minuteMeeting = MppiVesselMinuteMeeting::where('application_id', $id)
            ->orderBy('created_at', 'desc')
            ->first();

        // Get attendance records if meeting exists
        $attendanceRecords = collect();
        if ($minuteMeeting) {
            $attendanceRecords = MppiVesselMeetingAttendance::with('user')
                ->where('minute_meeting_id', $minuteMeeting->id)
                ->get();
        }

        return view('app.mppiVessel.BDN.pegawai.5_minutemeetingKickoff.create1', compact('application', 'attendanceRecords'));
    }

    public function submit(Request $request, $id)
    {
        try {
            $application = MppiVesselApplication::findOrFail($id);

            // dd(request()->all());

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

            


            // dd($validate,'asdsadasd');

           

            $meeting = MppiVesselMinuteMeeting::create([
                'application_id' => $application->id,
                'meeting_title' => $validate['meeting_title'],
                'meeting_date' => $validate['meeting_date'],
                'meeting_time' => $validate['meeting_time'],
                // 'meeting_location' => $validate['meeting_location'],
                'chairperson_name' => $validate['chairperson_name'],
                'secretary_name' => $validate['secretary_name'],
                'reference_number' => $validate['reference_number'],
                'attendance' => $validate['attendance'] ?? null,
                'absentees' => $validate['absentees'] ?? null,
                'created_by' => Auth::user()->id,
            ]);

            // dd($meeting);

            

            



            // // Update existing attendance records if provided
            // if (!empty($validate['attendees'])) {
            //     $existingMinuteMeeting = MppiVesselMinuteMeeting::where('application_id', $id)
            //         ->orderBy('created_at', 'desc')
            //         ->first();

            //     if ($existingMinuteMeeting) {
            //         $attendanceRecords = MppiVesselMeetingAttendance::where('minute_meeting_id', $existingMinuteMeeting->id)->get();
                    
            //         foreach ($attendanceRecords as $index => $attendance) {
            //             if (isset($validate['attendees'][$index]['status'])) {
            //                 $status = $validate['attendees'][$index]['status'];
            //                 $attendance->update([
            //                     'is_present' => ($status === 'hadir')
            //                 ]);
            //             }
            //         }
            //     }
            // }

            // // Save new attendance records if provided
            // if (!empty($validate['new_attendees'])) {
            //     foreach ($validate['new_attendees'] as $newAttendee) {
            //         if (!empty($newAttendee['name']) && !empty($newAttendee['position'])) {
            //             MppiVesselMeetingAttendance::create([
            //                 'minute_meeting_id' => $meeting->id,
            //                 'user_id' => null, // Since this is a new person, not linked to existing user
            //                 'name' => $newAttendee['name'],
            //                 'position' => $newAttendee['position'],
            //                 'is_present' => ($newAttendee['status'] === 'hadir'),
            //                 'created_by' => Auth::user()->id,
            //             ]);
            //         }
            //     }
            // }

            // uncomment AZIM

            

            // Save perutusan (messages) - handle nullable case
            // if (!empty($validate['perutusan'])) {
            //     foreach ($validate['perutusan'] as $row) {
            //         $issue = $row['issue'] ?? null;
            //         $action = $row['action'] ?? null;
            //         if ($issue || $action) {
            //             MppiVesselMinuteMessage::create([
            //                 'minute_meeting_id' => $meeting->id,
            //                 'issue' => $issue,
            //                 'action' => $action,
            //                 'created_by' => Auth::user()->id,
            //             ]);
            //         }
            //     }
            // }

         
//    dd('test1');
            

            // Save discussion - handle nullable case
            // if (!empty($validate['discussion'])) {
            //     foreach ($validate['discussion'] as $row) {
            //         $issue = $row['issue'] ?? null;
            //         $action = $row['action'] ?? null;
            //         if ($issue || $action) {
            //             MppiVesselMinuteDiscussion::create([
            //                 'minute_meeting_id' => $meeting->id,
            //                 'issue' => $issue,
            //                 'action' => $action,
            //                 'created_by' => Auth::user()->id,
            //             ]);
            //         }
            //     }
            // }

            
//    dd('test2');
             

    //         // Save other matters - handle nullable case
    //         if (!empty($validate['other_matters'])) {
    //             foreach ($validate['other_matters'] as $row) {
    //                 $issue = $row['issue'] ?? null;
    //                 $action = $row['action'] ?? null;
    //                 if ($issue || $action) {
    //                     MppiVesselMinuteOtherMatters::create([
    //                         'minute_meeting_id' => $meeting->id,
    //                         'issue' => $issue,
    //                         'action' => $action,
    //                         'created_by' => Auth::user()->id,
    //                     ]);
    //                 }
    //             }
    //         }

    //         dd('test7');   

            

    //    dd('test3');        

            $application->update([
                'application_status_id' => CodeMaster::where('code', '106')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '106',
                'status' => 'Minit Mesyuarat',
                'updated_at' => now(),
            ]);
//    dd('test4');
            

            return redirect()->route('mppi-vessel-application-bdn.kickoff-minute-meeting.index')->with('success', 'Minit mesyuarat berjaya dihantar');

        } catch (\Exception $e) {
            Log::error('Error in minitMesyuaratController submit: ' . $e->getMessage(), [
                'application_id' => $id,
                'user_id' => Auth::user()->id ?? null,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ralat berlaku semasa menghantar minit mesyuarat. Sila cuba lagi atau hubungi pentadbir sistem.' . $e->getMessage());
        }
    }

    public function preview(Request $request, $id)
    {

        // dd($request->all());
        try {
            $application = MppiVesselApplication::findOrFail($id);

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
                'title' => $validate['meeting_title'] ?? 'Minit Mesyuarat Kick-off Pembinaan Vesel MPPI',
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

            // // Get existing attendance records from database
            // $existingMinuteMeeting = MppiVesselMinuteMeeting::where('application_id', $id)
            //     ->orderBy('created_at', 'desc')
            //     ->first();

            // if ($existingMinuteMeeting) {
            //     $attendanceRecords = MppiVesselMeetingAttendance::with('user')
            //         ->where('minute_meeting_id', $existingMinuteMeeting->id)
            //         ->get();
                
            //     // Process existing attendees with status from form
            //     foreach ($attendanceRecords as $index => $attendance) {
            //         $status = 'hadir'; // default status
                    
            //         // Get status from form if available
            //         if (isset($validate['attendees'][$index]['status'])) {
            //             $status = $validate['attendees'][$index]['status'];
            //         }
                    
            //         $attendeeData = [
            //             'name' => $attendance->user->name ?? $attendance->name ?? 'N/A',
            //             'position' => $attendance->position ?? 'N/A'
            //         ];
                    
            //         if ($status === 'hadir') {
            //             $attendees[] = $attendeeData;
            //         } else {
            //             $absentees[] = $attendeeData;
            //         }
            //     }
            // }

            // // Process new attendees from form
            // if (!empty($validate['new_attendees'])) {
            //     foreach ($validate['new_attendees'] as $newAttendee) {
            //         if (!empty($newAttendee['name']) && !empty($newAttendee['position'])) {
            //             $attendeeData = [
            //                 'name' => $newAttendee['name'],
            //                 'position' => $newAttendee['position']
            //             ];
                        
            //             if ($newAttendee['status'] === 'hadir') {
            //                 $attendees[] = $attendeeData;
            //             } else {
            //                 $absentees[] = $attendeeData;
            //             }
            //         }
            //     }
            // }

            // $meetingData->attendees = $attendees;
            // $meetingData->absentees = $absentees;

            // nnti uncomment AZIM
            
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

            return view('app.mppiVessel.BDN.pegawai.5_minutemeetingKickoff.MinuteMeeting', compact('meetingData'));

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


}