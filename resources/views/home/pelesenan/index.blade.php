@extends('layouts.app_new_ui')

@push('styles')
    <style type="text/css">
        #app-content {
            background-color: #3c2387!important;
        }
        .corporate-navbar {
            margin-bottom: 0 !important;
        }

        /* Enhanced Card Styles */
        .interactive-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            position: relative;
        }

        .interactive-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .interactive-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .interactive-card:hover::before {
            transform: scaleX(1);
        }

        .card-link {
            text-decoration: none !important;
            color: inherit;
            display: block;
            height: 100%;
        }

        .card-link:hover {
            color: inherit;
        }

        .card-body {
            padding: 2rem 1.5rem;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .card-icon {
            transition: all 0.3s ease;
            margin-bottom: 1rem;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            -webkit-border-radius: 0 !important;
            -moz-border-radius: 0 !important;
        }

        /* Remove all possible image borders */
        .card-icon,
        .card-icon img,
        img.card-icon,
        .card-body img,
        .text-center img,
        img[src*="profil_pengguna"],
        img[src*="profil_vesel"],
        img[src*="skl"],
        img[src*="kerang"],
        img[src*="nelayandarat"],
        img[src*="laporan"],
        img[src*="pentadbir"] {
            border: 0 !important;
            border-width: 0 !important;
            border-style: none !important;
            border-color: transparent !important;
            outline: 0 !important;
            outline-width: 0 !important;
            outline-style: none !important;
            outline-color: transparent !important;
            box-shadow: none !important;
            -webkit-box-shadow: none !important;
            -moz-box-shadow: none !important;
            border-radius: 0 !important;
            -webkit-border-radius: 0 !important;
            -moz-border-radius: 0 !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
        }

        /* Force remove any inherited borders */
        .interactive-card img,
        .card img,
        .card-body img {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .interactive-card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .card-title {
            font-weight: 600;
            font-size: 1.1rem;
            color: #2d3748;
            margin: 0;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }

        .interactive-card:hover .card-title {
            color: #667eea;
            transform: translateY(-2px);
        }

        .card-description {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
        }

        .interactive-card:hover .card-description {
            opacity: 1;
            transform: translateY(0);
        }


        /* Responsive adjustments */
        @media (max-width: 768px) {
            .interactive-card:hover {
                transform: translateY(-4px) scale(1.01);
            }

            .card-body {
                padding: 1.5rem 1rem;
            }
        }
    </style>
@endpush

@section('content')

    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.profil') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/profil_pengguna.PNG') }}" alt="Profil Pengguna" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">PROFIL</h4>
                                    </div>    
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.perikanan_marin') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/profil_vesel.PNG') }}" alt="Perikanan Marin" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">PERIKANAN MARIN</h4>
                                    </div>    
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.sistem_kultur_laut') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/skl.png') }}" alt="Sistem Kultur Laut" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">SISTEM KULTUR LAUT</h4>
                                    </div>                                
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.kerang_kerangan') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/kerang.PNG') }}" alt="Kerang-Kerangan" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">KERANG-KERANGAN</h4>
                                    </div>    
                                </div>
                            </a>
                        </div>
                    </div>
                    @if(Auth::user()->hasRole('PEMOHON LESEN VESEL (NELAYAN DARAT)') || auth()->user()->username == '111111111111')
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.perikanan_darat') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/nelayandarat.png') }}" alt="Perikanan Darat" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">PERIKANAN DARAT</h4>
                                    </div>                               
                                </div>
                            </a>
                        </div>
                    </div>
                    @endif
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.laporan') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/laporan.PNG') }}" alt="Laporan" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">LAPORAN</h4>
                                    </div>    
                                </div>
                            </a>
                        </div>
                    </div>
                    @if(session('user_roles_admin') || auth()->user()->username == '111111111111')
                    <div class="col-xl-3 col-lg-6 col-md-12 col-12 mb-5">
                        <!-- card -->
                        <div class="card interactive-card">
                            <!-- card body -->
                            <a href="{{ route('pelesenan2.pentadbir') }}" class="card-link">
                                <div class="card-body">
                                    <!-- heading -->
                                    <div class="text-center">
                                        <img src="{{ asset('images/pentadbir.PNG') }}" alt="Pentadbir" class="card-icon" height="80px" width="80px">
                                    </div>
                                    <div class="text-center">
                                        <h4 class="text-center">PENTADBIR</h4>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
@endsection
