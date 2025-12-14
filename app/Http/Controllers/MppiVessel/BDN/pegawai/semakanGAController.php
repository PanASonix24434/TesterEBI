<?php

namespace App\Http\Controllers\MppiVessel\BDN\pegawai;

use App\Http\Controllers\Controller;
use App\Models\MPPI_Vessel\MppiVesselApplication;
use App\Models\MPPI_Vessel\MppiVesselExtraFile;
use App\Models\MPPI_Vessel\MppiVesselLog;
use App\Models\MPPI_Vessel\MppiVesselArchive;
use App\Models\Vessel;
use App\Models\User;
use App\Models\CodeMaster;
use App\Models\ProfileUsers;
use App\Mail\JanaSuratGA;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class semakanGAController extends Controller
{

    public function index()
    {
        $mppiTtCodeId = CodeMaster::where('name', 'Vesel MPPI (Bina Dalam Negara)')->first()->id;

        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'MPPI-BDN' not found in CodeMaster table. Cannot filter applications.");
            return MppiVesselApplication::whereRaw('0 = 1')->paginate(10);
        }

        $reviews = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '102')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.mppiVessel.BDN.pegawai.2_pengesahanGA.index1', compact('reviews'));
    }

    public function create($id)
    {

        $application = MppiVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $log = MppiVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

        // Get existing extra files for this application
        $extraFiles = MppiVesselExtraFile::where('application_id', $id)->get();


        return view('app.mppiVessel.BDN.pegawai.2_pengesahanGA.create1', compact('application', 'log', 'extraFiles'));
    }

    public function save(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
            'approval_no' => 'nullable|string|max:255',
        ]);

        if ($validated['review_status'] == 1 && $validated['approval_no']) {
            $application->update([
                'approval_ga_no' => $validated['approval_no']
            ]);
        }

        $existingDraft = MppiVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $validated['review_status'],
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        } else {
            MppiVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $validated['review_status'],
                'sequence_no' => '102',
                'remarks' => $validated['ulasan'],
                'created_at' => now(),
            ]);
        }

        return redirect()->route('mppi-vessel-application-bdn.ga-review.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request, $id)
    {
        $application = MppiVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
            'approval_no' => 'nullable|string|max:255',
            'additional_files.*.file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'additional_files.*.name' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            if ($request->has('additional_files')) {
                foreach ($request->additional_files as $fileData) {
                    if (isset($fileData['file']) && isset($fileData['name'])) {
                        $file = $fileData['file'];
                        $fileName = $fileData['name'];
                        $filePath = $file->store('mppi_vessel_files', 'public');

                        MppiVesselExtraFile::create([
                            'application_id' => $application->id,
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                        ]);
                    }
                }
            }

            if ($validated['review_status'] == 1 && $validated['approval_no']) {
                // Status: Sah (Lulus)
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '103')->where('type', 'MPPI-BDN')->first()->id,
                    'approval_ga_no' => $validated['approval_no'],
                    'sequence_no' => '103',
                    'status' => 'Pengesahan Diterima',
                    'is_complete' => 1,
                    'updated_at' => now(),
                ]);

                

                // Generate PDF and send email for approved status
                $this->generateAndSendSuratGA($application, $validated['approval_no'], 'LULUS');

            } elseif ($validated['review_status'] == -1) {
                // Status: Tidak Sah (Tidak Lulus)
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '100')->where('type', 'MPPI-BDN')->first()->id,
                    'sequence_no' => '100',
                    'status' => 'Pengesahan Ditolak',
                    'is_complete' => 0,
                    'updated_at' => now(),
                ]);

                // Generate PDF and send email for rejected status
                $this->generateAndSendSuratGA($application, null, 'TIDAK LULUS', $validated['ulasan']);
            } elseif ($validated['review_status'] == 0) {
                // Status: Tidak Lengkap
                $application->update([
                    'application_status_id' => CodeMaster::where('code', '100')->where('type', 'MPPI-BDN')->first()->id,
                    'sequence_no' => '100',
                    'status' => 'Tidak Lengkap',
                    'is_complete' => 0,
                    'updated_at' => now(),
                ]);
            }

            $log = MppiVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
            ])->latest('created_at')->first();

            if ($log) {
                $log->update([
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'confirmation_flag' => $validated['review_status'],
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            } else {
                MppiVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 1, // Final submission
                    'application_status_id' => $application->application_status_id,
                    'confirmation_flag' => $validated['review_status'],
                    'sequence_no' => '102',
                    'remarks' => $validated['ulasan'],
                    'created_at' => now(),
                ]);
            }



            DB::commit();
            return redirect()->route('mppi-vessel-application-bdn.ga-review.index')->with('success', 'Semakan berjaya dihantar!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error submitting GA review: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar semakan. Sila cuba lagi.')->withInput();
        }
    }

    private function generateAndSendSuratGA($application, $approvalNo, $status = 'LULUS', $ulasan = null)
    {
        try {
            // Prepare data for the email template
            $data = [
                'application' => $application,
                'date' => Carbon::now()->format('d/m/Y'),
                'staff_name' => Auth::user()->name,
                'meeting_title' => 'KEPUTUSAN PELAN LAKARAN VESEL (SGA)',
                'ga_no' => $approvalNo,
                'status' => $status,
                'ulasan' => $ulasan,
            ];

            // Generate PDF
            $pdf = Pdf::loadView('mail.JanaSuratGA', $data);
            $pdfContent = $pdf->output();

            // Save PDF to storage
            $fileName = 'Surat_GA_' . $application->vessel->no_pendaftaran . '_' . date('Y-m-d_H-i-s') . '.pdf';
            $filePath = 'surat_ga/' . $fileName;
            Storage::disk('public')->put($filePath, $pdfContent);

            // Save to archive table
            MppiVesselArchive::create([
                'application_id' => $application->id,
                'file_path' => $filePath,
                'file_name' => $fileName,
            ]);

           

            // Send email
            // Mail::to($application->user->email)->send(new JanaSuratGA($data));

            Log::info('Surat GA generated and sent successfully for application: ' . $application->id . ' with status: ' . $status);

        } catch (\Exception $e) {
            Log::error('Error generating/sending Surat GA: ' . $e->getMessage());
            throw $e;
        }
    }
}