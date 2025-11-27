<?php

namespace App\Http\Controllers\PP_PPV_04_A;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

use App\Models\PP_PPV_04_A\permohonan_04a;

use Illuminate\Support\Facades\Auth;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\Response;

use App\Models\CodeMaster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use App\Models\PP_PPV_04_A\ppv04aVesselApplication;
use App\Models\PP_PPV_04_A\ppv04aVesselExtraFile;
use App\Models\PP_PPV_04_A\ppv04aVesselLog;
use App\Models\PP_PPV_04_A\ppv04aVesselArchive;
use App\Models\Vessel;
use App\Models\User;
use App\Models\ProfileUsers;
use App\Mail\JanaSuratGAppv04a;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PengesahanDokumen04AController extends Controller
{

    public function index()
    {
        $ppv04aTtCodeId = CodeMaster::where('code', 'ppv04a-BDN')->value('id');

        if (is_null($ppv04aTtCodeId)) {
            Log::error("Code 'ppv04a-BDN' not found in CodeMaster table. Cannot filter applications.");
            // return ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            $applications = ppv04aVesselApplication::whereRaw('0 = 1')->paginate(10);
            return view('app.application.PP_PPV_04_A.m1s1_pengesahan_ga.index', compact('applications'));
        }

        // $reviews = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
        $applications = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])
            ->where('application_type_id', $ppv04aTtCodeId)
            ->where('sequence_no', '102')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // return view('app.application.PP_PPV_04_A.m1s1_pengesahan_ga.index', compact('reviews'));
        return view('app.application.PP_PPV_04_A.m1s1_pengesahan_ga.index', compact('applications'));
    }

    public function create($id)
    {

        // $application = ppv04aVesselApplication::with(['user', 'vessel', 'applicationStatus'])->findOrFail($id);

        $application = ppv04aVesselApplication::with([
        'user',
        'vessel',
        'applicationStatus',
        'extraFiles',      // ⬅️ eager load
    ])->findOrFail($id);

$extraFiles = $application->extraFiles;

        // Prefer the latest active log from Semakan step (sequence 101),
        // then fall back to any latest log for this application.
        // $log = ppv04aVesselLog::where('application_id', $id)
        //     ->where('is_active', 1)
        //     ->where(function ($q) {
        //         $q->where('sequence_no', '101')->orWhereNull('sequence_no');
        //     })
        //     ->orderBy('created_at', 'desc')
        //     ->first();

        // if (!$log) {
        //     $log = ppv04aVesselLog::where('application_id', $id)
        //         ->orderBy('created_at', 'desc')
        //         ->first();
        // }

            $logs = ppv04aVesselLog::with(['applicationStatus', 'creator'])
        ->where('application_id', $application->id)
        ->orderBy('created_at', 'desc')
        ->get();


        // Get existing extra files for this application
        // $extraFiles = ppv04aVesselExtraFile::where('application_id', $id)->get();

        //     $extraFiles = ppv04aVesselExtraFile::where('application_id', $application->id)
        // ->get();

        return view('app.application.PP_PPV_04_A.pengesahandokumen', compact('application', 'logs', 'extraFiles'));
    }

    // Alias for route expecting 'verify' action
    public function verify($id)
    {
        return $this->create($id);
    }

    // public function save(Request $request, $id)
    // {
    //     $application = ppv04aVesselApplication::findOrFail($id);

    //     $validated = $request->validate([
    //         'review_status' => 'nullable|in:1,0,-1',
    //         'ulasan' => 'nullable|string|max:255',
    //         'approval_no' => 'nullable|string|max:255',
    //     ]);

    //     if ($validated['review_status'] == 1 && $validated['approval_no']) {
    //         $application->update([
    //             'approval_ga_no' => $validated['approval_no']
    //         ]);
    //     }

    //     $existingDraft = ppv04aVesselLog::where([
    //         'application_id' => $application->id,
    //         'created_by' => Auth::user()->id,
    //         'is_active' => 0,
    //     ])->latest('created_at')->first();

    //     if ($existingDraft) {
    //         $existingDraft->update([
    //             'application_status_id' => $application->application_status_id,
    //             'confirmation_flag' => $validated['review_status'],
    //             'remarks' => $validated['ulasan'],
    //             'created_at' => now(),
    //         ]);
    //     } else {
    //         ppv04aVesselLog::create([
    //             'application_id' => $application->id,
    //             'created_by' => Auth::user()->id,
    //             'is_active' => 0, // Draft
    //             'application_status_id' => $application->application_status_id,
    //             'confirmation_flag' => $validated['review_status'],
    //             'sequence_no' => '102',
    //             'remarks' => $validated['ulasan'],
    //             'created_at' => now(),
    //         ]);
    //     }

    //     return redirect()->route('permohonan-vesel.pengesahan-ga.index')->with('success', 'Draf berjaya disimpan!');
    // }

    // public function submit(Request $request, $id)
    // {
    //     $application = ppv04aVesselApplication::findOrFail($id);

    //     // Accept Miza-style field names from the view
    //     $validated = $request->validate([
    //         'action' => 'nullable|in:simpan,hantar',
    //         'semakan_pkej' => 'required|in:Sah,Tidak Sah,Tidak Lengkap',
    //         'ulasan_pkej' => 'nullable|string|max:255',
    //         'nombor_pengesahan_dokumen' => 'nullable|numeric',
    //         'additional_files.*.file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    //         'additional_files.*.name' => 'nullable|string|max:255',
    //     ]);

    //     // Map semakan to numeric flag used by logs
    //     $flag = match ($validated['semakan_pkej']) {
    //         'Sah' => 1,
    //         'Tidak Sah' => -1,
    //         default => 0,
    //     };

    //     // Save additional files (both for draft and final)
    //     if ($request->has('additional_files')) {
    //         foreach ($request->additional_files as $fileData) {
    //             if (isset($fileData['file']) && isset($fileData['name'])) {
    //                 $file = $fileData['file'];
    //                 $fileName = $fileData['name'];
    //                 $filePath = $file->store('ppv04a_vessel_files', 'public');

    //                 ppv04aVesselExtraFile::create([
    //                     'application_id' => $application->id,
    //                     'file_path' => $filePath,
    //                     'file_name' => $fileName,
    //                 ]);
    //             }
    //         }
    //     }

    //     // Draft save path
    //     if ($request->input('action') === 'simpan') {
    //         $existing = ppv04aVesselLog::where([
    //             'application_id' => $application->id,
    //             'created_by' => Auth::user()->id,
    //             'is_active' => 0,
    //         ])->latest('created_at')->first();

    //         if ($existing) {
    //             $existing->update([
    //                 'application_status_id' => $application->application_status_id,
    //                 'confirmation_flag' => $flag,
    //                 'remarks' => $validated['ulasan_pkej'] ?? null,
    //                 'sequence_no' => '102',
    //                 'created_at' => now(),
    //             ]);
    //         } else {
    //             ppv04aVesselLog::create([
    //                 'application_id' => $application->id,
    //                 'created_by' => Auth::user()->id,
    //                 'is_active' => 0,
    //                 'application_status_id' => $application->application_status_id,
    //                 'confirmation_flag' => $flag,
    //                 'sequence_no' => '102',
    //                 'remarks' => $validated['ulasan_pkej'] ?? null,
    //                 'created_at' => now(),
    //             ]);
    //         }

    //         // If Sah and number provided, keep GA number as draft too
    //         if ($flag === 1 && $request->filled('nombor_pengesahan_dokumen')) {
    //             $application->approval_ga_no = $request->input('nombor_pengesahan_dokumen');
    //             $application->save();
    //         }

    //         return redirect()
    //             ->route('permohonan-vesel.pengesahan-ga.verify', $application->id)
    //             ->with('active_tab', 'perakuan')
    //             ->with('success', 'Draf berjaya disimpan!');
    //     }

    //     // Final submission path
    //     DB::beginTransaction();
    //     try {
    //         $successMsg = 'Pengesahan berjaya dihantar!';
    //         $finalSequenceNo = $application->sequence_no; // default to current in case branches skip updates
    //         if ($flag === 1) { // Sah (Lulus)
    //             // Require GA approval number
    //             if (!$request->filled('nombor_pengesahan_dokumen')) {
    //                 return back()->with('error', 'Nombor pengesahan diperlukan untuk status Sah.')->withInput();
    //             }
    //             $status103Id = DB::table('code_masters')->where('type', 'ppv04a-BDN')->where('code', '103')->value('id');
    //             $application->update([
    //                 'application_status_id' => $status103Id ?: $application->application_status_id,
    //                 'approval_ga_no' => $request->input('nombor_pengesahan_dokumen'),
    //                 'sequence_no' => '103',
    //                 'status' => 'Pengesahan Diterima',
    //                 'is_complete' => 1,
    //                 'updated_at' => now(),
    //             ]);
    //             $finalSequenceNo = '103';
    //             // $this->generateAndSendSuratGA($application, $request->input('nombor_pengesahan_dokumen'), 'LULUS');
    //             $this->generateAndSendSuratGA(
    //                 $application,
    //                 $request->input('nombor_pengesahan_dokumen'),
    //                 'LULUS',
    //                 $validated['ulasan_pkej'] ?? null
    //             );

    //             $successMsg = 'Pengesahan berjaya dihantar! Emel surat GA telah dihantar.';
    //         } elseif ($flag === -1) { // Tidak Sah
    //             $status100Id = DB::table('code_masters')->where('type', 'ppv04a-BDN')->where('code', '100')->value('id');
    //             $application->update([
    //                 'application_status_id' => $status100Id ?: $application->application_status_id,
    //                 'sequence_no' => '133',
    //                 'status' => 'Pengesahan Ditolak',
    //                 'is_complete' => 0,
    //                 'updated_at' => now(),
    //             ]);
    //             $finalSequenceNo = '133';
    //             $this->generateAndSendSuratGA($application, null, 'TIDAK LULUS', $validated['ulasan_pkej'] ?? null);
    //             $successMsg = 'Pengesahan ditolak. Emel notifikasi telah dihantar.';
    //         } else { // Tidak Lengkap
    //             $status100Id = DB::table('code_masters')->where('type', 'ppv04a-BDN')->where('code', '100')->value('id');
    //             $application->update([
    //                 'application_status_id' => $status100Id ?: $application->application_status_id,
    //                 'sequence_no' => '133',
    //                 'status' => 'Tidak Lengkap',
    //                 'is_complete' => 0,
    //                 'updated_at' => now(),
    //             ]);
    //             $finalSequenceNo = '133';
    //             $successMsg = 'Status dikemas kini kepada Tidak Lengkap.';
    //         }

    //         // Keep the in-memory model aligned with the final sequence so downstream logic uses the new code
    //         $application->sequence_no = $finalSequenceNo;

    //         // Promote any existing draft log to active, else create final log
    //         $log = ppv04aVesselLog::where([
    //             'application_id' => $application->id,
    //             'created_by' => Auth::user()->id,
    //             'is_active' => 0,
    //         ])->latest('created_at')->first();

    //         if ($log) {
    //             $log->update([
    //                 'is_active' => 1,
    //                 'application_status_id' => $application->application_status_id,
    //                 'confirmation_flag' => $flag,
    //                 'sequence_no' => $finalSequenceNo,
    //                 'remarks' => $validated['ulasan_pkej'] ?? null,
    //                 'created_at' => now(),
    //             ]);
    //         } else {
    //             ppv04aVesselLog::create([
    //                 'application_id' => $application->id,
    //                 'created_by' => Auth::user()->id,
    //                 'is_active' => 1,
    //                 'application_status_id' => $application->application_status_id,
    //                 'confirmation_flag' => $flag,
    //                 'sequence_no' => $finalSequenceNo,
    //                 'remarks' => $validated['ulasan_pkej'] ?? null,
    //                 'created_at' => now(),
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('permohonan-vesel.pengesahan-ga.index')->with('success', $successMsg);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         Log::error('Error submitting GA review: ' . $e->getMessage());
    //         return redirect()->back()->with('error', 'Ralat berlaku semasa menghantar pengesahan. Sila cuba lagi.')->withInput();
    //     }
    // }

    public function submit(Request $request, $id)
{
    $application = ppv04aVesselApplication::findOrFail($id);

    // Only final submission (no more simpan/hantar toggle)
    $validated = $request->validate([
        'semakan_pkej'               => 'required|in:Sah,Tidak Sah,Tidak Lengkap',
        'ulasan_pkej'                => 'nullable|string|max:255',
        'nombor_pengesahan_dokumen'  => 'nullable|numeric',
        'additional_files'           => 'nullable|array',
        'additional_files.*.file'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'additional_files.*.name'    => 'nullable|string|max:255',
    ]);

    // Map semakan to numeric flag used by logs
    $flag = match ($validated['semakan_pkej']) {
        'Sah'         => 1,
        'Tidak Sah'   => -1,
        default       => 0, // Tidak Lengkap
    };

    // Default remarks from form
    $remarks = $validated['ulasan_pkej'] ?? null;

    // Save additional files
    if (!empty($validated['additional_files'])) {
        foreach ($validated['additional_files'] as $fileData) {
            if (!empty($fileData['file']) && !empty($fileData['name'])) {
                $file = $fileData['file'];
                $fileName = $fileData['name'];
                $filePath = $file->store('ppv04a_vessel_files', 'public');

                ppv04aVesselExtraFile::create([
                    'application_id' => $application->id,
                    'file_path'      => $filePath,
                    'file_name'      => $fileName,
                ]);
            }
        }
    }

    DB::beginTransaction();

    try {
        $successMsg      = 'Pengesahan berjaya dihantar!';
        $finalSequenceNo = $application->sequence_no; // default fallback

        if ($flag === 1) {
            // SAH (Lulus) – GA number is mandatory
            if (!$request->filled('nombor_pengesahan_dokumen')) {
                return back()
                    ->with('error', 'Nombor pengesahan diperlukan untuk status Sah.')
                    ->withInput();
            }

            $status103Id = DB::table('code_masters')
                ->where('type', 'ppv04a-BDN')
                ->where('code', '103')
                ->value('id');

            $gaNumber = $request->input('nombor_pengesahan_dokumen');

            $application->update([
                'application_status_id' => $status103Id ?: $application->application_status_id,
                'approval_ga_no'        => $gaNumber,
                'sequence_no'           => '103',
                'status'                => 'Pengesahan Diterima',
                'is_complete'           => 1,
                'updated_at'            => now(),
            ]);

            $finalSequenceNo = '103';

            // If no manual ulasan, force a default remark for 103
            if (empty($remarks)) {
                $remarks = 'Pengesahan GA Berjaya';
            }

            $this->generateAndSendSuratGA(
                $application,
                $gaNumber,
                'LULUS',
                $validated['ulasan_pkej'] ?? null
            );

            $successMsg = 'Pengesahan berjaya dihantar! Emel surat GA telah dihantar.';
        } elseif ($flag === -1) {
            // TIDAK SAH
            $status100Id = DB::table('code_masters')
                ->where('type', 'ppv04a-BDN')
                ->where('code', '100')
                ->value('id');

            $application->update([
                'application_status_id' => $status100Id ?: $application->application_status_id,
                'sequence_no'           => '133',
                'status'                => 'Pengesahan Ditolak',
                'is_complete'           => 0,
                'updated_at'            => now(),
            ]);

            $finalSequenceNo = '133';

            $this->generateAndSendSuratGA(
                $application,
                null,
                'TIDAK LULUS',
                $validated['ulasan_pkej'] ?? null
            );

            $successMsg = 'Pengesahan ditolak. Emel notifikasi telah dihantar.';
        } else {
            // TIDAK LENGKAP
            $status100Id = DB::table('code_masters')
                ->where('type', 'ppv04a-BDN')
                ->where('code', '100')
                ->value('id');

            $application->update([
                'application_status_id' => $status100Id ?: $application->application_status_id,
                'sequence_no'           => '133',
                'status'                => 'Tidak Lengkap',
                'is_complete'           => 0,
                'updated_at'            => now(),
            ]);

            $finalSequenceNo = '133';
            $successMsg      = 'Status dikemas kini kepada Tidak Lengkap.';
        }

        // Make sure the in-memory model has the final sequence
        $application->sequence_no = $finalSequenceNo;

        // If there is any existing DRAFT by this user, promote it; otherwise create a fresh active log
        $log = ppv04aVesselLog::where([
            'application_id' => $application->id,
            'created_by'     => Auth::user()->id,
            'is_active'      => 0,
        ])->latest('created_at')->first();

        $logData = [
            'application_status_id' => $application->application_status_id,
            'confirmation_flag'     => $flag,
            'sequence_no'           => $finalSequenceNo,
            'remarks'               => $remarks,
            'created_at'            => now(),
            'is_active'             => 1,
        ];

        if ($log) {
            $log->update($logData);
        } else {
            ppv04aVesselLog::create(array_merge($logData, [
                'application_id' => $application->id,
                'created_by'     => Auth::user()->id,
            ]));
        }

        DB::commit();

        return redirect()
            ->route('permohonan-vesel.pengesahan-ga.index')
            ->with('success', $successMsg);
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error submitting GA review: ' . $e->getMessage());

        return redirect()
            ->back()
            ->with('error', 'Ralat berlaku semasa menghantar pengesahan. Sila cuba lagi.')
            ->withInput();
    }
}


    // Stream document inline
    public function viewDocument(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string',
            'field' => 'required|string',
        ]);

        $app = ppv04aVesselApplication::withTrashed()->findOrFail($request->uuid);
        $path = $this->resolveDocumentPath($app, $request->field);
        if (!$path || !\Storage::disk('public')->exists($path)) {
            return abort(404, 'Dokumen tidak dijumpai.');
        }
        $mime = \Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
        $content = \Storage::disk('public')->get($path);
        return response($content, 200)->header('Content-Type', $mime);
    }

    // Force file download
    public function downloadDocument(Request $request)
    {
        $request->validate([
            'uuid' => 'required|string',
            'field' => 'required|string',
        ]);

        $app = ppv04aVesselApplication::withTrashed()->findOrFail($request->uuid);
        $path = $this->resolveDocumentPath($app, $request->field);
        if (!$path || !\Storage::disk('public')->exists($path)) {
            return abort(404, 'Dokumen tidak dijumpai.');
        }
        return \Storage::disk('public')->download($path);
    }

    private function resolveDocumentPath(ppv04aVesselApplication $app, string $requestedField): ?string
    {
        $map = [
            'general_arrangement_file' => 'general_arrangement_path',
            'surat_tempahan_file' => 'appointment_shipyard_letter_path',
        ];
        $field = $map[$requestedField] ?? $requestedField;
        return $app->{$field} ?? null;
    }

    // private function generateAndSendSuratGA($application, $approvalNo, $status, $ulasan)
    // {
    //     try {

    //         if (!$ulasan) {
    //             $ulasan = "Tiada Ulasan";
    //         }

    //         // Prepare data for the email template
    //         $data = [
    //             'application' => $application,
    //             'date' => Carbon::now()->format('d/m/Y'),
    //             'staff_name' => Auth::user()->name,
    //             'meeting_title' => 'KEPUTUSAN PELAN LAKARAN VESEL (SGA)',
    //             'ga_no' => $approvalNo,
    //             'status' => $status,
    //             'ulasan' => $ulasan,
    //         ];

    //         // Generate PDF using existing template
    //         $pdf = Pdf::loadView('mail.JanaSuratGAppv04a', $data);
    //         $pdfContent = $pdf->output();

    //         // Save PDF to storage
    //         $fileName = 'Surat_GA_' . $application->vessel->no_pendaftaran . '_' . date('Y-m-d_H-i-s') . '.pdf';
    //         $filePath = 'surat_ga/' . $fileName;
    //         Storage::disk('public')->put($filePath, $pdfContent);

    //         // Save to archive table (PPV04A version)
    //         ppv04aVesselArchive::create([
    //             'application_id' => $application->id,
    //             'file_path' => $filePath,
    //             'file_name' => $fileName,
    //         ]);

    //         // Send email (PPV04A mailable)
    //         Mail::to($application->user->email)->send(new JanaSuratGAppv04a($data));

    //         Log::info('Surat GA generated and sent successfully for application: ' . $application->id . ' with status: ' . $status);

    //     } catch (\Exception $e) {

    //         Log::error('Error generating/sending Surat GA: ' . $e->getMessage());
    //         throw $e;
    //     }
    // }

    private function generateAndSendSuratGA($application, $approvalNo, $status, $ulasan)
{
    try {

        // Default ulasan if none provided
        if (!$ulasan) {
            $ulasan = "Tiada Ulasan";
        }

        // Prepare data for the email / PDF template
        $data = [
            'application'   => $application,
            'date'          => Carbon::now()->format('d/m/Y'),
            'staff_name'    => Auth::user()->name,
            'meeting_title' => 'KEPUTUSAN PELAN LAKARAN VESEL (SGA)',
            'ga_no'         => $approvalNo,
            'status'        => $status,
            'ulasan'        => $ulasan,
        ];

        // Generate PDF (PPV04A view)
        $pdf = Pdf::loadView('mail.JanaSuratGAppv04a', $data);
        $pdfContent = $pdf->output();

        // Save PDF to storage
        $fileName = 'Surat_GA_' . $application->vessel->no_pendaftaran . '_' . date('Y-m-d_H-i-s') . '.pdf';
        $filePath = 'surat_ga/' . $fileName;
        Storage::disk('public')->put($filePath, $pdfContent);

        // Save to PPV04A archive table
        ppv04aVesselArchive::create([
            'application_id' => $application->id,
            'file_path'      => $filePath,
            'file_name'      => $fileName,
        ]);

        // Send email (PPV04A mailable)
        Mail::to($application->user->email)->send(new JanaSuratGAppv04a($data));

        Log::info(
            'Surat GA generated and sent successfully for PPV04A application: '
            . $application->id . ' with status: ' . $status
        );

    } catch (\Exception $e) {

        Log::error('Error generating/sending Surat GA (PPV04A): ' . $e->getMessage());
        throw $e;
    }
}



}

