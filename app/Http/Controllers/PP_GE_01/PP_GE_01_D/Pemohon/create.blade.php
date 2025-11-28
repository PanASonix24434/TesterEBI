@extends('layouts.app')

@push('styles')
    <style type="text/css">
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
                                    Permohonan
                                </div>

                                <div class="card-body">
                                    <form id=" " enctype="multipart/form-data">

                                        <!-- Section Header -->
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Pembelian</h5>
                                            <small class="text-muted">Sila isikan butiran harga dan resit pembelian.</small>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">No. Pendaftaran Vesel <span class="text-danger">*</span></label>
                                            <select class="form-select" name="vessel_id" required>
                                                <option value="" disabled selected>— Pilih vesel anda —</option>
                                                <!-- UI-only placeholders: ganti dengan data sebenar -->
                                                <option value="v1">PKA1234</option>
                                                <option value="v2">PKE5678</option>
                                                <option value="v3">SAB9988</option>
                                            </select>
                                            <div class="invalid-feedback">Sila pilih vesel.</div>

                                        </div>

                                        <hr>

                                        <!-- Section Header -->
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Enjin</h5>
                                            <small class="text-muted">Isi maklumat enjin yang berkaitan.</small>
                                        </div>
                                        <hr>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Jenis Enjin</label>
                                                <select class="form-select" name="jenis_enjin">
                                                    <option value="">-- Pilih Jenis Enjin --</option>
                                                    <option value="ENJIN_SANGKUT">Enjin Sangkut</option>
                                                    <option value="ENJIN_DALAM">Enjin Dalam</option>
                                                    <option value="ENJIN_TANPA_JENTERA">Enjin Tanpa Jentera</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Jenama</label>
                                                <select class="form-select" name="jenama">
                                                    <option value="">-- Pilih Jenama --</option>
                                                    <option value="HONDA">Honda</option>
                                                    <option value="YAMAHA">Yamaha</option>
                                                    <option value="MERCURY">Mercury</option>
                                                    <option value="SUZUKI">Suzuki</option>
                                                    <option value="TOHATSU">Tohatsu</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Model</label>
                                                <input type="text" class="form-control" name="model" placeholder="Contoh: Civic 1.5 Turbo">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Kuasa Kuda (KK)</label>
                                                <input type="number" class="form-control" name="kuasa_kuda" placeholder="Contoh: 150">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Nombor Enjin</label>
                                                <input type="text" class="form-control" name="nombor_enjin" placeholder="Contoh: ENJ1234567XYZ">
                                            </div>
                                        </div>

                                        <!-- Resit Pembelian -->
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Resit Pembelian</label>
                                            <input type="file" class="form-control" name="resit_pembelian" accept=".pdf,.jpg,.jpeg,.png">
                                            <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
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
                                            <button type="submit" id="submitBtn" class="btn btn-primary px-4" disabled>Hantar Permohonan</button>
                                        </div>

                                    </form>
                                </div>

                                <script>
                                    const checkbox = document.getElementById('declarationCheckbox');
                                    const submitBtn = document.getElementById('submitBtn');

                                    checkbox.addEventListener('change', function() {
                                        submitBtn.disabled = !this.checked;
                                    });
                                </script>

                                <div class="card-footer"></div>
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

                checkbox.addEventListener('change', function() {
                    submitBtn.disabled = !this.checked;
                });
            </script>
            <!---->
        @endpush
