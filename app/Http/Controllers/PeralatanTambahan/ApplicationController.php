<?php

namespace App\Http\Controllers\PeralatanTambahan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Config\PeralatanTambahanRoles;
use App\Models\ProfileUser;
use Illuminate\Http\RedirectResponse;

class ApplicationController extends Controller
{
    /**
     * Accepted profile user types (case-insensitive) that represent applicants.
     */
    private const APPLICANT_USER_TYPES = [
        'PEMOHON',
        'PEMOHON LESEN VESEL (NELAYAN LAUT)',
        'PEMOHON LESEN VESEL (NELAYAN DARAT)',
        'PENGUSAHA SKL',
        '1',
        '2',
        '3',
    ];

    /**
     * Display dashboard of available actions for current user.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $roleCodes = PeralatanTambahanRoles::getUserRoleCodes($user);
        $isApplicant = $this->userHasApplicantAccess();
        $actions = $this->buildDashboardActions($user, $roleCodes, $isApplicant);
        $accessLabels = $this->buildAccessSummaryLabels($user, $roleCodes, $isApplicant);

        return view('peralatan-tambahan.dashboard', [
            'actions' => $actions,
            'accessLabels' => $accessLabels,
            'isApplicant' => $isApplicant,
            'roleCodes' => $roleCodes,
        ]);
    }

    /**
     * First page (vessel list) OR form (when ?vessel=<id>)
     */
    public function create(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $userId = auth()->id();

        // -------------------- STEP B (form) --------------------
        if ($request->filled('vessel')) {
            $vesselId = $request->string('vessel');

            // Authorize vessel against logged in profile/user
            $vessel = DB::table('vessels as v')
                ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
                ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
                ->where('pu.user_id', $userId)
                ->where('v.id', $vesselId)
                ->select([
                    'v.id',
                    'v.no_pendaftaran',
                    'v.negeri',
                    'v.daerah',
                    'v.pangkalan',
                    DB::raw("COALESCE(v.zon, '-') as zon"),
                    DB::raw("COALESCE(v.bil_enjin, 0) as bil_enjin"),
                    'v.license_start',
                    'v.license_end',
                    'v.is_active',
                ])
                ->first();

            abort_if(!$vessel, 404);

            // Prefill from latest application (draft or submitted)
            $latestApp = DB::table('pp_pt_01_applications')
                ->where('vessel_id', $vessel->id)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at')
                ->first();

            $prefill   = [];
            $appStatus = null;
            $canEdit = true;
            
            if ($latestApp) {
                $appStatus = $latestApp->status;
                $prefill   = (array) json_decode($latestApp->payload ?? '{}', true);
                
                // Check if user can edit based on workflow_status
                $canEdit = in_array($latestApp->workflow_status, ['DRAFT', 'RETURNED', null]) || 
                          in_array($latestApp->status, ['DRAFT', 'RETURNED_TO_USER']);
            }

            // Applicant display name
            $applicantName = optional(auth()->user())->name ?? '-';

            // Equipment type options - Get from cfg_licenses table if available
            $equipmentTypes = DB::table('cfg_licenses')
                ->where('is_active', 1)
                ->orderBy('license_parameter')
                ->select(['id', 'license_parameter as label'])
                ->get();
                
            // If no data in cfg_licenses, use default list
            if ($equipmentTypes->isEmpty()) {
                $equipmentTypes = collect([
                    'Pukat Tarik','Pukat Hanyut','Pukat Tangguk','Bubu','Pancing','Rawai','Sauk','Candat',
                ])->map(fn ($t) => (object) ['id' => $t, 'label' => $t]);
            }

            // Get latest review feedback if returned
            $latestReview = null;
            if ($appStatus === 'RETURNED_TO_USER' && $latestApp) {
                $latestReview = DB::table('pp_pt_01_reviews as r')
                    ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
                    ->where('r.application_id', $latestApp->id)
                    ->select(['r.*', 'u.name as reviewer_name'])
                    ->orderBy('r.reviewed_at', 'desc')
                    ->first();
            }

            return view('app.peralatan_tambahan.form', compact(
                'vessel', 'equipmentTypes', 'applicantName', 'prefill', 'appStatus', 'canEdit', 'latestReview', 'latestApp'
            ));
        }

        // -------------------- STEP A (application list) --------------------
        // Fetch all applications for this user
        $applications = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('pp_pt_01_rayuan as r', function ($join) {
                $join->on('a.id', '=', 'r.application_id')
                     ->whereRaw('r.id = (select id from pp_pt_01_rayuan where application_id = a.id order by created_at desc limit 1)');
            })
            ->where('pu.user_id', $userId)
            ->whereNull('a.deleted_at')
            ->select([
                'a.id',
                'a.reference_no',
                'a.status',
                'a.workflow_status',
                DB::raw('a.submitted_at as submitted_at'),
                DB::raw('a.created_at as created_at'),
                'a.vessel_id',
                'v.no_pendaftaran as vessel_no',
                'v.zon',
                'r.id as rayuan_id',
                'r.status as rayuan_status',
                'r.workflow_status as rayuan_workflow_status'
            ])
            ->orderBy('a.created_at')
            ->get();

        // Get available vessels for the modal (vessels without active applications)
        $activeVesselIds = $applications->pluck('vessel_id')->toArray();
        $availableVessels = DB::table('vessels as v')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('v.is_active', 1)
            ->whereNotIn('v.id', $activeVesselIds)
            ->select([
                'v.id',
                'v.no_pendaftaran',
                'v.negeri',
                'v.daerah',
                'v.zon',
            ])
            ->orderBy('v.no_pendaftaran')
            ->get();

        return view('app.peralatan_tambahan.create', compact('applications', 'availableVessels'));
    }

