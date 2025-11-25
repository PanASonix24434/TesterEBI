<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;

class PplSemakanController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by PPN/JPLS and are ready for PPL review
        // Also include applications that need meeting completion
        $pending_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('ppn_jpls_status', 'disokong')
            ->whereNotNull('ppn_jpls_reviewed_at')
            ->where(function($query) {
                // Not yet reviewed by PPL OR meeting required but not completed
                $query->whereNull('ppl_reviewed_at')
                      ->orWhere(function($meetingQuery) {
                          $meetingQuery->where('ppl_meeting_required', true)
                                      ->whereNull('ppl_meeting_completed_at');
                      });
            })
            ->orderBy('ppn_jpls_reviewed_at', 'desc')
            ->paginate(10);

        // Get applications that have been completed and have Surat Keputusan (KPP file) available
        $approved_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('pk_spt_status', 'disokong')
            ->whereNotNull('kpp_file')
            ->whereNotNull('pk_spt_reviewed_at')
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.ppl-semakan.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for PPL review
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('ppn_jpls_status', 'disokong') // Must be supported by PPN/JPLS first
            ->whereNotNull('ppn_jpls_reviewed_at')
            ->firstOrFail();

        return view('app.skl.ppl-semakan.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'ppl_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'ppl_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit,complete_meeting',
                'ppl_meeting_ref_no' => 'nullable|string|max:100',
                'ppl_meeting_date' => 'nullable|date',
                'ppl_meeting_file' => 'nullable|file|mimes:pdf|max:10240',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'ppl_reviewed_by' => Auth::id(),
                'ppl_notes' => $validated['ppl_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set ppl_reviewed_at yet
                $message = 'Ulasan PPL berjaya disimpan sebagai draf.';
                
            } elseif ($action === 'complete_meeting') {
                // Complete technical meeting
                if ($request->hasFile('ppl_meeting_file')) {
                    $file = $request->file('ppl_meeting_file');
                    $filename = time() . '_meeting_' . $file->getClientOriginalName();
                    $path = $file->storeAs('meetings', $filename, 'public');
                    $updateData['ppl_meeting_file'] = $path;
                }
                
                $updateData['ppl_meeting_ref_no'] = $validated['ppl_meeting_ref_no'] ?? null;
                $updateData['ppl_meeting_date'] = $validated['ppl_meeting_date'] ?? null;
                $updateData['ppl_meeting_completed_at'] = now();
                $updateData['ppl_status'] = $validated['ppl_status'];
                $updateData['ppl_reviewed_at'] = now();
                
                if ($validated['ppl_status'] === 'disokong') {
                    $message = 'Mesyuarat JK Teknikal selesai. Permohonan berjaya dihantar ke KCL.';
                } else {
                    $message = 'Mesyuarat JK Teknikal selesai. Permohonan tidak disokong dan dihantar semula.';
                }
                
                \Log::info('Technical committee meeting completed', [
                    'application_id' => $application->application_id,
                    'meeting_ref_no' => $validated['ppl_meeting_ref_no'] ?? null,
                    'meeting_date' => $validated['ppl_meeting_date'] ?? null,
                    'status' => $validated['ppl_status'],
                    'ppl_reviewed_by' => Auth::id(),
                    'timestamp' => now()
                ]);
                
            } else {
                // Initial submission - handle meeting details if provided
                $vesselArea = $application->vessel_area;
                
                // Check if meeting details are provided
                $hasMeetingDetails = !empty($validated['ppl_meeting_ref_no'] ?? null) || 
                                   !empty($validated['ppl_meeting_date']) || 
                                   $request->hasFile('ppl_meeting_file');
                
                if ($hasMeetingDetails) {
                    // Save meeting details
                    if ($request->hasFile('ppl_meeting_file')) {
                        $file = $request->file('ppl_meeting_file');
                        $filename = time() . '_meeting_' . $file->getClientOriginalName();
                        $path = $file->storeAs('meetings', $filename, 'public');
                        $updateData['ppl_meeting_file'] = $path;
                    }
                    
                    $updateData['ppl_meeting_ref_no'] = $validated['ppl_meeting_ref_no'] ?? null;
                    $updateData['ppl_meeting_date'] = $validated['ppl_meeting_date'] ?? null;
                    $updateData['ppl_meeting_required'] = true;
                    $updateData['ppl_meeting_completed_at'] = now();
                    
                    \Log::info('Meeting details provided with PPL submission', [
                        'application_id' => $application->application_id,
                        'meeting_ref_no' => $validated['ppl_meeting_ref_no'] ?? null,
                        'ppl_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);
                }
                
                // Process final status
                $updateData['ppl_status'] = $validated['ppl_status'];
                $updateData['ppl_reviewed_at'] = now();
                
                if ($validated['ppl_status'] === 'disokong') {
                    $message = $hasMeetingDetails ? 
                        'Permohonan dengan mesyuarat JK Teknikal berjaya dihantar ke KCL.' :
                        'Permohonan berjaya dihantar ke KCL untuk tindakan selanjutnya.';
                    
                    \Log::info('Application sent to KCL by PPL', [
                        'application_id' => $application->application_id,
                        'vessel_area' => $vesselArea,
                        'meeting_included' => $hasMeetingDetails,
                        'ppl_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);
                    
                } elseif ($validated['ppl_status'] === 'tidak_lengkap') {
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk pembetulan.';
                    
                    \Log::info('Application marked incomplete by PPL', [
                        'application_id' => $application->application_id,
                        'ppl_reviewed_by' => Auth::id(),
                        'reason' => $validated['ppl_notes'],
                        'timestamp' => now()
                    ]);
                    
                } else {
                    $message = 'Permohonan tidak disokong dan dihantar semula.';
                    
                    \Log::info('Application not supported by PPL', [
                        'application_id' => $application->application_id,
                        'ppl_reviewed_by' => Auth::id(),
                        'reason' => $validated['ppl_notes'],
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
            \Log::error('Error updating PPL application status', [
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
            ->where('ppn_jpls_status', 'disokong')
            ->whereNotNull('ppn_jpls_reviewed_at')
            ->whereNull('ppl_reviewed_at')
            ->orderBy('ppn_jpls_reviewed_at', 'desc')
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
            ->where('ppn_jpls_status', 'disokong')
            ->whereNotNull('ppn_jpls_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function downloadSuratKeputusanPPL($id)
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
            \Log::error('Error downloading Surat Keputusan for Bina Baru PPL', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }
}
