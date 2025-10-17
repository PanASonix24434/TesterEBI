@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .nav-tabs .nav-link:not(.active) {
        color: white !important;
        pointer-events: none;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav.nav-tabs {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
                        <small>Semakan Permohonan Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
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
                            <p class="info-label">Vesel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Kelulusan Ganti Kulit:</p>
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

            <!-- Tab headers -->
            <div class="card card-primary">
                <div class="card-header bg-primary pb-0">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan" aria-selected="true">Maklumat Permohonan</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</a>
                        </li>
                    </ul>
                </div>

                <!-- Tab Content -->
                <div class="tab-content mt-3" id="myTabContent">
                    <!-- 1. Maklumat Permohonan Tab -->
                    <div class="tab-pane fade show active" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                        <div class="card-body">
                            <h4 class="mb-4">Dokumen Permohonan</h4>
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel (SGA)</td>
                                            <td>
                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                    @php $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->general_arrangement_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                @else
                                                    <span class="text-muted">Tiada fail dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                                            <td>
                                                @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                    @php $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->appointment_shipyard_letter_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                @else
                                                    <span class="text-muted">Tiada file dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Cadangan Limbungan</td>
                                            <td>
                                                <span>{{ $application->shipyard ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-primary" onclick="nextTab()">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Tindakan Tab -->
                    <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                        <div class="card-body">
                            <form action="{{ route('mppi-vessel-application-veselzonab.form-review.submit', $application->id) }}" method="POST" id="reviewForm" enctype="multipart/form-data" onsubmit="console.log('Form submitting with files:', document.querySelectorAll('input[type=file]').length); return true;">
                                @csrf
                                <h4 class="mb-4">Muat Naik Dokumen Tambahan</h4>

                                <div class="d-flex justify-content-end mb-2">
                                    <button type="button" class="btn btn-success" id="addFileButton">+ Tambah Fail</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="additionalFilesTable">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">Bil.</th>
                                                <th>Fail</th>
                                                <th>Nama Fail</th>
                                                <th style="width: 50px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows will be added here -->
                                        </tbody>
                                    </table>
                                </div>

                                <br>

                                <h4 class="mb-4">Semakan Pegawai</h4>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status Semakan:</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{ old('review_status', $log->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="statusLengkap">Lengkap</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{ old('review_status', $log->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="ulasanPegawai" class="form-label fw-bold">Ulasan:</label>
                                    <textarea class="form-control" id="ulasanPegawai" name="ulasan" rows="3">{{ old('ulasan', $log->remarks ?? '') }}</textarea>
                                </div>

                                <div class="d-flex justify-content-end mt-4">
                                    <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">Kembali</button>
                                    <button type="submit" class="btn btn-primary">Hantar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- File Preview Modal -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
    <div class="modal-content" style="border: none; box-shadow: none;">
      <div class="modal-header" style="border: none; background: #f8f9fa;">
        <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-0" id="filePreviewModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;"></div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const addFileButton = document.getElementById('addFileButton');
    const additionalFilesTable = document.getElementById('additionalFilesTable').getElementsByTagName('tbody')[0];
    let fileCounter = 0;

    addFileButton.addEventListener('click', function () {
        fileCounter++;
        const newRow = additionalFilesTable.insertRow();
        newRow.innerHTML = `
            <td>${additionalFilesTable.rows.length}</td>
            <td>
                <input type="file" class="form-control" name="additional_files[${fileCounter}][file]" required>
            </td>
            <td>
                <input type="text" class="form-control" name="additional_files[${fileCounter}][name]" placeholder="Nama Fail" required>
            </td>
            <td>
                <button type="button" class="btn btn-danger remove-file-btn" aria-label="Buang fail">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
    });

    additionalFilesTable.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-file-btn')) {
            e.target.closest('tr').remove();
            const rows = additionalFilesTable.getElementsByTagName('tr');
            for (let i = 0; i < rows.length; i++) {
                rows[i].getElementsByTagName('td')[0].textContent = i + 1;
            }
        }
    });

    // Ulasan field is now always visible, no need for show/hide logic
    
    window.nextTab = function() {
        const nextTab = document.getElementById('tindakan-tab');
        if (nextTab) {
            new bootstrap.Tab(nextTab).show();
        }
    }

    // File Preview Modal functionality
    const filePreviewModal = document.getElementById('filePreviewModal');
    const filePreviewModalBody = document.getElementById('filePreviewModalBody');

    filePreviewModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');
        const ext = (button.getAttribute('data-ext') || '').toLowerCase();
        let content = '';
        
        if(['jpg','jpeg','png','gif','bmp','webp'].includes(ext)) {
            content = `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;overflow:auto;"><img src="${url}" alt="Pratonton Gambar" style="max-width:none;max-height:none;width:auto;height:auto;object-fit:contain;" /></div>`;
        } else if(ext === 'pdf') {
            content = `<iframe src="${url}" width="100%" height="100%" style="border:none;display:block;"></iframe>`;
        } else {
            content = `<div class="d-flex align-items-center justify-content-center" style="height:100%;"><a href="${url}" target="_blank" class="btn btn-primary">Muat turun fail</a></div>`;
        }
        filePreviewModalBody.innerHTML = content;
    });

    filePreviewModal.addEventListener('hidden.bs.modal', function () {
        filePreviewModalBody.innerHTML = '';
    });

    // Approval Modal functionality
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
