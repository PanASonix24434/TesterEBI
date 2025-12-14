<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class PkSptKelulusanController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by KCL and are ready for PK SPT generation
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('kcl_status', 'lulus')
            ->whereNotNull('kcl_reviewed_at')
            ->whereNull('pk_spt_reviewed_at') // Not yet reviewed by PK
            ->orderBy('kcl_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.pk-spt-kelulusan.senarai-tindakan', compact('applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for PK SPT approval
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('kcl_status', 'lulus') // Must be approved by KCL first
            ->whereNotNull('kcl_reviewed_at')
            ->firstOrFail();

        return view('app.skl.pk-spt-kelulusan.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'pk_spt_status' => 'required|in:lulus,tidak_lulus',
                'pk_spt_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'pk_spt_reviewed_by' => Auth::id(),
                'pk_spt_notes' => $validated['pk_spt_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set pk_spt_reviewed_at yet
                $message = 'Ulasan PK berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['pk_spt_status'] = $validated['pk_spt_status'];
                $updateData['pk_spt_reviewed_at'] = now();
                
                if ($validated['pk_spt_status'] === 'lulus') {
                    // Final approval - SPT can now be generated and issued
                    $updateData['overall_status'] = 'lulus';
                    $updateData['completed_at'] = now();
                    $message = 'Permohonan berjaya diluluskan dan SPT boleh dikeluarkan.';
                    
                    \Log::info('Application final approval by PK - SPT ready for issuance', [
                        'application_id' => $application->application_id,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);
                    
                } else {
                    // Return to previous level based on PK decision
                    $message = 'Permohonan tidak lulus dan dihantar semula untuk tindakan lanjut.';
                    
                    \Log::info('Application not approved by PK', [
                        'application_id' => $application->application_id,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'reason' => $validated['pk_spt_notes'],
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
            \Log::error('Error updating PK SPT application status', [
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
            ->where('kcl_status', 'lulus')
            ->whereNotNull('kcl_reviewed_at')
            ->whereNull('pk_spt_reviewed_at')
            ->orderBy('kcl_reviewed_at', 'desc')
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
            ->where('kcl_status', 'lulus')
            ->whereNotNull('kcl_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }
}
