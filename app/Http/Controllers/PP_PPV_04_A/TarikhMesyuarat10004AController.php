<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Log;
// use Illuminate\Support\Facades\Route as RouteFacade;
// use App\Models\PP_PPV_04_A\permohonan_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_50_04a;
// use App\Models\PP_PPV_04_A\mesyuarat_100_04a;
// use Faker\Factory as Faker;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;

use App\Http\Controllers\Controller;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselKickoff;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class TarikhMesyuarat10004AController extends Controller
{
    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m4s1_mesyuarat_gambar.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '111')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m4s1_mesyuarat_gambar.index', compact('applications'));
    }

    public function date_100($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

        $today = date('Y-m-d');

        return view('app.application.PP_PPV_04_A.tarikhmesyuarat_100', compact('application', 'today','logs'));
    }

    public function submit(Request $request, $id)
    {

        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'meeting_date' => 'nullable|date',
            'meeting_time' => 'nullable|date_format:H:i',
            'shipyard_suggestion' => 'nullable|string|max:255',
            'vessel_pic_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_pic_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'vessel_pic_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
        ]);

        $files = [
            'vessel_pic_1_path' => 'vessel_pic_1',
            'vessel_pic_2_path' => 'vessel_pic_2',
            'vessel_pic_3_path' => 'vessel_pic_3',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            } else {
                $filePaths[$dbField] = null;
            }
        }

        $kickoff = ppv04aVesselKickoff::create([
            'application_id' => $application->id,
            'application_type_id' => $application->application_type_id,
            'type_meeting' => '100% Pembinaan',
            'suggested_date' => $validated['meeting_date'] ?? null,
            'meeting_time' => $validated['meeting_time'] ?? null,
            'shipyard_suggestion' => $validated['shipyard_suggestion'] ?? null,
            'vessel_pic_1_path' => $filePaths['vessel_pic_1_path'],
            'vessel_pic_2_path' => $filePaths['vessel_pic_2_path'],
            'vessel_pic_3_path' => $filePaths['vessel_pic_3_path'],
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);

        $status112Id = CodeMaster::where('code', '112')->where('type', 'ppv04a-BDN')->value('id');

        if (!$status112Id) {
            Log::warning("Code '112' with type 'ppv04a-BDN' not found in CodeMaster table. Proceeding without updating application_status_id.");
        }

        $update = [
            'sequence_no' => '112',
            'status' => 'Tarikh Diterima',
            'updated_at' => now(),
        ];

        if ($status112Id) {
            $update['application_status_id'] = $status112Id;
        }

        $application->update($update);
        return redirect()->route('permohonan-vesel.permohonan.index')->with('success', 'Tarikh mesyuarat 100% pembinaan vesel Ikan Zon C berjaya dihantar.');

    }
}


