<?php

namespace App\Http\Controllers\TukarZon;

use App\Http\Controllers\Controller;
use App\Models\TukarZon\LicensePrintLog;
use App\Models\TukarZon\PemohonProfile;
use App\Models\TukarZon\Permohonan;
use App\Models\TukarZon\PermohonanDocument;
use App\Models\TukarZon\PermohonanRayuan;
use App\Models\TukarZon\PermohonanRayuanDocument;
use App\Models\TukarZon\PermohonanReceipt;
use App\Models\TukarZon\PermohonanReceiptItem;
use App\Models\TukarZon\PermohonanStatusHistory;
use App\Models\TukarZon\Vessel;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use function array_key_exists;
use function in_array;

class PermohonanController extends Controller
{
    /**
     * Application statuses that mean the process has fully concluded and should not block a new submission.
     */
    private const NON_BLOCKING_STATUSES = [
        'Permohonan Diluluskan',
        'Kelulusan - Rekod SSD',
        'Kelulusan - Resit Bayaran',
        'Permohonan Tidak Diluluskan PK(SPT)',
        'Permohonan Tidak Disokong PPW',
        'Permohonan Tidak Disokong FA(N)',
        'Permohonan Tidak Disokong PPN/JPLS',
        'Permohonan Tidak Disokong KCL/KCLD/KCT',
    ];

    /**
     * Display the Permohonan list for Pemohon.
     */
    public function index(): View
    {
        $user = Auth::user();
        $userId = $user?->getKey();

        $applications = Permohonan::with(['vessel', 'pemohonProfile', 'latestRayuan'])
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->whereNotNull('reference_no')
            ->orderBy('application_date', 'asc')
            ->get();

        return view('tukar_zon.permohonan.index', [
            'applications' => $applications,
            'hasActivePermohonan' => $this->checkForBlockingPermohonan($userId),
        ]);
    }

    public function show(Permohonan $permohonan): View
    {
        $permohonan->load([
            'documents',
            'rayuans.documents',
            'vessel',
            'pemohonProfile',
            'user',
            'statusHistories' => fn ($query) => $query->orderBy('happened_at'),
        ]);

        $latestRayuan = $permohonan->rayuans()
            ->with('documents')
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at')
            ->first();

        $activeRayuan = $permohonan->rayuans()
            ->whereIn('status', ['Submitted', 'In Review'])
            ->latest('submitted_at')
            ->latest()
            ->first();
        $hasActiveRayuan = $activeRayuan !== null;

        $lockedStatuses = array_merge(
            ['Permohonan Diterima', 'Permohonan Dihantar'],
            self::NON_BLOCKING_STATUSES
        );

        $showDecisionTab = in_array($permohonan->status, self::NON_BLOCKING_STATUSES, true);
        $activeTab = session('active_tab');
        if (empty($activeTab)) {
            $activeTab = $showDecisionTab ? '#keputusan' : '#butiran';
        }

        $incompleteFields = session('incomplete_fields', []);
        $showIncompleteModal = session('show_incomplete_modal', false);
        return view('tukar_zon.permohonan.show', [
            'permohonan' => $permohonan,
            'documents' => $permohonan->documents()->latest()->get(),
            'canEdit' => ! $hasActiveRayuan && ! in_array($permohonan->status, $lockedStatuses, true),
            'activeTab' => $activeTab,
            'incompleteFields' => $incompleteFields,
            'showIncompleteModal' => $showIncompleteModal,
            'showDecisionTab' => $showDecisionTab,
            'decisionMeta' => $showDecisionTab ? $this->buildDecisionMeta($permohonan) : null,
            'latestRayuan' => $latestRayuan,
            'rayuanDocuments' => $latestRayuan?->documents ?? collect(),
            'canSubmitRayuan' => $permohonan->status === 'Permohonan Tidak Diluluskan PK(SPT)' && ! $hasActiveRayuan,
            'hasActiveRayuan' => $hasActiveRayuan,
        ]);
    }

