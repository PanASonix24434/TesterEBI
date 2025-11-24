<input type="hidden" name="current_tab" value="SOKONGAN ATF PENDAFTARAN">

<!-- Tindakan: Sokongan & Ulasan ATF -->
<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Sokongan &amp; Ulasan ATF</h5>
    <small class="text-muted">
        Pilih hasil semakan ATF dan nyatakan ulasan. Sokongan hanya diperlukan jika semakan adalah lengkap.
    </small>
</div>

<!-- Maklumat Vesel (paparan dalam input form-control, readonly) -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Maklumat Vesel</label><br>
    <small class="text-muted">Maklumat vesel yang telah disimpan untuk permohonan ini</small>
</div>

<!-- Maklumat Vesel (paparan sahaja dalam table) -->
<div class="mb-3 rounded border p-1">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Nama Vesel</td>
                <td>{{ $ppvDetail->vessel_name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">No. Vesel</td>
                <td>{{ $ppvDetail->vessel_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Lokasi Operasi</td>
                <td>{{ $ppvDetail->operation_location ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Spesies Sasaran</td>
                <td>{{ $ppvDetail->target_species ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">No. IRCS</td>
                <td>{{ $ppvDetail->ircs_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">No. IMO</td>
                <td>{{ $ppvDetail->imo_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Pelabuhan Berdaftar</td>
                <td>{{ $ppvDetail->registered_port ?? '-' }}</td>
            </tr>
            <tr>
                <td class="col-md-4 table-primary">Jabatan Laut</td>
                <td>{{ $ppvDetail->marine_department ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>

<hr class="my-3">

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

            sokonganRadios.forEach(r => {
                r.required = lengkap;
                if (!lengkap) r.checked = false;
            });
        }

        semakanLengkap.addEventListener('change', syncSokonganVisibility);
        semakanTidak.addEventListener('change', syncSokonganVisibility);

        syncSokonganVisibility();
    })();
</script>
