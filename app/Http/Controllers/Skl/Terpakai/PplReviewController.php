<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class PplReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::where(function($query) {
                    // Regular applications - need all previous stages approved and PPL not done yet
                    $query->where('ppn_status', 'disokong')
                          ->where('kcspt_status', 'disokong')
                          ->where('jpls_status', 'disokong')
                          ->whereNull('ppl_status');
                })
                ->orWhere(function($query) {
                    // Rayuan applications - directly routed to PPL
                    $query->where('rayuan_requested', true)
                          ->whereNotNull('rayuan_submitted_at')
                          ->whereNull('ppl_status');
                })
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(10, ['*'], 'pending_page');

            // Approved applications that PPL can view (with Surat Keputusan)
            $approvedApplications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('pk_spt_status', 'disokong')
                ->whereNotNull('surat_keputusan_number')
                ->whereNotNull('pk_spt_reviewed_at')
                ->orderBy('pk_spt_reviewed_at', 'desc')
                ->paginate(5, ['*'], 'approved_page');

            \Log::info('PPL Review Controller - Found ' . $applications->count() . ' pending applications and ' . $approvedApplications->count() . ' approved applications');

            return view('app.skl.terpakai.ppl.index', compact('applications', 'approvedApplications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            // Simplified query - just get the application by ID without complex conditions
            $application = PermohonanPerolehanVeselSklTerpakai::findOrFail($id);

            return view('app.skl.terpakai.ppl.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'ppl_status' => 'required|in:lengkap,tidak_lengkap,lulus',
                'ppl_notes' => 'required|string',
                'mesyuarat_data' => 'nullable|array'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where(function($query) {
                    // Regular applications
                    $query->where('ppn_status', 'disokong')
                          ->whereNull('ppl_status');
                })
                ->orWhere(function($query) {
                    // Rayuan applications that should go to PPL
                    $query->where('rayuan_requested', true)
                          ->whereNotNull('rayuan_submitted_at')
                          ->whereNull('ppl_status');
                })
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $updateData = [
                'ppl_status' => $request->ppl_status,
                'ppl_notes' => $request->ppl_notes,
                'ppl_reviewed_at' => Carbon::now(),
                'ppl_reviewer_id' => Auth::user()->id,
                'status' => $request->ppl_status === 'lulus' ? 'ppl_review' : 'ppn_review'
            ];

            // Handle meeting data for large projects
            if ($request->mesyuarat_data) {
                $updateData['mesyuarat_data'] = $request->mesyuarat_data;
            }

            $application->update($updateData);

            DB::commit();

            $message = match($request->ppl_status) {
                'lulus' => 'Permohonan telah diluluskan untuk semakan KC BSPT(HQ).',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.ppl.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}