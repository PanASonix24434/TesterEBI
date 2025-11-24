<section id="maklumat-peralatan" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralatan</h5>
    <small class="text-muted">Senarai peralatan umum yang digunakan</small>
    <hr class="mb-0 mt-2">
</section>
<div class="rounded border">

    <table class="table-borderless m-0 table p-0 align-middle">
        <tbody>
            <!-- Peralatan Utama -->
            <tr>
                <th style="width: 30%;" class="table-primary">Peralatan Utama <span class="text-danger">*</span></th>
                <td>
                    <select id="main_equipment_id" name="main_equipment_id" class="form-select" required>
                        <option value="">Sila pilih peralatan utama</option>
                        <option value="engine" @selected(optional($lpiEquipment)->main_equipment_id == 'engine')>Enjin</option>
                        <option value="navsys" @selected(optional($lpiEquipment)->main_equipment_id == 'navsys')>Sistem Navigasi</option>
                        <option value="radar" @selected(optional($lpiEquipment)->main_equipment_id == 'radar')>Radar</option>
                    </select>
                </td>
            </tr>

            <!-- Peralatan Tambahan (hidden by default) -->
            <tr id="additionalWrapper" style="{{optional($lpiEquipment)->additional_equipment_id ? '' : 'display:none;'}}">
                <th class="table-primary">Peralatan Tambahan <span class="text-danger">*</span></th>
                <td>
                    <select id="additional_equipment_id" name="additional_equipment_id" class="form-select">
                        <option value="">Sila pilih peralatan tambahan</option>
                        <option value="radio" @selected(optional($lpiEquipment)->additional_equipment_id == 'radio')>Radio</option>
                        <option value="gps" @selected(optional($lpiEquipment)->additional_equipment_id == 'gps')>GPS</option>
                        <option value="fishfinder" @selected(optional($lpiEquipment)->additional_equipment_id == 'fishfinder')>Fish Finder</option>
                    </select>
                </td>
            </tr>

        </tbody>
    </table>

</div>
<button type="button" id="toggleAdditionalBtn" class="btn btn-outline-primary btn-sm mt-5">
    <i class="fa fa-plus"></i> Peralatan Tambahan
</button>

<hr>

<div class="mt-8">
    <h10>Penandan Peralatan  <small class="text-muted">(Untuk vesel Zon C3 sahaja)</small></h10>
</div>
<table class="table-borderless border mt-3 table">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Penandan Peralatan</td>
            <td>
                <select id="equipment_marker" name="equipment_marker" class="form-select" required>
                    <option value="">Silih Pilih</option>
                    <option value="1">Ada</option>
                    <option value="0">Tiada</option>
                </select>
            </td>
        </tr>
    </tbody>
</table>

<hr>

<!-- Field: Ada Item Ditemui Semasa Pemeriksaan? -->

<div class="mb-3 mt-3">
    <label class="form-label d-block">Adakah terdapat peralatan lain ditemui semasa pemeriksaan? <span class="text-danger">*</span></label>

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
    <hr>

    <div class="mb-3">
        <table class="table-borderless border mb-0 table align-middle" id="peralatan-table">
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
                                <select name="kumpulan_peralatan[]" class="form-select group-select">
                                    <option value="">-- Sila Pilih Kumpulan --</option>
                                    @foreach ($fishingEquipmentsGroup as $id => $name)
                                        <option value="{{ $id }}" {{ old('kumpulan_peralatan.' . $i) == $id ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td>
                                <select name="nama_peralatan[]" class="form-select equipment-select"
                                    data-selected="{{ old('nama_peralatan.' . $i) }}">
                                    <option value="">-- Sila Pilih Peralatan --</option>
                                </select>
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
            @php
                $fishingEquipmentsGroup = collect();
            @endphp
            <select name="kumpulan_peralatan[]" class="form-select group-select">
                <option value="">-- Sila Pilih Kumpulan --</option>
                @forelse ($fishingEquipmentsGroup as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @empty
                @endforelse
            </select>
        </td>
        <td>
            <select name="nama_peralatan[]" class="form-select equipment-select">
                <option value="">-- Sila Pilih Peralatan --</option>
            </select>
        </td>
        <td style="max-width:130px;">
            <input type="number" min="0" step="1" name="kuantiti[]" class="form-control text-end" value="1">
        </td>
        <td>
            <input type="text" name="catatan[]" class="form-control" placeholder="Catatan (jika ada)">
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(function() {
        const $tbody = $('#peralatan-table tbody');
        const routeUrl = "{{-- route('PP-GE-01-B.PemeriksaanLPI.lpi-getEquipment') --}}";

        // When any group's select changes (works for dynamic rows too)
        $tbody.on('change', '.group-select', function() {
            const groupId = $(this).val();
            const $row = $(this).closest('tr');
            const $equip = $row.find('.equipment-select');

            // reset equipment dropdown
            $equip.empty().append('<option value="">-- Sila Pilih Peralatan --</option>');

            if (!groupId) return;

            $.ajax({
                url: routeUrl,
                type: 'GET',
                data: {
                    group_id: groupId
                }, // <<< send the selected group id
                success: function(data) {
                    $.each(data, function(id, name) {
                        $equip.append('<option value="' + id + '">' + name + '</option>');
                    });

                    // Re-select old value if present (useful on validation redirects)
                    const selected = $equip.data('selected');
                    if (selected) {
                        $equip.val(String(selected));
                    }
                },
                error: function() {
                    alert('Gagal memuat senarai peralatan.');
                }
            });
        });

        // Hydrate existing rows on load (if old values exist)
        $tbody.find('tr').each(function() {
            const $row = $(this);
            const $group = $row.find('.group-select');
            const $equip = $row.find('.equipment-select');
            if ($group.val()) {
                $group.trigger('change'); // will fetch and then auto-select via data-selected
            }
        });
    });
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(function() {
        const $wrapper = $('#additionalWrapper');
        const $field = $('#additional_equipment_id');
        const $star = $('.star[data-star="additional_equipment_id"]');

        $('#toggleAdditionalBtn').on('click', function() {
            if ($wrapper.is(':visible')) {
                $wrapper.hide();
                $field.removeAttr('required').val('');
                $star.hide();
            } else {
                $wrapper.show();
                $field.attr('required', true);
                $star.show();
            }
        });
    });
</script>
