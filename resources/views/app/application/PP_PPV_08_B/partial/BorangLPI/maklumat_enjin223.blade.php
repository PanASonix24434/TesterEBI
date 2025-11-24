@php
    /** @var \App\Models\PP_PPV_04_B\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn(string $field, $default = null) => old($field, optional($inspectionLpi)->{$field} ?? $default);
    $pevSelected = (string) $getValue('has_pev');
    $pevAdditionalSelected = (string) $getValue('has_pev_additional');
    $hasGenerator = (string) $getValue('has_generator');
    $additionalFields = [
        'engine_brand_additional',
        'engine_model_additional',
        'engine_has_turbo_additional',
        'turbo_hp_additional',
        'engine_no_additional',
        'has_pev_additional',
        'pev_no_additional',
    ];
    $additionalOpen = false;
    foreach ($additionalFields as $field) {
        $value = $getValue($field);
        if ($value !== null && $value !== '') {
            $additionalOpen = true;
            break;
        }
    }
@endphp

<section id="maklumat-enjin" class="mb-4">
    <h5 class="fw-bold mb-0">Maklumat Enjin</h5>
    <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
    <hr class="mb-0 mt-2">
</section>

<table class="table-borderless mt-3 table border">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Spesifikasi</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="table-primary"> Jenama<span class="text-danger">*</span> </td>
            <td>
                <select name="engine_brand" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach (['Cummins', 'Nissan', 'Hino', 'Mitsubishi', 'Weichai', 'Yanmar'] as $brand)
                        <option value="{{ $brand }}" @selected($getValue('engine_brand') === $brand)>{{ strtoupper($brand) }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td class="table-primary"> Model<span class="text-danger">*</span> </td>
            <td>
                <input type="text" name="engine_model" class="form-control" placeholder="Model" value="{{ $getValue('engine_model') }}">
            </td>
        </tr>
        <tr>
            <td class="table-primary"> Turbo<span class="text-danger">*</span> </td>
            <td>
                <select name="engine_has_turbo" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected($getValue('engine_has_turbo') == '1')>Ada</option>
                    <option value="0" @selected($getValue('engine_has_turbo') == '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="table-primary"> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
            <td>
                <input type="number" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)" value="{{ $getValue('turbo_hp') }}">
            </td>
        </tr>
        <tr>
            <td class="table-primary"> No. Enjin<span class="text-danger">*</span> </td>
            <td>
                <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin" value="{{ $getValue('engine_no') }}">
            </td>
        </tr>
        <tr>
            <td class="table-primary"> Penandaan Enjin Vesel (PEV) </td>
            <td>
                <select name="has_pev" id="has_pev" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected($pevSelected === '1')>Ada</option>
                    <option value="0" @selected($pevSelected === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr id="pev_no_row" style="{{ $pevSelected === '1' ? '' : 'display:none;' }}">
            <td class="table-primary"> No. PEV<span class="text-danger">*</span> </td>
            <td>
                <input type="text" name="pev_no" id="pev_no" class="form-control" placeholder="No. PEV" value="{{ $getValue('pev_no') }}">
            </td>
        </tr>

    </tbody>
</table>

<!-- Gambar Enjin -->
<div class="mt-8">
    <h5 class="mt-5">Gambar Enjin</h5>
</div>
<table class="table-borderless mt-3 table border">
    <tbody>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Enjin <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="engine_picture_path" class="form-control" @if(empty(optional($inspectionLpi)->engine_picture_path)) required @endif>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
            <td>
                <input type="file" name="engine_no_picture_path" class="form-control" @if(empty(optional($inspectionLpi)->engine_no_picture_path)) required @endif>
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
            <td>
                <input type="file" name="pev_no_picture_comment" class="form-control">
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 5MB setiap fail.</small>
            </td>
        </tr>
        <tr>
            <td style="width: 23%;" class="table-primary">Gambar Turbo</td>
            <td>
                <input type="file" name="turbo_picture_path" class="form-control">
                <small class="text-muted">Format dibenarkan: PDF, JPG, JPEG, PNG. Maksimum 10MB setiap fail.</small>

            </td>
        </tr>

    </tbody>
</table>
<div class="d-flex justify-content-start mb-2">
    <button type="button" id="toggle-engine-additional" class="btn btn-outline-primary btn-sm">
        <i class="fa fa-plus"></i> Enjin Tambahan
    </button>
</div>

{{-- Hidden by default; auto-open if old input exists --}}
<div id="engine-additional" class="d-none" data-open="{{ $additionalOpen ? '1' : '0' }}">

    <section id="maklumat-enjin" class="mb-4">
        <h5 class="fw-bold mb-0">Maklumat Enjin (Tambahan)</h5>
        <small class="text-muted">Spesifikasi enjin, kuasa kuda, nombor siri</small>
        <hr class="mb-0 mt-2">
    </section>

    <table class="table-borderless mt-3 table border">
        <thead class="table-primary">
            <tr>
                <td style="width:23%;">Spesifikasi</td>
                <td>Semasa Diperiksa</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="table-primary">Jenama <span class="text-danger">*</span></td>
                <td>
                    <select name="engine_brand_additional" class="form-select" data-required>
                        <option value="">Sila Pilih</option>
                        @foreach (['Cummins', 'Nissan', 'Hino', 'Mitsubishi', 'Weichai', 'Yanmar'] as $b)
                            <option value="{{ $b }}" @selected($getValue('engine_brand_additional') === $b)>{{ strtoupper($b) }}</option>
                        @endforeach
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Model <span class="text-danger">*</span></td>
                <td><input type="text" name="engine_model_additional" class="form-control" value="{{ $getValue('engine_model_additional') }}"
                        data-required></td>
            </tr>
            <tr>
                <td class="table-primary">Turbo <span class="text-danger">*</span></td>
                <td>
                    <select name="engine_has_turbo_additional" class="form-select" data-required>
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected($getValue('engine_has_turbo_additional') == '1')>Ada</option>
                        <option value="0" @selected($getValue('engine_has_turbo_additional') == '0')>Tiada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Kuasa Kuda (hp) <span class="text-danger">*</span></td>
                <td><input type="number" name="turbo_hp_additional" class="form-control" value="{{ $getValue('turbo_hp_additional') }}" data-required>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No. Enjin <span class="text-danger">*</span></td>
                <td><input type="text" name="engine_no_additional" class="form-control" value="{{ $getValue('engine_no_additional') }}"
                        data-required></td>
            </tr>
            <tr>
                <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                <td>
                    <select name="has_pev_additional" id="has_pev_additional" class="form-select">
                        <option value="">Sila Pilih</option>
                        <option value="1" @selected($pevAdditionalSelected === '1')>Ada</option>
                        <option value="0" @selected($pevAdditionalSelected === '0')>Tiada</option>
                    </select>
                </td>
            </tr>

            <tr id="pev_no_row_additional" style="{{ $pevAdditionalSelected === '1' ? '' : 'display:none;' }}">
                <td class="table-primary">No. PEV <span class="text-danger">*</span></td>
                <td>
                    <input type="text" name="pev_no_additional" id="pev_no_additional" class="form-control"
                        value="{{ $getValue('pev_no_additional') }}">
                </td>
            </tr>

        </tbody>
    </table>

    <h6 class="mt-4">Gambar Enjin (Tambahan)</h6>
    <table class="table-borderless mt-3 table border">
        <tbody>
            <tr>
                <td style="width:23%;" class="table-primary">Gambar Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_picture_path_additional" class="form-control" data-required>
                    <small class="text-muted">PDF, JPG, JPEG, PNG. Maks 5MB/fail.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" name="engine_no_picture_path_additional" class="form-control" data-required>
                    <small class="text-muted">PDF, JPG, JPEG, PNG. Maks 5MB/fail.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
                <td><input type="file" name="pev_no_picture_comment_additional" class="form-control"></td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Turbo</td>
                <td><input type="file" name="turbo_picture_path_additional" class="form-control"></td>
            </tr>

        </tbody>
    </table>
</div>

<div class="mt-8">
    <h5 class="mt-5">Generator</h5>
</div>

<table class="table-borderless mt-3 table border">
    <tbody>
        <tr>
            <td style="width: 25%;" class="table-primary">
                Generator <span class="text-danger">*</span>
            </td>
            <td>
                <select name="has_generator" id="has_generator" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected($hasGenerator === '1')>Ada</option>
                    <option value="0" @selected($hasGenerator === '0')>Tiada</option>
                </select>
            </td>
        </tr>

        <!-- Add id + hidden here -->
        <tr id="gen_units_row" @if($hasGenerator !== '1') hidden @endif>
            <td class="table-primary">Bilangan Generator <span class="text-danger">*</span></td>
            <td>
                <input type="number" name="generator_units" min="1" max="12" step="1" value="{{ $getValue('generator_units', 1) }}" class="form-control" id="generator_units"
                    placeholder="cth: 2">
            </td>
        </tr>
    </tbody>
</table>

<!-- Container jadual dinamik -->
<div id="generator_tables" class="d-none"></div>

<!-- Template jadual satu unit -->
<template id="generator-table-template">
    <div class="mb-3 rounded border p-3 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">Generator Unit <span class="gen-index"></span></h6>
            <button type="button" class="btn btn-sm btn-danger gen-remove" title="Buang unit">
                <i class="fa fa-trash"></i>
            </button>
        </div>

        <table class="table-borderless mt-2 table border">
            <thead class="table-primary">
                <tr>
                    <td style="width:23%;">Spesifikasi</td>
                    <td>Semasa Diperiksa</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="table-primary">Jenama <span class="text-danger">*</span></td>
                    <td>
                        <select name="generators[__INDEX__][engine_brand]" class="form-select gen-req">
                            <option value="">Sila Pilih</option>
                            <option value="Cummins">CUMMINS</option>
                            <option value="Nissan">NISSAN</option>
                            <option value="Hino">HINO</option>
                            <option value="Mitsubishi">MITSUBISHI</option>
                            <option value="Weichai">WEICHAI</option>
                            <option value="Yanmar">YANMAR</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td class="table-primary">Model <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="generators[__INDEX__][engine_model]" class="form-control gen-req" placeholder="Model">
                    </td>
                </tr>

                <tr>
                    <td class="table-primary">Turbo <span class="text-danger">*</span></td>
                    <td>
                        <select name="generators[__INDEX__][engine_has_turbo]" class="form-select gen-req">
                            <option value="">Sila Pilih</option>
                            <option value="1">Ada</option>
                            <option value="0">Tiada</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td class="table-primary">Kuasa Kuda (Kwatt) <span class="text-danger">*</span></td>
                    <td>
                        <input type="number" min="1" name="generators[__INDEX__][engine_hp]" class="form-control gen-req"
                            placeholder="Kuasa Kuda (hp)">
                    </td>
                </tr>

                <tr>
                    <td class="table-primary">No. Enjin <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="generators[__INDEX__][engine_no]" class="form-control gen-req" placeholder="No. Enjin">
                    </td>
                </tr>

                <tr>
                    <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                    <td>
                        <select name="generators[__INDEX__][has_pev]" class="form-select has-pev">
                            <option value="">Sila Pilih</option>
                            <option value="1">Ada</option>
                            <option value="0">Tiada</option>
                        </select>
                    </td>
                </tr>

                <tr class="pev-no-row d-none">
                    <td class="table-primary">No. PEV <span class="text-danger">*</span></td>
                    <td>
                        <input type="text" name="generators[__INDEX__][pev_no]" class="form-control pev-no-input" placeholder="No. PEV">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

@push('scripts')
    <script>
        $(function() {
            console.log('jQuery loaded:', $.fn.jquery);

            /* ================= Utilities ================= */
            function togglePair($select, $row, $input) {
                if ($select.val() === '1') {
                    $row.removeClass('d-none').show();
                    $input.attr('required', true);
                } else {
                    $row.addClass('d-none').hide();
                    $input.removeAttr('required').val('');
                }
            }

            function initFixedPair(selectId, rowId, inputId) {
                const $sel = $(selectId),
                    $row = $(rowId),
                    $inp = $(inputId);
                if ($sel.length && $row.length && $inp.length) {
                    togglePair($sel, $row, $inp); // on load
                    $sel.on('change', () => togglePair($sel, $row, $inp)); // on change
                }
            }

            /* ================= Main + Additional Engine PEV ================= */
            initFixedPair('#has_pev', '#pev_no_row', '#pev_no');
            initFixedPair('#has_pev_additional', '#pev_no_row_additional', '#pev_no_additional');

            /* ================= Toggle Additional Engine Section ================= */
            const $btnAdd = $('#toggle-engine-additional');
            const $boxAdd = $('#engine-additional');

            function setAdditionalState(show) {
                console.log('toggle additional ->', show);
                $boxAdd.toggleClass('d-none', !show);
                $boxAdd.find('input, select, textarea').prop('disabled', !show);
                $boxAdd.find('[data-required]').prop('required', show);

                if (show) {
                    // re-evaluate PEV row inside additional
                    const $sel = $('#has_pev_additional');
                    const $row = $('#pev_no_row_additional');
                    const $inp = $('#pev_no_additional');
                    if ($sel.length && $row.length && $inp.length) togglePair($sel, $row, $inp);
                } else {
                    $('#pev_no_row_additional').addClass('d-none').hide();
                    $('#pev_no_additional').removeAttr('required').val('');
                }
            }

            // init from old() value
            setAdditionalState(String($boxAdd.data('open')) === '1');
            // button click
            $btnAdd.on('click', function() {
                setAdditionalState($boxAdd.hasClass('d-none'));
            });

            /* ================= Generators ================= */
            const $hasGenSel = $('#has_generator');
            const $unitsRow = $('#gen_units_row');
            const $unitsInp = $('#generator_units');
            const $wrap = $('#generator_tables');
            const $tmpl = $('#generator-table-template');

            const hasGenerator = () => $hasGenSel.val() === '1';

            function toggleGeneratorSection() {
                const on = hasGenerator();
                $unitsRow.prop('hidden', !on);
                if ($unitsInp.length) $unitsInp.prop('required', on);

                $wrap.toggleClass('d-none', !on);
                $wrap.find('.gen-req').prop('required', on);

                if (!on) {
                    $wrap.empty();
                } else if (!$wrap.children().length) {
                    adjustUnitCount(parseInt($unitsInp.val() || '1', 10));
                }
            }

            function createUnitCard(index) {
                const $node = $($tmpl.html());
                $node.attr('data-gen-index', index);
                $node.find('.gen-index').text(index + 1);

                // Fix name attributes
                $node.find('input, select, textarea').each(function() {
                    const $el = $(this);
                    const name = $el.attr('name');
                    if (name) $el.attr('name', name.replace('__INDEX__', index));
                });

                // PEV toggle inside generator unit
                const $pevSelect = $node.find('.has-pev');
                const $pevRow = $node.find('.pev-no-row');
                const $pevInput = $node.find('.pev-no-input');

                function toggleGenPev() {
                    togglePair($pevSelect, $pevRow, $pevInput);
                }
                toggleGenPev();
                $pevSelect.on('change', toggleGenPev);

                // Remove unit
                $node.find('.gen-remove').on('click', function() {
                    $node.remove();
                    renumber();
                    if ($unitsInp.length) {
                        $unitsInp.val($wrap.find('[data-gen-index]').length || 1);
                    }
                });

                return $node;
            }

            function adjustUnitCount(target) {
                if (!hasGenerator()) return;
                target = parseInt(target, 10);
                if (isNaN(target) || target < 1) target = 1;
                if (target > 12) target = 12;

                const current = $wrap.find('[data-gen-index]').length;

                // add
                for (let i = current; i < target; i++) {
                    $wrap.append(createUnitCard(i));
                }
                // remove
                for (let i = current - 1; i >= target; i--) {
                    $wrap.find('[data-gen-index="' + i + '"]').remove();
                }

                renumber();
                if (hasGenerator()) $wrap.find('.gen-req').prop('required', true);
            }

            function renumber() {
                $wrap.find('[data-gen-index]').each(function(newIdx) {
                    const $card = $(this);
                    $card.attr('data-gen-index', newIdx);
                    $card.find('.gen-index').text(newIdx + 1);

                    $card.find('input, select, textarea').each(function() {
                        const $el = $(this);
                        const name = $el.attr('name');
                        if (name) {
                            $el.attr('name', name.replace(/generators\[\d+\]/, 'generators[' + newIdx + ']'));
                        }
                    });
                });
            }

            // events
            $hasGenSel.on('change', toggleGeneratorSection);
            $unitsInp.on('input', function() {
                adjustUnitCount($(this).val());
            });

            // init
            toggleGeneratorSection();
        });
    </script>
