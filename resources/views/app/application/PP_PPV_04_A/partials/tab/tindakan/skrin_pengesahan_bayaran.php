<!-- ========== TINDAKAN: REKOD RESIT (READONLY DISPLAY) ========== -->

<h5 class="fw-bold mb-0">Tindakan: Pengesahana Resit Pembayaran</h5>
<small class="text-muted">Semakan & Pengesahan Resit Pembayaran</small>
<hr>

<!-- BUTIRAN RESIT (READONLY) — kept -->
<h5 class="fw-bold mb-1">Butiran Resit</h5>

<div class="mb-3 rounded border p-2">
    <table class="table-borderless mb-0 table">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">No. Resit</td>
                <td>R-2025-000123</td>
            </tr>
            <tr>
                <td class="table-primary">Tarikh Resit</td>
                <td>2025-09-03</td>
            </tr>
            <tr>
                <td class="table-primary">Lampiran Resit</td>
                <td>
                    <a href="#" class="btn btn-sm btn-primary" target="_blank">
                        <i class="fa fa-file"></i> Lihat
                    </a>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Jumlah (RM)</td>
                <td>1,200.00</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- SENARAI ITEM (READONLY) — kept -->
<div class="d-flex align-items-center justify-content-between">
    <h5 class="fw-bold mb-1">Senarai Item</h5>
</div>

<div class="mb-3 rounded border p-2">
    <div class="table-responsive">
        <table class="table-borderless mb-0 table align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="width:60px;">Bil.</th>
                    <th>Item / Perihal</th>
                    <th style="width:200px;">Amaun (RM)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>ENJIN 4 STROKE MODEL F115</td>
                    <td>1,000.00</td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>MINYAK PELINCIR</td>
                    <td>200.00</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<hr class="mb-3">

<!-- ========== SEMAKAN, PENGESAHAN BAYARAN & ULASAN (REPLACEMENT) ========== -->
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

<!-- Pengesahan Bayaran (muncul hanya jika Semakan = Lengkap) -->
<div id="pengesahanSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pengesahan Bayaran <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pengesahan bayaran</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_confirmation" id="sah" value="1">
            <label class="form-check-label" for="sah">Sah</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="payment_confirmation" id="tidak_sah" value="0">
            <label class="form-check-label" for="tidak_sah">Tidak Sah</label>
        </div>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

<script>
    (function() {
        const rLengkap = document.getElementById('semakanLengkap_sokongan');
        const rTidak = document.getElementById('semakanTidakLengkap_sokongan');
        const section = document.getElementById('pengesahanSection');
        const pengesahanRadios = document.querySelectorAll('input[name="payment_confirmation"]');

        function setPengesahanRequired(on) {
            pengesahanRadios.forEach(r => {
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
                setPengesahanRequired(show);
            }
        }

        rLengkap?.addEventListener('change', sync);
        rTidak?.addEventListener('change', sync);
        sync(); // init on load
    })();
</script>
