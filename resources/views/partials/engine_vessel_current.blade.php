{{-- Reusable: Maklumat Enjin dan Vesel (Semasa) --}}
@php
  $NA        = 'MAKLUMAT TIDAK DIKETAHUI';
  $labelCol  = $labelCol ?? 'col-md-4';
  $colonCol  = $colonCol ?? 'col-md-1';

  // Expect $vessel, $hull, $engine objects (nullable)
  $hasVessel = (int)($vessel->own_vessel ?? 0) === 1;
@endphp

<section class="rounded border p-4">
  <div class="mb-4">
    <h5>Maklumat Enjin dan Vesel (Semasa)</h5>
    <small class="text-muted">
      Bahagian ini memaparkan maklumat berkaitan enjin dan vesel yang dimiliki atau digunakan oleh pemohon, seperti dinyatakan dalam permohonan semasa.
    </small>
    <hr>

    <table class="table table-borderless mb-0">
      <tbody>
        {{-- ---------- Seksyen: Maklumat Vesel ---------- --}}
        <tr class="fw-bold">
          <th class="table-light" colspan="3">Maklumat Vesel</th>
        </tr>

        @if (!$hasVessel)
          <tr>
            <td class="{{ $labelCol }}">Jenis Pengangkutan Digunakan</td>
            <td class="{{ $colonCol }} text-center">:</td>
            <td>{{ strtoupper($vessel->transport_type ?? $NA) }}</td>
          </tr>
        @else
          <tr>
            <td class="{{ $labelCol }}">Nombor Pendaftaran Vesel</td>
            <td class="{{ $colonCol }} text-center">:</td>
            <td>{{ strtoupper($vessel->registration_number ?? $NA) }}</td>
          </tr>
        @endif

        @if ($hasVessel)
          {{-- ---------- Seksyen: Maklumat Kulit Vesel ---------- --}}
          <tr class="fw-bold">
            <th class="table-light" colspan="3">Maklumat Kulit Vesel</th>
          </tr>
          <tr>
            <td class="{{ $labelCol }}">Jenis Kulit Vesel</td>
            <td class="{{ $colonCol }} text-center">:</td>
            <td>{{ strtoupper($hull->hull_type ?? $NA) }}</td>
          </tr>
          <tr>
            <td>Panjang (m)</td>
            <td class="text-center">:</td>
            <td>{{ $hull->length ?? $NA }}</td>
          </tr>
          <tr>
            <td>Lebar (m)</td>
            <td class="text-center">:</td>
            <td>{{ $hull->width ?? $NA }}</td>
          </tr>
          <tr>
            <td>Kedalaman (m)</td>
            <td class="text-center">:</td>
            <td>{{ $hull->depth ?? $NA }}</td>
          </tr>

          {{-- ---------- Seksyen: Maklumat Enjin ---------- --}}
          <tr class="fw-bold">
            <th class="table-light" colspan="3">Maklumat Enjin</th>
          </tr>
          <tr>
            <td class="{{ $labelCol }}">Model Enjin</td>
            <td class="{{ $colonCol }} text-center">:</td>
            <td>{{ $engine->model ?? $NA }}</td>
          </tr>
          <tr>
            <td>Kuasa Kuda (KK)</td>
            <td class="text-center">:</td>
            <td>{{ $engine->horsepower ?? $NA }}</td>
          </tr>
          <tr>
            <td>Jenama Enjin</td>
            <td class="text-center">:</td>
            <td>{{ strtoupper($engine->brand ?? $NA) }}</td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>
</section>

{{-- Optional: keep ":" column narrow and labels aligned (local styles, safe to reuse) --}}
<style>
  .table-borderless td.col-md-1 { width: 40px; white-space: nowrap; }
</style>
