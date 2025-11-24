<div class="tab-pane fade {{($active ?? false) ? 'show active' : ''}}" id="inspection-peralatan" role="tabpanel" aria-labelledby="inspection-peralatan-tab">

    <section id="maklumat-peralatan" class="mb-4">
        <h5 class="fw-bold mb-0">Maklumat Peralatan</h5>
        <small class="text-muted">Senarai peralatan umum yang digunakan</small>
        <hr class="mb-0 mt-2">
    </section>
    <form id="butiran_pemilik" action="POST">
        <input type="hidden" name="form_type" value="maklumat_peralatan">

        <div class="rounded border">

            <table class="table-borderless m-0 table p-0 align-middle">
                <tbody>
                    <!-- Peralatan Utama -->
                    <tr>
                        <th style="width: 30%;" class="table-primary">Peralatan Utama <span class="text-danger">*</span></th>
                        <td>
                            <select id="main_item" name="main_item" class="form-select select2bs5" required>
                                <option value="" >Sila pilih peralatan utama</option>
                                <option value="engine" {{ $inspection?->Item?->main_item === 'engine' ? 'selected' : '' }}>Enjin</option>
                                <option value="navsys" {{ $inspection?->Item?->main_item === 'navsys' ? 'selected' : '' }}>Sistem Navigasi</option>
                                <option value="radar" {{ $inspection?->Item?->main_item === 'radar' ? 'selected' : '' }}>Radar</option>
                            </select>
                            <span id="main_item_error" class="text-danger d-block mt-1" role="alert">
                                @error('main_item')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>

                    <!-- Peralatan Tambahan (hidden by default) -->
                    <tr id="additionalWrapper" style="{{ $inspection?->Item?->extra_item ? '' : 'display:none;' }}">
                        <th class="table-primary">Peralatan Tambahan <span class="text-danger">*</span></th>
                        <td>
                            <select id="extra_item" name="extra_item" class="form-select select2bs5">
                                <option value="" >Sila pilih peralatan tambahan</option>
                                <option value="radio" {{ $inspection?->Item?->extra_item === 'radio' ? 'selected' : '' }}>Radio</option>
                                <option value="gps" {{ $inspection?->Item?->extra_item === 'gps' ? 'selected' : '' }}>GPS</option>
                                <option value="fishfinder" {{ $inspection?->Item?->extra_item === 'fishfinder' ? 'selected' : '' }}>Fish Finder</option>
                            </select>
                            <span id="extra_item_error" class="text-danger d-block mt-1" role="alert">
                                @error('extra_item')
                                    <strong>{{ $message }}</strong>
                                @enderror
                            </span>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>
        <input type="hidden" name="extra_item_enabled" id="extra_item_enabled" value="{{ $inspection?->Item?->extra_item ? '1' : '0' }}">

        @if(!$readonly)
            <button type="button" id="toggleAdditionalBtn" class="btn btn-sm mt-5 {{ $inspection?->Item?->extra_item ? 'btn-outline-danger' : 'btn-outline-primary' }}">
                <i class="fa {{ $inspection?->Item?->extra_item ? 'fa-trash' : 'fa-plus' }}"></i> Peralatan Tambahan
            </button>
        @endif

        <hr>

        <div class="mb-3 mt-3">
            <label class="form-label d-block">Adakah terdapat peralatan lain ditemui semasa pemeriksaan? <span
                    class="text-danger">*</span></label>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="has_other_item" id="ada_item_ya" value="1"
                    {{ $inspection?->Item?->has_other_item == 1 ? 'checked' : '' }} required>
                <label class="form-check-label" for="ada_item_ya">Ya</label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="has_other_item" id="ada_item_tidak" value="0"
                    {{ ($inspection?->Item?->has_other_item ?? 0) == 0 ? 'checked' : '' }} required>
                <label class="form-check-label" for="ada_item_tidak">Tidak</label>
            </div>
        </div>
        <span id="has_other_item_error" class="text-danger d-block mt-1" role="alert">
            @error('has_other_item')
                <strong>{{ $message }}</strong>
            @enderror
        </span>

        <div id="peralatan-section" class="mb-3">
            <hr>

            <div class="mb-3">
                <table id="peralatan-table" class="table table-borderless border mb-0 align-middle w-100">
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
                        @foreach ($inspection?->Item?->other_item ?? [] as $index => $item)
                            <tr>
                                <td class="bil"></td>
                                <td>
                                    <select name="other_item[{{ $index }}][kumpulan]" class="form-select group-select select2bs5">
                                        <option value="">-- Sila Pilih Kumpulan --</option>
                                        @foreach ($fishingEquipmentsGroup as $id => $name)
                                            <option value="{{ $id }}"
                                                {{ $item['kumpulan'] == $id ? 'selected' : '' }}>
                                                {{ $name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span id="other_item_{{ $index }}_kumpulan_error" class="text-danger d-block mt-1" role="alert">
                                        @error('has_other_item')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>

                                <td>
                                    <select name="other_item[{{ $index }}][nama]" class="form-select equipment-select select2bs5"
                                        data-selected="{{ $item['nama'] }}">
                                        <option value="">-- Sila Pilih Peralatan --</option>
                                    </select>
                                    <span id="other_item_{{ $index }}_nama_error" class="text-danger d-block mt-1" role="alert">
                                        @error('has_other_item')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td style="max-width:130px;">
                                    <input type="number" min="0" step="1" name="other_item[{{ $index }}][kuantiti]"
                                        class="form-control form-control text-end" value="{{ $item['kuantiti'] }}">

                                    <span id="other_item_{{ $index }}_kuantiti_error" class="text-danger d-block mt-1" role="alert">
                                        @error('has_other_item')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td>
                                    <input type="text" name="other_item[{{$index}}][catatan]" class="form-control form-control"
                                        value="{{ $item['catatan'] }}">
                                    
                                    <span id="other_item_{{ $index }}_catatan_error" class="text-danger d-block mt-1" role="alert">
                                        @error('has_other_item')
                                            <strong>{{ $message }}</strong>
                                        @enderror
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm delete-row"
                                        aria-label="Padam baris">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2">

                <button type="button" class="btn btn-outline-primary" id="add-row">
                    + Tambah Baris
                </button>
            </div>

        </div>
    </form> 
    @if(!$readonly)
        <div class="d-flex justify-content-center gap-3 mt-4">
            <button type="button" class="btn btn-info btn-sm" onclick="nextTab('{{$prevtab}}')">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            
            <button type="button" class="btn btn-primary btn-sm" onclick="nextTab('{{$nexttab}}')"> 
                    Teruskan <i class="fas fa-arrow-right"></i>                    
            </button>
            
        </div>
    @endif

    <!-- Template (hidden) -->
    <template id="peralatan-row-template">
        <tr>
            <td class="bil"></td>
            <td>
                <select name="other_item[0][kumpulan]" class="form-select group-select select2bs5">
                    <option value="">-- Sila Pilih Kumpulan --</option>
                    @foreach ($fishingEquipmentsGroup as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
                <span id="other_item_0_kumpulan_error" class="text-danger d-block mt-1" role="alert">
                    @error('has_other_item')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </td>
            <td>
                <select name="other_item[0][nama]" class="form-select equipment-select select2bs5">
                    <option value="">-- Sila Pilih Peralatan --</option>
                </select>
                <span id="other_item_0_nama_error" class="text-danger d-block mt-1" role="alert">
                    @error('has_other_item')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </td>
            <td style="max-width:130px;">
                <input type="number" min="0" step="1" name="other_item[0][kuantiti]" class="form-control text-end"
                    value="1">
                <span id="other_item_0_kuantiti_error" class="text-danger d-block mt-1" role="alert">
                    @error('has_other_item')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </td>
            <td>
                <input type="text" name="other_item[0][catatan]" class="form-control" placeholder="Catatan (jika ada)">
                <span id="other_item_0_catatan_error" class="text-danger d-block mt-1" role="alert">
                    @error('has_other_item')
                        <strong>{{ $message }}</strong>
                    @enderror
                </span>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger delete-row" aria-label="Padam baris">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
    </template>
</div>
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

            $('#peralatan-table tr:last .select2bs5').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
        }

        function reindex() {
            tableBody.querySelectorAll('tr').forEach((tr, idx) => {
                const bilCell = tr.querySelector('.bil');
                if (bilCell) bilCell.textContent = idx + 1;

                tr.querySelectorAll('select, input').forEach(el => {
                    el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
                });

                // Update error span ids
                tr.querySelectorAll('span[id]').forEach(span => {
                    const oldId = span.id;
                    const newId = oldId.replace(/_\d+_/, `_${idx}_`);
                    span.id = newId;
                });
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

    document.addEventListener("DOMContentLoaded", function () {
        const $tbody = $('#peralatan-table tbody');
        const routeUrl = "{{ route($prefix_route.'equipmentlpi',['group'=>'__group__']) }}";

        // When any group's select changes (works for dynamic rows too)
        $tbody.on('change', '.group-select', function() {
            const groupId = $(this).val();
            const $row = $(this).closest('tr');
            const $equip = $row.find('.equipment-select');

            // reset equipment dropdown
            $equip.empty().append('<option value="">-- Sila Pilih Peralatan --</option>');

            if (!groupId) return;

            $.ajax({
                url: routeUrl.replace('__group__',groupId),
                type: 'GET',
                success: function(data) {
                    $.each(data, function(id, name) {
                        $equip.append('<option value="' + id + '">' + name +
                            '</option>');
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
                $group.trigger('change'); 
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const $wrapper = $('#additionalWrapper');
        const $field = $('#additional_equipment_id');
        const $star = $('.star[data-star="additional_equipment_id"]');
        const $hidden = $('#extra_item_enabled'); 

        $('#toggleAdditionalBtn').on('click', function() {
            let btn = $(this);
            let icon = btn.find('i');
            if ($wrapper.is(':visible')) {
                $wrapper.hide();
                $field.removeAttr('required').val('');
                $hidden.val('0'); 
                btn.removeClass('btn-outline-danger').addClass('btn-outline-primary');
                icon.removeClass('fa-trash').addClass('fa-plus');
                btn.contents().last()[0].textContent = ' Peralatan Tambahan';
                $star.hide();
            } else {
                $wrapper.show();
                $field.attr('required', true);
                $hidden.val('1');
                btn.removeClass('btn-outline-primary').addClass('btn-outline-danger');
                icon.removeClass('fa-plus').addClass('fa-trash');
                btn.contents().last()[0].textContent = ' Peralatan Tambahan';
                $star.show();
            }
        });
    });
</script>
