@extends('layouts.app')

@push('styles')
    <style>
        textarea { text-transform: uppercase; }
    </style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-9">
                    <div class="mb-5">
                        <h3 class="mb-0">
                            PENGESAHAN PELAN LAKARAN VESEL BAGI PERMOHONAN PENDAFTARAN VESEL Zon A/B
                        </h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('administration.announcement.index') }}">Pengumuman</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Tambah Pengumuman
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="col-form-label m-0 p-0">Senarai Permohonan</div>
                            </div>
                            <div class="card-body">
                                <!-- Permohonan Table -->
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Bil.</th>
                                            <th scope="col">Nama Pemohon</th>
                                            <th scope="col">No. Rujukan</th>
                                            <th scope="col">Zon Vesel</th>
                                            <th scope="col">No. Kelulusan Ganti Kulit</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($logs as $index => $log)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $log->application->user->name ?? '-' }}</td>
                                                <td>{{ $log->application->id ?? '-' }}</td>
                                                <td>A/B</td>
                                                <td>
                                                    <b class="approval-no-link" style="cursor: pointer; color: #007bff; text-decoration: underline;" 
                                                       data-bs-toggle="modal" data-bs-target="#approvalModal" 
                                                       data-document-url="{{ isset($log->application->general_arrangement_path) && $log->application->general_arrangement_path ? Storage::url($log->application->general_arrangement_path) : '' }}">
                                                        {{ $log->application->approval_no ?? '-' }}
                                                    </b>
                                                </td>
                                                <td>
                                                    @if ($log->application->sequence_no == '102')
                                                        <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">Sahkan Dokumen SGA</span>
                                                    @else
                                                        <span class="btn col-md bg-secondary" style="pointer-events: none; cursor: default;">{{ $log->application->applicationStatus->name ?? '-' }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ url('vessel-application-veselzonab-bic/ga-review/' . ($log->application->id ?? '')) }}"
                                                       class="btn btn-info btn-sm">
                                                        Semak
                                                    </a>
                                                    {{-- Add more actions (Edit/Delete) as needed --}}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">Tiada permohonan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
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
