@extends('layouts.app_new_ui')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
@endpush

@section('content')
<div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                    <div class="row justify-content-center">
                        <div class="col-12">
                            <!-- Card -->
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    Permohonan
                                </div>                                   
                                <div class="card-body">
                                    <!-- Tajuk borang -->
                                     <h5 class="mb-0">Permohonan Tukar Peralatan Menangkap Ikan Utama</h5>
                                    <small class="text-muted">Sila isi semua ruangan bertanda <span class="text-danger">*</span>.</small>
                                    <hr class="mb-4">
                                    <!-- Tab content -->
                                        <form id="form_pptpu" enctype="multipart/form-data">
                                        
                                            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                                            @csrf
                                            <div class="row">
                                                <div class="col-6 mb-2">
                                                    <label for="no_pendaftaran_vesel" class="form-label">1. Vesel <span class="text-danger">*</span></label>
                                                    <select id="no_pendaftaran_vesel" name="no_pendaftaran_vesel" class="form-select" onchange="getVesselTools(this.value)" required>
                                                        <option value="">-- Sila Pilih Vesel --</option>
                                                        @foreach ($vessels as $vessel)
                                                            <option value="{{ $vessel['id'] }}">{{ $vessel['no_pendaftaran'] }}</option>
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
                                                    <select id="peralatan_ditukar" name="peralatan_ditukar" class="form-select" required>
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
                                                    <label for="dokumen_sokongan" class="form-label">3. Dokumen Sokongan</label> <span class="text-danger">*</span>
                                                    <div id="dokumen-container">
                                                        <div class="dokumen-item mb-2">
                                                            <div class="input-group">
                                                                <input type="file" name="dokumen_sokongan[]" class="form-control dokumen-input" accept="application/pdf" onchange="validateFile(this)" required>
                                                                <button type="button" class="btn btn-success btn-add-dokumen"><i class="fa fa-plus"></i></button>
                                                                <button type="button" class="btn btn-danger btn-remove-dokumen" style="display:none;"><i class="fa fa-minus"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-12 mb-4">
                                                    <label for="alasan_tukar" class="form-label">Alasan Penukaran Peralatan Utama</label> <span class="text-danger">*</span>
                                                    <textarea id="alasan_tukar" name="alasan_tukar" class="form-control" rows="5" placeholder="Sila nyatakan alasan penukaran peralatan utama" style="margin-bottom: 10px;" required></textarea>
                                                </div>
                                            </div>

                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                               
                                            <div class="row">
                                                <div class="col-12 mb-2 d-flex align-items-start">
                                                    

                                                    <!-- Pengesahan -->
                                                    <div class="form-check mb-3 text-center">
                                                        <input class="form-check-input" type="checkbox" id="perakuan_permohonan" name="perakuan_permohonan" value="1" required>
                                                        <label class="form-check-label required mb-3">
                                                            Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                            Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan
                                                            undang-undang boleh dikenakan ke atas saya.
                                                        </label>
                                                    </div>
                                                    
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
                                                        <!-- <a href="{{ route('menu_PertukaranPeralatanUtama') }}">
                                                            <button type="button" class="btn btn-dark">
                                                                <i class="fa fa-arrow-left"></i> Kembali
                                                            </button>
                                                        </a> -->
                                                        <button type="button" class="btn btn-primary" id="saveBtn">
                                                            <i class="fa fa-save"></i> Simpan
                                                        </button>
                                                        <button type="button" class="btn btn-success" id="sentBtn">
                                                            <i class="fa fa-paper-plane"></i> Hantar
                                                        </button>
                                                
                                                    <br/>
                                                </div>
                                            </div>
                                                
                                        </form>
                                    
                                </div>
                            </div>
                            <a href="{{ route('menu_PertukaranPeralatanUtama') }}">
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
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>      

