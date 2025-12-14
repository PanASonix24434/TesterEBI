<div class="mb-3">

    <h5 class="fw-bold mb-0">Tindakan: Perakuan Pegawai</h5>
    <small class="text-muted">
        Nyatakan ulasan anda terhadap pemeriksaan ini.
    </small>
    <hr class="mb-3">

    <!-- Ulasan -->
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
    </div>
    <textarea name="declaration" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

    <hr class="mb-3">

    <!-- Checkbox for Agreement -->
    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
    <label class="form-check-label fw-semibold text-secondary mb-3" for="declarationCheckbox">
        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
        undang-undang boleh dikenakan ke atas saya.
    </label>

    <div class="text-center">
        <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button>
    </div>
</div>

<script>
    const checkbox = document.getElementById('declarationCheckbox');
    const submitBtn = document.getElementById('submitBtn');

    checkbox.addEventListener('change', function() {
        submitBtn.disabled = !this.checked;
    });
</script>
