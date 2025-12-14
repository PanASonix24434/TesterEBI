@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .bg-primary {
            background-color: #3C2387 !important;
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
                            <h3 class="mb-0">Persetujuan Nombor Vesel</h3>
                            <small>Permohonan Sampan - Pemohon</small>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    Tindakan: Terima Nombor Vesel
                                </div>

                                <div class="card-body">
                                    <form method="POST" action="{{ route('sampan-application.pemohon.vessel_no_agreement.store') }}">
                                        @csrf
                                        <input type="hidden" name="application_id" value="{{ $application->id }}">

                                        <!-- Running Number -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">No. Pendaftaran Vesel </label>
                                            <input type="text" class="form-control fs-5 fw-bold" value="{{ $application->generated_vessel_no ?? 'VES-2025-000123' }}" readonly>
                                            <small class="text-muted">Nombor ini dijana secara automatik oleh sistem.</small>
                                        </div>

                                        <!-- Persetujuan Pemilik -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Persetujuan Pemilik <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Sila pilih sama ada pemilik bersetuju atau tidak bersetuju.</small>
                                        </div>
                                        <div class="d-flex mb-3 gap-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="persetujuan" id="consent_yes" value="1" required>
                                                <label class="form-check-label" for="consent_yes">Setuju</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="persetujuan" id="consent_no" value="0">
                                                <label class="form-check-label" for="consent_no">Tidak Setuju</label>
                                            </div>
                                        </div>

                                        <hr>

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="akuan">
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

            var msgSuccess = @json(Session::get('sa_success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }

            var msgError = @json(Session::get('sa_error'));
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
