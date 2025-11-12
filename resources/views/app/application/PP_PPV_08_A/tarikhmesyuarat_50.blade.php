{{-- @extends('layouts.app')

@push('styles')
<style type="text/css">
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

    .form-section-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #0d6efd;
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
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
                                        <div class="col-10">

                                            <div class="d-flex justify-content-between align-items-center mb-5">
                                                <div class="mb-5">
                                                    <h3 class="mb-0">Maklumat Tarikh Mesyuarat 50% Pembinaan Vesel</h3>
                                                    <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                            </div>
                                        </div>

                                        @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card shadow-sm mb-4">
                                                    <div class="card-header bg-primary">
                                                        <h5 class="mb-0" style="color:white;">Maklumat Mesyuarat</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        @if (session('success'))
                                                            <div class="alert alert-success" role="alert">
                                                                {{ session('success') }}
                                                            </div>
                                                        @endif

                                                        @if (session('error'))
                                                            <div class="alert alert-danger" role="alert">
                                                                {{ session('error') }}
                                                            </div>
                                                        @endif

                                                        @if ($errors->any())
                                                            <div class="alert alert-danger" role="alert">
                                                                {{ $errors->first() }}
                                                            </div>
                                                        @endif

                                                        <div class="form-container">
                                                            {{-- <form
                                                                action="{{ route('special-vessel-application-new.permohonan.date_50.submit', $application->id) }}"
                                                                method="POST" enctype="multipart/form-data"> --}}
                                                                <form
                                                                    action="{{ route('special-vessel-application-new.permohonan.date_50.submit', $application->id) }}"
                                                                    method="POST" enctype="multipart/form-data">
                                                                    @csrf

                                                                    <input type="hidden" name="uuid"
                                                                        value="{{ $application->id ?? '' }}">

                                                                    <div class="mb-4">
                                                                        <div class="mb-2">
                                                                            <span
                                                                                class="form-section-title d-block">Cadangan
                                                                                Tarikh &amp; Masa Mesyuarat</span>
                                                                            <small class="text-muted">Pilih tarikh dan masa
                                                                                baharu mesyuarat. Tarikh lampau tidak
                                                                                dibenarkan.</small>
                                                                        </div>
                                                                        <div class="row g-3">
                                                                            <div class="col-md-6">
                                                                                <label for="meeting_date"
                                                                                    class="fw-bold mb-1">Cadangan
                                                                                    Tarikh<span
                                                                                        class="text-danger">*</span></label>
                                                                                <input type="date" class="form-control"
                                                                                    id="meeting_date" name="meeting_date"
                                                                                    min="{{ $today }}"
                                                                                    value="{{ old('meeting_date') }}"
                                                                                    required>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <label for="meeting_time"
                                                                                    class="fw-bold mb-1">Cadangan Masa<span
                                                                                        class="text-danger">*</span></label>
                                                                                <input type="time" class="form-control"
                                                                                    id="meeting_time" name="meeting_time"
                                                                                    value="{{ old('meeting_time') }}"
                                                                                    required>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="mb-4">
                                                                        <label for="shipyard_suggestion"
                                                                            class="fw-bold mb-1">Nama Limbungan<span
                                                                                class="text-danger">*</span></label>
                                                                        <input type="text" class="form-control"
                                                                            id="shipyard_suggestion"
                                                                            name="shipyard_suggestion"
                                                                            value="{{ old('shipyard_suggestion') }}"
                                                                            required>
                                                                    </div>

                                                                    <hr>

                                                                    <div class="mb-4">
                                                                        <span class="form-section-title d-block mb-2">Gambar
                                                                            Vesel Semasa</span>
                                                                        <small class="text-muted d-block mb-3">Muat naik
                                                                            gambar terkini vesel. Format yang dibenarkan:
                                                                            JPG, PNG, GIF (maksimum 5MB setiap
                                                                            fail).</small>

                                                                        <div class="row g-3">
                                                                            <div class="col-md-4">
                                                                                <label for="vessel_pic_1"
                                                                                    class="fw-bold mb-1">Gambar Vesel Semasa
                                                                                    1<span
                                                                                        class="text-danger">*</span></label>
                                                                                <input type="file" class="form-control"
                                                                                    id="vessel_pic_1" name="vessel_pic_1"
                                                                                    accept="image/*" required>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="vessel_pic_2"
                                                                                    class="fw-bold mb-1">Gambar Vesel Semasa
                                                                                    2<span
                                                                                        class="text-danger">*</span></label>
                                                                                <input type="file" class="form-control"
                                                                                    id="vessel_pic_2" name="vessel_pic_2"
                                                                                    accept="image/*" required>
                                                                            </div>
                                                                            <div class="col-md-4">
                                                                                <label for="vessel_pic_3"
                                                                                    class="fw-bold mb-1">Gambar Vesel Semasa
                                                                                    3<span
                                                                                        class="text-danger">*</span></label>
                                                                                <input type="file" class="form-control"
                                                                                    id="vessel_pic_3" name="vessel_pic_3"
                                                                                    accept="image/*" required>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-check mb-4 mt-4 text-center">
                                                                        <input class="form-check-input" type="checkbox"
                                                                            id="declarationCheckbox" name="declaration"
                                                                            value="1" {{ old('declaration') ? 'checked' : '' }}>
                                                                        <label
                                                                            class="form-check-label fw-semibold text-secondary"
                                                                            for="declarationCheckbox">
                                                                            Saya dengan ini mengakui dan mengesahkan bahawa
                                                                            semua maklumat yang diberikan oleh saya adalah
                                                                            benar.
                                                                            Sekiranya terdapat maklumat yang tidak benar,
                                                                            pihak Jabatan boleh menolak permohonan saya dan
                                                                            tindakan undang-undang boleh dikenakan ke atas
                                                                            saya.
                                                                        </label>
                                                                    </div>

                                                                    <div class="text-center">
                                                                        <button type="submit" id="submitBtn"
                                                                            class="btn btn-success px-4" disabled><i
                                                                                class="fa fa-paper-plane"></i>
                                                                            Hantar</button>
                                                                    </div>
                                                                </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- <div class="row">
                                                    <div class="col-lg-12 text-lg-left mt-3 mt-lg-0"
                                                        style="margin-top:-10px;">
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
                                </div>
                            </div>
                        </div>

                        <script>
                            const checkbox = document.getElementById('declarationCheckbox');
                            const submitBtn = document.getElementById('submitBtn');

                            if (checkbox) {
                                checkbox.addEventListener('change', function () {
                                    submitBtn.disabled = !this.checked;
                                });

                                if (checkbox.checked) {
                                    submitBtn.disabled = false;
                                }
                            }
                        </script>

                    @endsection