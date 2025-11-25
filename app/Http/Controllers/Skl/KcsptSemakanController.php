<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class KcsptSemakanController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications from two sources ready for KCSPT review:
        // 1. Non-Sarawak vessels: kdp_status = 'disokong' AND kdp_reviewed_at is not null AND ppw_reviewed_at is null
        // 2. Sarawak vessels: ppw_status = 'lengkap' AND ppw_reviewed_at is not null
        // Both groups should NOT have kcspt_reviewed_at set yet
        $pending_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where(function($query) {
                // Non-Sarawak vessels from KDP (kdp_status = 'disokong' and NOT Sarawak)
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'disokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at')
                        ->where(function($nestedQuery) {
                            $nestedQuery->where(function($stateQuery) {
                                // For individu - check negeri field is NOT Sarawak
                                $stateQuery->where('jenis_pemilikan', 'individu')
                                    ->where(function($innerQuery) {
                                        $innerQuery->where('negeri', '!=', 'Sarawak')
                                            ->orWhereNull('negeri')
                                            ->orWhere('negeri', '');
                                    });
                            })
                            ->orWhere(function($stateQuery) {
                                // For syarikat - check negeri_syarikat field is NOT Sarawak
                                $stateQuery->where('jenis_pemilikan', 'syarikat')
                                    ->where(function($innerQuery) {
                                        $innerQuery->where('negeri_syarikat', '!=', 'Sarawak')
                                            ->orWhereNull('negeri_syarikat')
                                            ->orWhere('negeri_syarikat', '');
                                    });
                            });
                        });
                })
                // Sarawak vessels from PPW (ppw_status = 'lengkap' and IS Sarawak)
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lengkap')
                        ->whereNotNull('ppw_reviewed_at')
                        ->where(function($nestedQuery) {
                            $nestedQuery->where(function($stateQuery) {
                                // For individu - check negeri field IS Sarawak
                                $stateQuery->where('jenis_pemilikan', 'individu')
                                    ->where('negeri', 'Sarawak');
                            })
                            ->orWhere(function($stateQuery) {
                                // For syarikat - check negeri_syarikat field IS Sarawak
                                $stateQuery->where('jenis_pemilikan', 'syarikat')
                                    ->where('negeri_syarikat', 'Sarawak');
                            });
                        });
                });
            })
            ->whereNull('kcspt_reviewed_at') // Not yet reviewed by KCSPT
            ->orderBy(DB::raw('COALESCE(ppw_reviewed_at, kdp_reviewed_at)'), 'desc')
            ->paginate(10);

        // Get applications that have been completed and have Surat Keputusan (KPP file) available
        $approved_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('kpp_file')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.kcspt-semakan.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for KCSPT review from either source:
        // 1. Non-Sarawak vessels: kdp_status = 'disokong' AND kdp_reviewed_at is not null AND ppw_reviewed_at is null
        // 2. Sarawak vessels: ppw_status = 'lengkap' AND ppw_reviewed_at is not null
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where(function($query) {
                // Non-Sarawak vessels from KDP (kdp_status = 'disokong' and NOT Sarawak)
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'disokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at')
                        ->where(function($nestedQuery) {
                            $nestedQuery->where(function($stateQuery) {
                                // For individu - check negeri field is NOT Sarawak
                                $stateQuery->where('jenis_pemilikan', 'individu')
                                    ->where(function($innerQuery) {
                                        $innerQuery->where('negeri', '!=', 'Sarawak')
                                            ->orWhereNull('negeri')
                                            ->orWhere('negeri', '');
                                    });
                            })
                            ->orWhere(function($stateQuery) {
                                // For syarikat - check negeri_syarikat field is NOT Sarawak
                                $stateQuery->where('jenis_pemilikan', 'syarikat')
                                    ->where(function($innerQuery) {
                                        $innerQuery->where('negeri_syarikat', '!=', 'Sarawak')
                                            ->orWhereNull('negeri_syarikat')
                                            ->orWhere('negeri_syarikat', '');
                                    });
                            });
                        });
                })
                // Sarawak vessels from PPW (ppw_status = 'lengkap' and IS Sarawak)
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lengkap')
                        ->whereNotNull('ppw_reviewed_at')
                        ->where(function($nestedQuery) {
                            $nestedQuery->where(function($stateQuery) {
                                // For individu - check negeri field IS Sarawak
                                $stateQuery->where('jenis_pemilikan', 'individu')
                                    ->where('negeri', 'Sarawak');
                            })
                            ->orWhere(function($stateQuery) {
                                // For syarikat - check negeri_syarikat field IS Sarawak
                                $stateQuery->where('jenis_pemilikan', 'syarikat')
                                    ->where('negeri_syarikat', 'Sarawak');
                            });
                        });
                });
            })
            ->firstOrFail();

        return view('app.skl.kcspt-semakan.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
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
                            'application_id' => $application->application_id,
                            'kcspt_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Sarawak',
                            'timestamp' => now()
                        ]);
                    } else {
                        // Send to PPN for non-Sarawak vessels
                        $message = 'Permohonan berjaya dihantar ke PPN untuk semakan dan ulasan.';
                        
                        \Log::info('Non-Sarawak vessel application sent to PPN by KCSPT', [
                            'application_id' => $application->application_id,
                            'kcspt_reviewed_by' => Auth::id(),
                            'vessel_location' => 'Non-Sarawak',
                            'timestamp' => now()
                        ]);
                    }
                    
                } else {
                    // Return to previous level based on KCSPT decision
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk tindakan lanjut.';
                    
                    \Log::info('Application not complete by KCSPT', [
                        'application_id' => $application->application_id,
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
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where(function($query) {
                // Non-Sarawak vessels from KDP
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'disokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at');
                })
                // Sarawak vessels from PPW
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lengkap')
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
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where(function($query) {
                // Non-Sarawak vessels from KDP
                $query->where(function($subQuery) {
                    $subQuery->where('kdp_status', 'disokong')
                        ->whereNotNull('kdp_reviewed_at')
                        ->whereNull('ppw_reviewed_at');
                })
                // Sarawak vessels from PPW
                ->orWhere(function($subQuery) {
                    $subQuery->where('ppw_status', 'lengkap')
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
        \Log::info('KCSPT Sarawak Vessel Check', [
            'application_id' => $application->application_id,
            'negeri' => $application->negeri ?? 'NULL',
            'negeri_syarikat' => $application->negeri_syarikat ?? 'NULL',
            'negeri_limbungan' => $application->negeri_limbungan ?? 'NULL',
            'is_sarawak_vessel' => $isSarawak ? 'YES' : 'NO',
            'found_in_field' => $foundInField ?: 'NONE'
        ]);
        
        return $isSarawak;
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

        return view('app.skl.kcspt-semakan.cetak-status-permohonan', compact('application', 'reviewHistory', 'isOfficialReview'));
    }

    public function downloadSuratKeputusanNegeri($id)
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
            \Log::error('Error downloading Surat Keputusan for Bina Baru KCSPT', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }
}
