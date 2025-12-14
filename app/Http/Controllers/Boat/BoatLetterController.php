<?php

namespace App\Http\Controllers\Boat;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\BoatLicenseApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class BoatLetterController extends Controller
{
    public static function generateRequestApprovalLetter($appId)
    {
        Log::info('Generating boat license application letter for application ID: ' . $appId);
        $application = BoatLicenseApplication::findOrFail($appId);
        $user = User::where('id', $application->user_fk_id)->first();
        $data = [
            'user' => $user,
            'app_no'    => $application->ref_no ?? null,
            'application_date'=> $application->created_at?->format('d-m-Y'),
            'application_type' => 'Pemohonan Lesen Sampan',
            'description'       =>  null,
        ];

        $pdf = Pdf::loadView('app.boat.letter.license', $data)
                  ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-permohonan.pdf');
    }
}
