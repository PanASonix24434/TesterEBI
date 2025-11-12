@extends('layouts.app')

@push('styles')
<style type="text/css">
    .form-container {
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
    }

    .agreement-text {
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 25px;
    }

    .btn-submit {
        display: flex;
        justify-content: center;
    }
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan Pemeriksaan Pendaftaran</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                    </div>
                </div>
            </div>

            {{-- <form action="{{ route('special-vessel-application-new.pemeriksaan-pendaftaran.submit') }}" method="POST"
                enctype="multipart/form-data"> --}}
            <form action="{{ route('special-vessel-application-new.permohonan.register_inspection.submit') }}" method="POST">
                @csrf

                <input type="hidden" name="application_id" value="{{ old('application_id', $application->id) }}">

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Maklumat Pemeriksaan</h4>
                            </div>
                            <div class="card-body" style="margin-left:30px;">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <strong>Ralat pengesahan input:</strong>
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="form-group">
                                    <label for="meeting_date">Cadangan Tarikh</label>
                                    <input type="date" class="form-control" id="meeting_date" name="meeting_date"
                                        value="{{ old('meeting_date', optional($kickoff)->suggested_date ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('Y-m-d') : $today) }}"
                                        min="{{ $today }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="meeting_time">Cadangan Masa</label>
                                    <input type="time" class="form-control" id="meeting_time" name="meeting_time"
                                        value="{{ old('meeting_time', optional(optional($kickoff)->meeting_time)->format('H:i')) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="meeting_place">Lokasi Pemeriksaan</label>
                                    <input type="text" class="form-control" id="meeting_place" name="meeting_place"
                                        value="{{ old('meeting_place', $kickoff->meeting_place ?? $kickoff->shipyard_suggestion ?? '') }}" required>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-paper-plane"></i> Hantar
                    </button>
                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

            </form>

        </div>
    </div>
 </div>
</div>

@endsection
