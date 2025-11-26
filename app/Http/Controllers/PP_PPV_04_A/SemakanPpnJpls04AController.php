<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLaporan;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteMessage;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteDiscussion;
use App\Models\PP_PPV_04_A\ppv04aVesselMinuteOtherMatters;
use App\Models\PP_PPV_04_A\ppv04aVesselMinutePostponement;
use App\Models\PP_PPV_04_A\ppv04aVesselPemantauan;
use App\Models\CodeMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SemakanPpnJpls04AController extends Controller
{
    /**
     * Senarai permohonan di peringkat PPN (sequence 145)
     */
    public function index()
    {
        // Ambil application_type_id untuk ppv04a-BDN
        $ppv04aBdnCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        if (is_null($ppv04aBdnCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);

            return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
        }

        // Hanya ambil permohonan yang sedang berada pada sequence 145
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aBdnCodeId)
            // ->where('sequence_no', '145')
            ->where('sequence_no', '116')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
    }

    /**
     * Papar skrin semakan PPN
     */
    public function review($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $mesyuarat   = ppv04aVesselMinuteMeeting::where('application_id', $id)->first();
        $message     = collect();
        $discussion  = collect();
        $otherMatters = collect();
        $postponement = collect();

        if ($mesyuarat) {
            $message      = ppv04aVesselMinuteMessage::where('minute_meeting_id', $mesyuarat->id)->get();
            $discussion   = ppv04aVesselMinuteDiscussion::where('minute_meeting_id', $mesyuarat->id)->get();
            $otherMatters = ppv04aVesselMinuteOtherMatters::where('minute_meeting_id', $mesyuarat->id)->get();
            $postponement = ppv04aVesselMinutePostponement::where('minute_meeting_id', $mesyuarat->id)->get();
        }

        $pemantauan = ppv04aVesselPemantauan::where('application_id', $id)->first();
        $laporan    = ppv04aVesselLaporan::where('application_id', $id)->first();

        // $logs  = ppv04aVesselLog::where('application_id', $id)->orderBy('created_at', 'desc')->get();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

        $newlog = ppv04aVesselLog::where('application_id', $id)
            ->where('application_status_id', $application->application_status_id)
            ->where('is_active', 0)
            ->first();

        $negativeFeedbackLog = ppv04aVesselLog::where('application_id', $id)
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereIn('review_flag', ['0', 0])
                    ->orWhereIn('support_flag', ['0', 0]);
            })
            ->latest('created_at')
            ->first();

        return view(
            'app.application.PP_PPV_04_A.m4s7_semakan.review',
            compact(
                'application',
                'laporan',
                'logs',
                'newlog',
                'mesyuarat',
                'message',
                'discussion',
                'otherMatters',
                'postponement',
                'pemantauan',
                'negativeFeedbackLog',
                'logs'
            )
        );
    }

    /**
     * Simpan DRAF semakan PPN (is_active = 0)
     */
    public function save(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status'  => 'nullable|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks'        => 'nullable|string|max:1000',
        ]);

        $existingDraft = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'created_by'     => Auth::user()->id,
            'is_active'      => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'sequence_no'           => '145',
                'review_flag'           => $request->review_status,
                'support_flag'          => $request->support_status,
                'remarks'               => $request->remarks,
                'created_at'            => now(),
            ]);
        } else {
            ppv04aVesselLog::create([
                'application_id'        => $application->id,
                'created_by'            => Auth::user()->id,
                'is_active'             => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'sequence_no'           => '145',
                'review_flag'           => $request->review_status,
                'support_flag'          => $request->support_status,
                'remarks'               => $request->remarks,
                'created_at'            => now(),
            ]);
        }

        return redirect()
            ->route('permohonan-vesel.semakan-ulasan-ppn.index')
            ->with('success', 'Semakan Laporan PPN berjaya disimpan.');
    }

    /**
     * Hantar semakan PPN (is_active = 1)
     * Positive  -> status 145
     * Negative  -> status 147
     */
    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status'  => 'required|in:1,0',
            'support_status' => 'nullable|in:1,0',
            'remarks'        => 'nullable|string|max:1000',
        ]);

        // Jika review_status = 1, support_status wajib diisi
        if ($request->review_status === '1') {
            $request->validate([
                'support_status' => 'required|in:1,0',
            ]);
        }

        // Ambil kod status positive (145) & negative (147)
        $code145Id = CodeMaster::where('code', '145')
            ->where('type', 'ppv04a-BDN')
            ->value('id');

        $code147Id = CodeMaster::where('code', '147')
            ->where('type', 'ppv04a-BDN')
            ->value('id');

        if (is_null($code145Id) || is_null($code147Id)) {
            abort(500, 'Kod status 145/147 tidak dijumpai dalam CodeMaster.');
        }

        // Log FINAL
        ppv04aVesselLog::create([
            'application_id'        => $application->id,
            'created_by'            => Auth::user()->id,
            'is_active'             => 1, // Final
            'application_status_id' => $application->application_status_id,
            'sequence_no'           => '145',
            'review_flag'           => $request->review_status,
            'support_flag'          => $request->review_status === '1' ? $request->support_status : null,
            'remarks'               => $request->remarks,
            'created_at'            => now(),
        ]);

        // Tentukan positif / negatif
        // Di sini kita anggap "positif" = review_status = 1 & support_status = 1
        // Selain itu dianggap negatif
        if ($request->review_status === '1' && $request->support_status === '1') {
            // POSITIVE → 145
            $application->update([
                'application_status_id' => $code145Id,
                'sequence_no'           => '145',
                'status'                => 'Diluluskan - Semakan Ulasan PPN',
                'updated_at'            => now(),
            ]);
        } else {
            // NEGATIVE → 147
            $application->update([
                'application_status_id' => $code147Id,
                'sequence_no'           => '147',
                'status'                => 'Tidak Disokong - Semakan Ulasan PPN',
                'updated_at'            => now(),
            ]);
        }

        return redirect()
            ->route('permohonan-vesel.semakan-ulasan-ppn.index')
            ->with('success', 'Semakan Laporan PPN berjaya dihantar.');
    }
}





