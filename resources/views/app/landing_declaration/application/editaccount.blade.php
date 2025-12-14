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
                                <form id="form" method="POST" action="{{ route('landingdeclaration.application.updateAccount',$id) }}">
                                    @csrf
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
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="selNamaBank">Nama Bank : <span style="color:red;">*</span></label>
                                                <select class="form-control select2" id="selNamaBank" name="bank_id" autocomplete="off" required>
                                                    <option value="">-- Sila Pilih --</option>
                                                    @foreach($bank as $st2)
                                                        <option value="{{$st2->id}}" {{$st2->id == $approvedSubsistence->bank_id ? ' selected' : '' }}>{{ strtoupper($st2->name_ms) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="col-form-label">No Akaun Bank : <span style="color:red;">*</span></label>
                                                <input type="text" class="form-control" id="AppNoAkaun" name="no_account" placeholder="Sila Masukkan" maxlength="20" value="{{$approvedSubsistence->no_account ?? ''}}" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                            <label for="selBankState">Cawangan Bank : <span style="color:red;">*</span></label>
                                            <select class="form-control select2" id="selBankState" name="state_bank_id" autocomplete="off" required>
                                                <option value="">-- Sila Pilih --</option>
                                                @foreach($states as $st1)
                                                    <option value="{{$st1->id}}" {{$st1->id == $approvedSubsistence->state_bank_id ? ' selected' : '' }}>{{ strtoupper($st1->name_ms) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        </div>
                                    </div>
                                    <br />
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <a href="{{ route('landingdeclaration.application.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm($('<span>Kemaskini Maklumat Akaun?</span>').text())">
                                                <i class="fas fa-save"></i> Kemaskini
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
                if ($(element).attr("name") == "bank_id" ||
                    $(element).attr("name") == "state_bank_id") {
                    $(element).next('.select2-container').find('.select2-selection--single').addClass('error');
                }
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
                if ($(element).attr("name") == "bank_id" ||
                    $(element).attr("name") == "state_bank_id") {
                    $(element).next('.select2-container').find('.select2-selection--single').removeClass('error');
                }
            },
        });

        // Trigger validation on Select2 change:
        // The validation plugin doesn't automatically re-validate Select2 on change.
        // We need to manually trigger validation when the Select2 value changes.
        $('#selNamaBank').on('change', function() {
            $(this).valid();
        });
        $('#selBankState').on('change', function() {
            $(this).valid();
        });
    })

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>   
@endpush
