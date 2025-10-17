@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        /* Equal height cards */
        .row {
            display: flex;
            flex-wrap: wrap;
        }

        .row > [class*='col-'] {
            display: flex;
            flex-direction: column;
        }

        .card {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body ul {
            flex: 1;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>MARIN</b></label>
                                <ul>
                                    <li><a href="#">Nelayan</a></li>
                                    <li><a href="#">Vesel Dan Peralatan</a></li>
                                    <li><a href="#">Permohonan</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>DARAT</b></label>
                                <ul>
                                    <li><a href="#">Nelayan</a></li>
                                    <li><a href="#">Sampan Dan Peralatan</a></li>
                                    <li><a href="#">Elaun Sara Hidup Nelayan Darat</a></li>
                                    <li><a href="#">Pendaratan</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex align-items-center">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm d-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
