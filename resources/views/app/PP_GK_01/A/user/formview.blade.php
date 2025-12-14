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
                            <h3 class="mb-0">Permohonan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page"></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>       
                    @php

                        $keputusan = false;
                        $rayuan = ["KDP_TIDAK_LULUS","PPN_TIDAK_LULUS_RAYUAN","PPW_TIDAK_LULUS_RAYUAN","FA_TIDAK_LENGKAP_RAYUAN"];
                        if(in_array($form->status->code, $rayuan)) {
                            $keputusan = true;
                        }

                    @endphp
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <!-- Card -->
                            <div class="card mb-10">                                  
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Permohonan</h4>
                                </div>
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <!-- User Details -->
                                   
                                    <br>
                                    <!-- Tabs Details -->
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="maklumat_permohonan-tab" data-bs-toggle="tab" href="#maklumat_permohonan" role="tab"
                                                aria-controls="maklumat_permohonan" aria-selected="true">Maklumat Permohonan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="maklumat_enjin-tab" data-bs-toggle="false" href="#maklumat_enjin" role="tab"
                                                aria-controls="maklumat-enjin" aria-selected="false">Maklumat Enjin</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="maklumat_kulit_vesel-tab" data-bs-toggle="false" href="#maklumat_kulit_vesel" role="tab"
                                                aria-controls="maklumat_kulit_vesel" aria-selected="false">Maklumat Kulit Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="dokumen_sokongan-tab" data-bs-toggle="false" href="#dokumen_sokongan" role="tab"
                                                aria-controls="dokumen_sokongan" aria-selected="false">Dokumen Sokongan</a>
                                            </li>
                                            
                                            @if($keputusan)
                                                <li class="nav-item">
                                                    <a class="nav-link" id="keputusan-tab" data-bs-toggle="false" href="{{route($prefix_route.'appeal',['id'=>$form->id])}}" >Rayuan</a>
                                                </li>
                                            @endif
                                        </ul>
                                        <div class="tab-content p-4" id="myTabContent">
                                             @include($prefix_view.'layout.maklumat_permohonan',[
                                                'active'=>true,
                                                'prevtab'=>'back',
                                                'nexttab'=>'maklumat_enjin-tab',
                                            ])

                                            @include($prefix_view.'layout.maklumat_enjin',[
                                                'prevtab'=>'maklumat_permohonan-tab',
                                                'nexttab'=>"maklumat_kulit_vesel-tab"
                                            ])

                                            @include($prefix_view.'layout.maklumat_kulit_vesel',[
                                                'prevtab'=>'maklumat_enjin-tab',
                                                'nexttab'=>"dokumen_sokongan-tab"
                                            ])

                                            @include($prefix_view.'layout.dokumen_sokongan',[
                                                'prevtab'=>'maklumat_kulit_vesel-tab',
                                                'nexttab'=> null,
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
            const tab = document.getElementById(tabId);
            if(tabId == 'back')
            {
              window.history.back();   
            }
            else if (tab) {
                tab.setAttribute('data-bs-toggle', 'tab');

                new bootstrap.Tab(tab).show();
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
