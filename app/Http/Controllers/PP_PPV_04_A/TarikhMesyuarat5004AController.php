<?php

namespace App\Http\Controllers\PP_PPV_04_A;

// use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
// use Symfony\Component\HttpFoundation\StreamedResponse;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Facades\Log;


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

class TarikhMesyuarat5004AController extends Controller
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
            // $reviews = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            // return view('app.application.PP_PPV_04_A.m3s1_mesyuarat_gambar.index', compact('reviews'));
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m3s1_mesyuarat_gambar.index', compact('applications'));
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])        
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '108')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.m3s1_mesyuarat_gambar.index', compact('applications'));
    }

    public function date_50($id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        $today = date('Y-m-d');

        $kickoff = ppv04aVesselKickoff::where('application_id', $application->id)
            ->where('type_meeting', '50% Pembinaan')
            ->first();

        return view('app.application.PP_PPV_04_A.tarikhmesyuarat_50', compact('application', 'today', 'logs', 'kickoff'));
    }

    public function submit(Request $request, $id)
    {
        $application = ppv04aVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'meeting_date' => 'nullable|date',
            'meeting_time' => 'nullable|date_format:H:i',
            'shipyard_suggestion' => 'nullable|string|max:255',
            'vessel_pic_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
            'vessel_pic_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
            'vessel_pic_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:16384',
        ]);

        // $files = [
        //     'vessel_pic_1_path' => 'vessel_pic_1',
        //     'vessel_pic_2_path' => 'vessel_pic_2',
        //     'vessel_pic_3_path' => 'vessel_pic_3',
        // ];
        // $filePaths = [];

        // foreach ($files as $dbField => $formField) {
        //     if ($request->hasFile($formField)) {
        //         $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
        //     } else {
        //         $filePaths[$dbField] = null;
        DB::beginTransaction();
        try {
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
        // }

        // $kickoff = ppv04aVesselKickoff::create([
        //     'application_id' => $application->id,
        //     'application_type_id' => $application->application_type_id,
        //     'type_meeting' => '50% Pembinaan',
        //     'suggested_date' => $validated['meeting_date'],
        //     'meeting_time' => $validated['meeting_time'],
        //     'shipyard_suggestion' => $validated['shipyard_suggestion'],
        //     'vessel_pic_1_path' => $filePaths['vessel_pic_1_path'],
        //     'vessel_pic_2_path' => $filePaths['vessel_pic_2_path'],
        //     'vessel_pic_3_path' => $filePaths['vessel_pic_3_path'],
        //     'created_by' => Auth::user()->id,
        //     'updated_by' => Auth::user()->id,
        // ]);

        // $application->update([
        //     'application_status_id' => CodeMaster::where('code', '109')->where('type', 'ppv04a-BDN')->first()->id,
        //     'sequence_no' => '109',
        //     'status' => 'Tarikh Diterima',
        //     'updated_at' => now(),
        // ]);

        // return redirect()->route('permohonan-vesel.mesyuarat-gambar-50.index')->with('success', 'Tarikh mesyuarat 50% pembinaan vesel Ikan Zon C berjaya dihantar.');
            ppv04aVesselKickoff::create([
                'application_id' => $application->id,
                'application_type_id' => $application->application_type_id,
                'type_meeting' => '50% Pembinaan',
                'suggested_date' => $validated['meeting_date'],
                'meeting_time' => $validated['meeting_time'],
                'shipyard_suggestion' => $validated['shipyard_suggestion'],
                'vessel_pic_1_path' => $filePaths['vessel_pic_1_path'],
                'vessel_pic_2_path' => $filePaths['vessel_pic_2_path'],
                'vessel_pic_3_path' => $filePaths['vessel_pic_3_path'],
                'created_by' => Auth::user()->id,
                'updated_by' => Auth::user()->id,
            ]);

            // Resolve status 109 safely; keep update resilient if missing
            $status109 = CodeMaster::where('code', '109')->where('type', 'ppv04a-BDN')->value('id');
            $update = [
                'sequence_no' => '109',
                'status' => 'Tarikh Diterima',
                'updated_at' => now(),
            ];
            if ($status109) { $update['application_status_id'] = $status109; }
            $application->update($update);

            DB::commit();

            // return redirect()->route('permohonan-vesel.mesyuarat-gambar-50.index')
            return redirect()->route('permohonan-vesel.permohonan.index')
                ->with('success', 'Tarikh mesyuarat 50% pembinaan vesel Ikan Zon C berjaya dihantar.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Failed to submit 50% meeting proposal', [
                'application_id' => $application->id,
                'request' => $request->all(),
                'error' => $e->getMessage(),
            ]);

            return back()->withInput()->with('error', 'Tarikh mesyuarat 50% pembinaan vesel Ikan Zon C gagal dihantar.');
        }        

    }
}    
    
    
    
    
    
    
    
    
    
    

    
    
    /**
     * NOTE FOR MIGRATION
     * --------------------------------------------------------------
     * This controller is adapted to render pages without requiring
     * the legacy database/models to exist yet. Replace the placeholders
     * with actual queries once your models/tables are ready.
     *
     * Intended tables/models (examples):
     * - permohonan_04a (applications)
     * - mesyuarat_kickoff_04a (kickoff details)
     * - mesyuarat_50_04a (50% meeting data, files)
     */

