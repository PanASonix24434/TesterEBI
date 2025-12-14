@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        /* Timeline Vertical Line */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .container-timeline{
             max-height: 400px;
             overflow-y:auto;
        }

        /* Circle Indicator */
        .timeline-point {
            position: absolute;
            left: 0;
            width: 18px;
            height: 18px;
            border-radius: 50%;
        }

        /* Date Styling */
        .timeline-date {
            position: absolute;
            left: 30px;
            top: 0px;
            font-weight: bold;
            color: #333;
            z-index: 1;
        }

        /* Adjust card position */
        .timeline-card {
            margin-left: 20px;
            margin-top: 20px;
        }
    </style>

    <style>
        input[type="file"] {
            display: none;
        }

        .file-upload {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            margin-top: 10px;
        }

        .file-label {
            background-color: #0d6efd;
            color: #fff;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        .file-text {
            font-size: 0.9rem;
            color: #6c757d;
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
                            <h3 class="mb-0">Rayuan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#">Rayuan</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"></li>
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
                                    <h4 class="mb-0" style="color:white;">Rayuan Vessel </h4>
                                </div>
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <!-- User Details -->
                                    @include($prefix_view.'layout.permohonan')
                                    <br>
                                    <!-- Tabs Details -->
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="rayuan-tab" data-bs-toggle="false" href="#rayuan" role="tab"
                                                aria-controls="rayuan" aria-selected="true">Rayuan</a>
                                            </li>
                    
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active " id="rayuan" role="tabpanel" aria-labelledby="rayuan-tab">
                                                <div class="row">
                                                    <div class="col-12 mb-2">
                                                        <label class="form-label text-primary">Rayuan Permohonan</label>
                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                    </div>
                                                </div>
                                               <form id="form3">
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-6">
                                                                <div class="mb-3">
                                                                    <label for="vessel" class="form-label me-3 mb-0">Sebab/Justifikasi Rayuan :</label>
                                                                    <small class="text-muted">Sila nyatakan Sebab rayuan ini.</small>

                                                                    <textarea name="sebab_rayuan" class="form-control"></textarea>
                                                                    <span id="sebab_rayuan_error" class="text-danger" role="alert">
                                                                        @error('sebab_rayuan')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="vessel" class="form-label me-3 mb-0">Dokumen Sokongan :</label>
                                                                    <small class="text-muted">Sila muat naik dokumen sokongan.</small>
                                                                   
                                                                    <div class="file-upload">
                                                                        <label for="fail_sokongan_rayuan" class="file-label">Pilih Fail</label>
                                                                        <span id="fail_sokongan_rayuan_text" class="file-text">Tiada Fail Dipilih</span>
                                                                    </div>
                                                                    <small class="text-muted d-block">
                                                                        Format dibenarkan: PDF. Maksimum 10MB.
                                                                    </small>                                                                       
                                                                    
                                                                    <input type="file" id="fail_sokongan_rayuan" name="fail_sokongan_rayuan" class="form-control" onchange="showFileName(this)">
                                                                    <span id="fail_sokongan_rayuan_error" class="text-danger" role="alert">
                                                                        @error('fail_sokongan_rayuan')
                                                                                <strong>{{ $message }}</strong>
                                                                        @enderror  
                                                                    </span>
                                                                </div>
                                                            </div>    
                                                        </div>
                                                    </div>
                                               
                                                    <div class="d-flex justify-content-center gap-3 mt-4">
                                                        <button type="button" class="btn btn-dark btn-sm" onclick="window.history.back()">
                                                            <i class="fas fa-arrow-left"></i> Kembali
                                                        </button>
                                                        
                                                        <button type="button" class="btn btn-primary btn-sm" onclick="submitForm(event)"> 
                                                                Simpan <i class="fas fa-save"></i>                    
                                                        </button>

                                                        <button type="button" class="btn btn-secondary btn-sm" onclick="submitForm(event,'submit')"> 
                                                                Simpan & Hantar<i class="fas fa-floppy-disk"></i>                    
                                                        </button>
                                                        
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

        function showFileName(input) {
            let text = document.getElementById(input.id + "_text");
            if (input.files.length > 0) {
                text.textContent = input.files[0].name;
            } else {
                text.textContent = "Tiada Fail Dipilih";
            }
        }

        document.addEventListener("DOMContentLoaded", function () {
            if (window.location.hash) {
                let tabId = window.location.hash.substring(1); 
                let tab = document.getElementById(tabId);
                
                if (tab) {
                    tab.click();
                }
            }
        });
   
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });

        function showAlert(type, message, title = "", callback = null) {
            let options = {
                icon: type, // "success", "error", "warning", "info", "question"
                title: title || (type === "warning" ? "Adakah Anda Pasti?" : ""),
                text: message,
            };

            Swal.fire(options).then((result) => {
                if (callback && result.isConfirmed) {
                    callback(); 
                }
            });
        }

        function submitForm(event,actionType = 'save') {
            event.preventDefault();
            document.querySelectorAll('[id$="_error"]').forEach(function(el) {
                el.innerHTML = '';
            });
            Swal.fire({
                icon: "question",
                title: "Adakah Anda Pasti?",
                text: "Adakah Anda ingin menghantar Permohonan ini?",
                showCancelButton: true,
                confirmButtonText: "Hantar!",
                cancelButtonText: "Batal",
                confirmButtonColor: "#28a745",
                cancelButtonColor: "#dc3545"
            }).then((result) => {
                if (result.isConfirmed) {
                    var formData = new FormData();

                    $("#form3").each(function() {
                        var form = $(this)[0];
                        var formDataTemp = new FormData(form);

                        formDataTemp.forEach((value, key) => {
                            formData.append(key, value);
                        });
                    });
                    formData.append("actionType", actionType);

                    $.ajax({
                        url: "{{ route($prefix_route.'saverayuan', ['id' => request('id')]) }}", 
                        type: "POST",
                        data: formData,
                        processData: false,  
                        contentType: false,
                        headers: {
                            "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                            "Accept": "application/json"
                        },
                        success: function(response) {
                            showAlert("success", "Permohonan Berjaya Dikemaskini!", "Berjaya" , function(){
                                if(response.completed){
                                    window.location.href = '{{route($prefix_route.'form',['vessel'=> request('vessel'),'id'=>request('id')])}}';
                                }
                            });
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
                                let errorMessage = xhr.responseJSON.error || "An unexpected error occurred.";
                                showAlert("error", errorMessage, "Error");
                            }
                        }
                    });
                }
            });
        }
    </script>    
@endpush
