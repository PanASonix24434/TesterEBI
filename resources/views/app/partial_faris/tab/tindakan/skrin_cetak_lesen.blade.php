<input type="hidden" name="current_tab" value="CETAK LESEN">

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
            <!-- No. SSD + Cetak -->
            <tr>
                <td class="fw-semibold py-1">No. SSD</td>
                <td class="py-1">
                    <div class="input-group">
                        <input id="serial_no" name="ssd_no" type="text" class="form-control my-3" placeholder="Contoh: SLP-001234" required>
                        <button type="button" id="btnCetak" class="btn btn-primary my-3" title="Sahkan PIN untuk mencetak">
                            Cetak
                        </button>
                    </div>
                    <div id="ssdHelp" class="text-muted small d-none">
                        Tetingkap cetakan telah dibuka. Sila rekod keputusan di bawah.
                    </div>
                </td>
            </tr>

            <!-- Keputusan + Butiran Rosak -->
            <tr>
                <td class="fw-semibold py-1">Keputusan</td>
                <td class="controls py-1">
                    <div class="d-flex align-items-center my-3 mb-2 flex-wrap gap-3">
                        <div class="form-check">
                            <input id="keputusan_radio" class="form-check-input" type="radio" name="result" value="ok" disabled checked>
                            <label class="form-check-label">Lulus</label>
                        </div>
                        <div class="form-check">
                            <input id="keputusan_radio" class="form-check-input" type="radio" name="result" value="defect" disabled>
                            <label class="form-check-label">Rosak</label>
                        </div>
                    </div>

                    <!-- shown only when "Rosak" -->
                    <div class="defect-fields" style="display:none">
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label for="defect_reason" class="form-label fw-semibold mb-1">Jenis Kecacatan</label>
                                <select id="defect_reason" name="defect_type" class="form-select" disabled>
                                    <option value="">-- Pilih --</option>
                                    <option value="pudar">Cetakan pudar/bergaris</option>
                                    <option value="koyak">Kertas koyak/kedut</option>
                                    <option value="jam">Kertas tersumbat</option>
                                    <option value="senget">Penjajaran senget</option>
                                    <option value="lain">Lain-lain</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="defect_note" class="form-label fw-semibold mb-1">Sebab / Catatan</label>
                                <input id="defect_note" name="reason" type="text" class="form-control" placeholder="Butiran ringkas (pilihan)"
                                    disabled>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-end my-2">
    <button type="button" id="btnSahkan" class="btn btn-outline-primary btn-sm" disabled>
        Sahkan Rekod
    </button>
</div>

<!-- Sejarah -->
<h5 class="fw-bold mb-0">Sejarah Cetakan</h5>
<small class="text-muted">
    Senarai percubaan cetakan beserta siri kertas, keputusan, sebab rosak dan catatan.

</small>
<hr>

<div class="responsive rounded border">
    <table class="mb-0 table align-middle" id="history-table">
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
        <tbody id="history-body">
            <tr class="text-muted" id="history-empty">
                <td colspan="6" class="py-3 text-center">Tiada rekod.</td>
            </tr>
        </tbody>
    </table>
</div>

