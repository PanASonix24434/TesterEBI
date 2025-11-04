<h6 class="fw-bold fs-6 text-primary border-bottom border-2 pb-1 mb-3" style="border-color: #1070d5;">
    Status Terkini Permohonan
</h6>
<div class="mb-3">
    <label class="form-label d-block">Maklumat dan Dokumen Permohonan <span></label>
    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
        <div class="form-check" style="display: flex; align-items: center;">
            <input class="form-check-input" type="radio" name="is_document_completed" id="is_document_completed_lengkap"
                value="1" required>
            <label class="form-check-label mb-0 ms-1" for="is_document_completed_lengkap">Lengkap</label>
        </div>
        <div class="form-check" style="display: flex; align-items: center;">
            <input class="form-check-input" type="radio" name="is_document_completed"
                id="is_document_completed_tidak_lengkap" value="0">
            <label class="form-check-label mb-0 ms-1" for="is_document_completed_tidak_lengkap">Tidak Lengkap</label>
        </div>
    </div>
    <div class="invalid-feedback d-block"></div>
</div>
<div class="mb-3">
    <label for="review" class="form-label">Ulasan</label>
    <textarea id="review" name="review" class="form-control" rows="7" required></textarea>
    <div class="invalid-feedback d-block"></div>
</div>
