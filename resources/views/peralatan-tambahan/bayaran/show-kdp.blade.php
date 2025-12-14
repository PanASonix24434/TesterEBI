@extends('layouts.app')

@push('styles')
<style>
  .payment-summary {
    margin-bottom: 24px;
  }

  .payment-summary .summary-tile {
    background: #f8f9fa;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 16px 18px;
    height: 100%;
  }

  .summary-label {
    display: block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #6b7280;
    margin-bottom: 6px;
  }

  .summary-value {
    font-size: 1.05rem;
    font-weight: 600;
    color: #1f2937;
    word-break: break-word;
  }

  .summary-value.pin-number {
    font-size: 1.25rem;
    font-weight: 700;
    color: #2563eb;
  }

  .summary-value.reference {
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
  }

  .section-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 24px;
  }

  .section-title {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 16px;
    border-bottom: 2px solid #3C2387;
    padding-bottom: 6px;
  }

  .form-container {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 20px;
  }

  .form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 6px;
  }

  .form-label.required::after {
    content: ' *';
    color: #dc3545;
  }

  .form-text {
    font-size: 0.8rem;
    color: #6c757d;
  }

  .plaintext-box {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 12px 14px;
    min-height: 42px;
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #1f2937;
  }

  .documents-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 16px;
  }

  .document-card {
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    padding: 16px;
  }

  .document-name {
    font-weight: 600;
    color: #1f2937;
    word-break: break-word;
  }

  .document-meta {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 4px;
  }

  .document-actions .btn {
    padding: 6px 10px;
    font-size: 0.8rem;
  }

  .btn-cancel {
    background-color: #6f787f !important;
    border: 1px solid #6f787f !important;
    color: #ffffff !important;
    box-shadow: none !important;
  }

  .btn-cancel:hover,
  .btn-cancel:focus,
  .btn-cancel:active {
    background-color: #5d656b !important;
    border-color: #5d656b !important;
    color: #ffffff !important;
  }

  .button-group-center {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
  }

  @media (max-width: 991px) {
    .payment-summary .summary-tile {
      margin-bottom: 12px;
    }
    .button-group-center {
      flex-direction: column;
      align-items: stretch;
    }
  }
