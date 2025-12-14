@php
    $stage2Review              = $stage2DocumentReview ?? $documentReviewStage2 ?? $documentReview ?? null;
    $existingReviewFlagStage2  = optional($stage2Review)->support_review_flag_stage2;
    $existingSupportFlagStage2 = optional($stage2Review)->support_flag_stage2;
    $existingAsalFlagStage2    = optional($stage2Review)->asal_flag_stage2;
    $existingRemarksStage2     = optional($stage2Review)->support_remarks_stage2;

    $oldSupportReviewFlagStage2 = old('support_review_flag_stage2', is_null($existingReviewFlagStage2) ? null : ((bool) $existingReviewFlagStage2 ? '1' : '0'));
    $oldSupportFlagStage2       = old('support_flag_stage2', is_null($existingSupportFlagStage2) ? null : ((bool) $existingSupportFlagStage2 ? '1' : '0'));
    $oldAsalFlagStage2          = old('asal_flag_stage2', is_null($existingAsalFlagStage2) ? null : ((bool) $existingAsalFlagStage2 ? '1' : '0'));
    $oldSupportRemarksStage2    = old('support_remarks_stage2', $existingRemarksStage2);
    $showAsalStage2             = $showAsalStage2 ?? $showAsal ?? false;
    $shouldShowSupportStage2    = $oldSupportReviewFlagStage2 === '1';
@endphp

<!-- Sokongan & Ulasan (Stage 2 / Tab 219) -->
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
      name="support_review_flag_stage2"
      id="semakanLengkap_sokongan_stage2"
      value="1"
      required
      @checked($oldSupportReviewFlagStage2 === '1')
    >
    <label class="form-check-label" for="semakanLengkap_sokongan_stage2">Lengkap</label>
  </div>
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="support_review_flag_stage2"
      id="semakanTidakLengkap_sokongan_stage2"
      value="0"
      @checked($oldSupportReviewFlagStage2 === '0')
    >
    <label class="form-check-label" for="semakanTidakLengkap_sokongan_stage2">Tidak Lengkap</label>
  </div>
</div>

@error('support_review_flag_stage2')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection_stage2" style="{{ $shouldShowSupportStage2 ? 'block' : 'none' }}">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-2 gap-4">
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag_stage2"
        id="sokong_ya_stage2"
        value="1"
        @checked($oldSupportFlagStage2 === '1')
      >
      <label class="form-check-label" for="sokong_ya_stage2">Sokong</label>
    </div>
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag_stage2"
        id="sokong_tidak_stage2"
        value="0"
        @checked($oldSupportFlagStage2 === '0')
      >
      <label class="form-check-label" for="sokong_tidak_stage2">Tidak Sokong</label>
    </div>
  </div>

    @error('support_flag_stage2')
    <div class="text-danger small mb-3">{{ $message }}</div>
  @enderror
  
  @if ($showAsalStage2)
    <div class="mb-3 pl-0">
      <label class="fw-bold mb-0">Pengesahan Vesel Asal <span class="text-danger">*</span></label><br>
      <small class="text-muted">Sila nyatakan sama ada vesel ini adalah asal atau tidak asal</small>
    </div>

    <div class="d-flex mb-2 gap-4">
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="asal_flag_stage2"
          id="asal_ya_stage2"
          value="1"
          @checked($oldAsalFlagStage2 === '1')
        >
        <label class="form-check-label" for="asal_ya_stage2">Asal</label>
      </div>
      <div class="form-check">
        <input
          class="form-check-input"
          type="radio"
          name="asal_flag_stage2"
          id="asal_tidak_stage2"
          value="0"
          @checked($oldAsalFlagStage2 === '0')
        >
        <label class="form-check-label" for="asal_tidak_stage2">Tidak Asal</label>
      </div>
    </div>

@error('asal_flag_stage2')
      <div class="text-danger small mb-3">{{ $message }}</div>
    @enderror
    @endif
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea name="support_remarks_stage2" rows="4" class="form-control mb-2" placeholder="Masukkan ulasan..." required>{{ $oldSupportRemarksStage2 }}</textarea>

@error('support_remarks_stage2')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_sokongan_stage2');
    const semakanTidak = document.getElementById('semakanTidakLengkap_sokongan_stage2');
    const section = document.getElementById('sokonganSection_stage2');

    if (!semakanLengkap || !semakanTidak || !section) {
      return;
    }

    const supportRadios = [
      document.getElementById('sokong_ya_stage2'),
      document.getElementById('sokong_tidak_stage2'),
    ].filter(Boolean);

    const asalRadios = [
      document.getElementById('asal_ya_stage2'),
      document.getElementById('asal_tidak_stage2'),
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
