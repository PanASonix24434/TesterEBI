<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
use App\Models\User;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\CodeMaster;


class SuratJemputanKickoff04AController extends Controller
{
    public function index()
    {
        // Filter by your module type and sequence 104 (Kickoff date accepted)
        $typeId = CodeMaster::where('code', 'ZONC-BDN')->value('id');

        if (is_null($typeId)) {
            Log::warning("Code 'ZONC-BDN' not found; rendering empty jemputan list.");
            $applications = permohonan_04a::whereRaw('0=1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m2s3_jemputan.index', compact('applications'));
        }

        $applications = permohonan_04a::with(['user','vessel'])
            ->where('application_type_id', $typeId)
            ->where('sequence_no', '104')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('app.application.PP_PPV_04_A.m2s3_jemputan.index', compact('applications'));
    }
    public function letter_kickoff($uuid)
    {
        $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

        $kickoff = mesyuarat_kickoff_04a::where('uuid', $uuid)->firstOrFail();
        $users = User::all();

        if (!$kickoff->perakuan_fad) {
            return redirect()->route('tarikh-kickoff.pinda.index')
                ->with('error', 'Sila lengkapkan Perakuan FA(N) terlebih dahulu.');
        }

        return view('app.application.PP_PPV_04_A.suratjemputan_kickoff', compact('application', 'kickoff', 'users','logs'));
    }

    public function store(Request $request)
    {
        // Minimal set to keep page functional during migration
        $data = $request->validate([
            'uuid'            => 'required|string|exists:mesyuarat_kickoff_04a,uuid',
            'meeting_place'   => 'nullable|string|max:255',
            'persetujuan'     => 'nullable|in:ya,tidak',
            'newdate'         => 'nullable|date',
            'new_meeting_time'=> 'nullable|date_format:H:i',
        ]);

        $kickoff = mesyuarat_kickoff_04a::where('uuid', $data['uuid'])->firstOrFail();

        // Always allow updating meeting place
        if (!empty($data['meeting_place'])) {
            $kickoff->meeting_place = $data['meeting_place'];
        }

        // If not agreed, persist proposed new date/time
        if (($data['persetujuan'] ?? null) === 'tidak') {
            $kickoff->new_date = $data['newdate'] ?? $kickoff->new_date;
            $kickoff->new_meeting_time = $data['new_meeting_time'] ?? $kickoff->new_meeting_time;
        }

        $kickoff->save();

        return redirect()->route('tarikh-kickoff.jemputan.index')
            ->with('success', 'Maklumat surat jemputan kickoff berjaya disimpan.');
    }
}
