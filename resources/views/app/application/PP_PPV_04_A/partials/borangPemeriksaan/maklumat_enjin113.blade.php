<div class="mb-4">
    <h5 class="mb-0">Butiran Enjin</h5>
    <small class="text-muted">Sila lengkapkan maklumat enjin vesel di bawah.</small>
    <hr>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="col-md-3 table-primary">Jenama</td>
                <td>
                    <select name="engine_brand" class="form-control">
                        <option value="" {{ old('engine_brand', $laporan->engine_brand ?? '') == '' ? 'selected' : '' }}>Sila pilih</option>
                        <option value="Honda" {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Honda' ? 'selected' : '' }}>Honda</option>
                        <option value="Yamaha" {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                        <option value="Others" {{ old('engine_brand', $laporan->engine_brand ?? '') == 'Others' ? 'selected' : '' }}>Lain-lain</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Model</td>
                <td><input class="form-control" type="text" name="engine_model" placeholder="Model" value="{{ old('engine_model', $laporan->engine_model ?? '') }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Kuasa Kuda</td>
                <td><input class="form-control" type="number" step="0.01" name="horsepower" placeholder="Kuasa Kuda" value="{{ old('horsepower', $laporan->horsepower ?? '') }}"></td>
            </tr>
            <tr>
                <td class="table-primary">No. Enjin</td>
                <td><input class="form-control" type="text" name="engine_no" placeholder="No. Enjin" value="{{ old('engine_no', $laporan->engine_no ?? '') }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Turbo</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="turbo_ada" name="has_turbo" value="1" class="form-check-input" {{ old('has_turbo', $laporan->has_turbo ?? '') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="turbo_ada">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="turbo_tiada" name="has_turbo" value="0" class="form-check-input" {{ old('has_turbo', $laporan->has_turbo ?? '') == '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="turbo_tiada">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Keadaan Enjin</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="is_brand_new" value="1" class="form-check-input" {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label">Baru</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="is_brand_new" value="0" class="form-check-input" {{ old('is_brand_new', $laporan->is_brand_new ?? '') == '0' ? 'checked' : '' }}>
                        <label class="form-check-label">Terpakai</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Penandaan Enjin Vesel (PEV)</td>
                <td>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="pev_ada" name="engine_pev" value="1" class="form-check-input" {{ old('engine_pev', $laporan->engine_pev ?? '') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pev_ada">Ada</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" id="pev_tiada" name="engine_pev" value="0" class="form-check-input" {{ old('engine_pev', $laporan->engine_pev ?? '') == '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pev_tiada">Tiada</label>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">No. PEV</td>
                <td><input class="form-control" type="text" id="engine_pev_no" name="engine_pev_no" placeholder="No. PEV" value="{{ old('engine_pev_no', $laporan->engine_pev_no ?? '') }}"></td>
            </tr>
            <tr>
                <td class="table-primary">Tangki Minyak</td>
                <td>
                    <div class="row g-2">
                        <div class="col-md-4"><input class="form-control" type="number" step="1" name="fueltank_unit" placeholder="Unit" value="{{ old('fueltank_unit', $laporan->fueltank_unit ?? '') }}"></div>
                        <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="fueltank_capacity" placeholder="Liter" value="{{ old('fueltank_capacity', $laporan->fueltank_capacity ?? '') }}"></div>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="table-primary">Generator</td>
                <td>
                    <div class="row g-2">
                        <div class="col-md-4"><input class="form-control" type="number" step="0.01" name="generator_hp" placeholder="k.k" value="{{ old('generator_hp', $laporan->generator_hp ?? '') }}"></div>
                        <div class="col-md-8"><input class="form-control" type="number" step="0.01" name="generator_power" placeholder="kW" value="{{ old('generator_power', $laporan->generator_power ?? '') }}"></div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="mb-4">
    <h5 class="mb-0">Gambar Enjin</h5>
    <small class="text-muted">Sila muat naik gambar enjin dan komponen berkaitan.</small>
    <hr>

    <table class="table table-bordered align-middle mb-0">
        <tbody>
            <tr>
                <td class="col-md-4 table-primary">Gambar Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="engine_pic_path" accept="image/*">
                    @if($laporan && $laporan->engine_pic_path)
                        @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar No. Enjin <span class="text-danger">*</span></td>
                <td>
                    <input type="file" class="form-control" name="engine_no_pic_path" accept="image/*">
                    @if($laporan && $laporan->engine_no_pic_path)
                        @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr id="pev_pic_group">
                <td class="table-primary">Gambar Penanda Enjin Vesel (PEV)</td>
                <td>
                    <input type="file" class="form-control" id="engine_pev_no_pic_path" name="engine_pev_no_pic_path" accept="image/*">
                    @if($laporan && $laporan->engine_pev_no_pic_path)
                        @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr id="turbo_pic_group">
                <td class="table-primary">Gambar Turbo</td>
                <td>
                    <input type="file" class="form-control" id="engine_turbo_pic_path" name="engine_turbo_pic_path" accept="image/*">
                    @if($laporan && $laporan->engine_turbo_pic_path)
                        @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="table-primary">Gambar Generator</td>
                <td>
                    <input type="file" class="form-control" name="engine_generator_pic_path" accept="image/*">
                    @if($laporan && $laporan->engine_generator_pic_path)
                        @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                        <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
