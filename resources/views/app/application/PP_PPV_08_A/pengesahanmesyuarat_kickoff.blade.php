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

    .btn-custom {
        background-color: #0dac50;
        color: #fff;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .form-control-static {
        padding: 0.375rem 0.75rem;
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .bil-number {
        font-weight: 600;
    }

    .card+.card {
        margin-top: 1rem;
    }

    .card-header.bg-primary {
        display: flex;
        align-items: center;
    }

    .card-header.bg-primary h4,
    .card-header.bg-primary h5 {
        margin: 0;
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
        color: #0d6efd !important;
    }

    .tab-navigation {
        gap: 0.5rem;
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

                            /* Standardized tabs styling (align with other PP_PPV_04_A pages) */
                            .nav-tabs .nav-link:not(.active) {
                                color: white !important;
                                pointer-events: none;
                            }

                            .nav-link {
                                border-bottom: none !important;
                            }

                            .nav.nav-tabs {
                                border-bottom: none !important;
                            }

                            .nav-tabs-2 .nav-link.active {
                                background-color: #f0f0f0 !important;
                                color: #333 !important;
                            }

                            .form-control {
                                border-radius: 5px;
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

                            .download-link {
                                color: #007bff;
                                text-decoration: none;
                            }

                            .download-link:hover {
                                text-decoration: underline;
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
                                                <h3 class="mb-0">Pengesahan Minit Mesyuarat Kick-Off Projek</h3>
                                                <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - PPN/JPLS</small>
                                            </div>
                                        </div>
                                    </div>

                                    @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                    <div class="card card-primary">
                                        <div class="card-header bg-primary pb-0">
                                            <ul class="nav nav-tabs" id="pengesahanKickoffTab" role="tablist">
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

                                        <div class="tab-content mt-3" id="pengesahanKickoffTabContent">
                                            <div class="tab-pane fade" id="pemohon" role="tabpanel"
                                                aria-labelledby="pemohon-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="vesel" role="tabpanel"
                                                aria-labelledby="vesel-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="permohonan" role="tabpanel"
                                                aria-labelledby="permohonan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade show active" id="dokumen" role="tabpanel"
                                                aria-labelledby="dokumen-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="kesalahan" role="tabpanel"
                                                aria-labelledby="kesalahan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                                                aria-labelledby="laporanKejuruteraan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="status" role="tabpanel"
                                                aria-labelledby="status-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                                                    <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                        <button type="button"
                                                            class="btn btn-outline-primary tab-prev">Kembali</button>
                                                        <button type="button"
                                                            class="btn btn-primary tab-next">Seterusnya</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="tindakan" role="tabpanel"
                                                aria-labelledby="tindakan-tab">
                                                <div class="card-body">
                                                    @include('app.application.PP_PPV_08_A.partials.minit_mesyuarat_readonly', ['minuteMeeting' => $minuteMeeting ?? null])

                                                    <form
                                                        action="{{ route('special-vessel-application-new.pengesahan-minit-mesyuarat.submit', ['id' => $application->id]) }}"
                                                        method="POST" id="semakan_form">
                                                        @csrf
                                                        <input type="hidden" name="uuid"
                                                            value="{{ $kickoff->uuid ?? $application->uuid }}">
                                                        <input type="hidden" name="minute_meeting_id"
                                                            value="{{ $minuteMeeting->id ?? '' }}">
                                                        <input type="hidden" name="action_type" id="action_type" value="">

                                                        <div class="card-body">
                                                            <div class="form-group">
                                                                <label class="form-label fw-bold">Status Pengesahan</label>
                                                                <div class="row mt-2">
                                                                    <div class="col-md-4">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="review_status" id="status_sah"
                                                                                value="1" {{ (old('review_status', $log->confirmation_flag ?? '') == '1') ? 'checked' : '' }}>
                                                                            <label class="form-check-label"
                                                                                for="status_sah">
                                                                                Sah
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio"
                                                                                name="review_status"
                                                                                id="status_tidak_lengkap" value="0" {{ (old('review_status', $log->confirmation_flag ?? '') == '0') ? 'checked' : '' }}>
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
                                                                    class="form-label fw-bold">Ulasan</label>
                                                                <textarea class="form-control" id="semakan_remarks"
                                                                    name="ulasan" rows="4"
                                                                    placeholder="Masukkan ulasan semakan...">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                                            </div>

                                                            <input type="hidden" name="checkbox_ppn_jpls" value="1">

                                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                                <button type="button" class="btn btn-secondary"
                                                                    onclick="saveAsDraft()">Simpan</button>
                                                                <button type="button" class="btn btn-primary"
                                                                    onclick="submitSemakan()">Hantar</button>
                                                            </div>

                                                            @if(session('error'))
                                                                <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}
                                                                </div>
                                                            @endif

                                                            @if($errors->any())
                                                                <div class="alert alert-danger mt-3 mb-0">
                                                                    <ul class="mb-0">
                                                                        @foreach($errors->all() as $error)
                                                                            <li>{{ $error }}</li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                                <div class="d-flex justify-content-between mt-4 tab-navigation">
                                                                    <button type="button"
                                                                        class="btn btn-outline-primary tab-prev">Kembali</button>
                                                                    <button type="button"
                                                                        class="btn btn-primary tab-next">Seterusnya</button>
                                                                </div>
                                                            @endif
                                                    </form>


                                                </div>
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
                                            </button> --}}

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
                                const statusSah = document.getElementById('status_sah');
                                const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
                                const ulasanGroup = document.getElementById('ulasan_group');
                                const ulasanField = document.getElementById('semakan_remarks');
                                const tabLinks = Array.from(document.querySelectorAll('#pengesahanKickoffTab .nav-link'));

                                function checkStatusAndShowUlasan() {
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

                                function updateNavigationButtons() {
                                    const activePane = document.querySelector('#pengesahanKickoffTabContent .tab-pane.active');
                                    if (!activePane) {
                                        return;
                                    }

                                    const currentId = activePane.getAttribute('id');
                                    const currentIndex = tabLinks.findIndex(link => link.getAttribute('href') === `#${currentId}`);

                                    const prevButton = activePane.querySelector('.tab-prev');
                                    const nextButton = activePane.querySelector('.tab-next');

                                    if (prevButton) {
                                        prevButton.style.visibility = currentIndex <= 0 ? 'hidden' : 'visible';
                                    }

                                    if (nextButton) {
                                        nextButton.style.visibility = currentIndex >= tabLinks.length - 1 ? 'hidden' : 'visible';
                                    }
                                }

                                function showTabByIndex(targetIndex) {
                                    if (targetIndex < 0 || targetIndex >= tabLinks.length) {
                                        return;
                                    }

                                    const targetLink = tabLinks[targetIndex];
                                    if (targetLink) {
                                        const tab = new bootstrap.Tab(targetLink);
                                        tab.show();
                                    }
                                }

                                document.querySelectorAll('.tab-prev').forEach(button => {
                                    button.addEventListener('click', function () {
                                        const activePane = this.closest('.tab-pane');
                                        if (!activePane) {
                                            return;
                                        }
                                        const currentIndex = tabLinks.findIndex(link => link.getAttribute('href') === `#${activePane.id}`);
                                        showTabByIndex(currentIndex - 1);
                                    });
                                });

                                document.querySelectorAll('.tab-next').forEach(button => {
                                    button.addEventListener('click', function () {
                                        const activePane = this.closest('.tab-pane');
                                        if (!activePane) {
                                            return;
                                        }
                                        const currentIndex = tabLinks.findIndex(link => link.getAttribute('href') === `#${activePane.id}`);
                                        showTabByIndex(currentIndex + 1);
                                    });
                                });

                                tabLinks.forEach(link => {
                                    link.addEventListener('shown.bs.tab', updateNavigationButtons);
                                });

                                if (statusSah) {
                                    statusSah.addEventListener('change', checkStatusAndShowUlasan);
                                }

                                if (statusTidakLengkap) {
                                    statusTidakLengkap.addEventListener('change', checkStatusAndShowUlasan);
                                }

                                checkStatusAndShowUlasan();
                                updateNavigationButtons();
                            });

                            function saveAsDraft() {
                                const form = document.getElementById('semakan_form');
                                const actionTypeField = document.getElementById('action_type');
                                if (!form || !actionTypeField) {
                                    return;
                                }
                                actionTypeField.value = 'draft';
                                form.action = "{{ route('special-vessel-application-new.pengesahan-minit-mesyuarat.save', $application->id) }}";
                                form.submit();
                            }

                            function submitSemakan() {
                                const form = document.getElementById('semakan_form');
                                const statusSah = document.getElementById('status_sah');
                                const statusTidakLengkap = document.getElementById('status_tidak_lengkap');
                                const ulasanField = document.getElementById('semakan_remarks');
                                const actionTypeField = document.getElementById('action_type');

                                if (!form || !actionTypeField) {
                                    return;
                                }

                                if ((!statusSah || !statusSah.checked) && (!statusTidakLengkap || !statusTidakLengkap.checked)) {
                                    alert('Sila pilih status semakan');
                                    return;
                                }

                                if (statusTidakLengkap && statusTidakLengkap.checked && ulasanField && !ulasanField.value.trim()) {
                                    alert('Sila masukkan ulasan semakan');
                                    ulasanField.focus();
                                    return;
                                }

                                actionTypeField.value = 'submit';
                                form.action = "{{ route('special-vessel-application-new.pengesahan-minit-mesyuarat.submit', $application->id) }}";
                                form.submit();
                            }
                        </script>
                    @endpush





                    {{-- backup Tab tindakan Render UI
                    <div class="card-body">
                        <div class="card">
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

                        <div class="card">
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
                                        <input type="text" class="form-control" value="{{ $message->issue ?? '-' }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" value="{{ $message->action ?? '-' }}"
                                            readonly>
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

                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">2.0 Perbincangan</h4>
                            </div>
                            <div class="card-body">
                                @if($minuteMeeting->discussions && $minuteMeeting->discussions->count() > 0)
                                @foreach($minuteMeeting->discussions as $index => $discussion)
                                <div class="row align-items-center mb-2">
                                    <div class="col-md-1 text-center">
                                        <span class="bil-number">2.{{ $index + 1 }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" value="{{ $discussion->issue ?? '-' }}"
                                            readonly>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" value="{{ $discussion->action ?? '-' }}"
                                            readonly>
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

                        <div class="card">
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
                                        <input type="text" class="form-control" value="{{ $otherMatter->issue ?? '-' }}"
                                            readonly>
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

                        <div class="card">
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
                                <h4 class="mb-0">Pengesahan</h4>
                            </div>
                            <div class="card-body">
                                <form
                                    action="{{ route('special-vessel-application-new.pengesahan-minit-mesyuarat.submit', ['id' => $application->id]) }}"
                                    method="POST" id="semakan_form">
                                    @csrf
                                    <input type="hidden" name="uuid" value="{{ $kickoff->uuid ?? $application->uuid }}">
                                    <input type="hidden" name="minute_meeting_id"
                                        value="{{ $minuteMeeting->id ?? '' }}">
                                    <input type="hidden" name="action_type" id="action_type" value="">

                                    <div class="form-group">
                                        <label class="form-label fw-bold">Status Pengesahan</label>
                                        <div class="row mt-2">
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="review_status"
                                                        id="status_sah" value="1" {{ (old('review_status',
                                                        $log->confirmation_flag ?? '') == '1') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="status_sah">
                                                        Sah
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="review_status"
                                                        id="status_tidak_lengkap" value="0" {{ (old('review_status',
                                                        $log->confirmation_flag ?? '') == '0') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="status_tidak_lengkap">
                                                        Tidak Lengkap
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" id="ulasan_group" style="display: none;">
                                        <label for="semakan_remarks" class="form-label fw-bold">Ulasan</label>
                                        <textarea class="form-control" id="semakan_remarks" name="ulasan" rows="4"
                                            placeholder="Masukkan ulasan semakan...">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                    </div>

                                    <input type="hidden" name="checkbox_ppn_jpls" value="1">

                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-secondary"
                                            onclick="saveAsDraft()">Simpan</button>
                                        <button type="button" class="btn btn-primary"
                                            onclick="submitSemakan()">Hantar</button>
                                    </div>

                                    @if(session('error'))
                                    <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                                    @endif

                                    @if($errors->any())
                                    <div class="alert alert-danger mt-3 mb-0">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                </form>
                            </div>
                        </div> --}}