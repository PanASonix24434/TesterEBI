<!-- Tindakan: Semakan Ulasan -->
<div class="card-header mb-3 px-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
    <small class="text-muted">
        Bahagian ini membolehkan anda memilih dan mengemaskini status semakan dokumen permohonan yang telah diterima.
    </small>
</div>

<h4 class="mb-4">Muat Naik Dokumen Tambahan</h4>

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
@php
    $currentReviewStatus = (string) old('review_status', $log->review_flag ?? '');
@endphp

<div class="mb-3">
    <label class="form-label fw-bold">Status Semakan:</label>
    <div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{ $currentReviewStatus === '1' ? 'checked' : '' }} required>
            <label class="form-check-label" for="statusLengkap">Lengkap</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{ $currentReviewStatus === '0' ? 'checked' : '' }} required>
            <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
        </div>
    </div>
</div>

<div class="mb-3" id="ulasanContainer" style="display: none;">
    <label for="ulasanPegawai" class="form-label fw-bold">Ulasan:</label>
    <textarea class="form-control" id="ulasanPegawai" name="ulasan" rows="3">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
</div>

<div class="d-flex justify-content-end mt-4">
    <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">Kembali</button>
    <button type="submit" class="btn btn-primary">Hantar</button>
</div>
