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
                            <h3 class="mb-0">Semakan &amp; Sokongan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KCSPT(N)</small>
                        </div>
                    </div>

                    <div class="col-md-6"></div>
                </div>

                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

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
                        action="{{ route('special-vessel-application-new.semakan-ulasan-kcspt.submit', $application->id) }}"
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
                                    <div class="mb-3 mt-3">
                                        <label class="form-label fw-bold">Semakan</label>
                                        <div class="mt-2">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="review_status"
                                                    id="review_approved" value="1" {{ old('review_flag', $newlog->review_flag ?? '') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="review_approved">
                                                    Lengkap
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="review_status"
                                                    id="review_rejected" value="0" {{ old('review_flag', $newlog->review_flag ?? '') == '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="review_rejected">
                                                    Tidak Lengkap
                                                </label>
                                            </div>
                                        </div>
                                        @error('review_status')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @php
                                        $isReviewComplete = old('review_flag', $newlog->review_flag ?? '') == '1';
                                    @endphp
                                    <div class="mb-3 mt-3 {{ $isReviewComplete ? '' : 'd-none' }}" id="supportSection">
                                        <label class="form-label fw-bold">Sokongan</label>
                                        <div class="mt-2">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="support_status"
                                                    id="support_approved" value="1" {{ old('support_flag', $newlog->support_flag ?? '') == '1' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="support_approved">
                                                    Sokong
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="support_status"
                                                    id="support_rejected" value="0" {{ old('support_flag', $newlog->support_flag ?? '') == '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="support_rejected">
                                                    Tidak Sokong
                                                </label>
                                            </div>
                                        </div>
                                        @error('support_status')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3" id="ulasanDiv">
                                        <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                        <textarea class="form-control" id="ulasan" name="remarks" rows="4"
                                            placeholder="Sila berikan ulasan">{{ old('remarks', $newlog->remarks ?? '') }}</textarea>
                                        @error('remarks')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    @php
                                        $currentSequence = (string) ($application->sequence_no ?? '');
                                    @endphp

                                    @if($currentSequence === '137' && !empty($negativeFeedbackLog?->remarks))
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
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function submitFinal() {
            const form = document.getElementById('laporanForm');
            if (!form) {
                return;
            }
            form.action = "{{ route('special-vessel-application-new.semakan-ulasan-kcspt.submit', $application->id) }}";
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATab .nav-link'));
            const prevButton = document.getElementById('btnPrevTab');
            const nextButton = document.getElementById('btnNextTab');
            const submitButton = document.getElementById('btnSubmitFinal');
            const activeTabInput = document.getElementById('activeTabInput');
            const supportSection = document.getElementById('supportSection');
            const supportInputs = supportSection ? Array.from(supportSection.querySelectorAll('input[name="support_status"]')) : [];
            const reviewRadios = Array.from(document.querySelectorAll('input[name="review_status"]'));

            function updateSupportSection() {
                if (!supportSection) {
                    return;
                }

                const selectedReview = reviewRadios.find(radio => radio.checked);
                const shouldShowSupport = selectedReview ? selectedReview.value === '1' : false;

                supportSection.classList.toggle('d-none', !shouldShowSupport);

                supportInputs.forEach(input => {
                    input.disabled = !shouldShowSupport;

                    if (!shouldShowSupport) {
                        input.checked = false;
                    }
                });
            }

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
                    prevButton.classList.toggle('d-none', activeIndex <= 0);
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

            reviewRadios.forEach(radio => {
                radio.addEventListener('change', updateSupportSection);
            });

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
            updateSupportSection();
        });
    </script>
@endpush