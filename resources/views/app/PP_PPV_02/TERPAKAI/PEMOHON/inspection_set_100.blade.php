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
                                    Penetapan Tarikh Pemeriksaan 100%
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PPV-02.PEMOHON.STORE', ['application_id' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" name="current_form" value="INSPECTION_100_SET_DATE">

                                        <div class="mb-3 pl-0">
                                            <label class="fw-bold mb-0">Cadangan Tarikh & Masa Pemeriksaan <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Masukkan tarikh dan masa cadangan untuk pemeriksaan vesel</small>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <input type="date" name="inspection_date" id="dateCadang" class="form-control"
                                                    min="{{ \Carbon\Carbon::now()->toDateString() }}" value="{{ old('inspection_date') }}">
                                            </div>

                                            <div class="col-md-6">
                                                <input type="time" name="inspection_time" id="timeCadang" class="form-control"
                                                    value="{{ old('inspection_time') }}">
                                            </div>
                                        </div>

                                        <div class="mb-3 mt-4">
                                            <label class="fw-bold mb-0">Cadangan Lokasi Pemeriksaan <span class="text-danger">*</span></label><br>
                                            <small class="text-muted">Pilih lokasi cadangan pemeriksaan</small>

                                            <select name="inspection_place" id="placeCadang" class="form-select mt-2">
                                                <option value="" selected disabled hidden>Sila pilih tempat pemeriksaan</option>
                                                <option value="LIMBUNGAN_ABC">Limbungan ABC</option>
                                                <option value="LIMBUNGAN_DEF">Limbungan DEF</option>
                                                <option value="PELABUHAN_KLANG">Pelabuhan Klang</option>
                                                <option value="KUANTAN">Kuantan</option>
                                                <option value="JOHOR">Johor</option>
                                            </select>
                                        </div>

                                        <br class="">

                                        <hr class="my-1">

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled><i class="fa fa-paper-plane"></i>
                                                Hantar Permohonan</button>
                                        </div>

                                </div>

                                <div class="card-footer bg-white">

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
