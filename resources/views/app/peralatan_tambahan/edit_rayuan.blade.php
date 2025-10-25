@extends('layouts.app')

@section('content')

<div class="page-content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="rayuan-card">
          {{-- Header --}}
          <div class="rayuan-header">
            <h5 class="header-title mb-0">Kemaskini Rayuan Permohonan Lesen Peralatan Menangkap Ikan Tambahan</h5>
          </div>

          {{-- Form Content --}}
          <div class="rayuan-body">
            <form id="edit-rayuan-form" action="{{ route('peralatan-tambahan.rayuan.update', ['rayuan' => $rayuan->id]) }}" method="POST">
              @csrf
              
              {{-- Application Details --}}
              <div class="alert alert-info mb-4">
                <h6 class="alert-heading">
                  <i class="fas fa-info-circle me-2"></i>
                  Maklumat Permohonan Asal
                </h6>
                <hr>
                <div class="row">
                  <div class="col-md-6">
                    <p class="mb-1"><strong>Jenis Peralatan:</strong></p>
                    <p>{{ $payload['equipment_type_label'] ?? '-' }}</p>
                  </div>
                  <div class="col-md-6">
                    <p class="mb-1"><strong>Tarikh Rayuan Asal:</strong></p>
                    <p>{{ \Carbon\Carbon::parse($rayuan->created_at)->format('d/m/Y') }}</p>
                  </div>
                </div>
                
                <div class="mt-3">
                  <p class="mb-1"><strong>Nota:</strong></p>
                  <p class="text-info">Rayuan anda telah dikembalikan untuk dikemaskini. Sila kemas kini justifikasi anda di bawah.</p>
                </div>
              </div>

              {{-- Current Justification Display --}}
              <div class="form-section">
                <h6 class="section-heading">Sebab/Justifikasi Rayuan Semasa <span class="text-danger">*</span></h6>
                <div class="alert alert-secondary">
                  {{ $rayuan->justification }}
                </div>
              </div>

              {{-- New Justification Section --}}
              <div class="form-section">
                <h6 class="section-heading">Sebab/Justifikasi Rayuan Baharu <span class="text-danger">*</span></h6>
                <textarea
                  class="form-control @error('justification') is-invalid @enderror"
                  id="justification"
                  name="justification"
                  rows="8"
                  placeholder="Sila kemaskini sebab dan justifikasi rayuan anda dengan terperinci..."
                  required>{{ old('justification', $rayuan->justification) }}</textarea>
                @error('justification')
                  <div class="invalid-feedback">
                    {{ $message }}
                  </div>
                @enderror
              </div>

              {{-- Acknowledgment Checkbox --}}
              <div class="form-section">
                <h6 class="section-heading">Perakuan <span class="text-danger">*</span></h6>
                <div class="perakuan-box">
                  <div class="form-check">
                    <input
                      class="form-check-input @error('acknowledgment') is-invalid @enderror"
                      type="checkbox"
                      id="acknowledgment"
                      name="acknowledgment"
                      value="1"
                      {{ old('acknowledgment') ? 'checked' : '' }}
                      required>
                    <label class="form-check-label" for="acknowledgment">
                      Saya mengaku bahawa segala maklumat yang diberikan adalah benar dan tepat.
                      Saya faham bahawa rayuan yang dikemaskini ini akan melalui proses semakan semula
                      oleh pihak berkuasa dan keputusan yang dibuat adalah muktamad.
                    </label>
                    @error('acknowledgment')
                      <div class="invalid-feedback">
                        {{ $message }}
                      </div>
                    @enderror
                  </div>
                </div>
              </div>

              {{-- Action Buttons --}}
              <div class="form-actions">
                <a href="{{ route('peralatan-tambahan.result', ['application' => $rayuan->application_id]) }}"
                   class="btn btn-secondary btn-lg">
                  <i class="fas fa-arrow-left me-2"></i>
                  Kembali
                </a>
                <button type="button" class="btn btn-success btn-lg btn-submit-rayuan">
                  <i class="fas fa-paper-plane me-2"></i>
                  Hantar
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  /* ===== Layout variables ===== */
  :root{
    --header-h: 64px;   /* height of your fixed top bar/navbar */
    --sb-w: 260px;      /* expanded sidebar width */
    --sb-w-sm: 60px;    /* collapsed sidebar width */
  }

  /* Keep all content clear of the fixed top bar */
  body {
    padding-top: var(--header-h);
  }

  /* Page content wrapper - with sidebar offset */
  .page-content {
    margin-left: var(--sb-w);
    min-height: calc(100vh - var(--header-h));
    background-color: #f5f7fa;
    padding: 20px;
    transition: all 0.3s ease;
  }

  /* When sidebar is toggled (collapsed) */
  #main-wrapper.toggled .page-content,
  .main-wrapper.toggled .page-content {
    margin-left: var(--sb-w-sm);
  }

  .rayuan-card {
    background: #ffffff;
    border-radius: 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    width: 100%;
    margin: 0;
  }

  .rayuan-header {
    background: #3C2387;
    padding: 20px 30px;
    border-bottom: none;
    margin: 0;
  }

  .header-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    letter-spacing: 0.3px;
  }

  .rayuan-body {
    padding: 35px;
  }

  .form-section {
    margin-bottom: 30px;
  }

  .section-heading {
    color: #495057;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 15px;
    border-bottom: 2px solid #3C2387;
    padding-bottom: 5px;
  }

  .form-control {
    border: 2px solid #e9ecef;
    border-radius: 8px;
    padding: 12px 15px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    border-color: #ffc107;
    box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
  }

  .form-control.is-invalid {
    border-color: #dc3545;
  }

  .form-text {
    color: #6c757d;
    font-size: 0.875rem;
    margin-top: 8px;
  }

  .perakuan-box {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 20px;
    background: #f8f9fa;
    margin-bottom: 20px;
  }

  .perakuan-box .form-check {
    padding-left: 0 !important;
    display: block !important;
  }

  .perakuan-box .form-check-input {
    width: 18px !important;
    height: 18px !important;
    margin-top: 2px !important;
    margin-left: 0 !important;
    position: relative !important;
    float: left !important;
  }

  .perakuan-box .form-check-label {
    line-height: 1.6 !important;
    color: #495057 !important;
    cursor: pointer !important;
    padding-left: 30px !important;
    display: block !important;
  }

  .form-actions {
    margin-top: 40px;
    padding-top: 25px;
    border-top: 2px solid #f8f9fa;
    text-align: center;
    display: flex;
    justify-content: center;
    gap: 15px;
  }

  .btn-lg {
    padding: 12px 30px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 8px;
  }

  .btn-success {
    background-color: #198754 !important;
    border: 1px solid #198754 !important;
    color: white !important;
  }

  .btn-success:hover,
  .btn-success:focus,
  .btn-success:active {
    background-color: #157347 !important;
    border: 1px solid #157347 !important;
    color: white !important;
  }

  .btn-secondary {
    background-color: #1E293B !important;
    border: 1px solid #1E293B !important;
    color: #ffffff !important;
  }

  .btn-secondary:hover,
  .btn-secondary:focus,
  .btn-secondary:active {
    background-color: #0f1419 !important;
    border: 1px solid #0f1419 !important;
    color: #ffffff !important;
  }

  .alert-info {
    background-color: #e7f3ff;
    border: 1px solid #bee5eb;
    color: #0c5460;
  }

  .alert-info .alert-heading {
    color: #0c5460;
    margin-bottom: 10px;
  }

  .alert-secondary {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    color: #6c757d;
    padding: 15px;
    border-radius: 8px;
    font-style: italic;
  }

  .invalid-feedback {
    display: block;
    margin-top: 8px;
    font-size: 0.875rem;
  }

  /* Large screens - add some breathing room */
  @media (min-width: 1600px) {
    .page-content {
      padding: 20px;
    }
    .rayuan-card {
      border-radius: 10px;
    }
  }

  /* Responsive */
  @media (max-width: 991px) {
    /* mobile: no sidebar offset */
    .page-content,
    #main-wrapper.toggled .page-content {
      margin-left: 0;
      padding: 10px;
    }
    .rayuan-card {
      border-radius: 8px;
    }
  }

  @media (max-width: 768px) {
    .page-content {
      padding: 8px;
    }

    .rayuan-card {
      margin: 10px;
      border-radius: 8px;
    }

    .rayuan-header {
      padding: 20px;
    }

    .header-title {
      font-size: 1.2rem;
    }

    .header-subtitle {
      font-size: 0.85rem;
    }

    .rayuan-body {
      padding: 25px 20px;
    }

    .acknowledgment-check {
      padding: 15px;
    }

    .form-actions {
      text-align: left;
    }

    .btn-lg {
      width: 100%;
      margin-bottom: 10px;
    }

    .btn-lg:last-child {
      margin-bottom: 0;
    }
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('edit-rayuan-form');
  const submitBtn = document.querySelector('.btn-submit-rayuan');
  const submitModal = new bootstrap.Modal(document.getElementById('edit-rayuan-form-submit-modal'));
  const confirmBtn = document.querySelector('#edit-rayuan-form-submit-modal .modal-confirm-submit');

  // Handle submit button click
  if (submitBtn) {
    submitBtn.addEventListener('click', function(e) {
      e.preventDefault();

      // Validate form
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      // Show confirmation modal
      submitModal.show();
    });
  }

  // Handle modal confirm
  if (confirmBtn) {
    confirmBtn.addEventListener('click', function() {
      submitModal.hide();
      // Submit the form
      form.submit();
    });
  }
});
</script>

<x-form-action-modals formId="edit-rayuan-form" />

@endsection