    /**
     * Store a newly created Permohonan initiated by the Pemohon.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user() ?? Auth::user();
        $userId = $user?->getKey();

        $hasBlockingPermohonan = $this->checkForBlockingPermohonan($userId);

        if ($hasBlockingPermohonan) {
            return redirect()->route('tukar_zon.permohonan.index')->with('show_active_permohonan_modal', true);
        }

        $vessel = Vessel::query()
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->orderBy('id')
            ->first();

        if (! $vessel) {
            return redirect()->route('tukar_zon.permohonan.index')->with('show_missing_vessel_modal', true);
        }

        $nextSequence = $this->determineNextSequence();
        $year = now()->format('Y');
        $referenceNo = sprintf('TZ-%s-%03d', $year, $nextSequence);

        Permohonan::create([
            'user_id' => $userId,
            'vessel_id' => $vessel->id,
            'reference_no' => $referenceNo,
            'zone' => $vessel->zone,
            'application_date' => now()->toDateString(),
            'status' => 'Permohonan Belum Dihantar',
        ]);

        return redirect()->route('tukar_zon.permohonan.index')->with('status', 'Permohonan berjaya ditambah.');
    }

    private function checkForBlockingPermohonan(?string $userId): bool
    {
        return Permohonan::whereNotNull('reference_no')
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->where(function ($query) {
                $query->whereNull('status')
                    ->orWhereNotIn('status', self::NON_BLOCKING_STATUSES);
            })
            ->exists();
    }

    public function update(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $lockedStatuses = array_merge(
            ['Permohonan Diterima', 'Permohonan Dihantar'],
            self::NON_BLOCKING_STATUSES
        );

        if (in_array($permohonan->status, $lockedStatuses, true)) {
            return redirect()->route('tukar_zon.permohonan.show', $permohonan);
        }

        $action = $request->input('action');
        $targetTab = $request->input('target_tab', '#butiran');
        $zones = ['A', 'B', 'C'];
        $incompleteFields = [];
        $redirectTab = '#butiran';
        $message = null;
        $currentZone = $permohonan->vessel?->zone;

        switch ($action) {
            case 'save_butiran':
            case 'next_dokumen':
                $requestedZone = $request->input('requested_zone');
                $reasons = trim((string) $request->input('reasons', ''));

                if (! $requestedZone) {
                    $incompleteFields[] = 'Tukar Ke Zon';
                } elseif (! in_array($requestedZone, $zones, true)) {
                    $incompleteFields[] = 'Tukar Ke Zon tidak sah.';
                } elseif ($currentZone !== null && $requestedZone === $currentZone) {
                    $incompleteFields[] = 'Zon dimohon mestilah berbeza daripada zon semasa.';
                }

                if ($reasons === '') {
                    $incompleteFields[] = 'Alasan Penukaran Zon';
                }

                if (! empty($incompleteFields)) {
                    return back()
                        ->withInput()
                        ->with([
                            'show_incomplete_modal' => true,
                            'incomplete_fields' => $incompleteFields,
                            'active_tab' => '#butiran',
                        ]);
                }

                $permohonan->update([
                    'zone_requested' => $requestedZone,
                    'reasons' => $reasons,
                ]);

                if ($action === 'next_dokumen') {
                    $redirectTab = '#dokumen';
                    $message = null;
                } else {
                    $redirectTab = '#butiran';
                    $message = 'Butiran permohonan telah disimpan.';
                }
                break;

            case 'save_documents':
            case 'next_perakuan':
                if ($request->hasFile('supporting_documents')) {
                    foreach ((array) $request->file('supporting_documents') as $file) {
                        if (! $file) {
                            continue;
                        }

                        $storedPath = $file->store('tz/permohonan/'.$permohonan->id, 'public');

                        $permohonan->documents()->create([
                            'original_name' => $file->getClientOriginalName(),
                            'stored_name' => $storedPath,
                            'stored_disk' => 'public',
                            'size' => $file->getSize(),
                            'mime_type' => $file->getClientMimeType(),
                        ]);
                    }
                }

                if ($action === 'next_perakuan' && $permohonan->documents()->count() === 0) {
                    $incompleteFields[] = 'Muat Naik Dokumen Sokongan';
                }

                if (! empty($incompleteFields)) {
                    return back()
                        ->withInput()
                        ->with([
                            'show_incomplete_modal' => true,
                            'incomplete_fields' => $incompleteFields,
                            'active_tab' => '#dokumen',
                        ]);
                }

                $redirectTab = $action === 'next_perakuan' ? '#perakuan' : '#dokumen';
                $message = $request->hasFile('supporting_documents')
                    ? 'Dokumen berjaya dimuat naik.'
                    : ($action === 'save_documents' ? 'Tiada dokumen baharu dimuat naik.' : null);
                break;

            case 'submit':
                $ack = $request->boolean('ack');
                $conditional = $request->boolean('conditional_approval');

                if (! $ack) {
                    $incompleteFields[] = 'Perakuan Pemohon';
                }

                if (! $conditional) {
                    $incompleteFields[] = 'Kelulusan Bersyarat';
                }

                if (! $permohonan->zone_requested || ! $permohonan->reasons) {
                    $incompleteFields[] = 'Butiran Permohonan';
                }

                if ($permohonan->documents()->count() === 0) {
                    $incompleteFields[] = 'Dokumen Sokongan';
                }

                if (! empty($incompleteFields)) {
                    return back()
                        ->withInput()
                        ->with([
                            'show_incomplete_modal' => true,
                            'incomplete_fields' => $incompleteFields,
                            'active_tab' => '#perakuan',
                        ]);
                }

                $permohonan->update([
                    'status' => 'Permohonan Diterima',
                    'submitted_at' => now(),
                ]);

                return redirect()->route('tukar_zon.permohonan.index')->with('status', 'Permohonan berjaya dihantar.');

            default:
                return redirect()->route('tukar_zon.permohonan.show', $permohonan);
        }

        $flash = ['active_tab' => $redirectTab];
        if ($message) {
            $flash['status'] = $message;
        }

        return redirect()->route('tukar_zon.permohonan.show', $permohonan)->with($flash);
    }

    public function keputusan(Permohonan $permohonan): View
    {
        if (! in_array($permohonan->status, self::NON_BLOCKING_STATUSES, true)) {
            abort(404);
        }

        $permohonan->load([
            'vessel',
            'pemohonProfile',
            'statusHistories' => fn ($query) => $query->orderBy('happened_at'),
        ]);

        $decisionMeta = $this->buildDecisionMeta($permohonan);

        return view('tukar_zon.permohonan.keputusan', [
            'permohonan' => $permohonan,
            'vessel' => $permohonan->vessel,
            'profile' => $permohonan->pemohonProfile,
            'decisionMeta' => $decisionMeta,
        ]);
    }

    public function rayuan(Permohonan $permohonan): View
    {
        $this->ensurePemohonOwnsPermohonan($permohonan);

        $activeRayuanExists = $permohonan->rayuans()
            ->whereIn('status', ['Submitted', 'In Review'])
            ->exists();

        if ($permohonan->status !== 'Permohonan Tidak Diluluskan PK(SPT)' || $activeRayuanExists) {
            return redirect()->route('tukar_zon.permohonan.show', $permohonan);
        }

        $latestReview = $permohonan->statusHistories()
            ->where('title', 'Keputusan PK(SPT)')
            ->orderByDesc('happened_at')
            ->first();

        return view('tukar_zon.permohonan.rayuan', [
            'permohonan' => $permohonan,
            'latestReview' => $latestReview,
        ]);
    }

    public function submitRayuan(Request $request, Permohonan $permohonan): RedirectResponse
    {
        $this->ensurePemohonOwnsPermohonan($permohonan);

        $activeRayuanExists = $permohonan->rayuans()
            ->whereIn('status', ['Submitted', 'In Review'])
            ->exists();

        if ($permohonan->status !== 'Permohonan Tidak Diluluskan PK(SPT)' || $activeRayuanExists) {
            return redirect()->route('tukar_zon.permohonan.show', $permohonan);
        }

        $validated = $request->validate([
            'justification' => ['required', 'string', 'max:5000'],
            'file_descriptions.*' => ['nullable', 'string', 'max:255'],
            'lampiran.*' => ['nullable', 'file', 'max:5120', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
        ]);

        $user = $request->user() ?? Auth::user();

        DB::transaction(function () use ($permohonan, $validated, $request, $user) {
            $rayuan = $permohonan->rayuans()->create([
                'user_id' => $user?->getKey(),
                'justification' => Str::upper($validated['justification']),
                'status' => 'Submitted',
                'submitted_at' => Carbon::now(),
            ]);

            $fileDescriptions = (array) $request->input('file_descriptions', []);
            foreach ((array) $request->file('lampiran', []) as $index => $file) {
                if (! $file) {
                    continue;
                }

                $storedPath = $file->store('tz/permohonan/'.$permohonan->id.'/rayuan', 'public');

                $rayuan->documents()->create([
                    'description' => isset($fileDescriptions[$index]) ? Str::upper((string) $fileDescriptions[$index]) : null,
                    'original_name' => $file->getClientOriginalName(),
                    'stored_name' => $storedPath,
                    'stored_disk' => 'public',
                    'size' => $file->getSize(),
                    'mime_type' => $file->getClientMimeType(),
                ]);
            }

            $permohonan->status = 'Semakan Sokongan - PPN/JPLS';
            $permohonan->save();

            PermohonanStatusHistory::create([
                'permohonan_id' => $permohonan->id,
                'title' => 'Rayuan Pemohon',
                'status' => 'Dihantar',
                'ulasan' => Str::upper($validated['justification']),
                'pelaku' => $user?->name,
                'peranan' => 'Pemohon',
                'negeri' => null,
                'pejabat' => null,
                'happened_at' => Carbon::now(),
            ]);
        });

        return redirect()
            ->route('tukar_zon.permohonan.index')
            ->with('status', 'Rayuan berjaya dihantar.');
    }

    public function showRayuanDocument(Permohonan $permohonan, PermohonanRayuanDocument $document)
    {
        if ($document->rayuan?->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        $disk = $document->stored_disk ?: 'public';
        $path = $document->stored_name;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $mimeType = $document->mime_type ?: Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';

        return Storage::disk($disk)->response($path, $document->original_name, [
            'Content-Type' => $mimeType,
        ]);
    }

    public function downloadRayuanDocument(Permohonan $permohonan, PermohonanRayuanDocument $document)
    {
        if ($document->rayuan?->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        $disk = $document->stored_disk ?: 'public';
        $path = $document->stored_name;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        return Storage::disk($disk)->download($path, $document->original_name);
    }

    private function buildDecisionMeta(Permohonan $permohonan): array
    {
        $latestDecisionHistory = $permohonan->statusHistories
            ? $permohonan->statusHistories
                ->filter(function ($history) {
                    $status = $history->status ?? '';
                    $title = $history->title ?? '';

                    return Str::contains($status, ['Diluluskan', 'Tidak'], true)
                        || Str::contains($title, ['SSD', 'RESIT', 'PK(SPT)'], true);
                })
                ->sortByDesc(fn ($history) => $history->happened_at ?? $history->updated_at ?? $history->created_at)
                ->first()
            : null;

        $status = $permohonan->status ?? '';
        $approvedStatuses = ['Permohonan Diluluskan', 'Kelulusan - Rekod SSD', 'Kelulusan - Resit Bayaran'];
        $isApproved = in_array($status, $approvedStatuses, true);

        return [
            'status' => $status,
            'label' => $this->formatDecisionLabel($status),
            'badge_class' => $isApproved ? 'badge-success-custom' : 'badge-danger-custom',
            'tone' => $isApproved ? 'success' : 'danger',
            'decision_date' => $latestDecisionHistory?->happened_at ?? $permohonan->updated_at,
            'officer' => $latestDecisionHistory?->pelaku,
            'role' => $latestDecisionHistory?->peranan,
            'remarks' => $latestDecisionHistory?->ulasan,
            'history' => $latestDecisionHistory,
        ];
    }

    private function formatDecisionLabel(?string $status): string
    {
        if (! $status) {
            return 'Status Tidak Diketahui';
        }

        if ($status === 'Permohonan Diluluskan') {
            return 'Permohonan Diluluskan';
        }

        if (in_array($status, ['Kelulusan - Rekod SSD', 'Kelulusan - Resit Bayaran'], true)) {
            return 'Permohonan Diluluskan';
        }

        if (Str::contains($status, 'Tidak Diluluskan', true)) {
            return 'Permohonan Tidak Lulus';
        }

        if (Str::contains($status, 'Tidak Disokong', true)) {
            return $status;
        }

        return $status;
    }

    public function showDocument(Permohonan $permohonan, PermohonanDocument $document)
    {
        if ($document->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        $disk = $document->stored_disk ?: 'public';
        $path = $document->stored_name;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        $mimeType = $document->mime_type ?: Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';

        return Storage::disk($disk)->response($path, $document->original_name, [
            'Content-Type' => $mimeType,
        ]);
    }

    public function downloadDocument(Permohonan $permohonan, PermohonanDocument $document)
    {
        if ($document->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        $disk = $document->stored_disk ?: 'public';
        $path = $document->stored_name;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        return Storage::disk($disk)->download($path, $document->original_name);
    }

    public function destroyDocument(Permohonan $permohonan, PermohonanDocument $document): RedirectResponse
    {
        if ($document->permohonan_id !== $permohonan->id) {
            abort(404);
        }

        if (in_array($permohonan->status, ['Permohonan Diterima', 'Permohonan Dihantar'], true)) {
            return redirect()->route('tukar_zon.permohonan.show', $permohonan);
        }

        Storage::disk($document->stored_disk)->delete($document->stored_name);
        $document->delete();

        return redirect()->route('tukar_zon.permohonan.show', $permohonan)
            ->with([
                'active_tab' => '#dokumen',
                'status' => 'Dokumen berjaya dipadam.',
            ]);
    }

    private function determineNextSequence(): int
    {
        $latest = Permohonan::whereNotNull('reference_no')
            ->orderByDesc('application_date')
            ->orderByDesc('reference_no')
            ->first();

        if (! $latest) {
            return 1;
        }

        if (preg_match('/TZ-\d{4}-(\d{3})$/', $latest->reference_no, $matches)) {
            return (int) $matches[1] + 1;
        }

        return Permohonan::whereNotNull('reference_no')->count() + 1;
    }

    private function ensurePemohonOwnsPermohonan(Permohonan $permohonan): void
    {
        $user = Auth::user();
        $userId = $user?->getKey();

        if (! $userId || (string) $permohonan->user_id !== (string) $userId) {
            abort(403);
        }
    }
}

