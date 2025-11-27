<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PendaftaranVesel_04A\Permohonan;
use App\Models\PendaftaranVesel_04A\PermohonanDokumen;
use Illuminate\Support\Facades\Auth;
use App\Models\PP_PPV_04_A\permohonan_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;

use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselExtraFile;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;



class SemakanUlasan04AController extends Controller
{
    
    public function index()
    {
        // 1. Get the ID for the 'ppv04a-BDN' application type from CodeMaster
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // Handle case where 'ppv04a-BDN' code might not exist (important for robustness)
        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // Return an empty paginated collection to prevent errors on the view
            return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Return empty paginator
        }

        // 2. Build the main query, chaining all filters and eager loads
        // before calling paginate()
        $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus']) // Include 'vessel' and 'applicationStatus' if used in the view
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '101')
            ->orderBy('is_complete', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10); // THIS IS THE ONLY PLACE YOU CALL A TERMINAL METHOD (get() or paginate())

        return view('app.application.PP_PPV_04_A.index2', compact('reviews'));
    }

    // Alias method to support routes that expect index2
    public function index2()
    {
        // Reuse the same logic as index()
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');
        if (is_null($ppv04aTtCodeId)) {
            // Return empty paginator to avoid breaking the view
            $reviews = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.index2', compact('reviews'));
        }

        $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '101')
            ->orderBy('is_complete', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.application.PP_PPV_04_A.index2', compact('reviews'));
    }

//     public function create($id)
//     {
//         $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

//         // $log = ppv04aVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->orderBy('created_at', 'desc')->first();
//         //     $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
//         // ->where('application_id', $application->id)
//         // ->orderBy('created_at', 'desc')
//         // ->get();

//         $logs = \App\Models\ppv04aVesselLog::where('application_id', $applicationId)
//     ->orderBy('created_at', 'desc')
//     ->get()
//     ->toArray();

// dd($logs);

//         $vessels = Vessel::where('id', $application->vessel_id)->first();

//         // Get existing extra files for this application
//         $extraFiles = ppv04aVesselExtraFile::where('application_id', $id)->get();

//         return view('app.application.PP_PPV_04_A.semakanulasan', compact('application', 'vessels', 'logs', 'extraFiles'));
//     }

