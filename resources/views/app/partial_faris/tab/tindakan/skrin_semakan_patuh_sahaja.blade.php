<input type="hidden" name="current_tab" value="SEMAKAN_PEMATUHAN">

<!-- ========== TINDAKAN: PENGESAHAN ========== -->

<h5 class="fw-bold mb-0">Tindakan: Pengesahan Pematuhan</h5>
<small class="text-muted">Semakan pematuhan ke atas dokumen / maklumat permohonan</small>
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

<!-- PEMATUHAN (dibungkus dalam #complianceSection) -->
<div id="complianceSection">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pematuhan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pematuhan</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <!-- required dikawal melalui JS -->
            <input class="form-check-input" type="radio" name="compliance_flag" id="patuh" value="1">
            <label class="form-check-label" for="patuh">Patuh</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="compliance_flag" id="tidak_patuh" value="0">
            <label class="form-check-label" for="tidak_patuh">Tidak Patuh</label>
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
        const section = document.getElementById('complianceSection');
        const complianceRadios = document.querySelectorAll('input[name="compliance_flag"]');

        function setComplianceRequired(on) {
            complianceRadios.forEach(r => {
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
            }

            // sentiasa sync required, walaupun section hidden
            setComplianceRequired(show);
        }

        rLengkap?.addEventListener('change', sync);
        rTidak?.addEventListener('change', sync);

        // init on load
        sync();
    })();
</script>
