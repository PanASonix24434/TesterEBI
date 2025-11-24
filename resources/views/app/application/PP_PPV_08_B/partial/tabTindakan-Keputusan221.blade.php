@php
    $stage4Decision           = $stage4DecisionReview ?? $decisionReview ?? null;
    $existingReviewFlagStage4 = optional($stage4Decision)->decision_review_flag_stage4;
    $existingDecisionFlagStage4 = optional($stage4Decision)->decision_flag_stage4;
    $existingRemarksStage4    = optional($stage4Decision)->decision_remarks_stage4;

    $oldDecisionReviewFlagStage4 = old('decision_review_flag_stage4', is_null($existingReviewFlagStage4) ? null : ((bool) $existingReviewFlagStage4 ? '1' : '0'));
    $oldDecisionFlagStage4       = old('decision_flag_stage4', is_null($existingDecisionFlagStage4) ? null : ((bool) $existingDecisionFlagStage4 ? '1' : '0'));
    $oldDecisionRemarksStage4    = old('decision_remarks_stage4', $existingRemarksStage4);
    $shouldShowDecisionSection   = $oldDecisionReviewFlagStage4 === '1';
@endphp

<!-- Keputusan (Stage 4 / Tab 221) -->
<div class="card-header mb-3 pl-0">

  <h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
  <small class="text-muted">
    Pilih hasil semakan dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan adalah lengkap.
  </small>
 </div>
<hr class="mb-3">

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-2 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="decision_review_flag_stage4" id="semakanLengkap_keputusan_stage4" value="1" required
      @checked($oldDecisionReviewFlagStage4 === '1')>
    <label class="form-check-label" for="semakanLengkap_keputusan_stage4">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="decision_review_flag_stage4" id="semakanTidakLengkap_keputusan_stage4" value="0"
      @checked($oldDecisionReviewFlagStage4 === '0')>
    <label class="form-check-label" for="semakanTidakLengkap_keputusan_stage4">Tidak Lengkap</label>
  </div>
</div>

@error('decision_review_flag_stage4')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Keputusan (muncul hanya jika Semakan = Lengkap) -->
<div id="keputusanSection_stage4" style="{{ $shouldShowDecisionSection ? 'block' : 'none' }}">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih keputusan untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-2 gap-4">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="decision_flag_stage4" id="keputusan_lulus_stage4" value="1" @checked($oldDecisionFlagStage4 === '1')>
      <label class="form-check-label" for="keputusan_lulus_stage4">Lulus</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="decision_flag_stage4" id="keputusan_tidak_stage4" value="0" @checked($oldDecisionFlagStage4 === '0')>
      <label class="form-check-label" for="keputusan_tidak_stage4">Tidak Lulus</label>
    </div>
  </div>

  @error('decision_flag_stage4')
    <div class="text-danger small mb-3">{{ $message }}</div>
  @enderror
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
</div>
<textarea name="decision_remarks_stage4" rows="4" class="form-control mb-2" placeholder="Masukkan ulasan..." required>{{ $oldDecisionRemarksStage4 }}</textarea>

@error('decision_remarks_stage4')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
  (function () {
    const semakanLengkap = document.getElementById('semakanLengkap_keputusan_stage4');
    const semakanTidak   = document.getElementById('semakanTidakLengkap_keputusan_stage4');
    const section        = document.getElementById('keputusanSection_stage4');
    const keputusanYa    = document.getElementById('keputusan_lulus_stage4');
    const keputusanTidak = document.getElementById('keputusan_tidak_stage4');
    const keputusanRadios = [keputusanYa, keputusanTidak].filter(Boolean);

    if (!semakanLengkap || !semakanTidak || !section) {
      return;
    }

    function syncKeputusanVisibility() {
      const lengkap = Boolean(semakanLengkap.checked);
      section.style.display = lengkap ? 'block' : 'none';

      keputusanRadios.forEach((radio) => {
        radio.required = lengkap;
        if (!lengkap) {
          radio.checked = false;
        }
      });
    }

    semakanLengkap.addEventListener('change', syncKeputusanVisibility);
    semakanTidak.addEventListener('change', syncKeputusanVisibility);

    syncKeputusanVisibility();
  })();
</script>