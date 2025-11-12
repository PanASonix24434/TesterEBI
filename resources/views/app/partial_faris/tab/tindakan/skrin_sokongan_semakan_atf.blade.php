<input type="hidden" name="current_tab" value="SOKONGAN ATF">

<!-- Sokongan & Ulasan (OLD DESIGN) -->
<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Sokongan &amp; Ulasan ATF</h5>
    <small class="text-muted">
        Pilih hasil semakan ATF dan nyatakan ulasan. Sokongan hanya diperlukan jika semakan adalah lengkap.
    </small>
</div>

<div class="mb-3 mb-3 rounded border p-1">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">
                    Kawasan Penangkapan Ikan

                </td>
                <td>{{ $atfLocation ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">
                    Spesies Ikan

                </td>
                <td>{{ $atfSpecies ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Semakan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required>
        <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0">
        <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
    </div>
</div>

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection" style="display: none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="support_flag" id="sokong_ya" value="1">
            <label class="form-check-label" for="sokong_ya">Sokong</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="support_flag" id="sokong_tidak" value="0">
            <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
        </div>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

<script>
    (function() {
        const semakanLengkap = document.getElementById('semakanLengkap_sokongan');
        const semakanTidak = document.getElementById('semakanTidakLengkap_sokongan');
        const section = document.getElementById('sokonganSection');
        const sokongYa = document.getElementById('sokong_ya');
        const sokongTidak = document.getElementById('sokong_tidak');
        const sokonganRadios = [sokongYa, sokongTidak];

        function syncSokonganVisibility() {
            const lengkap = semakanLengkap.checked;
            section.style.display = lengkap ? 'block' : 'none';

            // Jadikan "Sokongan" wajib hanya bila Semakan = Lengkap
            sokonganRadios.forEach(r => {
                r.required = lengkap;
                if (!lengkap) r.checked = false; // kosongkan pilihan bila tidak lengkap
            });
        }

        semakanLengkap.addEventListener('change', syncSokonganVisibility);
        semakanTidak.addEventListener('change', syncSokonganVisibility);

        // Init on load (jika ada nilai sedia ada)
        syncSokonganVisibility();
    })();
</script>
