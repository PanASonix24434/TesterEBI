{{-- Reusable: Maklumat Pangkalan / Jeti --}}
@php
  /**
   * Accept either:
   * - $jettyOff as an object with relations: state->name, district->name, river->name, jetty->name
   * - OR $jettyInfo as an associative array: ['state_name'=>..., 'district_name'=>..., 'river_name'=>..., 'jetty_name'=>...]
   * If $jettyInfo is empty/not array, we fall back to $jettyOff (same as your $useJettyOff logic).
   */

  $useJettyOff = empty($jettyInfo) || !is_array($jettyInfo);
  $NA = 'TIDAK DIKETAHUI';

  $state   = $useJettyOff ? ($jettyOff->state->name   ?? $NA) : ($jettyInfo['state_name']   ?? $NA);
  $district= $useJettyOff ? ($jettyOff->district->name?? $NA) : ($jettyInfo['district_name']?? $NA);
  $river   = $useJettyOff ? ($jettyOff->river->name   ?? $NA) : ($jettyInfo['river_name']   ?? $NA);
  $jetty   = $useJettyOff ? ($jettyOff->jetty->name   ?? $NA) : ($jettyInfo['jetty_name']   ?? $NA);

  // Optional column size overrides
  $labelCol = $labelCol ?? 'col-md-4';
  $colonCol = $colonCol ?? 'col-md-1';
@endphp

<h5>Maklumat Pangkalan / Jeti</h5>
<small class="text-muted">
  Bahagian ini memaparkan maklumat berkaitan lokasi pangkalan pendaratan atau jeti yang digunakan oleh pemohon, termasuk tempat penyimpanan vesel.
</small>
<hr>

<table class="table table-borderless mb-0">
  <tbody>
    <tr>
      <td class="{{ $labelCol }}">Negeri</td>
      <td class="{{ $colonCol }} text-center">:</td>
      <td>{{ strtoupper($state) }}</td>
    </tr>
    <tr>
      <td class="{{ $labelCol }}">Daerah</td>
      <td class="{{ $colonCol }} text-center">:</td>
      <td>{{ strtoupper($district) }}</td>
    </tr>
    <tr>
      <td class="{{ $labelCol }}">Nama Sungai/Tasik</td>
      <td class="{{ $colonCol }} text-center">:</td>
      <td>{{ strtoupper($river) }}</td>
    </tr>
    <tr>
      <td class="{{ $labelCol }}">Pangkalan</td>
      <td class="{{ $colonCol }} text-center">:</td>
      <td>{{ strtoupper($jetty) }}</td>
    </tr>
  </tbody>
</table>

{{-- small optional alignment tweak so the ":" column stays narrow --}}
<style>
  .table-borderless td.col-md-1 { width: 40px; white-space: nowrap; }
</style>
