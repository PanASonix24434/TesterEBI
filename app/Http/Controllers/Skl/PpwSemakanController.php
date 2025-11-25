<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class PpwSemakanController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get Sarawak vessel applications that have been approved by KDP and are ready for PPW review
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('kdp_status', 'disokong')
            ->whereNotNull('kdp_reviewed_at')
            ->whereNull('ppw_reviewed_at') // Not yet reviewed by PPW
            ->where(function($query) {
                // Only Sarawak vessels come to PPW
                $query->where(function($stateQuery) {
                    // For individu - check negeri field IS Sarawak
                    $stateQuery->where('jenis_pemilikan', 'individu')
                        ->where('negeri', 'Sarawak');
                })
                ->orWhere(function($stateQuery) {
                    // For syarikat - check negeri_syarikat field IS Sarawak
                    $stateQuery->where('jenis_pemilikan', 'syarikat')
                        ->where('negeri_syarikat', 'Sarawak');
                });
            })
            ->orderBy('kdp_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.ppw-semakan.senarai-tindakan', compact('applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific Sarawak vessel application for PPW review
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('kdp_status', 'disokong') // Must be approved by KDP first
            ->whereNotNull('kdp_reviewed_at')
            ->where(function($query) {
                // Only Sarawak vessels come to PPW
                $query->where(function($stateQuery) {
                    // For individu - check negeri field IS Sarawak
                    $stateQuery->where('jenis_pemilikan', 'individu')
                        ->where('negeri', 'Sarawak');
                })
                ->orWhere(function($stateQuery) {
                    // For syarikat - check negeri_syarikat field IS Sarawak
                    $stateQuery->where('jenis_pemilikan', 'syarikat')
                        ->where('negeri_syarikat', 'Sarawak');
                });
            })
            ->firstOrFail();

        return view('app.skl.ppw-semakan.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'ppw_status' => 'required|in:lengkap,tidak_lengkap',
                'ppw_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'ppw_reviewed_by' => Auth::id(),
                'ppw_notes' => $validated['ppw_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set ppw_reviewed_at yet
                $message = 'Ulasan PPW berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['ppw_status'] = $validated['ppw_status'];
                $updateData['ppw_reviewed_at'] = now();
                
                if ($validated['ppw_status'] === 'lengkap') {
                    // Send to KCSPT(N) for next level review
                    $message = 'Permohonan vessel Sarawak lengkap dan berjaya dihantar ke KCSPT(N) untuk tindakan selanjutnya.';
                    
                    \Log::info('Sarawak vessel application sent to KCSPT(N) by PPW', [
                        'application_id' => $application->application_id,
                        'ppw_reviewed_by' => Auth::id(),
                        'vessel_location' => 'Sarawak',
                        'timestamp' => now()
                    ]);
                    
                } else {
                    // Return to previous level (KDP) for correction
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk tindakan lanjut.';
                    
                    \Log::info('Sarawak vessel application returned by PPW', [
                        'application_id' => $application->application_id,
                        'ppw_reviewed_by' => Auth::id(),
                        'reason' => $validated['ppw_notes'],
                        'vessel_location' => 'Sarawak',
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
            \Log::error('Error updating PPW application status', [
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
            ->where('kdp_status', 'sokong')
            ->whereNotNull('kdp_reviewed_at')
            ->whereNull('ppw_reviewed_at')
            ->orderBy('kdp_reviewed_at', 'desc')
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
            ->where('kdp_status', 'sokong')
            ->whereNotNull('kdp_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function cetakStatus(Request $request, $id)
    {
        $application = PermohonanPerolehanVeselSkl::with([
            'user',
            'reviewer',
            'kdpReviewer',
            'ppwReviewer',
            'kcsptReviewer',
            'ppnJplsReviewer',
            'pplReviewer',
            'kclReviewer',
            'pkSptReviewer'
        ])->where('application_id', $id)->firstOrFail();

        // Build review history (same as other controllers)
        $reviewHistory = [];

        // FA Review
        if ($application->reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'FAD (Fisheries Administrative Division)',
                'officer' => $application->reviewer->name ?? 'N/A',
                'status' => $application->status === 'approved' ? 'Lulus' : ($application->status === 'rejected' ? 'Ditolak' : 'Dalam Semakan'),
                'notes' => $application->review_notes ?? '-',
                'date' => $application->reviewed_at->format('d/m/Y H:i'),
                'order' => 1
            ];
        }

        // KDP Review
        if ($application->kdp_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'KDP (Ketua Daerah Perikanan)',
                'officer' => $application->kdpReviewer->name ?? 'N/A',
                'status' => $application->kdp_status === 'disokong' ? 'Disokong' : ($application->kdp_status === 'tidak_disokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
                'notes' => $application->kdp_notes ?? '-',
                'date' => $application->kdp_reviewed_at->format('d/m/Y H:i'),
                'order' => 2
            ];
        }

        // PPW Review
        if ($application->ppw_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'PPW (Penolong Pengarah Wilayah)',
                'officer' => $application->ppwReviewer->name ?? 'N/A',
                'status' => $application->ppw_status === 'lengkap' ? 'Lengkap' : 'Tidak Lengkap',
                'notes' => $application->ppw_notes ?? '-',
                'date' => $application->ppw_reviewed_at->format('d/m/Y H:i'),
                'order' => 3
            ];
        }

        // KCSPT Review
        if ($application->kcspt_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'KCSPT (Ketua Cawangan Sumber dan Pembangunan Ternakan)',
                'officer' => $application->kcsptReviewer->name ?? 'N/A',
                'status' => $application->kcspt_status === 'lengkap' ? 'Lengkap' : 'Tidak Lengkap',
                'notes' => $application->kcspt_notes ?? '-',
                'date' => $application->kcspt_reviewed_at->format('d/m/Y H:i'),
                'order' => 4
            ];
        }

        // PPN/JPLS Review
        if ($application->ppn_jpls_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'PPN/JPLS (Penolong Pengarah Negeri/Jabatan Perikanan Laut Sabah)',
                'officer' => $application->ppnJplsReviewer->name ?? 'N/A',
                'status' => $application->ppn_jpls_status === 'disokong' ? 'Disokong' : ($application->ppn_jpls_status === 'tidak_disokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
                'notes' => $application->ppn_jpls_notes ?? '-',
                'date' => $application->ppn_jpls_reviewed_at->format('d/m/Y H:i'),
                'order' => 5
            ];
        }

        // PPL Review
        if ($application->ppl_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'PPL (Penolong Pengarah Laut)',
                'officer' => $application->pplReviewer->name ?? 'N/A',
                'status' => $application->ppl_status === 'disokong' ? 'Disokong' : ($application->ppl_status === 'tidak_disokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
                'notes' => $application->ppl_notes ?? '-',
                'date' => $application->ppl_reviewed_at->format('d/m/Y H:i'),
                'order' => 6
            ];
        }

        // KCL Review
        if ($application->kcl_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'KCL (Ketua Cawangan Laut)',
                'officer' => $application->kclReviewer->name ?? 'N/A',
                'status' => $application->kcl_status === 'disokong' ? 'Disokong' : ($application->kcl_status === 'tidak_disokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
                'notes' => $application->kcl_notes ?? '-',
                'date' => $application->kcl_reviewed_at->format('d/m/Y H:i'),
                'order' => 7
            ];
        }

        // PK-SPT Review (Final Decision)
        if ($application->pk_spt_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'PK-SPT (Pengarah Kebangsaan - Surat Perakuan Teknikal)',
                'officer' => $application->pkSptReviewer->name ?? 'N/A',
                'status' => $application->pk_spt_status === 'disokong' ? 'Disokong' : ($application->pk_spt_status === 'tidak_disokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
                'notes' => $application->pk_spt_notes ?? '-',
                'date' => $application->pk_spt_reviewed_at->format('d/m/Y H:i'),
                'order' => 8
            ];
        }

        // Sort by order
        usort($reviewHistory, function($a, $b) {
            return $a['order'] <=> $b['order'];
        });

        $isOfficialReview = true; // Always official for status printing

        return view('app.skl.ppw-semakan.cetak-status-permohonan', compact('application', 'reviewHistory', 'isOfficialReview'));
    }
}
