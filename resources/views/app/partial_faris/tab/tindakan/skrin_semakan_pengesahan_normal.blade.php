<!-- ========== TINDAKAN: PENGESAHAN ========== -->

{{-- <h5 class="fw-bold mb-0">Tindakan: Semakan & Pengesahan</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda merekod status semakan, membuat pengesahan, 
    serta memberikan ulasan berkaitan dokumen atau maklumat permohonan.
</small>
<hr> --}}

<h5 class="fw-bold mb-0">Tindakan: Semakan Kesihatan Pemohon</h5>
<small class="text-muted">
    Sila pilih status kesihatan pemohon untuk tujuan semakan dan pengesahan.
</small>
<hr>

<!-- SEMAKAN -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
</div>
<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkap" value="1" required>
        <label class="form-check-label" for="semakanLengkap">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkap" value="0">
        <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
    </div>
</div>

<!-- PENGESAHAN (shown only if Semakan = Lengkap) -->
<div id="verificationSection" style="display:none;">
    {{-- <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pengesahan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pengesahan</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="verification_flag" id="sah" value="1">
            <label class="form-check-label" for="sah">Sah</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="verification_flag" id="tidak_sah" value="0">
            <label class="form-check-label" for="tidak_sah">Tidak Sah</label>
        </div>
    </div> --}}

    <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Kesihatan Pemohon <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih status kesihatan pemohon</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="health_status" id="kesihatan_sihat" value="1" required>
        <label class="form-check-label" for="kesihatan_sihat">Sihat</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="health_status" id="kesihatan_tidak" value="0">
        <label class="form-check-label" for="kesihatan_tidak">Tidak Sihat</label>
    </div>
</div>

</div>

<!-- ULASAN -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/pengesahan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

<script>
(function() {
    const rLengkap = document.getElementById('semakanLengkap');
    const rTidak = document.getElementById('semakanTidakLengkap');
    const section = document.getElementById('verificationSection');
    const verificationRadios = document.querySelectorAll('input[name="verification_flag"]');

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
