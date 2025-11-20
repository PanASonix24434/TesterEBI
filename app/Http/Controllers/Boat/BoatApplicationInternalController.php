<?php

namespace App\Http\Controllers\Boat;

use App\Events\InterviewCompleted;
use App\Http\Controllers\Controller;
use App\Models\BoatLicenseApplication;
use App\Models\BoatLicenseApplicationTrails;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BoatApplicationInternalController extends Controller
{
    public function index()
    {
        $applications = BoatLicenseApplication::with('details')
            ->where('status', '!=', 0)
            ->orderByDesc('created_at')
            ->paginate(10);

        $applications->getCollection()->transform(function ($app) {
            $app->statusBadge = BoatLicenseApplication::getStatusBadgeInternal($app->status);
            $app->route = route('permohonanLesenSampan.internal.view-application', $app->id);

            return $app;
        });

        return view('app.boat.applicant.list', [
            'applications' => $applications,
        ]);
    }

    public function viewApplicationMapper($id)
    {
        $application = BoatLicenseApplication::findOrFail($id);
        $role = Auth::user()->role;

        $routes = [
            'Role_1' => [
                0 => 'permohonanLesenSampan.edit-application',
                1 => 'permohonanLesenSampan.review-application',
                2 => 'permohonanLesenSampan.approval-application',

            ],
            'default' => [
                1 => 'permohonanLesenSampan.internal.view-step-1',
                2 => 'permohonanLesenSampan.internal.view-step-1',
                3 => 'permohonanLesenSampan.internal.view-step-1',
                4 => 'permohonanLesenSampan.internal.view-step-1',
                5 => 'permohonanLesenSampan.internal.result',
                6 => 'permohonanLesenSampan.internal.result',
                7 => 'permohonanLesenSampan.internal.result',
                8 => 'permohonanLesenSampan.internal.result',
                9 => 'permohonanLesenSampan.internal.result',
                10 => 'permohonanLesenSampan.internal.result',
                11 => 'permohonanLesenSampan.internal.result',
                15 => 'permohonanLesenSampan.internal.result',
                16 => 'permohonanLesenSampan.internal.result',
                17 => 'permohonanLesenSampan.internal.result',
                18 => 'permohonanLesenSampan.internal.result',
                12 => 'permohonanLesenSampan.internal.view-step-1',
                13 => 'permohonanLesenSampan.internal.view-step-1',
                14 => 'permohonanLesenSampan.internal.view-step-1',
                97 => 'permohonanLesenSampan.internal.view-step-1',
                98 => 'permohonanLesenSampan.internal.view-step-1',
                99 => 'permohonanLesenSampan.internal.view-step-1',

            ],
        ];

        $roleRoutes = $routes[$role] ?? $routes['default'];

        if (isset($roleRoutes[$application->status])) {
            return redirect()->route($roleRoutes[$application->status], $id);
        }

        abort(404, 'No route mapping defined for this role and status.');
    }

    public function viewStep1($id)
    {
        $application = BoatLicenseApplication::findOrFail($id);

        return view('app.boat.applicant.stepper', [
            'title' => $id ? 'Kemaskini Permohonan Lesen Sampan' : 'Permohonan Lesen Sampan',
            'breadcrumb' => $id ? 'Kemaskini' : 'Permohonan Baru',
            'activeStep' => 'step1',
            'formAction' => '',
            'backRoute' => route('permohonanLesenSampan.internal.index'),
            'nextRoute' => route('permohonanLesenSampan.internal.view-step-2', $id),
            'formPartial' => 'app.boat.applicant.partials.step-1-create',
            'viewOnly' => true,
            'application' => $application,
            'internal' => true,
            'steps' => [
                'step1' => ['label' => 'Profil Pemohon', 'enabled' => true],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Status Permohonan', 'enabled' => false],
                'step5' => ['label' => 'Tindakan', 'enabled' => false],
            ],
        ]);
    }

    public function viewStep2($id)
    {
        $application = BoatLicenseApplication::with('details')->find($id);

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step2',
            'formAction' => '',
            'backRoute' => route('permohonanLesenSampan.internal.view-step-1', $id),
            'nextRoute' => route('permohonanLesenSampan.internal.view-step-3', $id),
            'formPartial' => 'app.boat.applicant.partials.step-2-create',
            'viewOnly' => true,
            'application' => $application,
            'internal' => true,
            'steps' => [
                'step1' => ['label' => 'Profil Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => true],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Status Permohonan', 'enabled' => false],
                'step5' => ['label' => 'Tindakan', 'enabled' => false],
            ],
        ]);
    }

    public function viewStep3($id)
    {
        $application = BoatLicenseApplication::with('documents')->findOrFail($id);

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step3',
            'formAction' => '',
            'backRoute' => route('permohonanLesenSampan.internal.view-step-2', $id),
            'nextRoute' => route('permohonanLesenSampan.internal.view-step-4', $id),
            'formPartial' => 'app.boat.applicant.partials.step-3-create',
            'viewOnly' => true,
            'application' => $application,
            'internal' => true,
            'steps' => [
                'step1' => ['label' => 'Profil Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => true],
                'step4' => ['label' => 'Status Permohonan', 'enabled' => false],
                'step5' => ['label' => 'Tindakan', 'enabled' => false],
            ],
        ]);
    }

    public function viewStep4($id)
    {
        $application = BoatLicenseApplication::with('trails')->findOrFail($id);

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step4',
            'formAction' => '',
            'backRoute' => route('permohonanLesenSampan.internal.view-step-3', $id),
            'nextRoute' => route('permohonanLesenSampan.internal.view-step-5', $id),
            'formPartial' => 'app.boat.applicant.partials.step-5-status',
            'viewOnly' => true,
            'internal' => true,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Profil Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Status Permohonan', 'enabled' => true],
                'step5' => ['label' => 'Tindakan', 'enabled' => false],
            ],
        ]);
    }

    public function viewStep5($id)
    {
        $application = BoatLicenseApplication::with('trails')->findOrFail($id);
        $isVerified = $application->status != 1;

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step5',
            'formAction' => route('permohonanLesenSampan.internal.store-step-5', $id),
            'backRoute' => route('permohonanLesenSampan.internal.view-step-4', $id),
            'nextRoute' => route('permohonanLesenSampan.internal.index', $id),
            'formPartial' => 'app.boat.applicant.partials.step-6-action',
            'viewOnly' => $isVerified == false ? false : true,
            'application' => $application,
            'internal' => true,
            'steps' => [
                'step1' => ['label' => 'Profil Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Status Permohonan', 'enabled' => false],
                'step5' => ['label' => 'Tindakan', 'enabled' => true],
            ],
        ]);
    }

    public function storeStep5(Request $request, $id)
    {
        $request->validate([
            'doc_completed' => 'required|in:0,1',
            'review' => 'required|string|max:2000',
        ]);

        $application = BoatLicenseApplication::findOrFail($id);

        $application->doc_completed = $request->doc_completed;
        $application->review = $request->review;

        if ($request->doc_completed == 0) {
            $application->status = 99;
            $application->current_step = 'MAKLUMAT_PEMOHON';
            $application->agree_terms = 0;
            $action = 'rejected_doc';

        } else {
            $application->status = 2;
            $action = 'approved_doc';
        }

        $application->save();

        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $id,
            'user_id' => auth()->id(),
            'action' => $action,
            'remarks' => $request->review,
        ]);

        return redirect()
            ->route('permohonanLesenSampan.internal.index')
            ->with('success', 'Semakan permohonan berjaya disimpan.');
    }

    public function interviewResult($id)
    {
        $application = BoatLicenseApplication::with('interview')->findOrFail($id);
        $viewOnly = ! in_array($application->status, [5, 6, 7, 8, 9, 10, 11, 15, 16, 17, 18]);

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step1',
            'formAction' => route('permohonanLesenSampan.internal.store-result', $id),
            'backRoute' => route('permohonanLesenSampan.internal.view-step-4', $id),
            'nextRoute' => route('permohonanLesenSampan.internal.index', $id),
            'formPartial' => 'app.boat.interview.interview-result',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'internal' => true,
            'steps' => [
                'step1' => ['label' => 'Keputusan Temuduga', 'enabled' => true],
            ],
        ]);

        return view('app.boat.interview.interview-result', compact('interview'));
    }

    public function storeInterviewResult(Request $request, $id)
    {
        $request->validate([
            'interview_result' => ['nullable', 'in:approved,rejected,reserved'],
            'interview_docs' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'interview_remarks_fa' => 'nullable|string|max:2000',
            'interview_result_ppn' => 'nullable|in:approved,rejected,reserved',
            'interview_remarks_ppn' => 'nullable|string|max:2000',
            'final_result' => 'nullable|in:approved,rejected,reserved',
            'app_ref_no' => 'nullable|string|max:255',
            'approval_letter' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            'application_list' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,csv|max:4096',
            'final_remarks' => 'nullable|string|max:2000',

        ]);

        $application = BoatLicenseApplication::findOrFail($id);
        $interview = $application->interview;

        if (! $interview) {
            return back()->withErrors(['error' => 'Rekod temuduga tidak dijumpai.']);
        }

        if ($application->status == 5) {
            $this->handleFAResult($request, $application, $interview);
        } elseif (in_array($application->status, [6, 7, 8])) {
            $this->handlePPNResult($request, $application, $interview);
        } elseif (in_array($application->status, [9, 10, 11])) {
            $this->handlePPLResult($request, $application, $interview);
        } elseif (in_array($application->status, [15, 16])) {
            $this->handleKCLResult($request, $application, $interview);
        } elseif (in_array($application->status, [17, 18])) {
            $this->handleFinalResult($request, $application, $interview);
        } else {
            return back()->withErrors(['error' => 'Status permohonan tidak sah untuk kemaskini keputusan temuduga.']);
        }

        return redirect()
            ->route('permohonanLesenSampan.internal.index')
            ->with('success', 'Rekod keputusan temuduga telah dikemaskini.');
    }

    private function handleFAResult($request, $application, $interview)
    {
        if ($request->hasFile('interview_docs')) {
            $file = $request->file('interview_docs');
            $filename = time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('interview-result/sampan', $filename, 'public');
            $interview->interview_docs = $filePath;

            if ($request->interview_result == null) {
                return back()->withErrors(['error' => 'Keputusan Temuduga diperlukan.']);
            }
        }

        $interview->interview_status = 'completed';
        $interview->interview_result = $request->interview_result;
        $interview->interview_remarks_fa = $request->interview_remarks_fa;
        $interview->save();
        $trailAction = null;

        switch ($request->interview_result) {
            case 'approved':
                $application->status = 6;
                $trailAction = 'interview_approved';
                break;
            case 'rejected':
                $application->status = 7;
                $trailAction = 'interview_rejected';
                break;
            case 'reserved':
                $application->status = 8;
                $trailAction = 'interview_reserved';
                break;
        }

        $application->save();
        event(new InterviewCompleted($interview));
        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $application->id,
            'user_id' => auth()->id(),
            'action' => $trailAction ?? 'interview_result_submitted',
            'remarks' => $request->interview_remarks_fa ?? '',
        ]);
    }

    private function handlePPNResult($request, $application, $interview)
    {
        $interview->interview_result_ppn = $request->interview_result_ppn;
        $interview->is_ppn_result_completed = $request->boolean('is_ppn_result_completed');
        $interview->interview_remarks_ppn = $request->interview_remarks_ppn;
        $interview->save();
        $trailAction = null;
        switch ($request->interview_result_ppn) {
            case 'approved':
                $application->status = 9;
                $trailAction = 'interview_approved_ppn';
                break;
            case 'rejected':
                $application->status = 10;
                $trailAction = 'interview_rejected_ppn';
                break;

        }

        $application->save();
        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $application->id,
            'user_id' => auth()->id(),
            'action' => $trailAction,
            'remarks' => $request->interview_remarks_ppn ?? '',
        ]);
    }

    private function handlePPLResult($request, $application, $interview)
    {
        $interview->interview_result_ppl = $request->interview_result_ppl;
        $interview->is_ppl_result_completed = $request->boolean('is_ppl_result_completed');
        $interview->interview_result_ppl_remarks = $request->interview_remarks_ppl;
        $interview->save();
        $trailAction = null;
        switch ($request->interview_result_ppl) {
            case 'approved':
                $application->status = 15;
                $trailAction = 'interview_approved_ppl';
                break;
            case 'rejected':
                $application->status = 16;
                $trailAction = 'interview_rejected_ppl';
                break;
        }

        $application->save();
        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $application->id,
            'user_id' => auth()->id(),
            'action' => $trailAction,
            'remarks' => $request->interview_remarks_ppl ?? '',
        ]);
    }

    private function handleKCLResult($request, $application, $interview)
    {
        $interview->interview_result_kcl = $request->interview_result_kcl;
        $interview->is_kcl_result_completed = $request->boolean('is_kcl_result_completed');
        $interview->interview_result_kcl_remarks = $request->interview_remarks_kcl;
        $interview->save();
        $trailAction = null;
        switch ($request->interview_result_kcl) {
            case 'approved':
                $application->status = 17;
                $trailAction = 'interview_approved_kcl';
                break;
            case 'rejected':
                $application->status = 18;
                $trailAction = 'interview_rejected_kcl';
                break;
        }

        $application->save();
        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $application->id,
            'user_id' => auth()->id(),
            'action' => $trailAction ?? 'interview_result_submitted',
            'remarks' => $request->interview_remarks_kcl ?? '',
        ]);
    }

    private function handleFinalResult($request, $application, $interview)
    {
        // Handle manually uploaded approval letter
        if ($request->hasFile('approval_letter')) {
            $file = $request->file('approval_letter');
            $filename = time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('interview-result/approval', $filename, 'public');
            $interview->approval_letter = $filePath;
        }

        if ($request->hasFile('application_list')) {
            $file = $request->file('application_list');
            $filename = time().'_'.preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('interview-result/application-list', $filename, 'public');
            $interview->application_list = $filePath;
        }

        $interview->final_result = $request->final_result;
        $interview->app_ref_no = $request->app_ref_no;
        $interview->final_remarks = $request->final_remarks;
        $interview->save();

        switch ($request->final_result) {
            case 'approved':
                $application->status = 12;
                $trailAction = 'final_approved';

                $pdfPath = $this->generateApprovalLetterPDF($application);

                $application->app_approval_letter = $pdfPath;

                break;
            case 'rejected':
                $application->status = 13;
                $trailAction = 'final_rejected';
                break;
            case 'reserved':
                $application->status = 14;
                $trailAction = 'final_reserved';
                break;
        }

        $application->save();

        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $application->id,
            'user_id' => auth()->id(),
            'action' => $trailAction,
            'remarks' => $request->final_remarks ?? '',
        ]);
    }

    private function generateApprovalLetterPDF($application)
    {
        $totalApplicant = BoatLicenseApplication::whereYear('created_at', Carbon::now()->year)
            ->count();

        $pdf = Pdf::loadView('app.boat.letter.approval-letter', [
            'application' => $application,
            'totalApplicant' => $totalApplicant,
        ])
            ->setPaper('a4', 'portrait');

        $currentDate = Carbon::now()->format('Y-m-d');
        $filename = "{$application->id}-{$currentDate}.pdf";

        $directory = 'permohonan-lesen-sampan/surat-kelulusan';
        $fullPath = "{$directory}/{$filename}";

        Storage::disk('public')->makeDirectory($directory);
        Storage::disk('public')->put($fullPath, $pdf->output());

        return $fullPath;
    }

    public function generateApprovalLetter($appId)
    {
        $application = BoatLicenseApplication::findOrFail($appId);

        if ($application->status != 12) {
            return redirect()->back()->with('error', 'Application must be approved first.');
        }

        $pdfPath = $this->generateApprovalLetterPDF($application);

        $application->app_approval_letter = $pdfPath;
        $application->save();

        return redirect()->back()->with('success', 'Approval letter generated successfully.');
    }
}
