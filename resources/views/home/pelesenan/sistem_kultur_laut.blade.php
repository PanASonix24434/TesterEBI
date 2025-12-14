@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-md-12 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-left">
                                    <label class="col-form-label" style="font-size:14px"><b>SISTEM KULTUR LAUT</b></label>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul>
                                            <li><a href="#">Permohonan Perolehan Vesel SKL</a></li>
                                            <li><a href="#">Permohonan Pendaftaran Vesel SKL</a></li>
                                            <li><a href="#">Permohonan Pembaharuan Lesen Vesel SKL</a></li>
                                            <li><a href="#">Permohonan Pembaharuan Lesen Tamat Tempoh Lebih Daripada 1 Tahun</a></li>
                                            <li><a href="#">Permohonan Ganti Kulit</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul>
                                            <li><a href="#">Permohonan Pembatalan Lesen Vesel SKL</a></li>
                                            <li><a href="#">Permohonan Penggantian Lesen / Geran</a></li>
                                            <li><a href="#">Permohonan Pelupusan Vesel</a></li>
                                            <li><a href="#">Permohonan Ubahsuai Muatan Vesel</a></li>
                                            <li><a href="#">Permohonan Ganti Enjin Vesel</a></li>
                                        </ul>
                                    </div>
                                </div>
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
