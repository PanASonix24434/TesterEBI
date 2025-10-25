@extends('layouts.app')

@section('content')

<div class="page-content">
  <div class="table-container-wrapper">
    <div class="form-card">
      <div class="form-header">
        <h5 class="header-title">Semakan Permohonan – Peralatan Tambahan</h5>
      </div>

      <div class="form-body">
        {{-- Main Tabs --}}
        <ul class="nav nav-tabs mb-4" id="reviewTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" data-bs-target="#pemohon" type="button" role="tab">
              Profil Pemohon
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="vessel-tab" data-bs-toggle="tab" data-bs-target="#vessel" type="button" role="tab">
              Profil Vesel
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan" type="button" role="tab">
              Maklumat Permohonan
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab">
              Dokumen
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab">
              Status Permohonan
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">
              Tindakan
            </button>
          </li>
        </ul>

        <div class="tab-content">
          {{-- TAB: Profil Pemohon --}}
          <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
            <div class="form-content-wrapper">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Nama Syarikat/Enterprise</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->company }}" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">No. Rujukan</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->rujukan }}" readonly>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Nama Pemohon</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->pemohon }}" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">No. Kad Pengenalan</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->ic }}" readonly>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Pejabat Permohonan</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->pejabat }}" readonly>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Tarikh Permohonan</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->tarikh_mohon }}" readonly>
                </div>

                <div class="col-md-6">
                  <label class="form-label">No. Pendaftaran Vesel</label>
                  <input type="text" class="form-control" value="{{ $profilPemohon->vessel_no }}" readonly>
                </div>
              </div>
            </div>
          </div>

          {{-- TAB: Profil Vesel --}}
          <div class="tab-pane fade" id="vessel" role="tabpanel" aria-labelledby="vessel-tab">
            <div class="form-content-wrapper">
              {{-- Top Section: Image and Basic Info --}}
              <div class="vessel-info-section mb-4">
                <div class="row">
                  {{-- Left: Vessel Image --}}
                  <div class="col-md-2">
                    <div class="vessel-image-container">
                      @if(isset($profilVesel->image_url) && $profilVesel->image_url)
                        <img src="{{ $profilVesel->image_url }}" alt="Vessel Image" class="vessel-image">
                      @else
                        <div class="vessel-image-placeholder">
                          <i class="fas fa-ship fa-2x text-muted"></i>
                          <small class="text-muted d-block mt-1">No Image</small>
                        </div>
                      @endif
                    </div>
                  </div>

                  {{-- Right: Basic Vessel Info --}}
                  <div class="col-md-10">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <div class="info-group">
                          <label>No. Pendaftaran Vesel</label>
                          <div class="info-value">{{ $profilVesel->no_pendaftaran }}</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="info-group">
                          <label>Kategori</label>
                          <div class="info-value">{{ $profilVesel->kategori }}</div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="info-group">
                          <label>Negeri</label>
                          <div class="info-value">{{ $profilVesel->negeri }}</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="info-group">
                          <label>Daerah</label>
                          <div class="info-value">{{ $profilVesel->daerah }}</div>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="info-group">
                          <label>Pangkalan</label>
                          <div class="info-value">{{ $profilVesel->pangkalan }}</div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="info-group">
                          <label>Zon</label>
                          <div class="info-value">{{ $profilVesel->zon }}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              {{-- Bottom Section: Sub-tabs for vessel details --}}
              <div class="vessel-detail-tabs">
                <ul class="nav nav-tabs mb-3" id="vesselDetailTabs" role="tablist">
                  <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="vesel-detail-tab" data-bs-toggle="tab" data-bs-target="#vesel-detail" type="button" role="tab">
                      Vesel
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="lesen-tab" data-bs-toggle="tab" data-bs-target="#lesen" type="button" role="tab">
                      Lesen
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kulit-tab" data-bs-toggle="tab" data-bs-target="#kulit" type="button" role="tab">
                      Kulit
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="enjin-tab" data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab">
                      Enjin
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="peralatan-tab" data-bs-toggle="tab" data-bs-target="#peralatan" type="button" role="tab">
                      Peralatan
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kru-tab" data-bs-toggle="tab" data-bs-target="#kru" type="button" role="tab">
                      KRU
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pangkalan-tab" data-bs-toggle="tab" data-bs-target="#pangkalan" type="button" role="tab">
                      Pangkalan
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" data-bs-target="#kesalahan" type="button" role="tab">
                      Kesalahan
                    </button>
                  </li>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pendaratan-tab" data-bs-toggle="tab" data-bs-target="#pendaratan" type="button" role="tab">
                      Pendaratan
                    </button>
                  </li>
                </ul>

                <div class="tab-content">
                  {{-- Vesel Detail Tab --}}
                  <div class="tab-pane fade show active" id="vesel-detail" role="tabpanel" aria-labelledby="vesel-detail-tab">
                    <h6 class="section-subtitle">Maklumat Am Vesel</h6>
                    <table class="simple-info-table">
                      <tbody>
                        <tr>
                          <td class="label-col">No. Pendaftaran Vesel</td>
                          <td class="value-col">{{ $profilVesel->no_pendaftaran }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Kategori Vesel</td>
                          <td class="value-col">{{ $profilVesel->kategori }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Negeri</td>
                          <td class="value-col">{{ $profilVesel->negeri }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Daerah</td>
                          <td class="value-col">{{ $profilVesel->daerah }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Pangkalan</td>
                          <td class="value-col">{{ $profilVesel->pangkalan }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Zon</td>
                          <td class="value-col">{{ $profilVesel->zon }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Tarikh Tamat Lesen</td>
                          <td class="value-col">{{ $profilVesel->tarikh_tamat_lesen }}</td>
                        </tr>
                        <tr>
                          <td class="label-col">Pemilik Vessel</td>
                          <td class="value-col">{{ $profilVesel->pemilik_vessel }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  {{-- Lesen Tab --}}
                  <div class="tab-pane fade" id="lesen" role="tabpanel" aria-labelledby="lesen-tab">
                    <h6 class="section-subtitle">Maklumat Lesen</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>No. Lesen</th>
                          <th>Tarikh Mula Lesen</th>
                          <th>Tarikh Tamat Lesen</th>
                          <th>Zon</th>
                          <th>Kawasan Perairan</th>
                          <th>No. Patil</th>
                          <th>Status Lesen</th>
                          <th>Status IUU</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($vesselLicenses as $index => $license)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td><span class="badge bg-warning text-dark">{{ $license->license_no ?? 'L002' }}</span></td>
                          <td>{{ $license->tarikh_mula ?? '09-06-2025' }}</td>
                          <td>{{ $license->tarikh_tamat ?? '09-07-2026' }}</td>
                          <td>{{ $license->zone_name ?? 'B2' }}</td>
                          <td>{{ $license->kawasan_perairan ?? 'Zon 2' }}</td>
                          <td>{{ $license->no_patil ?? 'P789' }}</td>
                          <td><span class="badge bg-success">{{ $license->status ?? 'Aktif' }}</span></td>
                          <td><span class="badge bg-info">{{ $license->status_iuu ?? 'Ada' }}</span></td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="9" class="text-center">Tiada rekod</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- Kulit Tab --}}
                  <div class="tab-pane fade" id="kulit" role="tabpanel" aria-labelledby="kulit-tab">
                    <h6 class="section-subtitle">Maklumat Kulit</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>Tarikh kulit dilesankan</th>
                          <th>Panjang (m)</th>
                          <th>Lebar (m)</th>
                          <th>Dalam (m)</th>
                          <th>Muatan Vesel (GRT)</th>
                          <th>Status Aktif</th>
                          <th>Tindakan</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($vesselHull as $index => $hull)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $hull->tarikh_kulit ?? '09-06-2025' }}</td>
                          <td>{{ $hull->length_m ?? '25m' }}</td>
                          <td>{{ $hull->width_m ?? '6m' }}</td>
                          <td>{{ $hull->depth_m ?? '4m' }}</td>
                          <td>{{ $hull->grt ?? 'Tiada' }}</td>
                          <td><span class="badge bg-danger">{{ $hull->status ?? 'Batal' }}</span></td>
                          <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="8" class="text-center">Tiada rekod</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- Enjin Tab --}}
                  <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                    <h6 class="section-subtitle">Maklumat Enjin</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>Jenis Enjin</th>
                          <th>Bahan Api</th>
                          <th>Jenama</th>
                          <th>Kuasa Kuda</th>
                          <th>No. Enjin</th>
                          <th>Model</th>
                          <th>Turbo</th>
                          <th>Tarikh PEV</th>
                          <th>Kategori Enjin</th>
                          <th>Status Aktif</th>
                          <th>Tindakan</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($vesselEngines as $index => $engine)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $engine->type_name ?? 'Dalam' }}</td>
                          <td>{{ $engine->fuel_type ?? 'Petrol' }}</td>
                          <td>{{ $engine->brand_name ?? 'Honda' }}</td>
                          <td>{{ $engine->horsepower ?? '300' }}</td>
                          <td>{{ $engine->engine_no ?? 'EJ67890' }}</td>
                          <td>{{ $engine->model ?? 'Z500' }}</td>
                          <td>{{ $engine->turbo ?? 'Tiada' }}</td>
                          <td>{{ $engine->tarikh_pev ?? '09-06-2025' }}</td>
                          <td>{{ $engine->category ?? 'Luar' }}</td>
                          <td><span class="badge bg-success">{{ $engine->status ?? 'Aktif' }}</span></td>
                          <td>
                            <button class="btn btn-sm btn-outline-primary"><i class="fas fa-search"></i></button>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="12" class="text-center">Tiada rekod</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- Peralatan Tab --}}
                  <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                    <h6 class="section-subtitle">Maklumat Peralatan</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>Nama</th>
                          <th>Jenis Peralatan</th>
                          <th>Kuantiti/Panjang(m)</th>
                          <th>Tarikh Alat Dilesankan</th>
                          <th>Status Aktif</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($vesselEquipment as $index => $equipment)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $equipment->name ?? 'Jaring' }}</td>
                          <td>{{ $equipment->equipment_type_name ?? 'Tambahan' }}</td>
                          <td>{{ $equipment->quantity ?? 'Tiada' }}</td>
                          <td>{{ $equipment->tarikh_alat ?? '09-06-2025' }}</td>
                          <td><span class="badge bg-warning text-dark">{{ $equipment->status ?? 'Tidak Aktif' }}</span></td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="6" class="text-center">Tiada rekod</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- KRU Tab --}}
                  <div class="tab-pane fade" id="kru" role="tabpanel" aria-labelledby="kru-tab">
                    <h6 class="section-subtitle">Maklumat KRU</h6>
                    {{-- KRU Sub-tabs --}}
                    <div class="kru-detail-tabs mt-4">
                      <ul class="nav nav-tabs mb-3" id="kruDetailTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="kru-aktif-tab" data-bs-toggle="tab" data-bs-target="#kru-aktif" type="button" role="tab">
                            KRU Aktif
                          </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="warganegara-tab" data-bs-toggle="tab" data-bs-target="#warganegara" type="button" role="tab">
                            Warganegara
                          </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="pemastautin-tetap-tab" data-bs-toggle="tab" data-bs-target="#pemastautin-tetap" type="button" role="tab">
                            Pemastautin Tetap
                          </button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="bukan-warganegara-tab" data-bs-toggle="tab" data-bs-target="#bukan-warganegara" type="button" role="tab">
                            Bukan Warganegara
                          </button>
                        </li>
                      </ul>

                      <div class="tab-content">
                        {{-- KRU Aktif Sub-tab --}}
                        <div class="tab-pane fade show active" id="kru-aktif" role="tabpanel" aria-labelledby="kru-aktif-tab">
                          <h6 class="mb-3">Senarai KRU Aktif</h6>
                          <table class="data-table">
                            <thead>
                              <tr>
                                <th>Bil.</th>
                                <th>Nama</th>
                                <th>No. KP/MyPR/No.Passport</th>
                                <th>No. Kad Pendaftaran Nelayan (No. KPN)</th>
                                <th>Negara</th>
                                <th>Jawatan</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse($vesselCrew as $index => $crew)
                              <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $crew->name ?? 'Zainal Mutalib' }}</td>
                                <td>{{ $crew->ic_passport ?? '850505-02-5678' }}</td>
                                <td>{{ $crew->kpn_no ?? '-' }}</td>
                                <td>{{ $crew->country ?? 'Tiada' }}</td>
                                <td>{{ $crew->position ?? 'Kru' }}</td>
                              </tr>
                              @empty
                              <tr>
                                <td colspan="6" class="text-center">Tiada rekod</td>
                              </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>

                        {{-- Warganegara Sub-tab --}}
                        <div class="tab-pane fade" id="warganegara" role="tabpanel" aria-labelledby="warganegara-tab">
                          <h6 class="mb-3">Senarai Warganegara</h6>
                          <table class="data-table">
                            <thead>
                              <tr>
                                <th>Bil.</th>
                                <th>Nama</th>
                                <th>No. KP. Baru</th>
                                <th>No. KP. Lama</th>
                                <th>No. KPN</th>
                                <th>Jawatan</th>
                                <th>Tarikh Kemaskini KPN</th>
                                <th>Status Aktif</th>
                              </tr>
                            </thead>
                            <tbody>
                              @php
                                // Filter for Malaysian citizens (example logic)
                                $warganegara = $vesselCrew->filter(function($crew) {
                                    return isset($crew->nationality) && $crew->nationality === 'Malaysian';
                                });
                              @endphp
                              @forelse($warganegara as $index => $crew)
                              <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $crew->name ?? 'Zainal Mutalib' }}</td>
                                <td>{{ $crew->ic_new ?? '850505-02-5678' }}</td>
                                <td>{{ $crew->ic_old ?? 'A123456' }}</td>
                                <td>{{ $crew->kpn_no ?? 'KRU002' }}</td>
                                <td>{{ $crew->position ?? 'Kru' }}</td>
                                <td>{{ $crew->kpn_updated_date ?? '09-06-2025' }}</td>
                                <td><span class="badge bg-success">{{ $crew->status ?? 'Aktif' }}</span></td>
                              </tr>
                              @empty
                              <tr>
                                <td colspan="8" class="text-center">Tiada rekod</td>
                              </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>

                        {{-- Pemastautin Tetap Sub-tab --}}
                        <div class="tab-pane fade" id="pemastautin-tetap" role="tabpanel" aria-labelledby="pemastautin-tetap-tab">
                          <h6 class="mb-3">Senarai Pemastautin Tetap</h6>
                          <table class="data-table">
                            <thead>
                              <tr>
                                <th>Bil.</th>
                                <th>Nama</th>
                                <th>No. MyPR</th>
                                <th>No. Permit</th>
                                <th>Jawatan</th>
                                <th>Tarikh Kemaskini MyKad</th>
                                <th>Status Aktif</th>
                              </tr>
                            </thead>
                            <tbody>
                              @php
                                // Filter for Permanent Residents (example logic)
                                $pemastautinTetap = $vesselCrew->filter(function($crew) {
                                    return isset($crew->status_type) && $crew->status_type === 'Permanent_Resident';
                                });
                              @endphp
                              @forelse($pemastautinTetap as $index => $crew)
                              <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $crew->name ?? '-' }}</td>
                                <td>{{ $crew->mypr_no ?? '-' }}</td>
                                <td>{{ $crew->permit_no ?? '-' }}</td>
                                <td>{{ $crew->position ?? '-' }}</td>
                                <td>{{ $crew->mykad_updated_date ?? '-' }}</td>
                                <td><span class="badge bg-success">{{ $crew->status ?? '-' }}</span></td>
                              </tr>
                              @empty
                              <tr>
                                <td colspan="7" class="text-center">Tiada maklumat tersedia.</td>
                              </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>

                        {{-- Bukan Warganegara Sub-tab --}}
                        <div class="tab-pane fade" id="bukan-warganegara" role="tabpanel" aria-labelledby="bukan-warganegara-tab">
                          <h6 class="mb-3">Senarai Bukan Warganegara</h6>
                          <table class="data-table">
                            <thead>
                              <tr>
                                <th>Bil.</th>
                                <th>Nama</th>
                                <th>No. Passport</th>
                                <th>No. PLKS</th>
                                <th>Tarikh Tamat PLKS</th>
                                <th>Negara</th>
                                <th>Jawatan</th>
                                <th>Status Aktif</th>
                              </tr>
                            </thead>
                            <tbody>
                              @php
                                // Filter for Non-Citizens (example logic)
                                $bukanWarganegara = $vesselCrew->filter(function($crew) {
                                    return isset($crew->nationality) && $crew->nationality !== 'Malaysian';
                                });
                              @endphp
                              @forelse($bukanWarganegara as $index => $crew)
                              <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $crew->name ?? '-' }}</td>
                                <td>{{ $crew->passport_no ?? '-' }}</td>
                                <td>{{ $crew->plks_no ?? '-' }}</td>
                                <td>{{ $crew->plks_expiry_date ?? '-' }}</td>
                                <td>{{ $crew->country ?? '-' }}</td>
                                <td>{{ $crew->position ?? '-' }}</td>
                                <td><span class="badge bg-success">{{ $crew->status ?? '-' }}</span></td>
                              </tr>
                              @empty
                              <tr>
                                <td colspan="8" class="text-center">Tiada maklumat tersedia.</td>
                              </tr>
                              @endforelse
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Pangkalan Tab --}}
                  <div class="tab-pane fade" id="pangkalan" role="tabpanel" aria-labelledby="pangkalan-tab">
                    <h6 class="section-subtitle">Maklumat Pangkalan</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>No. Rujukan Permohonan</th>
                          <th>Nama Pangkalan</th>
                          <th>Jenis Pangkalan</th>
                          <th>Daerah</th>
                          <th>Negeri</th>
                          <th>Tarikh Mula Beroperasi</th>
                          <th>Status Aktif</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($vesselBases as $index => $base)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $base->rujukan_permohonan ?? '-' }}</td>
                          <td>{{ $base->nama_pangkalan ?? '-' }}</td>
                          <td>{{ $base->jenis_pangkalan ?? '-' }}</td>
                          <td>{{ $base->daerah ?? '-' }}</td>
                          <td>{{ $base->negeri ?? '-' }}</td>
                          <td>{{ $base->tarikh_mula_operasi ?? '-' }}</td>
                          <td>
                            @if(isset($base->status_aktif))
                              <span class="badge {{ $base->status_aktif ? 'bg-success' : 'bg-danger' }}">
                                {{ $base->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                              </span>
                            @else
                              <span class="badge bg-secondary">-</span>
                            @endif
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="8" class="text-center">Tiada maklumat tersedia.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- Kesalahan Tab --}}
                  <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                    <h6 class="section-subtitle">Maklumat Kesalahan</h6>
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
                          <td>{{ $violation->pemilik ?? 'Zainal Mutalib' }}</td>
                          <td>{{ $violation->no_kp ?? '850505-02-5678' }}</td>
                          <td>{{ $violation->akta ?? 'Akta Perkapalan 1994' }}</td>
                          <td>{{ $violation->seksyen ?? 'Seksyen 21' }}</td>
                          <td>{{ $violation->kesalahan ?? 'Tidak mempunyai lesen sah' }}</td>
                          <td>{{ $violation->tarikh_tangkapan ?? '09-02-2025' }}</td>
                          <td>{{ $violation->keputusan ?? 'Tahanan kapal selama 6 bulan' }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="8" class="text-center">Tiada maklumat tersedia.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>

                  {{-- Pendaratan Tab --}}
                  <div class="tab-pane fade" id="pendaratan" role="tabpanel" aria-labelledby="pendaratan-tab">
                    <h6 class="section-subtitle">Maklumat Pendaratan</h6>
                    <table class="data-table">
                      <thead>
                        <tr>
                          <th>Bil.</th>
                          <th>Pelayaran No.</th>
                          <th>Bagi Bulan</th>
                          <th>Jumlah Hari di Laut</th>
                          <th>Tarikh & Masa (Berlepas)</th>
                          <th>Tarikh & Masa (Balik/Tiba)</th>
                          <th>Purata Masa Sekali Memukat</th>
                          <th>Dokumen</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($vesselLandings->isEmpty())
                        <tr>
                          <td colspan="8" class="text-center">Tiada Rekod</td>
                        </tr>
                        @else
                        @foreach($vesselLandings as $index => $landing)
                        <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $landing->voyage_no ?? '-' }}</td>
                          <td>{{ $landing->bagi_bulan ?? '-' }}</td>
                          <td>{{ $landing->days_at_sea ?? '-' }}</td>
                          <td>{{ $landing->departure_time ?? '-' }}</td>
                          <td>{{ $landing->arrival_time ?? '-' }}</td>
                          <td>{{ $landing->avg_hauling_time ?? '-' }}</td>
                          <td>{{ $landing->document ?? '-' }}</td>
                        </tr>
                        @endforeach
                        @endif
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{-- TAB: Maklumat Permohonan --}}
          <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
            <div class="form-content-wrapper">
              <p class="text-muted">Maklumat Permohonan – akan dilengkapkan.</p>
            </div>
          </div>

          {{-- TAB: Dokumen --}}
          <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
            <div class="form-content-wrapper">
              <p class="text-muted">Dokumen – akan dilengkapkan (upload/preview mengikut pola Marine).</p>
            </div>
          </div>


          {{-- TAB: Status Permohonan --}}
          <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
            <div class="form-content-wrapper">
              <div class="status-tracking-container">
                <div class="status-header">
                  <h6 class="status-title">Status Terkini Permohonan</h6>
                </div>
                <div class="status-timeline">
                  @forelse($applicationStatuses as $index => $status)
                  <div class="status-entry {{ $index === 0 ? 'current-status' : '' }}">
                    <div class="status-date">
                      {{ $status->created_at ? $status->created_at->format('d M Y') : '10 Oct 2024' }}
                    </div>
                    <div class="status-content">
                      <div class="status-info-row">
                        <div class="status-label">Nama</div>
                        <div class="status-value">{{ $status->user_name ?? 'Mohd Zharif Iskandar Bin Syed Isa' }}</div>
                        <div class="status-time">
                          <i class="fas fa-clock text-muted"></i>
                          {{ $status->created_at ? $status->created_at->format('H:i') : '14:31' }}
                        </div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Peranan</div>
                        <div class="status-value">{{ $status->user_role ?? 'Pemohon' }}</div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Status</div>
                        <div class="status-value">
                          <span class="status-badge {{ $status->status_class ?? 'status-submitted' }}">
                            {{ $status->status_text ?? 'PERMOHONAN DIHANTAR' }}
                          </span>
                        </div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Ulasan</div>
                        <div class="status-value">{{ $status->remarks ?? '-' }}</div>
                      </div>
                    </div>
                  </div>
                  @empty
                  {{-- Default status entry --}}
                  <div class="status-entry current-status">
                    <div class="status-date">
                      {{ now()->format('d M Y') }}
                    </div>
                    <div class="status-content">
                      <div class="status-info-row">
                        <div class="status-label">Nama</div>
                        <div class="status-value">{{ $profilPemohon->pemohon ?? 'Mohd Zharif Iskandar Bin Syed Isa' }}</div>
                        <div class="status-time">
                          <i class="fas fa-clock text-muted"></i>
                          {{ now()->format('H:i') }}
                        </div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Peranan</div>
                        <div class="status-value">Pemohon</div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Status</div>
                        <div class="status-value">
                          <span class="status-badge status-submitted">
                            PERMOHONAN DIHANTAR
                          </span>
                        </div>
                      </div>
                      <div class="status-info-row">
                        <div class="status-label">Ulasan</div>
                        <div class="status-value">-</div>
                      </div>
                    </div>
                  </div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>

