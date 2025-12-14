@extends('layouts.app')

@php
    use Carbon\Carbon;

    $formatDate = function ($value, $format = 'd/m/Y H:i') {
        return $value ? Carbon::parse($value)->format($format) : '-';
    };

    $statusTimeline = array_values(array_filter([
        [
            'label' => 'Permohonan Diluluskan',
            'date' => $app->approved_at ?? null,
            'status' => 'success',
        ],
        [
            'label' => 'Resit Bayaran Dihantar',
            'date' => $app->payment_processed_at ?? null,
            'status' => 'info',
        ],
        [
            'label' => 'Resit Disahkan',
            'date' => $app->payment_verified_at ?? null,
            'status' => 'info',
        ],
        [
            'label' => 'Lesen Dicetak',
            'date' => $app->license_printed_at ?? null,
            'status' => 'success',
        ],
        [
            'label' => 'Cetakan Disahkan',
            'date' => $app->print_confirmed_at ?? null,
            'status' => $app->print_result === 'rosak' ? 'danger' : 'success',
        ],
    ], fn ($item) => !empty($item['date'])));

    $documents = $payload['documents'] ?? [];
    $printHistoryRecords = [];
    if (!empty($app->print_confirmed_at)) {
        $printHistoryRecords[] = [
            'timestamp' => $app->print_confirmed_at,
            'serial' => $app->print_serial ?? null,
            'result' => $app->print_result ?? null,
            'reason' => $app->print_defect_reason ?? null,
            'notes' => $app->print_notes ?? null,
        ];
    }
@endphp

