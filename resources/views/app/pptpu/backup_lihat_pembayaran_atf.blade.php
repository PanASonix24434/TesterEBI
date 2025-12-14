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
                                                                Pembayaran ATF
                                                                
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
                                                            <label for="nama_permohonan" class="form-label">Nama Permohonan</label>
                                                            <input type="text" id="nama_permohonan" name="nama_permohonan" class="form-control" value="Permohonan ATF" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_rujukan_permohonan" class="form-label">No. Rujukan Permohonan</label>
                                                            <input type="text" id="no_rujukan_permohonan" name="no_rujukan_permohonan" class="form-control" value="{{ $applications->no_rujukan ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="tarikh_permohonan" class="form-label">Tarikh Permohonan</label>
                                                            <input type="text" id="tarikh_permohonan" name="tarikh_permohonan" class="form-control" value="{{ $applications->created_at ? \Carbon\Carbon::parse($applications->created_at)->format('d-m-Y h:i:a') : '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vessel" class="form-label">No. Pendaftaran Vessel</label>
                                                            <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control" value="{{ $applications->vessel_no ?? '' }}" readonly>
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

                                                        <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">
                                                            <form id="tambah_bayaran">
                                                                @csrf
                                                                <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
                                                                    <label class="form-label text-primary">Terima Bayaran</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="no_resit">No Resit Bayaran</label>
                                                                                <input type="text" class="form-control" id="no_resit" name="no_resit">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="bukti_bayaran">Resit Bayaran</label>
                                                                                <input type="file" class="form-control" id="bukti_bayaran" name="bukti_bayaran">
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="item_bayaran">Item Bayaran</label>
                                                                                <input type="text" class="form-control" id="item_bayaran" name="item_bayaran">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-lg-6">
                                                                            <div class="form-group">
                                                                                <label for="jumlah_bayaran">Jumlah Bayaran (RM)</label>
                                                                                <input type="number" class="form-control" id="jumlah_bayaran" name="jumlah_bayaran">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 text-lg-right mb-2">
                                                                            <button type="button" class="btn btn-primary btn-sm" id="addItemBtn">Tambah Butiran Pembayaran</button>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <label class="form-label text-primary">Senarai Item</label>
                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                        
                                                                        <div class="col-12">
                                                                            <table class="table table-bordered" id="itemsTable">
                                                                                <thead>
                                                                                    <tr>
                                                                                        <th style="width: 5%;">Bil</th>
                                                                                        <th style="width: 5%;">No. Resit</th>
                                                                                        <th style="width: 55%;">Item</th>
                                                                                        <th style="width: 20%;">RM</th>
                                                                                        <th style="width: 20%;">Bukti Bayaran</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    @if($dataPembayaran->isEmpty())
                                                                                        <tr>
                                                                                            <td colspan="5" class="text-center">Tiada rekod bayaran.</td>
                                                                                        </tr>
                                                                                    @else
                                                                                        @foreach($dataPembayaran as $index => $bayaran)
                                                                                            <tr>
                                                                                                <td>{{ $index + 1 }}</td>
                                                                                                <td>{{ $bayaran->no_resit ?? '-' }}</td>
                                                                                                <td>{{ $bayaran->butiran ?? '-' }}</td>
                                                                                                <td>{{ number_format($bayaran->jumlah, 2) ?? '0.00' }}</td>
                                                                                                <td>
                                                                                                    @if($bayaran->bukti_bayaran)
                                                                                                        <a href="{{ asset('receipts/' . $bayaran->bukti_bayaran) }}" target="_blank">{{ $bayaran->bukti_bayaran }}</a>
                                                                                                    @else
                                                                                                        -
                                                                                                    @endif
                                                                                                </td>
                                                                                            </tr>
                                                                                        @endforeach
                                                                                    @endif
                                                                                </tbody>
                                                                            </table>
                                                                        </div>
                                                                    </div>
                                                            </form>   
                                                            <form id="rfmoForm">
                                                                @csrf
                                                                <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                <div class="row">
                                                                    <label class="form-label text-primary">Maklumat RFMO & Tarikh Serahan Sijil ATF</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    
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
                                                                <div class="row mt-4">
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
                                                                                        <a href="{{ route('pptpu.atf', [$applications->id, $applications->user_id]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-warning">
                                                                                        <i class="fas fa-edit"></i> Cetak ATF</a>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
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

</script>              
@endpush