    /**
     * Create draft application immediately
     */
    public function createDraft(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $userId = auth()->id();

        // Get user's first vessel
        $vessel = DB::table('vessels as v')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('v.is_active', 1)
            ->select('v.id')
            ->first();

        if (!$vessel) {
            return redirect()->route('peralatan-tambahan.create')
                ->with('error', 'Tiada vessel dijumpai untuk membuat permohonan.');
        }

        // Check if there's already a draft for this user
        $existingDraft = DB::table('pp_pt_01_applications')
            ->where('vessel_id', $vessel->id)
            ->where('status', 'DRAFT')
            ->whereNull('deleted_at')
            ->first();

        if ($existingDraft) {
            return redirect()->route('peralatan-tambahan.create')
                ->with('show_draft_exists_modal', true);
        }

        // Generate short reference number (temporary, for draft only)
        $draftRef = 'DRF-' . strtoupper(substr(Str::random(6), 0, 6));

        // Create new draft application
        $appId = (string) Str::uuid();
        DB::table('pp_pt_01_applications')->insert([
            'id' => $appId,
            'vessel_id' => $vessel->id,
            'reference_no' => $draftRef,
            'status' => 'DRAFT',
            'workflow_status' => 'DRAFT',
            'payload' => json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
            'created_by' => $userId,
        ]);

        return redirect()->route('peralatan-tambahan.create');
    }

    /**
     * Save or Submit
     */
    public function store(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $request->validate([
            'vessel_id'             => ['required', 'string'],
            'equipment_type'        => ['required', 'string'],
            'remarks'               => ['required', 'string', 'max:500'],
            'supporting_documents'  => ['nullable', 'array'],
            'supporting_documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'], // Max 5MB per file
            'deleted_documents'     => ['nullable', 'string'],
        ]);

        $isSave = $request->input('action') === 'save';
        $eqId   = (string) $request->string('equipment_type');

        // Get equipment label from cfg_licenses if available
        $equipment = DB::table('cfg_licenses')->where('id', $eqId)->first();
        $eqLabel = $equipment ? $equipment->license_parameter : $eqId;

        // Get existing documents from previous save
        $app = DB::table('pp_pt_01_applications')
            ->whereNull('deleted_at')
            ->where('vessel_id', (string) $request->string('vessel_id'))
            ->orderByDesc('created_at')
            ->first();

        $existingDocuments = [];
        if ($app) {
            $existingPayload = json_decode($app->payload ?? '{}', true);
            $existingDocuments = $existingPayload['supporting_documents'] ?? [];
        }

        // Handle document deletion
        $deletedIndexes = [];
        if ($request->filled('deleted_documents')) {
            $deletedIndexes = json_decode($request->input('deleted_documents'), true) ?? [];

            // Delete files from storage and remove from existing documents
            foreach ($deletedIndexes as $index) {
                if (isset($existingDocuments[$index])) {
                    $docPath = $existingDocuments[$index]['path'] ?? null;
                    if ($docPath && Storage::disk('public')->exists($docPath)) {
                        Storage::disk('public')->delete($docPath);
                    }
                }
            }

            // Remove deleted documents from array
            $existingDocuments = array_values(array_filter($existingDocuments, function($doc, $index) use ($deletedIndexes) {
                return !in_array($index, $deletedIndexes);
            }, ARRAY_FILTER_USE_BOTH));
        }

