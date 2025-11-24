@php
    use App\Models\ppv04b_supporting_doc;
    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\Crypt;
    use Illuminate\Support\Facades\URL;

    $application = $application ?? $row ?? null;
    $ppv04b      = $ppv04b ?? ($application?->ppv04b ?? $application ?? null);
    $ppv04bId    = null;
    $userId      = null;

    if (is_object($ppv04b) && isset($ppv04b->id)) {
        $ppv04bId = $ppv04b->id;
        $userId   = $ppv04b->user_id ?? null;
    } elseif (is_array($ppv04b) && isset($ppv04b['id'])) {
        $ppv04bId = $ppv04b['id'];
        $userId   = $ppv04b['user_id'] ?? null;
    } elseif (is_object($application)) {
        $userId = $application->user_id ?? null;
    } elseif (is_array($application)) {
        $userId = $application['user_id'] ?? null;
    }

    $supporting      = null;
    $supportingQuery = null;

    if ($ppv04bId) {
        $supportingQuery = App\Models\PP_PPV_04_B\ppv04b_supporting_doc::with('attachments')
            ->where('ppv04b_id', $ppv04bId);
    } elseif ($userId) {
        $supportingQuery = App\Models\PP_PPV_04_B\ppv04b_supporting_doc::with('attachments')
            ->where('user_id', $userId);
    }

    if ($supportingQuery) {
        $supporting = $supportingQuery
            ->orderByDesc('submitted_at')
            ->orderByDesc('created_at')
            ->first();
    }

    $documents = [];

    if ($supporting) {
        $submittedAt = $supporting->submitted_at ? $supporting->submitted_at->format('d/m/Y h:i A') : null;

        $documents = [
            [
                'label'        => 'Geran Vesel',
                'filename'     => $supporting->geran_vesel,
                'storage_path' => $supporting->geran_vesel ? $supporting->storageBaseDir() . '/' . $supporting->geran_vesel : null,
                'url'          => $supporting->geran_vesel_url,
                'uploaded_at'  => $submittedAt,
            ],
            [
                'label'        => 'Lesen Vesel',
                'filename'     => $supporting->lesen_vesel,
                'storage_path' => $supporting->lesen_vesel ? $supporting->storageBaseDir() . '/' . $supporting->lesen_vesel : null,
                'url'          => $supporting->lesen_vesel_url,
                'uploaded_at'  => $submittedAt,
            ],
            [
                'label'        => 'Dokumen Pembatalan Lesen',
                'filename'     => $supporting->dokumen_pembatalan_lesen,
                'storage_path' => $supporting->dokumen_pembatalan_lesen ? $supporting->storageBaseDir() . '/' . $supporting->dokumen_pembatalan_lesen : null,
                'url'          => $supporting->dokumen_pembatalan_lesen_url,
                'uploaded_at'  => $submittedAt,
            ],
            [
                'label'        => 'Surat Jual Beli / Akuan Sumpah',
                'filename'     => $supporting->surat_jual_beli_lesen_enjin,
                'storage_path' => $supporting->surat_jual_beli_lesen_enjin ? $supporting->storageBaseDir() . '/' . $supporting->surat_jual_beli_lesen_enjin : null,
                'url'          => $supporting->surat_jual_beli_lesen_enjin_url,
                'uploaded_at'  => $submittedAt,
            ],
        ];

        foreach ($supporting->attachments as $attachment) {
            $documents[] = [
                'label'        => $attachment->description ?: 'Lampiran Tambahan',
                'filename'     => $attachment->filename,
                'storage_path' => $attachment->filename ? $attachment->storageDir() . '/' . $attachment->filename : null,
                'url'          => $attachment->url,
                'uploaded_at'  => $attachment->created_at ? $attachment->created_at->format('d/m/Y h:i A') : null,
            ];
        }
    }
@endphp

<!-- Maklumat Dokumen -->
<h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
<small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
<hr>

