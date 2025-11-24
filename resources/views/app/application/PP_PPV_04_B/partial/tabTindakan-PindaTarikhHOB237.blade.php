@php
  /** @var \App\Models\PP_PPV_04_B\Ppv04bApplyDateTwo|null $pindaHobTwo */
  $applyDateTwo = $pindaHobTwo ?? null;
  $inspectionConfirmTwo = old('inspection_confirm_flag_two', optional($applyDateTwo)->inspection_confirm_flag_two);
  $dateNewTwo = old('inspection_date_new_two', optional(optional($applyDateTwo)->inspection_date_new_two)->format('Y-m-d'));
  $timeNewTwo = old('inspection_time_new_two', optional($applyDateTwo)->inspection_time_new_two);
  $locationNewTwo = old('inspection_location_new_two', optional($applyDateTwo)->inspection_location_new_two);
  $remarksTwo = old('inspection_change_remarks_two', optional($applyDateTwo)->inspection_change_remarks_two);

  $proposedDateOne = optional(optional($applyDateTwo)->inspection_date_new_one)->format('d M Y');
  $proposedTimeOne = optional($applyDateTwo)->inspection_time_new_one ? \Carbon\Carbon::parse($applyDateTwo->inspection_time_new_one)->format('h:i A') : null;
  $proposedLocationOne = optional($applyDateTwo)->inspection_location_one;

  $proposedDateTimeOne = $proposedDateOne || $proposedTimeOne
    ? trim(($proposedDateOne ?? '') . ($proposedTimeOne ? ($proposedDateOne ? ', ' : '') . $proposedTimeOne : ''))
    : '-';
@endphp

<!-- Pinda Tarikh Pemeriksaan Vesel -->
<h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh HOB</h5>
<small class="text-muted">Semak tarikh & masa cadangan dan, jika perlu, lakukan pindaan tarikh HOB.</small>
<hr>



<!-- Paparan: Tarikh Cadangan (readonly dummy) -->
<div class="p-1 mb-3 rounded border">
  <table class="table table-borderless mb-0">
    <tbody>
      <tr>
        <td class="col-md-4 table-primary ">Tarikh & Masa Cadangan</td>
        <td>{{ $proposedDateTimeOne }}</td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary ">Lokasi Cadangan</td>
        <td>{{ $proposedLocationOne ?? '-' }}</td>
      </tr>
    </tbody>
  </table>
</div>



<!-- Pengesahan Tarikh -->
<div class="mb-3 pl-0">
  <label class="fw-bold mb-0">Pengesahan Tarikh <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sahkan tarikh cadangan atau pilih untuk meminda tarikh pemeriksaan vesel.</small>
</div>

<div class="d-flex mb-4 gap-4">
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag_two" id="inspection_confirm_flag_two_sah"
      value="sah" {{ $inspectionConfirmTwo === 'sah' ? 'checked' : '' }} required>
    <label class="form-check-label" for="inspection_confirm_flag_two_sah">Sah</label>
  </div>
  <div class="form-check">
    <input class="form-check-input" type="radio" name="inspection_confirm_flag_two"
      id="inspection_confirm_flag_two_pinda" value="pinda" {{ $inspectionConfirmTwo === 'pinda' ? 'checked' : '' }}>
    <label class="form-check-label" for="inspection_confirm_flag_two_pinda">Pinda</label>
  </div>
</div>
@error('inspection_confirm_flag_two')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<!-- Pinda Tarikh Pemeriksaan Vesel Baharu (muncul jika 'Pinda') -->
<div id="pindaTarikhSection" style="display: none;">
  <div class="mb-2 pl-0">
    <label class="fw-bold mb-0">Pinda Tarikh Pemeriksaan Vesel & Peralatan <span
        class="text-danger">*</span></label><br>
    <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <input type="date" class="form-control" id="inspection_date_new_two" name="inspection_date_new_two"
        value="{{ $dateNewTwo }}" min="{{ \Carbon\Carbon::now()->toDateString() }}">
      @error('inspection_date_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
    <div class="col-md-6">
      <input type="time" class="form-control" id="inspection_time_new_two" name="inspection_time_new_two"
        value="{{ $timeNewTwo }}">
      @error('inspection_time_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
  </div>
  <!-- Lokasi Pemeriksaan (baru) -->
  <div class="row mb-3">
    <div class="col-md-12">
      <input type="text" class="form-control" id="inspection_location_new_two" name="inspection_location_new_two"
        value="{{ $locationNewTwo }}" placeholder="Masukkan lokasi pemeriksaan baharu (cth: Jeti Nelayan Kuala Perlis)">
      @error('inspection_location_new_two')
        <div class="text-danger small mt-1">{{ $message }}</div>
      @enderror
    </div>
  </div>
</div>

{{-- list senarai pegawai pemeriksaan --}}
<!-- Senarai Pegawai Pemeriksaan (safe to render without $users) -->
@php
  /**
   * @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection|array|null $usersList
   * @var \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection|array|null $users
   */
  $usersList = collect($usersList ?? $users ?? []);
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
            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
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
            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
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
            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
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
            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
              @endforeach
            @endif
          </select>
        </td>
      </tr>

      <tr>
        <td><label for="ppn_jpls_select" class="mb-0">PPN/JPLS</label></td>
        <td>
          <select name="ppn_jpls_id" id="ppn_jpls_select" class="form-control">
            @if($usersList->isEmpty())
              <option value="" selected>Tiada pilihan tersedia</option>
            @else
              <option value="">Pilihan Nama</option>
              @foreach($usersList as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
              @endforeach
            @endif
          </select>
        </td>
      </tr>

    </tbody>
  </table>
</div>



<!-- Ulasan -->
<div class="mb-2 pl-0">
  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
  <small class="text-muted">Sila nyatakan ulasan berkaitan pengesahan/pindaan tarikh ini.</small>
</div>
<textarea name="inspection_change_remarks_two" id="inspection_change_remarks_two" rows="4" class="form-control mb-4"
  placeholder="Masukkan ulasan..." required>{{ $remarksTwo }}</textarea>
@error('inspection_change_remarks_two')
  <div class="text-danger small mb-3">{{ $message }}</div>
@enderror

<script>
  (function () {
    const rSah = document.getElementById('inspection_confirm_flag_two_sah');
    const rPinda = document.getElementById('inspection_confirm_flag_two_pinda');
    const wrap = document.getElementById('pindaTarikhSection');
    const dateInput = document.getElementById('inspection_date_new_two');
    const timeInput = document.getElementById('inspection_time_new_two');
    const remarks = document.getElementById('inspection_change_remarks_two');

    function pad(n) { return String(n).padStart(2, '0'); }
    function todayForInput() {
      const d = new Date();
      return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }
    function setMinDate() {
      if (dateInput) dateInput.min = todayForInput();
    }

    function sync() {
      const isPinda = rPinda.checked;
      wrap.style.display = isPinda ? 'block' : 'none';

      if (dateInput) dateInput.required = isPinda;
      if (timeInput) timeInput.required = isPinda;
      if (!isPinda) {
        if (dateInput) dateInput.value = '';
        if (timeInput) timeInput.value = '';
      }
    }

    if (rSah) rSah.addEventListener('change', sync);
    if (rPinda) rPinda.addEventListener('change', sync);

    setMinDate();
    sync();
  })();
</script>