<script type="text/javascript">

    $(document).ready(function() {
        // Add new dokumen input
        $(document).on('click', '.btn-add-dokumen', function() {
            let newItem = $('.dokumen-item:first').clone(); // clone the first one
            newItem.find('input').val(''); // clear file input
            newItem.find('.btn-remove-dokumen').show(); // show remove button
            $('#dokumen-container').append(newItem); // add to container
        });

        // Remove dokumen input
        $(document).on('click', '.btn-remove-dokumen', function() {
            $(this).closest('.dokumen-item').remove();
        });
    });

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
                    $('#bersyarat').hide();
                } else if(moden.includes(peralatanUtamaName)){
                    jenis_peralatan = 'Komersil';
                    $('#jenis_peralatan').val('Komersil');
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
                } 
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
        let dokumen_tambahan = [];
        let valid = true;

        // Reset validation state before checking
        $('input[name="dokumen_sokongan[]"]').removeClass('is-invalid');

        $('input[name="dokumen_sokongan[]"]').each(function(index) {
            const file = this.files[0];
            const input = $(this);

            // 1️⃣ Check if file is selected
            if (!file) {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Sila muat naik dokumen pada baris ke-${index + 1}.`, 'Ralat');
                return false; // Stop further validation
            }

            // 2️⃣ Check file type
            if (file.type !== 'application/pdf') {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Fail "${file.name}" mesti dalam format PDF.`, 'Ralat');
                return false;
            }

            // 3️⃣ Check file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Fail "${file.name}" melebihi had 10MB.`, 'Ralat');
                return false;
            }

            // 4️⃣ If valid, push into array
            dokumen_tambahan.push(file);
        });

        // 5️⃣ Ensure at least one file uploaded
        if (dokumen_tambahan.length === 0) {
            valid = false;
            showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
            return false;
        }

        // 6️⃣ Final check before submit
        if (valid) {
            console.log("✅ Semua fail sah:", dokumen_tambahan);
            // proceed with form submit / AJAX here
        } else {
            console.warn("❌ Terdapat ralat pada input fail");
            showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
            return false;
        }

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
            showAlert('error', 'Sila nyatakan sahkan perakuan sebelum meneruskan permohonan ini.', 'Ralat');
            return;
        }
        if(!perakuan_bersyarat && $('#jenis_peralatan').val() == 'Komersil'){
            showAlert('error', 'Sila nyatakan persetujuan atau tidak untuk permohonan bersyarat.', 'Ralat');
            return;
        }

        var formData = new FormData($("#form_pptpu")[0]);
        
        // Append each file individually
        dokumen_tambahan.forEach(function(file, index) {
            formData.append('dokumen_sokongan[]', file);
        });

        $.ajax({
            url: "{{ route('pptpu.saveform') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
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
        let dokumen_tambahan = [];
        let valid = true;

        // Reset validation state before checking
        $('input[name="dokumen_sokongan[]"]').removeClass('is-invalid');

        $('input[name="dokumen_sokongan[]"]').each(function(index) {
            const file = this.files[0];
            const input = $(this);

            // 1️⃣ Check if file is selected
            if (!file) {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Sila muat naik dokumen pada baris ke-${index + 1}.`, 'Ralat');
                return false; // Stop further validation
            }

            // 2️⃣ Check file type
            if (file.type !== 'application/pdf') {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Fail "${file.name}" mesti dalam format PDF.`, 'Ralat');
                return false;
            }

            // 3️⃣ Check file size (max 10MB)
            if (file.size > 10 * 1024 * 1024) {
                valid = false;
                input.addClass('is-invalid');
                showAlert('error', `Fail "${file.name}" melebihi had 10MB.`, 'Ralat');
                return false;
            }

            // 4️⃣ If valid, push into array
            dokumen_tambahan.push(file);
        });

        // 5️⃣ Ensure at least one file uploaded
        if (dokumen_tambahan.length === 0) {
            valid = false;
            showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
            return false;
        }

        // 6️⃣ Final check before submit
        if (valid) {
            console.log("✅ Semua fail sah:", dokumen_tambahan);
            // proceed with form submit / AJAX here
        } else {
            console.warn("❌ Terdapat ralat pada input fail");
            showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
            return false;
        }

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


        var formData = new FormData($("#form_pptpu")[0]);
        formData.append('dokumen_tambahan', dokumen_tambahan);

        $.ajax({
            url: "{{ route('pptpu.saveform') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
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

function validateFile(input) {
    const file = input.files[0];
    if (file) {
        const fileType = file.type;
        const fileSize = file.size;
        const maxSize = 10 * 1024 * 1024; // 10MB


        if (fileType !== 'application/pdf') {
            showAlert('error', 'Sila muat naik fail dalam format PDF sahaja.', 'Ralat');
            $('#saveBtn').prop('disabled', true);
            $('#sentBtn').prop('disabled', true);
            input.value = ''; // Clear the input
        } else if (fileSize > maxSize) {
            showAlert('error', 'Saiz fail melebihi 10MB. Sila muat naik fail yang lebih kecil.', 'Ralat');
            $('#saveBtn').prop('disabled', true);
            $('#sentBtn').prop('disabled', true);
            input.value = ''; // Clear the input
        } else {
            // File is valid
            $('#saveBtn').prop('disabled', false);
            $('#sentBtn').prop('disabled', false);
        }
    }
}    
   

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
        if (result.isConfirmed) {
            if (typeof callback === 'function') {
            // If a callback is provided, execute it (do not auto-reload)
            callback();
            } else {
            // No callback: reload page only on success, do nothing on error
            if (type === 'success') {
                location.href = "{{ route('pptpu.list') }}";
            } else {
                Swal.close();
            }
            }
        }
    });
}      
</script>             
@endpush