//     private function generateAndSendSuratGA($application, $approvalNo, $status = 'LULUS', $ulasan = null)
//     {
//         try {
//             // Prepare data for the email template
//             $data = [
//                 'application' => $application,
//                 'date' => Carbon::now()->format('d/m/Y'),
//                 'staff_name' => Auth::user()->name,
//                 'meeting_title' => 'KEPUTUSAN PELAN LAKARAN VESEL (SGA)',
//                 'ga_no' => $approvalNo,
//                 'status' => $status,
//                 'ulasan' => $ulasan,
//             ];

//             // Generate PDF using existing template
//             $pdf = Pdf::loadView('mail.JanaSuratGAppv04a', $data);
//             $pdfContent = $pdf->output();

//             // Save PDF to storage
//             $fileName = 'Surat_GA_' . $application->vessel->no_pendaftaran . '_' . date('Y-m-d_H-i-s') . '.pdf';
//             $filePath = 'surat_ga/' . $fileName;
//             Storage::disk('public')->put($filePath, $pdfContent);

//             // Save to archive table
//             ppv04aVesselArchive::create([
//                 'application_id' => $application->id,
//                 'file_path' => $filePath,
//                 'file_name' => $fileName,
//             ]);

//             // Send email
//             Mail::to($application->user->email)->send(new JanaSuratGAppv04a($data));

