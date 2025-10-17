@extends('layouts.app')


<style>
    .select2-container--open {
        z-index: 2000;
    } 
</style>
@section('content')

    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Cetakan Kad</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('pembaharuankadpendaftarannelayan.cetakankad.index') }}">Pembaharuan Kad Pendaftaran Nelayan (Tempatan / Pemastautin Tetap)</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Cetakan Kad</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Card -->
                    <div class="card">
                        <!-- card body -->
                        <div class="card-body">
                            <h6 class="section-title" style="font-weight: bold; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 0%;">Input SSD</h6>
                            <br>
                            <form id="form" method="POST" action="{{ route('pembaharuankadpendaftarannelayan.cetakankad.updateSSD',$selectedKru->id) }}">
                                @csrf
                                <div class="row">
                                    <div class="mb-3">
                                        <label for="ssd" class="form-label">No. SSD Baru : <span style="color:red;">*</span></label>
                                        <input type="text" id="ssd" class="form-control" style="text-transform: uppercase" name="ssd" maxlength="10" minlength="10" value="" required/>
                                    </div>
                                    @error('ssd')
                                        <span id="ssd_error" class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-lg-12 text-lg-center mt-3">
                                        <a id="btnBack" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                        <button id="btnSubmit" type="submit" name="action" value="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan No. SSD?</span>').text())">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <form id="backForm" method="POST" action="{{ route('pembaharuankadpendaftarannelayan.cetakankad.checkPin',$id) }}" method="POST">
                                @csrf 
                                <input type="hidden" name="pin" value="{{$pin}}">
                            </form>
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
            // email: "Sila masukkan alamat emel yang betul",
        });

        $(document).ready(function () {
        
            $('#form').validate({
                errorElement: 'span',
                errorPlacement: function (error, element) {
                    error.addClass('text-danger');
                    element.closest('.mb-3').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                }
            });

            $("#btnBack").click(function(){
                $("#backForm").submit();
            });
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }

    </script>
@endpush
