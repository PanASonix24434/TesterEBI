@php
    $negeri = \App\Http\Controllers\Vessel\VesselLicenseController::getState();
    $skinType = \App\Http\Controllers\Vessel\VesselLicenseController::getSkinType();
    $engineBrand = \App\Http\Controllers\Vessel\VesselLicenseController::getEngineBrand();
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
    $jenisPerolehan = Request::input('jenis_perolehan');
@endphp
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Vesel Terpakai
</h6>
@if ($jenisPerolehan != 'Terpakai luar negara')
    <div class="mb-3 d-flex align-items-center">
        <label class="form-label me-3 mb-0" style="min-width: 450px;">
            Vesel Pernah Berdaftar Dengan Jabatan Perikanan Malaysia/Jabatan Laut Malaysia?<span
                class="text-danger">*</span>
        </label>
        <div class="d-flex gap-4 align-items-center">
            <div class="form-check d-flex align-items-center">
                <input class="form-check-input" type="radio" name="vessels[__INDEX__][is_registered]"
                    id="is_registered_yes___INDEX__" value="1" required>
                <label class="form-check-label mb-0 ms-1" for="is_registered_yes___INDEX__">Ya</label>
            </div>
            <div class="form-check d-flex align-items-center">
                <input class="form-check-input" type="radio" name="vessels[__INDEX__][is_registered]"
                    id="is_registered_no___INDEX__" value="0">
                <label class="form-check-label mb-0 ms-1" for="is_registered_no___INDEX__">Tidak</label>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>
    <div class="mb-3">
        <label for="vessel_reg_no___INDEX__" class="form-label">
            No Tetap Vesel/No. Pendaftaran Vesel <span class="text-danger">*</span>
        </label>
        <input type="text" id="vessel_reg_no___INDEX__" name="vessels[__INDEX__][vessel_reg_no]" class="form-control"
            required value="{{ old('vessels[__INDEX__][vessel_reg_no]', $vessel['vessel_reg_no'] ?? '') }}">
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="vessel_state_reg___INDEX__" class="form-label">
                    Negeri Asal Vesel Didaftarkan
                </label>
                <select id="vessel_state_reg___INDEX__" name="vessels[__INDEX__][vessel_state_reg]" class="form-select"
                    required>
                    <option value="">Pilih Negeri</option>
                    @foreach ($negeri as $negeriItem)
                        <option value="{{ $negeriItem }}"
                            {{ old('vessels[__INDEX__][vessel_state_reg]', $vessel['vessel_state_reg'] ?? '') == $negeriItem ? 'selected' : '' }}>
                            {{ $negeriItem }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="vessel_location___INDEX__" class="form-label">
                    Perlabuhan/Pangkalan
                </label>
                <input type="text" id="vessel_location___INDEX__" name="vessels[__INDEX__][vessel_location]"
                    class="form-control" required
                    value="{{ old('vessels[__INDEX__][vessel_location]', $vessel['vessel_location'] ?? '') }}">
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-md-4 mb-3">
            <label for="vessel_country___INDEX__" class="form-label">Negara</label>
            <input type="text" id="vessel_country___INDEX__" name="vessels[__INDEX__][vessel_country]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][vessel_country]', $vessel['vessel_country'] ?? '') }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="vessel_state___INDEX__" class="form-label">Negeri</label>
            <input type="text" id="vessel_state___INDEX__" name="vessels[__INDEX__][vessel_state]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][vessel_state]', $vessel['vessel_state'] ?? '') }}">
        </div>
        <div class="col-md-4 mb-3">
            <label for="vessel_location___INDEX__" class="form-label">Pelabuhan/Pangkalan</label>
            <input type="text" id="vessel_location___INDEX__" name="vessels[__INDEX__][vessel_location]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][vessel_location]', $vessel['vessel_location'] ?? '') }}">
        </div>
    </div>
@endif
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butir-butir Vesel</h6>
<div class="mb-3">
    <label for="request_equipment_group___INDEX__" class="form-label">Jenis Peralatan</label> <span class="text-danger">*</span>
    <select class="form-select" id="request_equipment_group___INDEX__"
        name="vessels[__INDEX__][request_equipment_group]" required>
        <option selected disabled>Pilih Jenis Peralatan</option>
        <option value="Rawai Tuna"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Rawai Tuna' ? 'selected' : '' }}>
            Rawai Tuna</option>
        <option value="Pukat Jerut Tuna"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Pukat Jerut Tuna' ? 'selected' : '' }}>
            Pukat Jerut Tuna</option>
        <option value="Pukat Tunda Laut Dalam"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Pukat Tunda Laut Dalam' ? 'selected' : '' }}>
            Pukat Tunda Laut Dalam</option>
        <option value="Pukat Jerut Laut Dalam"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Pukat Jerut Laut Dalam' ? 'selected' : '' }}>
            Pukat Jerut Laut Dalam</option>
        <option value="Rawai Laut Dalam"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Rawai Laut Dalam' ? 'selected' : '' }}>
            Rawai Laut Dalam</option>
        <option value="Bubu Laut Dalam"
            {{ old('vessels[__INDEX__][request_equipment_group]', $vessel['request_equipment_group'] ?? '') == 'Bubu Laut Dalam' ? 'selected' : '' }}>
            Bubu Laut Dalam</option>
    </select>
</div>
<div class="mb-3">
    <label for="skin_type___INDEX__" class="form-label">Jenis Kulit <span class="text-danger">*</span></label>
    <select class="form-select" id="skin_type___INDEX__" name="vessels[__INDEX__][skin_type]" required>
        <option selected disabled>Pilih Jenis Kulit</option>
        <option value="Besi"
            {{ old('vessels[__INDEX__][skin_type]', $vessel['skin_type'] ?? '') == 'Besi' ? 'selected' : '' }}>Besi
        </option>
        <option value="Gentian Kaca"
            {{ old('vessels[__INDEX__][skin_type]', $vessel['skin_type'] ?? '') == 'Gentian Kaca' ? 'selected' : '' }}>
            Gentian Kaca</option>
    </select>
</div>
<div class="row">
    <div class="col-md-6">
        <label>Ukuran Vesel</label>
        <div class="mb-3 d-flex align-items-center">
            <label for="vessel_length___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Panjang
                (m):</label>
            <input type="number" id="vessel_length___INDEX__" name="vessels[__INDEX__][vessel_length]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][vessel_length]', $vessel['vessel_length'] ?? '') }}">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="vessel_width___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Lebar
                (m):</label>
            <input type="number" id="vessel_width___INDEX__" name="vessels[__INDEX__][vessel_width]"
                class="form-control" step="1" min="0"
                value="{{ old('vessels[__INDEX__][vessel_width]', $vessel['vessel_width'] ?? '') }}">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="vessel_depth___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Dalam
                (m):</label>
            <input type="number" id="vessel_depth___INDEX__" name="vessels[__INDEX__][vessel_depth]"
                class="form-control" step="1" min="0"
                value="{{ old('vessels[__INDEX__][vessel_depth]', $vessel['vessel_depth'] ?? '') }}">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="vessel_load___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Muatan
                (GRT):</label>
            <input type="number" id="vessel_load___INDEX__" name="vessels[__INDEX__][vessel_load]"
                class="form-control" step="1" min="70"
                value="{{ old('vessels[__INDEX__][vessel_load]', $vessel['vessel_load'] ?? '') }}"
                placeholder="70 atau lebih SAHAJA">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="vessel_load_gt___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Muatan
                (GT):</label>
            <input type="number" id="vessel_load_gt___INDEX__" name="vessels[__INDEX__][vessel_load_gt]"
                class="form-control" step="1" min="0"
                value="{{ old('vessels[__INDEX__][vessel_load_gt]', $vessel['vessel_load_gt'] ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <label>Maklumat Enjin</label>
        <div class="mb-3 d-flex align-items-center">
            <label for="engine_brand___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Jenama
                Enjin:</label>
            <select required class="form-select" id="engine_brand___INDEX__" name="vessels[__INDEX__][engine_brand]">
                <option selected disabled>Pilih Jenama Enjin</option>
                @foreach ($engineBrand as $id => $name)
                    <option value="{{ $name }}"
                        {{ old('vessels[__INDEX__][engine_brand]', $vessel['engine_brand'] ?? '') == $name ? 'selected' : '' }}>
                        {{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="engine_type___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Jenis
                Enjin:</label>
            <select required class="form-select" id="engine_type___INDEX__" name="vessels[__INDEX__][engine_type]">
                <option selected disabled>Pilih Jenis Enjin</option>
                <option value="Enjin sangkut (Zon A)"
                    {{ old('vessels[__INDEX__][engine_type]', $vessel['engine_type'] ?? '') == 'Enjin sangkut (Zon A)' ? 'selected' : '' }}>
                    Enjin sangkut (Zon A)</option>
                <option value="Enjin dalam (Zon C2/C3)"
                    {{ old('vessels[__INDEX__][engine_type]', $vessel['engine_type'] ?? '') == 'Enjin dalam (Zon C2/C3)' ? 'selected' : '' }}>
                    Enjin dalam (Zon C2/C3)</option>
                <option value="Tanpa Enjin (Sampan)"
                    {{ old('vessels[__INDEX__][engine_type]', $vessel['engine_type'] ?? '') == 'Tanpa Enjin (Sampan)' ? 'selected' : '' }}>
                    Tanpa Enjin (Sampan)</option>
            </select>
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="engine_model___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Model
                Enjin:</label>
            <input type="text" id="engine_model___INDEX__" name="vessels[__INDEX__][engine_model]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][engine_model]', $vessel['engine_model'] ?? '') }}">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="engine_power___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">Kuasa Kuda
                (KK):</label>
            <input type="text" id="engine_power___INDEX__" name="vessels[__INDEX__][engine_power]"
                class="form-control"
                value="{{ old('vessels[__INDEX__][engine_power]', $vessel['engine_power'] ?? '') }}">
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label for="engine_no___INDEX__" class="form-label me-3 mb-0" style="min-width: 120px;">No.
                Enjin:</label>
            <input type="text" id="engine_no___INDEX__" name="vessels[__INDEX__][engine_no]" class="form-control"
                value="{{ old('vessels[__INDEX__][engine_no]', $vessel['engine_no'] ?? '') }}">
        </div>
    </div>
</div>
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Operasi Penangkapan Ikan & Tempat Pendaratan Ikan
</h6>
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="vessel_base_name___INDEX__" class="form-label">Nama Pangkalan Vesel <span
                    class="text-danger">*</span></label>
            <input type="text" id="vessel_base_name___INDEX__" name="vessels[__INDEX__][vessel_base_name]"
                class="form-control" required
                value="{{ old('vessels[__INDEX__][vessel_base_name]', $vessel['vessel_base_name'] ?? '') }}">
        </div>
        <div class="mb-3">
            <label for="vessel_base_district___INDEX__" class="form-label">Daerah Vesel Berpangkalan & Pendaratan Ikan
                <span class="text-danger">*</span></label>
            <input type="text" id="vessel_base_district___INDEX__" name="vessels[__INDEX__][vessel_base_district]"
                class="form-control" required
                value="{{ old('vessels[__INDEX__][vessel_base_district]', $vessel['vessel_base_district'] ?? '') }}">
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="vessel_base_city___INDEX__" class="form-label">Negeri Vesel Berpangkalan <span
                    class="text-danger">*</span></label>
            <select id="vessel_base_city___INDEX__" name="vessels[__INDEX__][vessel_base_city]" class="form-select"
                required>
                <option value="">Pilih Negeri</option>
                @foreach ($negeri as $negeriItem)
                    <option value="{{ $negeriItem }}"
                        {{ old('vessels[__INDEX__][vessel_base_city]', $vessel['vessel_base_city'] ?? '') == $negeriItem ? 'selected' : '' }}>
                        {{ $negeriItem }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="fishing_area___INDEX__" class="form-label">Kawasan Penangkapan Ikan <span
                    class="text-danger">*</span></label>
            <select id="fishing_area___INDEX__" name="vessels[__INDEX__][fishing_area]" class="form-select" required>
                <option value="">Pilih Kawasan</option>
                <option value="Lautan Hindi"
                    {{ old('vessels[__INDEX__][fishing_area]', $vessel['fishing_area'] ?? '') == 'Lautan Hindi' ? 'selected' : '' }}>
                    Lautan Hindi
                </option>
            </select>
        </div>
    </div>
</div>
