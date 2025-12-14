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
use App\Models\MPPI_Vessel\MppiVesselPemantauan;
use App\Models\MPPI_Vessel\MppiVesselLaporan;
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

class semakDanSokongController extends Controller
{
    public function index()
    {
        // Get the ID for the 'MPPI-BDN' application type from CodeMaster
        $mppiBdnCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        if (is_null($mppiBdnCodeId)) {
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10);
        }

        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiBdnCodeId)
            ->where('sequence_no', '115')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = MppiVesselApplication::findOrFail($id);
        $mesyuarat = MppiVesselMinuteMeeting::where('application_id', $id)->first();
        $message = MppiVesselMinuteMessage::where('minute_meeting_id', $mesyuarat->id)->get();
        $discussion = MppiVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get();
        $otherMatters = MppiVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get();
        $postponement = MppiVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get();
        $pemantauan = MppiVesselPemantauan::where('application_id', $id)->first();
        $laporan = MppiVesselLaporan::where('application_id', $id)->first();
        $logs = MppiVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();
        $newlog = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        

        return view('app.mppiVessel.BDN.pegawai.13_semakandansokongan.create1', compact('application', 'laporan', 'logs', 'newlog', 'mesyuarat', 'message', 'discussion', 'otherMatters', 'postponement', 'pemantauan'));
    }

    public function save(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $existingDraft = MppiVesselLog::where([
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
            MppiVesselLog::create([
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

        return redirect()->route('mppi-vessel-application-bdn.review-and-support.index')->with('success', 'Semakan Laporan berjaya disimpan.');
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0',
            'support_status' => 'required|in:1,0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        // Create final log entry
        MppiVesselLog::create([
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
                'application_status_id' => CodeMaster::where('code', '116')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '116',
                'status' => 'Diluluskan',
                'updated_at' => now(),
            ]);
        } else {
            // If Tidak Sokong (Support = 0), application is rejected
            $application->update([
                'application_status_id' => CodeMaster::where('code', '113')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '100',
                'status' => 'Permohonan Ditolak',
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('mppi-vessel-application-bdn.review-and-support.index')->with('success', 'Semakan Laporan berjaya dihantar.');
    }
} 