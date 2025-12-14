<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
    <small class="text-muted">
        Bahagian ini membolehkan anda memilih dan mengemaskini status
        semakan dokumen permohonan yang telah diterima.
    </small>
</div>

<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="doc_completed" id="doc_completed_lengkap" value="1"
            {{ old('doc_completed', $application->doc_completed) == 1 ? 'checked' : '' }}
            {{ $viewOnly ? 'disabled' : '' }} required>
        <label class="form-check-label" for="doc_completed_lengkap">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="doc_completed" id="doc_completed_tidak_lengkap"
            value="0" {{ old('doc_completed', $application->doc_completed) == 0 ? 'checked' : '' }}
            {{ $viewOnly ? 'disabled' : '' }}>
        <label class="form-check-label" for="doc_completed_tidak_lengkap">Tidak Lengkap</label>
    </div>
</div>

<div class="mb-3 pl-0">
    <label for="review" class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>

<textarea id="review" name="review" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..."
    {{ $viewOnly ? 'readonly disabled' : '' }} required>{{ old('review', $application->review) }}</textarea>
