<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;

class PpKpv04BController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that are submitted and ready for review by FA
        // Applications that have been approved (sent to KDP) should NOT appear here
        $pending_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->submitted()
            ->whereNotNull('submitted_at') // Must have been submitted
            ->whereNull('fa_reviewed_at') // Not yet reviewed by FA
            ->where('status', '!=', 'approved') // Not yet approved (sent to KDP)
            ->where('status', '!=', 'rejected') // Not rejected
            ->orderBy('submitted_at', 'desc')
            ->paginate(10);

        // Get applications that have been fully approved and have Surat Keputusan (KPP file)
        $approved_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('kpp_file')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.pp-kpv-04-b.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for review
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->findOrFail($id);

        // Get approved applications that have been fully approved and have Surat Keputusan
        $approvedApplications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('surat_keputusan_number')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->get();

        return view('app.pp-kpv-04-b.semakan', compact('application', 'approvedApplications'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            $validated = $request->validate([
                'status' => 'required|in:under_review,approved,rejected',
                'review_notes' => 'nullable|string|max:1000',
                'review_status' => 'nullable|in:lengkap,tidak_lengkap',
                'inspection_date' => 'nullable|date_format:Y-m-d\TH:i',
                'inspection_location' => 'nullable|string|max:255',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            $reviewStatus = $validated['review_status'] ?? null;

            // Update application data
            $updateData = [
                'fa_reviewer_id' => Auth::id(),
                'fa_notes' => $validated['review_notes'] ?? null,
            ];

            // Add inspection date and location if review status is lengkap
            if ($reviewStatus === 'lengkap') {
                if (!empty($validated['inspection_date'])) {
                    $updateData['lpi_1_inspection_date'] = $validated['inspection_date'];
                    $updateData['lpi_1_status'] = 'pending_kdp_confirmation';
                }
                if (!empty($validated['inspection_location'])) {
                    $updateData['inspection_location'] = $validated['inspection_location'];
                }
            }

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - keep status as under_review, don't set reviewed_at
                $updateData['status'] = 'under_review';
                $message = 'Ulasan berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['status'] = $validated['status'];
                $updateData['fa_reviewed_at'] = now();
                $updateData['fa_status'] = $reviewStatus;

                if ($reviewStatus === 'lengkap' && $validated['status'] === 'approved') {
                    // Send to KDP - you can add notification/queue logic here
                    $message = 'Permohonan berjaya dihantar ke KDP untuk tindakan selanjutnya.';

                    // Record inspection date submission in tracking table
                    if (!empty($validated['inspection_date'])) {
                        DB::table('inspection_date_tracking')->updateOrInsert(
                            ['application_id' => $application->id],
                            [
                                'fa_submitted_date' => $validated['inspection_date'],
                                'fa_submitted_by' => Auth::id(),
                                'fa_submitted_at' => now(),
                                'updated_at' => now(),
                            ]
                        );
                    }

                    // TODO: Add logic to notify KDP or create task for KDP
                    \Log::info('Application sent to KDP', [
                        'application_id' => $application->id,
                        'reviewed_by' => Auth::id(),
                        'inspection_date' => $validated['inspection_date'] ?? null,
                        'inspection_location' => $validated['inspection_location'] ?? null,
                        'timestamp' => now()
                    ]);

                } elseif ($reviewStatus === 'tidak_lengkap' && $validated['status'] === 'rejected') {
                    // Send back to applicant - you can add notification logic here
                    $message = 'Permohonan berjaya dihantar semula kepada pemohon untuk pembetulan.';

                    // TODO: Add logic to notify applicant via email/notification
                    \Log::info('Application returned to applicant', [
                        'application_id' => $application->id,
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
        $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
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
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function getReviewHistory($id)
    {
        $application = PermohonanPerolehanVeselSklTerpakai::with(['faReviewer'])
            ->findOrFail($id);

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
        $application = PermohonanPerolehanVeselSklTerpakai::with([
            'user',
            'reviewer',
            'kdpReviewer',
            'ppwReviewer',
            'kcsptReviewer',
            'ppnJplsReviewer',
            'pplReviewer',
            'kclReviewer',
            'pkSptReviewer'
        ])->findOrFail($id);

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

        // Determine current status based on application progress
        $currentStatus = $this->getCurrentStatus($application);

        $isOfficialReview = true; // Always official for status printing

        return view('app.pp-kpv-04-b.cetak-status-permohonan', compact('application', 'reviewHistory', 'currentStatus', 'isOfficialReview'));
    }

    public function cetakStatusPermohonan(Request $request, $id)
    {
        $application = PermohonanPerolehanVeselSklTerpakai::with([
            'user',
            'reviewer',
            'kdpReviewer',
            'ppwReviewer',
            'kcsptReviewer',
            'ppnJplsReviewer',
            'pplReviewer',
            'kclReviewer',
            'pkSptReviewer'
        ])->findOrFail($id);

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

        // Determine current status based on application progress
        $currentStatus = $this->getCurrentStatus($application);

        $isOfficialReview = true; // Always official for status printing

        return view('app.pp-kpv-04-b.cetak-status-permohonan', compact('application', 'reviewHistory', 'currentStatus', 'isOfficialReview'));
    }

    public function downloadSuratKeputusanDaerah($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
                ->where('pk_spt_status', 'disokong')
                ->whereNotNull('kpp_file')
                ->firstOrFail();

            $filePath = storage_path('app/public/' . $application->kpp_file);

            if (!file_exists($filePath)) {
                return back()->with('error', 'Surat Keputusan tidak dijumpai dalam sistem.');
            }

            return response()->download($filePath, 'Surat_Keputusan_' . $application->application_id . '.pdf');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for FA', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    private function getCurrentStatus($application)
    {
        // Check PK-SPT (Final decision)
        if ($application->pk_spt_reviewed_at) {
            return [
                'stage' => 'PK-SPT (Pengarah Kebangsaan)',
                'status' => $application->pk_spt_status === 'disokong' ? 'Disokong' : 'Tidak Disokong',
                'date' => $application->pk_spt_reviewed_at->format('d/m/Y'),
                'final' => true
            ];
        }

        // Check KCL
        if ($application->kcl_reviewed_at) {
            return [
                'stage' => 'KCL (Ketua Cawangan Laut)',
                'status' => $application->kcl_status === 'disokong' ? 'Disokong - Sedang menunggu semakan PK-SPT' : 'Tidak Disokong',
                'date' => $application->kcl_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check PPL
        if ($application->ppl_reviewed_at) {
            return [
                'stage' => 'PPL (Penolong Pengarah Laut)',
                'status' => $application->ppl_status === 'disokong' ? 'Disokong - Sedang menunggu semakan KCL' : 'Tidak Disokong',
                'date' => $application->ppl_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check PPN/JPLS
        if ($application->ppn_reviewed_at || $application->jpls_reviewed_at) {
            return [
                'stage' => 'PPN/JPLS',
                'status' => 'Sedang menunggu semakan PPL',
                'date' => ($application->ppn_reviewed_at ?? $application->jpls_reviewed_at)->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check KCSPT
        if ($application->kcspt_reviewed_at) {
            return [
                'stage' => 'KCSPT (Ketua Cawangan Sumber dan Pembangunan Ternakan)',
                'status' => $application->kcspt_status === 'lulus' ? 'Lulus - Sedang menunggu semakan PPN/JPLS' : 'Tidak Lulus',
                'date' => $application->kcspt_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check PPW
        if ($application->ppw_reviewed_at) {
            return [
                'stage' => 'PPW (Penolong Pengarah Wilayah)',
                'status' => $application->ppw_status === 'lulus' ? 'Lulus - Sedang menunggu semakan KCSPT' : 'Tidak Lulus',
                'date' => $application->ppw_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check KDP
        if ($application->kdp_reviewed_at) {
            return [
                'stage' => 'KDP (Ketua Daerah Perikanan)',
                'status' => $application->kdp_status === 'sokong' ? 'Disokong - Sedang menunggu semakan PPW/KCSPT' : 'Tidak Disokong',
                'date' => $application->kdp_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Check FA
        if ($application->fa_reviewed_at) {
            return [
                'stage' => 'FA (Fisheries Administrative Division)',
                'status' => $application->fa_status === 'lengkap' ? 'Lengkap - Sedang menunggu semakan KDP' : 'Tidak Lengkap',
                'date' => $application->fa_reviewed_at->format('d/m/Y'),
                'final' => false
            ];
        }

        // Default - still at FA level
        return [
            'stage' => 'FA (Fisheries Administrative Division)',
            'status' => 'Sedang menunggu semakan',
            'date' => $application->submitted_at ? $application->submitted_at->format('d/m/Y') : '-',
            'final' => false
        ];
    }
}