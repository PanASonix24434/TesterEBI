@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
  .btn-secondary {
    background-color: #6c757d !important;
    color: white;
    border: 0;
  }
  .card-header h5 {
    padding-left: 15px;
  }
  table {
    width: 100%;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-start">
              <h5 class="mb-0 text-white">Terimaan Bayaran</h5>
            </div>
            <div class="card-body text-start">
            <form method="POST" action="{{ route('sampan-application.fad.payment_receipt_no.store') }}" enctype="multipart/form-data">
                @csrf

                <!-- Include this hidden field for the FK -->
                <input type="hidden" name="application_id" value="{{ $application->id }}">

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nombor Resit Bayaran <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="payment_receipt_no" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Resit Bayaran <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="payment_receipt" required>
                  </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="fw-bold">Senarai Item</label>
                  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#itemModal">
                    <i class="fas fa-plus"></i> Tambah Item
                  </button>
                </div>

                <table class="table table-bordered" id="itemTable">
                  <thead class="table-light">
                    <tr>
                      <th>Bil</th>
                      <th>Item Bayaran</th>
                      <th>RM</th>
                      <th>Tindakan</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Item rows will be restored here -->
                  </tbody>
                </table>

                <div class="d-flex justify-content-center gap-2 mt-4">
                  <button type="button" class="btn btn-light" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i> Kembali
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="itemModalLabel">Tambah Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Item Bayaran <span class="text-danger">*</span></label>
              <select class="form-select notSelect2" id="itemName" required>
                <option value="">-- Pilih --</option>
                <option value="Geran">Geran</option>
                <option value="Lesen">Lesen</option>
                <option value="Tinplate">Tinplate</option>
                <option value="Fi Peralatan">Fi Peralatan</option>
                <option value="Fi Vesel">Fi Vesel</option>
                <option value="Patil">Patil</option>
                <option value="Atf">Atf</option>
                <option value="Denda - Geran">Denda - Geran</option>
                <option value="Denda - Lesen">Denda - Lesen</option>
                <option value="Denda - Kad Nelayan">Denda - Kad Nelayan</option>
                <option value="Denda - Tinplate">Denda - Tinplate</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Bayaran (RM) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="itemCost" step="0.01" min="0" max="9999999999999.99" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">
            <i class="fas fa-arrow-left"></i> Kembali
          </button>
          <button type="button" class="btn btn-primary" onclick="addItem()">
            <i class="fas fa-plus"></i> Tambah
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let items = [];
  let itemIndex = 1;

  function saveItemsToLocalStorage() {
    localStorage.setItem('payment_items', JSON.stringify(items));
  }

  function loadItemsFromLocalStorage() {
    const stored = localStorage.getItem('payment_items');
    if (stored) {
      items = JSON.parse(stored);
      items.forEach(item => {
        addRowToTable(item);
      });
      itemIndex = items.length + 1;
    }
  }

  function addRowToTable(item) {
    const tableBody = document.querySelector('#itemTable tbody');
    const row = document.createElement('tr');

    row.innerHTML = `
      <td>${item.index}</td>
      <td>
        <input type="hidden" name="items[${item.index}][name]" value="${item.name}">
        ${item.name}
      </td>
      <td>
        <input type="hidden" name="items[${item.index}][cost]" value="${item.cost}">
        RM ${parseFloat(item.cost).toFixed(2)}
      </td>
      <td>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeItem(this, ${item.index})">
          <i class="fas fa-trash"></i>
        </button>
      </td>
    `;

    tableBody.appendChild(row);
  }

  function addItem() {
    const itemName = document.getElementById('itemName').value;
    const itemCost = document.getElementById('itemCost').value;

    if (itemName && itemCost) {
      const newItem = {
        index: itemIndex,
        name: itemName,
        cost: parseFloat(itemCost).toFixed(2)
      };

      items.push(newItem);
      addRowToTable(newItem);
    //   saveItemsToLocalStorage();

      itemIndex++;

      document.getElementById('itemName').value = '';
      document.getElementById('itemCost').value = '';

      const modal = bootstrap.Modal.getInstance(document.getElementById('itemModal'));
      modal.hide();
    } else {
      alert('Sila isi semua maklumat item!');
    }
  }

  function removeItem(button, index) {
    button.closest('tr').remove();
    items = items.filter(item => item.index !== index);
    updateBilNumbers();
    saveItemsToLocalStorage();
  }

  function updateBilNumbers() {
    const rows = document.querySelectorAll('#itemTable tbody tr');
    let index = 1;
    rows.forEach(row => {
      row.children[0].innerText = index++;
    });
  }

//   window.onload = loadItemsFromLocalStorage;
</script>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
