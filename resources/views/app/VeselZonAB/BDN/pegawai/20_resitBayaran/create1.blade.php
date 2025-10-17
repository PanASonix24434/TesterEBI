@extends('layouts.app')

@section('content')
<div id="app-content">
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

            <!-- Resit Bayaran Card with Tabs -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Resit Bayaran</h5>
                </div>
                <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3" id="resitTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumat-tab" data-bs-toggle="tab" data-bs-target="#maklumat" type="button" role="tab" aria-controls="maklumat" aria-selected="true">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-akhir-tab" data-bs-toggle="tab" data-bs-target="#laporan-akhir" type="button" role="tab" aria-controls="laporan-akhir" aria-selected="false">Laporan Akhir</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="lpi-tab" data-bs-toggle="tab" data-bs-target="#lpi" type="button" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content p-4 border border-top-0 bg-white" id="resitTabsContent">
                        <!-- Maklumat Permohonan Tab -->
                        <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                            <h5>Maklumat Permohonan</h5>
                            <p>This is the content for Maklumat Permohonan.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-primary" onclick="goToNextTab('maklumat', 'laporan-akhir')">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan Akhir Tab -->
                        <div class="tab-pane fade" id="laporan-akhir" role="tabpanel" aria-labelledby="laporan-akhir-tab">
                            <h5>Laporan Akhir</h5>
                            <p>This is the content for Laporan Akhir.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="goToPrevTab('laporan-akhir', 'maklumat')"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" onclick="goToNextTab('laporan-akhir', 'lpi')">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan LPI Tab -->
                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            <h5>Laporan LPI</h5>
                            <p>This is the content for Laporan LPI.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="goToPrevTab('lpi', 'laporan-akhir')"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" onclick="goToNextTab('lpi', 'status')">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <h5>Status Permohonan</h5>
                            <p>This is the content for Status Permohonan.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="goToPrevTab('status', 'lpi')"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" onclick="goToNextTab('status', 'tindakan')">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <h5>Tindakan</h5>
                            <div class="card-body">
                            <h6 class="section-title" style="font-weight: bold; color: black; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 0%;">Maklumat Pembayaran</h6>
                            <form id="form" method="POST" enctype="multipart/form-data" action="{{ route('mppi-vessel-application-veselzonab.payment-filling.save', $application->id) }}">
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
                                        <div class="col-lg-12 text-lg-center mt-3">
                                            <a href="{{ route('mppi-vessel-application-veselzonab.payment-filling.index') }}" class="btn btn-info btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
                                            <button id="btnSubmit" type="submit" name="action" value="submit" class="btn btn-secondary btn-sm" onclick="return confirm($('<span>Simpan Maklumat Bayaran?</span>').text())">
                                                <i class="fas fa-save"></i> Simpan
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
                                                <a class="btn btn-secondary btn-sm" id="btnAddItem" class="btn btn-primary">Tambah</a>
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
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
    function switchTab(fromTabId, toTabId) {
        // Hide the current tab
        const fromTab = document.getElementById(`${fromTabId}-tab`);
        const fromContent = document.getElementById(fromTabId);
        if (fromTab) fromTab.classList.remove('active');
        if (fromContent) fromContent.classList.remove('show', 'active');

        // Show the new tab and enable it
        const toTab = document.getElementById(`${toTabId}-tab`);
        const toContent = document.getElementById(toTabId);
        if (toTab) {
            toTab.classList.remove('disabled');
            toTab.classList.add('active');
        }
        if (toContent) toContent.classList.add('show', 'active');

        // Trigger Bootstrap's tab show event manually if needed for other plugins
        const tab = new bootstrap.Tab(toTab);
        tab.show();
    }

    function goToNextTab(currentTabId, nextTabId) {
        switchTab(currentTabId, nextTabId);
    }

    function goToPrevTab(currentTabId, prevTabId) {
        switchTab(currentTabId, prevTabId);
    }
</script>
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