@endpush





{{-- @php
    /** @var \App\Models\Ppv04bInspectionLpi|null $inspectionLpi */
    $inspectionLpi = $inspectionLpi ?? null;
    $getValue = fn (string $field) => old($field, optional($inspectionLpi)->{$field});
@endphp

<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <td style="width: 23%;">Spesifikasi</td>
            <td>Semasa Diperiksa</td>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Jenama<span class="text-danger">*</span></td>
            <td>
                <select name="engine_brand" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    @foreach (['Cummins', 'Nissan', 'Hino', 'Mitsubishi', 'Weichai', 'Yanmar'] as $brand)
                        <option value="{{ $brand }}" @selected($getValue('engine_brand') === $brand)>{{ strtoupper($brand) }}</option>
                    @endforeach
                </select>
            </td>
        </tr>
        <tr>
            <td>Model<span class="text-danger">*</span></td>
            <td>
                <input type="text" name="engine_model" class="form-control" placeholder="Model" value="{{ $getValue('engine_model') }}">
            </td>
        </tr>
        <tr>
            <td>Turbo<span class="text-danger">*</span></td>
            <td>
                <select name="engine_has_turbo" class="form-select" required>
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('engine_has_turbo') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('engine_has_turbo') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Kuasa Kuda (hp)<span class="text-danger">*</span></td>
            <td>
                <input type="number" step="0.01" name="turbo_hp" class="form-control" placeholder="Kuasa Kuda (hp)" value="{{ $getValue('turbo_hp') }}">
            </td>
        </tr>
        <tr>
            <td>No. Enjin<span class="text-danger">*</span></td>
            <td>
                <input type="text" name="engine_no" class="form-control" placeholder="No. Enjin" value="{{ $getValue('engine_no') }}">
            </td>
        </tr>
        <tr>
            <td>Penandaan Enjin Vesel (PEV)</td>
            <td>
                <select name="has_pev" class="form-select">
                    <option value="">Sila Pilih</option>
                    <option value="1" @selected((string) $getValue('has_pev') === '1')>Ada</option>
                    <option value="0" @selected((string) $getValue('has_pev') === '0')>Tiada</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>No. PEV<span class="text-danger">*</span></td>
            <td>
                <input type="text" name="pev_no" class="form-control" placeholder="No. PEV" value="{{ $getValue('pev_no') }}">
            </td>
        </tr>
    </tbody>
</table>

<!-- Gambar Enjin -->
<div class="mt-8">
    <h5 class="mt-5">Gambar Enjin</h5>
</div>
@php
    $engineFiles = [
        'engine_picture_path' => ['label' => 'Gambar Enjin', 'required' => true],
        'engine_no_picture_path' => ['label' => 'Gambar No. Enjin', 'required' => true],
        'pev_no_picture_comment' => ['label' => 'Gambar Penanda Enjin Vesel (PEV)', 'required' => false],
        'turbo_picture_path' => ['label' => 'Gambar Turbo', 'required' => false],
        'generator_picture_path' => ['label' => 'Gambar Generator', 'required' => false],
    ];
@endphp
<table class="table table-bordered mt-3">
    <tbody>
        @foreach ($engineFiles as $field => $config)
            @php
                $path = optional($inspectionLpi)->{$field};
                $requireUpload = $config['required'] && empty($path);
            @endphp
            <tr>
                <td style="width: 23%;">
                    {{ $config['label'] }}
                    @if ($config['required'])
                        <span class="text-danger">*</span>
                    @endif
                </td>
                <td>
                    <input type="file" name="{{ $field }}" class="form-control" @if($requireUpload) required @endif>
                    @if ($path)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $path) }}" target="_blank">Lihat fail yang dimuat naik</a>
                        </div>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table> --}}
