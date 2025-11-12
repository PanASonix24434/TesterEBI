@php
    $wrapId      = $wrapId ?? 'lesen-1';
    $licenseNo   = $licenseNo ?? '—';
    $serialValue = $serialValue ?? '';
    $status      = $status ?? 'pending';
    $historyData = $history ?? [];
    if (is_object($historyData) && method_exists($historyData, 'toArray')) {
        $historyData = $historyData->toArray();
    }
    $historyData = is_array($historyData) ? array_values($historyData) : [];

    $historyJson   = $historyJson ?? (json_encode($historyData, JSON_UNESCAPED_UNICODE) ?: '[]');
    $defectReason  = $defectReason ?? '';
    $defectNotes   = $defectNotes ?? '';

    $statusMap = [
        'pending' => [
            'badge' => '<span class="badge bg-secondary">Belum dicetak</span>',
        ],
        'success' => [
            'badge' => '<span class="badge bg-success">Selesai</span>',
        ],
        'defect' => [
            'badge' => '<span class="badge bg-warning text-dark">Kecacatan dilapor</span>',
        ],
    ];

    $statusKey = $statusMap[$status]['badge'] ?? $statusMap['pending']['badge'];
    $statusExtra = '';
    if ($status === 'success' && $serialValue) {
        $statusExtra = '<small class="text-muted ms-1">Siri: ' . e($serialValue) . '</small>';
    }
    if ($status === 'defect') {
        $nextAttempt = count($historyData) + 1;
        $statusExtra = '<small class="text-muted ms-1">Sedia untuk cetak semula #' . $nextAttempt . '</small>';
    }

    $histId = "hist-{$wrapId}";
    $modalId = "printResultModal-{$wrapId}";

    $serialClasses = 'form-control form-control-sm serial-input';
    $serialReadonly = '';
    if ($status === 'success') {
        $serialClasses .= ' disabled';
        $serialReadonly = 'readonly';
    }

    $buttonClasses = $status === 'success'
        ? 'btn btn-sm btn-success action-print'
        : 'btn btn-sm btn-primary action-print';
    $buttonStateAttr = $status === 'success' ? 'data-locked="1" disabled' : '';
@endphp

