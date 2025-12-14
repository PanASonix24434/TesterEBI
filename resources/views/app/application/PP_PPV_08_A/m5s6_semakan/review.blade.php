@extends('layouts.app')

{{-- @push('styles')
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

    /* Tabs clickable */
    .nav-tabs .nav-link {
        cursor: pointer;
    }
</style>
@endpush --}}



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
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 20px;
        }

        .form-group {
            flex: 1;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .table textarea {
            resize: vertical;
            min-height: 80px;
        }

        .nav-link {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: white !important;
        }

        /* Tabs clickable */
        .nav-tabs .nav-link {
            cursor: pointer;
        }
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
                            <h3 class="mb-0">Semakan & Sokongan Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                            <small>Semakan lesen Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara</small>
                        </div>
                    </div>
                </div>

                <!-- Applicant Information Card -->
                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <div class="card">
                    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 text-white">Semakan Permohonan</h4>
                    </div>

                    <div class="card-body">
                        @php
                            $activeTab = $activeTab ?? 'pemohon';
                        @endphp

                        <!-- Tab headers -->
                        <ul class="nav nav-tabs" id="reviewTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'pemohon' ? 'active' : '' }}" id="pemohon-tab"
                                    data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon"
                                    aria-selected="{{ $activeTab === 'pemohon' ? 'true' : 'false' }}">Pemohon</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab"
                                    data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel"
                                    aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'permohonan' ? 'active' : '' }}" id="permohonan-tab"
                                    data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan"
                                    aria-selected="{{ $activeTab === 'permohonan' ? 'true' : 'false' }}">Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}" id="dokumen-tab"
                                    data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen"
                                    aria-selected="{{ $activeTab === 'dokumen' ? 'true' : 'false' }}">Dokumen</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'kesalahan' ? 'active' : '' }}" id="kesalahan-tab"
                                    data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan"
                                    aria-selected="{{ $activeTab === 'kesalahan' ? 'true' : 'false' }}">Rekod Kesalahan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'lpi' ? 'active' : '' }}" id="lpi-tab"
                                    data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                    aria-selected="{{ $activeTab === 'lpi' ? 'true' : 'false' }}">Laporan LPI</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'laporanKejuruteraan' ? 'active' : '' }}"
                                    id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab"
                                    aria-controls="laporanKejuruteraan"
                                    aria-selected="{{ $activeTab === 'laporanKejuruteraan' ? 'true' : 'false' }}">Laporan
                                    Kejuruteraan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'status' ? 'active' : '' }}" id="status-tab"
                                    data-bs-toggle="tab" href="#status" role="tab" aria-controls="status"
                                    aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}">Status Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'tindakan' ? 'active' : '' }}" id="tindakan-tab"
                                    data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan"
                                    aria-selected="{{ $activeTab === 'tindakan' ? 'true' : 'false' }}">Tindakan</a>
                            </li>
                        </ul>
                    </div>

                    <div id="reviewForm">
                        <input type="hidden" id="activeTabInput" value="{{ $activeTab }}">

                        <div class="tab-content mt-3" id="pengesahanGATabContent">
                            <div class="tab-pane fade {{ $activeTab === 'pemohon' ? 'show active' : '' }}" id="pemohon"
                                role="tabpanel" aria-labelledby="pemohon-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel"
                                role="tabpanel" aria-labelledby="vesel-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'permohonan' ? 'show active' : '' }}"
                                id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen"
                                role="tabpanel" aria-labelledby="dokumen-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'kesalahan' ? 'show active' : '' }}" id="kesalahan"
                                role="tabpanel" aria-labelledby="kesalahan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'lpi' ? 'show active' : '' }}" id="lpi"
                                role="tabpanel" aria-labelledby="lpi-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'laporanKejuruteraan' ? 'show active' : '' }}"
                                id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'status' ? 'show active' : '' }}" id="status"
                                role="tabpanel" aria-labelledby="status-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'tindakan' ? 'show active' : '' }}" id="tindakan"
                                role="tabpanel" aria-labelledby="tindakan-tab">
                                <div class="card-body">
                                    @php
                                        $currentReviewFlag = old('review_status', optional($log)->review_flag);
                                        $currentRemarks = old('ulasan', optional($log)->remarks);
                                    @endphp
                                    <form id="semakanForm" method="POST"
                                        action="{{ route('special-vessel-application-new.semakan-ulasan-kpp.submit') }}">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $application->id }}">
                                        <input type="hidden" name="active_tab" id="activeTabInputTindakan"
                                            value="{{ $activeTab }}">
                                        <div class="mb-3 mt-3">
                                            <label class="form-label fw-bold">Semakan</label>
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input
                                                        class="form-check-input @error('review_status') is-invalid @enderror"
                                                        type="radio" name="review_status" id="review_approved" value="1" {{ (string) $currentReviewFlag === '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="review_approved">
                                                        Lengkap
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input
                                                        class="form-check-input @error('review_status') is-invalid @enderror"
                                                        type="radio" name="review_status" id="review_rejected" value="0" {{ (string) $currentReviewFlag === '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="review_rejected">
                                                        Tidak Lengkap
                                                    </label>
                                                </div>
                                            </div>
                                            @error('review_status')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                            <textarea class="form-control @error('ulasan') is-invalid @enderror" id="ulasan"
                                                name="ulasan" rows="4" maxlength="255"
                                                placeholder="Sila berikan ulasan">{{ $currentRemarks }}</textarea>
                                            @error('ulasan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-success">
                                                Hantar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 px-3 pb-4">
                            <button type="button" class="btn btn-secondary" id="prevTabButton">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </button>
                            <button type="button" class="btn btn-primary" id="nextTabButton">
                                Seterusnya <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewModalLabel">Lihat Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="imagePreviewModalImg" src="" alt="Gambar" class="img-fluid" style="max-height: 70vh;">
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabLinks = Array.from(document.querySelectorAll('#reviewTabs .nav-link'));
            const tabIds = tabLinks.map(link => link.getAttribute('href').replace('#', ''));
            const activeTabInput = document.getElementById('activeTabInput');
            const activeTabInputTindakan = document.getElementById('activeTabInputTindakan');
            const prevButton = document.getElementById('prevTabButton');
            const nextButton = document.getElementById('nextTabButton');

            function updateActiveTab(tabId) {
                if (activeTabInput) {
                    activeTabInput.value = tabId;
                }
                if (activeTabInputTindakan) {
                    activeTabInputTindakan.value = tabId;
                }
                const index = tabIds.indexOf(tabId);

                if (prevButton) {
                    prevButton.disabled = index <= 0;
                }

                if (nextButton) {
                    if (index >= tabIds.length - 1) {
                        nextButton.classList.add('d-none');
                    } else {
                        nextButton.classList.remove('d-none');
                    }
                }
            }

            function showTab(tabId) {
                const targetLink = tabLinks.find(link => link.getAttribute('href') === `#${tabId}`);
                if (targetLink) {
                    const tab = new bootstrap.Tab(targetLink);
                    tab.show();
                }
            }

            tabLinks.forEach(link => {
                link.addEventListener('shown.bs.tab', function (event) {
                    const newTabId = event.target.getAttribute('href').replace('#', '');
                    updateActiveTab(newTabId);
                });
            });

            if (prevButton) {
                prevButton.addEventListener('click', function () {
                    const currentId = (activeTabInput && activeTabInput.value) || tabIds[0];
                    const currentIndex = tabIds.indexOf(currentId);
                    if (currentIndex > 0) {
                        showTab(tabIds[currentIndex - 1]);
                    }
                });
            }

            if (nextButton) {
                nextButton.addEventListener('click', function () {
                    const currentId = (activeTabInput && activeTabInput.value) || tabIds[0];
                    const currentIndex = tabIds.indexOf(currentId);
                    if (currentIndex < tabIds.length - 1) {
                        showTab(tabIds[currentIndex + 1]);
                    }
                });
            }

            let initialTab = (activeTabInput && activeTabInput.value) || tabIds[0];
            const hasErrors = @json($errors->has('review_status') || $errors->has('ulasan'));
            if (hasErrors) {
                initialTab = 'tindakan';
            }
            if (!tabIds.includes(initialTab)) {
                initialTab = tabIds[0];
            }

            showTab(initialTab);
            updateActiveTab(initialTab);
        });

        function showImageModal(imageUrl) {
            const modalImg = document.getElementById('imagePreviewModalImg');
            if (modalImg) {
                modalImg.src = imageUrl;
            }
            const modalElement = document.getElementById('imagePreviewModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        }
    </script>
@endpush