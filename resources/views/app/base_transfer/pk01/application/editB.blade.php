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
                <div class="card card-primary">
                    <div class="card-header bg-primary">
                        <h3 class="card-title mb-0">Permohonan Pindah Pangkalan Tetap</h3>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link disabled" id="application-tab" data-bs-toggle="tab" href="#application" role="tab" aria-controls="application" aria-selected="true">Maklumat Permohonan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" id="document-tab" data-bs-toggle="tab" href="#document" role="tab" aria-controls="document" aria-selected="false">Dokumen</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link disabled" id="acknowledgement-tab" data-bs-toggle="tab" href="#acknowledgement" role="tab" aria-controls="acknowledgement" aria-selected="false">Perakuan</a>
                            </li>
                        </ul>
                        <div class="tab-content p-4" id="myTabContent">
                            <div class="tab-pane fade show active" id="document" role="tabpanel" aria-labelledby="document-tab">
                                <form id="form" method="POST" action="{{ route('basetransfer.application.updateB',$id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Surat sokongan pindah pangkalan daripada Persatuan Nelayan Kawasan (PNK) : Pangkalan Asal <span style="color: red;">*</span></label>
                                                <div>
                                                    @if ( $supportLetter1 != null)
                                                        <a href="{{ route('basetransferhelper.previewDoc', $supportLetter1->id) }}" target="_blank">{{$supportLetter1->file_name}}</a>&nbsp;
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                    document.getElementById('delete-link-form-{{ $supportLetter1->id }}').submit();
                                                                }">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @else
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="supportLetter1" name="supportLetter1" accept="application/pdf, .jpg, .png, image/jpeg, image/png" required>
                                                            <label class="custom-file-label" for="supportLetter1">Pilih Fail</label>
                                                            <div><small>Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 10MB</small></div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Surat sokongan pindah pangkalan daripada Persatuan Nelayan Kawasan (PNK) : Pangkalan Baru <span style="color: red;">*</span></label>
                                                <div>
                                                    @if ( $supportLetter2 != null)
                                                        <a href="{{ route('basetransferhelper.previewDoc', $supportLetter2->id) }}" target="_blank">{{$supportLetter2->file_name}}</a>&nbsp;
                                                        <button type="button" class="btn btn-danger btn-sm"
                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                    document.getElementById('delete-link-form-{{ $supportLetter2->id }}').submit();
                                                                }">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @else
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="supportLetter2" name="supportLetter2" accept="application/pdf, .jpg, .png, image/jpeg, image/png" required>
                                                            <label class="custom-file-label" for="supportLetter2">Pilih Fail</label>
                                                            <div><small>Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 10MB</small></div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="extraDoc">Dokumen Tambahan</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="extraDoc" name="extraDoc" accept="application/pdf, .jpg, .png, image/jpeg, image/png">
                                                    <label class="custom-file-label" for="extraDoc">Pilih Fail</label>
                                                    <div><small>Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 10MB</small></div>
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
                                                            <td><a href="{{ route('basetransferhelper.previewDoc', $doc->id) }}" target="_blank">{{$doc->description}}</a></td>
                                                            <td>{{strtoupper(Helper::getUsersNameById($doc->created_by))}}</td>
                                                            <td style="text-align: center; vertical-align: middle;">
                                                                <form method="post" action="{{ route('basetransferhelper.deleteDoc',$doc->id) }}"> 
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
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="col-12 text-center">
                            <a class="btn btn-dark btn-sm" href="{{route('basetransfer.application.edit',$id)}}">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button id="submitButton" class="btn btn-primary btn-sm">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <button id="submitButton2" type="submit" class="btn btn-dark btn-sm">
                                <i class="fas fa-arrow-right"></i> Seterusnya
                            </button>
                        </div>
                    </div>
                    @if ( $supportLetter1 != null)
                        <form id="delete-link-form-{{ $supportLetter1->id }}" 
                            action="{{route('basetransferhelper.deleteDoc',$supportLetter1->id)}}" 
                            method="POST" 
                            style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                    @if ( $supportLetter2 != null)
                        <form id="delete-link-form-{{ $supportLetter2->id }}" 
                            action="{{route('basetransferhelper.deleteDoc',$supportLetter2->id)}}" 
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
@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        // minlength: $.validator.format("No. Kad Pengenalan mestilah {0} digit.")
        // email: "Please enter a valid email address.",
    });

    $(document).ready(function() {
        bsCustomFileInput.init();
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

        $('#submitButton').on('click', function() {
            // e.preventDefault();
            const extraDoc = $('#extraDoc');
            const description = $('#description');
            if (extraDoc.val() !== '' ) {//&& description.val() == '' 
                description.prop("required",true);
                // alert('Keterangan bagi Dokumen Tambahan Diperlukan');
            }
            else{
                description.prop("required",false);
            }

            // Check if a file has been selected
            // if (extraDoc.files.length > 0) {
            //     const fileSize = fileInput.files[0].size;

            //     if (fileSize > MAX_FILE_SIZE) {
            //         alert('File size exceeds the maximum limit of 5MB.');
            //     }
            // }
            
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
            if (extraDoc.val() !== '') {// && description.val() === '' 
                description.prop("required",true);
                // alert('Keterangan bagi Dokumen Tambahan Diperlukan');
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
    });

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }

</script>
@endpush