public function create($id)
{
    // $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
    //     ->findOrFail($id);
    $application = ppv04aVesselApplication::with([
        'user',
        'vessel',
        'applicationStatus',
        'extraFiles',      // ⬅️ eager load
    ])->findOrFail($id);

$extraFiles = $application->extraFiles;

    $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();

    $vessels = Vessel::where('id', $application->vessel_id)->first();

    // $extraFiles = ppv04aVesselExtraFile::where('application_id', $id)->get();

        // $extraFiles = ppv04aVesselExtraFile::where('application_id', $application->id)
        // ->get();

    return view(
        'app.application.PP_PPV_04_A.semakanulasan',
        compact('application', 'vessels', 'logs', 'extraFiles')
    );
}


    // Alias to support route name 'semakan.check'
    public function check($id)
    {
        return $this->create($id);
    }

    public function viewDocument(Request $request)
    {
        $request->validate([
            'uuid'  => 'required|string',
            'field' => 'required|string',
        ]);

        $app = ppv04aVesselApplication::withTrashed()->findOrFail($request->uuid);

        $path = $this->resolveDocumentPath($app, $request->field);
        if (!$path || !\Storage::disk('public')->exists($path)) {
            return abort(404, 'Dokumen tidak dijumpai.');
        }

        $mime = \Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        $content = \Storage::disk('public')->get($path);
        return response($content, 200)->header('Content-Type', $mime);
    }

    public function downloadDocument(Request $request)
    {
        $request->validate([
            'uuid'  => 'required|string',
            'field' => 'required|string',
        ]);

        $app = ppv04aVesselApplication::withTrashed()->findOrFail($request->uuid);
        $path = $this->resolveDocumentPath($app, $request->field);
        if (!$path || !\Storage::disk('public')->exists($path)) {
            return abort(404, 'Dokumen tidak dijumpai.');
        }

        return \Storage::disk('public')->download($path);
    }

    public function viewExtraFile(Request $request)
    {
        $request->validate([
            'path' => 'required|string',
        ]);

        $decodedPath = base64_decode($request->input('path'), true);
        if ($decodedPath === false || !$decodedPath || !Storage::disk('public')->exists($decodedPath)) {
            return abort(404, 'Dokumen tidak dijumpai.');
        }

        $mime = Storage::disk('public')->mimeType($decodedPath) ?: 'application/octet-stream';
        $content = Storage::disk('public')->get($decodedPath);
        return response($content, 200)->header('Content-Type', $mime);
    }

    private function resolveDocumentPath(ppv04aVesselApplication $app, string $requestedField): ?string
    {
        // Support legacy aliases used in the Blade
        $map = [
            'general_arrangement_file' => 'general_arrangement_path',
            'surat_tempahan_file'      => 'appointment_shipyard_letter_path',
        ];
        $field = $map[$requestedField] ?? $requestedField;
        return $app->{$field} ?? null;
    }
    // public function save(Request $request, $id)
    // {
    //     $appId = $id ?? $request->route('id') ?? $request->input('id');
    //     $application = ppv04aVesselApplication::findOrFail($appId);

    //     $validated = $request->validate([
    //         'review_status' => 'required|in:1,0',
    //         'ulasan' => 'nullable|string|max:255',
    //         'additional_files' => 'nullable|array',
    //         'additional_files.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:16384',
    //         'additional_files.*.name' => 'nullable|string|max:255',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         $log = ppv04aVesselLog::updateOrCreate(
    //             [
    //                 'application_id' => $application->id,
    //                 'created_by' => Auth::user()->id,
    //                 'is_active' => 0, // Only one draft per user per application
    //             ],
    //             [
    //                 'application_status_id' => $application->application_status_id,
    //                 'review_flag' => $validated['review_status'],
    //                 'sequence_no' => '101',
    //                 'remarks' => $validated['ulasan'],
    //                 'created_at' => now(),
    //             ]
    //         );

    //         $this->persistAdditionalFiles($application, $request);

    //         DB::commit();
    //         return redirect()->route('permohonan-vesel.semakan-dokumen.index2')->with('success', 'Draf berjaya disimpan!');

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error saving draft: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Ralat berlaku semasa menyimpan draf. Sila cuba lagi.')->withInput();
    //     }
    // }
    
    // public function submit(Request $request, $id)
    // {
    //     // Route param is {id}; fall back to request->id if needed
    //     $appId = $id ?? $request->route('id') ?? $request->input('id');
    //     $application = ppv04aVesselApplication::findOrFail($appId);

    // //         // DEBUG: what is coming from the form?
    // // dd([
    // //     'all'            => $request->all(),
    // //     'review_status'  => $request->input('review_status'),
    // // ]);

    //     $validated = $request->validate([
    //         'review_status' => 'required|in:1,0',
    //         'ulasan' => 'nullable|string|max:255',
    //         'additional_files' => 'nullable|array',
    //         'additional_files.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:16384',
    //         'additional_files.*.name' => 'nullable|string|max:255',
    //     ]);

    //     DB::beginTransaction();
    //     try {
            

    //         $log = ppv04aVesselLog::where([
    //             'application_id' => $application->id,
    //             'is_active' => 0,
    //         ])->first();
            
    //         if ($log) {
    //             $log->update([
    //                 'application_status_id' => $application->application_status_id,
    //                 'review_flag' => $validated['review_status'],
    //                 'remarks' => $validated['ulasan'],
    //                 'sequence_no' => '101',
    //                 'is_active' => 1,
    //                 'created_at' => now(),
    //             ]);
    //         } else {
    //             $log = ppv04aVesselLog::create([
    //                 'application_id' => $application->id,
    //                 'created_by' => Auth::user()->id,
    //                 'is_active' => 1,
    //                 'application_status_id' => $application->application_status_id,
    //                 'review_flag' => $validated['review_status'],
    //                 'remarks' => $validated['ulasan'],
    //                 'sequence_no' => '101',
    //                 'created_at' => now(),
    //             ]);
    //         }

    //         $this->persistAdditionalFiles($application, $request);

    //         if ($validated['review_status'] == '1') {
    //             $nextStepStatus = $this->getCodeMasterStatus('102', 'Semakan Lengkap', 102);

    //             if (!$nextStepStatus) {
    //                 throw new \RuntimeException(
    //                     "CodeMaster entry for code '102' and type 'ppv04a-BDN' not found."
    //                 );
    //             }

    //             $application->update([
    //                 'updated_at' => now(),
    //                 'is_complete' => 1,
    //                 'sequence_no' => '102',
    //                 'status' => 'Semakan Lengkap',
    //                 'application_status_id' => $nextStepStatus->id,
    //             ]);

    //             $log->update([
    //                 'application_status_id' => $nextStepStatus->id,
    //                 'sequence_no' => '102',
    //                 'is_active' => 1,
    //                 'updated_at' => now(),
    //             ]);
    //         } else {
    //             $failStatus = $this->getCodeMasterStatus('132', 'Tidak Lengkap - Semakan Dokumen', 132);

    //             if (!$failStatus) {
    //                 throw new \RuntimeException(
    //                     "CodeMaster entry for code '132' and type 'ppv04a-BDN' not found."
    //                 );
    //             }

    //             $application->update([
    //                 'updated_at' => now(),
    //                 'is_complete' => 0,
    //                 'sequence_no' => '132',
    //                 'status' => 'Tidak Lengkap - Semakan Dokumen',
    //                 'application_status_id' => $failStatus->id,
    //             ]);

    //             $log->update([
    //                 'application_status_id' => $failStatus->id,
    //                 'sequence_no' => '132',
    //                 'is_active' => 1,
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('permohonan-vesel.semakan-dokumen.index2')->with('success', 'Semakan berjaya disimpan!');

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error submitting review: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar semakan. Sila cuba lagi.')->withInput();
    //     }
    // }

