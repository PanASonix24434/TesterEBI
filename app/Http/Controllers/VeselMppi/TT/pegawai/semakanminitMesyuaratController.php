<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselMinuteMeeting;
use App\Models\VeselZonAB\ZonABVesselMinuteDiscussion;
use App\Models\VeselZonAB\ZonABVesselMinuteMessage;
use App\Models\VeselZonAB\ZonABVesselMinuteOtherMatters;
use App\Models\VeselZonAB\ZonABVesselMinutePostponement;
use App\Models\ZonABVesselMeetingInvitation;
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

class semakanminitMesyuaratController extends Controller
{

    public function index()
    {
        // 1. Get the ID for the 'PPV05B' application type from CodeMaster
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        // Handle case where 'PPV05B' code might not exist (important for robustness)
        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '106')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.VeselMppi.TT.pegawai.6_semakminuteMeeting.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // Get the meeting data from meetings table (not mppi_vessel_minute_meeting)
        $meeting = \App\Models\VeselZonAB\ZonABVesselMeeting::where('application_id', $id)->first();
        
        // Get fixed attendees from meeting_attendees table
        $invitations = collect();
        if ($meeting) {
            $invitations = \App\Models\VeselZonAB\ZonABVesselMeetingAttendee::where('meeting_id', $meeting->id)
                ->where('type', 'fixed')
                ->orderBy('display_order')
                ->get();
        }

        // Get extra attendees from meeting_attendees table
        $extraAttendees = collect();
        if ($meeting) {
            $extraAttendees = \App\Models\VeselZonAB\ZonABVesselMeetingAttendee::where('meeting_id', $meeting->id)
                ->where('type', 'extra')
                ->orderBy('display_order')
                ->get();
        }

        // Get meeting contents from meeting_contents table
        $contents = collect();
        if ($meeting) {
            $contents = \App\Models\VeselZonAB\ZonABVesselMeetingContent::where('meeting_id', $meeting->id)->get();
        }

        $log = ZonABVesselLog::where('application_id', $id)
            ->where('application_status_id', $application->application_status_id)
            ->where('is_active', 0)
            ->orderBy('created_at', 'desc')
            ->first();

        return view('app.VeselMppi.TT.pegawai.6_semakminuteMeeting.create1', compact(
            'application', 
            'meeting', 
            'invitations', 
            'extraAttendees', 
            'contents', 
            'log'
        ));
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $existingDraft = ZonABVesselLog::where([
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
            ZonABVesselLog::create([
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

        return redirect()->route('ppv-mppi-tt.kickoff-minute-review.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request)
    {
        $application = ZonABVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $log = ZonABVesselLog::where([
            'application_id' => $application->id,
            'is_active' => 0,
        ])->first();
        
        if ($log) {
            $log->update([
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        } else {
            $log = ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1,
                'application_status_id' => $application->application_status_id,
                'review_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        if ($validated['review_status'] == '1') {
            $application->update([
                'application_status_id' => CodeMaster::where('code', '107')->where('type', 'PPV05B')->first()->id,
                'updated_at' => now(),
                'sequence_no' => '107',
                'status' => 'Semakan Berjaya',
            ]);
        } else {
            $application->update([
                // Do NOT update application_status_id
                'updated_at' => now(),
                'status' => 'Tidak Lengkap',
            ]);
        }

        return redirect()->route('ppv-mppi-tt.kickoff-minute-review.index')->with('success', 'Semakan berjaya disimpan!');
    }

    public function preview($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // Get the saved minute meeting template from mppi_vessel_extra_file table
        $extraFile = \App\Models\VeselZonAB\ZonABVesselExtraFile::where('application_id', $id)
            ->where('file_name', 'like', 'minute_meeting_%')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$extraFile) {
            return redirect()->back()->with('error', 'Tiada template minit mesyuarat ditemui. Sila pastikan minit mesyuarat telah dijana terlebih dahulu.');
        }

        // Get the file content from storage
        $filePath = storage_path('app/public/' . $extraFile->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Fail template minit mesyuarat tidak ditemui.');
        }

        // Read the HTML content
        $htmlContent = file_get_contents($filePath);

        // Return the HTML content directly
        return response($htmlContent)->header('Content-Type', 'text/html');
    }
}






