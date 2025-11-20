@if (isset($viewOnly) && $viewOnly)
    <h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
    <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
    <hr>

    <div class="rounded border p-1">
        <table class="table table-bordered table-striped align-middle">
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
                @php $no = 1; @endphp
                @if (!empty(optional($application->documents)->retirement_statement))
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>Penyata Pencen</td>
                        <td>{{ basename(optional($application->documents)->retirement_statement) }}</td>
                        <td>{{ \Carbon\Carbon::parse(optional($application->documents)->updated_at)->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ Storage::url(optional($application->documents)->retirement_statement) }}"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i>
                            </a>
                            <a href="{{ Storage::url(optional($application->documents)->retirement_statement) }}"
                                download class="btn btn-success btn-sm ms-1">
                                <i class="fa fa-download"></i>
                            </a>
                        </td>
                    </tr>
                @endif

                @if (!empty(optional($application->documents)->copy_aid_document))
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>Salinan Dokumen Penerimaan Bantuan</td>
                        <td>{{ basename(optional($application->documents)->copy_aid_document) }}</td>
                        <td>{{ \Carbon\Carbon::parse(optional($application->documents)->updated_at)->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ Storage::url(optional($application->documents)->copy_aid_document) }}"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i>
                            </a>
                            <a href="{{ Storage::url(optional($application->documents)->copy_aid_document) }}" download
                                class="btn btn-success btn-sm ms-1">
                                <i class="fa fa-download"></i>
                            </a>
                        </td>
                    </tr>
                @endif

                @if (!empty(optional($application->documents)->health_status_document))
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>Perakuan Status Kesihatan</td>
                        <td>{{ basename(optional($application->documents)->health_status_document) }}</td>
                        <td>{{ \Carbon\Carbon::parse(optional($application->documents)->updated_at)->format('d M Y') }}
                        </td>
                        <td>
                            <a href="{{ Storage::url(optional($application->documents)->health_status_document) }}"
                                target="_blank" class="btn btn-primary btn-sm">
                                <i class="fa fa-search"></i>
                            </a>
                            <a href="{{ Storage::url(optional($application->documents)->health_status_document) }}"
                                download class="btn btn-success btn-sm ms-1">
                                <i class="fa fa-download"></i>
                            </a>
                        </td>
                    </tr>
                @endif

                @if ($no === 1)
                    <tr>
                        <td colspan="5" class="text-center text-muted">Tiada dokumen dimuat naik.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <style>
        .btn {
            pointer-events: auto !important;
            opacity: 1 !important;
        }
    </style>
@else
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Senarai Dokumen Yang Perlu Dimuat Naik
    </h6>

    <small class="text-muted d-block mb-3">
        Sila muat naik semua dokumen sokongan mengikut keperluan di bawah.
    </small>

    <div class="container-fluid mt-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead style="background-color: #e6f0fb;">
                    <tr>
                        <th style="width: 35%;">Dokumen</th>
                        <th style="width: 65%;">Muat Naik Fail</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="fw-bold align-middle">
                            Penyata Pencen <span class="text-danger">*</span>
                        </td>
                        <td>
                            <label for="retirement_statement" class="form-label">Pilih fail:</label>
                            <input type="file" id="retirement_statement" name="retirement_statement"
                                class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty(optional($application->documents)->retirement_statement))
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <a href="{{ Storage::url(optional($application->documents)->retirement_statement) }}"
                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Lihat / Muat Turun:
                                        {{ basename(optional($application->documents)->retirement_statement) }}
                                    </a>
                                    <a href="{{ Storage::url(optional($application->documents)->retirement_statement) }}"
                                        download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold align-middle">
                            Salinan Dokumen Penerimaan Bantuan
                        </td>
                        <td>
                            <label for="copy_aid_document" class="form-label">Pilih fail:</label>
                            <input type="file" id="copy_aid_document" name="copy_aid_document" class="form-control"
                                accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty(optional($application->documents)->copy_aid_document))
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <a href="{{ Storage::url(optional($application->documents)->copy_aid_document) }}"
                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Lihat / Muat Turun:
                                        {{ basename(optional($application->documents)->copy_aid_document) }}
                                    </a>
                                    <a href="{{ Storage::url(optional($application->documents)->copy_aid_document) }}"
                                        download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td class="fw-bold align-middle">
                            Perakuan Status Kesihatan <span class="text-danger">*</span>
                            <div class="text-muted mt-2">
                                <small>Sila muat turun borang di <strong>"Halaman Muat Turun"</strong></small>
                            </div>
                        </td>
                        <td>
                            <label for="health_status_document" class="form-label">Pilih fail:</label>
                            <input type="file" id="health_status_document" name="health_status_document"
                                class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            @if (!empty(optional($application->documents)->health_status_document))
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <a href="{{ Storage::url(optional($application->documents)->health_status_document) }}"
                                        target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                        Lihat / Muat Turun:
                                        {{ basename(optional($application->documents)->health_status_document) }}
                                    </a>
                                    <a href="{{ Storage::url(optional($application->documents)->health_status_document) }}"
                                        download class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif
