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
                            <h3 class="mb-0">Perakuan ATF</h3>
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
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Perakuan ATF </h4>
                                </div>
                                <div class="card-body" style="margin-left:30px;">
                                    <div class="card mb-10">                                      
                                        <div class="card-header bg-primary">
                                            <h4 class="mb-0" style="color:white;">Sijil ATF </h4>
                                        </div>
                                        <div class="card-body" style="margin-left:30px;">
                                            Dengan sukacitanya dimaklumkan bahawa status permohonan anda bagi Kelulusan ATF telah DILULUSKAN mengikut syarat yang 
                                            telah ditetapkan. Sekiranya anda tidak bersetuju dengan syarat yang telah ditetapkan, anda perlu mengemukakan cadangan 
                                            syarat baru bagi penilaian seterusnya. Pemohon dikehendaki untuk membaca syarat dan peraturan secara menyeluruh sebelum 
                                            memperakui dokumen tersebut.
                                        </div>
                                    </div>
                                    
                                    <div class="card mb-10">                                      
                                        <div class="card-header bg-primary">
                                            <h4 class="mb-0" style="color:white;">Perakuan ATF </h4>
                                        </div>
                                        <div class="card-body" style="margin-left:30px;">
                                            <p style="color:red">Dengan menekan butang ’Hantar’, anda mengesahkan kesahihan maklumat yang telah diisi dan permohonan akan dihantar ke 
                                            peringkat seterusnya.</p>

                                            Saya memperakui bahawa saya telah membaca, memahami dan bersetuju dengan segala syarat dan peraturan yang telah ditetapkan 
                                            bagi kelulusan ATF seperti yang dinyatakan di dalam surat kelulusan.
                                        </div>
                                        <div class="row">
                                            @if($applications_atf->perakuan_atf == 1)
                                                <div class="col-12 justify-content-center">
                                                    <div class="d-flex justify-content-center mb-3">
                                                        <div class="alert alert-success" role="alert">
                                                            <i class="fas fa-check-circle"></i> Anda telah memperakui permohonan ini.
                                                        </div>
                                                    </div>
                                                </div>
                                            @elseif($applications_atf->perakuan_atf == 0 || is_null($applications_atf->perakuan_atf))
                                            <form id="perakuanForm">
                                            @csrf
                                                <div class="col-12 justify-content-center">
                                                    <div class="d-flex justify-content-center mb-3">
                                                        <div class="form-check form-check-inline mx-3">
                                                            <input class="form-check-input" type="radio" name="perakuan_atf" id="setuju" value="1">
                                                            <label class="form-check-label" for="setuju"><strong>Setuju</strong></label>
                                                        </div>
                                                        <div class="form-check form-check-inline mx-3">
                                                            <input class="form-check-input" type="radio" name="perakuan_atf" id="tidak_setuju" value="0">
                                                            <label class="form-check-label" for="tidak_setuju"><strong>Tidak Setuju</strong></label>
                                                        </div>
                                                    </div>
                                                    </div>
                                                    <input type="hidden" id="id_application" name="id_application" value="{{ $applications_atf->id_application }}">
                                            </form>
                                            @endif
                                        </div>
                                    </div>
                                    @if($applications_atf->perakuan_atf == 0)
                                    <div class="row">
                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                
                                                <button type="button" class="btn btn-success btn-sm" id="sentBtn">
                                                    <i class="fas fa-save"></i> Hantar
                                                </button>
                                        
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
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">   

$('#reveal_name').on('click', function() {
    var name = $('#pegawai_name').text();
    Swal.fire({
        title: 'Pegawai Pengesahan',
        text: name,
        icon: 'info',
        confirmButtonText: 'Tutup'
    });
});

$('#sentBtn').on('click', function() {
    let perakuan = $('input[name="perakuan_atf"]:checked').val();
    if (!perakuan) {
        showAlert('warning', 'Sila pilih perakuan sebelum menghantar.');
        return;
    }

    let application_id = $('input[name="id_application"]').val();

    let formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('perakuan_atf', perakuan);
    formData.append('id_application', application_id);

    showAlert('question', 'Adakah anda pasti untuk menghantar perakuan ini?', 'Sahkan', function() {
        $.ajax({
            url: '{{ route("pptpu.perakuanAtfTerima") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                showAlert('success', 'Perakuan anda telah berjaya dihantar.', 'Berjaya', function() {
                    window.location.href = '{{ route("pptpu.senaraiKelulusanAtf") }}';
                });
            },
            error: function(xhr, status, error) {
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Ralat berlaku semasa menghantar perakuan.';
                showAlert('error', errorMessage, 'Ralat');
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
        }             
    });         
}      
</script>              
@endpush
