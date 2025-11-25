<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class PpKpv04AController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that are submitted and ready for review
        $pending_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->submitted()
            ->whereNull('reviewed_at') // Not yet reviewed by FA
            ->orderBy('submitted_at', 'desc')
            ->paginate(10);

        // Get applications that have been completed and have Surat Keputusan (KPP file) available
        $approved_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('kpp_file')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.pp-kpv-04-a.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for review
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->firstOrFail();

        return view('app.pp-kpv-04-a.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'status' => 'required|in:under_review,approved,rejected',
                'review_notes' => 'nullable|string|max:1000',
                'review_status' => 'nullable|in:lengkap,tidak_lengkap',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            $reviewStatus = $validated['review_status'] ?? null;
            
            // Update application data
            $updateData = [
                'reviewed_by' => Auth::id(),
                'review_notes' => $validated['review_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - keep status as under_review, don't set reviewed_at
                $updateData['status'] = 'under_review';
                $message = 'Ulasan berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['status'] = $validated['status'];
                $updateData['reviewed_at'] = now();
                
                if ($reviewStatus === 'lengkap' && $validated['status'] === 'approved') {
                    // Send to KDP - you can add notification/queue logic here
                    $message = 'Permohonan berjaya dihantar ke KDP untuk tindakan selanjutnya.';
                    
                    // TODO: Add logic to notify KDP or create task for KDP
                    \Log::info('Application sent to KDP', [
                        'application_id' => $application->application_id,
                        'reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);
                    
                } elseif ($reviewStatus === 'tidak_lengkap' && $validated['status'] === 'rejected') {
                    // Send back to applicant - you can add notification logic here
                    $message = 'Permohonan berjaya dihantar semula kepada pemohon untuk pembetulan.';
                    
                    // TODO: Add logic to notify applicant via email/notification
                    \Log::info('Application returned to applicant', [
                        'application_id' => $application->application_id,
                        'applicant_id' => $application->user_id,
                        'reviewed_by' => Auth::id(),
                        'reason' => $validated['review_notes'],
                        'timestamp' => now()
                    ]);
                    
                } else {
                    $message = 'Status permohonan berjaya dikemaskini.';
                }
            }

            $application->update($updateData);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (Exception $e) {
            \Log::error('Error updating application status', [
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
            ->submitted()
            ->orderBy('submitted_at', 'desc')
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
        if ($application->reviewed_at) {
            $history[] = [
                'action' => 'reviewed',
                'status' => $application->status,
                'notes' => $application->review_notes,
                'reviewed_by' => $application->reviewer->name ?? 'System',
                'reviewed_at' => $application->reviewed_at,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    public function cetakPermohonan(Request $request, $id)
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

        // Build review history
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

        return view('app.pp-kpv-04-a.cetak-status-permohonan', compact('application', 'reviewHistory', 'isOfficialReview'));
    }

    public function cetakStatusPermohonan(Request $request, $id)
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

        // Build review history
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
                'stage' => 'KCSPT (Ketua Cawangan Sumber dan Pengurusan Tanjung)',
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
                'stage' => 'PPN/JPLS (Penolong Pengarah Negeri/Jabatan Perikanan Laut Sarawak)',
                'officer' => $application->ppnJplsReviewer->name ?? 'N/A',
                'status' => $application->ppn_jpls_status === 'lengkap' ? 'Lengkap' : 'Tidak Lengkap',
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
                'status' => $application->ppl_status === 'lengkap' ? 'Lengkap' : 'Tidak Lengkap',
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
                'status' => $application->kcl_status === 'lengkap' ? 'Lengkap' : 'Tidak Lengkap',
                'notes' => $application->kcl_notes ?? '-',
                'date' => $application->kcl_reviewed_at->format('d/m/Y H:i'),
                'order' => 7
            ];
        }

        // PK/SPT Review
        if ($application->pk_spt_reviewed_at) {
            $reviewHistory[] = [
                'stage' => 'PK/SPT (Pengarah Kawalan/Sektor Penguatkuasaan Tanjung)',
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

        return view('app.pp-kpv-04-a.cetak-status-permohonan', compact('application', 'reviewHistory', 'isOfficialReview'));
    }

    public function downloadSuratKeputusanDaerah($id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->where('pk_spt_status', 'disokong')
                ->whereNotNull('kpp_file')
                ->firstOrFail();

            $filePath = storage_path('app/public/' . $application->kpp_file);

            if (!file_exists($filePath)) {
                return back()->with('error', 'Surat Keputusan tidak dijumpai dalam sistem.');
            }

            return response()->download($filePath, 'Surat_Keputusan_' . $application->application_id . '.pdf');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for Bina Baru FA', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }
}
