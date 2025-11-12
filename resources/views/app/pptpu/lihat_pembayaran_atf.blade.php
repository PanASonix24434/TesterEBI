@extends('layouts.app_new_ui')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        ul.timeline {
            list-style-type: none;
            position: relative;
        }
        ul.timeline:before {
            content: ' ';
            background: #d4d9df;
            display: inline-block;
            position: absolute;
            left: 29px;
            width: 2px;
            height: 100%;
            z-index: 400;
        }
        ul.timeline > li {
            margin: 20px 0;
            padding-left: 50px;
        }
        ul.timeline > li:before {
            content: ' ';
            background: white;
            display: inline-block;
            position: absolute;
            border-radius: 50%;
            border: 3px solid #22c0e8;
            left: 20px;
            width: 20px;
            height: 20px;
            z-index: 400;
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
                            <h3 class="mb-0">Input Bayaran ATF</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <!-- <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Semakan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Permohonan Tukar Peralatan Menangkap Ikan Utama - Tradisi</li>
                                </ol>
                            </nav> -->
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <!-- Card -->
                        <div class="card mb-10">
                            <!-- Tab content -->
                            <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                    role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                    <div class="tab-content p-4" id="myTabContent">
                                        <div class="row">
                                                <div class="row mb-3">
                                                    <div class="col-6 mb-2">
                                                        <label for="no_pendaftaran_vessel" class="form-label fw-bold">No. Pendaftaran Vesel</label>
                                                        <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control fs-5 fw-bold" value="{{ $applications->vessel_no ?? '' }}" readonly>
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label for="vessel_owner" class="form-label">Di Mohon Oleh</label>
                                                        <input type="text" id="vessel_owner" name="vessel_owner" class="form-control fs-5" value="{{ trim((($role ?? '') . ' - ' . ($applications->user_name ?? ''))) }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-6 mb-2">
                                                        <label for="no_pendaftaran_vessel" class="form-label fw-bold">Nama Pemilik</label>
                                                        <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control fs-5" value="{{ $applications->user_name ?? '' }}" readonly>
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label for="no_kp_pemilik_vessel" class="form-label">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
                                                        <input type="text" id="no_kp_pemilik_vessel" name="no_kp_pemilik_vessel" class="form-control fs-5" value="{{ $applications->nokp ?? '' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">

                                                    <div class="col-6 mb-2">
                                                        <label for="no_rujukan_permohonan" class="form-label">No. Rujukan</label>
                                                        <input type="text" id="no_rujukan_permohonan" name="no_rujukan_permohonan" class="form-control fs-5" value="{{ $applications->no_rujukan ?? '' }}" readonly>
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label for="tarikh_permohonan" class="form-label">Tarikh Permohonan</label>
                                                        <input type="text" id="tarikh_permohonan" name="tarikh_permohonan" class="form-control fs-5" value="{{ $applications->created_at ? \Carbon\Carbon::parse($applications->created_at)->format('d-m-Y h:i:s a') : '' }}" readonly>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-6 mb-2">
                                                        <label for="kawasan_tangkapan_asal" class="form-label">Kawasan Tangkapan Asal</label>
                                                        <input type="text" id="kawasan_tangkapan_asal" name="kawasan_tangkapan_asal" class="form-control" value="{{ $atf->place_original_fishing ?? '' }}" readonly>
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label for="kawasan_tangkapan_dimohon" class="form-label">Kawasan Tangkapan yang Dimohon</label>
                                                        <input type="text" id="kawasan_tangkapan_dimohon" name="kawasan_tangkapan_dimohon" class="form-control" value="{{ $atf->place_change_fishing ?? '' }}" readonly>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-6 mb-2">
                                                        <label for="spesis_ikan_asal" class="form-label">Spesis Ikan Asal</label>
                                                        <input type="text" id="spesis_ikan_asal" name="spesis_ikan_asal" class="form-control" value="{{ $atf->fish_species_origin ?? '' }}" readonly>
                                                    </div>
                                                    <div class="col-6 mb-2">
                                                        <label for="spesis_ikan_dimohon" class="form-label">Spesis Ikan yang Dimohon</label>
                                                        <input type="text" id="spesis_ikan_dimohon" name="spesis_ikan_dimohon" class="form-control" value="{{ $atf->fish_species_fishing_request ?? '' }}" readonly>
                                                    </div>
                                                </div>

                                        </div>

                                        <br>

                                        <div class="row">
                                            <div class="col-12 mb-2">

                                                <div class="tab-content p-4" id="myTabContent">

                                                    <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                                        <div id="receiptSection" class="tab-pane-content">


                                                            <div class="card-header mb-3 pl-0 d-flex align-items-end">
                                                        <div> <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
                                                            <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item (draf).</small></div>
                                                        <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">Tambah Resit</button> <!-- ms-auto -->

                                                        </div>

                                                        <div id="rcp_receipts_wrap"></div>

                                                        <hr class="my-3">
                                                        <div class="d-flex justify-content-end">
                                                            <div class="text-end">
                                                            <div class="fw-bold">Jumlah Semua Resit (RM)</div>
                                                            <input type="text" id="grand_total" class="form-control text-end" readonly value="0.00">
                                                            </div>
                                                        </div>
                                                        </div>

                                                        <!-- MODAL: Tambah Item -->
                                                        <div class="modal fade" id="rcp_modal" tabindex="-1" aria-labelledby="rcp_modal_label" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                <div class="modal-header py-2">
                                                                    <h5 class="modal-title" id="rcp_modal_label">Tambah Item</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                    <label class="form-label fw-bold mb-1">Item / Perihal <span class="text-danger">*</span></label>
                                                                    <input type="text" id="rcp_item_desc" class="form-control" placeholder="Contoh: ENJIN 4 STROKE MODEL F115" required>
                                                                    </div>
                                                                    <div class="mb-0">
                                                                    <label class="form-label fw-bold mb-1">Amaun (RM) <span class="text-danger">*</span></label>
                                                                    <input type="number" id="rcp_item_amt" class="form-control" min="0" step="0.01" placeholder="0.00" required>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer py-2">
                                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="button" class="btn btn-primary" id="rcp_btn_insert" data-bs-dismiss="modal">
                                                                    <i class="fa fa-check me-1"></i> Masukkan
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            @if(count($dataPembayaran) > 0)
                                                                <div class="col-12 mt-4">
                                                                    <h5 class="fw-bold mb-0">Maklumat Bayaran</h5>
                                                                    <small class="text-muted">Senarai butiran pembayaran oleh pemohon</small>
                                                                    <hr>

                                                                    <div class="rounded border p-1">
                                                                        <table class="table-borderless table">
                                                                            <thead class="table-primary">
                                                                                <tr>
                                                                                    <th style="width: 5%;">Bil</th>
                                                                                    <th style="width: 25%;">No. Resit</th>
                                                                                    <th style="width: 25%;">Tarikh Resit</th>
                                                                                    <th style="width: 55%;">Item</th>
                                                                                    <th style="width: 55%;">RM</th>
                                                                                    <th style="width: 20%;">Bukti Bayaran</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach($dataPembayaran as $payment)
                                                                                    <tr>
                                                                                        <td>{{ $loop->iteration }}</td>
                                                                                        <td>{{ $payment['receipt_no'] ?? '-' }}</td>
                                                                                        <td>{{ $payment['receipt_date'] ? \Carbon\Carbon::parse($payment['receipt_date'])->format('d-m-Y') : '-' }}</td>
                                                                                        <td>@php

                                                                                                echo '<ul class="mb-0 ps-3">';
                                                                                                foreach($payment['items'] as $it) {
                                                                                                        echo '<li>' . $it['description'] . ' - RM ' . number_format($it['amount'], 2) . '</li>';
                                                                                                }
                                                                                                echo '</ul>';

                                                                                            @endphp
                                                                                        </td>
                                                                                        <td>{{ number_format($payment['total_amount'] ?? 0, 2) }}</td>
                                                                                        <td>
                                                                                            @if($payment['attachment_path'])
                                                                                                <a href="{{ asset('storage/'receipts/' . $payment['attachment_path']) }}" target="_blank" class="btn btn-sm btn-primary ms-1" title="Lihat Fail">
                                                                                                    <i class="fa fa-search"></i>
                                                                                                </a>
                                                                                            @else
                                                                                                -
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>


                                                        <div class="card-footer bg-white mt-4">
                                                            <div class="d-flex justify-content-end gap-2">

                                                                <button type="button" id="submitBtn" class="btn btn-success">
                                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                                </button>
                                                            </div>
                                                        </div>
                                                        @if(count($dataPembayaran) > 0)
                                                            <div class="col-12 mt-4">
                                                                <h5 class="fw-bold mb-0">Maklumat Bayaran</h5>
                                                                <small class="text-muted">Senarai butiran pembayaran oleh pemohon</small>
                                                                <hr>

                                                                <div class="rounded border p-1">
                                                                    <table class="table-borderless table">
                                                                        <thead class="table-primary">
                                                                            <tr>
                                                                                <th style="width: 5%;">Bil</th>
                                                                                <th style="width: 25%;">No. Resit</th>
                                                                                <th style="width: 25%;">Tarikh Resit</th>
                                                                                <th style="width: 55%;">Item</th>
                                                                                <th style="width: 55%;">RM</th>
                                                                                <th style="width: 20%;">Bukti Bayaran</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach($dataPembayaran as $payment)
                                                                                <tr>
                                                                                    <td>{{ $loop->iteration }}</td>
                                                                                    <td>{{ $payment['receipt_no'] ?? '-' }}</td>
                                                                                    <td>{{ $payment['receipt_date'] ? \Carbon\Carbon::parse($payment['receipt_date'])->format('d-m-Y') : '-' }}</td>
                                                                                    <td>@php

                                                                                            echo '<ul class="mb-0 ps-3">';
                                                                                            foreach($payment['items'] as $it) {
                                                                                                    echo '<li>' . $it['description'] . ' - RM ' . number_format($it['amount'], 2) . '</li>';
                                                                                            }
                                                                                            echo '</ul>';

                                                                                        @endphp
                                                                                    </td>
                                                                                    <td>{{ number_format($payment['total_amount'] ?? 0, 2) }}</td>
                                                                                    <td>
                                                                                        @if($payment['attachment_path'])
                                                                                            <a href="{{ asset('receipts/' . $payment['attachment_path']) }}" target="_blank" class="btn btn-sm btn-primary ms-1" title="Lihat Fail">
                                                                                                <i class="fa fa-search"></i>
                                                                                            </a>
                                                                                        @else
                                                                                            -
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                            </div>

                                                            <div class="col-12 mt-4">

                                                                <h5 class="fw-bold mb-0">Butiran ATF</h5>
                                                                <small class="text-muted">Maklumat RFMO & Tarikh Serahan Sijil ATF</small>
                                                                <hr>

                                                                <form id="rfmoForm">
                                                                    @csrf
                                                                    <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                    <div class="row">

                                                                        <div class="col-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label for="no_pendaftaran_rfmo">No. Pendaftaran RFMO</label>
                                                                                <input type="text" class="form-control" id="no_pendaftaran_rfmo" name="no_pendaftaran_rfmo">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-6 mb-2">
                                                                            <div class="form-group">
                                                                                <label for="tarikh_serahan_sijil_atf">Tarikh Serahan Sijil ATF</label>
                                                                                <input type="date" class="form-control" id="tarikh_serahan_sijil_atf" name="tarikh_serahan_sijil_atf">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 text-lg-right mb-2">
                                                                            <button type="button" class="btn btn-primary btn-sm" id="addSerahanAtf">Simpan</button>
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                                @if($atf->rfmo_number || $atf->date_return_old_atf)
                                                                <div class="col-12">
                                                                    <label class="form-label text-primary">Maklumat RFMO & Tarikh Serahan Sijil ATF Terdahulu</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    <table class="table table-bordered">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="width: 50%;">No. Pendaftaran RFMO</th>
                                                                                <th style="width: 50%;">Tarikh Serahan Sijil ATF</th>
                                                                                <th style="width: 50%;">Cetakkan ATF</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>{{ $atf->rfmo_number ?? '-' }}</td>
                                                                                <td>{{ $atf->date_return_old_atf ? \Carbon\Carbon::parse($atf->date_return_old_atf)->format('d-m-Y') : '-' }}</td>
                                                                                <td>
                                                                                    <a href="{{ route('pptpu.atf', [$applications->id, $applications->user_id]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                                                                                    <i class="fa fa-print"></i> </a>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                @endif
                                                            </div>
                                                        @endif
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
                <a href="{{ route('pelesenan2.perikanan_marin') }}">
                    <button type="button" class="btn btn-dark">
                        <i class="fa fa-arrow-left"></i> Kembali
                    </button>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>

<script type="text/javascript">

(function() {
    const container = document.getElementById('rcp_receipts_wrap');
    const btnAdd = document.getElementById('btnAddReceipt');
    const modalEl = document.getElementById('rcp_modal');
    const descInput = document.getElementById('rcp_item_desc');
    const amtInput = document.getElementById('rcp_item_amt');
    const insBtn = document.getElementById('rcp_btn_insert');
    const grandTotal = document.getElementById('grand_total');

    let receipt = []; // [{id, no, date, fileName, items:[{desc, amount}]}]
    let activeReceiptId = null;

    const toFixed2 = n => (Math.round((Number(n) || 0) * 100) / 100).toFixed(2);
    const uid = () => 'r' + Math.random().toString(36).slice(2, 9);
    const sumItems = items => items.reduce((s, it) => s + (Number(it.amount) || 0), 0);

    // Build one receipt card
    function buildReceiptCard(r, index) {
        const card = document.createElement('div');
        card.className = 'card mb-3';
        card.dataset.receiptId = r.id;

        card.innerHTML = `
        <input type="hidden" name="id_application" value="{{ $applications->id }}">
        <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
        <div class="card-header d-flex align-items-center">
            <div><strong>Resit #<span data-field="idx">${index + 1}</span></strong></div>
            <div class="d-flex gap-2 ms-auto">
                <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-item" data-receipt="${r.id}">
                    <i class="fa fa-plus me-1"></i> Item
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-receipt" data-receipt="${r.id}">
                    <i class="fa fa-trash"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="rounded border p-2 mb-3">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="col-md-3 table-primary">No. Resit <span class="text-danger">*</span></td>
                            <td>
                                <input type="text" class="form-control" data-field="no" name="receipt[${index}][no]" value="${r.no || ''}" placeholder="Contoh: R-2025-000123" required>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                            <td>
                                <input type="date" class="form-control" data-field="date" name="receipt[${index}][date]" value="${r.date || ''}" required>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                            <td>
                                <input type="file" class="form-control" data-field="file" name="receipt[${index}][file]" accept=".jpg,.jpeg,.png,.pdf" required>
                                <div data-field="fileName" class="form-text text-muted mt-1">-</div>
                                <div class="form-text text-muted mt-1">Format: JPG, JPEG, PNG, PDF. Maks 10MB.</div>
                            </td>
                        </tr>
                        <tr>
                            <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                            <td>
                                <input type="number" class="form-control text-end" data-field="total" name="receipt[${index}][total]" readonly required value="${toFixed2(sumItems(r.items))}">
                                <small class="text-muted">Jumlah dikira daripada senarai item.</small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="rounded border p-2">
                <table class="table table-borderless align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th style="width:60px;">Bil.</th>
                            <th>Item / Perihal</th>
                            <th style="width:200px;" class="text-end">Amaun (RM)</th>
                            <th style="width:120px;">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody data-field="tbody"></tbody>
                </table>
            </div>
        </div>
    `;

        refreshReceiptTable(r, card, index);
        return card;
    }

    // Refresh only the items table + total for a specific card
    function refreshReceiptTable(r, card, receiptIndex) {
        const tbody = card.querySelector('tbody[data-field="tbody"]');
        tbody.innerHTML = r.items.map((it, i) => `
            <tr>
                <td class="text-center">${i + 1}</td>
                <td>
                    ${(it.desc || '').toString().toUpperCase()}
                    <input type="hidden" name="receipt[${receiptIndex}][items][${i}][desc]" value="${(it.desc || '').toString().toUpperCase()}">
                </td>
                <td class="text-end">
                    ${toFixed2(it.amount)}
                    <input type="hidden" name="receipt[${receiptIndex}][items][${i}][amount]" value="${toFixed2(it.amount)}">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');

        card.querySelector('input[data-field="total"]').value = toFixed2(sumItems(r.items));
    }

    // Update grand total
    function updateGrandTotal() {
        const g = receipt.reduce((s, r) => s + sumItems(r.items), 0);
        grandTotal.value = toFixed2(g);
    }

    // Reindex names
    function reindexNames() {
        const cards = [...container.querySelectorAll('.card')];
        cards.forEach((card, newIdx) => {
            card.querySelector('[data-field="idx"]').textContent = String(newIdx + 1);

            const noEl = card.querySelector('input[data-field="no"]');
            const dateEl = card.querySelector('input[data-field="date"]');
            const fileEl = card.querySelector('input[data-field="file"]');
            const totalEl = card.querySelector('input[data-field="total"]');

            if (noEl) noEl.name = `receipt[${newIdx}][no]`;
            if (dateEl) dateEl.name = `receipt[${newIdx}][date]`;
            if (fileEl) fileEl.name = `receipt[${newIdx}][file]`;
            if (totalEl) totalEl.name = `receipt[${newIdx}][total]`;

            const rid = card.dataset.receiptId;
            const r = receipt.find(x => x.id === rid);
            if (r) refreshReceiptTable(r, card, newIdx);
        });
        updateGrandTotal();
    }

    // --- Events ---
    btnAdd.addEventListener('click', () => {
        const r = { id: uid(), no: '', date: '', fileName: '', items: [] };
        receipt.push(r);
        const card = buildReceiptCard(r, receipt.length - 1);
        container.appendChild(card);
        updateGrandTotal();
    });

    container.addEventListener('click', (e) => {
        const btn = e.target.closest('button');
        if (!btn) return;

        const action = btn.dataset.action;
        const rid = btn.dataset.receipt;

        if (action === 'remove-receipt') {
            const idx = receipt.findIndex(x => x.id === rid);
            if (idx >= 0) {
                receipt.splice(idx, 1);
                const card = container.querySelector(`.card[data-receipt-id="${rid}"]`);
                if (card) card.remove();
                reindexNames();
            }
        }

        if (action === 'add-item') {
            activeReceiptId = rid;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
            setTimeout(() => descInput.focus(), 120);
        }

        if (action === 'remove-item') {
            const index = Number(btn.dataset.index);
            const r = receipt.find(x => x.id === rid);
            if (!r || !Number.isInteger(index)) return;

            r.items.splice(index, 1);

            const card = btn.closest('.card');
            const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
            refreshReceiptTable(r, card, receiptIndex);
            updateGrandTotal();
        }
    });

    // Input updates
    container.addEventListener('input', (e) => {
        const el = e.target;
        const card = el.closest('.card');
        if (!card) return;
        const rid = card.dataset.receiptId;
        const r = receipt.find(x => x.id === rid);
        if (!r) return;

        const field = el.dataset.field;
        if (field === 'no') r.no = el.value;
        if (field === 'date') r.date = el.value;
    });

    // File upload validation
    container.addEventListener('change', (e) => {
        const el = e.target;
        if (el.type !== 'file') return;
        const card = el.closest('.card');
        const rid = card?.dataset.receiptId;
        const r = receipt.find(x => x.id === rid);
        if (!r) return;

        const f = el.files && el.files[0];
        if (!f) {
            r.fileName = '';
            card.querySelector('[data-field="fileName"]').textContent = '-';
            return;
        }

        const okType = /pdf|png|jpg|jpeg/i.test(f.type) || /\.(pdf|png|jpe?g)$/i.test(f.name);
        const okSize = f.size <= (10 * 1024 * 1024);
        if (!okType || !okSize) {
            alert('Fail tidak sah. Hanya PDF/JPG/PNG dan maks 10MB.');
            el.value = '';
            return;
        }
        r.fileName = f.name;
        card.querySelector('[data-field="fileName"]').textContent = f.name;
    });

    // Modal insert item
    insBtn.addEventListener('click', () => {
        const desc = (descInput.value || '').trim();
        const amtRaw = amtInput.value;
        const amt = amtRaw === '' ? 0 : Number(amtRaw);

        const r = receipt.find(x => x.id === activeReceiptId);
        if (!r) return;
        if (!desc && (amtRaw === '')) return;

        r.items.push({
            desc: desc.toUpperCase(),
            amount: toFixed2(amt)
        });

        const card = container.querySelector(`.card[data-receipt-id="${r.id}"]`);
        const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
        refreshReceiptTable(r, card, receiptIndex);
        updateGrandTotal();

        descInput.value = '';
        amtInput.value = '';
    });

    // Init with one blank receipt
    const first = { id: uid(), no: '', date: '', fileName: '', items: [] };
    receipt.push(first);
    container.appendChild(buildReceiptCard(first, 0));
    updateGrandTotal();
})();

$(document).ready(function() {
    let storedRows = JSON.parse(getCookie('paymentRows') || "[]");

    storedRows.forEach((row, index) => {
        let fileCell = row.fileName ? row.fileName : '-';
        let newRow = `
            <tr>
                <td>${index + 1}</td>
                <td>${row.item}</td>
                <td>${parseFloat(row.jumlah).toFixed(2)}</td>
                <td>${fileCell}</td>
            </tr>
        `;
        $('#itemsTable tbody').append(newRow);

        $('#ulasan_section').show();
    });
});

$(document).ready(function() {
    let storedRows = JSON.parse(getCookie('paymentRows') || "[]");

    storedRows.forEach((row, index) => {
        let fileCell = row.fileName ? row.fileName : '-';
        let newRow = `
            <tr>
                <td>${index + 1}</td>
                <td>${row.item}</td>
                <td>${parseFloat(row.jumlah).toFixed(2)}</td>
                <td>${fileCell}</td>
            </tr>
        `;
        $('#itemsTable tbody').append(newRow);

        $('#ulasan_section').show();
    });
});

$('#reveal_name').on('click', function() {
    var name = $('#pegawai_name').text();
    Swal.fire({
        title: 'Pegawai Pengesahan',
        text: name,
        icon: 'info',
        confirmButtonText: 'Tutup'
    });
});

$("#addItemBtn").on('click', function() {
    let itemBayaran = $('#item_bayaran').val().trim();
    let jumlahBayaran = parseFloat($('#jumlah_bayaran').val().trim());
    let resitBayaran = $('#bukti_bayaran')[0].files[0];



    if (!itemBayaran || isNaN(jumlahBayaran)) {
        showAlert('error', 'Sila masukkan item dan jumlah bayaran yang sah.', 'Ralat');
        return;
    }

    // Prepare FormData for AJAX
    let formData = new FormData();
    formData.append('no_resit', $('input[name="no_resit"]').val());
    formData.append('id_application', $('input[name="id_application"]').val());
    formData.append('user_id_pegawai', $('input[name="user_id_pegawai"]').val());
    formData.append('item_bayaran', itemBayaran);
    formData.append('jumlah_bayaran', jumlahBayaran);
    if (resitBayaran) {
        formData.append('bukti_bayaran', resitBayaran);
    }
    formData.append('_token', $('input[name="_token"]').val());

    $.ajax({
        url: "{{ route('pptpu.pembayaran_submit_atf') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            showAlert("success", "Bayaran berjaya ditambah", "Berjaya");
        },
        error: function(xhr) {
            let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terdapat ralat semasa menyimpan bayaran.';
            showAlert('error', errorMessage, 'Ralat');
        }
    });

});


$("#addSerahanAtf").on('click', function() {
    let no_rfmo = $('#no_pendaftaran_rfmo').val().trim();
    let dateSerahan = $('#tarikh_serahan_sijil_atf').val().trim();

    if (!no_rfmo || !dateSerahan) {
        showAlert('error', 'Sila masukkan no pendaftaran RFMO dan tarikh serahan yang sah.', 'Ralat');
        return;
    }

    // Prepare FormData for AJAX
    let formData = new FormData();
    formData.append('no_resit', $('input[name="no_resit"]').val());
    formData.append('id_application', $('input[name="id_application"]').val());
    formData.append('no_pendaftaran_rfmo', no_rfmo);
    formData.append('tarikh_serahan_sijil_atf', dateSerahan);
    formData.append('_token', $('input[name="_token"]').val());

    $.ajax({
        url: "{{ route('pptpu.updateAtfReceived') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            showAlert("success", "Maklumat ATF berjaya dikemas kini", "Berjaya");
        },
        error: function(xhr) {
            let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terdapat ralat semasa mengemas kini maklumat ATF.';
            showAlert('error', errorMessage, 'Ralat');
        }
    });

});

$("#saveBtn").on('click', function() {
    let status_permohonan = $('input[name="status_semakan_pegawai"]:checked').val();
    let ulasan_pegawai_penggesahan = $('#ulasan_pegawai_penggesahan').val().trim();

    if (!status_permohonan) {
        showAlert('error', 'Sila pilih status permohonan.', 'Ralat');
        return;
    }

    if (status_permohonan == '0' && ulasan_semakan === '') {
        showAlert('error', 'Sila berikan ulasan semakan untuk permohonan yang tidak lengkap.', 'Ralat');
        return;
    }

    showAlert('warning', 'Adakah anda pasti untuk menghantar semakan ini?', 'Sahkan Tindakan', function() {
        var formData = $("#ulasan_fda").serialize();

        $.ajax({
            url: "{{ route('pptpu.reviewSubmit') }}",
            method: "POST",
            data: formData,
            headers: {
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                "Accept": "application/json"
            },
            beforeSend: function() {
                $('#saveBtn').prop('disabled', true).text('Menyimpan...');
            },
            success: function(response) {
                if (response.status == 'success') {
                    showAlert('success', response.message || 'Semakan permohonan berjaya disimpan.', 'Berjaya', function() {
                        window.location.href = "{{ route('pptpu.fad_list') }}";
                    });
                } else {
                    showAlert('error', response.message || 'Terdapat ralat semasa menyimpan semakan.', 'Ralat');
                }
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terdapat ralat semasa menyimpan semakan.';
                showAlert('error', errorMessage, 'Ralat');
            },
            complete: function() {
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan & Hantar');
            }
        });
    });
});

function showAlert(type, message, title = "", callback = null) {
    let options = {
        icon: type, // "success", "error", "warning", "info", "question"
        title: title || (type === "warning" ? "Adakah Anda Pasti?" : ""),
        text: message,
    };
    if (callback) {
        options.showCancelButton = true;
        options.confirmButtonText = "Ya";
        options.cancelButtonText = "Tidak";
        options.confirmButtonColor = "#28a745";
        options.cancelButtonColor = "#dc3545";
    }
    Swal.fire(options).then((result) => {
        if (callback && result.isConfirmed) {
            callback();
        } else if (!callback && result.isConfirmed) {
            Swal.close();
            window.location.reload();
        }
    });
}

//get all row from table
$('#submitBtn').on('click', function (e) {

    e.preventDefault();

    let formData = new FormData();
    let paymentRows = [];

    // Loop through each receipt card
    $('.card[data-receipt-id]').each(function (index) {
        const $card = $(this);
        const rid = $card.data('receipt-id') || null;

        const receiptObj = {
            receiptId: rid,
            fields: {},
            items: []
        };

        // Collect input values (no, date, file, total, etc.)
        $card.find('input, select, textarea').each(function () {
            const $el = $(this);
            const key = $el.attr('name');
            if (!key) return;

            if (this.type === 'file') {
                const file = this.files && this.files[0];
                if (file) {
                    formData.append(key, file); // actual file
                    receiptObj.fields[key] = file.name; // store filename in metadata
                }
            } else {
                receiptObj.fields[key] = $el.val();
            }
        });

        // Collect all item rows in the table
        $card.find('tbody[data-field="tbody"] tr').each(function () {
            const $tr = $(this);
            const desc = $tr.find('input[name*="[desc]"]').val() || $tr.find('td:eq(1)').text().trim();
            const amount = $tr.find('input[name*="[amount]"]').val() || $tr.find('td:eq(2)').text().trim().replace(/,/g, '');
            receiptObj.items.push({ desc, amount });
        });

        // Compute total if missing
        const total = $card.find('input[data-field="total"]').val();
        receiptObj.fields.total = total || receiptObj.items.reduce((s, it) => s + parseFloat(it.amount || 0), 0).toFixed(2);

        paymentRows.push(receiptObj);
    });

    // Add static fields
    formData.append('_token', $('input[name="_token"]').val());
    formData.append('application_id', '{{ $applications->id }}');
    formData.append('user_id_pegawai', '{{ auth()->id() }}');
    formData.append('type', 1); // ATF type
    formData.append('paymentRows', JSON.stringify(paymentRows));

    // AJAX submission
    $.ajax({
        url: "{{ route('pptpu.pembayaranSubmit') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            showAlert("success", "Semua bayaran berjaya dihantar", "Berjaya");
            // window.location.reload();
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Terdapat ralat semasa menghantar bayaran.';
            showAlert('error', msg, 'Ralat');
        }
    });
});

</script>
@endpush