public function submit(Request $request, $id)
{
    $appId = $id ?? $request->route('id') ?? $request->input('id');
    $application = ppv04aVesselApplication::findOrFail($appId);

    $validated = $request->validate([
        'review_status' => 'required|in:1,0',
        'ulasan' => 'nullable|string|max:255',
        'additional_files' => 'nullable|array',
        'additional_files.*.file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:16384',
        'additional_files.*.name' => 'nullable|string|max:255',
    ]);

    $reviewStatus = (int) $validated['review_status'];

    DB::beginTransaction();
    try {

        // Find latest unactivated log (draft)
        $log = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'is_active' => 0,
        ])->first();

        // If exist → update, else create new
        if ($log) {
            $log->update([
                'application_status_id' => $application->application_status_id,
                'review_flag' => $reviewStatus,
                'remarks' => $validated['ulasan'],
                'sequence_no' => '101',
                'is_active' => 1,
                'updated_at' => now(),
            ]);
        } else {
            $log = ppv04aVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::id(),
                'is_active' => 1,
                'application_status_id' => $application->application_status_id,
                'review_flag' => $reviewStatus,
                'remarks' => $validated['ulasan'],
                'sequence_no' => '101',
            ]);
        }

        // Save additional files
        $this->persistAdditionalFiles($application, $request);

        // ==========================
        // BRANCH: LENGKAP (102)
        // ==========================
        if ($reviewStatus === 1) {

            $next = $this->getCodeMasterStatus('102', 'Semakan Lengkap', 102);

            if (!$next) {
                throw new \RuntimeException("CodeMaster '102' missing.");
            }

            $application->update([
                'is_complete' => 1,
                'sequence_no' => '102',
                'status' => 'Semakan Lengkap',
                'application_status_id' => $next->id,
                'updated_at' => now(),
            ]);

            $log->update([
                'application_status_id' => $next->id,
                'sequence_no' => '102',
                'updated_at' => now(),
            ]);

        // ==========================
        // BRANCH: TIDAK LENGKAP (132)
        // ==========================
        } else {

            $fail = $this->getCodeMasterStatus('132', 'Tidak Lengkap - Semakan Dokumen', 132);

            if (!$fail) {
                throw new \RuntimeException("CodeMaster '132' missing.");
            }

            $application->update([
                'is_complete' => 0,
                'sequence_no' => '132',
                'status' => 'Tidak Lengkap - Semakan Dokumen',
                'application_status_id' => $fail->id,
                'updated_at' => now(),
            ]);

            $log->update([
                'application_status_id' => $fail->id,
                'sequence_no' => '132',
                'updated_at' => now(),
            ]);
        }

        DB::commit();

        return redirect()
            ->route('permohonan-vesel.semakan-dokumen.index2')
            ->with('success', 'Semakan berjaya disimpan!');

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Submit error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Ralat berlaku.')->withInput();
    }
}





    private function getCodeMasterStatus(string $code, string $name, ?int $order = null): ?CodeMaster
    {
        $status = CodeMaster::where('type', 'ppv04a-BDN')
            ->where('code', $code)
            ->first();

        if (!$status) {
            CodeMaster::seed('ppv04a-BDN', $code, $name, $name, $order);
            $status = CodeMaster::where('type', 'ppv04a-BDN')
                ->where('code', $code)
                ->first();
        }

        return $status;
    }

    private function persistAdditionalFiles(ppv04aVesselApplication $application, Request $request): void
    {
        $fileInputs = $request->file('additional_files', []);
        $dataGroups = $request->input('additional_files', []);

        foreach ($dataGroups as $index => $inputGroup) {
            /** @var UploadedFile|null $uploaded */
            $uploaded = Arr::get($fileInputs, "$index.file");
            if (!($uploaded instanceof UploadedFile) || !$uploaded->isValid()) {
                continue;
            }

            $filePath = $uploaded->store('additional_files', 'public');
            $fileName = trim((string) ($inputGroup['name'] ?? ''));
            if ($fileName === '') {
                $fileName = $uploaded->getClientOriginalName();
            }

            ppv04aVesselExtraFile::create([
                'application_id' => $application->id,
                'file_path' => $filePath,
                'file_name' => $fileName,
            ]);
        }
    }
}
    
    
    
    
    
    
    /**
     * Migration notes (render-safe):
     * - Core table: permohonan_04a with columns typically used here:
     *   uuid, user_id, vessel_id, application_type_id, sequence_no, status,
     *   general_arrangement_file, surat_tempahan_file, cadangan_limbungan,
     *   semakan_kcspt, ulasan_kcspt, status_permohonan (optional), is_complete (optional).
     * - Optional: relations user() and vessel() on permohonan_04a for eager loading.
     * - Optional: CodeMaster rows for type 'ZONC-BDN' (APPLICATION_TYPE) to enable filtering.
     * - This controller avoids hard dependencies on external MPPI_* models and
     *   uses safe fallbacks so the page can render during migration.
     */
    /**
     * INDEX (Miza-style, kept as your index2 route):
     * - Filters to application_type_id = codeId('ZONC-BDN','APPLICATION_TYPE')
     * - Eager-loads user and vessel
     * - Paginate(10)
     * - Provides $reviews for blade (matches Miza table variable)
     * - Also provides $distinctStatuses if you want filter chips later
     */
