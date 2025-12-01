@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .kk-summary {
            font-weight: 600;
        }
    </style>
@endpush

@section('content')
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
                                    Borang Aktiviti SLP
                                </div>

                                <div class="card-body">
                                    <form method="POST" action="{{ route('PP-PPV-02.PEMOHON.STORE', ['application_id' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="current_form" value="ACTIVITY_SLP_FORM">

                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-1">Permohonan Sijil Laluan Pelayaran (SLP) & Maklumat Pergerakan</h5>
                                            <small class="text-muted">
                                                Tentukan keperluan SLP, nyatakan sebab aktiviti, dan pilih laluan dari → ke.
                                                Medan bertanda <span class="text-danger">*</span> adalah wajib.
                                            </small>
                                        </div>

                                        <hr>

                                        {{-- 1) Perlukan SLP? --}}
                                        <label class="form-label">Perlukan Sijil Laluan Pelayaran (SLP)? <span class="text-danger">*</span></label>
                                        <div class="d-flex gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="slp_required" id="slpYes" value="1"
                                                    {{ old('slp_required') === '1' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="slpYes">Ya</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="slp_required" id="slpNo" value="0"
                                                    {{ old('slp_required') === '0' ? 'checked' : '' }} required>
                                                <label class="form-check-label" for="slpNo">Tidak</label>
                                            </div>
                                        </div>

                                        {{-- 2) Butiran SLP (muncul hanya jika Ya) --}}
                                        <div id="slpDetails" class="{{ old('slp_required') === '1' ? '' : 'd-none' }}">
                                            <hr class="my-3">
                                            <label for="activityReason" class="form-label">Tujuan Aktiviti <span class="text-danger">*</span></label>
                                            <textarea id="activityReason" name="activity_reason" class="form-control @error('activity_reason') is-invalid @enderror" rows="3"
                                                placeholder="Contoh: Permohonan SLP bagi ujian enjin selepas penyelenggaraan." data-require-if="slp_required:1">{{ old('activity_reason') }}</textarea>
                                           
                                            <div class="row g-3 mt-2">
                                                <div class="col-12 col-md-6">
                                                    <label for="fromLocation" class="form-label">Dari <span class="text-danger">*</span></label>
                                                    <input type="text" id="fromLocation" name="from_location" class="form-control"
                                                        placeholder="Contoh: Jeti Perikanan Batu Maung, Pulau Pinang" value="{{ old('from_location') }}"
                                                        data-require-if="slp_required:1">
                                            
                                                </div>

                                                <div class="col-12 col-md-6">
                                                    <label for="toLocation" class="form-label">Ke <span class="text-danger">*</span></label>
                                                    <input type="text" id="toLocation" name="to_location" class="form-control"
                                                        placeholder="Contoh: Pelabuhan Tanjung Pelepas, Johor" value="{{ old('to_location') }}"
                                                        data-require-if="slp_required:1">
                                                  
                                                </div>
                                            </div>
                                        </div>

                                        <br>

                                        <hr class="my-1">

                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya
                                                dan tindakan undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>

                                        <div class="text-center mb-3">
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar Permohonan
                                            </button>
                                        </div>

                                        <div class="card-footer bg-white"></div>
                                    </form>
                                </div> {{-- card-body --}}
                            </div> {{-- card --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const yes = document.getElementById('slpYes');
            const no = document.getElementById('slpNo');
            const block = document.getElementById('slpDetails');
            const reqAware = block ? block.querySelectorAll('[data-require-if]') : [];
            const dec = document.getElementById('declarationCheckbox');
            const submitBtn = document.getElementById('submitBtn');

            // Uppercase all text inputs/textarea (initial + on input)
            const toUpper = (el) => {
                if (el && typeof el.value === 'string') el.value = el.value.toUpperCase();
            };
            document.querySelectorAll('input[type="text"], textarea').forEach(toUpper);
            document.addEventListener('input', function(e) {
                if (e.target.matches('input[type="text"], textarea')) toUpper(e.target);
            });

            function setRequired(el, required) {
                if (!el) return;
                el.toggleAttribute('required', required);
                el.disabled = !required; // prevent posting hidden/disabled fields
            }

            function updateDetails() {
                const need = !!(yes && yes.checked);
                if (block) block.classList.toggle('d-none', !need);
                reqAware.forEach(el => setRequired(el, need));
            }

            function updateSubmit() {
                if (submitBtn && dec) submitBtn.disabled = !dec.checked;
            }

            // Listeners
            if (yes) yes.addEventListener('change', updateDetails);
            if (no) no.addEventListener('change', updateDetails);
            if (dec) dec.addEventListener('change', updateSubmit);

            // Init (respect old() state)
            updateDetails();
            updateSubmit();

            // Flash messages (alert)
            const msgSuccess = @json(Session::get('success'));
            if (msgSuccess) {
                alert(msgSuccess);
            }
            const msgError = @json(Session::get('error'));
            if (msgError) {
                alert(msgError);
            }
        });
    </script>
@endpush
