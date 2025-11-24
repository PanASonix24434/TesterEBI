@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header bg-primary">
                        <h3 class="card-title mb-0">Permohonan Pindah Pangkalan Tetap</h3>
                    </div>
                    <form id="form" method="POST" action="{{ route('basetransfer.application.updateC',$id) }}">
                        @csrf
                        <div class="card-body">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="application-tab" data-bs-toggle="tab" href="#application" role="tab" aria-controls="application" aria-selected="true">Maklumat Permohonan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Dokumen</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link active" id="acknowledgement-tab" data-bs-toggle="tab" href="#acknowledgement" role="tab" aria-controls="acknowledgement" aria-selected="false">Perakuan</a>
                                </li>
                            </ul>
                            <div class="tab-content p-4" id="myTabContent">
                                <div class="tab-pane fade show active" id="acknowledgement" role="tabpanel" aria-labelledby="acknowledgement-tab">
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
                                    @if ($app->application_status_id == $statusIncompleteId)
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="remark">Ulasan Tambahan</label>
                                                    <textarea id="remark" name="remark" class="form-control" rows="4" required></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="col-12 text-center">
                                <a class="btn btn-dark btn-sm" href="{{route('basetransfer.application.editB',$id)}}">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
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
@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script>
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
    });

    $(document).ready(function() {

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
    });

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }

</script>
@endpush