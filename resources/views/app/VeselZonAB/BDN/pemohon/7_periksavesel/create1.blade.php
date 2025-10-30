@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Tarikh Pemeriksaan Pendaftaran Vesel</h3>
                            <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - Pemohon</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>

                <form action="{{ route('mppi-vessel-application-veselzonab.vessel-inspection-meeting.submit', $application->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Cadangan Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Maklumat Pemeriksaan</h4>
                                </div>
                                <div class="card-body" style="margin-left:30px;">

                                    <!-- Meeting Date Section -->
                                    <div class="form-group">
                                        <label for="meeting_date">Cadangan Tarikh <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="meeting_date" name="meeting_date" min="{{ $today }}"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="meeting_time">Cadangan Masa <span class="text-danger">*</span></label>
                                        <input type="time" class="form-control" id="meeting_time" name="meeting_time" 
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="shipyard_suggestion">Lokasi Pemeriksaan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="shipyard_suggestion" name="shipyard_suggestion"
                                            required>
                                    </div>
                                    <hr>

                                    <!-- Submit Button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" class="btn btn-success">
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
