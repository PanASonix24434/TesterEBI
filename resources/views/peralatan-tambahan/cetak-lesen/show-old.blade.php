@extends('layouts.app')

@section('content')

<div class="page-content">
  <div class="table-container-wrapper">
    <div class="form-card">
      <div class="form-header">
        <h5 class="header-title">Tindakan: Cetak Lesen & Geran</h5>
      </div>

      <div class="form-body">
        <div class="tindakan-header">
          <p class="alert alert-info">
            <strong>Tindakan: Cetak Lesen & Geran</strong><br>
            Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod kepastian telah dicetak, semua dengan pin baharu.
          </p>
        </div>

        <!-- PIN Verification Section -->
        <div class="pin-verification-section mb-4">
          <h6 class="section-subtitle">No. PIN</h6>
          <p class="text-muted">Masukkan PIN untuk meneruskan. Jika tidak sepadan dengan PEMOHON, anda tidak boleh klik hantar.</p>

          <div class="form-container">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label required">Masukkan PIN</label>
                <input type="text"
                       class="form-control"
                       id="pinInput"
                       placeholder="Masukkan PIN"
                       maxlength="7"
                       required>
                <div id="pinFeedback" class="form-text"></div>
              </div>
              <div class="col-md-6 d-flex align-items-end">
                <button type="button"
                        class="btn btn-primary"
                        id="sahkanPinBtn">
                  Sahkan PIN
                </button>
              </div>
            </div>
          </div>

          <!-- PIN Status Display -->
          <div id="pinStatusDisplay" class="mt-3" style="display: none;">
            <div class="alert" id="pinStatusAlert">
              <strong id="pinStatusText"></strong>
            </div>
          </div>
        </div>

        <!-- Application Details Section (Read-only) -->
        <div class="application-details-section mb-4">
          <h6 class="section-subtitle">Butiran Permohonan</h6>

          <div class="form-container">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">No. Rujukan</label>
                <div class="form-control-plaintext">{{ $app->reference_no ?? '-' }}</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">No. Vessel</label>
                <div class="form-control-plaintext">{{ $app->vessel_no ?? '-' }}</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Pemohon</label>
                <div class="form-control-plaintext">{{ $app->pemohon ?? '-' }}</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">Jenis Peralatan</label>
                <div class="form-control-plaintext">{{ $payload['equipment_type_label'] ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Print Section (Initially disabled) -->
        <div class="print-section mb-4" id="printSection" style="display: none;">
          <h6 class="section-subtitle">Cetak Lesen</h6>
          <p class="text-muted">PIN telah disahkan. Anda boleh meneruskan untuk mencetak lesen.</p>

          <div class="form-container">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">No. Lesen</label>
                <div class="form-control-plaintext">{{ $app->reference_no ?? '-' }}</div>
              </div>

              <div class="col-md-6">
                <label class="form-label">PIN Pemohon</label>
                <div class="form-control-plaintext">
                  <code class="bg-light px-2 py-1 rounded" id="displayPin">{{ str_repeat('*', 7) }}</code>
                </div>
              </div>
            </div>

            <div class="print-actions mt-3">
              <button type="button"
                      class="btn btn-success"
                      id="printBtn"
                      disabled>
                <i class="fa fa-print"></i> Cetak Lesen
              </button>
            </div>
          </div>
        </div>

        <!-- Print Status Section -->
        <div id="printStatusSection" class="print-status-section mb-4" style="display: none;">
          <div class="alert alert-success">
            <i class="fa fa-check-circle"></i>
            <strong>Lesen telah dicetak!</strong>
            <br>Sila sahkan hasil cetakan dengan menggunakan butang "Rekod" di bawah.
          </div>
        </div>

        <!-- License Information Table (After Printing) -->
        <div id="licenseInfoSection" class="license-info-section mb-4" style="display: none;">
          <h6 class="section-subtitle">Maklumat Lesen & Geran</h6>

          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>No Lesen</th>
                  <th>Siri Kertas Lesen</th>
                  <th>No Geran</th>
                  <th>Siri Kertas Geran</th>
                  <th>Tindakan</th>
                  <th>Status</th>
                  <th class="text-center">Rekod</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>{{ $app->reference_no ?? '-' }}</td>
                  <td>
                    <input type="text" class="form-control form-control-sm" placeholder="Contoh: SLP-001234" style="min-width: 150px;">
                  </td>
                  <td>{{ 'GRN-' . substr($app->reference_no ?? '', -6) }}</td>
                  <td>
                    <input type="text" class="form-control form-control-sm" placeholder="Contoh: SGR-000123" style="min-width: 150px;">
                  </td>
                  <td>
                    <span class="badge bg-success">Dicetak</span>
                  </td>
                  <td>
                    <span class="badge bg-warning text-dark">Belum disahkan</span>
                  </td>
                  <td class="text-center">
                    <button type="button"
                            class="btn btn-outline-secondary btn-sm rekod-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#sahkanHasilModal"
                            data-app-id="{{ $app->id }}"
                            data-ref-no="{{ $app->reference_no }}"
                            title="Sahkan Hasil Cetakan">
                      <i class="fa fa-bars"></i>
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="button-group-center mt-4">
          <a href="{{ route('peralatan-tambahan.cetak-lesen.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Kembali
          </a>
          <button type="button"
                  class="btn btn-success"
                  id="hantarBtn"
                  style="display: none;">
            <i class="fa fa-paper-plane"></i> Hantar
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Sahkan Hasil Cetakan -->
<div class="modal fade" id="sahkanHasilModal" tabindex="-1" aria-labelledby="sahkanHasilModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sahkanHasilModalLabel">Sahkan Hasil Cetakan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="sahkanHasilForm" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">No Lesen</label>
            <input type="text" class="form-control" id="modalRefNo" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Siri Kertas</label>
            <input type="text" class="form-control" placeholder="AS0123" readonly>
          </div>
          <div class="mb-3">
            <label class="form-label">Sebab Kelulusan</label>
            <select class="form-select">
              <option>Kenapa koyak krout</option>
              <option>Lulus</option>
              <option>Tiada Kecacatan</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label required">Catatan (jilliran)</label>
            <input type="text" class="form-control" name="catatan" placeholder="123" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-purple">Sahkan & Rekod</button>
        </div>
      </form>
    </div>
  </div>
</div>

<style>
  /* ===== Layout variables ===== */
  :root{
    --header-h: 64px;
    --sb-w: 260px;
    --sb-w-sm: 60px;
  }

  /* Keep all content clear of the fixed top bar */
  body {
    padding-top: var(--header-h);
  }

  /* Page content wrapper - FULL WIDTH */
  .page-content {
    margin-left: var(--sb-w);
    min-height: calc(100vh - var(--header-h));
    background-color: #f5f7fa;
    padding: 0;
    transition: all 0.3s ease;
  }

  /* When sidebar is toggled (collapsed) */
  #main-wrapper.toggled .page-content,
  .main-wrapper.toggled .page-content {
    margin-left: var(--sb-w-sm);
  }

  /* Container wrapper - FULL WIDTH */
  .table-container-wrapper {
    width: 100%;
    padding: 0;
    margin: 0;
  }

  /* Main form card - FULL WIDTH */
  .form-card {
    background: #ffffff;
    border-radius: 0;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    width: 100%;
    margin: 0;
  }

  /* Form header section */
  .form-header {
    background: linear-gradient(135deg, #007bff 0%, #0062cc 100%);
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

  /* Form body wrapper */
  .form-body {
    background: #ffffff;
    padding: 30px;
  }

  /* Tindakan header */
  .tindakan-header .alert {
    margin-bottom: 20px;
    border-left: 4px solid #007bff;
  }

  /* Section styling */
  .pin-verification-section,
  .application-details-section,
  .print-section,
  .print-status-section {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    margin-bottom: 20px;
  }

  .form-container {
    background: #ffffff;
    padding: 20px;
    border-radius: 6px;
    border: 1px solid #e9ecef;
  }

  .section-subtitle {
    color: #495057;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 15px;
    border-bottom: 2px solid #007bff;
    padding-bottom: 5px;
  }

  .form-control-plaintext {
    padding: 8px 12px;
    background-color: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    color: #495057;
    font-size: 0.9rem;
  }

  .form-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 5px;
    display: block;
  }

  /* Form inputs */
  .form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 5px;
    font-size: 0.9rem;
  }

  .form-control,
  .form-select {
    border: 1px solid #ced4da;
    border-radius: 4px;
    padding: 8px 12px;
    font-size: 0.9rem;
    transition: border-color 0.3s ease;
  }

  .form-control:focus,
  .form-select:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
  }

  /* Print actions */
  .print-actions {
    display: flex;
    justify-content: center;
    padding: 20px 0;
  }

  /* Button styling */
  .button-group-center {
    display: flex;
    justify-content: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 30px;
  }

  .btn {
    padding: 10px 20px;
    font-size: 0.9rem;
    font-weight: 500;
    border-radius: 4px;
    min-width: 100px;
  }

  .btn-purple {
    background-color: #6f42c1;
    border-color: #6f42c1;
    color: white;
  }

  .btn-purple:hover {
    background-color: #5a32a3;
    border-color: #5a32a3;
    color: white;
  }

  /* Badge */
  .badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
    font-weight: 600;
  }

  /* PIN feedback styling */
  #pinFeedback.text-success {
    color: #28a745 !important;
  }

  #pinFeedback.text-danger {
    color: #dc3545 !important;
  }

  /* Responsive adjustments */
  @media (max-width: 1400px) {
    .page-content {
      margin-left: var(--sb-w);
    }
    #main-wrapper.toggled .page-content {
      margin-left: var(--sb-w-sm);
    }
  }

  @media (max-width: 991px) {
    .page-content,
    #main-wrapper.toggled .page-content {
      margin-left: 0;
      padding: 10px;
    }
    .form-card {
      border-radius: 8px;
    }
    .form-header {
      padding: 18px 20px;
    }
    .form-body {
      padding: 20px;
    }
  }

  @media (max-width: 768px) {
    .page-content {
      padding: 8px;
    }
    .form-card {
      border: 1px solid #dee2e6;
      box-shadow: none;
      border-radius: 6px;
    }
    .form-header {
      padding: 15px;
    }
    .form-body {
      padding: 15px;
    }
    .pin-verification-section,
    .application-details-section,
    .print-section,
    .print-status-section {
      padding: 15px;
    }
    .form-container {
      padding: 15px;
    }
    .button-group-center {
      flex-direction: column;
      align-items: center;
    }
    .button-group-center .btn {
      width: 100%;
      max-width: 200px;
    }
  }

  @media (max-width: 576px) {
    .page-content {
      padding: 5px;
    }
    .form-header {
      padding: 12px;
    }
    .header-title {
      font-size: 0.95rem;
    }
    .form-body {
      padding: 12px;
    }
    .pin-verification-section,
    .application-details-section,
    .print-section,
    .print-status-section {
      padding: 12px;
    }
    .form-container {
      padding: 12px;
    }
  }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pinInput = document.getElementById('pinInput');
    const sahkanPinBtn = document.getElementById('sahkanPinBtn');
    const pinFeedback = document.getElementById('pinFeedback');
    const pinStatusDisplay = document.getElementById('pinStatusDisplay');
    const pinStatusAlert = document.getElementById('pinStatusAlert');
    const pinStatusText = document.getElementById('pinStatusText');
    const printSection = document.getElementById('printSection');
    const printBtn = document.getElementById('printBtn');
    const displayPin = document.getElementById('displayPin');
    const hantarBtn = document.getElementById('hantarBtn');
    const printStatusSection = document.getElementById('printStatusSection');

    let pinVerified = false;
    let applicationId = {{ $app->id }};

    // PIN input validation
    pinInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
        if (this.value.length > 7) {
            this.value = this.value.slice(0, 7);
        }

        // Reset verification status if PIN is modified
        if (pinVerified) {
            pinVerified = false;
            printSection.style.display = 'none';
            printBtn.disabled = true;
            hantarBtn.style.display = 'none';
            pinStatusDisplay.style.display = 'none';
        }
    });

    // Sahkan PIN button click
    sahkanPinBtn.addEventListener('click', function() {
        console.log('Sahkan PIN button clicked');
        const pin = pinInput.value.trim();
        console.log('PIN entered:', pin);

        if (pin.length !== 7) {
            showPinFeedback('PIN mesti 7 karakter', 'danger');
            return;
        }

        // Disable button and show loading
        sahkanPinBtn.disabled = true;
        sahkanPinBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memeriksa...';

        const url = '{{ route("peralatan-tambahan.cetak-lesen.verify-pin", $app->id) }}';
        console.log('Making request to:', url);

        // Make AJAX request to verify PIN
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                pin_number: pin
            })
        })
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                if (data.pin_match) {
                    // PIN matches
                    pinVerified = true;
                    showPinStatus('PIN sepadan dengan PEMOHON', 'success');
                    showPrintSection(pin);
                } else {
                    // PIN doesn't match
                    showPinStatus('PIN tidak sepadan dengan PEMOHON', 'danger');
                }
            } else {
                showPinFeedback(data.message || 'Ralat semasa memeriksa PIN', 'danger');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            showPinFeedback('Ralat semasa memeriksa PIN: ' + error.message, 'danger');
        })
        .finally(() => {
            // Re-enable button
            sahkanPinBtn.disabled = false;
            sahkanPinBtn.innerHTML = 'Sahkan PIN';
        });
    });

    // Print button click
    printBtn.addEventListener('click', function() {
        const pin = pinInput.value.trim();

        if (!pinVerified) {
            alert('Sila sahkan PIN terlebih dahulu');
            return;
        }

        // Disable button and show loading
        printBtn.disabled = true;
        printBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Mencetak...';

        // Make AJAX request to print
        fetch(`{{ route('peralatan-tambahan.cetak-lesen.print', $app->id) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                pin_number: pin
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Simulate print dialog
                window.print();

                // Show success status and license info table
                printStatusSection.style.display = 'block';
                document.getElementById('licenseInfoSection').style.display = 'block';
                hantarBtn.style.display = 'inline-block';

                // Update button text
                printBtn.innerHTML = '<i class="fa fa-check"></i> Sudah Dicetak';
            } else {
                alert(data.message || 'Ralat semasa mencetak');
                printBtn.disabled = false;
                printBtn.innerHTML = '<i class="fa fa-print"></i> Cetak Lesen';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ralat semasa mencetak');
            printBtn.disabled = false;
            printBtn.innerHTML = '<i class="fa fa-print"></i> Cetak Lesen';
        });
    });

    // Hantar button click
    hantarBtn.addEventListener('click', function() {
        window.location.href = '{{ route("peralatan-tambahan.cetak-lesen.index") }}';
    });

    function showPinFeedback(message, type) {
        pinFeedback.textContent = message;
        pinFeedback.className = 'form-text text-' + type;
        pinStatusDisplay.style.display = 'none';
    }

    function showPinStatus(message, type) {
        pinStatusText.textContent = message;
        pinStatusAlert.className = 'alert alert-' + type;
        pinStatusDisplay.style.display = 'block';
        pinFeedback.textContent = '';
    }

    function showPrintSection(pin) {
        displayPin.textContent = pin;
        printSection.style.display = 'block';
        printBtn.disabled = false;
    }

    // Handle modal show event
    var sahkanHasilModal = document.getElementById('sahkanHasilModal');
    if (sahkanHasilModal) {
        sahkanHasilModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var appId = button.getAttribute('data-app-id');
            var refNo = button.getAttribute('data-ref-no');

            // Update modal content
            document.getElementById('modalRefNo').value = refNo;

            // Update form action
            var form = document.getElementById('sahkanHasilForm');
            form.action = '{{ route("peralatan-tambahan.cetak-lesen.confirm-print", $app->id) }}';
        });
    }
});
</script>

@endsection