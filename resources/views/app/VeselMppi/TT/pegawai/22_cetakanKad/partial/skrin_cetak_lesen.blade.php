@php
    // Allow multiple instances safely
    $wrapId = $wrapId ?? '1';
    $licenseNo = $licenseNo ?? 'LIC-2025-000123';
    $histId = "hist-{$wrapId}";
    $modalId = "printResultModal-{$wrapId}";
@endphp

<!-- Cetakan Section (hide/lock it from the parent until PIN verified) -->
<div class="cetakan-wrap d-none" data-wrap-id="{{ $wrapId }}">

    {{-- <div class="alert alert-primary d-flex align-items-center" role="alert">
        <i class="fa fa-shield-alt me-2"></i>
        <div>Setiap siri kertas lesen adalah unik dan akan direkod untuk setiap cubaan cetakan.</div>
    </div> --}}

    <div class="table-responsive rounded border p-2">
        <table class="table-borderless cetakan-table table align-middle">
            <thead class="table-primary">
                <tr>
                    <th style="min-width:160px;">No Lesen</th>
                    <th style="min-width:220px;">Siri Kertas Lesen</th>
                    <th style="width:160px;">Tindakan</th>
                    <th>Status</th>
                    <th style="width:110px;">Rekod</th>
                </tr>
            </thead>
            <tbody>
                <!-- Single row (demo) -->
                <tr data-row-id="{{ $wrapId }}">
                    <td class="lic-no">{{ $licenseNo }}</td>
                    <td>
                        <input type="text" class="form-control form-control-sm serial-input" placeholder="Contoh: SLP-001234" required>
                        <div class="invalid-feedback">Siri diperlukan & tidak boleh diguna semula.</div>
                    </td>
                    <td>
                        <!-- Print button opens print window then shows modal for result -->
                        <button type="button" class="btn btn-sm btn-primary action-print">
                            <i class="fa fa-print me-1"></i> Cetak
                        </button>
                    </td>
                    <td class="status-cell">
                        <span class="badge bg-secondary">Belum dicetak</span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-secondary view-history" data-bs-toggle="collapse" data-bs-target="#{{ $histId }}">
                            <i class="fa fa-list"></i>
                        </button>
                    </td>
                </tr>

                <!-- Collapsible history (nested row preserved) -->
                <tr class="bg-light collapse" id="{{ $histId }}">
                    <td colspan="5">
                        <div class="p-2">
                            <div class="fw-bold mb-2">Rekod Cetakan</div>
                            <div class="table-responsive">
                                <table class="table-sm table-borderless history-table mb-0 table">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Bil</th>
                                            <th>Masa</th>
                                            <th>Siri Kertas</th>
                                            <th>Keputusan</th>
                                            <th>Sebab Rosak</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal (scoped to this instance via $modalId) -->
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="{{ $modalId }}Label"><i class="fa fa-print me-1"></i> Sahkan Hasil Cetakan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="small text-muted mb-2">
                    No Lesen: <span class="fw-semibold cetakan-modal-lic">â€”</span><br>
                    Siri Kertas: <span class="fw-semibold cetakan-modal-serial">â€”</span>
                </div>

                <div class="rounded border p-2">
                    <div class="form-check">
                        <input class="form-check-input cetakan-res-ok" type="radio" name="print_result_{{ $wrapId }}" value="ok" checked>
                        <label class="form-check-label">Lulus (Tiada Kecacatan)</label>
                    </div>
                    <hr class="my-2">
                    <div class="form-check mb-2">
                        <input class="form-check-input cetakan-res-defect" type="radio" name="print_result_{{ $wrapId }}" value="defect">
                        <label class="form-check-label">Rosak / Kecacatan</label>
                    </div>

                    <div class="cetakan-defect-fields ps-4" style="display:none;">
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Sebab Kecacatan</label>
                            <select class="form-select form-select-sm cetakan-defect-reason">
                                <option value="">-- Pilih sebab --</option>
                                <option>Cetakan pudar/bergaris</option>
                                <option>Kertas koyak/kedut</option>
                                <option>Kertas tersumbat</option>
                                <option>Penjajaran senget</option>
                                <option>Lain-lain</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Catatan (pilihan)</label>
                            <textarea class="form-control form-control-sm cetakan-defect-note" rows="2" placeholder="Nyatakan butiran ringkas..."></textarea>
                        </div>
                        <div class="text-danger small d-none cetakan-defect-error">Sebab kecacatan diperlukan.</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary cetakan-confirm-btn">Sahkan & Rekod</button>
            </div>
        </div>
    </div>
