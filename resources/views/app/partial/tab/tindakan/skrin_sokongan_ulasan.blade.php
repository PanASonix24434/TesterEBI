@php
  $readonly = $readonly ?? false;
  $existingReview = $existingReview ?? null;

  $reviewFlag = old('support_review_flag');
  if (is_null($reviewFlag) && $existingReview) {
      $reviewFlag = $existingReview->status === 'TIDAK_LENGKAP' ? '0' : '1';
  }

  $supportFlag = old('support_flag');
  if (is_null($supportFlag) && $existingReview) {
      $supportFlag = $existingReview->status === 'SOKONG' ? '1' : ($existingReview->status === 'TIDAK_SOKONG' ? '0' : null);
  }

  $remarksValue = old('support_remarks', $existingReview->remarks ?? '');
  $showSupport = $reviewFlag === '1';
@endphp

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

<div class="d-flex mb-4 gap-4" data-field-label="Semakan Permohonan" data-required="true">
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="support_review_flag"
      id="semakanLengkap_sokongan"
      value="1"
      @checked($reviewFlag === '1')
      @disabled($readonly)
    >
    <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
  </div>
  <div class="form-check">
    <input
      class="form-check-input"
      type="radio"
      name="support_review_flag"
      id="semakanTidakLengkap_sokongan"
      value="0"
      @checked($reviewFlag === '0')
      @disabled($readonly)
    >
    <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
  </div>
</div>

<!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
<div id="sokonganSection" style="display: {{ $showSupport ? 'block' : 'none' }};">
  <div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila berikan sokongan anda untuk permohonan ini</small>
  </div>

  <div class="d-flex mb-4 gap-4" data-field-label="Sokongan Permohonan" data-required="true">
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag"
        id="sokong_ya"
        value="1"
        @checked($supportFlag === '1')
        @disabled($readonly)
      >
      <label class="form-check-label" for="sokong_ya">Sokong</label>
    </div>
    <div class="form-check">
      <input
        class="form-check-input"
        type="radio"
        name="support_flag"
        id="sokong_tidak"
        value="0"
        @checked($supportFlag === '0')
        @disabled($readonly)
      >
      <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
    </div>
  </div>
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
</div>
<textarea
  name="support_remarks"
  rows="4"
  class="form-control mb-4"
  placeholder="Masukkan ulasan..."
  data-field-label="Ulasan Sokongan"
  data-required="true"
  @disabled($readonly)
>{{ $remarksValue }}</textarea>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const reviewYes = document.getElementById('semakanLengkap_sokongan');
    const reviewNo = document.getElementById('semakanTidakLengkap_sokongan');
    const supportSection = document.getElementById('sokonganSection');
    const supportRadios = document.querySelectorAll('input[name="support_flag"]');

    if (!reviewYes || !reviewNo || !supportSection) {
      return;
    }

    const toggleSupport = () => {
      const isComplete = reviewYes.checked;
      supportSection.style.display = isComplete ? 'block' : 'none';

      supportRadios.forEach((radio) => {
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
      reviewYes.addEventListener('change', toggleSupport);
    }
    if (!reviewNo.disabled) {
      reviewNo.addEventListener('change', toggleSupport);
    }

    toggleSupport();
  });
</script>
@endpush
