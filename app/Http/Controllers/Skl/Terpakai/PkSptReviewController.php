<?php

namespace App\Http\Controllers\Skl\Terpakai;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\PermohonanPerolehanVeselSklTerpakai;
use Auth;
use DB;
use Exception;
use Carbon\Carbon;

class PkSptReviewController extends Controller
{
    public function index()
    {
        try {
            $applications = PermohonanPerolehanVeselSklTerpakai::where('kcl_status', 'disokong')
                ->whereNull('pk_spt_status')
                ->with('user')
                ->orderBy('kcl_reviewed_at', 'asc')
                ->paginate(10);

            return view('app.skl.terpakai.pk_spt.index', compact('applications'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat senarai semakan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $application = PermohonanPerolehanVeselSklTerpakai::where('kcl_status', 'disokong')
                ->whereNull('pk_spt_status')
                ->findOrFail($id);

            return view('app.skl.terpakai.pk_spt.show', compact('application'));
        } catch (Exception $e) {
            return back()->with('error', 'Ralat semasa memuat permohonan: ' . $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        try {
            $request->validate([
                'pk_spt_status' => 'required|in:disokong,tidak_disokong',
                'pk_spt_notes' => 'required|string'
            ]);

            $application = PermohonanPerolehanVeselSklTerpakai::where('kcl_status', 'disokong')
                ->whereNull('pk_spt_status')
                ->findOrFail($id);

            // Final LPI validation before decision
            if (!$application->lpiStatus) {
                return back()->with('error', 'LPI tidak sah. Permohonan tidak boleh diluluskan.');
            }

            DB::beginTransaction();

            $application->update([
                'pk_spt_status' => $request->pk_spt_status,
                'pk_spt_notes' => $request->pk_spt_notes,
                'pk_spt_reviewed_at' => Carbon::now(),
                'pk_spt_reviewer_id' => Auth::user()->id,
                'status' => $request->pk_spt_status === 'disokong' ? 'approved' : 'rejected'
            ]);

            // Generate decision letter number if approved
            if ($request->pk_spt_status === 'disokong') {
                $letterNumber = $this->generateDecisionLetterNumber();
                $application->update([
                    'surat_keputusan_number' => $letterNumber,
                    'surat_keputusan_generated_at' => Carbon::now()
                ]);
            }

            DB::commit();

            $message = $request->pk_spt_status === 'disokong'
                ? 'Permohonan telah diluluskan dan surat keputusan telah dijana.'
                : 'Permohonan telah ditolak.';

            return redirect()->route('skl.terpakai.pk_spt.index')
                ->with('success', $message);

        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', 'Ralat semasa menyimpan keputusan: ' . $e->getMessage());
        }
    }

    private function generateDecisionLetterNumber()
    {
        $year = date('Y');
        $month = date('m');

        $lastLetter = PermohonanPerolehanVeselSklTerpakai::whereNotNull('surat_keputusan_number')
            ->where('surat_keputusan_number', 'like', "SKL-KPV-{$year}%")
            ->orderBy('surat_keputusan_number', 'desc')
            ->first();

        if ($lastLetter && $lastLetter->surat_keputusan_number) {
            preg_match('/SKL-KPV-\d{4}(\d{4})/', $lastLetter->surat_keputusan_number, $matches);
            $sequence = isset($matches[1]) ? intval($matches[1]) + 1 : 1;
        } else {
            $sequence = 1;
        }

        return sprintf('SKL-KPV-%s%04d', $year, $sequence);
    }
}