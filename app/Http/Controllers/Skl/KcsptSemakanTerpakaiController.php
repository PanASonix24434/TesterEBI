<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;

class KcsptSemakanTerpakaiController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications from two sources ready for KCSPT review:
        // 1. Non-Sarawak vessels: kdp_status = 'sokong' AND kdp_reviewed_at is not null AND ppw_reviewed_at is null
        // 2. Sarawak vessels: ppw_status = 'lulus' AND ppw_reviewed_at is not null
        // Both groups should NOT have kcspt_reviewed_at set yet
        $pending_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where(function($query) {
                // Regular applications
                $query->where(function($subQuery) {
                    // Non-Sarawak vessels from KDP
                    $subQuery->where('kdp_status', 'disokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at')
                        ->where('negeri_asal_vesel_1', '!=', 'Sarawak');
                })
                // Sarawak vessels from PPW
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lulus')
                        ->whereNotNull('ppw_reviewed_at')
                        ->where('negeri_asal_vesel_1', 'Sarawak');
                })
                // OR Sarawak rayuan applications
                ->orWhere(function($rayuanQuery) {
                    $rayuanQuery->where('rayuan_requested', true)
                                ->whereNotNull('rayuan_submitted_at')
                                ->where('negeri_asal_vesel_1', 'Sarawak')
                                ->whereNull('kcspt_reviewed_at');
                });
            })
            ->whereNull('kcspt_reviewed_at') // Not yet reviewed by KCSPT
            ->orderBy(DB::raw('COALESCE(ppw_reviewed_at, kdp_reviewed_at)'), 'desc')
            ->paginate(10);

        // Get applications that have been completed and have Surat Keputusan (KPP file) available
        $approved_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('kpp_file')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.kcspt-semakan-terpakai.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for KCSPT review from either source:
        // 1. Non-Sarawak vessels: kdp_status = 'sokong' AND kdp_reviewed_at is not null AND ppw_reviewed_at is null
        // 2. Sarawak vessels: ppw_status = 'lulus' AND ppw_reviewed_at is not null
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppwReviewer'])
            ->findOrFail($id);

        return view('app.skl.kcspt-semakan-terpakai.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'kcspt_status' => 'required|in:lengkap,tidak_lengkap',
                'kcspt_notes' => 'nullable|string',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';

            // Update application data
            $updateData = [
                'kcspt_reviewed_by' => Auth::id(),
                'kcspt_notes' => $validated['kcspt_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set kcspt_reviewed_at yet
                $message = 'Ulasan KCSPT berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['kcspt_status'] = $validated['kcspt_status'];
                $updateData['kcspt_reviewed_at'] = now();

                if ($validated['kcspt_status'] === 'lengkap') {
                    // Check if Sarawak vessel to determine routing
                    $isSarawakVessel = $this->isSarawakVessel($application);

                    if ($isSarawakVessel) {
                        // Send to JPLS for Sarawak vessels
                        $message = 'Permohonan vessel Sarawak berjaya dihantar ke JPLS untuk semakan dan ulasan.';

                        \Log::info('Sarawak vessel application sent to JPLS by KCSPT', [
                            'application_id' => $application->id,
                            'kcspt_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Sarawak',
                            'timestamp' => now()
                        ]);
                    } else {
                        // Send to PPN for non-Sarawak vessels
                        $message = 'Permohonan berjaya dihantar ke PPN untuk semakan dan ulasan.';

                        \Log::info('Non-Sarawak vessel application sent to PPN by KCSPT', [
                            'application_id' => $application->id,
                            'kcspt_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Non-Sarawak',
                            'timestamp' => now()
                        ]);
                    }

                } else {
                    // Return to previous level based on KCSPT decision
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk tindakan lanjut.';

                    \Log::info('Application not complete by KCSPT', [
                        'application_id' => $application->id,
                        'kcspt_reviewed_by' => Auth::id(),
                        'reason' => $validated['kcspt_notes'],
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
            \Log::error('Error updating KCSPT application status', [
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
            ->where(function($query) {
                // Non-Sarawak vessels from KDP
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'sokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at');
                })
                // Sarawak vessels from PPW
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lulus')
                        ->whereNotNull('ppw_reviewed_at');
                });
            })
            ->whereNull('kcspt_reviewed_at')
            ->orderBy(DB::raw('COALESCE(ppw_reviewed_at, kdp_reviewed_at)'), 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function getApplication($id)
    {
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppwReviewer'])
            ->where('id', $id)
            ->where(function($query) {
                // Non-Sarawak vessels from KDP
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'sokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at');
                })
                // Sarawak vessels from PPW
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lulus')
                        ->whereNotNull('ppw_reviewed_at');
                });
            })
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    /**
     * Check if the vessel is from Sarawak based on application data
     */
    private function isSarawakVessel($application)
    {
        // Check vessel origin state field - this should match JPLS filtering logic
        $vesselOriginState = $application->negeri_asal_vesel_1;
        $isSarawak = false;
        $foundInField = '';

        // Primary check: vessel origin state (this is what JPLS uses)
        if (stripos($vesselOriginState, 'sarawak') !== false) {
            $isSarawak = true;
            $foundInField = 'negeri_asal_vesel_1';
        }

        // Fallback check: other state fields if vessel origin is empty
        if (!$isSarawak && empty($vesselOriginState)) {
            $stateFields = [
                'negeri' => $application->negeri,
                'negeri_syarikat' => $application->negeri_syarikat,
                'negeri_limbungan' => $application->negeri_limbungan
            ];

            foreach ($stateFields as $fieldName => $value) {
                if (stripos($value, 'sarawak') !== false) {
                    $isSarawak = true;
                    $foundInField = $fieldName;
                    break;
                }
            }
        }

        // Debug logging
        \Log::info('KCSPT Sarawak Vessel Check', [
            'application_id' => $application->id,
            'negeri_asal_vesel_1' => $vesselOriginState ?? 'NULL',
            'negeri' => $application->negeri ?? 'NULL',
            'negeri_syarikat' => $application->negeri_syarikat ?? 'NULL',
            'negeri_limbungan' => $application->negeri_limbungan ?? 'NULL',
            'is_sarawak_vessel' => $isSarawak ? 'YES' : 'NO',
            'found_in_field' => $foundInField ?: 'NONE'
        ]);

        return $isSarawak;
    }

    public function downloadSuratKeputusanNegeri($id)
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
            \Log::error('Error downloading Surat Keputusan for KCSPT', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    public function cetakStatus(Request $request, $id)
    {
        $application = PermohonanPerolehanVeselSklTerpakai::with([
            'user',
            'faReviewer',
            'kdpReviewer',
            'ppwReviewer',
            'kcsptReviewer',
            'ppnReviewer',
            'pplReviewer',
            'kclReviewer',
            'pkSptReviewer'
        ])->where('id', $id)->firstOrFail();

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
                'status' => $application->kdp_status === 'sokong' ? 'Disokong' : ($application->kdp_status === 'tidak_sokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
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
                'status' => $application->ppn_jpls_status === 'sokong' ? 'Disokong' : ($application->ppn_jpls_status === 'tidak_sokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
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
                'status' => $application->ppl_status === 'sokong' ? 'Disokong' : ($application->ppl_status === 'tidak_sokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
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
                'status' => $application->kcl_status === 'sokong' ? 'Disokong' : ($application->kcl_status === 'tidak_sokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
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
                'status' => $application->pk_spt_status === 'sokong' ? 'Disokong' : ($application->pk_spt_status === 'tidak_sokong' ? 'Tidak Disokong' : 'Tidak Lengkap'),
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

        return view('app.skl.kcspt-semakan-terpakai.cetak-status-permohonan', compact('application', 'reviewHistory', 'isOfficialReview'));
    }
}