//             Log::info('Surat GA generated and sent successfully for application: ' . $application->id . ' with status: ' . $status);

//         } catch (\Exception $e) {
//             Log::error('Error generating/sending Surat GA: ' . $e->getMessage());
//             throw $e;
//         }
//     }
// }



/**
 * Miza-style index:
 * - Filters: application_type_id = codeId('ZONC-BDN','APPLICATION_TYPE'), sequence_no = '102'
 * - Eager loads user, vessel
 * - Paginate(10)
 * - Passes $reviews to blade (like Miza)
 */
//     public function index()
//     {
//         $typeId = $this->codeId('ZONC-BDN', 'APPLICATION_TYPE');

//         if (is_null($typeId)) {
//             $reviews = permohonan_04a::whereRaw('0=1')->paginate(10);
//         } else {
//             $reviews = permohonan_04a::with(['user', 'vessel'])
//                 ->where('application_type_id', $typeId)
//                 ->where('sequence_no', '102')
//                 ->orderByDesc('created_at')
//                 ->paginate(10);
//         }

//         return view('app.application.PP_PPV_04_A.m1s1_pengesahan_ga.index', compact('reviews'));
//     }

//     /**
//      * Show verification page.
//      * Accepts either numeric id or uuid in {id}.
//      */
//     public function verify($id)
//     {
//         $application = $this->findAppByIdOrUuid($id, ['user', 'vessel']);