<style>
  /* Status Tracking Specific Styles */
  .status-tracking-container {
    background: #ffffff;
    border-radius: 8px;
  }
  .status-header {
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }
  .status-title {
    color: #007bff;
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
    border: 2px solid #007bff;
    box-shadow: 0 2px 8px rgba(0,123,255,0.15);
  }
  .status-entry.current-status::before {
    content: '';
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    background: linear-gradient(135deg, #007bff, #0056b3);
    border-radius: 10px;
    z-index: -1;
    opacity: 0.1;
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
  .status-pending {
    background-color: #ffc107;
    color: #212529;
  }
  .status-reviewing {
    background-color: #17a2b8;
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
  /* Responsive adjustments */
  @media (max-width: 768px) {
    .status-info-row {
      flex-direction: column;
      gap: 4px;
    }
    .status-label {
      flex: none;
      font-size: 0.85rem;
    }
    .status-value {
      font-size: 0.85rem;
    }
    .status-time {
      align-self: flex-start;
      margin-top: 4px;
    }
    .status-entry {
      padding: 12px 15px;
    }
  }
  @media (max-width: 576px) {
    .status-title {
      font-size: 1rem;
    }
    .status-badge {
      font-size: 0.75rem;
      padding: 3px 10px;
    }
  }
</style>

{{-- TAB: Tindakan --}}
<div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
  <div class="form-content-wrapper">
    @php
      $reviewRecord = $reviewHistory->firstWhere('role_code', $userRole);
      $reviewFormId = 'peralatanReviewForm';
      $isReviewReadonly = !$canReview;
    @endphp

    @if($isReviewReadonly)
      <div class="alert alert-info d-flex align-items-center gap-2">
        <i class="fas fa-info-circle"></i>
        <span>Permohonan ini tidak dalam peringkat semakan anda atau tindakan telah direkodkan. Medan di bawah dipaparkan untuk rujukan.</span>
      </div>
    @endif

    <form
      id="{{ $reviewFormId }}"
      method="POST"
      action="{{ $isReviewReadonly ? '#' : route('peralatan-tambahan.semakan.submit-action') }}"
      data-wizard-key="peralatan-review-{{ strtolower($userRole) }}"
      data-wizard-nav="#reviewTabs"
      data-view-only="{{ $isReviewReadonly ? '1' : '0' }}"
      data-session-success="{{ session('success') }}"
      data-session-error="{{ session('error') }}"
    >
      @csrf
      <input type="hidden" name="application_id" value="{{ $app->id }}">

      {{-- Use standardized action component based on role --}}
      @if($userRole === 'FAD')
        @include('app.partial.tab.tindakan.skrin_semakan_dokumen', ['readonly' => $isReviewReadonly, 'existingReview' => $reviewRecord])
      @elseif($userRole === 'KDP')
        @include('app.partial.tab.tindakan.skrin_keputusan', ['readonly' => $isReviewReadonly, 'existingReview' => $reviewRecord])
      @else
        @include('app.partial.tab.tindakan.skrin_sokongan_ulasan', ['readonly' => $isReviewReadonly, 'existingReview' => $reviewRecord])
      @endif

      <div class="d-flex justify-content-end gap-2 mt-4">
        <button
          type="button"
          class="btn btn-light"
          data-form-action="back"
          data-prev-tab="#status"
        >
          <i class="fas fa-arrow-left"></i> Kembali
        </button>
        @unless($isReviewReadonly)
          <button
            type="button"
            class="btn btn-primary"
            data-form-action="submit"
          >
            <i class="fas fa-check"></i> Hantar Tindakan
          </button>
        @endunless
      </div>
    </form>

    @include('components.form-action-modals', [
      'formId' => $reviewFormId,
      'prefix' => 'peralatan-review-' . strtolower($userRole),
      'successUrl' => route('peralatan-tambahan.semakan.index')
    ])

    @if(isset($approvalHistory) && $approvalHistory->isNotEmpty())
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
            @foreach($approvalHistory as $history)
              <tr>
                <td>{{ \App\Config\PeralatanTambahanRoles::getRoleConfig($history->role_code)['name'] }}</td>
                <td>
                  @php
                    $statusClass = '';
                    switch($history->status) {
                      case 'LENGKAP':
                      case 'DILULUSKAN':
                      case 'SOKONG':
                      case 'LULUSKAN':
                        $statusClass = 'badge bg-success';
                        break;
                      case 'TIDAK_LENGKAP':
                      case 'TIDAK_DILULUSKAN':
                      case 'TIDAK_SOKONG':
                      case 'TOLAK':
                        $statusClass = 'badge bg-danger';
                        break;
                      default:
                        $statusClass = 'badge bg-secondary';
                    }
                  @endphp
                  <span class="{{ $statusClass }}">{{ str_replace('_', ' ', $history->status) }}</span>
                </td>
                <td>{{ $history->remarks ?? '-' }}</td>
                <td>{{ $history->processor_name }}</td>
                <td>{{ \Carbon\Carbon::parse($history->processed_at)->format('d/m/Y H:i:s') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const saveBtn = document.getElementById('saveBtn');
    const reviewForm = document.getElementById('reviewForm');
    
    // Save button functionality (optional)
    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            alert('Fungsi simpan akan dilaksanakan kemudian.');
        });
    }
    
    // Simple form submission - let HTML5 validation handle required fields
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Menghantar...';
            }
        });
    }
});
</script>
<style>
  /* Tindakan Tab Specific Styles */
  .review-section {
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
  }
  .section-header {
    margin-bottom: 20px;
  }
  .section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    cursor: pointer;
    padding-top: 2px;
  }
  .comment-section {
    margin-bottom: 20px;
  }
  .comment-section .form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
  }
  .comment-section .form-control {
    border: 1px solid #ced4da;
    border-radius: 6px;
    padding: 12px;
    font-size: 0.9rem;
    resize: vertical;
    min-height: 100px;
  }
  .comment-section .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
  }
  .comment-section .form-control::placeholder {
    color: #6c757d;
    opacity: 0.7;
  }
  /* Action Buttons */
  .action-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
    align-items: center;
    padding: 20px 0;
    border-top: 1px solid #e9ecef;
    margin-top: 20px;
  }
  .action-buttons .btn {
    padding: 10px 24px;
    font-size: 0.95rem;
    font-weight: 500;
    border-radius: 6px;
    min-width: 100px;
  }
  .btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #ffffff;
  }
  .btn-secondary:hover {
    background-color: #5a6268;
    border-color: #545b62;
  }
  .btn-outline-primary {
    color: #007bff;
    border-color: #007bff;
    background-color: transparent;
  }
  .btn-outline-primary:hover {
    background-color: #007bff;
    border-color: #007bff;
    color: #ffffff;
  }
  .btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    color: #ffffff;
  }
  .btn-primary:hover {
    background-color: #0056b3;
    border-color: #004085;
  }
  /* Form validation states */
  .form-check-input.is-invalid {
    border-color: #dc3545;
  }
  .form-control.is-invalid {
    border-color: #dc3545;
  }
  .invalid-feedback {
    display: block;
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875em;
    color: #dc3545;
  }
  /* Responsive adjustments */
  @media (max-width: 768px) {
    .action-buttons {
      flex-direction: column;
      gap: 10px;
    }
    .action-buttons .btn {
      width: 100%;
      min-width: auto;
    }
    .review-section {
      padding: 15px;
    }
    .comment-section .form-control {
      min-height: 80px;
    }
  }
  @media (max-width: 576px) {
    .section-title {
      font-size: 0.9rem;
    }
    .form-check-label {
      font-size: 0.9rem;
    }
    .action-buttons .btn {
      padding: 8px 20px;
      font-size: 0.9rem;
    }
  }
  /* ===== Layout variables ===== */
  :root{
    --header-h: 64px;
    --sb-w: 260px;
    --sb-w-sm: 60px;
  }

  /* Keep all content clear of the fixed top bar */
  body { 
    padding-top: var(--header-h); 
  }

  /* Page content wrapper - FULL WIDTH */
  .page-content {
    margin-left: var(--sb-w);
    min-height: calc(100vh - var(--header-h));
    background-color: #f5f7fa;
    padding: 0;
    transition: all 0.3s ease;
  }

  /* When sidebar is toggled (collapsed) */
  #main-wrapper.toggled .page-content,
  .main-wrapper.toggled .page-content {
    margin-left: var(--sb-w-sm);
  }

  /* Container wrapper - FULL WIDTH */
  .table-container-wrapper {
    width: 100%;
    padding: 0;
    margin: 0;
  }

  /* Main form card - FULL WIDTH */
  .form-card {
    background: #ffffff;
    border-radius: 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    width: 100%;
    margin: 0;
  }

  /* Form header section - same as table header */
  .form-header {
    background: linear-gradient(135deg, #007bff 0%, #0062cc 100%);
    padding: 20px 30px;
    border-bottom: none;
    margin: 0;
  }

  .header-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    letter-spacing: 0.3px;
  }

  /* Form body wrapper */
  .form-body { 
    padding: 25px 30px;
    background: #ffffff;
  }

  /* Form content wrapper - ensures consistent width */
  .form-content-wrapper {
    max-width: 100%;
    margin: 0 auto;
  }

  /* Tabs styling */
  .nav-tabs {
    border-bottom: 1px solid #dee2e6;
  }

  .nav-tabs .nav-link {
    color: #6c757d;
    font-weight: 500;
    padding: 10px 20px;
    border: 1px solid transparent;
    border-radius: 0;
    background: transparent;
  }

  .nav-tabs .nav-link:hover {
    border-color: transparent;
    color: #495057;
  }

  .nav-tabs .nav-link.active {
    color: #007bff;
    background-color: #fff;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: 600;
  }

  /* Vessel Profile Specific Styles */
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

  /* Section subtitle */
  .section-subtitle {
    font-size: 1rem;
    font-weight: 600;
    color: #495057;
    margin-bottom: 15px;
  }

  /* Simple info table (for Vesel tab) */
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
    background-color: #ffffff;
    border-bottom: 1px solid #e9ecef;
  }

  .simple-info-table .value-col {
    padding: 12px 15px;
    font-size: 0.9rem;
    color: #212529;
    background-color: #ffffff;
    border-bottom: 1px solid #e9ecef;
  }

  /* Data table (for other tabs) */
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

  /* Form elements */
  .form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 6px;
    font-size: 0.9rem;
  }

  .form-select, .form-control {
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 8px 12px;
    font-size: 0.9rem;
  }

  .form-select:focus, .form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13,110,253,.25);
  }

  .form-select:disabled, .form-control:readonly {
    background-color: #e9ecef;
    cursor: not-allowed;
  }

  /* Centered button group */
  .button-group-center {
    display: flex;
    gap: 8px;
    margin-top: 20px;
    justify-content: center;
    align-items: center;
  }

  .btn {
    padding: 8px 16px;
    font-size: 0.9rem;
    font-weight: 500;
    border-radius: 4px;
  }

  .btn-sm {
    padding: 4px 8px;
    font-size: 0.8rem;
  }

  .btn-light {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #495057;
  }

  .btn-success {
    background: #28a745;
    border: 1px solid #28a745;
    color: white;
  }

  .btn-danger {
    background: #dc3545;
    border: 1px solid #dc3545;
    color: white;
  }

  .btn-outline-primary {
    background: transparent;
    border: 1px solid #007bff;
    color: #007bff;
  }

  .btn-success:disabled, .btn-danger:disabled {
    background: #6c757d;
    border: 1px solid #6c757d;
    opacity: 0.65;
    cursor: not-allowed;
  }

  /* Badge styles */
  .badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
    font-weight: 600;
  }

  /* Large screens - add some breathing room */
  @media (min-width: 1600px) {
    .page-content {
      padding: 20px;
    }
    .form-card {
      border-radius: 10px;
    }
  }

  /* KRU Detail Tabs Specific Styles */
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

  /* Responsive adjustments for KRU tabs */
  @media (max-width: 768px) {
    .kru-detail-tabs .nav-tabs {
      flex-wrap: wrap;
    }
    .kru-detail-tabs .nav-item {
      flex: 0 0 50%;
    }
    .kru-detail-tabs .nav-link {
      font-size: 0.85rem;
      padding: 6px 10px;
      text-align: center;
    }
  }

  @media (max-width: 576px) {
    .kru-detail-tabs .nav-item {
      flex: 0 0 100%;
    }
  }

  /* Responsive adjustments */
  @media (max-width: 1400px) {
    .page-content { 
      margin-left: var(--sb-w);
    }
    #main-wrapper.toggled .page-content { 
      margin-left: var(--sb-w-sm); 
    }
  }

  @media (max-width: 991px) {
    .page-content,
    #main-wrapper.toggled .page-content {
      margin-left: 0;
      padding: 10px;
    }
    .form-card { 
      border-radius: 8px;
    }
    .form-header { 
      padding: 18px 20px; 
    }
    .form-body {
      padding: 20px;
    }
    .simple-info-table .label-col {
      width: 40%;
    }
  }

  @media (max-width: 768px) {
    .page-content { 
      padding: 8px; 
    }
    .form-card { 
      border: 1px solid #dee2e6; 
      box-shadow: none; 
      border-radius: 6px; 
    }
    .form-body {
      padding: 15px;
    }
    .button-group-center {
      flex-direction: column;
    }
    .btn {
      width: 100%;
    }
    .vessel-detail-tabs .nav-tabs {
      flex-wrap: wrap;
    }
    .vessel-detail-tabs .nav-item {
      flex: 0 0 33.33%;
    }
    .vessel-detail-tabs .nav-link {
      font-size: 0.85rem;
      padding: 8px 10px;
    }
    .data-table {
      font-size: 0.8rem;
    }
    .data-table thead th,
    .data-table tbody td {
      padding: 6px 8px;
    }
  }

  @media (max-width: 576px) {
    .page-content {
      padding: 5px;
    }
    .form-header { 
      padding: 15px; 
    }
    .header-title { 
      font-size: 0.95rem; 
    }
    .vessel-detail-tabs .nav-item {
      flex: 0 0 50%;
    }
  }
</style>

@push('scripts')
@once
  <script src="{{ asset('js/form-enhancements.js') }}"></script>
@endonce
@endpush

@endsection
