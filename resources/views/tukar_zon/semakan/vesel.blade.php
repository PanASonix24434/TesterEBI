@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-0">Maklumat Vesel</h3>
                    <small>Maklumat terperinci vesel</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    Maklumat Vesel
                </div>
                <div class="card-body">
                            <ul class="nav nav-tabs" id="vesselDetailTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#vesel-detail" type="button" role="tab">
                                        Vesel
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#lesen" type="button" role="tab">
                                        Lesen
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kulit" type="button" role="tab">
                                        Kulit
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab">
                                        Enjin
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#peralatan" type="button" role="tab">
                                        Peralatan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kru" type="button" role="tab">
                                        KRU
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pangkalan" type="button" role="tab">
                                        Pangkalan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kesalahan" type="button" role="tab">
                                        Kesalahan
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#pendaratan" type="button" role="tab">
                                        Pendaratan
                                    </button>
                                </li>
                            </ul>

                            <div class="tab-content border border-top-0 rounded-bottom p-4" id="vesselDetailTabContent">
                        <div class="tab-pane fade show active" id="vesel-detail" role="tabpanel">
                            <h5 class="fw-bold mb-0">Maklumat Am Vesel</h5>
                            <small class="text-muted">Maklumat am mengenai vesel</small>
                            <hr>
                            <div class="p-1 border rounded">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="col-md-4 table-primary">No. Pendaftaran Vesel</td>
                                            <td>{{ $profilVesel->no_pendaftaran }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Nama Vesel</td>
                                            <td>{{ $profilVesel->nama }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Kelas Vesel</td>
                                            <td>{{ $profilVesel->kapal_kelas }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Kategori Vesel</td>
                                            <td>{{ $profilVesel->kapal_kategori }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">No. Sijil Pendaftaran</td>
                                            <td>{{ $profilVesel->kapal_no_sijil }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Tarikh Sijil Dikeluarkan</td>
                                            <td>{{ $profilVesel->kapal_tarikh_sijil }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Status Sijil</td>
                                            <td>
                                                <span class="badge bg-success">{{ $profilVesel->kapal_status }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Tempat Didaftarkan</td>
                                            <td>{{ $profilVesel->tempat_didaftar }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Tempat Simpanan</td>
                                            <td>{{ $profilVesel->tempat_simpanan }}</td>
                                        </tr>
                                        <tr>
                                            <td class="table-primary">Tahun Dibina</td>
                                            <td>{{ $profilVesel->tahun_bina }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="lesen" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>No. Lesen</th>
                                        <th>Tarikh Mula</th>
                                        <th>Tarikh Tamat</th>
                                        <th>Kelas</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vesselLicenses as $index => $license)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $license['license_no'] }}</td>
                                            <td>{{ $license['tarikh_mula'] }}</td>
                                            <td>{{ $license['tarikh_tamat'] }}</td>
                                            <td>{{ $license['kelas'] }}</td>
                                            <td>{{ $license['kategori'] }}</td>
                                            <td>
                                                @php
                                                    $badgeClass = $license['status'] === 'Sah' ? 'bg-success' : 'bg-warning text-dark';
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $license['status'] }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="kulit" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>No. Sijil</th>
                                        <th>Tarikh Pemeriksaan</th>
                                        <th>Tarikh Sah</th>
                                        <th>Pegawai Pemeriksa</th>
                                        <th>Status</th>
                                        <th class="text-center">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kulitRecords as $record)
                                        <tr>
                                            <td>{{ $record['bil'] }}</td>
                                            <td>{{ $record['no_sijil'] }}</td>
                                            <td>{{ $record['tarikh_pemeriksaan'] }}</td>
                                            <td>{{ $record['tarikh_pemeriksaan'] }}</td>
                                            <td>{{ $record['pemeriksa'] }}</td>
                                            <td>
                                                @php
                                                    $badgeClass = $record['status'] === 'Sah' ? 'bg-success' : 'bg-warning text-dark';
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $record['status'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-primary btn-sm" disabled>
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="enjin" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Jenis Enjin</th>
                                        <th>No. Siri</th>
                                        <th>Kuasa</th>
                                        <th>Status</th>
                                        <th class="text-center">Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($enjinRecords as $record)
                                        <tr>
                                            <td>{{ $record['bil'] }}</td>
                                            <td>{{ $record['jenis'] }}</td>
                                            <td>{{ $record['no_siri'] }}</td>
                                            <td>{{ $record['kuasa'] }}</td>
                                            <td>
                                                @php
                                                    $badgeClass = $record['status'] === 'Sah' ? 'bg-success' : 'bg-warning text-dark';
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $record['status'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-primary btn-sm" disabled>
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="peralatan" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Nama Peralatan</th>
                                        <th>Model</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peralatanRecords as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record['nama'] }}</td>
                                            <td>{{ $record['model'] }}</td>
                                            <td>{{ $record['status'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="kru" role="tabpanel">
                            <div class="kru-detail-tabs mt-4">
                                <ul class="nav nav-tabs mb-3" id="kruDetailTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kru-aktif" type="button" role="tab">
                                            KRU Aktif
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kru-warganegara" type="button" role="tab">
                                            Warganegara
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kru-pemastautin" type="button" role="tab">
                                            Pemastautin Tetap
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kru-bukan-warganegara" type="button" role="tab">
                                            Bukan Warganegara
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content border rounded p-3">
                                    <div class="tab-pane fade show active" id="kru-aktif" role="tabpanel">
                                        <table class="table table-borderless mb-0">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Bil.</th>
                                                    <th>Nama</th>
                                                    <th>No. KP / Pasport</th>
                                                    <th>Jawatan</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($crewRecords->where('status', 'Aktif') as $index => $crew)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $crew['nama'] }}</td>
                                                        <td>{{ $crew['no_kp'] }}</td>
                                                        <td>{{ $crew['jawatan'] }}</td>
                                                        <td><span class="badge bg-success">{{ $crew['status'] }}</span></td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-3">Tiada kru aktif</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="tab-pane fade" id="kru-warganegara" role="tabpanel">
                                        <table class="table table-borderless mb-0">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Bil.</th>
                                                    <th>Nama</th>
                                                    <th>No. KP</th>
                                                    <th>Jawatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $warganegara = $crewRecords->filter(fn($crew) => ($crew['nationality'] ?? '') === 'Malaysian');
                                                @endphp
                                                @forelse($warganegara as $index => $crew)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $crew['nama'] }}</td>
                                                        <td>{{ $crew['no_kp'] }}</td>
                                                        <td>{{ $crew['jawatan'] }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="tab-pane fade" id="kru-pemastautin" role="tabpanel">
                                        <table class="table table-borderless mb-0">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Bil.</th>
                                                    <th>Nama</th>
                                                    <th>No. KP</th>
                                                    <th>Jawatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $pemastautin = $crewRecords->filter(fn($crew) => ($crew['nationality'] ?? '') === 'PR');
                                                @endphp
                                                @forelse($pemastautin as $index => $crew)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $crew['nama'] }}</td>
                                                        <td>{{ $crew['no_kp'] }}</td>
                                                        <td>{{ $crew['jawatan'] }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="tab-pane fade" id="kru-bukan-warganegara" role="tabpanel">
                                        <table class="table table-borderless mb-0">
                                            <thead class="table-primary">
                                                <tr>
                                                    <th>Bil.</th>
                                                    <th>Nama</th>
                                                    <th>No. Pasport</th>
                                                    <th>Jawatan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $bukanWarganegara = $crewRecords->filter(fn($crew) => ($crew['nationality'] ?? '') === 'Non-Malaysian');
                                                @endphp
                                                @forelse($bukanWarganegara as $index => $crew)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $crew['nama'] }}</td>
                                                        <td>{{ $crew['no_kp'] }}</td>
                                                        <td>{{ $crew['jawatan'] }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pangkalan" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Lokasi</th>
                                        <th>Jenis</th>
                                        <th>Koordinat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pangkalanRecords as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record['lokasi'] }}</td>
                                            <td>{{ $record['jenis'] }}</td>
                                            <td>{{ $record['koordinat'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="kesalahan" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Tarikh</th>
                                        <th>Kesalahan</th>
                                        <th>Tindakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($kesalahanRecords as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record['tarikh'] }}</td>
                                            <td>{{ $record['jenis'] }}</td>
                                            <td>{{ $record['tindakan'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="pendaratan" role="tabpanel">
                            <table class="table table-borderless mb-0">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Bil.</th>
                                        <th>Tarikh</th>
                                        <th>Lokasi</th>
                                        <th>Hasil</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendaratanRecords as $index => $record)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $record['tarikh'] }}</td>
                                            <td>{{ $record['lokasi'] }}</td>
                                            <td>{{ $record['hasil'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Tiada rekod</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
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
                    </div>
                </div>
            </div>
    </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabContainer = document.getElementById('vesselDetailTabs');
            const btnPrev = document.getElementById('btnPrevTab');
            const btnNext = document.getElementById('btnNextTab');
            const storageKey = 'vesselTabs:active';

            if (!tabContainer) {
                return;
            }

            const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

            const activeIndex = () => getTabs().findIndex(tab => tab.classList.contains('active'));

            const showIndex = (index) => {
                const tabs = getTabs();
                if (index < 0 || index >= tabs.length) {
                    return;
                }
                new bootstrap.Tab(tabs[index]).show();
            };

            const updateButtons = () => {
                const tabs = getTabs();
                const index = activeIndex();
                const isFirst = index <= 0;
                const isLast = index >= tabs.length - 1;

                if (btnPrev) {
                    btnPrev.classList.toggle('d-none', isFirst);
                    btnPrev.disabled = isFirst;
                }

                if (btnNext) {
                    btnNext.classList.toggle('d-none', isLast);
                    btnNext.disabled = isLast;
                }
            };

            getTabs().forEach(tab => {
                if (!tab.classList.contains('active')) {
                    tab.classList.add('disabled');
                }
            });

            tabContainer.addEventListener('shown.bs.tab', () => {
                getTabs().forEach(tab => {
                    tab.classList.toggle('disabled', !tab.classList.contains('active'));
                });

                const activeTab = getTabs().find(tab => tab.classList.contains('active'));
                if (activeTab) {
                    sessionStorage.setItem(storageKey, activeTab.dataset.bsTarget);
                }

                updateButtons();
            });

            btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
            btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));

            const initial = sessionStorage.getItem(storageKey);
            if (initial) {
                const target = tabContainer.querySelector(`.nav-link[data-bs-target="${initial}"]`);
                if (target) {
                    new bootstrap.Tab(target).show();
                }
            }

            updateButtons();
        });
    </script>
@endpush

@push('styles')
    <style>
        #vesselDetailTabs .nav-link.disabled {
            pointer-events: none;
        }

        .btn-primary {
            background-color: #0056b3 !important;
            border-color: #0056b3 !important;
        }
    </style>
@endpush
