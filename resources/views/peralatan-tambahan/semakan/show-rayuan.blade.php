@extends('layouts.app')

@section('content')

<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h3 class="mb-0">Semakan Rayuan Permohonan Peralatan Tambahan</h3>
                        <small>{{ $roleConfig['name'] ?? 'User' }} • Rayuan</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    Semakan Rayuan
                </div>
                <div class="card-body">

                    @php
                        $rayuanReference = $rayuan->reference_no ?? null;
                        $applicationReference = $app->reference_no ?? null;
                        $compositeReference = null;

                        if ($rayuanReference) {
                            $compositeReference = 'Rayuan: ' . $rayuanReference;
                        }

                        if ($applicationReference) {
                            $compositeReference = $compositeReference
                                ? $compositeReference . ' | Permohonan: ' . $applicationReference
                                : 'Permohonan: ' . $applicationReference;
                        }

                        $rayuanSubmittedAt = $rayuan->submitted_at
                            ? \Carbon\Carbon::parse($rayuan->submitted_at)->format('d/m/Y H:i:s')
                            : ($profilPemohon->tarikh_mohon ?? '-');
                    @endphp

                    @include('app.partial.basicInfo', [
                        'vessel_no' => $profilVesel->no_pendaftaran ?? 'N/A',
                        'applicant_name' => $profilPemohon->pemohon ?? '-',
                        'owner_name' => $profilVesel->pemilik_vessel ?? '-',
                        'owner_ic' => $profilPemohon->ic ?? '-',
                        'reference_no' => $compositeReference ?? 'Belum dijana',
                        'application_date' => $rayuanSubmittedAt
                    ])

                    {{-- Main Tabs --}}
                    <div class="mb-3">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                    aria-controls="pemohon" aria-selected="true">Pemohon</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vessel" role="tab"
                                    aria-controls="vesel" aria-selected="false">Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                    aria-controls="permohonan" aria-selected="false">Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                    aria-controls="dokumen" aria-selected="false">Dokumen</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                    aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                    aria-selected="false">Laporan LPI</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan"
                                    role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                    aria-controls="status" aria-selected="false">Status Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                    aria-controls="tindakan" aria-selected="false">Tindakan</a>
                            </li>
                        </ul>

                    <div class="tab-content p-4" id="myTabContent">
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

                      {{-- TAB: Profil Vesel --}}
                      <div class="tab-pane fade" id="vessel" role="tabpanel" aria-labelledby="vessel-tab">
                        <!-- Maklumat Vesel -->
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
                                  @if($vessel->status == 'Aktif')
                                      <span class="badge bg-success">Aktif</span>
                                  @else
                                      <span class="badge bg-secondary">Tidak Aktif</span>
                                  @endif
                              </td>
                              <td class="text-center">
                                 <button class="btn btn-primary btn-sm" onclick="window.open('{{ route('peralatan-tambahan.vessel.show', ['id' => $vessel->id]) }}', '_blank')">
                                 <i class="fa fa-search"></i>
                                </button>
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

                      {{-- TAB: Maklumat Permohonan --}}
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
                              <textarea class="form-control" rows="4" disabled>{{ $app->remarks ?? '-' }}</textarea>
                            </div>
                          </div>
                        </div>
                      </div>

                      {{-- TAB: Rekod Kesalahan --}}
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

                      {{-- TAB: Laporan LPI --}}
                      <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                        <!-- Rekod Pemeriksaan Vesel -->
                        <h5 class="fw-bold mb-0">Rekod Pemeriksaan Vesel</h5>
                        <small class="text-muted">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</small>
                        <hr>

                        <div class="border rounded p-1">
                          <table class="table table-borderless">
                            <thead class="table-primary">
                              <tr>
                                <th scope="col">Bil.</th>
                                <th scope="col">No. Pendaftaran Vesel</th>
                                <th scope="col">Tarikh Pemeriksaan</th>
                                <th scope="col">Tarikh Sah Pemeriksaan</th>
                                <th scope="col">Pegawai Pemeriksa</th>
                                <th scope="col">Status</th>
                                <th scope="col">Laporan</th>
                              </tr>
                            </thead>
                            <tbody>
                              @php
                                // Dummy data - replace with actual inspection records
                                $inspectionRecords = [];
                              @endphp
                              @forelse($inspectionRecords as $index => $record)
                                <tr>
                                  <td>{{ $index + 1 }}</td>
                                  <td>{{ $record->vessel_no ?? '-' }}</td>
                                  <td>{{ $record->inspection_date ?? '-' }}</td>
                                  <td>{{ $record->valid_until ?? '-' }}</td>
                                  <td>{{ $record->inspector_name ?? '-' }}</td>
                                  <td>
                                    @if(isset($record->status))
                                      @if($record->status == 'Lulus')
                                        <span class="badge bg-success">Lulus</span>
                                      @elseif($record->status == 'Dalam Proses')
                                        <span class="badge bg-warning text-dark">Dalam Proses</span>
                                      @else
                                        <span class="badge bg-danger">Gagal</span>
                                      @endif
                                    @else
                                      -
                                    @endif
                                  </td>
                                  <td>
                                    <button class="btn btn-primary btn-sm" onclick="window.open('/inspection/{{ $record->id }}', '_blank')">
                                      <i class="fa fa-search"></i>
                                    </button>
                                  </td>
                                </tr>
                              @empty
                                <tr>
                                  <td colspan="7" class="text-center">Tiada rekod pemeriksaan</td>
                                </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>

                      {{-- TAB: Laporan Kejuruteraan --}}
                      <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                        <!-- Rekod Pemeriksaan Vesel -->
                        <h5 class="fw-bold mb-0">Rekod Pemeriksaan Vesel</h5>
                        <small class="text-muted">Senarai rekod pemeriksaan teknikal dan keselamatan vesel</small>
                        <hr>

                        <div class="rounded border p-1">
                          <table class="table-borderless table">
                            <thead class="table-primary">
                              <tr>
                                <th scope="col">Bil.</th>
                                <th scope="col">No. Pendaftaran Vesel</th>
                                <th scope="col">Tarikh Pemeriksaan</th>
                                <th scope="col">Tarikh Sah Pemeriksaan</th>
                                <th scope="col">Pegawai Pemeriksa</th>
                                <th scope="col">Status</th>
                                <th scope="col">Laporan</th>
                              </tr>
                            </thead>
                            <tbody>
                              @php
                                // Dummy data - replace with actual GA inspection records
                                $gaRecords = [];
                              @endphp
                              @forelse($gaRecords as $index => $record)
                                <tr>
                                  <td>{{ $index + 1 }}</td>
                                  <td>{{ $record->vessel_no ?? '-' }}</td>
                                  <td>{{ $record->inspection_date ?? '-' }}</td>
                                  <td>{{ $record->valid_until ?? '-' }}</td>
                                  <td>{{ $record->inspector_name ?? '-' }}</td>
                                  <td>
                                    @if(isset($record->status))
                                      @if($record->status == 'Lulus')
                                        <span class="badge bg-success">Lulus</span>
                                      @elseif($record->status == 'Dalam Proses')
                                        <span class="badge bg-warning text-dark">Dalam Proses</span>
                                      @else
                                        <span class="badge bg-danger">Gagal</span>
                                      @endif
                                    @else
                                      -
                                    @endif
                                  </td>
                                  <td>
                                    <button class="btn btn-primary btn-sm" onclick="window.open('/inspection/{{ $record->id }}', '_blank')">
                                      <i class="fa fa-search"></i>
                                    </button>
                                  </td>
                                </tr>
                              @empty
                                <tr>
                                  <td colspan="7" class="text-center">Tiada rekod pemeriksaan</td>
                                </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>

                      {{-- TAB: Dokumen --}}
                      <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                        <!-- Maklumat Dokumen -->
                        <h5 class="fw-bold mb-0">Maklumat Dokumen Rayuan</h5>
                        <small class="text-muted">Senarai dokumen sokongan yang dimuat naik bersama rayuan</small>
                        <hr>

                        @php
                          $rayuanDocs = isset($rayuanDocuments) ? $rayuanDocuments : collect();
                        @endphp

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
                              @forelse($rayuanDocs as $index => $document)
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
                      </div>


                      {{-- TAB: Status Permohonan --}}
                      <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                        <!-- Status Permohonan (Boxes + collapsible, ALL CAPS) -->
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
                                    $cid = 'statusDetails' . $loop->index; // id unik untuk collapse
                                @endphp

                                <div class="status-box status-box--caps rounded-3 mb-3 border">
                                    <!-- Header: Title (kiri) & Date (kanan) + Arrow -->
                                    <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                                        <h6 class="mb-0">
                                            {{-- Default title from status, can be improved --}}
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

                      {{-- TAB: Tindakan --}}
                      <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                        <div class="form-content-wrapper">
                          @if($canReview)
                            <form id="semakan-form" action="{{ route('peralatan-tambahan.semakan.submit-rayuan-action', $rayuan->id) }}" method="POST">
                              @csrf
                              <input type="hidden" name="rayuan_id" value="{{ $rayuan->id }}">

                              @if($userRole === 'KCSPTN')
                                {{-- KCSPTN: Semakan & Sokongan --}}
                                <input type="hidden" name="action_type" id="kcsptn_action_type" value="">
                                <div class="card-header mb-3 pl-0">
                                  <h5 class="fw-bold mb-0">Tindakan: Semakan &amp; Sokongan</h5>
                                  <small class="text-muted">
                                    Pilih keputusan semakan dan, jika lengkap, nyatakan sokongan beserta ulasan.
                                  </small>
                                </div>

                                <!-- Semakan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila pilih semakan untuk rayuan ini</small>
                                </div>

                                <div class="d-flex mb-4 gap-4">
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="support_review_flag" id="semakanLengkap_sokongan" value="1" required>
                                    <label class="form-check-label" for="semakanLengkap_sokongan">Lengkap</label>
                                  </div>
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="support_review_flag" id="semakanTidakLengkap_sokongan" value="0">
                                    <label class="form-check-label" for="semakanTidakLengkap_sokongan">Tidak Lengkap</label>
                                  </div>
                                </div>

                                <!-- Sokongan (muncul hanya jika Semakan = Lengkap) -->
                                <div id="sokonganSection" style="display: none;">
                                  <div class="mb-3 pl-0">
                                    <label class="fw-bold mb-0">Sokongan <span class="text-danger">*</span></label><br>
                                    <small class="text-muted">Sila berikan sokongan anda untuk rayuan ini</small>
                                  </div>

                                  <div class="d-flex mb-4 gap-4">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="support_flag" id="sokong_ya" value="1">
                                      <label class="form-check-label" for="sokong_ya">Sokong</label>
                                    </div>
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="support_flag" id="sokong_tidak" value="0">
                                      <label class="form-check-label" for="sokong_tidak">Tidak Sokong</label>
                                    </div>
                                  </div>
                                </div>

                                <!-- Ulasan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan/sokongan ini</small>
                                </div>
                                <textarea name="support_remarks" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                                <script>
                                  (function () {
                                    const semakanLengkap = document.getElementById('semakanLengkap_sokongan');
                                    const semakanTidak   = document.getElementById('semakanTidakLengkap_sokongan');
                                    const section        = document.getElementById('sokonganSection');
                                    const sokongYa       = document.getElementById('sokong_ya');
                                    const sokongTidak    = document.getElementById('sokong_tidak');
                                    const sokonganRadios = [sokongYa, sokongTidak];
                                    const hiddenActionInput = document.getElementById('kcsptn_action_type');

                                    function syncSokonganVisibility() {
                                      const lengkap = semakanLengkap.checked;
                                      section.style.display = lengkap ? 'block' : 'none';

                                      sokonganRadios.forEach(r => {
                                        r.required = lengkap;
                                        if (!lengkap) r.checked = false;
                                      });
                                    }

                                    function updateActionType() {
                                        if (semakanLengkap.checked) {
                                            if (sokongYa.checked) {
                                                hiddenActionInput.value = 'sokong';
                                            } else if (sokongTidak.checked) {
                                                hiddenActionInput.value = 'tidak_sokong';
                                            } else {
                                                hiddenActionInput.value = '';
                                            }
                                        } else if (semakanTidak.checked) {
                                            hiddenActionInput.value = 'tidak_lengkap';
                                        } else {
                                            hiddenActionInput.value = '';
                                        }
                                    }

                                    semakanLengkap.addEventListener('change', () => {
                                        syncSokonganVisibility();
                                        updateActionType();
                                    });
                                    semakanTidak.addEventListener('change', () => {
                                        syncSokonganVisibility();
                                        updateActionType();
                                    });
                                    sokongYa.addEventListener('change', updateActionType);
                                    sokongTidak.addEventListener('change', updateActionType);

                                    // Init on load
                                    syncSokonganVisibility();
                                    updateActionType();
                                  })();
                                </script>
                              @elseif($userRole === 'PPN')
                                {{-- PPN: Semakan & Keputusan (template-aligned layout) --}}
                                <input type="hidden" name="action_type" id="ppn_action_type" value="">
                                <div class="card-header mb-3 pl-0">
                                  <h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
                                  <small class="text-muted">
                                    Pilih hasil semakan dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan adalah lengkap.
                                  </small>
                                </div>
                                <hr class="mb-3">

                                <!-- Semakan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila pilih status semakan untuk rayuan ini</small>
                                </div>

                                <div class="d-flex mb-4 gap-4">
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision_review_flag" id="semakanLengkap_keputusan" value="1" required>
                                    <label class="form-check-label" for="semakanLengkap_keputusan">Lengkap</label>
                                  </div>
                                  <div class="form-check">
                                    <input class="form-check-input" type="radio" name="decision_review_flag" id="semakanTidakLengkap_keputusan" value="0">
                                    <label class="form-check-label" for="semakanTidakLengkap_keputusan">Tidak Lengkap</label>
                                  </div>
                                </div>

                                <!-- Keputusan (muncul hanya jika Semakan = Lengkap) -->
                                <div id="keputusanSection" style="display: none;">
                                  <div class="mb-3 pl-0">
                                    <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
                                    <small class="text-muted">Sila pilih keputusan untuk rayuan ini</small>
                                  </div>

                                  <div class="d-flex mb-4 gap-4">
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="decision_flag" id="keputusan_lulus" value="diluluskan">
                                      <label class="form-check-label" for="keputusan_lulus">Lulus</label>
                                    </div>
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="decision_flag" id="keputusan_tidak" value="tidak_diluluskan">
                                      <label class="form-check-label" for="keputusan_tidak">Tidak Lulus</label>
                                    </div>
                                  </div>
                                </div>

                                <!-- Ulasan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila nyatakan ulasan berkaitan keputusan ini</small>
                                </div>
                                <textarea name="ulasan" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." required></textarea>

                                <script>
                                  (function () {
                                    const semakanLengkap = document.getElementById('semakanLengkap_keputusan');
                                    const semakanTidak   = document.getElementById('semakanTidakLengkap_keputusan');
                                    const keputusanBox   = document.getElementById('keputusanSection');
                                    const keputusanLulus = document.getElementById('keputusan_lulus');
                                    const keputusanTidak = document.getElementById('keputusan_tidak');
                                    const keputusanRadios = [keputusanLulus, keputusanTidak];
                                    const hiddenActionInput = document.getElementById('ppn_action_type');

                                    function syncKeputusanVisibility() {
                                      const lengkap = semakanLengkap.checked;
                                      keputusanBox.style.display = lengkap ? 'block' : 'none';

                                      keputusanRadios.forEach(radio => {
                                        radio.required = lengkap;
                                        if (!lengkap) {
                                          radio.checked = false;
                                        }
                                      });
                                    }

                                    function updateActionType() {
                                      if (semakanLengkap.checked) {
                                        if (keputusanLulus.checked) {
                                          hiddenActionInput.value = 'diluluskan';
                                        } else if (keputusanTidak.checked) {
                                          hiddenActionInput.value = 'tidak_diluluskan';
                                        } else {
                                          hiddenActionInput.value = '';
                                        }
                                      } else if (semakanTidak.checked) {
                                        hiddenActionInput.value = 'tidak_lengkap';
                                      } else {
                                        hiddenActionInput.value = '';
                                      }
                                    }

                                    semakanLengkap.addEventListener('change', () => {
                                      syncKeputusanVisibility();
                                      updateActionType();
                                    });
                                    semakanTidak.addEventListener('change', () => {
                                      syncKeputusanVisibility();
                                      updateActionType();
                                    });
                                    keputusanLulus.addEventListener('change', updateActionType);
                                    keputusanTidak.addEventListener('change', updateActionType);

                                    // Initial state on load
                                    syncKeputusanVisibility();
                                    updateActionType();
                                  })();
                                </script>
                              @else
                                {{-- Other Roles: Standard Keputusan --}}
                                <!-- Tindakan -->
                                <div class="card-header mb-3 pl-0">
                                  <h5 class="fw-bold mb-0">Tindakan: {{ $roleConfig['name'] }}</h5>
                                  <small class="text-muted">
                                    Bahagian ini membolehkan anda membuat keputusan terhadap
                                    rayuan yang telah diterima.
                                  </small>
                                </div>

                                <!-- Semakan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label><br>
                                  <small class="text-muted">Sila pilih keputusan untuk rayuan ini</small>
                                </div>

                                <div class="d-flex mb-4 gap-4 flex-wrap">
                                  @foreach($rayuanActions as $actionValue => $actionLabel)
                                    <div class="form-check">
                                      <input class="form-check-input" type="radio" name="action_type" id="action_{{ $loop->index }}" value="{{ $actionValue }}" required>
                                      <label class="form-check-label" for="action_{{ $loop->index }}">{{ $actionLabel }}</label>
                                    </div>
                                  @endforeach
                                </div>

                                <!-- Ulasan -->
                                <div class="mb-3 pl-0">
                                  <label class="fw-bold mb-0">Ulasan @if($userRole === 'PPN')<span class="text-danger">*</span>@endif</label><br>
                                  <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                </div>
                                <textarea name="ulasan" rows="4" class="form-control mb-4" placeholder="Masukkan ulasan..." @if($userRole === 'PPN')required @endif></textarea>
                              @endif

                              <button type="submit" id="hidden-submit" style="display: none;"></button>
                            </form>
                          @else
                            <div class="alert alert-info">
                              <i class="fas fa-info-circle"></i> 
                              Permohonan ini tidak dalam peringkat semakan anda atau telah diproses.
                            </div>
                            
                            {{-- Show Previous Actions --}}
                            @if($reviewHistory->isNotEmpty())
                              <h6 class="mt-4 mb-3">Sejarah Tindakan</h6>
                              <div class="table-responsive">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <th>Peranan</th>
                                      <th>Status</th>
                                      <th>Ulasan</th>
                                      <th>Diproses Oleh</th>
                                      <th>Tarikh</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    @foreach($reviewHistory as $history)
                                      <tr>
                                        <td>{{ \App\Config\PeralatanTambahanRoles::getRoleConfig($history->role_code)['name'] }}</td>
                                        <td>
                                          @php
                                            $statusClass = '';
                                            $statusLabel = '';
                                            switch($history->status) {
                                              case 'LENGKAP':
                                                $statusClass = 'badge bg-success';
                                                $statusLabel = 'Permohonan Lengkap';
                                                break;
                                              case 'DILULUSKAN':
                                                $statusClass = 'badge bg-success';
                                                $statusLabel = 'Permohonan Diluluskan';
                                                break;
                                              case 'SOKONG':
                                                $statusClass = 'badge bg-success';
                                                $statusLabel = 'Sokong';
                                                break;
                                              case 'LULUSKAN':
                                                $statusClass = 'badge bg-success';
                                                $statusLabel = 'Permohonan Diluluskan';
                                                break;
                                              case 'TIDAK_LENGKAP':
                                                $statusClass = 'badge bg-danger';
                                                $statusLabel = 'Permohonan Tidak Lengkap';
                                                break;
                                              case 'TIDAK_DILULUSKAN':
                                                $statusClass = 'badge bg-danger';
                                                $statusLabel = 'Permohonan Tidak Lulus';
                                                break;
                                              case 'TIDAK_SOKONG':
                                                $statusClass = 'badge bg-danger';
                                                $statusLabel = 'Tidak Sokong';
                                                break;
                                              case 'TOLAK':
                                                $statusClass = 'badge bg-danger';
                                                $statusLabel = 'Permohonan Tidak Lulus';
                                                break;
                                              default:
                                                $statusClass = 'badge bg-secondary';
                                                $statusLabel = str_replace('_', ' ', $history->status);
                                            }
                                          @endphp
                                          <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
                                        </td>
                                        <td>{{ $history->remarks ?? '-' }}</td>
                                        <td>{{ $history->reviewer_name ?? '-' }}</td>
                                        <td>{{ $history->reviewed_at ? \Carbon\Carbon::parse($history->reviewed_at)->format('d/m/Y H:i:s') : '-' }}</td>
                                      </tr>
                                    @endforeach
                                  </tbody>
                                </table>
                              </div>
                            @endif
                          @endif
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
                            @if($canReview)
                                <button type="button" id="btnSubmit" class="btn btn-success d-none">
                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                </button>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Include Form Action Modals Component --}}
