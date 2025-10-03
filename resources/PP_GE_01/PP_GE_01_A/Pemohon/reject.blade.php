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
                            {{-- <small>{{ $moduleName->name }}</small> --}}
                            <small>Tidak Lengkap</small>
                        </div>

                    </div>

                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">

                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Tindakan: Permohonan Tidak Lengkap
                                </div>

                                <div class="card-body">
                                    <form id="permohonan-enjin" enctype="multipart/form-data">

                                        <h5 class="fw-bold mb-1"> Ulasan Pegawai</h5>
                                        <small class="text-muted">Semak ulasan pegawai dan lakukan pengemaskinian berdasarkan komen yang diberikan.</small>
                                        <hr class="mb-3 mt-2">

                                        <div class="alert alert-warning mb-3">
                                            <div class="small mb-1">
                                                <i class="fa fa-user-shield me-1"></i> Pegawai A • 03/09/2025 10:15
                                            </div>
                                            <div>Sila kemukakan bukti pembelian yang jelas dan lengkap.</div>
                                        </div>

                                        <br>
                                        <br>

                                        <div class="alert alert-primary mb-3">
                                            <strong>Notis Penting</strong> <small class="text-bold">(Hanya untuk tambah enjin sahaja)</small><br>
                                            <ul>
                                                <li>Jumlah kuasa kuda tidak boleh melebihi <strong>200 kk</strong> mengikut jumlah enjin.
                                                    <small class="text-bold">(Untuk sampan sahaja)</small>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="nomborVesel" class="form-label">Nombor Vesel</label>
                                                <select id="nomborVesel" name="nombor_vesel" class="form-select" required>
                                                    <option value="" disabled>Pilih</option>
                                                    <option value="ABC-123" selected>ABC-123</option>
                                                    <option value="DEF-456">DEF-456</option>
                                                    <option value="XYZ-789">XYZ-789</option>
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="jenisPermohonan" class="form-label">Jenis Permohonan</label>
                                                <select id="jenisPermohonan" name="jenis_permohonan" class="form-select" required>
                                                    <option value="" disabled>Pilih</option>
                                                    <option value="ganti_enjin" selected>Ganti Enjin</option>
                                                    <option value="tambah_enjin">Tambah Enjin</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md">
                                                <label for="resitEnjin" class="form-label">Resit Beli Enjin</label>
                                                <input id="resitEnjin" name="resit_enjin" type="file" class="form-control"
                                                    accept=".pdf,.jpg,.jpeg,.png">
                                                <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG. Saiz maksimum: 5MB.</small>
                                                <div class="mt-2">
                                                    <a href="#" class="btn btn-primary"><i class="fa fa-file"></i> Lihat Resit
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <br>

                                        <h5 class="mb-3">Maklumat Enjin</h5>
                                        <hr>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="jenisEnjin" class="form-label">Jenis</label>
                                                <select id="jenisEnjin" name="jenis_enjin" class="form-select" required>
                                                    <option value="" disabled>Pilih</option>
                                                    <option value="2_stroke">2 Stroke</option>
                                                    <option value="4_stroke" selected>4 Stroke</option>
                                                    <option value="inboard">Inboard</option>
                                                    <option value="outboard">Outboard</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="jenamaEnjin" class="form-label">Jenama</label>
                                                <select id="jenamaEnjin" name="jenama_enjin" class="form-select" required>
                                                    <option value="" disabled>Pilih</option>
                                                    <option value="yamaha" selected>Yamaha</option>
                                                    <option value="honda">Honda</option>
                                                    <option value="mercury">Mercury</option>
                                                    <option value="suzuki">Suzuki</option>
                                                    <option value="tohatsu">Tohatsu</option>
                                                    <option value="lain">Lain-lain</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="modelEnjin" class="form-label">Model</label>
                                                <input id="modelEnjin" name="model_enjin" type="text" class="form-control" value="F115" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label for="kuasaKuda" class="form-label">Kuasa Kuda (KK)</label>
                                                <div class="input-group">
                                                    <input id="kuasaKuda" name="kuasa_kuda" type="number" class="form-control" value="115" required>
                                                    <span class="input-group-text">KK</span>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="noEnjin" class="form-label">No. Enjin</label>
                                                <input id="noEnjin" name="no_enjin" type="text" class="form-control" value="6EK-1234567"
                                                    required>
                                            </div>
                                        </div>

                                        <br>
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
