@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Form layout helpers */
    .form-row { display: flex; justify-content: space-between; gap: 20px; }
    .form-group { flex: 1; }
    .form-label { font-weight: 600; }

    /* Applicant info styling */
    .applicant-info-item { margin-bottom: 15px; }
    .info-label { font-weight: 600; color: #495057; margin-bottom: 5px; }
    .info-value { color: #212529; margin-bottom: 0; }

    /* Static field look */
    .form-control-static { padding: 0.375rem 0.75rem; background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 0.375rem; min-height: 38px; display: flex; align-items: center; }

    /* Badge size tweak */
    .badge { font-size: 0.875rem; padding: 0.5rem 1rem; }
</style>
@endpush


@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan & Sokongan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KCSPT</small>
                    </div>
                </div>

                <div class="col-md-6"></div>
            </div>

            <!-- Applicant Information Card -->
            @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

            <!-- Maklumat SSD Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Maklumat SSD</h5>
                </div>
                <div class="card-body">
                    @php
                        $activeTab = $activeTab ?? 'pemohon';
                    @endphp

                    <!-- Tab headers -->
                    <ul class="nav nav-tabs" id="reviewTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'pemohon' ? 'active' : '' }}" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon" aria-selected="{{ $activeTab === 'pemohon' ? 'true' : 'false' }}">Pemohon</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel" aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Vesel</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'permohonan' ? 'active' : '' }}" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan" aria-selected="{{ $activeTab === 'permohonan' ? 'true' : 'false' }}">Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="{{ $activeTab === 'dokumen' ? 'true' : 'false' }}">Dokumen</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'kesalahan' ? 'active' : '' }}" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan" aria-selected="{{ $activeTab === 'kesalahan' ? 'true' : 'false' }}">Rekod Kesalahan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'lpi' ? 'active' : '' }}" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi" aria-selected="{{ $activeTab === 'lpi' ? 'true' : 'false' }}">Laporan LPI</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'laporanKejuruteraan' ? 'active' : '' }}" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan" aria-selected="{{ $activeTab === 'laporanKejuruteraan' ? 'true' : 'false' }}">Laporan Kejuruteraan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'status' ? 'active' : '' }}" id="status-tab" data-bs-toggle="tab" href="#status" role="tab" aria-controls="status" aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}">Status Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ $activeTab === 'tindakan' ? 'active' : '' }}" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="{{ $activeTab === 'tindakan' ? 'true' : 'false' }}">Tindakan</a>
                        </li>
                    </ul>
                </div>

                <div id="reviewForm">
                    <input type="hidden" id="activeTabInput" value="{{ $activeTab }}">

                    <div class="tab-content mt-3" id="pengesahanGATabContent">
                        <div class="tab-pane fade {{ $activeTab === 'pemohon' ? 'show active' : '' }}" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-primary" onclick="goToTab('vesel')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('pemohon')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('permohonan')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'permohonan' ? 'show active' : '' }}" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('vesel')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('dokumen')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('permohonan')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('kesalahan')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'kesalahan' ? 'show active' : '' }}" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('dokumen')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('lpi')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'lpi' ? 'show active' : '' }}" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('kesalahan')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('laporanKejuruteraan')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'laporanKejuruteraan' ? 'show active' : '' }}" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('lpi')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('status')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'status' ? 'show active' : '' }}" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div class="card-body">
                                @if(isset($logs) && $logs->count())
                                    @foreach($logs as $log)
                                        <div class="mb-4">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th colspan="2" class="bg-light">
                                                        {{ $log->applicationStatus->name ?? '-' }}
                                                        <span class="float-end text-muted" style="font-weight:normal;">
                                                            {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                        </span>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td style="width: 20%;"><strong>Status:</strong></td>
                                                    <td>
                                                        @php
                                                            $status = null;
                                                            $label = null;
                                                            $value = null;
                                                            if (!is_null($log->review_flag)) {
                                                                $status = $log->review_flag;
                                                                $label = 'Semakan';
                                                                $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                            } elseif (!is_null($log->confirmation_flag)) {
                                                                $status = $log->confirmation_flag;
                                                                $label = 'Pengesahan';
                                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                            } elseif (!is_null($log->support_flag)) {
                                                                $status = $log->support_flag;
                                                                $label = 'Sokongan';
                                                                $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                            } elseif (!is_null($log->decision_flag)) {
                                                                $status = $log->decision_flag;
                                                                $label = 'Keputusan';
                                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                            }
                                                        @endphp
                                                        @if($label)
                                                            <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                                {{ $label }}: {{ $value }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Staf:</strong></td>
                                                    <td>{{ $log->creator->name ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Ulasan:</strong></td>
                                                    <td>
                                                        <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                                @endif

                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToTab('laporanKejuruteraan')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="goToTab('tindakan')">
                                        <i class="fa fa-arrow-right"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade {{ $activeTab === 'tindakan' ? 'show active' : '' }}" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="{{ route('special-vessel-application-new.no-ssd-geran.submit') }}">
                                    @csrf
                                    <input type="hidden" name="uuid" value="{{ $application->id ?? ($application->uuid ?? '') }}">
                                    @include('app.application.PP_PPV_08_A.partials.tab.tindakan.tabTindakan-LesenGeranLama', [
                                        'heading' => 'Serah SSD Lama',
                                        'headingClass' => 'text-primary fw-bold mb-0',
                                        'description' => null,
                                        'dividerClass' => 'border-primary',
                                        'rowClass' => 'row',
                                        'licenseWrapperClass' => 'col-md-6 mb-4',
                                        'licenseFieldName' => 'no_ssd_lesen',
                                        'licenseFieldId' => 'no_ssd_lesen',
                                        'licenseLabel' => 'No SSD Lesen',
                                        'licensePlaceholder' => 'Masukkan No SSD Lesen',
                                        'licenseHelper' => null,
                                        'licenseValue' => data_get($application ?? null, 'no_ssd_lesen', ''),
                                        'grantWrapperClass' => 'col-md-6 mb-4',
                                        'grantFieldName' => 'no_ssd_geran',
                                        'grantFieldId' => 'no_ssd_geran',
                                        'grantLabel' => 'No SSD Geran',
                                        'grantPlaceholder' => 'Masukkan No SSD Geran',
                                        'grantHelper' => null,
                                        'grantValue' => data_get($application ?? null, 'no_ssd_geran', ''),
                                    ])
                                    <!-- Action Buttons -->
                                    <div class="d-flex justify-content-between gap-2 mt-4">
                                        <button type="button" class="btn btn-secondary" onclick="goToTab('status')">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-check"></i> Hantar
                                        </button>
                                    </div>
                                </form>
                            </div>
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
        const tabLinks = document.querySelectorAll('#reviewTabs a[data-bs-toggle="tab"]');
        const activeTabInput = document.getElementById('activeTabInput');

        tabLinks.forEach(function (tabLink) {
            tabLink.addEventListener('shown.bs.tab', function (event) {
                const targetId = event.target.getAttribute('href').replace('#', '');
                if (activeTabInput) {
                    activeTabInput.value = targetId;
                }
            });
        });
    });

    function goToTab(tabId) {
        const tabTrigger = document.querySelector(`#${tabId}-tab`);
        const activeTabInput = document.getElementById('activeTabInput');

        if (tabTrigger) {
            const tabInstance = bootstrap.Tab.getOrCreateInstance(tabTrigger);
            tabInstance.show();

            if (activeTabInput) {
                activeTabInput.value = tabId;
            }
        }
    }
</script>
@endpush

 
