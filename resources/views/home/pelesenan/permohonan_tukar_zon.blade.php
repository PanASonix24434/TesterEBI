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

                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <h4 class="mb-3">Permohonan Tukar Zon</h4>
                                <p class="text-muted mb-0">Fungsi ini belum tersedia. Sila kembali semula kemudian.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col d-flex align-items-center justify-content-center">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-light btn-sm d-flex align-items-center">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

