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
                                <li class="breadcrumb-item active" aria-current="page">Lesen Kerang Kultur</li>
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
                                    <h4 class="mb-0" style="color:white;">Permohonan</h4>
                                </div>                       
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="user-tab" data-bs-toggle="tab" href="#user" role="tab"
                                                aria-controls="user" aria-selected="true">Maklumat Pemilik Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="maklumat-tab" data-bs-toggle="false" href="#maklumat" role="tab"
                                                aria-controls="maklumat" aria-selected="false">Maklumat Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="false" href="#dokumen" role="tab"
                                                aria-controls="dokumen" aria-selected="false">Dokumen Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="perakuan-tab" data-bs-toggle="false" href="#perakuan" role="tab"
                                                aria-controls="perakuan" aria-selected="false">Perakuan</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                            {{-- User Details --}}
                                            @include($prefix_view.'tab.butiranpermohonan',[
                                                'active'=>true,
                                            ])

                                            {{-- Maklumat Pemohon --}}
                                            @include($prefix_view.'tab.maklumatpemohon')

                                            @include($prefix_view.'tab.dokumenpermohonan',[
                                                'nexttab'=>'perakuan-tab'
                                            ])

                                            {{-- Perakuan --}}
                                            @include($prefix_view.'tab.perakuan')
                                            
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
    
        $('.datepicker').datepicker({
            format: 'dd/mm/yyyy',
            autoclose: true,
            todayHighlight: true
        });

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

        let id = null;

        function doSubmit(actionType,onSuccess){

            let form;
            if ($('#syarikat_form').is(':visible')) {
                form = $('#syarikat_form');
            } else if($('#individu_form').is(':visible')) {
                form = $('#individu_form');
            }
            else if($('#maklumat_pemohon').is(':visible')){
                form = $('#maklumat_pemohon');
            }
            else if($('#dokumen_permohonan').is(':visible')){
                form = $('#dokumen_permohonan');
            }
            else if($('#perakuan_form').is(':visible')){
                form = $('#perakuan_form');
            }

            const formData = new FormData(form[0]);
            formData.append('actionType', actionType);

            let url = "{{ route($prefix_route.'saveform', ['vessel' => request('vessel'), 'id' => '___ID___']) }}";
            url = url.replace('___ID___', id || "{{ request('id') }}");


            $.ajax({
                url: url,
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
                    id = response.id;
                    if (typeof onSuccess === "function") {
                        onSuccess(response);
                    }
                    if(response.completed){
                         window.location.href = "{{ route($prefix_route.'index') }}";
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

                        const firstError = form.find(".text-danger:contains('')").filter(function () {
                            return $(this).text().trim() !== "";
                        }).first();

                        if (firstError.length) {
                            $('html, body').animate({
                                scrollTop: firstError.offset().top - 150 
                            }, 500);
                        }
                    } else {
                        showAlert("error", "Ralat yang tidak dijangka telah berlaku.", "Ralat");
                    }
                }
            });
        }

        function showAlert(type, message, title = "", callback = null) {
            let options = {
                icon: type, // "success", "error", "warning", "info", "question"
                title: title || (type === "warning" ? "Adakah Anda Pasti?" : ""),
                text: message,
                returnFocus: false,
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
