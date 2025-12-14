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
                    <div class="col-lg-5 col-sm-6 offset-lg-1 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>Profil</b></label>
                                <ul>
                                    <li><a href="{{ url('/profile/user') }}">Profil Anda</a></li>
                                    <li><a href="{{ url('/profile/indexSyarikat') }}">Senarai Profil Syarikat</a></li>
                                    <li><a href="{{ url('/profile/stafflist') }}">Senarai Kakitangan</a></li>
                                    <li><a href="{{ url('/profile/vesselmanager') }}">Senarai Pengurus Vesel</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 col-sm-6 mb-5">
                        <div class="card">
                            <div class="card-body">
                                <label class="col-form-label" style="font-size:14px"><b>Pengesahan Profil</b></label>
                                <ul>
                                    <li><a href="{{ url('/profile/verifyProfiles') }}">Senarai Pengesahan Profil</a></li>
                                    <li><a href="{{ url('/profile-verification/vesselmanager') }}">Senarai Pengesahan Pengurus Vesel</a></li>
                                    <li><a href="{{ url('/profile-verification/inheritance-administrator') }}">Senarai Pengesahan Pentadbir Harta / Pewaris</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="row">
                    <div class="col offset-lg-1">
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
