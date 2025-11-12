@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: #ffffff !important;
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
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FA(N)</small>
                        </div>
                    </div>

                    <div class="col-md-6"></div>
                </div>

                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                <!-- Laporan Card -->
                <div class="card card-primary mb-4">
                    <div class="card-header bg-primary pb-0">
                        <ul class="nav nav-tabs" id="pengesahanGATab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                    aria-controls="pemohon" aria-selected="false">Pemohon</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                                    aria-controls="vesel" aria-selected="false">Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                    aria-controls="permohonan" aria-selected="false">Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                    aria-controls="dokumen" aria-selected="true">Dokumen</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                                    aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab"
                                    aria-controls="lpi" aria-selected="false">Laporan LPI</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab"
                                    href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan"
                                    aria-selected="false">Laporan Kejuruteraan</a>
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
                    </div>

                    <form id="laporanForm" method="POST"
                        action="{{ route('special-vessel-application-new.semakan-ulasan-fa.submit', $application->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="active_tab" id="activeTabInput"
                            value="{{ old('active_tab', 'dokumen') }}">

                        <div class="tab-content mt-3" id="pengesahanGATabContent">
                            <div class="tab-pane fade" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade show active" id="dokumen" role="tabpanel"
                                aria-labelledby="dokumen-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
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

                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.tindakan.skrin_sokongan_ulasan131')

                                    @php
                                        $currentSequence = (string) ($application->sequence_no ?? '');
                                    @endphp

                                    @if ($currentSequence === '136' && !empty($negativeFeedbackLog?->remarks))
                                        <div class="alert alert-warning mt-4" role="alert">
                                            <h6 class="alert-heading mb-2">Ulasan Semakan &amp; Sokongan</h6>
                                            <p class="mb-0">{{ $negativeFeedbackLog->remarks }}</p>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-dark d-none" id="btnPrevTab">
                                    <i class="fa fa-arrow-left me-1"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-light" id="btnNextTab">
                                    Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                </button>
                                <button type="button" class="btn btn-primary d-none" id="btnSubmitFinal">
                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- File Preview Modal -->
                <div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body" id="filePreviewModalBody"
                                style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
                        </div>
                    </div>
                </div>
@endsection
            @push('styles')
                <style>
                    .applicant-info-item {
                        margin-bottom: 15px;
                    }

                    .info-label {
                        font-weight: 600;
                        color: #495057;
                        margin-bottom: 5px;
                    }

                    .info-value {
                        color: #212529;
                        margin-bottom: 0;
                    }
                </style>
            @endpush
            @push('scripts')
                <script>
                    function submitFinal() {
                        const form = document.getElementById('laporanForm');
                        console.error('Hantar button clicked on Semakan & Sokongan page.');
                        form.action = "{{ route('special-vessel-application-new.semakan-ulasan-fa.submit', $application->id) }}";
                        form.submit();
                    }

                    // Tab navigation helpers
                    document.addEventListener('DOMContentLoaded', function () {
                        const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATab .nav-link'));
                        const prevButton = document.getElementById('btnPrevTab');
                        const nextButton = document.getElementById('btnNextTab');
                        const submitButton = document.getElementById('btnSubmitFinal');
                        const activeTabInput = document.getElementById('activeTabInput');

                        function getActiveIndex() {
                            return tabLinks.findIndex(link => link.classList.contains('active'));
                        }

                        function showTabByIndex(index) {
                            if (index < 0 || index >= tabLinks.length) {
                                return;
                            }
                            const tab = bootstrap.Tab.getOrCreateInstance(tabLinks[index]);
                            tab.show();
                        }

                        function updateTabState(index) {
                            const activeIndex = typeof index === 'number' && index >= 0 ? index : getActiveIndex();

                            if (activeTabInput && activeIndex >= 0) {
                                const activeLink = tabLinks[activeIndex];
                                if (activeLink) {
                                    const href = activeLink.getAttribute('href') || '';
                                    activeTabInput.value = href.startsWith('#') ? href.substring(1) : href;
                                }
                            }

                            if (prevButton) {
                                if (activeIndex <= 0) {
                                    prevButton.classList.add('d-none');
                                } else {
                                    prevButton.classList.remove('d-none');
                                }
                            }

                            const isLastTab = activeIndex === tabLinks.length - 1;

                            if (nextButton) {
                                nextButton.classList.toggle('d-none', isLastTab);
                            }

                            if (submitButton) {
                                submitButton.classList.toggle('d-none', !isLastTab);
                            }
                        }

                        if (prevButton) {
                            prevButton.addEventListener('click', function () {
                                const currentIndex = getActiveIndex();
                                showTabByIndex(currentIndex - 1);
                            });
                        }

                        if (nextButton) {
                            nextButton.addEventListener('click', function () {
                                const currentIndex = getActiveIndex();
                                showTabByIndex(currentIndex + 1);
                            });
                        }

                        if (submitButton) {
                            submitButton.addEventListener('click', function () {
                                submitFinal();
                            });
                        }

                        const tabsContainer = document.getElementById('pengesahanGATab');
                        if (tabsContainer) {
                            tabsContainer.addEventListener('shown.bs.tab', function (event) {
                                const newIndex = tabLinks.indexOf(event.target);
                                updateTabState(newIndex);
                            });
                        }

                        const initialTab = activeTabInput ? activeTabInput.value : null;
                        if (initialTab) {
                            const initialLink = tabLinks.find(link => link.getAttribute('href') === `#${initialTab}`);
                            if (initialLink) {
                                bootstrap.Tab.getOrCreateInstance(initialLink).show();
                            }
                        }

                        updateTabState();
                    });

                    // File preview modal logic
                    const filePreviewModal = document.getElementById('filePreviewModal');
                    const filePreviewModalBody = document.getElementById('filePreviewModalBody');

                    filePreviewModal.addEventListener('show.bs.modal', function (event) {
                        const button = event.relatedTarget;
                        const url = button.getAttribute('data-url');
                        const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                        let content = '';

                        if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                            content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
                        } else if (ext === 'pdf') {
                            content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                        } else {
                            content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
                        }
                        filePreviewModalBody.innerHTML = content;
                    });

                    filePreviewModal.addEventListener('hidden.bs.modal', function () {
                        filePreviewModalBody.innerHTML = '';
                    });
                </script>
            @endpush