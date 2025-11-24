<input type="hidden" name="current_tab" value="LESEN LAMA + ATF">

<h5 class="fw-bold mb-0">Tindakan: Nombor SSD Lesen Lama</h5>
<small class="text-muted">
    Sila masukkan nombor SSD lesen lama dan nombor ATF lama untuk tujuan rujukan dan pengesahan.
</small>
<hr>

<div class="row mb-3">
    {{-- No. Lesen Lama --}}
    <div class="col-md-6">
        <label class="form-label fw-bold">
            Lesen Lama <span class="text-danger">*</span>
        </label>
        <input type="text"
               class="form-control"
               name="old_license_no"
               placeholder="Masukkan nombor SSD lesen lama"
               required>
        <small class="text-muted">Sila masukkan nombor lesen lama yang sah.</small>
    </div>

    {{-- No. ATF Lama --}}
    <div class="col-md-6">
        <label class="form-label fw-bold">
            No. ATF Lama <span class="text-danger">*</span>
        </label>
        <input type="text"
               class="form-control"
               name="old_atf_no"
               placeholder="Masukkan nombor ATF lama"
               required>
        <small class="text-muted">Sila masukkan nombor ATF lama yang didaftarkan sebelum ini.</small>
    </div>
</div>