</style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="mb-4">
          <h3 class="mb-0">Semakan Bayaran Lesen Peralatan Tambahan</h3>
          <small>Peranan: {{ $userRole }}</small>
        </div>
      </div>

      <div class="card">
        <div class="card-header bg-primary text-white">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-semibold">Maklumat Resit & Semakan</span>
            <span class="badge bg-light text-primary text-uppercase">{{ $app->payment_status ?? 'SUBMITTED' }}</span>
          </div>
        </div>

        <div class="card-body">
          @php
            $paymentData = [];
            if ($app->payment_data) {
              $paymentData = json_decode($app->payment_data, true) ?? [];
            }
          @endphp

          {{-- Summary --}}
          <div class="row payment-summary g-3">
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">No. Rujukan</span>
                <span class="summary-value reference">{{ $app->reference_no ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">No. Vesel</span>
                <span class="summary-value">{{ $app->vessel_no ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">PIN Permohonan</span>
                <span class="summary-value pin-number">{{ $app->pin_number ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">Tarikh Kelulusan</span>
                <span class="summary-value">
                  {{ $app->approved_at ? \Carbon\Carbon::parse($app->approved_at)->format('d/m/Y') : '-' }}
                </span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">Pemohon</span>
                <span class="summary-value">{{ $app->pemohon ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">No. Kad Pengenalan / Syarikat</span>
                <span class="summary-value">{{ $app->pemohon_ic ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">Jumlah Resit (RM)</span>
                <span class="summary-value">
                  {{ number_format(($paymentData['amount'] ?? 0), 2) }}
                </span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">Tarikh Resit</span>
                <span class="summary-value">
                  {{ isset($paymentData['receipt_date']) ? \Carbon\Carbon::parse($paymentData['receipt_date'])->format('d/m/Y') : '-' }}
                </span>
              </div>
            </div>
          </div>

          {{-- Receipt Details --}}
          <div class="section-card">
            <h6 class="section-title">Butiran Resit</h6>
            <div class="form-container">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">No. Resit</label>
                  <div class="plaintext-box">{{ $paymentData['receipt_number'] ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Tarikh Resit</label>
                  <div class="plaintext-box">
                    {{ isset($paymentData['receipt_date']) ? \Carbon\Carbon::parse($paymentData['receipt_date'])->format('d/m/Y') : '-' }}
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Lampiran Resit</label>
                  <div class="plaintext-box">
                    @if(isset($paymentData['receipt_attachment']['path']))
                      <a href="{{ asset('storage/' . $paymentData['receipt_attachment']['path']) }}"
                         class="btn btn-success btn-sm" download>
                        <i class="fa fa-download me-2"></i>Muat Turun
                      </a>
                    @else
                      <span class="text-muted">Tiada lampiran</span>
                    @endif
                  </div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Jumlah (RM)</label>
                  <div class="plaintext-box">{{ number_format(($paymentData['amount'] ?? 0), 2) }}</div>
                </div>
              </div>
            </div>
          </div>

          {{-- Receipt Items --}}
          <div class="section-card">
            <h6 class="section-title">Senarai Item</h6>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead>
                  <tr>
                    <th class="text-center" style="width: 80px;">Bil</th>
                    <th>Item / Perihal</th>
                    <th class="text-center" style="width: 180px;">Amaun (RM)</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                    $items = $paymentData['items'] ?? [];
                  @endphp
                  @forelse($items as $index => $item)
                    <tr>
                      <td class="text-center">{{ $index + 1 }}</td>
                      <td>{{ $item['description'] ?? '-' }}</td>
                      <td class="text-center">RM {{ number_format(($item['amount'] ?? 0), 2) }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="3" class="text-center text-muted py-4">Tiada rekod item.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          {{-- KDP Review --}}
          <div class="section-card">
            <h6 class="section-title">Semakan KDP</h6>
            <p class="text-muted mb-3">Sahkan status pembayaran sebelum mengemukakan semakan.</p>

            <form id="kdp-verification-form" action="{{ route('peralatan-tambahan.bayaran.submit-payment', $app->id) }}" method="POST">
              @csrf
              <div class="form-container">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label required">Keputusan Semakan</label>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action_type" value="lengkap" id="lengkap" required>
                          <label class="form-check-label" for="lengkap">Lengkap</label>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-check">
                          <input class="form-check-input" type="radio" name="action_type" value="tidak_lengkap" id="tidak_lengkap" required>
                          <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                        </div>
                      </div>
                    </div>
                    @error('action_type')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-12">
                    <label class="form-label required">Ulasan</label>
                    <textarea class="form-control" name="remarks" rows="4" placeholder="Masukkan ulasan..." required>{{ old('remarks') }}</textarea>
                    <small class="form-text">Sila nyatakan ulasan berkaitan semakan ini.</small>
                    @error('remarks')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
              </div>

              <div class="button-group-center mt-4">
                <button type="button" class="btn btn-success" id="submitBtn">
                  <i class="fa fa-paper-plane me-2"></i>Hantar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Confirmation Modal --}}
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmationModalLabel">Pengesahan Hantar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">Adakah anda pasti mahu menghantar semakan pembayaran ini?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" id="confirmSubmitBtn">
          Hantar
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const submitBtn = document.getElementById('submitBtn');
    const confirmSubmitBtn = document.getElementById('confirmSubmitBtn');
    const confirmationModal = new bootstrap.Modal(document.getElementById('confirmationModal'));

    submitBtn?.addEventListener('click', function () {
      confirmationModal.show();
    });

    confirmSubmitBtn?.addEventListener('click', function () {
      confirmationModal.hide();
      document.getElementById('kdp-verification-form').submit();
    });
  });
</script>
@endpush
