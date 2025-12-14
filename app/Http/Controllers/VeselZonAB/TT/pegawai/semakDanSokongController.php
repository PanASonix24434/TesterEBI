<?php

namespace App\Http\Controllers\VeselZonAB\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselMeeting;
use App\Models\VeselZonAB\ZonABVesselMeetingContent;
use App\Models\VeselZonAB\ZonABVesselMeetingAttendee;
use App\Models\VeselZonAB\ZonABVesselMinuteMessage;
use App\Models\VeselZonAB\ZonABVesselPemantauan;
use App\Models\VeselZonAB\ZonABVesselLaporan;
use App\Models\VeselZonAB\ZonABVesselExtraFile;
use App\Mail\JanaSuratKickoffMeeting;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Carbon\Carbon;

class semakDanSokongController extends Controller
{
    public function index()
    {
        // Get the ID for the 'PPV03B' application type from CodeMaster
        $mppiBdnCodeId = CodeMaster::where('code', 'PPV03B')->value('id');

        if (is_null($mppiBdnCodeId)) {
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10);
        }

        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiBdnCodeId)
            ->where('sequence_no', '115')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV03B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.VeselZonAB.TT.pegawai.13_semakandansokongan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);
        $mesyuarat = ZonABVesselMeeting::where('application_id', $id)->first();
        $message = ZonABVesselMeeting::where('id', $mesyuarat->id)->get();
        $discussion = ZonABVesselMeetingContent::where('meeting_id', $mesyuarat->id)->get();
        $pemantauan = ZonABVesselPemantauan::where('application_id', $id)->first();
        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();
        $logs = ZonABVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();
        $newlog = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        

        return view('app.VeselZonAB.TT.pegawai.13_semakandansokongan.create1', compact('application', 'laporan', 'logs', 'newlog', 'mesyuarat', 'message', 'discussion', 'pemantauan'));
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $existingDraft = ZonABVesselLog::where([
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
            ZonABVesselLog::create([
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

        return redirect()->route('ppv-ab-tt.review-and-support.index')->with('success', 'Semakan Laporan berjaya disimpan.');
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'support_status' => 'required|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Create final log entry
        ZonABVesselLog::create([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 1, // Final
            'application_status_id' => $application->application_status_id,
            'sequence_no' => '115',
            'review_flag' => $request->review_status,
            'support_flag' => $request->support_status,
            'remarks' => $request->remarks,
            'created_at' => now(),
        ]);

        // Update application status based on review and support
        if ($request->support_status === '1') {
            // If Sokong (Support = 1), application is approved regardless of review status
            $application->update([
                'application_status_id' => CodeMaster::where('code', '116')->where('type', 'PPV03B')->first()->id,
                'sequence_no' => '116',
                'status' => 'Diluluskan',
                'updated_at' => now(),
            ]);
        } else {
            // If Tidak Sokong (Support = 0), application is rejected
            $application->update([
                'application_status_id' => CodeMaster::where('code', '113')->where('type', 'PPV03B')->first()->id,
                'sequence_no' => '100',
                'status' => 'Permohonan Ditolak',
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('ppv-ab-tt.form.index')->with('success', 'Semakan Laporan berjaya dihantar.');
    }

    public function getKickoffMinuteFiles($id)
    {
        try {
            $application = ZonABVesselApplication::findOrFail($id);
            
            // Get the first minute meeting template file from mppi_vessel_extra_file table
            $file = ZonABVesselExtraFile::where('application_id', $id)
                ->whereNotNull('file_path')
                ->whereNotNull('file_name')
                ->first();

            if ($file) {
                $fileUrl = Storage::url($file->file_path);
                
                return response()->json([
                    'success' => true,
                    'file_url' => $fileUrl,
                    'file_name' => $file->file_name
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No minute meeting document found'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching kickoff minute file: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error fetching minute meeting file'
            ], 500);
        }
    }

    public function getKickoffMinuteMeetingTemplate($id)
    {
        try {
            $application = ZonABVesselApplication::findOrFail($id);
            
            // Get meeting for this application
            $meeting = ZonABVesselMeeting::where('application_id', $id)->first();
            
            if (!$meeting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tiada minit mesyuarat ditemui untuk permohonan ini.'
                ], 404);
            }
            
            // Get attendees for this specific meeting
            $fixedAttendees = ZonABVesselMeetingAttendee::where('meeting_id', $meeting->id)
                ->where('type', 'fixed')
                ->orderBy('display_order', 'asc')
                ->get();
                
            $extraAttendees = ZonABVesselMeetingAttendee::where('meeting_id', $meeting->id)
                ->where('type', 'extra')
                ->orderBy('display_order', 'asc')
                ->get();
            
            // Combine all attendees for the template
            $allAttendees = $fixedAttendees->concat($extraAttendees)->sortBy('display_order');
            
            // Keep separate variables for backward compatibility
            $attendees = $fixedAttendees;
            
            // Get meeting content
            $contents = ZonABVesselMeetingContent::where('meeting_id', $meeting->id)
                ->orderBy('section')
                ->orderBy('display_order')
                ->get();

            // Render the minute meeting template view
            $html = view('app.VeselZonAB.TT.pegawai.5_minutemeetingKickoff.MinuteMeeting', compact(
                'meeting', 
                'application', 
                'attendees', 
                'extraAttendees', 
                'allAttendees',
                'contents'
            ))->render();
            
            return response()->json([
                'success' => true,
                'html' => $html
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching kickoff minute meeting template: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Ralat memuatkan minit mesyuarat: ' . $e->getMessage()
            ], 500);
        }
    }
} 