//     public function index()
//     {
//         // Prefer MPPI models when present, else fall back to 04A tables so the page keeps rendering
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class) && class_exists(\App\Models\CodeMaster::class)) {
//             $mppiTypeId = \App\Models\CodeMaster::where('code', 'MPPI-BDN')->value('id');
//             if (is_null($mppiTypeId)) {
//                 Log::error("Code 'MPPI-BDN' not found in CodeMaster.");
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::whereRaw('0=1')->paginate(10);
//             } else {
//                 $reviews = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])
//                     ->where('application_type_id', $mppiTypeId)
//                     ->where('sequence_no', '111')
//                     ->orderBy('created_at','desc')
//                     ->paginate(10);
//             }
//             // View for your route set (adjust if different in your project)
//             return view('app.mppiVessel.BDN.pemohon.4_100mesyuarat.index1', compact('reviews'));
//         }

//         // Fallback to existing 04A flow
//         $applications = permohonan_04a::latest()->get();
//         return view('app.application.PP_PPV_04_A.m4s1_mesyuarat_gambar.index', compact('applications'));
//     }
//    public function date_100($uuid)
// {
//     $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
    
//     $kickoff = mesyuarat_kickoff_04a::where('uuid', $uuid)->first();
//     $mesyuarat50 = mesyuarat_50_04a::where('uuid', $uuid)->first();

//     if (!$kickoff || !$mesyuarat50) {
//         return redirect()->route('tarikh-100.mesyuarat-gambar.index')
//             ->with('error', 'Sila lengkapkan maklumat kickoff dan mesyuarat 50 terlebih dahulu.');
//     }

//     $mesyuarat100 = mesyuarat_100_04a::firstOrCreate(
//         ['uuid' => $uuid],
//         ['cadangan_tarikh_mesyuarat' => null]
//     );

//     $today = date('Y-m-d');

//     return view('app.application.PP_PPV_04_A.tarikhmesyuarat_100', compact('application', 'mesyuarat100', 'kickoff', 'mesyuarat50', 'today'));
// }

//  public function store(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string|exists:mesyuarat_100_04a,uuid',
//             'cadangan_tarikh_mesyuarat' => 'required|date',
//             'Gam_Sis_Kir' => 'required|file|mimes:pdf,jpg,png',
//             'Gam_Kes' => 'required|file|mimes:pdf,jpg,png',
//             'Gam_Sis_Kan' => 'required|file|mimes:pdf,jpg,png',
//             'Gam_Had' => 'required|file|mimes:pdf,jpg,png',
//             'Gam_Bel' => 'required|file|mimes:pdf,jpg,png',
//             'akuan_permohon' => 'required|boolean',
//         ]);

//         // Update the mesyuarat_mesyuarat100 record
//         $mesyuarat100 = mesyuarat_100_04a::where('uuid', $request->uuid)->firstOrFail();
//         $mesyuarat100->cadangan_tarikh_mesyuarat = $request->cadangan_tarikh_mesyuarat;
//         $mesyuarat100->Gam_Sis_Kir = $request->file('Gam_Sis_Kir')->store('mesyuarat_100_04a', 'public');
//         $mesyuarat100->Gam_Kes = $request->file('Gam_Kes')->store('mesyuarat_100_04a', 'public');
//         $mesyuarat100->Gam_Sis_Kan = $request->file('Gam_Sis_Kan')->store('mesyuarat_100_04a', 'public');
//         $mesyuarat100->save();
//         $mesyuarat100->Gam_Had = $request->file('Gam_Had')->store('mesyuarat_100_04a', 'public');
//         $mesyuarat100->save();
//         $mesyuarat100->Gam_Bel = $request->file('Gam_Bel')->store('mesyuarat_100_04a', 'public');
//         $mesyuarat100->akuan_permohon = $request->akuan_permohon;
//         $mesyuarat100->save();

//         return redirect()->route('tarikh-100.mesyuarat-gambar.index')
//             ->with('success', 'Cadangan tarikh mesyuarat berjaya disimpan.');
//     }
    
//     public function previewFile(Request $request)
//     {
//         $uuid = $request->query('uuid');
//         $field = $request->query('field'); // e.g. 'general_arrangement_file' or 'surat_tempahan_file'

//         if (!$uuid || !$field) {
//             abort(400, 'Parameter tidak lengkap.');
//         }

//         $application = mesyuarat_100_04a::where('uuid', $uuid)->firstOrFail();
//         $filePath = ltrim($application->{$field}, '/'); // remove leading slash if any

//         if (!$filePath || !Storage::disk('public')->exists($filePath)) {
//             abort(404, 'Fail tidak dijumpai dalam storan.');
//         }

//         $mimeType = Storage::disk('public')->mimeType($filePath);
//         $fileName = basename($filePath);

//         $response = new StreamedResponse(function () use ($filePath) {
//             $stream = Storage::disk('public')->readStream($filePath);
//             while ($chunk = fread($stream, 1024 * 1024)) {
//                 echo $chunk;
//                 flush();
//             }
//             fclose($stream);
//         }, 200, [
//             'Content-Type' => $mimeType,
//             'Content-Disposition' => 'inline; filename="' . $fileName . '"',
//         ]);

//         if (ob_get_level()) {
//             ob_end_clean();
//         }

//         return $response;
//     }

//     /**
//      * My route set: Provide create + submit endpoints compatible with MPPI pages/routes.
//      * These keep the page renderable even if MPPI tables are not yet migrated.
//      *
//      * Intended tables (for future wiring):
//      * - mppi_vessel_applications (model: MppiVesselApplication)
//      * - mppi_vessel_kickoffs     (model: MppiVesselKickoff)
//      * - code_masters             (model: CodeMaster) for type/code mapping
//      */
//     public function create($id)
//     {
//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)) {
//             $application = \App\Models\MPPI_Vessel\MppiVesselApplication::with(['user','vessel','applicationStatus'])->find($id);
//         }
//         if (empty($application)) {
//             // Fallback skeleton so the blade can render
//             $application = (object) [
//                 'id' => $id,
//                 'user' => (object) ['name' => '—'],
//                 'vessel' => (object) ['no_pendaftaran' => '—'],
//             ];
//         }
//         $today = date('Y-m-d');

//         // Prefer your MPPI blade if present; otherwise 04A blade still renders
//         if (view()->exists('app.mppiVessel.BDN.pemohon.4_100mesyuarat.create1')) {
//             return view('app.mppiVessel.BDN.pemohon.4_100mesyuarat.create1', compact('application', 'today'));
//         }
//         return view('app.application.PP_PPV_04_A.tarikhmesyuarat_100', compact('application', 'today'));
//     }

//     public function submit(Request $request, $id)
//     {
//         // Validate according to MPPI form
//         $validated = $request->validate([
//             'meeting_date' => 'nullable|date',
//             'meeting_time' => 'nullable|date_format:H:i',
//             'shipyard_suggestion' => 'nullable|string|max:255',
//             'vessel_pic_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:20480',
//             'vessel_pic_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:20480',
//             'vessel_pic_3' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,pdf|max:20480',
//         ]);

//         if (class_exists(\App\Models\MPPI_Vessel\MppiVesselApplication::class)
//             && class_exists(\App\Models\MPPI_Vessel\MppiVesselKickoff::class)) {

//             $application = \App\Models\MPPI_Vessel\MppiVesselApplication::findOrFail($id);

//             $files = [
//                 'vessel_pic_1_path' => 'vessel_pic_1',
//                 'vessel_pic_2_path' => 'vessel_pic_2',
//                 'vessel_pic_3_path' => 'vessel_pic_3',
//             ];
//             $filePaths = [];
//             foreach ($files as $dbField => $formField) {
//                 if ($request->hasFile($formField)) {
//                     $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
//                 } else {
//                     $filePaths[$dbField] = null;
//                 }
//             }

//             \App\Models\MPPI_Vessel\MppiVesselKickoff::create([
//                 'application_id' => $application->id,
//                 'application_type_id' => $application->application_type_id,
//                 'type_meeting' => '100% Pembinaan',
//                 'suggested_date' => $validated['meeting_date'] ?? null,
//                 'meeting_time' => $validated['meeting_time'] ?? null,
//                 'shipyard_suggestion' => $validated['shipyard_suggestion'] ?? null,
//                 'vessel_pic_1_path' => $filePaths['vessel_pic_1_path'],
//                 'vessel_pic_2_path' => $filePaths['vessel_pic_2_path'],
//                 'vessel_pic_3_path' => $filePaths['vessel_pic_3_path'],
//                 'created_by' => Auth::id(),
//                 'updated_by' => Auth::id(),
//             ]);

//             // Optional: update application status via CodeMaster if available
//             if (class_exists(\App\Models\CodeMaster::class)) {
//                 $status = \App\Models\CodeMaster::where('code','112')->where('type','MPPI-BDN')->first();
//                 if ($status) {
//                     $application->update([
//                         'application_status_id' => $status->id,
//                         'sequence_no' => '112',
//                         'status' => 'Tarikh Diterima',
//                         'updated_at' => now(),
//                     ]);
//                 }
//             }

//             if (RouteFacade::has('mppi-vessel-application-bdn.100-vessel-construction-meeting.index')) {
//                 return redirect()->route('mppi-vessel-application-bdn.100-vessel-construction-meeting.index')
//                     ->with('success', 'Tarikh mesyuarat 100% pembinaan vesel MPPI berjaya dihantar.');
//             }
//         }

//         // Fallback when MPPI models do not exist yet
//         return back()->with('success', 'Tarikh mesyuarat 100% (stub) berjaya dihantar. Model MPPI belum dimigrasikan.');
//     }

// }
