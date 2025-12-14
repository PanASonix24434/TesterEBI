@php
    $stage1Review             = $stage1DocumentReview ?? $documentReviewStage1 ?? $documentReview ?? null;
    $existingReviewFlagStage1 = optional($stage1Review)->support_review_flag_stage1;
    $existingSupportFlagStage1 = optional($stage1Review)->support_flag_stage1;
    $existingAsalFlagStage1   = optional($stage1Review)->asal_flag_stage1;
    $existingRemarksStage1    = optional($stage1Review)->support_remarks_stage1;

    $oldSupportReviewFlagStage1 = old('support_review_flag_stage1', is_null($existingReviewFlagStage1) ? null : ((bool) $existingReviewFlagStage1 ? '1' : '0'));
    $oldSupportFlagStage1       = old('support_flag_stage1', is_null($existingSupportFlagStage1) ? null : ((bool) $existingSupportFlagStage1 ? '1' : '0'));
    $oldAsalFlagStage1          = old('asal_flag_stage1', is_null($existingAsalFlagStage1) ? null : ((bool) $existingAsalFlagStage1 ? '1' : '0'));
    $oldSupportRemarksStage1    = old('support_remarks_stage1', $existingRemarksStage1);
    $showAsalStage1             = $showAsalStage1 ?? $showAsal ?? false;
    $shouldShowSupportStage1    = $oldSupportReviewFlagStage1 === '1';
@endphp

<!-- Sokongan & Ulasan (Stage 1 / Tab 218) -->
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

<div class="d-flex mb-2 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="support_review_flag_stage1" id="semakanLengkap_sokongan_stage1" value="1" required
      @checked($oldSupportReviewFlagStage1 === '1')>
    <label class="form-check-label" for="semakanLengkap_sokongan_stage1">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="support_review_flag_stage1" id="semakanTidakLengkap_sokongan_stage1" value="0"
      @checked($oldSupportReviewFlagStage1 === '0')>
    <label class="form-check-label" for="semakanTidakLengkap_sokongan_stage1">Tidak Lengkap</label>
  </div>
</div>

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection_stage1" style="{{ $shouldShowSupportStage1 ? 'block' : 'none' }}">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-2 gap-4">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag_stage1" id="sokong_ya_stage1" value="1" @checked($oldSupportFlagStage1 === '1')>
      <label class="form-check-label" for="sokong_ya_stage1">Sokong</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="support_flag_stage1" id="sokong_tidak_stage1" value="0" @checked($oldSupportFlagStage1 === '0')>
      <label class="form-check-label" for="sokong_tidak_stage1">Tidak Sokong</label>
    </div>
  </div>

  @if ($showAsalStage1)
    <div class="mb-3 pl-0">
      <label class="fw-bold mb-0">Pengesahan Vesel Asal <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sila nyatakan sama ada vesel ini adalah asal atau tidak asal</small>
    </div>

    <div class="d-flex mb-2 gap-4">
      <div class="form-check">
        <input class="form-check-input" type="radio" name="asal_flag_stage1" id="asal_ya_stage1" value="1" @checked($oldAsalFlagStage1 === '1')>
        <label class="form-check-label" for="asal_ya_stage1">Asal</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="asal_flag_stage1" id="asal_tidak_stage1" value="0" @checked($oldAsalFlagStage1 === '0')>
        <label class="form-check-label" for="asal_tidak_stage1">Tidak Asal</label>
      </div>
    </div>
  @endif
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks_stage1" rows="4" class="form-control mb-2" placeholder="Masukkan ulasan..." required>{{ $oldSupportRemarksStage1 }}</textarea>

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_sokongan_stage1');
    const semakanTidak = document.getElementById('semakanTidakLengkap_sokongan_stage1');
    const section = document.getElementById('sokonganSection_stage1');

    if (!semakanLengkap || !semakanTidak || !section) {
      return;
    }

    const supportRadios = [
      document.getElementById('sokong_ya_stage1'),
      document.getElementById('sokong_tidak_stage1'),
    ].filter(Boolean);

    const asalRadios = [
      document.getElementById('asal_ya_stage1'),
      document.getElementById('asal_tidak_stage1'),
    ].filter(Boolean);

    const updateRadioState = (radio, lengkap) => {
      radio.required = lengkap;
      if (!lengkap) {
        radio.checked = false;
      }
    };

    function syncSokonganVisibility() {
      const lengkap = Boolean(semakanLengkap.checked);
      section.style.display = lengkap ? 'block' : 'none';

      supportRadios.forEach((radio) => updateRadioState(radio, lengkap));
      asalRadios.forEach((radio) => updateRadioState(radio, lengkap));
    }

    semakanLengkap.addEventListener('change', syncSokonganVisibility);
    semakanTidak.addEventListener('change', syncSokonganVisibility);

    syncSokonganVisibility();
  })();
</script>
