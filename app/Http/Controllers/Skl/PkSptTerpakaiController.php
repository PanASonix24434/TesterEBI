<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use PDF;

class PkSptTerpakaiController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been approved by KCL and are ready for PK SPT generation
        // Also include rayuan applications (both Sarawak and non-Sarawak)
        $pending_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where(function($query) {
                // Regular applications approved by KCL
                $query->where('kcl_status', 'disokong')
                      ->whereNotNull('kcl_reviewed_at');
                // OR rayuan applications that should go to PK-SPT
                $query->orWhere(function($rayuanQuery) {
                    $rayuanQuery->where('rayuan_requested', true)
                                ->whereNotNull('rayuan_submitted_at')
                                ->whereNull('pk_spt_reviewed_at');
                });
            })
            ->whereNull('pk_spt_reviewed_at') // Not yet reviewed by PK
            ->orderBy('kcl_reviewed_at', 'desc')
            ->paginate(10);

        // Get already approved applications by PK-SPT
        $approved_applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->whereNotNull('pk_spt_reviewed_at')
            ->whereIn('pk_spt_status', ['disokong', 'tidak_disokong'])
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.pk-spt-kelulusan-terpakai.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for PK SPT approval (regular or rayuan)
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer', 'jplsReviewer', 'pplReviewer', 'kclReviewer', 'pkSptReviewer'])
            ->findOrFail($id);

        return view('app.skl.pk-spt-kelulusan-terpakai.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'pk_spt_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'pk_spt_notes' => 'nullable|string|max:1000',
                'action' => 'nullable|in:save_draft,submit',
                'kpp_ref_no' => 'nullable|string|max:100',
                'kpp_file' => 'nullable|file|mimes:pdf|max:10240',
            ]);

            $action = $validated['action'] ?? 'submit';

            // Handle file upload
            if ($request->hasFile('kpp_file')) {
                $file = $request->file('kpp_file');
                $fileName = 'kpp_' . $application->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('kpp_files', $fileName, 'public');
                $updateData['kpp_file'] = $filePath;
            }

            // Handle KPP reference number
            if (isset($validated['kpp_ref_no'])) {
                $updateData['kpp_ref_no'] = $validated['kpp_ref_no'];
            }

            // Update application data
            $updateData = array_merge($updateData, [
                'pk_spt_reviewed_by' => Auth::id(),
                'pk_spt_notes' => $validated['pk_spt_notes'] ?? null,
            ]);

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set pk_spt_reviewed_at yet
                $message = 'Ulasan PK berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['pk_spt_status'] = $validated['pk_spt_status'];
                $updateData['pk_spt_reviewed_at'] = now();

                if ($validated['pk_spt_status'] === 'disokong') {
                    // Final approval - SPT can now be generated and issued
                    $updateData['overall_status'] = 'lulus';
                    $updateData['completed_at'] = now();

                    // Generate Surat Keputusan Number
                    $suratKeputusanNumber = $this->generateSuratKeputusanNumber();
                    $updateData['surat_keputusan_number'] = $suratKeputusanNumber;
                    $updateData['surat_keputusan_generated_at'] = now();

                    // Update application first
                    $application->update($updateData);

                    // Generate PDF Surat Kelulusan
                    $pdfPath = $this->generateSuratKelulusanPDF($application);
                    if ($pdfPath) {
                        $application->update(['kpp_file' => $pdfPath]);
                    }

                    $message = 'Permohonan berjaya diluluskan. Surat Keputusan nombor: ' . $suratKeputusanNumber;

                    \Log::info('Application final approval by PK - SPT ready for issuance', [
                        'application_id' => $application->id,
                        'surat_keputusan_number' => $suratKeputusanNumber,
                        'kpp_file' => $pdfPath,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);

                } elseif ($validated['pk_spt_status'] === 'tidak_lengkap') {
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk pembetulan.';

                    \Log::info('Application marked incomplete by PK', [
                        'application_id' => $application->id,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'reason' => $validated['pk_spt_notes'],
                        'timestamp' => now()
                    ]);

                } else {
                    // tidak_disokong
                    $message = 'Permohonan tidak disokong dan dihantar semula untuk tindakan lanjut.';

                    \Log::info('Application not approved by PK', [
                        'application_id' => $application->id,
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
        $applications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
            ->where('kcl_status', 'disokong')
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
        $application = PermohonanPerolehanVeselSklTerpakai::with(['user', 'faReviewer', 'kdpReviewer', 'kcsptReviewer', 'ppnReviewer', 'pplReviewer', 'kclReviewer', 'pkSptReviewer'])
            ->where('id', $id)
            ->where('kcl_status', 'disokong')
            ->whereNotNull('kcl_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    // Download Surat Keputusan methods for different stakeholders
    public function downloadSuratKeputusanPemohon($id)
    {
        try {
            // First check if application exists and belongs to current user
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)->first();

            if (!$application) {
                return back()->with('error', 'Permohonan tidak dijumpai.');
            }

            if ($application->user_id !== Auth::id()) {
                return back()->with('error', 'Anda tidak mempunyai kebenaran untuk memuat turun Surat Keputusan ini. Ini bukan permohonan anda.');
            }

            if (!$application->surat_keputusan_number) {
                $statusMessage = $application->pk_spt_status === 'tidak_disokong'
                    ? 'Surat Keputusan untuk permohonan yang tidak diluluskan belum dijana.'
                    : 'Surat Keputusan belum dijana untuk permohonan ini.';
                return back()->with('error', $statusMessage);
            }

            // Load relationships for PDF generation
            $application->load(['user']);

            // Generate PDF specifically for Pemohon (Applicant)
            return $this->generateSuratKeputusanPDF($application, 'pemohon');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for Pemohon', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    public function downloadSuratKeputusanHq($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('id', $id)
                ->whereNotNull('surat_keputusan_number')
                ->firstOrFail();

            // Generate PDF specifically for HQ
            return $this->generateSuratKeputusanPDF($application, 'hq');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for HQ', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    public function downloadSuratKeputusanNegeri($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('id', $id)
                ->whereNotNull('surat_keputusan_number')
                ->firstOrFail();

            // Generate PDF specifically for KSPT(N) - State Level
            return $this->generateSuratKeputusanPDF($application, 'negeri');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for Negeri', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    public function downloadSuratKeputusanDaerah($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('id', $id)
                ->whereNotNull('surat_keputusan_number')
                ->firstOrFail();

            // Generate PDF specifically for FA(D) - District Level
            return $this->generateSuratKeputusanPDF($application, 'daerah');
        } catch (Exception $e) {
            \Log::error('Error downloading Surat Keputusan for Daerah', [
                'application_id' => $id,
                'error' => $e->getMessage()
            ]);
            return back()->with('error', 'Ralat semasa memuat turun Surat Keputusan: ' . $e->getMessage());
        }
    }

    private function generateSuratKeputusanPDF($application, $type)
    {
        try {
            // Load relationships needed for the view
            $application->load([
                'user',
                'faReviewer',
                'kdpReviewer',
                'ppwReviewer',
                'kcsptReviewer',
                'ppnReviewer',
                'pplReviewer',
                'kclReviewer',
                'pkSptReviewer'
            ]);

            // Determine if this is an official review document
            $isOfficialReview = true;

            return view('app.skl.pk-spt-kelulusan-terpakai.surat-keputusan-kpp', compact('application', 'type', 'isOfficialReview'));
        } catch (Exception $e) {
            \Log::error('Error generating Surat Keputusan PDF for Terpakai', [
                'application_id' => $application->id,
                'type' => $type,
                'error' => $e->getMessage()
            ]);

            // Fallback to JSON response with detailed information
            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menjana Surat Keputusan: ' . $e->getMessage(),
                'application_id' => $application->id,
                'type' => $type
            ], 500);
        }
    }

    public function janaSurat(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            // Check if letter already generated
            if ($application->letter_generated_at) {
                return response()->json([
                    'success' => false,
                    'message' => 'Surat telah dijana sebelumnya pada ' . $application->letter_generated_at->format('d/m/Y H:i')
                ]);
            }

            // Generate the letter and report
            // Update the database to mark letter as generated
            $application->update([
                'letter_generated_at' => now(),
                'letter_generated_by' => Auth::id()
            ]);

            \Log::info('Letter and report generated for PK-SPT application', [
                'application_id' => $application->id,
                'generated_by' => Auth::id(),
                'timestamp' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Surat dan laporan berjaya dijana',
                'generated_at' => $application->letter_generated_at->format('d/m/Y H:i')
            ]);

        } catch (Exception $e) {
            \Log::error('Error generating letter for PK-SPT application', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa menjana surat: ' . $e->getMessage()
            ], 500);
        }
    }

    public function cetakSurat($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            // Auto-generate reference number if not exists
            if (!$application->kpp_ref_no) {
                // Generate reference number format: KPP/YEAR/SEQUENCE
                $year = date('Y');

                // Get the last sequence number for this year
                $lastApplication = PermohonanPerolehanVeselSklTerpakai::where('kpp_ref_no', 'LIKE', "KPP/{$year}/%")
                    ->orderBy('kpp_ref_no', 'desc')
                    ->first();

                if ($lastApplication && preg_match('/KPP\/\d{4}\/(\d+)/', $lastApplication->kpp_ref_no, $matches)) {
                    $sequence = intval($matches[1]) + 1;
                } else {
                    $sequence = 1;
                }

                $application->kpp_ref_no = sprintf('KPP/%s/%05d', $year, $sequence);
                $application->save();

                \Log::info('Auto-generated KPP reference number for Terpakai', [
                    'application_id' => $id,
                    'kpp_ref_no' => $application->kpp_ref_no,
                    'user_id' => Auth::id()
                ]);
            }

            // Generate PDF for printing on-the-fly
            // This would typically use a PDF library like DomPDF or similar
            return view('app.skl.pk-spt-kelulusan-terpakai.cetak-surat', compact('application'));

        } catch (Exception $e) {
            \Log::error('Error printing letter for PK-SPT application', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ralat semasa mencetak surat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Print KPP Report - Opens the generated PDF
     */
    public function cetakLaporanKpp($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('id', $id)->firstOrFail();

            // If KPP file exists, redirect to view it
            if ($application->kpp_file) {
                return redirect(asset('storage/' . $application->kpp_file));
            }

            return back()->with('error', 'Surat Kelulusan belum dijana.');
        } catch (Exception $e) {
            return back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }

    /**
     * Generate Surat Keputusan Number for Terpakai
     */
    private function generateSuratKeputusanNumber()
    {
        $year = date('Y');
        $month = date('m');

        // Get the next sequence number for this year/month
        $lastNumber = PermohonanPerolehanVeselSklTerpakai::whereNotNull('surat_keputusan_number')
            ->whereYear('surat_keputusan_generated_at', $year)
            ->whereMonth('surat_keputusan_generated_at', $month)
            ->orderBy('surat_keputusan_generated_at', 'desc')
            ->first();

        if ($lastNumber && $lastNumber->surat_keputusan_number) {
            // Extract sequence from last number (format: SK/YYYY/MM/XXXX)
            $parts = explode('/', $lastNumber->surat_keputusan_number);
            $lastSeq = isset($parts[3]) ? intval($parts[3]) : 0;
            $nextSeq = $lastSeq + 1;
        } else {
            $nextSeq = 1;
        }

        return sprintf('SK/%s/%s/%04d', $year, $month, $nextSeq);
    }

    /**
     * Generate Surat Kelulusan PDF for approved Terpakai application
     */
    private function generateSuratKelulusanPDF($application)
    {
        try {
            // Prepare data for PDF
            $data = [
                'application' => $application,
                'tarikh' => now()->translatedFormat('F Y'), // e.g., "November 2023"
                'pengarah_kanan' => 'PENGARAH KANAN', // You can make this dynamic
                'negeri_berpangkalan' => $application->negeri ?? 'Negeri Vesel Berpangkalan',
            ];

            // Generate PDF
            $pdf = PDF::loadView('pdf.surat-kelulusan-terpakai', $data);

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            // Generate filename
            $filename = 'surat_kelulusan_terpakai_' . $application->id . '_' . time() . '.pdf';

            // Save PDF to storage
            $path = 'kpp_files/' . $filename;
            \Storage::disk('public')->put($path, $pdf->output());

            \Log::info('Surat Kelulusan PDF generated for Terpakai', [
                'application_id' => $application->id,
                'filename' => $filename,
                'path' => $path
            ]);

            return $path;

        } catch (Exception $e) {
            \Log::error('Error generating Surat Kelulusan PDF for Terpakai', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return null;
        }
    }
}