<x-form-action-modals formId="semakan-form" />

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {

        $("input[type=text], textarea").each(function() {
            const currentVal = $(this).val();
            if (currentVal && typeof currentVal === "string") {
                $(this).val(currentVal.toUpperCase());
            }
        });

        $(document).on('input', "input[type=text], textarea", function() {
            $(this).val(function(_, val) {
                return val.toUpperCase();
            });
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ====== Controller messages ======
        const msgSuccess = @json(Session::get('success'));
        const msgError = @json(Session::get('error'));
        const userRole = @json($userRole ?? '');

        // ====== TAB NAV CORE ======
        const TAB_ID = 'myTab';
        const tabContainer = document.getElementById(TAB_ID);
        if (!tabContainer) return;

        const btnPrev = document.getElementById('btnPrevTab'); // Kembali
        const btnNext = document.getElementById('btnNextTab'); // Seterusnya
        const btnSend = document.getElementById('btnSubmit'); // Hantar

        // sessionStorage keys (namespaced)
        const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
        const VISITED_KEY = `tabs:${TAB_ID}:visited`;
        const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

        const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
        const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

        let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
        let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

        function activeIndex() {
            return getTabs().findIndex(t => t.classList.contains('active'));
        }

        function showIndex(i) {
            const tabs = getTabs();
            if (i < 0 || i >= tabs.length) return;
            new bootstrap.Tab(tabs[i]).show();
        }

        function toggleHeaderClicks(lock) {
            // Kunci semua header kecuali tab aktif
            getTabs().forEach((t) => {
                const isActive = t.classList.contains('active');
                if (lock && !isActive) {
                    t.classList.add('disabled');
                    t.setAttribute('aria-disabled', 'true');
                } else {
                    t.classList.remove('disabled');
                    t.setAttribute('aria-disabled', 'false');
                }
            });
        }

        function updateButtons() {
            const tabs = getTabs();
            const i = activeIndex();
            const isFirst = i <= 0;
            const isLast = i >= tabs.length - 1;

            if (btnPrev) {
                btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
                btnPrev.disabled = isFirst;
            }
            if (btnNext) {
                btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
                btnNext.disabled = isLast;
            }
            if (btnSend) {
                btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
            }

            if (tabs.length === 1) {
                btnPrev && btnPrev.classList.add('d-none');
                btnNext && btnNext.classList.add('d-none');
                btnSend && btnSend.classList.remove('d-none');
            }
        }

        // Halang klik pada header tab jika disabled
        tabContainer.addEventListener('click', (e) => {
            const link = e.target.closest('.nav-link');
            if (link && link.classList.contains('disabled')) {
                e.preventDefault();
                e.stopPropagation();
            }
        });

        // ====== Keep current tab across submissions (CRITICAL) ======
        // Save active tab right before any form submit (extra safety on validation error)
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                const tabs = getTabs();
                const idx = activeIndex();
                const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
                if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
            }, {
                capture: true
            });
        });

        // ====== Clear session storage and always start from first tab ======
        sessionStorage.removeItem(ACTIVE_KEY);
        sessionStorage.removeItem(VISITED_KEY);
        sessionStorage.removeItem(UNLOCK_KEY);

        // Reset state variables
        visited = new Set();
        unlocked = false;

        // ====== Always start from first tab ======
        (function restoreOrDefault() {
            // Always default to first tab (Pemohon)
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) {
                    sessionStorage.setItem(ACTIVE_KEY, target0);
                    visited.add(target0);
                    sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
                }
            }
        })();

        // Lock all tabs except active one
        toggleHeaderClicks(true);
        updateButtons();

        // ====== On tab change ======
        tabContainer.addEventListener('shown.bs.tab', (e) => {
            const target = getTarget(e.target);
            if (target) {
                sessionStorage.setItem(ACTIVE_KEY, target);
                visited.add(target);
                sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
            }

            // Always lock tabs
            toggleHeaderClicks(true);

            updateButtons();
        });

        // ====== Prev/Next/Hantar ======
        btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
        btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
        btnSend && btnSend.addEventListener('click', () => {
            const form = document.getElementById('semakan-form');
            if (!form) return;

            let validationPassed = true;
            let validationMessage = 'Sila lengkapkan semua medan yang diperlukan.';

            if (userRole === 'KCSPTN') {
                const semakan = form.querySelector('input[name="support_review_flag"]:checked');
                const ulasan = form.querySelector('textarea[name="support_remarks"]');

                if (!semakan) {
                    validationPassed = false;
                    validationMessage = 'Sila pilih semakan (Lengkap/Tidak Lengkap) terlebih dahulu.';
                } else if (semakan.value === '1') { // Jika Lengkap
                    const sokongan = form.querySelector('input[name="support_flag"]:checked');
                    if (!sokongan) {
                        validationPassed = false;
                        validationMessage = 'Sila pilih sokongan (Sokong/Tidak Sokong) terlebih dahulu.';
                    }
                }
                
                if (validationPassed && (!ulasan || !ulasan.value.trim())) {
                    validationPassed = false;
                    validationMessage = 'Sila masukkan ulasan.';
                }

            } else if (userRole === 'PPN') {
                const semakan = form.querySelector('input[name="decision_review_flag"]:checked');
                const actionInput = form.querySelector('input[name="action_type"]');
                const ulasanField = form.querySelector('textarea[name="ulasan"]');

                if (!semakan) {
                    validationPassed = false;
                    validationMessage = 'Sila pilih status semakan terlebih dahulu.';
                } else if (semakan.value === '1' && !form.querySelector('input[name="decision_flag"]:checked')) {
                    validationPassed = false;
                    validationMessage = 'Sila pilih keputusan (Lulus/Tidak Lulus).';
                } else if (!actionInput || !actionInput.value) {
                    validationPassed = false;
                    validationMessage = 'Sila pilih tindakan yang sah.';
                } else if (!ulasanField || !ulasanField.value.trim()) {
                    validationPassed = false;
                    validationMessage = 'Ulasan adalah wajib. Sila masukkan ulasan.';
                }

            } else { // Validation for other roles
                const actionType = form.querySelector('input[name="action_type"]:checked');
                if (!actionType) {
                    validationPassed = false;
                    validationMessage = 'Sila pilih keputusan terlebih dahulu.';
                }

                // Validate ulasan for PPN
                if (userRole === 'PPN') {
                    const ulasanField = form.querySelector('textarea[name="ulasan"]');
                    if (!ulasanField || !ulasanField.value.trim()) {
                        validationPassed = false;
                        validationMessage = 'Ulasan adalah wajib untuk PPN. Sila masukkan ulasan.';
                    }
                }
            }

            if (!validationPassed) {
                const failureModal = new bootstrap.Modal(document.getElementById('semakan-form-failure-modal'));
                const messageNode = document.querySelector('#semakan-form-failure-modal .modal-failure-text');
                if (messageNode) {
                    messageNode.innerHTML = validationMessage;
                }
                failureModal.show();
                return;
            }

            // If validation passes, show confirmation modal
            const submitModal = new bootstrap.Modal(document.getElementById('semakan-form-submit-modal'));
            submitModal.show();

            // Handle modal confirm
            const confirmBtn = document.querySelector('#semakan-form-submit-modal .modal-confirm-submit');
            confirmBtn.onclick = function() {
                submitModal.hide();
                document.getElementById('hidden-submit').click();
            };
        });

        // ====== Observe tab DOM changes (add/remove) ======
        const mo = new MutationObserver(() => {
            const saved = sessionStorage.getItem(ACTIVE_KEY);
            const stillExists = saved && tabContainer.querySelector(
                `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
            if (!stillExists) {
                const tabs = getTabs();
                if (tabs.length > 0) {
                    new bootstrap.Tab(tabs[0]).show();
                    const target0 = getTarget(tabs[0]);
                    if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
                }
            }

            const total = getTabs().length;
            if (visited.size < total) {
                unlocked = false;
                sessionStorage.removeItem(UNLOCK_KEY);
                toggleHeaderClicks(true);
            }

            updateButtons();
        });
        mo.observe(tabContainer, {
            childList: true,
            subtree: true
        });

        // ====== Finally, show messages (AFTER tab is restored) ======
        if (msgSuccess) alert(msgSuccess);
        if (msgError) alert(msgError); // On error, we did not reset the tab; it stays where it was.
    });
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
  .vessel-info-section {
    background: #ffffff;
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
  }

  .vessel-image-container {
    text-align: center;
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .vessel-image {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    border: 1px solid #dee2e6;
  }

  .vessel-image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .info-group {
    margin-bottom: 12px;
  }

  .info-group label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 4px;
    display: block;
  }

  .info-value {
    font-size: 0.95rem;
    color: #212529;
    font-weight: 500;
    background: #f8f9fa;
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid #e9ecef;
  }

  .section-subtitle {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 15px;
  }

  .simple-info-table {
    width: 100%;
    background: #ffffff;
    border-collapse: separate;
    border-spacing: 0;
  }

  .simple-info-table tbody tr {
    border-bottom: 1px solid #e9ecef;
  }

  .simple-info-table tbody tr:last-child {
    border-bottom: none;
  }

  .simple-info-table .label-col {
    width: 30%;
    padding: 12px 15px;
    font-size: 0.9rem;
    color: #495057;
    font-weight: 500;
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
  }

  .simple-info-table .value-col {
    padding: 12px 15px;
    font-size: 0.9rem;
    color: #212529;
    background-color: #ffffff;
    border-bottom: 1px solid #e9ecef;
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
  .kru-detail-tabs {
    background: #ffffff;
    padding: 0;
    border-radius: 8px;
  }

  .kru-detail-tabs .nav-tabs {
    border-bottom: 1px solid #dee2e6;
    margin-bottom: 20px;
  }

  .kru-detail-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
    padding: 8px 16px;
    border: 1px solid transparent;
    border-radius: 4px 4px 0 0;
    background: transparent;
    font-size: 0.9rem;
  }

  .kru-detail-tabs .nav-link:hover {
    border-color: transparent;
    color: #495057;
    background-color: #f8f9fa;
  }

  .kru-detail-tabs .nav-link.active {
    color: #007bff;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: 600;
  }

  .kru-detail-tabs .tab-content {
    background: #ffffff;
    border-radius: 0 0 8px 8px;
  }
  .status-tracking-container {
    background: #ffffff;
    border-radius: 8px;
  }
  .status-header {
    border-bottom: 2px solid #3C2387;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }
  .status-title {
    color: #3C2387;
    font-weight: 600;
    margin: 0;
    font-size: 1.1rem;
  }
  .status-timeline {
    position: relative;
  }
  .status-entry {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    margin-bottom: 15px;
    padding: 15px 20px;
    position: relative;
  }
  .status-entry.current-status {
    background: #ffffff;
    border: 2px solid #3C2387;
    box-shadow: 0 2px 8px rgba(60,35,135,0.15);
  }
  .status-date {
    font-size: 0.9rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid #dee2e6;
  }
  .status-content {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .status-info-row {
    display: flex;
    align-items: flex-start;
    gap: 15px;
  }
  .status-label {
    flex: 0 0 80px;
    font-weight: 600;
    color: #495057;
    font-size: 0.9rem;
  }
  .status-value {
    flex: 1;
    color: #212529;
    font-size: 0.9rem;
  }
  .status-time {
    flex: 0 0 auto;
    font-size: 0.8rem;
    color: #6c757d;
    display: flex;
    align-items: center;
    gap: 4px;
  }
  /* Status Badge Styles */
  .status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .status-submitted {
    background-color: #28a745;
    color: white;
  }
  .status-approved {
    background-color: #28a745;
    color: white;
  }
  .status-rejected {
    background-color: #dc3545;
    color: white;
  }
  .status-returned {
    background-color: #fd7e14;
    color: white;
  }
  .uploaded-documents-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .document-item {
    display: flex;
    align-items: center;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 6px;
    padding: 12px;
    transition: background-color 0.2s ease;
  }

  .document-item:hover {
    background-color: #f1f3f5;
  }

  .document-icon {
    font-size: 1.5rem;
    margin-right: 15px;
    flex-shrink: 0;
  }

  .document-details {
    flex-grow: 1;
  }

  .document-name {
    font-weight: 500;
    color: #212529;
    font-size: 0.9rem;
  }

  .document-size {
    font-size: 0.8rem;
    color: #6c757d;
  }

  .document-actions .btn {
    padding: 4px 8px;
  }

  .no-documents {
    text-align: center;
    padding: 40px 20px;
    background: #f8f9fa;
    border: 2px dashed #dee2e6;
    border-radius: 8px;
  }

  .no-documents-icon {
    font-size: 2.5rem;
    margin-bottom: 15px;
  }

      .status-box__header h6 {
          font-weight: 600;
      }

      .status-box__body .kv-row {
          display: grid;
          grid-template-columns: 180px 16px 1fr;
          /* Label · : · Value */
          gap: .5rem;
          padding: .35rem 0;
          align-items: start;
          border-bottom: 1px solid var(--bs-border-color);
      }

      .status-box__body .kv-row:last-child {
          border-bottom: 0;
      }

      /* ROTATE arrow when expanded */
      .status-toggle .chev {
          transition: transform .2s ease;
      }

      .status-toggle:not(.collapsed) .chev {
          transform: rotate(90deg);
      }

      /* >>> ALL CAPS for title, date, and ALL values <<< */
      .status-box--caps .status-box__header h6,
      .status-box--caps .status-box__header small,
      .status-box--caps .kv-value {
          text-transform: uppercase;
      }

      /* Responsif: kecilkan label di skrin kecil */
      @media (max-width: 576px) {
          .status-box__body .kv-row {
              grid-template-columns: 130px 16px 1fr;
          }
      }
</style>
@endpush

@endsection
