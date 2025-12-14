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

    /* Change the font color of inactive tabs to white without affecting other areas */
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

    /* Change the background color of the active tab to a subtle grey */
    .nav-tabs-2 .nav-link.active {
        background-color: #f0f0f0 !important;
        /* Light grey color */
        color: #333 !important;
        /* Darker text color for the active tab */
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row"> --}}
                @extends('layouts.app_new_ui')

                @push('styles')
                    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">

                    <style>
                        .btn-custom {
                            background-color: #0dac50;
                            color: #fff;
                        }

                        .btn-custom:hover {
                            background-color: #1dbc60;
                        }

                        .form-preview-disabled {
                            pointer-events: none;
                            opacity: 0.7;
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

                        /* Change the font color of inactive tabs to white without affecting other areas */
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

                        /* Change the background color of the active tab to a subtle grey */
                        .nav-tabs-2 .nav-link.active {
                            background-color: #f0f0f0 !important;
                            /* Light grey color */
                            color: #333 !important;
                            /* Darker text color for the active tab */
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
                                            <h3 class="mb-0">Semakan dan Ulasan Dokumen Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KCSPT(N)</small>
                                        </div>
                                    </div>
                                </div>



                                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                <!-- Tab headers -->
                                <form id="semakanUlasanForm" method="POST"
                                    action="{{ route('special-vessel-application-new.semakan-dokumen.submit', $application->id) }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $application->id }}">
                                    <div class="card card-primary">
                                        <div class="card-header bg-primary pb-0">
                                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab"
                                                        href="#pemohon" role="tab" aria-controls="pemohon"
                                                        aria-selected="true">Pemohon</a>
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
                                                    <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab"
                                                        href="#dokumen" role="tab" aria-controls="dokumen"
                                                        aria-selected="false">Dokumen</a>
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

                                        <!-- Tab Content -->
                                        <div class="tab-content mt-3" id="myTabContent">
                                            <div class="tab-pane fade show active" id="pemohon" role="tabpanel"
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
                                                    <div class="mt-4">
                                                        @if(session('success'))
                                                            <div class="alert alert-success">{{ session('success') }}</div>
                                                        @elseif(session('error'))
                                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="dokumen" role="tabpanel"
                                                aria-labelledby="dokumen-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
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
                                                    @include('app.application.PP_PPV_08_A.partials.tab.tindakan.skrin_semakan_ulasan101')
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
                                                <button type="submit" id="btnSubmit" class="btn btn-success d-none">
                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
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
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const addFileButton = document.getElementById('addFileButton');
                                const additionalFilesTableElement = document.getElementById('additionalFilesTable');
                                let additionalFilesTableBody = null;
                                let fileCounter = 0;

                                if (additionalFilesTableElement) {
                                    additionalFilesTableBody = additionalFilesTableElement.getElementsByTagName('tbody')[0];
                                }

                                if (addFileButton && additionalFilesTableBody) {
                                    addFileButton.addEventListener('click', function () {
                                        fileCounter++;
                                        const newRow = additionalFilesTableBody.insertRow();
                                        newRow.innerHTML = `
                        <td>${additionalFilesTableBody.rows.length}</td>
                        <td>
                            <input type="file" class="form-control" name="additional_files[${fileCounter}][file]" required>
                        </td>
                        <td>
                            <input type="text" class="form-control" name="additional_files[${fileCounter}][name]" placeholder="Nama Fail" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger remove-file-btn">-</button>
                        </td>
                    `;
                                    });

                                    additionalFilesTableBody.addEventListener('click', function (e) {
                                        if (e.target.classList.contains('remove-file-btn')) {
                                            e.target.closest('tr').remove();
                                            const rows = additionalFilesTableBody.getElementsByTagName('tr');
                                            for (let i = 0; i < rows.length; i++) {
                                                rows[i].getElementsByTagName('td')[0].textContent = i + 1;
                                            }
                                        }
                                    });
                                }

                                const reviewStatusRadios = document.querySelectorAll('input[name="review_status"]');
                                const ulasanContainer = document.getElementById('ulasanContainer');

                                if (ulasanContainer) {
                                    reviewStatusRadios.forEach(radio => {
                                        radio.addEventListener('change', function () {
                                            if (this.value === '0') {
                                                ulasanContainer.style.display = 'block';
                                            } else {
                                                ulasanContainer.style.display = 'none';
                                            }
                                        });
                                    });

                                    const checkedStatus = document.querySelector('input[name="review_status"]:checked');
                                    if (checkedStatus) {
                                        checkedStatus.dispatchEvent(new Event('change'));
                                    }
                                }

                                const tabLinks = Array.from(document.querySelectorAll('#myTab .nav-link'));
                                const prevTabButton = document.getElementById('btnPrevTab');
                                const nextTabButton = document.getElementById('btnNextTab');
                                const submitButton = document.getElementById('btnSubmit');
                                const semakanForm = document.getElementById('semakanUlasanForm');

                                const getActiveTabIndex = () => tabLinks.findIndex(link => link.classList.contains('active'));

                                const updateTabNavigationButtons = (index = getActiveTabIndex()) => {
                                    const effectiveIndex = typeof index === 'number' && index >= 0 ? index : Math.max(getActiveTabIndex(), 0);
                                    const lastTabIndex = Math.max(tabLinks.length - 1, 0);

                                    if (prevTabButton) {
                                        if (effectiveIndex <= 0) {
                                            prevTabButton.classList.add('d-none');
                                        } else {
                                            prevTabButton.classList.remove('d-none');
                                        }
                                    }

                                    if (nextTabButton) {
                                        if (effectiveIndex >= lastTabIndex) {
                                            nextTabButton.classList.add('d-none');
                                        } else {
                                            nextTabButton.classList.remove('d-none');
                                        }
                                    }

                                    if (submitButton) {
                                        if (effectiveIndex >= lastTabIndex) {
                                            submitButton.classList.remove('d-none');
                                        } else {
                                            submitButton.classList.add('d-none');
                                        }
                                    }
                                };

                                const showTabByIndex = (index) => {
                                    const tabLink = tabLinks[index];
                                    if (tabLink) {
                                        const tabInstance = new bootstrap.Tab(tabLink);
                                        tabInstance.show();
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

                                if (semakanForm) {
                                    semakanForm.addEventListener('submit', (event) => {
                                        const submitter = event.submitter || document.activeElement;
                                        if (!submitter || submitter.id !== 'btnSubmit') {
                                            event.preventDefault();
                                        }
                                    });
                                }

                                tabLinks.forEach(link => {
                                    link.addEventListener('shown.bs.tab', (event) => {
                                        const newIndex = tabLinks.indexOf(event.target);
                                        updateTabNavigationButtons(newIndex !== -1 ? newIndex : undefined);
                                    });
                                });

                                updateTabNavigationButtons();
                            });
                        </script>
                @endpush