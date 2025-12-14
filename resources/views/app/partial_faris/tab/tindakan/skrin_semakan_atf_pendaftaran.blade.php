<input type="hidden" name="current_tab" value="SEMAKAN ULASAN PENDAFTARAN ATF">

<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan Pendaftaran ATF</h5>
    <small class="text-muted">
        Bahagian ini membolehkan anda mengemaskini ulasan dan syarat ATF.
    </small>
</div>

<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">Nama Vesel <span class="text-danger">*</span></label>
        <input type="text" name="vessel_name" class="form-control" placeholder="Contoh: KM Tanjung" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">No. Vesel <span class="text-danger">*</span></label>
        <input type="text" name="vessel_no" class="form-control" placeholder="Masukkan nombor vesel" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">Lokasi Operasi <span class="text-danger">*</span></label>
        <input type="text" name="operation_location" class="form-control" placeholder="Contoh: Zon B, Perairan Sabah" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">Spesies Sasaran <span class="text-danger">*</span></label>
        <input type="text" name="target_species" class="form-control" placeholder="Contoh: Tuna, Kembung" required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">No. IRCS</label>
        <input type="text" name="ircs_no" class="form-control" placeholder="Masukkan nombor IRCS">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">No. IMO</label>
        <input type="text" name="imo_no" class="form-control" placeholder="Masukkan nombor IMO">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">Pelabuhan Berdaftar</label>
        <input type="text" name="registered_port" class="form-control" placeholder="Contoh: Pelabuhan Klang">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-bold mb-1">Jabatan Laut</label>
        <input type="text" name="marine_department" class="form-control" placeholder="Contoh: Jabatan Laut Malaysia">
    </div>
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

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
