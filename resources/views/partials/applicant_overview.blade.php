{{-- Reusable applicant overview (two-column, borderless, readonly inputs) --}}
@php
  // Fallback helpers
  $na   = 'TIDAK DIKETAHUI';
  $none = 'TIADA NO. PENDAFTARAN';

  // Allow simple overrides from include
  $labelColWidth = $labelColWidth ?? 'col-md-3';
  $colonColWidth = $colonColWidth ?? 'col-md-1';
@endphp

<div class="row">
  <!-- Left Column -->
  <div class="col-md-6">
    <div class="table-responsive">
      <table class="table table-borderless mb-0">
        <tbody>
          <tr>
            <td class="{{ $labelColWidth }}">Nama Pemohon</td>
            <td class="{{ $colonColWidth }}">:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $userDetail->name ?? $na }}" readonly>
            </td>
          </tr>
          <tr>
            <td>No. Kad Pengenalan</td>
            <td>:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $userDetail->icno ?? $na }}" readonly>
            </td>
          </tr>
          <tr>
            <td>Pangkalan</td>
            <td>:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $jetty->jetty_name ?? $na }}" readonly>
            </td>
          </tr>
          <tr>
            <td>No. Pendaftaran Vesel</td>
            <td>:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $vessel->registration_number ?? $none }}" readonly>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right Column -->
  <div class="col-md-6">
    <div class="table-responsive">
      <table class="table table-borderless mb-0">
        <tbody>
          <tr>
            <td class="{{ $labelColWidth }}">Jenis Permohonan</td>
            <td class="{{ $colonColWidth }}">:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $application->applicationType->name_ms ?? $na }}" readonly>
            </td>
          </tr>
          <tr>
            <td>No. Rujukan</td>
            <td>:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ $application->no_rujukan ?? $na }}" readonly>
            </td>
          </tr>
          <tr>
            <td>Tarikh Permohonan</td>
            <td>:</td>
            <td>
              <input type="text" class="form-control"
                     value="{{ optional($application->created_at)->format('d-m-Y') ?? $na }}" readonly>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Optional light tweaks so the grid aligns nicely across pages --}}
<style>
  /* keep colon column narrow regardless of screen size */
  .table-borderless td.col-md-1 { width: 40px; white-space: nowrap; }
  /* prevent label wrap on small items but allow wrap if very long */
  .table-borderless td.col-md-3 { min-width: 160px; }
</style>
