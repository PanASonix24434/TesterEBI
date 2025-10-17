@extends('layouts.app')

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
                            <h3 class="mb-0">Semakan</h3>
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
                <div>       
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
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">
                                                                Semakan Permohonan Tukar Peralatan Menangkap Ikan Utama 
                                                                @if($applications->jenis_peralatan == 1)
                                                                    Tradisi
                                                                @elseif($applications->jenis_peralatan == 2)
                                                                    Moden
                                                                @else
                                                                    {{ $applications->jenis_peralatan ?? '' }}
                                                                @endif
                                                            </label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="vessel_owner" class="form-label">Nama Pemilik Vessel</label>
                                                            <input type="text" id="vessel_owner" name="vessel_owner" class="form-control" value="{{ $applications->user_name ?? '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_kp_pemilik_vessel" class="form-label">No. Kad Pengenalan</label>
                                                            <input type="text" id="no_kp_pemilik_vessel" name="no_kp_pemilik_vessel" class="form-control" value="{{ $applications->nokp ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="tarikh_permohonan" class="form-label">Tarikh Permohonan</label>
                                                            <input type="text" id="tarikh_permohonan" name="tarikh_permohonan" class="form-control" value="{{ $applications->created_at ? \Carbon\Carbon::parse($applications->created_at)->format('d-m-Y h:i:a') : '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_rujukan_permohonan" class="form-label">No. Rujukan Permohonan</label>
                                                            <input type="text" id="no_rujukan_permohonan" name="no_rujukan_permohonan" class="form-control" value="{{ $applications->no_rujukan ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vessel" class="form-label">No. Pendaftaran Vessel</label>
                                                            <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control" value="{{ $applications->vessel_no ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                            </div> 
                                                
                                            <br>

                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="status_tab" data-bs-toggle="tab" href="#status" role="tab"
                                                            aria-controls="status" aria-selected="false">Status Permohonan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="tindakan_tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                            aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="tindakan_cetak_ssd" data-bs-toggle="tab" href="#cetak_ssd" role="tab"
                                                            aria-controls="tindakan_cetak_ssd" aria-selected="false">Pulang / Cetak SSD</a>
                                                        </li>
                                                    </ul>


                                                    <div class="tab-content p-4" id="myTabContent">

                                                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status_tab">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Status Terkini Permohonan</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                @if(count($approvalHistory) > 0)
                                                                
                                                                <ul class="timeline">
                                                                   
                                                                        @foreach($approvalHistory as $history)
                                                                            <li>
                                                                                <a href="#" class="float-left">{{ \Carbon\Carbon::parse($history->created_at)->format('d M Y') }}</a> <br><br>
                                                                                <table class="table table-bordered">
                                                                                    <tr>
                                                                                        <th colspan="2">
                                                                                            @php
                                                                                                $badgeClass = 'bg-success';
                                                                                                if ($history->status_semakan_pegawai == 1) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 3) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 2) {
                                                                                                    $badgeClass = 'bg-warning';
                                                                                                } elseif ($history->status_semakan_pegawai == 4) {
                                                                                                    $badgeClass = 'bg-danger';
                                                                                                } elseif ($history->status_semakan_pegawai == 5) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 6) {
                                                                                                    $badgeClass = 'bg-danger';
                                                                                                }
                                                                                                
                                                                                            @endphp
                                                                                            <span class="badge {{ $badgeClass }}">
                                                                                                Status : 
                                                                                                @if($history->status_semakan_pegawai == 1)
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
                                                                                            </span>
                                                                                            <span class="float-right">{{ \Carbon\Carbon::parse($history->created_at)->format('H:i') }}</span>
                                                                                        </th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="2">
                                                                                            Ulasan : <br><br> {{ $history->ulasan_pegawai_penggesahan ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="2" class="text-end">
                                                                                            <p id="pegawai_name" class="text-left hidden">{{ $history->pegawai_name }}</p>
                                                                                            <p id="reveal_name" class="text-decoration-none" style="cursor: pointer;">Lihat Lagi</p>
                                                                                        </td>
                                                                                    </tr>
                                                                                </table>
                                                                            </li>
                                                                        @endforeach
                                                                    
                                                                </ul>
                                                                @else  
                                                                    <div class="text-center">Tiada ulasan bagi permohonan ini.</div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">

                                                            <div class="row" id="ruang_senarai_bayaran">
                                                                <label class="form-label text-primary">Senarai Item</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                <div class="col-12">
                                                                    <table class="table table-bordered" id="itemsTable">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="width: 5%;">Bil</th>
                                                                                <th style="width: 55%;">No. Resit</th>
                                                                                <th style="width: 55%;">Item</th>
                                                                                <th style="width: 20%;">RM</th>
                                                                                <th style="width: 20%;">Bukti Bayaran</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach($appPayment as $payment)
                                                                                <tr>
                                                                                    <td>{{ $loop->iteration }}</td>
                                                                                    <td>{{ $payment->no_resit ?? '-' }}</td>
                                                                                    <td>{{ $payment->butiran ?? '-' }}</td>
                                                                                    <td>{{ number_format($payment->jumlah ?? 0, 2) }}</td>
                                                                                    <td>
                                                                                        @if($payment->bukti_bayaran)
                                                                                            <a href="{{ asset('receipts/' . $payment->bukti_bayaran) }}" target="_blank">Lihat Fail</a>
                                                                                        @else
                                                                                            -
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                                <div id="ruang_ulasan_bayaran">
                                                                    <p class="form-label text-primary mb-2">Pengesahan Bayaran :</p>
                                                                    <div class="mb-3">
                                                                    <form id="sahPembayaran">  
                                                                        @csrf  
                                                                        <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                        <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
                                                                        <input type="hidden" name="semakan_bayaran" value="1">
                                                                        <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                        <label for="lengkap">Lengkap</label>
                                                                        <br>
                                                                        <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                        <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                        <br><br>
                                                                        <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                            Ulasan Semakan:
                                                                        </label>
                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                    </form>
                                                                    </div>
                                                                    
                                                                    <div class="row">
                                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                                            <button type="button" class="btn btn-success btn-sm" id="saveSahBayaranBtn">
                                                                                <i class="fas fa-save"></i> Simpan & Hantar
                                                                            </button>
                                                                        </div>
                                                                    </div> 
                                                                    </div>
                                                            </div>
                                                            
                                                        </div>

                                                        <div class="tab-pane fade" id="cetak_ssd" role="tabpanel" aria-labelledby="cetak_ssd">
                                                            @if($ssd_lama_baru)
                                                                @foreach($ssd_lama_baru as $ssd)
                                                                    <div class="row mb-3">
                                                                        <div class="col-6">
                                                                            <label for="no_ssd_kpn_lama" class="form-label">No SSD Lama</label>
                                                                            <input type="text" id="no_ssd_kpn_lama" name="no_ssd_kpn_lama" class="form-control" value="{{ $ssd->no_ssd_kpn_lama ?? '' }}" readonly>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label for="no_ssd_geran_lama" class="form-label">No SSD Baru</label>
                                                                            <input type="text" id="no_ssd_geran_lama" name="no_ssd_geran_lama" class="form-control" value="{{ $ssd->no_ssd_baru ?? '' }}" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            @if($ssd->status_ambil == 1)
                                                                                <div class="alert alert-success" role="alert">
                                                                                    <strong>Perhatian!</strong> <br>
                                                                                    *No SSD lama telah dipulangkan oleh pemohon.
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <button class="btn btn-info text-white" onclick="window.open('{{ route('pptpu.cetak_ssd', [$applications->id]) }}', '_blank')">
                                                                                <i class="bi bi-printer"></i> Cetak SSD
                                                                            </button>
                                                                        </div>
                                                                    </div>

                                                                    <br><br>

                                                                @endforeach
                                                            @endif
                                                            <label class="form-label text-primary">Cetakan SSD</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                
                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <label for="pin" class="form-label">Nombor PIN</label>
                                                                        <input type="text" class="form-control" id="pin" name="pin" placeholder="Masukkan nombor PIN" value="">
                                                                        <br>
                                                                        <button type="button" class="btn btn-primary" id="semak_ssd_btn">Semak</button>
                                                                    </div>
                                                                </div>
                                                                
                                                                <div id="cetak_ssd_noty" class="alert alert-warning mt-4" role="alert" style="display: none;">
                                                                    <strong>Perhatian!</strong> <br>
                                                                    *Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD
                                                                </div>

                                                                <div id="cetak_ssd_baru" class="mb-3" style="display: none;">
                                                                    <button class="btn btn-info text-white" onclick="window.open('{{ route('pptpu.cetak_ssd', [$applications->id]) }}', '_blank')">
                                                                        <i class="bi bi-printer"></i> Cetak SSD
                                                                    </button>
                                                                </div>
                                                                <form id="ssd_baru_form" style="display: none;">
                                                                    <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                    @csrf
                                                                    <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                            <label for="no_ssd_lama" class="form-label">No SSD Lama</label>
                                                                            <input type="text" id="no_ssd_lama" name="no_ssd_lama" class="form-control" placeholder="Masukkan no SSD Lama">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="no_ssd_baru" class="form-label">No SSD Baru</label>
                                                                            <input type="text" id="no_ssd_baru" name="no_ssd_baru" class="form-control" placeholder="Masukkan no SSD baru">
                                                                        </div>
                                                                    </div>
                                                                    <button id="store_ssd_baru" type="button" class="btn btn-primary mt-2">Simpan</button>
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

$("#semak_ssd_btn").on('click', function() {
    let pin = $('#pin').val().trim();

    if (!pin) {
        showAlert('error', 'Sila masukkan nombor PIN.', 'Ralat');
        return;
    }
    var formData = { no_pin : pin };
    // Simulate PIN verification (replace with actual verification logic)
    $.ajax({                 
        url: "{{ route('pptpu.checkPinApp') }}",                 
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
                
                    $('#cetak_ssd_baru').show();
                    $('#cetak_ssd_noty').show();
                    $('#ssd_baru_form').show();
            } else {
                showAlert('error', response.message || 'Terdapat ralat semasa semakan no pin.', 'Ralat');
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

$("#store_ssd_baru").on('click', function() {
    let no_ssd_baru = $('#no_ssd_baru').val();
    let no_ssd_kpn_lama = $('#no_ssd_lama').val();
    if (!no_ssd_baru) {
        showAlert('error', 'Sila masukkan nombor SSD baru.', 'Ralat');
        return;
    }
    if (!no_ssd_kpn_lama) {
        showAlert('error', 'Sila masukkan nombor SSD lama.', 'Ralat');
        return;
    }
    var formData = $("#ssd_baru_form").serialize();  
    // Simulate PIN verification (replace with actual verification logic)
    $.ajax({                 
        url: "{{ route('pptpu.ssdBaru') }}",                 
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
                showAlert('success', response.message || 'No SSD baru berjaya disimpan.', 'Berjaya');                         
                    
            } else {
                showAlert('error', response.message || 'Terdapat ralat semasa semakan no pin.', 'Ralat');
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


$("#saveBtn").on('click', function() {         
    let no_ssd_kpn = $('#no_ssd_kpn_lama').val().trim();     
    let no_ssd_geran = $('#no_ssd_geran_lama').val().trim();          

    if (!no_ssd_kpn) {
        showAlert('error', 'Sila masukkan no SSD lama.', 'Ralat');
        return;
    }

    if (!no_ssd_geran) {
        showAlert('error', 'Sila masukkan no SSD geran.', 'Ralat');
        return;
    }

    if (no_ssd_kpn == '0' && no_ssd_geran === '') {             
        showAlert('error', 'Sila masukkan no SSD lama dan no SSD geran.', 'Ralat');             
        return;         
    }          

    showAlert('warning', 'Adakah anda pasti untuk menghantar semakan ini?', 'Sahkan Tindakan', function() {             
        var formData = $("#ssd_lama_form").serialize();            

        $.ajax({                 
            url: "{{ route('pptpu.serahSsdLama') }}",                 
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

$("#saveSahBayaranBtn").on('click', function() {         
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
        var formData = $("#sahPembayaran").serialize();            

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
                        window.location.reload();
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

</script>              
@endpush
