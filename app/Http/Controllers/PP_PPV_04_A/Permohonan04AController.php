<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use App\Models\Vessel;
use App\Models\User;
use App\Models\ProfileUser;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\PP_PPV_04_A\Module_Log_04a;
use App\Models\PP_PPV_04_A\Module_Archive_04a;
use App\Models\PP_PPV_04_A\Module_ExtraFile_04a;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use Illuminate\Support\Facades\DB;
use App\Models\PP_PPV_04_A\permohonan_04a;
use Faker\Factory as Faker;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;

class Permohonan04AController extends Controller
{

    public function index()
    {

        // 1. Get the ID of the 'ppv04a-BDN' code from CodeMaster
        // Use value('id') to get just the ID, and first() for a single record.
        // Handle case where 'ppv04a-BDN' code might not exist.
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        // If the CodeMaster entry doesn't exist, return an empty paginated collection
        // or handle the error as appropriate for your application.
        if (is_null($ppv04aTtCodeId)) {
            // Log::error("Code 'ppv04a-BDN' not found in CodeMaster table."); // Example for logging
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10); // Returns an empty paginated collection
            $statuses = collect(); // Returns an empty collection for statuses
            // return view('app.mppiVessel.TT.pemohon.1_permohonan.index', compact('applications', 'statuses'));
            return view('app.application.PP_PPV_04_A.index1', compact('applications', 'statuses'));
        }

        // 2. Build the main query for applications
        $applicationsQuery = ppv04aVesselApplication::with(['user'])
            // Filter by the correct foreign key linking to CodeMaster (e.g., 'application_type_id')
            ->where('application_type_id', $ppv04aTtCodeId)
            ->orderBy('created_at', 'desc');

        // 3. Conditionally filter by authenticated user (if it's a "pemohon" view)
        // If this is an admin view showing ALL applications of this type, remove this block.
        $userId = Auth::id();
        // if ($userId) {
        // $applicationsQuery->where('user_id', $userId);
        // }

        // 4. Apply pagination to the filtered and eager-loaded query
        $applications = $applicationsQuery->paginate(10);

        // 5. Get distinct statuses (consider if you need statuses for only ppv04a-BDN applications or all)
        // If statuses are relevant only to 'ppv04a-BDN' applications:
        $statuses = ppv04aVesselApplication::where('application_type_id', $ppv04aTtCodeId)
            ->select('status')
            ->distinct()
            ->pluck('status');

        // If you need statuses from ALL applications, regardless of type, then:
        // $statuses = ppv04aVesselApplication::select('status')->distinct()->pluck('status');


