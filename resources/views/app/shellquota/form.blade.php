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
                            <h3 class="mb-0">Permohonan Kuota Kerang</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Kuota Kerang</li>
                                </ol>
                            </nav>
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
                                                <a class="nav-link active" id="user-tab" data-bs-toggle="false" href="#user" role="tab"
                                                aria-controls="user" aria-selected="true">Butiran Permohon</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="project-tab" data-bs-toggle="false" href="#project" role="tab"
                                                aria-controls="project" aria-selected="false">Kawasan Projek</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="perakuan-tab" data-bs-toggle="false" href="#perakuan" role="tab"
                                                aria-controls="perakuan" aria-selected="false">Perakuan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
                                                <form id="form1">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{$form?->id}}">
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">Butiran Am Individu</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-6">
                                                               <label for="vessel" class="form-label">Vessel:</label>
                                                                <select 
                                                                    id="vessel" 
                                                                    name="vessel" 
                                                                    {{$completed ? 'disabled' : 'required'}} 
                                                                    class="form-control"
                                                                >
                                                                    <option value="">-- Select Vessel --</option>
                                                                    @foreach($vessels as $vessel)
                                                                        <option value="{{ $vessel->vessel_no }}" 
                                                                            {{ old('vessel', $form?->vessel_no ?? '') == $vessel->vessel_no ? 'selected' : '' }}>
                                                                            {{ $vessel->vessel_no }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                <span id="vessel_error" class="text-danger" role="alert">
                                                                    @error('vessel')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror
                                                                </span>

                                                            </div>  
                                                        </div>
                                                        <div class="col-6">
                                                            <!-- User FullName -->
                                                            <div class="mb-3">
                                                                <label for="name" class="form-label">1. Nama Pemilik Sistem Kultur Laut (SKL) : </label>
                                                                <input type="text" id="name" name="name" class="form-control" style="text-transform: uppercase" value="{{auth()->user()->name}}" readonly />
                                                                <span id="name_error" class="text-danger" role="alert">
                                                                    @error('name')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror   
                                                                </span>
                                                            </div>
                                                                                             
                                                        </div>
                                                        <div class="col-6">
                                                            <!-- ICNo -->
                                                            <div class="mb-3">
                                                                <label for="nomborkp" class="form-label">2. Nombor KP / Pendaftaran Syarikat : </label>
                                                                <input type="text" id="name" name="nomborkp" class="form-control" style="text-transform: uppercase" value="{{auth()->user()->username}}" readonly />
                                                                <span id="nomborkp_error" class="text-danger" role="alert">
                                                                    @error('nomborkp')
                                                                            <strong>{{ $message }}</strong>
                                                                    @enderror  
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Butiran Maklumat Sistem Kultur Laut (SKL)</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="nomborlesen" class="form-label">3. Nombor Lesen SKL : </label>
                                                                    <input type="text" id="nomborlesen" name="nomborlesen" class="form-control" style="text-transform: uppercase" value="{{$form?->skl_license_no}}" {{$completed ? 'disabled' : 'required'}} />
                                                                    <span id="nomborlesen_error" class="text-danger" role="alert">
                                                                        @error('nomborlesen')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="tarikhlesen" class="form-label">4. Tarikh Lesen Dikeluarkan : </label>
                                                                    <div class="input-group " >
                                                                        <input type="text" name="tarikhlesen" class="form-control datepicker" id="tarikhlesen" value="{{$form?->skl_license_date->format('d/m/Y')}}" placeholder="DD/MM/YYYY" {{$completed ? 'disabled' : 'required'}}>
                                                                        <label class="input-group-text" for="tarikhlesen"><i class="bi bi-calendar"></i></label>
                                                                    </div>
                                                                    <span id="tarikhlesen_error" class="text-danger" role="alert">
                                                                        @error('tarikhlesen')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="tariktamat" class="form-label">5. Tarikh Tamat SKL : </label>
                                                                    <div class="input-group" >
                                                                        <input type="text" name="tariktamat" class="form-control datepicker" id="tariktamat" placeholder="DD/MM/YYYY" value="{{$form?->skl_expiry_date->format('d/m/Y')}}" {{$completed ? 'disabled' : 'required'}}>
                                                                        <label class="input-group-text" for="tariktamat"><i class="bi bi-calendar"></i></label>
                                                                    </div>   
                                                                    <span id="tariktamat_error" class="text-danger" role="alert">
                                                                        @error('tariktamat')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>                                                             
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="lesentol" class="form-label">6. Lesen TOL : </label>
                                                                    <input type="text" id="lesentol" name="lesentol" class="form-control" style="text-transform: uppercase" value="{{$form?->license_tol}}" {{$completed ? 'disabled' : 'required'}} />
                                                                    <span id="lesentol_error" class="text-danger" role="alert">
                                                                        @error('lesentol')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="saizbenih" class="form-label">7. Saiz Benih : </label>
                                                                    <input type="number" id="saizbenih" name="saizbenih" class="form-control" style="text-transform: uppercase" step="0.1" min="4" max="10" value="{{$form?->seeds_size}}" {{$completed ? 'disabled' : 'required'}} />
                                                                    <span id="saizbenih_error" class="text-danger" role="alert">
                                                                        @error('saizbenih')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="salinanlesen" class="form-label">8. Salinan Lesen SKL : </label>
                                                                    <input type="file" id="salinanlesen" name="salinanlesen" class="form-control" style="text-transform: uppercase" {{$completed ? 'disabled' : 'required'}} />
                                                                    <span id="salinanlesen_error" class="text-danger" role="alert">
                                                                        @error('salinanlesen')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-3 mt-4">
                                                        <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('project-tab')"> 
                                                                Teruskan <i class="fas fa-arrow-right"></i>                    
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>

                                            {{-- Project --}}
                                            <div class="tab-pane fade" id="project" role="tabpanel" aria-labelledby="project-tab">
                                                <form id="form2">
                                                    @csrf
                                                    <div>
                                                        <div class="row">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Kawasan Projek</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                            </div>
                                                        </div>

                                                        @for($i = 0; $i < 4; $i++)
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <label class="form-label fw-bold">Point {{ $i + 1 }}</label>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="longitud_{{ $i }}" class="form-label">Longitud: <span class="text-danger">*</span></label>
                                                                        <input type="text" id="longitud_{{ $i }}" name="longitud[]" data-type="lng" data-index="{{ $i }}" class="form-control coordinate-input"
                                                                            value="{{ $form?->location[$i]['longitude'] ?? '' }}" {{ $completed ? 'disabled' : 'required' }} />
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="latitud_{{ $i }}" class="form-label">Latitud: <span class="text-danger">*</span></label>
                                                                        <input type="text" id="latitud_{{ $i }}" name="latitud[]" data-type="lat" data-index="{{ $i }}" class="form-control coordinate-input"
                                                                            value="{{ $form?->location[$i]['latitude'] ?? '' }}" {{ $completed ? 'disabled' : 'required' }} />
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endfor

                                                        <hr>    
                                                        <div class="row">
                                                            <div class="col-12 mb-2">
                                                                <label for="keluasan" class="form-label">Keluasan Kawasan (hektar)</label>
                                                                <input type="text" id="keluasan" name="keluasan" class="form-control"  value="{{$form?->land_area}}" {{$completed ? 'disabled' : 'required'}}>
                                                            </div>
                                                        </div>                  
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-3 mt-4">
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('user-tab')"> 
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('perakuan-tab')"> 
                                                                Teruskan <i class="fas fa-arrow-right"></i>                    
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                            {{-- Perakuan --}}
                                            <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                                <form id="form3">
                                                    @csrf
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">Perakuan</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                   <div class="row">
                                                        <div class="col-12 mb-2 d-flex align-items-start">
                                                            <div class="form-check me-2">
                                                                <input class="form-check-input" type="checkbox" id="perakuan" name="perakuan" value="1"
                                                                    {{ optional($form)->acknowledgment == '1' ? 'checked' : '' }}
                                                                    {{ $completed ? 'disabled' : 'required' }}>
                                                            </div>
                                                            <label class="form-label" for="perakuan">
                                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                                                                undang-undang boleh dikenakan ke atas saya.
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <br/>
                                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('project-tab')"> 
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        @if(!$completed)
                                                            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)" value="3">
                                                                <i class="fas fa-save"></i> Simpan
                                                            </button>
                                                            <button type="submit" class="btn btn-success btn-sm" onclick="submitForm(event,'submit')" value="3">
                                                                <i class="fas fa-save"></i> Simpan & Hantar
                                                            </button>
                                                        @endif
                                                        <br/>
                                                    </div>
                                                    <br/>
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
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">         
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
</script>      

