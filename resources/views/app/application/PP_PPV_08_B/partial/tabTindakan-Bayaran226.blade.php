<!-- ========== TINDAKAN: REKOD RESIT (OLD DESIGN, NO FORM) ========== -->
<div id="receiptSection" class="tab-pane-content">
  <div class="card-header mb-3 pl-0">
        <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
        <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item (draf, belum simpan ke pelayan).</small>
    </div>

      @php($receiptItemsValue = isset($receiptItemsOld) ? $receiptItemsOld : '[]')
    <input type="hidden" name="receipt_items" id="payment_receipt_items" value="{{ $receiptItemsValue }}">

    <h6 class="fw-bold mb-1">Butiran Resit</h6>
    <hr class="mt-0">
    <div class="rounded border p-2 mb-3">
        <table class="table table-borderless mb-0">
            <tbody>
                <tr>
                    <td class="col-md-4 table-primary">No. Resit <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" id="payment_receipt_number" name="receipt_number" class="form-control" placeholder="Contoh: R-2025-000123" value="{{ old('receipt_number') }}" required>
                        @error('receipt_number')<div class="text-danger small">{{ $message }}</div>@enderror
                    </td>
                </tr>
                <tr>
                    <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                    <td>
                        <input type="date" id="payment_receipt_date" name="receipt_date" class="form-control" value="{{ old('receipt_date') }}" required>
                        @error('receipt_date')<div class="text-danger small">{{ $message }}</div>@enderror
                    </td>
                </tr>
                <tr>
                    <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                    <td>
                        <input type="file" id="payment_receipt_attachment" name="receipt_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                        <div class="form-text text-muted mt-1">Format dibenarkan: JPG, JPEG, PNG atau PDF. Saiz maksimum: 10MB.</div>
                        <small class="text-muted d-block mt-1">Nota: Fail tidak disimpan ke pelayan dalam mod draf dan tidak dipulihkan selepas refresh.</small>
                        @error('receipt_file')<div class="text-danger small">{{ $message }}</div>@enderror
                    </td>
                </tr>
                <tr>
                    <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                    <td>
                        <input type="number" id="payment_receipt_total_amount" name="receipt_total_amount" class="form-control" min="0" step="0.01" placeholder="0.00" value="{{ old('receipt_total_amount', '0.00') }}" readonly required>
                        <small class="text-muted">Jumlah dikira daripada senarai item di bawah.</small>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>


  <div class="d-flex align-items-center justify-content-between">
        <h6 class="fw-bold mb-1">Senarai Item</h6>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#payment_receipt_modal">
            <i class="fa fa-plus me-1"></i> Tambah Item
        </button>
    </div>
    <small class="text-muted">Tambah setiap item resit bersama amaun (RM). Anda boleh padam item jika tersalah.</small>
    <hr class="mt-0">

    <div class="rounded border p-2 mb-3">
        <table class="table table-borderless align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th style="width:60px;">Bil.</th>
                    <th>Item / Perihal</th>
                    <th style="width:200px;">Amaun (RM)</th>
                    <th style="width:120px;">Tindakan</th>
                </tr>
            </thead>
            <tbody id="payment_receipt_items_table_body"></tbody>
        </table>
    </div>
    @error('receipt_items')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

