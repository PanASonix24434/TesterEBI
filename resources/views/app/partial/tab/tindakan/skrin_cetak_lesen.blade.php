{{-- 
    Partial: License Printing Form with History
    Props: $application (ApplicationSampan model instance)
--}}

<!-- Header + Sub-header -->
<h5 class="fw-bold mb-0">Cetak Lesen & Rekod Keputusan</h5>
<small class="text-muted">
    Masukkan No. SSD, jalankan cetakan, kemudian rekod keputusan (Lulus/Rosak). Jika rosak, nyatakan sebab & catatan.
</small>
<hr>

<div class="responsive rounded border">
    <table class="mb-2 table align-middle">
        <thead class="table-primary">
            <tr>
                <th style="width:280px;">Medan</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <!-- Siri Kertas + Cetak inline -->
            <tr>
                <td class="fw-semibold py-1">No. SSD</td>
                <td class="py-1">
                    <div class="input-group">
                        <input id="serial_no" type="text" class="form-control my-3" placeholder="SLP-001234" required>
                        <button id="print-btn" type="button" class="btn btn-primary my-3" title="Cetak Lesen">
                            <i class="fas fa-print me-1"></i> Cetak
                        </button>
                    </div>
                </td>
            </tr>

            <!-- Keputusan + Butiran Rosak (inline) -->
            <tr>
                <td class="fw-semibold py-1">Keputusan</td>
                <td class="controls py-1">
                    <div class="d-flex align-items-center my-3 mb-2 flex-wrap gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="result_radio" id="result_lulus" value="lulus" checked>
                            <label class="form-check-label" for="result_lulus">Lulus</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="result_radio" id="result_rosak" value="rosak">
                            <label class="form-check-label" for="result_rosak">Rosak</label>
                        </div>
                    </div>

                    <!-- Hidden by default; shown when "Rosak" -->
                    <div class="defect-fields" style="display:none">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label for="defect_reason" class="form-label fw-semibold mb-1">Sebab Kecacatan</label>
                                <select id="defect_reason" class="form-select">
                                    <option value="">-- Pilih --</option>
                                    <option value="pudar">Cetakan pudar/bergaris</option>
                                    <option value="koyak">Kertas koyak/kedut</option>
                                    <option value="jam">Kertas tersumbat</option>
                                    <option value="senget">Penjajaran senget</option>
                                    <option value="lain">Lain-lain</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="defect_note" class="form-label fw-semibold mb-1">Catatan</label>
                                <input id="defect_note" type="text" class="form-control" placeholder="Butiran ringkas (pilihan)">
                            </div>
                        </div>
                    </div>
                </td>
            </tr>

        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end my-2">
    <button id="save-record-btn" type="button" class="btn btn-primary btn-sm">
        <i class="fas fa-save me-1"></i> Sahkan Rekod
    </button>
</div>

<!-- Alert messages -->
<div id="alert-container"></div>

<!-- Sejarah -->
<h5 class="fw-bold mb-0 mt-4">Sejarah Cetakan</h5>
<small class="text-muted">
    Senarai percubaan cetakan beserta siri kertas, keputusan, sebab rosak dan catatan.
</small>
<hr>
<div class="responsive rounded border">
    <table id="history-table" class="mb-0 table align-middle">
        <thead class="table-primary">
            <tr>
                <th style="width:60px;">Bil</th>
                <th style="min-width:160px;">Masa</th>
                <th style="min-width:160px;">Siri Kertas</th>
                <th style="min-width:120px;">Keputusan</th>
                <th style="min-width:180px;">Sebab Rosak</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody id="history-tbody">
            <tr class="text-muted">
                <td colspan="6" class="py-3 text-center">Memuatkan...</td>
            </tr>
        </tbody>
    </table>
</div>