<script>         
$('.datepicker').datepicker({             
    format: 'dd/mm/yyyy',             
    autoclose: true,             
    todayHighlight: true         
});          

function submitForm(event , actionType = 'save',onSuccess = null) {             
    if (event && typeof event.preventDefault === 'function') {                 
        event.preventDefault();             
    } 

    // ✅ VALIDATION FOR TARIKH TINGGAL DI SINI
    const tarikhLesen = document.getElementById("tarikhlesen").value;
    const tarikhTamat = document.getElementById("tariktamat").value;

    if (tarikhLesen && tarikhTamat) {
        const partsTamat = tarikhTamat.split('/');
        const tamatDate = new Date(partsTamat[2], partsTamat[1] - 1, partsTamat[0]);
        const today = new Date();

        if (today > tamatDate) {
            Swal.fire({
                icon: "error",
                title: "Lesen Tamat Tempoh!",
                text: "Tarikh Tamat SKL telah tamat tempoh. Sila perbaharui lesen terlebih dahulu.",
            });
            return; // ❌ stop submission
        }
    }

    if (event) {                 
        Swal.fire({                     
            icon: "question",                     
            title: "Adakah Anda Pasti?",                     
            text: "Adakah Anda ingin Simpan Permohonan ini?",                     
            showCancelButton: true,                     
            confirmButtonText: "Simpan!",                     
            cancelButtonText: "Batal",                     
            confirmButtonColor: "#28a745",                     
            cancelButtonColor: "#dc3545"                 
        }).then((result) => {                     
            if (result.isConfirmed) {                         
                doSubmit(actionType,onSuccess);                     
            }                 
        });             
    } else {                 
        doSubmit(actionType,onSuccess);             
    }                     
}          

