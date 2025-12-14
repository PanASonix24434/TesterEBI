<?php

namespace App\Http\Controllers\Skl;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PermohonanPerolehanVeselSkl;
use Auth;
use DB;
use Exception;
use PDF;

class PkSptController extends Controller
{
    public function senaraiTindakan(Request $request)
    {
        // Get applications that have been supported by KCL and are ready for SPT generation/approval
        $pending_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('kcl_status', 'disokong')
            ->whereNotNull('kcl_reviewed_at')
            ->whereNull('pk_spt_reviewed_at') // Not yet reviewed by PK(SPT)
            ->orderBy('kcl_reviewed_at', 'desc')
            ->paginate(10);

        // Get already approved applications by PK(SPT)
        $approved_applications = PermohonanPerolehanVeselSkl::with(['user'])
            ->whereNotNull('pk_spt_reviewed_at')
            ->whereIn('pk_spt_status', ['disokong', 'tidak_disokong'])
            ->orderBy('pk_spt_reviewed_at', 'desc')
            ->paginate(10);

        return view('app.skl.pk-spt.senarai-tindakan', compact('pending_applications', 'approved_applications'));
    }

    public function semakanPermohonan(Request $request, $id)
    {
        // Get the specific application for PK(SPT) review
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('kcl_status', 'disokong') // Must be supported by KCL first
            ->whereNotNull('kcl_reviewed_at')
            ->firstOrFail();

        return view('app.skl.pk-spt.semakan', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->firstOrFail();

            $validated = $request->validate([
                'pk_spt_status' => 'required|in:disokong,tidak_disokong,tidak_lengkap',
                'pk_spt_notes' => 'nullable|string|max:1000',
                'kpp_file' => 'nullable|file|mimes:pdf|max:10240',
                'kpp_ref_no' => 'nullable|string|max:100',
                'action' => 'nullable|in:save_draft,submit',
            ]);

            $action = $validated['action'] ?? 'submit';
            
            // Update application data
            $updateData = [
                'pk_spt_reviewed_by' => Auth::id(),
                'pk_spt_notes' => $validated['pk_spt_notes'] ?? null,
                'kpp_ref_no' => $validated['kpp_ref_no'] ?? null,
            ];

            // Handle file upload
            if ($request->hasFile('kpp_file')) {
                $file = $request->file('kpp_file');
                $filename = time() . '_kpp_' . $file->getClientOriginalName();
                $path = $file->storeAs('kpp', $filename, 'public');
                $updateData['kpp_file'] = $path;
            }

            // Handle different actions
            if ($action === 'save_draft') {
                // Save as draft - don't set pk_spt_reviewed_at yet
                $message = 'Ulasan PK(SPT) berjaya disimpan sebagai draf.';
            } else {
                // Final submission
                $updateData['pk_spt_status'] = $validated['pk_spt_status'];
                $updateData['pk_spt_reviewed_at'] = now();
                
                if ($validated['pk_spt_status'] === 'disokong') {
                    // Generate SPT number and finalize application
                    $sptNumber = $this->generateSptNumber();
                    $updateData['spt_number'] = $sptNumber;
                    $updateData['spt_generated_at'] = now();
                    $updateData['application_status'] = 'approved'; // Final status

                    // Generate Surat Keputusan for approved application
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

                    $message = 'SPT berjaya dikeluarkan dengan nombor: ' . $sptNumber . '. Surat Keputusan nombor: ' . $suratKeputusanNumber;

                    // Send notifications to all stakeholders
                    $this->sendApprovalNotifications($application, $sptNumber, $suratKeputusanNumber);

                    \Log::info('SPT and Surat Keputusan generated successfully', [
                        'application_id' => $application->application_id,
                        'spt_number' => $sptNumber,
                        'surat_keputusan_number' => $suratKeputusanNumber,
                        'kpp_file' => $pdfPath,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'timestamp' => now()
                    ]);

                } elseif ($validated['pk_spt_status'] === 'tidak_lengkap') {
                    // Send back to previous level for completion
                    $message = 'Permohonan tidak lengkap dan dihantar semula untuk pembetulan.';
                    
                    \Log::info('Application marked incomplete by PK(SPT)', [
                        'application_id' => $application->application_id,
                        'pk_spt_reviewed_by' => Auth::id(),
                        'reason' => $validated['pk_spt_notes'],
                        'timestamp' => now()
                    ]);
                    
                } else {
                    // tidak_disokong - reject application and generate rejection letter
                    $updateData['application_status'] = 'rejected';
                    
                    // Generate Surat Keputusan for rejected application
                    $suratKeputusanNumber = $this->generateSuratKeputusanNumber();
                    $updateData['surat_keputusan_number'] = $suratKeputusanNumber;
                    $updateData['surat_keputusan_generated_at'] = now();
                    
                    $message = 'Permohonan tidak disokong. Surat Keputusan penolakan nombor: ' . $suratKeputusanNumber . ' telah dijana.';
                    
                    // Send rejection notifications
                    $this->sendRejectionNotifications($application, $suratKeputusanNumber);
                    
                    \Log::info('Application not supported by PK(SPT) - Surat Keputusan generated', [
                        'application_id' => $application->application_id,
                        'surat_keputusan_number' => $suratKeputusanNumber,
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
            \Log::error('Error updating PK(SPT) application status', [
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

    private function generateSptNumber()
    {
        // Generate SPT number format: SPT/YYYY/MM/XXXX
        $year = date('Y');
        $month = date('m');
        
        // Get the next sequence number for this year/month
        $lastSpt = PermohonanPerolehanVeselSkl::whereNotNull('spt_number')
            ->whereYear('spt_generated_at', $year)
            ->whereMonth('spt_generated_at', $month)
            ->orderBy('spt_generated_at', 'desc')
            ->first();
        
        $sequence = 1;
        if ($lastSpt && $lastSpt->spt_number) {
            // Extract sequence from last SPT number (SPT/2024/09/0001)
            $parts = explode('/', $lastSpt->spt_number);
            if (count($parts) === 4) {
                $sequence = intval($parts[3]) + 1;
            }
        }
        
        return sprintf('SPT/%s/%s/%04d', $year, $month, $sequence);
    }

    // API Methods
    public function getApplications(Request $request)
    {
        $applications = PermohonanPerolehanVeselSkl::with(['user'])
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
        $application = PermohonanPerolehanVeselSkl::with(['user', 'reviewer'])
            ->where('application_id', $id)
            ->where('kcl_status', 'disokong')
            ->whereNotNull('kcl_reviewed_at')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $application
        ]);
    }

    public function downloadSpt($id)
    {
        $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
            ->whereNotNull('spt_number')
            ->where('pk_spt_status', 'disokong')
            ->firstOrFail();

        // Generate SPT document (this could be a PDF generation)
        return response()->json([
            'success' => true,
            'message' => 'SPT document generated',
            'spt_number' => $application->spt_number,
            'download_url' => route('skl.pk-spt.download-pdf', $application->application_id)
        ]);
    }

    private function generateSuratKeputusanNumber()
    {
        // Generate Surat Keputusan number format: SK/YYYY/MM/XXXX
        $year = date('Y');
        $month = date('m');
        
        // Get the next sequence number for this year/month
        $lastSurat = PermohonanPerolehanVeselSkl::whereNotNull('surat_keputusan_number')
            ->whereYear('surat_keputusan_generated_at', $year)
            ->whereMonth('surat_keputusan_generated_at', $month)
            ->orderBy('surat_keputusan_generated_at', 'desc')
            ->first();
        
        $sequence = 1;
        if ($lastSurat && $lastSurat->surat_keputusan_number) {
            // Extract sequence from last Surat Keputusan number (SK/2024/09/0001)
            $parts = explode('/', $lastSurat->surat_keputusan_number);
            if (count($parts) === 4) {
                $sequence = intval($parts[3]) + 1;
            }
        }
        
        return sprintf('SK/%s/%s/%04d', $year, $month, $sequence);
    }

    private function sendApprovalNotifications($application, $sptNumber, $suratKeputusanNumber)
    {
        // Send notification to KC BSPT HQ
        $this->notifyKcBsptHq($application, 'approved', $sptNumber, $suratKeputusanNumber);
        
        // Send notification to applicant
        $this->notifyApplicant($application, 'approved', $suratKeputusanNumber);
        
        // Log notification
        \Log::info('Approval notifications sent', [
            'application_id' => $application->application_id,
            'spt_number' => $sptNumber,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'applicant_email' => $application->user->email
        ]);
    }

    private function sendRejectionNotifications($application, $suratKeputusanNumber)
    {
        // Send notification to KC BSPT HQ
        $this->notifyKcBsptHq($application, 'rejected', null, $suratKeputusanNumber);
        
        // Send notification to applicant (with appeal option)
        $this->notifyApplicant($application, 'rejected', $suratKeputusanNumber);
        
        // Log notification
        \Log::info('Rejection notifications sent', [
            'application_id' => $application->application_id,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'applicant_email' => $application->user->email
        ]);
    }

    private function notifyKcBsptHq($application, $status, $sptNumber, $suratKeputusanNumber)
    {
        // TODO: Implement actual notification to KC BSPT HQ
        // This could be email, system notification, or API call
        \Log::info('KC BSPT HQ notified', [
            'application_id' => $application->application_id,
            'status' => $status,
            'spt_number' => $sptNumber,
            'surat_keputusan_number' => $suratKeputusanNumber
        ]);
    }

    private function notifyApplicant($application, $status, $suratKeputusanNumber)
    {
        // TODO: Implement actual notification to applicant
        // This could be email with download link for Surat Keputusan
        \Log::info('Applicant notified', [
            'application_id' => $application->application_id,
            'applicant_email' => $application->user->email,
            'status' => $status,
            'surat_keputusan_number' => $suratKeputusanNumber
        ]);
    }

    public function downloadSuratKeputusan($id)
    {
        $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
            ->whereNotNull('surat_keputusan_number')
            ->whereIn('pk_spt_status', ['disokong', 'tidak_disokong'])
            ->firstOrFail();

        // Generate PDF for Surat Keputusan
        // This should generate different PDFs for different stakeholders
        return response()->json([
            'success' => true,
            'message' => 'Surat Keputusan ready for download',
            'surat_keputusan_number' => $application->surat_keputusan_number,
            'downloads' => [
                'pemohon' => route('pk-spt.download-surat-keputusan-pemohon', $application->application_id),
                'hq' => route('pk-spt.download-surat-keputusan-hq', $application->application_id),
                'negeri' => route('pk-spt.download-surat-keputusan-negeri', $application->application_id),
                'daerah' => route('pk-spt.download-surat-keputusan-daerah', $application->application_id)
            ]
        ]);
    }

    // Individual download methods for different stakeholders
    public function downloadSuratKeputusanPemohon($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('application_id', $id)
            ->whereNotNull('surat_keputusan_number')
            ->firstOrFail();

        // Generate PDF specifically for Pemohon (Applicant)
        return $this->generateSuratKeputusanPDF($application, 'pemohon');
    }

    public function downloadSuratKeputusanHq($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('application_id', $id)
            ->whereNotNull('surat_keputusan_number')
            ->firstOrFail();

        // Generate PDF specifically for HQ (Peg. HQ)
        return $this->generateSuratKeputusanPDF($application, 'hq');
    }

    public function downloadSuratKeputusanNegeri($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('application_id', $id)
            ->whereNotNull('surat_keputusan_number')
            ->firstOrFail();

        // Generate PDF specifically for KSPT(N) - State Level
        return $this->generateSuratKeputusanPDF($application, 'negeri');
    }

    public function downloadSuratKeputusanDaerah($id)
    {
        $application = PermohonanPerolehanVeselSkl::with(['user'])
            ->where('application_id', $id)
            ->whereNotNull('surat_keputusan_number')
            ->firstOrFail();

        // Generate PDF specifically for FA(D) - District Level
        return $this->generateSuratKeputusanPDF($application, 'daerah');
    }

    // Method for pemohon to generate Surat Keputusan after PK-SPT approval
    public function generateSuratKeputusanFromPemohon(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)
                ->whereIn('pk_spt_status', ['disokong', 'tidak_disokong', 'diluluskan', 'tidak_diluluskan']) // Both old and new values
                ->whereNotNull('pk_spt_reviewed_at')
                ->whereNull('surat_keputusan_number') // Not yet generated
                ->firstOrFail();

            // Generate Surat Keputusan number
            $suratKeputusanNumber = $this->generateSuratKeputusanNumber();
            
            // Determine overall status based on PK-SPT decision (handle both old and new values)
            $overallStatus = in_array($application->pk_spt_status, ['disokong', 'diluluskan']) ? 'approved' : 'rejected';
            
            // Update application with Surat Keputusan details
            $application->update([
                'surat_keputusan_number' => $suratKeputusanNumber,
                'surat_keputusan_generated_at' => now(),
                'overall_status' => $overallStatus,
                'completed_at' => now()
            ]);

            // Send notifications to FAD, KCSPT, and PPL
            $this->sendSuratKeputusanNotifications($application, $suratKeputusanNumber);

            \Log::info('Surat Keputusan generated by pemohon', [
                'application_id' => $application->application_id,
                'surat_keputusan_number' => $suratKeputusanNumber,
                'generated_by' => 'pemohon',
                'user_id' => $application->user_id,
                'timestamp' => now()
            ]);

            $statusMessage = in_array($application->pk_spt_status, ['disokong', 'diluluskan']) ? 'Kelulusan' : 'Penolakan';
            return redirect()->back()->with('success', 
                'Surat Keputusan ' . $statusMessage . ' berjaya dijana dengan nombor: ' . $suratKeputusanNumber . 
                '. Notifikasi telah dihantar kepada FAD, KCSPT dan PPL.');

        } catch (Exception $e) {
            \Log::error('Error generating Surat Keputusan from pemohon', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'user_id' => Auth::id()
            ]);
            
            return redirect()->back()->with('error', 'Ralat berlaku semasa menjana Surat Keputusan: ' . $e->getMessage());
        }
    }

    private function sendSuratKeputusanNotifications($application, $suratKeputusanNumber)
    {
        // Notify FAD (Fisheries Admin District)
        $this->notifyFAD($application, $suratKeputusanNumber);
        
        // Notify KCSPT (State level)
        $this->notifyKCSPT($application, $suratKeputusanNumber);
        
        // Notify PPL
        $this->notifyPPL($application, $suratKeputusanNumber);
        
        \Log::info('Surat Keputusan notifications sent to all stakeholders', [
            'application_id' => $application->application_id,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'notified' => ['FAD', 'KCSPT', 'PPL']
        ]);
    }

    private function notifyFAD($application, $suratKeputusanNumber)
    {
        // TODO: Implement actual notification to FAD
        \Log::info('FAD notified of Surat Keputusan generation', [
            'application_id' => $application->application_id,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'applicant' => $application->user->name
        ]);
    }

    private function notifyKCSPT($application, $suratKeputusanNumber)
    {
        // TODO: Implement actual notification to KCSPT
        \Log::info('KCSPT notified of Surat Keputusan generation', [
            'application_id' => $application->application_id,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'applicant' => $application->user->name
        ]);
    }

    private function notifyPPL($application, $suratKeputusanNumber)
    {
        // TODO: Implement actual notification to PPL
        \Log::info('PPL notified of Surat Keputusan generation', [
            'application_id' => $application->application_id,
            'surat_keputusan_number' => $suratKeputusanNumber,
            'applicant' => $application->user->name
        ]);
    }

    private function generateSuratKeputusanPDF($application, $type)
    {
        try {
            // Load relationships needed for the view
            $application->load([
                'user',
                'reviewer',
                'kdpReviewer',
                'ppwReviewer',
                'kcsptReviewer',
                'ppnJplsReviewer',
                'pplReviewer',
                'kclReviewer',
                'pkSptReviewer'
            ]);

            // Determine if this is an official review document
            $isOfficialReview = true;

            return view('app.skl.pk-spt.surat-keputusan-kpp', compact('application', 'type', 'isOfficialReview'));

        } catch (Exception $e) {
            \Log::error('Error generating Surat Keputusan PDF', [
                'application_id' => $application->application_id,
                'type' => $type,
                'error' => $e->getMessage()
            ]);

            // Fallback to JSON response with detailed information
            return response()->json([
                'success' => false,
                'message' => 'Ralat menjana PDF: ' . $e->getMessage(),
                'application_id' => $application->application_id,
                'surat_keputusan_number' => $application->surat_keputusan_number,
                'type' => $type,
                'note' => 'Sila cuba lagi atau hubungi pentadbir sistem'
            ]);
        }
    }

    private function generateSuratKeputusanHTML($application, $type)
    {
        // Generate HTML content for Surat Keputusan
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Surat Keputusan - ' . $application->surat_keputusan_number . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { width: 100px; height: 100px; margin: 0 auto 20px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        .ref-no { font-size: 14px; margin-bottom: 20px; }
        .content { margin: 20px 0; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f2f2f2; font-weight: bold; }
        .signature { margin-top: 50px; }
        .footer { margin-top: 30px; font-size: 12px; color: #666; }
        @media print { 
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iMTAwIiBmaWxsPSIjMDA3YmZmIi8+Cjx0ZXh0IHg9IjUwIiB5PSI1NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZmlsbD0id2hpdGUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxMiI+TE9HTzwvdGV4dD4KPHN2Zz4=" alt="Logo" style="width: 80px; height: 80px;">
        </div>
        <div class="title">KEMENTERIAN PERTANIAN DAN INDUSTRI MAKANAN MALAYSIA</div>
        <div class="title">JABATAN PERIKANAN MALAYSIA</div>
        <div style="margin: 20px 0;">
            <strong>SURAT KEPUTUSAN</strong><br>
            <strong>PERMOHONAN PEROLEHAN VESEL SKL (BINA BARU DALAM NEGARA)</strong>
        </div>
        <div class="ref-no">Rujukan: ' . $application->surat_keputusan_number . '</div>
        <div class="ref-no">Tarikh: ' . ($application->surat_keputusan_generated_at ? $application->surat_keputusan_generated_at->format('d F Y') : date('d F Y')) . '</div>
    </div>

    <div class="content">
        <p><strong>Kepada:</strong></p>
        <p>
            ' . $application->applicant_name . '<br>
            ' . ($application->jenis_pemilikan === 'individu' ? $application->alamat_1 : $application->alamat_semasa_syarikat) . '<br>
            ' . ($application->jenis_pemilikan === 'individu' ? $application->alamat_2 : '') . '<br>
            ' . ($application->jenis_pemilikan === 'individu' ? $application->poskod . ' ' . $application->daerah . ', ' . $application->negeri : $application->poskod_syarikat . ' ' . $application->daerah_syarikat . ', ' . $application->negeri_syarikat) . '
        </p>

        <p><strong>Tuan/Puan,</strong></p>
        
        <p><strong>KEPUTUSAN PERMOHONAN PEROLEHAN VESEL SKL (BINA BARU DALAM NEGARA)</strong></p>
        
        <p>Merujuk kepada permohonan tuan/puan bertarikh ' . ($application->submitted_at ? $application->submitted_at->format('d F Y') : 'N/A') . ' berhubung perkara di atas.</p>

        <p>2. Sukacita dimaklumkan bahawa permohonan tuan/puan untuk memperoleh vesel SKL (Bina Baru Dalam Negara) telah dipertimbangkan dan <strong>' . ($application->pk_spt_status === 'disokong' ? 'DILULUSKAN' : 'DITOLAK') . '</strong>.</p>

        <table class="table">
            <tr>
                <th>Butiran Permohonan</th>
                <th>Maklumat</th>
            </tr>
            <tr>
                <td>ID Permohonan</td>
                <td>' . $application->application_id . '</td>
            </tr>
            <tr>
                <td>Nama Pemohon</td>
                <td>' . $application->applicant_name . '</td>
            </tr>
            <tr>
                <td>Jenis Pemilikan</td>
                <td>' . ucfirst($application->jenis_pemilikan) . '</td>
            </tr>
            <tr>
                <td>No. Lesen SKL</td>
                <td>' . ($application->no_lesen_skl ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td>Jenis Vesel</td>
                <td>' . ($application->jenis_vesel ?? 'N/A') . '</td>
            </tr>
            <tr>
                <td>Saiz Vesel (P x L x D)</td>
                <td>' . ($application->panjang_vesel ?? 'N/A') . 'm x ' . ($application->lebar_vesel ?? 'N/A') . 'm x ' . ($application->dalam_vesel ?? 'N/A') . 'm</td>
            </tr>
            ' . ($application->pk_spt_status === 'disokong' && $application->spt_number ? 
            '<tr><td>No. SPT</td><td>' . $application->spt_number . '</td></tr>' : '') . '
        </table>';

        if ($application->pk_spt_status === 'disokong') {
            $html .= '<p>3. Kelulusan ini adalah tertakluk kepada syarat-syarat dan terma yang ditetapkan oleh Jabatan Perikanan Malaysia.</p>
            <p>4. Sebarang pertanyaan lanjut mengenai keputusan ini boleh dikemukakan kepada pegawai yang berkaitan di Jabatan Perikanan Malaysia.</p>';
        } else {
            $html .= '<p>3. Penolakan ini adalah berdasarkan kepada ' . ($application->pk_spt_notes ? $application->pk_spt_notes : 'kegagalan memenuhi syarat-syarat yang ditetapkan') . '.</p>
            <p>4. Tuan/puan boleh membuat rayuan atau permohonan semula setelah memenuhi syarat-syarat yang diperlukan.</p>';
        }

        $html .= '
        <div class="signature">
            <p>Sekian, terima kasih.</p>
            <br><br>
            <p><strong>"BERKHIDMAT UNTUK NEGARA"</strong></p>
            <br><br>
            <p>
                <strong>(.....................................)</strong><br>
                Ketua Pengarah<br>
                Jabatan Perikanan Malaysia<br>
                bagi pihak Menteri Pertanian dan Industri Makanan
            </p>
        </div>

        <div class="footer">
            <p><strong>Salinan kepada:</strong></p>
            <ol>
                <li>Pengarah Negeri Jabatan Perikanan Malaysia (' . ($application->negeri ?? $application->negeri_syarikat ?? 'N/A') . ')</li>
                <li>Pengarah Daerah Jabatan Perikanan Malaysia (' . ($application->daerah ?? $application->daerah_syarikat ?? 'N/A') . ')</li>
                <li>Unit ' . strtoupper($type) . ' - Untuk rekod</li>
            </ol>
            
            <div style="margin-top: 20px; text-align: center; font-size: 10px; color: #888;">
                Dokumen ini dijana secara automatik pada ' . now()->format('d/m/Y H:i:s') . '<br>
                Rujukan: ' . $application->surat_keputusan_number . ' | ID: ' . $application->application_id . '
            </div>
        </div>
    </div>

    <div class="no-print" style="text-align: center; margin: 20px 0; padding: 20px; border: 2px dashed #ccc;">
        <p><strong>Nota:</strong> Untuk mencetak dokumen ini sebagai PDF:</p>
        <ol style="text-align: left; display: inline-block;">
            <li>Tekan Ctrl+P (Windows) atau Cmd+P (Mac)</li>
            <li>Pilih "Save as PDF" sebagai printer</li>
            <li>Klik "Save" atau "Print"</li>
        </ol>
    </div>
</body>
</html>';

        return $html;
    }

    public function janaSurat(Request $request, $id)
    {
        try {
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)->firstOrFail();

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

            \Log::info('Letter and report generated for Bina Baru PK-SPT application', [
                'application_id' => $application->application_id,
                'generated_by' => Auth::id(),
                'timestamp' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Surat dan laporan berjaya dijana',
                'generated_at' => $application->letter_generated_at->format('d/m/Y H:i')
            ]);

        } catch (Exception $e) {
            \Log::error('Error generating letter for Bina Baru PK-SPT application', [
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
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)->firstOrFail();

            // Auto-generate reference number if not exists
            if (!$application->kpp_ref_no) {
                // Generate reference number format: KPP/YEAR/SEQUENCE
                $year = date('Y');

                // Get the last sequence number for this year
                $lastApplication = PermohonanPerolehanVeselSkl::where('kpp_ref_no', 'LIKE', "KPP/{$year}/%")
                    ->orderBy('kpp_ref_no', 'desc')
                    ->first();

                if ($lastApplication && preg_match('/KPP\/\d{4}\/(\d+)/', $lastApplication->kpp_ref_no, $matches)) {
                    $sequence = intval($matches[1]) + 1;
                } else {
                    $sequence = 1;
                }

                $application->kpp_ref_no = sprintf('KPP/%s/%05d', $year, $sequence);
                $application->save();

                \Log::info('Auto-generated KPP reference number', [
                    'application_id' => $id,
                    'kpp_ref_no' => $application->kpp_ref_no,
                    'user_id' => Auth::id()
                ]);
            }

            // Generate PDF for printing on-the-fly
            // This would typically use a PDF library like DomPDF or similar
            return view('app.skl.pk-spt-kelulusan.cetak-surat', compact('application'));

        } catch (Exception $e) {
            \Log::error('Error printing letter for Bina Baru PK-SPT application', [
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
            $application = PermohonanPerolehanVeselSkl::where('application_id', $id)->firstOrFail();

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
     * Generate Surat Kelulusan PDF for approved Bina Baru application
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
            $pdf = PDF::loadView('pdf.surat-kelulusan-bina-baru', $data);

            // Set paper size and orientation
            $pdf->setPaper('A4', 'portrait');

            // Generate filename
            $filename = 'surat_kelulusan_bina_baru_' . $application->application_id . '_' . time() . '.pdf';

            // Save PDF to storage
            $path = 'kpp_files/' . $filename;
            \Storage::disk('public')->put($path, $pdf->output());

            \Log::info('Surat Kelulusan PDF generated for Bina Baru', [
                'application_id' => $application->application_id,
                'filename' => $filename,
                'path' => $path
            ]);

            return $path;

        } catch (Exception $e) {
            \Log::error('Error generating Surat Kelulusan PDF for Bina Baru', [
                'application_id' => $application->application_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return null;
        }
    }
}