<!-- Cetakan Section (hide/lock it from the parent until PIN verified) -->
<div class="cetakan-wrap d-none" data-wrap-id="{{ $wrapId }}">

    <input type="hidden" name="license_status" id="status-{{ $wrapId }}" value="{{ $status }}">
    <input type="hidden" name="license_print_history" id="history-{{ $wrapId }}" value='{{ e($historyJson) }}'>
    <input type="hidden" name="license_defect_reason" id="defect-reason-{{ $wrapId }}" value="{{ $defectReason }}">
    <input type="hidden" name="license_defect_notes" id="defect-notes-{{ $wrapId }}" value="{{ $defectNotes }}">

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
                <tr data-row-id="{{ $wrapId }}" data-history='@json($historyData)' data-status="{{ $status }}" data-serial="{{ $serialValue }}">
                    <td class="lic-no">{{ $licenseNo }}</td>
                    <td>
                        <input type="text" class="{{ $serialClasses }}" name="license_serial_number" placeholder="Contoh: SLP-001234" required value="{{ $serialValue }}" {{ $serialReadonly }}>
                        <div class="invalid-feedback">Siri diperlukan & tidak boleh diguna semula.</div>
                        @error('license_serial_number')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="invalid-feedback">Siri diperlukan & tidak boleh diguna semula.</div>
                    </td>
                    <td>
                        <!-- DEFAULT button: plain Bootstrap modal trigger (no loading state) -->
                        <button type="button" class="{{ $buttonClasses }}" data-bs-toggle="modal"
                            data-bs-target="#{{ $modalId }}" {!! $buttonStateAttr !!}>
                            Cetak
                        </button>
                    </td>
                    <td class="status-cell">
                        {!! $statusKey !!}{!! $statusExtra !!}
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
                                    <tbody>
                                        @forelse ($historyData as $index => $entry)
                                            @php
                                                $attemptNo = $entry['attempt'] ?? ($index + 1);
                                                $timestamp = $entry['timestamp'] ?? $entry['time'] ?? null;
                                                $serial = $entry['serial'] ?? $entry['serial_number'] ?? null;
                                                $result = strtolower($entry['result'] ?? $entry['decision'] ?? '');
                                                $reason = $entry['defect_reason'] ?? $entry['reason'] ?? '-';
                                                $note = $entry['note'] ?? $entry['remarks'] ?? '-';
                                                $badge = $result === 'defect' || $result === 'batal'
                                                    ? '<span class="badge bg-danger">Batal</span>'
                                                    : '<span class="badge bg-success">Lulus</span>';
                                            @endphp
                                            <tr data-serial="{{ $serial }}">
                                                <td>{{ $attemptNo }}</td>
                                                <td>{{ $timestamp ?? '-' }}</td>
                                                <td>{{ $serial ?? '-' }}</td>
                                                <td>{!! $badge !!}</td>
                                                <td>{{ $reason ?: '-' }}</td>
                                                <td>{{ $note ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr class="text-muted">
                                                <td colspan="6">Belum ada rekod</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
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
                    No Lesen: <span class="fw-semibold cetakan-modal-lic">—</span><br>
                    Siri Kertas: <span class="fw-semibold cetakan-modal-serial">—</span>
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
                                <option {{ $defectReason === 'Cetakan pudar/bergaris' ? 'selected' : '' }}>Cetakan pudar/bergaris</option>
                                <option {{ $defectReason === 'Kertas koyak/kedut' ? 'selected' : '' }}>Kertas koyak/kedut</option>
                                <option {{ $defectReason === 'Kertas tersumbat' ? 'selected' : '' }}>Kertas tersumbat</option>
                                <option {{ $defectReason === 'Penjajaran senget' ? 'selected' : '' }}>Penjajaran senget</option>
                                <option {{ $defectReason === 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Catatan (pilihan)</label>
                            <textarea class="form-control form-control-sm cetakan-defect-note" rows="2" placeholder="Nyatakan butiran ringkas...">{{ $defectNotes }}</textarea>
                        </div>
                        <div class="text-danger small d-none cetakan-defect-error">Sebab kecacatan diperlukan.</div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary cetakan-confirm-btn" type="button">Sahkan & Rekod</button>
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
            const isLocked = btn.dataset.locked === '1';

            if (isLocked) {
                serialInput.setAttribute('readonly', 'readonly');
                serialInput.classList.add('disabled');
                btn.disabled = true;
                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-success');
                return;
            }

            serialInput.disabled = false;
            btn.disabled = false;
            btn.classList.remove('btn-secondary');
            btn.classList.remove('btn-success');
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
            const licNoEl = row.querySelector('.lic-no');
            if (!serialInput || !btn || !licNoEl) {
                return;
            }
            const licNo = licNoEl.textContent?.trim() || '';
            const statusCell = row.querySelector('.status-cell');
            const modal = document.getElementById(`printResultModal-${wrapId}`);
            const statusInput = document.getElementById(`status-${wrapId}`);
            const historyInput = document.getElementById(`history-${wrapId}`);
            const defectReasonInput = document.getElementById(`defect-reason-${wrapId}`);
            const defectNotesInput = document.getElementById(`defect-notes-${wrapId}`);

            // start locked; parent will call Cetakan.unlock(wrapId) after PIN verified
            lock(true);

            const usedSerials = new Set();
            let historyState = [];
            try {
                historyState = JSON.parse(row.dataset.history || '[]');
                if (!Array.isArray(historyState)) historyState = [];
            } catch (e) {
                historyState = [];
            }

            if (historyInput) {
                try {
                    const preset = JSON.parse(historyInput.value || '[]');
                    if (Array.isArray(preset)) {
                        historyState = preset;
                    }
                } catch (e) {
                    // ignore
                }
                historyInput.value = JSON.stringify(historyState);
            }

            const historyBody = row.nextElementSibling.querySelector('.history-table tbody');
            if (historyBody) {
                historyBody.querySelectorAll('tr[data-serial]').forEach(tr => {
                    const serial = tr.getAttribute('data-serial');
                    if (serial) {
                        usedSerials.add(serial);
                    }
                });
            }

            const initialSerial = row.dataset.serial || '';
            if (initialSerial) {
                usedSerials.add(initialSerial);
            }

            const initialAttempts = historyState.length || usedSerials.size;
            row.dataset.attempt = String(initialAttempts);

            if (row.dataset.status === 'success') {
                btn.dataset.locked = '1';
            }

            // Keep hidden status in sync
            if (statusInput) {
                statusInput.value = row.dataset.status || 'pending';
            }

            // Validate before modal opens; block if invalid/duplicate
            btn.addEventListener('click', (e) => {
                if (btn.dataset.locked === '1') return;
                const serial = (serialInput.value || '').trim();
                const valid = serial.length > 0 && !usedSerials.has(serial);
                serialInput.classList.toggle('is-invalid', !valid);
                if (!valid) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            });

            // Populate modal on open
            modal.addEventListener('show.bs.modal', () => {
                modal.querySelector('.cetakan-modal-lic').textContent = licNo;
                modal.querySelector('.cetakan-modal-serial').textContent = (serialInput.value || '').trim() || '—';

                modal.querySelector('.cetakan-res-ok').checked = true;
                modal.querySelector('.cetakan-res-defect').checked = false;
                modal.querySelector('.cetakan-defect-fields').style.display = 'none';
                const reasonSelect = modal.querySelector('.cetakan-defect-reason');
                const noteArea = modal.querySelector('.cetakan-defect-note');
                if (reasonSelect) {
                    reasonSelect.value = defectReasonInput?.value || '';
                }
                if (noteArea) {
                    noteArea.value = defectNotesInput?.value || '';
                }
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

                const entry = {
                    attempt: attemptNo,
                    timestamp: time,
                    serial: serial,
                    result: isDefect ? 'defect' : 'success',
                    defect_reason: reason || null,
                    note: isDefect ? (noteEl.value || null) : null,
                };

                historyState.push(entry);
                if (historyInput) {
                    historyInput.value = JSON.stringify(historyState);
                }

                tr.innerHTML = `
        <td>${attemptNo}</td>
        <td>${time}</td>
        <td>${escapeHtml(serial)}</td>
        <td>${decisionBadge}</td>
        <td>${escapeHtml(reason || '-')}</td>
        <td>${escapeHtml(note)}</td>
      `;
                tr.setAttribute('data-serial', serial);

                histTbody.querySelectorAll('.text-muted').forEach(node => node.remove());
                histTbody.appendChild(tr);

                usedSerials.add(serial);

                if (isDefect) {
                    statusCell.innerHTML = `
          <span class=\"badge bg-warning text-dark\">Kecacatan dilapor</span>
          <small class=\"text-muted ms-1\">Sedia untuk cetak semula #${attemptNo + 1}</small>
        `;
                    if (statusInput) statusInput.value = 'defect';
                    if (defectReasonInput) defectReasonInput.value = reasonSel.value;
                    if (defectNotesInput) defectNotesInput.value = noteEl.value || '';
                    row.dataset.status = 'defect';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-primary');
                    btn.dataset.locked = '0';
                    serialInput.value = '';
                    serialInput.classList.remove('is-invalid');
                    serialInput.removeAttribute('readonly');
                    serialInput.classList.remove('disabled');
                    btn.disabled = false;
                    serialInput.focus();
                } else {
                    statusCell.innerHTML = `
          <span class=\"badge bg-success\">Selesai</span>
          <small class=\"text-muted ms-1\">Siri: ${escapeHtml(serial)}</small>
        `;
                    if (statusInput) statusInput.value = 'success';
                    if (defectReasonInput) defectReasonInput.value = '';
                    if (defectNotesInput) defectNotesInput.value = '';
                    row.dataset.status = 'success';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.dataset.locked = '1';
                    serialInput.setAttribute('readonly', 'readonly');
                    serialInput.classList.add('disabled');
                    btn.disabled = true; // finalize demo
                }

                const bsModal = bootstrap.Modal.getInstance(modal);
                if (bsModal) bsModal.hide();
            });

            // helpers
            function lock(on) {
                const permanentlyLocked = btn.dataset.locked === '1';
                if (permanentlyLocked) {
                    serialInput.disabled = true;
                    btn.disabled = true;
                    btn.classList.remove('btn-secondary');
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-success');
                    btn.title = '';
                    return;
                }
                serialInput.disabled = on;
                btn.disabled = on;
                btn.classList.toggle('btn-secondary', on);
                btn.classList.toggle('btn-primary', !on);
                btn.title = on ? 'Sahkan PIN untuk mencetak' : '';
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
