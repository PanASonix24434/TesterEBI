@extends('layouts.app')

@push('styles')
    <style>
        .custom-file-label::after {
            content: "Pilih" !important; /* Change this to your desired text */
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-8">
                            <h3 class="mb-0">Pengisytiharan Pendaratan Perikanan Darat</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#" role="tab" aria-selected="false">Maklumat Pendaratan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="pill" href="#" role="tab" aria-selected="true">Maklumat Dokumen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#" role="tab" aria-selected="false">Perakuan</a>
                    </li>
                </ul>
                <br />
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Dokumen</h4>
                            </div>
                            <div class="card-body">
                                <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('landingdeclaration.application.updateD',$app->id) }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Resit Jualan</label>
                                                <div class="input-group">
                                                    @if ( $docSalesReceipt != null)
                                                        <a href="{{ route('landinghelper.previewDoc', $docSalesReceipt->id) }}" target="_blank">{{$docSalesReceipt->file_name}}</a>&nbsp;
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                    document.getElementById('delete-link-form-{{ $docSalesReceipt->id }}').submit();
                                                                }" title="Padam">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @else
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="salesReceipt" name="salesReceipt" >
                                                            <label class="custom-file-label" for="salesReceipt">Pilih Fail</label>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        @if ($requireDocReason)
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Surat Sebab <span style="color: red;">*</span></label>
                                                    <div class="input-group">
                                                        @if ( $docReason != null)
                                                            <a href="{{ route('landinghelper.previewDoc', $docReason->id) }}" target="_blank">{{$docReason->file_name}}</a>&nbsp;
                                                            <button type="button" class="btn btn-danger btn-sm"
                                                                onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                        document.getElementById('delete-link-form-{{ $docReason->id }}').submit();
                                                                    }" title="Padam">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        @else
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="docReason" name="docReason" required>
                                                                <label class="custom-file-label" for="docReason">Pilih Fail</label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                @error('docReason')
                                                    <span id="docReason_error" class="text-danger" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        @endif
                                    </div>
                                    <!-- button action -->
                                    <div class="card-body">
                                        <div class="row">
                                            <br />
                                            <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                <a href="{{ route('landingdeclaration.application.edit',$app->id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Dokumen?</span>').text())">
                                                    <i class="fas fa-save"></i> {{ __('app.save_next') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                @if ( $docSalesReceipt != null)
                                    <form id="delete-link-form-{{ $docSalesReceipt->id }}"
                                        action="{{route('landinghelper.deleteDoc',$docSalesReceipt->id)}}"
                                        method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
                                @if ( $docReason != null)
                                    <form id="delete-link-form-{{ $docReason->id }}"
                                        action="{{route('landinghelper.deleteDoc',$docReason->id)}}"
                                        method="POST"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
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
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        // minlength: $.validator.format("No. Kad Pengenalan mestilah {0} digit.")
        // email: "Sila masukkan alamat emel yang betul",
    });

    $(document).ready(function () {
        bsCustomFileInput.init();

        $('#form').validate({
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('text-danger');
                element.closest('.form-group').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        });
    });

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>
@endpush
