@php
    $engineBrandValue = old('engine_brand', $pemantauan->engine_brand ?? '');
    $engineModelValue = old('engine_model', $pemantauan->engine_model ?? '');
    $horsepowerValue = old('horsepower', $pemantauan->horsepower ?? '');
    $engineNoValue = old('engine_no', $pemantauan->engine_no ?? '');
    $hasTurboValue = old('has_turbo', isset($pemantauan->has_turbo) ? ($pemantauan->has_turbo ? '1' : '0') : '');
    $isBrandNewValue = old('is_brand_new', isset($pemantauan->is_brand_new) ? ($pemantauan->is_brand_new ? '1' : '0') : '');
    $enginePeVValue = old('engine_pev', isset($pemantauan->engine_pev) ? ($pemantauan->engine_pev ? '1' : '0') : '');
    $enginePeVNoValue = old('engine_pev_no', $pemantauan->engine_pev_no ?? '');
    $fuelTankUnitValue = old('fueltank_unit', $pemantauan->fueltank_unit ?? '');
    $fuelTankCapacityValue = old('fueltank_capacity', $pemantauan->fueltank_capacity ?? '');
    $generatorHpValue = old('generator_hp', $pemantauan->generator_hp ?? '');
    $generatorPowerValue = old('generator_power', $pemantauan->generator_power ?? '');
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
                    <select name="engine_brand" class="form-select">
                        <option value="" disabled {{ $engineBrandValue === '' ? 'selected' : '' }}>Sila pilih</option>
                        <option value="Honda" {{ $engineBrandValue === 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Yamaha" {{ $engineBrandValue === 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                        <option value="Others" {{ $engineBrandValue === 'Others' ? 'selected' : '' }}>Lain-lain</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Model</td>
                <td><input class="form-control" type="text" name="engine_model" placeholder="Model" value="{{ $engineModelValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Kuasa Kuda</td>
                <td><input class="form-control" type="number" step="0.01" name="horsepower" placeholder="Kuasa Kuda" value="{{ $horsepowerValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">No. Enjin</td>
                <td><input class="form-control" type="text" name="engine_no" placeholder="No. Enjin" value="{{ $engineNoValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Turbo</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="turbo_ada" name="has_turbo" value="1" class="form-check-input" {{ $hasTurboValue === '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="turbo_ada">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="turbo_tiada" name="has_turbo" value="0" class="form-check-input" {{ $hasTurboValue === '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="turbo_tiada">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Keadaan Enjin</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="brand_new" name="is_brand_new" value="1" class="form-check-input" {{ $isBrandNewValue === '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="brand_new">Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="brand_used" name="is_brand_new" value="0" class="form-check-input" {{ $isBrandNewValue === '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="brand_used">Terpakai</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="pev_ada" name="engine_pev" value="1" class="form-check-input" {{ $enginePeVValue === '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pev_ada">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="pev_tiada" name="engine_pev" value="0" class="form-check-input" {{ $enginePeVValue === '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pev_tiada">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No. PEV</td>
                <td><input class="form-control" type="text" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV" value="{{ $enginePeVNoValue }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Tangki Minyak</td>
                <td>
                    <div class="row g-2">
                        <div class="col-md-4"><input class="form-control" type="number" step="1" min="0" name="fueltank_unit" placeholder="Unit" value="{{ $fuelTankUnitValue }}"></div>
                        <div class="col-md-8"><input class="form-control" type="number" step="0.01" min="0" name="fueltank_capacity" placeholder="Liter" value="{{ $fuelTankCapacityValue }}"></div>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Generator</td>
                <td>
                    <div class="row g-2">
                        <div class="col-md-4"><input class="form-control" type="number" step="0.01" min="0" name="generator_hp" placeholder="k.k" value="{{ $generatorHpValue }}"></div>
                        <div class="col-md-8"><input class="form-control" type="number" step="0.01" min="0" name="generator_power" placeholder="kW" value="{{ $generatorPowerValue }}"></div>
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

    <table class="table-bordered mb-0 table align-middle">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Gambar Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="engine_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->engine_pic_path))
                        @php $ext = pathinfo($pemantauan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="engine_no_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->engine_no_pic_path))
                        @php $ext = pathinfo($pemantauan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr id="pev_pic_group">
                <td class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
                <td>
                    <input type="file" class="form-control" id="engine_pev_no_pic_path" name="engine_pev_no_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->engine_pev_no_pic_path))
                        @php $ext = pathinfo($pemantauan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr id="turbo_pic_group">
                <td class="table-primary">Gambar Turbo</td>
                <td>
                    <input type="file" class="form-control" id="engine_turbo_pic_path" name="engine_turbo_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->engine_turbo_pic_path))
                        @php $ext = pathinfo($pemantauan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Generator</td>
                <td>
                    <input type="file" class="form-control" name="engine_generator_pic_path" accept=".jpg,.jpeg,.png,.pdf">
                    @if(!empty($pemantauan?->engine_generator_pic_path))
                        @php $ext = pathinfo($pemantauan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                </td>
            </tr>
        </tbody>
    </table>
</div>