<div class="rounded border p-1">
    <table class="table-borderless table">
        <thead class="table-primary">
            <tr>
                <th scope="col">Bil.</th>
                <th scope="col">Jenis Dokumen</th>
                <th scope="col">Nama Fail</th>
                <th scope="col">Tarikh Muat Naik</th>
                <th scope="col">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $index => $doc)
                @php
                    $fileUrl        = $doc['url'] ?? null;
                    $storagePath    = $doc['storage_path'] ?? null;
                    $filename       = $doc['filename'] ?? '';
                    $loweredName    = Str::of($filename)->lower();
                    $isImageFile    = $loweredName->endsWith(['.jpg', '.jpeg', '.png', '.gif', '.webp', '.bmp']);
                    $isPdfFile      = $loweredName->endsWith('.pdf');
                    $documentTitle  = $doc['filename'] ?: $doc['label'];
                    $encodedPath    = $storagePath ? Crypt::encryptString($storagePath) : null;
                    $previewUrl     = $encodedPath ? URL::temporarySignedRoute('PP-PPV-04-B.SemakanDokumen.document', now()->addMinutes(10), ['encoded' => $encodedPath, 'download' => 0]) : $fileUrl;
                    $downloadUrl    = $encodedPath ? URL::temporarySignedRoute('PP-PPV-04-B.SemakanDokumen.document', now()->addMinutes(10), ['encoded' => $encodedPath, 'download' => 1]) : $fileUrl;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $doc['label'] }}</td>
                    <td>
                        @if (! empty($doc['filename']))
                            {{ $doc['filename'] }}
                        @else
                            <span class="text-muted">-</span>
                        @endif

                        </td>
                    <td>{{ $doc['uploaded_at'] ?? '-' }}</td>
                    <td>
                        @if ($previewUrl)
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#documentPreviewModal"
                                data-url="{{ $previewUrl }}"
                                data-title="{{ $documentTitle }}"
                                data-is-image="{{ $isImageFile ? '1' : '0' }}"
                                data-is-pdf="{{ $isPdfFile ? '1' : '0' }}"
                            >                                <i class="fa fa-search"></i> Lihat
                            </button>
                            @if ($downloadUrl)
                                <a href="{{ $downloadUrl }}" class="btn btn-secondary btn-sm ms-1" download>
                                    <i class="fa fa-download"></i> Muat Turun
                                </a>
                            @endif
                        @else
                            <span class="text-muted">Tiada fail</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tiada dokumen dimuat naik.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="modal fade" id="documentPreviewModal" tabindex="-1" aria-labelledby="documentPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="documentPreviewModalLabel">Pratonton Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="documentPreviewContainer" class="text-center py-3">
                    <p class="text-muted mb-0">Dokumen sedang dimuatkan...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var previewModal = document.getElementById('documentPreviewModal');
            if (!previewModal) {
                return;
            }

            previewModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                if (!button) {
                    return;
                }

                var url = button.getAttribute('data-url');
                var title = button.getAttribute('data-title') || 'Dokumen';
                var isImage = button.getAttribute('data-is-image') === '1';
                var isPdf = button.getAttribute('data-is-pdf') === '1';
                var container = previewModal.querySelector('#documentPreviewContainer');
                var titleElement = previewModal.querySelector('#documentPreviewModalLabel');

                if (titleElement) {
                    titleElement.textContent = 'Pratonton: ' + title;
                }

                if (!container) {
                    return;
                }

                if (!url) {
                    container.innerHTML = '<p class="text-muted mb-0">Dokumen tidak dijumpai.</p>';
                    return;
                }

                if (isImage) {
                    container.innerHTML = '<img src="' + url + '" alt="' + title + '" class="img-fluid rounded shadow">';
                    return;
                }

                if (isPdf) {
                    container.innerHTML = '<iframe src="' + url + '" class="w-100 border rounded" style="min-height: 70vh;" title="' + title + '"></iframe>';
                    return;
                }

                container.innerHTML = '<div class="alert alert-info" role="alert">' +
                    'Dokumen ini tidak dapat dipratonton. ' +
                    '<a href="' + url + '" target="_blank" rel="noopener">Buka dalam tab baharu</a> untuk melihatnya.' +
                '</div>';
            });

            previewModal.addEventListener('hidden.bs.modal', function () {
                var container = previewModal.querySelector('#documentPreviewContainer');
                if (container) {
                    container.innerHTML = '<p class="text-muted mb-0">Dokumen sedang dimuatkan...</p>';
                }
                var titleElement = previewModal.querySelector('#documentPreviewModalLabel');
                if (titleElement) {
                    titleElement.textContent = 'Pratonton Dokumen';
                }
            });
        });
    </script>
@endpush









{{-- <!-- Maklumat Dokumen -->
<h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
<small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
<hr>

<div class="rounded border p-1">
    <table class="table-borderless table">
        <thead class="table-primary">
            <tr>
                <th scope="col">Bil.</th>
                <th scope="col">Jenis Dokumen</th>
                <th scope="col">Nama Fail</th>
                <th scope="col">Tarikh Muat Naik</th>
                <th scope="col">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Geran Vesel</td>
                <td>geran_vesel.pdf</td>
                <td>10 Sept 2025</td>
                <td>
                    <button class="btn btn-primary btn-sm ms-1" title="Lihat" onclick="window.open('/documents/ic_ali.pdf', '_blank')">
                        <i class="fa fa-search"></i> Lihat
                    </button>
                    <button class="btn btn-secondary btn-sm ms-1" title="Muat Turun">
                        <i class="fa fa-download"></i> Muat Turun
                    </button>
                </td>
            </tr>
            <tr>
                <td>2</td>
                <td>Surat Kelulusan Pembatalan Lesen</td>
                <td>kelulusan_pembatalan.pdf</td>
                <td>12 Sept 2025</td>
                <td>
                    <button class="btn btn-primary btn-sm ms-1" title="Lihat" onclick="window.open('/documents/lesen_nelayan.pdf', '_blank')">
                        <i class="fa fa-search"></i> Lihat
                    </button>

                    <button class="btn btn-secondary btn-sm ms-1" title="Muat Turun">
                        <i class="fa fa-download"></i> Muat Turun
                    </button>

                </td>
            </tr>
            <tr>
                <td>3</td>
                <td>Surat Jual Beli / Akuan Sumpah</td>
                <td>surat_jualbeli.pdf</td>
                <td>11 Sept 2025</td>
                <td>
                    <button class="btn btn-primary btn-sm ms-1" title="Lihat" onclick="window.open('/documents/vesel_sijil.pdf', '_blank')">
                        <i class="fa fa-search"></i> Lihat
                    </button>
                    <button class="btn btn-secondary btn-sm ms-1" title="Muat Turun">
                        <i class="fa fa-download"></i> Muat Turun
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div> --}}
