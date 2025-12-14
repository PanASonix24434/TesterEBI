@extends('layouts.app')

@section('content')

<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h3 class="mb-0">Senarai Permohonan Lesen Peralatan Menangkap Ikan Tambahan</h3>
                        <small>Permohonan Lesen Peralatan Tambahan</small>
                    </div>
                    <form action="{{ route('peralatan-tambahan.create-draft') }}" method="POST" style="margin: 0;">
                      @csrf
                      <button type="submit" class="btn btn-primary" style="background-color: #36DFCE; border-color: #36DFCE; color: #000000;">
                        <i class="fa fa-plus me-1"></i> Tambah
                      </button>
                    </form>
                </div>
            </div>

            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Senarai Permohonan
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                  <table class="table table-hover mb-0">
                                    <thead>
                                      <tr>
                                        <th class="text-center">Bil</th>
                                        <th>No. Rujukan</th>
                                        <th>No. Vesel</th>
                                        <th class="text-center">Zon</th>
                                        <th>Nama Permohonan</th>
                                        <th>Tarikh Permohonan</th>
                                        <th>Status</th>
                                        <th class="text-center">Tindakan</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                    @forelse ($applications as $app)
                                      <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $app->reference_no ?? '-' }}</td>
                                        <td>{{ $app->vessel_no ?? '-' }}</td>
                                        <td class="text-center">{{ $app->zon ?? '-' }}</td>
                                        <td>Permohonan Lesen Peralatan Menangkap Ikan Tambahan</td>
                                        <td>
                                          @if($app->submitted_at)
                                            {{ \Carbon\Carbon::parse($app->submitted_at)->format('d/m/Y') }}
                                          @elseif($app->created_at)
                                            {{ \Carbon\Carbon::parse($app->created_at)->format('d/m/Y') }}
                                          @else
                                            -
                                          @endif
                                        </td>
                                        <td>
                                          @php
                                            $status = $app->status;
                                            $workflowStatus = $app->workflow_status ?? null;

                                            // Check for a completed and approved appeal first
                                            $isRayuanApproved = !empty($app->rayuan_id) && $app->rayuan_workflow_status === 'COMPLETED' && $app->rayuan_status === 'APPROVED';
                                            $hasActiveRayuan = !empty($app->rayuan_id) && $app->rayuan_workflow_status === 'IN_PROGRESS';
                                          @endphp

                                          @if($isRayuanApproved)
                                            <span class="badge badge-success-custom">Rayuan Diluluskan</span>
                                          @elseif($hasActiveRayuan)
                                            <span class="badge badge-success-custom">Rayuan Dihantar</span>
                                          @elseif($status === 'APPROVED')
                                            <span class="badge badge-success-custom">Permohonan Diluluskan</span>
                                          @elseif($status === 'REJECTED')
                                            <span class="badge badge-danger-custom">Permohonan Tidak Lulus</span>
                                          @elseif($status === 'RETURNED_TO_USER')
                                            <span class="badge badge-danger-custom">Tidak Lengkap</span>
                                          @elseif($status === 'SUBMITTED' || $workflowStatus === 'IN_PROGRESS')
                                            <span class="badge badge-success-custom">Permohonan Dihantar</span>
                                          @elseif($status === 'DRAFT')
                                            <span class="badge bg-secondary">Draf</span>
                                          @else
                                            <span class="badge bg-secondary">-</span>
                                          @endif
                                        </td>
                                        <td class="text-center">
                                          @if($isRayuanApproved)
                                            <a href="{{ route('peralatan-tambahan.view-decision', ['application' => $app->id]) }}"
                                               class="btn btn-action btn-sm" title="Lihat Keputusan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                            <a href="{{ route('peralatan-tambahan.download-decision', ['application' => $app->id]) }}"
                                               class="btn btn-success btn-sm ms-1" title="Muat Turun Surat">
                                              <i class="fa fa-download"></i>
                                            </a>
                                          @elseif($hasActiveRayuan)
                                            <a href="{{ route('peralatan-tambahan.create', ['vessel' => $app->vessel_id]) }}"
                                               class="btn btn-action btn-sm" title="Lihat Permohonan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                          @elseif($status === 'APPROVED')
                                            <a href="{{ route('peralatan-tambahan.view-decision', ['application' => $app->id]) }}"
                                               class="btn btn-action btn-sm" title="Lihat Keputusan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                            <a href="{{ route('peralatan-tambahan.download-decision', ['application' => $app->id]) }}"
                                               class="btn btn-success btn-sm ms-1" title="Muat Turun Surat">
                                              <i class="fa fa-download"></i>
                                            </a>
                                          @elseif($status === 'REJECTED')
                                            <a href="{{ route('peralatan-tambahan.view-decision', ['application' => $app->id]) }}"
                                               class="btn btn-action btn-sm" title="Lihat Keputusan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                            <a href="{{ route('peralatan-tambahan.download-decision', ['application' => $app->id]) }}"
                                               class="btn btn-success btn-sm ms-1" title="Muat Turun Surat">
                                              <i class="fa fa-download"></i>
                                            </a>
                                          @elseif($status === 'RETURNED_TO_USER')
                                            <a href="{{ route('peralatan-tambahan.create', ['vessel' => $app->vessel_id]) }}"
                                               class="btn btn-action btn-sm" title="Kemaskini">
                                              <i class="fa fa-edit"></i> Kemaskini
                                            </a>
                                          @elseif($status === 'SUBMITTED' || $workflowStatus === 'IN_PROGRESS')
                                            <a href="{{ route('peralatan-tambahan.create', ['vessel' => $app->vessel_id]) }}"
                                               class="btn btn-action btn-sm" title="Lihat Permohonan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                          @elseif($status === 'DRAFT')
                                            <a href="{{ route('peralatan-tambahan.create', ['vessel' => $app->vessel_id]) }}"
                                               class="btn btn-action btn-sm" title="Teruskan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                          @else
                                            <span class="text-muted small">-</span>
                                          @endif
                                        </td>
                                      </tr>
                                    @empty
                                      <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                          Tiada permohonan. Klik butang <strong>"Tambah"</strong> untuk membuat permohonan baharu.
                                        </td>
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
</div>

