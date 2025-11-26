<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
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
use App\Models\PP_PPV_04_A\ppv04aVesselPemantauan;
use App\Models\PP_PPV_04_A\ppv04aVesselLaporan;
use App\Mail\JanaSuratKeputusanppv04a;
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
use Illuminate\Validation\Rule;

class SemakanPkspt04AController extends Controller
{

    public function index()
    {
        // Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // if (is_null($ppv04aBdnCodeId)) {
        //     return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
        // }
        
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m4s10_semakan.index', compact('applications'));
        }

        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aBdnCodeId)
            ->where('sequence_no', '116')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.application.PP_PPV_04_A.m4s10_semakan.index', compact('applications'));
    }



    public function review($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);
        $mesyuarat = ppv04aVesselMinuteMeeting::where('application_id', $id)->first();
        $message = ppv04aVesselMinuteMessage::where('minute_meeting_id', $mesyuarat->id)->get();
        $discussion = ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get();
        $otherMatters = ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get();
        $postponement = ppv04aVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get();
        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();
        $laporan = ppv04aVesselLaporan::where('application_id', $id)->first();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

        
        // $logs = ppv04aVesselLog::where('application_id', $id)->get();
        $newlog = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->first();
        

        return view('app.application.PP_PPV_04_A.m4s10_semakan.review', compact('application', 'laporan', 'logs', 'newlog', 'mesyuarat', 'message', 'discussion', 'otherMatters', 'postponement', 'pemantauan'));
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'decision_review_flag' => ['required', Rule::in(['0', '1'])],
            'decision_flag' => [
                Rule::requiredIf(fn () => $request->input('decision_review_flag') === '1'),
                'nullable',
                Rule::in(['0', '1']),
            ],
            'remarks' => ['nullable', 'string'],
        ]);

        $reviewFlag = (int) $validated['decision_review_flag'];
        $decisionFlag = $reviewFlag === 1 && array_key_exists('decision_flag', $validated)
            ? (int) $validated['decision_flag']
            : null;
        $remarks = $validated['remarks'] ?? null;

        $pin_number = null;

        if ($reviewFlag === 1) {
            $pin_number = $application->pin_no ?? $this->generatePinNumber();

            $log = ppv04aVesselLog::create([
                'application_id' => $id,
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'review_flag' => $reviewFlag,
                'decision_flag' => $decisionFlag,
                'remarks' => $remarks,
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]);

            $data = [
                'mail_title' => ' Permohonan Vesel ppv04a - ' . $application->vessel->no_pendaftaran,
                'ref_no' => $application->reference_no ?? 'N/A',
                'vessel_no' => $application->vessel->no_pendaftaran ?? 'N/A',
                'name' => $application->user->name ?? 'N/A',
                'apporval_no' => $application->approval_no ?? 'N/A',
                'date' => Carbon::now()->format('d/m/Y'),
                'result' => $decisionFlag === 1 ? 'LULUS' : 'TIDAK LULUS',
                'remarks' => $remarks ?? '',
                'staff_name' => Auth::user()->name ?? 'Sistem',
                'applicant_email' => $application->user->email ?? null,
                'pin_number' => $pin_number,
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
                    Mail::to($application->user->email)->send(new JanaSuratKeputusanppv04a($data));
                    Log::info('Decision letter email sent successfully to: ' . $application->user->email);
                } catch (\Exception $e) {
                    Log::error('Failed to send decision letter email: ' . $e->getMessage());
                }
            }

            $application->update([
                'application_status_id' => CodeMaster::where('code', '117')->where('type', 'ppv04a-BDN')->first()->id,
                'sequence_no' => '117',
                'status' => 'Surat Keputusan Dihantar',
                'pin_no' => $pin_number,
                'is_approved' => $decisionFlag === 1 ? 1 : 0,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        } else {
            $log = ppv04aVesselLog::create([
                'application_id' => $id,
                'application_status_id' => $application->application_status_id,
                'sequence_no' => $application->sequence_no,
                'review_flag' => $reviewFlag,
                'decision_flag' => null,
                'remarks' => $remarks,
                'created_by' => auth()->id(),
                'is_active' => 1,
            ]);

            $application->update([
                'application_status_id' => CodeMaster::where('code', '137')->where('type', 'ppv04a-BDN')->first()->id,
                'sequence_no' => '137',
                'status' => 'Maklum Balas Tidak Lengkap',
                'is_approved' => 0,
                'is_active' => 0,
                'updated_at' => now(),
            ]);
        }


        return redirect()->route('permohonan-vesel.semakan-ulasan-pkspt.index');
    }

    protected function generatePinNumber(): string
    {
        do {
            $pin = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (ppv04aVesselApplication::where('pin_no', $pin)->exists());

        return $pin;
    }
}

//     public function index()
//     {
//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m4s10_semakan.index', compact('applications'));
//     }
    
//     public function review($uuid)
//     {

//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

//         if (!$mesyuarat100->ulasan_kcpl) {
//             return redirect()->route('tarikh-100.semakan-kcpl.index')
//                 ->with('error', 'Sila lengkapkan Semakan terlebih dahulu.');
//         }

//         return view('app.application.PP_PPV_04_A.m4s10_semakan.review', compact('application', 'mesyuarat100'));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'semakan_pkspt' => 'required|string|in:Lengkap,Tidak Lengkap',
//             'sokongan_pkspt' => 'required|string|in:Sokong,Tidak Sokong',
//             'ulasan_pkspt' => 'required|string|max:255',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->semakan_pkspt = $request->semakan_pkspt;
//         $mesyuarat100->sokongan_pkspt = $request->sokongan_pkspt;
//         $mesyuarat100->ulasan_pkspt = $request->ulasan_pkspt;
//         $mesyuarat100->save();


//         return redirect()->route('tarikh-100.semakan-pkspt.index')
//             ->with('success', 'Data Berjaya Disimpan.');
//     }

// }
