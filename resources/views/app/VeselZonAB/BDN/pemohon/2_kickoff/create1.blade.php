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
                            <h3 class="mb-0">Permohonan Tarikh Mesyuarat Kick-off Pembinaan</h3>
                            <small>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru Dalam Negara) - Pemohon</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>

                <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <!-- card -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                <h4 class="mb-0" style="color:white;">Cadangan Tarikh Mesyuarat Kick-off
                                </h4>
                            </div>
                            <div class="card-body" style="margin-left:30px;">

                                {{-- //---------------------------------------------------------------------------// --}}

                                <div class="form-container">
                                <form action="{{ route('mppi-vessel-application-veselzonab.kickoff-meeting.submit', $application->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf


                                        <!-- Meeting Date Section -->
                                        <div class="form-group">
                                            <label for="meeting_date">Cadangan Tarikh</label>
                                            <input type="date" class="form-control" id="meeting_date" name="meeting_date" min="{{ $today }}"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label for="meeting_date">Cadangan Masa</label>
                                            <input type="time" class="form-control" id="meeting_time" name="meeting_time" 
                                                required>
                                        </div>
                                        <br>
                                        <hr>

                                        <!-- Submit Button aligned bottom right -->
                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="submit" class="btn btn-success">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            
                            {{-- //---------------------------------------------------------------------------// --}}

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection
