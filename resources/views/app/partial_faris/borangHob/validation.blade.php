<input type="hidden" name="inspection_tab" value="inspection_hob_validation">

<h5 class="mb-0">Ulasan Pemeriksaan</h5>
<small class="text-muted">Sila nyatakan ulasan berkaitan pemeriksaan ini.</small>
<hr>

{{-- Ulasan --}}
<div class="mb-3">
    <label for="inspection_remarks" class="form-label fw-bold mb-3">
        Ulasan <span class="text-danger">*</span>
    </label>
    <textarea name="inspection_remarks" id="inspection_remarks" rows="4" class="form-control @error('inspection_remarks') is-invalid @enderror"
        placeholder="Masukkan ulasan..." required>{{ old('inspection_remarks') }}</textarea>
 
</div>

{{-- Pengesahan --}}
<div class="form-check mb-4 mt-4">
    <input class="form-check-input @error('confirm_inspection') is-invalid @enderror" type="checkbox" id="confirmInspection" name="confirm_inspection"
        value="1" {{ old('confirm_inspection') ? 'checked' : '' }} required>
    <label class="form-check-label fw-semibold text-secondary" for="confirmInspection">
        Saya mengesahkan bahawa semua maklumat pemeriksaan yang diberikan adalah benar dan tepat
        <span class="text-danger">*</span>
    </label>
 
</div>
