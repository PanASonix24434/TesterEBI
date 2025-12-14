@extends('layouts.app')

@push('styles')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-8">
                            <h3 class="mb-0">Kemaskini Maklumat Akaun</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Maklumat Akaun</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label">Nama Pemohon :</label>
                                            <input type="text" class="form-control" id="AppName"  name="fullname" value="{{ $app->name }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label">No Kad Pengenalan :</label>
                                            <input type="text" class="form-control" id="AppIC" name="icno" value="{{ $app->username }}" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label">Bulan :</label>
                                            <input type="text" class="form-control" value="{{ Carbon\Carbon::create($app->year, $app->month, 1)->isoFormat('MMMM') }} {{ $app->year }}" readonly>
                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="main-tab"
                                        aria-controls="main" aria-selected="false">Maklumat Bank Utama</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="secondary-tab"
                                        aria-controls="secondary" aria-selected="false">Maklumat Bank Sekunder</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="document-tab"
                                        aria-controls="document" aria-selected="false">Maklumat Dokumen</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link active" id="acknowledgement-tab"
                                        aria-controls="acknowledgement" aria-selected="true">Perakuan</a>
                                    </li>
                                </ul>
                                <br/>
                                <form id="form" method="POST" action="{{ route('landingdeclaration.application.updateAccountD',$id) }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="selBankWillBeUsed">Bank Yang Akan Digunakan <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selBankWillBeUsed" name="selBankWillBeUsed" autocomplete="off" required>
                                                    <option value="">-- Sila Pilih --</option>
                                                    <option value="primary">Akaun Utama</option>
                                                    <option value="secondary">Akaun Sekunder</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <div class="mb-3">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" name="terms" class="custom-control-input" id="terms" required>
                                                    <label class="custom-control-label" for="terms">Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <br />
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <a href="{{ route('landingdeclaration.application.editAccountC',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button id="btnSubmit" type="submit" disabled class="btn btn-success btn-sm">
                                                <i class="fas fa-paper-plane"></i> Hantar
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
    });
    
    $(document).ready(function () {
        $('#terms').change(function() {
            if (this.checked) {
                $('#btnSubmit').prop("disabled",false);
                
            }else{
                $('#btnSubmit').prop("disabled",true);
            }
        });

        $("#form").validate({
            errorPlacement: function (error, element) {
                error.addClass('text-danger');
                element.closest('.mb-3').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            },
        });
    })

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>   
@endpush
