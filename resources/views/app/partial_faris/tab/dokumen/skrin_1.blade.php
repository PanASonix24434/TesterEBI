<div class="w-100 d-flex justify-content-between align-items-start">
    <div>
        <h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
        <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
    </div>

    <div class="upload_document">
        {{-- Trigger --}}
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
            <i class="fa fa-plus me-1"></i> Dokumen
        </button>

        {{-- Modal XL --}}
        <div class="modal fade" id="uploadDocModal" tabindex="-1" aria-labelledby="uploadDocModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <form class="modal-content" method="POST" action="{{ route('public.create.doc', ['application_id' => $application->id]) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadDocModalLabel">Tambah Dokumen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <label class="form-label">Keterangan / Jenis Dokumen</label>
                                <input type="text" name="file_description" class="form-control" required
                                    placeholder="Contoh: GA / ATF / Sijil Pendaftaran">
                                @error('file_description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-lg-6">
                                <label class="form-label">Fail</label>
                                <input type="file" name="file" class="form-control" required>
                                <small class="text-muted">Format dibenarkan PDF/JPG/PNG, maksimum 10MB.</small>
                                @error('file')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-upload me-1"></i> Hantar
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<hr>

<div class="rounded border p-1">
    <table class="table-borderless table">
        <thead class="table-primary">
            <tr>
                <th scope="col" style="width: 5%">Bil.</th>

                <th scope="col">Jenis Dokumen</th>
                <th scope="col">Nama Fail</th>
                <th scope="col" style="width: 10%">Tarikh Muat Naik</th>
                <th scope="col" style="width: 10%">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $doc)
                @php
                    $docName = $doc->name ?? '-';
                    $basename = $doc->path ? basename($doc->path) : $doc->name ?? '-';
                    $url = $doc->path ? Storage::disk('public')->url($doc->path) : null;
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    {{-- If no "type" column, fallback to name --}}
                    {{-- <td>{{ $doc->type ?? ($doc->name ?? '-') }}</td> --}}

                    {{-- Plain text only, no link --}}
                    <td>{{ $docName }}</td>
                    <td>{{ $basename }}</td>

                    <td>{{ optional($doc->created_at)->locale('ms_MY')->format('d/m/y') ?? '-' }}</td>

                    <td>
                        @if ($doc->path)
                            {{-- View (open preview route in new tab) --}}
                            <a href="#" class="btn btn-primary btn-sm"
                                onclick="window.open('{{ route('public.documents.view', $doc->id) }}',
                        'documentPreview',
                        'width=1000,height=800,scrollbars=yes,resizable=yes'); return false;">
                                <i class="fa fa-search"></i>
                            </a>
                        @else
                            <button class="btn btn-primary btn-sm" disabled>
                                <i class="fa fa-search"></i>
                            </button>
                        @endif

                        {{-- Download --}}
                        @if ($doc->path)
                            <a href="{{ route('public.documents.download', $doc->id) }}" class="btn btn-success btn-sm ms-1">
                                <i class="fa fa-download"></i>
                            </a>
                        @else
                            <a class="btn btn-success btn-sm disabled ms-1" aria-disabled="true" tabindex="-1">
                                <i class="fa fa-download"></i>
                            </a>
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-muted text-center">Tiada dokumen.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