        // Handle new file uploads
        $uploadedFiles = [];
        if ($request->hasFile('supporting_documents')) {
            foreach ($request->file('supporting_documents') as $file) {
                if ($file->isValid()) {
                    // Generate unique filename
                    $filename = 'peralatan_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();

                    // Store file in storage/app/public/peralatan-tambahan/
                    $path = $file->storeAs('peralatan-tambahan', $filename, 'public');

                    $uploadedFiles[] = [
                        'original_name' => $file->getClientOriginalName(),
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $file->getSize(),
                        'uploaded_at' => now()->toISOString()
                    ];
                }
            }
        }

        // Merge existing and new documents
        $allDocuments = array_merge($existingDocuments, $uploadedFiles);

        $payload = [
            'equipment_type_id'    => $eqId,
            'equipment_type_label' => $eqLabel,
            'remarks'              => (string) $request->string('remarks'),
            'supporting_documents' => $allDocuments,
        ];

        // Get the latest app for this vessel
        $app = DB::table('pp_pt_01_applications')
            ->whereNull('deleted_at')
            ->where('vessel_id', (string) $request->string('vessel_id'))
            ->orderByDesc('created_at')
            ->first();

        $now = now();
        
        // Generate auto-increment reference number if submitting
        $referenceNo = null;
        if (!$isSave) {
            // Get the latest reference number
            $latestRef = DB::table('pp_pt_01_applications')
                ->whereNotNull('reference_no')
                ->where('reference_no', 'LIKE', 'PLPT%')
                ->orderByDesc('reference_no')
                ->value('reference_no');

            if ($latestRef) {
                // Extract number from PLPT0001 format and increment
                $number = (int) substr($latestRef, 4);
                $nextNumber = $number + 1;
            } else {
                // First reference number
                $nextNumber = 1;
            }

            $referenceNo = 'PLPT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        }

        if ($app) {
            // Check if user can edit this application
            $canEdit = in_array($app->workflow_status, ['DRAFT', 'RETURNED', null]) || 
                      in_array($app->status, ['DRAFT', 'RETURNED_TO_USER']);
            if (!$canEdit) {
                return back()->with('error', 'Permohonan ini tidak boleh diubah.');
            }
            
            $updateData = [
                'payload'      => json_encode($payload),
                'updated_at'   => $now,
            ];
            
            if ($isSave) {
                $updateData['status'] = 'DRAFT';
                $updateData['workflow_status'] = 'DRAFT';
                $updateData['current_stage'] = null;
            } else {
                // When submitting, set it for FAD to review
                $updateData['status'] = 'SUBMITTED';
                $updateData['workflow_status'] = 'IN_PROGRESS';
                $updateData['current_stage'] = 'FAD'; // FAD will see this for review
                $updateData['submitted_at'] = $now;
                $updateData['reference_no'] = $referenceNo ?: $app->reference_no;
                $updateData['submitted_by'] = Auth::id();
            }
            
            DB::table('pp_pt_01_applications')
                ->where('id', $app->id)
                ->update($updateData);
                
            $appId = $app->id;
        } else {
            // New application
            $appId = (string) Str::uuid();
            $insertData = [
                'id'           => $appId,
                'vessel_id'    => (string) $request->string('vessel_id'),
                'payload'      => json_encode($payload),
                'reference_no' => $referenceNo,
                'created_at'   => $now,
                'updated_at'   => $now,
                'created_by'   => Auth::id(),
            ];
            
            if ($isSave) {
                $insertData['status'] = 'DRAFT';
                $insertData['workflow_status'] = 'DRAFT';
                $insertData['current_stage'] = null;
                $insertData['submitted_at'] = null;
            } else {
                // When submitting, set it for FAD to review
                $insertData['status'] = 'SUBMITTED';
                $insertData['workflow_status'] = 'IN_PROGRESS';
                $insertData['current_stage'] = 'FAD'; // FAD will see this for review
                $insertData['submitted_at'] = $now;
                $insertData['submitted_by'] = Auth::id();
            }
            
            DB::table('pp_pt_01_applications')->insert($insertData);
        }

        $message = $isSave ? 'Draf permohonan telah disimpan.' : 'Permohonan berjaya dihantar.';

        // If save action, stay on current page with success message
        if ($isSave) {
            return redirect()
                ->route('peralatan-tambahan.create', ['vessel' => (string) $request->string('vessel_id')])
                ->with('success', $message);
        }

        // If submitted and approved/rejected, redirect to result page
        if (!$isSave && in_array($app->status ?? '', ['APPROVED', 'REJECTED'])) {
            return redirect()
                ->route('peralatan-tambahan.show', $appId);
        }

        // If submitted, redirect to list page with success message for modal
        return redirect()
            ->route('peralatan-tambahan.create')
            ->with('success', $message);
    }

