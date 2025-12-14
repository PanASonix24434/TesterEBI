@extends('layouts.app')

@push('styles')
    <style type="text/css">
        /* Error styling for Select2 */
        .select2-container--default .select2-selection--single.error {
            border-color: #ef4444; /* red-500 */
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
                                <form id="form" method="POST" action="{{ route('landingdeclaration.application.updateAccountB',$id) }}">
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
                                    <br/>
                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link disabled" id="main-tab"
                                            aria-controls="main" aria-selected="false">Maklumat Bank Utama</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link active" id="secondary-tab"
                                            aria-controls="secondary" aria-selected="true">Maklumat Bank Sekunder</a>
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
                                    <br/>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Akaun Bank Sekunder Sebelum :</label>
                                            </div>
                                            <div class="mb-3">
                                                <label for="selPrevBank2">Nama Bank</label>
                                                <select class="form-control select2" id="selPrevBank2" name="selPrevBank2" autocomplete="off" readonly>
                                                    <option value="">-- Tiada --</option>
                                                    @foreach($bank as $st2)
                                                        @if ($bankAccChange != null)
                                                            <option value="{{$st2->id}}" {{$st2->id == $bankAccChange->prev_bank2_id ? ' selected' : '' }}>{{ strtoupper($st2->name_ms) }}</option>
                                                        @else
                                                            <option value="{{$st2->id}}" {{$st2->id == $eshnd->bank2_id ? ' selected' : '' }}>{{ strtoupper($st2->name_ms) }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="prevNoAkaun2">No Akaun Bank</label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="prevNoAkaun2" name="prevNoAkaun2" maxlength="20" value="{{ $bankAccChange->prev_no_account2 }}" readonly>
                                                @else
                                                    <input type="text" class="form-control" id="prevNoAkaun2" name="prevNoAkaun2" maxlength="20" value="{{ $eshnd->bank2_no }}" readonly>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="selPrevBank2State">Cawangan Bank</label>
                                                <select class="form-control select2" id="selPrevBank2State" name="selPrevBank2State" autocomplete="off" readonly>
                                                    <option value="">-- Tiada --</option>
                                                    @foreach($states as $st1)
                                                        @if ($bankAccChange != null)
                                                            <option value="{{$st1->id}}" {{$st1->id == $bankAccChange->prev_bank2_state_id ? ' selected' : '' }}>{{ strtoupper($st1->name_ms) }}</option>
                                                        @else
                                                            <option value="{{$st1->id}}" {{$st1->id == $eshnd->bank2_state_id  ? ' selected' : '' }}>{{ strtoupper($st1->name_ms) }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="prevBank2OwnerIc">Kad Pengenalan Pemilik Akaun </label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="prevBank2OwnerIc" name="prevBank2OwnerIc" maxlength="12" value="{{ $bankAccChange->prev_bank2_owner_ic }}" readonly>
                                                @else
                                                    <input type="text" class="form-control" id="prevBank2OwnerIc" name="prevBank2OwnerIc" maxlength="12" value="{{ $eshnd->bank2_owner_ic }}" readonly>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="prevBank2OwnerName">Nama Pemilik Akaun </label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="prevBank2OwnerName" name="prevBank2OwnerName" value="{{ $bankAccChange->prev_bank2_owner_name }}" readonly>
                                                @else
                                                    <input type="text" class="form-control" id="prevBank2OwnerName" name="prevBank2OwnerName" value="{{ $eshnd->bank2_owner_name }}" readonly>
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="prevBank2OwnerRelation">Hubungan Dengan Pemilik Akaun </label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="prevBank2OwnerRelation" name="prevBank2OwnerRelation" value="{{ $bankAccChange->prev_bank2_owner_relation }}" readonly>
                                                @else
                                                    <input type="text" class="form-control" id="prevBank2OwnerRelation" name="prevBank2OwnerRelation" value="{{ $eshnd->bank2_owner_relation }}" readonly>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Akaun Bank Sekunder Terkini :</label>
                                            </div>
                                            <div class="mb-3">
                                                <label for="selCurBank2">Nama Bank</label>
                                                <select class="form-control select2" id="selCurBank2" name="selCurBank2" autocomplete="off">
                                                    <option value="">-- Sila Pilih --</option>
                                                    @foreach($bank as $st2)
                                                        @if ($bankAccChange != null)
                                                            <option value="{{$st2->id}}" {{$st2->id == $bankAccChange->new_bank2_id ? ' selected' : '' }}>{{ strtoupper($st2->name_ms) }}</option>
                                                        @else
                                                            <option value="{{$st2->id}}">{{ strtoupper($st2->name_ms) }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="curNoAkaun2">No Akaun Bank</label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="curNoAkaun2" name="curNoAkaun2" maxlength="20" value="{{ $bankAccChange->new_no_account2 }}" autocomplete="off">
                                                @else
                                                    <input type="text" class="form-control" id="curNoAkaun2" name="curNoAkaun2" maxlength="20" value="" autocomplete="off">
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label for="selCurBank2State">Cawangan Bank</label>
                                                <select class="form-control select2" id="selCurBank2State" name="selCurBank2State" autocomplete="off">
                                                    <option value="">-- Sila Pilih --</option>
                                                    @foreach($states as $st1)
                                                        @if ($bankAccChange != null)
                                                            <option value="{{$st1->id}}" {{$st1->id == $bankAccChange->new_bank2_state_id ? ' selected' : '' }}>{{ strtoupper($st1->name_ms) }}</option>
                                                        @else
                                                            <option value="{{$st1->id}}">{{ strtoupper($st1->name_ms) }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="curBank2OwnerIc">Kad Pengenalan Pemilik Akaun</label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="curBank2OwnerIc" name="curBank2OwnerIc" maxlength="12" value="{{ $bankAccChange->new_bank2_owner_ic }}" autocomplete="off">
                                                @else
                                                    <input type="text" class="form-control" id="curBank2OwnerIc" name="curBank2OwnerIc" maxlength="12" value="" autocomplete="off">
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="curBank2OwnerName">Nama Pemilik Akaun</label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="curBank2OwnerName" name="curBank2OwnerName" style="text-transform: uppercase" value="{{ $bankAccChange->new_bank2_owner_name }}" autocomplete="off">
                                                @else
                                                    <input type="text" class="form-control" id="curBank2OwnerName" name="curBank2OwnerName" style="text-transform: uppercase" value="" autocomplete="off">
                                                @endif
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="curBank2OwnerRelation">Hubungan Dengan Pemilik Akaun <span style="color:red">(Ahli Pertalian Darah)</span></label>
                                                @if ($bankAccChange != null)
                                                    <input type="text" class="form-control" id="curBank2OwnerRelation" name="curBank2OwnerRelation" style="text-transform: uppercase" value="{{ $bankAccChange->new_bank2_owner_relation }}" autocomplete="off">
                                                @else
                                                    <input type="text" class="form-control" id="curBank2OwnerRelation" name="curBank2OwnerRelation" style="text-transform: uppercase" value="" autocomplete="off">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <br />
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <a href="{{ route('landingdeclaration.application.editAccount',$id) }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button type="submit"class="btn btn-primary btn-sm" onclick="return confirm($('<span>Kemaskini Maklumat Akaun?</span>').text())">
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

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        maxlength: $.validator.format("No akaun mestilah tidak melebihi {0} digit.")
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
    })

    var msg = '{{Session::get('alert')}}';
    var exist = '{{Session::has('alert')}}';
    if(exist){
        alert(msg);
    }
</script>   
@endpush
