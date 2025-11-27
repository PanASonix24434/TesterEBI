<?php
namespace App\Http\Controllers\NelayanDarat\pindahMilik;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\darat_application_log;
use App\Models\PindahMilikHebahanNotice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class hebahanKeputusanController extends Controller
{
    protected $applicationTypeCode = '01';

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeId = CodeMaster::where('type', 'application_type')
            ->where('code', $this->applicationTypeCode)
            ->value('id');

        // Get applications in objection period
        $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'pindahMilikOwnership'])
            ->where('application_type_id', $applicationTypeId)
            ->whereHas('applicationStatus', function ($query) {
                $query->where('code', '322'); // Hebahan - Objection period
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $positiveFeedback = ['322'];
        $negativeFeedback = [];

        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.3_keputusan.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName'
        ));
    }

    public function create(Request $request, $id)
    {
        $application = darat_application::with(['user', 'pindahMilikOwnership', 'applicationStatus'])
            ->findOrFail($id);

        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();
        $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationTypeCode);

        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Get Hebahan notice
        $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
            ->where('is_active', 1)
            ->first();

        $applicationLogs = darat_application_log::with(['applicationStatus', 'creator'])
            ->where('application_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('app.NelayanDarat.pindahMilik.pegawai.hebahan.3_keputusan.create', compact(
            'application',
            'user',
            'roleName',
            'applicationType',
            'moduleName',
            'hebahanNotice',
            'applicationLogs'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'decision' => 'required|in:NO_OBJECTION,HAS_OBJECTION',
            'objection_count' => 'nullable|integer|min:0',
            'objection_summary' => 'nullable|string',
            'final_decision' => 'required_if:decision,HAS_OBJECTION|in:PROCEED,REJECT',
            'remarks' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $application = darat_application::findOrFail($id);
            $userId = auth()->id();

            $decision = $request->input('decision');
            $objectionCount = $request->input('objection_count');
            $objectionSummary = $request->input('objection_summary');
            $finalDecision = $request->input('final_decision');
            $remarks = $request->input('remarks');

            // Update Hebahan notice
            $hebahanNotice = PindahMilikHebahanNotice::where('application_id', $application->id)
                ->where('is_active', 1)
                ->first();

            if ($hebahanNotice) {
                $hebahanNotice->update([
                    'has_objection' => ($decision === 'HAS_OBJECTION'),
                    'objection_count' => $objectionCount ?? 0,
                    'objection_summary' => $objectionSummary,
                    'decision_by' => $userId,
                    'decision_at' => now(),
                ]);
            }

            if ($decision === 'NO_OBJECTION') {
                // No objection - move to national level approval (FA(N))
                $statusId = CodeMaster::where('type', 'application_status')
                    ->where('code', '308') // Approved by PPW, waiting for FA(N)
                    ->value('id');

                $application->update([
                    'application_status_id' => $statusId,
                    'updated_by' => $userId,
                ]);

                if ($hebahanNotice) {
                    $hebahanNotice->update([
                        'hebahan_status' => 'COMPLETED',
                    ]);
                }

                darat_application_log::create([
                    'application_id' => $application->id,
                    'application_status_id' => $statusId,
                    'created_by' => $userId,
                    'is_active' => true,
                    'remarks' => 'Tempoh hebahan tamat. Tiada bantahan diterima. Menunggu semakan FA(N). ' . ($remarks ?? ''),
                ]);

            } else {
                // Has objection
                if ($finalDecision === 'PROCEED') {
                    // Proceed despite objection - move to FA(N)
                    $statusId = CodeMaster::where('type', 'application_status')
                        ->where('code', '308') // Approved by PPW, waiting for FA(N)
                        ->value('id');

                    $application->update([
                        'application_status_id' => $statusId,
                        'updated_by' => $userId,
                    ]);

                    if ($hebahanNotice) {
                        $hebahanNotice->update([
                            'hebahan_status' => 'COMPLETED_WITH_OBJECTION',
                        ]);
                    }

                    darat_application_log::create([
                        'application_id' => $application->id,
                        'application_status_id' => $statusId,
                        'created_by' => $userId,
                        'is_active' => true,
                        'remarks' => 'Tempoh hebahan tamat. ' . ($objectionCount ?? 0) . ' bantahan diterima tetapi diputuskan untuk meneruskan. Menunggu semakan FA(N). ' . ($remarks ?? ''),
                    ]);

                } else {
                    // Reject due to objection - back to PPW
                    $statusId = CodeMaster::where('type', 'application_status')
                        ->where('code', '307') // Back to PPW review
                        ->value('id');

                    $application->update([
                        'application_status_id' => $statusId,
                        'updated_by' => $userId,
                    ]);

                    if ($hebahanNotice) {
                        $hebahanNotice->update([
                            'hebahan_status' => 'REJECTED_DUE_TO_OBJECTION',
                            'is_active' => 0,
                        ]);
                    }

                    darat_application_log::create([
                        'application_id' => $application->id,
                        'application_status_id' => $statusId,
                        'created_by' => $userId,
                        'is_active' => true,
                        'remarks' => 'Tempoh hebahan tamat. ' . ($objectionCount ?? 0) . ' bantahan diterima. Permohonan ditolak dan dikembalikan kepada PPW. ' . ($remarks ?? ''),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('pindahMilik.hebahan.keputusan-01.index')
                ->with('success', 'Keputusan telah disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Ralat: ' . $e->getMessage());
        }
    }
}
