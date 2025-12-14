@extends('layouts.app')

@push('styles')
<style>
  .status-badge {
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
  }

  .btn-action {
    background-color: #0056B3;
    color: #ffffff;
    border: none;
  }

  .btn-action:hover {
    background-color: #004494;
    color: #ffffff;
  }
</style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="mb-0">Senarai Cetak Lesen Peralatan Tambahan</h3>
            <small>Peranan: {{ $userRole ?? 'KDP' }}</small>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header bg-primary text-white">
          <span class="fw-semibold">Permohonan Siap Untuk Cetakan</span>
        </div>
        <div class="card-body">
          @if (session('success') || session('payment_success_message'))
            <div class="modal fade" id="cetakLesenSuccessModal" tabindex="-1" aria-labelledby="cetakLesenSuccessModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="cetakLesenSuccessModalLabel">Berjaya</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                  </div>
                  <div class="modal-body">
                    {{ session('payment_success_message') ?? session('success') }}
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>
          @endif

          @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="text-center" style="width: 60px;">Bil</th>
                  <th>No. Rujukan</th>
                  <th class="text-center">Zon</th>
                  <th>Nama Permohonan</th>
                  <th>Tarikh Permohonan</th>
                  <th>Status</th>
                  <th class="text-center" style="width: 120px;">Tindakan</th>
                </tr>
              </thead>
              <tbody>
              @forelse ($apps as $app)
                <tr>
                  <td class="text-center">{{ $loop->iteration }}</td>
                  <td>{{ $app->reference_no ?? '-' }}</td>
                  <td class="text-center">{{ $app->zon ?? '-' }}</td>
                  <td>Permohonan Lesen Peralatan Menangkap Ikan Tambahan</td>
                  <td>{{ $app->tarikh_lulus ?? '-' }}</td>
                  <td>
                    @if($app->workflow_status === 'COMPLETED' && $app->print_result)
                      @if($app->print_result === 'lulus')
                        <span class="status-badge bg-success text-white">Lulus</span>
                      @else
                        <span class="status-badge bg-danger text-white">Rosak</span>
                      @endif
                    @elseif($app->print_confirmed_at || $app->license_printed_at)
                      <span class="status-badge bg-warning text-dark">Belum Disahkan</span>
                    @else
                      <span class="status-badge bg-secondary text-white">Belum Dicetak</span>
                    @endif
                  </td>
                  <td class="text-center">
                    <a href="{{ route('peralatan-tambahan.cetak-lesen.show', $app->id) }}"
                       class="btn btn-action btn-sm"
                       title="Cetak Lesen">
                      <i class="fa fa-search"></i>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    Tiada permohonan yang memerlukan cetakan lesen buat masa ini.
                  </td>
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
@endsection

@if (session('success') || session('payment_success_message'))
  @push('scripts')
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('cetakLesenSuccessModal');
        if (!modalEl) {
          return;
        }
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
      });
    </script>
  @endpush
@endif
