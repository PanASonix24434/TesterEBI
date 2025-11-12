<input type="hidden" name="current_tab" value="LESEN LAMA + KESIHATAN">

<h5 class="fw-bold mb-0">Tindakan: Semakan & Pengesahan Pemohon</h5>
<small class="text-muted">
    Sila lengkapkan maklumat pemohon termasuk nombor lesen lama, status kesihatan, dan ulasan untuk tujuan semakan serta pengesahan.
</small>
<hr>

<div class="row mb-3">
    <!-- No. Lesen Lama -->
    <div class="col-md-6">
        <label class="form-label fw-bold">Lesen Lama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="old_license_no" placeholder="Masukkan nombor ssd lesen lama" required>
        <small class="text-muted">Sila masukkan nombor lesen lama yang sah.</small>
    </div>
</div>

<hr class="my-3">

<!-- Kesihatan Pemohon -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Kesihatan Pemohon <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih status kesihatan pemohon</small>
</div>

<div class="d-flex mb-4 gap-4">
    <div class="form-check">
        <input class="form-check-input" type="radio" name="health_status" id="kesihatan_sihat" value="1" required>
        <label class="form-check-label" for="kesihatan_sihat">Sihat</label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="radio" name="health_status" id="kesihatan_tidak" value="0">
        <label class="form-check-label" for="kesihatan_tidak">Tidak Sihat</label>
    </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
    <textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
</div>
