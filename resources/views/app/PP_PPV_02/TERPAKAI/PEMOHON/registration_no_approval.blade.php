@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .kk-summary {
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }}</small>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    Pengesahan Penerimaan No. Pendaftaran Vesel
                                </div>

                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PPV-02.PEMOHON.STORE', ['application_id' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" name="current_form" value="REGISTRATION_NO_APPROVAL">

                                        <div class="row">

                                        </div>

                                        {{-- No. Pendaftaran Vesel Dicadangkan --}}
                                        <div class="mb-3">
                                            <label class="fw-bold mb-0">No. Pendaftaran Vesel <small class="text-muted">(Dicadangkan
                                                    Sistem)</small> </label><br>
                                            <small class="text-muted">
                                                Sila semak no. pendaftaran vesel yang dicadangkan oleh sistem di bawah.
                                            </small>

                                            <input type="text" class="form-control fs-2 fw-bold col-md-6 mt-2"
                                                value="{{ $vessel->registration_no ?? '-' }}" readonly>

                                        </div>

                                        <hr class="my-5">

                                        {{-- Pengesahan Setuju / Tidak Setuju --}}
                                        <div class="mb-5">
                                            <label class="fw-bold mb-0">
                                                Pengesahan No. Pendaftaran Vesel <span class="text-danger">*</span>
                                            </label><br>
                                            <small class="text-muted">
                                                Pilih sama ada anda bersetuju dengan no. pendaftaran vesel yang dicadangkan.
                                            </small>

                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vessel_number_confirmation" id="vesselAgree"
                                                        value="1" {{ old('vessel_number_confirmation') === '1' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="vesselAgree">Setuju</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="vessel_number_confirmation" id="vesselDisagree"
                                                        value="0" {{ old('vessel_number_confirmation') === '0' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="vesselDisagree">Tidak Setuju</label>
                                                </div>
                                            </div>

                                        </div>

                                        <hr class="my-3">

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration"
                                                {{ old('declaration') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan
                                                tindakan undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar Permohonan
                                            </button>
                                        </div>

                                    </form>
                                </div>

                                <div class="card-footer bg-white"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Uppercase all text inputs/textarea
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

        // Session alerts
        document.addEventListener("DOMContentLoaded", function() {
            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) alert(msgSuccess);

            var msgError = @json(Session::get('error'));
            if (msgError) alert(msgError);
        });
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const checkbox = document.getElementById('declarationCheckbox');
        const submitBtn = document.getElementById('submitBtn');

        checkbox.addEventListener('change', function() {
            submitBtn.disabled = !this.checked;
        });
    </script>

    <script>
        // Fallback: ensure min date is today even if Blade not applied
        (function ensureMinToday() {
            const dateInput = document.getElementById('dateCadang');
            if (!dateInput) return;
            const today = new Date().toLocaleDateString('en-CA'); // local YYYY-MM-DD
            if (!dateInput.getAttribute('min')) dateInput.setAttribute('min', today);
        })();
    </script>
@endpush