        return view('app.application.PP_PPV_04_A.index1', compact('applications', 'statuses'));
    }

    // public function register(?string $applicationId = null)
    // {
    //     $user = Auth::user();
    //     // Get current user ID from Auth (default User model)
    //     $authUserId = Auth::id();
    //     // Assuming 'profile_user_id' is referenced in User or you have a way to link them
    //     $profileUser = ProfileUsers::where('user_id', $authUserId)->first();
    //     // Now use Eloquent relationship
    //     $vessels = $profileUser?->vessels ?? collect();
    //     // Fallback: if user has no linked vessels, show a small list so the form remains usable
    //     if ($vessels->isEmpty()) {
    //         $vessels = Vessel::orderBy('created_at', 'desc')->take(10)->get();
    //     }
    //     $managedVessels = $profileUser?->managedVessels ?? collect(); // Only managed and verified
    //     $shipyardProposals = [
    //         (object) ['value' => 'Rembau', 'label' => 'Rembau'],
    //         (object) ['value' => 'Putrajaya', 'label' => 'Putrajaya'],
    //     ];
    //     $application = null;
    //     $reviewLogs = collect();
    //     if ($applicationId) {
    //         $application = ppv04aVesselApplication::with('vessel')
    //             ->where('id', $applicationId)
    //             ->where('user_id', $authUserId)
    //             ->first();
    //         if (!$application) {
    //             abort(404);
    //         }
    //         $reviewLogs = ppv04aVesselLog::where('application_id', $application->id)
    //             ->whereIn('sequence_no', ['132', '133'])
    //             ->where('is_active', 1)
    //             ->orderByDesc('created_at')
    //             ->get()
    //             ->unique('sequence_no')
    //             ->keyBy('sequence_no');
    //     }
    //     return view('app.application.PP_PPV_04_A.permohonanvesel', compact(
    //         'user',
    //         'vessels',
    //         'shipyardProposals',
    //         'managedVessels',
    //         'application',
    //         'reviewLogs',
    //     ));
    // }

    public function register(?string $applicationId = null)
{
    $user = Auth::user();
    $authUserId = Auth::id();

    // If you still need profile info for other parts of the page, keep this:
    $profileUser   = ProfileUsers::where('user_id', $authUserId)->first();
    $managedVessels = $profileUser?->managedVessels ?? collect();

    // 🔹 1) Make Zon C use the SAME vessel source as Zon A/B
    $vessels = Vessel::where('is_active', true)->get();

    // 🔹 2) Make shipyards match Zon A/B (or whatever list you want)
    $shipyardProposals = collect([
        (object)['value' => 'Klang',         'label' => 'Klang'],
        (object)['value' => 'Putrajaya',     'label' => 'Putrajaya'],
        (object)['value' => 'Kuala Berang',  'label' => 'Kuala Berang'],
    ]);

    // 🔹 3) Existing application logic stays the same
    $application = null;
    $reviewLogs  = collect();

    if ($applicationId) {
        $application = ppv04aVesselApplication::with('vessel')
            ->where('id', $applicationId)
            ->where('user_id', $authUserId)
            ->first();

        if (!$application) {
            abort(404);
        }

        $reviewLogs = ppv04aVesselLog::where('application_id', $application->id)
            ->whereIn('sequence_no', ['132', '133'])
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->get()
            ->unique('sequence_no')
            ->keyBy('sequence_no');
    }

    return view('app.application.PP_PPV_04_A.permohonanvesel', compact(
        'user',
        'vessels',
        'shipyardProposals',
        'managedVessels',
        'application',
        'reviewLogs',
    ));
}


    public function store(Request $request)
    {

        

        $user = Auth::user();
        $authUserId = Auth::id();

        $profileUser = ProfileUsers::where('user_id', $authUserId)->first();
        // You don't actually need $vessels = $profileUser->vessels; here for ref_no,
        // as you're using $selectedVessel, but it's not hurting anything.

        // 1. Validate the input
        $validated = $request->validate([
            'application_id' => 'nullable|exists:ppv04a_vessel_application,id',
            'geran_vesel_file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'surat_jual_beli_file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
            'vessel_id' => 'required|exists:vessels,id',
            // Frontend auto-fills this from the selected vessel; fallback server-side if missing
            'kelulusan_no' => 'nullable|string',
            'shipyard_proposal' => 'required',
        ]);


        // Get the specific Vessel model that was selected
        $selectedVessel = Vessel::find($validated['vessel_id']);

        if (!$selectedVessel) {
            // This should ideally not happen due to the 'exists' validation rule
            return redirect()->back()->with('error', 'Vesel yang dipilih tidak sah.');
        }

        // // If kelulusan_no not provided, fallback from selected vessel
        // if (empty($validated['kelulusan_no'])) {
        //     $fallbackKel = $selectedVessel->kelulusan_no ?? $selectedVessel->approval_no ?? null;
        //     if ($fallbackKel) {
        //         $validated['kelulusan_no'] = $fallbackKel;
        //     } else {
        //         return back()->withErrors(['kelulusan_no' => 'Nombor Kelulusan Perolehan tidak dijumpai untuk vesel dipilih.'])->withInput();
        //     }
        // }
        if (empty($validated['kelulusan_no'])) {
            $fallbackKel = $selectedVessel->approval_no ?? null;

            if ($fallbackKel) {
                $validated['kelulusan_no'] = $fallbackKel;
            } else {
                return back()->withErrors([
                    'kelulusan_no' => 'Nombor Kelulusan Perolehan tidak dijumpai untuk vesel dipilih.'
                ])->withInput();
            }
        }



        // 2. Handle file uploads
        $files = [
            'general_arrangement_path' => 'geran_vesel_file',
            'appointment_shipyard_letter_path' => 'surat_jual_beli_file',
        ];
        $filePaths = [];

        foreach ($files as $dbField => $formField) {
            if ($request->hasFile($formField)) {
                $filePaths[$dbField] = $request->file($formField)->store('permohonan_documents', 'public');
            }
        }

        // 3. Resolve required CodeMaster IDs via DB (avoid model casts on id)
        $appTypeId = DB::table('code_masters')->where('code', 'ppv04a-BDN')->value('id');
        $status101Id = DB::table('code_masters')->where('type', 'ppv04a-BDN')->where('code', '101')->value('id');
        if (!$appTypeId || !$status101Id) {
            return back()->with('error', 'Kod CodeMaster ppv04a-BDN/101 tidak dijumpai. Sila jalankan seeder CodeMaster.');
        }
        $vesselNoForRef = $selectedVessel->no_pendaftaran ?? $selectedVessel->vessel_no ?? 'VESSEL';
        $applicationData = [
            'application_type_id' => $appTypeId,
            'application_status_id' => $status101Id,
            'vessel_id' => $validated['vessel_id'],
            'approval_no' => $validated['kelulusan_no'],
            'updated_by' => $authUserId,
            'sequence_no' => 101,
            'status' => 'Permohonan Diterima',
            'shipyard' => $validated['shipyard_proposal'],
            'is_appeal' => false,
            'is_approved' => false,
            'is_active' => true,
        ];

        foreach ($filePaths as $dbField => $path) {
            if ($path ?? false) {
                $applicationData[$dbField] = $path;
            }
        }

        if (!empty($validated['application_id'])) {
            $application = ppv04aVesselApplication::where('id', $validated['application_id'])
                ->where('user_id', $authUserId)
                ->firstOrFail();

            foreach ($filePaths as $dbField => $path) {
                if ($path ?? false) {
                    $previous = $application->getOriginal($dbField);
                    if ($previous) {
                        Storage::disk('public')->delete($previous);
                    }
                }
            }

            $application->fill($applicationData);
            $application->save();
        } else {
            $applicationData = array_merge($applicationData, [
                'user_id' => $authUserId,
                'created_by' => $authUserId,
                'ref_no' => "PRK.ML.{$vesselNoForRef}",
            ]);

            $application = ppv04aVesselApplication::create($applicationData);
        }

        // Redirect to index with success flash
        return redirect()->route('permohonan-vesel.permohonan.index')->with('success', 'Permohonan berjaya dihantar!');
    }
}




