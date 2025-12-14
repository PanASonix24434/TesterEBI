@php
    use Illuminate\Support\Str;

    $pangkalan = \App\Http\Controllers\Vessel\VesselLicenseController::getPangkalan();
    $negeri = \App\Http\Controllers\Vessel\VesselLicenseController::getState();
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
    $skinType = \App\Http\Controllers\Vessel\VesselLicenseController::getSkinType();
    $engineBrand = \App\Http\Controllers\Vessel\VesselLicenseController::getEngineBrand();
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
@endphp
<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Butiran Projek & Vesel</h6>

<div class="row">
    <div class="mb-3">
        <label for="estimated_project_cost" class="form-label">Anggaran Jumlah Kos Projek Yang Di Cadangkan
            (RM)</label><span class="text-danger">*</span>
        <input type="number" id="estimated_project_cost" name="estimated_project_cost" class="form-control" required
            readonly value="{{ old('estimated_project_cost', $application->estimated_project_cost ?? '') }}">
        <div class="invalid-feedback"></div>
    </div>
    <div class="mb-3">
        <label class="form-label d-block">Punca Kewangan Untuk Membiayai Projek <span
                class="text-danger">*</span></label>
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            @php
                $selectedFund = old('source_of_fund', $application->source_of_fund ?? '');
            @endphp

            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund" id="source_of_fund_pinjaman"
                    value="pinjaman" required {{ $selectedFund === 'pinjaman' ? '' : 'disabled' }}
                    {{ $selectedFund === 'pinjaman' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_pinjaman">Pinjaman</label>
            </div>

            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund" id="source_of_fund_sendiri"
                    value="sendiri" required {{ $selectedFund === 'sendiri' ? '' : 'disabled' }}
                    {{ $selectedFund === 'sendiri' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_sendiri">Sendiri</label>
            </div>

            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="source_of_fund"
                    id="source_of_fund_pinjaman_dan_sendiri" value="pinjaman_dan_sendiri" required
                    {{ $selectedFund === 'pinjaman_dan_sendiri' ? '' : 'disabled' }}
                    {{ $selectedFund === 'pinjaman_dan_sendiri' ? 'checked' : '' }}>
                <label class="form-check-label mb-0 ms-1" for="source_of_fund_pinjaman_dan_sendiri">Pinjaman &
                    Sendiri</label>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>

    <div class="mb-3">
        <label class="form-label d-block">
            Adakah Kesemua Vesel Berpangkalan di Pangkalan Yang Sama?<span class="text-danger">*</span>
        </label>
        @php
            $sameLocation = old('is_vessel_same_location', $application->is_vessel_same_location ?? '');
        @endphp
        <div style="display: flex; gap: 1.5rem; align-items: center;">
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="is_vessel_same_location"
                    id="is_vessel_same_location_ya" value="1" required
                    {{ $sameLocation == '1' ? 'checked' : 'disabled' }}>
                <label class="form-check-label mb-0 ms-1" for="is_vessel_same_location_ya">Ya</label>
            </div>
            <div class="form-check" style="display: flex; align-items: center;">
                <input class="form-check-input" type="radio" name="is_vessel_same_location"
                    id="is_vessel_same_location_tidak" value="0" required
                    {{ $sameLocation == '0' ? 'checked' : 'disabled' }}>
                <label class="form-check-label mb-0 ms-1" for="is_vessel_same_location_tidak">Tidak</label>
            </div>
        </div>
        <div class="invalid-feedback d-block"></div>
    </div>

</div>

<div class="mb-3">
            <label for="type_zone" class="form-label">Jenis Zon</label><span
                class="text-danger">*</span>
            <select id="type_zone" name="type_zone" class="form-control" required disabled>
                <option value="" disabled selected>Sila Pilih Jenis Zon</option>
                <option value="C2"
                    {{ isset($application->type_zone) && $application->type_zone == 'C2' ? 'selected' : '' }}>
                    C2</option>
                <option value="C3/Angkut"
                    {{ isset($application->type_zone) && $application->type_zone == 'C3/Angkut' ? 'selected' : '' }}>
                    C3/Angkut</option>
            </select>
        </div>

<div class="mb-3">
    <label class="form-label d-block">
        Bilangan dan Pangkalan Vesel yang Hendak Diusahakan <span class="text-danger">*</span>
    </label>
    <input type="number" id="total_registered_vessels" name="total_registered_vessels" class="form-control"
        placeholder="Bilangan Vesel yang Hendak Diusahakan" required min="1"
        value="{{ old('total_registered_vessels', $application->total_registered_vessels ?? '') }}">
    <div class="invalid-feedback"></div>
    </br>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Bil</th>
                <th>Jenis Perolehan</th>
                <th>Pangkalan Yang Akan Dilesenkan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($application->vessels as $index => $vessel)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $vessel['acquisition_type'] }}</td>
                    <td>{{ $vessel['location'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@foreach ($application->vessels as $index => $vessel)
    @php $acqType = $vessel['acquisition_type']; @endphp

    @php
        $acqType = $vessel['acquisition_type'];
        $negeri = \App\Http\Controllers\Vessel\VesselLicenseController::getState();
        $skinType = \App\Http\Controllers\Vessel\VesselLicenseController::getSkinType();
        $engineBrand = \App\Http\Controllers\Vessel\VesselLicenseController::getEngineBrand();
        $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
    @endphp

    @if (Str::startsWith($acqType, 'Bina baru'))
        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Vesel Bina Baru
        </h6>

        <div class="mb-3">
            <label class="form-label">Nama Limbungan</label>
            <input type="text" class="form-control" value="{{ $vessel['shipyard_name'] }}" readonly>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Negeri Limbungan</label>
                <input type="text" class="form-control" value="{{ $vessel['shipyard_state'] }}" readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Daerah</label>
                <input type="text" class="form-control" value="{{ $vessel['shipyard_district'] }}" readonly>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Alamat Limbungan</label>
                <input type="text" class="form-control" value="{{ $vessel['shipyard_address'] }}" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Poskod</label>
                <input type="text" class="form-control" value="{{ $vessel['shipyard_postcode'] }}" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Negara</label>
                <input type="text" class="form-control" value="{{ $vessel['shipyard_country'] ?? '-' }}"
                    readonly>
            </div>
        </div>

        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Butir-butir Vesel
        </h6>

        <div class="mb-3">
            <label class="form-label">Jenis Peralatan</label>
            <input type="text" class="form-control" value="{{ $vessel['request_equipment_group'] }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kulit</label>
            <input type="text" class="form-control" value="{{ $vessel['skin_type'] }}" readonly>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Ukuran Vesel</label>
                <input type="text" class="form-control mb-1" value="Panjang (m): {{ $vessel['vessel_length'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Lebar (m): {{ $vessel['vessel_width'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Dalam (m): {{ $vessel['vessel_depth'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Muatan (GRT): {{ $vessel['vessel_load'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Muatan (GT): {{ $vessel['vessel_load_gt'] }}"
                    readonly>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Maklumat Enjin</label>
                <input type="text" class="form-control mb-1" value="Jenama: {{ $vessel['engine_brand'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Jenis: {{ $vessel['engine_type'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Model: {{ $vessel['engine_model'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="Kuasa Kuda: {{ $vessel['engine_power'] }}"
                    readonly>
                <input type="text" class="form-control mb-1" value="No. Enjin: {{ $vessel['engine_no'] }}"
                    readonly>
            </div>
        </div>
        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Butiran Operasi Penangkapan Ikan</h6>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="vessel_base_name" class="form-label">Nama Pangkalan Vesel<span
                            class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_name" name="vessel_base_name" class="form-control"
                        value="{{ $vessel['vessel_base_name'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="vessel_base_district" class="form-label">Daerah Vesel Berpangkalan & Pendaratan Ikan
                        <span class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_district" name="vessel_base_district" class="form-control"
                        value="{{ $vessel['vessel_base_district'] }}" readonly>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="vessel_base_city" class="form-label">Negeri Vesel Berpangkalan <span
                            class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_city" name="vessel_base_city" class="form-control"
                        value="{{ $vessel['vessel_base_city'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="fishing_area" class="form-label">Kawasan Penangkapan Ikan <span
                            class="text-danger">*</span></label>
                    <input type="text" id="fishing_area" name="fishing_area" class="form-control"
                        value="{{ $vessel['fishing_area'] }}" readonly>
                </div>
            </div>
        </div>
    @elseif(Str::startsWith($acqType, 'Terpakai'))
        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Vesel Terpakai
        </h6>

        <div class="mb-3 d-flex align-items-center">
            <label class="form-label me-3 mb-0" style="min-width: 450px;">
                Vesel Pernah Berdaftar Dengan Jabatan Perikanan Malaysia/Jabatan Laut Malaysia?
            </label>
            <div class="d-flex gap-4 align-items-center">
                <input type="text" class="form-control" readonly
                    value="{{ isset($vessel['is_registered']) ? ($vessel['is_registered'] == 1 ? 'Ya' : 'Tidak') : '' }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">No Tetap Vesel/No. Pendaftaran Vesel</label>
            <input type="text" class="form-control" readonly value="{{ $vessel['vessel_reg_no'] ?? '' }}">
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Negeri Asal Vesel Didaftarkan</label>
                    <input type="text" class="form-control" readonly
                        value="{{ $vessel['vessel_state_reg'] ?? '' }}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Perlabuhan/Pangkalan</label>
                    <input type="text" class="form-control" readonly
                        value="{{ $vessel['vessel_location'] ?? '' }}">
                </div>
            </div>
        </div>

        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Butir-butir Vesel
        </h6>

        <div class="mb-3">
            <label class="form-label">Jenis Peralatan</label>
            <input type="text" class="form-control" readonly
                value="{{ $vessel['request_equipment_group'] ?? '' }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kulit</label>
            <input type="text" class="form-control" readonly value="{{ $vessel['skin_type'] ?? '' }}">
        </div>

        <div class="row">
            <div class="col-md-6">
                <label>Ukuran Vesel</label>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Panjang (m):</label>
                    <input type="text" class="form-control" readonly
                        value="{{ $vessel['vessel_length'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Lebar (m):</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['vessel_width'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Dalam (m):</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['vessel_depth'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Muatan (GRT):</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['vessel_load'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Muatan (GT):</label>
                    <input type="text" class="form-control" readonly
                        value="{{ $vessel['vessel_load_gt'] ?? '' }}">
                </div>
            </div>

            <div class="col-md-6">
                <label>Maklumat Enjin</label>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Jenama Enjin:</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['engine_brand'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Jenis Enjin:</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['engine_type'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Model Enjin:</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['engine_model'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">Kuasa Kuda (KK):</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['engine_power'] ?? '' }}">
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <label class="form-label me-3 mb-0" style="min-width: 120px;">No. Enjin:</label>
                    <input type="text" class="form-control" readonly value="{{ $vessel['engine_no'] ?? '' }}">
                </div>
            </div>
        </div>
        <h6 class="section-title"
            style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
            Butiran Operasi Penangkapan Ikan</h6>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="vessel_base_name" class="form-label">Nama Pangkalan Vesel<span
                            class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_name" name="vessel_base_name" class="form-control"
                        value="{{ $vessel['vessel_base_name'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="vessel_base_district" class="form-label">Daerah Vesel Berpangkalan & Pendaratan Ikan
                        <span class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_district" name="vessel_base_district" class="form-control"
                        value="{{ $vessel['vessel_base_district'] }}" readonly>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="vessel_base_city" class="form-label">Negeri Vesel Berpangkalan <span
                            class="text-danger">*</span></label>
                    <input type="text" id="vessel_base_city" name="vessel_base_city" class="form-control"
                        value="{{ $vessel['vessel_base_city'] }}" readonly>
                </div>
                <div class="mb-3">
                    <label for="fishing_area" class="form-label">Kawasan Penangkapan Ikan <span
                            class="text-danger">*</span></label>
                    <input type="text" id="fishing_area" name="fishing_area" class="form-control"
                        value="{{ $vessel['fishing_area'] }}" readonly>
                </div>
            </div>
        </div>
    @endif
@endforeach