</div>

<!-- Minimal styles used by the partial -->
<style>
    .history-table td,
    .history-table th {
        white-space: nowrap;
    }

    .serial-input.disabled {
        background: #f8f9fa;
    }

    .d-none {
        display: none !important;
    }
</style>

<script>
    // cetakan.js
    (function() {
        // Public API for parent (PIN flow) to unlock/show a specific instance
        window.Cetakan = window.Cetakan || {};
        window.Cetakan.unlock = function(wrapId) {
            const wrap = document.querySelector(`.cetakan-wrap[data-wrap-id="${wrapId}"]`);
            if (!wrap) return;

            wrap.classList.remove('d-none');

            const row = wrap.querySelector('tr[data-row-id]');
            const serialInput = row.querySelector('.serial-input');
            const btn = row.querySelector('.action-print');

            serialInput.disabled = false;
            btn.disabled = false;
            btn.classList.remove('btn-secondary');
            btn.classList.add('btn-primary');
        };

        // Initialize every .cetakan-wrap on the page
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.cetakan-wrap').forEach(initCetakanInstance);
        });

        function initCetakanInstance(wrap) {
            const wrapId = wrap.getAttribute('data-wrap-id') || '1';
            const row = wrap.querySelector('tr[data-row-id]');
            if (!row) return;

            const serialInput = row.querySelector('.serial-input');
            const btn = row.querySelector('.action-print');
            const licNo = row.querySelector('.lic-no')?.textContent?.trim() || '';
            const statusCell = row.querySelector('.status-cell');
            const modal = document.getElementById(`printResultModal-${wrapId}`);

            // start locked; parent will call Cetakan.unlock(wrapId) after PIN verified
            lock(true);

            const usedSerials = new Set();
            row.dataset.attempt = '0';

            // Validate and open print window, then show modal
            btn.addEventListener('click', (e) => {
                if (btn.dataset.locked === '1') return;
                
                const serial = (serialInput.value || '').trim();
                const valid = serial.length > 0 && !usedSerials.has(serial);
                serialInput.classList.toggle('is-invalid', !valid);
                
                if (!valid) {
                    alert('Sila masukkan Siri Kertas Lesen yang sah.');
                    return;
                }

                // Get the application ID from the form action
                const form = wrap.closest('form');
                if (form && form.action) {
                    const appId = form.action.split('/').pop();
                    
                    // Open print card in new window
                    const printUrl = `/ppv-mppi-tt/generate-card/print-card/${appId}?ssd_no_baru=${encodeURIComponent(serial)}`;
                    const printWindow = window.open(printUrl, '_blank', 'width=800,height=600');
                    
                    if (!printWindow) {
                        alert('Tidak dapat membuka tetingkap cetakan. Sila pastikan tiada sekatan pop-up pada pelayar anda.');
                        return;
                    }
                }

                // Show the result modal
                const bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            });

            // Populate modal on open
            modal.addEventListener('show.bs.modal', () => {
                modal.querySelector('.cetakan-modal-lic').textContent = licNo;
                modal.querySelector('.cetakan-modal-serial').textContent = (serialInput.value || '').trim() || 'â€”';

                modal.querySelector('.cetakan-res-ok').checked = true;
                modal.querySelector('.cetakan-res-defect').checked = false;
                modal.querySelector('.cetakan-defect-fields').style.display = 'none';
                modal.querySelector('.cetakan-defect-reason').value = '';
                modal.querySelector('.cetakan-defect-note').value = '';
                modal.querySelector('.cetakan-defect-error').classList.add('d-none');
            });

            // Toggle defect fields
            modal.querySelector('.cetakan-res-defect').addEventListener('change', (e) => {
                modal.querySelector('.cetakan-defect-fields').style.display = e.target.checked ? '' : 'none';
            });
            modal.querySelector('.cetakan-res-ok').addEventListener('change', (e) => {
                if (e.target.checked) modal.querySelector('.cetakan-defect-fields').style.display = 'none';
            });

            // Confirm & record
            modal.querySelector('.cetakan-confirm-btn').addEventListener('click', () => {
                const serial = (serialInput.value || '').trim();
                if (!serial || usedSerials.has(serial)) {
                    serialInput.classList.add('is-invalid');
                    return;
                }

                const isDefect = modal.querySelector('.cetakan-res-defect').checked;
                const reasonSel = modal.querySelector('.cetakan-defect-reason');
                const noteEl = modal.querySelector('.cetakan-defect-note');
                const errEl = modal.querySelector('.cetakan-defect-error');

                if (isDefect && !reasonSel.value) {
                    errEl.classList.remove('d-none');
                    return;
                }
                errEl.classList.add('d-none');

                const attemptNo = (parseInt(row.dataset.attempt, 10) || 0) + 1;
                row.dataset.attempt = String(attemptNo);

                const histTbody = row.nextElementSibling.querySelector('.history-table tbody');
                const tr = document.createElement('tr');
                const time = nowFmt();
                const decisionBadge = isDefect ? '<span class="badge bg-danger">Batal</span>' :
                    '<span class="badge bg-success">Lulus</span>';
                const reason = isDefect ? reasonSel.value : '';
                const note = isDefect ? (noteEl.value || '-') : '-';

                tr.innerHTML = `
        <td>${attemptNo}</td>
        <td>${time}</td>
        <td>${escapeHtml(serial)}</td>
        <td>${decisionBadge}</td>
        <td>${escapeHtml(reason || '-')}</td>
        <td>${escapeHtml(note)}</td>
      `;
                histTbody.appendChild(tr);

                usedSerials.add(serial);

                if (isDefect) {
                    statusCell.innerHTML = `
          <span class="badge bg-warning text-dark">Kecacatan dilapor</span>
          <small class="text-muted ms-1">Sedia untuk cetak semula #${attemptNo + 1}</small>
        `;
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-primary');
                    serialInput.value = '';
                    serialInput.classList.remove('is-invalid');
                    serialInput.focus();
                } else {
                    // Successful print
                    statusCell.innerHTML = `
          <span class="badge bg-success">Selesai</span>
          <small class="text-muted ms-1">Siri: ${escapeHtml(serial)}</small>
        `;
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.dataset.locked = '1';
                    serialInput.setAttribute('readonly', 'readonly');
                    serialInput.classList.add('disabled');
                    btn.disabled = true;
                    
                    // Enable the main form submit button
                    const submitBtn = document.getElementById('submit-btn');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                    }
                }

                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            });

            // helpers
            function lock(on) {
                serialInput.disabled = on;
                btn.disabled = on;
                btn.classList.toggle('btn-secondary', on);
                btn.classList.toggle('btn-primary', !on);
                if (on) btn.title = 'Sahkan PIN untuk mencetak';
                else btn.title = '';
            }

            function nowFmt() {
                const d = new Date();
                const pad = n => String(n).padStart(2, '0');
                return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())} ${pad(d.getHours())}:${pad(d.getMinutes())}`;
            }

            function escapeHtml(s) {
                return String(s).replace(/[&<>"']/g, m => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;'
                } [m]));
            }
        }
    })();
</script>
