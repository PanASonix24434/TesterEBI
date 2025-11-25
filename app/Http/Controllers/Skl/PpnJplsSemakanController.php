<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class PpnJplsSemakanController extends Controller
{
    public function senaraiTindakan(Request $request, $type = 'ppn')
    {
        // Determine if this is PPN or JPLS based on the current route
        $routeName = $request->route()->getName();
        $isJpls = str_contains($routeName, 'jpls');
        
        if ($isJpls) {
            // JPLS - Get Sarawak applications
            $applications = PermohonanPerolehanVeselSkl::with(['user'])
                ->where('kcspt_status', 'lengkap')
                ->whereNotNull('kcspt_reviewed_at')
                ->whereNull('ppn_jpls_reviewed_at') // Not yet reviewed by JPLS
                ->where(function($query) {
                    // Only Sarawak vessels come to JPLS
                    $query->where(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'individu')
                            ->where('negeri', 'Sarawak');
                    })
                    ->orWhere(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'syarikat')
                            ->where('negeri_syarikat', 'Sarawak');
                    });
                })
                ->orderBy('kcspt_reviewed_at', 'desc')
                ->paginate(10);
                
            return view('app.skl.jpls-semakan.senarai-tindakan', compact('applications'));
        } else {
            // PPN - Get non-Sarawak applications
            $applications = PermohonanPerolehanVeselSkl::with(['user'])
                ->where('kcspt_status', 'lengkap')
                ->whereNotNull('kcspt_reviewed_at')
                ->whereNull('ppn_jpls_reviewed_at') // Not yet reviewed by PPN
                ->where(function($query) {
                    // Only NON-Sarawak vessels come to PPN
                    $query->where(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'individu')
                            ->where('negeri', '!=', 'Sarawak');
                    })
                    ->orWhere(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'syarikat')
                            ->where('negeri_syarikat', '!=', 'Sarawak');
                    });
                })
                ->orderBy('kcspt_reviewed_at', 'desc')
                ->paginate(10);
                
            return view('app.skl.ppn-semakan.senarai-tindakan', compact('applications'));
        }
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Determine if this is PPN or JPLS based on the current route
        $routeName = $request->route()->getName();
        $isJpls = str_contains($routeName, 'jpls');
        
        if ($isJpls) {
            // JPLS - Get Sarawak application
            $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
                ->where('application_id', $id)
                ->where('kcspt_status', 'lengkap')
                ->whereNotNull('kcspt_reviewed_at')
                ->where(function($query) {
                    // Only Sarawak vessels come to JPLS
                    $query->where(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'individu')
                            ->where('negeri', 'Sarawak');
                    })
                    ->orWhere(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'syarikat')
                            ->where('negeri_syarikat', 'Sarawak');
                    });
                })
                ->firstOrFail();
                
            return view('app.skl.jpls-semakan.semakan', compact('application'));
        } else {
            // PPN - Get non-Sarawak application
            $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
                ->where('application_id', $id)
                ->where('kcspt_status', 'lengkap')
                ->whereNotNull('kcspt_reviewed_at')
                ->where(function($query) {
                    // Only NON-Sarawak vessels come to PPN
                    $query->where(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'individu')
                            ->where('negeri', '!=', 'Sarawak');
                    })
                    ->orWhere(function($stateQuery) {
                        $stateQuery->where('jenis_pemilikan', 'syarikat')
                            ->where('negeri_syarikat', '!=', 'Sarawak');
                    });
                })
                ->firstOrFail();
                
            return view('app.skl.ppn-semakan.semakan', compact('application'));
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            // Determine if this is PPN or JPLS based on the current route
            $routeName = $request->route()->getName();
            $isJpls = str_contains($routeName, 'jpls');
            
            $validated = $request->validate([
                'ppn_jpls_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'ppn_jpls_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data - use same database columns for both PPN and JPLS
            $updateData = [
                'ppn_jpls_reviewed_by' => Auth::id(),
                'ppn_jpls_notes' => $validated['ppn_jpls_notes'] ?? null,
            ];
            $statusField = 'ppn_jpls_status';
            $reviewedAtField = 'ppn_jpls_reviewed_at';
            $status = $validated['ppn_jpls_status'];
            $draftMessage = $isJpls ? 'Ulasan JPLS berjaya disimpan sebagai draf.' : 'Ulasan PPN berjaya disimpan sebagai draf.';

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set reviewed_at yet
                $message = $draftMessage;
            } else {
                // Final submission
                $updateData[$statusField] = $status;
                $updateData[$reviewedAtField] = now();
                
                if ($status === 'disokong') {
                    // Send to PPL for next level review
                    $message = 'Permohonan berjaya dihantar ke PPL untuk tindakan selanjutnya.';
                    
                    \Log::info('Non-Sarawak vessel application sent to PPL by PPN', [
                        'application_id' => $application->application_id,
                        'ppn_reviewed_by' => Auth::id(),
                        'vessel_location' => 'Non-Sarawak',
                        'timestamp' => now()
                    ]);
                    
                } elseif ($status === 'tidak_disokong') {
                    // Return to applicant - not supported
                    $message = 'Permohonan tidak disokong dan dihantar semula kepada pemohon.';
                    
                    \Log::info($isJpls ? 'Sarawak vessel application not supported by JPLS' : 'Non-Sarawak vessel application not supported by PPN', [
                        'application_id' => $application->application_id,
                        'reviewed_by' => Auth::id(),
                        'reason' => $validated['ppn_jpls_notes'],
                        'vessel_location' => $isJpls ? 'Sarawak' : 'Non-Sarawak',
                        'timestamp' => now()
                    ]);
                    
                } else { // tidak_lengkap
                    // Return to previous level (KCSPT) for correction
                    $message = 'Permohonan tidak lengkap dan dihantar semula ke KCSPT untuk pembetulan.';
                    
                    \Log::info($isJpls ? 'Sarawak vessel application marked incomplete by JPLS' : 'Non-Sarawak vessel application marked incomplete by PPN', [
                        'application_id' => $application->application_id,
                        'reviewed_by' => Auth::id(),
                        'reason' => $validated['ppn_jpls_notes'],
                        'vessel_location' => $isJpls ? 'Sarawak' : 'Non-Sarawak',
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
            \Log::error('Error updating PPN application status', [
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
            ->where('kcspt_status', 'lengkap')
            ->whereNotNull('kcspt_reviewed_at')
            ->whereNull('ppn_jpls_reviewed_at')
            ->where(function($query) {
                // Only NON-Sarawak vessels come to PPN
                $query->where(function($stateQuery) {
                    $stateQuery->where('jenis_pemilikan', 'individu')
                        ->where('negeri', '!=', 'Sarawak');
                })
                ->orWhere(function($stateQuery) {
                    $stateQuery->where('jenis_pemilikan', 'syarikat')
                        ->where('negeri_syarikat', '!=', 'Sarawak');
                });
            })
            ->orderBy('kcspt_reviewed_at', 'desc')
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
            ->where('kcspt_status', 'lengkap')
            ->whereNotNull('kcspt_reviewed_at')
            ->where(function($query) {
                // Only NON-Sarawak vessels come to PPN
                $query->where(function($stateQuery) {
                    $stateQuery->where('jenis_pemilikan', 'individu')
                        ->where('negeri', '!=', 'Sarawak');
                })
                ->orWhere(function($stateQuery) {
                    $stateQuery->where('jenis_pemilikan', 'syarikat')
                        ->where('negeri_syarikat', '!=', 'Sarawak');
                });
            })
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }
}
