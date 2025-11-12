@php
    $existingReview       = $documentReview ?? $supportDocumentReview ?? null;
    $existingReviewFlag   = optional($existingReview)->support_review_flag;
    $existingSupportFlag  = optional($existingReview)->support_flag;
    $existingAsalFlag     = optional($existingReview)->asal_flag;
    $existingRemarks      = optional($existingReview)->support_remarks;

    $oldSupportReviewFlag = old('support_review_flag', is_null($existingReviewFlag) ? null : ((bool) $existingReviewFlag ? '1' : '0'));
    $oldSupportFlag       = old('support_flag', is_null($existingSupportFlag) ? null : ((bool) $existingSupportFlag ? '1' : '0'));
    $oldAsalFlag          = old('asal_flag', is_null($existingAsalFlag) ? null : ((bool) $existingAsalFlag ? '1' : '0'));
    $oldSupportRemarks    = old('support_remarks', $existingRemarks);
    $showAsal             = $showAsal ?? false;
@endphp

<!-- Sokongan & Ulasan (OLD DESIGN) -->
<div class="card-header mb-3 pl-0">
  <h5 class="fw-bold mb-0">Tindakan: Sokongan &amp; Ulasan</h5>
  <small class="text-muted">
    Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
  </small>
</div>

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required
      @checked($oldSupportReviewFlag === '1')>
    <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0"
      @checked($oldSupportReviewFlag === '0')>
    <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
  </div>
</div>

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection" style="{{ $oldSupportReviewFlag === '1' ? '' : 'display: none;' }}">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-4 gap-4">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag" id="sokong_ya" value="1" @checked($oldSupportFlag === '1')>
      <label class="form-check-label" for="sokong_ya">Sokong</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag" id="sokong_tidak" value="0" @checked($oldSupportFlag === '0')>
      <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
    </div>
  </div>

  @if ($showAsal)
    <div class="mb-3 pl-0">
      <label class="fw-bold mb-0">Pengesahan Vesel Asal <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sila nyatakan sama ada vesel ini adalah asal atau tidak asal</small>
    </div>

    <div class="d-flex mb-4 gap-4">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="asal_flag" id="asal_ya" value="1" @checked($oldAsalFlag === '1')>
        <label class="form-check-label" for="asal_ya">Asal</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="asal_flag" id="asal_tidak" value="0" @checked($oldAsalFlag === '0')>
        <label class="form-check-label" for="asal_tidak">Tidak Asal</label>
      </div>
    </div>
  @endif
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ $oldSupportRemarks }}</textarea>

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_sokongan');
    const semakanTidak = document.getElementById('semakanTidakLengkap_sokongan');
    const section = document.getElementById('sokonganSection');

    if (!semakanLengkap || !semakanTidak || !section) {
      return;
    }

    const supportRadios = [
      document.getElementById('sokong_ya'),
      document.getElementById('sokong_tidak'),
    ].filter(Boolean);

    const asalRadios = [
      document.getElementById('asal_ya'),
      document.getElementById('asal_tidak'),
    ].filter(Boolean);

    const updateRadioState = (radio, lengkap) => {
      radio.required = lengkap;
      radio.disabled = !lengkap;
      if (!lengkap) {
        radio.checked = false;
      }
    };

    function syncSokonganVisibility() {
      const lengkap = semakanLengkap.checked;
      section.style.display = lengkap ? 'block' : 'none';

      supportRadios.forEach((radio) => updateRadioState(radio, lengkap));
      asalRadios.forEach((radio) => updateRadioState(radio, lengkap));
    }

    semakanLengkap.addEventListener('change', syncSokonganVisibility);
    semakanTidak.addEventListener('change', syncSokonganVisibility);

    // Ensure default state reflects current selection (for edit/validation errors)
    syncSokonganVisibility();
  })();
</script>