//         // If you keep GA draft logs, load latest (optional)
//         $log = class_exists(\App\Models\Module_Log_04a::class)
//             ? \App\Models\Module_Log_04a::where('application_uuid', $application->uuid)
//                 ->latest('created_at')->first()
//             : null;

//         return view('app.application.PP_PPV_04_A.pengesahandokumen', compact('application', 'log'));
//     }

//     /* --------------------------- File viewers (kept) --------------------------- */

//     public function viewDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field), false
//         );
//     }

//     public function downloadDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field), true
//         );
//     }

//     public function previewFile(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field), false
//         );
//     }

//     /**
//      * SIMPAN / HANTAR (Miza-like for GA confirmation step)
//      * - semakan_pkej: 'Sah' | 'Tidak Sah' | 'Tidak Lengkap'
//      * - nombor_pengesahan_dokumen: numeric (optional unless 'Sah')
//      */
//     public function submit(Request $request, $id)
//     {
//         $validated = $request->validate([
//             'semakan_pkej'               => ['required', Rule::in(['Sah', 'Tidak Sah', 'Tidak Lengkap'])],
//             'ulasan_pkej'                => ['nullable', 'string', 'max:255'],
//             'nombor_pengesahan_dokumen'  => ['nullable', 'numeric', 'min:0'],
//             'action'                     => ['required', 'in:simpan,hantar'],
//             'active_tab'                 => ['nullable', 'string'],
//         ]);

