@php
    $ppv04bNoPin = $ppv04bNoPin ?? null;

    $sessionPin = session('generated_pin');
    $currentPin = $sessionPin ?: optional($ppv04bNoPin)->pin_code;
    $pinGeneratedAt = optional($ppv04bNoPin?->pin_generated_at)->format('d/m/Y H:i');

    $storedReviewFlagStage1 = optional($ppv04bNoPin)->review_flag_stage1;
    $reviewFlagStage1 = old(
        'review_flag_stage1',
        $storedReviewFlagStage1 === null
            ? null
            : ((bool) $storedReviewFlagStage1 ? '1' : '0')
    );

    $storedPelupusanStage1 = optional($ppv04bNoPin)->pelupusan_status_stage1;
    $pelupusanStage1 = old('pelupusan_status_stage1', $storedPelupusanStage1);

    $remarksStage1 = old('remarks_stage1', optional($ppv04bNoPin)->remarks_stage1);

    $statusMapStage1 = [
        'selesai'        => ['label' => 'Selesai', 'badge' => 'bg-success'],
        'belum_selesai'  => ['label' => 'Belum Selesai', 'badge' => 'bg-warning text-dark'],
        'tiada_data'     => ['label' => 'Tiada Data', 'badge' => 'bg-secondary'],
        null             => ['label' => 'Selesai', 'badge' => 'bg-light text-muted border'],
    ];
    $currentStage1 = $statusMapStage1[$pelupusanStage1] ?? $statusMapStage1[null];
@endphp

@if ($currentPin)
    {{-- <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="fa fa-key fa-lg"></i>
        <div>
            <div class="fw-semibold">No. PIN Semasa: <span class="font-monospace">{{ $currentPin }}</span></div>
            <div class="small mb-0">PIN ini perlu digunakan semasa proses cetakan lesen & geran.</div>
            @if ($pinGeneratedAt)
                <div class="small text-muted mb-0">Dijana pada {{ $pinGeneratedAt }}.</div>
            @endif
        </div>
    </div> --}}
@endif

<!-- Tindakan (OLD DESIGN) -->
<div class="card-header mb-3 pl-0">
  <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
  <small class="text-muted">
    Bahagian ini membolehkan anda memilih dan mengemaskini status
    semakan dokumen permohonan yang telah diterima.
  </small>
</div>

<!-- Semakan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_flag_stage1" id="semakan_stage1_lengkap" value="1" required {{ $reviewFlagStage1 === '1' ? 'checked' : '' }}>
    <label class="form-check-label" for="semakan_stage1_lengkap">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_flag_stage1" id="semakan_stage1_tidak_lengkap" value="0" {{ $reviewFlagStage1 === '0' ? 'checked' : '' }}>
    <label class="form-check-label" for="semakan_stage1_tidak_lengkap">Tidak Lengkap</label>
  </div>
</div>

{{-- Status Pelupusan --}}
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Status Pelupusan <span class="text-muted"></span></label><br>
  <small class="text-muted"></small>
</div>

<div class="d-flex align-items-center gap-4 mb-4">
  <div class="form-check">
    {{-- <input class="form-check-input" type="radio" name="pelupusan_status_stage1" id="pelupusan_stage1_selesai" value="selesai"
           checked required>
    <label class="form-check-label" for="pelupusan_stage1_selesai">Selesai</label> --}}
  </div>
  {{-- 
  <div class="form-check">
    <input class="form-check-input" type="radio" name="pelupusan_status_stage1" id="pelupusan_stage1_belum" value="belum_selesai">
    <label class="form-check-label" for="pelupusan_stage1_belum">Belum Selesai</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="pelupusan_status_stage1" id="pelupusan_stage1_tiada" value="tiada_data">
    <label class="form-check-label" for="pelupusan_stage1_tiada">Tiada Data</label>
  </div>
  --}}

  <div class="d-flex align-items-center gap-4 mb-4">
    <span
      id="pelupusanBadgeStage1"
      class="badge {{ $pelupusanBadgeClassStage1 ?? $currentStage1['badge'] }}"
      data-forced-class="{{ isset($pelupusanBadgeClassStage1) ? '1' : '0' }}"
    >
      {{ $currentStage1['label'] }}
    </span>
  </div>
</div>

<script>
(function () {
  const mapStage1 = {
    selesai: { cls: 'bg-success', text: 'Selesai' },
    belum_selesai: { cls: 'bg-warning text-dark', text: 'Belum Selesai' },
    tiada_data: { cls: 'bg-secondary', text: 'Tiada Data' }
  };
  const radiosStage1 = document.querySelectorAll('input[name="pelupusan_status_stage1"]');
  const badgeStage1  = document.getElementById('pelupusanBadgeStage1');
  const forceStage1  = badgeStage1 && badgeStage1.dataset && badgeStage1.dataset.forcedClass === '1';
  const fallbackStage1 = { cls: 'bg-light text-muted border', text: 'Tidak Ditentukan' };

  function updateBadgeStage1(val) {
    if (!badgeStage1) return;
    const cfg = mapStage1[val] || fallbackStage1;
    if (forceStage1) {
      badgeStage1.textContent = cfg.text;
      return;
    }
    badgeStage1.className = 'badge';
    cfg.cls.split(' ').forEach(c => badgeStage1.classList.add(c));
    badgeStage1.textContent = cfg.text;
  }

  radiosStage1.forEach(r => r.addEventListener('change', e => updateBadgeStage1(e.target.value)));
})();
</script>



<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks_stage1" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required>{{ $remarksStage1 }}</textarea>
