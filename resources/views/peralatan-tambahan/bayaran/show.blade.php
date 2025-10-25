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

  .btn-tambah {
    background-color: #36DFCE;
    color: #000000;
    border: none;
    font-weight: 600;
    transition: all 0.2s ease;
  }

  .btn-tambah:hover {
    background-color: #2bc4b5;
    color: #000000;
  }

  .btn-tambah:active {
    background-color: #25b0a3;
  }

  .button-group-center {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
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

  .btn-save {
    background-color: #007BFF !important;
    border: 1px solid #007BFF !important;
    color: #ffffff !important;
    box-shadow: none !important;
  }

  .btn-save:hover,
  .btn-save:focus,
  .btn-save:active {
    background-color: #006ae0 !important;
    border-color: #006ae0 !important;
    color: #ffffff !important;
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
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
          <div>
            <h3 class="mb-0">Pembayaran Lesen Peralatan Menangkap Ikan Tambahan</h3>
            <small>Peranan: {{ $userRole }}</small>
          </div>
          <a href="{{ route('peralatan-tambahan.bayaran.index') }}" class="btn btn-cancel btn-sm">
            <i class="fa fa-arrow-left me-2"></i> Kembali
          </a>
        </div>
      </div>

      <div class="card">
        <div class="card-header bg-primary text-white">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-semibold">Butiran Resit & Pembayaran</span>
            <span class="badge bg-light text-primary text-uppercase">{{ $app->payment_status ?? 'DRAFT' }}</span>
          </div>
        </div>

        <div class="card-body">
          {{-- Application Summary --}}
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
                <span class="summary-label">Jenis Peralatan</span>
                <span class="summary-value">{{ $payload['equipment_type_label'] ?? $payload['equipment_type'] ?? '-' }}</span>
              </div>
            </div>
            <div class="col-md-3">
              <div class="summary-tile">
                <span class="summary-label">Zon / Daerah</span>
                <span class="summary-value">
                  {{ trim(($app->vessel_district ?? '') . ' ' . ($app->vessel_state ?? '')) ?: '-' }}
                </span>
              </div>
            </div>
          </div>

          {{-- Payment Form --}}
          <form id="bayaran-form" data-form-action="submit" action="{{ route('peralatan-tambahan.bayaran.submit-payment', $app->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            @php
              $paymentData = [];
              if ($app->payment_data) {
                $paymentData = json_decode($app->payment_data, true) ?? [];
              }
              $items = old('items', $paymentData['items'] ?? []);
            @endphp

            <div class="section-card">
              <h6 class="section-title">Maklumat Resit</h6>

              <div class="form-container">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label required">No. Resit</label>
                    <input type="text"
                           class="form-control"
                           name="receipt_number"
                           value="{{ old('receipt_number', $paymentData['receipt_number'] ?? '') }}"
                           placeholder="Contoh: R-2025-000123"
                           required>
                    @error('receipt_number')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label class="form-label required">Tarikh Resit</label>
                    <input type="date"
                           class="form-control"
                           name="receipt_date"
                           value="{{ old('receipt_date', $paymentData['receipt_date'] ?? date('Y-m-d')) }}"
                           required>
                    @error('receipt_date')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Lampiran Resit</label>
                    <input type="file"
                           class="form-control"
                           name="receipt_attachment"
                           accept=".jpg,.jpeg,.png,.pdf">
                    <small class="form-text">Format dibenarkan: JPG, JPEG, PNG atau PDF. Saiz maksimum: 10MB.</small>
                    @error('receipt_attachment')
                      <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Jumlah (RM)</label>
                    <input type="number"
                           class="form-control"
                           name="amount"
                           value="{{ old('amount', $paymentData['amount'] ?? '0.00') }}"
                           step="0.01"
                           min="0"
                           placeholder="0.00"
                           readonly>
                    <small class="form-text">Jumlah dikira secara automatik berdasarkan item.</small>
                    @error('amount')
                      <small class="text-danger">{{ $message }}</small>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <div class="section-card">
              <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h6 class="section-title mb-0">Senarai Item</h6>
                <button type="button" class="btn btn-tambah btn-sm" onclick="addItem()">
                  <i class="fa fa-plus me-2"></i>Tambah Item
                </button>
              </div>

              <div class="table-responsive">
                <table class="table table-hover mb-0">
                  <thead>
                    <tr>
                      <th class="text-center" style="width: 80px;">Bil</th>
                      <th>Item / Perihal</th>
                      <th class="text-center" style="width: 180px;">Amaun (RM)</th>
                    </tr>
                  </thead>
                  <tbody id="itemTableBody">
                    @if(empty($items))
                      <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                          Tiada item ditambah. Klik butang <strong>Tambah Item</strong> untuk menambah rekod.
                        </td>
                      </tr>
                    @else
                      @foreach($items as $index => $item)
                        <tr class="item-row">
                          <td class="text-center">{{ $index + 1 }}</td>
                          <td>
                            {{ $item['description'] ?? '' }}
                            <input type="hidden" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}">
                          </td>
                          <td class="text-center">
                            RM {{ number_format((float) ($item['amount'] ?? 0), 2) }}
                            <input type="hidden" class="item-amount" name="items[{{ $index }}][amount]" value="{{ $item['amount'] ?? '0.00' }}">
                          </td>
                        </tr>
                      @endforeach
                    @endif
                  </tbody>
                </table>
              </div>
            </div>

            <div class="section-card">
              <div class="button-group-center">
                <button type="submit" name="action" value="save" class="btn btn-save">
                  <i class="fa fa-save me-2"></i>Simpan
                </button>
                <button type="button" class="btn btn-success" id="submit-payment-btn">
                  <i class="fa fa-paper-plane me-2"></i>Hantar
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>


{{-- Modal for Adding Item --}}
<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addItemModalLabel">Tambah Item</h5>
      </div>
      <div class="modal-body">
        <form id="addItemForm">
          <div class="mb-3">
            <label for="itemDescription" class="form-label">Item / Perihal <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="itemDescription" placeholder="Contoh: ENJIN 4 STROKE MODEL F115" required>
          </div>
          <div class="mb-3">
            <label for="itemAmount" class="form-label">Amaun (RM) <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="itemAmount" placeholder="0.00" step="0.01" min="0" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-tambah" onclick="saveItem()">+ Tambah</button>
    </div>
  </div>
</div>
@endsection

<x-form-action-modals
    formId="bayaran-form"
    prefix="bayaran-form"
    :success-url="route('peralatan-tambahan.bayaran.index')"
    :success-message="'Resit Bayaran telah dihantar.'"
/>

@push('scripts')
<script>
  let itemsData = @json(old('items', $paymentData['items'] ?? []));

  function addItem() {
    document.getElementById('addItemForm').reset();
    new bootstrap.Modal(document.getElementById('addItemModal')).show();
  }

  function saveItem() {
    const description = document.getElementById('itemDescription').value.trim();
    const amount = parseFloat(document.getElementById('itemAmount').value) || 0;

    if (!description) {
      alert('Sila masukkan perihal item.');
      return;
    }
    if (amount <= 0) {
      alert('Sila masukkan amaun yang sah.');
      return;
    }

    itemsData.push({ description, amount });
    updateItemsTable();
    calculateTotal();

    bootstrap.Modal.getInstance(document.getElementById('addItemModal')).hide();
  }

  function updateItemsTable() {
    const tableBody = document.getElementById('itemTableBody');

    if (!itemsData.length) {
      tableBody.innerHTML = `
        <tr>
          <td colspan="3" class="text-center text-muted py-4">
            Tiada item ditambah. Klik butang <strong>Tambah Item</strong> untuk menambah rekod.
          </td>
        </tr>
      `;
      return;
    }

    let html = '';
    itemsData.forEach((item, index) => {
      html += `
        <tr class="item-row">
          <td class="text-center">${index + 1}</td>
          <td>
            ${item.description}
            <input type="hidden" name="items[${index}][description]" value="${item.description}">
          </td>
          <td class="text-center">
            RM ${parseFloat(item.amount).toFixed(2)}
            <input type="hidden" class="item-amount" name="items[${index}][amount]" value="${item.amount}">
          </td>
        </tr>
      `;
    });

    tableBody.innerHTML = html;
  }

  function calculateTotal() {
    const amountInputs = document.querySelectorAll('.item-amount');
    let total = 0;

    amountInputs.forEach(input => {
      total += parseFloat(input.value) || 0;
    });

    const mainAmountInput = document.querySelector('input[name="amount"]');
    if (mainAmountInput) {
      mainAmountInput.value = total.toFixed(2);
    }
  }

  function validateForm() {
    if (!itemsData.length) {
      alert('Sila tambah sekurang-kurangnya satu item sebelum menghantar.');
      return false;
    }

    const receiptNumber = document.querySelector('input[name="receipt_number"]').value.trim();
    const receiptDate = document.querySelector('input[name="receipt_date"]').value.trim();
    const amount = parseFloat(document.querySelector('input[name="amount"]').value) || 0;

    if (!receiptNumber) {
      alert('Sila masukkan No. Resit.');
      return false;
    }

    if (!receiptDate) {
      alert('Sila masukkan Tarikh Resit.');
      return false;
    }

    if (amount <= 0) {
      alert('Jumlah tidak sah. Sila tambah item terlebih dahulu.');
      return false;
    }

    return true;
  }

  document.addEventListener('DOMContentLoaded', function () {
    calculateTotal();

    const submitBtn = document.getElementById('submit-payment-btn');
    const submitModalId = 'bayaran-form-submit-modal';
    const formEl = document.getElementById('bayaran-form');
    const submitModalEl = document.getElementById(submitModalId);
    const submitModalInstance = submitModalEl ? new bootstrap.Modal(submitModalEl) : null;

    submitBtn?.addEventListener('click', function (e) {
      e.preventDefault();

      if (!validateForm()) {
        return;
      }

      if (submitModalInstance && submitModalEl) {
        submitModalInstance.show();
        const confirmBtn = submitModalEl.querySelector('.modal-confirm-submit');
        if (confirmBtn) {
          confirmBtn.onclick = function () {
            submitModalInstance.hide();
            formEl?.submit();
          };
        }
      } else {
        formEl?.submit();
      }
    });
  });
</script>
@endpush