//     public function index2()
//     {
//         $typeId = $this->codeId('ZONC-BDN', 'APPLICATION_TYPE');

//         $query = permohonan_04a::with(['user', 'vessel'])
//             ->when($typeId, fn($q) => $q->where('application_type_id', $typeId))
//             // ->where('sequence_no', '101') // uncomment if you only want pending checks
//             ->orderBy('is_complete', 'asc')
//             ->orderBy('created_at', 'desc');

//         $distinctStatuses = (clone $query)->select('status')->distinct()->pluck('status');
//         $reviews = $query->paginate(10);

//         return view('app.application.PP_PPV_04_A.index2', compact('reviews', 'distinctStatuses'));
//     }

//     /**
//      * SHOW one application for review (Miza-style "create" page)
//      * Route: permohonan-vesel.semakan.check (kept)
//      * Accepts either numeric id OR uuid string for robustness.
//      */
//     public function check($id)
//     {
//         $application = $this->findAppByIdOrUuid($id, ['user', 'vessel']);

//         // If you have a log table, we pull latest
//         $log = class_exists(\App\Models\Module_Log_04a::class)
//             ? \App\Models\Module_Log_04a::where('application_uuid', $application->uuid)
//                 ->orderBy('created_at', 'desc')
//                 ->first()
//             : null;

//         $extraFiles = []; // plug in if you’ve a separate extra files table

//         return view('app.application.PP_PPV_04_A.semakanulasan', compact('application', 'log', 'extraFiles'));
//     }

//     /**
//      * SUBMIT (Miza-like):
//      * - action = simpan → save draft fields only
//      * - action = hantar → bump to 102 "Semakan Lengkap" + "Selesai Semakan"
//      * - Leaves routes untouched
//      */
//     public function submit(Request $request, $id)
// {
//     $validated = $request->validate([
//         'semakan_kcspt' => ['required', Rule::in(['Lengkap', 'Tidak Lengkap'])],
//         'ulasan_kcspt'  => [
//             Rule::requiredIf($request->input('semakan_kcspt') === 'Tidak Lengkap'),
//             'nullable', 'string', 'max:255',
//         ],
//         'action'        => ['required', 'in:simpan,hantar'],
//     ]);

