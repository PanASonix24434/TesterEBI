<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan, Pemeriksaan Semula & Penetapan Pegawai</h5>
    <small class="text-muted">
        Lakukan semakan permohonan, tentukan keperluan pemeriksaan semula, sahkan atau pinda tarikh/lokasi pemeriksaan,
        tetapkan pegawai pemeriksa, dan nyatakan ulasan.
    </small>
</div>

<!-- SEMAKAN -->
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

<!-- ================== Pemeriksaan Semula (ONLY WHEN Semakan = Lengkap) ================== -->
<div id="inspectionAgainSection" style="display:none;">

    <!-- Soalan: Perlu Pemeriksaan Semula -->
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Pemeriksaan Semula <span class="text-danger">*</span></label><br>
        <small class="text-muted">Adakah permohonan ini perlu menjalani pemeriksaan semula selepas pertukaran enjin?</small>
    </div>
    <div class="d-flex mb-4 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="reinspect_flag" id="reinspect_yes" value="1">
            <label class="form-check-label" for="reinspect_yes">Ya</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="reinspect_flag" id="reinspect_no" value="0">
            <label class="form-check-label" for="reinspect_no">Tidak</label>
        </div>
    </div>

    <!-- ========== Butiran Pemeriksaan Semula (ONLY WHEN reinspect_yes) ========== -->
    <div id="reinspectDetailBlock" style="display:none;">

        <hr>

        <!-- Ringkasan Cadangan (readonly) -->
        <div class="mb-3 rounded border p-1">
            <table class="table-borderless mb-0 table align-middle">
                <tbody>
                    <tr>
                        <td class="col-md-4 table-primary">Tarikh & Masa Cadangan</td>
                        <td>15 Sept 2025, 10:30 AM</td>
                    </tr>
                    <tr>
                        <td class="table-primary">Lokasi Cadangan</td>
                        <td>Limbungan ABC Sdn. Bhd.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pengesahan Tarikh -->
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah">
                <label class="form-check-label" for="tarikh_sah">Sah</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda">
                <label class="form-check-label" for="tarikh_pinda">Pinda</label>
            </div>
        </div>

        <!-- Pinda Tarikh (ONLY WHEN 'Pinda') -->
        <div id="pindaTarikhSection" style="display:none;">
            <div class="mb-2 pl-0">
                <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span class="text-danger">*</span></label><br>
                <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan.</small>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="date" class="form-control" id="inspection_date_new" name="inspection_date_new">
                </div>
                <div class="col-md-6">
                    <input type="time" class="form-control" id="inspection_time_new" name="inspection_time_new">
                </div>
            </div>
        </div>

        <!-- Pengesahan Lokasi -->
        <div class="mb-3 pl-0">
            <label class="fw-bold mb-0">Pengesahan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
            <small class="text-muted">Sahkan lokasi cadangan atau pilih untuk meminda lokasi pemeriksaan vesel.</small>
        </div>
        <div class="d-flex mb-4 gap-4">
            <div class="form-check">
                <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_sah" value="sah">
                <label class="form-check-label" for="lokasi_sah">Sah</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="lokasi_confirm_flag" id="lokasi_pinda" value="pinda">
                <label class="form-check-label" for="lokasi_pinda">Pinda</label>
            </div>
        </div>

        <!-- Pinda Lokasi (ONLY WHEN 'Pinda') -->
        <div id="pindaLokasiSection" class="mb-3" style="display:none;">
            <div class="mb-2 pl-0">
                <label class="fw-bold mb-0">Pinda Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
                <small class="text-muted">Pilih lokasi baharu pemeriksaan.</small>
            </div>
            <select class="form-select mt-1" name="inspection_place_new">
                <option selected disabled>Sila pilih tempat pemeriksaan</option>
                <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
                <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
                <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
                <option value="KUANTAN">Kuantan</option>
                <option value="JOHOR">Johor</option>
            </select>
        </div>

        <!-- Penugasan Pegawai Pemeriksa -->
        <div class="mb-3">
            <h5 class="fw-bold mb-0">Penugasan Pegawai Pemeriksa</h5>
            <small class="text-muted">Pilih pegawai berdasarkan peranan yang disenaraikan. Hanya pegawai tersenarai boleh dipilih.</small>
            <hr>
            <div class="rounded border p-2">
                <table class="table-borderless mb-0 table table align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th class="col-md-3">Peranan</th>
                            <th>Pegawai (mengikut peranan)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="table-primary">Ketua Pemeriksa <span class="text-danger">*</span></td>
                            <td>
                                <select class="form-select" name="assigned_officers[ketua]" required>
                                    <option selected disabled>Sila pilih pegawai</option>
                                    <option value="PEG001">Encik Ahmad</option>
                                    <option value="PEG002">Puan Zainab</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">Pemeriksa (Teknikal) <span class="text-danger">*</span></td>
                            <td>
                                <select class="form-select" name="assigned_officers[teknikal]" required>
                                    <option selected disabled>Sila pilih pegawai</option>
                                    <option value="PEG003">Tuan Rahman</option>
                                    <option value="PEG004">Encik Faizal</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">Pemeriksa (Keselamatan) <span class="text-danger">*</span></td>
                            <td>
                                <select class="form-select" name="assigned_officers[keselamatan]" required>
                                    <option selected disabled>Sila pilih pegawai</option>
                                    <option value="PEG005">Cik Nurul</option>
                                    <option value="PEG006">Encik Hafiz</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div> <!-- /#reinspectDetailBlock -->

</div> <!-- /#inspectionAgainSection -->

<!-- ULASAN -->
<div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh/lokasi ini.</small>
</div>
<textarea name="inspection_change_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

<!-- ================== Scripts ================== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function() {
        // Show/hide wrapper: inspectionAgainSection (Semakan = Lengkap)
        function toggleInspectionAgainSection() {
            if ($('#semakanLengkap_sokongan').is(':checked')) {
                $('#inspectionAgainSection').show();
            } else {
                $('#inspectionAgainSection').hide();
            }
        }

        // Show/hide reinspect detail block (only when "Ya")
        function toggleReinspectDetails() {
            if ($('#reinspect_yes').is(':checked')) {
                $('#reinspectDetailBlock').show();
            } else {
                $('#reinspectDetailBlock').hide();
            }
        }

        // Show/hide "Pinda Tarikh" inputs
        function togglePindaTarikh() {
            if ($('#tarikh_pinda').is(':checked')) {
                $('#pindaTarikhSection').show();
            } else {
                $('#pindaTarikhSection').hide();
            }
        }

        // Show/hide "Pinda Lokasi" inputs
        function togglePindaLokasi() {
            if ($('#lokasi_pinda').is(':checked')) {
                $('#pindaLokasiSection').show();
            } else {
                $('#pindaLokasiSection').hide();
            }
        }

        // Init on load
        toggleInspectionAgainSection();
        toggleReinspectDetails();
        togglePindaTarikh();
        togglePindaLokasi();

        // Bind events
        $('input[name="support_review_flag"]').on('change', toggleInspectionAgainSection);
        $('input[name="reinspect_flag"]').on('change', toggleReinspectDetails);
        $('input[name="inspection_confirm_flag"]').on('change', togglePindaTarikh);
        $('input[name="lokasi_confirm_flag"]').on('change', togglePindaLokasi);
    });
</script>
