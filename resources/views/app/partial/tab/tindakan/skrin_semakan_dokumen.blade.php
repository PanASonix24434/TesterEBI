
@php
    $readonly = $readonly ?? false;
    $existingReview = $existingReview ?? null;
    $selectedReviewFlag = old('review_flag');

    if (is_null($selectedReviewFlag) && $existingReview) {
        $selectedReviewFlag = $existingReview->status === 'LENGKAP' ? '1' : '0';
    }

    $remarksValue = old('remarks', $existingReview->remarks ?? '');
    $shouldShowDate = $selectedReviewFlag === '1';
@endphp

<h5 class="fw-bold mb-0">Tindakan: Semakan Permohonan &amp; Cadangan Tarikh Pemeriksaan</h5>
<small class="text-muted">
    Bahagian ini membolehkan anda merekod status semakan permohonan yang diterima
    dan, jika lengkap, mencadangkan tarikh pemeriksaan vesel.
</small>
<hr>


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
            name="review_flag"
            id="semakan_1"
            value="1"
            @checked($selectedReviewFlag === '1')
            @disabled($readonly)
        >
        <label class="form-check-label" for="semakan_1">Lengkap</label>
    </div>
    <div class="form-check">
        <input
            class="form-check-input"
            type="radio"
            name="review_flag"
            id="semakan_2"
            value="0"
            @checked($selectedReviewFlag === '0')
            @disabled($readonly)
        >
        <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
    </div>
</div>

<!-- Cadangan Tarikh Pemeriksaan Vesel (only when 'Lengkap') -->
<div id="inspectionDateSection" style="display: {{ $shouldShowDate ? 'block' : 'none' }};">
    <div class="mb-3 pl-0">
        <label class="fw-bold mb-0">
            Cadangan Tarikh Pemeriksaan <span class="text-danger">*</span>
        </label><br>
        <small class="text-muted">Masukkan tarikh cadangan untuk pemeriksaan vesel</small>
    </div>

    <input
        type="date"
        name="inspection_date"
        id="dateCadang"
        class="form-control mb-4"
        min="{{ \Carbon\Carbon::now()->toDateString() }}"
        value="{{ old('inspection_date', optional($existingReview)->inspection_date) }}"
        data-field-label="Cadangan Tarikh Pemeriksaan"
        @disabled($readonly)
    >
</div>

<!-- Ulasan -->
<div class="mb-3 pl-0">
    <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea
    name="remarks"
    rows="4"
    class="form-control mb-4"
    placeholder="Masukkan ulasan..."
    data-field-label="Ulasan"
    data-required="true"
    @disabled($readonly)
>{{ $remarksValue }}</textarea>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const radioInputs = document.querySelectorAll('input[name="review_flag"]');
    const section = document.getElementById('inspectionDateSection');
    const dateInput = document.getElementById('dateCadang');

    if (!radioInputs.length || !section) {
      return;
    }

    const toggleSection = () => {
      const selected = document.querySelector('input[name="review_flag"]:checked');
      const shouldShow = selected && selected.value === '1';
      section.style.display = shouldShow ? 'block' : 'none';
      if (!shouldShow && dateInput && !dateInput.disabled) {
        dateInput.value = '';
      }
    };

    radioInputs.forEach((radio) => {
      if (!radio.disabled) {
        radio.addEventListener('change', toggleSection);
      }
    });

    toggleSection();
  });
</script>
@endpush
