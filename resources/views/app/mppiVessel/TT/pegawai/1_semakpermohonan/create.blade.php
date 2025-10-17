@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* Your custom styles */
    .btn-custom {
        background-color: #0dac50;
        color: white;
    }

    .btn-custom:hover {
        background-color: #1dbc60;
    }

    /* Add any other specific styles here */
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">
    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Permohonan Pendaftaran Vesel MPPI</h3>
                        <small>Permohonan Vesel MPPI (Terpakai Tempatan) - FA(D)</small>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <!-- card -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h4 class="mb-0" style="color:white;">Permohonan Pendaftaran Vesel</h4>
                        </div>
                        <div class="card-body">

                            {{-- Display success or error messages (moved to top of card body for visibility) --}}
                            @if(session('success'))
                            <div class="alert alert-success mt-3" role="alert">
                                {{ session('success') }}
                            </div>
                            @elseif(session('error'))
                            <div class="alert alert-danger mt-3" role="alert">
                                {{ session('error') }}
                            </div>
                            @endif

                            {{-- Form Start --}}
                            <form action="{{ route('mppi-vessel-application-tt.form-review.submit', $application->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-normal" for="nama">Vesel</label>
                                    <input class="form-control" id="nama" type="text" value="{{ $application->vessel->no_pendaftaran ?? 'Autofilled' }}" readonly>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-normal" for="kelulusan_no">Nombor Kelulusan Perolehan</label>
                                    <input name="kelulusan_no" class="form-control" id="kelulusan_no" readonly value="{{ $application->approval_no ?? 'Autofilled' }}">
                                </div>

                                {{-- Geran Vesel --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Geran Vesel (Vesel Terpakai Pelesenan)</label>
                                    <div class="input-group">
                                    </div>
                                    @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                    <a href="{{ Storage::url($application->general_arrangement_path) }}" target="_blank">
                                        Lihat Dokumen
                                    </a>
                                    @else
                                    <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                    @endif
                                </div>

                                {{-- Surat Jual Beli / Akuan Sumpah --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Surat jual beli vessel terpakai dan enjin/ akuan sumpah</label>
                                    <div class="input-group">
                                    </div>
                                    @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                    <a href="{{ Storage::url($application->appointment_shipyard_letter_path) }}" target="_blank">
                                        Lihat Dokumen
                                    </a>
                                    @else
                                    <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                    @endif
                                </div>

                                {{-- Surat Kelulusan Pembatalan Lesen Vesel --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Surat Kelulusan Pembatalan Lesen Vesel</label>
                                    <div class="input-group">
                                    </div>
                                    @if(isset($application->ship_surveyor_path) && $application->ship_surveyor_path)
                                    <a href="{{ Storage::url($application->ship_surveyor_path) }}" target="_blank">
                                        Lihat Dokumen
                                    </a>
                                    @else
                                    <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                                    @endif
                                </div>

                                <div class="card shadow-sm mb-4">
                        <div class="card mb-3">
                            <h4 class="mb-0 text-center">Ulasan Pegawai</h4>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Status Semakan:</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{ old('review_status', $application->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusLengkap">Lengkap</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{ old('review_status', $application->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                                <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Ulasan ...">{{ old('ulasan', $application->ulasan ?? '') }}</textarea>
                            </div>
                                <!-- Hantar button to submit the form -->
                                <div class="d-flex justify-content-end mt-4">
                                    <button type="submit" class="btn btn-primary">Hantar</button>
                                </div>
                            </form>
                            {{-- Form End --}}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</script>
@endpush