@extends('layouts.app')

@push('styles')
    <style type="text/css">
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
                                        <a class="nav-link active" id="document-tab"
                                        aria-controls="document" aria-selected="true">Maklumat Dokumen</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="acknowledgement-tab"
                                        aria-controls="acknowledgement" aria-selected="false">Perakuan</a>
                                    </li>
                                </ul>
                                <br/>
                                <div class="row">
                                    <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('landingdeclaration.application.updateAccountC',$id) }}">
                                        @csrf
                                        <!-- <div class="row">
                                            <span style="color:red"></span>
                                        </div> -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="extraDoc">Dokumen Tambahan</label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="extraDoc" name="extraDoc">
                                                        <label class="custom-file-label" for="extraDoc">Pilih Fail</label>
                                                        <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="description">Keterangan bagi Dokumen Tambahan</label>
                                                    <input type="text" name="description" class="form-control" id="description" value="">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="row">
                                    <div class="col-12 table-responsive">
                                        <div class="form-group">
                                            <label class="col-form-label">Senarai Dokumen Tambahan:</label>
                                        </div>
                                    </div>
                                    <div class="col-12 table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th style="width:1%;">Bil</th>
                                                    <th>Tarikh Dicipta</th>
                                                    <th>Dokumen</th>
                                                    <th>Tindakan Oleh</th>
                                                    <th>Hapus</th>
                                                </tr>
                                            </thead>
                                            <tbody id="listDoc">
                                                @if (!$docExtra->isEmpty())
                                                    @php
                                                        $count = 0;
                                                    @endphp
                                                    @foreach ($docExtra as $doc)
                                                        <tr>
                                                            <td>{{++$count}}</td>
                                                            <td>{{$doc->created_at->format('d/m/Y h:i:s A')}}</td>
                                                            <td><a href="{{ route('landinghelper.previewEshBankDoc', $doc->id) }}" target="_blank">{{$doc->description}}</a></td>
                                                            <td>{{strtoupper(Helper::getUsersNameById($doc->created_by))}}</td>
                                                            <td style="text-align: center; vertical-align: middle;">
                                                                <form method="post" action="{{ route('landinghelper.deleteEshBankDoc',$doc->id) }}"> 
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" onclick="return confirm($('<span>Hapus Dokumen?</span>').text())" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" style="text-align: center;">-Tiada Dokumen Tambahan-</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <br />
                                <div class="row">
                                    <div class="col-12 text-center">
                                        <a href="{{ route('landingdeclaration.application.editAccountB',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                        <button type="submit" id="submitButton" class="btn btn-primary btn-sm">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        <button type="submit" id="submitButton2" class="btn btn-dark btn-sm">
                                            <i class="fas fa-arrow-right"></i> Seterusnya
                                        </button>
                                    </div>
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
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
    });
    
    $(document).ready(function () {
        bsCustomFileInput.init();

        $("#form").validate({
            errorPlacement: function (error, element) {
                error.addClass('text-danger');
                element.closest('.mb-3').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
                if ($(element).attr("name") == "selCurBank1" ||
                    $(element).attr("name") == "selCurBank1State") {
                    $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                }
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
                if ($(element).attr("name") == "selCurBank1" ||
                    $(element).attr("name") == "selCurBank1State") {
                    $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                }
            },
        });

        // Trigger validation on Select2 change:
        // The validation plugin doesn't automatically re-validate Select2 on change.
        // We need to manually trigger validation when the Select2 value changes.
        $('#selCurBank1').on('change', function() {
            $(this).valid();
        });
        $('#selCurBank1State').on('change', function() {
            $(this).valid();
        });

        $('#curNoAkaun2').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g))
                return false;
        });
        $('#curBank2OwnerIc').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g))
                return false;
        });
        

        $('#submitButton').on('click', function() {
            // e.preventDefault();
            const extraDoc = $('#extraDoc');
            const description = $('#description');
            if (extraDoc.val() !== '' ) {
                description.prop("required",true);
            }
            else{
                description.prop("required",false);
            }
            
            if (confirm('Simpan Dokumen?')) {
                if ($('#form').valid()) {
                    $('<input>').attr({
                        type: 'hidden',
                        id: 'action',
                        name: 'action',
                        value: 'save'
                    }).appendTo('#form');
                    $('#form').submit();
                }
            }
        });

        $('#submitButton2').on('click', function() {
            // e.preventDefault();
            const extraDoc = $('#extraDoc');
            const description = $('#description');
            if (extraDoc.val() !== '') {
                description.prop("required",true);
            }
            else{
                description.prop("required",false);
            }

            if (confirm('Simpan Dokumen dan Seterusnya?')) {
                if ($('#form').valid()) { 
                    $('<input>').attr({
                        type: 'hidden',
                        id: 'action',
                        name: 'action',
                        value: 'submit'
                    }).appendTo('#form');
                    $('#form').submit();
                }
            }
        });
    })

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>   
@endpush
