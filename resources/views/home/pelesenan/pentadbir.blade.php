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

                <div class="col-lg-6 col-sm-8 offset-lg-3 offset-sm-2 mb-5">
                    <div class="card">
                        <div class="card-body">
                            <div class="text-left">
                                <label class="col-form-label" style="font-size:14px"><b>PENTADBIR</b></label>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul>
                                        <li><a href="{{ url('/administration/announcement') }}">Pengumuman</a></li>
                                            <li><a href="{{ url('/administration/pekeliling') }}">Pekeliling</a></li>
                                        <li><a href="{{ url('/administration/roles') }}">Peranan</a></li>
                                        <li><a href="{{ url('/administration/users') }}">Pengguna</a></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul>
					<li><a href="{{ route('semakan-myidentity.myidentity') }}">Semakan MyIdentity</a></li>
                                        <li><a href="{{ url('/administration/audit-logs') }}">Log Audit</a></li>
                                        <li><a href="{{ url('/administration/caches') }}">Cache</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="row">
                    <div class="col offset-lg-3 offset-sm-2">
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
