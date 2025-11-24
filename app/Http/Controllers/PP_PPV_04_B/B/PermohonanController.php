<?php
namespace App\Http\Controllers\PP_PPV_04_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Permohonan;
use App\Models\permohonan_data;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Contracts\Filesystem\Filesystem;
use App\Models\Vessel;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

use App\Models\PP_PPV_04_B\Ppv04b;
use App\Models\PP_PPV_04_B\ppv04b_supporting_doc;
use App\Models\PP_PPV_04_B\ppv04b_supporting_doc_attachment;
use App\Models\PP_PPV_04_B\ppv04b_apply_date;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateTwo;
use App\Models\PP_PPV_04_B\Ppv04bCheckGaDocument;
use App\Models\PP_PPV_04_B\Ppv04bApplyDateLpi;
use App\Models\PP_PPV_04_B\ppv04b_agree_vessel_number;
use App\Models\PP_PPV_04_B\Ppv04bCheckDocumentOne;
use App\Models\PP_PPV_04_B\ppv04b_check_document;

class PermohonanController extends Controller
{

    protected $applicationType = 'PP-PPV-04-B';

    protected $positiveFeedback = [];

    protected $negativeFeedback = [];

    protected $draftFeedback = [];

    protected $appealFeedback = [];

    public function index()
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();
        // $user = auth()->user();

        // // Safe role name lookup without using a relationship
        // $roleName = DB::table('roles as r')
        //     ->join('user_role as ur', 'ur.role_id', '=', 'r.id')
        //     ->where('ur.user_id', $user->id)
        //     ->value('name');

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

        // (Optional) keep seeding elsewhere; it’s not needed for filtering anymore.

