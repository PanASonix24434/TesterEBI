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
                            <h3 class="mb-3">Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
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
                                <h4 class="mb-0" style="color:white;">Cadangan Tarikh Mesyuarat 50% Pembinaan Vesel
                                </h4>
                            </div>
                            <div class="card-body" style="margin-left:30px;">

                                {{-- //---------------------------------------------------------------------------// --}}

                                <div class="form-container">
                                <form action="{{ route('vessel-application-veselzonab-bic.50-vessel-construction-meeting.submit', $id) }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                        <!-- File Upload Section -->
                                        <div class="form-group">
                                            <a href="https://www.google.com"for="decision_document">Paparkan dokumen keputusan</a>
                                        </div>

                                        <!-- Meeting Date Section -->
                                        <div class="form-group">
                                            <label for="meeting_date">Cadangan Tarikh</label>
                                            <input type="date" class="form-control" id="meeting_date" name="meeting_date" min="{{ $today }}"
                                                required>
                                        </div>

                                        <div class="card-header bg-primary">
                                            <h4 class="mb-0" style="color:white;">Gambar Vesel
                                            </h4>
                                        </div>
                                            <tbody>
                                                <tr>
                                                    <td style="width:40%"><label for="vessel_picture_1_path">Gambar Semasa Vesel (1)</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_1_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                     <td><label for="vessel_picture_2_path">Gambar Semasa Vesel (2)</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_2_path" class="form-control">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><label for="vessel_picture_3_path">Gambar Semasa Vesel (3)</label></td>
                                                    <td>
                                                        <input type="file" name="vessel_picture_3_path" class="form-control">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </div>  

                                        <!-- Submit Button -->
                                        <button type="submit" class="btn btn-primary">Hantar</button>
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
