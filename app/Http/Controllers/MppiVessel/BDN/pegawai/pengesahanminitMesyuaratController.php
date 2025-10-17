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

class pengesahanminitMesyuaratController extends Controller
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
            ->where('sequence_no', '107')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.mppiVessel.BDN.pegawai.7_sahminutemeeting.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $minuteMeeting = MppiVesselMinuteMeeting::where('application_id', $id)->first();

        // $perutusan = MppiVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        // $discussion = MppiVesselMinuteDiscussion::where('minute_meeting_id', $minuteMeeting->id)->get();

        // $otherMatters = MppiVesselMinuteOtherMatters::where('minute_meeting_id', $minuteMeeting->id)->get();

        // $postponement = MppiVesselMinutePostponement::where('minute_meeting_id', $minuteMeeting->id)->get();

        $log = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

        return view('app.mppiVessel.BDN.pegawai.7_sahminutemeeting.create1', compact('application', 'minuteMeeting', 'log'));
    }

    public function save(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
        ]);

        $existingDraft = MppiVesselLog::where([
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
            MppiVesselLog::create([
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

        return redirect()->route('mppi-vessel-application-bdn.kickoff-minute-decision.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request)
    {
        $application = MppiVesselApplication::findOrFail($request->id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
        ]);

        // Create/update log entry
        $existingDraft = MppiVesselLog::where([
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
            MppiVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 1, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $validated['review_status'],
                'sequence_no' => '106',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        if ($validated['review_status'] == 1) {
            // Sah
            $application->update([
                'application_status_id' => CodeMaster::where('code', '108')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '108',
                'status' => 'Minit Disahkan',
                'updated_at' => now(),
            ]);
        } elseif ($validated['review_status'] == -1) {
            // Tidak Sah
            $application->update([
                'application_status_id' => CodeMaster::where('code', '100')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '100',
                'status' => 'Tidak Sah',
                'updated_at' => now(),
            ]);
        } elseif ($validated['review_status'] == 0) {
            // Tidak Lengkap
            $application->update([
                'application_status_id' => CodeMaster::where('code', '106')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '106',
                'status' => 'Minit Tidak Disahkan',
                'updated_at' => now(),
            ]);
        }

        

        return redirect()->route('mppi-vessel-application-bdn.kickoff-minute-decision.index')->with('success', 'Semakan berjaya disimpan!');
    }
}