        // ✅ pull ALL status ids for type 'ppv04b-TT' (no code whitelist)
        $statusIds = CodeMaster::where('type', 'ppv04b-TT')
            ->pluck('id')
            ->filter()
            ->values();

        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType) // e.g. 'PP-PPV-04-B'
                ->value('id');

        $applications = collect();

        if ($applicationTypeId) {
            $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'noPin'])
                ->where('application_type_cm_id', $applicationTypeId)
                // ->where('user_id', $user->id)
                ->when($statusIds->isNotEmpty(), function ($q) use ($statusIds) {
                    $q->whereIn('application_status_cm_id', $statusIds); // ✅ now includes 201..238, 299, etc.
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_04_B.B.Pemohon.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));
    }

    public function displayData(Request $request, ?string $statusCode = null)
    {
        $user = auth()->user();

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);
        $applicationTypeId = optional($applicationType)->id
            ?? CodeMaster::where('type', 'application_type')
                ->where('code', $this->applicationType)
                ->value('id');

        // ✅ Pull current statuses from DB (no hard-coded whitelist)
        $allStatusRecords = CodeMaster::where('type', 'ppv04b-TT')->get()->keyBy('code');

        if ($statusCode && $allStatusRecords->has($statusCode)) {
            $requestedCodes = [$statusCode];
        } else {
            $requestedCodes = (array) $request->input('status_codes', $allStatusRecords->keys()->all());
            $requestedCodes = array_values(array_intersect($requestedCodes, $allStatusRecords->keys()->all()));

            if (empty($requestedCodes)) {
                $requestedCodes = $allStatusRecords->keys()->all();
            }
        }

        // Slice to the selected status records
        $statusRecords = $allStatusRecords->only($requestedCodes);

        $applications = collect();
        if ($applicationTypeId) {
            $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'user', 'vessel', 'noPin'])
                ->where('application_type_cm_id', $applicationTypeId)
                ->where('user_id', $user->id)
                ->when($statusRecords->isNotEmpty(), function ($q) use ($statusRecords) {
                    $q->whereIn('application_status_cm_id', $statusRecords->pluck('id'));
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        $payload = $applications->map(function ($row) {
            $status = optional($row->applicationStatus);
            return [
                'id' => $row->id,
                'reference_no' => $row->reference_no
                    ?? $row->no_rujukan
                    ?? optional($row->fetchPin)->pin
                    ?? '-',
                'vessel_no' => optional($row->vessel)->registration_no
                    ?? optional($row->vessel)->no
                    ?? optional($row->vessel)->registrationNo
                    ?? '-',
                'zone' => optional($row->vessel)->zone ?? '-',
                'application' => optional($row->applicationType)->name
                    ?? optional($row->applicationType)->name_ms
                    ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)',
                'submitted_at' => optional($row->created_at)?->format('Y-m-d'),
                'status' => [
                    'code' => $status->code ?? null,
                    'label' => $status->name_ms
                        ?? $status->name
                        ?? $row->status
                        ?? '-',
                ],
                'pin' => optional($row->noPin)->pin_code,
            ];
        })->values();

        return response()->json([
            'status_codes' => array_values($requestedCodes),   // ✅ echo back what we actually used
            'applications' => $payload,
        ]);
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $negativeStatusCodes = ['239', '240'];
        $semakanRemarks = null;
        $supportRemarks = null;
        $negativeStatusCode = null;

        $applicationId = (string) $request->query('application', '');

        $negativeApplication = null;
        if ($applicationId !== '') {
            $negativeApplication = Ppv04b::with('applicationStatus')
                ->where('user_id', $user->id)
                ->where('application_type_cm_id', $applicationTypeId)
                ->whereKey($applicationId)
                ->first();
        }

        if ($negativeApplication) {
            $negativeStatusCode = optional($negativeApplication->applicationStatus)->code;

            if (in_array($negativeStatusCode, $negativeStatusCodes, true)) {
                $documentReview = ppv04b_check_document::where('ppv04b_id', $negativeApplication->getKey())->first();

                if ($negativeStatusCode === '239') {
                    $semakanRemarks = trim((string) optional($documentReview)->remarks);
                }

                if ($negativeStatusCode === '240') {
                    $supportRemarks = trim((string) optional($documentReview)->support_remarks);
                }
            }
        }

        $shouldShowSemakanRemarks = filled($semakanRemarks);
        $shouldShowSupportRemarks = filled($supportRemarks);

        // 🔹 NEW: vessels for dropdown
        if ($negativeApplication && $negativeApplication->vessel) {
            // only show the vessel from the negative application
            $vessels = collect([$negativeApplication->vessel]);
        } else {
            // or show all active vessels for this user / all users
            $vessels = Vessel::where('is_active', true)
                ->where('user_id', $user->id) // remove this if you want all vessels
                ->get();
        }

        return view('app.application.PP_PPV_04_B.B.Pemohon.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'semakanRemarks',
            'supportRemarks',
            'shouldShowSemakanRemarks',
            'shouldShowSupportRemarks',
            'negativeStatusCode',
            'negativeApplication'
        ));
    }

    public function applyDate(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = (string) ($request->query('ppv04b')
            ?? $request->query('application')
            ?? $request->input('ppv04b_id', ''));

        $application = null;
        $applyDate = null;
        $stageOneNegativeRemark = null;
        $stageTwoNegativeRemark = null;
        $reviewRemarks = '';
        $supportRemarks = '';

        if ($applicationId !== '') {
            $application = Ppv04b::with('applicationStatus')
                ->where('user_id', $user->id)
                ->whereKey($applicationId)
                ->first();

            if ($application) {
                $applyDate = ppv04b_apply_date::where('ppv04b_id', $application->getKey())
                    ->latest('created_at')
                    ->first();

                $documentReview = Ppv04bCheckDocumentOne::where('ppv04b_id', $application->getKey())->first();
                $reviewRemarks = trim((string) optional($documentReview)->review_remarks);
                $supportRemarks = trim((string) optional($documentReview)->support_remarks);
                $statusCode = optional(optional($application)->applicationStatus)->code;

                if ($statusCode === '241' && $reviewRemarks !== '') {
                    $stageOneNegativeRemark = $reviewRemarks;
                }

                if ($statusCode === '250' && $supportRemarks !== '') {
                    $stageTwoNegativeRemark = $supportRemarks;
                }
            }
        }

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-applyDate', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',
            'applyDate',
            'stageOneNegativeRemark',
            'stageTwoNegativeRemark'
        ));
    }


    public function agreeVesselNumber(Request $request)
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = $request->query('application');
        if (empty($applicationId)) {
            return redirect()
                ->route('PP-PPV-04-B.Permohonan.index')
                ->with('error', 'Permohonan tidak ditemui.');
        }

        $ppv04b = Ppv04b::with('vessel')
            ->whereKey($applicationId)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $agreement = ppv04b_agree_vessel_number::where('ppv04b_id', $ppv04b->getKey())->first();

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-agreeVesselNumber', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'ppv04b',
            'agreement',

        ));
    }

    public function storeAgreeVesselNumber(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'string', 'exists:ppv04bs,id'],
            'vessel_registration_no' => ['required', 'string', 'max:100'],
            'owner_consent' => ['required', 'in:1,0'],
            'declaration' => ['accepted'],
        ], [
            'owner_consent.required' => 'Sila pilih persetujuan pemilik.',
            'declaration.accepted' => 'Sila sahkan pengakuan sebelum menghantar.',
        ]);

        $user = $request->user();

        $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        DB::transaction(function () use ($validated, $user, $ppv04b) {
            $agreement = ppv04b_agree_vessel_number::firstOrNew([
                'ppv04b_id' => $ppv04b->getKey(),
            ]);

            if (!$agreement->exists) {
                $agreement->created_by = $user->id;
            }

            $agreement->fill([
                'vessel_registration_no' => $validated['vessel_registration_no'],
                'owner_consent' => (bool) $validated['owner_consent'],
                'declaration' => (bool) $validated['declaration'],
                'agreed_at' => $validated['owner_consent'] === '1' ? now() : null,
            ]);

            $agreement->updated_by = $user->id;
            $agreement->save();

            CodeMaster::seed('ppv04b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);

            $status230 = CodeMaster::where('type', 'ppv04b-TT')
                ->where('code', '230')
                ->first();

            if ($status230) {
                $ppv04b->application_status_cm_id = $status230->id;
            }

            $ppv04b->status = Ppv04b::STATUS_PENDING;
            $ppv04b->updated_by = $user->id;
            $ppv04b->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index')
            ->with('success', 'Persetujuan nombor vesel berjaya disimpan.');
    }

    public function registerInspection()
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspection', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

        ));
    }

    // tukar tarikh hob
    public function registerInspectionhob()
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspectionhob', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',

        ));
    }

    //page daftar tarikh LPI
    public function registerInspectionLPI()
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $requestedApplicationId = request()->query('ppv04b') ?? request()->query('application');
        $selectedApplication = null;
        $supportRemarksStage1 = null;
        $shouldShowRemarksStage1 = false;

        Log::debug('registerInspectionLPI page requested', [
            'user_id' => optional($user)->id,
            'role' => $roleName,
            'ppv04b_id' => $requestedApplicationId,
            'url' => request()->fullUrl(),
        ]);

        if ($requestedApplicationId) {
            $selectedApplication = Ppv04b::with(['applicationStatus', 'noPin'])
                ->where('id', $requestedApplicationId)
                ->where('user_id', optional($user)->id)
                ->first();

            if ($selectedApplication) {
                $supportRemarksStage1 = optional($selectedApplication->noPin)->remarks_stage1;

                $statusCode = optional($selectedApplication->applicationStatus)->code;

                if (!$statusCode && $selectedApplication->application_status_cm_id) {
                    $statusCode = CodeMaster::where('id', $selectedApplication->application_status_cm_id)->value('code');
                }

                $shouldShowRemarksStage1 = $statusCode === '247' && filled($supportRemarksStage1);
            }
        }

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspectionLpi', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'selectedApplication',
            'supportRemarksStage1',
            'shouldShowRemarksStage1',

        ));
    }

    public function storeInspectionLPI(Request $request)
    {
        Log::info('storeInspectionLPI submission received', [
            'user_id' => optional(auth()->user())->id,
            'ppv04b_id' => $request->input('ppv04b_id'),
        ]);

        try {
            $validated = $request->validate([
                'ppv04b_id' => ['required', 'string', 'exists:ppv04bs,id'],
                'inspection_date_new_one' => ['required', 'date'],
                'inspection_time_new_one' => ['nullable', 'date_format:H:i'],
                'inspection_location_one' => ['required', 'string', 'max:255'],
                'inspection_declaration_one' => ['accepted'],
            ], [
                'inspection_declaration_one.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
            ]);
        } catch (ValidationException $e) {
            Log::warning('storeInspectionLPI validation failed', [
                'user_id' => optional(auth()->user())->id,
                'errors' => $e->errors(),
            ]);

            throw $e;
        }

        $user = auth()->user();

        CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);

        $status235 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '235')
            ->first();

        $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        try {
            DB::transaction(function () use ($ppv04b, $user, $validated, $request, $status235) {
                $applyDateLpi = Ppv04bApplyDateLpi::firstOrNew([
                    'ppv04b_id' => $ppv04b->getKey(),
                ]);

                if (!$applyDateLpi->exists) {
                    $applyDateLpi->created_by = $user->id;
                }

                $applyDateLpi->fill([
                    'inspection_date_new_one' => $validated['inspection_date_new_one'],
                    'inspection_time_new_one' => $validated['inspection_time_new_one'] ?? null,
                    'inspection_location_one' => $validated['inspection_location_one'],
                    'inspection_declaration_one' => $request->boolean('inspection_declaration_one'),
                ]);

                $applyDateLpi->updated_by = $user->id;
                $applyDateLpi->save();

                if ($status235) {
                    $ppv04b->application_status_cm_id = $status235->id;
                }

                $ppv04b->updated_by = $user->id;
                $ppv04b->save();
            });
        } catch (\Throwable $e) {
            Log::error('storeInspectionLPI failed to persist submission', [
                'user_id' => optional($user)->id,
                'ppv04b_id' => $request->input('ppv04b_id'),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Terdapat ralat semasa menghantar maklumat pemeriksaan LPI. Sila cuba lagi atau hubungi pentadbir sistem.');
        }

        Log::info('storeInspectionLPI submission saved', [
            'user_id' => $user->id,
            'ppv04b_id' => $ppv04b->getKey(),
            'status_id' => optional($status235)->id,
        ]);

        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index')
            ->with('success', 'Maklumat daftar pemeriksaan LPI berjaya dihantar.');
    }

    public function storeRegisterInspectionhob(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'string', 'exists:ppv04bs,id'],
            'inspection_date_new_one' => ['required', 'date'],
            'inspection_time_new_one' => ['nullable', 'date_format:H:i'],
            'inspection_location_one' => ['required', 'string', 'max:255'],
            'inspection_declaration_one' => ['accepted'],
        ], [
            'inspection_declaration_one.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
        ]);

        $user = auth()->user();

        CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);

        $status233 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '233')
            ->first();

        $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        DB::transaction(function () use ($ppv04b, $user, $validated, $status233, $request) {
            $applyDateTwo = Ppv04bApplyDateTwo::firstOrNew([
                'ppv04b_id' => $ppv04b->getKey(),
            ]);

            if (!$applyDateTwo->exists) {
                $applyDateTwo->created_by = $user->id;
            }

            $applyDateTwo->fill([
                'inspection_date_new_one' => $validated['inspection_date_new_one'],
                'inspection_time_new_one' => $validated['inspection_time_new_one'] ?? null,
                'inspection_location_one' => $validated['inspection_location_one'],
                'inspection_declaration_one' => $request->boolean('inspection_declaration_one'),
            ]);

            $applyDateTwo->updated_by = $user->id;
            $applyDateTwo->save();

            if ($status233) {
                $ppv04b->application_status_cm_id = $status233->id;
            }

            $ppv04b->updated_by = $user->id;
            $ppv04b->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index')
            ->with('success', 'Maklumat tarikh pemeriksaan hob 2 berjaya dihantar.');
    }

    public function uploadNewGA()
    {
        $user = auth()->user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $requestedApplicationId = request()->query('ppv04b') ?? request()->query('application');
        $selectedApplication = null;
        $gaDocument = null;
        $remarksStage2 = null;
        $shouldShowRemarksStage2 = false;

        if ($requestedApplicationId) {
            $selectedApplication = Ppv04b::with('applicationStatus')
                ->where('id', $requestedApplicationId)
                ->where('user_id', optional($user)->id)
                ->first();

            if ($selectedApplication) {
                $gaDocument = Ppv04bCheckGaDocument::where('ppv04b_id', $selectedApplication->id)->first();
                $remarksStage2 = optional($gaDocument)->remarks_2;

                $statusCode = optional($selectedApplication->applicationStatus)->code;

                if (!$statusCode && $selectedApplication->application_status_cm_id) {
                    $statusCode = CodeMaster::where('id', $selectedApplication->application_status_cm_id)->value('code');
                }

                $shouldShowRemarksStage2 = $statusCode === '242' && filled($remarksStage2);
            }
        }

        return view('app.application.PP_PPV_04_B.B.Pemohon.create-uploadNewGA', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'selectedApplication',
            'gaDocument',
            'remarksStage2',
            'shouldShowRemarksStage2',

        ));
    }

    public function storeuploadga(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'uuid', 'exists:ppv04bs,id'],
            'ga_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'declaration' => ['accepted'],
        ], [
            'ppv04b_id.required' => 'Sila pilih permohonan yang sah untuk dimuat naik.',
            'ppv04b_id.exists' => 'Permohonan yang dipilih tidak ditemui.',
            'ga_file.required' => 'Sila pilih dokumen GA untuk dimuat naik.',
            'ga_file.mimes' => 'Format fail tidak dibenarkan. Pilih PDF, JPG, JPEG atau PNG.',
            'ga_file.max' => 'Saiz fail melebihi had maksimum 5MB.',
            'declaration.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
        ]);

        $user = $request->user();

        $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        DB::transaction(function () use ($request, $user, $ppv04b) {
            $gaDirectory = "ppv04b/{$ppv04b->id}/ga";
            $file = $request->file('ga_file');
            $filename = 'ga_' . now()->format('Ymd_His') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

            Storage::disk('public')->putFileAs($gaDirectory, $file, $filename);

            $gaDocument = Ppv04bCheckGaDocument::firstOrNew([
                'ppv04b_id' => $ppv04b->getKey(),
            ]);

            if ($gaDocument->ga_file && $gaDocument->ga_file !== $filename) {
                $previousPath = $gaDirectory . '/' . $gaDocument->ga_file;
                if (Storage::disk('public')->exists($previousPath)) {
                    Storage::disk('public')->delete($previousPath);
                }
            }

            if (!$gaDocument->exists) {
                $gaDocument->created_by = $user->id;
            }

            $gaDocument->fill([
                'ga_file' => $filename,
                'declaration' => $request->boolean('declaration'),
            ]);

            $gaDocument->updated_by = $user->id;
            $gaDocument->save();

            CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);

            $status232 = CodeMaster::where('type', 'ppv04b-TT')
                ->where('code', '232')
                ->first();

            if ($status232) {
                $ppv04b->application_status_cm_id = $status232->id;
            }

            $ppv04b->updated_by = $user->id;
            $ppv04b->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index')
            ->with('success', 'Dokumen GA berjaya dimuat naik.');
    }


    //saving store public 
    public function storecreate(Request $request)
    {
        // ---- 1) Validate --------------------------------------------------------
        $validated = $request->validate([
            'ppv04b_id' => ['nullable', 'uuid', 'exists:ppv04bs,id'],
            // required four files (10 MB each)
            'geran_vesel' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'lesen_vesel' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'dokumen_pembatalan_lesen' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'surat_jual_beli_lesen_enjin' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',

            // additional (optional) attachments (5 MB each)
            'attachments' => 'array',
            'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'file_descriptions' => 'array',
            'file_descriptions.*' => 'nullable|string|max:255',

            // declaration checkbox
            'declaration' => 'accepted',
        ], [
            'declaration.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
        ]);

        $userId = Auth::id();

        // ---- 2) Resolve CodeMaster IDs -----------------------------------------
        // Ensure application_type entry exists for "PP-PPV-04-B"
        $applicationType = CodeMaster::firstOrNew([
            'type' => 'application_type',
            'code' => 'PP-PPV-04-B',
        ]);

        if (!$applicationType->exists) {
            $applicationType->name = $applicationType->name ?? 'PP-PPV-04-B';
            $applicationType->name_ms = $applicationType->name_ms
                ?? 'Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon C';
            $applicationType->order = $applicationType->order ?? 0;
            $applicationType->created_by = $userId;
        }

        $applicationType->updated_by = $userId;
        $applicationType->save();

        // Ensure application_status entry exists (type "ppv04b-TT" code "201")
        $status201 = CodeMaster::firstOrNew([
            'type' => 'ppv04b-TT',
            'code' => '201',
        ]);

        if (!$status201->exists) {
            $status201->name = $status201->name ?? 'Permohonan Diterima';
            $status201->name_ms = $status201->name_ms ?? 'Pemohon Permohonan diterima';
            $status201->order = $status201->order ?? 201;
            $status201->created_by = $userId;
        }

        $status201->updated_by = $userId;
        $status201->save();

        // ---- 3) Create everything in a transaction -----------------------------

        $app = DB::transaction(function () use ($request, $validated, $userId, $applicationType, $status201) {

            $existingId = $validated['ppv04b_id'] ?? null;

            if ($existingId) {
                // ============= NEGATIVE FLOW: EDIT EXISTING ==================
                $app = Ppv04b::whereKey($existingId)
                    ->where('user_id', $userId)
                    ->where('application_type_cm_id', $applicationType->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // (optional safety) only allow if status code is 239/240
                // $currentCode = optional($app->applicationStatus)->code;
                // if (!in_array($currentCode, ['239','240'], true)) {
                //     abort(403, 'Status permohonan tidak sah untuk kemaskini.');
                // }

            } else {
                // ============= NEW APPLICATION: CREATE =======================

                // // 3a) Create new Ppv04b (UUID + reference_no auto from model boot)
                // --- Auto-generate vessel record ---
                // --- Auto-generate vessel record (no mass assignment) ---
                $vessel = new Vessel();
                $vessel->id = (string) Str::uuid();     // since id is CHAR(36)
                $vessel->user_id = $userId;                  // optional, but you have the column
                $vessel->vessel_no = 'VES-' . strtoupper(Str::random(6)); // e.g. VES-AB12CD
                $vessel->zone = 'Zon C';                  // your table has `zone`
                $vessel->zon = 'Zon C';                  // you ALSO have `zon`, set both to be safe
                $vessel->is_active = 1;
                $vessel->created_by = $userId;
                $vessel->updated_by = $userId;
                $vessel->save();

                // --- Create the application and link the vessel ---
                $app = Ppv04b::create([
                    'user_id' => $userId,
                    'vessel_id' => $vessel->id,            // ✅ link it
                    'application_type_cm_id' => $applicationType->id,
                    'application_status_cm_id' => $status201->id,
                    'status' => Ppv04b::STATUS_PENDING,
                    'is_active' => true,
                    'is_appeal' => false,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);
            }

            // Base storage locations
            $supportingBaseDir = "ppv04b/{$app->id}/supporting";
            $attachmentsBaseDir = "ppv04b/{$app->id}/supporting/attachments";

            // Helper to store a single uploaded file & return the stored filename
            $storeNamed = function ($file, string $prefix, string $dir) {
                // sanitize + unique filename
                $ext = $file->getClientOriginalExtension();
                $name = $prefix . '_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.' . $ext;

                Storage::disk('public')->putFileAs($dir, $file, $name);
                return $name; // we only store the filename in DB (by design of your models)
            };

            //CODE LAMA
            // 3b) Save the four required files and create supporting_doc row
            // $supporting = ppv04b_supporting_doc::create([
            //     'ppv04b_id' => $app->id,
            //     'user_id' => $userId,
            //     'geran_vesel' => $storeNamed($request->file('geran_vesel'), 'geran_vesel', $supportingBaseDir),
            //     'lesen_vesel' => $storeNamed($request->file('lesen_vesel'), 'lesen_vesel', $supportingBaseDir),
            //     'dokumen_pembatalan_lesen' => $storeNamed($request->file('dokumen_pembatalan_lesen'), 'dokumen_pembatalan_lesen', $supportingBaseDir),
            //     'surat_jual_beli_lesen_enjin' => $storeNamed($request->file('surat_jual_beli_lesen_enjin'), 'surat_jual_beli_lesen_enjin', $supportingBaseDir),
            //     'declaration' => true,
            //     'submitted_at' => now(),
            // ]);

            //CODE BARU 3b)
            // 3b) Save the four required files and create supporting_doc row
            // update/create supporting_doc
            $supporting = ppv04b_supporting_doc::updateOrCreate(
                ['ppv04b_id' => $app->id],
                [
                    'user_id' => $userId,
                    'geran_vesel' => $storeNamed($request->file('geran_vesel'), 'geran_vesel', $supportingBaseDir),
                    'lesen_vesel' => $storeNamed($request->file('lesen_vesel'), 'lesen_vesel', $supportingBaseDir),
                    'dokumen_pembatalan_lesen' => $storeNamed($request->file('dokumen_pembatalan_lesen'), 'dokumen_pembatalan_lesen', $supportingBaseDir),
                    'surat_jual_beli_lesen_enjin' => $storeNamed($request->file('surat_jual_beli_lesen_enjin'), 'surat_jual_beli_lesen_enjin', $supportingBaseDir),
                    'declaration' => true,
                    'submitted_at' => now(),
                ]
            );

            // optional: clear old attachments when editing
            // ppv04b_supporting_doc_attachment::where('supporting_doc_id', $supporting->id)->delete();


            // 3c) Optional additional attachments (parallel arrays)
            $files = $request->file('attachments', []);
            $labels = $request->input('file_descriptions', []);

            foreach ($files as $idx => $file) {
                if (!$file) {
                    continue;
                } // skip if empty row

                $filename = $storeNamed($file, 'lampiran', $attachmentsBaseDir);
                $desc = $labels[$idx] ?? null;

                ppv04b_supporting_doc_attachment::create([
                    'supporting_doc_id' => $supporting->id,
                    'ppv04b_id' => $app->id,
                    'description' => $desc,
                    'filename' => $filename,
                    'uploaded_by' => $userId,
                ]);
            }

            // 3d) Ensure final status/type are set (already set above, but keep here if you later
            //     change logic to draft-first then finalize)
            $app->application_type_cm_id = $applicationType->id;
            $app->application_status_cm_id = $status201->id;
            $app->status = Ppv04b::STATUS_PENDING;
            $app->updated_by = $userId;
            $app->save();

            return $app;
        });

        // ---- 4) Redirect --------------------------------------------------------
        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index');
        // ->with('success', "Permohonan berjaya dihantar. Rujukan: {$app->reference_no}");
    }

    //saving store public applyDate
    public function storecreateapplydate(Request $request)
    {
        $validated = $request->validate([
            'ppv04b_id' => ['required', 'string', 'exists:ppv04bs,id'],
            'inspection_date' => ['required', 'date'],
            'inspection_time' => ['nullable', 'date_format:H:i'],
            'inspection_location' => ['required', 'string', 'max:255'],
            'inspection_remarks' => ['nullable', 'string'],
            'inspection_confirm_flag' => ['nullable', 'in:sah,pinda'],
            'inspection_date_new' => ['nullable', 'date'],
            'inspection_time_new' => ['nullable', 'date_format:H:i'],
            'inspection_location_new' => ['nullable', 'string', 'max:255'],
            'inspection_change_remarks' => ['nullable', 'string'],
        ], [
            'inspection_location.required' => 'Sila masukkan lokasi pemeriksaan.',
        ]);

        $user = auth()->user();

        CodeMaster::seed('ppv04b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
        $status229 = CodeMaster::where('type', 'ppv04b-TT')
            ->where('code', '229')
            ->first();

        $ppv04b = ppv04b::wherekey($validated['ppv04b_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        DB::transaction(function () use ($ppv04b, $user, $validated, $status229) {
            $applyDate = ppv04b_apply_date::firstOrNew([
                'ppv04b_id' => $ppv04b->getkey(),
            ]);

            if (!$applyDate->exists) {
                $applyDate->created_by = $user->id;
            }

            $applyDate->fill([
                'inspection_date' => $validated['inspection_date'],
                'inspection_time' => $validated['inspection_time'] ?? null,
                'inspection_location' => $validated['inspection_location'],
                'inspection_remarks' => $validated['inspection_remarks'] ?? null,
                'inspection_confirm_flag' => $validated['inspection_confirm_flag'] ?? null,
                'inspection_date_new' => $validated['inspection_date_new'] ?? null,
                'inspection_time_new' => $validated['inspection_time_new'] ?? null,
                'inspection_location_new' => $validated['inspection_location_new'] ?? null,
                'inspection_change_remarks' => $validated['inspection_change_remarks'] ?? null,
            ]);

            $applyDate->updated_by = $user->id;
            $applyDate->save();

            if ($status229) {
                $ppv04b->application_status_cm_id = $status229->id;
            }

            $ppv04b->updated_by = $user->id;
            $ppv04b->save();
        });

        return redirect()
            ->route('PP-PPV-04-B.Permohonan.index')
            ->with('success', 'Maklumat tarikh pemeriksaan berjaya dihantar.');
    }
}

























// backupfile sini 
// <?php
// namespace App\Http\Controllers\PP_PPV_04_B\B;

// use App\Http\Controllers\Controller;
// use App\Models\CodeMaster;
// use App\Models\darat_application;
// use App\Models\User;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB;
// use App\Models\Permohonan;
// use App\Models\permohonan_data;
// use Illuminate\Support\Facades\Storage;
// use Illuminate\Support\Str;
// use Illuminate\Contracts\Filesystem\Filesystem;

// use App\Models\PP_PPV_04_B\Ppv04b;
// use App\Models\PP_PPV_04_B\ppv04b_supporting_doc;
// use App\Models\PP_PPV_04_B\ppv04b_supporting_doc_attachment;
// use App\Models\PP_PPV_04_B\ppv04b_apply_date;
// use App\Models\PP_PPV_04_B\Ppv04bApplyDateTwo;
// use App\Models\PP_PPV_04_B\Ppv04bCheckGaDocument;
// use App\Models\PP_PPV_04_B\Ppv04bApplyDateLpi;
// use App\Models\PP_PPV_04_B\ppv04b_agree_vessel_number;

// class PermohonanController extends Controller
// {

//     protected $applicationType = 'PP-PPV-04-B';

//     protected $positiveFeedback = [];

//     protected $negativeFeedback = [];

//     protected $draftFeedback = [];

//     protected $appealFeedback = [];
// //     public function index()
// // {
// //     $user     = auth()->user();
// //     $roleName = $user->roles()->pluck('name')->first();

// //     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

// //     // Ensure both statuses exist
// //     CodeMaster::seed('ppv04b-TT', '203', 'KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203);
// //     CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);

// //     // Resolve IDs
// //     $statusIds = CodeMaster::where('type', 'ppv04b-TT')
// //         ->whereIn('code', ['203','212'])
// //         ->pluck('id')
// //         ->filter()
// //         ->values();

// //     $applicationTypeId = optional($applicationType)->id
// //         ?? CodeMaster::where('type', 'application_type')
// //             ->where('code', $this->applicationType)
// //             ->value('id');

// //     $applications = collect();

// //     // Use PPV04B domain model and CM id columns
// //     if ($applicationTypeId && $statusIds->isNotEmpty()) {
// //         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
// //             ->where('application_type_cm_id', $applicationTypeId)
// //             ->whereIn('application_status_cm_id', $statusIds)
// //             ->where('user_id', $user->id)
// //             ->orderBy('created_at', 'desc')
// //             ->get();
// //     }

// //     $segment1       = request()->segment(1);
// //     $segment2       = request()->segment(2);
// //     $currentUrlPath = '/' . $segment1 . '/' . $segment2;
// //     $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

// //     $positiveFeedback = $this->positiveFeedback;
// //     $negativeFeedback = $this->negativeFeedback;

// //     return view('app.application.PP_PPV_04_B.B.Pemohon.index', compact(
// //         'applications',
// //         'positiveFeedback',
// //         'negativeFeedback',
// //         'applicationType',
// //         'moduleName',
// //         'roleName',
// //     ));
// // }

// //     public function displayData(Request $request, ?string $statusCode = null)
// // {
// //     $user = auth()->user();

// //     $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
// //     $applicationTypeId = optional($applicationType)->id
// //         ?? CodeMaster::where('type', 'application_type')
// //             ->where('code', $this->applicationType)
// //             ->value('id');

// //     // Add 212 here ⬇️
// //     $definitions = [
// //         '203' => ['KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203],
// //         '212' => ['KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212],
// //         '229' => ['Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229],
// //         '230' => ['Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230],
// //         '231' => ['Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231],
// //         '232' => ['Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232],
// //     ];

// //     $requestedCodes = $statusCode
// //         ? [$statusCode]
// //         : (array) $request->input('status_codes', array_keys($definitions));

// //     $requestedCodes = array_values(array_intersect($requestedCodes, array_keys($definitions)));
// //     if (empty($requestedCodes)) {
// //         $requestedCodes = array_keys($definitions);
// //     }

// //     foreach ($requestedCodes as $code) {
// //         [$name, $nameMs, $sort] = $definitions[$code];
// //         CodeMaster::seed('ppv04b-TT', $code, $name, $nameMs, $sort);
// //     }

// //     $statusRecords = CodeMaster::where('type', 'ppv04b-TT')
// //         ->whereIn('code', $requestedCodes)
// //         ->get()
// //         ->keyBy('code');

// //     $applications = collect();
// //     if ($applicationTypeId) {
// //         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel'])
// //             ->where('application_type_cm_id', $applicationTypeId)
// //             ->where('user_id', $user->id)
// //             ->when($statusRecords->isNotEmpty(), function ($q) use ($statusRecords) {
// //                 $q->whereIn('application_status_cm_id', $statusRecords->pluck('id'));
// //             })
// //             ->orderBy('created_at', 'desc')
// //             ->get();
// //     }

// //     $payload = $applications->map(function ($row) {
// //         $status = optional($row->applicationStatus);
// //         return [
// //             'id'           => $row->id,
// //             'reference_no' => $row->reference_no
// //                               ?? $row->no_rujukan
// //                               ?? optional($row->fetchPin)->pin
// //                               ?? '-',
// //             'vessel_no'    => optional($row->vessel)->registration_no
// //                               ?? optional($row->vessel)->no
// //                               ?? optional($row->vessel)->registrationNo
// //                               ?? '-',
// //             'zone'         => optional($row->vessel)->zone ?? '-',
// //             'application'  => optional($row->applicationType)->name
// //                               ?? optional($row->applicationType)->name_ms
// //                               ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)',
// //             'submitted_at' => optional($row->created_at)?->format('Y-m-d'),
// //             'status'       => [
// //                 'code'  => $status->code ?? null,
// //                 'label' => $status->name_ms
// //                            ?? $status->name
// //                            ?? $row->status
// //                            ?? '-',
// //             ],
// //         ];
// //     })->values();

// //     return response()->json([
// //         'status_codes' => $requestedCodes,
// //         'applications' => $payload,
// //     ]);
// // }

// //     public function index()
// // {
// //     $user     = auth()->user();
// //     $roleName = $user->roles()->pluck('name')->first();

// //     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

// //     // Ensure statuses exist
// //     CodeMaster::seed('ppv04b-TT', '203', 'KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203);
// //     CodeMaster::seed('ppv04b-TT', '212', 'KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212);
// //     CodeMaster::seed('ppv04b-TT', '215', 'PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215);
// //     CodeMaster::seed('ppv04b-TT', '221', 'PKSPT Keputusan', 'Keputusan oleh PKSPT', 221);
// //     //this part is make sure no pin exist 
// //     CodeMaster::seed('ppv04b-TT', '224', 'KDP Semakan (2)', 'Semakan susulan oleh KDP', 224);
// //     CodeMaster::seed('ppv04b-TT', '225', 'FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225);
// //     CodeMaster::seed('ppv04b-TT', '226', 'FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226);
// //     CodeMaster::seed('ppv04b-TT', '227', 'KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227);
// //     //end part is make sure no pin exist
// //     CodeMaster::seed('ppv04b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);

// //     // Resolve IDs
// //     $statusIds = CodeMaster::where('type', 'ppv04b-TT')
// //         ->whereIn('code', ['203','212','215','221','224','225','226','227','230'])
// //         ->pluck('id')
// //         ->filter()
// //         ->values();

// //     $applicationTypeId = optional($applicationType)->id
// //         ?? CodeMaster::where('type', 'application_type')
// //             ->where('code', $this->applicationType)
// //             ->value('id');

// //     $applications = collect();

// //     if ($applicationTypeId && $statusIds->isNotEmpty()) {
// //         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel','noPin'])
// //             ->where('application_type_cm_id', $applicationTypeId)
// //             ->whereIn('application_status_cm_id', $statusIds)
// //             ->where('user_id', $user->id)
// //             ->orderBy('created_at', 'desc')
// //             ->get();
// //     }

// //     $segment1       = request()->segment(1);
// //     $segment2       = request()->segment(2);
// //     $currentUrlPath = '/' . $segment1 . '/' . $segment2;
// //     $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

// //     $positiveFeedback = $this->positiveFeedback;
// //     $negativeFeedback = $this->negativeFeedback;

// //     // resources\views\app\application\PP_PPV_04_B\B\Pemohon\index.blade.php
// //     return view('app.application.PP_PPV_04_B.B.Pemohon.index', compact(
// //         'applications',
// //         'positiveFeedback',
// //         'negativeFeedback',
// //         'applicationType',
// //         'moduleName',
// //         'roleName',
// //     ));
// // }


// public function index()
// {
//     $user     = auth()->user();
//     $roleName = $user->roles()->pluck('name')->first();

//     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

//     // (Optional) keep seeding elsewhere; it’s not needed for filtering anymore.

//     // ✅ pull ALL status ids for type 'ppv04b-TT' (no code whitelist)
//     $statusIds = CodeMaster::where('type', 'ppv04b-TT')
//         ->pluck('id')
//         ->filter()
//         ->values();

//     $applicationTypeId = optional($applicationType)->id
//         ?? CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType) // e.g. 'PP-PPV-04-B'
//             ->value('id');

//     $applications = collect();

//     if ($applicationTypeId) {
//         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel','noPin'])
//             ->where('application_type_cm_id', $applicationTypeId)
//             ->where('user_id', $user->id)
//             ->when($statusIds->isNotEmpty(), function ($q) use ($statusIds) {
//                 $q->whereIn('application_status_cm_id', $statusIds); // ✅ now includes 201..238, 299, etc.
//             })
//             ->orderBy('created_at', 'desc')
//             ->get();
//     }

//     $segment1       = request()->segment(1);
//     $segment2       = request()->segment(2);
//     $currentUrlPath = '/' . $segment1 . '/' . $segment2;
//     $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//     $positiveFeedback = $this->positiveFeedback;
//     $negativeFeedback = $this->negativeFeedback;

//     return view('app.application.PP_PPV_04_B.B.Pemohon.index', compact(
//         'applications',
//         'positiveFeedback',
//         'negativeFeedback',
//         'applicationType',
//         'moduleName',
//         'roleName',
//     ));
// }




// // public function displayData(Request $request, ?string $statusCode = null)
// // {
// //     $user = auth()->user();

// //     $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
// //     $applicationTypeId = optional($applicationType)->id
// //         ?? CodeMaster::where('type', 'application_type')
// //             ->where('code', $this->applicationType)
// //             ->value('id');

// //     // Whitelist of supported status codes (added 215 here)
// //     $definitions = [
// //         '203' => ['KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203],
// //         '212' => ['KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212],
// //         '215' => ['PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215],
// //         '221' => ['PKSPT Keputusan', 'Keputusan oleh PKSPT', 221],
// //         '224' => ['KDP Semakan (2)', 'Semakan susulan oleh KDP', 224],
// //         '225' => ['FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225],
// //         '226' => ['FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226],
// //         '227' => ['KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227],
// //         '229' => ['Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229],
// //         '230' => ['Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230],
// //         '231' => ['Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231],
// //         '232' => ['Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232],
// //     ];

// //     $requestedCodes = $statusCode
// //         ? [$statusCode]
// //         : (array) $request->input('status_codes', array_keys($definitions));

// //     $requestedCodes = array_values(array_intersect($requestedCodes, array_keys($definitions)));
// //     if (empty($requestedCodes)) {
// //         $requestedCodes = array_keys($definitions);
// //     }

// //     foreach ($requestedCodes as $code) {
// //         [$name, $nameMs, $sort] = $definitions[$code];
// //         CodeMaster::seed('ppv04b-TT', $code, $name, $nameMs, $sort);
// //     }

// //     $statusRecords = CodeMaster::where('type', 'ppv04b-TT')
// //         ->whereIn('code', $requestedCodes)
// //         ->get()
// //         ->keyBy('code');

// //     $applications = collect();
// //     if ($applicationTypeId) {
// //         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel','noPin'])
// //             ->where('application_type_cm_id', $applicationTypeId)
// //             ->where('user_id', $user->id)
// //             ->when($statusRecords->isNotEmpty(), function ($q) use ($statusRecords) {
// //                 $q->whereIn('application_status_cm_id', $statusRecords->pluck('id'));
// //             })
// //             ->orderBy('created_at', 'desc')
// //             ->get();
// //     }

// //     $payload = $applications->map(function ($row) {
// //         $status = optional($row->applicationStatus);
// //         return [
// //             'id'           => $row->id,
// //             'reference_no' => $row->reference_no
// //                               ?? $row->no_rujukan
// //                               ?? optional($row->fetchPin)->pin
// //                               ?? '-',
// //             'vessel_no'    => optional($row->vessel)->registration_no
// //                               ?? optional($row->vessel)->no
// //                               ?? optional($row->vessel)->registrationNo
// //                               ?? '-',
// //             'zone'         => optional($row->vessel)->zone ?? '-',
// //             'application'  => optional($row->applicationType)->name
// //                               ?? optional($row->applicationType)->name_ms
// //                               ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)',
// //             'submitted_at' => optional($row->created_at)?->format('Y-m-d'),
// //             'status'       => [
// //                 'code'  => $status->code ?? null,
// //                 'label' => $status->name_ms
// //                            ?? $status->name
// //                            ?? $row->status
// //                            ?? '-',
// //             ],
// //             'pin'          => optional($row->noPin)->pin_code,
// //         ];
// //     })->values();

// //     return response()->json([
// //         'status_codes' => $requestedCodes,
// //         'applications' => $payload,
// //     ]);
// // }
// public function displayData(Request $request, ?string $statusCode = null)
// {
//     $user = auth()->user();

//     $applicationType   = CodeMaster::getApplicationTypeByCode($this->applicationType);
//     $applicationTypeId = optional($applicationType)->id
//         ?? CodeMaster::where('type', 'application_type')
//             ->where('code', $this->applicationType)
//             ->value('id');

//     // Whitelist of supported status codes (added 215 here)
//     // $definitions = [
//     //     '203' => ['KDP Semakan Dokumen', 'Semakan / Sokongan oleh KDP', 203],
//     //     '212' => ['KCSPT Semakan 2', 'Semakan susulan oleh KCSPT', 212],
//     //     '215' => ['PKEJ Pengesahan GA', 'Pengesahan general arrangement (GA) oleh PKEJ', 215],
//     //     '221' => ['PKSPT Keputusan', 'Keputusan oleh PKSPT', 221],
//     //     '224' => ['KDP Semakan (2)', 'Semakan susulan oleh KDP', 224],
//     //     '225' => ['FAN Nombor Lesen & Geran Lama', 'Rekod nombor lesen & geran lama', 225],
//     //     '226' => ['FAD Resit Bayaran', 'Rekod resit bayaran oleh FAD', 226],
//     //     '227' => ['KDP Pengesahan Bayaran', 'KDP sahkan bayaran', 227],
//     //     '229' => ['Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229],
//     //     '230' => ['Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230],
//     //     '231' => ['Pemohon Daftar Pemeriksaan', 'Pemohon mendaftar pemeriksaan vesel', 231],
//     //     '232' => ['Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232],
//     // ];

//     // $requestedCodes = $statusCode
//     //     ? [$statusCode]
//     //     : (array) $request->input('status_codes', array_keys($definitions));

//     // $requestedCodes = array_values(array_intersect($requestedCodes, array_keys($definitions)));
//     // if (empty($requestedCodes)) {
//     //     $requestedCodes = array_keys($definitions);
//     // }

//     // foreach ($requestedCodes as $code) {
//     //     [$name, $nameMs, $sort] = $definitions[$code];
//     //     CodeMaster::seed('ppv04b-TT', $code, $name, $nameMs, $sort);
//     // }

//     // ✅ Pull current statuses from DB (no hard-coded whitelist)
//     $allStatusRecords = CodeMaster::where('type', 'ppv04b-TT')->get()->keyBy('code');

//     // Determine which codes to return:
//     // - If a $statusCode is provided and exists, use it.
//     // - Else, if request->status_codes is provided, intersect with what's in DB.
//     // - Else, use ALL codes from DB.
//     if ($statusCode && $allStatusRecords->has($statusCode)) {
//         $requestedCodes = [$statusCode];
//     } else {
//         $requestedCodes = (array) $request->input('status_codes', $allStatusRecords->keys()->all());
//         $requestedCodes = array_values(array_intersect($requestedCodes, $allStatusRecords->keys()->all()));

//         if (empty($requestedCodes)) {
//             $requestedCodes = $allStatusRecords->keys()->all();
//         }
//     }

//     // Slice to the selected status records
//     $statusRecords = $allStatusRecords->only($requestedCodes);

//     $applications = collect();
//     if ($applicationTypeId) {
//         $applications = Ppv04b::with(['applicationType','applicationStatus','user','vessel','noPin'])
//             ->where('application_type_cm_id', $applicationTypeId)
//             ->where('user_id', $user->id)
//             ->when($statusRecords->isNotEmpty(), function ($q) use ($statusRecords) {
//                 $q->whereIn('application_status_cm_id', $statusRecords->pluck('id'));
//             })
//             ->orderBy('created_at', 'desc')
//             ->get();
//     }

//     $payload = $applications->map(function ($row) {
//         $status = optional($row->applicationStatus);
//         return [
//             'id'           => $row->id,
//             'reference_no' => $row->reference_no
//                               ?? $row->no_rujukan
//                               ?? optional($row->fetchPin)->pin
//                               ?? '-',
//             'vessel_no'    => optional($row->vessel)->registration_no
//                               ?? optional($row->vessel)->no
//                               ?? optional($row->vessel)->registrationNo
//                               ?? '-',
//             'zone'         => optional($row->vessel)->zone ?? '-',
//             'application'  => optional($row->applicationType)->name
//                               ?? optional($row->applicationType)->name_ms
//                               ?? 'Pendaftaran Vesel & Peralatan Menangkap Ikan (PP-PPV-04-B)',
//             'submitted_at' => optional($row->created_at)?->format('Y-m-d'),
//             'status'       => [
//                 'code'  => $status->code ?? null,
//                 'label' => $status->name_ms
//                            ?? $status->name
//                            ?? $row->status
//                            ?? '-',
//             ],
//             'pin'          => optional($row->noPin)->pin_code,
//         ];
//     })->values();

//     return response()->json([
//         'status_codes' => array_values($requestedCodes),   // ✅ echo back what we actually used
//         'applications' => $payload,
//     ]);
// }

//     public function create()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }

//     public function applyDate()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-applyDate', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }


//     public function agreeVesselNumber(Request $request)
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         $applicationId = $request->query('application');
//         if (empty($applicationId)) {
//             return redirect()
//                 ->route('PP-PPV-04-B.Permohonan.index')
//                 ->with('error', 'Permohonan tidak ditemui.');
//         }

//         $ppv04b = Ppv04b::with('vessel')
//             ->whereKey($applicationId)
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         $agreement = ppv04b_agree_vessel_number::where('ppv04b_id', $ppv04b->getKey())->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-agreeVesselNumber', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',
//             'ppv04b',
//             'agreement',

//         ));
//     }


//      public function storeAgreeVesselNumber(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'              => ['required', 'string', 'exists:ppv04bs,id'],
//             'vessel_registration_no' => ['required', 'string', 'max:100'],
//             'owner_consent'          => ['required', 'in:1,0'],
//             'declaration'            => ['accepted'],
//         ], [
//             'owner_consent.required' => 'Sila pilih persetujuan pemilik.',
//             'declaration.accepted'   => 'Sila sahkan pengakuan sebelum menghantar.',
//         ]);

//         $user = $request->user();

//         $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         DB::transaction(function () use ($validated, $user, $ppv04b) {
//             $agreement = ppv04b_agree_vessel_number::firstOrNew([
//                 'ppv04b_id' => $ppv04b->getKey(),
//             ]);

//             if (! $agreement->exists) {
//                 $agreement->created_by = $user->id;
//             }

//             $agreement->fill([
//                 'vessel_registration_no' => $validated['vessel_registration_no'],
//                 'owner_consent'          => (bool) $validated['owner_consent'],
//                 'declaration'            => (bool) $validated['declaration'],
//                 'agreed_at'              => $validated['owner_consent'] === '1' ? now() : null,
//             ]);

//             $agreement->updated_by = $user->id;
//             $agreement->save();

//             CodeMaster::seed('ppv04b-TT', '230', 'Pemohon Setuju Nombor Vesel', 'Pemohon bersetuju dengan nombor vesel', 230);

//             $status230 = CodeMaster::where('type', 'ppv04b-TT')
//                 ->where('code', '230')
//                 ->first();

//             if ($status230) {
//                 $ppv04b->application_status_cm_id = $status230->id;
//             }

//             $ppv04b->status     = Ppv04b::STATUS_PENDING;
//             $ppv04b->updated_by = $user->id;
//             $ppv04b->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.Permohonan.index')
//             ->with('success', 'Persetujuan nombor vesel berjaya disimpan.');
//     }


//     public function registerInspection()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspection', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }

//     // tukar tarikh hob
//     public function registerInspectionhob()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspectionhob', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }

//     //page daftar tarikh LPI
//     public function registerInspectionLPI()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-registerInspectionLpi', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }

//     public function storeInspectionLPI(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'                 => ['required', 'string', 'exists:ppv04bs,id'],
//             'inspection_date_new_one'   => ['required', 'date'],
//             'inspection_time_new_one'   => ['nullable', 'date_format:H:i'],
//             'inspection_location_one'   => ['required', 'string', 'max:255'],
//             'inspection_declaration_one'=> ['accepted'],
//         ], [
//             'inspection_declaration_one.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
//         ]);

//         $user = auth()->user();

//         CodeMaster::seed('ppv04b-TT', '235', 'Pemohon Daftar Pemeriksaan LPI', 'Pemohon mendaftar pemeriksaan vesel LPI', 235);

//         $status235 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '235')
//             ->first();

//         $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         DB::transaction(function () use ($ppv04b, $user, $validated, $request, $status235) {
//             $applyDateLpi = Ppv04bApplyDateLpi::firstOrNew([
//                 'ppv04b_id' => $ppv04b->getKey(),
//             ]);

//             if (! $applyDateLpi->exists) {
//                 $applyDateLpi->created_by = $user->id;
//             }

//             $applyDateLpi->fill([
//                 'inspection_date_new_one'    => $validated['inspection_date_new_one'],
//                 'inspection_time_new_one'    => $validated['inspection_time_new_one'] ?? null,
//                 'inspection_location_one'    => $validated['inspection_location_one'],
//                 'inspection_declaration_one' => $request->boolean('inspection_declaration_one'),
//             ]);

//             $applyDateLpi->updated_by = $user->id;
//             $applyDateLpi->save();

//             if ($status235) {
//                 $ppv04b->application_status_cm_id = $status235->id;
//             }

//             $ppv04b->updated_by = $user->id;
//             $ppv04b->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.Permohonan.index')
//             ->with('success', 'Maklumat daftar pemeriksaan LPI berjaya dihantar.');
//     }


//     public function storeRegisterInspectionhob(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'                 => ['required', 'string', 'exists:ppv04bs,id'],
//             'inspection_date_new_one'   => ['required', 'date'],
//             'inspection_time_new_one'   => ['nullable', 'date_format:H:i'],
//             'inspection_location_one'   => ['required', 'string', 'max:255'],
//             'inspection_declaration_one'=> ['accepted'],
//         ], [
//             'inspection_declaration_one.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
//         ]);

//         $user = auth()->user();

//         CodeMaster::seed('ppv04b-TT', '233', 'Pemohon Tukar Tarikh Hob 2', 'Pemohon menukar tarikh dan masa pemeriksaan hob 2', 233);

//         $status233 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '233')
//             ->first();

//         $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         DB::transaction(function () use ($ppv04b, $user, $validated, $status233, $request) {
//             $applyDateTwo = Ppv04bApplyDateTwo::firstOrNew([
//                 'ppv04b_id' => $ppv04b->getKey(),
//             ]);

//             if (! $applyDateTwo->exists) {
//                 $applyDateTwo->created_by = $user->id;
//             }

//             $applyDateTwo->fill([
//                 'inspection_date_new_one'   => $validated['inspection_date_new_one'],
//                 'inspection_time_new_one'   => $validated['inspection_time_new_one'] ?? null,
//                 'inspection_location_one'   => $validated['inspection_location_one'],
//                 'inspection_declaration_one'=> $request->boolean('inspection_declaration_one'),
//             ]);

//             $applyDateTwo->updated_by = $user->id;
//             $applyDateTwo->save();

//             if ($status233) {
//                 $ppv04b->application_status_cm_id = $status233->id;
//             }

//             $ppv04b->updated_by = $user->id;
//             $ppv04b->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.Permohonan.index')
//             ->with('success', 'Maklumat tukar tarikh pemeriksaan hob 2 berjaya dihantar.');
//     }

//     public function uploadNewGA()
//     {
//         $user     = auth()->user();
//         $roleName = $user->roles()->pluck('name')->first();

//         $applicationTypeCode = $this->applicationType;
//         $applicationType     = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
//         $applicationTypeId   = CodeMaster::where('code', $applicationTypeCode)->value('id');

//         $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
//         $moduleName     = DB::table('modules')->where('url', $currentUrlPath)->first();

//         return view('app.application.PP_PPV_04_B.B.Pemohon.create-uploadNewGA', compact(
//             'user',
//             'roleName',
//             'applicationType',
//             'applicationTypeId',
//             'moduleName',

//         ));
//     }

//     public function storeuploadga(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'  => ['required', 'uuid', 'exists:ppv04bs,id'],
//             'ga_file'    => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
//             'declaration'=> ['accepted'],
//         ], [
//             'ppv04b_id.required' => 'Sila pilih permohonan yang sah untuk dimuat naik.',
//             'ppv04b_id.exists'   => 'Permohonan yang dipilih tidak ditemui.',
//             'ga_file.required'   => 'Sila pilih dokumen GA untuk dimuat naik.',
//             'ga_file.mimes'      => 'Format fail tidak dibenarkan. Pilih PDF, JPG, JPEG atau PNG.',
//             'ga_file.max'        => 'Saiz fail melebihi had maksimum 5MB.',
//             'declaration.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
//         ]);

//         $user = $request->user();

//         $ppv04b = Ppv04b::whereKey($validated['ppv04b_id'])
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         DB::transaction(function () use ($request, $user, $ppv04b) {
//             $gaDirectory = "ppv04b/{$ppv04b->id}/ga";
//             $file        = $request->file('ga_file');
//             $filename    = 'ga_' . now()->format('Ymd_His') . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

//             Storage::disk('public')->putFileAs($gaDirectory, $file, $filename);

//             $gaDocument = Ppv04bCheckGaDocument::firstOrNew([
//                 'ppv04b_id' => $ppv04b->getKey(),
//             ]);

//             if ($gaDocument->ga_file && $gaDocument->ga_file !== $filename) {
//                 $previousPath = $gaDirectory . '/' . $gaDocument->ga_file;
//                 if (Storage::disk('public')->exists($previousPath)) {
//                     Storage::disk('public')->delete($previousPath);
//                 }
//             }

//             if (! $gaDocument->exists) {
//                 $gaDocument->created_by = $user->id;
//             }

//             $gaDocument->fill([
//                 'ga_file'    => $filename,
//                 'declaration'=> $request->boolean('declaration'),
//             ]);

//             $gaDocument->updated_by = $user->id;
//             $gaDocument->save();

//             CodeMaster::seed('ppv04b-TT', '232', 'Pemohon Muat Naik GA Baharu', 'Pemohon memuat naik pelan GA baharu', 232);

//             $status232 = CodeMaster::where('type', 'ppv04b-TT')
//                 ->where('code', '232')
//                 ->first();

//             if ($status232) {
//                 $ppv04b->application_status_cm_id = $status232->id;
//             }

//             $ppv04b->updated_by = $user->id;
//             $ppv04b->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.Permohonan.index')
//             ->with('success', 'Dokumen GA berjaya dimuat naik.');
//     }


//     //saving store public 
//     public function storecreate(Request $request)
// {
//     // ---- 1) Validate --------------------------------------------------------
//     $validated = $request->validate([
//         // required four files (10 MB each)
//         'geran_vesel'                   => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
//         'lesen_vesel'                   => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
//         'dokumen_pembatalan_lesen'      => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
//         'surat_jual_beli_lesen_enjin'   => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',

//         // additional (optional) attachments (5 MB each)
//         'attachments'                   => 'array',
//         'attachments.*'                 => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
//         'file_descriptions'             => 'array',
//         'file_descriptions.*'           => 'nullable|string|max:255',

//         // declaration checkbox
//         'declaration'                   => 'accepted',
//     ], [
//         'declaration.accepted' => 'Anda mesti menandakan pengakuan penyataan.',
//     ]);

//     $userId = Auth::id();

//     // ---- 2) Resolve CodeMaster IDs -----------------------------------------
//     // // application_type: by code "PP-PPV-04-B"
//     // $applicationType = CodeMaster::where('type', 'application_type')
//     //     ->where('code', 'PP-PPV-04-B')
//     //     ->firstOrFail();

//     // // application_status: by type "ppv04b-TT" and code "201" (Permohonan Diterima)
//     // $status201 = CodeMaster::where('type', 'ppv04b-TT')
//     //     ->where('code', '201')
//     //     ->firstOrFail();

//     // Ensure application_type entry exists for "PP-PPV-04-B"
//     $applicationType = CodeMaster::firstOrNew([
//         'type' => 'application_type',
//         'code' => 'PP-PPV-04-B',
//     ]);

//     if (! $applicationType->exists) {
//         $applicationType->name = $applicationType->name ?? 'PP-PPV-04-B';
//         $applicationType->name_ms = $applicationType->name_ms
//             ?? 'Pendaftaran Vesel Dan Peralatan Menangkap Ikan Zon C';
//         $applicationType->order = $applicationType->order ?? 0;
//         $applicationType->created_by = $userId;
//     }

//     $applicationType->updated_by = $userId;
//     $applicationType->save();

//     // Ensure application_status entry exists (type "ppv04b-TT" code "201")
//     $status201 = CodeMaster::firstOrNew([
//         'type' => 'ppv04b-TT',
//         'code' => '201',
//     ]);

//     if (! $status201->exists) {
//         $status201->name = $status201->name ?? 'Permohonan Diterima';
//         $status201->name_ms = $status201->name_ms ?? 'Pemohon Permohonan diterima';
//         $status201->order = $status201->order ?? 201;
//         $status201->created_by = $userId;
//     }

//     $status201->updated_by = $userId;
//     $status201->save();



//     // ---- 3) Create everything in a transaction -----------------------------
//     // $userId = Auth::id();

//     $app = DB::transaction(function () use ($request, $validated, $userId, $applicationType, $status201) {

//         // 3a) Create new Ppv04b (UUID + reference_no auto from model boot)
//         $app = Ppv04b::create([
//             'user_id'                 => $userId,
//             'vessel_id'               => null, // set later if you have it on this page
//             'application_type_cm_id'  => $applicationType->id,
//             'application_status_cm_id'=> $status201->id,
//             'status'                  => Ppv04b::STATUS_PENDING,
//             'is_active'               => true,
//             'is_appeal'               => false,
//             'created_by'              => $userId,
//             'updated_by'              => $userId,
//         ]);

//         // Base storage locations
//         $supportingBaseDir   = "ppv04b/{$app->id}/supporting";
//         $attachmentsBaseDir  = "ppv04b/{$app->id}/supporting/attachments";

//         // Helper to store a single uploaded file & return the stored filename
//         $storeNamed = function ($file, string $prefix, string $dir) {
//             // sanitize + unique filename
//             $ext = $file->getClientOriginalExtension();
//             $name = $prefix . '_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.' . $ext;

//             Storage::disk('public')->putFileAs($dir, $file, $name);
//             return $name; // we only store the filename in DB (by design of your models)
//         };

//         // 3b) Save the four required files and create supporting_doc row
//         $supporting = ppv04b_supporting_doc::create([
//             'ppv04b_id'                          => $app->id,
//             'user_id'                            => $userId,
//             'geran_vesel'                        => $storeNamed($request->file('geran_vesel'), 'geran_vesel', $supportingBaseDir),
//             'lesen_vesel'                        => $storeNamed($request->file('lesen_vesel'), 'lesen_vesel', $supportingBaseDir),
//             'dokumen_pembatalan_lesen'           => $storeNamed($request->file('dokumen_pembatalan_lesen'), 'dokumen_pembatalan_lesen', $supportingBaseDir),
//             'surat_jual_beli_lesen_enjin'        => $storeNamed($request->file('surat_jual_beli_lesen_enjin'), 'surat_jual_beli_lesen_enjin', $supportingBaseDir),
//             'declaration'                        => true,
//             'submitted_at'                       => now(),
//         ]);

//         // 3c) Optional additional attachments (parallel arrays)
//         $files   = $request->file('attachments', []);
//         $labels  = $request->input('file_descriptions', []);

//         foreach ($files as $idx => $file) {
//             if (!$file) { continue; } // skip if empty row

//             $filename = $storeNamed($file, 'lampiran', $attachmentsBaseDir);
//             $desc     = $labels[$idx] ?? null;

//             ppv04b_supporting_doc_attachment::create([
//                 'supporting_doc_id' => $supporting->id,
//                 'ppv04b_id'         => $app->id,
//                 'description'       => $desc,
//                 'filename'          => $filename,
//                 'uploaded_by'       => $userId,
//             ]);
//         }

//         // 3d) Ensure final status/type are set (already set above, but keep here if you later
//         //     change logic to draft-first then finalize)
//         $app->application_type_cm_id   = $applicationType->id;
//         $app->application_status_cm_id = $status201->id;
//         $app->status                   = Ppv04b::STATUS_PENDING;
//         $app->updated_by               = $userId;
//         $app->save();

//         return $app;
//     });

//     // ---- 4) Redirect --------------------------------------------------------
//     return redirect()
//         ->route('PP-PPV-04-B.Permohonan.index');
//         // ->with('success', "Permohonan berjaya dihantar. Rujukan: {$app->reference_no}");
// }

//     //saving store public applyDate
//     public function storecreateapplydate(Request $request)
//     {
//         $validated = $request->validate([
//             'ppv04b_id'                 => ['required', 'string', 'exists:ppv04bs,id'],
//             'inspection_date'           => ['required', 'date'],
//             'inspection_time'           => ['nullable', 'date_format:H:i'],
//             'inspection_location'       => ['required', 'string', 'max:255'],
//             'inspection_remarks'        => ['nullable', 'string'],
//             'inspection_confirm_flag'   => ['nullable', 'in:sah,pinda'],
//             'inspection_date_new'       => ['nullable', 'date'],
//             'inspection_time_new'       => ['nullable', 'date_format:H:i'],
//             'inspection_location_new'   => ['nullable', 'string', 'max:255'],
//             'inspection_change_remarks' => ['nullable', 'string'],
//         ], [
//             'inspection_location.required' => 'Sila masukkan lokasi pemeriksaan.',
//         ]);

//         $user = auth()->user();

//         CodeMaster::seed('ppv04b-TT', '229', 'Pemohon Mohon Tarikh Pemeriksaan', 'Pemohon mengisi tarikh pemeriksaan dicadangkan', 229);
//         $status229 = CodeMaster::where('type', 'ppv04b-TT')
//             ->where('code', '229')
//             ->first();

//         $ppv04b = ppv04b::wherekey($validated['ppv04b_id'])
//             ->where('user_id', $user->id)
//             ->firstOrFail();

//         DB::transaction(function () use ($ppv04b, $user, $validated, $status229) {
//             $applyDate = ppv04b_apply_date::firstOrNew([
//                 'ppv04b_id' => $ppv04b->getkey(),
//             ]);

//             if (! $applyDate->exists) {
//                 $applyDate->created_by = $user->id;
//             }

//             $applyDate->fill([
//                 'inspection_date'           => $validated['inspection_date'],
//                 'inspection_time'           => $validated['inspection_time'] ?? null,
//                 'inspection_location'       => $validated['inspection_location'],
//                 'inspection_remarks'        => $validated['inspection_remarks'] ?? null,
//                 'inspection_confirm_flag'   => $validated['inspection_confirm_flag'] ?? null,
//                 'inspection_date_new'       => $validated['inspection_date_new'] ?? null,
//                 'inspection_time_new'       => $validated['inspection_time_new'] ?? null,
//                 'inspection_location_new'   => $validated['inspection_location_new'] ?? null,
//                 'inspection_change_remarks' => $validated['inspection_change_remarks'] ?? null,
//             ]);

//             $applyDate->updated_by = $user->id;
//             $applyDate->save();

//             if ($status229) {
//                 $ppv04b->application_status_cm_id = $status229->id;
//             }

//             $ppv04b->updated_by = $user->id;
//             $ppv04b->save();
//         });

//         return redirect()
//             ->route('PP-PPV-04-B.Permohonan.index')
//             ->with('success', 'Maklumat tarikh pemeriksaan berjaya dihantar.');
//     }
// }