// <?php

// namespace App\Http\Controllers\PP_PPV_04_A;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;

// class SemakanPpnJpls04AController extends Controller
// {
//     public function index()
//     {
//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
//     }
//     //     return view('app.application.PP_PPV_04_A.m4s7_semakan.index', compact('applications'));
//     // }
    
//     public function review($uuid)
//     {

//         //     return view('app.application.PP_PPV_04_A.m4s7_semakan.review', []);
//         // }
//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();

//         if (!$mesyuarat100->ulasan_kcspt) {
//             return redirect()->route('permohonan-vesel.semakan-ulasan-kcspt.index')
//                 ->with('error', 'Sila lengkapkan Semakan terlebih dahulu.');
//         }

//         return view('app.application.PP_PPV_04_A.m4s7_semakan.review', compact('application', 'mesyuarat100'));
//     }

//     public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'semakan_ppn_jlps' => 'required|string|in:Lengkap,Tidak Lengkap',
//             'sokongan_ppn_jlps' => 'required|string|in:Sokong,Tidak Sokong',
//             'ulasan_ppn_jlps' => 'required|string|max:255',
//         ]);

//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->semakan_ppn_jlps = $request->semakan_ppn_jlps;
//         $mesyuarat100->sokongan_ppn_jlps = $request->sokongan_ppn_jlps;
//         $mesyuarat100->ulasan_ppn_jlps = $request->ulasan_ppn_jlps;
//         $mesyuarat100->save();


//         return redirect()->route('permohonan-vesel.semakan-ulasan-ppn-jpls.index')
//             ->with('success', 'Data Berjaya Disimpan.');
//     }

// }
