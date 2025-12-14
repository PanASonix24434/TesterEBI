<!-- ========== TINDAKAN: PENGESAHAN ========== -->
@php
    $reviewFlag1 = old('review_flag_1');
    if ($reviewFlag1 === null && isset($checkGa) && $checkGa?->review_flag_1 !== null) {
        $reviewFlag1 = (string) (int) $checkGa->review_flag_1;
    }

    $verificationFlag1 = old('verification_flag_1');
    if ($verificationFlag1 === null && isset($checkGa) && $checkGa?->verification_flag_1 !== null) {
        $verificationFlag1 = (string) (int) $checkGa->verification_flag_1;
    }

    $remarks1 = old('remarks_1', $checkGa->remarks_1 ?? '');
@endphp

<h5 class="fw-bold mb-0">Tindakan: Pengesahan</h5>
<small class="text-muted">Semakan & Pengesahan Dokumen / Maklumat</small>
<hr>

<!-- SEMAKAN -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
</div>
<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag_1" id="semakanLengkap" value="1" required {{ (string) $reviewFlag1 === '1' ? 'checked' : '' }}>
        <label class="form-check-label" for="semakanLengkap">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag_1" id="semakanTidakLengkap" value="0" {{ (string) $reviewFlag1 === '0' ? 'checked' : '' }}>
        <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
    </div>
</div>

@error('review_flag_1')
    <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- PENGESAHAN (shown only if Semakan = Lengkap) -->
<div id="verificationSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pengesahan GA<span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pengesahan GA</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="verification_flag_1" id="sah" value="1" {{ (string) $verificationFlag1 === '1' ? 'checked' : '' }}>
            <label class="form-check-label" for="sah">Perlukan GA Baru</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="verification_flag_1" id="tidak_sah" value="0" {{ (string) $verificationFlag1 === '0' ? 'checked' : '' }}>
            <label class="form-check-label" for="tidak_sah">Tidak perlu GA Baru</label>
        </div>
    </div>
    @error('verification_flag_1')
        <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror
</div>

<!-- ULASAN -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/pengesahan ini</small>
</div>
<textarea name="remarks_1" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ $remarks1 }}</textarea>
@error('remarks_1')
    <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
(function() {
    const rLengkap = document.getElementById('semakanLengkap');
    const rTidak = document.getElementById('semakanTidakLengkap');
    const section = document.getElementById('verificationSection');
    const verificationRadios = document.querySelectorAll('input[name="verification_flag_1"]');

    function setVerificationRequired(on) {
        verificationRadios.forEach(r => {
            if (on) {
                r.setAttribute('required', 'required');
            } else {
                r.removeAttribute('required');
                r.checked = false;
            }
        });
    }

    function sync() {
        const show = !!rLengkap && rLengkap.checked;
        if (section) {
            section.style.display = show ? '' : 'none';
            setVerificationRequired(show);
        }
    }

    rLengkap?.addEventListener('change', sync);
    rTidak?.addEventListener('change', sync);
    sync(); // init on load
})();
</script>
