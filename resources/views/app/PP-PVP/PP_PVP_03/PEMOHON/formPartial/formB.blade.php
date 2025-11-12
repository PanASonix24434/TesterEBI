<input type="hidden" name="current_form" value="formB">
 

@php
    $originalArea = $originalArea ?? ($application->atf_original_area ?? '-');
    $originalSpecies = $originalSpecies ?? ($application->atf_original_species ?? '-');
@endphp

{{-- ===================== Maklumat ATF ===================== --}}
<div>
    <h5 class="fw-bold mb-0">Maklumat ATF</h5>
    <small class="text-muted d-block mb-2">
        Isikan perubahan kawasan tangkapan dan spesies ikan.
    </small>
    <hr>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label mb-1" for="orig_area">Kawasan Tangkapan Asal</label>
        <input id="orig_area" type="text" class="form-control" name="orig_area" value="{{ $originalArea }}" readonly
            aria-describedby="orig_area_help">
        <small id="orig_area_help" class="text-muted">Rujukan rekod semasa.</small>
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1" for="orig_species">Spesies Ikan Asal</label>
        <input id="orig_species" type="text" class="form-control" name="orig_species" value="{{ $originalSpecies }}" readonly
            aria-describedby="orig_species_help">
        <small id="orig_species_help" class="text-muted">Rujukan rekod semasa.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="new_catch_area">Kawasan Tangkapan Baru <span class="text-danger">*</span></label>
        <input id="new_catch_area" type="text" class="form-control" name="new_catch_area" placeholder="Contoh: Zon B - Perairan Kuala Kedah"
            required aria-describedby="new_catch_area_help">
        <small id="new_catch_area_help" class="text-muted">Nyatakan kawasan baharu yang dipohon.</small>
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1" for="new_species">Spesies Ikan Baru <span class="text-danger">*</span></label>
        <input id="new_species" type="text" class="form-control" name="new_species" placeholder="Contoh: Kembung, Selar, Tenggiri" required
            aria-describedby="new_species_help">
        <small id="new_species_help" class="text-muted">Senaraikan spesies utama.</small>
    </div>
</div>

{{-- ===================== Dokumen ===================== --}}
<div>
    <h5 class="fw-bold mb-0">Dokumen</h5>
    <small class="text-muted d-block mb-2">
        Muat naik dokumen berkaitan. Diterima: PDF/JPG/PNG (maksimum 10MB setiap fail).
    </small>
    <hr>
</div>

<div class="row g-4 mb-3">
    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_show_cause">Surat Tunjuk Sebab <span class="text-danger">*</span></label>
        <input id="doc_show_cause" type="file" class="form-control" name="doc_show_cause" accept=".pdf,.jpg,.jpeg,.png" required
            aria-describedby="doc_show_cause_help">
        <small id="doc_show_cause_help" class="text-muted">Surat rasmi memohon perubahan.</small>
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_supporting">Dokumen Sokongan <span class="text-danger">*</span></label>
        <input id="doc_supporting" type="file" class="form-control" name="doc_supporting" accept=".pdf,.jpg,.jpeg,.png" required
            aria-describedby="doc_supporting_help">
        <small id="doc_supporting_help" class="text-muted">Contoh: bukti hasil tangkapan, surat pengesahan.</small>
    </div>
</div>

<hr class="my-1">

<div class="form-check mb-4 mt-4 text-center">
    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration" aria-describedby="decl_help">
    <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
        undang-undang boleh dikenakan ke atas saya.
    </label>
</div>

<div class="text-center">
    <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button>
</div>

<script>
    (function() {
        const chk = document.getElementById('declarationCheckbox');
        const btn = document.getElementById('submitBtn');

        function sync() {
            btn.disabled = !chk.checked;
        }
        chk.addEventListener('change', sync);
        sync();
    })();
</script>
