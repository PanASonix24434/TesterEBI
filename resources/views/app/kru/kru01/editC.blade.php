@extends('layouts.app')

@push('styles')
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('kadpendaftarannelayan.permohonan.index') }}">Permohonan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Permohonan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-7">
                    </div>
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-header mb-0 bg-primary">
                                <span style="color: white;"><b>Dokumen Diperlukan</b></span>
                            </div>
                            <div class="card-body">
                                <div>1) Gambar Ukuran Passport</div>
                                <div>2) Salinan Kad Pengenalan</div>
                                <div>3) Penyata KWSP</div>
                                <div>4) <a href="{{ route('kruhelper.downloadPKN') }}" download><i class="fas fa-download"></i> Pemeriksaan Kesihatan Nelayan (PKN.01.2024)</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-10 p-4">
                            <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="application-tab"
                                    aria-controls="application" aria-selected="true">Maklumat Permohonan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="address-tab"
                                    aria-controls="address" aria-selected="false">Alamat Kru</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab"
                                    aria-controls="contact" aria-selected="false">Maklumat Perhubungan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="document-tab"
                                    aria-controls="document" aria-selected="false">Maklumat Dokumen</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="acknowledgement-tab"
                                    aria-controls="acknowledgement" aria-selected="false">Perakuan</a>
                                </li>
                            </ul>
                            <div class="tab-content p-4" id="myTabContent">
                                <div class="tab-pane fade show active" id="application" role="tabpanel" aria-labelledby="application-tab">
                                    <form id="form" method="POST" action="{{ route('kadpendaftarannelayan.permohonan.updateC',$id) }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="mobilePhoneNumber" class="form-label">Nombor Telefon Bimbit : <span style="color:red;">*</span></label>
                                                    <div class="input-group has-validation">
                                                        <span class="input-group-text" id="inputGroupPrepend">+60</span>
                                                        <input type="number" class="form-control" id="mobilePhoneNumber" name="mobilePhoneNumber" value="{{$kru->mobile_contact_number}}"
                                                        aria-describedby="inputGroupPrepend" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Emel : <span style="color:red;">*</span></label>
                                                    <input type="email" id="email" name="email" class="form-control" required value="{{$kru->email}}"/>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="homePhoneNumber" class="form-label">Nombor Telefon Rumah : </label>
                                                    <div class="input-group has-validation">
                                                        <span class="input-group-text" id="inputGroupPrepend">+60</span>
                                                        <input type="number" class="form-control" id="homePhoneNumber" name="homePhoneNumber" value="{{$kru->home_contact_number}}"
                                                        aria-describedby="inputGroupPrepend">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br/>
                                        <div class="row">
                                            <div class="col-12 text-center">
                                                <a href="{{ route('kadpendaftarannelayan.permohonan.editB',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Maklumat Perhubungan?</span>').text())">
                                                    <i class="fas fa-save"></i> Simpan & Seterusnya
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
    </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        // minlength: $.validator.format("No. Kad Pengenalan mestilah {0} digit.")
        email: "Sila masukkan alamat emel yang betul",
    });

    $(document).ready(function () {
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

        //No Telefon Bimbit - Validation
        $('#mobilePhoneNumber').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 10)
                return false;
        });

        //No Telefon Rumah - Validation
        $('#homePhoneNumber').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 10)
                return false;
        });

    });

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>
@endpush
