<?php

namespace App\Http\Controllers\Vessel;

use App\Http\Controllers\Controller;
use App\Models\VesselLicenseAppIvResult;
use App\Models\VesselLicenseApplication;
use App\Models\VesselLicenseApplicationTrail;
use App\Models\VesselLicenseInterview;
use App\Models\VesselLicenseVessel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class VesselLicenseInterviewController extends Controller
{
    public function index()
    {
        $usr_entity = Auth::user()->entity_id;
        $usr_is_admin = Auth::user()->is_admin;

        $interviews = VesselLicenseInterview::with('application')
            ->leftJoin('vessel_license_applications', 'vessel_license_interview.vessel_license_app_id', '=', 'vessel_license_applications.id')
            ->leftJoin('entities', 'vessel_license_applications.app_entities_id', '=', 'entities.id')
            ->orderBy('vessel_license_interview.created_at', 'asc')
            ->where(function($query) use ($usr_entity) {
                $query->where('vessel_license_applications.app_entities_id', $usr_entity)
                      ->orWhere('entities.parent_id', $usr_entity);
            })
            ->select('vessel_license_interview.*')
            ->paginate(20);

        if($usr_is_admin){
            $interviews = VesselLicenseInterview::with('application')
                ->orderBy('created_at', 'asc')
                ->paginate(20);
        }

        return view('app.vessel_license_interview.list', compact('interviews'));
    }

    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'location' => 'nullable|string',
            'date' => 'nullable|date',
        ]);

        $interview = VesselLicenseInterview::findOrFail($id);

        $interview->update($validatedData);

        if (! empty($interview->location) && ! empty($interview->date)) {
            $application = $interview->application;

            if ($application && $application->status != 4) {
                $application->status = 4;
                $application->save();
            }

            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $interview->vessel_license_app_id,
                'user_id' => auth()->id(),
                'action' => 'assign_interview',
                'review' => 'Telah menentapkan tarikh temuduga pada '.$interview->date.' di '.$interview->location.'.',
            ]);

            $this->generateInterviewLetter($interview->id);
        }

        return redirect()->back()->with('success', 'Maklumat Berjaya Dikemaskini!');
    }

    public function interviewList(Request $request)
    {

        $query = VesselLicenseInterview::with(['application.user.profile'])
            ->where('is_accept', 1);

        if ($request->has('date')) {
            $date = \Carbon\Carbon::createFromFormat('d-m-Y', $request->input('date'))->format('Y-m-d');
            $query->whereDate('date', $date);
        }

        $interviews = $query->orderBy('date', 'asc')->paginate(20);

        return view('app.vessel_license_interview.interview_list', compact('interviews'));
    }

    public function confirmInterview(Request $request, string $id)
    {
        $interview = VesselLicenseInterview::findOrFail($id);
        $interview->update([
            'is_confirm' => $request->is_confirm,
            'confirm_remarks' => $request->confirm_remarks,
        ]);
        VesselLicenseApplicationTrail::create([
            'vessel_license_app_id' => $interview->vessel_license_app_id,
            'user_id' => auth()->id(),
            'action' => $request->is_confirm ? 'confirm_interview' : 'unconfirm_interview',
            'review' => 'Telah menentapkan tarikh temuduga pada '.$interview->date.' di '.$interview->location.'.',
        ]);
        $application = VesselLicenseApplication::find($interview->vessel_license_app_id);
        $application->status = $request->is_confirm ? 7 : 8;
        $application->save();

        return redirect()->back()->with('success', 'Temuduga berjaya dikemaskini!');
    }

    public function bulkUpdateUlasan(Request $request)
    {
        $request->validate([
            'ulasan' => 'required|array',
            'ulasan.*' => 'nullable|string|max:1000',
        ]);
        try {
            foreach ($request->ulasan as $id => $ulasan) {
                $interview = VesselLicenseInterview::findOrFail($id);
                $interview->confirm_remarks = $ulasan;
                $interview->save();
            }

            return redirect()->back()->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Exception $e) {
            Log::error($e);

            return redirect()->back()->with('error', 'Maklumat Gagal Dikemaskini!');
        }
    }

    public static function getDateDropdown()
    {
        $dates = VesselLicenseInterview::selectRaw('DATE(date) as date')
            ->distinct()
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('date')
            ->map(function ($date) {
                return [
                    'value' => \Carbon\Carbon::parse($date)->format('d-m-Y'),
                    'label' => \Carbon\Carbon::parse($date)->format('d-m-Y'),
                ];
            });

        return $dates->values();
    }

    public function applicationResult(string $id)
    {
        $vessels = VesselLicenseVessel::where('vessel_license_app_id', $id)
            ->get();
        $interview = VesselLicenseAppIvResult::where('vessel_license_app_id', $id)
            ->first();
        $application = VesselLicenseApplication::select('status')->findOrFail($id);
        $result = VesselLicenseAppIvResult::where('vessel_license_app_id', $id)->first();

        return view('app.vessel_license_reviewer.final_interview_result', compact(['application', 'vessels', 'interview', 'id', 'result']));
    }

    public function updateFinalResult(Request $request, string $id)
    {
        $interview = VesselLicenseAppIvResult::where('vessel_license_app_id', $id);
        $application = VesselLicenseApplication::find($id);

        if ($application->status != 10) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }

        try {
            DB::beginTransaction();
            $interview->update([
                'is_approved' => $request->is_approved,
                'approved_remarks' => $request->approved_remarks,
            ]);
            $application->status = 11;
            $application->save();
            VesselLicenseApplicationTrail::create([
                'vessel_license_app_id' => $id,
                'user_id' => auth()->id(),
                'action' => 'accept_interview_result',
                'review' => $request->approved_remarks,
            ]);
            DB::commit();

            return redirect()->route('kpv0102.permohonanLesenVesel.internal.index')->with('success', 'Maklumat Berjaya Dikemaskini!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);

            return redirect()->back()->with('error', 'Maklumat Gagal Dikemaskini!');
        }
    }

    public function rescheduleInterview(string $id)
    {
        $interview = VesselLicenseInterview::where('vessel_license_app_id', $id)->first();

        return view('app.vessel_license_reviewer.reschedule_interview', compact('interview'));
    }

    public function updateRescheduleInterview(Request $request, string $id)
    {
        $interview = VesselLicenseInterview::findOrFail($id);

        $application = VesselLicenseApplication::find($interview->vessel_license_app_id);

        if ($application->status != 6) {
            return redirect()->back()->with('error', 'Anda tidak boleh mengemaskini permohonan.');
        }
        $interview->update([
            'date' => $request->date,
            'location' => $request->location,
        ]);

        $application->status = 4;
        $application->save();

        $applicationTrail = VesselLicenseApplicationTrail::create([
            'vessel_license_app_id' => $interview->vessel_license_app_id,
            'user_id' => auth()->id(),
            'action' => 'reschedule_interview',
            'review' => 'Telah menentapkan tarikh temuduga pada '.$interview->date.' di '.$interview->location.'.',
        ]);

        $this->generateInterviewLetter($interview->id);

        return redirect()->route('kpv0102.permohonanLesenVesel.index')->with('success', 'Maklumat Berjaya Dikemaskini!');
    }

    private function generateInterviewLetter($id)
    {
        $interview = VesselLicenseInterview::findOrFail($id);
        $application = VesselLicenseApplication::find($interview->vessel_license_app_id);
        $vessels = VesselLicenseVessel::where('vessel_license_app_id', $interview->vessel_license_app_id)->get();

        $pdf = Pdf::loadView('app.vessel_license_applicant.interview-letter', compact('interview', 'application', 'vessels'));

        $userId = $application->user_id;
        $baseDir = "public/{$userId}/vessel_license_application/{$id}";
        $fileName = 'interview-letter.pdf';
        $fullPath = "{$baseDir}/{$fileName}";

        Storage::put($fullPath, $pdf->output());

        $interview->interview_letter = "{$userId}/vessel_license_application/{$id}/{$fileName}";
        $interview->save();

    }
}
