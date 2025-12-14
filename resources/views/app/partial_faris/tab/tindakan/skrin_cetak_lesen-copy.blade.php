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
                        {{-- <button type="button" class="btn btn-primary my-3" title="Sahkan PIN untuk mencetak">Cetak</button> --}}
                        <button type="button" class="btn btn-primary my-3" title="Sahkan PIN untuk mencetak"
                            onclick="window.open('{{ route('public.license.print') }}','licensePrint','width=900,height=750,scrollbars=yes,resizable=yes')">
                            Cetak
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
                            <input class="form-check-input" type="radio" value="ok" checked>
                            <label class="form-check-label">Lulus</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" value="defect">
                            <label class="form-check-label">Rosak</label>
                        </div>
                    </div>

                    <!-- Hidden by default; jQuery shows when "Rosak" -->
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
    <button type="button" class="btn btn-outline-primary btn-sm">Sahkan Rekod</button>
</div>

<!-- Sejarah -->
<h5 class="fw-bold mb-0">Sejarah Cetakan</h5>
<small class="text-muted">
    Senarai percubaan cetakan beserta siri kertas, keputusan, sebab rosak dan catatan.
</small>
<hr>
<div class="responsive rounded border">
    <table class="mb-0 table align-middle">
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
        <tbody>
            <tr class="text-muted">
                <td colspan="6" class="py-3 text-center">Tiada rekod.</td>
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

<!-- jQuery (load once on the page; remove if you already include it) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous">
</script>

<!-- Toggle logic -->
<script>
    (function($) {
        function scopeRadioGroupNames() {
            $('td.controls').each(function(i) {
                var group = 'result_group_' + i;
                $(this).find('input[type="radio"]').attr('name', group);
            });
        }

        function updateDefectFields($controls) {
            var isDefect = $controls.find('input[type="radio"]:checked').val() === 'defect';
            var $block = $controls.find('.defect-fields');
            if (isDefect) {
                $block.stop(true, true).slideDown(150);
            } else {
                $block.stop(true, true).slideUp(150);
            }
        }

        $(function() {
            scopeRadioGroupNames();
            $('td.controls').each(function() {
                updateDefectFields($(this));
            });
            $(document).on('change', 'td.controls input[type="radio"]', function() {
                updateDefectFields($(this).closest('td.controls'));
            });
        });
    })(jQuery);
</script>
