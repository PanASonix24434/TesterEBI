<section id="maklumat-peralatan" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Peralataaaan</h5>
    <small class="text-muted">Senarai peralatan umum yang digunakan</small>
    <hr class="mb-0 mt-2">
</section>

<div class="responsive m-0 rounded border p-0">
    <table class="table-borderless m-0 table"></table>
    <table class="table-borderless m-0 table p-0 align-middle">
        <tbody>
            <!-- Peralatan Utama -->
            <tr>
                <th style="width: 30%;">Peralatan Utama <span class="text-danger">*</span></th>
                <td>
                    <select id="main_equipment_id" name="main_equipment_id" class="form-select" required>
                        <option value="" selected disabled>Sila pilih peralatan utama</option>
                        <option value="engine">Enjin</option>
                        <option value="navsys">Sistem Navigasi</option>
                        <option value="radar">Radar</option>
                    </select>
                </td>
            </tr>

            <!-- Peralatan Tambahan (hidden by default) -->
            <tr id="additionalWrapper" style="display:none;">
                <th>
                    Peralatan Tambahan
                    {{-- show/hide star together with field --}}
                    <span class="text-danger star" data-star="additional_equipment_id" style="display:none">*</span>
                </th>
                <td>
                    <select id="additional_equipment_id" name="additional_equipment_id" class="form-select">
                        <option value="" selected disabled>Sila pilih peralatan tambahan</option>
                        <option value="radio">Radio</option>
                        <option value="gps">GPS</option>
                        <option value="fishfinder">Fish Finder</option>
                    </select>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<button type="button" id="toggleAdditionalBtn" class="btn btn-outline-primary mt-5">
    <i class="fa fa-plus"></i> Peralatan Tambahan
</button>

<hr>

<!-- Field: Ada Item Ditemui Semasa Pemeriksaan? -->
<div class="mb-3 mt-3">
    <label class="form-label d-block">
        Adakah terdapat peralatan lain ditemui semasa pemeriksaan?
        <span class="text-danger">*</span>
    </label>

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
        <div class="responsive m-0 rounded border p-0">
            <table class="table-borderless mb-0 table align-middle" id="peralatan-table">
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
                                    <input type="number" min="0" step="1" name="kuantiti[]" class="form-control text-end"
                                        value="{{ old('kuantiti.' . $i, 1) }}">
                                </td>

                                <td>
                                    <input type="text" name="catatan[]" class="form-control" value="{{ old('catatan.' . $i) }}">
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
            <select name="kumpulan_peralatan[]" class="form-select group-select">
                <option value="">-- Sila Pilih Kumpulan --</option>
                @foreach ($fishingEquipmentsGroup as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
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

{{-- ✅ Preloaded groups + children from controller --}}
<script>
    window.lpiEquipmentGroups = @json($groups);
</script>

{{-- ✅ jQuery ONCE (remove other imports from layout/partials if any) --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(function() {
        const $section = $('#peralatan-section');

        // 🔒 Prevent double init
        if ($section.data('initialized') === 1) return;
        $section.data('initialized', 1);

        const $tbody = $('#peralatan-table tbody');
        const tpl = document.querySelector('#peralatan-row-template');
        const groups = window.lpiEquipmentGroups || [];

        function populateEquipment($row, groupId) {
            const $equip = $row.find('.equipment-select');
            $equip.empty().append('<option value="">-- Sila Pilih Peralatan --</option>');

            if (!groupId) return;

            const group = groups.find(g => String(g.id) === String(groupId));
            if (!group || !group.children) return;

            group.children.forEach(child => {
                $equip.append(
                    $('<option>', {
                        value: child.id,
                        text: child.name
                    })
                );
            });

            const selected = $equip.data('selected');
            if (selected) $equip.val(String(selected));
        }

        // ---------- Dynamic rows ----------
        function addRow() {
            const clone = tpl.content.cloneNode(true);
            const row = clone.querySelector('tr');

            row.id = 'peralatan-row-' + Date.now() + '-' + Math.random().toString(16).slice(2);

            $tbody.append(row);
            reindex();
        }

        function reindex() {
            $tbody.find('tr').each(function(idx) {
                $(this).find('.bil').text(idx + 1);
            });
        }

        function sectionIsVisible() {
            return !$section.hasClass('d-none');
        }

        function ensureAtLeastOneRow() {
            if (sectionIsVisible() && $tbody.children().length === 0) {
                addRow();
            } else {
                reindex();
            }
        }

        // One click handler only
        $(document)
            .off('click.peralatan', '#add-row')
            .on('click.peralatan', '#add-row', function(e) {
                e.preventDefault();
                addRow();
            });

        // Delete row
        $tbody.on('click', '.delete-row', function() {
            $(this).closest('tr').remove();
            reindex();
            if ($tbody.children().length === 0) ensureAtLeastOneRow();
        });

        // Group change -> populate equipment
        $tbody.on('change', '.group-select', function() {
            const groupId = $(this).val();
            const $row = $(this).closest('tr');
            populateEquipment($row, groupId);
        });

        // ---------- Show/Hide "Ada Item?" ----------
        const $rYes = $('#ada_item_ya');
        const $rNo = $('#ada_item_tidak');

        function setDisabledInside($el, disabled) {
            $el.find('input, select, textarea, button').prop('disabled', disabled);
        }

        function toggleSection() {
            const show = $rYes.is(':checked');
            $section.toggleClass('d-none', !show);
            setDisabledInside($section, !show);
            if (show) ensureAtLeastOneRow();
        }

        toggleSection();
        $rYes.on('change', toggleSection);
        $rNo.on('change', toggleSection);

        // Hydrate old rows
        $tbody.find('tr').each(function() {
            const $row = $(this);
            const groupId = $row.find('.group-select').val();
            if (groupId) populateEquipment($row, groupId);
        });

        const obs = new MutationObserver(reindex);
        obs.observe($tbody[0], {
            childList: true
        });

        ensureAtLeastOneRow();

        // ---------- Toggle Peralatan Tambahan ----------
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
