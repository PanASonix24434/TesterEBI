@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Permohonan SSD Lama</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

            <!-- Applicant Information Card -->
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
                            <p class="info-label">No Perolehan Ganti Kulit:</p>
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

            <!-- Maklumat SSD Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat SSD</h5>
                </div>
                <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3" id="ssdTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="status-tab" type="button" role="tab" aria-controls="status" aria-selected="true">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                        </li>
                    </ul>
                    <div class="tab-content p-4 border border-top-0 bg-white" id="ssdTabsContent">
                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade show active" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <h5>Status Permohonan</h5>
                            @if(isset($logs) && $logs->count())
                                @foreach($logs as $log)
                                    <div class="mb-4">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th colspan="2" class="bg-light">
                                                    {{ $log->applicationStatus->name ?? '-' }}
                                                    <span class="float-end text-muted" style="font-weight:normal;">
                                                        {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
                                                    </span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <td style="width: 20%;"><strong>Status:</strong></td>
                                                <td>
                                                    @php
                                                        $status = null;
                                                        $label = null;
                                                        $value = null;
                                                        if (!is_null($log->review_flag)) {
                                                            $status = $log->review_flag;
                                                            $label = 'Semakan';
                                                            $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                        } elseif (!is_null($log->confirmation_flag)) {
                                                            $status = $log->confirmation_flag;
                                                            $label = 'Pengesahan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                        } elseif (!is_null($log->support_flag)) {
                                                            $status = $log->support_flag;
                                                            $label = 'Sokongan';
                                                            $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                        } elseif (!is_null($log->decision_flag)) {
                                                            $status = $log->decision_flag;
                                                            $label = 'Keputusan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                        }
                                                    @endphp
                                                    @if($label)
                                                        <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                            {{ $label }}: {{ $value }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Staf:</strong></td>
                                                <td>{{ $log->creator->name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Ulasan:</strong></td>
                                                <td>
                                                    <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                            @endif
                            
                            <!-- Seterusnya Button -->
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary" onclick="goToTindakan()">
                                    <i class="fa fa-arrow-right"></i> Seterusnya
                                </button>
                            </div>
                        </div>
                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <h5 class="text-primary">Serah SSD Lama</h5>
                            <hr class="border-primary">
                            <form method="POST" enctype="multipart/form-data" action="{{ route('mppi-vessel-application-veselzonab.ssd-number.submit', $application->id) }}">
                                @csrf
                                <div class="row">
                                    <!-- No SSD Lesen -->
                                    <div class="col-md-6 mb-4">
                                        <label for="no_ssd_lesen" class="form-label fw-bold">No SSD Lesen <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="no_ssd_lesen" name="no_ssd_lesen" placeholder="Masukkan No SSD Lesen" required>
                                    </div>
                                    <!-- No SSD Geran -->
                                    <div class="col-md-6 mb-4">
                                        <label for="no_ssd_geran" class="form-label fw-bold">No SSD Geran <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="no_ssd_geran" name="no_ssd_geran" placeholder="Masukkan No SSD Geran" required>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-secondary" onclick="goToStatus()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-check"></i> Hantar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
        <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Ganti Kulit</h5>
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

@push('styles')
<style>
.applicant-info-item {
    margin-bottom: 15px;
}
.info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}
.info-value {
    color: #212529;
    margin-bottom: 0;
}
.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
.form-control-static {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}
.badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}
</style>
@endpush

@push('scripts')
<script>
// Save draft handler (dummy, you can implement AJAX if needed)
function handleSaveDraft(e) {
    e.preventDefault();
    alert('Fungsi simpan draf belum diimplementasi.');
}

// Function to navigate to Tindakan tab
function goToTindakan() {
    // Remove active class from status tab
    document.getElementById('status-tab').classList.remove('active');
    document.getElementById('status').classList.remove('show', 'active');
    
    // Add active class to tindakan tab and enable it
    document.getElementById('tindakan-tab').classList.add('active');
    document.getElementById('tindakan-tab').classList.remove('disabled');
    document.getElementById('tindakan').classList.add('show', 'active');
}

// Function to navigate back to Status tab
function goToStatus() {
    // Remove active class from tindakan tab
    document.getElementById('tindakan-tab').classList.remove('active');
    document.getElementById('tindakan').classList.remove('show', 'active');
    
    // Add active class to status tab
    document.getElementById('status-tab').classList.add('active');
    document.getElementById('status').classList.add('show', 'active');
}

// Approval Modal functionality
document.addEventListener('DOMContentLoaded', function () {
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
                        <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Ganti Kulit"></iframe>
                    `;
                }, 500);
            } else {
                // Show no document message
                approvalModalBody.innerHTML = `
                    <div class="text-center">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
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
