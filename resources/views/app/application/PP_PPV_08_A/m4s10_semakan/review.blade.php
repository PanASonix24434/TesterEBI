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
                            <h3 class="mb-0">Semakan & Sokongan Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                            <small>Semakan & Sokongan Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - PK(SPT) </small>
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

                    <form id="reviewForm" method="POST"
                        action="{{ route('special-vessel-application-new.semakan-ulasan-pkspt.submit', $application->id) }}"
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
                                    @php
                                        $existingReviewFlag = old('decision_review_flag');
                                        if ($existingReviewFlag === null && isset($newlog) && $newlog?->review_flag !== null) {
                                            $existingReviewFlag = (string) (int) $newlog->review_flag;
                                        }

                                        $existingDecisionFlag = old('decision_flag');
                                        if ($existingDecisionFlag === null && isset($newlog) && $newlog?->decision_flag !== null) {
                                            $existingDecisionFlag = (string) (int) $newlog->decision_flag;
                                        }
                                    @endphp

                                    <div class="mb-3 mt-3">
                                        <h5 class="fw-bold mb-0">Tindakan: Keputusan</h5>
                                        <small class="text-muted">
                                            Pilih hasil semakan dan nyatakan ulasan. Keputusan hanya diperlukan jika semakan
                                            adalah lengkap.
                                        </small>
                                        <hr class="mb-3">

                                        <div class="mb-3 pl-0">
                                            <label class="fw-bold mb-0">Semakan <span
                                                    class="text-danger">*</span></label><br>
                                            <small class="text-muted">Sila pilih status semakan untuk permohonan ini</small>
                                        </div>

                                        <div class="d-flex mb-4 gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="decision_review_flag"
                                                    id="semakanLengkap_keputusan" value="1" {{ (string) $existingReviewFlag === '1' ? 'checked' : '' }} required>
                                                <label class="form-check-label"
                                                    for="semakanLengkap_keputusan">Lengkap</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="decision_review_flag"
                                                    id="semakanTidakLengkap_keputusan" value="0" {{ (string) $existingReviewFlag === '0' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="semakanTidakLengkap_keputusan">Tidak
                                                    Lengkap</label>
                                            </div>
                                        </div>
                                        @error('decision_review_flag')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror

                                        <div id="keputusanSection" style="display: none;">
                                            <div class="mb-3 pl-0">
                                                <label class="fw-bold mb-0">Keputusan <span
                                                        class="text-danger">*</span></label><br>
                                                <small class="text-muted">Sila pilih keputusan untuk permohonan ini</small>
                                            </div>

                                            <div class="d-flex mb-4 gap-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="decision_flag"
                                                        id="keputusan_lulus" value="1" {{ (string) $existingDecisionFlag === '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="keputusan_lulus">Lulus</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="decision_flag"
                                                        id="keputusan_tidak" value="0" {{ (string) $existingDecisionFlag === '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="keputusan_tidak">Tidak
                                                        Lulus</label>
                                                </div>
                                            </div>
                                            @error('decision_flag')
                                                <div class="text-danger small mt-2">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="remarks" class="form-label fw-bold">Ulasan</label>
                                        <textarea class="form-control" id="remarks" name="remarks" rows="4"
                                            placeholder="Sila berikan ulasan">{{ old('remarks', $newlog->remarks ?? '') }}</textarea>
                                        @error('remarks')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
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
            const form = document.getElementById('reviewForm');
            if (!form) {
                return;
            }
            form.action = "{{ route('special-vessel-application-new.semakan-ulasan-pkspt.submit', $application->id) }}";
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATab .nav-link'));
            const prevButton = document.getElementById('btnPrevTab');
            const nextButton = document.getElementById('btnNextTab');
            const submitButton = document.getElementById('btnSubmitFinal');
            const activeTabInput = document.getElementById('activeTabInput');
            const reviewRadios = document.querySelectorAll('input[name="decision_review_flag"]');
            const decisionSection = document.getElementById('keputusanSection');
            const decisionRadios = document.querySelectorAll('input[name="decision_flag"]');

            function toggleDecisionSection() {
                if (!decisionSection) {
                    return;
                }

                const selectedReview = document.querySelector('input[name="decision_review_flag"]:checked');
                const shouldShowDecision = selectedReview && selectedReview.value === '1';

                decisionSection.style.display = shouldShowDecision ? '' : 'none';

                decisionRadios.forEach((radio) => {
                    radio.required = shouldShowDecision;
                    if (!shouldShowDecision) {
                        radio.checked = false;
                    }
                });
            }

            reviewRadios.forEach((radio) => {
                radio.addEventListener('change', toggleDecisionSection);
            });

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

            toggleDecisionSection();
            updateTabState();
        });
    </script>
@endpush