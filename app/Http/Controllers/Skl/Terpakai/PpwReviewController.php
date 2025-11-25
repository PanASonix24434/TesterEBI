<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class PpwReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::forPpwReview()
                ->with('user')
                ->orderBy('kdp_reviewed_at', 'asc')
                ->paginate(10);

            return view('app.skl.terpakai.ppw.index', compact('applications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('kdp_status', 'disokong')
                ->whereNull('ppw_status')
                ->where(function($query) {
                    $query->where('negeri_asal_vesel_1', 'Sarawak')
                          ->orWhere('negeri_asal_vesel_2', 'Sarawak');
                })
                ->findOrFail($id);

            return view('app.skl.terpakai.ppw.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'ppw_status' => 'required|in:lengkap,tidak_lengkap,lulus',
                'ppw_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('kdp_status', 'disokong')
                ->whereNull('ppw_status')
                ->where(function($query) {
                    $query->where('negeri_asal_vesel_1', 'Sarawak')
                          ->orWhere('negeri_asal_vesel_2', 'Sarawak');
                })
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $application->update([
                'ppw_status' => $request->ppw_status,
                'ppw_notes' => $request->ppw_notes,
                'ppw_reviewed_at' => Carbon::now(),
                'ppw_reviewer_id' => Auth::user()->id,
                'status' => $request->ppw_status === 'lulus' ? 'ppw_review' : 'kdp_review'
            ]);

            DB::commit();

            $message = match($request->ppw_status) {
                'lulus' => 'Permohonan telah diluluskan untuk semakan KC(N).',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.ppw.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}