<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;

class PpnJplsSemakanTerpakaiController extends Controller
{
    public function senaraiTindakan(Request $request, $type = 'ppn')
    {
        // Determine if this is PPN or JPLS based on the current route
        $routeName = $request->route()->getName();
        $isJpls = str_contains($routeName, 'jpls');

        if ($isJpls) {
            // JPLS - Get Sarawak applications (regular and rayuan)
            $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where(function($query) {
                    // Regular Sarawak applications
                    $query->where('kcspt_status', 'lengkap')
                          ->whereNotNull('kcspt_reviewed_at')
                          ->where('negeri_asal_vesel_1', 'Sarawak');
                    // OR Sarawak rayuan applications
                    $query->orWhere(function($rayuanQuery) {
                        $rayuanQuery->where('rayuan_requested', true)
                                    ->whereNotNull('rayuan_submitted_at')
                                    ->where('negeri_asal_vesel_1', 'Sarawak')
                                    ->whereNull('jpls_reviewed_at');
                    });
                })
                ->whereNull('jpls_reviewed_at') // Not yet reviewed by JPLS
                ->orderBy('kcspt_reviewed_at', 'desc')
                ->paginate(10);

            return view('app.skl.jpls-semakan-terpakai.senarai-tindakan', compact('applications'));
        } else {
            // PPN - Get non-Sarawak applications (regular and rayuan)
            $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where(function($query) {
                    // Regular non-Sarawak applications
                    $query->where('kcspt_status', 'lengkap')
                          ->whereNotNull('kcspt_reviewed_at')
                          ->where(function($stateQuery) {
                              $stateQuery->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                                         ->orWhereNull('negeri_asal_vesel_1')
                                         ->orWhere('negeri_asal_vesel_1', '');
                          });
                    // OR non-Sarawak rayuan applications
                    $query->orWhere(function($rayuanQuery) {
                        $rayuanQuery->where('rayuan_requested', true)
                                    ->whereNotNull('rayuan_submitted_at')
                                    ->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                                    ->whereNull('ppn_reviewed_at');
                    });
                })
                ->whereNull('ppn_reviewed_at') // Not yet reviewed by PPN
                ->orderBy('kcspt_reviewed_at', 'desc')
                ->paginate(10);

            return view('app.skl.ppn-semakan-terpakai.senarai-tindakan', compact('applications'));
        }
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Determine if this is PPN or JPLS based on the current route
        $routeName = $request->route()->getName();
        $isJpls = str_contains($routeName, 'jpls');

        if ($isJpls) {
            // JPLS - Get Sarawak application (regular or rayuan)
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer'])
                ->where('id', $id)
                ->where(function($query) {
                    // Regular Sarawak applications
                    $query->where('kcspt_status', 'lengkap')
                          ->whereNotNull('kcspt_reviewed_at')
                          ->where('negeri_asal_vesel_1', 'Sarawak');
                    // OR Sarawak rayuan applications
                    $query->orWhere(function($rayuanQuery) {
                        $rayuanQuery->where('rayuan_requested', true)
                                    ->whereNotNull('rayuan_submitted_at')
                                    ->where('negeri_asal_vesel_1', 'Sarawak');
                    });
                })
                ->firstOrFail();

            return view('app.skl.jpls-semakan-terpakai.semakan', compact('application'));
        } else {
            // PPN - Get non-Sarawak application (regular or rayuan)
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer'])
                ->where('id', $id)
                ->where(function($query) {
                    // Regular non-Sarawak applications
                    $query->where('kcspt_status', 'lengkap')
                          ->whereNotNull('kcspt_reviewed_at')
                          ->where(function($stateQuery) {
                              $stateQuery->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                                         ->orWhereNull('negeri_asal_vesel_1')
                                         ->orWhere('negeri_asal_vesel_1', '');
                          });
                    // OR non-Sarawak rayuan applications
                    $query->orWhere(function($rayuanQuery) {
                        $rayuanQuery->where('rayuan_requested', true)
                                    ->whereNotNull('rayuan_submitted_at')
                                    ->where('negeri_asal_vesel_1', '!=', 'Sarawak');
                    });
                })
                ->firstOrFail();

            return view('app.skl.ppn-semakan-terpakai.semakan', compact('application'));
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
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

            // Update application data - use separate fields for PPN and JPLS
            if ($isJpls) {
                $updateData = [
                    'jpls_reviewer_id' => Auth::id(),
                    'jpls_notes' => $validated['ppn_jpls_notes'] ?? null,
                ];
                $statusField = 'jpls_status';
                $reviewedAtField = 'jpls_reviewed_at';
            } else {
                $updateData = [
                    'ppn_reviewed_by' => Auth::id(),
                    'ppn_notes' => $validated['ppn_jpls_notes'] ?? null,
                ];
                $statusField = 'ppn_status';
                $reviewedAtField = 'ppn_reviewed_at';
            }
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
                        'application_id' => $application->id,
                        'ppn_reviewed_by' => Auth::id(),
                        'vessel_location' => 'Non-Sarawak',
                        'timestamp' => now()
                    ]);

                } elseif ($status === 'tidak_disokong') {
                    // Return to applicant - not supported
                    $message = 'Permohonan tidak disokong dan dihantar semula kepada pemohon.';

                    \Log::info($isJpls ? 'Sarawak vessel application not supported by JPLS' : 'Non-Sarawak vessel application not supported by PPN', [
                        'application_id' => $application->id,
                        'reviewed_by' => Auth::id(),
                        'reason' => $validated['ppn_jpls_notes'],
                        'vessel_location' => $isJpls ? 'Sarawak' : 'Non-Sarawak',
                        'timestamp' => now()
                    ]);

                } else { // tidak_lengkap
                    // Return to previous level (KCSPT) for correction
                    $message = 'Permohonan tidak lengkap dan dihantar semula ke KCSPT untuk pembetulan.';

                    \Log::info($isJpls ? 'Sarawak vessel application marked incomplete by JPLS' : 'Non-Sarawak vessel application marked incomplete by PPN', [
                        'application_id' => $application->id,
                        'reviewed_by' => Auth::id(),
                        'reason' => $validated['ppn_jpls_notes'],
                        'vessel_location' => $isJpls ? 'Sarawak' : 'Non-Sarawak',
                        'timestamp' => now()
                    ]);
                }
            }

            $application->update($updateData);

            // Debug: Log what was actually updated
            \Log::info('JPLS/PPN Application Updated', [
                'application_id' => $application->id,
                'is_jpls' => $isJpls,
                'update_data' => $updateData,
                'final_jpls_status' => $application->fresh()->jpls_status,
                'final_jpls_reviewed_at' => $application->fresh()->jpls_reviewed_at,
                'final_ppn_status' => $application->fresh()->ppn_status,
                'final_ppn_reviewed_at' => $application->fresh()->ppn_reviewed_at,
            ]);

            return response()->json([
                'success' => true,
                'message' => $message,
                'debug_info' => [
                    'application_id' => $application->id,
                    'is_jpls' => $isJpls,
                    'update_data' => $updateData,
                    'jpls_status' => $application->fresh()->jpls_status,
                    'jpls_reviewed_at' => $application->fresh()->jpls_reviewed_at,
                ]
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
        $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('kcspt_status', 'lulus')
            ->whereNotNull('kcspt_reviewed_at')
            ->whereNull('ppn_reviewed_at')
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
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer'])
            ->where('id', $id)
            ->where('kcspt_status', 'lulus')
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