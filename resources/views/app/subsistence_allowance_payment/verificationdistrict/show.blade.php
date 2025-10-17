@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Page header -->
                        <div class="mb-8">
                            <h3 class="mb-0">Pengesahan Akaun Elaun Sara Hidup Nelayan Darat</h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Pengesahan Daerah</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Pemohon</label>
                                            <input type="text" class="form-control" value="{{ $applicant->name }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>No. Kad Pengenalan</label>
                                            <input type="text" class="form-control" value="{{ $applicant->username }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Pejabat Permohonan</label>
                                            <input type="text" class="form-control" value="{{ $entity->entity_name }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Status Pembayaran</label>
                                            <input type="text" class="form-control" value="{{ strtoupper($monthly->payment_status) }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label class="col-form-label">Bulan :</label>
                                            <input type="text" class="form-control" value="{{ Carbon\Carbon::create($monthly->year, $monthly->month, 1)->isoFormat('MMMM') }} {{ $monthly->year }}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <br/>
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active disabled" id="main-tab" data-bs-toggle="tab" href="#main" role="tab"
                                        aria-controls="main" aria-selected="true">Maklumat Bank Utama</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="secondary-tab" data-bs-toggle="tab" href="#secondary" role="tab"
                                        aria-controls="secondary" aria-selected="false">Maklumat Bank Sekunder</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="doc-tab" data-bs-toggle="tab" href="#doc" role="tab"
                                        aria-controls="doc" aria-selected="false">Maklumat Dokumen</a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a class="nav-link disabled" id="log-tab" data-bs-toggle="tab" href="#log" role="tab"
                                        aria-controls="log" aria-selected="false">Status Permohonan</a>
                                    </li> -->
                                    <li class="nav-item">
                                        <a class="nav-link disabled" id="action-tab" data-bs-toggle="tab" href="#action" role="tab"
                                        aria-controls="action" aria-selected="false">Tindakan</a>
                                    </li>
                                </ul>
                                <div class="row">
                                    <div class="tab-content p-4" id="tabContent">
                                        <div class="tab-pane fade show active" id="main" role="tabpanel" aria-labelledby="main-tab">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label>Akaun Bank Utama Sebelum :</label>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selPrevBank1">Nama Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->prev_bank_id != null ? Helper::getCodeMasterNameById($bankAccChange->prev_bank_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="prevNoAkaun1">No Akaun Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->prev_no_account ?? '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selPrevBank1State">Cawangan Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->prev_bank_state_id != null ? Helper::getCodeMasterNameById($bankAccChange->prev_bank_state_id) : '-' }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label>Akaun Bank Utama Terkini :</label>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selCurBank1">Nama Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->new_bank_id != null ? Helper::getCodeMasterNameById($bankAccChange->new_bank_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="curNoAkaun1">No Akaun Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->new_no_account ?? '-' }}" autocomplete="off" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selCurBank1State">Cawangan Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->new_bank_state_id != null ? Helper::getCodeMasterNameById($bankAccChange->new_bank_state_id) : '-' }}" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                <div class="col-12 text-center">
                                                    <a href="{{ route('subsistenceallowancepayment.verificationdistrict.index') }}" class="btn btn-dark btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                    <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="secondary-tab"><i class="fas fa-arrow-right"></i> Seterusnya</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="secondary" role="tabpanel" aria-labelledby="secondary-tab">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label>Akaun Bank Sekunder Sebelum :</label>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selPrevBank2">Nama Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->prev_bank2_id != null ? Helper::getCodeMasterNameById($bankAccChange->prev_bank2_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="prevNoAkaun2">No Akaun Bank</label>
                                                        <input type="text" class="form-control" id="prevNoAkaun2" name="prevNoAkaun2" maxlength="20" value="{{ $bankAccChange->prev_no_account2 ?? '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selPrevBank2State">Cawangan Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->prev_bank2_state_id != null ? Helper::getCodeMasterNameById($bankAccChange->prev_bank2_state_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="prevBank2OwnerIc">Kad Pengenalan Pemilik Akaun </label>
                                                        <input type="text" class="form-control" id="prevBank2OwnerIc" name="prevBank2OwnerIc" maxlength="12" value="{{ $bankAccChange->prev_bank2_owner_ic ?? '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="prevBank2OwnerName">Nama Pemilik Akaun </label>
                                                        <input type="text" class="form-control" id="prevBank2OwnerName" name="prevBank2OwnerName" value="{{ $bankAccChange->prev_bank2_owner_name ?? '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="prevBank2OwnerRelation">Hubungan Dengan Pemilik Akaun </label>
                                                        <input type="text" class="form-control" id="prevBank2OwnerRelation" name="prevBank2OwnerRelation" value="{{ $bankAccChange->prev_bank2_owner_relation ?? '-' }}" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label>Akaun Bank Sekunder Terkini :</label>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selCurBank2">Nama Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->new_bank2_id != null ? Helper::getCodeMasterNameById($bankAccChange->new_bank2_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="curNoAkaun2">No Akaun Bank</label>
                                                        <input type="text" class="form-control" id="curNoAkaun2" name="curNoAkaun2" maxlength="20" value="{{ $bankAccChange->new_no_account2 ?? '-' }}" autocomplete="off" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="selCurBank2State">Cawangan Bank</label>
                                                        <input type="text" class="form-control" value="{{ $bankAccChange->new_bank2_state_id != null ? Helper::getCodeMasterNameById($bankAccChange->new_bank2_state_id) : '-' }}" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="curBank2OwnerIc">Kad Pengenalan Pemilik Akaun</label>
                                                        <input type="text" class="form-control" id="curBank2OwnerIc" name="curBank2OwnerIc" maxlength="12" value="{{ $bankAccChange->new_bank2_owner_ic ?? '-' }}" autocomplete="off" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="curBank2OwnerName">Nama Pemilik Akaun</label>
                                                        <input type="text" class="form-control" id="curBank2OwnerName" name="curBank2OwnerName" style="text-transform: uppercase" value="{{ $bankAccChange->new_bank2_owner_name ?? '-' }}" autocomplete="off" disabled>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="col-form-label" for="curBank2OwnerRelation">Hubungan Dengan Pemilik Akaun</label>
                                                        <input type="text" class="form-control" id="curBank2OwnerRelation" name="curBank2OwnerRelation" style="text-transform: uppercase" value="{{ $bankAccChange->new_bank2_owner_relation ?? '-' }}" autocomplete="off" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                <div class="col-12 text-center">
                                                    <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="main-tab"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                    <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="doc-tab"><i class="fas fa-arrow-right"></i> Seterusnya</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="doc" role="tabpanel" aria-labelledby="doc-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label class="col-form-label">Senarai Dokumen:</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 table-responsive">
                                                    <table class="table table-bordered">
                                                        <thead>
                                                            <tr>
                                                                <th style="width:1%;">Bil</th>
                                                                <th>Tarikh Dicipta</th>
                                                                <th>Dokumen</th>
                                                                <th>Tindakan Oleh</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="listDoc">
                                                            @if (!$docs->isEmpty())
                                                                @php
                                                                    $count = 0;
                                                                @endphp
                                                                @foreach ($docs as $doc)
                                                                    <tr>
                                                                        <td>{{++$count}}</td>
                                                                        <td>{{$doc->created_at->format('d/m/Y h:i:s A')}}</td>
                                                                        <td><a href="{{ route('landinghelper.previewEshBankDoc', $doc->id) }}" target="_blank">{{$doc->description}}</a></td>
                                                                        <td>{{strtoupper(Helper::getUsersNameById($doc->created_by))}}</td>
                                                                    </tr>
                                                                @endforeach
                                                            @else
                                                                <tr>
                                                                    <td colspan="4" style="text-align: center;">-Tiada Dokumen-</td>
                                                                </tr>
                                                            @endif
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <br/>
                                            <div class="row">
                                                <div class="col-12 text-center">
                                                    <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="secondary-tab"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                    <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="action-tab"><i class="fas fa-arrow-right"></i> Seterusnya</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="action" role="tabpanel" aria-labelledby="action-tab">
                                            <form id="form" method="POST" action="{{ route('subsistenceallowancepayment.verificationdistrict.update', $id) }}">
                                                @csrf
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label for="selBankWillBeUsed">Bank Yang Akan Digunakan</label>
                                                            <select class="form-control select2" id="selBankWillBeUsed" name="selBankWillBeUsed" autocomplete="off" disabled>
                                                                @if ($bankAccChange->bank_will_be_used == 'Primary')
                                                                    <option value="">Utama</option>
                                                                @elseif ($bankAccChange->bank_will_be_used == 'Secondary')
                                                                    <option value="">Sekunder</option>
                                                                @else
                                                                    <option value="">-- Tiada --</option>
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <h5 class="text-primary"><b>Pengesahan</b></h5>
                                                    <div class="col-12">
                                                        <div class="mb-3">
                                                            <strong>Tindakan :</strong>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="applicationStatus" id="valid" value="valid" required>
                                                                <label class="form-check-label" for="valid">Sah</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio" name="applicationStatus" id="notvalid" value="notvalid">
                                                                <label class="form-check-label" for="notvalid">Tidak Sah</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div>
                                                            <label for="remark" class="form-label">Ulasan:</label>
                                                            <textarea class="form-control" id="remark" name = "remark" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <br/>
                                                <div class="row">
                                                    <div class="col-12 text-center">
                                                        <a class="btn btn-dark btn-sm next-tab-btn" data-next-tab="doc-tab"><i class="fas fa-arrow-left"></i> Kembali</a>
                                                        <button id="btnSubmit" type="submit" class="btn btn-success btn-sm" onclick="return confirm($('<span>Hantar Pengesahan?</span>').text())">
                                                            <i class="fas fa-paper-plane"></i> Hantar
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
@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script type="text/javascript">
    $.extend($.validator.messages, {
        required: "Medan ini diperlukan", // New default required message
        // step: "Hanya 2 tempat perpuluhan dibenarkan", // New default required message
        // minlength: $.validator.format("Poskod mestilah {0} digit.")
        // email: "Please enter a valid email address.",
    });

    const nextTabButtons = document.querySelectorAll('.next-tab-btn');
    const tabList = document.getElementById('myTab');

    nextTabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const nextTabId = this.dataset.nextTab;
            const nextTabTrigger = tabList.querySelector(`#${nextTabId}`);

            if (nextTabTrigger) {
            const nextTabBootstrap = bootstrap.Tab.getOrCreateInstance(nextTabTrigger);
            nextTabBootstrap.show();
            }
        });
    });

    $(document).on('input', "input[type=text]", function () {
        $(this).val(function (_, val) {
            return val.toUpperCase();
        });
    });
    
    function toggleDetails(detailsId, button) {
        var details = document.getElementById(detailsId);
        if (details.style.display === "none") {
        details.style.display = "block";
        button.innerHTML = '<i class="fas fa-angle-up"></i>';
        } else {
        details.style.display = "none";
        button.innerHTML = '<i class="fas fa-angle-down"></i>';
        }
    }
    
    $(document).ready(function () {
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

        $('input[type=radio][name=applicationStatus]').change(function() {
            $('#btnSubmit').prop("disabled",false);
            if ($(this).val()=='supported') {
                $('#remark').prop("required",false);
            }else if ($(this).val()=='notSupported' || $(this).val()=='incomplete'){
                $('#remark').prop("required",true);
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
