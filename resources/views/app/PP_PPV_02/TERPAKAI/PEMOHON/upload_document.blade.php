@extends('layouts.app')

@push('styles')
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

                                    Dokumen Pemeriksaan

                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PPV-02.PEMOHON.STORE', ['application_id' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" name="current_form" value="UPLOAD_DOCUMENT">

                                  

                                        <div class="form-group">
                                            {{-- Form header (covers the whole form) --}}
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-1">Dokumen Pemeriksaan</h5>
                                                <small class="text-muted">
                                                    Lengkapkan maklumat dan muat naik dokumen yang diperlukan.
                                                    Medan bertanda <span class="text-danger">*</span> adalah wajib. (Format dibenarkan PDF/JPG/PNG,
                                                    maksimum 10MB. )
                                                </small>
                                                <hr>
                                            </div>

                                            @php
                                                // Semua dokumen yang perlu dimuat naik (fail sahaja)
                                                $documentUploads = [
                                                    'dokumen_jual_beli' => 'Dokumen Jual Beli',
                                                    'acm_report' => 'Laporan Ship Surveyor',
                                                    'ga_plan' => 'Susunan AM vesel (GA Plan)',
                                                    'kru_list' => 'Senarai KRU',
                                                    'Register_vms' => 'Pendaftaran VMS',
                                                    'sijil_asal' => 'Sijil Pembatalan Vesel Negara Asal',
                                                    'sijil_pendaftaran_jabatan_laut' => 'Sijil Pendaftaran Jabatan Laut',
                                                    'sijil_imo' => 'Sijil IMO',
                                                    'stability_booklet' => 'Stability Booklet',
                                                    'capacity_plan' => 'Capacity Plan',
                                                    'international_tonnage_certificate' => 'International Tonnage Certificate',
                                                    'fishing_safety_certificate' => 'Fishing Vessel & Safety Certificate',
                                                    'oil_pollution_certificate' => 'Oil Pollution Certificate',
                                                    'sijil_penghutukan_radas' => 'Sijil Penghutukan Radas',
                                                    'lesen_atf' => 'Lesen ATF ',
                                                    'port_clear' => 'Port Clearance',
                                                    'dokumen_lain_lain' => 'Dokumen Lain-lain', // OPTIONAL
                                                ];
                                            @endphp

                                            <div class="row g-3">
                                                @foreach ($documentUploads as $field => $label)
                                                    <div class="col-12 col-md-6">
                                                        <label for="{{ $field }}" class="form-label">
                                                            {{ $label }}
                                                            @if ($field !== 'dokumen_lain_lain')
                                                                <span class="text-danger">*</span>
                                                            @endif
                                                        </label>

                                                        <input type="file" id="{{ $field }}" name="{{ $field }}"
                                                            class="form-control @error($field) is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png"
                                                            @if ($field !== 'dokumen_lain_lain') required @endif>

                                                    

                                                        @error($field)
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>

                                        <hr class="my-1">

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input @error('declaration') is-invalid @enderror" type="checkbox"
                                                id="declarationCheckbox" name="declaration" value="1" {{ old('declaration') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                            @error('declaration')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar Permohonan
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <div class="card-footer bg-white">

                                </div>

                                </form>
                            </div>

                            <div class="card-footer"></div>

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
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Display success message from Laravel session
            var msgSuccess = @json(Session::get('success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }

            // Display error message from Laravel session
            var msgError = @json(Session::get('error'));
            if (msgError) {
                alert(msgError);
            }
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
@endpush
