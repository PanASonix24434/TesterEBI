@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        .status-box__header h6 {
        font-weight: 600;
        }

        .status-box__body .kv-row {
            display: grid;
            grid-template-columns: 180px 16px 1fr;
            /* Label · : · Value */
            gap: .5rem;
            padding: .35rem 0;
            align-items: start;
            border-bottom: 1px solid var(--bs-border-color);
        }

        .status-box__body .kv-row:last-child {
            border-bottom: 0;
        }

        /* ROTATE arrow when expanded */
        .status-toggle .chev {
            transition: transform .2s ease;
        }

        .status-toggle:not(.collapsed) .chev {
            transform: rotate(90deg);
        }

        /* >>> ALL CAPS for title, date, and ALL values <<< */
        .status-box--caps .status-box__header h6,
        .status-box--caps .status-box__header small,
        .status-box--caps .kv-value {
            text-transform: uppercase;
        }

        /* Responsif: kecilkan label di skrin kecil */
        @media (max-width: 576px) {
            .status-box__body .kv-row {
                grid-template-columns: 130px 16px 1fr;
            }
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
                    <div class="row">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <!-- Page header -->
                            <div>
                                <h3 class="mb-0">
                                    Semakan Permohonan Tukar Peralatan Menangkap Ikan Utama 
                                    @if($applications->jenis_peralatan == 1)
                                        Tradisi
                                    @elseif($applications->jenis_peralatan == 2)
                                        Moden
                                    @else
                                        {{ $applications->jenis_peralatan ?? '' }}
                                    @endif      

                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div>       
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai    
                                </div>                                  
                                <!-- Tab content -->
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
                                                    
                                            </div> 
                                                
                                            <br>

                                            <div class="mb-3">
                                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                                                            aria-controls="status" aria-selected="false">Status Permohonan</a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                            aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                                    </li>
                                                </ul>

                                                <div class="tab-content p-4" id="myTabContent">
                                                    

                                                    <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status_tab">
                                                        <div class="col-12 mb-2">
                                                            <div class="w-100 d-flex justify-content-between align-items-start">
                                                                <div>
                                                                    <h5 class="fw-bold mb-0">Status Permohonan</h5>
                                                                    <small class="text-muted">
                                                                    Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
                                                                    </small>
                                                                </div>
                                                            </div>
                                                            <hr class="mt-2">
                                                            @if(count($approvalHistory) > 0)
                                                                    @php
                                                                        $rayuanLabel = (!empty($applications->rayuan_at)) ? 'Permohonan Rayuan oleh Pemohon' : 'Hantar Permohonan oleh Pemohon';
                                                                        $rayuanTxt = (!empty($applications->rayuan_at)) ? '(Rayuan) ' : '';
                                                                    @endphp
                                                                    @foreach($approvalHistory as $history)
                                                                        
                                                                            @php
                                                                                $semakanList = [
                                                                                    0 => 'Hantar Permohonan oleh Pemohon',
                                                                                    1 => 'Semakan Fishery Assistant (Daerah)',
                                                                                    2 => 'Semakan Ketua Daerah Perikanan',
                                                                                    3 => 'Semakan Pejabat Perikanan Wilayah',
                                                                                    4 => 'Semakan Fishery Assistant Negeri',
                                                                                    5 => 'Semakan Ketua Cawangan Negeri',
                                                                                    6 => 'Semakan Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                                                    8 => 'Semakan Semakan PEG. PL / PPPLD / PT (HQ)',
                                                                                    9 => 'Semakan KC PL / PLD / PT (HQ)',
                                                                                    14 => 'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan ',
                                                                                ];
                                                                            @endphp
                                                                            <div class="status-box status-box--caps rounded-3 mb-3 border">
                                                                        
                                                                                <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                                                                                    <h6 class="mb-0">
                                                                                        {{ $rayuanTxt }}{{ $semakanList[$history->id_log_pegawai] ?? '-' }}
                                                                                        <small class="text-muted">
                                                                                            oleh - {{ $history->pegawai_name }}
                                                                                        </small>
                                                                                    </h6>

                                                                                    <div class="d-flex align-items-center gap-3">
                                                                                        <small class="text-muted">{{ \Carbon\Carbon::parse($history->created_at)->format('d M Y') }}</small>
                                                                                        <button class="btn btn-sm btn-outline-secondary status-toggle collapsed" type="button" data-bs-toggle="collapse"
                                                                                            data-bs-target="#{{ $history->id }}" aria-expanded="false" aria-controls="{{ $history->id }}">
                                                                                            <i class="fa fa-chevron-right chev"></i>
                                                                                        </button>
                                                                                    </div>
                                                                                </div>

                                                                                <div class="status-box__body p-3">
                                                                                    <div class="kv-row">
                                                                                        <div class="kv-label">Status</div>
                                                                                        <div class="kv-colon">:</div>
                                                                                        <div class="kv-value">
                                                                                            @if($history->status_semakan_pegawai == 0)
                                                                                                Dihantar
                                                                                            @elseif($history->status_semakan_pegawai == 1)
                                                                                                Lengkap
                                                                                            @elseif($history->status_semakan_pegawai == 2)
                                                                                                Tidak Lengkap
                                                                                            @elseif($history->status_semakan_pegawai == 3)
                                                                                                Disokong
                                                                                            @elseif($history->status_semakan_pegawai == 4)
                                                                                                Tidak Disokong
                                                                                            @elseif($history->status_semakan_pegawai == 5)
                                                                                                Diluluskan
                                                                                            @elseif($history->status_semakan_pegawai == 6)
                                                                                                Tidak Diluluskan
                                                                                            @endif
                                                                                            
                                                                                        </div>
                                                                                    </div>

                                                                                    <div class="kv-row">
                                                                                        <div class="kv-label">Ulasan</div>
                                                                                        <div class="kv-colon">:</div>
                                                                                        <div class="kv-value">{{ $history->ulasan_pegawai_penggesahan ?? '-' }}</div>
                                                                                    </div>

                                                                                    <div id="{{ $history->id }}" class="collapse mt-1">
                                                                                        <div class="kv-row">
                                                                                            <div class="kv-label">Nama</div>
                                                                                            <div class="kv-colon">:</div>
                                                                                            <div class="kv-value">{{ $history->pegawai_name }}</div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>

                                                                    @endforeach
                                                            @else  
                                                                <div class="text-center">Tiada ulasan bagi permohonan ini.</div>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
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
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="card-footer bg-white">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                                    </button>
                                                    <button type="button" id="btnNextTab" class="btn btn-light">
                                                        Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                    </button>
                                                    <!-- <button type="button" id="saveBtn" class="btn btn-success d-none">
                                                        <i class="fa fa-paper-plane me-1"></i> Hantar
                                                    </button> -->
                                                    <button type="button" id="submitBtn" class="btn btn-success d-none">
                                                        <i class="fa fa-paper-plane me-1"></i> Hantar
                                                    </button>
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
    </div>
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">   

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
        url: "{{ route('pptpu.pembayaranSubmit') }}",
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
            // window.location.reload();
        }
    });
}