//     $application = $this->findAppByIdOrUuid($id);

//     // Save fields (works for both simpan & hantar)
//     $application->semakan_kcspt = $validated['semakan_kcspt'];
//     $application->ulasan_kcspt  = $validated['ulasan_kcspt'] ?? null;

//     // Draft save
//     if ($validated['action'] === 'simpan') {
//         $application->save();

//         $tab = $request->input('active_tab', 'status-semakan');
//         return redirect()
//             ->route('permohonan-vesel.semakan.check', $application->uuid)
//             ->with('active_tab', $tab)
//             ->with('success', 'Draf berjaya disimpan.');
//     }

//     // Finalize (hantar) -> bump to 102 (Semakan Lengkap)
//     $typeId = $this->codeId('ZONC-BDN', 'APPLICATION_TYPE');

//     DB::beginTransaction();
//     try {
//         if ($typeId && empty($application->application_type_id)) {
//             $application->application_type_id = $typeId;
//         }

//         // Required
//         $application->sequence_no = '102';
//         $application->status      = 'Semakan Lengkap';

//         // Optional columns (skip safely if missing)
//         if (Schema::hasColumn('permohonan_04a', 'status_permohonan')) {
//             $application->status_permohonan = 'Selesai Semakan';
//         }
//         if (Schema::hasColumn('permohonan_04a', 'is_complete')) {
//             $application->is_complete = 1;
//         }

//         $application->save();

//         // Log transition (never fail main flow)
//         if (class_exists(\App\Models\Module_Log_04a::class)) {
//             try {
//                 \App\Models\Module_Log_04a::create([
//                     'application_uuid' => $application->uuid,
//                     'sequence_no'      => '102',
//                     'status'           => 'Semakan Lengkap',
//                     'remarks'          => $validated['ulasan_kcspt'] ?? null,
//                     'created_by'       => Auth::id(),
//                 ]);
//             } catch (\Throwable $logErr) {
//                 Log::warning('Module_Log_04a write failed: '.$logErr->getMessage());
//             }
//         }

//         DB::commit();

//           $routeName = 'permohonan-vesel.semakan.index2';
//         if (Route::has($routeName)) {
//             return redirect()->route($routeName)
//                 ->with('success', 'Semakan berjaya dihantar. Status dikemas kini ke 102 (Semakan Lengkap).');
//         }
//         return redirect('/permohonan-vesel/semakan')
//             ->with('success', 'Semakan berjaya dihantar. Status dikemas kini ke 102 (Semakan Lengkap).');

//     } catch (\Throwable $e) {
//         DB::rollBack();
//         \Log::error('SemakanUlasan04AController@submit finalize error: '.$e->getMessage());
//         return back()
//             ->withErrors(['msg' => 'Ralat semasa menghantar semakan.'])
//             ->withInput();
//     }
// }

//     /* ---------------- FILE STREAMING (unchanged, but tightened) ---------------- */

//     public function previewFile(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = false
//         );
//     }

//     public function viewDocument(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = false
//         );
//     }

//     public function downloadDocument(Request $request)
//     {
//         $request->validate([
//             'uuid' => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = true
//         );
//     }

//     public function saveDraft(Request $request)
//     {
//         return response()->json(['success' => true, 'message' => 'Draf berjaya disimpan (placeholder).']);
//     }

//     /* ------------------------------- HELPERS -------------------------------- */

//     private function codeId(string $code, ?string $type = null): ?int
//     {
//         $q = CodeMaster::query()->where('code', $code);
//         if ($type) {
//             $q->where('type', $type);
//         }

//         $id = $q->value('id');              // string|null from DB
//         return $id !== null ? (int) $id : null;
//     }

//     /**
//      * Accept numeric {id} OR UUID in the same {id} route param (your route kept).
//      */
//     private function findAppByIdOrUuid($idOrUuid, array $with = [])
//     {
//         $with = is_array($with) ? $with : [];
//         $q = permohonan_04a::with($with);

//         // Try uuid first (your PK is uuid), but handle numeric id gracefully
//         $app = $q->where('uuid', $idOrUuid)->first();
//         if ($app)
//             return $app;

