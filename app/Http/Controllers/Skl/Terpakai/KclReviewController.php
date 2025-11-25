<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class KclReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::where('ppl_status', 'lulus')
                ->whereNull('kcl_status')
                ->with('user')
                ->orderBy('ppl_reviewed_at', 'asc')
                ->paginate(10);

            return view('app.skl.terpakai.kcl.index', compact('applications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('ppl_status', 'lulus')
                ->whereNull('kcl_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.kcl.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'kcl_status' => 'required|in:lengkap,tidak_lengkap,disokong',
                'kcl_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('ppl_status', 'lulus')
                ->whereNull('kcl_status')
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $application->update([
                'kcl_status' => $request->kcl_status,
                'kcl_notes' => $request->kcl_notes,
                'kcl_reviewed_at' => Carbon::now(),
                'kcl_reviewer_id' => Auth::user()->id,
                'status' => $request->kcl_status === 'disokong' ? 'kcl_review' : 'ppl_review'
            ]);

            DB::commit();

            $message = match($request->kcl_status) {
                'disokong' => 'Permohonan telah diluluskan untuk keputusan akhir PK-SPT.',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.kcl.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}