/** Resolve CodeMaster UUID by code (and optional type) */
//     private function codeId(string $code, ?string $type = null): ?string
//     {
//         $q = CodeMaster::where('code', $code);
//         if ($type)
//             $q->where('type', $type);
//         return $q->value('id');
//     }

//     /** Next sequence for shared module logs for this record */
//     private function nextSeq(string $uuid): int
//     {
//         return (int) (Module_Log_04a::where('table_name', permohonan_04a::MODULE_TABLE)
//             ->where('record_id', $uuid)
//             ->max('sequence_no') ?? 0) + 1;
//     }

//     public function index()
//     {
//         $typeId = $this->codeId('ZONC-BDN'); // 👈 switch to ZONC-BDN

//         // Fallback during migration: if CodeMaster not seeded yet, render empty lists
//         if (is_null($typeId)) {
//             $applications = permohonan_04a::whereRaw('0=1')->paginate(10);
//             $statuses = collect();
//             return view('app.application.PP_PPV_04_A.index1', compact('applications', 'statuses'));
//         }

//         $applications = permohonan_04a::with('user')           // keep like Miza
//             ->when($typeId, fn($q) => $q->where('application_type_id', $typeId))
//             ->latest()
//             ->paginate(10);

//         $statuses = permohonan_04a::when($typeId, fn($q) => $q->where('application_type_id', $typeId))
//             ->select('status')
//             ->distinct()
//             ->pluck('status');

