@php
  $readonly = $readonly ?? false;
  $existingReview = $existingReview ?? null;
  $reviewFlag = old('decision_review_flag');
  $decisionFlag = old('decision_flag');

  if (is_null($reviewFlag) && $existingReview) {
      $reviewFlag = in_array($existingReview->status, ['DILULUSKAN', 'TIDAK_DILULUSKAN']) ? '1' : '0';
  }

  if (is_null($decisionFlag) && $existingReview) {
      if ($existingReview->status === 'DILULUSKAN') {
          $decisionFlag = '1';
      } elseif ($existingReview->status === 'TIDAK_DILULUSKAN') {
          $decisionFlag = '0';
      }
  }

  $remarksValue = old('decision_remarks', $existingReview->remarks ?? '');
  $showDecision = $reviewFlag === '1';
@endphp

<h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
<small class="text-muted">
  Pilih hasil semakan dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan adalah lengkap.
</small>
<hr class="mb-3">

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4" data-field-label="Semakan Permohonan" data-required="true">
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="decision_review_flag"
      id="semakanLengkap_keputusan"
      value="1"
      @checked($reviewFlag === '1')
      @disabled($readonly)
    >
    <label class="form-check-label" for="semakanLengkap_keputusan">Lengkap</label>
  </div>
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="decision_review_flag"
      id="semakanTidakLengkap_keputusan"
      value="0"
      @checked($reviewFlag === '0')
      @disabled($readonly)
    >
    <label class="form-check-label" for="semakanTidakLengkap_keputusan">Tidak Lengkap</label>
  </div>
</div>

<!-- Keputusan (muncul hanya jika Semakan = Lengkap) -->
<div id="keputusanSection" style="display: {{ $showDecision ? 'block' : 'none' }};">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila pilih keputusan untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-4 gap-4" data-field-label="Keputusan Permohonan" data-required="true">
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="decision_flag"
        id="keputusan_lulus"
        value="1"
        @checked($decisionFlag === '1')
        @disabled($readonly)
      >
      <label class="form-check-label" for="keputusan_lulus">Lulus</label>
    </div>
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="decision_flag"
        id="keputusan_tidak"
        value="0"
        @checked($decisionFlag === '0')
        @disabled($readonly)
      >
      <label class="form-check-label" for="keputusan_tidak">Tidak Lulus</label>
    </div>
  </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
</div>
<textarea
  name="decision_remarks"
  rows="4"
  class="form-control mb-4"
  placeholder="Masukkan ulasan..."
  data-field-label="Ulasan Keputusan"
  data-required="true"
  @disabled($readonly)
>{{ $remarksValue }}</textarea>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const reviewYes = document.getElementById('semakanLengkap_keputusan');
    const reviewNo = document.getElementById('semakanTidakLengkap_keputusan');
    const decisionSection = document.getElementById('keputusanSection');
    const decisionRadios = document.querySelectorAll('input[name="decision_flag"]');

    if (!reviewYes || !reviewNo || !decisionSection) {
      return;
    }

    const toggleDecision = () => {
      const isComplete = reviewYes.checked;
      decisionSection.style.display = isComplete ? 'block' : 'none';

      decisionRadios.forEach((radio) => {
        if (radio.disabled) {
          return;
        }
        radio.required = isComplete;
        if (!isComplete) {
          radio.checked = false;
        }
      });
    };

    if (!reviewYes.disabled) {
      reviewYes.addEventListener('change', toggleDecision);
    }

    if (!reviewNo.disabled) {
      reviewNo.addEventListener('change', toggleDecision);
    }

    toggleDecision();
  });
</script>
@endpush
