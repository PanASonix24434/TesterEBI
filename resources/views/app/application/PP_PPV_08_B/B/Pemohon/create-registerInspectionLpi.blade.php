@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    @php
        $applicationId = old('ppv04b_id', request()->query('ppv04b') ?? request()->query('application'));
        $applyDateLpi = $applyDateLpi ?? null;
        $supportRemarksStage1 = $supportRemarksStage1 ?? null;
        $shouldShowRemarksStage1 = $shouldShowRemarksStage1 ?? false;

        if (! $applyDateLpi && $applicationId) {
            $applyDateLpi = \App\Models\PP_PPV_04_B\Ppv04bApplyDateLpi::where('ppv04b_id', $applicationId)
                ->latest('created_at')
                ->first();
        }
    @endphp
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            {{-- <small>{{ $moduleName->name }} - {{ $roleName }}</small> --}}
                            <small>{{ $moduleName->name }}</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                @if ($shouldShowRemarksStage1)
                                    <div class="alert alert-warning border border-warning rounded-3 m-4">
                                        <div class="fw-bold text-uppercase small text-secondary mb-2">
                                            Ulasan Semakan Pegawai (Negatif)
                                        </div>
                                        <div class="text-dark text-break">
                                            {!! nl2br(e($supportRemarksStage1)) !!}
                                        </div>
                                    </div>
                                @endif
                                <div class="card-header bg-primary">
                                    Tindakan: Pendaftaran Pemeriksaan (LPI)
                                </div>

                                <form method="POST" action="{{ route('PP-PPV-04-B.Permohonan.storeInspectionLpi') }}">
                                    @csrf
                                    <input type="hidden" name="ppv04b_id" value="{{ $applicationId }}">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Cadang Tarikh Pemeriksaan<span class="text-danger">*</span></label><br>
                                                <small class="text-muted">Pilih tarikh & masa baharu untuk pemeriksaan. Tarikh lampau tidak
                                                    dibenarkan.</small>
                                            </div>
                                            <div class="row mb-3">
                                                <!-- Tarikh (peringkat 1) -->
                                                <div class="col-md-6">
                                                    <input type="date" class="form-control" id="inspection_date_new_one" name="inspection_date_new_one"
                                                        value="{{ old('inspection_date_new_one', optional(optional($applyDateLpi)->inspection_date_new_one)->format('Y-m-d')) }}"
                                                        required>
                                                </div>
                                                <!-- Masa (peringkat 1) -->
                                                <div class="col-md-6">
                                                    <input type="time" class="form-control" id="inspection_time_new_one" name="inspection_time_new_one"
                                                        value="{{ old('inspection_time_new_one', optional($applyDateLpi)->inspection_time_new_one) }}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Lokasi / Tempat Pemeriksaan -->
                                        <div class="mb-3">
                                            <div class="mb-2 pl-0">
                                                <label class="fw-bold mb-0">Lokasi / Tempat Pemeriksaan <span class="text-danger">*</span></label> <br>
                                                <small class="text-muted">Nyatakan lokasi/tempat untuk dilakukan pemeriksaan.</small>
                                            </div>
                                            <input type="text" class="form-control" id="inspection_location_one" name="inspection_location_one" placeholder="Masukkan lokasi pemeriksaan"
                                                value="{{ old('inspection_location_one', optional($applyDateLpi)->inspection_location_one) }}" required>
                                        </div>
                                        

                                    <hr>

                                    <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="inspection_declaration_one" name="inspection_declaration_one" value="1"
                                                {{ old('inspection_declaration_one', optional($applyDateLpi)->inspection_declaration_one) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold text-secondary" for="inspection_declaration_one">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" id="submitBtn" class="btn btn-success px-4" disabled><i class="fa fa-paper-plane"></i>
                                                Hantar</button>
                                        </div>
                                    </div>
                                    

                                <div class="card-footer">
                                        <!-- Action buttons -->
                                        {{-- <div class="d-flex justify-content-end gap-2">
                                            <button type="reset" class="btn btn-dark">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </button>
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div> --}}
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endsection

        @push('scripts')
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
            <!---->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const checkbox = document.getElementById('inspection_declaration_one');
                    const submitBtn = document.getElementById('submitBtn');

                    if (checkbox && submitBtn) {
                        submitBtn.disabled = !checkbox.checked;
                        checkbox.addEventListener('change', function() {
                            submitBtn.disabled = !this.checked;
                        });
                    }
                });
            </script>
            <!---->
        @endpush
