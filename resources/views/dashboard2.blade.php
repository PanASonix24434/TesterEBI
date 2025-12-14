@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        .card-color1 {
            background: linear-gradient(135deg, #7094db 0%, #5a7bc7 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(112, 148, 219, 0.2);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }

        .card-color1::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);
        }

        .card-color2 {
            background: linear-gradient(135deg, #00b300 0%, #009900 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(0, 179, 0, 0.2);
            border-radius: 16px;
            position: relative;
            overflow: hidden;
        }

        .card-color2::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, rgba(255,255,255,0.3) 0%, rgba(255,255,255,0.1) 100%);
        }

        .card-color1:hover {
            background: linear-gradient(135deg, #ff9900 0%, #e68900 100%);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 153, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-color2:hover {
            background: linear-gradient(135deg, #ff9900 0%, #e68900 100%);
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 153, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dashboard-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .icon-shape {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .card-number {
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            letter-spacing: -0.02em;
            text-align: center;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            line-height: 1.3;
            text-align: center;
        }

        .card-body {
            padding: 2rem 1.5rem;
            position: relative;
            text-align: center;
        }

        .card-body::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 2px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 1px;
        }

        .feather {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-lg-12 col-md-12 col-12">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <div class="mb-2 mb-lg-0">
                                <h3 class="mb-0">SENARAI TINDAKAN - PERIKANAN MARIN</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('appeals.kvp07') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="margin-bottom:-20px; cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="edit" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px; margin-bottom:-10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">KPV-07: Pindaan Syarat</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('appeals.kvp08') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="margin-bottom:-20px; cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="clock" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px; margin-bottom:-10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">KPV-08: Lanjutan Tempoh</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.semakan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="margin-bottom:-20px; cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="search" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">{{ $laut_tot_semakan }}</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px; margin-bottom:-10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Semakan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.kemasukan_tarikh_temuduga') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="calendar" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Kemasukan Tarikh Temuduga</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.pengesahan_senarai_temuduga') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="user" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Pengesahan Senarai Temuduga
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.kemasukan_tarikh_lpi') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="calendar" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Kemasukan Tarikh LPI</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.penentuan_tarikh_lpi_fa') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="check" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Penentuan Tarikh LPI (FA)</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.pengesahan_tarikh_lpi_kdp') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="check" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Pengesahan Tarikh LPI (KDP)
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.pemeriksaan_lpi') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="file" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Pemeriksaan LPI</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.mesyuarat_kickoff_0') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="user" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Mesyuarat Kick-Off 0%</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.mesyuarat_50') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="user" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Mesyuarat 50%</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.mesyuarat_100') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="user" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Mesyuarat 100%</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.laporan_hob') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="file-text" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Laporan HOB</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.sokongan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="thumbs-up" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Sokongan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.kelulusan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="star" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Kelulusan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.cetak_kad_lesen_geran') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="printer" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1"
                                        style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Cetak Kad / Lesen / Geran</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.penyediaan_minit_mesyuarat') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="edit" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Penyediaan Minit Mesyuarat</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.semakan_minit_mesyuarat') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="search" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Semakan Minit Mesyuarat</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_marin.pengesahan_minit_mesyuarat') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color1 dashboard-card" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex flex-column justify-content-center align-items-center" style="margin-top:-10px;">
                                        <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center mb-3">
                                            <i data-feather="check-circle" style="color:white; width:24px; height:24px;"></i>
                                        </div>
                                        <h1 class="mb-3 fw-bold card-number">
                                            <span style="color:white;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:10px;">
                                        <h4 class="mb-0 card-title" style="color:white;">Pengesahan Minit Mesyuarat</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="row" style="margin-top: 50px;">
                    <div class="col-lg-12 col-md-12 col-12">
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <div class="mb-2 mb-lg-0">
                                <h3 class="mb-0">SENARAI TINDAKAN - PERIKANAN DARAT</h3>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.semakan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">1</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Semakan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.sokongan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="check-circle" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Sokongan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.jana_permohonan_negeri') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="refresh-cw" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Jana Permohonan (Negeri)</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.keputusan_mesyuarat_negeri') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Keputusan Mesyuarat (Negeri)
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.jana_permohonan_hq') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="refresh-cw" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Jana Permohonan (HQ)</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.keputusan_mesyuarat_hq') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="list" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Keputusan Mesyuarat (HQ)</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.kelulusan_permohonan') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="check-square" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">3</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Kelulusan Permohonan</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <a href="{{ route('perikanan_darat.cetak_kad_lesen_geran') }}" style="text-decoration: none;">
                            <div class="card h-100 card-lift card-color2" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="position-relative d-flex justify-content-end align-items-center" style="margin-top:-10px;">
                                        <div class="position-absolute top-50 start-50 translate-middle">
                                            <div class="icon-shape icon-md bg-secondary text-primary rounded-2 d-flex justify-content-center align-items-center">
                                                <i data-feather="printer" style="color:white; width:20px; height:20px;"></i>
                                            </div>
                                        </div>
                                        <h1 class="mb-1 fw-bold">
                                            <span style="color:white; transform: translateY(-20px); display: inline-block;">0</span>
                                        </h1>
                                    </div>
                                    <div class="d-flex justify-content-center align-items-center mb-1" style="margin-top:20px;">
                                        <h4 class="mb-0" style="color:white; font-size:18px;">Cetak Kad / Lesen / Geran</h4>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const utamaLink = document.querySelector('.corporate-nav-link[href*="dashboard2"]');
            const secondaryNavbar = document.getElementById('secondary-navbar');
            let isSecondaryVisible = false;

            if (utamaLink && secondaryNavbar) {
                utamaLink.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (isSecondaryVisible) {
                        // Hide secondary navbar with smooth animation
                        secondaryNavbar.style.transition = 'all 0.3s ease-in-out';
                        secondaryNavbar.style.opacity = '0';
                        secondaryNavbar.style.transform = 'translateY(-10px)';

                        setTimeout(() => {
                            secondaryNavbar.style.display = 'none';
                        }, 300);

                        isSecondaryVisible = false;
                    } else {
                        // Show secondary navbar with smooth animation
                        secondaryNavbar.style.display = 'block';
                        secondaryNavbar.style.transition = 'all 0.3s ease-in-out';
                        secondaryNavbar.style.opacity = '0';
                        secondaryNavbar.style.transform = 'translateY(-10px)';

                        // Trigger reflow to ensure the element is rendered
                        secondaryNavbar.offsetHeight;

                        // Animate in
                        secondaryNavbar.style.opacity = '1';
                        secondaryNavbar.style.transform = 'translateY(0)';

                        isSecondaryVisible = true;
                    }
                });
            }
        });
    </script>
@endpush
