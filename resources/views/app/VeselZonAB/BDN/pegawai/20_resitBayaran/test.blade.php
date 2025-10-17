@extends('layouts.app')


<style>
    .select2-container--open {
        z-index: 2000;
    } 
</style>
@section('content')

    <!-- Page Content -->
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Maklumat Resit Bayaran</h3>
                            <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
                        </div>
                    </div>
                    <div class="col-md-6"></div>
                </div>

                <!-- Applicant Information Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 applicant-info-item">
                                <p class="info-label">Nama Pemohon/ Syarikat:</p>
                                <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                            </div>
                            <div class="col-md-6 applicant-info-item">
                                <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                                <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                            </div>
                            <div class="col-md-6 applicant-info-item">
                                <p class="info-label">Vessel:</p>
                                <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                            </div>
                            <div class="col-md-6 applicant-info-item">
                                <p class="info-label">Zon Tangkapan:</p>
                                <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                            </div>
                            <div class="col-md-6 applicant-info-item">
                                <p class="info-label">No Perolehan:</p>
                                <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0" style="color:white;">Resit Bayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="card-body">
                            <p class="section-title" style="font-weight: bold; color: black; padding-bottom: 5px; margin-bottom: 0%; font-size: 1rem;">Maklumat Pembayaran</p>
                            <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('mppi-vessel-application-veselzonab.payment-filling.submit', $application->id) }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="paymentReceiptNo">Nombor Resit Bayaran <span style="color: red;">*</span></label>
                                                <input type="text" name="paymentReceiptNo" class="form-control" id="paymentReceiptNo" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="kadPengenalanDoc">Resit Bayaran <span style="color: red;">*</span></label>
                                                <div class="input-group">
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="paymentReceipt" name="paymentReceipt" required>
                                                        <label class="custom-file-label" for="paymentReceipt">Pilih Fail</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12 table-responsive">
                                            <div class="form-group">
                                                <label class="col-form-label">Senarai Item:</label>
                                                <button type="button" class="btn btn-secondary btn-sm float-right" data-bs-toggle="modal" data-bs-target="#itemModal">
                                                    <i class="fas fa-plus"></i>
                                                    Tambah Item
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-sm-12 table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                <tr>
                                                    <th>Item Bayaran</th>
                                                    <th>RM</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                                </thead>
                                                <tbody id="listItem">
                                            </table>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 d-flex justify-content-end gap-2 mt-3">
                                            <a href="{{ route('mppi-vessel-application-veselzonab.payment-filling.index') }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button id="btnSubmit" type="submit" name="action" value="submit" class="btn btn-secondary btn-sm" onclick="return confirm($('<span>Hantar Maklumat Bayaran?</span>').text())">
                                                 <i class="fas fa-paper-plane"></i> Hantar
                                             </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <!-- Modal -->
                            <div class="modal fade" id="itemModal" tabindex="-1" role="dialog" aria-labelledby="itemModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="itemModalLabel">Tambah Item</h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form id="modalForm">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label>Item Bayaran <span style="color: red;">*</span></label>
                                                            <select class="form-control select2" id="selItemType" name="selItemType" style="width: 100%;" required>
                                                                <option selected="selected" value="">- Sila Pilih -</option>
                                                                @foreach ($paymentItems as $paymentItem)
                                                                    <option value="{{$paymentItem}}">{{$paymentItem}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label for="amount">Bayaran (RM) <span style="color: red;">*</span></label>
                                                            <input type="number" name="amount" class="form-control" id="amount" step=".01" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <a class="btn btn-info btn-sm" data-bs-dismiss="modal">Kembali</a>
                                                <a class="btn btn-secondary btn-sm" id="btnAddItem" class="btn btn-primary">Hantar</a>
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

@endsection

@push('scripts')
    <script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script type="text/javascript">
        bsCustomFileInput.init();  
        $(document).ready(function () {
            var validator = $( "#modalForm" ).validate();
            $("#btnAddItem").click(function() {
                validator.form();

                //get container
                var ItemTypeSel = $('#selItemType option:selected');
                var AmountNum = $('#amount');

                //get input
                var addedItemTypeSel = ItemTypeSel.val();
                var addedItemTypeSelText = ItemTypeSel.text();
                var addedAmountNum = AmountNum.val();

                //clear input
                $('#selItemType').val(null).trigger('change');;
                AmountNum.val('');

                //addrow
                // var rowCount = $('#listItem tr').length;
                // <td>${rowCount+1}</td>
                $('#listItem:last').append(`
                <tr>
                    <td>
                        <input type="hidden" name="item_id[]" value="${addedItemTypeSel}" />${addedItemTypeSelText}
                    </td>
                    <td>
                        <input type="hidden" name="amount[]" value="${addedAmountNum}" />
                        ${addedAmountNum}
                    </td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-tr"><i class="fas fa-trash"></i></button></td>
                </tr>
                `);

                $('#itemModal').modal('hide');
            });

        });

        $(document).on('click', '.remove-tr', function() {
            $(this).parents('tr').remove();
        });

        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }

        //Peranan tidak dipilih
        var msg2 = '{{Session::get('alert2')}}';
        var exist2 = '{{Session::has('alert2')}}';
        if(exist2){
            alert(msg2);
        }

    </script>
@endpush
