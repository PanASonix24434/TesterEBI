<div class="row">
    <div class="col-12">
        <!-- Maklumat Dokumen -->
        <h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
        <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon</small>
        <hr>
        <div class="rounded border p-1">
            <table class="table-borderless table">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">Nama Fail</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($document as $doc)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $doc->filename }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick="window.open('{{ asset('storage/dokumen_sokongan/'.$doc->filename) }}', '_blank')">
                                <i class="fa fa-search"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>    
</div>    

<div class="row mt-4 align-items-end">
    <form id="dokumenForm" enctype="multipart/form-data" class="d-flex flex-wrap align-items-end">
        @csrf
        <input type="hidden" name="type_upload" value="1">
        <input type="hidden" name="id_application" value="{{ $applications->id ?? '' }}">
        <div class="col-md-6">
            <label for="dokumen_sokongan" class="form-label">Dokumen Sokongan Pegawai</label>
            <div id="dokumen-container">
                <div class="dokumen-item mb-2">
                    <div class="input-group">
                        <input type="file" name="dokumen_sokongan_pegawai[]" class="form-control dokumen-input" accept="application/pdf" onchange="validateFile(this)" required>
                        <button type="button" class="btn btn-success btn-add-dokumen">
                            <i class="fa fa-plus"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-remove-dokumen" style="display:none;">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-2">
            <button type="button" class="btn btn-success" id="saveDokumenBtn" style="margin-left: 5px;">
                <i class="fa fa-save"></i> Simpan
            </button>
        </div>
    </form>
</div>


<!-- Maklumat Dokumen -->
<div class="row mt-1">
    <div class="col-12">
        <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pegawai</small>
        <hr>
        <div class="rounded border p-1">
            <table class="table-borderless table">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">Nama Fail</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($document_pegawai as $doc2)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $doc2->filename }}</td>
                        <td>
                            <button class="btn btn-primary btn-sm" onclick="window.open('{{ asset('storage/dokumen_sokongan_pegawai/'.$doc2->filename) }}', '_blank')">
                                <i class="fa fa-search"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>    
</div>

