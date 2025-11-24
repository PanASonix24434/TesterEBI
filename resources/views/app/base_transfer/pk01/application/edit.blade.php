@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Error styling for Select2 */
        .select2-container--default .select2-selection--single.error {
            border-color: #ef4444; /* red-500 */
        }
        .section-title {
            font-weight: bold;
            color: #1070d5;
            border-bottom: 2px solid #1070d5;
            /* padding-bottom: 5px;
            margin-bottom: 2%; */
        }

        select[readonly].select2-hidden-accessible + .select2-container {
        pointer-events: none;
        touch-action: none;
        }

        select[readonly].select2-hidden-accessible + .select2-container .select2-selection {
        background-color: #eee;
        box-shadow: none;
        }

        select[readonly].select2-hidden-accessible + .select2-container .select2-selection__arrow,
        select[readonly].select2-hidden-accessible + .select2-container .select2-selection__clear {
        display: none;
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
                    <form id="form" method="POST" action="{{ route('basetransfer.application.update',$id) }}">
                        @csrf
                        <div class="card-body">
                            <ul class="nav nav-tabs" id="myTab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Maklumat Permohonan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Dokumen</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link disabled" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Perakuan</a>
                                </li>
                            </ul>
                            <div class="tab-content p-4" id="myTabContent">
                                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="address1">Alamat Pemilik Vesel <span style="color: red;">*</span></label>
                                                <input type="text" class="form-control" id="address1" name="address1" style="text-transform: uppercase" value="{{$app->address1}}" required/>
                                                <input type="text" class="form-control" id="address2" name="address2" style="text-transform: uppercase" value="{{$app->address2}}"/>
                                                <input type="text" class="form-control" id="address3" name="address3" style="text-transform: uppercase" value="{{$app->address3}}"/>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="postcode" class="form-label">Poskod <span style="color:red;">*</span></label>
                                                <input type="number" class="form-control" id="postcode" name="postcode" maxlength="5" minlength="5" min="0" value="{{$app->postcode}}" required/>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label for="city" class="form-label">Bandar : </label>
                                                <input type="text" class="form-control" id="city" name="city" style="text-transform: uppercase" value="{{$app->city}}" />
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="selOwnerState">Negeri <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selOwnerState" name="selOwnerState" style="width: 100%" required>
                                                    <option value="">{{ __('app.please_select')}}</option>
                                                    @foreach($states as $state)
                                                        <option value="{{ $state->id }}" @if ($state->id == $app->owner_state_id) selected @endif>{{ strtoupper($state->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="selOwnerDistrict">Daerah <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selOwnerDistrict" name="selOwnerDistrict" style="width: 100%" required>
                                                    <option value="">{{ __('app.please_select')}}</option>
                                                    @if ($ownerDistricts->isNotEmpty())
                                                        @foreach($ownerDistricts as $ownerDistrict)
                                                            <option value="{{ $ownerDistrict->id }}" @if ($ownerDistrict->id == $app->owner_district_id) selected @endif>{{ strtoupper($ownerDistrict->name) }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="selVessel">Senarai Vesel <span style="color: red;">*</span></label>
                                                <select class="form-control select2" style="width: 100%" id="selVessel" name="selVessel" required>
                                                    @if ($vessels->isEmpty())
                                                        <option value="">Tiada Vessel</option>
                                                    @else
                                                        <option value="">{{ __('app.please_select')}}</option>
                                                        @foreach ($vessels as $vessel)
                                                            <option value="{{ $vessel->id }}" @if ($vessel->id == $vesselId) selected @endif data-base="{{ $vessel->landing_base_id }}" data-district="{{ $vessel->district_id }}" data-state="{{ $vessel->state_id }}">{{ $vessel->registration_no }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="oriState">Negeri Asal</label>
                                                <select class="form-control select2" id="oriState" name="oriState" style="width: 100%" readonly>
                                                    <option value=""></option>
                                                    @foreach($states as $state)
                                                        <option value="{{ $state->id }}" @if ($state->id == $oriStateId) selected @endif>{{ strtoupper($state->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="oriDistrict">Daerah Asal</label>
                                                <select class="form-control select2" id="oriDistrict" name="oriDistrict" style="width: 100%" readonly>
                                                    <option value=""></option>
                                                    @foreach($districts as $district)
                                                        <option value="{{ $district->id }}" @if ($district->id == $oriDistrictId) selected @endif>{{ strtoupper($district->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="oriBase">Pangkalan Asal</label>
                                                <select class="form-control select2" id="oriBase" name="oriBase" style="width: 100%" readonly>
                                                    <option value=""></option>
                                                    @foreach($bases as $base)
                                                        <option value="{{ $base->id }}" @if ($base->id == $oriBaseId) selected @endif>{{ strtoupper($base->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="selState">Negeri Baru <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selState" name="selState" style="width: 100%" required>
                                                    <option value="">{{ __('app.please_select')}}</option>
                                                    @foreach($states as $state)
                                                        <option value="{{ $state->id }}" @if ($state->id == $app->transfer_state_id) selected @endif>{{ strtoupper($state->name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="selDistrict">Daerah Baru <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selDistrict" name="selDistrict" style="width: 100%" required>
                                                    <option value="">{{ __('app.please_select')}}</option>
                                                    @if ($transferDistricts->isNotEmpty())
                                                        @foreach($transferDistricts as $transferDistrict)
                                                            <option value="{{ $transferDistrict->id }}" @if ($transferDistrict->id == $app->transfer_district_id) selected @endif>{{ strtoupper($transferDistrict->name) }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="selBase">Pangkalan Baru <span style="color: red;">*</span></label>
                                                <select class="form-control select2" id="selBase" name="selBase" style="width: 100%" required>
                                                    <option value="">{{ __('app.please_select')}}</option>
                                                    @if ($transferBases->isNotEmpty())
                                                        @foreach($transferBases as $transferBase)
                                                            <option value="{{ $transferBase->id }}" @if ($transferBase->id == $app->transfer_base_id) selected @endif>{{ strtoupper($transferBase->name) }}</option>
                                                        @endforeach
                                                    @endif
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="reason">Sebab Memohon Pangkalan Baru <span style="color: red;">*</span></label>
                                                <textarea  class="form-control"id="reason" name="reason" rows="4" style="text-transform: uppercase" required>{{$app->reason}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="col-12 text-center">
                                <a class="btn btn-dark btn-sm" href="{{route('basetransfer.application.index')}}">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-save"></i> Simpan & Seterusnya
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
        minlength: $.validator.format("Poskod mestilah {0} digit."),
        maxlength: $.validator.format("Poskod mestilah {0} digit.")
        // email: "Please enter a valid email address.",
    });

    $(document).ready(function() {
        //Initialize Select2 Elements
        $('select').select2();

        $("#form").validate({
            errorPlacement: function (error, element) {
                error.addClass('text-danger');
                element.closest('.mb-3').append(error);
            },
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid');
                if ($(element).attr("name") == "selOwnerState" ||
                    $(element).attr("name") == "selOwnerDistrict" ||
                    $(element).attr("name") == "selVessel" ||
                    $(element).attr("name") == "selState" ||
                    $(element).attr("name") == "selDistrict" ||
                    $(element).attr("name") == "selBase") {
                    $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                }
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
                if ($(element).attr("name") == "selOwnerState" ||
                    $(element).attr("name") == "selOwnerDistrict" ||
                    $(element).attr("name") == "selVessel" ||
                    $(element).attr("name") == "selState" ||
                    $(element).attr("name") == "selDistrict" ||
                    $(element).attr("name") == "selBase") {
                    $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                }
            },
        });

        // Trigger validation on Select2 change:
        // The validation plugin doesn't automatically re-validate Select2 on change.
        // We need to manually trigger validation when the Select2 value changes.
        $('#selVessel').on('change', function() {
            $(this).valid();
            // Get the jQuery object for the selected option
            var selectedOption = $('#selVessel option:selected');

            // Get the value of the data- attribute
            var baseId = selectedOption.data('base');
            $('#oriBase').val(baseId);
            $('#oriBase').trigger('change');
            var districtId = selectedOption.data('district');
            $('#oriDistrict').val(districtId);
            $('#oriDistrict').trigger('change');
            var stateId = selectedOption.data('state');
            $('#oriState').val(stateId);
            $('#oriState').trigger('change');
        });
        $('#selOwnerState').on('change', function() {
            $(this).valid();
        });
        $('#selOwnerDistrict').on('change', function() {
            $(this).valid();
        });
        $('#selState').on('change', function() {
            $(this).valid();
        });
        $('#selDistrict').on('change', function() {
            $(this).valid();
        });
        $('#selBase').on('change', function() {
            $(this).valid();
        });

        //No Kad Pengenalan - Validation
        $('#postcode').keypress(function (e) {
            var charCode = (e.which) ? e.which : event.keyCode
            if (String.fromCharCode(charCode).match(/[^0-9]/g)|| $(this).val().length >= 5)
                return false;
        });
        
        $('#selOwnerState').on('change', function() {
            var stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: '{{ route('helper.getDistricts') }}',
                    type: 'GET',
                    data: { state_id: stateId },
                    dataType: 'json',
                    success: function(data) {
                        $('#selOwnerDistrict').empty();
                        $('#selOwnerDistrict').append('<option value="">- Sila Pilih -</option>');
                        $.each(data, function(key, value) {
                            $('#selOwnerDistrict').append('<option value="' + key + '">' + value.toUpperCase() + '</option>');
                        });
                        $('#selOwnerDistrict').trigger('change'); // Enable and update Select2

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", error);
                    }
                });
            } else {
                $('#selOwnerDistrict').empty();
                $('#selOwnerDistrict').append('<option value="">- Sila Pilih -</option>');
            }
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
                            $('#selDistrict').append('<option value="' + key + '">' + value.toUpperCase() + '</option>');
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
                $('#selBase').empty();
                $('#selBase').append('<option value="">- Sila Pilih -</option>');
            }
        });
        
        $('#selDistrict').on('change', function() {
            var districtId = $(this).val();
            if (districtId) {
                $.ajax({
                    url: '{{ route('helper.getMarineBasesFromDistrictId') }}',
                    type: 'GET',
                    data: { district_id: districtId },
                    dataType: 'json',
                    success: function(data) {
                        $('#selBase').empty();
                        $('#selBase').append('<option value="">- Sila Pilih -</option>');
                        $.each(data, function(key, value) {
                            $('#selBase').append('<option value="' + key + '">' + value.toUpperCase() + '</option>');
                        });
                        $('#selBase').trigger('change'); // Enable and update Select2

                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", error);
                    }
                });
            } else {
                $('#selBase').empty();
                $('#selBase').append('<option value="">- Sila Pilih -</option>');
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