<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class FaReviewController extends Controller
{
    public function index()
    {
        try {
            // Debug: Log that we're in the FA controller
            \Log::info('FA Review Controller - Index method called');

            // Applications pending FA review
            $applications = PermohonanPerolehanVeselSklTerpakai::forFaReview()
                ->with('user')
                ->orderBy('submitted_at', 'asc')
                ->paginate(10, ['*'], 'pending_page');

            // Approved applications that FA can view (with Surat Keputusan)
            $approvedApplications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('pk_spt_status', 'disokong')
                ->whereNotNull('surat_keputusan_number')
                ->whereNotNull('pk_spt_reviewed_at')
                ->orderBy('pk_spt_reviewed_at', 'desc')
                ->paginate(5, ['*'], 'approved_page');

            \Log::info('FA Review Controller - Found ' . $applications->count() . ' pending applications and ' . $approvedApplications->count() . ' approved applications');

            return view('app.skl.terpakai.fa.index', compact('applications', 'approvedApplications'));
        } catch (Exception $e) {
            \Log::error('FA Review Controller Error: ' . $e->getMessage());
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('status', 'submitted')
                ->whereNull('fa_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.fa.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'fa_status' => 'required|in:lengkap,tidak_lengkap',
                'fa_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('status', 'submitted')
                ->whereNull('fa_status')
                ->findOrFail($id);

            // Check LPI validity before proceeding
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $application->update([
                'fa_status' => $request->fa_status,
                'fa_notes' => $request->fa_notes,
                'fa_reviewed_at' => Carbon::now(),
                'fa_reviewer_id' => Auth::user()->id,
                'status' => $request->fa_status === 'lengkap' ? 'fa_review' : 'submitted'
            ]);

            DB::commit();

            $message = $request->fa_status === 'lengkap'
                ? 'Permohonan telah diluluskan untuk semakan KDP.'
                : 'Permohonan dikembalikan kepada pemohon untuk pembetulan.';

            return redirect()->route('skl.terpakai.fa.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}