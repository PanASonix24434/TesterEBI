<?php

namespace App\Http\Controllers\VeselMppi\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselKickoff;
use App\Models\VeselZonAB\ZonABVesselMinuteMeeting;
use App\Models\VeselZonAB\ZonABVesselMinuteDiscussion;
use App\Models\VeselZonAB\ZonABVesselMinuteMessage;
use App\Models\VeselZonAB\ZonABVesselMinuteOtherMatters;
use App\Models\VeselZonAB\ZonABVesselMinutePostponement;
use App\Models\VeselZonAB\ZonABVesselPemantauan;
use App\Models\VeselZonAB\ZonABVesselLaporan;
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
        // Get the ID for the 'PPV05A' application type from CodeMaster
        $mppiBdnCodeId = CodeMaster::where('code', 'PPV05A')->value('id');

        if (is_null($mppiBdnCodeId)) {
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10);
        }

        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiBdnCodeId)
            ->where('sequence_no', '116')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05A');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.VeselMppi.BDN.pegawai.14_suratKeputusan.index1', compact('reviews'));
    }

    public function create($id)
    {
        $application = ZonABVesselApplication::findOrFail($id);
        // $mesyuarat = ZonABVesselMeeting::where('application_id', $id)->first();
        // $message = ZonABVesselMinuteMessage::where('meeting_id', $mesyuarat->id)->get();
        // $discussion = ZonABVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get();
        // $otherMatters = ZonABVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get();
        // $postponement = ZonABVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get();
        $pemantauan = ZonABVesselPemantauan::where('application_id', $id)->first();
        $laporan = ZonABVesselLaporan::where('application_id', $id)->first();
        $logs = ZonABVesselLog::where('application_id', $id)->get();
        $newlog = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        

        return view('app.VeselMppi.BDN.pegawai.14_suratKeputusan.create1', compact('application', 'laporan', 'logs', 'newlog', 'pemantauan'));
    }

    public function submit(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        // Generate PIN for approved applications
        $pin_number = 'MPPI' . strtoupper(substr(md5(uniqid()), 0, 5));

        $validated = $request->validate([
            'decision_status' => 'required|in:1,0,-1',
            'ulasan' => 'required|string|max:1000',
        ]);

        if ($validated['decision_status'] == '1' || $validated['decision_status'] == '0') {
            $log = ZonABVesselLog::create([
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
                'remarks' => $validated['ulasan'],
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
                'application_status_id' => CodeMaster::where('code', '117')->where('type', 'PPV05A')->first()->id,
                'sequence_no' => '117',
                'status' => 'Surat Dihantar',
                'pin_no' => $pin_number,
                'is_approved' => 1,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        } else {
            $log = ZonABVesselLog::create([
                'application_id' => $id,
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'decision_flag' => $validated['decision_status'],
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]);
            $application->update([
                'application_status_id' => CodeMaster::where('code', '100')->where('type', 'PPV05A')->first()->id,
                'sequence_no' => '100',
                'status' => 'Tidak Lulus',
                'is_approved' => 0,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        }


        return redirect()->route('ppv-mppi.result-letter-generation.index');
    }
}

