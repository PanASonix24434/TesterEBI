{{-- @extends('layouts.app')

@push('styles')
<style type="text/css">
    .form-label {
        font-weight: 600;
    }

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

    .bil-number {
        font-weight: 600;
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
                                                <h3 class="mb-0">Semakan Minit Mesyuarat Kick-off Projek Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                                                <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KC(N)</small>
                                            </div>
                                        </div>
                                    </div>

                                    @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                    <div class="card card-primary">
                                        <div class="card-header bg-primary pb-0">
                                            <ul class="nav nav-tabs" id="semakanKickoffTab" role="tablist">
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

                                        <div class="tab-content mt-3" id="semakanKickoffTabContent">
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

                                            <div class="tab-pane fade show active" id="dokumen" role="tabpanel"
                                                aria-labelledby="dokumen-tab">
                                                <div class="card-body">
                                                    <div class="alert alert-info" role="alert">
                                                        Tiada dokumen khusus untuk dipaparkan. Sila teruskan ke tab Tindakan
                                                        untuk semakan minit mesyuarat.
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
                                                {{-- <div class="card-body"> --}}
                                                    @include('app.application.PP_PPV_08_A.partials.minit_mesyuarat_readonly', ['minuteMeeting' => $minuteMeeting ?? null])

                                                    <form
                                                        action="{{ route('special-vessel-application-new.semakan-ulasan.submit', ['id' => $application->id]) }}"
                                                        method="POST" id="semakan_form" class="mt-4">
                                                        @csrf
                                                        <input type="hidden" name="uuid"
                                                            value="{{ $kickoff->uuid ?? $application->uuid }}">
                                                        <input type="hidden" name="minute_meeting_id"
                                                            value="{{ $minuteMeeting->id ?? '' }}">
                                                        <input type="hidden" name="action_type" id="action_type" value="">

                                                        <div class="card d-none" id="semakan_ulasan_card">
                                                            <div class="card-header bg-primary text-white">
                                                                <h5 class="mb-0 text-white">Semakan &amp; Ulasan</h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="form-group">
                                                                    <label class="form-label">Status Semakan</label>
                                                                    <div class="row mt-2">
                                                                        <div class="col-md-6">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio"
                                                                                    name="review_status" id="status_lengkap"
                                                                                    value="1" {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }}>
                                                                                <label class="form-check-label"
                                                                                    for="status_lengkap">
                                                                                    Lengkap
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio"
                                                                                    name="review_status"
                                                                                    id="status_tidak_lengkap" value="0" {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }}>
                                                                                <label class="form-check-label"
                                                                                    for="status_tidak_lengkap">
                                                                                    Tidak Lengkap
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="form-group" id="ulasan_group"
                                                                    style="display: none;">
                                                                    <label for="semakan_remarks"
                                                                        class="form-label">Ulasan</label>
                                                                    <textarea class="form-control" id="semakan_remarks"
                                                                        name="ulasan" rows="4"
                                                                        placeholder="Masukkan ulasan semakan...">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                                                </div>

                                                                <div class="d-flex flex-column gap-2 mt-4">
                                                                    @if (session('error'))
                                                                        <div class="alert alert-danger mb-0">
                                                                            {{ session('error') }}</div>
                                                                    @endif

                                                                    @if ($errors->any())
                                                                        <div class="alert alert-danger mb-0">
                                                                            <ul class="mb-0">
                                                                                @foreach ($errors->all() as $error)
                                                                                    <li>{{ $error }}</li>
                                                                                @endforeach
                                                                            </ul>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>

                                                <div class="card-footer bg-white">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" id="btnPrevTab"
                                                            class="btn btn-outline-secondary">
                                                            Kembali
                                                        </button>
                                                        <button type="button" id="btnNextTab" class="btn btn-primary">
                                                            Seterusnya
                                                        </button>
                                                        <button type="button" id="btnSubmitSemakan"
                                                            class="btn btn-primary d-none" onclick="submitSemakan()">
                                                            Hantar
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
                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        checkStatusAndShowUlasan();

                                        const statusLengkap = document.getElementById('status_lengkap');
                                        const statusTidakLengkap = document.getElementById('status_tidak_lengkap');

                                        if (statusLengkap) {
                                            statusLengkap.addEventListener('change', checkStatusAndShowUlasan);
                                        }

                                        if (statusTidakLengkap) {
                                            statusTidakLengkap.addEventListener('change', checkStatusAndShowUlasan);
                                        }

                                        const tabLinks = Array.from(document.querySelectorAll('#semakanKickoffTab .nav-link'));
                                        const prevTabButton = document.getElementById('btnPrevTab');
                                        const nextTabButton = document.getElementById('btnNextTab');
                                        const submitButton = document.getElementById('btnSubmitSemakan');

                                        const getActiveTabIndex = () => tabLinks.findIndex(link => link.classList.contains('active'));

                                        const semakanUlasanCard = document.getElementById('semakan_ulasan_card');

                                        const updateTabNavigationButtons = () => {
                                            const activeIndex = getActiveTabIndex();
                                            const normalizedIndex = activeIndex === -1 ? 0 : activeIndex;
                                            const lastIndex = tabLinks.length - 1;
                                            const activeLink = tabLinks[normalizedIndex];
                                            const isTindakanTab = !!(activeLink && activeLink.id === 'tindakan-tab');

                                            if (semakanUlasanCard) {
                                                semakanUlasanCard.classList.toggle('d-none', !isTindakanTab);
                                            }

                                            if (prevTabButton) {
                                                prevTabButton.disabled = normalizedIndex <= 0;
                                            }

                                            if (nextTabButton) {
                                                nextTabButton.disabled = normalizedIndex >= lastIndex;
                                                nextTabButton.classList.toggle('d-none', isTindakanTab);
                                            }

                                            if (submitButton) {
                                                submitButton.classList.toggle('d-none', !isTindakanTab);
                                            }
                                        };

                                        const showTabByIndex = (index) => {
                                            const target = tabLinks[index];
                                            if (target) {
                                                if (typeof bootstrap !== 'undefined' && bootstrap.Tab) {
                                                    new bootstrap.Tab(target).show();
                                                } else {
                                                    target.click();
                                                }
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

                                        tabLinks.forEach(link => {
                                            link.addEventListener('shown.bs.tab', updateTabNavigationButtons);
                                            link.addEventListener('hidden.bs.tab', updateTabNavigationButtons);
                                        });

                                        updateTabNavigationButtons();
                                    });

                                    function checkStatusAndShowUlasan() {
                                        const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
                                        const ulasanGroup = document.getElementById('ulasan_group');
                                        const ulasanField = document.getElementById('semakan_remarks');

                                        if (!ulasanGroup) {
                                            return;
                                        }

                                        if (statusTidakLengkap && statusTidakLengkap.checked) {
                                            ulasanGroup.style.display = 'block';
                                            if (ulasanField) {
                                                ulasanField.required = true;
                                            }
                                        } else {
                                            ulasanGroup.style.display = 'none';
                                            if (ulasanField) {
                                                ulasanField.required = false;
                                            }
                                        }
                                    }

                                    function saveAsDraft() {
                                        document.getElementById('action_type').value = 'draft';
                                        document.getElementById('semakan_form').action = "{{ route('special-vessel-application-new.semakan-ulasan.save', $application->id) }}";
                                        document.getElementById('semakan_form').submit();
                                    }

                                    function submitSemakan() {
                                        const statusLengkap = document.getElementById('status_lengkap');
                                        const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
                                        const ulasanField = document.getElementById('semakan_remarks');

                                        const isLengkapChecked = !!(statusLengkap && statusLengkap.checked);
                                        const isTidakLengkapChecked = !!(statusTidakLengkap && statusTidakLengkap.checked);

                                        if (!isLengkapChecked && !isTidakLengkapChecked) {
                                            alert('Sila pilih status semakan');
                                            return;
                                        }

                                        if (isTidakLengkapChecked && ulasanField && !ulasanField.value.trim()) {
                                            alert('Sila masukkan ulasan semakan');
                                            ulasanField.focus();
                                            return;
                                        }

                                        document.getElementById('action_type').value = 'submit';
                                        document.getElementById('semakan_form').action = "{{ route('special-vessel-application-new.semakan-ulasan.submit', $application->id) }}";
                                        document.getElementById('semakan_form').submit();
                                    }
                                </script>
                            @endpush





                            {{-- backup code tindakan render UI
                            <div class="card-body">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0">Maklumat Pendahuluan</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="meeting_title">Tajuk Mesyuarat</label>
                                            <input type="text" class="form-control" id="meeting_title"
                                                value="{{ $minuteMeeting->meeting_title ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_date">Tarikh</label>
                                            <input type="text" class="form-control" id="meeting_date"
                                                value="{{ $minuteMeeting->meeting_date ? \Carbon\Carbon::parse($minuteMeeting->meeting_date)->format('d/m/Y') : '-' }}"
                                                readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_time">Masa</label>
                                            <input type="text" class="form-control" id="meeting_time"
                                                value="{{ $minuteMeeting->meeting_time ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_location">Tempat</label>
                                            <input type="text" class="form-control" id="meeting_location"
                                                value="{{ $minuteMeeting->meeting_location ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="chairperson_name">Pengerusi</label>
                                            <input type="text" class="form-control" id="chairperson_name"
                                                value="{{ $minuteMeeting->chairperson_name ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="secretary_name">Pencatit Minit</label>
                                            <input type="text" class="form-control" id="secretary_name"
                                                value="{{ $minuteMeeting->secretary_name ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="reference_number">No. Rujukan Minit</label>
                                            <input type="text" class="form-control" id="reference_number"
                                                value="{{ $minuteMeeting->reference_number ?? '-' }}" readonly>
                                        </div>

                                        <div class="form-group">
                                            <label for="attendance">Kehadiran</label>
                                            <textarea class="form-control" id="attendance" rows="3"
                                                readonly>{{ $minuteMeeting->attendance ?? '-' }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="absentees">Tidak Hadir dengan Maaf</label>
                                            <textarea class="form-control" id="absentees" rows="3"
                                                readonly>{{ $minuteMeeting->absentees ?? '-' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
                                    </div>
                                    <div class="card-body">
                                        @if($minuteMeeting->messages && $minuteMeeting->messages->count() > 0)
                                        @foreach($minuteMeeting->messages as $index => $message)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">1.{{ $index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $message->issue ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $message->action ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">1.1</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        <h4 class="mb-0 text-white">2.0 Perbincangan</h4>
                                    </div>
                                    <div class="card-body">
                                        @if($minuteMeeting->discussions && $minuteMeeting->discussions->count() > 0)
                                        @foreach($minuteMeeting->discussions as $index => $discussion)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">2.{{ $index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $discussion->issue ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $discussion->action ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">2.1</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0">3.0 Hal-Hal Lain</h4>
                                    </div>
                                    <div class="card-body">
                                        @if($minuteMeeting->otherMatters && $minuteMeeting->otherMatters->count() > 0)
                                        @foreach($minuteMeeting->otherMatters as $index => $otherMatter)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">3.{{ $index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $otherMatter->issue ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    value="{{ $otherMatter->action ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">3.1</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0">4.0 Penutup</h4>
                                    </div>
                                    <div class="card-body">
                                        @if($minuteMeeting->postponements && $minuteMeeting->postponements->count() > 0)
                                        @foreach($minuteMeeting->postponements as $index => $postponement)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">4.{{ $index + 1 }}</span>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control"
                                                    value="{{ $postponement->issue ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endforeach
                                        @else
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">4.1</span>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control" value="Tiada data" readonly>
                                            </div>
                                            <div class="col-md-3"></div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h4 class="mb-0">Semakan</h4>
                                    </div>
                                    <div class="card-body">
                                        <form
                                            action="{{ route('special-vessel-application-new.semakan-ulasan.submit', ['id' => $application->id]) }}"
                                            method="POST" id="semakan_form">
                                            @csrf
                                            <input type="hidden" name="uuid"
                                                value="{{ $kickoff->uuid ?? $application->uuid }}">
                                            <input type="hidden" name="minute_meeting_id"
                                                value="{{ $minuteMeeting->id ?? '' }}">
                                            <input type="hidden" name="action_type" id="action_type" value="">

                                            <div class="form-group">
                                                <label class="form-label">Status Semakan</label>
                                                <div class="row mt-2">
                                                    <div class="col-md-6">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="review_status" id="status_lengkap" value="1" {{
                                                                old('review_status', $log->review_flag ?? '') == '1' ?
                                                            'checked' : '' }}>
                                                            <label class="form-check-label" for="status_lengkap">
                                                                Lengkap
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="review_status" id="status_tidak_lengkap" value="0"
                                                                {{ old('review_status', $log->review_flag ?? '') == '0'
                                                            ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="status_tidak_lengkap">
                                                                Tidak Lengkap
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="form-group" id="ulasan_group" style="display: none;">
                                                <label for="semakan_remarks" class="form-label">Ulasan</label>
                                                <textarea class="form-control" id="semakan_remarks" name="ulasan"
                                                    rows="4"
                                                    placeholder="Masukkan ulasan semakan...">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                            </div>


                                            <div class="d-flex flex-column align-items-end gap-2 mt-4">
                                                @if (session('error'))
                                                <div class="alert alert-danger w-100">{{ session('error') }}</div>
                                                @endif

                                                @if ($errors->any())
                                                <div class="alert alert-danger w-100">
                                                    <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}