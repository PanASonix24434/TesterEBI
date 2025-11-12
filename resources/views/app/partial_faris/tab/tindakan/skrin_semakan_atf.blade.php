<input type="hidden" name="current_tab" value="SEMAKAN ATF">

<div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan ATF</h5>
    <small class="text-muted">Bahagian ini membolehkan anda mengemaskini ulasan dan syarat ATF.</small>
</div>

<!-- Syarat ATF -->
<div id="groupAtf" class="mb-3 pl-0">
    <label class="fw-bold mb-0">Syarat ATF <span class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih syarat ATF untuk permohonan ini</small>

    <div class="d-flex mt-2 gap-4">
        <div class="form-check">
            <input class="form-check-input" type="radio" name="atf_condition" id="atf_kekal" value="kekal" required
                {{ old('atf_condition') === 'kekal' ? 'checked' : '' }}>
            <label class="form-check-label" for="atf_kekal">Kekal syarat asal ATF</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="atf_condition" id="atf_tukar" value="tukar"
                {{ old('atf_condition') === 'tukar' ? 'checked' : '' }}>
            <label class="form-check-label" for="atf_tukar">Tukar syarat ATF</label>
        </div>
    </div>
</div>

<!-- Kawasan & Spesies (only if ATF = Tukar) -->
<div id="groupIkan" class="row g-3 mb-3" style="display:none;">
    <div class="col-md-6">
        <label for="kawasan_penangkapan_ikan" class="fw-bold mb-1">
            Kawasan Penangkapan Ikan <span class="text-danger">*</span>
        </label>
        <select id="kawasan_penangkapan_ikan" name="kawasan_penangkapan_ikan" class="form-select" disabled>
            <option value="" selected disabled>— Pilih kawasan —</option>
            <option value="ZON_A" @selected(old('kawasan_penangkapan_ikan') === 'ZON_A')>Zon A (Pantai Barat)</option>
            <option value="ZON_B" @selected(old('kawasan_penangkapan_ikan') === 'ZON_B')>Zon B (Pantai Timur)</option>
            <option value="KEDAH" @selected(old('kawasan_penangkapan_ikan') === 'KEDAH')>Kedah – Perairan Kuala Kedah</option>
            <option value="TERENG" @selected(old('kawasan_penangkapan_ikan') === 'TERENG')>Terengganu – Perairan Kuala Terengganu</option>
            <option value="SABAH" @selected(old('kawasan_penangkapan_ikan') === 'SABAH')>Sabah – Perairan Semporna</option>
            <option value="SARAW" @selected(old('kawasan_penangkapan_ikan') === 'SARAW')>Sarawak – Perairan Bintulu</option>
        </select>
    </div>

    <div class="col-md-6">
        <label for="spesies_ikan" class="fw-bold mb-1">
            Spesies Ikan <span class="text-danger">*</span>
        </label>
        <select id="spesies_ikan" name="spesies_ikan" class="form-select" disabled>
            <option value="" selected disabled>— Pilih spesies —</option>
            <option value="KEMBUNG" @selected(old('spesies_ikan') === 'KEMBUNG')>Ikan Kembung</option>
            <option value="TONGKOL" @selected(old('spesies_ikan') === 'TONGKOL')>Ikan Tongkol</option>
            <option value="SELAR" @selected(old('spesies_ikan') === 'SELAR')>Ikan Selar</option>
            <option value="KERISI" @selected(old('spesies_ikan') === 'KERISI')>Ikan Kerisi</option>
            <option value="SIAKAP" @selected(old('spesies_ikan') === 'SIAKAP')>Ikan Siakap</option>
            <option value="MERAH" @selected(old('spesies_ikan') === 'MERAH')>Ikan Merah</option>
        </select>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan permohonan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-3" placeholder="Masukkan ulasan..." required>{{ old('remarks') }}</textarea>

<!-- jQuery Behaviour -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script>
    $(function() {
        const $atf = $('input[name="atf_condition"]');
        const $groupIkan = $('#groupIkan');
        const $kawasan = $('#kawasan_penangkapan_ikan');
        const $spesies = $('#spesies_ikan');

        function resetSelect($el) {
            $el.val('');
        }

        function syncUI() {
            const atfVal = $atf.filter(':checked').val(); // 'kekal' | 'tukar'
            const showIkan = atfVal === 'tukar';

            $groupIkan.toggle(showIkan);
            $kawasan.add($spesies)
                .prop('disabled', !showIkan)
                .prop('required', showIkan);

            if (!showIkan) {
                resetSelect($kawasan);
                resetSelect($spesies);
            }
        }

        $atf.on('change', syncUI);
        syncUI();
    });
</script>
