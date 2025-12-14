@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Error styling for Select2 */
        .select2-container--default .select2-selection--single.error {
            border-color: #ef4444; /* red-500 */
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
                                                <a class="nav-link active" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editB',$id)}}">Maklumat Am</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link disabled" href="{{route('kebenaranpenggunaankrubukanwarganegara.permohonan.editC',$id)}}">Senarai Kru Bukan Warganegara</a>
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
                                                <form id="form" method="POST" action="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.updateB',$id) }}">
                                                    @csrf
                                                    <div class="row">
                                                        <!-- Vessel -->
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="txtOwner" class="form-label">Nama Majikan / Syarikat : </label>
                                                                <input type="text" class="form-control" id="txtOwner" name="txtOwner" value="{{ $vesselOwner->name }}" disabled/>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="selOffice">Pejabat Imigresen : <span style="color:red;">*</span></label>
                                                                <select class="form-select select2" id="selOffice" name="selOffice" autocomplete="off" height="100%" width="100%" required>
                                                                    <option value="">{{ __('app.please_select')}}</option>
                                                                    @foreach ( $imigresenOffices as $office )
                                                                        <option value="{{$office->id}}" @if ($appForeign!=null) {{ $appForeign->immigration_office_id == $office->id ? 'selected' : '' }}  @endif>{{ strtoupper($office->name) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            @error('selOffice')
                                                                <span id="selOffice_error" class="text-danger" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="txtDate" class="form-label">Tarikh Jangka Masuk Ke Malaysia : <span style="color:red;">*</span></label>
                                                                <input type="date" id="txtDate" name="txtDate" value="{{ $appForeign!=null ? optional($appForeign->immigration_date)->format('Y-m-d') : '' }}" class="form-control" min="{{ now()->toDateString() }}" required />
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="selGate" class="form-label">Pintu Masuk Imigresen : <span style="color:red;">*</span></label>
                                                                <select class="form-select select2" id="selGate" name="selGate" autocomplete="off" height="100%" width="100%" required>
                                                                    <option value="">{{ __('app.please_select')}}</option>
                                                                    @if($imigresenGates != null)
                                                                        @foreach ( $imigresenGates as $gate )
                                                                            <option value="{{$gate->id}}" @if ($appForeign!=null) {{ $appForeign->immigration_gate_id == $gate->id ? 'selected' : '' }}  @endif>{{ $gate->gate_type }} - {{ $gate->name }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                                {{--<input type="text" class="form-control" id="selGate" name="selGate" value="{{ $appForeign!=null ? $appForeign->immigration_gate : '' }}" style="text-transform: uppercase" required />--}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br/>
                                                    <div class="row">
                                                        <div class="col-12 text-center">
                                                            <a href="{{ route('kebenaranpenggunaankrubukanwarganegara.permohonan.edit',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Maklumat Permohonan?</span>').text())">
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
            // email: "Please enter a valid email address.",
        });

        $(document).ready(function () {
            $("#form").validate({
                errorPlacement: function (error, element) {
                    error.addClass('text-danger');
                    element.closest('.mb-3').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                    if ($(element).attr("name") == "selOffice" ||
                        $(element).attr("name") == "selGate") {
                        $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                    }
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                    if ($(element).attr("name") == "selOffice" ||
                        $(element).attr("name") == "selGate") {
                        $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                    }
                },
            });

            // Trigger validation on Select2 change:
            // The validation plugin doesn't automatically re-validate Select2 on change.
            // We need to manually trigger validation when the Select2 value changes.
            $('#selOffice').on('change', function() {
                $(this).valid();
            });
            $('#selGate').on('change', function() {
                $(this).valid();
            });

            // $('#selOffice').on('change', function() {
            //     var officeId = $(this).val();
            //     if (officeId) {
            //         $.ajax({
            //             url: '{{-- route('helper.getImmigrationGates') --}}',
            //             type: 'GET',
            //             data: { immigration_office_id: officeId },
            //             dataType: 'json',
            //             success: function(data) {
            //                 $('#selGate').empty();
            //                 $('#selGate').append('<option value="">- Sila Pilih -</option>');
            //                 $.each(data, function(key, value) {
            //                     $('#selGate').append('<option value="' + key + '"> ' + value.gate_type + ' - '+value.name+' </option>');
            //                 });
            //                 $('#selGate').trigger('change'); // Enable and update Select2

            //             },
            //             error: function(xhr, status, error) {
            //                 console.error("AJAX error:", error);
            //             }
            //         });
            //     } else {
            //         $('#selGate').empty();
            //         $('#selGate').append('<option value="">- Sila Pilih -</option>');
            //     }
            // });
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }
    </script>
@endpush
