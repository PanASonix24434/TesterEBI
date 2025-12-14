<?php

namespace App\Http\Controllers\Boat;

use App\Http\Controllers\Controller;
use App\Models\BoatLicenseApplication;
use App\Models\BoatLicenseApplicationInterview;
use App\Models\BoatLicenseApplicationTrails;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BoatApplicationInterviewController extends Controller
{
    public function index()
    {
        $interviews = BoatLicenseApplicationInterview::where('interview_status', 'pending')->with('application')->orderBy('created_at', 'asc')
            ->paginate(20);

        return view('app.boat.interview.list', compact('interviews'));
    }

    public function update($id, Request $request)
    {
        $interview = BoatLicenseApplicationInterview::findOrFail($id);

        $interview->update([
            'interview_date' => $request->input('date'),
            'interview_status' => 'scheduled',
        ]);

        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $interview->boat_app_id,
            'user_id' => auth()->id(),
            'action' => 'assign_interview',
            'review' => 'Telah menentapkan tarikh temuduga pada '.$interview->interview_date.'.',
        ]);

        BoatLicenseApplication::where('id', $interview->boat_app_id)
            ->update(['status' => 3]);

        return redirect()->back()->with('success', 'Maklumat Berjaya Dikemaskini!');
    }

    public function confirmList()
    {
        $interviews = BoatLicenseApplicationInterview::whereIn('interview_status', ['scheduled', 'rescheduled'])
            ->whereNull('is_confirm')
            ->with('application')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        return view('app.boat.interview.confirm-list', compact('interviews'));
    }

    public function updateConfirm($id, Request $request)
    {
        $interview = BoatLicenseApplicationInterview::findOrFail($id);

        $interview->update([
            'is_confirm' => $request->input('is_confirm'),
            'remarks' => $request->input('remarks'),
        ]);

        if ($request->input('is_confirm')) {
            if (! empty($interview->reschedule_date)) {
                $interview->update([
                    'interview_date' => $interview->reschedule_date,
                    'reschedule_date' => null,
                    'is_accepted' => null,
                ]);
            }

            BoatLicenseApplication::where('id', $interview->boat_app_id)
                ->update(['status' => 4]);

            $this->generateInterviewLetter($interview->id);
        } else {
            BoatLicenseApplication::where('id', $interview->boat_app_id)
                ->update(['status' => 98]);

            $interview->update([
                'interview_status' => 'pending',
                'interview_date' => null,
                'is_confirm' => null,
            ]);
        }

        BoatLicenseApplicationTrails::create([
            'boat_app_id' => $interview->boat_app_id,
            'user_id' => auth()->id(),
            'action' => 'confirm_interview',
            'review' => $request->input('is_confirm')
                ? 'Permohonan temuduga disahkan.'
                : 'Permohonan temuduga ditolak. '.$request->input('remarks'),
        ]);

        return redirect()->back()->with('success', 'Maklumat Berjaya Dikemaskini!');
    }

    public static function getDateDropdown()
    {
        $dates = BoatLicenseApplicationInterview::whereIn('interview_status', ['scheduled', 'rescheduled'])
            ->whereNotNull('interview_date')
            ->selectRaw('DATE(interview_date) as date')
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

    private function generateInterviewLetter($id)
    {
        $interview = BoatLicenseApplicationInterview::findOrFail($id);
        $application = BoatLicenseApplication::find($interview->boat_app_id);

        $pdf = Pdf::loadView('app.boat.applicant.interview-letter', compact('interview', 'application'));

        $userId = $application->user_id;
        $baseDir = "public/{$userId}/boat_license_application/{$id}";
        $fileName = 'interview-letter.pdf';
        $fullPath = "{$baseDir}/{$fileName}";

        Storage::put($fullPath, $pdf->output());

        $interview->interview_letter = "{$userId}/boat_license_application/{$id}/{$fileName}";
        $interview->save();

    }

}
