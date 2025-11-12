<!-- ========== TINDAKAN: REKOD RESIT (MULTI) ========== -->
<div id="receiptSection" class="tab-pane-content">


    <div class="card-header mb-3 pl-0 d-flex align-items-end">
  <div> <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
      <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item (draf).</small></div>
  <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">Tambah Resit</button> <!-- ms-auto -->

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
          <select id="rcp_item_desc" class="form-select">
            <option value="">- Sila Pilih -</option>
            @foreach(($paymentItems ?? []) as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-0">
          <label class="form-label fw-bold mb-1">Amaun (RM) <span class="text-danger">*</span></label>
          <input type="number" id="rcp_item_amt" class="form-control" min="0" step="0.01" placeholder="0.00">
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

<script>
(function(){
  const wrap = document.getElementById('receiptSection');
  if (!wrap) return;

  const SS_KEY = 'draft:receipts:v2';
  const container = document.getElementById('rcp_receipts_wrap');
  const btnAddReceipt = document.getElementById('btnAddReceipt');
  const modalEl = document.getElementById('rcp_modal');
  const itemSelect = document.getElementById('rcp_item_desc');
  const $ = window.jQuery;
  const hasSelect2 = !!($ && typeof $.fn.select2 === 'function');
  let $itemSelect = null;
  if (itemSelect && hasSelect2) {
    $itemSelect = $(itemSelect).select2({
      dropdownParent: $('#rcp_modal'),
      width: '100%'
    });
  }
  const amtInput  = document.getElementById('rcp_item_amt');
  const insBtn    = document.getElementById('rcp_btn_insert');
  const grandTotal = document.getElementById('grand_total');

  const availableItems = @json($paymentItems ?? []);
  const oldItemValues = @json(old('item_id', []));
  const oldItemAmounts = @json(old('amount', []));
  const oldReceiptNo = @json(old('paymentReceiptNo', ''));
  const oldReceiptDate = @json(old('receipt_date', ''));

  let receipts = [];
  let activeReceiptId = null;

  const toFixed2 = n => (Math.round((Number(n)||0)*100)/100).toFixed(2);
  const uid = () => 'r' + Math.random().toString(36).slice(2,9);
  const getItemLabel = (value) => {
    if (value === null || typeof value === 'undefined') return '';
    return availableItems[value] ?? availableItems[String(value)] ?? value;
  };

  function saveDraft(){
    const draft = receipts.map(r => ({
      id: r.id,
      no: r.no || '',
      date: r.date || '',
      fileName: r.fileName || '',
      items: (r.items || []).map(it => ({
        value: it.value || '',
        label: it.label || getItemLabel(it.value || ''),
        amount: toFixed2(it.amount || 0)
      })),
    }));
    sessionStorage.setItem(SS_KEY, JSON.stringify(draft));
  }

  function loadDraft(){
    try {
      const raw = sessionStorage.getItem(SS_KEY);
      if (!raw) return;
      const d = JSON.parse(raw);
      if (!Array.isArray(d)) return;
      receipts = d.map(x => ({
        id: x.id || uid(),
        no: x.no || '',
        date: x.date || '',
        fileName: x.fileName || '',
        items: Array.isArray(x.items)
          ? x.items.map(it => ({
              value: it.value || it.label || '',
              label: it.label || getItemLabel(it.value || it.label || ''),
              amount: toFixed2(it.amount || 0),
            }))
          : [],
      }));
    } catch (e) {}
  }

  function sumItems(items){
    return (items || []).reduce((s, it) => s + (Number(it.amount) || 0), 0);
  }

  function refreshItemsTable(card, receipt){
    const tbody = card.querySelector('tbody[data-field="tbody"]');
    tbody.innerHTML = '';

    receipt.items.forEach((it, index) => {
      const tr = document.createElement('tr');

      const bilTd = document.createElement('td');
      bilTd.className = 'text-center';
      bilTd.textContent = index + 1;
      tr.appendChild(bilTd);

      const descTd = document.createElement('td');
      descTd.textContent = (it.label || '').toString().toUpperCase();
      const hiddenItem = document.createElement('input');
      hiddenItem.type = 'hidden';
      hiddenItem.name = 'item_id[]';
      hiddenItem.value = it.value || it.label || '';
      descTd.appendChild(hiddenItem);
      tr.appendChild(descTd);

      const amtTd = document.createElement('td');
      amtTd.className = 'text-end';
      const amountVal = toFixed2(it.amount || 0);
      amtTd.textContent = amountVal;
      const hiddenAmt = document.createElement('input');
      hiddenAmt.type = 'hidden';
      hiddenAmt.name = 'amount[]';
      hiddenAmt.value = amountVal;
      amtTd.appendChild(hiddenAmt);
      tr.appendChild(amtTd);

      const actionTd = document.createElement('td');
      actionTd.className = 'text-center';
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'btn btn-outline-danger btn-sm';
      btn.dataset.action = 'remove-item';
      btn.dataset.receipt = receipt.id;
      btn.dataset.index = index;
      btn.innerHTML = '<i class="fa fa-trash"></i>';
      actionTd.appendChild(btn);
      tr.appendChild(actionTd);

      tbody.appendChild(tr);
    });

    const totalInput = card.querySelector('input[data-field="total"]');
    if (totalInput) {
      totalInput.value = toFixed2(sumItems(receipt.items));
    }
  }

  function renderReceipt(receipt, index){
    const card = document.createElement('div');
    card.className = 'card mb-3';
    card.dataset.receiptId = receipt.id;

    const isPrimary = index === 0;

    card.innerHTML = `
      <div class="card-header d-flex align-items-center">
        <div><strong>Resit #${index + 1}</strong></div>
        <div class="d-flex gap-2 ms-auto">
          <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-item" data-receipt="${receipt.id}">
            <i class="fa fa-plus me-1"></i> Item
          </button>
          <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-receipt" data-receipt="${receipt.id}">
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
                  <input type="text" class="form-control" data-field="no" ${isPrimary ? 'name="paymentReceiptNo" id="paymentReceiptNo"' : ''} placeholder="Contoh: R-2025-000123" required>
                </td>
              </tr>
              <tr>
                <td class="table-primary">Tarikh Resit</td>
                <td>
                  <input type="date" class="form-control" data-field="date" ${isPrimary ? 'name="receipt_date" id="receiptDate"' : ''}>
                </td>
              </tr>
              <tr>
                <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                <td>
                  <input type="file" class="form-control" data-field="file" ${isPrimary ? 'name="paymentReceipt" id="paymentReceipt"' : ''} accept=".jpg,.jpeg,.png,.pdf" required>
                  <div class="form-text text-muted mt-1">
                    Format: JPG, JPEG, PNG, PDF. Maks 10MB. (Draf: fail tidak disimpan)
                  </div>
                  <small class="text-muted d-block mt-1">
                    Dipilih: <span data-field="fileName">${receipt.fileName || '-'}</span>
                  </small>
                </td>
              </tr>
              <tr>
                <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                <td>
                  <input type="number" class="form-control text-end" data-field="total" readonly required>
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
            <tbody data-field="tbody"></tbody>
          </table>
        </div>
      </div>
    `;

    const noInput = card.querySelector('input[data-field="no"]');
    if (noInput) {
      noInput.value = receipt.no || '';
    }

    const dateInput = card.querySelector('input[data-field="date"]');
    if (dateInput) {
      dateInput.value = receipt.date || '';
    }

    refreshItemsTable(card, receipt);

    return card;
  }

  function renderAll(){
    container.innerHTML = '';
    receipts.forEach((receipt, idx) => {
      container.appendChild(renderReceipt(receipt, idx));
    });
    updateGrandTotal();
    updateAddReceiptState();
    saveDraft();
  }

  function updateGrandTotal(){
    const total = receipts.reduce((sum, receipt) => sum + sumItems(receipt.items), 0);
    grandTotal.value = toFixed2(total);
  }

  function updateAddReceiptState(){
    if (!btnAddReceipt) return;
    btnAddReceipt.removeAttribute('disabled');
  }

  function initialiseDefaultReceipt(){
    const defaultReceipt = {
      id: uid(),
      no: typeof oldReceiptNo === 'string' ? oldReceiptNo : '',
      date: typeof oldReceiptDate === 'string' ? oldReceiptDate : '',
      fileName: '',
      items: [],
    };

    if (Array.isArray(oldItemValues) && oldItemValues.length) {
      defaultReceipt.items = oldItemValues.map((value, index) => ({
        value: value,
        label: getItemLabel(value),
        amount: toFixed2((oldItemAmounts || [])[index] || 0),
      }));
    }

    receipts.push(defaultReceipt);
  }

  // -- Events --
  if (btnAddReceipt) {
    btnAddReceipt.addEventListener('click', () => {
      receipts.push({ id: uid(), no: '', date: '', fileName: '', items: [] });
      renderAll();

      const lastCard = container.lastElementChild;
      if (lastCard) {
        lastCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  }

  container.addEventListener('click', (event) => {
    const btn = event.target.closest('button');
    if (!btn) return;

    const action = btn.dataset.action;
    const receiptId = btn.dataset.receipt;

    if (action === 'remove-receipt') {
      if (receipts.length <= 1) {
        alert('Sekurang-kurangnya satu resit diperlukan.');
        return;
      }

      const idx = receipts.findIndex(r => r.id === receiptId);
      if (idx >= 0) {
        receipts.splice(idx, 1);
        renderAll();
      }
      return;
    }

    if (action === 'add-item') {
      activeReceiptId = receiptId;
      const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
      modalInstance.show();
      if ($itemSelect) {
        setTimeout(() => $itemSelect.select2('open'), 120);
      } else if (itemSelect) {
        setTimeout(() => itemSelect.focus(), 120);
      }
      return;
    }

    if (action === 'remove-item') {
      const index = Number(btn.dataset.index);
      const receipt = receipts.find(r => r.id === receiptId);
      if (!receipt || !Number.isInteger(index)) return;

      receipt.items.splice(index, 1);

      const card = btn.closest('.card');
      if (card) {
        refreshItemsTable(card, receipt);
      }

      updateGrandTotal();
      saveDraft();
    }
  });

  container.addEventListener('input', (event) => {
    const element = event.target;
    const card = element.closest('.card');
    if (!card) return;

    const receiptId = card.dataset.receiptId;
    const receipt = receipts.find(r => r.id === receiptId);
    if (!receipt) return;

    const field = element.dataset.field;
    if (field === 'no') {
      receipt.no = element.value;
    }
    if (field === 'date') {
      receipt.date = element.value;
    }

    saveDraft();
  });

  container.addEventListener('change', (event) => {
    const element = event.target;
    if (element.type !== 'file') return;

    const card = element.closest('.card');
    const receiptId = card?.dataset.receiptId;
    const receipt = receipts.find(r => r.id === receiptId);
    if (!receipt) return;

    const file = element.files && element.files[0];
    if (!file) {
      receipt.fileName = '';
      const nameHolder = card.querySelector('[data-field="fileName"]');
      if (nameHolder) nameHolder.textContent = '-';
      saveDraft();
      return;
    }

    const validType = /pdf|png|jpg|jpeg/i.test(file.type) || /\.(pdf|png|jpe?g)$/i.test(file.name);
    const validSize = file.size <= (10 * 1024 * 1024);

    if (!validType || !validSize) {
      alert('Fail tidak sah. Hanya PDF/JPG/PNG dan maks 10MB.');
      element.value = '';
      return;
    }

    receipt.fileName = file.name;
    const nameHolder = card.querySelector('[data-field="fileName"]');
    if (nameHolder) {
      nameHolder.textContent = file.name;
    }
    saveDraft();
  });

  if (insBtn) {
    insBtn.addEventListener('click', (event) => {
      const receipt = receipts.find(r => r.id === activeReceiptId);
      if (!receipt) return;

      const selectedValue = itemSelect ? itemSelect.value : '';
      const selectedLabel = itemSelect ? (itemSelect.options[itemSelect.selectedIndex]?.text || '') : '';
      const amountRaw = amtInput ? amtInput.value.trim() : '';
      const amountVal = Number(amountRaw);

      if (!selectedValue) {
        event.preventDefault();
        event.stopPropagation();
        alert('Sila pilih Item Bayaran.');
        if (itemSelect) itemSelect.focus();
        return;
      }

      if (!amountRaw || Number.isNaN(amountVal) || amountVal < 0) {
        event.preventDefault();
        event.stopPropagation();
        alert('Sila isi amaun yang sah.');
        amtInput.focus();
        return;
      }

      receipt.items.push({
        value: selectedValue,
        label: selectedLabel,
        amount: toFixed2(amountVal),
      });

      const card = container.querySelector(`.card[data-receipt-id="${receipt.id}"]`);
      if (card) {
        refreshItemsTable(card, receipt);
      }

      updateGrandTotal();
      saveDraft();

      if ($itemSelect) {
        $itemSelect.val(null).trigger('change');
      } else if (itemSelect) {
        itemSelect.value = '';
      }
      amtInput.value = '';
    });
  }

  loadDraft();
  if (receipts.length === 0) {
    initialiseDefaultReceipt();
  }

  renderAll();
})();
</script>