<!-- hidden container to hold per-row inputs: logs[0][ssd_no], ... -->
<div id="logs-container"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script>
    (function($) {
        const printUrl = @json(route('public.license.print', ['application_id' => $application->id]));

        let armed = false; // becomes true after CETAK
        let logIndex = 0; // array index for logs[...]
        const failedLogs = []; // just for the yellow badge

        function showPendingBadge() {
            const n = failedLogs.length;
            const $b = $('#pending-badge');

        }

        function setResultControls(enabled) {
            $('input[name="result"]').prop('disabled', !enabled);
            updateDefectFields($('.controls'), enabled);
        }

        function updateDefectFields($controls, forceEnable) {
            const radiosEnabled = forceEnable === true || $('input[name="result"]').is(':not(:disabled)');
            const isDefect = radiosEnabled && $controls.find('input[name="result"]:checked').val() === 'defect';
            const $block = $controls.find('.defect-fields');
            if (isDefect) {
                $block.stop(true, true).slideDown(150);
                $('#defect_reason,#defect_note').prop('disabled', false);
            } else {
                $block.stop(true, true).slideUp(150);
                $('#defect_reason,#defect_note').prop('disabled', true);
            }
        }

        function resetFormHard() {
            // Initial (nothing armed)
            armed = false;
            $('#serial_no').val('').prop('disabled', false).removeClass('is-valid').focus();
            $('#btnCetak').prop('disabled', false);
            $('#btnSahkan').prop('disabled', true);
            $('#ssdHelp').addClass('d-none').text('Tetingkap cetakan telah dibuka. Sila rekod keputusan di bawah.');
            setResultControls(false);
            $('#defect_reason').val('');
            $('#defect_note').val('');
        }

        function appendHistoryRow(ts, ssd, result, reason, note) {
            const $empty = $('#history-empty');
            if ($empty.length) $empty.remove();

            const badge = result === 'ok' ?
                '<span class="badge bg-success">Lulus</span>' :
                '<span class="badge bg-danger">Rosak</span>';

            const idx = $('#history-body tr').length + 1;
            $('#history-body').prepend(`
      <tr>
        <td>${idx}</td>
        <td>${ts}</td>
        <td>${$('<div/>').text(ssd).html()}</td>
        <td>${badge}</td>
        <td>${$('<div/>').text(reason || '').html()}</td>
        <td>${$('<div/>').text(note || '').html()}</td>
      </tr>
    `);
        }

        // create hidden inputs so Laravel receives logs[] on submit
        function appendHiddenLogInputs({
            ts,
            ssd,
            result,
            reason,
            note
        }) {
            const i = logIndex++;
            const $c = $('#logs-container');
            $c.append(`<input type="hidden" name="logs[${i}][printed_at]" value="${ts}">`);
            $c.append(`<input type="hidden" name="logs[${i}][ssd_no]" value="${$('<div/>').text(ssd).html()}">`);
            $c.append(`<input type="hidden" name="logs[${i}][result]" value="${result}">`);
            $c.append(`<input type="hidden" name="logs[${i}][defect_type]" value="${$('<div/>').text(reason||'').html()}">`);
            $c.append(`<input type="hidden" name="logs[${i}][reason]" value="${$('<div/>').text(note||'').html()}">`);
        }

        $(function() {
            // initial state
            setResultControls(false);

            // change radios to toggle defect fields
            $(document).on('change', 'input[name="result"]', function() {
                updateDefectFields($(this).closest('td.controls'));
            });

            // CETAK
            $('#btnCetak').on('click', function() {
                const ssd = $('#serial_no').val().trim();
                if (!ssd) {
                    alert('Sila masukkan No. SSD.');
                    $('#serial_no').focus();
                    return;
                }

                window.open(`${printUrl}`, 'licensePrint',
                    'width=900,height=750,scrollbars=yes,resizable=yes');

                armed = true;
                $('#btnSahkan').prop('disabled', false);
                $('#ssdHelp').removeClass('d-none');
                setResultControls(true);
                $('input[name="result"]').first().focus();
            });

            // SAHKAN
            $('#btnSahkan').on('click', function() {
                if (!armed) return; // must press CETAK first

                const ssd = $('#serial_no').val().trim();
                if (!ssd) {
                    alert('No. SSD kosong.');
                    $('#serial_no').focus();
                    return;
                }

                const result = $('input[name="result"]:checked').val();
                const defectType = $('#defect_reason').val();
                const note = $('#defect_note').val().trim();
                const ts = new Date().toISOString().slice(0, 19).replace('T', ' ');

                if (result === 'defect') {
                    if (!defectType) {
                        alert('Pilih jenis kecacatan.');
                        $('#defect_reason').focus();
                        return;
                    }

                    // buffer for pending badge (optional)
                    failedLogs.push({
                        printed_at: ts,
                        ssd_no: ssd,
                        defect_type: defectType,
                        reason: note
                    });
                    showPendingBadge();

                    // UI row
                    appendHistoryRow(ts, ssd, 'defect', defectType, note);

                    // hidden inputs for form submit
                    appendHiddenLogInputs({
                        ts,
                        ssd,
                        result: 'defect',
                        reason: defectType,
                        note
                    });

                    // disable & reset fully
                    $('#btnSahkan').prop('disabled', true);
                    resetFormHard();
                    return;
                }

                // Lulus: show in table & lock SSD + buttons (no unlock)
                appendHistoryRow(ts, ssd, 'ok', '', '');
                appendHiddenLogInputs({
                    ts,
                    ssd,
                    result: 'ok',
                    reason: '',
                    note: ''
                });

                // $('#serial_no').prop('disabled', true).addClass('is-valid');
                $('#btnCetak,#btnSahkan,#serial_no,#keputusan_radio').prop('disabled', true);
                
       

            });

            // Clear whole form (does NOT clear history/hidden logs)
            $('#btnClearForm').on('click', function() {
                resetFormHard();
            });
        });
    })(jQuery);
</script>
