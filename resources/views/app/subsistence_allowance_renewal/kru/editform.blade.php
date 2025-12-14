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
                            <h3 class="mb-0">Permohonan Pembaharuan Elaun Sara Hidup Nelayan Darat</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <ul class="nav nav-tabs" id="custom-content-tab" role="tablist">
                    <li class="nav-item">
                    <a class="nav-link active" id="custom-content-form-tab" data-toggle="pill" href="#custom-content-form" role="tab" aria-controls="custom-content-form" aria-selected="true">Butiran Pemohon</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-work-tab" href="#" role="tab" aria-controls="custom-content-work" aria-selected="false">Butiran Pekerjaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-depandents-tab" href="#" role="tab" aria-controls="custom-content-dependents" aria-selected="false">Butiran Tanggungan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-education-tab" href="#" role="tab" aria-controls="custom-content-education" aria-selected="false">Tahap Pendidikan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-doc-tab" href="#" role="tab" aria-controls="custom-content-doc" aria-selected="false">Dokumen</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" id="custom-content-declaration-tab" href="#" role="tab" aria-controls="custom-content-declaration" aria-selected="false">Perakuan</a>
                    </li>
                </ul>
                <br />
                <div>
                    <form id="form" method="POST" action="{{ route('subsistence-allowance-renewal.application-renewal.updateform') }}">
                        @csrf
                        <input type="hidden" id="application_id" name="application_id" value="{{ $subApplication->id }}">
                        <div class="row">
                            <div class="col-12">
                                <div class="card mb-4">
                                    <div class="card-header bg-primary">
                                        <h4 class="mb-0" style="color:white;">Butiran Pemohon </h4>
                                    </div>
                                    <div class="card-body">
                                        @if ($subApplication->sub_application_status == 'Permohonan Disemak (TIDAK LENGKAP)')
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label>Sebab Tidak Lengkap</label>
                                                    <textarea class="form-control" rows="4" style="background-color: yellow;" disabled>{{ $incompleteLog }}</textarea>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Nama Pemohon :</label>
                                                    <input type="text" class="form-control" id="AppName"  name="fullname" value="{{ Auth::user()->name }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">No Kad Pengenalan :</label>
                                                    <input type="text" class="form-control" id="AppIC" name="icno" value="{{ Auth::user()->username }}" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Umur :</label>
                                                    <input type="text" class="form-control" id="AppAge" value="{{ $age }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Alamat Surat Menyurat :</label>
                                                    <input type="text" class="form-control" id="AppAddress1" name="address1" value="{{ $userProfile != null ? strtoupper($userProfile->address1) : '-Tiada Maklumat Profail-' }}" readonly>
                                                    <input type="text" class="form-control" id="AppAddress2" name="address2" value="{{ $userProfile != null ? strtoupper($userProfile->address2) : '-Tiada Maklumat Profail-' }}" readonly>
                                                    <input type="text" class="form-control" id="AppAddress3" name="address3" value="{{ $userProfile != null ? strtoupper($userProfile->address3) : '-Tiada Maklumat Profail-' }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Daerah :</label>
                                                    <input type="text" class="form-control" id="AppDaerah" value="{{ $userProfile != null ? ($userProfile->district != null ? strtoupper(Helper::getCodeMasterNameById($userProfile->district)) : '-Tiada Daerah-') : '-Tiada Maklumat Profail-' }}" readonly>
                                                    <input type="hidden" name="districtId" value="{{ $userProfile != null ? ($userProfile->district != null ? $userProfile->district : null) : null }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Poskod :</label>
                                                    <input type="text" class="form-control" id="AppPoskod" name="postcode" value="{{ $userProfile != null ? $userProfile->poskod : '-Tiada Maklumat Profail-' }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">Negeri :</label>
                                                    <input type="text" class="form-control" id="AppState" value="{{ $userProfile != null ? ($userProfile->state != null ? strtoupper(Helper::getCodeMasterNameById($userProfile->state)) : '-Tiada Negeri-') : '-Tiada Maklumat Profail-' }}" readonly>
                                                    <input type="hidden" name="stateId" value="{{ $userProfile != null ? ($userProfile->state != null ? $userProfile->state : null) : null }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="col-form-label">No Telefon Rumah/Bimbit :</label>
                                                    <input type="text" class="form-control" id="AppNoTel" name="phoneNo" value="{{ $userProfile != null ? $userProfile->no_phone : '-Tiada Maklumat Profail-' }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                <label for="selNamaBank">Nama Bank : <span style="color:red;">*</span></label>
                                                <select class="form-control select2" id="selNamaBank" name="bank_id" autocomplete="off" required>
                                                    <option value="">-- Sila Pilih --</option>
                                                    @foreach($bank as $st2)
                                                        <option value="{{$st2->id}}"  {{$st2->id == $subApplication->bank_id ? ' selected' : '' }}>{{ strtoupper($st2->name_ms) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <label class="col-form-label">No Akaun Bank : <span style="color:red;">*</span></label>
                                                    <input type="text" class="form-control" id="AppNoAkaun" name="no_account" value="{{$subApplication->no_account ?? ''}}" maxlength="20" required>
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
                                                        <option value="{{$st1->id}}" {{$st1->id == $subApplication->state_bank_id ? ' selected' : '' }}>{{ strtoupper($st1->name_ms) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <br />
                                                <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                    <a href="{{ route('subsistence-allowance-renewal.application-renewal.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm($('<span>Simpan Permohonan?</span>').text())">
                                                        <i class="fas fa-save"></i> {{ __('app.save_next') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        // minlength: $.validator.format("Poskod mestilah {0} digit.")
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

    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });
</script>
@endpush