<style>
    .table td,
    .table th {
        white-space: nowrap;
    }

    @media print {
        .btn {
            display: none !important;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
(function($) {
    'use strict';

    // Configuration
    const APP_ID = @json($application->id ?? '');
    const PRINT_URL = @json(route('sampan-application.kdp.card_print.print_card', ['id' => $application->id ?? '']));
    const SAVE_URL = @json(route('sampan-application.kdp.card_print.license_print_record.save'));
    const HISTORY_URL = @json(route('sampan-application.kdp.card_print.license_print_history'));
    const CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content') || '';

    // Elements
    const $serialNo = $('#serial_no');
    const $printBtn = $('#print-btn');
    const $resultRadios = $('input[name="result_radio"]');
    const $defectFields = $('.defect-fields');
    const $defectReason = $('#defect_reason');
    const $defectNote = $('#defect_note');
    const $saveBtn = $('#save-record-btn');
    const $alertContainer = $('#alert-container');
    const $historyTbody = $('#history-tbody');

    // Show alert message
    function showAlert(message, type = 'success') {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'check-circle' : 'exclamation-triangle';
        
        const $alert = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas fa-${icon} me-2"></i>${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `);
        
        $alertContainer.html($alert);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            $alert.fadeOut(300, function() { $(this).remove(); });
        }, 5000);
    }

    // Toggle defect fields based on result selection
    function updateDefectFields() {
        const isDefect = $('input[name="result_radio"]:checked').val() === 'rosak';
        if (isDefect) {
            $defectFields.stop(true, true).slideDown(150);
        } else {
            $defectFields.stop(true, true).slideUp(150);
            $defectReason.val('');
            $defectNote.val('');
        }
    }

    // Print button handler
    $printBtn.on('click', function() {
        const serialNo = $serialNo.val().trim();
        
        if (!serialNo) {
            showAlert('Sila masukkan No. SSD terlebih dahulu.', 'error');
            $serialNo.focus();
            return;
        }
        
        // Open print window with serial number as query parameter
        const printUrlWithSerial = PRINT_URL + '?type=lesen&siri=' + encodeURIComponent(serialNo);
        window.open(printUrlWithSerial, 'licensePrint', 'width=900,height=750,scrollbars=yes,resizable=yes');
    });

    // Save record button handler
    $saveBtn.on('click', async function() {
        const serialNo = $serialNo.val().trim();
        const result = $('input[name="result_radio"]:checked').val();
        const defectReason = $defectReason.val();
        const defectNote = $defectNote.val().trim();

        // Validation
        if (!serialNo) {
            showAlert('Sila masukkan No. SSD.', 'error');
            $serialNo.focus();
            return;
        }

        if (result === 'rosak' && !defectReason) {
            showAlert('Sila pilih sebab kecacatan.', 'error');
            $defectReason.focus();
            return;
        }

        // Disable button during save
        $saveBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        try {
            const response = await fetch(SAVE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify({
                    application_id: APP_ID,
                    serial_no: serialNo,
                    result: result,
                    defect_reason: result === 'rosak' ? defectReason : null,
                    defect_note: result === 'rosak' ? defectNote : null
                })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                showAlert(data.message || 'Rekod berjaya disimpan!', 'success');
                
                // Clear form if successful
                if (result === 'rosak') {
                    // Only clear serial for defect, allow retry
                    $serialNo.val('');
                } else {
                    // Clear all for successful print
                    $serialNo.val('');
                    $defectReason.val('');
                    $defectNote.val('');
                    $('#result_lulus').prop('checked', true);
                    updateDefectFields();
                }
                
                // Reload history
                loadHistory();
            } else {
                showAlert(data.message || 'Ralat menyimpan rekod.', 'error');
            }

        } catch (error) {
            console.error('Save error:', error);
            showAlert('Ralat rangkaian. Sila cuba lagi.', 'error');
        } finally {
            $saveBtn.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Sahkan Rekod');
        }
    });

    // Load print history
    async function loadHistory() {
        try {
            const response = await fetch(HISTORY_URL + '?application_id=' + APP_ID, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                }
            });

            const data = await response.json();

            if (response.ok && data.success) {
                renderHistory(data.records);
            } else {
                $historyTbody.html(`
                    <tr class="text-danger">
                        <td colspan="6" class="py-3 text-center">Ralat memuatkan sejarah.</td>
                    </tr>
                `);
            }

        } catch (error) {
            console.error('Load history error:', error);
            $historyTbody.html(`
                <tr class="text-danger">
                    <td colspan="6" class="py-3 text-center">Ralat rangkaian.</td>
                </tr>
            `);
        }
    }

    // Render history table
    function renderHistory(records) {
        if (!records || records.length === 0) {
            $historyTbody.html(`
                <tr class="text-muted">
                    <td colspan="6" class="py-3 text-center">Tiada rekod.</td>
                </tr>
            `);
            return;
        }

        const rows = records.map((record, index) => {
            const resultBadge = record.result === 'lulus' 
                ? '<span class="badge bg-success">Lulus</span>' 
                : '<span class="badge bg-danger">Rosak</span>';
            
            const datetime = new Date(record.created_at);
            const formattedDate = datetime.toLocaleString('ms-MY', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            return `
                <tr>
                    <td class="text-center">${index + 1}</td>
                    <td>${formattedDate}</td>
                    <td><strong>${record.serial_no}</strong></td>
                    <td>${resultBadge}</td>
                    <td>${record.defect_reason || '-'}</td>
                    <td>${record.defect_note || '-'}</td>
                </tr>
            `;
        }).join('');

        $historyTbody.html(rows);
    }

    // Event listeners
    $resultRadios.on('change', updateDefectFields);

    // Initialize
    $(function() {
        updateDefectFields();
        loadHistory();
    });

})(jQuery);
</script>
