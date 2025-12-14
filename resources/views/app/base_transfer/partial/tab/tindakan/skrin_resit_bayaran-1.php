<!-- ========== TINDAKAN: REKOD RESIT (OLD DESIGN, NO FORM) ========== -->
<div id="receiptSection" class="tab-pane-content">
  <div class="card-header mb-3 pl-0">
    <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
    <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item (draf, belum simpan ke pelayan).</small>
  </div>

  <!-- BUTIRAN RESIT -->
  <h6 class="fw-bold mb-1">Butiran Resit</h6>
  <hr class="mt-0">
  <div class="rounded border p-2 mb-3">
    <table class="table table-borderless mb-0">
      <tbody>
        <tr>
          <td class="col-md-4 table-primary">No. Resit <span class="text-danger">*</span></td>
          <td>
            <input type="text" id="rcp_no" class="form-control" placeholder="Contoh: R-2025-000123" required>
          </td>
        </tr>
        <tr>
          <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
          <td>
            <input type="date" id="rcp_date" class="form-control" required>
          </td>
        </tr>
        <tr>
          <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
          <td>
            <input type="file" id="rcp_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            <div class="form-text text-muted mt-1">
              Format dibenarkan: JPG, JPEG, PNG atau PDF. Saiz maksimum: 10MB.
            </div>
            <small class="text-muted d-block mt-1">
              Nota: Fail tidak disimpan ke pelayan dalam mod draf dan tidak dipulihkan selepas refresh.
            </small>
          </td>
        </tr>
        <tr>
          <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
          <td>
            <input type="number" id="rcp_total" class="form-control" min="0" step="0.01" placeholder="0.00" readonly required>
            <small class="text-muted">Jumlah dikira daripada senarai item di bawah.</small>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- SENARAI ITEM -->
  <div class="d-flex align-items-center justify-content-between">
    <h6 class="fw-bold mb-1">Senarai Item</h6>
    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#rcp_modal">
      <i class="fa fa-plus me-1"></i> Tambah Item
    </button>
  </div>
  <small class="text-muted">Tambah setiap item resit bersama amaun (RM). Anda boleh padam item jika tersalah.</small>
  <hr class="mt-0">

  <div class="rounded border p-2 mb-3">

      <table class="table table-borderless align-middle mb-0" id="rcp_table">
        <thead class="table-primary">
          <tr>
            <th style="width:60px;">Bil.</th>
            <th>Item / Perihal</th>
            <th style="width:200px;">Amaun (RM)</th>
            <th style="width:120px;">Tindakan</th>
          </tr>
        </thead>
        <tbody id="rcp_tbody">
          <!-- Baris item akan muncul di sini -->
        </tbody>
      </table>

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
        <!-- Auto-close modal on click; stays open if we block it on validation fail -->
        <button type="button" class="btn btn-primary" id="rcp_btn_insert" data-bs-dismiss="modal">
          <i class="fa fa-check me-1"></i> Masukkan
        </button>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  // ---- Scoped untuk seksyen ini sahaja ----
  const wrap       = document.getElementById('receiptSection');
  if (!wrap) return;

  const SS_KEY     = 'draft:receipt';
  const noInput    = wrap.querySelector('#rcp_no');
  const dateInput  = wrap.querySelector('#rcp_date');
  const totalInput = wrap.querySelector('#rcp_total');

  const tbody      = wrap.querySelector('#rcp_tbody');
  const modalEl    = document.getElementById('rcp_modal');
  const descInput  = document.getElementById('rcp_item_desc');
  const amtInput   = document.getElementById('rcp_item_amt');
  const insBtn     = document.getElementById('rcp_btn_insert');

  let items = [];

  const toFixed2 = n => (Math.round((Number(n)||0)*100)/100).toFixed(2);

  function saveDraft(){
    const draft = {
      no:   noInput?.value || '',
      date: dateInput?.value || '',
      items
    };
    sessionStorage.setItem(SS_KEY, JSON.stringify(draft));
  }

  function loadDraft(){
    try{
      const raw = sessionStorage.getItem(SS_KEY);
      if (!raw) return;
      const d = JSON.parse(raw);
      if (noInput)   noInput.value   = d.no   || '';
      if (dateInput) dateInput.value = d.date || '';
      items = Array.isArray(d.items) ? d.items : [];
    }catch(e){}
  }

  function render(){
    tbody.innerHTML = '';
    items.forEach((it, i) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="text-center">${i+1}</td>
        <td>${(it.desc||'').toString().toUpperCase()}</td>
        <td>${toFixed2(it.amount)}</td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm" data-index="${i}" data-action="remove">
            <i class="fa fa-trash"></i>
          </button>
        </td>
      `;
      tbody.appendChild(tr);
    });
    const sum = items.reduce((s,it) => s + (Number(it.amount)||0), 0);
    if (totalInput) totalInput.value = toFixed2(sum);
    saveDraft();
  }

  // Insert item — modal auto-close via data-bs-dismiss (ditahan jika validasi gagal)
  insBtn?.addEventListener('click', (e) => {
    const desc = (descInput.value||'').trim();
    const amt  = Number(amtInput.value);

    if (!desc) {
      e.preventDefault(); e.stopPropagation();
      alert('Sila isi Item / Perihal.');
      descInput.focus();
      return;
    }
    if (!(amt >= 0)) {
      e.preventDefault(); e.stopPropagation();
      alert('Sila isi amaun yang sah.');
      amtInput.focus();
      return;
    }

    items.push({ desc: desc.toUpperCase(), amount: toFixed2(amt) });
    render();

    // Kosongkan field (modal akan tutup sendiri)
    descInput.value = '';
    amtInput.value  = '';
  });

  // Padam item
  tbody.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-action="remove"]');
    if (!btn) return;
    const idx = Number(btn.dataset.index);
    if (!Number.isInteger(idx)) return;
    items.splice(idx, 1);
    render();
  });

  // Draf: simpan nombor & tarikh bila berubah
  noInput?.addEventListener('input', saveDraft);
  dateInput?.addEventListener('change', saveDraft);

  // Autofokus bila modal dibuka
  modalEl?.addEventListener('shown.bs.modal', () => { descInput?.focus(); });

  // Init
  loadDraft();
  render();
})();
</script>
