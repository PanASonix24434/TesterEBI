<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class PpnReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::where('kcspt_status', 'lulus')
                ->where(function($query) {
                    $query->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                          ->orWhere('negeri_asal_vesel_2', '!=', 'Sarawak');
                })
                ->whereNull('ppn_status')
                ->with('user')
                ->orderBy('kcspt_reviewed_at', 'asc')
                ->paginate(10);

            return view('app.skl.terpakai.ppn.index', compact('applications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('kcspt_status', 'lulus')
                ->where(function($query) {
                    $query->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                          ->orWhere('negeri_asal_vesel_2', '!=', 'Sarawak');
                })
                ->whereNull('ppn_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.ppn.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'ppn_status' => 'required|in:lengkap,tidak_lengkap,sokong',
                'ppn_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('kcspt_status', 'lulus')
                ->where(function($query) {
                    $query->where('negeri_asal_vesel_1', '!=', 'Sarawak')
                          ->orWhere('negeri_asal_vesel_2', '!=', 'Sarawak');
                })
                ->whereNull('ppn_status')
                ->findOrFail($id);

            // Re-validate LPI status
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diteruskan.');
            }

            DB::beginTransaction();

            $application->update([
                'ppn_status' => $request->ppn_status,
                'ppn_notes' => $request->ppn_notes,
                'ppn_reviewed_at' => Carbon::now(),
                'ppn_reviewer_id' => Auth::user()->id,
                'status' => $request->ppn_status === 'sokong' ? 'ppn_review' : 'kcspt_review'
            ]);

            DB::commit();

            $message = match($request->ppn_status) {
                'sokong' => 'Permohonan telah diluluskan untuk semakan Peg.(HQ) Pelesenan.',
                'lengkap' => 'Permohonan dikembalikan untuk maklumat tambahan.',
                'tidak_lengkap' => 'Permohonan dikembalikan untuk pembetulan.'
            };

            return redirect()->route('skl.terpakai.ppn.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan semakan: ' . $e->getMessage());
        }
    }
}