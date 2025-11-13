<?php

namespace App\Http\Controllers\Vessel;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\VesselApplicationReview;
use App\Models\VesselLicenseAppIvResult;
use App\Models\VesselLicenseApplication;
use App\Models\VesselLicenseApplicationTrail;
use App\Models\VesselLicenseDocument;
use App\Models\VesselLicenseInterview;
use App\Models\VesselLicenseVessel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use App\Models\Entity;

class VesselLicenseReviewerController extends Controller
{
    public function index()
    {
        $usr_entity = Auth::user()->entity_id;
        $usr_is_admin = Auth::user()->is_admin;

        $applications = VesselLicenseApplication::withCount('vessels')
            ->leftJoin('entities', 'vessel_license_applications.app_entities_id', '=', 'entities.id')
            ->where('vessel_license_applications.status', '!=', 0)
            ->orderBy('vessel_license_applications.application_date', 'asc')
            ->where(function($query) use ($usr_entity) {
                $query->where('vessel_license_applications.app_entities_id', $usr_entity)
                      ->orWhere('entities.parent_id', $usr_entity);
            })
            ->select('vessel_license_applications.*')
            ->paginate(20);

        if($usr_is_admin){
            $applications = VesselLicenseApplication::withCount('vessels')
                ->leftJoin('entities', 'vessel_license_applications.app_entities_id', '=', 'entities.id')
                ->where('vessel_license_applications.status', '!=', 0)
                ->orderBy('vessel_license_applications.application_date', 'asc')
                ->select('vessel_license_applications.*')
                ->paginate(20);
        }

        return view('app.vessel_license_reviewer.list', compact('applications'));
    }


    public function applicantInformation(string $id)
    {
        $states = CodeMaster::where('type', 'state')
            ->orderBy('name')
            ->pluck('name', 'id');

        $districts = CodeMaster::where('type', 'district')
            ->orderBy('name')
            ->pluck('name', 'id');
        $application = VesselLicenseApplication::with([
            'shareholders',
            'directors',
            'beneficialOwners',
            'banks'
        ])->findOrFail($id);

        return view('app.vessel_license_reviewer.pemohon', compact(['application', 'states', 'districts', 'id']));
    }

