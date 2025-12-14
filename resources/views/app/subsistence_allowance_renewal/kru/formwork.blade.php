@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-8">
                            <h3 class="mb-0">Permohonan Pembaharuan Elaun Sara Hidup Nelayan Darat</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                    <li class="nav-item">
                    <a class="nav-link disabled" id="custom-content-form-tab" data-toggle="pill" href="#custom-content-form" role="tab" aria-controls="custom-content-form" aria-selected="false">Butiran Pemohon</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-content-work-tab" href="#" role="tab" aria-controls="custom-content-work" aria-selected="true">Butiran Pekerjaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-depandents-tab" href="#" role="tab" aria-controls="custom-content-dependents" aria-selected="false">Butiran Tanggungan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-education-tab" href="#" role="tab" aria-controls="custom-content-education" aria-selected="false">Tahap Pendidikan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-doc-tab" href="#" role="tab" aria-controls="custom-content-doc" aria-selected="false">Dokumen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-declaration-tab" href="#" role="tab" aria-controls="custom-content-declaration" aria-selected="false">Perakuan</a>
                    </li>
                </ul>
                <br />
                <div>
                    <form id="form" method="POST" action="{{ route('subsistence-allowance-renewal.application-renewal.storeWork') }}">
                        @csrf
                        <div class="row">
                            <input type="hidden" id="application_id" name="application_id" value="{{ $subApplication->id }}">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        <h4 class="mb-0" style="color:white;">Butiran Pekerjaan </h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="col-form-label">Status Nelayan :</label>
                                                    <input type="text" class="form-control" id="StatusNelayan" value="{{ $fishermanInfo != null ? ($fishermanInfo->fisherman_type_id != null ? Helper::getCodeMasterNameById($fishermanInfo->fisherman_type_id) : '--Tiada Rekod--') : '-Tiada Rekod-' }}" readonly>
                                                    <input type="hidden" name="statusNelayanId" value="{{ $fishermanInfo != null ? ($fishermanInfo->fisherman_type_id != null ? $fishermanInfo->fisherman_type_id : null) : null }}">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="col-form-label">Tahun Mula Menjadi Nelayan:</label>
                                                    <input type="number" class="form-control" name="startYear" value="{{ $fishermanInfo ? $fishermanInfo->year_become_fisherman : '-Tiada Rekod-' }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="col-form-label">Tempoh Menjadi Nelayan:</label>
                                                    <input type="number" class="form-control" name="duration" value="{{ $fishermanInfo ? $fishermanInfo->becoming_fisherman_duration : '-Tiada Rekod-' }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-form-label">Bilangan Hari Menangkap Ikan Sebulan:</label>
                                                    <input type="number" class="form-control" name="fishDays" value="{{ $fishermanInfo ? $fishermanInfo->working_days_fishing_per_month : '-Tiada Rekod-' }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="col-form-label">Purata Pendapatan Tahunan Terkini:</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">a. Hasil daripada menangkap ikan</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <span class="input-group-text">RM</span>
                                                    <input type="number" class="form-control" name="fishing_income" id="fishing_income" value="{{ $subApplication->tot_incomefish ?? ($previousApp->tot_incomefish ?? 0) }}" min="0" step="0.01" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">b. Hasil daripada pekerjaan lain (*jika ada)</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <span class="input-group-text">RM</span>
                                                    <input type="number" class="form-control" name="other_income" id="other_income" value="{{ $subApplication->tot_incomeother ?? ($previousApp->tot_incomeother ?? 0) }}" min="0" step="0.01" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">Jumlah:</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <span class="input-group-text">RM</span>
                                                    <input type="number" class="form-control fw-bold" name="total_income" id="total_income" value="{{ $subApplication->tot_allincome ?? ($previousApp->tot_allincome ?? 0) }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <br />
                                                <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                    <a href="{{ route('subsistence-allowance-renewal.application-renewal.editformdetails',  $subApplication->id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Permohonan ?</span>').text())">
                                                        <i class="fas fa-save"></i> {{ __('app.save_next') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">

        function calculateTotal() {
        let fishingIncome = parseFloat(document.getElementById('fishing_income').value) || 0;
        let otherIncome = parseFloat(document.getElementById('other_income').value) || 0;
        document.getElementById('total_income').value = fishingIncome + otherIncome;
        }

        document.getElementById('fishing_income').addEventListener('input', calculateTotal);
        document.getElementById('other_income').addEventListener('input', calculateTotal);

    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        step: "Hanya 2 tempat perpuluhan dibenarkan", // New default required message
        min: "Nombor negatif tidak dibenarkan", // New default required message
        // minlength: $.validator.format("Poskod mestilah {0} digit.")
        // email: "Please enter a valid email address.",
    });

    $(document).ready(function () {
        $("#form").validate({
            errorPlacement: function (error, element) {
                error.addClass('text-danger');
                element.closest('.mb-0').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
        });
    });

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>   
@endpush
