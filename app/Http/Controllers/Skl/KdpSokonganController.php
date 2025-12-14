<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class KdpSokonganController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by FAD and are ready for KDP review
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('status', 'approved')
            ->whereNotNull('reviewed_at')
            ->whereNull('kdp_reviewed_at') // Not yet reviewed by KDP
            ->orderBy('reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.kdp-sokongan.senarai-tindakan', compact('applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for KDP review
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('status', 'approved') // Must be approved by FAD first
            ->whereNotNull('reviewed_at')
            ->firstOrFail();

        // Pass state mapping to view
        $stateMapping = $this->getStateMapping();
        return view('app.skl.kdp-sokongan.semakan', compact('application', 'stateMapping'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'kdp_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'kdp_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'kdp_reviewed_by' => Auth::id(),
                'kdp_notes' => $validated['kdp_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set kdp_reviewed_at yet
                $message = 'Ulasan KDP berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['kdp_status'] = $validated['kdp_status'];
                $updateData['kdp_reviewed_at'] = now();
                
                if ($validated['kdp_status'] === 'disokong') {
                    // Check if Sarawak vessel
                    $isSarawakVessel = $this->isSarawakVessel($application);
                    
                    // Debug logging to check vessel detection
                    \Log::info('KDP Vessel Check Debug', [
                        'application_id' => $application->application_id,
                        'jenis_pemilikan' => $application->jenis_pemilikan,
                        'negeri' => $application->negeri,
                        'negeri_syarikat' => $application->negeri_syarikat,
                        'negeri_limbungan' => $application->negeri_limbungan,
                        'is_sarawak_vessel' => $isSarawakVessel ? 'YES' : 'NO'
                    ]);
                    
                    if ($isSarawakVessel) {
                        // Send to PPW for Sarawak vessels
                        $message = 'Permohonan vessel Sarawak berjaya dihantar ke PPW untuk semakan dan ulasan.';
                        
                        \Log::info('Sarawak vessel application sent to PPW by KDP', [
                            'application_id' => $application->application_id,
                            'kdp_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Sarawak',
                            'timestamp' => now()
                        ]);
                    } else {
                        // Send directly to KCSPT(N) for non-Sarawak vessels
                        $message = 'Permohonan berjaya dihantar ke KCSPT(N) untuk tindakan selanjutnya.';
                        
                        \Log::info('Non-Sarawak vessel application sent to KCSPT(N) by KDP', [
                            'application_id' => $application->application_id,
                            'kdp_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Non-Sarawak',
                            'timestamp' => now()
                        ]);
                    }
                    
                } elseif ($validated['kdp_status'] === 'tidak_disokong') {
                    // Return to applicant - not supported
                    $message = 'Permohonan tidak disokong dan dihantar semula kepada pemohon.';
                    
                    \Log::info('Application not supported by KDP', [
                        'application_id' => $application->application_id,
                        'kdp_reviewed_by' => Auth::id(),
                        'reason' => $validated['kdp_notes'],
                        'timestamp' => now()
                    ]);
                    
                } else { // tidak_lengkap
                    // Return to applicant - incomplete documents
                    $message = 'Permohonan tidak lengkap dan dihantar semula kepada pemohon untuk pembetulan.';
                    
                    \Log::info('Application marked incomplete by KDP', [
                        'application_id' => $application->application_id,
                        'kdp_reviewed_by' => Auth::id(),
                        'reason' => $validated['kdp_notes'],
                        'timestamp' => now()
                    ]);
                }
            }

            $application->update($updateData);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (Exception $e) {
            \Log::error('Error updating KDP application status', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Ralat berlaku: ' . $e->getMessage()
            ], 500);
        }
    }

    // API Methods
    public function getApplications(Request $request)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('status', 'approved')
            ->whereNotNull('reviewed_at')
            ->whereNull('kdp_reviewed_at')
            ->orderBy('reviewed_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function getApplication($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('status', 'approved')
            ->whereNotNull('reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function getReviewHistory($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['reviewer'])
            ->where('application_id', $id)
            ->firstOrFail();

        $history = [];
        
        // FAD Review History
        if ($application->reviewed_at) {
            $history[] = [
                'role' => 'FAD',
                'action' => 'reviewed',
                'status' => $application->status,
                'notes' => $application->review_notes,
                'reviewed_by' => $application->reviewer->name ?? 'System',
                'reviewed_at' => $application->reviewed_at,
            ];
        }
        
        // KDP Review History
        if ($application->kdp_reviewed_at) {
            $history[] = [
                'role' => 'KDP',
                'action' => 'reviewed',
                'status' => $application->kdp_status,
                'notes' => $application->kdp_notes,
                'reviewed_by' => $application->kdp_reviewer->name ?? 'System',
                'reviewed_at' => $application->kdp_reviewed_at,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    /**
     * Get state mapping array
     */
    private function getStateMapping()
    {
        return [
            '1' => 'Johor',
            '2' => 'Kedah', 
            '3' => 'Kelantan',
            '4' => 'Melaka',
            '5' => 'Negeri Sembilan',
            '6' => 'Pahang',
            '7' => 'Pulau Pinang',
            '8' => 'Perak',
            '9' => 'Perlis',
            '10' => 'Selangor',
            '11' => 'Terengganu',
            '12' => 'Sabah',
            '13' => 'Sarawak',
            '14' => 'Kuala Lumpur',
            '15' => 'Labuan',
            '16' => 'Putrajaya',
        ];
    }

    /**
     * Get state name by ID
     */
    private function getStateName($stateId)
    {
        $mapping = $this->getStateMapping();
        return $mapping[$stateId] ?? $stateId;
    }

    /**
     * Check if the vessel is from Sarawak based on application data
     */
    private function isSarawakVessel($application)
    {
        // Check state fields for Sarawak name (now stored as text)
        $stateFields = [
            'negeri' => $application->negeri,
            'negeri_syarikat' => $application->negeri_syarikat,
            'negeri_limbungan' => $application->negeri_limbungan
        ];
        
        $isSarawak = false;
        $foundInField = '';
        
        foreach ($stateFields as $fieldName => $value) {
            if (stripos($value, 'sarawak') !== false) {
                $isSarawak = true;
                $foundInField = $fieldName;
                break;
            }
        }
        
        // Debug logging 
        \Log::info('Sarawak Vessel Check', [
            'application_id' => $application->application_id,
            'negeri' => $application->negeri ?? 'NULL',
            'negeri_syarikat' => $application->negeri_syarikat ?? 'NULL',
            'negeri_limbungan' => $application->negeri_limbungan ?? 'NULL',
            'is_sarawak_vessel' => $isSarawak ? 'YES' : 'NO',
            'found_in_field' => $foundInField ?: 'NONE'
        ]);
        
        return $isSarawak;
    }
}
