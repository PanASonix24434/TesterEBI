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
use App\Mail\JanaSuratKeputusan;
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

class janasuratKeputusanController extends Controller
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
            ->where('sequence_no', '116')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.mppiVessel.BDN.pegawai.14_suratKeputusan.index1', compact('reviews'));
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
        $logs = MppiVesselLog::where('application_id', $id)->get();
        $newlog = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        

        return view('app.mppiVessel.BDN.pegawai.14_suratKeputusan.create1', compact('application', 'laporan', 'logs', 'newlog', 'mesyuarat', 'message', 'discussion', 'otherMatters', 'postponement', 'pemantauan'));
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        // Generate PIN for approved applications
        $pin_number = 'MPPI' . strtoupper(substr(md5(uniqid()), 0, 5));

        $validated = $request->validate([
            'decision_status' => 'required|in:1,0,-1',
        ]);

        if ($validated['decision_status'] == '1' || $validated['decision_status'] == '0') {
            $log = MppiVesselLog::create([
                'application_id' => $id,
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'decision_flag' => $validated['decision_status'],
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]);
            
            $data = [
                'mail_title' => ' Permohonan Vesel MPPI - ' . $application->vessel->no_pendaftaran,
                'ref_no' => $application->reference_no ?? 'N/A',
                'vessel_no' => $application->vessel->no_pendaftaran ?? 'N/A',
                'name' => $application->user->name ?? 'N/A',
                'apporval_no' => $application->approval_no ?? 'N/A',
                'date' => Carbon::now()->format('d/m/Y'),
                'result' => ($validated['decision_status'] == '1' || $validated['decision_status'] == '0') ? 'LULUS' : 'TIDAK LULUS',
                'remarks' => $request->ulasan ?? '',
                'staff_name' => Auth::user()->name ?? 'Sistem',
                'applicant_email' => $application->user->email ?? null,
                'pin_number' => ($validated['decision_status'] == '1' || $validated['decision_status'] == '0') ? $pin_number : null,
            ];

            if ($request->input('action') == 'hantar') {
                // Embed Jata Negara image for email
                $imagePath = public_path('images/jata.png');
                if (file_exists($imagePath)) {
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $imageMime = mime_content_type($imagePath);
                    $data['jataNegara'] = 'data:' . $imageMime . ';base64,' . $imageData;
                } else {
                    $data['jataNegara'] = ''; // Fallback if image not found
                }

                try {
                    Mail::to($application->user->email)->send(new JanaSuratKeputusan($data));
                    Log::info('Decision letter email sent successfully to: ' . $application->user->email);
                } catch (\Exception $e) {
                    Log::error('Failed to send decision letter email: ' . $e->getMessage());
                }
            }

            $application->update([
                'application_status_id' => CodeMaster::where('code', '117')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '117',
                'status' => 'Surat Dihantar',
                'pin_no' => $pin_number,
                'is_approved' => 1,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        } else {
            $log = MppiVesselLog::create([
                'application_id' => $id,
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'decision_flag' => $validated['decision_status'],
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]);
            $application->update([
                'application_status_id' => CodeMaster::where('code', '100')->where('type', 'MPPI-BDN')->first()->id,
                'sequence_no' => '100',
                'status' => 'Tidak Lulus',
                'is_approved' => 0,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        }


        return redirect()->route('mppi-vessel-application-bdn.result-letter-generation.index');
    }
}