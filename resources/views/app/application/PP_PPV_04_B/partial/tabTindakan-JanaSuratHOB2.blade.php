@php
    $applyDateRecord = $applyDate ?? $pindaHobTwo ?? null;
    $displayDate = '-';
    $displayTime = '-';
    $displayLocation = '-';

    if ($applyDateRecord) {
        $rawDateTwo = $applyDateRecord->inspection_date_new_two;

        if ($rawDateTwo) {
            $dateTwo = $rawDateTwo instanceof \Illuminate\Support\Carbon
                ? $rawDateTwo
                : \Illuminate\Support\Carbon::parse($rawDateTwo);

            $displayDate = $dateTwo->translatedFormat('j M Y');
        }

        $timeStringTwo = $applyDateRecord->inspection_time_new_two;
        if ($timeStringTwo) {
            $timeFormatTwo = strlen($timeStringTwo) === 5 ? 'H:i' : 'H:i:s';
            try {
                $timeTwo = \Illuminate\Support\Carbon::createFromFormat($timeFormatTwo, $timeStringTwo);
                $displayTime = $timeTwo->format('h:i A');
            } catch (\Throwable $th) {
                $displayTime = $timeStringTwo;
            }
        }

        $displayLocation = $applyDateRecord->inspection_location_new_two ?? '-';
    }

    $selectedPkSpt   = old('pk_spt_id', optional($pindaHobTwo)->pk_spt_id);
    $selectedFaD     = old('fa_d_id', optional($pindaHobTwo)->fa_d_id);
    $selectedKdp     = old('kdp_id', optional($pindaHobTwo)->kdp_id);
    $selectedPkej    = old('pkej_id', optional($pindaHobTwo)->pkej_id);
    $selectedPemohon = old('ppn_jpls_id', optional($pindaHobTwo)->ppn_jpls_id);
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
<h5 class="fw-bold mb-0">Tindakan: Pinda Tarikh Pemeriksaan HOB 2</h5>
<small class="text-muted">Semak tarikh cadangan dan, jika perlu, lakukan pindaan tarikh pemeriksaan HOB 2.</small>
<hr>



<!-- Paparan: Tarikh Cadangan (readonly dummy) -->
<div class="p-1 mb-3 rounded border">
  <table class="table table-borderless mb-0">
    <tbody>
      <tr>
        <td class="col-md-4 table-primary">Tarikh Cadangan</td>
        <td>{{ $displayDate }}</td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary">Masa Cadangan</td>
        <td>{{ $displayTime }}</td>
      </tr>
      <tr>
        <td class="col-md-4 table-primary">Lokasi Pemeriksaan</td>
        <td>{{ $displayLocation }}</td>
      </tr>
    </tbody>
  </table>
</div>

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
                <option value="{{ $user->id }}" @selected($selectedPkSpt === $user->id)>{{ $user->name }}</option>
              @endforeach
            @endif
          </select>
        </td>
      </tr>

      <tr>
  <th colspan="2" class="table-primary">Ahli Mesyuarat:</th>
</tr>

<tr>
  <td><label for="fa_d_select" class="mb-0">KCBIO(N)</label></td>
  <td>
    <select name="fa_d_id" id="fa_d_select" class="form-control">
      @if($kdpfa->isEmpty())
        <option value="" selected>Tiada pilihan tersedia</option>
      @else
        <option value="">Pilihan Nama</option>
        @foreach($kdpfa as $user)
          <option value="{{ $user->id }}" @selected($selectedFaD === $user->id)>{{ $user->name }}</option>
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
          <option value="{{ $user->id }}" @selected($selectedKdp === $user->id)>{{ $user->name }}</option>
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
          <option value="{{ $user->id }}" @selected($selectedPkej === $user->id)>{{ $user->name }}</option>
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
          <option value="{{ $user->id }}" @selected($selectedPemohon === $user->id)>{{ $user->name }}</option>
        @endforeach
      @endif
    </select>
  </td>
</tr>

    </tbody>
  </table>
</div>

