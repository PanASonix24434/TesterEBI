<section id="maklumat-peralatan" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan</h5>
    <small class="text-muted">Senarai peralatan umum yang digunakan</small>
    <hr class="mb-0 mt-2">
</section>
<!-- Field: Ada Item Ditemui Semasa Pemeriksaan? -->

<div class="mb-3">
    <label class="form-label d-block">Adakah terdapat item ditemui semasa pemeriksaan? <span class="text-danger">*</span></label>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="ada_item" id="ada_item_ya" value="ya" {{ old('ada_item') === 'ya' ? 'checked' : '' }}
            required>
        <label class="form-check-label" for="ada_item_ya">Ya</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="ada_item" id="ada_item_tidak" value="tidak"
            {{ old('ada_item', 'tidak') === 'tidak' ? 'checked' : '' }} required>
        <label class="form-check-label" for="ada_item_tidak">Tidak</label>
    </div>
</div>

<div id="peralatan-section" class="mb-3">

    <div class="mb-3">
        <table class="mb-0 table table-bordered align-middle" id="peralatan-table">
            <thead class="table-primary">
                <tr>
                    <th style="width:72px;">Bil.</th>
                    <th style="min-width:220px;">Kumpulan Peralatan</th>
                    <th style="min-width:240px;">Nama Peralatan</th>
                    <th style="width:130px;">Kuantiti</th>
                    <th style="min-width:220px;">Catatan</th>
                    <th style="width:90px;">Tindakan</th>
                </tr>
            </thead>
            <tbody>
                @if (old('nama_peralatan'))
                    @foreach (old('nama_peralatan') as $i => $nama)
                        <tr>
                            <td class="bil"></td>
                            <td>
                                <input type="text" name="kumpulan_peralatan[]" class="form-control form-control"
                                    value="{{ old('kumpulan_peralatan.' . $i) }}">
                            </td>
                            <td>w
                                <input type="text" name="nama_peralatan[]" class="form-control form-control" value="{{ $nama }}">
                            </td>
                            <td style="max-width:130px;">
                                <input type="number" min="0" step="1" name="kuantiti[]" class="form-control form-control text-end"
                                    value="{{ old('kuantiti.' . $i, 1) }}">
                            </td>
                            <td>
                                <input type="text" name="catatan[]" class="form-control form-control" value="{{ old('catatan.' . $i) }}">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm delete-row" aria-label="Padam baris">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-end gap-2">
        {{-- <button type="button" class="btn btn-outline-secondary btn-sm" id="add-5">+5 Baris</button>
      <button type="button" class="btn btn-primary btn-sm" id="add-row-footer">+ Tambah Baris</button> --}}

        {{-- <button type="button" class="btn btn-outline-secondary btn-sm" id="clear-all">
        Kosongkan
    </button> --}}
        <button type="button" class="btn btn-outline-primary" id="add-row">
            + Tambah Baris
        </button>
    </div>
</div>
<!-- Template (hidden) -->
<template id="peralatan-row-template">
    <tr>
        <td class="bil"></td>
        <td>
            <input type="text" name="kumpulan_peralatan[]" class="form-control form-control" placeholder="Contoh: Komputer">
        </td>
        <td>
            <input type="text" name="nama_peralatan[]" class="form-control form-control" placeholder="Contoh: Monitor 24&quot;">
        </td>
        <td style="max-width:130px;">
            <input type="number" min="0" step="1" name="kuantiti[]" class="form-control form-control text-end">
        </td>
        <td>
            <input type="text" name="catatan[]" class="form-control form-control" placeholder="Catatan (jika ada)">
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger delete-row" aria-label="Padam baris">
                <i class="fa fa-trash"></i>
            </button>
        </td>
    </tr>
</template>

<script>
    (function() {
        const tableBody = document.querySelector('#peralatan-table tbody');
        const tpl = document.querySelector('#peralatan-row-template');
        const section = document.querySelector('#peralatan-section');
        const addRowBtn = document.querySelector('#add-row');

        // ——— Dynamic rows ———
        function addRow() {
            const clone = tpl.content.cloneNode(true);
            tableBody.appendChild(clone);
            reindex();
        }

        function reindex() {
            tableBody.querySelectorAll('tr').forEach((tr, idx) => {
                const bilCell = tr.querySelector('.bil');
                if (bilCell) bilCell.textContent = idx + 1;
            });
        }

        // Init: ensure at least one row if section is visible
        function ensureAtLeastOneRow() {
            if (sectionIsVisible() && tableBody.children.length === 0) addRow();
            reindex();
        }

        addRowBtn?.addEventListener('click', addRow);

        tableBody.addEventListener('click', (e) => {
            const btn = e.target.closest('.delete-row');
            if (!btn) return;
            const tr = btn.closest('tr');
            tr.remove();
            reindex();
            if (tableBody.children.length === 0) ensureAtLeastOneRow();
        });

        // ——— Show/Hide logic for "Ada Item?" ———
        const rYes = document.querySelector('#ada_item_ya');
        const rNo = document.querySelector('#ada_item_tidak');

        function sectionIsVisible() {
            return !section.classList.contains('d-none');
        }

        function setDisabledInside(el, disabled) {
            el.querySelectorAll('input, select, textarea, button').forEach(ctrl => {
                // Don't disable the radio buttons themselves outside this section
                ctrl.disabled = disabled;
            });
        }

        function toggleSection() {
            const show = rYes?.checked === true;
            section.classList.toggle('d-none', !show);
            setDisabledInside(section, !show);
            if (show) ensureAtLeastOneRow();
        }

        // Initial state based on old('ada_item') (default "tidak")
        toggleSection();

        // Listen to changes
        rYes?.addEventListener('change', toggleSection);
        rNo?.addEventListener('change', toggleSection);

        // Keep Bil. in sync if rows change programmatically
        const obs = new MutationObserver(reindex);
        obs.observe(tableBody, {
            childList: true
        });

        // If the section starts visible and has no rows (e.g., first load with "Ya")
        ensureAtLeastOneRow();
    })();
</script>
