

<h5 class="fw-bold mb-0">Tindakan: Semakan Permohonan & Cadangan Tarikh Pemeriksaan</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda merekod status semakan permohonan yang diterima
    dan, jika lengkap, mencadangkan tarikh pemeriksaan vesel.
</small>
<hr>

<!-- Lokasi Pemeriksaan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih lokasi pemeriksaan</small>
</div>

<div class="d-flex mb-3 gap-4">
    <div class="form-check">
        <input
            class="form-check-input"
            type="radio"
            name="inspection_scope"
            id="lokasi_dalam"
            value="DOMESTIC"
            @checked(old('inspection_scope') === 'DOMESTIC')
            required
        >
        <label class="form-check-label" for="lokasi_dalam">Dalam Negara</label>
    </div>
    <div class="form-check">
        <input
            class="form-check-input"
            type="radio"
            name="inspection_scope"
            id="lokasi_luar"
            value="OVERSEAS"
            @checked(old('inspection_scope') === 'OVERSEAS')
            required
        >
        <label class="form-check-label" for="lokasi_luar">Luar Negara</label>
    </div>
</div>


<!-- Semakan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakan_1" value="1" onchange="handleSemakanChange()">
        <label class="form-check-label" for="semakan_1">Lengkap</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="review_flag" id="semakan_2" value="0" onchange="handleSemakanChange()">
        <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
    </div>
</div>

<!-- Cadangan Tarikh Pemeriksaan Vesel (only when 'Lengkap') -->
<div id="inspectionDateSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">
            Cadangan Tarikh Pemeriksaan  <span class="text-danger">*</span>
        </label><br>
        <small class="text-muted">Masukkan tarikh cadangan untuk pemeriksaan vesel</small>
    </div>

    <input type="date" name="inspection_date" id="dateCadang" class="form-control mb-4" min="{{ \Carbon\Carbon::now()->toDateString() }}">
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..."></textarea>

<script>
    function handleSemakanChange() {
        const selected = document.querySelector('input[name="review_flag"]:checked');
        const show = selected && selected.value === '1'; // '1' = Lengkap
        const section = document.getElementById('inspectionDateSection');
        const dateInput = document.getElementById('dateCadang');

        section.style.display = show ? 'block' : 'none';
        if (!show && dateInput) dateInput.value = '';
    }

    // Fallback: ensure min date is today even if Blade not applied
    (function ensureMinToday() {
        const dateInput = document.getElementById('dateCadang');
        if (!dateInput) return;
        const today = new Date().toISOString().split('T')[0];
        if (!dateInput.getAttribute('min')) dateInput.setAttribute('min', today);
    })();

    // If page loads with a preselected value (e.g., when editing), reflect it:
    handleSemakanChange();
</script>
