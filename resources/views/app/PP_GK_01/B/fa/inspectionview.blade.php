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
                            <h3 class="mb-0">Pemeriksaan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">FA</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pemeriksaan</li>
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
                                    <h4 class="mb-0" style="color:white;">Pemeriksaan Ganti Kulit Sampan/Zon A </h4>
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
                                                <a class="nav-link active" id="inspection-maklumat-tab" data-bs-toggle="tab" href="#inspection-maklumat" role="tab"
                                                aria-controls="maklumat" aria-selected="false">Maklumat Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-enjin-tab" data-bs-toggle="tab" href="#inspection-enjin" role="tab"
                                                aria-controls="enjin" aria-selected="false">Maklumat Enjin</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-peralatan-tab" data-bs-toggle="tab" href="#inspection-peralatan" role="tab"
                                                aria-controls="peralatan" aria-selected="false">Peralatan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-pelayaran-tab" data-bs-toggle="tab" href="#inspection-pelayaran" role="tab"
                                                aria-controls="pelayaran" aria-selected="false">Peralatan Pelayaran</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-keselamatan-tab" data-bs-toggle="tab" href="#inspection-keselamatan" role="tab"
                                                aria-controls="keselamatan" aria-selected="false">Peralatan Keselamatan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-kelengkapan-tab" data-bs-toggle="tab" href="#inspection-kelengkapan" role="tab"
                                                aria-controls="kelengkapan" aria-selected="false">Kelengkapan Menangkap Ikan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="inspection-butiran-tab" data-bs-toggle="tab" href="#inspection-butiran" role="tab"
                                                aria-controls="butiran" aria-selected="false">Butiran Pemeriksaan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            @include($prefix_view.'layout.inspection.maklumatvesel',[
                                                'active'=>true,
                                                'prevtab'=>'back',
                                                'nexttab'=>'inspection-enjin-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.maklumatenjin',[
                                                'prevtab'=>'inspection-maklumat-tab',
                                                'nexttab'=>'inspection-peralatan-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.peralatan',[
                                                'prevtab'=>'inspection-enjin-tab',
                                                'nexttab'=>'inspection-pelayaran-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.maklumatpelayaran',[
                                                'prevtab'=>'inspection-peralatan-tab',
                                                'nexttab'=>'inspection-keselamatan-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.maklumatkeselamatan',[
                                                'prevtab'=>'inspection-pelayaran-tab',
                                                'nexttab'=>'inspection-kelengkapan-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.maklumatkelengkapanmenangkapikan',[
                                                'prevtab'=>'inspection-keselamatan-tab',
                                                'nexttab'=>'inspection-butiran-tab'
                                            ])

                                            @include($prefix_view.'layout.inspection.butiranpemeriksaan',[
                                                'prevtab'=>'inspection-kelengkapan-tab',
                                                'submit'=>true
                                            ])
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

        function nextTab(tabId) {
            @if($readonly)
                const tab = document.getElementById(tabId);
                console.log(tab);
                if(tabId == 'back'){
                    window.history.back();
                }
                if (tab) {
                    new bootstrap.Tab(tab).show();
                }
            @else
                Swal.fire({
                    title: 'Adakah anda pasti?',
                    text: 'Maklumat akan disimpan sebelum meneruskan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Simpan & Teruskan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitForm(null, 'save', function(response) {
                            console.log(tabId);
                            const tab = document.getElementById(tabId);
                            console.log(tab);
                            if(tabId == 'back'){
                                window.history.back();
                            }
                            if (tab) {
                                new bootstrap.Tab(tab).show();
                            }
                        });
                    } else {
                        console.log('User cancelled');
                    }
                });
            @endif
        }

        function submitForm(event , actionType = 'save',onSuccess) {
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

            let form;
            if ($('#butiran_pemilik').is(':visible')) {
                form = $('#butiran_pemilik');
            } else if($('#maklumat_vesel').is(':visible')) {
                form = $('#maklumat_vesel');
            }
            else if($('#maklumat_enjin').is(':visible')){
                form = $('#maklumat_enjin');
            }
            else if($('#maklumat_pelayaran').is(':visible')){
                form = $('#maklumat_pelayaran');
            }
            else if($('#maklumat_keselamatan').is(':visible')){
                form = $('#maklumat_keselamatan');
            }
            else if($('#maklumat_kelengkapan').is(':visible')){
                form = $('#maklumat_kelengkapan');
            }
            else if($('#maklumat_butiran').is(':visible')){
                form = $('#maklumat_butiran');
            }
            else{
                showAlert("error", "Ralat yang tidak dijangka telah berlaku.", "Ralat");
                return;
            }

            const formData = new FormData(form[0]);
            formData.append('actionType', actionType);

            $.ajax({
                url: "{{ route($prefix_route.$user_type.'lpi.saveinspection',['id' => request('id'),'version'=>$inspection->version ?? 1]) }}",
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
                        window.location.href = '{{route($prefix_route.$user_type.'list')}}';
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $(".text-danger").text("");

                        $.each(errors, function(key, value) {
                            const errorId = key.replaceAll('.', '_');
                            form.find("#" + errorId + "_error").html("<strong>" + value[0] + "</strong>");
                        });

                        showAlert("error", "Sila semak borang untuk sebarang ralat.", "Ralat Pengesahan");
                    } else {
                        showAlert("error", "Ralat yang tidak dijangka telah berlaku.", "Ralat");
                    }
                }
            });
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
    </script>

    <script>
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

    </script>    
@endpush
