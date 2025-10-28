@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .bg-primary {
            background-color: #3C2387 !important;
        }
        /* SweetAlert2 custom styling */
        .swal2-popup {
            z-index: 10000 !important;
        }
        .swal2-confirm {
            background-color: #3C2387 !important;
            border-color: #3C2387 !important;
        }
        .swal2-confirm:hover {
            background-color: #2d1a65 !important;
            border-color: #2d1a65 !important;
        }
        .swal2-container {
            z-index: 9999 !important;
            background-color: rgba(0, 0, 0, 0.8) !important;
        }
        /* Hide form elements when modal is shown */
        body.swal2-shown > :not(.swal2-container) {
            filter: blur(10px);
        }
        /* Ensure overlay covers everything */
        .swal2-container.swal2-backdrop-show {
            background: rgba(0, 0, 0, 0.8) !important;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">Tetapan Tarikh LPI</h3>
                            <small>Permohonan Sampan - FAD</small>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    Tindakan: Pendaftaran Pemeriksaan
                                </div>

                                <div class="card-body">
                                    <form method="POST" action="{{ route('sampan-application.fad.lpi_date.store') }}">
                                        @csrf

                                        <!-- Hidden Application ID -->
                                        <input type="hidden" name="application_id" value="{{ $application->id }}">

                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Cadang Tarikh Pemeriksaan<span class="text-danger">*</span></label><br>
                                                <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak dibenarkan.</small>
                                            </div>

                                            <div class="row mb-3">
                                                <!-- Tarikh -->
                                                <div class="col-md-6">
                                                    <input type="date" class="form-control" id="lpi_date" name="lpi_date"
                                                        min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                                                </div>
                                                <!-- Masa -->
                                                <div class="col-md-6">
                                                    <input type="time" class="form-control" id="lpi_time" name="lpi_time">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Lokasi / Tempat Pemeriksaan -->
                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Lokasi / Tempat Pemeriksaan <span class="text-danger">*</span></label> <br>
                                                <small class="text-muted">Nyatakan lokasi/tempat untuk dilakukan pemeriksaan.</small>
                                            </div>
                                            <input type="text" class="form-control" name="inspection_location" placeholder="Masukkan lokasi pemeriksaan" required>
                                        </div>

                                        <hr>

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-success px-4" style="background-color: #198754; border-color: #198754;" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="card-footer">
                                    <!-- Action buttons -->
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('inc.sweetalert')

    <script type="text/javascript">
        $(document).ready(function() {

            $("input[type=text], textarea").each(function() {
                const currentVal = $(this).val();
                if (currentVal && typeof currentVal === "string") {
                    $(this).val(currentVal.toUpperCase());
                }
            });

            $(document).on('input', "input[type=text], textarea", function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }

            var msgError = @json(Session::get('error'));
            if (msgError) {
                alert(msgError);
            }
        });
    </script>

    <script>
        const checkbox = document.getElementById('declarationCheckbox');
        const submitBtn = document.getElementById('submitBtn');

        checkbox.addEventListener('change', function() {
            submitBtn.disabled = !this.checked;
        });
    </script>
@endpush
