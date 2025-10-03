<!-- ========== TINDAKAN: PENGESAHAN ========== -->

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
        <input class="form-check-input" type="radio" name="review_flag" id="semakanLengkap" value="1" required>
        <label class="form-check-label" for="semakanLengkap">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakanTidakLengkap" value="0">
        <label class="form-check-label" for="semakanTidakLengkap">Tidak Lengkap</label>
    </div>
</div>

<!-- PEMATUHAN (shown only if Semakan = Lengkap) -->
<div id="complianceSection" style="display:none;">
    <hr>

    <label class="fw-bold mb-1">Notis: Rujukan Had Maksima Kuasa Kuda (K.K)</label><br>

    <div class="table-responsive mb-3 rounded border">
        <table class="table-sm mb-2 table align-middle">
            <thead class="table-primary">
                <tr>
                    <th>JENIS PERALATAN/VESEL</th>
                    <th>MUATAN (GRT)</th>
                    <th>HAD MAKSIMA K.K</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Peralatan Tradisional</td>
                    <td>
                        <div>Ke bawah 25</div>
                        <div>25 dan Ke bawah 40</div>
                    </td>
                    <td  >
                        <div>200</div>
                        <div>300</div>
                    </td>
                </tr>

                <tr>
                    <td style="width:40%">Tangguk Tunda Siput Retak Seribu</td>
                    <td style="width:35%">
                        <div>10 GRT ke atas</div>
                        <div>&lt; 10 GRT</div>
                    </td>
                    <td style="width:25%"  >
                        <div>200</div>
                        <div>120</div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Paparan: Kuasa Kuda (dummy) -->
    <div class="mb-3 rounded border p-1">
        <table class="table-borderless mb-0 table">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Kuasa Kuda (LPI Terkini)</td>
                    <td>80 HP <span class="badge bg-success">OK (≤ had)</span></td>
                </tr>
                {{--   <tr>
                    <td class="col-md-4 table-primary">Had Maksimum</td>
                    <td>100 HP </td>
                </tr>
                 <tr>
                    <td class="col-md-4 table-primary">Penilaian Kuasa Kuda</td>
                    <td><span class="badge bg-success">OK (≤ had)</span></td>
                </tr> --}}
            </tbody>
        </table>
    </div>

    <!-- Paparan: Status Layak Layar (dummy) -->
    <div class="mb-3 rounded border p-1">
        <table class="table-borderless mb-0 table">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">Status Layak Layar</td>
                    <td> Layak </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pematuhan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila pilih status pematuhan</small>
    </div>

    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="compliance_flag" id="patuh" value="1" required>
            <label class="form-check-label" for="patuh">Patuh</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="compliance_flag" id="tidak_patuh" value="0" required>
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
                setComplianceRequired(show);
            }
        }

        rLengkap?.addEventListener('change', sync);
        rTidak?.addEventListener('change', sync);
        sync(); // init on load
    })();
</script>
