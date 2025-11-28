<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\ApplicationReceipt;
use App\Models\Inspection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\MimeTypes;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Models\ApplicationLicense;
use App\Models\LandingBase;
use App\Models\Helper;
use Carbon\Carbon;

class PublicController extends Controller
{

    /**
     * Download the PKN PDF file (static asset).
     */
    public function downloadPKN()
    {
        $file = storage_path('app/public/documents/PKN.pdf');

        if (!file_exists($file)) {
            abort(404, 'File not found.');
        }

        return Response::download($file, 'PKN.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function viewDocument(ApplicationDocument $document)
    {
        abort_unless(
            $document->path && Storage::disk('public')->exists($document->path),
            404,
            'File not found.'
        );

        // Ensure clean output buffer before streaming
        if (ob_get_level()) {
            ob_end_clean();
        }

        $disk = Storage::disk('public');
        $mime = $disk->mimeType($document->path) ?? 'application/octet-stream';
        $size = $disk->size($document->path);

        // Filename with extension (so browsers handle it correctly)
        $filename = $document->name ?: basename($document->path);
        if (!Str::of($filename)->contains('.')) {
            $ext = pathinfo($document->path, PATHINFO_EXTENSION)
                ?: (MimeTypes::getDefault()->getExtensions($mime)[0] ?? null);
            if ($ext) {
                $filename .= '.' . $ext;
            }
        }

        return response()->stream(function () use ($disk, $document) {
            $stream = $disk->readStream($document->path);
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mime,
            'Content-Length' => $size,
            'Content-Disposition' => 'inline; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
            'Pragma' => 'public',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadDocument(ApplicationDocument $document)
    {
        abort_unless(
            $document->path && Storage::disk('public')->exists($document->path),
            404,
            'File not found.'
        );

        if (ob_get_level()) {
            ob_end_clean();
        }

        $disk = Storage::disk('public');
        $mime = $disk->mimeType($document->path) ?? 'application/octet-stream';

        $filename = $document->name ?: basename($document->path);
        if (!Str::of($filename)->contains('.')) {
            $ext = pathinfo($document->path, PATHINFO_EXTENSION)
                ?: (MimeTypes::getDefault()->getExtensions($mime)[0] ?? null);
            if ($ext) {
                $filename .= '.' . $ext;
            }
        }

        return response()->streamDownload(function () use ($disk, $document) {
            $stream = $disk->readStream($document->path);
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, $filename, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function veiwReceipt(ApplicationReceipt $receipt)
    {
        abort_unless(
            $receipt->attachment_path && Storage::disk('public')->exists($receipt->attachment_path),
            404,
            'File not found.'
        );

        // Ensure clean output buffer before streaming
        if (ob_get_level()) {
            ob_end_clean();
        }

        $disk = Storage::disk('public');
        $mime = $disk->mimeType($receipt->attachment_path) ?? 'application/octet-stream';
        $size = $disk->size($receipt->attachment_path);

        // Filename with extension (so browsers handle it correctly)
        $filename = $receipt->name ?: basename($receipt->attachment_path);
        if (!Str::of($filename)->contains('.')) {
            $ext = pathinfo($receipt->attachment_path, PATHINFO_EXTENSION)
                ?: (MimeTypes::getDefault()->getExtensions($mime)[0] ?? null);
            if ($ext) {
                $filename .= '.' . $ext;
            }
        }

        return response()->stream(function () use ($disk, $receipt) {
            $stream = $disk->readStream($receipt->attachment_path);
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mime,
            'Content-Length' => $size,
            'Content-Disposition' => 'inline; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename),
            'Cache-Control' => 'private, max-age=0, must-revalidate',
            'Pragma' => 'public',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // GET /verify/application/pin?app=<uuid or reference_no>&pin=123456
    public function verifyApplicationPin(Request $request)
    {
        $data = $request->validate([
            'app' => ['required', 'string'],                 // uuid or reference_no
            'pin' => ['required', 'string', 'min:4', 'max:12'],
        ]);

        // Resolve the application by UUID first; if not found, fall back to reference_no
        $application = Application::query()
            ->where('id', $data['app'])
            ->orWhere('reference_no', $data['app'])
            ->first();

        if (!$application || !$application->pin) {
            return response()->json(['ok' => false, 'message' => 'PIN tidak wujud.'], 422);
        }

        $pin = $application->pin;

        // Expiry check
        if ($pin->expires_at && now()->greaterThan($pin->expires_at)) {
            return response()->json(['ok' => false, 'message' => 'PIN telah tamat tempoh.'], 422);
        }

        // Verify (GET variant: do NOT increment attempts to keep it idempotent/cachable-safe)
        if (Hash::check($data['pin'], $pin->pin_hash)) {
            // Optionally reset attempts without changing semantics
            if ((int) $pin->attempts !== 0) {
                $pin->update(['attempts' => 0]);
            }
            return response()->json(['ok' => true], 200);
        }

        return response()->json(['ok' => false, 'message' => 'PIN tidak sah.'], 422);
    }

    public function printLicense(Request $request)
    {
        $recordType = 'license';
        $applicationId = $request->query('application_id');

        // Load with relations in one query
        $application = Application::with(['vessel', 'user.profileUser', 'license'])->findOrFail($applicationId);
        $vessel = $application->vessel;
        $user = $application->user;
        $profileUser = $user?->profileUser;

        $latestInspection = Inspection::with([
            'lpiInspections',
            'lpiInspections.vesselDetail',
            'lpiInspections.engineDetail',
        ])->where('vessel_id', $vessel->id)->latest()->first();

        // 1–1 row keyed by application_id
        $license = ApplicationLicense::firstOrNew(['application_id' => $applicationId]);

        // Only generate once (if not already set)
        if (empty($license->license_no)) {
            $license->record_type = $recordType;
            $license->assignLicenseNumber($recordType);                    // uses your trait
            $license->issued_at = now();
            $license->expires_at = now()->addMonthsNoOverflow(6); // safer across month lengths
            $license->status = 'active';
            $license->save();
        } else {
            // Optional: update non-number fields without touching license_no
            $license->expires_at = Carbon::parse($license->issued_at)->addMonthsNoOverflow(6);
            $license->save();
        }

        $mainEquipment = $latestInspection->lpiInspections->equipmentDetail->main_equipment_id;

        $additionalEquipment = $latestInspection->lpiInspections->equipmentDetail->additional_equipment_id;

        $mainLandingBaseId = $vessel->main_landing_base_id;

        $addtionalLandingBaseId = $vessel->addtional_landing_base_id;

        $application->setRelation('license', $license);

        return view('app.doc.license', compact(
            'application',
            'user',
            'profileUser',
            'vessel',
            'latestInspection',
            'license',
            'mainEquipment',
            'additionalEquipment',
            'mainLandingBaseId',
            'addtionalLandingBaseId'
        ));
    }

    public function printAtf()
    {

        return view('app.doc.atf', []);
    }

    public function createDoc(Request $request)
    {
        // Validate (required + size only)
        $data = $request->validate([
            'file_description' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'max:10240'], // 10MB
            'application_id' => ['nullable', 'uuid'],
        ], [
            'file_description.required' => 'Keterangan dokumen diperlukan.',
            'file_description.max' => 'Keterangan dokumen melebihi 255 aksara.',
            'file.required' => 'Fail dokumen diperlukan.',
            'file.max' => 'Saiz fail melebihi 10MB.',
        ]);

        $file = $request->file('file');

        // Storage targets
        $disk = 'public';
        $dir = 'documents';

        // Build a safe unique filename
        $original = $file->getClientOriginalName();
        $nameOnly = pathinfo($original, PATHINFO_FILENAME);
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $base = Str::slug($nameOnly) ?: 'document';               // "ga-draft-v1"
        $filename = sprintf(
            '%s_%s_%s.%s',
            $base,
            now()->format('Ymd_His'),
            Str::random(6),
            $ext
        );

        $storedPath = $file->storeAs($dir, $filename, $disk);

        // Persist minimal record
        ApplicationDocument::create([
            'application_id' => $data['application_id'] ?? null,
            'name' => $data['file_description'],
            'path' => $storedPath,

        ]);

        return back()->with('success', 'Dokumen berjaya dimuat naik.');
    }
}
