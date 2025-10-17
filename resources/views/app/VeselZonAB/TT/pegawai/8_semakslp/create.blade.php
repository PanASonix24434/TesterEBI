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
    .table th, .table td { vertical-align: middle; }
    .form-row { display: flex; justify-content: space-between; gap: 20px; }
    .form-group { flex: 1; }
    .row-align { display: flex; align-items: center; gap: 10px; }

    .nav-tabs .nav-link.active {
        background-color: #0dac50;
        color: white;
    }
    .nav-tabs .nav-link {
        color: #0dac50;
        border-radius: 0;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Sijil Laluan Pelayaran (SLP)</h3>
                        <small>Semakan SLP - Pegawai</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Semakan Aktiviti SLP</h4>
                </div>

                <div class="card-body">
                    <!-- Tabs Nav -->
                    <ul class="nav nav-tabs mb-4" id="slpTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="semakan-tab" data-bs-toggle="tab" href="#semakan" role="tab" aria-controls="semakan" aria-selected="true">
                                Semakan SLP
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="perakuan-tab" data-bs-toggle="tab" href="#perakuan" role="tab" aria-controls="perakuan" aria-selected="false">
                                Perakuan
                            </a>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content" id="slpTabContent">
                        <!-- Tab 1: SLP info -->
                        <div class="tab-pane fade show active" id="semakan" role="tabpanel" aria-labelledby="semakan-tab">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Perlu Sijil Laluan Pelayaran (SLP)?</label><br>
                                <input type="text" class="form-control" value="{{ $slp->need_slp ? 'Perlu' : 'Tidak Perlu' }}" readonly>
                            </div>
                            <div class="form-group mt-3">
                                <label class="form-label fw-bold">1. Tujuan Aktiviti</label>
                                <input type="text" class="form-control" value="{{ $slp->activity_name ?? '-' }}" readonly>
                            </div>
                            <h5 class="mt-4">2. Destinasi</h5>
                            <div class="form-row ml-1">
                                <div class="form-group">
                                    <label class="form-label">Dari</label>
                                    <input type="text" class="form-control" value="{{ $slp->place_from ?? '-' }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ke</label>
                                    <input type="text" class="form-control" value="{{ $slp->place_to ?? '-' }}" readonly>
                                </div>
                            </div>
                        </div>
                        <!-- Tab 2: Perakuan -->
                        <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                            <form action="{{ route('mppi-vessel-application-veselzonab-tt.slp-activity-review.submit', $applications->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Semakan</label>
                                    <div class="row-align mt-1">
                                        <input type="radio" name="status_semakan" value="1" id="semakanLengkap" required>
                                        <label for="semakanLengkap" class="me-3">Lengkap</label>
                                        <input type="radio" name="status_semakan" value="0" id="semakanTidakLengkap" required>
                                        <label for="semakanTidakLengkap">Tidak Lengkap</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold" for="ulasan">Ulasan</label>
                                    <textarea name="ulasan" id="ulasan" rows="4" class="form-control" placeholder="Masukkan ulasan anda di sini..."></textarea>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-paper-plane"></i> Hantar
                                    </button>
                                </div>
                            </form>
                        </div> <!-- End Perakuan Tab -->
                    </div> <!-- End Tab Content -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // If you need to trigger actions on tab switch or form validation, add here.
</script>
@endpush
