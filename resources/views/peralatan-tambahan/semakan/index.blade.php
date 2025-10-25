@extends('layouts.app')

@push('styles')
<style>
    /* Colored age dot beside the Bil number */
    .age-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        margin-left: .4rem;
        border-radius: 50%;
        vertical-align: middle;
    }

    /* Optional: tighten the legend spacing */
    .legend-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: .4rem;
        vertical-align: middle;
    }
</style>
@endpush

@section('content')

<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div>
                        <h3 class="mb-0">Semakan Permohonan Lesen Peralatan Menangkap Ikan Tambahan</h3>
                        <small>{{ $roleDisplayName ?? 'User' }}</small>
                    </div>
                </div>
            </div>

            <div>
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Senarai Permohonan Untuk Semakan
                            </div>
                            <div class="card-body">
                                @if (session('error'))
                                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                  </div>
                                @endif
                                <div class="table-responsive">
                                  <div class="d-flex align-items-center small mb-2 gap-3">
                                    <span class="fw-semibold">Petunjuk:</span>
                                    <span><i class="fa fa-circle legend-dot" style="color: grey;"></i>0–4 hari</span>
                                    <span><i class="fa fa-circle legend-dot" style="color: yellow;"></i>≥ 5 hari</span>
                                    <span><i class="fa fa-circle legend-dot" style="color: red;"></i>≥ 10 hari</span>
                                  </div>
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
                                    @forelse ($apps as $app)
                                      @php
                                        // Calculate age in days from application date
                                        $tarikh_mohon = $app->tarikh_mohon ?? null;
                                        $age_days = 0;
                                        $dot_color = 'grey'; // default

                                        if ($tarikh_mohon) {
                                            try {
                                                $appDate = \Carbon\Carbon::parse($tarikh_mohon);
                                                $age_days = $appDate->diffInDays(\Carbon\Carbon::now());

                                                // Determine dot color based on age
                                                if ($age_days >= 10) {
                                                    $dot_color = 'red';
                                                } elseif ($age_days >= 5) {
                                                    $dot_color = 'yellow';
                                                } else {
                                                    $dot_color = 'grey';
                                                }
                                            } catch (\Exception $e) {
                                                // If date parsing fails, keep default
                                            }
                                        }
                                      @endphp
                                      <tr>
                                        <td class="text-center">
                                          {{ $loop->iteration }}
                                          <i class="fa fa-circle age-dot" style="color: {{ $dot_color }};"></i>
                                        </td>
                                        <td>{{ $app->reference_no ?? '-' }}</td>
                                        <td>{{ $app->vessel_no ?? '-' }}</td>
                                        <td class="text-center">{{ $app->zon ?? '-' }}</td>
                                        <td>
                                          @if($app->review_type === 'RAYUAN')
                                            Rayuan Permohonan Lesen Peralatan Menangkap Ikan Tambahan
                                          @else
                                            Permohonan Lesen Peralatan Menangkap Ikan Tambahan
                                          @endif
                                        </td>
                                        <td>{{ $app->tarikh_mohon ?? '-' }}</td>
                                        <td>
                                          @if($app->review_type === 'RAYUAN')
                                            {{-- Rayuan statuses --}}
                                            @if(in_array($app->workflow_status, ['IN_PROGRESS', 'SUBMITTED']))
                                              @php
                                                $currentStage = $app->current_stage;
                                                $rayuanStatusLabel = match ($currentStage) {
                                                    'FAN' => 'Rayuan Diterima',
                                                    'KCSPTN' => 'Semakan Ulasan - Negeri',
                                                    'PPN' => 'Semakan Ulasan - Negeri',
                                                    default => 'Rayuan Diterima',
                                                };
                                              @endphp
                                              <span class="badge badge-success-custom">{{ $rayuanStatusLabel }}</span>
                                            @elseif($app->workflow_status === 'COMPLETED' && $app->status === 'APPROVED')
                                              <span class="badge badge-success-custom">Rayuan Diluluskan</span>
                                            @elseif($app->workflow_status === 'COMPLETED' && $app->status === 'REJECTED')
                                              <span class="badge badge-danger-custom">Rayuan Tidak Lulus</span>
                                            @elseif($app->workflow_status === 'CANCELLED')
                                              <span class="badge badge-danger-custom">Rayuan Tidak Lengkap</span>
                                            @else
                                              <span class="badge bg-secondary">-</span>
                                            @endif
                                          @else
                                            {{-- Regular application statuses --}}
                                            @if($app->workflow_status === 'IN_PROGRESS')
                                              @php
                                                // Get role display name for current stage
                                                $stageConfig = \App\Config\PeralatanTambahanRoles::getRoleConfig($app->current_stage);
                                                $stageName = $stageConfig['name'] ?? 'Permohonan Diterima';
                                              @endphp
                                              @if($app->current_stage === 'FAD')
                                                <span class="badge badge-success-custom">Permohonan Diterima</span>
                                              @elseif($stageName === 'KDP')
                                                <span class="badge badge-success-custom">Semakan Ulasan - Daerah</span>
                                              @else
                                                <span class="badge badge-success-custom">Semakan {{ $stageName }}</span>
                                              @endif
                                            @elseif($app->workflow_status === 'APPROVED')
                                              <span class="badge badge-success-custom">Permohonan Diluluskan</span>
                                            @elseif($app->workflow_status === 'REJECTED')
                                              <span class="badge badge-danger-custom">Permohonan Tidak Lulus</span>
                                            @elseif($app->workflow_status === 'RETURNED')
                                              <span class="badge badge-danger-custom">Permohonan Tidak Lengkap</span>
                                            @else
                                              <span class="badge bg-secondary">-</span>
                                            @endif
                                          @endif
                                        </td>
                                        <td class="text-center">
                                          @if($app->review_type === 'RAYUAN')
                                            <a href="{{ route('peralatan-tambahan.semakan.show-rayuan', $app->id) }}"
                                               class="btn btn-action btn-sm" title="Lihat dan semak rayuan">
                                              <i class="fa fa-search"></i>
                                            </a>
                                          @else
                                            @if($app->workflow_status === 'APPROVED' || $app->workflow_status === 'COMPLETED')
                                              {{-- No action --}}
                                            @elseif(isset($app->has_reviewed) && $app->has_reviewed == 1 && $app->current_stage !== $userRole)
                                              <span class="text-muted small">Dalam Proses</span>
                                            @else
                                              <a href="{{ route('peralatan-tambahan.semakan.show', $app->id) }}"
                                                 class="btn btn-action btn-sm" title="Lihat dan semak permohonan">
                                                <i class="fa fa-search"></i>
                                              </a>
                                            @endif
                                          @endif
                                        </td>
                                      </tr>
                                    @empty
                                      <tr>
                                        <td colspan="8" class="text-center text-muted py-4">Tiada permohonan untuk semakan bagi tahap {{ $roleDisplayName ?? 'anda' }}.</td>
                                      </tr>
                                    @endforelse
                                    </tbody>
                                  </table>
                                </div>
                                @if($apps->hasPages())
                                  <div class="mt-3">
                                    {{ $apps->links() }}
                                  </div>
                                @endif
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
        <p class="mb-0 modal-success-text">{{ session('success') }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6f787f !important; border-color: #6f787f !important; color: white !important; box-shadow: none !important;">Tutup</button>
      </div>
    </div>
  </div>
</div>

@push('styles')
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
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Show success modal if session has success message
  @if(session('success'))
    const successModal = new bootstrap.Modal(document.getElementById('success-modal'));
    successModal.show();
  @endif
});
</script>
@endpush

@endsection