//         if (is_numeric($idOrUuid)) {
//             $app = permohonan_04a::with($with)->where('id', $idOrUuid)->first();
//             if ($app)
//                 return $app;
//         }

//         abort(404, 'Permohonan tidak ditemui.');
//     }

//     private function resolvePublicPath(permohonan_04a $application, string $field): string
//     {
//         if (!array_key_exists($field, $application->getAttributes())) {
//             abort(400, 'Medan fail tidak sah.');
//         }

//         $raw = (string) $application->{$field};
//         $path = ltrim($raw, '/');

//         if ($path === '' || !Storage::disk('public')->exists($path)) {
//             abort(404, 'Fail tidak dijumpai dalam storan.');
//         }
//         return $path;
//     }

//     private function streamFromDisk(string $path, bool $download = false): StreamedResponse
//     {
//         $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
//         $name = basename($path);
//         $headers = [
//             'Content-Type' => $mime,
//             'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="' . $name . '"',
//         ];

//         if (ob_get_level())
//             @ob_end_clean();

//         return new StreamedResponse(function () use ($path) {
//             $stream = Storage::disk('public')->readStream($path);
//             while (!feof($stream)) {
//                 echo fread($stream, 1024 * 1024);
//                 flush();
//             }
//             fclose($stream);
//         }, 200, $headers);
//     }
// }

// class SemakanUlasan04AController extends Controller
// {

//     public function index2()
//     {
//         $applications = permohonan_04a::latest()->get();

//         return view('app.application.PP_PPV_04_A.index2', compact('applications'));
//     }


//     public function check($id)
//     {
//         $application = permohonan_04a::findOrFail($id);

//         return view('app.application.PP_PPV_04_A.semakanulasan', compact('application'));
//     }


//     public function previewFile(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = false
//         );
//     }


//     public function viewDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = false
//         );
//     }


//     public function downloadDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             $download = true
//         );
//     }

//     public function submit(Request $request, $id)
//     {
//         $request->validate([
//             'semakan_kcspt' => 'nullable|string',
//             'ulasan_kcspt'  => 'nullable|string|max:255',
//             'action'        => 'required|string|in:simpan,hantar', // ensure explicit action like Miza
//         ]);

//         $application = permohonan_04a::findOrFail($id);

//         $application->semakan_kcspt = $request->input('semakan_kcspt');
//         $application->ulasan_kcspt  = $request->input('ulasan_kcspt');
//         $application->save();


//     if ($request->action === 'simpan') {
//         // default back to status-semakan if nothing sent
//         $tab = $request->input('active_tab', 'status-semakan');

//         return redirect()
//             ->route('permohonan-vesel.semakan.check', $id)
//             ->with('active_tab', $tab)
//             ->with('success', 'Draf berjaya disimpan.');
//     }

//     // action === 'hantar'
//     return redirect()
//         ->route('permohonan-vesel.semakan.index2')
//         ->with('success', 'Permohonan berjaya dihantar.');
// }

//     public function saveDraft(Request $request)
//     {
//         return response()->json(['success' => true, 'message' => 'Draf berjaya disimpan (placeholder).']);
//     }

//     private function resolvePublicPath(permohonan_04a $application, string $field): string
//     {
//         if (!property_exists($application, $field) && !\array_key_exists($field, $application->getAttributes())) {
//             abort(400, 'Medan fail tidak sah.');
//         }

//         $raw = (string) $application->{$field};
//         $path = ltrim($raw, '/');

//         if ($path === '' || !Storage::disk('public')->exists($path)) {
//             abort(404, 'Fail tidak dijumpai dalam storan.');
//         }

//         return $path;
//     }

//     private function streamFromDisk(string $path, bool $download = false): StreamedResponse
//     {
//         $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
//         $name = basename($path);

//         $headers = [
//             'Content-Type'        => $mime,
//             'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="' . $name . '"',
//         ];

//         // Clean output buffer if any (Miza template avoids corrupt PDFs)
//         if (ob_get_level()) {
//             @ob_end_clean();
//         }

//         return new StreamedResponse(function () use ($path) {
//             $stream = Storage::disk('public')->readStream($path);
//             while (!feof($stream)) {
//                 echo fread($stream, 1024 * 1024);
//                 flush();
//             }
//             fclose($stream);
//         }, 200, $headers);
//     }
// }