//         $application = $this->findAppByIdOrUuid($id);

//         // Persist user inputs (for both simpan/hantar)
//         $application->semakan_pkej = $validated['semakan_pkej'];
//         $application->ulasan_pkej  = $validated['ulasan_pkej'] ?? null;

//         if (!empty($validated['nombor_pengesahan_dokumen'])) {
//             $application->nombor_pengesahan_dokumen = $validated['nombor_pengesahan_dokumen'];
//         }

//         // Draft save: stay on page, keep active tab
//         if ($validated['action'] === 'simpan') {
//             $application->save();

//             $tab = $request->input('active_tab', 'status-semakan');
//             return redirect()
//                 ->route('permohonan-vesel.pengesahan-ga.verify', $application->uuid)
//                 ->with('active_tab', $tab)
//                 ->with('success', 'Draf berjaya disimpan.');
//         }

//         // Finalize (hantar)
//         $typeId = $this->codeId('ZONC-BDN', 'APPLICATION_TYPE');

//         DB::beginTransaction();
//         try {
//             if ($typeId && empty($application->application_type_id)) {
//                 $application->application_type_id = $typeId;
//             }

//             $semakan = $validated['semakan_pkej'];

//             if ($semakan === 'Sah') {
//                 // Require approval number if the column exists and not provided
//                 if (Schema::hasColumn('permohonan_04a', 'nombor_pengesahan_dokumen')
//                     && empty($validated['nombor_pengesahan_dokumen'])) {
//                     return back()
//                         ->withErrors(['nombor_pengesahan_dokumen' => 'Nombor pengesahan diperlukan untuk status Sah.'])
//                         ->withInput();
//                 }

