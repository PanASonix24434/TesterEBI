@extends('layouts.app')

@push('styles')
    <style>
        .custom-file-label::after {
            content: "Pilih" !important; /* Change this to your desired text */
        }
    </style>
@endpush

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
                            <h3 class="mb-0">Permohonan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.index') }}">Kebenaran Penggunaan Kru Bukan Warganegara Untuk Bekerja Di Atas Vesel Penangkapan Ikan Tempatan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Permohonan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <!-- Card -->
                            <div class="card mb-10">
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.edit',$id)}}">Senarai Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editB',$id)}}">Maklumat Am</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editC',$id)}}">Senarai Kru Bukan Warganegara</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link active" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editD',$id)}}">Maklumat Dokumen</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editE',$id)}}">Perakuan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel" aria-labelledby="application-tab">
                                                <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.updateD',$id) }}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label>Salinan Kad Pengenalan Majikan (individu) <span style="color: red;">*</span></label>
                                                                <div class="input-group">
                                                                    @if ( $docIc != null)
                                                                        <a href="{{ route('kruhelper.previewDoc', $docIc->id) }}" target="_blank">{{$docIc->file_name}}</a>&nbsp;
                                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                                    document.getElementById('delete-link-form-{{ $docIc->id }}').submit();
                                                                                }">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    @else
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="kadPengenalanDoc" name="kadPengenalanDoc">
                                                                            <label class="custom-file-label" for="kadPengenalanDoc">Pilih Fail</label>
                                                                            <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            @error('kadPengenalanDoc')
                                                                <span id="kadPengenalanDoc_error" class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label>Salinan Pendaftaran Syarikat (Sdn Bhd/ Enterprise/ Koperasi/ Persatuan) <span style="color: red;">*</span></label>
                                                                <div class="input-group">
                                                                    @if ( $docSsm != null)
                                                                        <a href="{{ route('kruhelper.previewDoc', $docSsm->id) }}" target="_blank">{{$docSsm->file_name}}</a>&nbsp;
                                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                                    document.getElementById('delete-link-form-{{ $docSsm->id }}').submit();
                                                                                }">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    @else
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="ssmDoc" name="ssmDoc">
                                                                            <label class="custom-file-label" for="ssmDoc">Pilih Fail</label>
                                                                            <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            @error('ssmDoc')
                                                                <span id="ssmDoc_error" class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label>Salinan Kelulusan Penggajian Pekerja Asing (Jabatan Tenaga Kerja Semenanjung Malaysia) <span style="color: red;">*</span></label>
                                                                <div>
                                                                    @if ( $docPenggajian != null)
                                                                        <a href="{{ route('kruhelper.previewDoc', $docPenggajian->id) }}" target="_blank">{{$docPenggajian->file_name}}</a>&nbsp;
                                                                        <button type="button" class="btn btn-danger btn-sm"
                                                                            onclick="event.preventDefault(); if (confirm('Hapus Dokumen?')) {
                                                                                    document.getElementById('delete-link-form-{{ $docPenggajian->id }}').submit();
                                                                                }">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    @else
                                                                        <div class="custom-file">
                                                                            <input type="file" class="custom-file-input" id="penggajianDoc" name="penggajianDoc" required>
                                                                            <label class="custom-file-label" for="penggajianDoc">Pilih Fail</label>
                                                                            <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            @error('penggajianDoc')
                                                                <span id="penggajianDoc_error" class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <hr/>
                                                    <div class="row">
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="extraDoc">Dokumen Tambahan :</label>
                                                                <div>
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="extraDoc" name="extraDoc">
                                                                        <label class="custom-file-label" for="extraDoc">Pilih Fail</label>
                                                                    </div>
                                                                    <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="description">Keterangan bagi Dokumen Tambahan</label>
                                                                <input type="text" name="description" class="form-control" id="description" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                                <div class="row">
                                                    <div class="col-sm-12 table-responsive">
                                                        <div class="form-group">
                                                            <label class="col-form-label">Senarai Dokumen Tambahan:</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 table-responsive">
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
                                                                            <td><a href="{{ route('kruhelper.previewKruDoc', $doc->id) }}" target="_blank">{{$doc->description}}</a></td>
                                                                            <td>{{strtoupper(Helper::getUsersNameById($doc->created_by))}}</td>
                                                                            <td style="text-align: center; vertical-align: middle;">
                                                                                <form method="post" action="{{ route('kruhelper.deleteDoc',$doc->id) }}"> 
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
                                                <br\>
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <a href="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.editC',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                        <button id="submitButton" type="submit" class="btn btn-primary btn-sm">
                                                            <i class="fas fa-save"></i> Simpan & Seterusnya
                                                        </button>
                                                    </div>
                                                </div>
                                                @if ( $docIc != null)
                                                    <form id="delete-link-form-{{ $docIc->id }}" 
                                                        action="{{route('kruhelper.deleteDoc',$docIc->id)}}" 
                                                        method="POST" 
                                                        style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endif
                                                @if ( $docSsm != null)
                                                    <form id="delete-link-form-{{ $docSsm->id }}" 
                                                        action="{{route('kruhelper.deleteDoc',$docSsm->id)}}" 
                                                        method="POST" 
                                                        style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endif
                                                @if ( $docPenggajian != null)
                                                    <form id="delete-link-form-{{ $docPenggajian->id }}" 
                                                        action="{{route('kruhelper.deleteDoc',$docPenggajian->id)}}" 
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

            $('#submitButton').on('click', function() {
				// e.preventDefault();
                if (confirm('Simpan Dokumen?')) {
                    if ($('#form').valid()) { 
                        $('#form').submit();
                    }
                }
				if($(this).valid()) {
					document.getElementById('form').submit();
				}
            });
            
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
