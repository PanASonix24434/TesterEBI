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
                        <a class="nav-link disabled" id="custom-content-work-tab" href="#" role="tab" aria-controls="custom-content-work" aria-selected="false">Butiran Pekerjaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" id="custom-content-depandents-tab" href="#" role="tab" aria-controls="custom-content-dependents" aria-selected="true">Butiran Tanggungan</a>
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
                    <form id="form" method="POST" action="{{ route('subsistence-allowance-renewal.application-renewal.storeDependent') }}">
                        @csrf
                        <div class="row">
                            <input type="hidden" id="application_id" name="application_id" value="{{ $subApplication->id }}">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        <h4 class="mb-0" style="color:white;">Butiran Tanggungan</h4>
                                    </div>
                                    <div class="card-body">

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="form-group">
                                                    <label class="col-form-label">Bilangan Tanggungan</label>
                                                </div>
                                            </div>
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    Bilangan tanggungan adalah jumlah tanggungan keluarga termasuk pemohon. Anak-anak yang telah bekerja atau berumahtangga dan berumur 21 tahun ke atas tidak termasuk di bawah tanggungan ibubapa/ penjaga, walaubagaimanapun pengecualian diberikan kepada anak kurang upaya atau masih menuntut di Institusi Pengajian Tinggi di peringkat Ijazah Pertama.
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">a. Bilangan Anak</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <input type="number" class="form-control" name="tot_child" id="tot_child" value="{{ $subApplication->tot_child ?? $previousApp->tot_child }}" min="0" step="1" required>
                                                    <span class="input-group-text">Orang</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label class="form-label">b. Lain-lain (pemohon , isteri, ibu-bapa yang tinggal sekali dengan pemohon)</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <input type="number" class="form-control" name="child_other" id="child_other" value="{{ $subApplication->tot_otherchild ?? $previousApp->tot_otherchild }}" min="0" step="1" required>
                                                    <span class="input-group-text">Orang</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 fw-bold">
                                                <label class="form-label">Jumlah Tanggungan</label>
                                            </div>
                                            <div class="col-md-6 mb-0">
                                                <div class="input-group">
                                                    <input type="number" class="form-control fw-bold" name="total_allchild" id="total_allchild" value="{{ $subApplication->tot_allchild ?? $previousApp->tot_allchild }}" readonly>
                                                    <span class="input-group-text">Orang</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <br />
                                                <div class="col-12 text-center">
                                                    <a href="{{ route('subsistence-allowance-renewal.application-renewal.formwork',  $subApplication->id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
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
    let fishingIncome = parseFloat(document.getElementById('tot_child').value) || 0;
    let otherIncome = parseFloat(document.getElementById('child_other').value) || 0;
    document.getElementById('total_allchild').value = fishingIncome + otherIncome;
    }

    document.getElementById('tot_child').addEventListener('input', calculateTotal);
    document.getElementById('child_other').addEventListener('input', calculateTotal);
        
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        step: "Tempat perpuluhan tidak dibenarkan", // New default required message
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