//                 // sequence 103 - Pengesahan Diterima
//                 $application->sequence_no = '103';
//                 $application->status      = 'Pengesahan Diterima';

//                 if (Schema::hasColumn('permohonan_04a', 'is_complete')) {
//                     $application->is_complete = 1;
//                 }
//                 if (Schema::hasColumn('permohonan_04a', 'status_permohonan')) {
//                     // optional display text
//                     $application->status_permohonan = 'Lulus GA';
//                 }
//             } elseif ($semakan === 'Tidak Sah') {
//                 // sequence 100 - Pengesahan Ditolak
//                 $application->sequence_no = '100';
//                 $application->status      = 'Pengesahan Ditolak';

//                 if (Schema::hasColumn('permohonan_04a', 'is_complete')) {
//                     $application->is_complete = 0;
//                 }
//             } else { // 'Tidak Lengkap'
//                 // sequence 100 - Tidak Lengkap (request more docs)
//                 $application->sequence_no = '100';
//                 $application->status      = 'Tidak Lengkap';

//                 if (Schema::hasColumn('permohonan_04a', 'is_complete')) {
//                     $application->is_complete = 0;
//                 }
//             }

//             $application->save();

//             // Optional: log transition; never fail main flow
//             if (class_exists(\App\Models\Module_Log_04a::class)) {
//                 try {
//                     \App\Models\Module_Log_04a::create([
//                         'application_uuid' => $application->uuid,
//                         'sequence_no'      => $application->sequence_no,
//                         'status'           => $application->status,
//                         'remarks'          => $validated['ulasan_pkej'] ?? null,
//                         'created_by'       => Auth::id(),
//                     ]);
//                 } catch (\Throwable $logErr) {
//                     Log::warning('Module_Log_04a write failed: '.$logErr->getMessage());
//                 }
//             }