    /**
     * Show application result with PIN (for approved applications)
     */
    public function showResult(string $id)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $userId = auth()->id();
        
        // Get application with vessel info
        $app = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $id)
            ->select([
                'a.*',
                'v.no_pendaftaran as vessel_no',
                'v.negeri as vessel_state',
                'v.daerah as vessel_district',
                'v.pangkalan as vessel_base'
            ])
            ->first();
            
        if (!$app) {
            return redirect()->route('peralatan-tambahan.create')
                ->with('error', 'Permohonan tidak dijumpai.');
        }
        
        $payload = (array) json_decode($app->payload ?? '{}', true);
        
        // Get latest review for result message
        $latestReview = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->where('r.application_id', $id)
            ->select(['r.*', 'u.name as reviewer_name'])
            ->orderBy('r.reviewed_at', 'desc')
            ->first();
        
        // Check for rayuan decision - get latest rayuan status
        $rayuan = DB::table('pp_pt_01_rayuan')
            ->where('application_id', $id)
            ->orderBy('created_at', 'desc')
            ->first();
        
        // If rayuan is approved, show rayuan approval instead of original rejection
        if ($rayuan && $rayuan->workflow_status === 'COMPLETED' && $rayuan->status === 'APPROVED') {
            $app->status = 'APPROVED'; // Override to show approval
            $app->rayuan_approved = true; // Flag to indicate this is rayuan approval
            $app->rayuan_reference_no = $rayuan->reference_no;
            $app->rayuan_date = $rayuan->updated_at;
        }
        
        return view('app.peralatan_tambahan.result', compact('app', 'payload', 'latestReview', 'rayuan'));
    }

    // Placeholder methods for compatibility
    public function edit(string $id)   
    { 
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        // Redirect to create with vessel parameter for editing
        $app = DB::table('pp_pt_01_applications')->where('id', $id)->first();
        if ($app) {
            return redirect()->route('peralatan-tambahan.create', ['vessel' => $app->vessel_id]);
        }
        return back(); 
    }
    
    public function update(Request $r, string $id) 
    { 
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        // Update is handled in store method
        return $this->store($r); 
    }
    
    public function submit(string $id) 
    { 
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $app = DB::table('pp_pt_01_applications')->where('id', $id)->first();
        
        if (!$app) {
            return back()->with('error', 'Permohonan tidak dijumpai.');
        }
        
        // Generate auto-increment reference number for submission
        // Get the latest reference number
        $latestRef = DB::table('pp_pt_01_applications')
            ->whereNotNull('reference_no')
            ->where('reference_no', 'LIKE', 'PLPT%')
            ->orderByDesc('reference_no')
            ->value('reference_no');

        if ($latestRef) {
            // Extract number from PLPT0001 format and increment
            $number = (int) substr($latestRef, 4);
            $nextNumber = $number + 1;
        } else {
            // First reference number
            $nextNumber = 1;
        }

        $referenceNo = 'PLPT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        
        DB::table('pp_pt_01_applications')
            ->where('id', $id)
            ->update([
                'status' => 'SUBMITTED',
                'workflow_status' => 'IN_PROGRESS',
                'current_stage' => 'FAD',
                'submitted_at' => now(),
                'reference_no' => $referenceNo,
                'submitted_by' => Auth::id(),
                'updated_at' => now()
            ]);
            
        return redirect()
            ->route('peralatan-tambahan.create')
            ->with('success', 'Permohonan telah dihantar.');
    }
    
    /**
     * View application in readonly mode with decision tab
     */
    public function viewDecision(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $applicationId = $request->get('application');
        $userId = auth()->id();

        if (!$applicationId) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Application ID tidak dijumpai.');
        }

        // Get the specific application by ID
        $application = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $applicationId)
            ->whereIn('a.status', ['APPROVED', 'REJECTED'])
            ->select([
                'a.*',
                'v.id as vessel_id',
                'v.no_pendaftaran',
                'v.negeri',
                'v.daerah',
                'v.pangkalan',
                DB::raw("COALESCE(v.zon, '-') as zon"),
                DB::raw("COALESCE(v.bil_enjin, 0) as bil_enjin"),
                'v.license_start',
                'v.license_end',
                'v.is_active',
            ])
            ->first();

        if (!$application) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Permohonan tidak dijumpai.');
        }

        // Prepare vessel object
        $vessel = (object) [
            'id' => $application->vessel_id,
            'no_pendaftaran' => $application->no_pendaftaran,
            'negeri' => $application->negeri,
            'daerah' => $application->daerah,
            'pangkalan' => $application->pangkalan,
            'zon' => $application->zon,
            'bil_enjin' => $application->bil_enjin,
            'license_start' => $application->license_start,
            'license_end' => $application->license_end,
            'is_active' => $application->is_active,
        ];

        // Get payload data
        $prefill = (array) json_decode($application->payload ?? '{}', true);
        $appStatus = $application->status;
        $canEdit = false; // Always readonly for approved/rejected
        $latestApp = $application;

        // Applicant display name
        $applicantName = optional(auth()->user())->name ?? '-';

        // Equipment type options
        $equipmentTypes = DB::table('cfg_licenses')
            ->where('is_active', 1)
            ->orderBy('license_parameter')
            ->select(['id', 'license_parameter as label'])
            ->get();

        if ($equipmentTypes->isEmpty()) {
            $equipmentTypes = collect([
                'Pukat Tarik','Pukat Hanyut','Pukat Tangguk','Bubu','Pancing','Rawai','Sauk','Candat',
            ])->map(fn ($t) => (object) ['id' => $t, 'label' => $t]);
        }

        // Get latest review (if any)
        $latestReview = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->where('r.application_id', $application->id)
            ->select(['r.*', 'u.name as reviewer_name'])
            ->orderBy('r.reviewed_at', 'desc')
            ->first();

        // Check for rayuan
        $rayuan = DB::table('pp_pt_01_rayuan')
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->first();

        return view('app.peralatan_tambahan.view_decision', compact(
            'vessel', 'equipmentTypes', 'applicantName', 'prefill', 'appStatus', 'canEdit', 'latestReview', 'latestApp', 'rayuan'
        ));
    }

    /**
     * Show decision result (Surat Keputusan) for approved/rejected applications
     */
    public function result(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $applicationId = $request->get('application');
        $userId = auth()->id();

        if (!$applicationId) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Application ID tidak dijumpai.');
        }

        // Get the specific application by ID
        $application = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $applicationId)
            ->whereIn('a.status', ['APPROVED', 'REJECTED'])
            ->select([
                'a.*',
                'v.no_pendaftaran as vessel_no',
                'v.daerah as vessel_district',
                'pu.name as applicant_name',
                'pu.address1 as applicant_address_1',
                'pu.address2 as applicant_address_2',
                'pu.address3 as applicant_address_3'
            ])
            ->first();

        if (!$application) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Keputusan permohonan tidak dijumpai.');
        }

        // Get equipment type from payload
        $payload = json_decode($application->payload, true);

        // Get latest review for decision context
        $latestReview = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->where('r.application_id', $application->id)
            ->orderByDesc('r.reviewed_at')
            ->select(['r.*', 'u.name as reviewer_name'])
            ->first();

        // Check for rayuan decision - get latest rayuan status
        $rayuan = DB::table('pp_pt_01_rayuan')
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->first();

        // If rayuan is approved, show rayuan approval instead of original rejection
        if ($rayuan && $rayuan->workflow_status === 'COMPLETED' && $rayuan->status === 'APPROVED') {
            $application->status = 'APPROVED'; // Override to show approval
            $application->rayuan_approved = true; // Flag to indicate this is rayuan approval
            $application->rayuan_reference_no = $rayuan->reference_no;
            $application->rayuan_date = $rayuan->updated_at;
        }

        return view('app.peralatan_tambahan.result', [
            'app' => $application,
            'payload' => $payload,
            'latestReview' => $latestReview,
            'rayuan' => $rayuan
        ]);
    }
    
    /**
     * Show rayuan (appeal) form for rejected applications
     */
    public function rayuan(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        \Log::info('Rayuan GET method accessed', ['request_params' => $request->all()]);
        
        $applicationId = $request->get('application');
        $userId = auth()->id();
        
        if (!$applicationId) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Application ID tidak dijumpai.');
        }
        
        // Get the rejected application
        $application = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $applicationId)
            ->where('a.status', 'REJECTED')
            ->select([
                'a.*',
                'v.no_pendaftaran as vessel_no',
                'pu.name as applicant_name'
            ])
            ->first();
            
        if (!$application) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Permohonan yang ditolak tidak dijumpai.');
        }
        
        // Get equipment type from payload
        $payload = json_decode($application->payload, true);
        
        // Get latest review for rejection reason
        $latestReview = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->where('r.application_id', $applicationId)
            ->select(['r.*', 'u.name as reviewer_name'])
            ->orderBy('r.reviewed_at', 'desc')
            ->first();
        
        return view('app.peralatan_tambahan.rayuan', [
            'application' => $application,
            'payload' => $payload,
            'latestReview' => $latestReview
        ]);
    }
    
    /**
     * Submit rayuan (appeal) for rejected application
     */
    public function submitRayuan(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $request->validate([
            'application_id' => 'required|exists:pp_pt_01_applications,id',
            'justification' => 'required|string|max:2000',
            'lampiran' => 'nullable|array',
            'lampiran.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120', // 5MB max per file
        ]);

        $userId = auth()->id();
        $applicationId = $request->application_id;

        // Verify user owns this application
        $application = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $applicationId)
            ->where('a.status', 'REJECTED')
            ->first();

        if (!$application) {
            return back()->with('error', 'Permohonan tidak dijumpai atau tidak sah.');
        }

        DB::beginTransaction();

        try {
            // Create rayuan record with auto-increment reference number
            $rayuanId = (string) Str::uuid();

            // Get the latest rayuan reference number
            $latestRef = DB::table('pp_pt_01_rayuan')
                ->whereNotNull('reference_no')
                ->where('reference_no', 'LIKE', 'RYPT%')
                ->orderByDesc('reference_no')
                ->value('reference_no');

            if ($latestRef) {
                // Extract number from RYPT0001 format and increment
                $number = (int) substr($latestRef, 4);
                $nextNumber = $number + 1;
            } else {
                // First rayuan reference number
                $nextNumber = 1;
            }

            $referenceNo = 'RYPT' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            DB::table('pp_pt_01_rayuan')->insert([
                'id' => $rayuanId,
                'application_id' => $applicationId,
                'justification' => $request->justification,
                'status' => 'SUBMITTED',
                'workflow_status' => 'IN_PROGRESS',
                'current_stage' => 'FAN',
                'reference_no' => $referenceNo,
                'submitted_at' => now(),
                'submitted_by' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update application status to reflect rayuan submission
            DB::table('pp_pt_01_applications')
                ->where('id', $applicationId)
                ->update([
                    'workflow_status' => 'RAYUAN_IN_PROGRESS',
                    'updated_at' => now()
                ]);

            // Handle lampiran uploads
            if ($request->hasFile('lampiran')) {
                foreach ($request->file('lampiran') as $file) {
                    if ($file->isValid()) {
                        // Generate unique filename
                        $filename = 'rayuan_' . time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

                        // Store file in storage/app/public/rayuan-lampiran/
                        $path = $file->storeAs('rayuan-lampiran', $filename, 'public');

                        // Save to database
                        DB::table('pp_pt_01_rayuan_lampiran')->insert([
                            'id' => (string) Str::uuid(),
                            'rayuan_id' => $rayuanId,
                            'original_name' => $file->getClientOriginalName(),
                            'filename' => $filename,
                            'path' => $path,
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('peralatan-tambahan.create')
                ->with('success', 'Rayuan telah dihantar.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show edit rayuan form when returned to user
     */
    public function editRayuan(string $rayuanId)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $userId = auth()->id();
        
        // Get the rayuan with application details
        $rayuan = DB::table('pp_pt_01_rayuan as r')
            ->join('pp_pt_01_applications as a', 'a.id', '=', 'r.application_id')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('r.id', $rayuanId)
            ->where('r.workflow_status', 'CANCELLED') // Only allow editing returned rayuan
            ->where('r.status', 'RETURNED_TO_USER')
            ->select([
                'r.*',
                'a.reference_no',
                'a.vessel_id',
                'v.no_pendaftaran as vessel_no',
                'a.payload'
            ])
            ->first();

        if (!$rayuan) {
            return redirect()->route('peralatan-tambahan.create')
                ->with('error', 'Rayuan tidak dijumpai atau tidak boleh diubah.');
        }

        // Get application payload for equipment type
        $payload = json_decode($rayuan->payload, true);
        
        // Note: No separate rayuan review table exists
        $latestReview = null;

        return view('app.peralatan_tambahan.edit_rayuan', [
            'rayuan' => $rayuan,
            'application' => (object)[
                'id' => $rayuan->application_id,
                'reference_no' => $rayuan->reference_no,
                'vessel_no' => $rayuan->vessel_no
            ],
            'payload' => $payload,
            'latestReview' => $latestReview
        ]);
    }

    /**
     * Update rayuan when returned to user
     */
    public function updateRayuan(Request $request, string $rayuanId)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        \Log::info('UpdateRayuan method called', [
            'rayuan_id' => $rayuanId,
            'user_id' => auth()->id(),
            'request_data' => $request->all()
        ]);

        $request->validate([
            'justification' => 'required|string|max:2000',
            'acknowledgment' => 'required|accepted'
        ]);

        $userId = auth()->id();

        DB::beginTransaction();
        
        try {
            // Verify rayuan ownership and status
            $rayuan = DB::table('pp_pt_01_rayuan as r')
                ->join('pp_pt_01_applications as a', 'a.id', '=', 'r.application_id')
                ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
                ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
                ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
                ->where('pu.user_id', $userId)
                ->where('r.id', $rayuanId)
                ->where('r.workflow_status', 'CANCELLED')
                ->where('r.status', 'RETURNED_TO_USER')
                ->select(['r.*', 'a.vessel_id'])
                ->first();

            \Log::info('Rayuan verification result', [
                'rayuan_found' => $rayuan ? 'yes' : 'no',
                'rayuan_data' => $rayuan
            ]);

            if (!$rayuan) {
                throw new \Exception('Rayuan tidak dijumpai atau tidak boleh diubah.');
            }

            // Update rayuan with new justification and restart workflow
            $updateResult = DB::table('pp_pt_01_rayuan')
                ->where('id', $rayuanId)
                ->update([
                    'justification' => $request->justification,
                    'workflow_status' => 'IN_PROGRESS',
                    'status' => 'SUBMITTED',
                    'current_stage' => 'FAN', // Restart from FAN
                    'updated_at' => now()
                ]);

            // Update application status to reflect rayuan resubmission
            DB::table('pp_pt_01_applications')
                ->where('id', $rayuan->application_id)
                ->update([
                    'workflow_status' => 'RAYUAN_IN_PROGRESS',
                    'updated_at' => now()
                ]);

            \Log::info('Rayuan updated', [
                'rayuan_id' => $rayuanId,
                'update_result' => $updateResult,
                'vessel_id' => $rayuan->vessel_id
            ]);

            DB::commit();

            return redirect()
                ->route('peralatan-tambahan.create')
                ->with('success', 'Rayuan yang dikemaskini telah dihantar.');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Download decision letter as PDF
     */
    public function downloadDecision(Request $request)
    {
        if ($response = $this->ensureApplicantAccess()) {
            return $response;
        }

        $applicationId = $request->get('application');
        $userId = auth()->id();

        if (!$applicationId) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Application ID tidak dijumpai.');
        }

        // Get the specific application by ID
        $application = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
            ->join('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->where('pu.user_id', $userId)
            ->where('a.id', $applicationId)
            ->whereIn('a.status', ['APPROVED', 'REJECTED'])
            ->select([
                'a.*',
                'v.no_pendaftaran as vessel_no',
                'v.daerah as vessel_district',
                'pu.name as applicant_name',
                'pu.address1 as applicant_address_1',
                'pu.address2 as applicant_address_2',
                'pu.address3 as applicant_address_3'
            ])
            ->first();

        if (!$application) {
            return redirect()->route('peralatan-tambahan.create')->with('error', 'Keputusan permohonan tidak dijumpai.');
        }

        // Get equipment type from payload
        $payload = json_decode($application->payload, true);

        // Get latest review for decision context
        $latestReview = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->where('r.application_id', $application->id)
            ->orderByDesc('r.reviewed_at')
            ->select(['r.*', 'u.name as reviewer_name'])
            ->first();

        // Check for rayuan decision
        $rayuan = DB::table('pp_pt_01_rayuan')
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->first();

        // If rayuan is approved, show rayuan approval instead of original rejection
        if ($rayuan && $rayuan->workflow_status === 'COMPLETED' && $rayuan->status === 'APPROVED') {
            $application->status = 'APPROVED';
            $application->rayuan_approved = true;
            $application->rayuan_reference_no = $rayuan->reference_no;
            $application->rayuan_date = $rayuan->updated_at;
        }

        // Load the result view and convert to PDF
        $pdf = \PDF::loadView('app.peralatan_tambahan.result_pdf', [
            'app' => $application,
            'payload' => $payload,
            'latestReview' => $latestReview,
            'rayuan' => $rayuan
        ]);

        $filename = 'Surat_Keputusan_' . $application->reference_no . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Ensure current user is allowed to act as applicant.
     */
    private function ensureApplicantAccess(): ?RedirectResponse
    {
        if ($this->userHasApplicantAccess()) {
            return null;
        }

        return $this->applicantAccessDeniedResponse();
    }

    private function applicantAccessDeniedResponse(): RedirectResponse
    {
        return redirect()
            ->route('peralatan-tambahan.index')
            ->with('error', 'Akses sebagai pemohon diperlukan untuk tindakan ini.');
    }

    private function userHasApplicantAccess(): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->is_admin) {
            return true;
        }

        if (! empty(PeralatanTambahanRoles::getUserRoleCodes($user))) {
            return false;
        }

        $types = ProfileUser::where('user_id', $user->id)
            ->pluck('user_type')
            ->map(fn ($type) => strtoupper((string) $type))
            ->all();

        foreach ($types as $type) {
            if (in_array($type, self::APPLICANT_USER_TYPES, true)) {
                return true;
            }
        }

        return false;
    }

    private function buildDashboardActions($user, array $roleCodes, bool $isApplicant): array
    {
        $definitions = [
            [
                'key' => 'apply',
                'label' => 'Permohonan Lesen Peralatan Tambahan',
                'description' => 'Hantar permohonan baharu, kemas kini draf dan semak keputusan.',
                'route' => route('peralatan-tambahan.create'),
                'category' => 'Pemohon',
                'applicant' => true,
                'sequence' => 10,
            ],
            [
                'key' => 'review',
                'label' => 'Semakan Permohonan',
                'description' => 'Semak permohonan mengikut peringkat dan rekod keputusan.',
                'route' => route('peralatan-tambahan.semakan.index'),
                'roles' => ['FAD', 'KDP', 'FAN', 'KCSPTN', 'PPN'],
                'category' => 'Pegawai',
                'sequence' => 20,
            ],
            [
                'key' => 'payment',
                'label' => 'Pengurusan Bayaran',
                'description' => 'Rekod dan sahkan bayaran permohonan.',
                'route' => route('peralatan-tambahan.bayaran.index'),
                'roles' => ['FAD', 'KDP'],
                'category' => 'Pegawai',
                'sequence' => 30,
            ],
            [
                'key' => 'print',
                'label' => 'Cetak Lesen',
                'description' => 'Cetak dan sahkan lesen selepas bayaran disahkan.',
                'route' => route('peralatan-tambahan.cetak-lesen.index'),
                'roles' => ['KDP'],
                'category' => 'Pegawai',
                'sequence' => 40,
            ],
        ];

        $filtered = collect($definitions)->filter(function ($action) use ($user, $roleCodes, $isApplicant) {
            if (! empty($action['applicant'])) {
                return $isApplicant || ($user && $user->is_admin);
            }

            if (! empty($action['roles'])) {
                if ($user && $user->is_admin) {
                    return true;
                }

                return count(array_intersect($roleCodes, $action['roles'])) > 0;
            }

            return true;
        })->map(function ($action) use ($user, $roleCodes, $isApplicant) {
            $allLabels = [];

            if (! empty($action['roles'])) {
                $allLabels = array_merge(
                    $allLabels,
                    PeralatanTambahanRoles::mapCodesToNames($action['roles'])
                );
            }

            if (! empty($action['applicant'])) {
                $allLabels[] = 'Pemohon';
            }

            $visibleLabels = $allLabels;

            if (! ($user && $user->is_admin)) {
                $visibleLabels = [];

                if (! empty($action['roles'])) {
                    $visibleLabels = array_merge(
                        $visibleLabels,
                        PeralatanTambahanRoles::mapCodesToNames(array_intersect($action['roles'], $roleCodes))
                    );
                }

                if (! empty($action['applicant']) && $isApplicant) {
                    $visibleLabels[] = 'Pemohon';
                }
            }

            $action['access_labels'] = array_values(array_unique($allLabels));
            $action['visible_labels'] = array_values(array_unique($visibleLabels));

            return $action;
        })->sortBy('sequence')->values()->all();

        return $filtered;
    }

    private function buildAccessSummaryLabels($user, array $roleCodes, bool $isApplicant): array
    {
        $labels = [];

        if ($isApplicant) {
            $labels[] = 'Pemohon';
        }

        $labels = array_merge($labels, PeralatanTambahanRoles::mapCodesToNames($roleCodes));

        if ($user && $user->is_admin) {
            $labels[] = 'Pentadbir Sistem';
        }

        return array_values(array_unique($labels));
    }
}
