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
    <input class="form-check-input" type="radio" name="review_flag" id="semakan_1" value="1" required>
    <label class="form-check-label" for="semakan_1">Lengkap</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="review_flag" id="semakan_2" value="0" >
    <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
  </div>
</div>

{{-- Status Pelupusan --}}
@php
  $pelupusan = old('pelupusan_status', 'tiada_data'); // default
  $statusMap = [
    'selesai'        => ['label' => 'Selesai',        'badge' => 'bg-success'],
    'belum_selesai'  => ['label' => 'Belum Selesai',  'badge' => 'bg-warning text-dark'],
    'tiada_data'     => ['label' => 'Tiada Data',     'badge' => 'bg-danger'],
  ];
  $current = $statusMap[$pelupusan] ?? $statusMap['tiada_data'];
@endphp

<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Status Pelupusan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Pilih status pelupusan semasa & lihat pratonton warna di sebelah.</small>
</div>

<div class="d-flex align-items-center gap-4 mb-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="pelupusan_status" id="pelupusan_selesai" value="selesai"
           {{ $pelupusan === 'selesai' ? 'checked' : '' }} required>
    <label class="form-check-label" for="pelupusan_selesai">Selesai</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="pelupusan_status" id="pelupusan_belum" value="belum_selesai"
           {{ $pelupusan === 'belum_selesai' ? 'checked' : '' }}>
    <label class="form-check-label" for="pelupusan_belum">Belum Selesai</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="pelupusan_status" id="pelupusan_tiada" value="tiada_data"
           {{ $pelupusan === 'tiada_data' ? 'checked' : '' }}>
    <label class="form-check-label" for="pelupusan_tiada">Tiada Data</label>
  </div>

  <div class="ms-auto">
    <span id="pelupusanBadge" class="badge {{ $current['badge'] }}">{{ $current['label'] }}</span>
  </div>
</div>

<script>
(function () {
  const map = {
    selesai: { cls: 'bg-success', text: 'Selesai' },
    belum_selesai: { cls: 'bg-warning text-dark', text: 'Belum Selesai' },
    tiada_data: { cls: 'bg-danger', text: 'Tiada Data' }
  };
  const radios = document.querySelectorAll('input[name="pelupusan_status"]');
  const badge  = document.getElementById('pelupusanBadge');

  function updateBadge(val) {
    if (!badge) return;
    badge.className = 'badge';
    const cfg = map[val] || map['tiada_data'];
    cfg.cls.split(' ').forEach(c => badge.classList.add(c));
    badge.textContent = cfg.text;
  }

  radios.forEach(r => r.addEventListener('change', e => updateBadge(e.target.value)));
})();
</script>



<!-- Ulasan -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
</div>
<textarea name="remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>