//         return view('app.application.PP_PPV_04_A.index1', compact('applications', 'statuses'));
//     }

//     public function register(Request $request)
//     {
//         $request->validate([
//             'jenis_permohonan' => 'required|string|in:Bina Baru Dalam Negara,Terpakai Tempatan',
//         ]);

//         // Resolve codes with safe fallbacks during early migration
//         $typeId = $this->codeId('ZONC-BDN');
//         $status101 = $this->codeId('101', 'ZONC-BDN');

//         $app = permohonan_04a::create([
//             'uuid' => (string) Str::uuid(),
//             'user_id' => (string) Auth::id(),
//             'no_rujukan' => 'VSL-' . now()->format('Y') . '-' . Str::upper(Str::random(4)),
//             'status_permohonan' => 'Dalam Proses',
//             'jenis_permohonan' => $request->jenis_permohonan,
//             'tarikh_permohonan' => now(),
//             'is_active' => 1,
//             'created_by' => (string) Auth::id(),
//             'updated_by' => (string) Auth::id(),

//             // 👇 seed like Miza but for ZONC-BDN
//             'application_type_id' => $typeId,
//             'application_status_id' => $status101,
//             'sequence_no' => '101',
//             'status' => 'Permohonan Diterima',
//         ]);

//         Module_Log_04a::create([
//             'table_name' => permohonan_04a::MODULE_TABLE,
//             'record_id' => $app->uuid,
//             'status_id' => $status101,
//             'sequence_no' => 101,
//             'remarks' => 'Permohonan diwujudkan',
//             'created_by' => (string) Auth::id(),
//             'review_flag' => false,
//             'support_flag' => false,
//             'decision_flag' => false,
//             'confirmation_flag' => false,
//         ]);

//         return redirect()->route('permohonan-vesel.permohonan.edit', $app->uuid)
//             ->with('success', 'Draf permohonan diwujudkan.');
//     }

//     public function edit(string $uuid)
//     {
//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();

//         $authId = Auth::id();
//         $profile = ProfileUsers::where('user_id', $authId)->first();

//         $ownedVessels = $profile ? $profile->ownedVessels : collect();
//         $managedVessels = $profile ? $profile->managedVessels : collect();
//         // Provide a unified $vessels list for the blade; fallback to empty collection
//         $vessels = $ownedVessels->isNotEmpty() ? $ownedVessels : ($managedVessels->isNotEmpty() ? $managedVessels : collect());
//         // $profile = ProfileUsers::where('user_id', $authId)->first();

//         // $ownedVessels = $profile ? $profile->vessels : collect();
//         // $managedVessels = $profile ? $profile->managedVessels : collect();

//         $shipyardProposals = CodeMaster::where('type', 'SHIPYARD')
//             ->orderBy('name')->get(['code', 'name']);
//         if ($shipyardProposals->isEmpty()) {
//             $shipyardProposals = collect([
//                 (object) ['code' => 'LIM01', 'name' => 'Limbungan ABC'],
//                 (object) ['code' => 'LIM02', 'name' => 'Limbungan XYZ'],
//             ]);
//         }

//         return view('app.application.PP_PPV_04_A.permohonanvesel', compact(
//             'application',
//             'ownedVessels',
//             'managedVessels',
//             'shipyardProposals',
//             'vessels'
//         ));
//     }

