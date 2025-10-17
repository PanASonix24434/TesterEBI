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
                            <h3 class="mb-0">Permohonan Tarikh Mesyuarat 100% Pembinaan Vesel Zon A/B</h3>
                            <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - Pemohon</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>

                <form action="{{ route('mppi-vessel-application-veselzonab.100-vessel-construction-meeting.submit', $application->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Cadangan Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Maklumat Mesyuarat</h4>
                                </div>
                                <div class="card-body" style="margin-left:30px;">

                                    <!-- Meeting Date Section -->
                                    <div class="form-group">
                                        <label for="meeting_date">Cadangan Tarikh</label>
                                        <input type="date" class="form-control" id="meeting_date" name="meeting_date" min="{{ $today }}"
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="meeting_time">Cadangan Masa</label>
                                        <input type="time" class="form-control" id="meeting_time" name="meeting_time" 
                                            required>
                                    </div>

                                    <div class="form-group">
                                        <label for="shipyard_suggestion">Nama Limbungan</label>
                                        <input type="text" class="form-control" id="shipyard_suggestion" name="shipyard_suggestion"
                                            required>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vessel Pictures Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    <h4 class="mb-0" style="color:white;">Gambar Vesel Semasa</h4>
                                </div>
                                <div class="card-body" style="margin-left:30px;">
                                    
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="vessel_image_1">Gambar Vesel Semasa 1</label>
                                                <input type="file" class="form-control" id="vessel_pic_1" name="vessel_pic_1" accept="image/*" required>
                                                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimum: 5MB</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="vessel_image_2">Gambar Vesel Semasa 2</label>
                                                <input type="file" class="form-control" id="vessel_pic_2" name="vessel_pic_2" accept="image/*" required>
                                                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimum: 5MB</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="vessel_image_3">Gambar Vesel Semasa 3</label>
                                                <input type="file" class="form-control" id="vessel_pic_3" name="vessel_pic_3" accept="image/*" required>
                                                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimum: 5MB</small>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">Hantar</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

@endsection