@push('styles')
<style>
  .summary-tile {
    background: #f8f9fa;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 16px 18px;
    height: 100%;
  }

  .summary-label {
    display: block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #6b7280;
    margin-bottom: 6px;
  }

  .summary-value {
    font-size: 1.05rem;
    font-weight: 600;
    color: #1f2937;
    word-break: break-word;
  }

  .summary-value.pin-number {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2563eb;
  }

  .section-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 24px;
  }

  .section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 16px;
    border-bottom: 2px solid #3C2387;
    padding-bottom: 6px;
  }

  .documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
  }

  .document-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 16px;
  }

  .document-title {
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 6px;
  }

  .empty-state {
    padding: 16px;
    background: #f1f5f9;
    border: 1px dashed #cbd5e1;
    border-radius: 6px;
    text-align: center;
    color: #475569;
  }

  .status-timeline {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .status-timeline li {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #e2e8f0;
  }

  .status-bullet {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
  }

  .status-success { background-color: #16a34a; }
  .status-info { background-color: #0ea5e9; }
  .status-danger { background-color: #dc2626; }

  .timeline-label {
    font-weight: 600;
    color: #1f2937;
  }

  .timeline-date {
    font-size: 0.85rem;
    color: #64748b;
  }

  .form-container {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 20px;
  }

  .form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 6px;
  }

  .form-label.required::after {
    content: ' *';
    color: #dc3545;
  }

  .form-control-plaintext {
    padding: 8px 12px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    color: #495057;
    font-size: 0.9rem;
  }

  .button-group-center {
    display: flex;
    justify-content: center;
    gap: 16px;
    flex-wrap: wrap;
  }

  .btn.action-hidden,
  .btn.tab-hidden {
    display: none !important;
  }

  @media (max-width: 991px) {
    .summary-tile {
      margin-bottom: 12px;
    }
  }

  .data-table {
    width: 100%;
    background: #ffffff;
    border-collapse: collapse;
    font-size: 0.9rem;
  }

  .data-table thead {
    background-color: #f8f9fa;
  }

  .data-table thead th {
    padding: 10px 12px;
    font-weight: 600;
    color: #495057;
    border: 1px solid #dee2e6;
    text-align: left;
  }

  .data-table tbody td {
    padding: 8px 12px;
    color: #212529;
    border: 1px solid #dee2e6;
  }

  .data-table tbody tr:hover {
    background-color: #f8f9fa;
  }

  .section-subtitle {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 15px;
  }

  .status-box__header h6 {
    font-weight: 600;
  }

  .status-box__body .kv-row {
    display: grid;
    grid-template-columns: 180px 16px 1fr;
    gap: .5rem;
    padding: .35rem 0;
    align-items: start;
    border-bottom: 1px solid var(--bs-border-color);
  }

  .status-box__body .kv-row:last-child {
    border-bottom: 0;
  }

  .status-toggle .chev {
    transition: transform .2s ease;
  }

  .status-toggle:not(.collapsed) .chev {
    transform: rotate(90deg);
  }

  .status-box--caps .status-box__header h6,
  .status-box--caps .status-box__header small,
  .status-box--caps .kv-value {
    text-transform: uppercase;
  }

  @media (max-width: 576px) {
    .status-box__body .kv-row {
      grid-template-columns: 130px 16px 1fr;
    }
  }
</style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="mb-0">Pencetakan Lesen Peralatan Tambahan</h3>
            <small>Peranan: {{ $userRole ?? 'KDP' }}</small>
          </div>
          <a href="{{ route('peralatan-tambahan.cetak-lesen.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left me-1"></i> Kembali
          </a>
        </div>
      </div>

      <div class="card mb-4">
        <div class="card-header bg-primary text-white">
          Semakan Pegawai
        </div>
        <div class="card-body">
            @include('app.partial.basicInfo', [
                'vessel_no' => $profilVesel->no_pendaftaran ?? 'N/A',
                'applicant_name' => $profilPemohon->pemohon ?? '-',
                'owner_name' => $profilVesel->pemilik_vessel ?? '-',
                'owner_ic' => $profilPemohon->ic ?? '-',
                'reference_no' => $profilPemohon->rujukan ?? 'Belum dijana',
                'application_date' => $profilPemohon->tarikh_mohon ?? '-'
            ])

          <ul class="nav nav-tabs" id="lesenTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" data-bs-target="#pemohon" type="button" role="tab" aria-controls="pemohon" aria-selected="true">Pemohon</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab" aria-controls="vesel" aria-selected="false">Vesel</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan" type="button" role="tab" aria-controls="permohonan" aria-selected="false">Permohonan</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab" aria-controls="dokumen" aria-selected="false">Dokumen</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" data-bs-target="#kesalahan" type="button" role="tab" aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="lpi-tab" data-bs-toggle="tab" data-bs-target="#lpi" type="button" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" data-bs-target="#laporanKejuruteraan" type="button" role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
            </li>
          </ul>

          <div class="tab-content p-4" id="lesenTabContent">
            {{-- TAB: Profil Pemohon --}}
            <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
              <!-- Maklumat Peribadi -->
              <h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
              <small class="text-muted">Maklumat peribadi pemohon</small>
              <hr>

              <div class="p-1 border rounded">
                <table class="table table-borderless mb-0">
                  <tbody>
                    <tr>
                      <td class="col-md-4 table-primary">Nama</td>
                      <td>{{ $profilPemohon->pemohon ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">No. Kad Pengenalan</td>
                      <td>{{ $profilPemohon->ic ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Umur</td>
                      <td>{{ $profilPemohon->umur ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Jantina</td>
                      <td>{{ $profilPemohon->jantina ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Agama</td>
                      <td>{{ $profilPemohon->agama ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Bangsa</td>
                      <td>{{ $profilPemohon->bangsa ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Status Perkahwinan</td>
                      <td>{{ $profilPemohon->status_perkahwinan ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Status OKU</td>
                      <td>{{ $profilPemohon->status_oku ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Status Bumiputera</td>
                      <td>{{ $profilPemohon->status_bumiputera ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Emel</td>
                      <td>{{ $profilPemohon->emel ?? '-' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <br>

              <!-- Maklumat Perhubungan -->
              <h5 class="fw-bold mb-0">Maklumat Perhubungan</h5>
              <small class="text-muted">Nombor telefon dan maklumat hubungan</small>
              <hr>

              <div class="p-1 border rounded">
                <table class="table table-borderless mb-0">
                  <tbody>
                    <tr>
                      <td class="col-md-4 table-primary">No. Telefon</td>
                      <td>{{ $profilPemohon->telefon ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">No. Telefon (Kedua)</td>
                      <td>{{ $profilPemohon->telefon_kedua ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">No. Telefon Pejabat</td>
                      <td>{{ $profilPemohon->telefon_pejabat ?? '-' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <br>

              <!-- Alamat Kediaman -->
              <h5 class="fw-bold mb-0">Alamat Kediaman</h5>
              <small class="text-muted">Alamat lengkap tempat tinggal</small>
              <hr>

              <div class="p-1 border rounded">
                <table class="table table-borderless mb-0">
                  <tbody>
                    <tr>
                      <td class="col-md-4 table-primary">Alamat</td>
                      <td>{{ $profilPemohon->alamat_kediaman ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Poskod</td>
                      <td>{{ $profilPemohon->poskod_kediaman ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Daerah</td>
                      <td>{{ $profilPemohon->daerah_kediaman ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Negeri</td>
                      <td>{{ $profilPemohon->negeri_kediaman ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Parlimen</td>
                      <td>{{ $profilPemohon->parlimen ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Kerusi Parlimen</td>
                      <td>{{ $profilPemohon->kerusi_parlimen ?? '-' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <br>

              <!-- Alamat Surat-Menyurat -->
              <h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
              <small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
              <hr>

              <div class="p-1 border rounded">
                <table class="table table-borderless mb-0">
                  <tbody>
                    <tr>
                      <td class="col-md-4 table-primary">Alamat Surat-Menyurat</td>
                      <td>{{ $profilPemohon->alamat_surat ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Poskod</td>
                      <td>{{ $profilPemohon->poskod_surat ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Daerah</td>
                      <td>{{ $profilPemohon->daerah_surat ?? '-' }}</td>
                    </tr>
                    <tr>
                      <td class="table-primary">Negeri</td>
                      <td>{{ $profilPemohon->negeri_surat ?? '-' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
              <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
              <small class="text-muted">Senarai vesel yang dimiliki oleh pemohon</small>
              <hr>

              <div class="border rounded p-1">
                <table class="table table-borderless">
                  <thead class="table-primary">
                    <tr>
                      <th scope="col">Bil.</th>
                      <th scope="col">No. Pendaftaran Vesel</th>
                      <th scope="col">Nama Vesel</th>
                      <th scope="col">Jenis Vesel</th>
                      <th scope="col">Tahun Dibina</th>
                      <th scope="col" class="text-center">Status</th>
                      <th scope="col" class="text-center">Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($applicant_vessels as $index => $vessel)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $vessel->no_pendaftaran ?? '-' }}</td>
                        <td>{{ $vessel->nama_vesel ?? '-' }}</td>
                        <td>{{ $vessel->jenis_vesel ?? '-' }}</td>
                        <td>{{ $vessel->tahun_dibina ?? '-' }}</td>
                        <td class="text-center">
                          @if(($vessel->status ?? '') === 'Aktif')
                            <span class="badge bg-success">Aktif</span>
                          @else
                            <span class="badge bg-secondary">Tidak Aktif</span>
                          @endif
                        </td>
                        <td class="text-center">
                          @if(!empty($vessel->id))
                            <button class="btn btn-primary btn-sm" type="button" onclick="window.open('{{ route('peralatan-tambahan.vessel.show', ['id' => $vessel->id]) }}', '_blank')">
                              <i class="fa fa-search"></i>
                            </button>
                          @else
                            <span class="text-muted small">-</span>
                          @endif
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="7" class="text-center">Tiada maklumat vesel ditemui.</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
              <div class="form-content-wrapper">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">No. Pendaftaran Vesel</label>
                    <input type="text" class="form-control" value="{{ $profilVesel->no_pendaftaran ?? '-' }}" disabled>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Jenis Peralatan</label>
                    <input type="text" class="form-control" value="{{ $app->equipment_type_label ?? $app->equipment_type ?? '-' }}" disabled>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Ulasan</label>
                    <textarea class="form-control" rows="4" disabled>{{ $app->remarks ?? ($payload['remarks'] ?? '-') }}</textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
              @if($isRayuan)
                <!-- Maklumat Dokumen Rayuan -->
                <h5 class="fw-bold mb-0">Maklumat Dokumen Rayuan</h5>
                <small class="text-muted">Senarai dokumen sokongan yang dimuat naik bersama rayuan</small>
                <hr>

                <div class="rounded border p-1">
                  <table class="table-borderless table">
                    <thead class="table-primary">
                      <tr>
                        <th scope="col">Bil.</th>
                        <th scope="col">Nama Fail</th>
                        <th scope="col">Tarikh Muat Naik</th>
                        <th scope="col">Saiz</th>
                        <th scope="col">Tindakan</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($rayuanDocuments as $index => $document)
                        @php
                          $uploadedAt = $document->created_at ?? $document->updated_at ?? null;
                          $formattedDate = $uploadedAt ? \Carbon\Carbon::parse($uploadedAt)->format('d/m/Y H:i:s') : '-';
                          $fileSize = isset($document->size) ? number_format($document->size / 1024, 2) . ' KB' : '-';
                          $downloadPath = isset($document->path) ? asset('storage/' . ltrim($document->path, '/')) : null;
                        @endphp
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $document->original_name ?? 'Dokumen Rayuan' }}</td>
                            <td>{{ $formattedDate }}</td>
                            <td>{{ $fileSize }}</td>
                            <td>
                              @if($downloadPath)
                                <button class="btn btn-primary btn-sm" type="button" onclick="window.open('{{ $downloadPath }}', '_blank')">
                                  <i class="fa fa-search"></i>
                                </button>
                                <a href="{{ $downloadPath }}"
                                   class="btn btn-success btn-sm ms-1"
                                   download="{{ $document->original_name ?? 'dokumen-rayuan' }}">
                                  <i class="fa fa-download"></i>
                                </a>
                              @else
                                <span class="text-muted small">Fail tidak dijumpai</span>
                              @endif
                            </td>
                          </tr>
                      @empty
                        <tr>
                          <td colspan="5" class="text-center">Tiada dokumen rayuan</td>
                        </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              @else
                <!-- Maklumat Dokumen Permohonan Regular -->
                @if(!empty($payload['supporting_documents']))
                  <div class="documents-grid">
                    @foreach($payload['supporting_documents'] as $index => $document)
                      <div class="document-card">
                        <div class="document-title">{{ $document['document_type'] ?? 'Dokumen #' . ($index + 1) }}</div>
                        <div class="text-muted small">Saiz: {{ $document['size'] ?? '-' }}</div>
                          <a href="{{ asset('storage/' . $document['path']) }}" target="_blank" class="btn btn-primary btn-sm">Lihat</a>
                      </div>
                    @endforeach
                  </div>
                @else
                  <div class="empty-state">Tiada dokumen sokongan untuk dipaparkan.</div>
                @endif
              @endif
            </div>

            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
              <div class="form-content-wrapper">
                <h6 class="section-subtitle">Rekod Kesalahan Vesel</h6>
                <div class="table-responsive">
                  <table class="data-table">
                    <thead>
                      <tr>
                        <th>Bil.</th>
                        <th>Pemilik</th>
                        <th>No. K.P.</th>
                        <th>Akta</th>
                        <th>Seksyen</th>
                        <th>Kesalahan</th>
                        <th>Tarikh Tangkapan</th>
                        <th>Keputusan</th>
                      </tr>
                    </thead>
                    <tbody>
                      @forelse($vesselViolations as $index => $violation)
                      <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $violation->pemilik ?? '-' }}</td>
                        <td>{{ $violation->no_kp ?? '-' }}</td>
                        <td>{{ $violation->akta ?? '-' }}</td>
                        <td>{{ $violation->seksyen ?? '-' }}</td>
                        <td>{{ $violation->kesalahan ?? '-' }}</td>
                        <td>{{ $violation->tarikh_tangkapan ?? '-' }}</td>
                        <td>{{ $violation->keputusan ?? '-' }}</td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="8" class="text-center">Tiada rekod kesalahan</td>
                      </tr>
                      @endforelse
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
              <div class="empty-state">Tiada laporan LPI berkaitan.</div>
            </div>

            <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
              <div class="empty-state">Tiada laporan kejuruteraan disertakan.</div>
            </div>

            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
              <!-- Status Permohonan -->
              <div class="w-100 d-flex justify-content-between align-items-start">
                <div>
                  <h5 class="fw-bold mb-0">Status Permohonan</h5>
                  <small class="text-muted">
                    Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
                  </small>
                </div>

                <div class="no-print">
                  <button type="button" class="btn" style="background-color: #3C2387; border-color: #3C2387; color: white;" onclick="window.print()">
                    <i class="fa fa-print me-1 "></i> Cetak
                  </button>
                </div>
              </div>
              <hr class="mt-2">

              @if ($applicationStatuses->isEmpty())
                  <div class="alert alert-light border">Tiada rekod status buat masa ini.</div>
              @else
                  @foreach ($applicationStatuses as $item)
                      @php
                          $dtRaw = $item->created_at ?? null;
                          try {
                              $dtLabel = $dtRaw ? \Carbon\Carbon::parse($dtRaw)->format('d M Y, h:i A') : '-';
                          } catch (\Throwable $e) {
                              $dtLabel = $dtRaw ?: '-';
                          }
                          $cid = 'statusDetails' . $loop->index;
                      @endphp

                      <div class="status-box status-box--caps rounded-3 mb-3 border">
                          <!-- Header: Title (kiri) & Date (kanan) + Arrow -->
                          <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                              <h6 class="mb-0">
                                  {{ $item->status_text ?? 'PROSES PERMOHONAN' }}
                                  <small class="text-muted">
                                      oleh {{ $item->user_role ?? '' }}
                                  </small>
                              </h6>

                              <div class="d-flex align-items-center gap-3">
                                  <small class="text-muted">{{ $dtLabel }}</small>
                                  <button class="btn btn-sm btn-outline-secondary status-toggle collapsed" type="button" data-bs-toggle="collapse"
                                      data-bs-target="#{{ $cid }}" aria-expanded="false" aria-controls="{{ $cid }}">
                                      <i class="fa fa-chevron-right chev"></i>
                                  </button>
                              </div>
                          </div>

                          <!-- Body: sentiasa papar Status & Ulasan -->
                          <div class="status-box__body p-3">
                              <div class="kv-row">
                                  <div class="kv-label">Status</div>
                                  <div class="kv-colon">:</div>
                                  <div class="kv-value">{{ $item->status_text ?? '-' }}</div>
                              </div>

                              <div class="kv-row">
                                  <div class="kv-label">{{ isset($item->is_rayuan) && $item->is_rayuan ? 'Justifikasi / Sebab Rayuan' : 'Ulasan' }}</div>
                                  <div class="kv-colon">:</div>
                                  <div class="kv-value">{{ $item->remarks ?? '-' }}</div>
                              </div>

                              <!-- Collapse: Pelaku & Peranan (default: tersembunyi) -->
                              <div id="{{ $cid }}" class="collapse mt-1">
                                  <div class="kv-row">
                                      <div class="kv-label">Nama</div>
                                      <div class="kv-colon">:</div>
                                      <div class="kv-value">{{ $item->user_name ?? '-' }}</div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  @endforeach
              @endif
            </div>

            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
              <div class="section-card">
                <h5 class="fw-bold mb-1">Tindakan: Cetak Lesen</h5>
                <p class="text-muted mb-4">
                  Sahkan PIN, masukkan Siri Kertas Lesen dan Cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
                </p>

                <div class="form-container">
                  <div class="row g-3 align-items-end">
                    <div class="col-lg-6 col-md-8">
                      <label class="form-label required">No. PIN</label>
                      <div class="input-group">
                        <input type="text" class="form-control" id="pinInput" placeholder="Masukkan PIN" maxlength="7" autocomplete="off" required>
                        <button type="button" class="btn btn-primary" id="sahkanPinBtn">Sahkan PIN</button>
                      </div>
                      <div id="pinFeedback" class="form-text mt-2" style="min-height: 20px;"></div>
                    </div>
                  </div>
                </div>

                <div id="printWorkflow" class="d-none mt-4">
                  <div class="alert alert-primary d-flex align-items-center gap-2" id="uniqueSerialAlert">
                    <i class="fa fa-shield-alt"></i>
                    <span>Setiap siri kertas lesen adalah unik dan akan direkod untuk setiap cubaan cetakan.</span>
                  </div>

                  <div class="table-responsive rounded border p-3 mb-3" id="printSection">
                    <table class="table table-borderless align-middle mb-0">
                      <thead class="table-primary">
                        <tr>
                          <th>No Lesen</th>
                          <th>Siri Kertas Lesen</th>
                          <th>Tindakan</th>
                          <th>Status</th>
                          <th class="text-center">Rekod</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>{{ $app->reference_no ?? '-' }}</td>
                          <td style="max-width: 260px;">
                            <input type="text" class="form-control form-control-sm serial-input" placeholder="Contoh: SLP-001234" style="min-width: 150px;" disabled>
                          </td>
                          <td>
                            <button type="button" class="btn btn-primary btn-sm cetak-lesen-btn" id="printBtn" title="Cetak Lesen" disabled>
                              Cetak
                            </button>
                          </td>
                          <td>
                            @php
                              $statusBadgeClass = 'badge bg-secondary';
                              $statusBadgeText = 'Belum Dicetak';
                              if ($app->workflow_status === 'COMPLETED' && $app->print_result) {
                                  if ($app->print_result === 'lulus') {
                                      $statusBadgeClass = 'badge bg-success';
                                      $statusBadgeText = 'Lulus';
                                  } else {
                                      $statusBadgeClass = 'badge bg-danger';
                                      $statusBadgeText = 'Rosak';
                                  }
                              } elseif ($app->print_confirmed_at || $app->license_printed_at) {
                                  $statusBadgeClass = 'badge bg-warning text-dark';
                                  $statusBadgeText = 'Belum Disahkan';
                              }
                            @endphp
                            <span class="{{ $statusBadgeClass }}" id="statusBadge">{{ $statusBadgeText }}</span>
                          </td>
                          <td class="text-center">
                            <button type="button"
                                    class="btn btn-outline-secondary btn-sm rekod-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#sahkanHasilModal"
                                    data-app-id="{{ $app->id }}"
                                    data-ref-no="{{ $app->reference_no }}"
                                    title="Sahkan Hasil Cetakan">
                              <i class="fa fa-bars"></i>
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="table-responsive rounded border p-3 mb-3 {{ empty($printHistoryRecords) ? 'd-none' : '' }}" id="printHistorySection">
                    <table class="table table-borderless align-middle mb-0">
                      <thead class="table-primary">
                        <tr>
                          <th style="width: 60px;">Bil</th>
                          <th style="min-width: 180px;">Masa</th>
                          <th style="min-width: 160px;">Siri Kertas</th>
                          <th style="min-width: 120px;">Keputusan</th>
                          <th style="min-width: 180px;">Sebab Rosak</th>
                          <th style="min-width: 180px;">Catatan</th>
                        </tr>
                      </thead>
                      <tbody id="printHistoryBody">
                        @forelse($printHistoryRecords as $index => $record)
                          <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $formatDate($record['timestamp']) }}</td>
                            <td>{{ $record['serial'] ?? '-' }}</td>
                            <td>{{ $record['result'] === 'rosak' ? 'Rosak' : 'Lulus' }}</td>
                            <td>{{ $record['reason'] ?? '-' }}</td>
                            <td>{{ $record['notes'] ?? '-' }}</td>
                          </tr>
                        @empty
                          <tr id="printHistoryEmptyRow">
                            <td colspan="6" class="text-center text-muted py-3">Tiada rekod cetakan.</td>
                          </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  <div id="successNotification" class="alert alert-success alert-dismissible fade show d-none" role="alert">
                    <i class="fa fa-check-circle me-2"></i>
                    <strong>Berjaya!</strong>
                    <span id="successMessage">Hasil cetakan telah direkod.</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer bg-white">
          <div class="d-flex justify-content-center gap-2">
            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
              <i class="fa fa-arrow-left me-1"></i> Kembali
            </button>
            <button type="button" id="btnNextTab" class="btn btn-light">
              Seterusnya <i class="fa fa-arrow-right ms-1"></i>
            </button>
            <button type="button" id="btnSubmitTab" class="btn btn-success tab-hidden action-hidden">
              <i class="fa fa-paper-plane me-1"></i> Hantar
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="sahkanHasilModal" tabindex="-1" aria-labelledby="sahkanHasilModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sahkanHasilModalLabel">Sahkan Hasil Cetakan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form id="sahkanHasilForm" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">No Lesen</label>
            <input type="text" class="form-control" id="modalRefNo" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Siri Kertas</label>
            <input type="text" class="form-control" placeholder="AS0123" readonly>
          </div>
          @if($app->workflow_status === 'COMPLETED')
            <div class="mb-3">
              <label class="form-label">Hasil Cetakan</label>
              <div class="form-control-plaintext">
                @if($app->print_result === 'lulus')
                  <span class="badge bg-success">Lulus (Tiada Kecacatan)</span>
                @else
                  <span class="badge bg-danger">Rosak / Kecacatan</span>
                @endif
              </div>
            </div>
            @if($app->print_result === 'rosak' && $app->print_defect_reason)
              <div class="mb-3">
                <label class="form-label">Sebab Kecacatan</label>
                <div class="form-control-plaintext">{{ $app->print_defect_reason ?: '-' }}</div>
              </div>
            @endif
            <div class="mb-3">
              <label class="form-label">Catatan</label>
              <div class="form-control-plaintext">{{ $app->print_notes ?: '-' }}</div>
            </div>
          @else
            <div class="mb-3">
              <label class="form-label">Hasil Cetakan</label>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="hasil_cetakan" id="lulus" value="lulus" checked>
                <label class="form-check-label" for="lulus">Lulus (Tiada Kecacatan)</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="hasil_cetakan" id="rosak" value="rosak">
                <label class="form-check-label" for="rosak">Rosak / Kecacatan</label>
              </div>
            </div>
            <div class="mb-3 d-none" id="sebabKecacatan">
              <label class="form-label">Sebab Kecacatan (pilihan)</label>
              <input type="text" class="form-control" name="sebab_kecacatan" placeholder="Contoh: Kertas koyak, cetakan kabur, salah maklumat">
              <div class="form-text">Sila nyatakan sebab kecacatan jika berkenaan</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Catatan (pilihan)</label>
              <input type="text" class="form-control" name="catatan" placeholder="Catatan tambahan">
            </div>
          @endif
        </div>
        <div class="modal-footer">
          @if($app->workflow_status === 'COMPLETED')
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            <button type="button" class="btn btn-success" disabled>
              <i class="fa fa-check"></i> Sudah Selesai
            </button>
          @else
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Sahkan &amp; Rekod</button>
          @endif
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabContainer = document.getElementById('lesenTabs');
    const btnPrevTab = document.getElementById('btnPrevTab');
    const btnNextTab = document.getElementById('btnNextTab');
    const submitNavBtn = document.getElementById('btnSubmitTab');
    const submitNavDefaultHtml = submitNavBtn ? submitNavBtn.innerHTML : '';

    function updateSubmitButtonState() {
        if (!submitNavBtn) {
            return;
        }
        const canSubmit = printRecorded && statusBadge && statusBadge.textContent.trim() === 'Lulus';
        submitNavBtn.disabled = !canSubmit;
    }

    submitNavBtn?.addEventListener('click', (event) => {
        if (submitNavBtn.classList.contains('tab-hidden') || submitNavBtn.classList.contains('action-hidden')) {
            return;
        }
        if (submitNavBtn.disabled) {
            event.preventDefault();
            return;
        }
        event.preventDefault();
        handleSubmit();
    });

    if (tabContainer) {
        const tabTriggers = tabContainer.querySelectorAll('[data-bs-toggle="tab"]');
        const getActiveIndex = () => Array.from(tabTriggers).findIndex((trigger) => trigger.classList.contains('active'));
        const showIndex = (index) => {
            if (index < 0 || index >= tabTriggers.length) {
                return;
            }
            new bootstrap.Tab(tabTriggers[index]).show();
        };
        const updateNavButtons = () => {
            const index = getActiveIndex();
            const lastIndex = tabTriggers.length - 1;
            const isFirst = index <= 0;
            const isLast = index >= lastIndex;

            if (btnPrevTab) {
                btnPrevTab.classList.toggle('d-none', isFirst);
                btnPrevTab.disabled = isFirst;
            }
            if (btnNextTab) {
                btnNextTab.classList.toggle('d-none', isLast);
                btnNextTab.disabled = isLast;
            }
            if (submitNavBtn) {
                submitNavBtn.classList.toggle('tab-hidden', !isLast);
            }
        };

        btnPrevTab?.addEventListener('click', () => showIndex(getActiveIndex() - 1));
        btnNextTab?.addEventListener('click', () => showIndex(getActiveIndex() + 1));
        tabContainer.addEventListener('shown.bs.tab', updateNavButtons);
        updateNavButtons();
    }

    const pinInput = document.getElementById('pinInput');
    const sahkanPinBtn = document.getElementById('sahkanPinBtn');
    const pinFeedback = document.getElementById('pinFeedback');
    const printWorkflow = document.getElementById('printWorkflow');
    const uniqueSerialAlert = document.getElementById('uniqueSerialAlert');
    const printSection = document.getElementById('printSection');
    const printHistorySection = document.getElementById('printHistorySection');
    const historyTableBody = document.getElementById('printHistoryBody');
    let historyEmptyRow = document.getElementById('printHistoryEmptyRow');
    const printBtn = document.getElementById('printBtn');
    const printBtnDefaultHtml = printBtn ? printBtn.innerHTML : '';
    const displayPin = document.getElementById('displayPin');
    const serialInput = document.querySelector('#printSection .serial-input');
    const statusBadge = document.getElementById('statusBadge');
    const successNotification = document.getElementById('successNotification');
    const successMessage = document.getElementById('successMessage');
    const submitNavLoading = '<i class="fa fa-spinner fa-spin"></i> Menghantar...';

    let pinVerified = false;
    let printRecorded = {{ $app->workflow_status === 'COMPLETED' && $app->print_result === 'lulus' ? 'true' : 'false' }};
    const licenseAlreadyPrinted = {{ $app->license_printed_at ? 'true' : 'false' }};

    updateSubmitButtonState();

    function showElement(section) {
        section?.classList.remove('d-none');
    }

    function hideElement(section) {
        section?.classList.add('d-none');
    }

    function lockPrintControls(disabled = true) {
        if (serialInput) {
            serialInput.disabled = disabled;
            if (!disabled) {
                serialInput.classList.remove('is-invalid');
            }
        }
        if (printBtn) {
            printBtn.disabled = disabled;
        }
    }

    function resetWorkflowState() {
        hideElement(printWorkflow);
        hideElement(printHistorySection);
        if (uniqueSerialAlert) {
            uniqueSerialAlert.classList.add('d-none');
        }
        if (serialInput) {
            serialInput.value = '';
            serialInput.classList.remove('is-invalid');
        }
        if (printBtn) {
            printBtn.innerHTML = printBtnDefaultHtml;
        }
        if (successNotification) {
            successNotification.classList.add('d-none');
        }
        hideSubmissionControls();
        lockPrintControls(true);
        pinVerified = false;
        printRecorded = false;
    }

    function showPrintWorkflow(pin) {
        showElement(printWorkflow);
        showElement(printSection);
        showElement(printHistorySection);
        if (uniqueSerialAlert) {
            uniqueSerialAlert.classList.remove('d-none');
        }
        lockPrintControls(false);
        if (printBtn) {
            printBtn.innerHTML = printBtnDefaultHtml;
        }
        if (displayPin) {
            displayPin.textContent = pin || '{{ str_repeat('*', 7) }}';
        }
        if (successNotification) {
            successNotification.classList.add('d-none');
        }
    }

    function showPinFeedback(message, type) {
        if (!pinFeedback) {
            return;
        }
        pinFeedback.textContent = message;
        pinFeedback.className = type ? 'form-text text-' + type : 'form-text';
    }

    function updateStatusBadge(result) {
        if (!statusBadge) {
            return;
        }
        if (result === 'lulus') {
            statusBadge.textContent = 'Lulus';
            statusBadge.className = 'badge bg-success';
        } else if (result === 'rosak') {
            statusBadge.textContent = 'Rosak';
            statusBadge.className = 'badge bg-danger';
        } else {
            statusBadge.textContent = 'Belum Dicetak';
            statusBadge.className = 'badge bg-secondary';
        }
    }

    function hasHistoryRows() {
        if (!historyTableBody) {
            return false;
        }
        const rows = Array.from(historyTableBody.querySelectorAll('tr'));
        if (!rows.length) {
            return false;
        }
        if (rows.length === 1 && rows[0].id === 'printHistoryEmptyRow') {
            return false;
        }
        return true;
    }

    function appendHistoryRow({ time, serial, result, reason, notes }) {
        if (!historyTableBody) {
            return;
        }

        if (historyEmptyRow) {
            historyEmptyRow.remove();
            historyEmptyRow = null;
        }

        const rowCount = historyTableBody.querySelectorAll('tr').length;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${rowCount + 1}</td>
            <td>${time}</td>
            <td>${serial || '-'}</td>
            <td>${result === 'rosak' ? 'Rosak' : 'Lulus'}</td>
            <td>${reason || '-'}</td>
            <td>${notes || '-'}</td>
        `;
        historyTableBody.appendChild(row);
        showElement(printHistorySection);
    }

    function formatDateTime(date) {
        const d = typeof date === 'string' ? new Date(date) : date;
        if (Number.isNaN(d.getTime())) {
            return '-';
        }
        return d.toLocaleString('ms-MY', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        });
    }

    function showSubmissionControls() {
        if (!submitNavBtn) {
            return;
        }
        submitNavBtn.classList.remove('action-hidden');
        updateSubmitButtonState();
    }

    function hideSubmissionControls() {
        if (!submitNavBtn) {
            return;
        }
        submitNavBtn.classList.add('action-hidden');
        submitNavBtn.disabled = false;
        submitNavBtn.innerHTML = submitNavDefaultHtml;
    }

    function showSuccess(message) {
        if (!successNotification || !successMessage) {
            alert(message);
            return;
        }
        successMessage.textContent = message;
        successNotification.classList.remove('d-none');
        successNotification.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => {
            successNotification.classList.add('d-none');
        }, 5000);
    }

    function showError(message) {
        alert(message);
    }

    lockPrintControls(true);

    if (licenseAlreadyPrinted) {
        pinVerified = true;
        showPrintWorkflow('{{ $app->pin_number }}');
        showSubmissionControls();
        if (printRecorded) {
            lockPrintControls(true);
            if (printBtn) {
                printBtn.innerHTML = '<i class="fa fa-check"></i> Sudah Dicetak';
            }
        } else {
            lockPrintControls(false);
        }
        if (hasHistoryRows()) {
            showElement(printHistorySection);
        }
        updateSubmitButtonState();
    } else {
        resetWorkflowState();
    }

    pinInput?.addEventListener('input', function() {
        const pin = pinInput.value.trim();
        if (pin.length === 7) {
            showPinFeedback('Klik butang sahkan untuk mengesahkan PIN', 'info');
        } else {
            showPinFeedback('', '');
            resetWorkflowState();
        }
    });

    sahkanPinBtn?.addEventListener('click', function() {
        const pin = pinInput.value.trim();
        if (pin.length !== 7) {
            showPinFeedback('PIN mesti 7 karakter', 'danger');
            return;
        }

        sahkanPinBtn.disabled = true;
        const originalText = sahkanPinBtn.innerHTML;
        sahkanPinBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memeriksa...';

        fetch('{{ route('peralatan-tambahan.cetak-lesen.verify-pin', $app->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ pin_number: pin })
        })
        .then((response) => {
            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }
            return response.json();
        })
        .then((data) => {
            if (data.success && data.pin_match) {
                pinVerified = true;
                printRecorded = false;
                showPinFeedback('PIN disahkan', 'success');
                showPrintWorkflow(pin);
                showSubmissionControls();
                lockPrintControls(false);
                updateStatusBadge('pending');
            } else {
                showPinFeedback(data.message || 'PIN tidak berjaya disahkan', 'danger');
            }
        })
        .catch((error) => {
            showPinFeedback('Ralat semasa memeriksa PIN: ' + error.message, 'danger');
        })
        .finally(() => {
            sahkanPinBtn.disabled = false;
            sahkanPinBtn.innerHTML = originalText;
        });
    });

    printBtn?.addEventListener('click', function() {
        const pin = pinInput.value.trim();
        if (!pinVerified) {
            showError('Sila sahkan PIN terlebih dahulu.');
            return;
        }

        const serial = serialInput ? serialInput.value.trim() : '';
        if (!serial) {
            serialInput?.classList.add('is-invalid');
            return;
        }
        serialInput.classList.remove('is-invalid');

        const originalText = printBtn.innerHTML;
        printBtn.disabled = true;
        printBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mencetak...';

        fetch('{{ route('peralatan-tambahan.cetak-lesen.print', $app->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ pin_number: pin })
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                window.open('{{ route('peralatan-tambahan.cetak-lesen.generate-pdf', $app->id) }}', '_blank');
                showPrintWorkflow(pin);
                showSubmissionControls();
                printBtn.innerHTML = '<i class="fa fa-check"></i> Sudah Dicetak';
                printBtn.disabled = false;
            } else {
                showError(data.message || 'Ralat semasa mencetak');
                printBtn.disabled = false;
                printBtn.innerHTML = originalText;
            }
        })
        .catch(() => {
            showError('Ralat semasa mencetak');
            printBtn.disabled = false;
            printBtn.innerHTML = originalText;
        });
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('cetak-lesen-btn')) {
            window.open('{{ route('peralatan-tambahan.cetak-lesen.generate-pdf', $app->id) }}', '_blank');
        }
    });

    document.addEventListener('change', function(e) {
        if (e.target.name === 'hasil_cetakan') {
            const sebabKecacatan = document.getElementById('sebabKecacatan');
            if (sebabKecacatan) {
                if (e.target.value === 'rosak') {
                    sebabKecacatan.classList.remove('d-none');
                } else {
                    sebabKecacatan.classList.add('d-none');
                    const input = sebabKecacatan.querySelector('input[name="sebab_kecacatan"]');
                    if (input) {
                        input.value = '';
                    }
                }
            }
        }
    });

    const sahkanHasilModal = document.getElementById('sahkanHasilModal');
    if (sahkanHasilModal) {
        sahkanHasilModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const refNo = button?.getAttribute('data-ref-no') || '-';
            document.getElementById('modalRefNo').value = refNo;
            const form = document.getElementById('sahkanHasilForm');
            form.action = '{{ route('peralatan-tambahan.cetak-lesen.confirm-print', $app->id) }}';
        });

        document.getElementById('sahkanHasilForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const serialBeforeSubmit = serialInput ? serialInput.value.trim() : '';

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                return response.json();
            })
            .then((data) => {
                if (data.success) {
                    if (data.result === 'lulus') {
                        printRecorded = true;
                        lockPrintControls(true);
                        if (printBtn) {
                            printBtn.innerHTML = '<i class="fa fa-check"></i> Sudah Dicetak';
                        }
                    } else {
                        printRecorded = false;
                        lockPrintControls(false);
                        if (printBtn) {
                            printBtn.innerHTML = printBtnDefaultHtml;
                            printBtn.disabled = false;
                        }
                        if (serialInput) {
                            serialInput.value = '';
                            serialInput.focus();
                        }
                    }

                    updateStatusBadge(data.result);
                    appendHistoryRow({
                        time: formatDateTime(new Date()),
                        serial: serialBeforeSubmit,
                        result: data.result,
                        reason: formData.get('sebab_kecacatan') ? String(formData.get('sebab_kecacatan')).trim() : '',
                        notes: formData.get('catatan') ? String(formData.get('catatan')).trim() : ''
                    });

                    const modalInstance = bootstrap.Modal.getInstance(sahkanHasilModal);
                    modalInstance.hide();
                    showSuccess(data.message);
                    updateSubmitButtonState();
                } else {
                    showError(data.message || 'Ralat semasa merekod hasil cetakan');
                }
            })
            .catch((error) => {
                showError('Ralat semasa merekod hasil cetakan: ' + error.message);
            });
        });
    }

    function handleSubmit() {
        if (!submitNavBtn) {
            return;
        }
        if (!printRecorded) {
            showError('Sila rekod hasil cetakan terlebih dahulu.');
            updateSubmitButtonState();
            return;
        }
        if (!statusBadge || statusBadge.textContent.trim() !== 'Lulus') {
            showError('Hantar hanya boleh dilakukan setelah status "Lulus".');
            updateSubmitButtonState();
            return;
        }

        submitNavBtn.disabled = true;
        submitNavBtn.innerHTML = submitNavLoading;

        fetch('{{ route('peralatan-tambahan.cetak-lesen.hantar', $app->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                showSuccess(data.message);
                setTimeout(() => {
                    window.location.href = data.redirect_url;
                }, 1500);
            } else {
                showError(data.message || 'Ralat semasa menghantar');
                submitNavBtn.disabled = false;
                submitNavBtn.innerHTML = submitNavDefaultHtml;
                updateSubmitButtonState();
            }
        })
        .catch((error) => {
            showError('Ralat semasa menghantar: ' + error.message);
            submitNavBtn.disabled = false;
            submitNavBtn.innerHTML = submitNavDefaultHtml;
            updateSubmitButtonState();
        });
    }
});
</script>
@endpush
