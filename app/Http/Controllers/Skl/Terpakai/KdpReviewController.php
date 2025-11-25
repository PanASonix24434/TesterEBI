<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class KdpReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::forKdpReview()
                ->with('user')
                ->orderBy('fa_reviewed_at', 'asc')
                ->paginate(10);

            return view('app.skl.terpakai.kdp.index', compact('applications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('fa_status', 'lengkap')
                ->whereNull('kdp_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.kdp.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'kdp_status' => 'required|in:lengkap,tidak_lengkap,disokong',
                'kdp_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('fa_status', 'lengkap')
                ->whereNull('kdp_status')
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            // Determine next review stage based on vessel origin
            $nextStatus = 'fa_review'; // Default for non-approved
            if ($request->kdp_status === 'disokong') {
                // Check if vessel is from Sarawak - if yes, go to PPW first, otherwise go to KCSPT
                if (strtoupper($application->negeri_asal_vesel_1) === 'SARAWAK') {
                    $nextStatus = 'ppw_review';
                } else {
                    $nextStatus = 'kcspt_review';
                }
            }

            $application->update([
                'kdp_status' => $request->kdp_status,
                'kdp_notes' => $request->kdp_notes,
                'kdp_reviewed_at' => Carbon::now(),
                'kdp_reviewer_id' => Auth::user()->id,
                'status' => $nextStatus
            ]);

            DB::commit();

            $message = match($request->kdp_status) {
                'disokong' => 'Permohonan telah diluluskan untuk semakan seterusnya.',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.kdp.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }

    /**
     * Generate Surat Pemeriksaan Vesel for applicant
     */
    public function generateSuratPemeriksaan($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('status', 'fa_review') // Must be forwarded from FA
                ->whereNotNull('lpi_1_ref_number') // Must have completed LPI
                ->where('lpi_1_status', 'lulus') // LPI must have passed
                ->findOrFail($id);

            // Generate reference number for Surat Pemeriksaan
            $suratRef = $this->generateSuratPemeriksaanRef();

            // Update application with Surat Pemeriksaan details
            $application->update([
                'surat_pemeriksaan_ref' => $suratRef,
                'surat_pemeriksaan_generated_at' => now(),
                'surat_pemeriksaan_generated_by' => Auth::id(),
                'kdp_status' => 'surat_dikeluarkan', // Mark that inspection letter has been issued
                'kdp_reviewed_at' => now(),
                'kdp_reviewer_id' => Auth::id(),
            ]);

            \Log::info("Surat Pemeriksaan Vesel generated for application {$application->id}, ref: {$suratRef}");

            // Return the inspection letter view/PDF
            return view('app.skl.terpakai.kdp.surat-pemeriksaan', compact('application'));

        } catch (Exception $e) {
            \Log::error('generateSuratPemeriksaan error: ' . $e->getMessage());
            return back()->with('error', 'Ralat semasa menjana Surat Pemeriksaan: ' . $e->getMessage());
        }
    }

    /**
     * Download generated Surat Pemeriksaan Vesel
     */
    public function downloadSuratPemeriksaan($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->whereNotNull('surat_pemeriksaan_ref') // Must have generated inspection letter
                ->findOrFail($id);

            return view('app.skl.terpakai.kdp.surat-pemeriksaan', compact('application'));

        } catch (Exception $e) {
            \Log::error('downloadSuratPemeriksaan error: ' . $e->getMessage());
            return back()->with('error', 'Ralat semasa memuat turun Surat Pemeriksaan: ' . $e->getMessage());
        }
    }

    /**
     * Generate reference number for Surat Pemeriksaan Vesel
     */
    private function generateSuratPemeriksaanRef()
    {
        $year = date('y');
        $month = date('m');

        $lastRef = PermohonanPerolehanVeselSklTerpakai::where('surat_pemeriksaan_ref', 'like', "SPV-{$year}-{$month}%")
            ->orderBy('surat_pemeriksaan_ref', 'desc')
            ->first();

        if ($lastRef && $lastRef->surat_pemeriksaan_ref) {
            preg_match('/SPV-\d{2}-\d{2}(\d{4})/', $lastRef->surat_pemeriksaan_ref, $matches);
            $sequence = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('SPV-%s-%s%04d', $year, $month, $sequence);
    }
}