//tab function

document.addEventListener('DOMContentLoaded', function() {
    // ====== Controller messages ======
    const msgSuccess = @json(Session::get('success'));
    const msgError = @json(Session::get('error'));

    // ====== TAB NAV CORE ======
    const TAB_ID = 'myTab';
    const tabContainer = document.getElementById(TAB_ID);
    if (!tabContainer) return;

    const btnPrev = document.getElementById('btnPrevTab'); // Kembali
    const btnNext = document.getElementById('btnNextTab'); // Seterusnya
    const btnSend = document.getElementById('submitBtn'); // Hantar

    // sessionStorage keys (namespaced)
    const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
    const VISITED_KEY = `tabs:${TAB_ID}:visited`;
    const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

    const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
    const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

    let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
    let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

    function activeIndex() {
        return getTabs().findIndex(t => t.classList.contains('active'));
    }

    function showIndex(i) {
        const tabs = getTabs();
        if (i < 0 || i >= tabs.length) return;
        new bootstrap.Tab(tabs[i]).show();
    }

    function toggleHeaderClicks(lock) {
        // Kunci semua header kecuali tab aktif
        getTabs().forEach((t) => {
            const isActive = t.classList.contains('active');
            if (lock && !isActive) {
                t.classList.add('disabled');
                t.setAttribute('aria-disabled', 'true');
            } else {
                t.classList.remove('disabled');
                t.setAttribute('aria-disabled', 'false');
            }
        });
    }

    function updateButtons() {
        const tabs = getTabs();
        const i = activeIndex();
        const isFirst = i <= 0;
        const isLast = i >= tabs.length - 1;

        if(isLast){
            btnSend.disabled = false;
        }

        if (btnPrev) {
            btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
            btnPrev.disabled = isFirst;
        }
        if (btnNext) {
            btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
            // btnNext.disabled = isLast;
            
        }
        if (btnSend) {
            btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
            // btnNext.disabled = isLast;
        }

        if (tabs.length === 1) {
            btnPrev && btnPrev.classList.add('d-none');
            btnNext && btnNext.classList.add('d-none');
            btnSend && btnSend.classList.remove('d-none');
        }
    }

    // Halang klik pada header tab jika disabled
    tabContainer.addEventListener('click', (e) => {
        const link = e.target.closest('.nav-link');
        if (link && link.classList.contains('disabled')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

    // ====== Keep current tab across submissions (CRITICAL) ======
    // Save active tab right before any form submit (extra safety on validation error)
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const tabs = getTabs();
            const idx = activeIndex();
            const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
            if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
        }, {
            capture: true
        });
    });

    // ====== Restore active tab (from storage or URL hash), else default to first ======
    (function restoreOrDefault() {
        let restored = false;

        // 1) sessionStorage (preferred)
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        if (saved) {
            const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
            if (savedTab) {
                new bootstrap.Tab(savedTab).show();
                restored = true;
            }
        }

        // 2) URL hash fallback (e.g., /page#permohonan)
        if (!restored && location.hash) {
            const hashTab = tabContainer.querySelector(
                `.nav-link[href="${location.hash}"], .nav-link[data-bs-target="${location.hash}"]`);
            if (hashTab) {
                new bootstrap.Tab(hashTab).show();
                sessionStorage.setItem(ACTIVE_KEY, location.hash);
                restored = true;
            }
        }

        // 3) Otherwise default to first tab
        if (!restored) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }
    })();

    // Lock/Unlock header ikut state sedia ada
    toggleHeaderClicks(!unlocked);
    updateButtons();

    // ====== On tab change ======
    tabContainer.addEventListener('shown.bs.tab', (e) => {
        const target = getTarget(e.target);
        if (target) {
            sessionStorage.setItem(ACTIVE_KEY, target);
            visited.add(target);
            sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
        }

        const totalTabs = getTabs().length;
        if (!unlocked && visited.size >= totalTabs) {
            unlocked = true;
            sessionStorage.setItem(UNLOCK_KEY, '1');
            toggleHeaderClicks(false);
        } else if (!unlocked) {
            toggleHeaderClicks(true);
        }

        updateButtons();
    });

    // ====== Prev/Next/Hantar ======
    btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
    btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
    btnSend && btnSend.addEventListener('click', () => {
        // TIP: jika butang ini submit form, pastikan type="submit" pada butang di dalam <form>
        // Atau: document.getElementById('yourFormId')?.submit();
    });

    // ====== Observe tab DOM changes (add/remove) ======
    const mo = new MutationObserver(() => {
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        const stillExists = saved && tabContainer.querySelector(
            `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
        if (!stillExists) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }

        const total = getTabs().length;
        if (visited.size < total) {
            unlocked = false;
            sessionStorage.removeItem(UNLOCK_KEY);
            toggleHeaderClicks(true);
        }

        updateButtons();
    });
    mo.observe(tabContainer, {
        childList: true,
        subtree: true
    });

    // ====== Finally, show messages (AFTER tab is restored) ======
    if (msgSuccess) alert(msgSuccess);
    if (msgError) alert(msgError); // On error, we did not reset the tab; it stays where it was.
});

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
            window.location.reload();
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Terdapat ralat semasa menghantar bayaran.';
            showAlert('error', msg, 'Ralat');
        }
    });
});


</script>              
@endpush
