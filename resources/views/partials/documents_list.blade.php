{{-- Reusable: Dokumen Permohonan --}}
@php
  /**
   * Expected:
   * - $documents: array like [['title'=>'...', 'file_path'=>'...'], ...]
   * - $docRoute: route name to open a document (string)
   * - $routeExtra: array of extra route params (optional), e.g. ['application_id' => $application->id]
   * - $windowSpec: JS window spec (optional) default below
   *
   * Each link will call: route($docRoute, array_merge($routeExtra, ['index' => $index]))
   */
  $windowSpec = $windowSpec ?? 'width=800,height=800,scrollbars=yes,resizable=yes';
@endphp

<h5>Dokumen Permohonan</h5>
<small class="text-muted">
  Bahagian ini memaparkan senarai dokumen yang telah dimuat naik sebagai sokongan kepada permohonan ini.
</small>
<hr>

@if (!empty($documents) && is_array($documents))
  <div class="table-responsive">
    <table class="table table-borderless mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:5%">Bil</th>
          <th>Nama Dokumen</th>
          <th style="width:12%">Tindakan</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($documents as $index => $doc)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ strtoupper($doc['title'] ?? 'TIDAK DIKETAHUI') }}</td>
            <td>
              @if (!empty($doc['file_path'] ?? null))
                <a href="javascript:void(0)"
                   class="btn btn-primary btn-sm"
                   onclick="window.open(
                     '{{ route($docRoute ?? 'document.view', array_merge(($routeExtra ?? []), ['index' => $index])) }}',
                     'documentWindow',
                     '{{ $windowSpec }}'
                   )">
                  <i class="fa fa-search"></i>
                </a>
              @else
                <span class="text-muted">TIADA FAIL</span>
              @endif
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@else
  <p class="text-muted mb-0">TIADA DOKUMEN DIMUAT NAIK.</p>
@endif