<!-- MODAL: Tambah Item -->
<div class="modal fade" id="payment_receipt_modal" tabindex="-1" aria-labelledby="payment_receipt_modal_label" aria-hidden="true">
  <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="payment_receipt_modal_label">Tambah Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold mb-1">Item / Perihal <span class="text-danger">*</span></label>
                    <input type="text" id="payment_receipt_item_description" class="form-control" placeholder="Contoh: ENJIN 4 STROKE MODEL F115">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold mb-1">Amaun (RM) <span class="text-danger">*</span></label>
                    <input type="number" id="payment_receipt_item_amount" class="form-control" min="0" step="0.01" placeholder="0.00">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="payment_receipt_insert_button" data-bs-dismiss="modal">
                    <i class="fa fa-check me-1"></i> Masukkan
                </button>
            </div>
        </div>
      
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
        const wrap = document.getElementById('receiptSection');
        if (!wrap) return;

        const elements = {
            form: document.getElementById('resitBayaranForm'),
            number: wrap.querySelector('#payment_receipt_number'),
            date: wrap.querySelector('#payment_receipt_date'),
            total: wrap.querySelector('#payment_receipt_total_amount'),
            hidden: wrap.querySelector('#payment_receipt_items'),
            tableBody: wrap.querySelector('#payment_receipt_items_table_body'),
            modal: document.getElementById('payment_receipt_modal'),
            desc: document.getElementById('payment_receipt_item_description'),
            amount: document.getElementById('payment_receipt_item_amount'),
            insertBtn: document.getElementById('payment_receipt_insert_button'),
        };

        if (!elements.tableBody || !elements.desc || !elements.amount) return;

        const applicationId = document.querySelector('input[name="ppv04b_id"]')?.value;
        const storageKey = `draft:ppv04b_payment_receipt${applicationId ? `:${applicationId}` : ''}`;
        const toFixed = (value) => (Math.round((Number(value) || 0) * 100) / 100).toFixed(2);
        const parseItems = (value) => {
            try {
                const parsed = JSON.parse(value || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch (error) {
                return [];
            }
        };
        const normalize = (item) => ({
            description: String(item?.description ?? item?.desc ?? '').trim().toUpperCase(),
            amount: toFixed(item?.amount ?? 0),
        });

        let items = parseItems(elements.hidden?.value).map(normalize);

        const saveDraft = () => {
            const payload = {
                number: elements.number?.value || '',
                date: elements.date?.value || '',
                items,
            };
            try {
                sessionStorage.setItem(storageKey, JSON.stringify(payload));
            } catch (error) {
                // ignore storage issues
            }
        };

        const render = () => {
            if (!elements.tableBody) return;
            elements.tableBody.innerHTML = items.map((item, index) => `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${item.description}</td>
                    <td>${toFixed(item.amount)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-outline-danger btn-sm" data-index="${index}" data-action="remove">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `).join('');

            const total = items.reduce((sum, item) => sum + (Number(item.amount) || 0), 0);
            if (elements.total) elements.total.value = toFixed(total);
            if (elements.hidden) elements.hidden.value = JSON.stringify(items);
            saveDraft();
        };

        const loadDraft = () => {
            try {
                const stored = sessionStorage.getItem(storageKey);
                if (!stored) return;
                const draft = JSON.parse(stored);
                if (elements.number && !elements.number.value) elements.number.value = draft.number || '';
                if (elements.date && !elements.date.value) elements.date.value = draft.date || '';
                if (!items.length && Array.isArray(draft.items)) items = draft.items.map(normalize);
            } catch (error) {
                // ignore
            }
        };

        const resetModal = () => {
            if (elements.desc) elements.desc.value = '';
            if (elements.amount) elements.amount.value = '';
        };

        elements.insertBtn?.addEventListener('click', (event) => {
            const description = (elements.desc?.value || '').trim();
            const amount = Number(elements.amount?.value);

            if (!description) {
                event.preventDefault();
                alert('Sila isi Item / Perihal.');
                elements.desc?.focus();
                return;
            }
            if (!(amount >= 0)) {
                event.preventDefault();
                alert('Sila isi amaun yang sah.');
                elements.amount?.focus();
                return;
            }

            items.push(normalize({ description, amount }));
            render();
            resetModal();
        });

        elements.tableBody.addEventListener('click', (event) => {
            const button = event.target.closest('button[data-action="remove"]');
            if (!button) return;
            const index = Number(button.dataset.index);
            if (Number.isInteger(index)) {
                items.splice(index, 1);
                render();
            }
        });

        elements.number?.addEventListener('input', saveDraft);
        elements.date?.addEventListener('change', saveDraft);
        elements.modal?.addEventListener('shown.bs.modal', () => elements.desc?.focus());
        elements.form?.addEventListener('submit', () => sessionStorage.removeItem(storageKey), { once: true });

        if (!items.length) loadDraft();
        render();    });
    </script>