<?php

namespace App\Http\Controllers\PeralatanTambahan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Config\PeralatanTambahanRoles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PeralatanTambahanDecisionMail;

class ReviewController extends Controller
{
    /**
     * Get user's role for this workflow
     */
    private function getUserRole()
    {
        return PeralatanTambahanRoles::getUserRoleCode(Auth::user());
    }
    
    /**
     * Check if user can access this application for review
     */
    private function canReviewApplication($application)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return false;
        }
        
        // Check if application is at the right stage for this user's role
        return $application->current_stage === $userRole;
    }
    
    /**
     * Generate PIN number for approved application
     */
    private function generatePIN()
    {
        // Generate 7-digit alphanumeric PIN
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $pin = '';
        for ($i = 0; $i < 7; $i++) {
            $pin .= $characters[rand(0, strlen($characters) - 1)];
        }
        
        // Check if PIN already exists
        $exists = DB::table('pp_pt_01_applications')
            ->where('pin_number', $pin)
            ->exists();
            
        if ($exists) {
            return $this->generatePIN(); // Recursively generate new PIN
        }
        
        return $pin;
    }
    
    /**
     * Handle Tindakan tab review action submission.
     */
    public function submitAction(Request $request)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return back()->with('error', 'Anda tidak mempunyai kebenaran untuk membuat semakan.');
        }
        
        $roleConfig = PeralatanTambahanRoles::getRoleConfig($userRole);
        
        // Validate based on role actions
        $validActions = array_keys($roleConfig['actions']);
        
        $validationRules = [
            'action_type'     => 'required|in:' . implode(',', $validActions),
            'application_id'  => 'required',
            'ulasan'          => 'nullable|string|max:1000',
        ];
        
        // Make ulasan required for KDP decisions in regular applications
        if ($userRole === 'KDP') {
            $validationRules['ulasan'] = 'required|string|max:1000';
        }
        
        $request->validate($validationRules);

        DB::beginTransaction();
        
        try {
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $request->application_id)
                ->first();
                
            if (!$application) {
                throw new \Exception('Permohonan tidak dijumpai.');
            }
            
            if (!$this->canReviewApplication($application)) {
                throw new \Exception('Permohonan ini tidak dalam peringkat semakan anda.');
            }
            
            // Create or update review record
            $reviewId = DB::table('pp_pt_01_reviews')
                ->where('application_id', $request->application_id)
                ->where('role_code', $userRole)
                ->value('id');
                
            $reviewData = [
                'status' => strtoupper($request->action_type),
                'remarks' => $request->ulasan,
                'reviewer_id' => Auth::id(),
                'reviewed_at' => now(),
                'updated_at' => now()
            ];
                
            if ($reviewId) {
                // Update existing review
                DB::table('pp_pt_01_reviews')
                    ->where('id', $reviewId)
                    ->update($reviewData);
            } else {
                // Create new review
                $reviewData['id'] = Str::uuid();
                $reviewData['application_id'] = $request->application_id;
                $reviewData['role_code'] = $userRole;
                $reviewData['created_at'] = now();
                
                DB::table('pp_pt_01_reviews')->insert($reviewData);
            }
            
            // Determine next stage based on action
            $nextStage = null;
            $workflowStatus = 'IN_PROGRESS';
            $applicationStatus = 'REVIEWED_BY_' . $userRole;
            $pin = null;
            
            if ($userRole === 'FAD') {
                if ($request->action_type === 'lengkap') {
                    // Move to KDP
                    $nextStage = 'KDP';
                    $applicationStatus = 'REVIEWED_BY_FAD';
                } else {
                    // Tak Lengkap - Return to user
                    $workflowStatus = 'RETURNED';
                    $applicationStatus = 'RETURNED_TO_USER';
                    $nextStage = null;
                }
            } elseif ($userRole === 'KDP') {
                if ($request->action_type === 'diluluskan') {
                    // Approved - generate PIN and surat keputusan
                    $workflowStatus = 'APPROVED';
                    $applicationStatus = 'APPROVED';
                    $nextStage = null;
                    $pin = $this->generatePIN();
                } elseif ($request->action_type === 'tidak_diluluskan') {
                    // Rejected - generate surat keputusan without PIN
                    $workflowStatus = 'REJECTED';
                    $applicationStatus = 'REJECTED';
                    $nextStage = null;
                } else {
                    // Tidak Lengkap - Return to user
                    $workflowStatus = 'RETURNED';
                    $applicationStatus = 'RETURNED_TO_USER';
                    $nextStage = null;
                }
            }
            
            // Update application status
            $updateData = [
                'workflow_status' => $workflowStatus,
                'status' => $applicationStatus,
                'current_stage' => $nextStage,
                'updated_at' => now()
            ];
            
            if ($pin) {
                $updateData['pin_number'] = $pin;
                $updateData['approved_at'] = now();
                $updateData['approved_by'] = Auth::id();
            }
            
            if ($workflowStatus === 'REJECTED') {
                $updateData['rejected_at'] = now();
                $updateData['rejected_by'] = Auth::id();
            }
            
            DB::table('pp_pt_01_applications')
                ->where('id', $request->application_id)
                ->update($updateData);
            
            // If final decision (approved/rejected), send Surat Keputusan email
            if (in_array($workflowStatus, ['APPROVED', 'REJECTED'])) {
                try {
                    $this->sendDecisionEmail($application, $workflowStatus === 'APPROVED', $pin);
                } catch (\Exception $emailError) {
                    // Don't fail the main process if email fails
                }
            }
                
            DB::commit();

            $message = 'Semakan berjaya dihantar';
            if ($pin) {
                $message .= '. Permohonan telah diluluskan.';
            } elseif ($workflowStatus === 'REJECTED') {
                $message .= '. Permohonan tidak diluluskan.';
            }

            // Always redirect back to semakan index with success message
            return redirect()
                ->route('peralatan-tambahan.semakan.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
    
    /**
     * FA(D) / KDP – list applications for review.
     */
    public function index(Request $request)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }
        
        // Get applications for current user's role stage (ONLY for regular application review)
        // Include both: applications at current stage AND applications previously reviewed by this user
        $applicationQuery = DB::table('pp_pt_01_applications as a')
            ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->leftJoin('profile_user_vessel as piv', function ($j) {
                $j->on('piv.vessel_id', '=', 'v.id')
                  ->where('piv.status', '=', 'approved');
            })
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->leftJoin('pp_pt_01_reviews as r', function($join) use ($userRole) {
                $join->on('r.application_id', '=', 'a.id')
                     ->where('r.role_code', '=', $userRole);
            })
            ->where(function($query) use ($userRole) {
                $query->where('a.current_stage', '=', $userRole)
                      ->orWhere(function($query) use ($userRole) {
                          $query->whereNotNull('r.id')
                                ->where('a.current_stage', '!=', $userRole);
                      });
            })
            ->where(function($query) use ($userRole) {
                // Only show applications at current stage OR in progress that user has reviewed
                $query->where('a.current_stage', '=', $userRole)
                      ->whereIn('a.workflow_status', ['IN_PROGRESS']);
            })
            ->whereNull('a.deleted_at')
            ->select([
                'a.id',
                'a.reference_no',
                'v.no_pendaftaran as vessel_no',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zon"),
                'u.name as pemohon',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
                DB::raw("DATE_FORMAT(COALESCE(a.submitted_at, a.created_at), '%d/%m/%Y') as tarikh_mohon"),
                'a.workflow_status',
                'a.current_stage',
                'a.status',
                DB::raw("'APPLICATION' as review_type"),
                DB::raw("CASE WHEN r.id IS NOT NULL THEN 1 ELSE 0 END as has_reviewed"),
                DB::raw("CASE WHEN r.id IS NOT NULL THEN 1 ELSE 0 END as has_reviewed")
            ]);

        // Get rayuan for current user's role stage
        $rayuanQuery = DB::table('pp_pt_01_rayuan as r')
            ->join('pp_pt_01_applications as a', 'a.id', '=', 'r.application_id')
            ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->leftJoin('profile_user_vessel as piv', function ($j) {
                $j->on('piv.vessel_id', '=', 'v.id')
                  ->where('piv.status', '=', 'approved');
            })
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('r.current_stage', '=', $userRole)
            ->where('r.workflow_status', '=', 'IN_PROGRESS')
            ->select([
                'r.id',
                'r.reference_no',
                'v.no_pendaftaran as vessel_no',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zon"),
                'u.name as pemohon',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
                DB::raw("DATE_FORMAT(r.submitted_at, '%d/%m/%Y') as tarikh_mohon"),
                'r.workflow_status',
                'r.current_stage',
                'r.status',
                DB::raw("'RAYUAN' as review_type")
            ]);

        // Apply search filters to both queries if needed
        if ($request->has('search')) {
            $search = $request->get('search');
            $applicationQuery->where(function($q) use ($search) {
                $q->where('a.reference_no', 'like', "%{$search}%")
                  ->orWhere('v.no_pendaftaran', 'like', "%{$search}%")
                  ->orWhere('u.name', 'like', "%{$search}%");
            });
            $rayuanQuery->where(function($q) use ($search) {
                $q->where('r.reference_no', 'like', "%{$search}%")
                  ->orWhere('v.no_pendaftaran', 'like', "%{$search}%")
                  ->orWhere('u.name', 'like', "%{$search}%");
            });
        }

        // Get results from both queries separately and merge
        $applications = $applicationQuery->get();
        $rayuans = $rayuanQuery->get();
        
        // Merge and sort by date
        $allItems = $applications->concat($rayuans)->sortBy('tarikh_mohon');
        
        // Convert to paginated result
        $currentPage = request()->get('page', 1);
        $perPage = 20;
        $currentItems = $allItems->forPage($currentPage, $perPage)->values();
        
        $apps = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $allItems->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query()
            ]
        );
        
        $roleConfig = PeralatanTambahanRoles::getRoleConfig($userRole);
        $roleDisplayName = $roleConfig['name'];

        return view('peralatan-tambahan.semakan.index', compact('apps', 'userRole', 'roleDisplayName'));
    }

    /**
     * Detail page with vessel profile.
     */
    public function show(string $id)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }
        
        // Get application basic info
        $app = DB::table('pp_pt_01_applications as a')
            ->where('a.id', $id)
            ->select([
                'a.*',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type')) as equipment_type"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_type_label"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.remarks')) as remarks"),
            ])->first();

        abort_if(!$app, 404);
        
        // Check if user can review this application
        $canReview = $this->canReviewApplication($app);
        
        // Get role configuration for action buttons
        $roleConfig = PeralatanTambahanRoles::getRoleConfig($userRole);
        
        // Get review history
        $reviewHistory = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->leftJoin('profile_users as pu', 'pu.user_id', '=', 'u.id')
            ->where('r.application_id', $id)
            ->orderBy('r.reviewed_at', 'desc')
            ->select([
                'r.*',
                DB::raw('COALESCE(pu.name, u.name) as reviewer_name')
            ])
            ->get();
        
        // Get vessel details
        $vessel = DB::table('vessels as v')
            ->where('v.id', $app->vessel_id)
            ->select([
                'v.no_pendaftaran as vessel_no',
                'v.kategori_vessel as category_name',
                'v.negeri as state_name',
                'v.daerah as district_name',
                'v.pangkalan as base_name',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zone_name"),
                DB::raw("COALESCE(v.license_start, v.start_date) as license_start"),
                DB::raw("COALESCE(v.license_end, v.end_date) as license_end"),
            ])
            ->first();

        // Get approved owner/manager
        $vesselOwner = DB::table('profile_user_vessel as puv')
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('profile_companies as pc', 'pc.user_id', '=', 'pu.user_id')
            ->where('puv.vessel_id', $app->vessel_id)
            ->where('puv.status', 'approved')
            ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
            ->orderByDesc('puv.created_at')
            ->select([
                'pu.id as profile_user_id',
                'pu.name as owner_name',
                'pu.icno as owner_ic',
                'pc.company_name',
                'pu.district as user_district',
                'pu.state as user_state',
            ])->first();

        $applicant_vessels = collect();
        if ($vesselOwner) {
            $applicant_vessels = DB::table('vessels as v')
                ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
                ->where('puv.profile_user_id', $vesselOwner->profile_user_id)
                ->select('v.id', 'v.no_pendaftaran', 'v.nama_vesel', 'v.jenis_vesel', 'v.tahun_dibina', 'v.status_vesel as status')
                ->get();
        }

        // Add vesselBases and vesselViolations for tabs
        $vesselBases = collect([]); 
        $vesselViolations = DB::table('vessel_violations')
            ->where('vessel_id', $app->vessel_id)
            ->get();
            
        if ($vesselViolations->isEmpty()) {
            // Add sample data if no violations exist
            $vesselViolations = collect([
                (object)[
                    'pemilik' => $vesselOwner->owner_name ?? 'Tiada Maklumat',
                    'no_kp' => $vesselOwner->owner_ic ?? 'Tiada Maklumat',
                    'akta' => 'Akta Perkapalan 1994',
                    'seksyen' => 'Seksyen 21',
                    'kesalahan' => 'Tiada kesalahan',
                    'tarikh_tangkapan' => '-',
                    'keputusan' => '-'
                ]
            ]);
        }
        
        // Empty collections for future implementation
        $vesselLicense = null;
        $vesselLicenses = collect();
        $vesselHull = collect();
        $vesselEngines = collect();
        $vesselEquipment = collect();
        $vesselCrew = collect();
        $vesselLandings = collect();

        // Derive Pejabat Permohonan
        $pejabatPermohonan = '-';
        if ($vesselOwner) {
            if (!empty($vesselOwner->user_district)) {
                $pejabatPermohonan = "Pejabat Perikanan " . $vesselOwner->user_district;
            } elseif (!empty($vesselOwner->user_state)) {
                $pejabatPermohonan = "Pejabat Perikanan " . $vesselOwner->user_state;
            }
        }

        $ringkas = (object)[
            'no_permohonan' => $app->reference_no,
            'vessel_no'     => $vessel->vessel_no ?? '-',
            'tarikh_mohon'  => \Carbon\Carbon::parse($app->submitted_at ?? $app->created_at)->format('d/m/Y'),
            'jenis'         => $app->equipment_type_label,
            'status'        => $app->status,
            'ulasan'        => $app->remarks,
        ];

        $profilPemohon = (object)[
            'company'      => $vesselOwner->company_name ?? '-',
            'rujukan'      => $app->reference_no,
            'pemohon'      => $vesselOwner->owner_name ?? '-',
            'ic'           => $vesselOwner->owner_ic ?? '-',
            'pejabat'      => $pejabatPermohonan,
            'tarikh_mohon' => isset($app->created_at) ? \Carbon\Carbon::parse($app->created_at)->format('d/m/Y H:i:s') : null,
            'vessel_no'    => $vessel->vessel_no ?? '-',
        ];

        $profilVesel = (object)[
            'no_pendaftaran' => $vessel->vessel_no ?? '-',
            'kategori' => $vessel->category_name ?? '-',
            'negeri' => $vessel->state_name ?? '-',
            'daerah' => $vessel->district_name ?? '-',
            'pangkalan' => $vessel->base_name ?? '-',
            'zon' => $vessel->zone_name ?? '-',
            'no_geran' => property_exists($vessel, 'no_geran') ? $vessel->no_geran : '-',
            'no_pati_kekal' => property_exists($vessel, 'no_pati_kekal') ? $vessel->no_pati_kekal : '-',
            'tarikh_daftar' => $vessel && $vessel->license_start ? \Carbon\Carbon::parse($vessel->license_start)->format('d/m/Y') : '-',
            'lokasi_pembinaan' => property_exists($vessel, 'lokasi_pembinaan') ? $vessel->lokasi_pembinaan : '-',
            'negara_asal' => property_exists($vessel, 'negara_asal') ? $vessel->negara_asal : '-',
            'mtu' => property_exists($vessel, 'mtu') ? $vessel->mtu : '-',
            'rfid_qr' => property_exists($vessel, 'rfid_qr') ? $vessel->rfid_qr : '-',
            'pangkalan_tetap' => $vessel->base_name ?? '-',
            'pangkalan_tambahan' => property_exists($vessel, 'pangkalan_tambahan') ? $vessel->pangkalan_tambahan : '-',
            'tarikh_tamat_lesen' => $vessel && $vessel->license_end ? \Carbon\Carbon::parse($vessel->license_end)->format('d/m/Y') : '-',
            'pemilik_vessel' => $vesselOwner->owner_name ?? '-',
            'image_url' => property_exists($vessel, 'image_url') ? $vessel->image_url : null,
        ];

        // Application status history
        // Use submitted_at for Pemohon if available, otherwise created_at
        $pemohonTime = $app->submitted_at ?? $app->created_at;

        $applicationStatuses = collect([
            (object)[
                'created_at'   => Carbon::parse($pemohonTime),
                'user_name'    => $vesselOwner->owner_name ?? ($profilPemohon->pemohon ?? '-'),
                'user_role'    => 'Pemohon',
                'status_text'  => 'Permohonan Dihantar',
                'status_class' => 'status-submitted',
                'remarks'      => $app->remarks ?? '-',
            ],
        ]);

        // Add review history to status timeline
        foreach ($reviewHistory as $review) {
            $statusText = '';
            $statusClass = '';

            switch($review->role_code) {
                case 'FAD':
                    $statusText = $review->status === 'LENGKAP' ? 'Permohonan Diterima' : 'Permohonan Tidak Lengkap';
                    $statusClass = $review->status === 'LENGKAP' ? 'status-approved' : 'status-rejected';
                    break;
                case 'KDP':
                    if ($review->status === 'DILULUSKAN') {
                        $statusText = 'Permohonan Diluluskan';
                        $statusClass = 'status-approved';
                    } elseif ($review->status === 'TIDAK_DILULUSKAN') {
                        $statusText = 'Permohonan Tidak Lulus';
                        $statusClass = 'status-rejected';
                    } else {
                        $statusText = 'Permohonan Tidak Lengkap';
                        $statusClass = 'status-rejected';
                    }
                    break;
            }

            // Use reviewed_at for the timestamp
            $reviewTime = $review->reviewed_at ?? $review->created_at;

            $applicationStatuses->push((object)[
                'created_at'   => Carbon::parse($reviewTime),
                'user_name'    => $review->reviewer_name,
                'user_role'    => PeralatanTambahanRoles::getRoleConfig($review->role_code)['name'],
                'status_text'  => $statusText,
                'status_class' => $statusClass,
                'remarks'      => $review->remarks ?? '-',
            ]);
        }

        return view('peralatan-tambahan.semakan.show',
            compact('ringkas', 'app', 'profilPemohon', 'profilVesel', 'vesselLicenses', 
                'vesselHull', 'vesselEngines', 'vesselEquipment', 'vesselCrew', 'vesselLandings',
                'vesselBases', 'vesselViolations', 'applicationStatuses', 'userRole', 
                'roleConfig', 'canReview', 'reviewHistory', 'applicant_vessels'));
    }

    public function decision(Request $request, string $id)
    {
        return back()->with('success', 'Keputusan telah direkodkan.');
    }
    
    /**
     * Send decision email (Surat Keputusan) to applicant
     */
    private function sendDecisionEmail($application, $isApproved, $pinNumber = null)
    {
        try {
            // Get applicant details
            $vesselOwner = DB::table('profile_user_vessel as puv')
                ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
                ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
                ->leftJoin('vessels as v', 'v.id', '=', 'puv.vessel_id')
                ->where('puv.vessel_id', $application->vessel_id)
                ->where('puv.status', 'approved')
                ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
                ->orderByDesc('puv.created_at')
                ->select([
                    'u.email',
                    'pu.name as applicant_name',
                    'v.no_pendaftaran as vessel_no'
                ])
                ->first();

            if ($vesselOwner && $vesselOwner->email) {
                // Get equipment type from payload
                $payload = json_decode($application->payload, true);
                $equipmentType = $payload['equipment_type_label'] ?? 'Tidak diketahui';

                $mail = new PeralatanTambahanDecisionMail(
                    $application,
                    $vesselOwner->applicant_name,
                    $vesselOwner->vessel_no,
                    $application->reference_no,
                    $equipmentType,
                    $isApproved,
                    $pinNumber
                );

                Mail::to($vesselOwner->email)->send($mail);
            }
        } catch (\Exception $e) {
            // Log the error but don't fail the main process
            \Log::error('Failed to send decision email: ' . $e->getMessage());
        }
    }
    
    /**
     * Send decision email for rayuan
     */
    private function sendRayuanDecisionEmail($application, $rayuan, $isApproved, $pinNumber = null)
    {
        try {
            // Get applicant details
            $vesselOwner = DB::table('profile_user_vessel as puv')
                ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
                ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
                ->leftJoin('vessels as v', 'v.id', '=', 'puv.vessel_id')
                ->where('puv.vessel_id', $application->vessel_id)
                ->where('puv.status', 'approved')
                ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
                ->select(['u.email', 'u.name', 'pu.icno', 'v.no_pendaftaran'])
                ->first();

            if (!$vesselOwner || !$vesselOwner->email) {
                throw new \Exception('Applicant email not found');
            }

            // Prepare email data
            $emailData = [
                'applicant_name' => $vesselOwner->name,
                'applicant_ic' => $vesselOwner->icno,
                'vessel_no' => $vesselOwner->no_pendaftaran,
                'reference_no' => $rayuan->reference_no,
                'application_type' => 'Rayuan Peralatan Tambahan',
                'decision' => $isApproved ? 'DILULUSKAN' : 'TIDAK DILULUSKAN',
                'is_approved' => $isApproved,
                'decision_date' => now()->format('d/m/Y'),
                'pin_number' => $pinNumber  // Include PIN for approved rayuans
            ];

            // Send email
            Mail::to($vesselOwner->email)
                ->send(new \App\Mail\RayuanDecisionMail($emailData));

        } catch (\Exception $e) {
            // Log error but don't throw to avoid failing the main process
            \Log::error('Failed to send rayuan decision email: ' . $e->getMessage());
        }
    }
    
    /**
     * Show rayuan detail page for review
     */
    public function showRayuan($rayuanId)
    {
        $userRole = $this->getUserRole();
        if (!$userRole) {
            return redirect()->route('home')->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }

        // Get rayuan details
        $rayuan = DB::table('pp_pt_01_rayuan')->where('id', $rayuanId)->first();
        abort_if(!$rayuan, 404, 'Rekod rayuan tidak dijumpai.');

        // Get original application
        $app = DB::table('pp_pt_01_applications as a')
            ->where('a.id', $rayuan->application_id)
            ->select([
                'a.*',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type')) as equipment_type"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_type_label"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.remarks')) as remarks"),
            ])->first();
        abort_if(!$app, 404, 'Permohonan asal tidak dijumpai.');

        // Check if user can review this rayuan
        $canReview = $rayuan->current_stage === $userRole;
        $roleConfig = PeralatanTambahanRoles::getRoleConfig($userRole);
        $rayuanActions = $this->getRayuanActions($userRole);

        // Get original application review history
        $reviewHistory = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->leftJoin('profile_users as pu', 'pu.user_id', '=', 'u.id')
            ->where('r.application_id', $app->id)
            ->orderBy('r.reviewed_at', 'asc')
            ->select(['r.*', DB::raw('COALESCE(pu.name, u.name) as reviewer_name')])
            ->get();

        // Get vessel details (LIVE DATA)
        $vessel = DB::table('vessels as v')
            ->where('v.id', $app->vessel_id)
            ->select([
                'v.no_pendaftaran as vessel_no', 'v.kategori_vessel as category_name', 'v.negeri as state_name',
                'v.daerah as district_name', 'v.pangkalan as base_name',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zone_name"),
                DB::raw("COALESCE(v.license_start, v.start_date) as license_start"),
                DB::raw("COALESCE(v.license_end, v.end_date) as license_end"),
            ])->first();

        // Get approved owner/manager (LIVE DATA)
        $vesselOwner = DB::table('profile_user_vessel as puv')
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('profile_companies as pc', 'pc.user_id', '=', 'pu.user_id')
            ->where('puv.vessel_id', $app->vessel_id)->where('puv.status', 'approved')
            ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
            ->orderByDesc('puv.created_at')
            ->select([
                'pu.id as profile_user_id',
                'pu.name as owner_name', 'pu.icno as owner_ic', 'pc.company_name',
                'pu.district as user_district', 'pu.state as user_state',
            ])->first();

        // Get all vessels owned by applicant
        $applicant_vessels = collect();
        if ($vesselOwner) {
            $applicant_vessels = DB::table('vessels as v')
                ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
                ->where('puv.profile_user_id', $vesselOwner->profile_user_id)
                ->select('v.id', 'v.no_pendaftaran', 'v.nama_vesel', 'v.jenis_vesel', 'v.tahun_dibina', 'v.status_vesel as status')
                ->get();
        }

        // Get other vessel details (LIVE DATA)
        $vesselBases = collect([]);
        $vesselViolations = DB::table('vessel_violations')->where('vessel_id', $app->vessel_id)->get();
        if ($vesselViolations->isEmpty()) {
            $vesselViolations = collect([(object)['kesalahan' => 'Tiada kesalahan']]);
        }
        $vesselLicenses = collect(); $vesselHull = collect(); $vesselEngines = collect();
        $vesselEquipment = collect(); $vesselCrew = collect(); $vesselLandings = collect();

        // Get appeal documents (lampiran)
        $rayuanDocuments = DB::table('pp_pt_01_rayuan_lampiran')
            ->where('rayuan_id', $rayuanId)
            ->get();

        // Derive Pejabat Permohonan
        $pejabatPermohonan = '-';
        if ($vesselOwner) {
            $pejabatPermohonan = "Pejabat Perikanan " . ($vesselOwner->user_district ?? $vesselOwner->user_state ?? 'Ibu Pejabat');
        }

        // Build Profil Objects
        $profilPemohon = (object)[
            'company' => $vesselOwner->company_name ?? '-',
            'rujukan' => $rayuan->reference_no, // Use rayuan ref no
            'pemohon' => $vesselOwner->owner_name ?? '-',
            'ic' => $vesselOwner->owner_ic ?? '-',
            'pejabat' => $pejabatPermohonan,
            'tarikh_mohon' => \Carbon\Carbon::parse($rayuan->submitted_at)->format('d/m/Y H:i:s'),
            'vessel_no' => $vessel->vessel_no ?? '-',
        ];
        $profilVesel = (object)[
            'no_pendaftaran' => $vessel->vessel_no ?? '-', 'kategori' => $vessel->category_name ?? '-',
            'negeri' => $vessel->state_name ?? '-', 'daerah' => $vessel->district_name ?? '-',
            'pangkalan' => $vessel->base_name ?? '-', 'zon' => $vessel->zone_name ?? '-',
            'tarikh_tamat_lesen' => $vessel && $vessel->license_end ? \Carbon\Carbon::parse($vessel->license_end)->format('d/m/Y') : '-',
            'pemilik_vessel' => $vesselOwner->owner_name ?? '-',
        ];

        // Build Application Status History
        $applicationStatuses = collect();
        $pemohonTime = $app->submitted_at ?? $app->created_at;
        $applicationStatuses->push((object)[
            'created_at' => Carbon::parse($pemohonTime),
            'user_name' => $vesselOwner->owner_name ?? '-',
            'user_role' => 'Pemohon',
            'status_text' => 'Permohonan Dihantar',
            'status_class' => 'status-submitted',
            'remarks' => $app->remarks ?? '-',
        ]);

        foreach ($reviewHistory as $review) {
            $statusText = 'Status Tidak Dikenali'; $statusClass = '';
            switch($review->role_code) {
                case 'FAD':
                    $statusText = $review->status === 'LENGKAP' ? 'Permohonan Diterima' : 'Permohonan Tidak Lengkap';
                    $statusClass = $review->status === 'LENGKAP' ? 'status-approved' : 'status-rejected';
                    break;
                case 'KDP':
                    if ($review->status === 'DILULUSKAN') { $statusText = 'Permohonan Diluluskan'; $statusClass = 'status-approved'; }
                    elseif ($review->status === 'TIDAK_DILULUSKAN') { $statusText = 'Permohonan Tidak Lulus'; $statusClass = 'status-rejected'; }
                    else { $statusText = 'Permohonan Tidak Lengkap'; $statusClass = 'status-rejected'; }
                    break;
            }
            $applicationStatuses->push((object)[
                'created_at' => Carbon::parse($review->reviewed_at),
                'user_name' => $review->reviewer_name,
                'user_role' => PeralatanTambahanRoles::getRoleConfig($review->role_code)['name'],
                'status_text' => $statusText, 'status_class' => $statusClass,
                'remarks' => $review->remarks ?? '-',
            ]);
        }

        // Add the appeal submission to the timeline
        $applicationStatuses->push((object)[
            'created_at' => Carbon::parse($rayuan->submitted_at),
            'user_name' => $vesselOwner->owner_name ?? '-',
            'user_role' => 'Pemohon',
            'status_text' => 'Rayuan Dihantar',
            'status_class' => 'status-reviewing',
            'remarks' => $rayuan->justification, // Use justification as remarks
            'is_rayuan' => true, // Flag for the view
        ]);
        
        // Sort statuses by date
        $applicationStatuses = $applicationStatuses->sortBy('created_at');

        return view('peralatan-tambahan.semakan.show-rayuan',
            compact('app', 'rayuan', 'profilPemohon', 'profilVesel', 'vesselLicenses',
                'vesselHull', 'vesselEngines', 'vesselEquipment', 'vesselCrew', 'vesselLandings',
                'vesselBases', 'vesselViolations', 'applicationStatuses', 'userRole',
                'roleConfig', 'canReview', 'reviewHistory', 'rayuanActions', 'rayuanDocuments', 'applicant_vessels'));
    }
    
    /**
     * Handle rayuan review action submission
     */
    public function submitRayuanAction(Request $request)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return back()->with('error', 'Anda tidak mempunyai kebenaran untuk membuat semakan.');
        }
        
        $roleConfig = PeralatanTambahanRoles::getRoleConfig($userRole);
        
        // Get rayuan-specific actions for this role
        $rayuanActions = $this->getRayuanActions($userRole);
        $validActions = array_keys($rayuanActions);
        
        $validationRules = [
            'action_type'     => 'required|in:' . implode(',', $validActions),
            'rayuan_id'       => 'required',
            'ulasan'          => 'nullable|string|max:1000',
        ];
        
        // Make ulasan required for PPN decisions in rayuan applications
        if ($userRole === 'PPN') {
            $validationRules['ulasan'] = 'required|string|max:1000';
        }
        
        $request->validate($validationRules);

        DB::beginTransaction();
        
        try {
            $rayuan = DB::table('pp_pt_01_rayuan')
                ->where('id', $request->rayuan_id)
                ->first();
                
            if (!$rayuan) {
                throw new \Exception('Rayuan tidak dijumpai.');
            }
            
            if ($rayuan->current_stage !== $userRole) {
                throw new \Exception('Rayuan ini tidak dalam peringkat semakan anda.');
            }
            
            // Determine next stage based on action and role
            $nextStage = null;
            $workflowStatus = 'IN_PROGRESS';  // Use enum value
            $rayuanStatus = 'SUBMITTED';
            $pin = null;  // Initialize PIN variable
            
            if (in_array($request->action_type, ['sokong', 'diluluskan', 'lengkap'])) {
                // LENGKAP flow: Move to next stage
                $nextStage = $this->getRayuanNextStage($userRole);
                if (!$nextStage) {
                    // Final approval - PPN approves rayuan
                    $workflowStatus = 'COMPLETED';  // Use enum value
                    $rayuanStatus = 'APPROVED';
                    
                    // Generate PIN for approved rayuan (like regular applications)
                    if ($userRole === 'PPN' && $request->action_type === 'diluluskan') {
                        $pin = $this->generatePIN();
                        
                        // Update the original application with approved status and PIN
                        DB::table('pp_pt_01_applications')
                            ->where('id', $rayuan->application_id)
                            ->update([
                                'status' => 'APPROVED',
                                'workflow_status' => 'APPROVED',
                                'pin_number' => $pin,
                                'approved_at' => now(),
                                'approved_by' => Auth::id(),
                                'updated_at' => now()
                            ]);
                    }
                }
            } elseif ($request->action_type === 'tidak_diluluskan') {
                // Only PPN can reject rayuan
                $workflowStatus = 'COMPLETED';  // Use enum value
                $rayuanStatus = 'REJECTED';
                $nextStage = null;
            } elseif ($request->action_type === 'tidak_sokong') {
                // KCSPTN TIDAK SOKONG -> Back to FAN
                if ($userRole === 'KCSPTN') {
                    $nextStage = 'FAN';
                    $workflowStatus = 'IN_PROGRESS';
                    $rayuanStatus = 'SUBMITTED';
                } else {
                    // Fallback for other roles (shouldn't happen)
                    $workflowStatus = 'CANCELLED';
                    $rayuanStatus = 'RETURNED_TO_USER';
                    $nextStage = null;
                }
            } elseif ($request->action_type === 'tidak_lengkap') {
                // TAK LENGKAP flow: Backward progression based on role
                if ($userRole === 'PPN') {
                    // PPN TAK LENGKAP -> KCSPTN
                    $nextStage = 'KCSPTN';
                    $workflowStatus = 'IN_PROGRESS';  // Use enum value
                    $rayuanStatus = 'SUBMITTED';
                } elseif ($userRole === 'KCSPTN') {
                    // KCSPTN TAK LENGKAP -> FAN
                    $nextStage = 'FAN';
                    $workflowStatus = 'IN_PROGRESS';  // Use enum value
                    $rayuanStatus = 'SUBMITTED';
                } elseif ($userRole === 'FAN') {
                    // FAN TAK LENGKAP -> KDP
                    $nextStage = 'KDP';
                    $workflowStatus = 'IN_PROGRESS';  // Use enum value
                    $rayuanStatus = 'SUBMITTED';
                } elseif ($userRole === 'KDP') {
                    // KDP TAK LENGKAP -> FAD
                    $nextStage = 'FAD';
                    $workflowStatus = 'IN_PROGRESS';  // Use enum value
                    $rayuanStatus = 'SUBMITTED';
                } elseif ($userRole === 'FAD') {
                    // FAD TAK LENGKAP -> Return to USER
                    $workflowStatus = 'CANCELLED';  // Use enum value for returned to user
                    $rayuanStatus = 'RETURNED_TO_USER';
                    $nextStage = null;
                } else {
                    // Fallback: Return to user
                    $workflowStatus = 'CANCELLED';  // Use enum value for returned to user
                    $rayuanStatus = 'RETURNED_TO_USER';
                    $nextStage = null;
                }
            }
            
            // Update rayuan
            DB::table('pp_pt_01_rayuan')
                ->where('id', $request->rayuan_id)
                ->update([
                    'status' => $rayuanStatus,
                    'workflow_status' => $workflowStatus,
                    'current_stage' => $nextStage,
                    'updated_at' => now()
                ]);
            
            // Send decision email for final decisions (approved/rejected)
            if (in_array($workflowStatus, ['COMPLETED'])) {  // Fixed condition
                try {
                    $application = DB::table('pp_pt_01_applications')
                        ->where('id', $rayuan->application_id)
                        ->first();
                    
                    if ($application) {
                        $isApproved = ($rayuanStatus === 'APPROVED');
                        $this->sendRayuanDecisionEmail($application, $rayuan, $isApproved, $pin);
                    }
                } catch (\Exception $emailError) {
                    // Don't fail the main process if email fails
                }
            }
                
            DB::commit();
            
            $message = "Tindakan telah dihantar.";
            
            // Add status to success message for rayuans (no PIN shown to reviewer)
            if ($rayuanStatus === 'APPROVED') {
                $message .= ' Rayuan telah diluluskan.';
            } elseif ($rayuanStatus === 'REJECTED') {
                $message .= ' Rayuan tidak diluluskan.';
            }
            
            return redirect()
                ->route('peralatan-tambahan.semakan.index')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
    
    /**
     * Get next stage for rayuan workflow
     */
    private function getRayuanNextStage($currentStage)
    {
        // LENGKAP flow for rayuan (forward progression)
        $rayuanWorkflow = [
            'FAD' => 'KDP',
            'KDP' => 'FAN', 
            'FAN' => 'KCSPTN',
            'KCSPTN' => 'PPN',
            'PPN' => null // End of workflow - final decision
        ];
        
        return $rayuanWorkflow[$currentStage] ?? null;
    }
    
    /**
     * Get rayuan-specific actions for each role
     */
    private function getRayuanActions($role)
    {
        $rayuanActions = [
            'FAD' => [
                'lengkap' => 'Lengkap',
                'tidak_lengkap' => 'Tidak Lengkap'
            ],
            'KDP' => [
                'lengkap' => 'Lengkap',
                'tidak_lengkap' => 'Tidak Lengkap'
            ],
            'FAN' => [
                'lengkap' => 'Lengkap',
                'tidak_lengkap' => 'Tidak Lengkap'
            ],
            'KCSPTN' => [
                'sokong' => 'Sokong',
                'tidak_sokong' => 'Tidak Sokong'
            ],
            'PPN' => [
                'diluluskan' => 'Diluluskan',
                'tidak_diluluskan' => 'Tidak Diluluskan',
                'tidak_lengkap' => 'Tidak Lengkap'
            ]
        ];

        return $rayuanActions[$role] ?? [];
    }
    
    /**
     * Payment processing index - show approved applications awaiting payment processing
     */
    public function paymentIndex(Request $request)
    {
        $userRole = $this->getUserRole();

        // Only FAD and KDP can access payment processing
        if (!in_array($userRole, ['FAD', 'KDP'])) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }
        
        // Get approved applications that are in payment phase
        $applicationQuery = DB::table('pp_pt_01_applications as a')
            ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->leftJoin('profile_user_vessel as piv', function ($j) {
                $j->on('piv.vessel_id', '=', 'v.id')
                  ->where('piv.status', '=', 'approved');
            })
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('a.status', '=', 'APPROVED')
            ->whereNull('a.deleted_at');
            
        // Filter based on user role
        if ($userRole === 'FAD') {
            // FAD sees: newly approved with PIN, draft payments, and submitted payments
            $applicationQuery->where(function($q) {
                $q->where(function($subQ) {
                    // Newly approved with PIN number (ready for payment)
                    $subQ->where('a.workflow_status', '=', 'APPROVED')
                         ->whereNotNull('a.pin_number')
                         ->whereNull('a.payment_status');
                  })
                  ->orWhere(function($subQ) {
                      // Draft or submitted payments
                      $subQ->where('a.workflow_status', '=', 'PAYMENT_PROCESSING')
                           ->whereIn('a.payment_status', ['DRAFT', 'SUBMITTED']);
                  });
            });
        } elseif ($userRole === 'KDP') {
            // KDP sees: submitted payments (for verification)
            $applicationQuery->where(function($q) {
                $q->where('a.workflow_status', '=', 'PAYMENT_PROCESSING')
                  ->where('a.payment_status', '=', 'SUBMITTED');
            });
        }
            
        $applicationQuery->select([
            'a.id',
            'a.reference_no',
            'a.pin_number',
            'v.no_pendaftaran as vessel_no',
            'u.name as pemohon',
            DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
            DB::raw("DATE_FORMAT(a.approved_at, '%d/%m/%Y') as tarikh_lulus"),
            'a.payment_status',
            'a.payment_processed_at',
            'a.workflow_status'
        ]);

        $apps = $applicationQuery->paginate(20);

        \Log::info('paymentIndex results', [
            'user_role' => $userRole,
            'apps_count' => $apps->count(),
            'apps_data' => $apps->map(function($app) {
                return [
                    'id' => $app->id,
                    'reference_no' => $app->reference_no,
                    'payment_status' => $app->payment_status ?? 'null',
                    'workflow_status' => $app->workflow_status ?? 'null'
                ];
            })->toArray()
        ]);

        return view('peralatan-tambahan.bayaran.index', compact('apps', 'userRole'));
    }
    
    /**
     * Show payment processing form for specific application
     */
    public function showPayment(string $id)
    {
        $userRole = $this->getUserRole();
        
        // Only FAD and KDP can access payment processing
        if (!in_array($userRole, ['FAD', 'KDP'])) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }
        
        // Get application details
        $app = DB::table('pp_pt_01_applications as a')
            ->join('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->leftJoin('profile_user_vessel as piv', function ($j) {
                $j->on('piv.vessel_id', '=', 'v.id')
                  ->where('piv.status', '=', 'approved');
            })
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('a.id', $id)
            ->where('a.status', 'APPROVED')
            ->whereNotNull('a.pin_number')
            ->select([
                'a.*',
                'v.no_pendaftaran as vessel_no',
                'v.negeri as vessel_state', 
                'v.daerah as vessel_district',
                'u.name as pemohon',
                'pu.icno as pemohon_ic'
            ])
            ->first();
            
        if (!$app) {
            return redirect()->route('peralatan-tambahan.bayaran.index')
                ->with('error', 'Permohonan tidak dijumpai atau belum diluluskan dengan PIN number.');
        }
        
        // Parse equipment details
        $payload = (array) json_decode($app->payload ?? '{}', true);
        
        // Determine view based on role and application status
        if ($userRole === 'FAD') {
            return view('peralatan-tambahan.bayaran.show', compact('app', 'payload', 'userRole'));
        } else { // KDP
            // If application is newly approved with PIN, show payment input form
            if ($app->workflow_status === 'APPROVED' && $app->pin_number) {
                return view('peralatan-tambahan.bayaran.show', compact('app', 'payload', 'userRole'));
            }
            // If payment has been submitted, show verification form
            else if ($app->workflow_status === 'PAYMENT_PROCESSING' && $app->payment_status === 'SUBMITTED') {
                return view('peralatan-tambahan.bayaran.show-kdp', compact('app', 'payload', 'userRole'));
            }
            // Default to payment input form
            else {
                return view('peralatan-tambahan.bayaran.show', compact('app', 'payload', 'userRole'));
            }
        }
    }
    
    /**
     * Process payment submission
     */
    public function submitPayment(Request $request, string $id)
    {
        $userRole = $this->getUserRole();
        
        if ($userRole !== 'KDP') {
            // This logic path is for KDP only. FAD is handled by processFADPayment.
            // If a non-KDP user gets here, it's an issue, but we'll delegate to the FAD process for now.
            return $this->processFADPayment($request, $id);
        }

        // KDP-specific logic starts here
        $request->validate([
            'action_type' => 'required|in:lengkap,tidak_lengkap',
            'remarks' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        
        try {
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->where('status', 'APPROVED')
                ->where('workflow_status', 'PAYMENT_PROCESSING')
                ->where('payment_status', 'SUBMITTED')
                ->first();
                
            if (!$application) {
                throw new \Exception('Permohonan tidak dijumpai atau bukan dalam fasa semakan pembayaran.');
            }
            
            $isComplete = $request->action_type === 'lengkap';

            $currentPaymentData = json_decode($application->payment_data ?? '{}', true);
            $currentPaymentData['kdp_review'] = [
                'action_type' => $request->action_type,
                'remarks' => $request->remarks,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now()->toISOString()
            ];

            if ($isComplete) {
                $updateData = [
                    'payment_status' => 'VERIFIED',
                    'payment_verified_at' => now(),
                    'payment_verified_by' => Auth::id(),
                    'workflow_status' => 'PAYMENT_COMPLETED',
                    'payment_data' => json_encode($currentPaymentData),
                    'updated_at' => now()
                ];
            } else {
                $updateData = [
                    'payment_status' => 'DRAFT',
                    'workflow_status' => 'APPROVED', // Return to payment input phase
                    'current_stage' => 'FAD',
                    'payment_data' => json_encode($currentPaymentData),
                    'updated_at' => now()
                ];
            }

            DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->update($updateData);

            DB::commit();

            if ($isComplete) {
                return redirect()
                    ->route('peralatan-tambahan.cetak-lesen.index')
                    ->with('show_payment_modal', true)
                    ->with('payment_success_message', 'Semakan Resit Bayaran Berjaya dihantar. Lesen sudah boleh dicetak.');
            } else {
                return redirect()
                    ->route('peralatan-tambahan.bayaran.index')
                    ->with('success', 'Tindakan telah dihantar');
            }
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
    
    /**
     * Validate FAD payment input
     */
    private function validateFADPayment(Request $request)
    {
        \Log::info('validateFADPayment starting', [
            'request_data' => $request->except(['_token', 'receipt_attachment'])
        ]);

        try {
            $request->validate([
                'receipt_number' => 'required|string|max:100',
                'receipt_date' => 'required|date',
                'amount' => 'required|numeric|min:0',
                'receipt_attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
                'items' => 'required|array|min:1',
                'items.*.description' => 'required|string|max:255',
                'items.*.amount' => 'required|numeric|min:0',
            ]);
            \Log::info('validateFADPayment passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('validateFADPayment failed', [
                'errors' => $e->errors()
            ]);
            throw $e;
        }
    }
    
    /**
     * Process FAD payment input
     */
    private function processFADPayment(Request $request, string $id)
    {
        \Log::info('processFADPayment starting', ['id' => $id]);

        DB::beginTransaction();

        try {
            \Log::info('processFADPayment: Getting application from DB');
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->where('status', 'APPROVED')
                ->whereNotNull('pin_number')
                ->first();

            if (!$application) {
                \Log::error('processFADPayment: Application not found');
                throw new \Exception('Permohonan tidak dijumpai atau belum diluluskan dengan PIN number.');
            }

            \Log::info('processFADPayment: Application found, processing file upload');

            // Handle receipt attachment upload
            $receiptAttachment = null;
            if ($request->hasFile('receipt_attachment')) {
                \Log::info('processFADPayment: File upload detected');
                $file = $request->file('receipt_attachment');
                if ($file->isValid()) {
                    \Log::info('processFADPayment: File is valid, creating filename');
                    $filename = 'receipt_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                    \Log::info('processFADPayment: Storing file', ['filename' => $filename]);
                    $path = $file->storeAs('peralatan-tambahan/receipts', $filename, 'public');

                    $receiptAttachment = [
                        'original_name' => $file->getClientOriginalName(),
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $file->getSize(),
                        'uploaded_at' => now()->toISOString()
                    ];
                    \Log::info('processFADPayment: File upload complete');
                } else {
                    \Log::warning('processFADPayment: File is not valid');
                }
            } else {
                \Log::info('processFADPayment: No file upload');
            }

            // Process items data
            $items = [];
            if ($request->has('items')) {
                foreach ($request->items as $item) {
                    if (!empty($item['description']) && isset($item['amount'])) {
                        $items[] = [
                            'description' => $item['description'],
                            'amount' => floatval($item['amount'])
                        ];
                    }
                }
            }

            // Calculate total from items
            $calculatedTotal = array_sum(array_column($items, 'amount'));

            // Prepare payment data
            $paymentData = [
                'receipt_number' => $request->receipt_number,
                'receipt_date' => $request->receipt_date,
                'amount' => floatval($request->amount),
                'calculated_total' => $calculatedTotal,
                'items' => $items,
                'receipt_attachment' => $receiptAttachment,
                'processed_by' => Auth::id(),
                'processed_at' => now()->toISOString()
            ];
            
            // Always submit for KDP verification since there's no save option
            $updateData = [
                'payment_data' => json_encode($paymentData),
                'payment_status' => 'SUBMITTED',
                'payment_processed_at' => now(),
                'payment_processed_by' => Auth::id(),
                'current_stage' => 'KDP',
                'workflow_status' => 'PAYMENT_PROCESSING',
                'updated_at' => now()
            ];
            
            DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->update($updateData);
                
            DB::commit();

            \Log::info('processFADPayment: Success, redirecting');

            return redirect()
                ->route('peralatan-tambahan.bayaran.index')
                ->with('success', 'Resit Bayaran telah dihantar');

        } catch (\Exception $e) {
            \Log::error('processFADPayment exception', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            DB::rollback();
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * License & Certificate Printing index - show applications ready for license printing
     */
    public function cetakLesenIndex(Request $request)
    {
        $userRole = $this->getUserRole();

        // Only KDP can access license printing
        if ($userRole !== 'KDP') {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }

        // Get applications with verified payments ready for license printing
        $applicationQuery = DB::table('pp_pt_01_applications as a')
            ->leftJoin('vessels as v', 'v.id', '=', 'a.vessel_id')
            ->leftJoin('profile_user_vessel as piv', function ($j) {
                $j->on('piv.vessel_id', '=', 'v.id')
                  ->where('piv.status', '=', 'approved');
            })
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'piv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('a.status', '=', 'APPROVED')
            ->whereIn('a.workflow_status', ['PAYMENT_COMPLETED', 'COMPLETED'])
            ->where('a.payment_status', '=', 'VERIFIED')
            ->whereNotNull('a.pin_number')
            ->whereNull('a.deleted_at')
            ->select([
                'a.id',
                'a.reference_no',
                'a.pin_number',
                'v.no_pendaftaran as vessel_no',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zon"),
                'u.name as pemohon',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_label"),
                DB::raw("DATE_FORMAT(a.approved_at, '%d/%m/%Y') as tarikh_lulus"),
                'a.license_printed_at',
                'a.print_confirmed_at',
                'a.print_result',
                'a.workflow_status'
            ]);

        $apps = $applicationQuery->paginate(20);

        return view('peralatan-tambahan.cetak-lesen.index', compact('apps'));
    }

    /**
     * Show license printing form with PIN verification
     */
    public function showCetakLesen(string $id)
    {
        $userRole = $this->getUserRole();

        // Only KDP can access license printing
        if ($userRole !== 'KDP') {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }

        // Check if this is a rayuan application
        $rayuan = DB::table('pp_pt_01_rayuan')->where('application_id', $id)->first();
        $isRayuan = !empty($rayuan);

        // Get application details
        $app = DB::table('pp_pt_01_applications as a')
            ->where('a.id', $id)
            ->select([
                'a.*',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type')) as equipment_type"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.equipment_type_label')) as equipment_type_label"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(a.payload, '$.remarks')) as remarks"),
            ])->first();

        if (!$app) {
            return redirect()->route('peralatan-tambahan.cetak-lesen.index')
                ->with('error', 'Permohonan tidak dijumpai atau belum siap untuk cetak lesen.');
        }

        // Parse equipment details
        $payload = (array) json_decode($app->payload ?? '{}', true);

        // Get rayuan documents if this is a rayuan application
        $rayuanDocuments = collect();
        if ($isRayuan && $rayuan) {
            $rayuanDocuments = DB::table('pp_pt_01_rayuan_lampiran')
                ->where('rayuan_id', $rayuan->id)
                ->get();
        }

        // Get review history
        $reviewHistory = DB::table('pp_pt_01_reviews as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.reviewer_id')
            ->leftJoin('profile_users as pu', 'pu.user_id', '=', 'u.id')
            ->where('r.application_id', $app->id)
            ->orderBy('r.reviewed_at', 'asc')
            ->select(['r.*', DB::raw('COALESCE(pu.name, u.name) as reviewer_name')])
            ->get();

        // Get vessel violations for Rekod Kesalahan tab
        $vesselViolations = DB::table('vessel_violations')
            ->where('vessel_id', $app->vessel_id)
            ->get();

        // Get vessel details
        $vessel = DB::table('vessels as v')
            ->where('v.id', $app->vessel_id)
            ->select([
                'v.no_pendaftaran as vessel_no',
                'v.kategori_vessel as category_name',
                'v.negeri as state_name',
                'v.daerah as district_name',
                'v.pangkalan as base_name',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zone_name"),
                DB::raw("COALESCE(v.license_start, v.start_date) as license_start"),
                DB::raw("COALESCE(v.license_end, v.end_date) as license_end"),
            ])
            ->first();

        // Get approved owner/manager with COMPLETE profile data
        $vesselOwner = DB::table('profile_user_vessel as puv')
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('profile_companies as pc', 'pc.user_id', '=', 'pu.user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('puv.vessel_id', $app->vessel_id)
            ->where('puv.status', 'approved')
            ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
            ->orderByDesc('puv.created_at')
            ->select([
                'pu.id as profile_user_id',
                'pu.name as owner_name',
                'pu.icno as owner_ic',
                'pc.company_name',
                'pu.district as user_district',
                'pu.state as user_state',
                'pu.*',
                'u.email as user_email',
            ])->first();

        $applicant_vessels = collect();
        if ($vesselOwner) {
            $applicant_vessels = DB::table('vessels as v')
                ->join('profile_user_vessel as puv', 'puv.vessel_id', '=', 'v.id')
                ->where('puv.profile_user_id', $vesselOwner->profile_user_id)
                ->select('v.id', 'v.no_pendaftaran', 'v.nama_vesel', 'v.jenis_vesel', 'v.tahun_dibina', 'v.status_vesel as status')
                ->get();
        }
        
        // Derive Pejabat Permohonan
        $pejabatPermohonan = '-';
        if ($vesselOwner) {
            if (!empty($vesselOwner->user_district)) {
                $pejabatPermohonan = "Pejabat Perikanan " . $vesselOwner->user_district;
            } elseif (!empty($vesselOwner->user_state)) {
                $pejabatPermohonan = "Pejabat Perikanan " . $vesselOwner->user_state;
            }
        }

        // Build complete profilPemohon with all fields from profile_users
        $profilPemohon = (object)[
            'company'               => $vesselOwner->company_name ?? '-',
            'rujukan'               => $app->reference_no,
            'pemohon'               => $vesselOwner->name ?? '-',
            'ic'                    => $vesselOwner->icno ?? '-',
            'pejabat'              => $pejabatPermohonan,
            'tarikh_mohon'          => isset($app->created_at) ? \Carbon\Carbon::parse($app->created_at)->format('d/m/Y H:i:s') : null,
            'vessel_no'             => $vessel->vessel_no ?? '-',
            // Personal information
            'umur'                  => $vesselOwner->age ?? '-',
            'jantina'               => $vesselOwner->gender ?? '-',
            'agama'                 => $vesselOwner->religion ?? '-',
            'bangsa'                => $vesselOwner->race ?? '-',
            'status_perkahwinan'    => $vesselOwner->marital_status ?? '-',
            'status_oku'            => $vesselOwner->oku_status ?? '-',
            'status_bumiputera'     => $vesselOwner->bumiputera_status ?? '-',
            'emel'                  => $vesselOwner->user_email ?? '-',
            // Contact information
            'telefon'               => $vesselOwner->phone ?? $vesselOwner->no_phone ?? '-',
            'telefon_kedua'         => $vesselOwner->phone2 ?? $vesselOwner->no_phone2 ?? '-',
            'telefon_pejabat'       => $vesselOwner->office_phone ?? '-',
            // Residential address
            'alamat_kediaman'       => $vesselOwner->address ?? $vesselOwner->address1 ?? '-',
            'poskod_kediaman'       => $vesselOwner->postcode ?? $vesselOwner->poskod ?? '-',
            'daerah_kediaman'       => $vesselOwner->district ?? '-',
            'negeri_kediaman'       => $vesselOwner->state ?? '-',
            'parlimen'              => $vesselOwner->parliament ?? '-',
            'kerusi_parlimen'       => $vesselOwner->parliament_seat ?? '-',
            // Mailing address
            'alamat_surat'          => $vesselOwner->mailing_address ?? $vesselOwner->address2 ?? '-',
            'poskod_surat'          => $vesselOwner->mailing_postcode ?? '-',
            'daerah_surat'          => $vesselOwner->mailing_district ?? '-',
            'negeri_surat'          => $vesselOwner->mailing_state ?? '-',
        ];

        $profilVesel = (object)[
            'no_pendaftaran' => $vessel->vessel_no ?? '-',
            'kategori' => $vessel->category_name ?? '-',
            'negeri' => $vessel->state_name ?? '-',
            'daerah' => $vessel->district_name ?? '-',
            'pangkalan' => $vessel->base_name ?? '-',
            'zon' => $vessel->zone_name ?? '-',
            'no_geran' => property_exists($vessel, 'no_geran') ? $vessel->no_geran : '-',
            'no_pati_kekal' => property_exists($vessel, 'no_pati_kekal') ? $vessel->no_pati_kekal : '-',
            'tarikh_daftar' => $vessel && $vessel->license_start ? \Carbon\Carbon::parse($vessel->license_start)->format('d/m/Y') : '-',
            'lokasi_pembinaan' => property_exists($vessel, 'lokasi_pembinaan') ? $vessel->lokasi_pembinaan : '-',
            'negara_asal' => property_exists($vessel, 'negara_asal') ? $vessel->negara_asal : '-',
            'mtu' => property_exists($vessel, 'mtu') ? $vessel->mtu : '-',
            'rfid_qr' => property_exists($vessel, 'rfid_qr') ? $vessel->rfid_qr : '-',
            'pangkalan_tetap' => $vessel->base_name ?? '-',
            'pangkalan_tambahan' => property_exists($vessel, 'pangkalan_tambahan') ? $vessel->pangkalan_tambahan : '-',
            'tarikh_tamat_lesen' => $vessel && $vessel->license_end ? \Carbon\Carbon::parse($vessel->license_end)->format('d/m/Y') : '-',
            'pemilik_vessel' => $vesselOwner->owner_name ?? '-',
            'image_url' => property_exists($vessel, 'image_url') ? $vessel->image_url : null,
        ];

        // Build Application Status History
        $applicationStatuses = collect();
        $pemohonTime = $app->submitted_at ?? $app->created_at;
        $applicationStatuses->push((object)[
            'created_at'   => Carbon::parse($pemohonTime),
            'user_name'    => $vesselOwner->owner_name ?? '-',
            'user_role'    => 'Pemohon',
            'status_text'  => 'Permohonan Dihantar',
            'status_class' => 'status-submitted',
            'remarks'      => $app->remarks ?? '-',
            'is_rayuan'    => false,
        ]);

        $rayuanSubmittedAt = ($isRayuan && $rayuan && $rayuan->submitted_at)
            ? Carbon::parse($rayuan->submitted_at)
            : null;

        $mapReviewStatus = function (?string $roleCode, ?string $status, bool $isRayuanEvent = false): ?array {
            $role = strtoupper($roleCode ?? '');
            $status = strtoupper($status ?? '');
            $text = null;
            $class = 'status-reviewing';

            switch ($role) {
                case 'FAD':
                    if ($status === 'LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Disemak oleh FAD (Lengkap)' : 'Permohonan Lengkap oleh FAD';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Dikembalikan oleh FAD' : 'Permohonan Dikembalikan oleh FAD';
                        $class = 'status-rejected';
                    }
                    break;
                case 'KDP':
                    if ($status === 'LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Disemak oleh KDP (Lengkap)' : 'Permohonan Disemak oleh KDP';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Dikembalikan oleh KDP' : 'Permohonan Dikembalikan oleh KDP';
                        $class = 'status-rejected';
                    } elseif ($status === 'DILULUSKAN') {
                        $text = $isRayuanEvent ? 'Rayuan Diluluskan oleh KDP' : 'Permohonan Diluluskan oleh KDP';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_DILULUSKAN') {
                        $text = $isRayuanEvent ? 'Rayuan Tidak Diluluskan oleh KDP' : 'Permohonan Tidak Diluluskan oleh KDP';
                        $class = 'status-rejected';
                    }
                    break;
                case 'FAN':
                    if ($status === 'LENGKAP') {
                        $text = 'Rayuan Disemak oleh FAN (Lengkap)';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_LENGKAP') {
                        $text = 'Rayuan Dikembalikan oleh FAN';
                        $class = 'status-rejected';
                    }
                    break;
                case 'KCSPTN':
                    if ($status === 'SOKONG' || $status === 'LENGKAP') {
                        $text = 'Rayuan Disokong oleh KCSPTN';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_SOKONG') {
                        $text = 'Rayuan Tidak Disokong oleh KCSPTN';
                        $class = 'status-rejected';
                    } elseif ($status === 'TIDAK_LENGKAP') {
                        $text = 'Rayuan Dikembalikan oleh KCSPTN';
                        $class = 'status-rejected';
                    }
                    break;
                case 'PPN':
                    if ($status === 'DILULUSKAN') {
                        $text = $isRayuanEvent ? 'Rayuan Diluluskan oleh PPN' : 'Permohonan Diluluskan oleh PPN';
                        $class = 'status-approved';
                    } elseif ($status === 'TIDAK_DILULUSKAN' || $status === 'DITOLAK') {
                        $text = $isRayuanEvent ? 'Rayuan Tidak Diluluskan oleh PPN' : 'Permohonan Tidak Diluluskan oleh PPN';
                        $class = 'status-rejected';
                    } elseif ($status === 'TIDAK_LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Dikembalikan oleh PPN' : 'Permohonan Dikembalikan oleh PPN';
                        $class = 'status-rejected';
                    } elseif ($status === 'LENGKAP') {
                        $text = $isRayuanEvent ? 'Rayuan Disemak oleh PPN (Lengkap)' : 'Permohonan Disemak oleh PPN';
                        $class = 'status-approved';
                    }
                    break;
                default:
                    break;
            }

            if (!$text) {
                return null;
            }

            return [
                'status_text'  => $text,
                'status_class' => $class,
                'is_rayuan'    => $isRayuanEvent,
            ];
        };

        foreach ($reviewHistory as $review) {
            $reviewTime = null;
            if (!empty($review->reviewed_at)) {
                $reviewTime = Carbon::parse($review->reviewed_at);
            } elseif (!empty($review->created_at)) {
                $reviewTime = Carbon::parse($review->created_at);
            }

            if (!$reviewTime) {
                continue;
            }

            $roleCode = strtoupper($review->role_code ?? '');
            $isRayuanEvent = false;
            if ($isRayuan) {
                if (in_array($roleCode, ['FAN', 'KCSPTN', 'PPN'], true)) {
                    $isRayuanEvent = true;
                } elseif ($rayuanSubmittedAt && $reviewTime->greaterThanOrEqualTo($rayuanSubmittedAt)) {
                    $isRayuanEvent = true;
                }
            }

            $mapped = $mapReviewStatus($roleCode, $review->status ?? '', $isRayuanEvent);
            if (!$mapped) {
                continue;
            }

            $roleConfig = PeralatanTambahanRoles::getRoleConfig($roleCode);

            $applicationStatuses->push((object)[
                'created_at'   => $reviewTime,
                'user_name'    => $review->reviewer_name,
                'user_role'    => $roleConfig['name'] ?? $roleCode,
                'status_text'  => $mapped['status_text'],
                'status_class' => $mapped['status_class'],
                'remarks'      => $review->remarks ?? '-',
                'is_rayuan'    => $mapped['is_rayuan'],
            ]);
        }

        if ($isRayuan && $rayuan && $rayuanSubmittedAt) {
            $applicationStatuses->push((object)[
                'created_at'   => $rayuanSubmittedAt,
                'user_name'    => $vesselOwner->owner_name ?? '-',
                'user_role'    => 'Pemohon',
                'status_text'  => 'Rayuan Dihantar',
                'status_class' => 'status-reviewing',
                'remarks'      => $rayuan->justification,
                'is_rayuan'    => true,
            ]);
        }

        // Sort statuses by date
        $applicationStatuses = $applicationStatuses->sortBy('created_at')->values();

        return view('peralatan-tambahan.cetak-lesen.show', compact(
            'app',
            'payload',
            'userRole',
            'profilPemohon',
            'profilVesel',
            'applicant_vessels',
            'isRayuan',
            'rayuan',
            'rayuanDocuments',
            'applicationStatuses',
            'vesselViolations'
        ));
    }

    /**
     * Verify PIN number matches the application
     */
    public function verifyPin(Request $request, string $id)
    {
        $request->validate([
            'pin_number' => 'required|string|size:7'
        ]);

        $userRole = $this->getUserRole();

        if ($userRole !== 'KDP') {
            return response()->json(['success' => false, 'message' => 'Tidak dibenarkan']);
        }

        // Get application and verify PIN
        $application = DB::table('pp_pt_01_applications')
            ->where('id', $id)
            ->where('status', 'APPROVED')
            ->whereIn('workflow_status', ['PAYMENT_COMPLETED', 'PAYMENT_PROCESSING', 'COMPLETED'])
            ->whereNotNull('pin_number')
            ->first();

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Permohonan tidak dijumpai']);
        }

        $isMatch = $application->pin_number === $request->pin_number;

        return response()->json([
            'success' => true,
            'pin_match' => $isMatch,
            'message' => $isMatch ? 'PIN sepadan' : 'PIN tidak sepadan'
        ]);
    }

    /**
     * Generate license PDF using new template
     */
    public function generateLicensePDF(string $id)
    {
        $userRole = $this->getUserRole();

        if ($userRole !== 'KDP') {
            return response()->json(['success' => false, 'message' => 'Tidak dibenarkan']);
        }

        // Get application details with related data
        $application = DB::table('pp_pt_01_applications as a')
            ->where('a.id', $id)
            ->where('a.status', 'APPROVED')
            ->whereIn('a.workflow_status', ['PAYMENT_COMPLETED', 'PAYMENT_PROCESSING', 'COMPLETED'])
            ->first();

        if (!$application) {
            return response()->json(['success' => false, 'message' => 'Permohonan tidak dijumpai']);
        }

        // Prepare data for the license template
        $licenseData = $this->prepareLicenseData($application);

        // Return the HTML template (can be converted to PDF using browser print or PDF library)
        return view('peralatan-tambahan.cetak-lesen.license-template', $licenseData);
    }

    /**
     * Prepare data for license template
     */
    private function prepareLicenseData($application)
    {
        // Get vessel details
        $vessel = DB::table('vessels')
            ->where('id', $application->vessel_id)
            ->first();

        // Get vessel owner/applicant details
        $vesselOwner = DB::table('profile_user_vessel as puv')
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('users as u', 'u.id', '=', 'pu.user_id')
            ->where('puv.vessel_id', $application->vessel_id)
            ->where('puv.status', 'approved')
            ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
            ->orderByDesc('puv.created_at')
            ->select([
                'u.name',
                'pu.icno',
                'pu.address1',
                'pu.address2',
                'pu.address3',
                'pu.poskod',
                'pu.district',
                'pu.state'
            ])
            ->first();

        // Parse application payload for equipment details
        $payload = json_decode($application->payload ?? '{}', true);
        $equipmentType = $payload['equipment_type_label'] ?? 'Peralatan Tambahan';

        // Format applicant address
        $addressParts = array_filter([
            $vesselOwner->address1 ?? '',
            $vesselOwner->address2 ?? '',
            $vesselOwner->address3 ?? '',
            $vesselOwner->poskod ?? '',
            $vesselOwner->district ?? '',
            $vesselOwner->state ?? ''
        ]);
        $formattedAddress = implode(', ', $addressParts);

        return [
            'application' => $application,
            'license_number' => $application->reference_no,
            'vessel' => (object)[
                'no_pendaftaran' => $vessel->no_pendaftaran ?? '-',
                'zon' => $vessel->zon ?? $vessel->zone ?? '-',
                'pangkalan' => $vessel->pangkalan ?? '-',
                'negeri' => $vessel->negeri ?? '-'
            ],
            'applicant' => (object)[
                'name' => $vesselOwner->name ?? '-',
                'icno' => $vesselOwner->icno ?? '-',
                'address' => $formattedAddress ?: '-',
                'fisherman_card_no' => '-' // Not available in current schema
            ],
            'vessel_details' => (object)[
                'vessel_skin_type' => '-', // Not available in current schema
                'max_crew' => '2',
                'tin_plate_no' => '-',
                'hammer_stamp' => '-',
                'length' => '-',
                'width' => '-',
                'depth' => '-',
                'grt_total' => '-',
                'additional_base' => '-',
                'additional_base_state' => '-',
                'vessel_type' => 'Menunggu Peranti Pengumpul Ikan'
            ],
            'engine_details' => (object)[
                'engine_type' => 'Enjin Dalam',
                'engine_brand' => '-',
                'engine_model' => '-',
                'horsepower' => '-',
                'engine_serial_no' => '-',
                'engine_type_2' => '-',
                'engine_brand_2' => '-',
                'engine_model_2' => '-',
                'horsepower_2' => '-',
                'engine_serial_no_2' => '-'
            ],
            'equipment_details' => (object)[
                'main_equipment' => '-',
                'additional_equipment' => $equipmentType
            ],
            'equipment_type' => $equipmentType,
            'equipment_label' => $equipmentType,
            'license_start' => date('d.m.Y'),
            'license_end' => date('d.m.Y', strtotime('+1 year')),
            'issue_date' => date('d.m.Y')
        ];
    }

    /**
     * Process license printing
     */
    public function printLesen(Request $request, string $id)
    {
        $request->validate([
            'pin_number' => 'required|string|size:7'
        ]);

        $userRole = $this->getUserRole();

        if ($userRole !== 'KDP') {
            return back()->with('error', 'Tidak dibenarkan');
        }

        DB::beginTransaction();

        try {
            // Verify application and PIN
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->where('status', 'APPROVED')
                ->whereIn('workflow_status', ['PAYMENT_COMPLETED', 'PAYMENT_PROCESSING', 'COMPLETED'])
                ->where('pin_number', $request->pin_number)
                ->first();

            if (!$application) {
                throw new \Exception('Permohonan tidak dijumpai atau PIN tidak sepadan');
            }

            // Update application to mark license as printed
            DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->update([
                    'license_printed_at' => now(),
                    'license_printed_by' => Auth::id(),
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Lesen telah dicetak. Sila sahkan hasil cetakan.',
                'print_ready' => true
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Confirm print completion and finalize the application
     */
    public function confirmPrint(Request $request, string $id)
    {
        try {
            \Log::info('confirmPrint started', [
                'id' => $id,
                'user_id' => Auth::id(),
                'user' => Auth::user() ? Auth::user()->toArray() : null,
                'request_data' => $request->except('_token')
            ]);

            $request->validate([
                'hasil_cetakan' => 'required|in:lulus,rosak',
                'sebab_kecacatan' => 'nullable|string|max:255',
                'catatan' => 'nullable|string|max:255'
            ]);

            $userRole = $this->getUserRole();
            \Log::info('confirmPrint user role', ['userRole' => $userRole]);

            if ($userRole !== 'KDP') {
                \Log::warning('confirmPrint access denied', ['userRole' => $userRole]);
                return response()->json(['success' => false, 'message' => 'Tidak dibenarkan'], 403);
            }
        } catch (\Exception $e) {
            \Log::error('confirmPrint validation error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['success' => false, 'message' => 'Ralat validasi: ' . $e->getMessage()], 400);
        }

        DB::beginTransaction();

        try {
            // Verify application
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->where('status', 'APPROVED')
                ->where('workflow_status', 'PAYMENT_COMPLETED')
                ->first();

            if (!$application) {
                throw new \Exception('Permohonan tidak dijumpai');
            }

            // Update print result
            $updateData = [
                'print_result' => $request->hasil_cetakan,
                'print_notes' => $request->catatan,
                'print_confirmed_at' => now(),
                'print_confirmed_by' => Auth::id(),
                'updated_at' => now()
            ];

            // Add defect reason if print failed
            if ($request->hasil_cetakan === 'rosak' && $request->sebab_kecacatan) {
                $updateData['print_defect_reason'] = $request->sebab_kecacatan;
            }

            DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->update($updateData);

            DB::commit();

            return response()->json([
                'success' => true,
                'result' => $request->hasil_cetakan,
                'message' => $request->hasil_cetakan === 'lulus'
                    ? 'Hasil cetakan telah direkod.'
                    : 'Rekod kecacatan telah disimpan. Sila cetak semula lesen.'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('confirmPrint database error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'id' => $id,
                'user_id' => Auth::id()
            ]);
            return response()->json(['success' => false, 'message' => 'Ralat pangkalan data: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle Hantar action for cetak-lesen
     */
    public function hantarCetakLesen(string $id)
    {
        $userRole = $this->getUserRole();
        if ($userRole !== 'KDP') {
            return response()->json(['success' => false, 'message' => 'Tidak dibenarkan'], 403);
        }

        DB::beginTransaction();

        try {
            // Verify application exists and has been printed successfully with LULUS result
            $application = DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->where('status', 'APPROVED')
                ->where('workflow_status', 'PAYMENT_COMPLETED')
                ->where('print_result', 'lulus')
                ->whereNotNull('print_confirmed_at')
                ->first();

            if (!$application) {
                throw new \Exception('Permohonan tidak dijumpai atau hasil cetakan belum "Lulus"');
            }

            // Update application status to indicate final completion
            DB::table('pp_pt_01_applications')
                ->where('id', $id)
                ->update([
                    'workflow_status' => 'COMPLETED',
                    'print_confirmed_at' => now(),
                    'print_confirmed_by' => Auth::id(),
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permohonan telah selesai diproses',
                'redirect_url' => route('peralatan-tambahan.cetak-lesen.index')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Show vessel details page.
     */
    public function showVessel(string $id)
    {
        $userRole = $this->getUserRole();
        
        if (!$userRole) {
            return redirect()->route('home')
                ->with('error', 'Anda tidak mempunyai kebenaran untuk mengakses halaman ini.');
        }
        
        // Get vessel details
        $vessel = DB::table('vessels as v')
            ->where('v.id', $id)
            ->select([
                'v.no_pendaftaran as vessel_no',
                'v.kategori_vessel as category_name',
                'v.negeri as state_name',
                'v.daerah as district_name',
                'v.pangkalan as base_name',
                DB::raw("COALESCE(NULLIF(v.zon,''), NULLIF(v.zone,'')) as zone_name"),
                DB::raw("COALESCE(v.license_start, v.start_date) as license_start"),
                DB::raw("COALESCE(v.license_end, v.end_date) as license_end"),
            ])
            ->first();

        abort_if(!$vessel, 404);

        // Get approved owner/manager
        $vesselOwner = DB::table('profile_user_vessel as puv')
            ->leftJoin('profile_users as pu', 'pu.id', '=', 'puv.profile_user_id')
            ->leftJoin('profile_companies as pc', 'pc.user_id', '=', 'pu.user_id')
            ->where('puv.vessel_id', $id)
            ->where('puv.status', 'approved')
            ->orderByRaw("CASE WHEN puv.role = 'owner' THEN 1 WHEN puv.role = 'manager' THEN 2 ELSE 3 END")
            ->orderByDesc('puv.created_at')
            ->select([
                'pu.name as owner_name',
                'pu.icno as owner_ic',
                'pc.company_name',
                'pu.district as user_district',
                'pu.state as user_state',
            ])->first();

        // Add vesselBases and vesselViolations for tabs
        $vesselBases = collect([]); 
        $vesselViolations = DB::table('vessel_violations')
            ->where('vessel_id', $id)
            ->get();
            
        if ($vesselViolations->isEmpty()) {
            // Add sample data if no violations exist
            $vesselViolations = collect([
                (object)[
                    'pemilik' => $vesselOwner->owner_name ?? 'Tiada Maklumat',
                    'no_kp' => $vesselOwner->owner_ic ?? 'Tiada Maklumat',
                    'akta' => 'Akta Perkapalan 1994',
                    'seksyen' => 'Seksyen 21',
                    'kesalahan' => 'Tiada kesalahan',
                    'tarikh_tangkapan' => '-',
                    'keputusan' => '-'
                ]
            ]);
        }
        
        // Empty collections for future implementation
        $vesselLicense = null;
        $vesselLicenses = collect();
        $vesselHull = collect();
        $vesselEngines = collect();
        $vesselEquipment = collect();
        $vesselCrew = collect();
        $vesselLandings = collect();

        $profilVesel = (object)[
            'no_pendaftaran' => $vessel->vessel_no ?? '-',
            'kategori' => $vessel->category_name ?? '-',
            'negeri' => $vessel->state_name ?? '-',
            'daerah' => $vessel->district_name ?? '-',
            'pangkalan' => $vessel->base_name ?? '-',
            'zon' => $vessel->zone_name ?? '-',
            'no_geran' => property_exists($vessel, 'no_geran') ? $vessel->no_geran : '-',
            'no_pati_kekal' => property_exists($vessel, 'no_pati_kekal') ? $vessel->no_pati_kekal : '-',
            'tarikh_daftar' => $vessel && $vessel->license_start ? \Carbon\Carbon::parse($vessel->license_start)->format('d/m/Y') : '-',
            'lokasi_pembinaan' => property_exists($vessel, 'lokasi_pembinaan') ? $vessel->lokasi_pembinaan : '-',
            'negara_asal' => property_exists($vessel, 'negara_asal') ? $vessel->negara_asal : '-',
            'mtu' => property_exists($vessel, 'mtu') ? $vessel->mtu : '-',
            'rfid_qr' => property_exists($vessel, 'rfid_qr') ? $vessel->rfid_qr : '-',
            'pangkalan_tetap' => $vessel->base_name ?? '-',
            'pangkalan_tambahan' => property_exists($vessel, 'pangkalan_tambahan') ? $vessel->pangkalan_tambahan : '-',
            'tarikh_tamat_lesen' => $vessel && $vessel->license_end ? \Carbon\Carbon::parse($vessel->license_end)->format('d/m/Y') : '-',
            'pemilik_vessel' => $vesselOwner->owner_name ?? '-',
            'image_url' => property_exists($vessel, 'image_url') ? $vessel->image_url : null,
        ];

        return view('vessel.show',
            compact('profilVesel', 'vesselLicenses', 
                'vesselHull', 'vesselEngines', 'vesselEquipment', 'vesselCrew', 'vesselLandings',
                'vesselBases', 'vesselViolations'));
    }
}
