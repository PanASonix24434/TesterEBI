<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PP_PPV_04_A\permohonan_04a;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
use App\Models\PP_PPV_04_A\kelulusan_04a;
use App\Models\PP_PPV_04_A\aktiviti_slp_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class NoPinBayaran04AController extends Controller {
    // m6s1_nopin.index
    // app.application.PP_PPV_04_A.m6s1_nopin.index
    // app.application.PP_PPV_04_A.m6s1_nopin.form

    // public function index() {

    //     return view('app.application.PP_PPV_04_A.terimaanbayaran.index', []);
    // }

    //  public function create() {

    //     return view('app.application.PP_PPV_04_A.terimaanbayaran.create', []);
    // }

    //  public function show() {

    //     return view('app.application.PP_PPV_04_A.terimaanbayaran.show', []);
    // }

    public function index() {

        // Dummy data for now
        // $applications = [
        //     (object)[
        //         'uuid' => '123e4567-e89b-12d3-a456-426614174000',
        //         'no_kelulusan_perolehan' => 'KEL-2025-0001',
        //         'no_pendaftaran_vesel' => 'VES-2025-001',
        //         'no_rujukan' => 'RJN-2025-0001',
        //         'status_permohonan' => 'Dalam Proses',
        //         'jenis_permohonan' => 'Permohonan Baru',
        //         'tarikh_permohonan' => now()->toDateString(),
        //     ],
        //     (object)[
        //         'uuid' => '223e4567-e89b-12d3-a456-426614174001',
        //         'no_kelulusan_perolehan' => 'KEL-2025-0002',
        //         'no_pendaftaran_vesel' => 'VES-2025-002',
        //         'no_rujukan' => 'RJN-2025-0002',
        //         'status_permohonan' => 'Selesai',
        //         'jenis_permohonan' => 'Pembaharuan',
        //         'tarikh_permohonan' => now()->subDays(5)->toDateString(),
        //     ]
        // ];

        $applications = permohonan_04a::latest()->get();
        return view('app.application.PP_PPV_04_A.m6s1_nopin.index', compact('applications'));
    }
    //     return view('app.application.PP_PPV_04_A.m6s1_nopin.index', []);
    // }

    // public function form($uuid) {

    //     return view('app.application.PP_PPV_04_A.m6s1_nopin.form', []);
    // }
    // public function form($uuid) // <- no type-hint class named 'uuid'
    // {
    // //     dd([
    // //     'received_uuid' => $uuid,
    // //     'exists_in_db' => \App\Models\PP_PPV_04_A\permohonan_04a::where('uuid', $uuid)->exists(),
    // //     'matching_record' => \App\Models\PP_PPV_04_A\permohonan_04a::where('uuid', $uuid)->first()
    // // ]);
    //  dd($uuid);
    //     $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
    //     return view('app.application.PP_PPV_04_A.m6s1_nopin.form', compact('application'));
    // }
     public function form($uuid = null)
    {
        // If a UUID is provided, try to load it.
        if ($uuid) {
            $application = permohonan_04a::where('uuid', $uuid)->first();
        }

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        // If not found or no UUID provided, build a lightweight stub so the view renders.
        if (empty($application)) {
            $application = (object)[
                'uuid' => $uuid ?? 'DUMMY-UUID',
                'no_kelulusan_perolehan' => null,
                'no_pendaftaran_vesel'   => null,
                'no_rujukan'             => null,
                'status_permohonan'      => 'Dalam Proses',
                'jenis_permohonan'       => 'Permohonan Baru',
                'tarikh_permohonan'      => now()->toDateString(),
            ];
        }

        return view('app.application.PP_PPV_04_A.m6s1_nopin.form', compact('application','logs'));
    }

    public function store(Request $request)
    {
        // stub submit; safe to leave empty while you design UI
        return back()->with('success', 'Submit stub ok.');
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'uuid' => 'required|string|exists:permohonan_04a,uuid',
    //         // add other fields here...
    //     ]);

    //     // $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();
    //     // ...process...
    //     return back()->with('success', 'Submitted (stub).');
    // }
    
}