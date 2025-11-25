@extends('layouts.app')

@section('content')
  <div id="app-content">
    <div class="app-content-area">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">

            <div class="card card-outline">
              <div class="card-header">
                <h3 class="card-title">Butiran Permohonan Penamatan Lesen Vesel</h3>
                <div class="card-tools"></div>
              </div>

              <div class="card-body">
                {{-- ====== Pindahkan KANDUNGAN ASAL ke dalam sini ====== --}}

                <table class="table table-bordered">
                  <tr><th>No. Rujukan</th><td>{{ $termination->reference_no ?? '-' }}</td></tr>
                  <tr><th>No. Vesel</th><td>{{ optional($termination->vessel)->vessel_no ?? '-' }}</td></tr>
                  <tr><th>Pemilik</th><td>{{ optional(optional($termination->vessel)->owner)->name ?? '-' }}</td></tr>
                  <tr><th>Jenis Penamatan</th><td>{{ ucfirst($termination->termination_type) }}</td></tr>
                  <tr><th>Jenis Permohonan</th><td>{{ $termination->application_type_label ?? ucfirst($termination->application_type) }}</td></tr>
                  <tr><th>Status</th><td>{{ $termination->status }}</td></tr>
                  <tr><th>Wilayah</th><td>{{ $termination->vessel_region ? ucfirst($termination->vessel_region) : '-' }}</td></tr>
                  <tr><th>Kategori</th><td>{{ $termination->is_c3 ? 'C3' : 'Biasa' }}</td></tr>
                  <tr>
                    <th>Tarikh Mohon</th>
                    <td>
                      @php
                        $dt = $termination->application_date;
                        echo $dt ? \Illuminate\Support\Carbon::parse($dt)->format('d/m/Y') : '-';
                      @endphp
                    </td>
                  </tr>
                  <tr><th>Ulasan Pemohon</th><td>{{ $termination->applicant_comment ?: '-' }}</td></tr>
                </table>

                <h5 class="mt-4">Dokumen</h5>
                <ul class="mb-4">
                  @forelse($termination->documents as $doc)
                    <li>
                      <a href="{{ Storage::url($doc->file_path) }}" target="_blank">
                        {{ $doc->original_name ?? basename($doc->file_path) }}
                      </a>
                      <small class="text-muted">({{ strtoupper(str_replace('_',' ', $doc->doc_type)) }})</small>
                    </li>
                  @empty
                    <li class="text-muted">Tiada dokumen.</li>
                  @endforelse
                </ul>

                <h5 class="mt-2">Rekod Semakan</h5>
                <div class="table-responsive">
                  <table class="table table-sm table-striped">
                    <thead>
                      <tr>
                        <th>Peranan</th>
                        <th>Semakan</th>
                        <th>Sokongan</th>
                        <th>Keputusan</th>
                        <th>Ulasan</th>
                        <th>Tarikh</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($termination->reviews as $rev)
                        <tr>
                          <td>{{ $rev->reviewer_role }}</td>
                          <td>{{ $rev->review_status ?? '-' }}</td>
                          <td>{{ $rev->support_status ?? '-' }}</td>
                          <td>{{ $rev->decision ?? '-' }}</td>
                          <td>{{ $rev->comments ?? '-' }}</td>
                          <td>{{ $rev->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="6" class="text-muted text-center">Tiada rekod semakan.</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>

                <div class="mt-3">
                  <a href="{{ route('vessel-license-termination.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                  </a>
                </div>

                {{-- ====== TAMAT kandungan ====== --}}
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