    public function applicationInformation(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels',
        ])->findOrFail($id);
        
        return view('app.vessel_license_reviewer.permohonan', compact(['application', 'id']));
    }

    public function document(string $id)
    {
       $application = VesselLicenseApplication::select('status')->findOrFail($id);
        $document = VesselLicenseDocument::where('vessel_license_app_id', $id)
            ->first();
        
        return view('app.vessel_license_reviewer.document', compact(['document', 'id', 'application']));
    }


    public function applicationStatus(string $id)
    {
        $trails = VesselLicenseApplicationTrail::where('vessel_license_app_id', $id)
            ->with('user')
            ->with('user.roles')
            ->orderBy('created_at', 'asc')
            ->get();
        $application = VesselLicenseApplication::select('status')->findOrFail($id);

        return view('app.vessel_license_reviewer.status-permohonan', compact('trails', 'application'));
    }

    public function action(string $id)
    {
        $action = VesselApplicationReview::where('vessel_license_app_id', $id)
            ->latest()
            ->first();
        $status = VesselLicenseApplication::select('status')->findOrFail($id);
        return view('app.vessel_license_reviewer.tindakan', compact(['id','action', 'status']));
    }

    public function submitAction(Request $request, string $id)
    {
        $application = VesselLicenseApplication::findOrFail($id);

        if ($application->status != 1) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        $validatedData = $request->validate([
            'is_document_completed' => 'required',
            'review' => 'required',
        ]);
        try {
            DB::beginTransaction();

            VesselLicenseApplication::where('id', $id)->update([
                'status' => $request->is_document_completed == 1 ? 2 : 3
            ]);

            VesselApplicationReview::updateOrCreate(
                [
                    'vessel_license_app_id' => $id,
                    'user_id' => Auth::id(),
                ],
                [
                    'is_doc_complete' => $request->is_document_completed,
                    'review' => $request->review,
                ]
            );

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => Auth::id(),
                'action' => $request->is_document_completed == 1 ? 'checked' : 'document_rejected',
                'review' => $request->review
            ]);

            if ($request->is_document_completed == 1) {
                VesselLicenseInterview::updateOrCreate(
                    ['vessel_license_app_id' => $id],
                    []
                );
            }

            DB::commit();
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return redirect()->back()->with('error', 'Maklumat permohonan tidak berjaya dihantar.');
        }

        return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat permohonan berjaya dihantar.');;
    }

    public function getInterviewResult(string $id)
    {
        $vessels = VesselLicenseVessel::where('vessel_license_app_id', $id)
            ->get();
        $interview = VesselLicenseAppIvResult::where('vessel_license_app_id', $id)
            ->first();
        $application = VesselLicenseApplication::select('status')->findOrFail($id);
        return view('app.vessel_license_reviewer.interview_result', compact(['vessels', 'interview', 'id', 'application']));
    }

    public function updateInterviewResult(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            $path = null;
            if ($request->hasFile('meeting_result')) {
                $file = $request->file('meeting_result');
                $originalName = $file->getClientOriginalName();
                $path = $file->storeAs("vessel-license/interview/{$id}/result", $originalName, 'public');
            }

            VesselLicenseAppIvResult::create([
                'vessel_license_app_id' => $id,
                'meeting_result'        => $path,
                'remarks'               => $request->input('remarks'),
            ]);

            $vessels = VesselLicenseVessel::where('vessel_license_app_id', $id)->get();

            foreach ($vessels as $vessel) {
                $vesselId = $vessel->id;
                $isPassedKey = "is_passed_{$vesselId}";
                $remarksKey = "ulasan_{$vesselId}";

                if ($request->has($isPassedKey)) {
                    $vessel->update([
                        'is_passed' => filter_var($request->input($isPassedKey), FILTER_VALIDATE_BOOLEAN),
                        'remarks'   => $request->input($remarksKey),
                    ]);
                }
            }

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => Auth::id(),
                'action' => 'interview_result_updated',
                'review' => $request->input('remarks')
            ]);

            $allPassed = VesselLicenseVessel::where('vessel_license_app_id', $id)
                ->where(function ($query) {
                    $query->where('is_passed', false)
                        ->orWhereNull('is_passed');
                })->count() === 0;

            $application = VesselLicenseApplication::find($id);
            $application->status = 9;
            $application->save();

            DB::commit();
            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat berjaya dikemaskini');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return redirect()->back()->with('error', 'Maklumat tidak berjaya dikemaskini.');
        }
    }


    public function checkInterviewResult(string $id)
    {
        $vessels = VesselLicenseVessel::where('vessel_license_app_id', $id)
            ->get();
        $interview = VesselLicenseAppIvResult::where('vessel_license_app_id', $id)
            ->first();
        $application = VesselLicenseApplication::select('status')->findOrFail($id);
        $result = VesselLicenseAppIvResult::where('vessel_license_app_id', $id)->first();

        return view('app.vessel_license_reviewer.check_interview_result', compact(['vessels', 'interview', 'id', 'application', 'result']));
    }

    public function updateCheckInterviewResult(Request $request, String $id)
    {

        try {
            DB::beginTransaction();

            $application = VesselLicenseApplication::find($id);
            $application->status = 10;
            $application->save();

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => Auth::id(),
                'action' => 'interview_result_confirmed',
                'review' => $request->check_remarks
            ]);

            VesselLicenseAppIvResult::where('vessel_license_app_id', $id)->update([
                'check_is_passed' => $request->check_is_passed,
                'check_remarks' => $request->check_remarks
            ]);

            DB::commit();
            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat temuduga berjaya disahkan.');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return redirect()->back()->with('error', 'Maklumat tidak berjaya dikemaskini.');
        }
    }

    //KCT
    public function applicantRejectOffer(string $id)
    {
        $application = VesselLicenseApplication::with(['vessels'])
            ->findOrFail($id);
        return view('app.vessel_license_reviewer.applicant_reject', compact(['id', 'application']));
    }

    //Sokongan Tukar Syarat (KCT)
    public function changeRequestSupportKCT(Request $request, string $id)
    {
        $vesselIds = collect($request->vessels)->pluck('id')->toArray();
        $vessels = VesselLicenseVessel::whereIn('id', $vesselIds)->get();
        try {
            DB::beginTransaction();
            foreach ($vessels as $vessel) {
                $vessel->update([
                    'kct_review' => $request->input('is_supported'),
                    'kct_remarks' => $request->input('support_review'),
                ]);
            }

            $statusActionMap = [
                1 => 'support_kct',
                2 => 'reject_support_kct',
                3 => 'invalid_information',
            ];

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => Auth::id(),
                'action' => $statusActionMap[$request->input('is_supported')],
                'review' => $request->input('support_review')
            ]);

            $statusMap = [
                1 => 16,
                2 => 17,
                3 => 18,
            ];

            $isSupported = (int) $request->input('is_supported');
            $status = $statusMap[$isSupported] ?? null;

            if ($status !== null) {
                VesselLicenseApplication::where('id', $id)->update([
                    'status' => $status
                ]);
            }
            DB::commit();
            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
            return redirect()->back()->with('error', 'Maklumat Gagal Dikemaskini!');
        }
    }

    //Skrin Kelulusan Syarat Baru (PK)
    public function pkApprovalChangeCondition(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels' => function ($query) {
                $query->where('is_passed', 1);
            }
        ])->findOrFail($id);
        return view('app.vessel_license_reviewer.approval_new_condition', compact(['id', 'application']));
    }

    public function pkApprovalChangeUpdate(Request $request, string $id)
    {
        $application = VesselLicenseApplication::findOrFail($id);
        if ($application->status != 16) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        try {
            $request->validate([
                'appr_letter_ref_no' => 'required|string|max:255',
                'support_review' => 'required|string',
                'appr_letter_kp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            $application = VesselLicenseApplication::findOrFail($id);
            $userId = Auth::id();

            if ($request->hasFile('appr_letter_kp')) {
                $file = $request->file('appr_letter_kp');
                $path = $file->store("public/{$userId}/vessel_license_application/{$id}");
                $path = Str::replaceFirst('public/', '', $path);
                $application->appr_letter_kp = $path;
            }
            $application->status = 19;
            $application->appr_letter_ref_no = $request->input('appr_letter_ref_no');
            $application->appr_kp_remarks = $request->input('support_review');
            $application->save();

            $applicationTrail = new VesselLicenseApplicationTrail();
            $applicationTrail->vessel_license_app_id = $id;
            $applicationTrail->user_id = $userId;
            $applicationTrail->action = 'appr_letter_kp';
            $applicationTrail->review = $request->input('support_review');
            $applicationTrail->save();

            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Exception $e) {
            Log::error('PK Approval Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat semasa mengemaskini maklumat.');
        }
    }

    public function pptChangeCondition(string $id)
    {
        $application = VesselLicenseApplication::with([
            'vessels' => function ($query) {
                $query->where('is_passed', 1);
            }
        ])->findOrFail($id);
        return view('app.vessel_license_reviewer.ppt_change_condition', compact(['id', 'application']));
    }

    public function pptChangeConditionUpdate(Request $request, string $id)
    {
        $application = VesselLicenseApplication::findOrFail($id);
        if($application->status != 13){
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        try {
            $application->ppt_change_approved = $request->input('is_supported') == 1 ? 1 : 0;
            $application->ppt_change_remarks = $request->input('support_review');
            $application->status = $request->input('is_supported') == 1 ? 14 : 15;
            $application->save();

            $applicationTrail = new VesselLicenseApplicationTrail();
            $applicationTrail->vessel_license_app_id = $id;
            $applicationTrail->user_id = Auth::id();
            $applicationTrail->action = $request->input('is_supported') == 1 ? 'ppt_change_approved' : 'ppt_change_rejected';
            $applicationTrail->review = $request->input('support_review');
            $applicationTrail->save();

            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Exception $e) {
            Log::error('PK Approval Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat semasa mengemaskini maklumat.');
        }

    }
}
