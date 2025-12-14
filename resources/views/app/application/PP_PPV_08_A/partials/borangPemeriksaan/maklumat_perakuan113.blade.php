<h5 class="mb-0">Ulasan Pemeriksaan</h5>
<small class="text-muted">Sila nyatakan ulasan berkaitan pemeriksaan ini.</small>
<hr>

<div class="mb-3 mt-3" id="ulasanDiv">
    <label for="remarks" class="form-label fw-bold">Ulasan</label>
    <textarea
        class="form-control"
        id="remarks"
        name="remarks"
        rows="4"
        placeholder="Sila berikan ulasan"
    >{{ old('remarks', $log->remarks ?? '') }}</textarea>
</div>

<div class="form-check mb-4">
    <input
        class="form-check-input"
        type="checkbox"
        name="confirmation_flag"
        id="confirmation_flag"
        value="1"
        {{ old('confirmation_flag', $log->confirmation_flag ?? '') == '1' ? 'checked' : '' }}
    >
    <label class="form-check-label fw-semibold text-secondary" for="confirmation_flag">
        Disahkan maklumat adalah seperti pemeriksaan dijalankan
    </label>
</div>