//     public function index()
//     {
//         // Placeholder dataset so the index view renders without DB.
//         // Replace with: permohonan_04a::latest()->get();
//         $applications = [
//             (object) [
//                 'uuid' => 'demo-uuid-001',
//                 'no_kelulusan_perolehan' => 'APP-001',
//                 'no_pendaftaran_vesel' => 'VES-1001',
//                 'no_rujukan' => 'REF-2025-001',
//                 'status_permohonan' => 'Semakan',
//                 'jenis_permohonan' => 'PP_PPV_04_A',
//                 'tarikh_permohonan' => date('Y-m-d'),
//             ],
//         ];

//         return view('app.application.PP_PPV_04_A.m3s1_mesyuarat_gambar.index', compact('applications'));
//     }

//     public function date_50($uuid)
//     {
//         // Build minimal placeholders for the view
//         $application = (object) [
//             'uuid' => $uuid,
//             'id' => null,
//         ];
//         $mesyuarat50 = (object) [
//             'uuid' => $uuid,
//         ];
//         $kickoff = null; // not required by the active view block

//         // If your real models exist, you can enable the queries below:
//         // try {
//         //     $application = \App\Models\PP_PPV_04_A\permohonan_04a::where('uuid', $uuid)->first() ?? $application;
//         //     $kickoff = \App\Models\PP_PPV_04_A\mesyuarat_kickoff_04a::where('uuid', $uuid)->first();
//         //     $mesyuarat50 = \App\Models\PP_PPV_04_A\mesyuarat_50_04a::firstOrCreate([
//         //         'uuid' => $uuid,
//         //     ], [
//         //         'cadangan_tarikh_mesyuarat' => null,
//         //     ]);
//         // } catch (\Throwable $e) {
//         //     Log::warning('Using placeholder data for date_50 due to DB/model issue', ['uuid' => $uuid, 'error' => $e->getMessage()]);
//         // }

//         return view('app.application.PP_PPV_04_A.tarikhmesyuarat_50', compact('application', 'mesyuarat50', 'kickoff'));
//     }

//     public function store(Request $request)
//     {
//         // Validation aligned to current Blade form names.
//         $validated = $request->validate([
//             'uuid' => 'nullable|string',
//             'cadangan_tarikh_mesyuarat' => 'required|date',
//             'Gam_Ves_Sema_1' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Ves_Sem_2' => 'nullable|file|mimes:pdf,jpg,png',
//             'Gam_Ves_Sem_3' => 'nullable|file|mimes:pdf,jpg,png',
//         ]);

//         // Save files (optional) to public storage; keep paths for future DB write.
//         $paths = [];
//         foreach (['Gam_Ves_Sema_1', 'Gam_Ves_Sem_2', 'Gam_Ves_Sem_3'] as $field) {
//             if ($request->hasFile($field)) {
//                 $paths[$field] = $request->file($field)->store('mesyuarat_50_04a', 'public');
//             }
//         }

//         // Optional: if model exists, persist to DB. Otherwise, just log and continue.
//         // Target table suggestion: mesyuarat_50_04a
//         // Suggested columns: uuid (string), cadangan_tarikh_mesyuarat (date),
//         // Gam_Ves_Sema_1 (string path), Gam_Ves_Sem_2 (string path), Gam_Ves_Sem_3 (string path)
//         try {
//             if (class_exists(\App\Models\PP_PPV_04_A\mesyuarat_50_04a::class)) {
//                 $mesyuarat50 = \App\Models\PP_PPV_04_A\mesyuarat_50_04a::firstOrCreate([
//                     'uuid' => $request->input('uuid'),
//                 ]);
//                 $mesyuarat50->cadangan_tarikh_mesyuarat = $validated['cadangan_tarikh_mesyuarat'];
//                 foreach ($paths as $k => $v) {
//                     // Match DB columns if they are the same as form names
//                     $mesyuarat50->{$k} = $v;
//                 }
//                 $mesyuarat50->save();
//             } else {
//                 Log::info('Skipping DB write (model not found). Files saved if any.', ['uuid' => $request->input('uuid'), 'paths' => $paths]);
//             }
//         } catch (\Throwable $e) {
//             Log::error('Failed to write mesyuarat_50 data; continuing with redirect', ['error' => $e->getMessage()]);
//         }

//         return redirect()->route('tarikh-50.mesyuarat-gambar.index')
//             ->with('success', 'Cadangan tarikh mesyuarat diterima. (Mod pengalihan: DB belum dipasang)');
//     }

//     public function previewFile(Request $request)
//     {
//         // In migration mode, only support preview when a direct path is supplied
//         // OR when the model exists. Otherwise, return a helpful message.
//         $path = $request->query('path');
//         $uuid = $request->query('uuid');
//         $field = $request->query('field');

//         if ($path) {
//             $filePath = ltrim($path, '/');
//             if (!Storage::disk('public')->exists($filePath)) {
//                 abort(404, 'Fail tidak dijumpai dalam storan.');
//             }
//         } elseif ($uuid && $field && class_exists(\App\Models\PP_PPV_04_A\mesyuarat_50_04a::class)) {
//             $application = \App\Models\PP_PPV_04_A\mesyuarat_50_04a::where('uuid', $uuid)->firstOrFail();
//             $filePath = ltrim((string) $application->{$field}, '/');
//             if (!$filePath || !Storage::disk('public')->exists($filePath)) {
//                 abort(404, 'Fail tidak dijumpai dalam storan.');
//             }
//         } else {
//             abort(501, 'Fungsi preview belum diaktifkan (DB belum tersedia).');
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
// }
