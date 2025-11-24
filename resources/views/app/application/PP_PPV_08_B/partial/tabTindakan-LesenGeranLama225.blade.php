@php
    $ppv04bNoPin = $ppv04bNoPin ?? null;

    $oldLicenseNoStage2 = old('old_license_no_stage2', optional($ppv04bNoPin)->old_license_no_stage2);
    $oldGrantNoStage2   = old('old_grant_no_stage2', optional($ppv04bNoPin)->old_grant_no_stage2);
@endphp

<h5 class="fw-bold mb-0">Tindakan: Lesen & Geran Lama</h5>
<small class="text-muted">
    Sila masukkan nombor lesen lama dan nombor geran lama untuk tujuan rujukan dan pengesahan.
</small>
<hr>

<div class="row mb-3">
    <!-- No. Lesen Lama -->
    <div class="col-md-6">
        <label class="form-label fw-bold">No. Lesen Lama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="old_license_no_stage2" id="old_license_no_stage2" value="{{ $oldLicenseNoStage2 }}" placeholder="Masukkan nombor lesen lama" required>
        <small class="text-muted">Sila masukkan nombor lesen lama yang sah.</small>
    </div>

    <!-- No. Geran Lama -->
    <div class="col-md-6">
        <label class="form-label fw-bold">No. Geran Lama <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="old_grant_no_stage2" id="old_grant_no_stage2" value="{{ $oldGrantNoStage2 }}" placeholder="Masukkan nombor geran lama" required>
        <small class="text-muted">Sila masukkan nombor geran lama yang sah.</small>
    </div>
</div>
