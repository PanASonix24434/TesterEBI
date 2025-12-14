@extends('layouts.app')

@push('styles')
    <style type="text/css">
  .bg-primary {
            background-color: #3C2387 !important;
  }
        .nav-tabs .nav-link.active {
            background-color: #3C2387;
    color: white;
  }

  /* Success Animation */
  @keyframes scaleIn {
    0% {
      transform: scale(0);
      opacity: 0;
    }
    50% {
      transform: scale(1.1);
    }
    100% {
      transform: scale(1);
      opacity: 1;
    }
  }

  .success-animation i {
    animation: scaleIn 0.5s ease-out;
  }

  /* Error Animation */
  @keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
    20%, 40%, 60%, 80% { transform: translateX(10px); }
  }

  .error-animation i {
    animation: shake 0.5s ease-out;
  }
</style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!-- Main Card -->
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0 text-white">Rekod Resit Bayaran</h5>
            </div>
            
            @include('app.partial.basicInfo', ['application' => $application])

            <div class="card-body">
              <!--Tabs-->
              <div class="mb-3">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                      aria-controls="pemohon" aria-selected="true">Pemohon</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="vesel-tab" data-bs-toggle="tab" href="#vesel" role="tab"
                      aria-controls="vesel" aria-selected="false">Vesel</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                      aria-controls="permohonan" aria-selected="false">Permohonan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                      aria-controls="dokumen" aria-selected="false">Dokumen</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="kesalahan-tab" data-bs-toggle="tab" href="#kesalahan" role="tab"
                      aria-controls="kesalahan" aria-selected="false">Rekod Kesalahan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="lpi-tab" data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                      aria-selected="false">Laporan LPI</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan"
                      role="tab" aria-controls="laporanKejuruteraan" aria-selected="false">Laporan Kejuruteraan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab"
                      aria-controls="status" aria-selected="false">Status Permohonan</a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                      aria-controls="tindakan" aria-selected="false">Tindakan</a>
                  </li>
                </ul>

                <div class="tab-content p-4 border border-top-0" id="myTabContent">
                  <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                    @include('app.partial.tab.pemilik.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                    @include('app.partial.tab.vesel.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                    @include('app.partial.tab.permohonan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                    @include('app.partial.tab.dokumen.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="kesalahan" role="tabpanel" aria-labelledby="kesalahan-tab">
                    @include('app.partial.tab.rekodKesalahan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                    @include('app.partial.tab.rekodLPI.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="laporanKejuruteraan" role="tabpanel"
                    aria-labelledby="laporanKejuruteraan-tab">
                    @include('app.partial.tab.rekodGA.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                    @include('app.partial.tab.statusPermohonan.skrin_1', ['application' => $application])
                  </div>

                  <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                    {{-- Tindakan Tab Content --}}
                    <div class="card">
                      <div class="card-header bg-light">
                        <h6 class="mb-0">Rekod Resit Bayaran (FAD)</h6>
                      </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('sampan-application.fad.payment_receipt_no.store') }}" enctype="multipart/form-data">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">

                          <!-- ========== TINDAKAN: REKOD RESIT (MULTI) ========== -->
                          <div id="receiptSection" class="tab-pane-content">
                            <div class="card-header mb-3 pl-0 d-flex align-items-end">
                              <div>
                                <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
                                <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item (draf).</small>
                              </div>
                              <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">Tambah Resit</button>
                </div>

                            <div id="rcp_receipts_wrap"></div>

                            <hr class="my-3">
                            <div class="d-flex justify-content-end">
                              <div class="text-end">
                                <div class="fw-bold">Jumlah Semua Resit (RM)</div>
                                <input type="text" id="grand_total" class="form-control text-end" readonly value="0.00">
                              </div>
                            </div>
                </div>

                          <!-- Hidden inputs for receipts data -->
                          <div id="hidden_receipts_data"></div>

                          <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                              <i class="fas fa-paper-plane"></i> Hantar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

            </div>
          </div>

          </div>
        </div>
      </div>
    </div>
  </div>

<!-- MODAL: Tambah Item -->
<div class="modal fade" id="rcp_modal" tabindex="-1" aria-labelledby="rcp_modal_label" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
      <div class="modal-header py-2">
        <h5 class="modal-title" id="rcp_modal_label">Tambah Item</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-bold mb-1">Item / Perihal <span class="text-danger">*</span></label>
          <input type="text" id="rcp_item_desc" class="form-control" placeholder="Contoh: ENJIN 4 STROKE MODEL F115" required>
        </div>
        <div class="mb-0">
          <label class="form-label fw-bold mb-1">Amaun (RM) <span class="text-danger">*</span></label>
          <input type="number" id="rcp_item_amt" class="form-control" min="0" step="0.01" placeholder="0.00" required>
        </div>
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="rcp_btn_insert" data-bs-dismiss="modal">
          <i class="fa fa-check me-1"></i> Masukkan
        </button>
      </div>
            </div>
            </div>
          </div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="successModalLabel">
          <i class="fas fa-check-circle me-2"></i>Berjaya
        </h5>
      </div>
      <div class="modal-body text-center py-4">
        <div class="success-animation mb-3">
          <i class="fas fa-check-circle text-success" style="font-size: 64px;"></i>
        </div>
        <h5 id="successMessage">Resit bayaran berjaya direkod!</h5>
        <p class="text-muted mb-0">Anda akan dialihkan ke senarai resit...</p>
      </div>
    </div>
  </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="errorModalLabel">
          <i class="fas fa-times-circle me-2"></i>Ralat
        </h5>
      </div>
      <div class="modal-body text-center py-4">
        <div class="error-animation mb-3">
          <i class="fas fa-times-circle text-danger" style="font-size: 64px;"></i>
        </div>
        <h5 id="errorMessage">Gagal menyimpan resit</h5>
        <p class="text-muted mb-0">Sila cuba lagi atau hubungi pentadbir sistem.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
  @include('inc.sweetalert')

<script>
  (function(){
    const wrap = document.getElementById('receiptSection');
    if (!wrap) return;

    const SS_KEY = 'draft:receipts:v2';
    const container = document.getElementById('rcp_receipts_wrap');
    const btnAddReceipt = document.getElementById('btnAddReceipt');
    const modalEl = document.getElementById('rcp_modal');
    const descInput = document.getElementById('rcp_item_desc');
    const amtInput  = document.getElementById('rcp_item_amt');
    const insBtn    = document.getElementById('rcp_btn_insert');
    const grandTotal = document.getElementById('grand_total');

    let receipts = [];         // [{id, no, date, fileName, items:[{desc, amount}], total}]
    let activeReceiptId = null;

    const toFixed2 = n => (Math.round((Number(n)||0)*100)/100).toFixed(2);
    const uid = () => 'r' + Math.random().toString(36).slice(2,9);

    function saveDraft(){
      const draft = receipts.map(r => ({
        id: r.id, no: r.no || '', date: r.date || '', fileName: r.fileName || '',
        items: r.items || []
      }));
      sessionStorage.setItem(SS_KEY, JSON.stringify(draft));
    }

    function loadDraft(){
      try{
        const raw = sessionStorage.getItem(SS_KEY);
        if (!raw) return;
        const d = JSON.parse(raw);
        if (Array.isArray(d)) {
          receipts = d.map(x => ({
            id: x.id || uid(), no: x.no || '', date: x.date || '',
            fileName: x.fileName || '', items: Array.isArray(x.items) ? x.items : []
          }));
        }
      }catch(e){}
    }

    function sumItems(items){ return items.reduce((s, it) => s + (Number(it.amount) || 0), 0); }

    function renderReceipt(r, index){
      // Card per receipt
      const card = document.createElement('div');
      card.className = 'card mb-3';
      card.dataset.receiptId = r.id;

      card.innerHTML = `
        <div class="card-header d-flex align-items-center">
          <div><strong>Resit #${index+1}</strong></div>
          <div class="d-flex gap-2 ms-auto">  
            <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-item" data-receipt="${r.id}">
              <i class="fa fa-plus me-1"></i> Item
            </button>
            <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-receipt" data-receipt="${r.id}">
              <i class="fa fa-trash"></i>
            </button>
          </div>
        </div>
        <div class="card-body">
          <div class="rounded border p-2 mb-3">
            <table class="table table-borderless mb-0">
              <tbody>
                <tr>
                  <td class="col-md-3 table-primary">No. Resit <span class="text-danger">*</span></td>
                  <td>
                    <input type="text" class="form-control" data-field="no" value="${r.no || ''}" placeholder="Contoh: R-2025-000123" required>
                  </td>
                </tr>
                <tr>
                  <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                  <td>
                    <input type="date" class="form-control" data-field="date" value="${r.date || ''}" required>
      </td>
                </tr>
                <tr>
                  <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                  <td>
                    <input type="file" class="form-control" data-field="file" accept=".jpg,.jpeg,.png,.pdf" ${r.fileName ? '' : ''} required>
                    <div class="form-text text-muted mt-1">
                      Format: JPG, JPEG, PNG, PDF. Maks 10MB. (Draf: fail tidak disimpan)
                    </div>
                    <small class="text-muted d-block mt-1">
                      Dipilih: <span data-field="fileName">${r.fileName || '-'}</span>
                    </small>
      </td>
                </tr>
                <tr>
                  <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                  <td>
                    <input type="number" class="form-control text-end" data-field="total" readonly required value="${toFixed2(sumItems(r.items))}">
                    <small class="text-muted">Jumlah dikira daripada senarai item.</small>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="rounded border p-2">
            <table class="table table-borderless align-middle mb-0">
              <thead class="table-primary">
                <tr>
                  <th style="width:60px;">Bil.</th>
                  <th>Item / Perihal</th>
                  <th style="width:200px;" class="text-end">Amaun (RM)</th>
                  <th style="width:120px;">Tindakan</th>
                </tr>
              </thead>
              <tbody data-field="tbody">
                ${r.items.map((it,i)=>`
                  <tr>
                    <td class="text-center">${i+1}</td>
                    <td>${(it.desc||'').toString().toUpperCase()}</td>
                    <td class="text-end">${toFixed2(it.amount)}</td>
                    <td class="text-center">
                      <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
                        <i class="fa fa-trash"></i>
        </button>
      </td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        </div>
      `;
      return card;
    }

    function renderAll(){
      container.innerHTML = '';
      receipts.forEach((r, idx) => container.appendChild(renderReceipt(r, idx)));
      updateGrandTotal();
      saveDraft();
    }

    function updateGrandTotal(){
      const g = receipts.reduce((s,r)=> s + sumItems(r.items), 0);
      grandTotal.value = toFixed2(g);
    }

    // -- Events --
    btnAddReceipt.addEventListener('click', () => {
      receipts.push({ id: uid(), no:'', date:'', fileName:'', items: [] });
      renderAll();
    });

    // Delegated events inside receipts container
    container.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn) return;

      const action = btn.dataset.action;
      const rid = btn.dataset.receipt;

      if (action === 'remove-receipt') {
        const idx = receipts.findIndex(x => x.id === rid);
        if (idx >= 0) receipts.splice(idx,1);
        renderAll();
      }

      if (action === 'add-item') {
        activeReceiptId = rid;
        // open modal + focus
        const bsModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        bsModal.show();
        setTimeout(()=>descInput.focus(), 120);
      }

      if (action === 'remove-item') {
        const index = Number(btn.dataset.index);
        const r = receipts.find(x => x.id === rid);
        if (!r || !Number.isInteger(index)) return;
        r.items.splice(index,1);

        // Update only this receipt's table+total for minimal DOM churn:
        const card = btn.closest('.card');
        const tbody = card.querySelector('tbody[data-field="tbody"]');
        tbody.innerHTML = r.items.map((it,i)=>`
          <tr>
            <td class="text-center">${i+1}</td>
            <td>${(it.desc||'').toString().toUpperCase()}</td>
            <td class="text-end">${toFixed2(it.amount)}</td>
            <td class="text-center">
              <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
                <i class="fa fa-trash"></i>
              </button>
            </td>
          </tr>
        `).join('');
        card.querySelector('input[data-field="total"]').value = toFixed2(sumItems(r.items));
        updateGrandTotal(); saveDraft();
      }
    });

    // Change handlers for inputs inside receipts
    container.addEventListener('input', (e) => {
      const el = e.target;
      const card = el.closest('.card');
      if (!card) return;
      const rid = card.dataset.receiptId;
      const r = receipts.find(x => x.id === rid);
      if (!r) return;

      const field = el.dataset.field;
      if (field === 'no')   r.no = el.value;
      if (field === 'date') r.date = el.value;
      saveDraft();
    });

    container.addEventListener('change', (e) => {
      const el = e.target;
      if (el.type !== 'file') return;
      const card = el.closest('.card');
      const rid = card?.dataset.receiptId;
      const r = receipts.find(x => x.id === rid);
      if (!r) return;

      const f = el.files && el.files[0];
      if (!f) { r.fileName=''; card.querySelector('[data-field="fileName"]').textContent='-'; saveDraft(); return; }

      // Simple validation (client-side)
      const okType = /pdf|png|jpg|jpeg/i.test(f.type) || /\.(pdf|png|jpe?g)$/i.test(f.name);
      const okSize = f.size <= (10*1024*1024);
      if (!okType || !okSize) {
        alert('Fail tidak sah. Hanya PDF/JPG/PNG dan maks 10MB.');
        el.value = ''; return;
      }
      r.fileName = f.name;
      card.querySelector('[data-field="fileName"]').textContent = f.name;
      saveDraft();
    });

    // Insert item (modal)
    insBtn.addEventListener('click', (e) => {
      const desc = (descInput.value||'').trim();
      const amt  = Number(amtInput.value);

      if (!desc) { e.preventDefault(); e.stopPropagation(); alert('Sila isi Item / Perihal.'); descInput.focus(); return; }
      if (!(amt >= 0)) { e.preventDefault(); e.stopPropagation(); alert('Sila isi amaun yang sah.'); amtInput.focus(); return; }

      const r = receipts.find(x => x.id === activeReceiptId);
      if (!r) return;

      r.items.push({ desc: desc.toUpperCase(), amount: toFixed2(amt) });

      // Update current receipt DOM quickly
      const card = container.querySelector(`.card[data-receipt-id="${r.id}"]`);
      const tbody = card.querySelector('tbody[data-field="tbody"]');
      const i = r.items.length - 1;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="text-center">${i+1}</td>
        <td>${r.items[i].desc}</td>
        <td class="text-end">${toFixed2(r.items[i].amount)}</td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
            <i class="fa fa-trash"></i>
          </button>
        </td>
      `;
      tbody.appendChild(tr);

      card.querySelector('input[data-field="total"]').value = toFixed2(sumItems(r.items));
      updateGrandTotal(); saveDraft();

      // Reset modal fields
      descInput.value=''; amtInput.value='';
    });

    // Form submit handler - serialize receipts to hidden inputs
    const form = wrap.closest('form');
    if (form) {
      form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate at least one receipt
        if (receipts.length === 0) {
          alert('Sila tambah sekurang-kurangnya satu resit.');
          return false;
        }

        // Validate all receipts have required data
        for (let i = 0; i < receipts.length; i++) {
          const r = receipts[i];
          if (!r.no || !r.date) {
            alert(`Resit #${i+1}: Sila lengkapkan No. Resit dan Tarikh.`);
            return false;
          }
          if (r.items.length === 0) {
            alert(`Resit #${i+1}: Sila tambah sekurang-kurangnya satu item.`);
            return false;
          }
        }

        // Get all file inputs
        const cards = container.querySelectorAll('.card');
        let allFilesValid = true;
        
        cards.forEach((card, index) => {
          const fileInput = card.querySelector('input[type="file"]');
          if (fileInput && (!fileInput.files || fileInput.files.length === 0)) {
            alert(`Resit #${index+1}: Sila lampirkan fail resit.`);
            allFilesValid = false;
          }
        });

        if (!allFilesValid) return false;

        // Create hidden inputs for receipts data
        const hiddenDiv = document.getElementById('hidden_receipts_data');
        hiddenDiv.innerHTML = '';

        receipts.forEach((r, rIndex) => {
          // Receipt metadata
          const noInput = document.createElement('input');
          noInput.type = 'hidden';
          noInput.name = `receipts[${rIndex}][no]`;
          noInput.value = r.no;
          hiddenDiv.appendChild(noInput);

          const dateInput = document.createElement('input');
          dateInput.type = 'hidden';
          dateInput.name = `receipts[${rIndex}][date]`;
          dateInput.value = r.date;
          hiddenDiv.appendChild(dateInput);

          const totalInput = document.createElement('input');
          totalInput.type = 'hidden';
          totalInput.name = `receipts[${rIndex}][total]`;
          totalInput.value = toFixed2(sumItems(r.items));
          hiddenDiv.appendChild(totalInput);

          // Receipt items
          r.items.forEach((item, iIndex) => {
            const descInput = document.createElement('input');
            descInput.type = 'hidden';
            descInput.name = `receipts[${rIndex}][items][${iIndex}][desc]`;
            descInput.value = item.desc;
            hiddenDiv.appendChild(descInput);

            const amtInput = document.createElement('input');
            amtInput.type = 'hidden';
            amtInput.name = `receipts[${rIndex}][items][${iIndex}][amount]`;
            amtInput.value = item.amount;
            hiddenDiv.appendChild(amtInput);
          });
        });

        // Now get file inputs and append to FormData for submission
        const formData = new FormData(form);
        
        // Add files with proper naming
        cards.forEach((card, index) => {
          const fileInput = card.querySelector('input[type="file"]');
          if (fileInput && fileInput.files && fileInput.files[0]) {
            formData.append(`receipts[${index}][file]`, fileInput.files[0]);
          }
        });

        // Submit via AJAX to handle files properly
        fetch(form.action, {
          method: 'POST',
          body: formData,
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => {
          // Check if response is a redirect (302)
          if (response.redirected) {
            // Clear draft on success
            sessionStorage.removeItem(SS_KEY);
            // Redirect to payment_receipt_no_list
            window.location.href = '{{ route("sampan-application.fad.payment_receipt_no.index") }}';
            return;
          }
          
          // If not redirected, try to parse JSON response
          return response.json().then(data => {
            return { ok: response.ok, status: response.status, data: data };
          });
        })
        .then(result => {
          if (!result) return; // Already redirected
          
          if (result.ok && result.data.success) {
            // Success response
            sessionStorage.removeItem(SS_KEY);
            showSuccessModal(result.data.message || 'Resit berjaya direkod!');
            // Redirect after 2 seconds
            setTimeout(() => {
              window.location.href = '{{ route("sampan-application.fad.payment_receipt_no.index") }}';
            }, 2000);
          } else {
            // Error response
            showErrorModal(result.data.message || result.data.error || 'Gagal menyimpan resit.');
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showErrorModal('Ralat semasa menghantar data. Sila cuba lagi.');
        });

        return false;
      });
    }

    // Helper functions for modals
    function showSuccessModal(message) {
      document.getElementById('successMessage').textContent = message;
      const modal = new bootstrap.Modal(document.getElementById('successModal'));
      modal.show();
    }

    function showErrorModal(message) {
      document.getElementById('errorMessage').textContent = message;
      const modal = new bootstrap.Modal(document.getElementById('errorModal'));
      modal.show();
    }

    // Init
    loadDraft();
    if (receipts.length === 0) receipts.push({ id: uid(), no:'', date:'', fileName:'', items: [] });
    renderAll();
  })();
</script>
@endpush
