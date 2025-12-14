@php
    $applyDateRecord = $applyDate ?? null;
    $displayDateTime = '-';

    if ($applyDateRecord) {
        $rawDate = $applyDateRecord->inspection_date_new ?? $applyDateRecord->inspection_date;

        if ($rawDate) {
            $date = $rawDate instanceof \Illuminate\Support\Carbon
                ? $rawDate
                : \Illuminate\Support\Carbon::parse($rawDate);

            $displayDateTime = $date->translatedFormat('j M Y');

            $timeString = $applyDateRecord->inspection_time_new ?? $applyDateRecord->inspection_time;

            if ($timeString) {
                $timeFormat = strlen($timeString) === 5 ? 'H:i' : 'H:i:s';
                try {
                    $time = \Illuminate\Support\Carbon::createFromFormat($timeFormat, $timeString);
                    $displayDateTime .= ', ' . $time->format('h:i A');
                } catch (\Throwable $th) {
                    $displayDateTime .= ', ' . $timeString;
                }
            }
        }
    }

    $displayLocation = $applyDateRecord->inspection_location_new
        ?? $applyDateRecord->inspection_location
        ?? '-';
@endphp

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <div class="fw-bold">Maklumat tidak lengkap / tidak sah:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Pinda Tarikh Pemeriksaan Vesel -->
<h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh Pemeriksaan Vesel & Peralatan</h5>
<small class="text-muted">Semak tarikh cadangan dan, jika perlu, lakukan pindaan tarikh pemeriksaan vesel.</small>
<hr>



<!-- Paparan: Tarikh Cadangan (readonly dummy) -->
<div class="p-1 mb-3 rounded border">
  <table class="table table-borderless mb-0">
    <tbody>
      <tr>
        <td class="col-md-4 table-primary">Tarikh & Masa Cadangan</td>
        <td>{{ $displayDateTime }}</td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary">Lokasi Pemeriksaan</td>
        <td>{{ $displayLocation }}</td>
      </tr>
    </tbody>
  </table>
</div>




{{-- 
<!-- Pengesahan Tarikh -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_sah" value="sah" required>
    <label class="form-check-label" for="tarikh_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag" id="tarikh_pinda" value="pinda">
    <label class="form-check-label" for="tarikh_pinda">Pinda</label>
  </div>
</div>

<!-- Pinda Tarikh Pemeriksaan Vesel Baharu (muncul jika 'Pinda') -->
<div id="pindaTarikhSection" style="display: none;">
  <div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <input type="date"
             class="form-control"
             id="inspection_date_new"
             name="inspection_date_new"
             min="">
    </div>
    <div class="col-md-6">
      <input type="time"
             class="form-control"
             id="inspection_time_new"
             name="inspection_time_new">
    </div>
  </div>

  <!-- NEW: Lokasi Pemeriksaan -->
  <div class="mb-3">
    <label for="inspection_location_new" class="form-label fw-bold mb-0">Lokasi Pemeriksaan <span class="text-danger">*</span></label>
    <div class="small text-muted mb-1">Nyatakan lokasi pemeriksaan (cth: Jeti Nelayan Kuala Perlis).</div>
    <input type="text"
           class="form-control"
           id="inspection_location_new"
           name="inspection_location_new"
           placeholder="Contoh: Jeti Nelayan Kuala Perlis">
  </div>
</div>
--}}


{{-- list senarai pegawai pemeriksaan  --}}
<!-- Senarai Pegawai Pemeriksaan (safe to render without $users) -->
@php
  $fallbackUsers = collect($users ?? []);
  $normalizeOptions = function ($value) use ($fallbackUsers) {
      $collection = $value instanceof \Illuminate\Support\Collection
          ? $value
          : collect($value ?? []);

      return $collection->isNotEmpty() ? $collection : $fallbackUsers;
  };

  $kdp    = $normalizeOptions($kdp ?? null);
  $kdpfa  = $normalizeOptions($kdpfa ?? null);
  $pkkej  = $normalizeOptions($pkkej ?? null);
  $kcpkej = $normalizeOptions($kcpkej ?? null);
  $pemohon = $normalizeOptions($pemohon ?? null);
