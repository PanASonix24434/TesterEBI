<input type="hidden" name="current_tab" value="RESIT BAYARAN ATF">

<div id="receiptSection" class="tab-pane-content">
    <div class="card-header d-flex align-items-end mb-3 pl-0">
        <div>
            <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
            <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item.</small>
        </div>
        <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">Tambah Resit</button>
    </div>

    <div id="rcp_receipts_wrap"></div>

    <hr class="my-3">
    <div class="d-flex justify-content-end">
        <div class="text-end">
            <div class="fw-bold">Jumlah Semua Resit (RM)</div>
            <input type="text" id="grand_total" name="grand_total" class="form-control text-end" readonly value="0.00">
        </div>
    </div>
</div>

<br>
<div class="card-header mb-3 ps-0">
    <h5 class="fw-bold mb-0">Butiran RFMO & Tarikh Penyerahan Sijil ATF</h5>
    <small class="text-muted">
        Rekod nombor pendaftaran RFMO dan tarikh serahan sijil.
    </small>
</div>

<div class="row g-3 mb-3">
    <!-- No. Pendaftaran RFMO -->
    <div class="col-md-6">
        <label for="rfmo_registration_no" class="form-label fw-bold">
            No. Pendaftaran RFMO <small class="text-muted">(jika ada)</small>
        </label>
        <input type="text" id="rfmo_registration_no" name="rfmo_registration_no" class="form-control"
            placeholder="Masukkan nombor pendaftaran RFMO" value="{{ old('rfmo_registration_no', $application->rfmo_registration_no ?? '') }}"
              >
    </div>

    <!-- Tarikh Serahan Sijil ATF -->
    <div class="col-md-6">
        <label for="certificate_submission_date" class="form-label fw-bold">
            Tarikh Serahan Sijil ATF <span class="text-danger">*</span>
        </label>
        <input type="date" id="certificate_submission_date" name="certificate_submission_date" class="form-control"
            placeholder="Pilih tarikh serahan" value="{{ old('certificate_submission_date', $application->certificate_submission_date ?? '') }}"
            required>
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
                    <label class="form-label fw-bold mb-1">Item / Perihal</label>
                    <input type="text" id="rcp_item_desc" class="form-control" placeholder="Contoh: ENJIN 4 STROKE MODEL F115">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold mb-1">Amaun (RM)</label>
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
    (function() {
        const container = document.getElementById('rcp_receipts_wrap');
        const btnAdd = document.getElementById('btnAddReceipt');
        const modalEl = document.getElementById('rcp_modal');
        const descInput = document.getElementById('rcp_item_desc');
        const amtInput = document.getElementById('rcp_item_amt');
        const insBtn = document.getElementById('rcp_btn_insert');
        const grandTotal = document.getElementById('grand_total');

        let receipts = []; // [{id, no, date, fileName, items:[{desc, amount}]}]
        let activeReceiptId = null;

        const toFixed2 = n => (Math.round((Number(n) || 0) * 100) / 100).toFixed(2);
        const uid = () => 'r' + Math.random().toString(36).slice(2, 9);
        const sumItems = items => items.reduce((s, it) => s + (Number(it.amount) || 0), 0);

        // Build one receipt card (used only when creating a new receipt)
        function buildReceiptCard(r, index) {
            const card = document.createElement('div');
            card.className = 'card mb-3';
            card.dataset.receiptId = r.id;

            card.innerHTML = `
      <div class="card-header d-flex align-items-center">
        <div><strong>Resit #<span data-field="idx">${index+1}</span></strong></div>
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
                  <input type="text" class="form-control" data-field="no" name="receipts[${index}][no]" value="${r.no || ''}" placeholder="Contoh: R-2025-000123" required>
                </td>
              </tr>
              <tr>
                <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                <td>
                  <input type="date" class="form-control" data-field="date" name="receipts[${index}][date]" value="${r.date || ''}" required>
                </td>
              </tr>
              <tr>
                <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                <td>
                  <input type="file" class="form-control" data-field="file" name="receipts[${index}][file]" accept=".jpg,.jpeg,.png,.pdf" required>
                  <div class="form-text text-muted mt-1">Format: JPG, JPEG, PNG, PDF. Maks 10MB.</div>
                 </td>
              </tr>
              <tr>
                <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                <td>
                  <input type="number" class="form-control text-end" data-field="total" name="receipts[${index}][total]" readonly required value="${toFixed2(sumItems(r.items))}">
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
            refreshReceiptTable(r, card, index);
            return card;
        }

        // Refresh only the items table + total for a specific card
        function refreshReceiptTable(r, card, receiptIndex) {
            const tbody = card.querySelector('tbody[data-field="tbody"]');
            tbody.innerHTML = r.items.map((it, i) => `
      <tr>
        <td class="text-center">${i+1}</td>
        <td>
          ${(it.desc||'').toString().toUpperCase()}
          <input type="hidden" name="receipts[${receiptIndex}][items][${i}][desc]" value="${(it.desc||'').toString().toUpperCase()}">
        </td>
        <td class="text-end">
          ${toFixed2(it.amount)}
          <input type="hidden" name="receipts[${receiptIndex}][items][${i}][amount]" value="${toFixed2(it.amount)}">
        </td>
        <td class="text-center">
          <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
            <i class="fa fa-trash"></i>
          </button>
        </td>
      </tr>
    `).join('');
            card.querySelector('input[data-field="total"]').value = toFixed2(sumItems(r.items));
        }

        // Update the global grand total
        function updateGrandTotal() {
            const g = receipts.reduce((s, r) => s + sumItems(r.items), 0);
            grandTotal.value = toFixed2(g);
        }

        // Reindex names WITHOUT replacing inputs (preserves chosen file)
        function reindexNames() {
            const cards = [...container.querySelectorAll('.card')];
            cards.forEach((card, newIdx) => {
                card.querySelector('[data-field="idx"]').textContent = String(newIdx + 1);

                // Update header inputs' name attributes
                const noEl = card.querySelector('input[data-field="no"]');
                const dateEl = card.querySelector('input[data-field="date"]');
                const fileEl = card.querySelector('input[data-field="file"]');
                const totalEl = card.querySelector('input[data-field="total"]');

                if (noEl) noEl.name = `receipts[${newIdx}][no]`;
                if (dateEl) dateEl.name = `receipts[${newIdx}][date]`;
                if (fileEl) fileEl.name = `receipts[${newIdx}][file]`;
                if (totalEl) totalEl.name = `receipts[${newIdx}][total]`;

                // Rebuild tbody rows' hidden input names for this receipt
                const rid = card.dataset.receiptId;
                const r = receipts.find(x => x.id === rid);
                if (r) refreshReceiptTable(r, card, newIdx);
            });
            updateGrandTotal();
        }

        // --- Events ---
        btnAdd.addEventListener('click', () => {
            const r = {
                id: uid(),
                no: '',
                date: '',
                fileName: '',
                items: []
            };
            receipts.push(r);
            const card = buildReceiptCard(r, receipts.length - 1);
            container.appendChild(card);
            updateGrandTotal();
        });

        container.addEventListener('click', (e) => {
            const btn = e.target.closest('button');
            if (!btn) return;

            const action = btn.dataset.action;
            const rid = btn.dataset.receipt;

            if (action === 'remove-receipt') {
                const idx = receipts.findIndex(x => x.id === rid);
                if (idx >= 0) {
                    receipts.splice(idx, 1);
                    const card = container.querySelector(`.card[data-receipt-id="${rid}"]`);
                    if (card) card.remove();
                    reindexNames(); // keep file inputs intact on remaining cards
                }
            }

            if (action === 'add-item') {
                activeReceiptId = rid;
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
                setTimeout(() => descInput.focus(), 120);
            }

            if (action === 'remove-item') {
                const index = Number(btn.dataset.index);
                const r = receipts.find(x => x.id === rid);
                if (!r || !Number.isInteger(index)) return;

                r.items.splice(index, 1);

                // Partial update for this card only
                const card = btn.closest('.card');
                const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
                refreshReceiptTable(r, card, receiptIndex);
                updateGrandTotal();
            }
        });

        // Keep state in JS (no storage) and do not re-render file inputs
        container.addEventListener('input', (e) => {
            const el = e.target;
            const card = el.closest('.card');
            if (!card) return;
            const rid = card.dataset.receiptId;
            const r = receipts.find(x => x.id === rid);
            if (!r) return;

            const field = el.dataset.field;
            if (field === 'no') r.no = el.value;
            if (field === 'date') r.date = el.value;
        });

        container.addEventListener('change', (e) => {
            const el = e.target;
            if (el.type !== 'file') return;
            const card = el.closest('.card');
            const rid = card?.dataset.receiptId;
            const r = receipts.find(x => x.id === rid);
            if (!r) return;

            const f = el.files && el.files[0];
            if (!f) {
                r.fileName = '';
                card.querySelector('[data-field="fileName"]').textContent = '-';
                return;
            }

            const okType = /pdf|png|jpg|jpeg/i.test(f.type) || /\.(pdf|png|jpe?g)$/i.test(f.name);
            const okSize = f.size <= (10 * 1024 * 1024);
            if (!okType || !okSize) {
                alert('Fail tidak sah. Hanya PDF/JPG/PNG dan maks 10MB.');
                el.value = '';
                return;
            }
            r.fileName = f.name;
            card.querySelector('[data-field="fileName"]').textContent = f.name;
        });

        // Modal "Masukkan" — allow blanks (no required or blocking)
        insBtn.addEventListener('click', () => {
            const desc = (descInput.value || '').trim();
            const amtRaw = amtInput.value;
            const amt = amtRaw === '' ? 0 : Number(amtRaw);

            const r = receipts.find(x => x.id === activeReceiptId);
            if (!r) return;

            // If both empty, do nothing (quietly)
            if (!desc && (amtRaw === '')) return;

            r.items.push({
                desc: desc.toUpperCase(),
                amount: toFixed2(amt)
            });

            // Partial update for the active card only
            const card = container.querySelector(`.card[data-receipt-id="${r.id}"]`);
            const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
            refreshReceiptTable(r, card, receiptIndex);
            updateGrandTotal();

            // Reset modal fields
            descInput.value = '';
            amtInput.value = '';
        });

        // Init with one blank receipt
        const first = {
            id: uid(),
            no: '',
            date: '',
            fileName: '',
            items: []
        };
        receipts.push(first);
        container.appendChild(buildReceiptCard(first, 0));
        updateGrandTotal();
    })();
</script>
