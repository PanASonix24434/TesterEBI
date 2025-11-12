<input type="hidden" name="current_tab" value="SEMAKAN DOKUMEN + CADANG">


<h5 class="fw-bold mb-0">Tindakan: Semakan Permohonan, Cadangan Tarikh & Lokasi Pemeriksaan</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda merekod status semakan permohonan yang diterima
    dan, jika lengkap, mencadangkan tarikh serta lokasi pemeriksaan vesel beserta ulasan.
</small>
<hr>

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

<!-- Cadangan Tarikh, Masa & Lokasi Pemeriksaan (only when 'Lengkap') -->
<div id="inspectionDateSection" style="display:none;">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">Cadangan Tarikh & Masa Pemeriksaan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Masukkan tarikh dan masa cadangan untuk pemeriksaan vesel</small>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <input type="date" name="inspection_date" id="dateCadang" class="form-control" min="{{ \Carbon\Carbon::now()->toDateString() }}"
                value="{{ old('inspection_date') }}">
        </div>

        <div class="col-md-6">
            <input type="time" name="inspection_time" id="timeCadang" class="form-control"
                value="{{ old('inspection_time') }}">
        </div>
    </div>

    <div class="mt-4 mb-3">
        <label class="fw-bold mb-0">Cadangan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
        <small class="text-muted">Pilih lokasi cadangan pemeriksaan</small>

        <select name="inspection_place" id="placeCadang" class="form-select mt-2">
            <option value="" selected disabled hidden>Sila pilih tempat pemeriksaan</option>
            <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
            <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
            <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
            <option value="KUANTAN">Kuantan</option>
            <option value="JOHOR">Johor</option>
        </select>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ old('remarks') }}</textarea>

<script>
    function handleSemakanChange() {
        const selected = document.querySelector('input[name="review_flag"]:checked');
        const show = selected && selected.value === '1'; // '1' = Lengkap
        const section = document.getElementById('inspectionDateSection');
        const dateInput = document.getElementById('dateCadang');
        const timeInput = document.getElementById('timeCadang');
        const placeSel = document.getElementById('placeCadang');

        section.style.display = show ? 'block' : 'none';

        // Enforce required only when lengkap
        if (dateInput) dateInput.required = show;
        if (timeInput) timeInput.required = show;
        if (placeSel) placeSel.required = show;

        // Reset when hidden
        if (!show) {
            if (dateInput) dateInput.value = '';
            if (timeInput) timeInput.value = '';
            if (placeSel) placeSel.value = ''; // back to placeholder (value="")
        }
    }

    // Fallback: ensure min date is today even if Blade not applied
    (function ensureMinToday() {
        const dateInput = document.getElementById('dateCadang');
        if (!dateInput) return;
        const today = new Date().toLocaleDateString('en-CA'); // local YYYY-MM-DD
        if (!dateInput.getAttribute('min')) dateInput.setAttribute('min', today);
    })();

    // On load reflect preselected state (e.g., edit mode)
    handleSemakanChange();
</script>
