{{-- @extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Consistent labels */
    .form-label {
        font-weight: 600;
    }

    /* Applicant info */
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

    /* Number label */
    .bil-number {
        font-weight: 600;
    }

    /* Optional page-specific button */
    .btn-custom {
        background-color: #0dac50;
        color: #fff;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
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
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Header Section -->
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
                                                <h3 class="mb-0">Keputusan Minit Mesyuarat Kick-off Projek Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                                                <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - FA(N)</small>
                                            </div>
                                        </div>

                                    </div>

                                    @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                    <div class="card card-primary">
                                        <div class="card-header bg-primary pb-0">
                                            <ul class="nav nav-tabs" id="kickoffTab" role="tablist">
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
                                                    <a class="nav-link active" id="tindakan-tab" data-bs-toggle="tab"
                                                        href="#tindakan" role="tab" aria-controls="tindakan"
                                                        aria-selected="true">Tindakan</a>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content mt-3" id="kickoffTabContent">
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

                                            <div class="tab-pane fade show active" id="tindakan" role="tabpanel"
                                                aria-labelledby="tindakan-tab">

                                                <div class="card-body">
                                                    <h4 class="mb-0">Borang Minit Mesyuarat</h4>
                                                    <form id="reviewForm"
                                                        action="{{ route('special-vessel-application-new.keputusan-minit-mesyuarat.submit', $application->id) }}"
                                                        method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        {{-- <input type="hidden" name="application_id"
                                                            value="{{ $application->id }}"> --}}

                                                        @include('app.application.PP_PPV_08_A.partials.minit_mesyuarat')

                                                    </form>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-white p-0 border-0">
                                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                    <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </button>
                                                    <button type="button" id="btnNextTab" class="btn btn-light">
                                                        Seterusnya <i class="fa fa-arrow-right ms-1"></i>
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

                    @endsection

                            @push('scripts')
                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        const tabContainer = document.getElementById('kickoffTab');
                                        if (!tabContainer) {
                                            return;
                                        }

                                        const storageKey = 'tabs:kickoffTab:active';
                                        const btnPrev = document.getElementById('btnPrevTab');
                                        const btnNext = document.getElementById('btnNextTab');

                                        const tabs = Array.from(tabContainer.querySelectorAll('.nav-link'));

                                        const getTarget = (tab) => tab.getAttribute('data-bs-target') || tab.getAttribute('href');

                                        function activeIndex() {
                                            return tabs.findIndex((tab) => tab.classList.contains('active'));
                                        }

                                        function showIndex(index) {
                                            if (index < 0 || index >= tabs.length) {
                                                return;
                                            }
                                            bootstrap.Tab.getOrCreateInstance(tabs[index]).show();
                                        }

                                        function updateButtons() {
                                            const idx = activeIndex();
                                            const isFirst = idx <= 0;
                                            const isLast = idx >= tabs.length - 1;

                                            if (btnPrev) {
                                                btnPrev.classList.toggle('d-none', isFirst);
                                                btnPrev.disabled = isFirst;
                                            }
                                            if (btnNext) {
                                                btnNext.classList.toggle('d-none', isLast);
                                                btnNext.disabled = isLast;
                                            }
                                        }

                                        tabs.forEach((tab) => {
                                            tab.addEventListener('shown.bs.tab', () => {
                                                updateButtons();
                                                const target = getTarget(tab);
                                                if (target) {
                                                    sessionStorage.setItem(storageKey, target);
                                                }
                                            });
                                        });

                                        if (btnPrev) {
                                            btnPrev.addEventListener('click', () => {
                                                showIndex(activeIndex() - 1);
                                            });
                                        }

                                        if (btnNext) {
                                            btnNext.addEventListener('click', () => {
                                                showIndex(activeIndex() + 1);
                                            });
                                        }

                                        const saved = sessionStorage.getItem(storageKey);
                                        if (saved) {
                                            const savedTab = tabs.find((tab) => getTarget(tab) === saved);
                                            if (savedTab) {
                                                bootstrap.Tab.getOrCreateInstance(savedTab).show();
                                            }
                                        }

                                        updateButtons();
                                    });
                                </script>
                            @endpush



















                            {{--
                            backup minit mesyuarat
                            <input type="hidden" name="uuid" value="{{ $application->uuid ?? ($kickoff->uuid ?? '') }}">

                            <!-- Tajuk Mesyuarat -->
                            <div class="form-group">
                                <label for="meeting_title">Tajuk Mesyuarat</label>
                                <input type="text" class="form-control" id="meeting_title" name="meeting_title"
                                    value="{{ old('meeting_title') }}" required>
                            </div>

                            <!-- Tarikh (day/month/year) -->
                            <div class="form-group">
                                <label for="meeting_date">Tarikh</label>
                                <input type="date" class="form-control" id="meeting_date" name="meeting_date"
                                    value="{{ old('meeting_date') }}" required>
                            </div>

                            <!-- Masa -->
                            <div class="form-group">
                                <label for="meeting_time">Masa</label>
                                <input type="time" class="form-control" id="meeting_time" name="meeting_time"
                                    value="{{ old('meeting_time') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="meeting_location">Tempat</label>
                                <input type="text" class="form-control" id="meeting_location" name="meeting_location"
                                    value="{{ old('meeting_location') }}" required>
                            </div>

                            <!-- Nama Pengerusi -->
                            <div class="form-group">
                                <label for="chairperson_name">Pengerusi</label>
                                <input type="text" class="form-control" id="chairperson_name" name="chairperson_name"
                                    value="{{ old('chairperson_name') }}" required>
                            </div>

                            <!-- Nama Setiausaha -->
                            <div class="form-group">
                                <label for="secretary_name">Pencatit Minit</label>
                                <input type="text" class="form-control" id="secretary_name" name="secretary_name"
                                    value="{{ old('secretary_name') }}" required>
                            </div>

                            <!-- No. Rujukan Minit (Auto-generated) -->
                            <div class="form-group">
                                <label for="reference_number">No. Rujukan Minit</label>
                                <input type="text" class="form-control" id="reference_number" name="reference_number"
                                    value="{{ old('reference_number', \App\Models\PP_PPV_04_A\ppv04aVesselMinuteMeeting::generateReferenceNumber()) }}"
                                    readonly>
                            </div>

                            <!-- Senarai Kehadiran -->
                            <div class="form-group">
                                <label>Senarai Kehadiran</label>
                                <table class="table table-bordered" id="attendance_table">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%;">Bil.</th>
                                            <th>Nama</th>
                                            <th>Jawatan</th>
                                            <th style="width: 20%;">Kehadiran</th>
                                            <th style="width: 10%;">Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="attendance_tbody">
                                        @if(isset($attendanceRecords) && $attendanceRecords &&
                                        $attendanceRecords->count() > 0)
                                        @foreach($attendanceRecords as $index => $attendance)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                                            <td>{{ $attendance->position ?? 'N/A' }}</td>
                                            <input type="hidden" name="attendees[{{ $index }}][user_id]"
                                                value="{{ $attendance->user_id }}">
                                            <input type="hidden" name="attendees[{{ $index }}][position]"
                                                value="{{ $attendance->position }}">
                                            <td>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        name="attendees[{{ $index }}][status]" id="hadir_{{ $index }}"
                                                        value="hadir" {{ $attendance->is_present ? 'checked' : '' }}>
                                                    <label class="form-check-label"
                                                        for="hadir_{{ $index }}">Hadir</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio"
                                                        name="attendees[{{ $index }}][status]"
                                                        id="tidak_hadir_{{ $index }}" value="tidak_hadir" {{
                                                        !$attendance->is_present ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="tidak_hadir_{{ $index }}">Tidak
                                                        Hadir</label>
                                                </div>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-attendance"
                                                    aria-label="Buang kehadiran">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr id="no_attendance_row">
                                            <td colspan="5" class="text-center">
                                                <div class="alert alert-info mb-0">
                                                    <i class="fas fa-info-circle"></i>
                                                    Tiada rekod kehadiran dijumpai untuk mesyuarat ini.
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-secondary mt-2" id="add_attendance">
                                    <i class="fas fa-plus"></i> Tambah Kehadiran
                                </button>
                            </div>

                            <!-- Maklumat Perutusan Pengerusi -->
                            <div class="card">
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0 text-white">1.0 Ucapan Pengerusi</h4>
                                </div>
                                <div class="card-body">
                                    <div id="perutusan_rows">
                                        @foreach(old('perutusan', [[]]) as $index => $perutusan)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">1.{{ $loop->index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="perutusan[{{ $index }}][issue]" placeholder="Perkara"
                                                    value="{{ $perutusan['issue'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="perutusan[{{ $index }}][action]" placeholder="Tindakan"
                                                    value="{{ $perutusan['action'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <button type="button" class="btn btn-danger remove-row"
                                                    style="display:{{ $loop->index === 0 ? 'none' : '' }};"
                                                    aria-label="Buang baris">Buang</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-2"
                                        id="add_perutusan">Tambah</button>
                                </div>
                            </div>

                            <!-- Maklumat Perbincangan -->
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="mb-0">2.0 Perbincangan</h4>
                                </div>
                                <div class="card-body">
                                    <div id="discussion_rows">
                                        @foreach(old('discussion', [[]]) as $index => $discussion)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">2.{{ $loop->index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="discussion[{{ $index }}][issue]" placeholder="Perkara"
                                                    value="{{ $discussion['issue'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="discussion[{{ $index }}][action]" placeholder="Tindakan"
                                                    value="{{ $discussion['action'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <button type="button" class="btn btn-danger remove-row"
                                                    style="display:{{ $loop->index === 0 ? 'none' : '' }};"
                                                    aria-label="Buang baris">Buang</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-2"
                                        id="add_discussion">Tambah</button>
                                </div>
                            </div>

                            <!-- Maklumat Hal-Hal Lain -->
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="mb-0">3.0 Hal-Hal Lain</h4>
                                </div>
                                <div class="card-body">
                                    <div id="other_matters_rows">
                                        @foreach(old('other_matters', [[]]) as $index => $other_matter)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">3.{{ $loop->index + 1 }}</span>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="other_matters[{{ $index }}][issue]" placeholder="Perkara"
                                                    value="{{ $other_matter['issue'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control"
                                                    name="other_matters[{{ $index }}][action]" placeholder="Tindakan"
                                                    value="{{ $other_matter['action'] ?? '' }}" required>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <button type="button" class="btn btn-danger remove-row"
                                                    style="display:{{ $loop->index === 0 ? 'none' : '' }};"
                                                    aria-label="Buang baris">Buang</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-2"
                                        id="add_other_matters">Tambah</button>
                                </div>
                            </div>

                            <!-- Maklumat Penangguhan Mesyuarat -->
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="mb-0">4.0 Penutup</h4>
                                </div>
                                <div class="card-body">
                                    <div id="postponement_rows">
                                        @foreach(old('meeting_postponement', [[]]) as $index => $postponement)
                                        <div class="row align-items-center mb-2">
                                            <div class="col-md-1 text-center">
                                                <span class="bil-number">4.{{ $loop->index + 1 }}</span>
                                            </div>
                                            <div class="col-md-8">
                                                <input type="text" class="form-control"
                                                    name="meeting_postponement[{{ $index }}][issue]"
                                                    placeholder="Perkara" value="{{ $postponement['issue'] ?? '' }}"
                                                    required>
                                            </div>
                                            <div class="col-md-3 text-end">
                                                <button type="button" class="btn btn-danger remove-row"
                                                    style="display:{{ $loop->index === 0 ? 'none' : '' }};"
                                                    aria-label="Buang baris">Buang</button>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-2"
                                        id="add_postponement">Tambah</button>
                                </div>
                            </div>

                            @php
                            $currentSequence = (string) ($application->sequence_no ?? '');
                            @endphp
                            @if (in_array($currentSequence, ['134', '135'], true) &&
                            !empty(optional($semakanLog)->remarks))
                            <div class="card mt-4">
                                <div class="card-header bg-danger text-white">
                                    <h4 class="mb-0">Ulasan Semakan</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="semakan_remarks" class="form-label">Ulasan</label>
                                        <textarea id="semakan_remarks" class="form-control" rows="4"
                                            readonly>{{ $semakanLog->remarks }}</textarea>
                                    </div>
                                </div>
                            </div>
                            @endif


                            @if (session('error'))
                            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                            @endif

                            @if ($errors->any())
                            <div class="alert alert-danger mt-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $m)
                                    <li>{{ $m }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <div class="card-footer bg-white mt-4 p-0 border-0">
                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                    <button type="button" class="btn btn-secondary d-none"
                                        id="preview_btn">Previu</button>
                                    <button type="submit" id="btnSubmit" class="btn btn-primary d-none">
                                        Hantar
                                    </button>
                                </div>
                            </div> --}}