//             DB::commit();

//             // Back to listing
//             return redirect()
//                 ->route('permohonan-vesel.pengesahan-ga.index')
//                 ->with('success', 'Pengesahan GA dihantar. Status dikemas kini: '.$application->status.'.');

//         } catch (\Throwable $e) {
//             DB::rollBack();
//             Log::error('PengesahanDokumen04AController@submit error: '.$e->getMessage());
//             return back()
//                 ->withErrors(['msg' => 'Ralat semasa menghantar pengesahan.'])
//                 ->withInput();
//         }
//     }

//     /* --------------------------------- Helpers -------------------------------- */

//     private function codeId(string $code, ?string $type = null): ?int
//     {
//         $q = CodeMaster::query()->where('code', $code);
//         if ($type) $q->where('type', $type);
//         $id = $q->value('id'); // DB returns string|null
//         return $id !== null ? (int) $id : null;
//     }

//     /**
//      * Find by UUID first; if not found and numeric, try ID.
//      */
//     private function findAppByIdOrUuid($idOrUuid, array $with = [])
//     {
//         $q = permohonan_04a::with($with);

//         $byUuid = $q->where('uuid', $idOrUuid)->first();
//         if ($byUuid) return $byUuid;

//         if (is_numeric($idOrUuid)) {
//             $byId = permohonan_04a::with($with)->where('id', $idOrUuid)->first();
//             if ($byId) return $byId;
//         }

//         abort(404, 'Permohonan tidak ditemui.');
//     }

//     private function resolvePublicPath(permohonan_04a $application, string $field): string
//     {
//         if (!\array_key_exists($field, $application->getAttributes())) {
//             abort(400, 'Medan fail tidak sah.');
//         }

//         $path = ltrim((string) $application->{$field}, '/');
//         if ($path === '' || !Storage::disk('public')->exists($path)) {
//             abort(404, 'Fail tidak dijumpai dalam storan.');
//         }
//         return $path;
//     }