{{-- Success Modal --}}
<div class="modal fade" id="success-modal" tabindex="-1" aria-labelledby="success-modal-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="success-modal-label">Berjaya!</h5>
      </div>
      <div class="modal-body">
        <p class="mb-0" id="success-modal-text">{{ session('success') }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Tutup</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<style>
  .btn-action {
    background-color: #0056B3;
    color: #ffffff;
    border: none;
  }

  .btn-action:hover {
    background-color: #004494;
    color: #ffffff;
  }

  .badge-success-custom {
    background-color: #198754 !important;
    color: #ffffff;
  }

  .badge-danger-custom {
    background-color: #DC3545 !important;
    color: #ffffff;
  }

  .badge-info-custom {
    background-color: #0dcaf0 !important;
    color: #000000;
  }
</style>
<script>
$(function() {
  // Show success modal if there's a success message
  @if(session('success'))
    const successModal = new bootstrap.Modal(document.getElementById('success-modal'));
    successModal.show();
  @endif

  // Show draft exists modal if session has the flag
  @if(session('show_draft_exists_modal'))
    const draftExistsModal = new bootstrap.Modal(document.getElementById('draft-exists-modal'));
    draftExistsModal.show();
  @endif
});
</script>
@endpush

{{-- Draft Exists Modal --}}
<div class="modal fade" id="draft-exists-modal" tabindex="-1" aria-labelledby="draft-exists-modal-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="draft-exists-modal-label">Amaran</h5>
      </div>
      <div class="modal-body">
        <p class="mb-0">Permohonan telah ditambah. Sila selesaikan permohonan sebelum ini terlebih dahulu sebelum membuat permohonan baru.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Tutup</button>
      </div>
    </div>
  </div>
</div>

@endsection
