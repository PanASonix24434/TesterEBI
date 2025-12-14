<?php
namespace App\Http\Controllers\PP_PPV_08_B\B;

use App\Http\Controllers\Controller;
use App\Models\CodeMaster;
use App\Models\darat_application;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\HttpFoundation\StreamedResponse;


use App\Models\PP_PPV_08_B\Ppv04b;
use App\Models\PP_PPV_08_B\ppv04b_supporting_doc;
use App\Models\PP_PPV_08_B\ppv04b_supporting_doc_attachment;
use App\Models\PP_PPV_08_B\ppv04b_check_document;


class SemakanDokumenController extends Controller
{
    protected $applicationType = 'PP-PPV-04-B';

    protected $negativeFeedback = [];

    protected $positiveFeedback = [];

    protected $appealFeedback = [];

    // public function index()
    // {
    //     $user     = Auth::user();
    //     $roleName = $user->roles()->pluck('name')->first();

    //     $positiveFeedback = $this->positiveFeedback;
    //     $negativeFeedback = $this->negativeFeedback;
    //     $statusCodes      = array_merge($positiveFeedback, $negativeFeedback);

    //     $statusIds = CodeMaster::where('type', 'application_status')
    //         ->whereIn('code', $statusCodes)
    //         ->pluck('id');

    //     $applications = darat_application::with(['applicationType', 'applicationStatus', 'user', 'fetchPin'])
    //         ->whereIn('application_status_id', $statusIds)
    //         ->whereHas('applicationType', function ($query) {
    //             $query->where('code', $this->applicationType);
    //         })
    //         ->whereHas('user', function ($query) {
    //             $query->where('entity_id', auth()->user()->entity_id);
    //         })
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     $segment1       = request()->segment(1);
    //     $segment2       = request()->segment(2);
    //     $currentUrlPath = '/' . $segment1 . '/' . $segment2;

    //     $applicationType = CodeMaster::getApplicationTypeByCode($this->applicationType);

    //     $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

    //     return view('app.application.PP_PPV_08_B.B.Pegawai.SemakanDokumen.index', compact(
    //         'applications',
    //         'positiveFeedback',
    //         'negativeFeedback',
    //         'applicationType',
    //         'moduleName',
    //         'roleName',

    //     ));
    // }
    public function index()
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        // Resolve the two CodeMaster IDs we must match
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        $status201 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '201') // "Permohonan Diterima"
            ->firstOrFail();

        // Only read rows from Ppv04b that match both IDs
        $applications = Ppv04b::with(['applicationType', 'applicationStatus', 'vessel', 'user'])
            ->where('application_type_cm_id', $applicationType->id)
            ->where('application_status_cm_id', $status201->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Module title lookup (keeps your existing UI header behavior)
        $segment1 = request()->segment(1);
        $segment2 = request()->segment(2);
        $currentUrlPath = '/' . $segment1 . '/' . $segment2;
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        // Reuse your arrays (empty for now)
        $positiveFeedback = $this->positiveFeedback;
        $negativeFeedback = $this->negativeFeedback;

        return view('app.application.PP_PPV_08_B.B.Pegawai.SemakanDokumen.index', compact(
            'applications',
            'positiveFeedback',
            'negativeFeedback',
            'applicationType',
            'moduleName',
            'roleName',
        ));
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $roleName = $user->roles()->pluck('name')->first();

        $applicationTypeCode = $this->applicationType;
        $applicationType = CodeMaster::getApplicationTypeByCode($applicationTypeCode);
        $applicationTypeId = CodeMaster::where('code', $applicationTypeCode)->value('id');

        $currentUrlPath = '/' . request()->segment(1) . '/' . request()->segment(2);
        $moduleName = DB::table('modules')->where('url', $currentUrlPath)->first();

        $applicationId = $request->query('id');
        $application = $applicationId ? Ppv04b::findOrFail($applicationId) : null;

        return view('app.application.PP_PPV_08_B.B.Pegawai.SemakanDokumen.create', compact(
            'user',
            'roleName',
            'applicationType',
            'applicationTypeId',
            'moduleName',
            'application',

        ));
    }

    //store

    // public function store(Request $request)
//     {
//         // 1) Validate input
//         $data = $request->validate([
//             'ppv04b_id'   => 'required|uuid|exists:ppv04bs,id',
//             'review_flag' => 'required|in:0,1',   // radio
//             'remarks'     => 'required|string|max:2000',
//         ]);

    //         $userId   = (string) Auth::user()->getAuthIdentifier();
//         $ppv04bId = (string) $data['ppv04b_id'];

    //         // 2) Resolve the “next” status (ppv08b-TT:202 FAD Semakan Dokumen)
//         $status202 = CodeMaster::where('type', 'ppv08b-TT')
//             ->where('code', '202')
//             ->firstOrFail();

    //         // (optional) ensure application type is PP-PPV-04-B
//         $applicationType = CodeMaster::where('type', 'application_type')
//             ->where('code', 'PP-PPV-04-B')
//             ->firstOrFail();

    //         // 3) Do everything atomically
//         DB::transaction(function () use ($data, $userId, $status202, $applicationType, $ppv04bId) {
//             // a) Ensure app exists
//             $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

    //             // b) Upsert FAD review row
