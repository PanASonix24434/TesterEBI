  @php
    $inspectionReportTwo = $reportTwo ?? null;
    $engineBrandTwo = old('engine_brand_two', optional($inspectionReportTwo)->engine_brand_two);
    $hasTurboTwo = old('has_turbo_two', optional($inspectionReportTwo)->has_turbo_two);
    $isBrandNewTwo = old('is_brand_new_two', optional($inspectionReportTwo)->is_brand_new_two);
    $enginePevTwo = old('engine_pev_two', optional($inspectionReportTwo)->engine_pev_two);
@endphp

      <div class="mb-3">
    <h5 class="mb-0">Butiran Enjin</h5>
    <small class="text-muted">Sila lengkapkan maklumat enjin vesel di bawah.</small>
    <hr>

  <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Jenama</td>
                <td>
                    <select name="engine_brand_two" id="engine_brand_two" class="form-control">
                        <option disabled {{ $engineBrandTwo ? '' : 'selected' }}>Sila pilih</option>
                        <option value="Honda" {{ $engineBrandTwo === 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Yamaha" {{ $engineBrandTwo === 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                        <option value="Others" {{ $engineBrandTwo === 'Others' ? 'selected' : '' }}>Lain-lain</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Model</td>
                <td>
                    <input
                        class="form-control"
                        type="text"
                        name="engine_model_two"
                        id="engine_model_two"
                        placeholder="Model"
                        value="{{ old('engine_model_two', optional($inspectionReportTwo)->engine_model_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Kuasa Kuda</td>
                <td>
                    <input
                        class="form-control"
                        type="number"
                        step="0.01"
                        name="horsepower_two"
                        id="horsepower_two"
                        placeholder="Kuasa Kuda"
                        value="{{ old('horsepower_two', optional($inspectionReportTwo)->horsepower_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">No. Enjin</td>
                <td>
                    <input
                        class="form-control"
                        type="text"
                        name="engine_no_two"
                        id="engine_no_two"
                        placeholder="No. Enjin"
                        value="{{ old('engine_no_two', optional($inspectionReportTwo)->engine_no_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Turbo</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="turbo_ada_two"
                            name="has_turbo_two"
                            value="1"
                            class="form-check-input"
                            {{ (string) $hasTurboTwo === '1' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="turbo_ada_two">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="turbo_tiada_two"
                            name="has_turbo_two"
                            value="0"
                            class="form-check-input"
                            {{ (string) $hasTurboTwo === '0' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="turbo_tiada_two">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Keadaan Enjin</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="brand_new_two"
                            name="is_brand_new_two"
                            value="1"
                            class="form-check-input"
                            {{ (string) $isBrandNewTwo === '1' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="brand_new_two">Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="brand_used_two"
                            name="is_brand_new_two"
                            value="0"
                            class="form-check-input"
                            {{ (string) $isBrandNewTwo === '0' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="brand_used_two">Terpakai</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="pev_ada_two"
                            name="engine_pev_two"
                            value="1"
                            class="form-check-input"
                            {{ (string) $enginePevTwo === '1' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="pev_ada_two">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input
                            type="radio"
                            id="pev_tiada_two"
                            name="engine_pev_two"
                            value="0"
                            class="form-check-input"
                            {{ (string) $enginePevTwo === '0' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="pev_tiada_two">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No. PEV</td>
                <td>
                    <input
                        class="form-control"
                        type="text"
                        name="engine_pev_no_two"
                        id="engine_pev_no_two"
                        placeholder="No. PEV"
                        value="{{ old('engine_pev_no_two', optional($inspectionReportTwo)->engine_pev_no_two) }}"
                    >
                </td>
            </tr>
            <tr>
                <td class="table-primary">Tangki Minyak</td>
                <td>
                    <div class="row">
                        <div class="col-md-4">
                            <input
                                class="form-control"
                                type="number"
                                step="1"
                                name="fueltank_unit_two"
                                id="fueltank_unit_two"
                                placeholder="Unit"
                                value="{{ old('fueltank_unit_two', optional($inspectionReportTwo)->fueltank_unit_two) }}"
                            >
                        </div>
                        <div class="col-md-8">
                            <input
                                class="form-control"
                                type="number"
                                step="0.01"
                                name="fueltank_capacity_two"
                                id="fueltank_capacity_two"
                                placeholder="Liter"
                                value="{{ old('fueltank_capacity_two', optional($inspectionReportTwo)->fueltank_capacity_two) }}"
                            >
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Generator</td>
                <td>
                    <div class="row">
                        <div class="col-md-4">
                            <input
                                class="form-control"
                                type="number"
                                step="0.01"
                                name="generator_hp_two"
                                id="generator_hp_two"
                                placeholder="k.k"
                                value="{{ old('generator_hp_two', optional($inspectionReportTwo)->generator_hp_two) }}"
                            >
                        </div>
                        <div class="col-md-8">
                            <input
                                class="form-control"
                                type="number"
                                step="0.01"
                                name="generator_power_two"
                                id="generator_power_two"
                                placeholder="kW"
                                value="{{ old('generator_power_two', optional($inspectionReportTwo)->generator_power_two) }}"
                            >
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

      <div class="mb-3">
    <h5 class="mb-0">Gambar Enjin</h5>
    <small class="text-muted">Sila muat naik gambar enjin dan komponen berkaitan.</small>
    <hr>

    @php
        $engineFilesTwo = [
            'engine_pic_path_two' => 'Gambar Enjin',
            'engine_no_pic_path_two' => 'Gambar No. Enjin',
            'engine_pev_no_pic_path_two' => 'Gambar Penanda Enjin Vesel (PEV)',
            'engine_turbo_pic_path_two' => 'Gambar Turbo',
            'engine_generator_pic_path_two' => 'Gambar Generator',
        ];
    @endphp

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            @foreach ($engineFilesTwo as $field => $label)
                @php
                    $existingPath = optional($inspectionReportTwo)->{$field};
                    $isRequired = in_array($field, ['engine_pic_path_two', 'engine_no_pic_path_two']) && ! $existingPath;
                @endphp
                <tr>
                    <td class="col-md-4 table-primary">
                        {{ $label }}
                        @if (in_array($field, ['engine_pic_path_two', 'engine_no_pic_path_two']))
                            <span class="text-danger">*</span>
                        @endif
                    </td>
                    <td>
                        <input
                            type="file"
                            class="form-control"
                            name="{{ $field }}"
                            id="{{ $field }}"
                            accept=".jpg,.jpeg,.png,.pdf"
                            @if ($isRequired) required @endif
                        >
                        <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 10MB.</small>
                        @if ($existingPath)
                            <div class="mt-2">
                                <a href="{{ asset('storage/' . $existingPath) }}" target="_blank">Lihat fail yang dimuat naik</a>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
