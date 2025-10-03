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

  // Init
  loadDraft();
  if (receipts.length === 0) receipts.push({ id: uid(), no:'', date:'', fileName:'', items: [] });
  renderAll();
})();
</script>
