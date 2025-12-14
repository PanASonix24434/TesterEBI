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
                            <h3 class="mb-0"></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Lesen</li>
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
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Permohonan Untuk Mendapatkan Lesen Bagi Mengambil *Benih Kerang / Kerang Dewasa Dari Tapak Semula Jadi </h4>
                                </div>                                    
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
                                                            <label class="form-label text-primary">Butir-butir Pengambilan *Benih Kerang / Kerang Dewasa</label>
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
            class="form-control" 
            {{ $completed ? 'disabled' : 'required' }}
        >
            <option value="">-- Select Vessel --</option>
            @foreach($vessels as $vessel)
                <option value="{{ $vessel->id }}" 
                    {{ old('vessel', $form?->applications?->first()?->vessel_id ?? '') == $vessel->id ? 'selected' : '' }}>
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
                                                            
                                                      
                                                       
                                                       <hr>

                                                        <div class="row">
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="shell_type" class="form-label">Jenis Kerang Yang Diambil</label>
                                                                    <div>
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio" name="shell_type" id="benih_kerang_semulajadi" value="benih_kerang_semulajadi" 
                                                                                {{ old('shell_type', $form?->applications?->first()?->shell_type) == 'benih_kerang_semulajadi' ? 'checked' : '' }} {{$completed ? 'disabled' : 'required'}}>
                                                                            <label class="form-check-label" for="benih_kerang_semulajadi">
                                                                                Benih Kerang Semulajadi
                                                                            </label>
                                                                        </div>
                                                                        <div class="form-check">
                                                                            <input class="form-check-input" type="radio" name="shell_type" id="kerang_dewasa_semulajadi" value="kerang_dewasa_semulajadi" 
                                                                                {{ old('shell_type', $form?->applications?->first()?->shell_type) == 'kerang_dewasa_semulajadi' ? 'checked' : '' }} {{$completed ? 'disabled' : 'required'}}>
                                                                            <label class="form-check-label" for="kerang_dewasa_semulajadi">
                                                                                Kerang Dewasa Semulajadi
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                    <span id="shell_type_error" class="text-danger" role="alert">
                                                                        @error('shell_type')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                           
                                                            <div class="col-6">
                                                                <div class="mb-3">
                                                                    <label for="peralatan" class="form-label">Jenis Peralatan </label>
                                                                    <div class="input-group">
                                                                        <select name="peralatan" class="form-select select2bs5" id="peralatan" {{$completed ? 'disabled' : 'required'}}>
                                                                            <option value="">{{ __('app.please_select') }}</option>
                                                                            @foreach($form?->items as $item)
                                                                                <option value="{{ $item->id }}" 
                                                                                    {{ $form?->applications?->first()?->sample_area_items_id == $item->id ? 'selected' : '' }}>
                                                                                    {{ $item->name}}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <span id="peralatan_error" class="text-danger" role="alert">
                                                                        @error('peralatan')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-6">
                                                                <label for="lokasi" class="form-label">Lokasi Tapak Kerang</label>
                                                                <select class="form-select select2bs5" id="lokasi" name="lokasi" autocomplete="off" required height="100%" {{$completed ? 'disabled' : 'required'}}>
                                                                    <option value="">{{ __('app.please_select')}}</option> 
                                                                    @foreach($form?->area_location as $index=> $location)
                                                                        <option value="{{ $location->id }}" 
                                                                            {{ $form?->applications?->first()?->sample_area_location_id == $location->id ? 'selected' : '' }}>
                                                                            {{ $location->name }}
                                                                    </option>
                                                                    @endforeach
                                                                </select>
                                                                <span id="lokasi_error" class="text-danger" role="alert">
                                                                    @error('lokasi')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                            
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="mb-6">
                                                                <label for="kawasan" class="form-label">Kawasan Pendaratan Kerang</label>
                                                                <select class="form-select select2bs5" id="kawasan" name="kawasan" autocomplete="off" required height="100%" disabled>
                                                                    <option value="">{{ __('app.please_select')}}</option> 
                                                                    <option value="{{ $form?->hub->name }}" selected>
                                                                            {{ $form?->hub->name }}
                                                                    </option>
                                                                </select>
                                                                <span id="kawasan_error" class="text-danger" role="alert">
                                                                    @error('kawasan')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-center gap-3 mt-4">
                                                        <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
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
                                                       <div class="d-flex align-items-start">
                                                            <div class="form-check me-2 mt-1">
                                                                <input class="form-check-input" type="checkbox" id="perakuan" name="perakuan" value="1"
                                                                    {{ optional($form)->acknowledgment == '1' ? 'checked' : '' }}
                                                                    {{ $completed ? 'disabled' : 'required' }}>
                                                            </div>
                                                            <label class="form-label mb-0" for="perakuan" style="cursor:pointer;">
                                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                                                                undang-undang boleh dikenakan ke atas saya.
                                                            </label>
                                                        </div>
                                                        <span id="status_error" class="text-danger" role="alert">
                                                            @error('status')
                                                                    <strong>{{ $message }}</strong>
                                                            @enderror  
                                                        </span>
                                                    </div>
                                                    <br/>
                                                    <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('user-tab')"> 
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        @if(!$completed)
                                                            <button type="submit" class="btn btn-secondary btn-sm" onclick="submitForm(event)" value="2">
                                                                <i class="fas fa-save"></i> Simpan
                                                            </button>
                                                            <button type="submit" class="btn btn-success btn-sm" onclick="submitForm(event, 'submit')" value="2">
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
            @if(!$completed)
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
            @else
                const tab = document.getElementById(tabId);
                if (tab) {
                    new bootstrap.Tab(tab).show();
                }
            @endif
        }
    </script>

    <script>
        let currentid = '{{$form?->application?->id}}';

        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });

        document.addEventListener("DOMContentLoaded", function() {
            @if(count($vessels ?? []) == 0)
                @push('styles')
                    <style>
                        .select2-container{
                            display:none;
                        }
                    </style>
                @endpush
                Swal.fire({
                    title: "Info",
                    text: "Vessel Tidak Ditemui. Sila Lakukan Pendaftaran Vesel Terlebih Dahulu.",
                    icon: "info",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then(() => {
                    window.location.href = "{{ route('profile.vesselmanager.index') }}";
                });
            @endif
        });


        function submitForm(event, actionType = 'save',onSuccess= null) {
            if (event && typeof event.preventDefault === 'function') {
                event.preventDefault();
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

        function doSubmit(actionType,onSuccess){
            var formData = new FormData();

            $("#form1, #form3").each(function() {
                var form = $(this)[0];
                var formDataTemp = new FormData(form);

                formDataTemp.forEach((value, key) => {
                    formData.append(key, value);
                });
            });
            formData.append('sampleareaid', '{{request('sampleareaid')}}');
            formData.append('actionType', actionType);

            $.ajax({
                url: "{{ route('license.formsave') }}",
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

                        showAlert("error", "Sila semak borang untuk kesalahan.", "Ralat Pengesahan");
                    } else {
                        showAlert("error", "Ralat tidak dijangka berlaku.", "Ralat");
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
@endpush
