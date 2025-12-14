<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;

class KdpSokonganTerpakaiController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by FAD and are ready for KDP review
        $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('fa_status', 'lengkap')
            ->whereNotNull('fa_reviewed_at')
            ->whereNull('kdp_reviewed_at') // Not yet reviewed by KDP
            ->orderBy('fa_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.kdp-sokongan-terpakai.senarai-tindakan', compact('applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for KDP review
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer'])
            ->findOrFail($id);

        // Get all active officers for assignment
        $officers = \App\Models\User::where('is_active', 1)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        // Pass state mapping to view
        $stateMapping = $this->getStateMapping();
        return view('app.skl.kdp-sokongan-terpakai.semakan', compact('application', 'stateMapping', 'officers'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'kdp_status' => 'required|in:disokong,tidak_sokong,tidak_lengkap',
                'kdp_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';

            // Update application data
            $updateData = [
                'kdp_reviewed_by' => Auth::id(),
                'kdp_notes' => $validated['kdp_notes'] ?? null,
            ];

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set kdp_reviewed_at
                $updateData['kdp_status'] = $validated['kdp_status'];
                $message = 'Ulasan berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['kdp_status'] = $validated['kdp_status'];
                $updateData['kdp_reviewed_at'] = now();

                if ($validated['kdp_status'] === 'disokong') {
                    // Send to next stage based on vessel location
                    $vesselOrigin = $application->negeri_asal_vesel_1;

                    if ($vesselOrigin === 'Sarawak') {
                        $message = 'Permohonan vessel Sarawak berjaya disokong dan dihantar ke PPW untuk tindakan selanjutnya.';
                        \Log::info('Sarawak vessel application sent to PPW by KDP', [
                            'application_id' => $application->id,
                            'kdp_reviewed_by' => Auth::id(),
                            'vessel_origin' => $vesselOrigin,
                            'timestamp' => now()
                        ]);
                    } else {
                        $message = 'Permohonan vessel bukan-Sarawak berjaya disokong dan dihantar ke KCSPT untuk tindakan selanjutnya.';
                        \Log::info('Non-Sarawak vessel application sent to KCSPT by KDP', [
                            'application_id' => $application->id,
                            'kdp_reviewed_by' => Auth::id(),
                            'vessel_origin' => $vesselOrigin,
                            'timestamp' => now()
                        ]);
                    }
                } elseif ($validated['kdp_status'] === 'tidak_sokong') {
                    $message = 'Permohonan tidak disokong.';
                } else { // tidak_lengkap
                    $message = 'Permohonan dihantar semula kepada pemohon untuk pembetulan.';
                }
            }

            $application->update($updateData);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (Exception $e) {
            \Log::error('Error updating KDP status', [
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

    private function getStateMapping()
    {
        return [
            'Johor' => 'PPW',
            'Kedah' => 'PPW',
            'Kelantan' => 'PPW',
            'Melaka' => 'PPW',
            'Negeri Sembilan' => 'PPW',
            'Pahang' => 'PPW',
            'Perak' => 'PPW',
            'Perlis' => 'PPW',
            'Pulau Pinang' => 'PPW',
            'Sabah' => 'JPLS',
            'Sarawak' => 'JPLS',
            'Selangor' => 'PPW',
            'Terengganu' => 'PPW',
            'W.P. Kuala Lumpur' => 'KCSPT',
            'W.P. Labuan' => 'JPLS',
            'W.P. Putrajaya' => 'KCSPT'
        ];
    }
}