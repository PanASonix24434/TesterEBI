{{-- @extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .form-label {
        font-weight: bold;
    }

    .form-control {
        border-radius: 5px;
    }

    .nav-tabs .nav-link:not(.active) {
        color: white !important;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav.nav-tabs {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    .nav-tabs-2 .nav-link.active {
        background-color: #f0f0f0 !important;
        color: #333 !important;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md"> --}}

                    @extends('layouts.app_new_ui')

                    @push('styles')
                        <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">

                        <style>
                            .btn-custom {
                                background-color: #0dac50;
                                color: #fff;
                            }

                            .btn-custom {
                                background-color: #0077ff;
                                color: white;
                            }

                            .btn-custom:hover {
                                background-color: #0077ff;
                            }

                            .form-row {
                                display: flex;
                                justify-content: space-between;
                                gap: 20px;
                            }

                            .form-group {
                                flex: 1;
                            }

                            .form-label {
                                font-weight: bold;
                            }

                            .form-control {
                                border-radius: 5px;
                            }

                            .nav-tabs .nav-link:not(.active) {
                                color: white !important;
                            }

                            .nav-link {
                                border-bottom: none !important;
                            }

                            .nav.nav-tabs {
                                border-bottom: none !important;
                            }

                            .nav-link.active {
                                background-color: white !important;
                            }

                            .nav-tabs-2 .nav-link.active {
                                background-color: #f0f0f0 !important;
                                color: #333 !important;
                            }
                        </style>
                    @endpush

                    @section('content')
                        <div id="app-content">
                            <div class="app-content-area">
                                <div class="container-fluid">

                                    <div class="row mb-3 justify-content-center">
                                        <div class="col-10"></div>

                                        <div class="d-flex justify-content-between align-items-center mb-5">
                                            <div class="mb-5">
                                                <h3 class="mb-0">Pengesahan Dokumen General Arrangement (GA)</h3>
                                                <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - P(KEJ)</small>
                                            </div>
                                        </div>
                                    </div>

                                    @if(session('success'))
                                        <div class="alert alert-success">{{ session('success') }}</div>
                                    @elseif(session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif

                                    <!-- 0) Maklumat Pemohon -->
                                    @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                    <!-- 1) Tabs header -->
                                    <div class="card card-primary">
                                        <div class="card-header bg-primary pb-0">
                                            <ul class="nav nav-tabs" id="pengesahanGATab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab"
                                                        href="#pemohon" role="tab" aria-controls="pemohon"
                                                        aria-selected="false">Pemohon</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel"
                                                        role="tab" aria-controls="vesel" aria-selected="false">Vesel</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab"
                                                        href="#permohonan" role="tab" aria-controls="permohonan"
                                                        aria-selected="false">Permohonan</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link active" id="dokumen-tab" data-bs-toggle="tab"
                                                        href="#dokumen" role="tab" aria-controls="dokumen"
                                                        aria-selected="true">Dokumen</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab"
                                                        href="#kesalahan" role="tab" aria-controls="kesalahan"
                                                        aria-selected="false">Rekod Kesalahan</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi"
                                                        role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab"
                                                        href="#laporanKejuruteraan" role="tab"
                                                        aria-controls="laporanKejuruteraan" aria-selected="false">Laporan
                                                        Kejuruteraan</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status"
                                                        role="tab" aria-controls="status" aria-selected="false">Status
                                                        Permohonan</a>
                                                </li>

                                                <li class="nav-item">
                                                    <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab"
                                                        href="#tindakan" role="tab" aria-controls="tindakan"
                                                        aria-selected="false">Tindakan</a>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content mt-3" id="pengesahanGATabContent">
                                            <div class="tab-pane fade" id="pemohon" role="tabpanel"
                                                aria-labelledby="pemohon-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel"
                                                aria-labelledby="vesel-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="permohonan" role="tabpanel"
                                                aria-labelledby="permohonan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                                                </div>
                                            </div>

                                            <!-- Tab: Dokumen -->
                                            <div class="tab-pane fade show active" id="dokumen" role="tabpanel"
                                                aria-labelledby="dokumen-tab">
                                                <div class="card-body">
                                                    <h4 class="mb-4">Dokumen Permohonan</h4>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="fw-bold" style="width:350px;">Dokumen Pelan
                                                                        Lakaran Vesel (GA)</td>
                                                                    <td>
                                                                        @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                                            @php
                                                                                $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION);
                                                                                $filePath = Storage::url($application->general_arrangement_path);
                                                                            @endphp
                                                                            @if(in_array(strtolower($ext), ['pdf']))
                                                                                <button type="button" class="btn btn-primary btn-sm"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#gaModalPdf">Lihat
                                                                                    Dokumen</button>
                                                                                <div class="modal fade" id="gaModalPdf"
                                                                                    tabindex="-1" aria-labelledby="gaModalPdfLabel"
                                                                                    aria-hidden="true">
                                                                                    <div class="modal-dialog modal-xl">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title"
                                                                                                    id="gaModalPdfLabel">Dokumen GA
                                                                                                </h5>
                                                                                                <button type="button"
                                                                                                    class="btn-close"
                                                                                                    data-bs-dismiss="modal"
                                                                                                    aria-label="Close"></button>
                                                                                            </div>
                                                                                            <div class="modal-body">
                                                                                                <iframe src="{{ $filePath }}"
                                                                                                    width="100%"
                                                                                                    height="600px"></iframe>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @elseif(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                                                <button type="button" class="btn btn-primary btn-sm"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#gaModalImage">Lihat
                                                                                    Dokumen</button>
                                                                                <div class="modal fade" id="gaModalImage"
                                                                                    tabindex="-1"
                                                                                    aria-labelledby="gaModalImageLabel"
                                                                                    aria-hidden="true">
                                                                                    <div class="modal-dialog modal-lg">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title"
                                                                                                    id="gaModalImageLabel">Dokumen
                                                                                                    GA</h5>
                                                                                                <button type="button"
                                                                                                    class="btn-close"
                                                                                                    data-bs-dismiss="modal"
                                                                                                    aria-label="Close"></button>
                                                                                            </div>
                                                                                            <div class="modal-body text-center">
                                                                                                <img src="{{ $filePath }}" alt="GA"
                                                                                                    style="max-width:100%;height:auto;" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @else
                                                                                <a href="{{ $filePath }}" target="_blank"
                                                                                    class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                                            @endif
                                                                        @else
                                                                            <span class="text-muted">Tiada file
                                                                                dimuatnaik</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Dokumen Surat Tempahan Limbungan
                                                                    </td>
                                                                    <td>
                                                                        @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                                            @php
                                                                                $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION);
                                                                                $filePath = Storage::url($application->appointment_shipyard_letter_path);
                                                                            @endphp
                                                                            @if(in_array(strtolower($ext), ['pdf']))
                                                                                <button type="button" class="btn btn-primary btn-sm"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#suratModalPdf">Lihat
                                                                                    Dokumen</button>
                                                                                <div class="modal fade" id="suratModalPdf"
                                                                                    tabindex="-1"
                                                                                    aria-labelledby="suratModalPdfLabel"
                                                                                    aria-hidden="true">
                                                                                    <div class="modal-dialog modal-xl">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title"
                                                                                                    id="suratModalPdfLabel">Dokumen
                                                                                                    Surat Tempahan Limbungan</h5>
                                                                                                <button type="button"
                                                                                                    class="btn-close"
                                                                                                    data-bs-dismiss="modal"
                                                                                                    aria-label="Close"></button>
                                                                                            </div>
                                                                                            <div class="modal-body">
                                                                                                <iframe src="{{ $filePath }}"
                                                                                                    width="100%"
                                                                                                    height="600px"></iframe>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @elseif(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp']))
                                                                                <button type="button" class="btn btn-primary btn-sm"
                                                                                    data-bs-toggle="modal"
                                                                                    data-bs-target="#suratModalImage">Lihat
                                                                                    Dokumen</button>
                                                                                <div class="modal fade" id="suratModalImage"
                                                                                    tabindex="-1"
                                                                                    aria-labelledby="suratModalImageLabel"
                                                                                    aria-hidden="true">
                                                                                    <div class="modal-dialog modal-lg">
                                                                                        <div class="modal-content">
                                                                                            <div class="modal-header">
                                                                                                <h5 class="modal-title"
                                                                                                    id="suratModalImageLabel">
                                                                                                    Dokumen Surat Tempahan Limbungan
                                                                                                </h5>
                                                                                                <button type="button"
                                                                                                    class="btn-close"
                                                                                                    data-bs-dismiss="modal"
                                                                                                    aria-label="Close"></button>
                                                                                            </div>
                                                                                            <div class="modal-body text-center">
                                                                                                <img src="{{ $filePath }}"
                                                                                                    alt="Surat Tempahan"
                                                                                                    style="max-width:100%;height:auto;" />
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @else
                                                                                <a href="{{ $filePath }}" target="_blank"
                                                                                    class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                                            @endif
                                                                        @else
                                                                            <span class="text-muted">Tiada file
                                                                                dimuatnaik</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="fw-bold">Cadangan Limbungan</td>
                                                                    <td><span>{{ $application->shipyard ?? '-' }}</span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <!-- Dokumen Tambahan -->
                                                    @php $hasExtra = isset($extraFiles) && $extraFiles && count($extraFiles) > 0; @endphp
                                                    <h4 class="mb-4 mt-5">Dokumen Tambahan</h4>
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width: 50px;">Bil.</th>
                                                                    <th>Nama Fail</th>
                                                                    <th>Fail</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @if ($hasExtra)
                                                                    @foreach ($extraFiles as $index => $file)
                                                                        <tr>
                                                                            <td>{{ $index + 1 }}</td>
                                                                            <td>{{ $file->file_name }}</td>
                                                                            <td>
                                                                                <a href="{{ Storage::url($file->file_path) }}"
                                                                                    target="_blank"
                                                                                    class="btn btn-primary btn-sm">Lihat Dokumen</a>
                                                                            </td>
                                                                        </tr>
                                                                    @endforeach
                                                                @else
                                                                    <tr>
                                                                        <td colspan="3" class="text-center text-muted">Tiada
                                                                            dokumen tambahan</td>
                                                                    </tr>
                                                                @endif
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel"
                                                aria-labelledby="kesalahan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                                                aria-labelledby="laporanKejuruteraan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel"
                                                aria-labelledby="status-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel"
                                                aria-labelledby="tindakan-tab">
                                                <div class="card-body">
                                                    <form id="reviewForm"
                                                        action="{{ route('special-vessel-application-new.pengesahan-ga.submit', $application->uuid ?? $application->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="active_tab" id="active_tab"
                                                            value="{{ old('active_tab', 'dokumen') }}">
                                                        <input type="hidden" name="action" id="actionField" value="simpan">

                                                        @php $gaFlag = $log->confirmation_flag ?? null; @endphp
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Semakan</label><br>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="semakan_pkej" id="sah" value="Sah" {{ old('semakan_pkej') === 'Sah' || (old('semakan_pkej') === null && $gaFlag === 1) ? 'checked' : '' }} onclick="toggleFields()">
                                                                <label class="form-check-label" for="sah">Sah</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="semakan_pkej" id="tidaksah" value="Tidak Sah" {{ old('semakan_pkej') === 'Tidak Sah' || (old('semakan_pkej') === null && $gaFlag === -1) ? 'checked' : '' }} onclick="toggleFields()">
                                                                <label class="form-check-label" for="tidaksah">Tidak
                                                                    Sah</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="radio"
                                                                    name="semakan_pkej" id="tidakLengkap"
                                                                    value="Tidak Lengkap" {{ old('semakan_pkej') === 'Tidak Lengkap' || (old('semakan_pkej') === null && $gaFlag === 0) ? 'checked' : '' }} onclick="toggleFields()">
                                                                <label class="form-check-label" for="tidakLengkap">Tidak
                                                                    Lengkap</label>
                                                            </div>
                                                        </div>

                                                        <div class="mb-3 mt-3" id="nopengesahanDiv" style="display:none;">
                                                            <label for="nopengesahan_dokumen"
                                                                class="form-label fw-bold">Nombor Pengesahan Dokumen</label>
                                                            <input type="number" class="form-control"
                                                                id="nopengesahan_dokumen" name="nombor_pengesahan_dokumen"
                                                                placeholder="Nombor Pengesahan Dokumen"
                                                                value="{{ old('nombor_pengesahan_dokumen', $application->approval_ga_no) }}">
                                                        </div>

                                                        <div class="mb-3 mt-3" id="ulasanDiv" style="display:none;">
                                                            <label class="form-label fw-bold" for="ulasan">Ulasan</label>
                                                            <textarea name="ulasan_pkej" id="ulasan" class="form-control"
                                                                rows="4"
                                                                placeholder="Sila berikan ulasan">{{ old('ulasan_pkej', $log->remarks ?? $application->ulasan_pkej) }}</textarea>
                                                        </div>

                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white">
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                                </button>
                                                <button type="button" id="btnNextTab" class="btn btn-light">
                                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                </button>
                                                <button type="submit" form="reviewForm" id="btnSubmit"
                                                    class="btn btn-success d-none">
                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="row">
                                        <div class="col-lg-12 text-lg-left mt-3 mt-lg-0" style="margin-top:-10px;">
                                            <a href="{{ route('memu_PermohonanPendaftaranVeselAngkutC3') }}">
                                                <button type="button" class="btn btn-dark">
                                                    <i class="fa fa-arrow-left"></i> Kembali ke Menu Utama
                                                </button>
                                            </a>
                                            {{-- <button type="button" class="btn btn-primary" id="saveBtn">
                                                <i class="fa fa-save"></i> Simpan
                                            </button>
                                            <button type="button" class="btn btn-success" id="sentBtn">
                                                <i class="fa fa-paper-plane"></i> Hantar
                                            </button> --}

                                            <br />
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    @endsection

                    @push('scripts')
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                        <script>
                            function toggleFields() {
                                const sah = document.getElementById('sah')?.checked;
                                const tidaksah = document.getElementById('tidaksah')?.checked;
                                const tidakLengkap = document.getElementById('tidakLengkap')?.checked;

                                const noDiv = document.getElementById('nopengesahanDiv');
                                const noInput = document.getElementById('nopengesahan_dokumen');
                                const ulasanDiv = document.getElementById('ulasanDiv');
                                const ulasanInput = document.getElementById('ulasan');

                                if (noDiv) noDiv.style.display = sah ? 'block' : 'none';
                                if (noInput) noInput.required = !!sah;

                                const showUlasan = (!!tidaksah) || (!!tidakLengkap);
                                if (ulasanDiv) ulasanDiv.style.display = showUlasan ? 'block' : 'none';
                                if (ulasanInput) ulasanInput.required = !!tidaksah;
                            }

                            document.addEventListener('DOMContentLoaded', function () {
                                toggleFields();

                                const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATab .nav-link'));
                                const prevTabButton = document.getElementById('btnPrevTab');
                                const nextTabButton = document.getElementById('btnNextTab');
                                const submitButton = document.getElementById('btnSubmit');
                                const activeTabInput = document.getElementById('active_tab');

                                const getActiveTabIndex = () => tabLinks.findIndex(link => link.classList.contains('active'));

                                const updateTabNavigationButtons = (index = getActiveTabIndex()) => {
                                    const effectiveIndex = typeof index === 'number' && index >= 0 ? index : Math.max(getActiveTabIndex(), 0);
                                    const lastTabIndex = Math.max(tabLinks.length - 1, 0);

                                    if (prevTabButton) {
                                        prevTabButton.classList.toggle('d-none', effectiveIndex <= 0);
                                    }

                                    if (nextTabButton) {
                                        nextTabButton.classList.toggle('d-none', effectiveIndex >= lastTabIndex);
                                    }

                                    if (submitButton) {
                                        submitButton.classList.toggle('d-none', effectiveIndex < lastTabIndex);
                                    }
                                };

                                const showTabByIndex = (index) => {
                                    const tabLink = tabLinks[index];
                                    if (tabLink) {
                                        new bootstrap.Tab(tabLink).show();
                                    }
                                };

                                if (prevTabButton) {
                                    prevTabButton.addEventListener('click', () => {
                                        const currentIndex = getActiveTabIndex();
                                        if (currentIndex > 0) {
                                            showTabByIndex(currentIndex - 1);
                                        }
                                    });
                                }

                                if (nextTabButton) {
                                    nextTabButton.addEventListener('click', () => {
                                        const currentIndex = getActiveTabIndex();
                                        if (currentIndex < tabLinks.length - 1) {
                                            showTabByIndex(currentIndex + 1);
                                        }
                                    });
                                }

                                if (submitButton) {
                                    submitButton.addEventListener('click', (event) => {
                                        event.preventDefault();
                                        submitFinal();
                                    });
                                }

                                tabLinks.forEach(link => {
                                    link.addEventListener('shown.bs.tab', (event) => {
                                        if (activeTabInput) {
                                            const href = event.target.getAttribute('href');
                                            if (href) {
                                                activeTabInput.value = href.replace('#', '');
                                            }
                                        }
                                        updateTabNavigationButtons();
                                    });
                                });

                                if (activeTabInput && activeTabInput.value) {
                                    const selector = `#pengesahanGATab .nav-link[href="#${activeTabInput.value}"]`;
                                    const activeTrigger = document.querySelector(selector);
                                    if (activeTrigger) {
                                        new bootstrap.Tab(activeTrigger).show();
                                    }
                                }

                                updateTabNavigationButtons();
                            });

                            function submitFinal() {
                                const form = document.getElementById('reviewForm');
                                const actionField = document.getElementById('actionField');
                                if (actionField) actionField.value = 'hantar';
                                form.submit();
                            }
                        </script>
                    @endpush