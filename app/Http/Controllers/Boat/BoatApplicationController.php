<?php

namespace App\Http\Controllers\Boat;

use App\Http\Controllers\Controller;
use App\Models\BoatLicenseApplication;
use App\Models\BoatLicenseApplicationInterview;
use App\Models\BoatLicenseApplicationTrails;
use App\Models\CodeMaster;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BoatApplicationController extends Controller
{
    public function index()
    {
        $applications = BoatLicenseApplication::with('details')
            ->where('user_fk_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        $applications->getCollection()->transform(function ($app) {
            $app->statusBadge = BoatLicenseApplication::getStatusBadge($app->status);
            $app->route = route('permohonanLesenSampan.view-application', $app->id);

            return $app;
        });

        return view('app.boat.applicant.list', [
            'applications' => $applications,
        ]);
    }

    public function createStep1($id = null, $viewOnly = false)
    {
        $application = $id ? BoatLicenseApplication::findOrFail($id) : null;

        return view('app.boat.applicant.stepper', [
            'title' => $id ? 'Kemaskini Permohonan Lesen Sampan' : 'Permohonan Lesen Sampan',
            'breadcrumb' => $id ? 'Kemaskini' : 'Permohonan Baru',
            'activeStep' => 'step1',
            'formAction' => $id
                ? route('permohonanLesenSampan.step-1-store', $id)
                : route('permohonanLesenSampan.step-1-store'),
            'backRoute' => route('permohonanLesenSampan.index'),
            'nextRoute' => route('permohonanLesenSampan.step-2-create', $id),
            'formPartial' => 'app.boat.applicant.partials.step-1-create',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Profil Pemilik Vesel', 'enabled' => true],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Perakuan', 'enabled' => false],
            ],
        ]);
    }

    public function storeStep1(Request $request, $id = null)
    {
        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'owner_ic' => 'required|string|max:12',
            'owner_age' => 'required|integer',
            'owner_gender' => 'required|string',
            'is_bumiputera' => 'required|boolean',
            'race' => 'required|string|max:255',
            'religion' => 'required|string|max:255',
            'is_oku' => 'required|boolean',
            'marital_status' => 'required|string|max:255',

            'owner_phone' => 'required|string|max:20',
            'owner_office_phone' => 'nullable|string|max:20',
            'owner_email' => 'required|email',

            'owner_addr_1' => 'required|string|max:255',
            'owner_addr_2' => 'nullable|string|max:255',
            'owner_postcode' => 'required|string|max:10',
            'owner_district' => 'required|string|max:255',
            'owner_state' => 'required|string|max:255',

            'mailing_addr_1' => 'required|string|max:255',
            'mailing_addr_2' => 'nullable|string|max:255',
            'mailing_postcode' => 'required|string|max:10',
            'mailing_district' => 'required|string|max:255',
            'mailing_state' => 'required|string|max:255',
        ]);

        if ($id) {
            $application = BoatLicenseApplication::findOrFail($id);
            $application->update(array_merge($validated, [
                'current_step' => 'MAKLUMAT_PERMOHONAN',
                'user_fk_id' => Auth::id(),
            ]));
        } else {
            $application = BoatLicenseApplication::create(array_merge($validated, [
                'current_step' => 'MAKLUMAT_PERMOHONAN',
                'user_fk_id' => Auth::id(),
            ]));
        }

        return redirect()
            ->route('permohonanLesenSampan.step-2-create', $application->id)
            ->with('success', 'Maklumat permohonan berjaya disimpan.');
    }

    public function createStep2($id = null)
    {
        $application = BoatLicenseApplication::with('details')->find($id);
        $viewOnly = ! in_array($application->status, [0, 99]) ? true : false;

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step2',
            'formAction' => route('permohonanLesenSampan.step-2-store', $id),
            'backRoute' => route('permohonanLesenSampan.step-1-create', $id),
            'nextRoute' => route('permohonanLesenSampan.step-3-create', $id),
            'formPartial' => 'app.boat.applicant.partials.step-2-create',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Maklumat Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => true],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Perakuan', 'enabled' => false],
            ],
        ]);
    }

    public function storeStep2(Request $request, $id)
    {
        $validated = $request->validate([
            'fisherman_status' => 'required|string|max:255',
            'retirement_status' => 'required|string|max:255',
            'boat_ownership' => 'required|string|max:255',
            'experience' => 'required|in:melebihi_5,kurang_5',
            'registered_awak' => 'required|string|max:255',
            'total_income' => 'required|numeric|min:0',
            'permanent_job' => 'required|string',
            'permanent_job_other' => 'nullable|required_if:permanent_job,lain_lain|string|max:255',
            'applicant_is_bumiputera' => 'required|boolean',
            'aid_receipent' => 'nullable|string|max:255',

            'equipment_type' => 'required|string|max:255',
            'skin_type' => 'required|string|max:255',
            'length' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'depth' => 'nullable|numeric|min:0',
            'load' => 'nullable|numeric|min:0',
            'engine_brand' => 'nullable|string|max:255',
            'engine_type' => 'nullable|string|max:255',
            'engine_model' => 'nullable|string|max:255',
            'engine_power' => 'nullable|string|max:255',
            'engine_no' => 'nullable|string|max:255',
        ]);

        if ($validated['permanent_job'] === 'lain_lain') {
            $validated['permanent_job'] = $validated['permanent_job_other'];
        }
        unset($validated['permanent_job_other']);

        $application = BoatLicenseApplication::with('details')->findOrFail($id);

        $application->update([
            'fisherman_status' => $validated['fisherman_status'],
            'retirement_status' => $validated['retirement_status'],
            'boat_ownership' => $validated['boat_ownership'],
            'experience' => $validated['experience'],
            'registered_awak' => $validated['registered_awak'],
            'total_income' => $validated['total_income'],
            'permanent_job' => $validated['permanent_job'],
            'applicant_is_bumiputera' => $validated['applicant_is_bumiputera'],
            'aid_receipent' => $validated['aid_receipent'] ?? null,
            'current_step' => 'DOKUMEN_PERMOHONAN',
        ]);

        $detailData = collect($validated)->only([
            'equipment_type',
            'skin_type',
            'length',
            'width',
            'depth',
            'load',
            'engine_brand',
            'engine_type',
            'engine_model',
            'engine_power',
            'engine_no',
        ])->toArray();

        if ($application->details) {
            $application->details->update($detailData);
        } else {
            $application->details()->create($detailData);
        }

        return redirect()
            ->route('permohonanLesenSampan.step-3-create', $application->id)
            ->with('success', 'Maklumat permohonan berjaya disimpan.');
    }

    public function createStep3($id)
    {
        $application = BoatLicenseApplication::with('documents')->findOrFail($id);
        $viewOnly = ! in_array($application->status, [0, 99]) ? true : false;

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step3',
            'formAction' => route('permohonanLesenSampan.step-3-store', $id),
            'backRoute' => route('permohonanLesenSampan.step-2-create', $id),
            'nextRoute' => route('permohonanLesenSampan.step-4-create', $id),
            'formPartial' => 'app.boat.applicant.partials.step-3-create',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Maklumat Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => true],
                'step4' => ['label' => 'Perakuan', 'enabled' => false],
            ],
        ]);
    }

    public function storeStep3(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'retirement_statement' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'copy_aid_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'health_status_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ]);

            $application = BoatLicenseApplication::findOrFail($id);

            $uploadPath = 'document/permohonan-lesen-sampan/';

            $data = ['boat_app_id' => $application->id];

            if ($request->hasFile('retirement_statement')) {
                $file = $request->file('retirement_statement');
                $file->storeAs($uploadPath, $file->getClientOriginalName(), 'public');
                $data['retirement_statement'] = $uploadPath.$file->getClientOriginalName();
            }

            if ($request->hasFile('copy_aid_document')) {
                $file = $request->file('copy_aid_document');
                $file->storeAs($uploadPath, $file->getClientOriginalName(), 'public');
                $data['copy_aid_document'] = $uploadPath.$file->getClientOriginalName();
            }

            if ($request->hasFile('health_status_document')) {
                $file = $request->file('health_status_document');
                $file->storeAs($uploadPath, $file->getClientOriginalName(), 'public');
                $data['health_status_document'] = $uploadPath.$file->getClientOriginalName();
            }

            $application->documents()->updateOrCreate(
                ['boat_app_id' => $application->id],
                $data
            );

            $application->update(['current_step' => 'PERAKUAN']);

            return redirect()
                ->route('permohonanLesenSampan.step-4-create', $application->id)
                ->with('success', 'Dokumen berjaya dimuat naik.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'Terjadi ralat semasa memuat naik dokumen.']);
        }
    }

    public function createStep4($id)
    {
        $application = BoatLicenseApplication::with('documents')->findOrFail($id);
        $viewOnly = ! in_array($application->status, [0, 99]) ? true : false;

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step4',
            'formAction' => route('permohonanLesenSampan.step-4-store', $id),
            'backRoute' => route('permohonanLesenSampan.step-3-create', $id),
            'nextRoute' => route('permohonanLesenSampan.index'),
            'formPartial' => 'app.boat.applicant.partials.step-4-create',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Maklumat Pemohon', 'enabled' => false],
                'step2' => ['label' => 'Maklumat Permohonan', 'enabled' => false],
                'step3' => ['label' => 'Dokumen', 'enabled' => false],
                'step4' => ['label' => 'Perakuan', 'enabled' => true],
            ],
        ]);
    }

    public function storeStep4(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'agree_terms' => 'required|string|max:255',
            ]);

            DB::beginTransaction();

            $application = BoatLicenseApplication::findOrFail($id);

            $application->update(array_merge($validated, [
                'current_step' => 'PERAKUAN',
                'status' => 1,
            ]));

            $maxQueue = BoatLicenseApplicationInterview::where('interview_status', 'pending')
                ->max('interview_no');

            $nextQueueNo = $maxQueue ? $maxQueue + 1 : 1;

            $interview = BoatLicenseApplicationInterview::create([
                'boat_app_id' => $application->id,
                'interview_no' => $nextQueueNo,
                'interview_status' => 'pending',
            ]);

            BoatLicenseApplicationTrails::create([
                'boat_app_id' => $id,
                'user_id' => auth()->id(),
                'action' => 'submit',
            ]);

            DB::commit();

            Log::info('Step 4 stored successfully', [
                'application_id' => $application->id,
                'interview_no' => $interview->interview_no,
            ]);

            return redirect()
                ->route('permohonanLesenSampan.index')
                ->with([
                    'success' => 'Maklumat permohonan berjaya disimpan.',
                    'interview_no' => $interview->interview_no,
                ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Failed to store Step 4', [
                'application_id' => $id,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Ralat berlaku semasa menyimpan maklumat: '.$e->getMessage());
        }
    }

    public function viewInterviewSchedule($id)
    {
        $application = BoatLicenseApplication::with('interview')->findOrFail($id);
        $viewOnly = ! in_array($application->status, [4]) ? true : false;

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Maklumat Permohonan',
            'activeStep' => 'step1',
            'formAction' => route('permohonanLesenSampan.interview-update', $id),
            'backRoute' => route('permohonanLesenSampan.index'),
            'nextRoute' => route('permohonanLesenSampan.index'),
            'formPartial' => 'app.boat.applicant.partials.step-7-interview',
            'viewOnly' => $viewOnly,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Temuduga', 'enabled' => true],
            ],
        ]);
    }

    public function updateApplicationInterview($id, Request $request)
    {
        try {
            $application = BoatLicenseApplication::with('interview')->findOrFail($id);

            if ($application->status != 4) {
                return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
            }

            $validated = $request->validate([
                'is_accepted' => 'required|boolean',
                'reject_reason' => 'nullable|required_if:is_accepted,0|string|max:255',
                'reschedule_date' => 'nullable|date|after:today',
            ]);

            $interview = $application->interview;

            if (! $interview) {
                return redirect()->back()->with('error', 'Temuduga tidak dijumpai untuk permohonan ini.');
            }

            if ($validated['is_accepted']) {
                $interview->update([
                    'is_accepted' => true,
                    'reject_reason' => null,
                    'reschedule_date' => null,
                ]);
                $application->update(['status' => 5]);
            } else {
                $interview->update([
                    'is_confirm' => null,
                    'is_accepted' => false,
                    'reject_reason' => $validated['reject_reason'],
                    'reschedule_date' => $validated['reschedule_date'] ?? null,
                    'interview_status' => 'rescheduled',
                ]);
                $application->update(['status' => 97]);
            }

            BoatLicenseApplicationTrails::create([
                'boat_app_id' => $id,
                'user_id' => auth()->id(),
                'action' => 'update_interview_response',
                'review' => $validated['is_accepted']
                    ? 'Pemohon telah menerima tarikh temuduga.'
                    : 'Pemohon telah menolak tarikh temuduga.',
            ]);

            return redirect()->route('permohonanLesenSampan.index')
                ->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Throwable $e) {
            Log::error('Gagal mengemaskini maklumat temuduga: '.$e->getMessage(), [
                'application_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', 'Ralat telah berlaku semasa mengemaskini maklumat temuduga.');
        }
    }

    public function viewApplicationResult($id)
    {
        $application = BoatLicenseApplication::with('interview')->findOrFail($id);

        return view('app.boat.applicant.stepper', [
            'title' => 'Permohonan Perolehan Lesen Vesel',
            'breadcrumb' => 'Keputusan Permohonan',
            'activeStep' => 'step1',
            'formAction' => route('permohonanLesenSampan.index'),
            'backRoute' => route('permohonanLesenSampan.index'),
            'nextRoute' => route('permohonanLesenSampan.index'),
            'formPartial' => 'app.boat.applicant.partials.step-8-application-result',
            'viewOnly' => true,
            'application' => $application,
            'steps' => [
                'step1' => ['label' => 'Keputusan Permohonan', 'enabled' => true],
            ],
        ]);
    }

    public function viewApplicationMapper($id)
    {
        $application = BoatLicenseApplication::findOrFail($id);

        switch ($application->status) {
            case 0:
                return redirect()->route($this->mappingDrafRoute($application->current_step), $id);

            case 1:
                return $this->createStep1($id, true);
            case 2:
                return $this->createStep1($id, true);
            case 3:
                return $this->createStep1($id, true);
            case 4:
                return $this->viewInterviewSchedule($id);
            case 5:
                return $this->viewInterviewSchedule($id);
            case 6:
                return $this->viewInterviewSchedule($id);
            case 7:
                return $this->viewInterviewSchedule($id);
            case 8:
                return $this->viewInterviewSchedule($id);
            case 9:
                return $this->viewInterviewSchedule($id);
            case 10:
                return $this->viewInterviewSchedule($id);
            case 11:
                return $this->viewInterviewSchedule($id);
            case 12:
                return $this->viewApplicationResult($id);
            case 13:
                return $this->viewApplicationResult($id);
            case 14:
                return $this->viewApplicationResult($id);
            case 15:
                return $this->viewInterviewSchedule($id);
            case 16:
                return $this->viewInterviewSchedule($id);
            case 17:
                return $this->viewInterviewSchedule($id);
            case 18:
                return $this->viewInterviewSchedule($id);
            case 97:
                return $this->viewInterviewSchedule($id);
            case 98:
                return $this->createStep1($id, true);
            case 99:
                return $this->createStep1($id, false);
            default:
                return redirect()->route('permohonanLesenSampan.index');
        }
    }

    private function mappingDrafRoute($current_step)
    {
        $map = [
            'MAKLUMAT_PEMOHON' => 'permohonanLesenSampan.step-1-create',
            'MAKLUMAT_PERMOHONAN' => 'permohonanLesenSampan.step-2-create',
            'DOKUMEN_PERMOHONAN' => 'permohonanLesenSampan.step-3-create',
            'PERAKUAN' => 'permohonanLesenSampan.step-4-create',
        ];

        return $map[$current_step] ?? 'permohonanLesenSampan.step-1-create';
    }

    public static function getCodeMasterData($type)
    {

        return CodeMaster::where('type', $type)
            ->orderBy('name')
            ->pluck('name', 'id');
    }
}