//     public function store(Request $request)
//     {
//         $v = $request->validate([
//             'uuid' => 'required|exists:permohonan_04a,uuid',
//             'no_kelulusan_perolehan' => 'required|string|max:255',
//             'cadangan_limbungan' => 'required|string|max:255',          // 👈 your field
//             'general_arrangement_file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
//             'surat_tempahan_file' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:20480',
//             'vessel_id' => 'nullable|exists:vessels,id',
//             // 'ulasan_kcspt' => 'nullable|string|max:255'               // if you show this in the form
//         ]);

//         $app = permohonan_04a::where('uuid', $v['uuid'])->firstOrFail();

//         // Files -> public disk (require `php artisan storage:link`)
//         $gaPath = $request->file('general_arrangement_file')->store('permohonan_04a', 'public');
//         $suratPath = $request->file('surat_tempahan_file')->store('permohonan_04a', 'public');

//         // Update core fields
//         $app->fill([
//             'no_kelulusan_perolehan' => $v['no_kelulusan_perolehan'],
//             'cadangan_limbungan' => $v['cadangan_limbungan'],
//             'general_arrangement_file' => $gaPath,
//             'surat_tempahan_file' => $suratPath,
//             'updated_by' => (string) Auth::id(),
//         ]);

//         if (!empty($v['vessel_id'])) {
//             $app->vessel_id = $v['vessel_id'];
//             // (Optional) compute a ref_no if you want the same Miza flavor:
//             // $vessel = Vessel::find($v['vessel_id']);
//             // if ($vessel && $vessel->no_pendaftaran) {
//             //     $app->no_rujukan = "PRK.ML.{$vessel->no_pendaftaran}";
//             // }
//         }

//         // Move sequence/status like Miza but under ZONC-BDN
//         $app->application_type_id = $app->application_type_id ?: $this->codeId('ZONC-BDN');
//         $app->application_status_id = $this->codeId('102', 'ZONC-BDN') ?: $app->application_status_id;
//         $app->sequence_no = '102';
//         $app->status_permohonan = 'Selesai Semakan';
//         $app->status = 'Semakan Lengkap';

//         $app->save();

//         // Log this step
//         Module_Log_04a::create([
//             'table_name' => permohonan_04a::MODULE_TABLE,
//             'record_id' => $app->uuid,
//             'status_id' => $this->codeId('102', 'ZONC-BDN'),
//             'sequence_no' => $this->nextSeq($app->uuid),
//             'remarks' => 'Semakan & dokumen dimuat naik',
//             'review_flag' => true,
//             'actor_role' => 'kcspt',
//             'semakan_value' => 'Lengkap',
//             'ulasan' => $request->input('ulasan_kcspt'),
//             'created_by' => (string) Auth::id(),
//         ]);

//         // Optional: stash files to extra-files table
//         Module_ExtraFile_04a::create([
//             'table_name' => permohonan_04a::MODULE_TABLE,
//             'record_id' => $app->uuid,
//             'file_path' => $gaPath,
//             'file_name' => basename($gaPath),
//             'created_by' => (string) Auth::id(),
//         ]);
//         Module_ExtraFile_04a::create([
//             'table_name' => permohonan_04a::MODULE_TABLE,
//             'record_id' => $app->uuid,
//             'file_path' => $suratPath,
//             'file_name' => basename($suratPath),
//             'created_by' => (string) Auth::id(),
//         ]);

//         return redirect()->route('permohonan-vesel.permohonan.index')
//             ->with('success', 'Permohonan berjaya dihantar.');
//     }

//     public function previewFile(Request $request)
//     {
//         $uuid = $request->query('uuid');
//         $field = $request->query('field');

//         if (!$uuid || !$field) {
//             abort(400, 'Parameter tidak lengkap.');
//         }

//         $application = permohonan_04a::where('uuid', $uuid)->firstOrFail();
//         $filePath = ltrim($application->{$field}, '/');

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

//         if (ob_get_level())
//             ob_end_clean();
//         return $response;
//     }
// }