//             $creatorId = $app->wasRecentlyCreated
//                 ? $userId
//                 : (string) ($app->created_by ?? $userId);

    //             ppv04b_check_document::updateOrCreate(
//                 ['ppv04b_id' => (string) $app->getKey()],
//                 [
//                     'review_flag'     => (bool) ((int) $data['review_flag']),
//                     'remarks'         => $data['remarks'],
//                     'fad_reviewer_id' => $userId,
//                     'fad_reviewed_at' => now(),
//                     'created_by'      => $creatorId,
//                     'updated_by'      => $userId,
//                 ]
//             );

    //             // c) Update application status to 202 (FAD Semakan Dokumen)
//             $app->application_type_cm_id    = $applicationType->id;
//             $app->application_status_cm_id  = $status202->id;
//             $app->status                    = Ppv04b::STATUS_PENDING; // keep as pending while in review
//             $app->updated_by                = $userId;
//             $app->save();
//         });

    //         // 4) Done
//         return redirect()
//             ->route('PP-PPV-04-B.SemakanDokumen.index')
//             ->with('success', 'Semakan dokumen  berjaya disimpan.');
//     }


    public function store(Request $request)
    {
        // 1) Validate input
        $data = $request->validate([
            'ppv04b_id' => 'required|uuid|exists:ppv04bs,id',
            'review_flag' => 'required|in:0,1',   // radio: 1=positif, 0=negatif
            'remarks' => 'required|string|max:2000',
        ]);

        $userId = (string) Auth::user()->getAuthIdentifier();
        $ppv04bId = (string) $data['ppv04b_id'];

        // 2) Resolve next statuses
        // Positif flow → 202 (FAD Semakan Dokumen)
        $status202 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '202')
            ->firstOrFail();

        // Negatif flow → 239 (Pemohon Lengkapkan Semula (1))
        // Ensure it exists (safe if already seeded)
        CodeMaster::seed('ppv08b-TT', '239', 'Pemohon Lengkapkan Semula (1)', 'Pemohon perlu lengkapkan semula maklumat', 239);
        $status239 = CodeMaster::where('type', 'ppv08b-TT')
            ->where('code', '239')
            ->firstOrFail();

        // (optional) ensure application type is PP-PPV-04-B
        $applicationType = CodeMaster::where('type', 'application_type')
            ->where('code', 'PP-PPV-04-B')
            ->firstOrFail();

        // Choose next status based on review_flag (1=positif → 202, 0=negatif → 239)
        $nextStatus = ((int) $data['review_flag'] === 1) ? $status202 : $status239;

        // 3) Do everything atomically
        DB::transaction(function () use ($data, $userId, $nextStatus, $applicationType, $ppv04bId) {
            // a) Ensure app exists
            $app = Ppv04b::lockForUpdate()->findOrFail($ppv04bId);

            // b) Upsert FAD review row
            $creatorId = $app->wasRecentlyCreated
                ? $userId
                : (string) ($app->created_by ?? $userId);

            ppv04b_check_document::updateOrCreate(
                ['ppv04b_id' => (string) $app->getKey()],
                [
                    'review_flag' => (bool) ((int) $data['review_flag']),
                    'remarks' => $data['remarks'],
                    'fad_reviewer_id' => $userId,
                    'fad_reviewed_at' => now(),
                    'created_by' => $creatorId,
                    'updated_by' => $userId,
                ]
            );

            // c) Update application status accordingly
            $app->application_type_cm_id = $applicationType->id;
            $app->application_status_cm_id = $nextStatus->id; // 202 (positif) OR 239 (negatif)
            $app->status = Ppv04b::STATUS_PENDING; // keep pending while in this stage
            $app->updated_by = $userId;
            $app->save();
        });

        // 4) Done
        return redirect()
            ->route('PP-PPV-04-B.SemakanDokumen.index')
            ->with('success', 'Semakan dokumen berjaya disimpan.');
    }


    /**
     * Stream a supporting document (inline or download) using a signed, encrypted path.
     */
    public function streamDocument(Request $request, string $encoded)
    {
        try {
            $relativePath = Crypt::decryptString($encoded);
        } catch (\Throwable $exception) {
            abort(404);
        }

        if (!Str::startsWith($relativePath, 'ppv04b/')) {
            abort(403);
        }

        $disk = Storage::disk('public');

        if (!$disk->exists($relativePath)) {
            abort(404);
        }

        $filename = basename($relativePath);
        $download = $request->boolean('download');

        $stream = $disk->readStream($relativePath);
        $fileSize = $disk->size($relativePath);

        if ($stream === false) {
            abort(500, 'Tidak dapat membaca dokumen.');
        }

        $mimeType = $disk->mimeType($relativePath) ?? 'application/octet-stream';
        $dispositionType = $download
            ? ResponseHeaderBag::DISPOSITION_ATTACHMENT
            : ResponseHeaderBag::DISPOSITION_INLINE;

        return new StreamedResponse(function () use ($stream) {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => $fileSize,
            'Content-Disposition' => (new ResponseHeaderBag())->makeDisposition($dispositionType, $filename),
        ]);
    }

}
