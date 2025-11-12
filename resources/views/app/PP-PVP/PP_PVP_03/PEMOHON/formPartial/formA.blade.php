<input type="hidden" name="current_form" value="formA">
 
@php
    $ownerName = $ownerName ?? ($application->owner_name ?? '-');
    $ownerId = $ownerId ?? ($application->owner_ic_or_reg ?? '-'); // IC or company reg
@endphp

{{-- ===================== Maklumat Umum ===================== --}}
<div>
    <h5 class="fw-bold mb-0">Maklumat Umum</h5>
    <small class="text-muted d-block mb-2">
        Maklumat pemohon dipaparkan daripada rekod sedia ada untuk semakan.
    </small>
    <hr>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label class="form-label mb-1" for="owner_name">Nama Pemilik Vesel (Individu / Syarikat)</label>
        <input id="owner_name" type="text" class="form-control" name="owner_name" value="{{ $ownerName }}" aria-describedby="owner_name_help">
        <small id="owner_name_help" class="text-muted">Rujuk nama pada rekod pendaftaran.</small>
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1" for="owner_identifier">No IC / No. Syarikat</label>
        <input id="owner_identifier" type="text" class="form-control" name="owner_identifier" value="{{ $ownerId }}"
            aria-describedby="owner_identifier_help">
        <small id="owner_identifier_help" class="text-muted">No. pengenalan pemilik atau entiti berdaftar.</small>
    </div>
</div>

{{-- ===================== Dokumen Berkaitan ===================== --}}
<div>
    <h5 class="fw-bold mb-0">Dokumen Berkaitan</h5>
    <small class="text-muted d-block mb-2">
        Muat naik salinan dokumen yang jelas dan terkini. Diterima: PDF/JPG/PNG (maksimum 10MB setiap fail).
        Keperluan dokumen mungkin berbeza mengikut jenis pemohon.
    </small>
    <hr>
</div>

<div class="row g-4 mb-3">
    {{-- Sdn Bhd --}}
    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_company_reg_sdn">Dokumen Pendaftaran Syarikat</label>
        <input id="doc_company_reg_sdn" type="file" class="form-control" name="doc_company_reg_sdn" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_company_reg_sdn_help">
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_form_49">Borang Maklumat Pengarah / Borang 49</label>
        <input id="doc_form_49" type="file" class="form-control" name="doc_form_49" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_form_49_help">
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_form_24">Borang Maklumat Pemegang Saham / Borang 24</label>
        <input id="doc_form_24" type="file" class="form-control" name="doc_form_24" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_form_24_help">
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_form_44">Borang Maklumat Alamat Berdaftar / Borang 44</label>
        <input id="doc_form_44" type="file" class="form-control" name="doc_form_44" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_form_44_help">
    </div>

    {{-- Enterprise --}}
    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_business_reg_ent">Dokumen Pendaftaran Perniagaan</label>
        <input id="doc_business_reg_ent" type="file" class="form-control" name="doc_business_reg_ent" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_business_reg_ent_help">
    </div>

    {{-- Universal --}}
    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_fisher_card_zon_b">Kad Pendaftaran Nelayan</label>
        <input id="doc_fisher_card_zon_b" type="file" class="form-control" name="doc_fisher_card_zon_b" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_fisher_card_help">
    </div>

    <div class="col-md-6">
        <label class="form-label mb-1" for="doc_declaration">Pengisytiharan Pendaratan Dalam Tempoh Setahun</label>
        <input id="doc_declaration" type="file" class="form-control" name="doc_declaration" accept=".pdf,.jpg,.jpeg,.png"
            aria-describedby="doc_c2_help">
    </div>
</div>

<hr class="my-1">

<div class="form-check mb-4 mt-4 text-center">
    <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration" aria-describedby="decl_help">
    <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
        undang-undang boleh dikenakan ke atas saya.
    </label></div>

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
