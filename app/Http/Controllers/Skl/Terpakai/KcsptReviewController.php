<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class KcsptReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::forKcsptReview()
                ->with('user')
                ->orderBy('kdp_reviewed_at', 'asc')
                ->paginate(10, ['*'], 'pending_page');

            // Approved applications that KCSPT can view (with Surat Keputusan)
            $approvedApplications = PermohonanPerolehanVeselSklTerpakai::with(['user'])
                ->where('pk_spt_status', 'disokong')
                ->whereNotNull('surat_keputusan_number')
                ->whereNotNull('pk_spt_reviewed_at')
                ->orderBy('pk_spt_reviewed_at', 'desc')
                ->paginate(5, ['*'], 'approved_page');

            return view('app.skl.terpakai.kcspt.index', compact('applications', 'approvedApplications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where(function($query) {
                    $query->where('kdp_status', 'disokong')
                          ->where(function($subQuery) {
                              $subQuery->whereNull('ppw_status')
                                       ->where(function($negeriQuery) {
                                           $negeriQuery->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                                                      ->orWhere('negeri_asal_vesel_2', '!=', 'Sarawak');
                                       })
                                       ->orWhere('ppw_status', 'lulus');
                          });
                })
                ->whereNull('kcspt_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.kcspt.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'kcspt_status' => 'required|in:lengkap,tidak_lengkap,lulus',
                'kcspt_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where(function($query) {
                    $query->where('kdp_status', 'disokong')
                          ->where(function($subQuery) {
                              $subQuery->whereNull('ppw_status')
                                       ->where(function($negeriQuery) {
                                           $negeriQuery->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                                                      ->orWhere('negeri_asal_vesel_2', '!=', 'Sarawak');
                                       })
                                       ->orWhere('ppw_status', 'lulus');
                          });
                })
                ->whereNull('kcspt_status')
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $application->update([
                'kcspt_status' => $request->kcspt_status,
                'kcspt_notes' => $request->kcspt_notes,
                'kcspt_reviewed_at' => Carbon::now(),
                'kcspt_reviewer_id' => Auth::user()->id,
                'status' => $request->kcspt_status === 'lulus' ? 'kcspt_review' : 'kdp_review'
            ]);

            DB::commit();

            $message = match($request->kcspt_status) {
                'lulus' => 'Permohonan telah diluluskan untuk semakan PPN/JPLS.',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.kcspt.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}