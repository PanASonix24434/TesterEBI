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
                            <h3 class="mb-0"></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">FA</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pembukaan Kawasan Pensampelan</li>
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
                                    <h4 class="mb-0" style="color:white;">Pembukaan Kawasan Benih Kerang Semulajadi / Kerang Dewasa Semulajadi </h4>
                                </div>
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <br>
                                    <!-- Tabs Details -->
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="project-tab" data-bs-toggle="false" href="#project" role="tab"
                                                aria-controls="project" aria-selected="false">Kawasan Pensampelan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="laporan-tab" data-bs-toggle="false" href="#laporansampel" role="tab"
                                                aria-controls="laporan" aria-selected="true">Laporan Pensampelan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="notis-tab" data-bs-toggle="false" href="#notis" role="tab"
                                                aria-controls="notis" aria-selected="false">Notis</a>
                                            </li>
                                        </ul>
                                        
                                        <div class="tab-content p-4" id="myTabContent">
                                           
                                            {{-- Project --}}
                                            @include('app.fa.tab.kawasanprojek',
                                                [
                                                        'active'=>true,
                                                        'readonly'=>true,
                                                        "nexttab"=>"nextTab('laporan-tab')"
                                                    ])

                                            @include('app.fa.tab.laporansampel',[
                                                'readonly'=>true,
                                                "nexttab"=>"nextTab('notis-tab')"
                                            ])

                                            @include('app.fa.tab.viewnotis',[
                                                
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

        function nextTab(tabId) {
           const tab = document.getElementById(tabId);
            if (tab) {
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
                title: title || (type === "warning" ? "Are you sure?" : ""),
                html: message,
            };           

            Swal.fire(options).then((result) => {
                if (callback && result.isConfirmed) {
                    callback(); 
                }
            });
        }

    </script>    

    

@endpush