//     private function streamFromDisk(string $path, bool $download = false): StreamedResponse
//     {
//         $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
//         $name = basename($path);
//         $headers = [
//             'Content-Type'        => $mime,
//             'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="'.$name.'"',
//         ];

//         if (ob_get_level()) @ob_end_clean();

//         return new StreamedResponse(function () use ($path) {
//             $stream = Storage::disk('public')->readStream($path);
//             while (!feof($stream)) {
//                 echo fread($stream, 1024 * 1024);
//                 flush();
//             }
//             fclose($stream);
//         }, 200, $headers);
//     }
// }



// class PengesahanDokumen04AController extends Controller
// {

//     public function index()
//     {
//         $applications = permohonan_04a::orderByDesc('created_at')->paginate(10);

//         return view('app.application.PP_PPV_04_A.m1s1_pengesahan_ga.index', compact('applications'));
//     }

//     public function verify($id)
//     {
//         $application = permohonan_04a::findOrFail($id);

//         return view('app.application.PP_PPV_04_A.pengesahandokumen', compact('application'));
//     }


//     public function viewDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             false
//         );
//     }

//     public function downloadDocument(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             true
//         );
//     }

//     public function previewFile(Request $request)
//     {
//         $request->validate([
//             'uuid'  => 'required|string',
//             'field' => 'required|string',
//         ]);

//         $application = permohonan_04a::where('uuid', $request->uuid)->firstOrFail();

//         return $this->streamFromDisk(
//             $this->resolvePublicPath($application, $request->field),
//             false
//         );
//     }

//     public function submit(Request $request, $id)
//     {
//         $request->validate([
//             'semakan_pkej'                => 'nullable|string',
//             'ulasan_pkej'                 => 'nullable|string|max:255',
//             'nombor_pengesahan_dokumen'   => 'nullable|numeric|min:0',
//             'action'                      => 'required|string|in:simpan,hantar',
//             'active_tab'                  => 'nullable|string',
//         ]);

//         $application = permohonan_04a::findOrFail($id);

//         // Save core review fields
//         $application->semakan_pkej = $request->input('semakan_pkej');
//         $application->ulasan_pkej  = $request->input('ulasan_pkej');

//         // Only update no. pengesahan if provided (and typically when "Lengkap")
//         if ($request->filled('nombor_pengesahan_dokumen')) {
//             $application->nombor_pengesahan_dokumen = $request->input('nombor_pengesahan_dokumen');
//         }

//         // Optional: set status on draft save (kept from your original)
//         if ($request->action === 'simpan' && defined('App\Models\PP_PPV_04_A\permohonan_04a::STATUS_SEMAKAN_SELESAI')) {
//             $application->status_permohonan = permohonan_04a::STATUS_SEMAKAN_SELESAI;
//         }

//         $application->save();

//         if ($request->action === 'simpan') {
//             // Stay on the same page and keep Tab 2 active
//             $tab = $request->input('active_tab', 'status-semakan');

//             return redirect()
//                 ->route('permohonan-vesel.pengesahan-ga.verify', $id)
//                 ->with('active_tab', $tab)
//                 ->with('success', 'Draf berjaya disimpan.');
//         }

//         // Hantar → back to index
//         return redirect()
//             ->route('permohonan-vesel.pengesahan-ga.index')
//             ->with('success', 'Permohonan berjaya dihantar.');
//     }

//     private function resolvePublicPath(permohonan_04a $application, string $field): string
//     {
//         if (!\array_key_exists($field, $application->getAttributes())) {
//             abort(400, 'Medan fail tidak sah.');
//         }

//         $raw  = (string) $application->{$field};
//         $path = ltrim($raw, '/');

//         if ($path === '' || !Storage::disk('public')->exists($path)) {
//             abort(404, 'Fail tidak dijumpai dalam storan.');
//         }

//         return $path;
//     }

//     private function streamFromDisk(string $path, bool $download = false): StreamedResponse
//     {
//         $mime = Storage::disk('public')->mimeType($path) ?: 'application/octet-stream';
//         $name = basename($path);

//         $headers = [
//             'Content-Type'        => $mime,
//             'Content-Disposition' => ($download ? 'attachment' : 'inline') . '; filename="' . $name . '"',
//         ];

//         if (ob_get_level()) {
//             @ob_end_clean();
//         }

//         return new StreamedResponse(function () use ($path) {
//             $stream = Storage::disk('public')->readStream($path);
//             while (!feof($stream)) {
//                 echo fread($stream, 1024 * 1024);
//                 flush();
//             }
//             fclose($stream);
//         }, 200, $headers);
//     }
// }
