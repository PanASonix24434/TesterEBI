@php
    $isRayuanFlow = $isRayuanFlow ?? false;
    $rayuan = $rayuan ?? null;
    $documents = $documents ?? collect();
    $rayuanDocuments = $rayuanDocuments ?? collect();

    $isUsingRayuanDocuments = $isRayuanFlow && $rayuan;
    $documentList = $isUsingRayuanDocuments ? $rayuanDocuments : $documents;
    $emptyMessage = $isUsingRayuanDocuments
        ? 'Tiada dokumen rayuan dimuat naik.'
        : 'Tiada dokumen sokongan dimuat naik.';
    $showRouteName = $isUsingRayuanDocuments
        ? 'tukar_zon.permohonan.rayuan.documents.show'
        : 'tukar_zon.permohonan.documents.show';
    $downloadRouteName = $isUsingRayuanDocuments
        ? 'tukar_zon.permohonan.rayuan.documents.download'
        : 'tukar_zon.permohonan.documents.download';
    $tableTitle = $isUsingRayuanDocuments ? 'Dokumen Rayuan' : 'Dokumen Sokongan';
    $tableSubtitle = $isUsingRayuanDocuments
        ? 'Senarai dokumen sokongan yang dimuat naik bersama rayuan'
        : 'Senarai dokumen sokongan permohonan asal';
@endphp

<div class="tab-section">
    <h5 class="fw-bold mb-0">{{ $tableTitle }}</h5>
    <small class="text-muted">{{ $tableSubtitle }}</small>
    <hr>

    <div class="rounded border p-1 bg-white">
        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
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
                    @forelse ($documentList as $index => $document)
                        @php
                            $documentType = $isUsingRayuanDocuments
                                ? ($document->description ?? 'Dokumen Rayuan')
                                : ($document->document_type ?? 'Dokumen Sokongan');
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $documentType }}</td>
                            <td>{{ $document->original_name }}</td>
                            <td>{{ optional($document->created_at)->format('d M Y') ?? '—' }}</td>
                            <td>
                                <div class="d-inline-flex">
                                    <a
                                        href="{{ route($showRouteName, [$permohonan, $document]) }}"
                                        class="btn btn-primary btn-sm"
                                        target="_blank"
                                        rel="noopener"
                                    >
                                        <i class="fa fa-search"></i>
                                    </a>
                                    <a
                                        href="{{ route($downloadRouteName, [$permohonan, $document]) }}"
                                        class="btn btn-success btn-sm ms-1"
                                    >
                                        <i class="fa fa-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">{{ $emptyMessage }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


