<input type="hidden" name="current_tab" value="KEPUTUSAN_ATF_PENDAFTARAN">

<h5 class="fw-bold mb-0">Tindakan: Keputusan ATF</h5>
<small class="text-muted">
    Pilih hasil keputusan ATF dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan adalah lengkap.
</small>
<hr class="mb-3">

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
    <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input"
               type="radio"
               name="decision_review_flag"
               id="semakanLengkap_keputusan"
               value="1"
               required>
        <label class="form-check-label" for="semakanLengkap_keputusan">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input"
               type="radio"
               name="decision_review_flag"
               id="semakanTidakLengkap_keputusan"
               value="0">
        <label class="form-check-label" for="semakanTidakLengkap_keputusan">Tidak Lengkap</label>
    </div>
</div>

<!-- Keputusan (muncul hanya jika Semakan = Lengkap) -->
<div id="keputusanSection" style="display: none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih keputusan untuk permohonan ini</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="decision_flag"
                   id="keputusan_lulus"
                   value="1">
            <label class="form-check-label" for="keputusan_lulus">Lulus</label>
        </div>
        <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="decision_flag"
                   id="keputusan_tidak"
                   value="0">
            <label class="form-check-label" for="keputusan_tidak">Tidak Lulus</label>
        </div>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

<script>
    (function() {
        const semakanLengkap = document.getElementById('semakanLengkap_keputusan');
        const semakanTidak   = document.getElementById('semakanTidakLengkap_keputusan');
        const section        = document.getElementById('keputusanSection');
        const keputusanYa    = document.getElementById('keputusan_lulus');
        const keputusanTidak = document.getElementById('keputusan_tidak');
        const keputusanRadios = [keputusanYa, keputusanTidak];

        function syncKeputusanVisibility() {
            const lengkap = semakanLengkap.checked;
            section.style.display = lengkap ? 'block' : 'none';

            // Jadikan "Keputusan" wajib hanya bila Semakan = Lengkap
            keputusanRadios.forEach(r => {
                r.required = lengkap;
                if (!lengkap) r.checked = false;
            });
        }

        semakanLengkap.addEventListener('change', syncKeputusanVisibility);
        semakanTidak.addEventListener('change', syncKeputusanVisibility);

        // Init on load (untuk kes edit / reload)
        syncKeputusanVisibility();
    })();
</script>
