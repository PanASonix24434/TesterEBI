<?php

namespace App\Http\Controllers\VeselMppi\TT\pegawai;

use App\Http\Controllers\Controller;
use App\Models\VeselZonAB\ZonABVesselApplication;
use App\Models\VeselZonAB\ZonABVesselExtraFile;
use App\Models\VeselZonAB\ZonABVesselLog;
use App\Models\VeselZonAB\ZonABVesselArchive;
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

class semakanKDPController extends Controller
{

    public function index()
    {
        $mppiTtCodeId = CodeMaster::where('code', 'PPV05B')->value('id');

        if (is_null($mppiTtCodeId)) {
            Log::error("Code 'PPV05B' not found in CodeMaster table. Cannot filter applications.");
            return ZonABVesselApplication::whereRaw('0 = 1')->paginate(10);
        }

        $reviews = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $mppiTtCodeId)
            ->where('sequence_no', '102')
            ->whereHas('applicationStatus', function($query) {
                $query->where('type', 'PPV05B');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('app.VeselMppi.TT.pegawai.2_pengesahanDokumen.index1', compact('reviews'));
    }

    public function create($id)
    {

        $application = ZonABVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $vessels = Vessel::where('id', $application->vessel_id)->first();

        $log = ZonABVesselLog::where('application_id', $id)->where('application_status_id', $application->application_status_id)->where('is_active', 0)->orderBy('created_at', 'desc')->first();

        // Get existing extra files for this application
        $extraFiles = ZonABVesselExtraFile::where('application_id', $id)->get();


        return view(
            'app.VeselMppi.TT.pegawai.2_pengesahanDokumen.create1',
            compact('application', 'log', 'extraFiles', 'vessels')
        );
    }

    public function save(Request $request, $id)
    {
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'nullable|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
            'approval_no' => 'nullable|string|max:255',
        ]);

        $reviewStatus = $validated['review_status'] ?? null;
        $approvalNo = $validated['approval_no'] ?? null;

        if ($reviewStatus === '1' && $approvalNo) {
            $application->update([
                'approval_ga_no' => $approvalNo,
            ]);
        }

        $existingDraft = ZonABVesselLog::where([
            'application_id' => $application->id,
            'created_by' => Auth::user()->id,
            'is_active' => 0,
        ])->latest('created_at')->first();

        if ($existingDraft) {
            $existingDraft->update([
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $reviewStatus,
                'remarks' => $validated['ulasan'] ?? null,
                'created_at' => now(),
            ]);
        } else {
            ZonABVesselLog::create([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
                'application_status_id' => $application->application_status_id,
                'confirmation_flag' => $reviewStatus,
                'sequence_no' => '102',
                'remarks' => $validated['ulasan'] ?? null,
                'created_at' => now(),
            ]);
        }

        return redirect()->route('ppv-mppi-tt.form2-review.index')->with('success', 'Draf berjaya disimpan!');
    }

    public function submit(Request $request, $id)
    {
        // quest->all());
        
        $application = ZonABVesselApplication::findOrFail($id);

        $validated = $request->validate([
            'review_status' => 'required|in:1,0,-1',
            'ulasan' => 'nullable|string|max:255',
            'approval_no' => 'nullable|string|max:255',
            'additional_files.*.file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'additional_files.*.name' => 'nullable|string|max:255',
        ]);

        $reviewStatus = $validated['review_status'];
        $approvalNo = $validated['approval_no'] ?? null;
        $remarks = $validated['ulasan'] ?? null;

        DB::beginTransaction();
        try {
            if ($request->has('additional_files')) {
                foreach ($request->additional_files as $fileData) {
                    if (isset($fileData['file']) && isset($fileData['name'])) {
                        $file = $fileData['file'];
                        $fileName = $fileData['name'];
                        $filePath = $file->store('mppi_vessel_files', 'public');

                        ZonABVesselExtraFile::create([
                            'application_id' => $application->id,
                            'file_path' => $filePath,
                            'file_name' => $fileName,
                        ]);
                    }
                }
            }
            // 


            if ($reviewStatus === '1' && $approvalNo) {
                // Status: Sah (Lulus) – terus ke langkah isi tarikh mesyuarat 100%
                $nextStatus = CodeMaster::where('code', '111')->where('type', 'PPV05B')->first();

                $rr = $application->update([
                    'application_status_id' => optional($nextStatus)->id,
                    'approval_ga_no' => $approvalNo,
                    'sequence_no' => '111',
                    'status' => 'Sila Isi Tarikh Mesyuarat 100%',
                    'is_complete' => 1,
                    'updated_at' => now(),
                ]);
                
                // Generate PDF and send email for approved status
                $this->generateAndSendSuratGA($application, $approvalNo, 'LULUS', $remarks);
                
            } elseif ($reviewStatus === '-1') {
                // Status: Tidak Sah (Tidak Lulus)
                $tt = $application->update([
                    'application_status_id' => CodeMaster::where('code', '100')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '100',
                    'status' => 'Pengesahan Ditolak',
                    'is_complete' => 0,
                    'updated_at' => now(),
                ]);
                
                // Generate PDF and send email for rejected status
                $this->generateAndSendSuratGA($application, null, 'TIDAK LULUS', $remarks);
               
                
            } elseif ($reviewStatus === '0') {
                // Status: Tidak Lengkap
                $yy = $application->update([
                    'application_status_id' => CodeMaster::where('code', '100')->where('type', 'PPV05B')->first()->id,
                    'sequence_no' => '100',
                    'status' => 'Tidak Lengkap',
                    'is_complete' => 0,
                    'updated_at' => now(),
                ]);
                
            }

            $log = ZonABVesselLog::where([
                'application_id' => $application->id,
                'created_by' => Auth::user()->id,
                'is_active' => 0, // Draft
            ])->latest('created_at')->first();

            if ($log) {
                $log->update([
                    'is_active' => 1,
                    'application_status_id' => $application->application_status_id,
                    'confirmation_flag' => $reviewStatus,
                    'remarks' => $remarks,
                    'created_at' => now(),
                ]);
            } else {
                ZonABVesselLog::create([
                    'application_id' => $application->id,
                    'created_by' => Auth::user()->id,
                    'is_active' => 1, // Final submission
                    'application_status_id' => $application->application_status_id,
                    'confirmation_flag' => $reviewStatus,
                    'sequence_no' => '102',
                    'remarks' => $remarks,
                    'created_at' => now(),
                ]);
            }



            DB::commit();
            return redirect()->route('ppv-mppi-tt.form2-review.index')->with('success', 'Semakan berjaya dihantar!');

        } catch (\Exception $e) {
             
            DB::rollBack();
            Log::error('Error submitting GA review: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar semakan. Sila cuba lagi.')->withInput();
        }
    }

    private function generateAndSendSuratGA($application, $approvalNo, $status, $ulasan)
    // public function generateAndSendSuratGA(Request $request)
    {
       
        try {

            if(!$ulasan) {
                $ulasan = "Tiada Ulasan";
            }
            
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
            ZonABVesselArchive::create([
                'application_id' => $application->id,
                'file_path' => $filePath,
                'file_name' => $fileName,
            ]);

            // Send email
            Mail::to($application->user->email)->send(new JanaSuratGA($data));
            
            Log::info('Surat GA generated and sent successfully for application: ' . $application->id . ' with status: ' . $status);

        } catch (\Exception $e) {

            Log::error('Error generating/sending Surat GA: ' . $e->getMessage());
            throw $e;
        }
    }
}






