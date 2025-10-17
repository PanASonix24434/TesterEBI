@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .row-align {
        display: flex;
        align-items: center;
        gap: 10px;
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
                        <h3 class="mb-0">Aktiviti Sijil Laluan Pelayaran (SLP)</h3>
                        <small>Permohonan Vesel MPPI (Terpakai Tempatan) - Pemohon</small>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <form action="{{ route('mppi-vessel-application-veselzonab-tt.slp-activity-declaration.submit', $applications->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <h4 class="mb-0" style="color:white;">Borang Aktiviti SLP</h4>
                </div>

                <div class="card-body">

                    <!-- Sijil Laluan Pelayaran (SLP) -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Perlu Sijil Laluan Pelayaran (SLP)?</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keperluan_SLP" id="perlu" value="Perlu"
                                onclick="toggleFormFields()">
                            <label class="form-check-label" for="perlu">Perlu</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keperluan_SLP" id="tidakperlu"
                                value="Tidak Perlu" onclick="toggleFormFields()">
                            <label class="form-check-label" for="tidakperlu">Tidak Perlu</label>
                        </div>
                    </div>

                    <!-- Tujuan Aktiviti -->
                    <div class="form-group mt-7" id="tujuanAktivitiDiv" style="display: none;">
                        <label for="tujuan_aktiviti" class="form-label">1. Tujuan Aktiviti</label>
                        <input type="text" class="form-control" id="tujuan_aktiviti" name="tujuan_aktiviti"
                            placeholder="Tujuan" required>
                    </div>

                    <!-- Destinasi -->
                    <h5 class="mt-4" id="destinasiDiv" style="display: none;">2. Destinasi</h5>

                    <div class="ml-1 form-row" id="destinasiFields" style="display: none;">
                        <!-- Dari -->
                        <div class="form-group">
                            <label for="destinasi_dari" class="form-label">Dari</label>
                            <input type="text" class="form-control" id="destinasi_dari" name="destinasi_dari"
                                placeholder="Dari lokasi" required>
                        </div>

                        <!-- Ke -->
                        <div class="form-group">
                            <label for="destinasi_ke" class="form-label">Ke</label>
                            <input type="text" class="form-control" id="destinasi_ke" name="destinasi_ke"
                                placeholder="Ke lokasi" required>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-flex justify-content-center gap-2 mt-8">
                        <button type="submit" class="btn btn-success"> <i class="fa fa-paper-plane"></i>
                            Hantar</button>
                    </div>

                </div>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleFormFields() {
        const tujuanAktivitiDiv = document.getElementById("tujuanAktivitiDiv");
        const destinasiDiv = document.getElementById("destinasiDiv");
        const destinasiFields = document.getElementById("destinasiFields");

        const perlu = document.getElementById("perlu").checked;
        const tidakPerlu = document.getElementById("tidakperlu").checked;

        // Show the form fields only if 'Perlu' is selected
        if (perlu) {
            tujuanAktivitiDiv.style.display = "block";
            destinasiDiv.style.display = "block";
            destinasiFields.style.display = "block";
        } else {
            tujuanAktivitiDiv.style.display = "none";
            destinasiDiv.style.display = "none";
            destinasiFields.style.display = "none";
        }
    }

    // Initialize the state when the page loads
    window.onload = function() {
        toggleFormFields(); // Hide form fields if no option is selected by default
    };
</script>
@endpush
