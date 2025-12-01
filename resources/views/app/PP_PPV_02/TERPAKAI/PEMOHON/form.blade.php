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

                                    @php
                             
                                        $jenisPerolehan = $formScreen === 'TDN' ? 'Terpakai Dalam Negara' : 'Terpakai Luar Negara';
                                    @endphp

                                    Permohonan {{ $jenisPerolehan }}

                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PPV-02.PEMOHON.STORE', ['procurement_id' => $procurement->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <input type="hidden" name="current_form" value="TDN_TLN">

                                        <div class="form-group">
                                            {{-- Form header (covers the whole form) --}}
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-1">Permohonan Perolehan</h5>
                                                <small class="text-muted">
                                                    Lengkapkan maklumat dan muat naik dokumen yang diperlukan. Medan bertanda <span
                                                        class="text-danger">*</span> adalah wajib.
                                                </small>
                                                <hr>
                                            </div>

                                            {{-- Maklumat asas --}}
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label for="noPerolehan" class="form-label">No. Perolehan</label>
                                                    <input type="text" id="noPerolehan"  class="form-control"
                                                        value="{{ old('no_perolehan', $procurement->procurement_reference_no ?? '') }}" readonly>
                                                </div>

                                                <div class="col-12 col-md-6">
                                                    <label for="shipSurveyor" class="form-label">Ship Surveyor <span class="text-danger">*</span></label>
                                                    <select id="shipSurveyor" name="ship_surveyor"
                                                        class="form-select" required>
                                                        <option value="" disabled {{ old('ship_surveyor') ? '' : 'selected' }}>-- Pilih Ship
                                                            Surveyor --</option>

                                                        {{-- Dummy options --}}
                                                        <option value="1" {{ old('ship_surveyor') == 1 ? 'selected' : '' }}>Maritime Inspect Sdn
                                                            Bhd — Ahmad Yusuf</option>
                                                        <option value="2" {{ old('ship_surveyor') == 2 ? 'selected' : '' }}>OceanCert Marine — Nur
                                                            Aina</option>
                                                        <option value="3" {{ old('ship_surveyor') == 3 ? 'selected' : '' }}>Borneo Survey Services
                                                            — Lim Wei Jian</option>
                                                        <option value="4" {{ old('ship_surveyor') == 4 ? 'selected' : '' }}>StraitClass Surveyors
                                                            — Siti Farah</option>
                                                        <option value="5" {{ old('ship_surveyor') == 5 ? 'selected' : '' }}>BlueHull Verification
                                                            — Ariff Karim</option>
                                                    </select>
                                                
                                                </div>

                                            </div>

                                            <hr class="my-5">

                                            {{-- Dokumen muat naik --}}
                                            <div class="row g-3">
                                                <div class="col-12 col-md-6">
                                                    <label for="ga" class="form-label">General Arrangement (GA) <span
                                                            class="text-danger">*</span></label>
                                                    <input type="file" id="ga" name="ga"
                                                        class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                                                    <small class="text-muted">Format dibenarkan PDF/JPG/PNG, maksimum 10MB.</small>
                                                   
                                                </div>

                                                <div class="col-12 col-md-6">
                                                    <label for="lesenAtf" class="form-label">Lesen ATF <span class="text-danger">*</span></label>
                                                    <input type="file" id="lesenAtf" name="lesen_atf"
                                                        class="form-control  " accept=".pdf,.jpg,.jpeg,.png"
                                                        required>
                                                    <small class="text-muted">Format dibenarkan PDF/JPG/PNG, maksimum 10MB.</small>
                                                 
                                                </div>

                                                <div class="col-12 col-md-6">
                                                    <label for="sijilVesel" class="form-label">Sijil Pendaftaran Vesel <span
                                                            class="text-danger">*</span></label>
                                                    <input type="file" id="sijilVesel" name="sijil_pendaftaran_vesel"
                                                        class="form-control "
                                                        accept=".pdf,.jpg,.jpeg,.png" required>
                                                    <small class="text-muted">Format dibenarkan PDF/JPG/PNG, maksimum 10MB.</small>
                                              
                                                </div>
                                            </div>

                                        </div>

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
