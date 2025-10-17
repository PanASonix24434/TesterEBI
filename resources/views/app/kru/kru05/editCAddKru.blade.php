@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Error styling for Select2 */
        .select2-container--default .select2-selection--single.error {
            border-color: #ef4444; /* red-500 */
        }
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
                                                <a class="nav-link active" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editC',$id)}}">Senarai Kru Bukan Warganegara</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editD',$id)}}">Maklumat Dokumen</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editE',$id)}}">Perakuan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="application" role="tabpanel" aria-labelledby="application-tab">
                                                <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.updateCAddKru',$id) }}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-sm-12">
                                                            <label class="col-form-label">Maklumat Kru:</label>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="name" class="form-label">Nama Kru <span style="color: red;">*</span></label>
                                                                <input type="text" class="form-control" id="name" name="name" value="{{old('name')}}" style="text-transform: uppercase" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="nationality">Warganegara <span style="color: red;">*</span></label>
                                                                <select class="form-control select2" id="nationality" name="nationality" style="width: 100%;" required>
                                                                    <option selected="selected" value="">- Sila Pilih -</option>
                                                                    @foreach ( $sourceCountries as $sourceCountry )
                                                                        <option value="{{$sourceCountry->id}}" @if (old('nationality') == $sourceCountry->id) selected @endif>{{$sourceCountry->name_ms}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="birthDate" class="form-label">Tarikh Lahir <span style="color:red;">*</span></label>
                                                                <input type="date" id="birthDate" name="birthDate" value="{{old('birthDate')}}" class="form-control" max="{{ now()->toDateString() }}" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="gender" class="form-label">Jantina <span style="color: red;">*</span></label>
                                                                <select class="form-control select2" id="gender" name="gender" style="width: 100%;" required>
                                                                    <option selected="selected" value="">- Sila Pilih -</option>
                                                                    @foreach ( $genders as $gender )
                                                                        <option value="{{$gender->id}}" @if (old('gender')==$gender->id) selected @endif>{{$gender->name_ms}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="position" >Jawatan <span style="color: red;">*</span></label>
                                                                <select class="form-control select2" id="position" name="position" style="width: 100%;" required>
                                                                    <option selected="selected" value="">- Sila Pilih -</option>
                                                                    @foreach ( $positions as $position )
                                                                        <option value="{{$position->id}}" @if (old('position') == $position->id) selected @endif>{{$position->name_ms}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="kruWhereabout" class="form-label">Status Keberadaan Kru <span style="color: red;">*</span></label>
                                                                <input type="text" class="form-control" id="kruWhereabout" name="kruWhereabout" value="{{old('kruWhereabout')}}" style="text-transform: uppercase" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label for="passport" class="form-label">Nombor Pasport <span style="color: red;">*</span></label>
                                                                <input type="text" class="form-control" id="passport" name="passport" value="{{old('passport')}}" style="text-transform: uppercase" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="passportEndDate" class="form-label">Tarikh Tamat Pasport <span style="color:red;">*</span></label>
                                                                <input type="date" id="passportEndDate" name="passportEndDate" value="{{old('passportEndDate')}}" class="form-control" min="{{  $minPassport  }}" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label>Salinan Pasport Kru (muka depan maklumat sahaja) <span style="color: red;">*</span></label>
                                                                <div>
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" id="passportDoc" name="passportDoc" required>
                                                                        <label class="custom-file-label" for="passportDoc">Pilih Fail</label>
                                                                    </div>
                                                                    <div><small>Format dibenarkan: *. Saiz maksimum: 5MB</small></div>
                                                                </div>
                                                            </div>
                                                            @error('passportDoc')
                                                                <span id="passportDoc_error" class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <br/>
                                                    <div class="row">
                                                        <div class="col-12 text-center">
                                                            <a href="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.editC',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Maklumat Kru?</span>').text())">
                                                                <i class="fas fa-save"></i> Simpan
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
                    if ($(element).attr("name") == "nationality" ||
                        $(element).attr("name") == "gender" ||
                        $(element).attr("name") == "position") {
                        $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                    }
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                    if ($(element).attr("name") == "nationality" ||
                        $(element).attr("name") == "gender" ||
                        $(element).attr("name") == "position") {
                        $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                    }
                }
			});

            // Trigger validation on Select2 change:
            // The validation plugin doesn't automatically re-validate Select2 on change.
            // We need to manually trigger validation when the Select2 value changes.
            $('#nationality').on('change', function() {
                $(this).valid();
            });
            $('#gender').on('change', function() {
                $(this).valid();
            });
            $('#position').on('change', function() {
                $(this).valid();
            });
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }

    </script>
@endpush
