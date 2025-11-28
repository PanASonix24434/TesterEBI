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

    .table th, .table td {
        vertical-align: middle;
    }

    /* Custom Pagination Style */
    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .pagination .page-item {
        margin: 0 5px;
    }

    .pagination .page-link {
        background-color: #ffffff;
        color: black;
        border: none;
    }

    .pagination .page-link:hover {
        background-color: #f0f0f0;
    }

    .pagination .page-item.active .page-link {
        background-color: #f0f0f0;
        color: black;
        border: none;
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
                        <h3 class="mb-0">Maklumat Resit Bayaran</h3>
                        <small>Permohonan Pendaftaran Vesel MPPI (Terpakai Tempatan) - FA(D)</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                    <h4 class="mb-0" style="color:white;">Senarai Semakan</h4>
                </div>

                <div class="card-body">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Bil.</th>
                                <th>No. Rujukan Permohonan</th>
                                <th>No. Vesel</th>
                                <th>Zon Vesel</th>
                                <th>Nama Permohonan</th>
                                <th>Tarikh Permohonan</th>
                                <th>Status</th>
                                <th>Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reviews as $index => $review)
                            <tr>
                                <td>{{ $reviews->firstItem() + $index }}</td>
                                <td>{{ $review->ref_no ?? 'N/A' }}</td>
                                <td>{{ $review->vessel->no_pendaftaran ?? 'N/A' }}</td>
                                <td>{{ $review->vessel->zon ?? 'N/A' }}</td>
                                <td>Permohonan Pendaftaran Vesel MPPI (Terpakai Tempatan)</td>
                                <td>{{ $review->created_at->format('d-m-Y') }}</td>
                                {{-- <td> <span class="badge badge-secondary"> -< /span> </td> --}}
                                @php
                                    $statusLabel = $review->applicationStatus->name ?? $review->status;
                                    // $statusIcon = '';
                                    $badgeClass = 'badge badge-secondary';

                                    if ($review->sequence_no === '124') {
                                        $statusLabel = 'Isi Resit Bayaran ';
                                        // $statusIcon = 'fas fa-receipt';
                                        $badgeClass = 'btn col-md bg-warning';
                                    } elseif (!empty($statusLabel)) {
                                        // $statusIcon = 'fas fa-check-circle';
                                        $badgeClass = 'badge badge-success';
                                    } else {
                                        $statusLabel = 'Tiada status';
                                        // $statusIcon = 'fas fa-minus';
                                    }
                                @endphp
                                <td>
                                    <span class="{{ $badgeClass }}" style="pointer-events: none; cursor: default;">
                                        {{-- @if(!empty($statusIcon))
                                            <i class="{{ $statusIcon }} me-1"></i>
                                        @endif --}}
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('ppv-mppi-tt.payment-filling.create', $review->id) }}" class="col-md btn btn-primary">
                                        <i class="fas fa-search"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Tiada data semakan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $reviews->links() }}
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
                    <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                        <div>
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuatkan dokumen...</p>
                        </div>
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
                    <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                        <div>
                            <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                        </div>
                    </div>
                `;
            }
        });
    });

    // Reset modal content when closed
    approvalModal.addEventListener('hidden.bs.modal', function () {
        approvalModalBody.innerHTML = `
            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                <div>
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
                </div>
            </div>
        `;
    });
});
</script>
@endpush
