@php
    $remarksValue = old('remarks', $pemantauan->remarks ?? '');
    $isConfirmed = old('confirmation_flag', $pemantauan->is_confirm ?? false);
@endphp

<h5 class="mb-0">Ulasan Pemeriksaan</h5>
<small class="text-muted">Sila nyatakan ulasan berkaitan pemeriksaan ini.</small>
<hr>

<div class="mb-3">
    <label for="remarks" class="form-label fw-bold mb-2">
        Ulasan
    </label>
    <textarea name="remarks" id="remarks" rows="4" class="form-control" placeholder="Masukkan ulasan...">{{ $remarksValue }}</textarea>
</div>

<div class="form-check mb-4 mt-4">
    <input class="form-check-input" type="checkbox" id="confirmation_flag" name="confirmation_flag" value="1" {{ $isConfirmed ? 'checked' : '' }}>
    <label class="form-check-label fw-semibold text-secondary" for="confirmation_flag">
        Saya mengesahkan bahawa semua maklumat pemeriksaan yang diberikan adalah benar dan tepat <span class="text-danger">*</span>
    </label>
</div>