function doSubmit(actionType,onSuccess = null){             
    var formData = new FormData();              
    $("#form1, #form2, #form3").each(function() {                 
        var form = $(this)[0];                 
        var formDataTemp = new FormData(form);                  
        formDataTemp.forEach((value, key) => {                     
            formData.append(key, value);                 
        });             
    });              
    formData.append('actionType',actionType);              
    $.ajax({                 
        url: "{{ route('shellquota.saveform') }}",                 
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
            $('input[name="id"]').val(response.id);                     
            if (typeof onSuccess === "function") {                         
                onSuccess(response);                     
            }                     
            if(response.completed){                         
                window.location.reload();                     
            }                 
        },                 
        error: function(xhr) {                     
            if (xhr.status === 422) {                         
                let errors = xhr.responseJSON.errors;                         
                $(".text-danger").text("");                          
                $.each(errors, function(key, value) {                             
                    $("#" + key + "_error").html("<strong>" + value[0] + "</strong>");                         
                });                          
                showAlert("error", "Sila semak borang untuk ralat.", "Ralat Pengesahan");                     
            } else {                         
                showAlert("error", "Ralat tidak dijangka telah berlaku.", "Ralat");                     
            }                 
        }             
    });         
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
        if (callback && result.isConfirmed) {                     
            callback();                  
        }             
    });         
}      
</script>            

<script>         
document.addEventListener("DOMContentLoaded", function () {             
    const inputs = document.querySelectorAll(".coordinate-input");             
    const totalPoints = 4;              

    function getCoordinates() {                 
        const coords = [];                 
        for (let i = 0; i < totalPoints; i++) {                     
            const lat = parseFloat(document.getElementById(`latitud_${i}`).value);                     
            const lng = parseFloat(document.getElementById(`longitud_${i}`).value);                     
            if (!isNaN(lat) && !isNaN(lng)) {                         
                coords.push([lng, lat]); // Turf uses [lng, lat]                     
            }                 
        }                 
        return coords.length === totalPoints ? coords : null;             
    }              

    function calculateAreaWithTurf(coords) {                 
        // Close the polygon by repeating the first point                 
        coords.push(coords[0]);                  
        const polygon = turf.polygon([coords]);                 
        const areaSqMeters = turf.area(polygon);                 
        const areaHectares = areaSqMeters / 10000;                  
        document.getElementById("keluasan").value = areaHectares.toFixed(4);             
    }              

    inputs.forEach(input => {                 
        input.addEventListener("input", () => {                     
            const coords = getCoordinates();                     
            if (coords) {                         
                calculateAreaWithTurf(coords);                     
            }                 
        });             
    });         
});     
</script>  
@endpush
