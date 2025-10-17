@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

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
                        <h3 class="mb-0">Sokongan Ulasan Permohonan Pendaftaran Vesel Zon A/B</h3>
                        <small>Sokongan Ulasan Zon A/B (Terpakai Tempatan) - FA(D)</small>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Permohon</h5>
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
                            <p class="info-label">No Kelulusan Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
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
                            <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="false">Sokongan Ulasan</a>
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
                                            <td class="fw-bold" style="width: 350px;">Geran Vesel (Vesel Terpakai Pelesenan)</td>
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
                                            <td class="fw-bold">Surat Jual Beli Vesel Terpakai dan Enjin/ Akuan Sumpah</td>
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
                                            <td class="fw-bold">Surat Kelulusan Pembatalan Lesen Vesel</td>
                                            <td>
                                                @if(isset($application->ship_surveyor_path) && $application->ship_surveyor_path)
                                                    @php $ext = pathinfo($application->ship_surveyor_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->ship_surveyor_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                @else
                                                    <span class="text-muted">Tiada fail dimuatnaik</span>
                                                @endif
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

                    <!-- 2. Sokongan Ulasan Tab -->
                    <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                        <div class="card-body">
                            <form action="{{ route('mppi-vessel-application-veselzonab-tt.sokongan-ulasan.submit', $application->id) }}" method="POST" id="reviewForm" enctype="multipart/form-data">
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

                                <h4 class="mb-4">Sokongan Ulasan Pegawai</h4>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Status Sokongan:</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="support_status" id="statusSokong" value="1" {{ old('support_status', $log->support_flag ?? '') == '1' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="statusSokong">Sokong</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="support_status" id="statusTidakSokong" value="0" {{ old('support_status', $log->support_flag ?? '') == '0' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="statusTidakSokong">Tidak Sokong</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3" id="ulasanContainer" style="display: none;">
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
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="filePreviewModalBody" style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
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

    const supportStatusRadios = document.querySelectorAll('input[name="support_status"]');
    const ulasanContainer = document.getElementById('ulasanContainer');

    supportStatusRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === '0') {
                ulasanContainer.style.display = 'block';
            } else {
                ulasanContainer.style.display = 'none';
            }
        });
    });

    const checkedStatus = document.querySelector('input[name="support_status"]:checked');
    if (checkedStatus) {
        checkedStatus.dispatchEvent(new Event('change'));
    }
    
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
            content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
        } else if(ext === 'pdf') {
            content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
        } else {
            content = `<a href="${url}" target="_blank" class="btn btn-primary">Muat turun fail</a>`;
        }
        filePreviewModalBody.innerHTML = content;
    });

    filePreviewModal.addEventListener('hidden.bs.modal', function () {
        filePreviewModalBody.innerHTML = '';
    });
});
</script>
@endpush
