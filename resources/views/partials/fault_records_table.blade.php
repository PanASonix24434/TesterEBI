{{-- Reusable: Rekod Kesalahan (table only) --}}
@php
  /**
   * Expected when including:
   * - $faultRecord : Collection|array of records
   * - $viewRoute   : string route name to view a document
   * - $dateFormat  : optional, default 'd/m/Y'
   * - $windowSpec  : optional, default popup specs
   */
  $dateFormat = $dateFormat ?? 'd/m/Y';
  $windowSpec = $windowSpec ?? 'width=800,height=800,scrollbars=yes,resizable=yes';
@endphp

<div class="w-100 d-flex justify-content-between align-items-start">
  <div>
    <h5>Rekod Kesalahan</h5>
    <small class="text-muted">
      Senarai kesalahan yang telah direkodkan melibatkan pengguna ini berdasarkan rekod terdahulu.
    </small>
  </div>
</div>

<hr>

<div class="table-responsive mt-3">
  <table class="table table-borderless">
    <thead class="table-light">
      <tr>
        <th style="width:6%">Bil</th>
        <th>No. Kes</th>
        <th>Jenis Kesalahan</th>
        <th>Tarikh Kesalahan</th>
        <th>Kaedah</th>
        <th>Seksyen Kaedah</th>
        <th>Perintah Mahkamah</th>
        <th style="width:10%">Dokumen</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($faultRecord as $index => $rekod)
        <tr>
          <td>{{ $index + 1 }}</td>
          <td>{{ $rekod->case_number ?? '-' }}</td>
          <td>{{ strtoupper($rekod->fault_type ?? '-') }}</td>
          <td>
            {{ !empty($rekod->fault_date) ? \Carbon\Carbon::parse($rekod->fault_date)->format($dateFormat) : '-' }}
          </td>
          <td>{{ strtoupper($rekod->method ?? '-') }}</td>
          <td>{{ strtoupper($rekod->method_section ?? '-') }}</td>
          <td>{{ strtoupper($rekod->decision ?? '-') }}</td>
          <td>
            @if (!empty($rekod->document_path))
              <a href="#"
                 class="btn btn-primary btn-sm"
                 onclick="window.open('{{ route($viewRoute, ['id' => $rekod->id]) }}',
                                      'popupWindow', '{{ $windowSpec }}'); return false;">
                <i class="fa fa-search p-1"></i>
              </a>
            @else
              <span class="text-muted">TIADA FAIL</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td class="text-center" colspan="8">TIADA REKOD KESALAHAN DIREKODKAN.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>
