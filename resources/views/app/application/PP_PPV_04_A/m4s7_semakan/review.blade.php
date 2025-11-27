@extends('layouts.app')

@push('styles')
<style type="text/css">
    .nav-link { border-bottom: none !important; }
    .nav.nav-tabs { border-bottom: none !important; }
    .nav-link.active { background-color: #ffffff !important; }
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
                        <h3 class="mb-0">Semakan &amp; Sokongan</h3>
                        <small>Semakan &amp; Sokongan - PPN / JPLS</small>
                    </div>
                </div>

                <div class="col-md-6"></div>
            </div>

            @include('app.application.PP_PPV_04_A.partials.basicInfo', [])

            <div class="card card-primary mb-4">
                <div class="card-header bg-primary pb-0">
                    <ul class="nav nav-tabs" id="pengesahanGATab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon" aria-selected="false">Pemohon</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel" aria-selected="false">Vesel</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan" aria-selected="false">Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="true">Dokumen</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</a>
                        </li>
                    </ul>
                </div>

                <form id="laporanForm" method="POST" action="{{ route('permohonan-vesel.semakan-ulasan-kcspt.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="active_tab" id="activeTabInput" value="{{ old('active_tab', 'dokumen') }}">

                    <div class="tab-content mt-3" id="pengesahanGATabContent">
                        <div class="tab-pane fade" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.pemilik.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.vesel.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.permohonan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade show active" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.dokumen.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.rekodKesalahan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.rekodLPI.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.rekodGA.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div class="card-body">
                                @include('app.application.PP_PPV_04_A.partials.tab.statusPermohonan.skrin_1')
                            </div>
                        </div>

                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <div class="card-body">
                                <div class="mb-3 mt-3">
                                    <label class="form-label fw-bold">Semakan</label>
                                    <div class="mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="review_approved" value="1" {{ old('review_flag', $newlog->review_flag ?? '') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="review_approved">
                                                Lengkap
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="review_rejected" value="0" {{ old('review_flag', $newlog->review_flag ?? '') == '0' ? 'checked' : '' }}>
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
                                            <input class="form-check-input" type="radio" name="support_status" id="support_approved" value="1" {{ old('support_flag', $newlog->support_flag ?? '') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="support_approved">
                                                Sokong
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="support_status" id="support_rejected" value="0" {{ old('support_flag', $newlog->support_flag ?? '') == '0' ? 'checked' : '' }}>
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
                                    <textarea class="form-control" id="ulasan" name="remarks" rows="4" placeholder="Sila berikan ulasan">{{ old('remarks', $newlog->remarks ?? '') }}</textarea>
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
        form.action = "{{ route('permohonan-vesel.semakan-ulasan-kcspt.submit', $application->id) }}";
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

    /* Remove the pointer cursor on hover */
    .nav-tabs .nav-link:not(.active) {
        pointer-events: none;
        /* Disable any mouse interaction */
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
                        <h3 class="mb-0">Semakan & Sokongan</h3>
                        <small>Semakan & Sokongan - PPN JPLS(N)</small>
                    </div>
                </div>
                <!-- <div class="col-md-3 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="#">Permohonan Pendaftaran Vesel</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Permohonan</li>
                        </ol>
                    </nav>
                </div> -->
            </div>

            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Maklumat Umum</h4>
                </div>

                <div class="card-body">

                    <div class="form-row">
                        <!-- Nombor Kelulusan Perolehan -->
                        <div class="form-group">
                            <label for="nombor_kelulusan" class="form-label fw-bold">Nombor Kelulusan
                                Perolehan</label>
                            <input type="text" class="form-control" id="nombor_kelulusan" name="nombor_kelulusan"
                                value="Nombor Kelulusan Perolehan" readonly>
                        </div>

                        <!-- Nombor Pendaftaran Vesel -->
                        <div class="form-group">
                            <label for="no_pendaftaranvesel" class="form-label">Nombor Pendaftaran Vesel</label>
                            <input type="text" class="form-control" id="no_pendaftaranvesel" name="no_pendaftaranvesel"
                                value="Nombor Pendaftaran Vesel" readonly>
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Nama Pemilik Vesel -->
                        <div class="form-group">
                            <label for="pemilik_vesel" class="form-label fw-bold">Nama Pemilik Vesel</label>
                            <input type="text" class="form-control" id="pemilik_vesel" name="pemilik_vesel"
                                value="Nama Pemilik Vesel" readonly>
                        </div>

                        <!-- Jenis Permohonan -->
                        <div class="form-group">
                            <label for="jenis_permohonan" class="form-label">Jenis Permohonan</label>
                            <input type="text" class="form-control" id="jenis_permohonan" name="jenis_permohonan"
                                value="Jenis Permohonan" readonly>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Tab headers -->
            <div class="card card-primary">
                <div class="card-header bg-primary pb-0">

                    <ul class="nav nav-tabs" id="semakansokonganTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <span class="nav-link active" id="semakandokumen-tab" data-bs-target="#semakandokumen"
                                type="button" aria-controls="semakandokumen" aria-selected="true">
                                Semakan Dokumen
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="status-tab" data-bs-target="#status" type="button"
                                aria-controls="status" aria-selected="false">
                                Status
                            </span>
                        </li>
                        <li class="nav-item" role="presentation">
                            <span class="nav-link" id="tindakan-tab" data-bs-target="#tindakan" type="button"
                                aria-controls="tindakan" aria-selected="false">
                                Tindakan
                            </span>
                        </li>
                    </ul>

                </div>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="semakansokonganTabContent">

                    <!-- 1.Semakan Dokumen Tab-->
                    <div class="tab-pane fade show active" id="semakandokumen" role="tabpanel"
                        aria-labelledby="semakandokumen-tab">

                        <div class="card-body">

                            <div class="form-row">
                                <!-- Laporan 100% Pembinaan Vesel -->
                                <div class="form-group mt-4 ml-2">
                                    <label for="laporan_100" class="form-label">Link Laporan 100% Pembinaan
                                        Vesel</label>
                                    <input type="text" class="form-control" id="laporan_100" name="laporan_100"
                                        readonly>
                                </div>

                                <!-- Laporan HOB -->
                                <div class="form-group mt-4">
                                    <label for="laporan_HOB" class="form-label">Link Laporan <em>Hygiene On Board</em>
                                        (HOB)</label>
                                    <input type="text" class="form-control" id="laporan_HOB" name="laporan_HOB"
                                        readonly>
                                </div>
                            </div>

                            <!-- Button to go to next tab -->
                            <div class="d-flex justify-content-center gap-2 mt-8">
                                <button type="button" class="btn btn-primary" id="seterusnyaBtn1">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>

                        </div>
                    </div>


                    <!-- 2.Status Tab-->
                    <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">

                        <div class="card-body">



                            <!-- Action Button-->
                            <div class="d-flex justify-content-center gap-2 mt-8">
                                <button type="button" class="btn btn-dark" id="kembaliBtn1">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" id="seterusnyaBtn2">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>


                    <!-- 3.Tindakan Tab-->
                    <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">

                           @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Ralat pengesahan input:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('permohonan-vesel.semakan-ulasan-ppn-jpls.submit') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="uuid" value="{{ $mesyuarat100->uuid }}">

                        <div class="card-body">

                            <!-- Semakan Radio Button -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Semakan</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="semakan_ppn_jlps" id="lengkap"
                                        value="Lengkap">
                                    <label class="form-check-label" for="lengkap">Lengkap</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="semakan_ppn_jlps" id="tidakLengkap"
                                        value="Tidak Lengkap">
                                    <label class="form-check-label" for="tidakLengkap">Tidak Lengkap</label>
                                </div>
                            </div>

                             <!-- Sokong Radio Button -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Sokongan</label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sokongan_ppn_jlps" id="sokong"
                                        value="Sokong">
                                    <label class="form-check-label" for="sokong">Sokong</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="sokongan_ppn_jlps" id="tidakSokong"
                                        value="Tidak Sokong">
                                    <label class="form-check-label" for="tidakSokong">Tidak Sokong</label>
                                </div>
                            </div>

                            <!-- Ulasan -->
                            <div class="mb-3">
                                <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                <textarea class="form-control" id="ulasan" name="ulasan_ppn_jlps" rows="4"
                                    placeholder="Sila berikan ulasan"></textarea>
                            </div>

                            <!-- Action Button-->
                            <div class="d-flex justify-content-center gap-2 mt-8">
                                <button type="button" class="btn btn-dark" id="kembaliBtn2">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="submit" class="btn btn-custom">
                                    <i class="fa fa-save"></i> Simpan</button>
                                <button type="submit" class="btn btn-success"> <i class="fa fa-paper-plane"></i>
                                    Hantar</button>
                            </div>
</form>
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
    // Event listener for Seterusnya button to go to Status tab
    document.getElementById('seterusnyaBtn1').addEventListener('click', function() {
        var statusTab = new bootstrap.Tab(document.getElementById('status-tab'));
        statusTab.show(); // Switch to the Status tab
    });

    // Event listener for Kembali button to go back to Semakan Dokumen tab
    document.getElementById('kembaliBtn1').addEventListener('click', function() {
        var semakanDokumenTab = new bootstrap.Tab(document.getElementById('semakandokumen-tab'));
        semakanDokumenTab.show(); // Switch back to Semakan Dokumen tab
    });

    // Event listener for Seterusnya button to go to Tindakan tab
    document.getElementById('seterusnyaBtn2').addEventListener('click', function() {
        var tindakanTab = new bootstrap.Tab(document.getElementById('tindakan-tab'));
        tindakanTab.show(); // Switch to the Tindakan tab
    });

    // Event listener for Kembali button to go back to Status tab
    document.getElementById('kembaliBtn2').addEventListener('click', function() {
        var statusTab = new bootstrap.Tab(document.getElementById('status-tab'));
        statusTab.show(); // Switch back to Status tab
    });
</script>
@endpush --}}
