@php
    $isDisabled = !empty($viewOnly) && $viewOnly ? 'disabled' : '';
    $engineBrand = \App\Http\Controllers\Vessel\VesselLicenseController::getEngineBrand();
@endphp

<div class="tab-pane fade show active" id="individu" role="tabpanel" aria-labelledby="individu-tab">
    <h6 class="section-title"
        style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
        Butiran Pemohon
    </h6>
</div>
<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Status Nelayan</label><span class="text-danger">*</span>
            <input type="text" name="fisherman_status" class="form-control" placeholder="Status Nelayan"
                value="{{ old('fisherman_status', $application->fisherman_status ?? '') }}" {{ $isDisabled }}
                required>
            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
            <label for="retirement_status" class="form-label">Berpencen</label><span class="text-danger">*</span>
            <input type="text" name="retirement_status" class="form-control" placeholder="Status Berpencen"
                value="{{ old('retirement_status', $application->retirement_status ?? '') }}" {{ $isDisabled }}
                required>
            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
            <label class="form-label">Pemilikan Sampan & Enjin</label><span class="text-danger">*</span>
            <input type="text" name="boat_ownership" class="form-control" placeholder="Pemilikan Sampan & Enjin"
                value="{{ old('boat_ownership', $application->boat_ownership ?? '') }}" {{ $isDisabled }} required>
            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Pengalaman Sebagai Nelayan Laut <span class="text-danger">*</span></label>

            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="experience" id="melebihi_5" value="melebihi_5"
                    {{ old('experience', $application->experience ?? 'melebihi_5') == 'melebihi_5' ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="melebihi_5">Melebihi 5 Tahun</label>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="radio" name="experience" id="kurang_5" value="kurang_5"
                    {{ old('experience', $application->experience ?? null) == 'kurang_5' ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="kurang_5">Kurang dari 5 Tahun</label>
            </div>

            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
            <label class="form-label">Awak-Awak Berdaftar</label><span class="text-danger">*</span>
            <input type="text" name="registered_awak" class="form-control" placeholder="Awak Awak Berdaftar"
                value="{{ old('registered_awak', $application->registered_awak ?? '') }}" {{ $isDisabled }}
                required>
            <div class="invalid-feedback"></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label">Jumlah Pendapatan <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">RM</span>
                <input type="text" name="total_income" id="total_income" class="form-control"
                    value="{{ old('total_income', $application->total_income ?? '') }}" {{ $isDisabled }}
                    placeholder="1000" required>
                <div class="invalid-feedback"></div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label d-block">Pekerjaan Tetap (Potongan KWSP) <span class="text-danger">*</span></label>

            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="permanent_job" id="nelayan" value="nelayan"
                    {{ old('permanent_job', $application->permanent_job ?? 'nelayan') == 'nelayan' ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="nelayan">Pekerja Sebagai Nelayan</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="permanent_job" id="no_job" value="no_job"
                    {{ old('permanent_job', $application->permanent_job ?? '') == 'no_job' ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="no_job">Tiada Pekerjaan</label>
            </div>

            <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="permanent_job" id="lain_lain" value="lain_lain"
                    {{ !in_array(old('permanent_job', $application->permanent_job ?? 'nelayan'), ['nelayan', 'no_job']) ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="lain_lain">Lain-lain</label>
            </div>

            <div id="lainLainField" class="mt-2" style="display: none;">
                <input type="text" name="permanent_job_other" id="permanent_job_other" class="form-control"
                    placeholder="Nyatakan pekerjaan"
                    value="{{ !in_array(old('permanent_job', $application->permanent_job ?? 'nelayan'), ['nelayan', 'no_job']) ? old('permanent_job', $application->permanent_job ?? '') : '' }}"
                    {{ $isDisabled }}>
            </div>

            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3 d-flex align-items-center">
            <label class="form-label me-3 mb-0">Status Bumiputera <span class="text-danger">*</span></label>
            <div class="form-check form-check-inline mb-0">
                <input class="form-check-input" type="radio" name="applicant_is_bumiputera" id="bumi_ya"
                    value="1"
                    {{ old('applicant_is_bumiputera', $application->applicant_is_bumiputera ?? null) == 1 ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="bumi_ya">Ya</label>
            </div>
            <div class="form-check form-check-inline mb-0">
                <input class="form-check-input" type="radio" name="applicant_is_bumiputera" id="bumi_tidak"
                    value="0"
                    {{ old('applicant_is_bumiputera', $application->applicant_is_bumiputera ?? null) == 0 ? 'checked' : '' }}
                    {{ $isDisabled }} required>
                <label class="form-check-label" for="bumi_tidak">Tidak</label>
            </div>
            <div class="invalid-feedback"></div>
        </div>
        <div class="mb-3">
            <label class="form-label">Penerima Bantuan (Jika Ada)</label>
            <input type="text" name="aid_receipent" class="form-control" placeholder="Penerima Bantuan"
                value="{{ old('aid_receipent', $application->aid_receipent ?? '') }}" {{ $isDisabled }}>
            <div class="invalid-feedback"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const lainLainRadio = document.getElementById("lain_lain");
        const lainLainField = document.getElementById("lainLainField");
        const otherInput = document.getElementById("permanent_job_other");

        function toggleLainLain() {
            if (lainLainRadio.checked) {
                lainLainField.style.display = "block";
                otherInput.required = true;
            } else {
                lainLainField.style.display = "none";
                otherInput.required = false;
            }
        }

        document.querySelectorAll("input[name='permanent_job']").forEach(radio => {
            radio.addEventListener("change", toggleLainLain);
        });

        toggleLainLain();
    });
</script>
</br>
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butir-Butir Vesel
</h6>

<fieldset {{ $isDisabled ? 'disabled' : '' }}>
    <div class="mb-3">
        <label for="equipment_type" class="form-label">Kumpulan Peralatan Menangkap Ikan Yang Dipohon</label>
        <span class="text-danger">*</span>
        <select class="form-select" id="equipment_type" name="equipment_type" required>
            <option disabled
                {{ old('equipment_type', $application->details->equipment_type ?? '') == '' ? 'selected' : '' }}>
                Pilih Kumpulan Peralatan</option>
            <option value="Pukat Jerut"
                {{ old('equipment_type', $application->details->equipment_type ?? '') == 'Pukat Jerut' ? 'selected' : '' }}>
                Pukat Jerut</option>
            <option value="Pukat Tunda"
                {{ old('equipment_type', $application->details->equipment_type ?? '') == 'Pukat Tunda' ? 'selected' : '' }}>
                Pukat Tunda</option>
            <option value="Rawai"
                {{ old('equipment_type', $application->details->equipment_type ?? '') == 'Rawai' ? 'selected' : '' }}>
                Rawai</option>
            <option value="Bubu"
                {{ old('equipment_type', $application->details->equipment_type ?? '') == 'Bubu' ? 'selected' : '' }}>
                Bubu</option>
        </select>
        <div class="invalid-feedback"></div>
    </div>

    <div class="mb-3">
        <label for="skin_type" class="form-label">Jenis Kulit</label>
        <span class="text-danger">*</span>
        <select class="form-select" id="skin_type" name="skin_type" required>
            <option disabled {{ old('skin_type', $application->details->skin_type ?? '') == '' ? 'selected' : '' }}>
                Jenis
                Kulit</option>
            <option value="Besi"
                {{ old('skin_type', $application->details->skin_type ?? '') == 'Besi' ? 'selected' : '' }}>
                Besi</option>
            <option value="Gentian Kaca"
                {{ old('skin_type', $application->details->skin_type ?? '') == 'Gentian Kaca' ? 'selected' : '' }}>
                Gentian Kaca</option>
        </select>
        <div class="invalid-feedback"></div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <label>Ukuran Vesel</label>
            <div class="mb-3 d-flex align-items-center">
                <label for="length" class="form-label me-3 mb-0" style="min-width: 120px;">Panjang (m):</label>
                <input type="number" id="length" name="length" class="form-control"
                    value="{{ old('length', $application->details->length ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="width" class="form-label me-3 mb-0" style="min-width: 120px;">Lebar (m):</label>
                <input type="number" id="width" name="width" class="form-control"
                    value="{{ old('width', $application->details->width ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="depth" class="form-label me-3 mb-0" style="min-width: 120px;">Dalam (m):</label>
                <input type="number" id="depth" name="depth" class="form-control"
                    value="{{ old('depth', $application->details->depth ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="load" class="form-label me-3 mb-0" style="min-width: 120px;">Muatan (GRT):</label>
                <input type="number" id="load" name="load" class="form-control"
                    value="{{ old('load', $application->details->load ?? '') }}">
            </div>
        </div>
        <div class="col-md-6">
            <label>Maklumat Enjin</label>
            <div class="mb-3 d-flex align-items-center">
                <label for="engine_brand" class="form-label me-3 mb-0" style="min-width: 120px;">Jenama
                    Enjin:</label>
                <select required class="form-select" id="engine_brand" name="engine_brand">
                    <option selected disabled>Pilih Jenama Enjin</option>
                    @foreach ($engineBrand as $id => $name)
                        <option value="{{ $name }}"
                            {{ old('engine_brand', $application->details->engine_brand ?? '') == $name ? 'selected' : '' }}>
                            {{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="engine_type" class="form-label me-3 mb-0" style="min-width: 120px;">Jenis Enjin:</label>
                <input type="text" id="engine_type" name="engine_type" class="form-control"
                    value="{{ old('engine_type', $application->details->engine_type ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="engine_model" class="form-label me-3 mb-0" style="min-width: 120px;">Model Enjin:</label>
                <input type="text" id="engine_model" name="engine_model" class="form-control"
                    value="{{ old('engine_model', $application->details->engine_model ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="engine_power" class="form-label me-3 mb-0" style="min-width: 120px;">Kuasa Kuda
                    (KK):</label>
                <input type="text" id="engine_power" name="engine_power" class="form-control"
                    value="{{ old('engine_power', $application->details->engine_power ?? '') }}">
            </div>
            <div class="mb-3 d-flex align-items-center">
                <label for="engine_no" class="form-label me-3 mb-0" style="min-width: 120px;">No Enjin:</label>
                <input type="text" id="engine_no" name="engine_no" class="form-control"
                    value="{{ old('engine_no', $application->details->engine_no ?? '') }}">
            </div>
        </div>
    </div>
</fieldset>
