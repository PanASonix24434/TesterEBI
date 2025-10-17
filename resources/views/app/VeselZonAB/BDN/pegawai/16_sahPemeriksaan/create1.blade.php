@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@push('styles')
    <style type="text/css">
        /* You can add custom styles here if needed */
        /* Example: .some-custom-class { color: red; } */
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
                            <h3 class="mb-0">Pengesahan Tarikh Pemeriksaan Pendaftaran Vesel Zon A/B</h3>
                            <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - KDP</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp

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
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value">
                                <b class="approval-no-link" style="cursor: pointer; color: #007bff; text-decoration: underline;" 
                                   data-bs-toggle="modal" data-bs-target="#approvalModal" 
                                   data-document-url="{{ isset($application->general_arrangement_path) && $application->general_arrangement_path ? Storage::url($application->general_arrangement_path) : '' }}">
                                    {{ $application->approval_no ?? '-' }}
                                </b>
                            </p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>


                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                    </div>
                    <div class="card-body" style="margin-left:10px; margin-right:10px;">
                        <form id="meetingForm" method="POST">
                            @csrf
                            <!-- Meeting Details Section -->
                            <div class="mb-3">
                                <label for="current_meeting_date" class="form-label fw-bold">Cadangan Tarikh</label>
                                <input type="text" class="form-control" id="current_meeting_date" name="current_meeting_date"
                                       value="{{ isset($kickoff->suggested_date) ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('d/m/Y') : '-' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="meeting_time" class="form-label fw-bold">Cadangan Masa</label>
                                <input type="text" class="form-control" id="meeting_time" name="meeting_time"
                                       value="{{ isset($kickoff->meeting_time) ? \Carbon\Carbon::parse($kickoff->meeting_time)->format('h:i A') : '-' }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="shipyard" class="form-label fw-bold">Lokasi Pemeriksaan</label>
                                <input type="text" class="form-control" id="shipyard" name="shipyard"
                                       value="{{ $kickoff->shipyard_suggestion ?? '-' }}" readonly>
                            </div>
                            <!-- Persetujuan Section -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">Persetujuan <span class="text-danger">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="persetujuan" id="ya" value="ya" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'ya' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="ya">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="persetujuan" id="tidak" value="tidak" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'tidak' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tidak">Tidak</label>
                                </div>
                            </div>
                            <!-- New Date/Time/Shipyard Fields (hidden by default, shown if 'tidak' is selected) -->
                            <div id="newDateFields" style="display: none;">
                                <div class="mb-3">
                                    <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                    <input type="date" class="form-control" id="newdate" name="newdate" value="{{ old('newdate', $kickoff->new_date ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                    <input type="time" class="form-control" id="new_meeting_time" name="new_meeting_time" value="{{ old('new_meeting_time', $kickoff->new_meeting_time ?? '') }}">
                                </div>
                                <div class="mb-3">
                                    <label for="new_shipyard_suggestion" class="form-label fw-bold">Lokasi Pemeriksaan</label>
                                    <input type="text" class="form-control" id="new_shipyard_suggestion" name="new_shipyard_suggestion" value="{{ old('new_shipyard_suggestion', $kickoff->new_shipyard_suggestion ?? '') }}">
                                </div>
                            </div>
                    <!-- Nama Pengerusi -->
                    <div class="form-group mb-4">
                        <label for="nama_pengerusi" class="form-label fw-bold">Nama Pegawai Pemeriksa 1<span class="text-danger">*</span></label>
                        <select name="nama_pengerusi" id="nama_pengerusi" class="form-control @error('nama_pengerusi') is-invalid @enderror" required>
                            <option value="">Pilihan Nama</option>
                            @foreach($pegawai1 as $user)
                                <option value="{{ $user->id }}" {{ old('nama_pengerusi') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('nama_pengerusi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-4">
                        <label for="nama_pengerusi_2" class="form-label fw-bold">Nama Pegawai Pemeriksa 2<span class="text-danger">*</span></label>
                        <select name="nama_pengerusi_2" id="nama_pengerusi_2" class="form-control @error('nama_pengerusi_2') is-invalid @enderror" required>
                            <option value="">Pilihan Nama</option>
                            @foreach($pegawai2 as $user)
                                <option value="{{ $user->id }}" {{ old('nama_pengerusi_2') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('nama_pengerusi_2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-4">
                        <label for="nama_pengerusi_3" class="form-label fw-bold">Nama Pegawai Pemeriksa 3</label>
                        <select name="nama_pengerusi_3" id="nama_pengerusi_3" class="form-control @error('nama_pengerusi_3') is-invalid @enderror">
                            <option value="">Pilihan Nama</option>
                            @foreach($pegawai3 as $user)
                                <option value="{{ $user->id }}" {{ old('nama_pengerusi_3') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('nama_pengerusi_3')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-secondary" onclick="submitSave()">
                            <i class="fa fa-save"></i> Simpan
                        </button>
                        <button type="button" class="btn btn-primary" onclick="submitHantar()">
                            Hantar
                        </button>
                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Document Modal -->
    <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" style="border: none; box-shadow: none;">
          <div class="modal-header" style="border: none; background: #f8f9fa;">
            <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-2 ms-2">Memuatkan dokumen...</p>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ya = document.getElementById('ya');
    const tidak = document.getElementById('tidak');
    const newDateFields = document.getElementById('newDateFields');
    const newdate = document.getElementById('newdate');
    const new_meeting_time = document.getElementById('new_meeting_time');
    const new_shipyard_suggestion = document.getElementById('new_shipyard_suggestion');

    function toggleNewFields() {
        if (tidak.checked) {
            newDateFields.style.display = 'block';
            newdate.required = true;
            new_meeting_time.required = true;
            new_shipyard_suggestion.required = true;
        } else {
            newDateFields.style.display = 'none';
            newdate.required = false;
            new_meeting_time.required = false;
            new_shipyard_suggestion.required = false;
        }
    }

    ya.addEventListener('change', toggleNewFields);
    tidak.addEventListener('change', toggleNewFields);
    // Initialize on page load
    toggleNewFields();
});

function submitSave() {
    var form = document.getElementById('meetingForm');
    form.action = "{{ route('mppi-vessel-application-veselzonab.vessel-inspection-meeting-decision.save', $application->id) }}";
    form.submit();
}
function submitHantar() {
    var form = document.getElementById('meetingForm');
    form.action = "{{ route('mppi-vessel-application-veselzonab.vessel-inspection-meeting-decision.submit', $application->id) }}";
    form.submit();
}

// Approval Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const approvalModal = document.getElementById('approvalModal');
    const approvalModalBody = document.getElementById('approvalModalBody');
    const approvalNoLinks = document.querySelectorAll('.approval-no-link');

    approvalNoLinks.forEach(link => {
        link.addEventListener('click', function() {
            const documentUrl = this.getAttribute('data-document-url');
            
            if (documentUrl && documentUrl !== '') {
                // Show loading spinner
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuatkan dokumen...</p>
                    </div>
                `;
                
                // Load PDF document
                setTimeout(() => {
                    approvalModalBody.innerHTML = `
                        <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                    `;
                }, 500);
            } else {
                // Show no document message
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
                    </div>
                `;
            }
        });
    });

    // Reset modal content when closed
    approvalModal.addEventListener('hidden.bs.modal', function () {
        approvalModalBody.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuatkan dokumen...</p>
            </div>
        `;
    });
});
</script>
@endpush
