@php
    $stage3Review              = $stage3DocumentReview ?? $documentReviewStage3 ?? $documentReview ?? null;
    $existingReviewFlagStage3  = optional($stage3Review)->support_review_flag_stage3;
    $existingSupportFlagStage3 = optional($stage3Review)->support_flag_stage3;
    $existingAsalFlagStage3    = optional($stage3Review)->asal_flag_stage3;
    $existingRemarksStage3     = optional($stage3Review)->support_remarks_stage3;

    $oldSupportReviewFlagStage3 = old('support_review_flag_stage3', is_null($existingReviewFlagStage3) ? null : ((bool) $existingReviewFlagStage3 ? '1' : '0'));
    $oldSupportFlagStage3       = old('support_flag_stage3', is_null($existingSupportFlagStage3) ? null : ((bool) $existingSupportFlagStage3 ? '1' : '0'));
    $oldAsalFlagStage3          = old('asal_flag_stage3', is_null($existingAsalFlagStage3) ? null : ((bool) $existingAsalFlagStage3 ? '1' : '0'));
    $oldSupportRemarksStage3    = old('support_remarks_stage3', $existingRemarksStage3);
    $showAsalStage3             = $showAsalStage3 ?? $showAsal ?? false;
    $shouldShowSupportStage3    = $oldSupportReviewFlagStage3 === '1';
@endphp

<!-- Sokongan & Ulasan (Stage 3 / Tab 220) -->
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
    <input
      class="form-check-input"
      type="radio"
      name="support_review_flag_stage3"
      id="semakanLengkap_sokongan_stage3"
      value="1"
      required
      @checked($oldSupportReviewFlagStage3 === '1')
    >
    <label class="form-check-label" for="semakanLengkap_sokongan_stage3">Lengkap</label>
  </div>
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="support_review_flag_stage3"
      id="semakanTidakLengkap_sokongan_stage3"
      value="0"
      @checked($oldSupportReviewFlagStage3 === '0')
    >
    <label class="form-check-label" for="semakanTidakLengkap_sokongan_stage3">Tidak Lengkap</label>
  </div>
</div>

@error('support_review_flag_stage3')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection_stage3" style="{{ $shouldShowSupportStage3 ? 'block' : 'none' }}">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-2 gap-4">
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag_stage3"
        id="sokong_ya_stage3"
        value="1"
        @checked($oldSupportFlagStage3 === '1')
      >
      <label class="form-check-label" for="sokong_ya_stage3">Sokong</label>
    </div>
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag_stage3"
        id="sokong_tidak_stage3"
        value="0"
        @checked($oldSupportFlagStage3 === '0')
      >
      <label class="form-check-label" for="sokong_tidak_stage3">Tidak Sokong</label>
    </div>
  </div>

  @error('support_flag_stage3')
    <div class="text-danger small mb-3">{{ $message }}</div>
  @enderror
  
  @if ($showAsalStage3)
    <div class="mb-3 pl-0">
      <label class="fw-bold mb-0">Pengesahan Vesel Asal <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sila nyatakan sama ada vesel ini adalah asal atau tidak asal</small>
    </div>

    <div class="d-flex mb-2 gap-4">
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="asal_flag_stage3"
          id="asal_ya_stage3"
          value="1"
          @checked($oldAsalFlagStage3 === '1')
        >
        <label class="form-check-label" for="asal_ya_stage3">Asal</label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="asal_flag_stage3"
          id="asal_tidak_stage3"
          value="0"
          @checked($oldAsalFlagStage3 === '0')
        >
        <label class="form-check-label" for="asal_tidak_stage3">Tidak Asal</label>
      </div>
    </div>
    
    @error('asal_flag_stage3')
      <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror
  @endif
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks_stage3" rows="4" class="form-control mb-2" placeholder="Masukkan ulasan..." required>{{ $oldSupportRemarksStage3 }}</textarea>

@error('support_remarks_stage3')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_sokongan_stage3');
    const semakanTidak = document.getElementById('semakanTidakLengkap_sokongan_stage3');
    const section = document.getElementById('sokonganSection_stage3');

    if (!semakanLengkap || !semakanTidak || !section) {
      return;
    }

    const supportRadios = [
      document.getElementById('sokong_ya_stage3'),
      document.getElementById('sokong_tidak_stage3'),
    ].filter(Boolean);

    const asalRadios = [
      document.getElementById('asal_ya_stage3'),
      document.getElementById('asal_tidak_stage3'),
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
