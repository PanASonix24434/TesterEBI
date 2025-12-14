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
                                                    <h3 class="mb-0">Maklumat Tarikh Mesyuarat 100% Pembinaan Vesel</h3>
                                                    <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                            </div>
                                            @include('app.application.PP_PPV_08_A.partials.basicInfo', [])
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <!-- card -->
                                                <div class="card shadow-sm mb-4">
                                                    <div class="card-header bg-primary">
                                                        <h5 class="mb-0" style="color:white;">Cadangan</h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="form-container">
                                                            @if ($errors->any())
                                                                <div class="alert alert-danger" role="alert">
                                                                    {{ $errors->first() }}
                                                                </div>
                                                            @endif

                                                            <form
                                                                action="{{ route('special-vessel-application-new.permohonan.date_100.submit', $application->id) }}"
                                                                method="POST" enctype="multipart/form-data">
                                                                @csrf

                                                                <!-- Maklumat Mesyuarat -->
                                                                <div class="mb-4">
                                                                    <h6 class="fw-bold mb-3 text-uppercase text-primary">
                                                                        Maklumat Mesyuarat</h6>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-4">
                                                                            <label for="meeting_date"
                                                                                class="form-label fw-semibold">Cadangan
                                                                                Tarikh <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="date" class="form-control"
                                                                                id="meeting_date" name="meeting_date"
                                                                                min="{{ $today }}"
                                                                                value="{{ old('meeting_date') }}" required>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label for="meeting_time"
                                                                                class="form-label fw-semibold">Cadangan Masa
                                                                                <span class="text-danger">*</span></label>
                                                                            <input type="time" class="form-control"
                                                                                id="meeting_time" name="meeting_time"
                                                                                value="{{ old('meeting_time') }}" required>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label for="shipyard_suggestion"
                                                                                class="form-label fw-semibold">Nama
                                                                                Limbungan <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="text" class="form-control"
                                                                                id="shipyard_suggestion"
                                                                                name="shipyard_suggestion"
                                                                                value="{{ old('shipyard_suggestion') }}"
                                                                                required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>

                                                                <!-- Gambar Vesel Semasa -->
                                                                <div class="mb-4">
                                                                    <h6 class="fw-bold mb-3 text-uppercase text-primary">
                                                                        Gambar Vesel Semasa</h6>
                                                                    <div class="row g-3">
                                                                        <div class="col-md-4">
                                                                            <label for="vessel_pic_1"
                                                                                class="form-label fw-semibold">Gambar Vesel
                                                                                Semasa 1 <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="file" class="form-control"
                                                                                id="vessel_pic_1" name="vessel_pic_1"
                                                                                accept="image/*" required>
                                                                            <small class="form-text text-muted">Format: JPG,
                                                                                PNG, GIF. Maksimum: 5MB</small>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label for="vessel_pic_2"
                                                                                class="form-label fw-semibold">Gambar Vesel
                                                                                Semasa 2 <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="file" class="form-control"
                                                                                id="vessel_pic_2" name="vessel_pic_2"
                                                                                accept="image/*" required>
                                                                            <small class="form-text text-muted">Format: JPG,
                                                                                PNG, GIF. Maksimum: 5MB</small>
                                                                        </div>
                                                                        <div class="col-md-4">
                                                                            <label for="vessel_pic_3"
                                                                                class="form-label fw-semibold">Gambar Vesel
                                                                                Semasa 3 <span
                                                                                    class="text-danger">*</span></label>
                                                                            <input type="file" class="form-control"
                                                                                id="vessel_pic_3" name="vessel_pic_3"
                                                                                accept="image/*" required>
                                                                            <small class="form-text text-muted">Format: JPG,
                                                                                PNG, GIF. Maksimum: 5MB</small>
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                                <div class="text-center">
                                                                    <button type="submit" class="btn btn-success px-4"><i
                                                                            class="fa fa-paper-plane"></i> Hantar</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /card -->
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    @endsection