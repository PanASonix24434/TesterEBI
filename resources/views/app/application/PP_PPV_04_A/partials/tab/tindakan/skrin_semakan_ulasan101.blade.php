<!-- Tindakan: Semakan Ulasan -->
<div class="card-header mb-3 px-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
    <small class="text-muted">
        Bahagian ini membolehkan anda memilih dan mengemaskini status semakan dokumen permohonan yang telah diterima.
    </small>
</div>

<h4 class="mb-4">Muat Naik Dokumen Tambahan</h4>

@if(!empty($extraFiles) && $extraFiles->isNotEmpty())
    <div class="mb-3">
        <h5 class="fw-semibold mb-2">Fail Tambahan Sedia Ada</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th style="width: 50px;">Bil.</th>
                        <th>Nama Fail</th>
                        <th style="width: 180px;">Dimuat Naik Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($extraFiles as $file)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ asset('storage/' . ltrim($file->file_path, '/')) }}" target="_blank" rel="noopener">
                                    {{ $file->file_name }}
                                </a>
                            </td>
                            <td class="text-nowrap">
                                {{ optional($file->created_at)->format('d/m/Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="d-flex justify-content-end mb-2">
    <button type="button" class="btn btn-success" id="addFileButton">+ Tambah Fail</button>
</div>
<div class="table-responsive">
    <table class="table table-bordered" id="additionalFilesTable">
        <thead>
            <tr>
                <th style="width: 50px;">Bil.</th>
                <th>Fail</th>
                <th>Nama Fail</th>
                <th style="width: 50px;">Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <!-- Dynamic rows will be added here -->
        </tbody>
    </table>
</div>

<h4 class="mb-4">Semakan Pegawai</h4>
<div class="mb-3">
    <label class="form-label fw-bold">Status Semakan:</label>
    <div>
        <div class="form-check form-check-inline">
            {{-- <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{
                old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }} required> --}}
            <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1"
                @checked(old('review_status', $log->review_flag ?? null) == 1)>
            <label class="form-check-label" for="statusLengkap">Lengkap</label>
        </div>
        <div class="form-check form-check-inline">
            {{-- <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{
                old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }} required> --}}
            <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0"
                @checked(old('review_status', $log->review_flag ?? null) == 0)>
            <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
        </div>
    </div>
</div>

{{-- DEBUG: remove after test --}}
{{-- @php
    dd([
        'old_review_status' => old('review_status'),
        'log_review_flag'   => isset($log) ? $log->review_flag : null,
    ]);
@endphp --}}

{{-- <div class="mb-3" id="ulasanContainer" style="display: none;">
    <label for="ulasanPegawai" class="form-label fw-bold">Ulasan:</label>
    <textarea class="form-control" id="ulasanPegawai" name="ulasan"
        rows="3">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
</div> --}}

<div class="mb-3" id="ulasanContainer">
    <label for="ulasanPegawai" class="form-label fw-bold">Ulasan:</label>
    <textarea class="form-control" id="ulasanPegawai" name="ulasan" rows="3">
        {{ old('ulasan', $log->remarks ?? '') }}
    </textarea>
</div>