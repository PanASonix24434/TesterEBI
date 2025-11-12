@extends('layouts.app_new_ui')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div>       
                    <div class="row">
                        <div class="col-12">
                            <!-- Card -->
                            <div class="card mb-4">                                      
                                
                                    <div class="card-header bg-primary text-white">
                                        Permohonan
                                    </div>
                                    <div class="card-body">
                                    <h5 class="mb-0">Kemaskini Permohonan</h5>
                                    <small class="text-muted">Sila isi semua ruangan bertanda <span class="text-danger">*</span>.</small>
                                    <hr class="mb-4">
                                        <form id="form_pptpu" >
                                            <div class="tab-content p-4" id="myTabContent">
                                                <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
                                                        <input type="hidden" name="user_id" value="{{ $applications->user_id }}">
                                                        <input type="hidden" name="permohonan_id" value="{{ $applications->id }}">
                                                        @csrf
                                                        
                                                        <div class="row">
                                                            <div class="col-6 mb-2">
                                                                <label for="no_pendaftaran_vesel" class="form-label">1. Vesel <span class="text-danger">*</span></label>
                                                                <select id="no_pendaftaran_vesel" name="no_pendaftaran_vesel" class="form-select" disabled>
                                                                    <option value="">-- Sila Pilih Vesel --</option>
                                                                    @foreach ($vessels as $vessel)
                                                                        <option value="{{ $vessel['id'] }}"
                                                                            {{ $applications->no_pendaftaran_vesel == $vessel['id'] ? 'selected' : '' }}>
                                                                            {{ $vessel['no_pendaftaran'] }}
                                                                        </option>
                                                                    @endforeach
                                                                    <!-- Tambah pilihan vessel lain di sini -->
                                                                </select>
                                                                <input type="hidden" id="peralatan_asal" name="peralatan_asal" size="50">
                                                                <input type="hidden" id="no_pendaftaran" name="no_pendaftaran" size="50">
                                                                <input type="hidden" id="vessel_id" name="vessel_id" size="50">
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="row" id="peralatan_utama_vesel" style="display: none;">
                                                            <div class="col-4 mb-2">
                                                                <label for="peralatan_utama" class="form-label">Peralatan Utama Vesel</label>
                                                                <input id="peralatan_utama" name="peralatan_utama" class="form-control bg-grey" readonly>
                                                            </div>
                                                            <div class="col-4 mb-2">
                                                                <label for="jenis_peralatan_tambahan" class="form-label">Peralatan Tambahan Vesel</label>
                                                                <input id="jenis_peralatan_tambahan" name="jenis_peralatan_tambahan" class="form-control bg-grey" readonly>
                                                            </div>
                                                            <div class="col-4 mb-2">
                                                                <label for="jenis_peralatan" class="form-label">Jenis Peralatan Penangkapan Ikan</label>
                                                                <input id="jenis_peralatan" name="jenis_peralatan" class="form-control bg-grey" readonly>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-6 mb-2">
                                                                <label for="peralatan_ditukar" class="form-label">2. Jenis Peralatan baru dimohon</label> <span class="text-danger">*</span>
                                                                <select id="peralatan_ditukar" name="peralatan_ditukar" class="form-control">
                                                                    <option value="">-- Sila Pilih Peralatan --</option>
                                                                    @foreach ($vessel_tools as $tool)
                                                                        <option value="{{ $tool['id'] }}" {{ $applications->peralatan_ditukar == $tool['id'] ? 'selected' : '' }}>
                                                                            {{ $tool['name'] }}
                                                                        </option>
                                                                    @endforeach
                                                                    <!-- Tambah pilihan peralatan lain di sini -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                       
                                                        <div class="row">
                                                            <div class="col-12 mb-4">
                                                                <label for="alasan_tukar" class="form-label">Alasan Penukaran Peralatan Utama</label>
                                                                <textarea id="alasan_tukar" name="alasan_tukar" class="form-control" rows="5" placeholder="Sila nyatakan alasan penukaran peralatan utama" style="margin-bottom: 10px;">{{ $applications->alasan_tukar }}</textarea>
                                                            </div>
                                                        </div>
                                                        
                                                    <div class="row">
                                                            <div class="col-12 mb-2 d-flex align-items-start">
                                                                
                                                                <div class="form-check mb-3 text-center">
                                                                    <input class="form-check-input" type="checkbox" id="perakuan_permohonan" name="perakuan_permohonan" {{ $applications->perakuan_permohonan == '1' ? 'checked' : '' }} value="1" required>
                                                                    <label class="form-check-label required mb-3">
                                                                        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                        Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                                        undang-undang boleh dikenakan ke atas saya.
                                                                    </label>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                                        @if($applications->jenis_peralatan == 2) 
                                                        <div id="bersyarat">
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <label class="form-label text-primary">Permohonan Bersyarat</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12 mb-2 d-flex align-items-start">
                                                                    <label class="form-label" for="perakuan">
                                                                        Permohonan ini jika diluluskan akan menjadi <strong>kelulusan bersyarat</strong> iaitu <strong>perlu membuat permohonan ubah suai vesel / ganti kulit.</strong>
                                                                        <br> <br>
                                                                        <p style="color: red;"> * bagi Tukar Peralatan Komersil ke Komersil</p>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 justify-content-center">
                                                                        <div class="d-flex justify-content-center mb-3">
                                                                            <div class="form-check form-check-inline mx-3">
                                                                                <input class="form-check-input" type="radio" name="perakuan_bersyarat" id="setuju" value="1"
                                                                                {{ $applications->perakuan_bersyarat == '1' ? 'checked' : '' }}>
                                                                                <label class="form-check-label" for="setuju"><strong>Setuju</strong></label>
                                                                            </div>
                                                                            <div class="form-check form-check-inline mx-3">
                                                                                <input class="form-check-input" type="radio" name="perakuan_bersyarat" id="tidak_setuju" value="0"
                                                                                {{ $applications->perakuan_bersyarat == '0' ? 'checked' : '' }}>
                                                                                <label class="form-check-label" for="tidak_setuju"><strong>Tidak Setuju</strong></label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endif
                                                        
                                                </div>

                                            
                                                <div class="row">
                                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                            <br>

                                                            <button type="button" class="btn btn-secondary" id="updateBtn">
                                                                <i class="fa fa-save"></i> Kemaskini
                                                            </button>
                                                            <button type="button" class="btn btn-primary" id="hantarBtn">
                                                                <i class="fa fa-paper-plane"></i> Kemaskini & Hantar
                                                            </button>
                                                        <br/>
                                                    </div>
                                                </div> 
                                            </div>
                                        </form>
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
        </div>
    </div>
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">  

    $(document).ready(function() {   

        let vId = $('#no_pendaftaran_vesel').val();

        let result = getVesselTools(vId);

        function getVesselTools(vesselId) {    
            
            let vessel = vesselId;
            
            $.ajax({
                url: "{{ route('pptpu.getVesselTools') }}",
                type: 'GET',
                data: {
                        id: vessel
                    },
                success: function(response) {
                    let idPeralatan = response.data.peralatan_utama;
                    let noPendaftaran = response.data.no_pendaftaran;
                    let peralatanUtamaName = response.data.peralatan_utama_name;
                    let vesselId = response.data.id;

                    let peralatanTambahan = JSON.parse(response.data.peralatan_tambahan);

                    if(peralatanTambahan && peralatanTambahan.equipment_type_label.length > 0){
                        $('#jenis_peralatan_tambahan').val(peralatanTambahan.equipment_type_label);
                    } else {
                        $('#jenis_peralatan_tambahan').val('Tiada');
                    }
                    
                    $('#peralatan_utama_vesel').show();
                    $('#peralatan_utama').attr('value', peralatanUtamaName);
                    $('#peralatan_asal').attr('value', idPeralatan);
                    $('#no_pendaftaran').attr('value', noPendaftaran);
                    $('#vessel_id').attr('value', vesselId);

                    let tradisi = ['BUBU','RAWAI','PUKAT HANYUT'];
                    let moden = ['PUKAT TUNDA','PUKAT JERUT'];
                    let jenis_peralatan = '';

                    if(tradisi.includes(peralatanUtamaName)){
                        jenis_peralatan = 'Tradisi';
                        $('#jenis_peralatan').val('Tradisi');

                    } 
                    
                    // else if(moden.includes(peralatanUtamaName)){
                    //     jenis_peralatan = 'Moden';
                    //     $('#jenis_peralatan').val('Moden');
                    // }
                     else {
                        $('#jenis_peralatan').val('Komersil');
                    }
                    displayOptionTools();
                },
                error: function() {
                    showAlert('error', 'Gagal mendapatkan peralatan untuk vessel ini. Sila cuba lagi.', 'Ralat');
                    $('#peralatan_asal').val('');
                }
            });
        }    
    });
    
    function displayOptionTools() 
    {

        let tradisi = ['BUBU','RAWAI','PUKAT HANYUT'];
        let moden = ['PUKAT TUNDA','PUKAT JERUT'];
        let jenis_peralatan = $('#jenis_peralatan').val();
        let peralatanUtamaName = $('#peralatan_asal').val();

        // Remove option from peralatan_ditukar if its text matches peralatanUtamaName
        $('#peralatan_ditukar option').each(function() {
            if(jenis_peralatan === 'Tradisi'){
                if ($(this).text().trim() === peralatanUtamaName || moden.includes($(this).text().trim())) {
                    $(this).remove();
                }
            } else if(jenis_peralatan === 'Moden'){
                if ($(this).text().trim() === peralatanUtamaName || tradisi.includes($(this).text().trim())) {
                    $(this).remove();
                }
            }
        });

        
    }

    function nextTab(tabId,actionType = 'save') {              
        Swal.fire({                 
            title: 'Adakah anda pasti?',                 
            text: 'Maklumat akan disimpan sebelum meneruskan.',                 
            icon: 'warning',                 
            showCancelButton: true,                 
            confirmButtonText: 'Simpan & Teruskan',                 
            cancelButtonText: 'Batal'             
        }).then((result) => {                 
            if (result.isConfirmed) {                      
                submitForm(null, actionType, function(response) {                         
                    const tab = document.getElementById(tabId);                         
                    if (tab) {                             
                        new bootstrap.Tab(tab).show();                         
                    }                     
                });                 
            } else {                     
                console.log('User cancelled');                 
            }             
        });         
    }     

    $("#updateBtn").on('click', function() {

        let peralatan_ditukar = $('#peralatan_ditukar').val();
        let alasan_tukar = $('#alasan_tukar').val();
        let perakuan_permohonan = $('input[name="perakuan_permohonan"]:checked').val();

        if(!peralatan_ditukar){
            showAlert('error', 'Sila pilih peralatan yang ditukar.', 'Ralat');
            return;
        }
        if(!alasan_tukar){
            showAlert('error', 'Sila nyatakan alasan penukaran peralatan.', 'Ralat');
            return;
        }
        if(!perakuan_permohonan){
            showAlert('error', 'Sila nyatakan persetujuan atau tidak sebelum meneruskan permohonan ini.', 'Ralat');
            return;
        }

        var formData = $("#form_pptpu").serialize();
        formData += '&simpan=1';
        console.log(formData);
        $.ajax({
            url: "{{ route('pptpu.updateformpptpu') }}",
            type: "POST",
            data: formData, 
            headers: {                     
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                "Accept": "application/json"                 
            },                 
            success: function(response) {                     
                showAlert("success", "Permohonan Berjaya Disimpan!", "Berjaya");
                console.log(response);  
            },                 
            error: function(response) {  
                showAlert("error", response.responseJSON.message, "Ralat");        
                console.log(response);  
            }             
        });

    });

    $("#hantarBtn").on('click', function() {

        let peralatan_ditukar = $('#peralatan_ditukar').val();
        let alasan_tukar = $('#alasan_tukar').val();
        let perakuan_permohonan = $('input[name="perakuan_permohonan"]:checked').val();

        if(!peralatan_ditukar){
            showAlert('error', 'Sila pilih peralatan yang ditukar.', 'Ralat');
            return;
        }
        if(!alasan_tukar){
            showAlert('error', 'Sila nyatakan alasan penukaran peralatan.', 'Ralat');
            return;
        }
        if(!perakuan_permohonan){
            showAlert('error', 'Sila nyatakan persetujuan atau tidak sebelum meneruskan permohonan ini.', 'Ralat');
            return;
        }

        var formData = $("#form_pptpu").serialize();
        formData += '&hantar=1';
        console.log(formData);
        $.ajax({
            url: "{{ route('pptpu.updateformpptpu') }}",
            type: "POST",
            data: formData, 
            headers: {                     
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                "Accept": "application/json"                 
            },                 
            success: function(response) {                     
                showAlert("success", "Permohonan Berjaya Dihantar!", "Berjaya");
            },                 
            error: function(response) {  
                showAlert("error", response.responseJSON.message, "Ralat");        
                console.log(response);  
            }             
        });

    })
   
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
                window.location.href = "{{ route('pptpu.list') }}"; 
            }
        });
    }      
</script>             
@endpush
