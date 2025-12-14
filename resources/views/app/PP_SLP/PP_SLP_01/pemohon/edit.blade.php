@extends('layouts.app')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0">Kemaskini Permohonan SLP Domestik</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('slp-domestik.permohonan.index') }}">Permohonan SLP Domestik</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Kemaskini</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h4 class="card-title">Borang Kemaskini</h4>
                            </div>
                            <div class="card-body">
                                <form id="form" method="POST" action="{{ route('slp-domestik.permohonan.update', $application->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" id="form_action" value="save">
                                    
                                    <p class="text-muted">Kemaskini maklumat permohonan SLP Domestik anda di bawah.</p>
                                    
                                    <div class="row">
                                        <div class="col-12 text-center">
                                            <a href="{{ route('slp-domestik.permohonan.index') }}" class="btn btn-dark btn-sm">
                                                <i class="fas fa-arrow-left"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-secondary btn-sm">
                                                <i class="fas fa-save"></i> Kemaskini
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

