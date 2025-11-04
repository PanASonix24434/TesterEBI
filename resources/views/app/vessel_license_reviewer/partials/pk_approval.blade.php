@php
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
    $pangkalan = \App\Http\Controllers\Vessel\VesselLicenseController::getPangkalan();
@endphp

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Sokongan Kelulusan KPP
</h6>

<div class="mb-3">
    <label class="form-label">Surat Kelulusan KPP :</label>
    <div>
        @if (!empty($application?->appr_letter_kp))
            <div class="d-flex align-items-center mb-2" style="max-width: 40%;">
                <input type="text" class="form-control me-2" value="{{ basename($application?->appr_letter_kp) }}"
                    readonly style="background-color: #e9ecef;">
                <a href="{{ Storage::url($application?->appr_letter_kp) }}" target="_blank"
                    class="btn btn-outline-primary btn-sm" title="Lihat / Muat Turun">
                    <i class="fas fa-search"></i>
                </a>
            </div>
        @else
            <input type="file" id="appr_letter_kp" name="appr_letter_kp" class="form-control mb-2"
                accept=".pdf,.jpg,.jpeg,.png" style="max-width: 40%;">
        @endif
    </div>
    <div class="invalid-feedback"></div>
</div>
<div class="mb-3">
    <label for="appr_letter_ref_no" class="form-label">No Rujukan Surat Kelulusan KPP</label>
    <input type="text" id="appr_letter_ref_no" name="appr_letter_ref_no" class="form-control"
        value="{{ old('appr_letter_ref_no', $application->appr_letter_ref_no ?? '') }}">
    <div class="invalid-feedback d-block"></div>
</div>
<table class="table table-bordered align-top">
    <thead>
        <tr>
            <th>Bil</th>
            <th>Jenis Perolehan</th>
            <th>Pangkalan</th>
            <th>Peralatan</th>
            <th>Tukar Syarat</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($application->vessels as $index => $vessel)
            @php
                $selectedChange = $vessel->change_condition_type;
                $isDisabled =
                    !is_null($vessel->new_acquisition_type) ||
                    !is_null($vessel->new_location) ||
                    !is_null($vessel->new_equipment);
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $vessel->acquisition_type }}</td>
                <td>{{ $vessel->location }}</td>
                <td>{{ $vessel->request_equipment_group }}</td>
                <td>
                    <input type="hidden" name="vessels[{{ $index }}][id]" value="{{ $vessel->id }}">

                    <div class="form-check mb-3">
                        <input class="form-check-input tukar-radio" type="radio"
                            name="vessels[{{ $index }}][change_option]" id="acq_{{ $index }}"
                            value="acq" {{ $selectedChange === 'acq' ? 'checked' : '' }}
                            {{ ($selectedChange && $selectedChange !== 'acq') || $isDisabled ? 'disabled' : '' }}>
                        <label class="form-check-label" for="acq_{{ $index }}">Jenis Perolehan</label>

                        <div class="change-field mt-2" id="change_acq_{{ $index }}"
                            style="{{ $selectedChange === 'acq' ? '' : 'display:none;' }}">
                            <div class="mb-2">
                                <select class="form-select" id="new_acquisition_type_{{ $index }}"
                                    name="vessels[{{ $index }}][new_acquisition_type]"
                                    {{ $selectedChange === 'acq' && !$isDisabled ? '' : 'disabled' }}>
                                    <option value="">Pilih Jenis Perolehan</option>
                                    @foreach (['Bina baru dalam negara', 'Bina baru luar negara', 'Terpakai tempatan', 'Terpakai luar negara'] as $option)
                                        <option value="{{ $option }}"
                                            {{ $vessel->new_acquisition_type === $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" for="ulasan_acquisition_{{ $index }}">Ulasan</label>
                            </div>
                            <div>
                                <textarea class="form-control" id="ulasan_acquisition_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_acquisition]" rows="2" placeholder="Ulasan"
                                    {{ $selectedChange === 'acq' && !$isDisabled ? '' : 'disabled' }}>{{ $vessel->reason_new_acquisition }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input tukar-radio" type="radio"
                            name="vessels[{{ $index }}][change_option]" id="base_{{ $index }}"
                            value="base" {{ $selectedChange === 'base' ? 'checked' : '' }}
                            {{ ($selectedChange && $selectedChange !== 'base') || $isDisabled ? 'disabled' : '' }}>
                        <label class="form-check-label" for="base_{{ $index }}">Pangkalan</label>

                        <div class="change-field mt-2" id="change_base_{{ $index }}"
                            style="{{ $selectedChange === 'base' ? '' : 'display:none;' }}">
                            <div class="mb-2">
                                <select class="form-select" id="new_location_{{ $index }}"
                                    name="vessels[{{ $index }}][new_location]"
                                    {{ $selectedChange === 'base' && !$isDisabled ? '' : 'disabled' }}>
                                    <option value="">Pilih Pangkalan</option>
                                    @foreach ($pangkalan as $pang)
                                        <option value="{{ $pang->nama_pangkalan }}"
                                            {{ $vessel->new_location === $pang->nama_pangkalan ? 'selected' : '' }}>
                                            {{ $pang->nama_pangkalan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" for="ulasan_location_{{ $index }}">Ulasan</label>
                            </div>
                            <div>
                                <textarea class="form-control" id="ulasan_location_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_location]" rows="2" placeholder="Ulasan"
                                    {{ $selectedChange === 'base' && !$isDisabled ? '' : 'disabled' }}>{{ $vessel->new_location_reason }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input tukar-radio" type="radio"
                            name="vessels[{{ $index }}][change_option]" id="eqp_{{ $index }}"
                            value="eqp" {{ $selectedChange === 'eqp' ? 'checked' : '' }}
                            {{ ($selectedChange && $selectedChange !== 'eqp') || $isDisabled ? 'disabled' : '' }}>
                        <label class="form-check-label" for="eqp_{{ $index }}">Peralatan</label>

                        <div class="change-field mt-2" id="change_eqp_{{ $index }}"
                            style="{{ $selectedChange === 'eqp' ? '' : 'display:none;' }}">
                            <div class="mb-2">
                                <select class="form-select" id="new_request_equipment_group_{{ $index }}"
                                    name="vessels[{{ $index }}][new_request_equipment_group]"
                                    {{ $selectedChange === 'eqp' && !$isDisabled ? '' : 'disabled' }}>
                                    <option selected disabled>Pilih Jenis Peralatan</option>
                                    @foreach ($peralatan as $id => $name)
                                        <option value="{{ $name }}"
                                            {{ $vessel->new_equipment === $name ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-1">
                                <label class="form-label" for="ulasan_equipment_{{ $index }}">Ulasan</label>
                            </div>
                            <div>
                                <textarea class="form-control" id="ulasan_equipment_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_equipment]" rows="2" placeholder="Ulasan"
                                    {{ $selectedChange === 'eqp' && !$isDisabled ? '' : 'disabled' }}>{{ $vessel->new_equipment_reason }}</textarea>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<div class="mb-3">
    <label for="review" class="form-label">Ulasan</label>
    <textarea id="support_review" name="support_review" class="form-control" rows="7"
        {{ old('support_review', $application->appr_kp_remarks ?? '') ? 'disabled' : '' }} required>{{ old('support_review', $application->appr_kp_remarks ?? '') }}</textarea>
    <div class="invalid-feedback d-block"></div>
</div>
