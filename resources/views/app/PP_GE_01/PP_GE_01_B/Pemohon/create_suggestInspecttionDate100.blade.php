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
                                    Tindakan: Cadang Tarikh Pemeriksaan 100%
                                </div>
                                <form method="POST" action="{{ route('PP-GE-01-B.Permohonan.storeDate') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="application_id" value="{{ $application->id }}">

                                    <div class="card-body">
                                    <h5 class="fw-bold mb-0">Cadang Tarikh Pemeriksaan</h5>
                                    <small class="text-muted">Sila pilih tarikh & masa pemeriksaan yang dicadangkan, masukkan nama limbungan, dan muat
                                        naik gambar Vesel semasa.</small>
                                    <hr class="mb-3">

                                    <div class="row">
                                        <!-- Inspection date -->
                                        <div class="col-md mb-3">
                                            <label for="inspectionDate" class="form-label fw-bold mb-0">
                                                Tarikh Pemeriksaan <span class="text-danger">*</span>
                                            </label>
                                            <div class="small text-muted mb-1">Pilih tarikh pemeriksaan yang dicadangkan.</div>
                                            <input type="date" id="inspectionDate" name="inspection_date" class="form-control" required>
                                        </div>

                                        <!-- Inspection time -->
                                        <div class="col-md mb-3">
                                            <label for="inspectionTime" class="form-label fw-bold mb-0">
                                                Masa Pemeriksaan <span class="text-danger">*</span>
                                            </label>
                                            <div class="small text-muted mb-1">Pilih masa pemeriksaan yang dicadangkan.</div>
                                            <input type="time" id="inspectionTime" name="inspection_time" class="form-control" required>
                                        </div>
                                    </div>

                                    <!-- Nama Pangkalan -->
                                    <div class="mb-3">
                                        <label for="pangkalanName" class="form-label fw-bold mb-0">
                                            Nama Pangkalan <span class="text-danger">*</span>
                                        </label>
                                        <div class="small text-muted mb-1">Pilih nama pangkalan di mana pemeriksaan akan dijalankan.</div>
                                        <select id="pangkalanName" name="nama_pangkalan" class="form-select" required>
                                            <option value="" disabled selected>-- Sila Pilih Pangkalan --</option>
                                            <option value="Pangkalan A">Pangkalan A</option>
                                            <option value="Pangkalan B">Pangkalan B</option>
                                            <option value="Pangkalan C">Pangkalan C</option>
                                        </select>
                                    </div>

                                    <!-- Upload Vessel Images -->
                                    <div class="mb-3">
                                        <label class="form-label fw-bold mb-0">
                                            Muat Naik Gambar Vesel Semasa <span class="text-danger">*</span>
                                        </label>
                                        <div class="small text-muted mb-1">Sila muat naik 3 gambar terkini vesel. Format dibenarkan: JPG, JPEG, PNG.
                                            Maksimum 5MB setiap fail.</div>

                                        <input type="file" name="inspection_images[]" class="form-control mb-2" accept=".jpg,.jpeg,.png" required>
                                        <input type="file" name="inspection_images[]" class="form-control mb-2" accept=".jpg,.jpeg,.png" required>
                                        <input type="file" name="inspection_images[]" class="form-control" accept=".jpg,.jpeg,.png" required>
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

                checkbox.addEventListener('change', function() {
                    submitBtn.disabled = !this.checked;
                });
            </script>
            <!---->
        @endpush
