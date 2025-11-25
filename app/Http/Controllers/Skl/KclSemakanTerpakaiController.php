<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;

class KclSemakanTerpakaiController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by PPL and are ready for KCL review
        // Also include rayuan applications (both Sarawak and non-Sarawak)
        $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where(function($query) {
                // Regular applications approved by PPL
                $query->where('ppl_status', 'disokong')
                      ->whereNotNull('ppl_reviewed_at');
                // OR rayuan applications that should go to KCL
                $query->orWhere(function($rayuanQuery) {
                    $rayuanQuery->where('rayuan_requested', true)
                                ->whereNotNull('rayuan_submitted_at')
                                ->whereNull('kcl_reviewed_at');
                });
            })
            ->whereNull('kcl_reviewed_at') // Not yet reviewed by KCL
            ->orderBy('ppl_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.kcl-semakan-terpakai.senarai-tindakan', compact('applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for KCL review (regular or rayuan)
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer', 'jplsReviewer', 'pplReviewer', 'kclReviewer'])
            ->findOrFail($id);

        return view('app.skl.kcl-semakan-terpakai.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'kcl_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'kcl_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';

            // Update application data
            $updateData = [
                'kcl_reviewed_by' => Auth::id(),
                'kcl_notes' => $validated['kcl_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set kcl_reviewed_at yet
                $message = 'Ulasan KCL berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['kcl_status'] = $validated['kcl_status'];
                $updateData['kcl_reviewed_at'] = now();

                if ($validated['kcl_status'] === 'disokong') {
                    // Send to PK for SPT generation/approval
                    $message = 'Permohonan berjaya dihantar ke PK untuk pengeluaran SPT.';

                    \Log::info('Application sent to PK for SPT generation by KCL', [
                        'application_id' => $application->id,
                        'kcl_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);

                } elseif ($validated['kcl_status'] === 'tidak_lengkap') {
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk pembetulan.';

                    \Log::info('Application marked incomplete by KCL', [
                        'application_id' => $application->id,
                        'kcl_reviewed_by' => Auth::id(),
                        'reason' => $validated['kcl_notes'],
                        'timestamp' => now()
                    ]);

                } else {
                    // tidak_disokong
                    $message = 'Permohonan tidak disokong dan dihantar semula untuk tindakan lanjut.';

                    \Log::info('Application not supported by KCL', [
                        'application_id' => $application->id,
                        'kcl_reviewed_by' => Auth::id(),
                        'reason' => $validated['kcl_notes'],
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
            \Log::error('Error updating KCL application status', [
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
            ->where('ppl_status', 'disokong')
            ->whereNotNull('ppl_reviewed_at')
            ->whereNull('kcl_reviewed_at')
            ->orderBy('ppl_reviewed_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $applications
        ]);
    }

    public function getApplication($id)
    {
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer', 'pplReviewer', 'kclReviewer'])
            ->where('id', $id)
            ->where('ppl_status', 'disokong')
            ->whereNotNull('ppl_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }
}