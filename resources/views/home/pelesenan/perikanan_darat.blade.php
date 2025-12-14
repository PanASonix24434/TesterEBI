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
                                <label class="col-form-label" style="font-size:14px"><b>PERMOHONAN PELESENAN</b></label>
                                <ul>
                                    <li><a href="{{ route('menu_NDPelesenanBaharu') }}">Permohonan Pelesenan Baharu</a></li>
                                    <li><a href="{{ route('menu_NDPembaharuanLesenTahunan') }}">Permohonan Pembaharuan Lesen Tahunan</a></li>
                                    <li><a href="{{ route('menu_NDPindahPangkalan') }}">Permohonan Pindah Pangkalan</a></li>
                                    <li><a href="{{ route('menu_NDTukarPeralatan') }}">Permohonan Tukar Peralatan</a></li>
                                    <li><a href="{{ route('menu_NDTukarEnjin') }}">Permohonan Tukar Enjin</a></li>
                                    <li><a href="{{ route('menu_NDGantiKulit') }}">Permohonan Ganti Kulit</a></li>
                                    <li><a href="{{ route('menu_NDPembaharuanLesenLebih1Tahun') }}">Permohonan Pembaharuan Lesen Lebih 1 Tahun</a></li>
                                    <li><a href="{{ route('menu_NDKadPendaftaran') }}">Permohonan Kad Pendaftaran</a></li>
                                    <li><a href="{{ route('menu_NDPembaharuanKadPendaftaran') }}">Permohonan Pembaharuan Kad Pendaftaran</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>ELAUN SARA HIDUP</b></label>
                                <ul>
                                    <li><a href="{{ route('menu_NDElaunSaraHidup') }}">Permohonan Elaun Sara Hidup</a></li>
                                    <li><a href="{{ route('menu_NDPembaharuanElaunSaraHidup') }}">Permohonan Pembaharuan Elaun Sara Hidup</a></li>
                                    <li><a href="{{ route('menu_NDPembayaranElaunSaraHidup') }}">Permohonan Pembayaran Elaun Sara Hidup</a></li>
                                    <li><a href="{{ route('menu_NDLucutHak') }}">Permohonan Lucut Hak</a></li>
                                </ul>
                                <label class="col-form-label" style="font-size:14px; margin-top:5px;"><b>PENGISYTIHARAN PENDARATAN</b></label>
                                <ul>
                                    <li><a href="{{ route('menu_NDPengisytiharanPendaratan') }}">Pengisytiharan Pendaratan</a></li>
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
