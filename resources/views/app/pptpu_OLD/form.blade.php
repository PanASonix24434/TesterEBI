@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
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
                            <h3 class="mb-0">Permohonan Tukar Peralatan Menangkap Ikan Utama</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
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
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="user-tab" data-bs-toggle="tab" href="#user" role="tab"
                                                aria-controls="user" aria-selected="true">Butiran Permohon</a>
                                            </li>
                                        </ul>
                                        <form id="form_pptpu" >
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
                                                    <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">Permohonan Tukar Peralatan Menangkap Ikan Utama</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vesel" class="form-label">1. Vessel</label>
                                                            <select id="no_pendaftaran_vesel" name="no_pendaftaran_vesel" class="form-control" onchange="getVesselTools(this.value)">
                                                                <option value="">-- Sila Pilih Vessel --</option>
                                                                @foreach ($vessels as $vessel)
                                                                    <option value="{{ $vessel['id'] }}">{{ $vessel['no_pendaftaran'] }} - {{ $vessel['peralatan_utama_name'] }}</option>
                                                                @endforeach
                                                                <!-- Tambah pilihan vessel lain di sini -->
                                                            </select>
                                                            <input type="hidden" id="peralatan_asal" name="peralatan_asal" size="50">
                                                            <input type="hidden" id="no_pendaftaran" name="no_pendaftaran" size="50">
                                                            <input type="hidden" id="vessel_id" name="vessel_id" size="50">
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="peralatan_ditukar" class="form-label">2. Peralatan</label>
                                                            <select id="peralatan_ditukar" name="peralatan_ditukar" class="form-control">
                                                                <option value="">-- Sila Pilih Peralatan --</option>
                                                                @foreach ($tools as $tool)
                                                                    <option value="{{ $tool['id'] }}">{{ $tool['name'] }}</option>
                                                                @endforeach
                                                                <!-- Tambah pilihan peralatan lain di sini -->
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="jenis_peralatan" class="form-label">Jenis Peralatan Penangkapan Ikan</label>
                                                            <input id="jenis_peralatan" name="jenis_peralatan" class="form-control" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 mb-4">
                                                            <label for="alasan_tukar" class="form-label">Alasan Penukaran Peralatan Utama</label>
                                                            <textarea id="alasan_tukar" name="alasan_tukar" class="form-control" rows="3" placeholder="Sila nyatakan alasan penukaran peralatan utama" style="margin-bottom: 10px;"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">Perakuan</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 mb-2 d-flex align-items-start">
                                                            <label class="form-label" for="perakuan">
                                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                                                                undang-undang boleh dikenakan ke atas saya.

                                                                <br><br>
                                                                <div class="d-flex justify-content-center mb-3">
                                                                    <div class="form-check form-check-inline mx-3">
                                                                        <input class="form-check-input" type="radio" name="perakuan_permohonan" id="setuju" value="1">
                                                                        <label class="form-check-label" for="setuju">Setuju</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline mx-3">
                                                                        <input class="form-check-input" type="radio" name="perakuan_permohonan" id="tidak_setuju" value="0">
                                                                        <label class="form-check-label" for="tidak_setuju">Tidak Setuju</label>
                                                                    </div>
                                                                </div>

                                                            </label>
                                                            
                                                        </div>
                                                    </div>

                                                    <div id="bersyarat" style="display: none;">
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
                                                                            <input class="form-check-input" type="radio" name="perakuan_bersyarat" id="setuju" value="1">
                                                                            <label class="form-check-label" for="setuju"><strong>Setuju</strong></label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline mx-3">
                                                                            <input class="form-check-input" type="radio" name="perakuan_bersyarat" id="tidak_setuju" value="0">
                                                                            <label class="form-check-label" for="tidak_setuju"><strong>Tidak Setuju</strong></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                                <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('user-tab')"> 
                                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                                </button>

                                                                <button type="button" class="btn btn-secondary btn-sm" id="saveBtn">
                                                                    <i class="fas fa-save"></i> Simpan
                                                                </button>
                                                                <button type="button" class="btn btn-success btn-sm" id="sentBtn">
                                                                    <i class="fas fa-save"></i> Simpan & Hantar
                                                                </button>
                                                        
                                                            <br/>
                                                        </div>
                                                    </div>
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
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">         
      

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

    function getVesselTools(vesselId) {

        let vId = vesselId;
        
        $.ajax({
            // url: "{{ route('pptpu.getVesselTools', ['_ID_']) }}".replace('_ID_', vId),
            url: "{{ route('pptpu.getVesselTools') }}",
            type: 'GET',
             data: {
                    id: vId
                },
            success: function(response) {
                let idPeralatan = response.data.peralatan_utama;
                let noPendaftaran = response.data.no_pendaftaran;
                let peralatanUtamaName = response.data.peralatan_utama_name;
                let vesselId = response.data.id;

                $('#peralatan_asal').attr('value', idPeralatan);
                $('#no_pendaftaran').attr('value', noPendaftaran);
                $('#vessel_id').attr('value', vesselId);

                let tradisi = ['BUBU','RAWAI','PUKAT HANYUT'];
                let moden = ['PUKAT TUNDA','PUKAT JERUT'];
                let jenis_peralatan = '';

                if(tradisi.includes(peralatanUtamaName)){
                    jenis_peralatan = 'Tradisi';
                    $('#jenis_peralatan').val('Tradisi');
                    $('#bersyarat').hide();
                } else if(moden.includes(peralatanUtamaName)){
                    jenis_peralatan = 'Moden';
                    $('#jenis_peralatan').val('Moden');
                    $('#bersyarat').show();
                } else {
                    jenis_peralatan = '';
                }

                // Make the clone global (window.originalPeralatanOptions)
                if (typeof window.originalPeralatanOptions === 'undefined' || !window.originalPeralatanOptions || !window.originalPeralatanOptions.length) {
                    window.originalPeralatanOptions = $('#peralatan_ditukar').children().clone(true);
                }

                // Always restore original options first
                $('#peralatan_ditukar').empty().append(window.originalPeralatanOptions.clone(true));

                if (jenis_peralatan == 'Tradisi') {
                    $('#peralatan_ditukar').find('option').filter(function() {
                        return $(this).text() === peralatanUtamaName || moden.includes($(this).text());
                    }).remove();
                } else if (jenis_peralatan == 'Moden') {
                    $('#peralatan_ditukar').find('option').filter(function() {
                        return $(this).text() === peralatanUtamaName || tradisi.includes($(this).text());
                    }).remove();
                } // No need for else, already restored above
            },
            error: function() {
                // showAlert('error', 'Gagal mendapatkan peralatan untuk vessel ini. Sila cuba lagi.', 'Ralat');
                $('#peralatan_asal').val('');
                // Restore global clone if exists
                if (typeof window.originalPeralatanOptions !== 'undefined' && window.originalPeralatanOptions && window.originalPeralatanOptions.length) {
                    $('#peralatan_ditukar').empty().append(window.originalPeralatanOptions.clone(true));
                }
            }
        });

    }

    $("#saveBtn").on('click', function() {

        let idVessel = $('#no_pendaftaran_vesel').val();
        let peralatan_ditukar = $('#peralatan_ditukar').val();
        let alasan_tukar = $('#alasan_tukar').val();
        let perakuan_permohonan = $('input[name="perakuan_permohonan"]:checked').val();
        let perakuan_bersyarat = $('input[name="perakuan_bersyarat"]:checked').val();

         // Validasi sebelum hantar

        if(!idVessel){
            showAlert('error', 'Sila pilih vessel terlebih dahulu.', 'Ralat');
            return;
        }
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
        if(!perakuan_bersyarat && $('#jenis_peralatan').val() == 'Moden'){
            showAlert('error', 'Sila nyatakan persetujuan atau tidak untuk permohonan bersyarat.', 'Ralat');
            return;
        }

        var formData = $("#form_pptpu").serialize();

        $.ajax({
            url: "{{ route('pptpu.saveform') }}",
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

    $("#sentBtn").on('click', function() {

        let idVessel = $('#no_pendaftaran_vesel').val();
        let peralatan_ditukar = $('#peralatan_ditukar').val();
        let alasan_tukar = $('#alasan_tukar').val();
        let perakuan_permohonan = $('input[name="perakuan_permohonan"]:checked').val();
        let perakuan_bersyarat = $('input[name="perakuan_bersyarat"]:checked').val();

        // Add a hidden input to indicate this is a "sent" action
        if ($('#form_pptpu input[name="sent"]').length === 0) {
            $('#form_pptpu').append('<input type="hidden" name="sent" value="1">');
        } else {
            $('#form_pptpu input[name="sent"]').val('1');
        }

         // Validasi sebelum hantar

        if(!idVessel){
            showAlert('error', 'Sila pilih vessel terlebih dahulu.', 'Ralat');
            return;
        }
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
        if(!perakuan_bersyarat && $('#jenis_peralatan').val() == 'Moden'){
            showAlert('error', 'Sila nyatakan persetujuan atau tidak untuk permohonan bersyarat.', 'Ralat');
            return;
        }

        var formData = $("#form_pptpu").serialize();

        $.ajax({
            url: "{{ route('pptpu.saveform') }}",
            type: "POST",
            data: formData, 
            headers: {                     
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                "Accept": "application/json"                 
            },                 
            success: function(response) {                     
                showAlert("success", "Permohonan Berjaya Dihantar!", "Berjaya");
                console.log(response);    
            },                 
            error: function(response) {  
                showAlert("error", response.responseJSON.message, "Ralat");
                console.log(response);  
            }             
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
            window.location.href = "{{ route('pptpu.form') }}";
        }
    });
}      
</script>             
@endpush