@endphp

<div class="mt-3">
  <label class="form-label fw-bold d-block mb-2">Senarai Jemputan</label>

  <table class="table" style="table-layout: fixed; width: 100%;">
    <tbody>
      <tr>
        <th colspan="2" class="table-primary">Pengerusi:</th>
      </tr>
      <tr>
        <td style="width: 30%;"><label for="pk_spt_select" class="mb-0">PK(SPT)</label></td>
        <td style="width: 70%;">
          <select name="pk_spt_id" id="pk_spt_select" class="form-control">
            @if($kdp->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($kdp as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
              @endforeach
            @endif
          </select>
        </td>
      </tr>

      <tr>
  <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
</tr>

<tr>
  <td><label for="fa_d_select" class="mb-0">FA(D)</label></td>
  <td>
    <select name="fa_d_id" id="fa_d_select" class="form-control">
      @if($kdpfa->isEmpty())
        <option value="" selected>Tiada pilihan tersedia</option>
      @else
        <option value="">Pilihan Nama</option>
        @foreach($kdpfa as $user)
          <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
      @endif
    </select>
  </td>
</tr>

<tr>
  <td><label for="kdp_select" class="mb-0">KDP</label></td>
  <td>
    <select name="kdp_id" id="kdp_select" class="form-control">
      @if($pkkej->isEmpty())
        <option value="" selected>Tiada pilihan tersedia</option>
      @else
        <option value="">Pilihan Nama</option>
        @foreach($pkkej as $user)
          <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
      @endif
    </select>
  </td>
</tr>

<tr>
  <td><label for="pkej_select" class="mb-0">P(KEJ)</label></td>
  <td>
    <select name="pkej_id" id="pkej_select" class="form-control">
      @if($kcpkej->isEmpty())
        <option value="" selected>Tiada pilihan tersedia</option>
      @else
        <option value="">Pilihan Nama</option>
        @foreach($kcpkej as $user)
          <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
      @endif
    </select>
  </td>
</tr>

<tr>
  <td><label for="ppn_jpls_select" class="mb-0">Pemohon</label></td>
  <td>
    <select name="ppn_jpls_id" id="ppn_jpls_select" class="form-control">
      @if($pemohon->isEmpty())
        <option value="" selected>Tiada pilihan tersedia</option>
      @else
        <option value="">Pilihan Nama</option>
        @foreach($pemohon as $user)
          <option value="{{ $user->id }}">{{ $user->name }}</option>
        @endforeach
      @endif
    </select>
  </td>
</tr>

    </tbody>
  </table>
</div>

{{-- <script>
(function () {
  const rSah   = document.getElementById('tarikh_sah');
  const rPinda = document.getElementById('tarikh_pinda');
  const wrap   = document.getElementById('pindaTarikhSection');
  const dateInput      = document.getElementById('inspection_date_new');
  const timeInput      = document.getElementById('inspection_time_new');
  const locationInput  = document.getElementById('inspection_location_new');

  if (!rSah && !rPinda && !wrap && !dateInput && !timeInput && !locationInput) {
    return; // fields not rendered on this page
  }

  function pad(n) { return String(n).padStart(2, '0'); }
  function todayForInput() {
    const d = new Date();
    return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
  }
  function setMinDate() {
    if (dateInput) dateInput.min = todayForInput();
  }

  function sync() {
    const isPinda = rPinda.checked;
    wrap.style.display = isPinda ? 'block' : 'none';

    if (dateInput) dateInput.required = isPinda;
    if (timeInput) timeInput.required = isPinda;
    if (locationInput) locationInput.required = isPinda;
    if (!isPinda) {
      if (dateInput) dateInput.value = '';
      if (timeInput) timeInput.value = '';
      if (locationInput) locationInput.value = '';
    }
  }

  if (rSah)   rSah.addEventListener('change', sync);
  if (rPinda) rPinda.addEventListener('change', sync);

  setMinDate();
  sync();
})();
</script> --}}
