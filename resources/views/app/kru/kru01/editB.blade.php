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
                                    <a class="nav-link active" id="address-tab" href="#address"
                                    aria-controls="address" aria-selected="false">Alamat Kru</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="contact-tab"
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
                                    <form id="form" method="POST" action="{{ route('kadpendaftarannelayan.permohonan.updateB',$id) }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="address1" class="form-label">Alamat : <span style="color:red;">*</span></label>
                                                    <input type="text" id="address1" name="address1" class="form-control" style="text-transform: uppercase" value="{{$kru->address1}}" required />
                                                    <input type="text" id="address2" name="address2" class="form-control" style="text-transform: uppercase" value="{{$kru->address2}}" />
                                                    <input type="text" id="address3" name="address3" class="form-control" style="text-transform: uppercase" value="{{$kru->address3}}" />
                                                </div>
                                                <div class="mb-3">
                                                    <label for="postcode" class="form-label">Poskod : <span style="color:red;">*</span></label>
                                                    <input type="number" id="postcode" class="form-control" name="postcode" maxlength="5" minlength="5" min="0" value="{{$kru->postcode}}" required/>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="city" class="form-label">Bandar : </label>
                                                    <input type="text" id="city" name="city" class="form-control" style="text-transform: uppercase" value="{{$kru->city}}" />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label" for="selState">Negeri : <span style="color:red;">*</span></label>
                                                    <select class="form-select select2" id="selState" name="selState" autocomplete="off" height="100%" required>
                                                        <option value="">{{ __('app.please_select')}}</option>
                                                        @foreach($states as $state)
                                                            <option value="{{$state->id}}" {{$kru->state_id==$state->id?'selected':''}}>{{$state->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="selDistrict">Daerah : <span style="color:red;">*</span></label>
                                                    <select class="form-select select2" id="selDistrict" name="selDistrict" autocomplete="off" height="100%" required>
                                                        <option value="">{{ __('app.please_select')}}</option>
                                                        @if ($districts != null)
                                                            @foreach($districts as $district)
                                                                <option value="{{$district->id}}" {{$kru->district_id==$district->id?'selected':''}}>{{$district->name}}</option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($kru->kewarganegaraan_status_id == $warganegaraId)
                                            <hr/>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="selParliament">Parlimen (Tempat Mengundi) : <span style="color:red;">*</span></label>
                                                        <select class="form-select select2" id="selParliament" name="selParliament" autocomplete="off" height="100%" required>
                                                            <option value="">{{ __('app.please_select')}}</option>
                                                            @if ($parliaments != null)
                                                                @foreach($parliaments as $parliament)
                                                                    <option value="{{$parliament->id}}" {{$kru->parliament_id==$parliament->id?'selected':''}}>{{$parliament->parliament_name}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="selDun">Dun (Tempat Mengundi) : <span style="color:red;">*</span></label>
                                                        <select class="form-select select2" id="selDun" name="selDun" autocomplete="off" height="100%" required>
                                                            <option value="">{{ __('app.please_select')}}</option>
                                                            @if ($duns != null)
                                                                @foreach($duns as $dun)
                                                                    <option value="{{$dun->id}}" {{$kru->parliament_seat_id==$dun->id?'selected':''}}>{{$dun->parliament_seat_name}}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <br/>
                                        <div class="row">
                                            <div class="col-12 text-center">
                                                <a href="{{ route('kadpendaftarannelayan.permohonan.edit',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Alamat Kru?</span>').text())">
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
        minlength: $.validator.format("Poskod mestilah {0} digit.")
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
                if ($(element).attr("name") == "selState" ||
                    $(element).attr("name") == "selDistrict" ||
                    $(element).attr("name") == "selParliament" ||
                    $(element).attr("name") == "selDun") {
                    $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                }
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
                if ($(element).attr("name") == "selState" ||
                    $(element).attr("name") == "selDistrict" ||
                    $(element).attr("name") == "selParliament" ||
                    $(element).attr("name") == "selDun") {
                    $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                }
            },
        });

        // Trigger validation on Select2 change:
        // The validation plugin doesn't automatically re-validate Select2 on change.
        // We need to manually trigger validation when the Select2 value changes.
        $('#selState').on('change', function() {
            $(this).valid();
        });
        $('#selDistrict').on('change', function() {
            $(this).valid();
        });
        $('#selParliament').on('change', function() {
            $(this).valid();
        });
        $('#selDun').on('change', function() {
            $(this).valid();
        });

        //No Kad Pengenalan - Validation
        $('#postcode').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 5)
                return false;
        });
        
        $('#selState').on('change', function() {
            var stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: '{{ route('helper.getDistricts') }}',
                    type: 'GET',
                    data: { state_id: stateId },
                    dataType: 'json',
                    success: function(data) {
                        $('#selDistrict').empty();
                        $('#selDistrict').append('<option value="">- Sila Pilih -</option>');
                        $.each(data, function(key, value) {
                            $('#selDistrict').append('<option value="' + key + '">' + value + '</option>');
                        });
                        $('#selDistrict').trigger('change'); // Enable and update Select2

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", error);
                    }
                });
            } else {
                $('#selDistrict').empty();
                $('#selDistrict').append('<option value="">- Sila Pilih -</option>');
            }
        });

        $('#selParliament').on('change', function() {
            var parliamentId = $(this).val();
            if (parliamentId) {
                $.ajax({
                    url: '{{ route('helper.getDuns') }}',
                    type: 'GET',
                    data: { parliament_id: parliamentId },
                    dataType: 'json',
                    success: function(data) {
                        $('#selDun').empty();
                        $('#selDun').append('<option value="">- Sila Pilih -</option>');
                        $.each(data, function(key, value) {
                            $('#selDun').append('<option value="' + key + '">' + value + '</option>');
                        });
                        $('#selDun').trigger('change'); // Enable and update Select2

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", error);
                    }
                });
            } else {
                $('#selDun').empty();
                $('#selDun').append('<option value="">- Sila Pilih -</option>');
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
