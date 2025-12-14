@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    @php
        $applicationId = old('ppv04b_id', request()->query('ppv04b') ?? request()->query('application'));
        $application = $application ?? null;
        $applyDate = $applyDate ?? null;
        $stageOneNegativeRemark = isset($stageOneNegativeRemark)
            ? trim((string) $stageOneNegativeRemark)
            : '';
        $stageTwoNegativeRemark = isset($stageTwoNegativeRemark)
            ? trim((string) $stageTwoNegativeRemark)
            : '';

        if (! $applyDate && $applicationId) {
            $applyDate = \App\Models\PP_PPV_04_B\ppv04b_apply_date::where('ppv04b_id', $applicationId)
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
                                <div class="card-header bg-primary">
                                    Tindakan: Mohon Tarikh Pemeriksaan Vesel & Peralatan
                                </div>

                                                                <form method="POST" action="{{ route('PP-PPV-04-B.Permohonan.storecreateapplydate') }}">
                                    @csrf
                                    <input type="hidden" name="ppv04b_id" value="{{ $applicationId }}">

                                    @if ($stageOneNegativeRemark !== '')
                                        <div class="alert alert-warning border border-warning bg-white text-dark">
                                            <div class="fw-bold text-uppercase small mb-1">
                                                Semakan Ulasan Pegawai 
                                            </div>
                                            <p class="mb-0">{!! nl2br(e($stageOneNegativeRemark)) !!}</p>
                                        </div>
                                    @endif

                                    @if ($stageTwoNegativeRemark !== '')
                                        <div class="alert alert-warning border border-warning bg-white text-dark">
                                            <div class="fw-bold text-uppercase small mb-1">
                                                Semakan Ulasan Pegawai 
                                            </div>
                                            <p class="mb-0">{!! nl2br(e($stageTwoNegativeRemark)) !!}</p>
                                        </div>
                                    @endif

                                <div class="card-body">
                                    <h5 class="fw-bold mb-0">Permohonan Tarikh Pemeriksaan</h5>
                                    <small class="text-muted">Sila pilih tarikh pemeriksaan yang dicadangkan dan masukkan sebarang ulasan (jika
                                        perlu).</small>
                                    <hr class="mb-3">

                                    <div class="row">

                                        <!-- Inspection date -->
                                        <div class="col-md mb-3">
                                            <label for="inspectionDate" class="form-label fw-bold mb-0">Tarikh Pemeriksaan <span
                                                    class="text-danger">*</span></label>
                                            <div class="small text-muted mb-1">Pilih tarikh pemeriksaan yang dicadangkan.</div>
                                            <input type="date" id="inspectionDate" name="inspection_date" class="form-control" required
                                                value="{{ old('inspection_date', optional(optional($applyDate)->inspection_date)->format('Y-m-d')) }}">
                                        </div>

                                        <!-- Optional time -->
                                        <div class="col-md mb-3">
                                            <label for="inspectionTime" class="form-label fw-bold mb-0">Masa Pemeriksaan (Pilihan)</label>
                                            <div class="small text-muted mb-1">Nyatakan masa pemeriksaan jika telah ditetapkan.</div>
                                            <input type="time" id="inspectionTime" name="inspection_time" class="form-control"
                                                value="{{ old('inspection_time', optional($applyDate)->inspection_time) }}">
                                        </div>
                                    </div>

                                    <!-- Inspection location -->
                                        <div class="col-md mb-3">
                                            <label for="inspectionLocation" class="form-label fw-bold mb-0">
                                            Lokasi Pemeriksaan <span class="text-danger">*</span></label>
                                            <div class="small text-muted mb-1">Masukkan lokasi di mana pemeriksaan akan dijalankan.</div>
                                            <input type="text" id="inspectionLocation" name="inspection_location" class="form-control" required
                                                value="{{ old('inspection_location', optional($applyDate)->inspection_location) }}">
                                    </div>

                                    <!-- Optional remarks -->
                                    <div class="mb-3">
                                        <label for="inspectionRemarks" class="form-label fw-bold mb-0">Ulasan / Catatan (Pilihan)</label>
                                        <div class="small text-muted mb-1">Masukkan sebarang catatan tambahan untuk pemeriksaan.</div>
                                        <textarea id="inspectionRemarks" name="inspection_remarks" rows="3" class="form-control"
                                            placeholder="Contoh: Lokasi kapal perlu dibersihkan sebelum pemeriksaan">{{ old('inspection_remarks', optional($applyDate)->inspection_remarks) }}</textarea>
                                    </div>

                                </div>

                                <div class="card-footer">
                                    <!-- Action buttons -->
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="reset" class="btn btn-dark">
                                            <i class="fa fa-arrow-left me-1"></i> Kembali
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fa fa-paper-plane me-1"></i> Hantar
                                        </button>
                                    </div>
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
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

            <!---->
            <script>
                const checkbox = document.getElementById('declarationCheckbox');
                const submitBtn = document.getElementById('submitBtn');

                if (checkbox && submitBtn) {
                    checkbox.addEventListener('change', function() {
                        submitBtn.disabled = !this.checked;
                    });
                }
            </script>
            <!---->
        @endpush
