@php
    $peralatan = \App\Http\Controllers\Vessel\VesselLicenseController::getPeralatan();
    $pangkalan = \App\Http\Controllers\Vessel\VesselLicenseController::getPangkalan();
@endphp

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Keputusan Permohonan</h6>

<p class="mb-4 leading-relaxed">
    Dengan {{ $appResult ? 'sukacita' : 'dukacita' }} dimaklumkan bahawa status permohonan anda bagi
    <strong>Permohonan Perolehan Lesen Vesel Dan Peralatan Menangkap Ikan C2/C3/Angkut ({{ $application->ref_no }})</strong>
    telah <strong>{{ $appResult ? 'DILULUSKAN' : 'DITOLAK' }}</strong> mengikut syarat yang telah ditetapkan.
</p>

<p class="leading-relaxed">Untuk butiran dan maklumat lanjut, sila rujuk:</p>

@if ($application->status == 11)
    <p><i class="fa fa-file-alt me-1"></i><a href="{{ route('kpv0102.permohonanLesenVesel.suratKelulusanKPV0102', $application->id) }}" target="_blank"> Surat Tawaran Permohonan</a></p>
@else
    <p><i class="fa fa-file-alt me-1"></i><a href="{{ route('kpv0102.permohonanLesenVesel.suratKelulusanKPV0102', $application->id) }}" target="_blank"> Surat Keputusan Permohonan</a></p>
@endif

<h6 class="section-title"
    style="font-weight: bold; font-size: 0.9rem; color: #1070d5; border-bottom: 2px solid #1070d5; padding-bottom: 5px; margin-bottom: 2%;">
    Pengesahan Tawaran Syarat Keputusan</h6>

<label>Berdasarkan surat keputusan dan surat tawaran syarat diatas :</label>
<div class="mb-6">
    <div class="form-check">
        <input class="form-check-input decision-radio" type="radio" name="check_is_accepted" id="check_is_accepted_1"
            value="1"
            {{ $application->status == 19 ? '' : ($application->is_accepted === 1 ? 'checked' : '') }}
            {{ $application->status == 19 ? '' : (!is_null($application->is_accepted) && $application->is_accepted !== 1 ? 'disabled' : '') }}>
        <label class="form-check-label" for="check_is_accepted_1">Saya menerima dan bersetuju dengan syarat yang telah
            ditetapkan</label>
    </div>
    <div class="form-check">
        <input class="form-check-input decision-radio" type="radio" name="check_is_accepted" id="check_is_accepted_0"
            value="0"
            {{ $application->status == 19 ? '' : ($application->is_accepted === 0 ? 'checked' : '') }}
            {{ $application->status == 19 ? '' : (!is_null($application->is_accepted) && $application->is_accepted !== 0 ? 'disabled' : '') }}>
        <label class="form-check-label" for="check_is_accepted_0">Saya menolak tawaran tersebut dengan sebab dan
            justifikasi yang kukuh</label>
    </div>
</div>

<div id="rejection-details" style="display: none;">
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
                    $isDisabled = !in_array($application->status, [11, 15, 16, 17, 18]);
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
                                {{ $isDisabled || ($selectedChange && $selectedChange !== 'acq') ? 'disabled' : '' }}>
                            <label class="form-check-label" for="acq_{{ $index }}">Jenis Perolehan</label>
                            <div class="change-field mt-2" id="change_acq_{{ $index }}"
                                style="{{ $selectedChange === 'acq' ? '' : 'display:none;' }}">
                                <div class="mb-2">
                                    <select class="form-select" id="new_acquisition_type_{{ $index }}"
                                        name="vessels[{{ $index }}][new_acquisition_type]"
                                        {{ $isDisabled || ($selectedChange && $selectedChange !== 'acq') ? 'disabled' : '' }}>
                                        <option value="">Pilih Jenis Perolehan</option>
                                        @foreach (['Bina baru dalam negara', 'Bina baru luar negara', 'Terpakai tempatan', 'Terpakai luar negara'] as $option)
                                            <option value="{{ $option }}"
                                                {{ $vessel->new_acquisition_type === $option ? 'selected' : '' }}>
                                                {{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <textarea class="form-control" id="ulasan_acquisition_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_acquisition]" rows="2"
                                    {{ $isDisabled || ($selectedChange && $selectedChange !== 'acq') ? 'disabled' : '' }}>{{ $vessel->reason_new_acquisition }}</textarea>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input tukar-radio" type="radio"
                                name="vessels[{{ $index }}][change_option]" id="base_{{ $index }}"
                                value="base" {{ $selectedChange === 'base' ? 'checked' : '' }}
                                {{ $isDisabled || ($selectedChange && $selectedChange !== 'base') ? 'disabled' : '' }}>
                            <label class="form-check-label" for="base_{{ $index }}">Pangkalan</label>
                            <div class="change-field mt-2" id="change_base_{{ $index }}"
                                style="{{ $selectedChange === 'base' ? '' : 'display:none;' }}">
                                <div class="mb-2">
                                    <select class="form-select" id="new_location_{{ $index }}"
                                        name="vessels[{{ $index }}][new_location]"
                                        {{ $isDisabled || ($selectedChange && $selectedChange !== 'base') ? 'disabled' : '' }}>
                                        <option value="">Pilih Pangkalan</option>
                                        @foreach ($pangkalan as $pang)
                                            <option value="{{ $pang->nama_pangkalan }}"
                                                {{ $vessel->new_location === $pang->nama_pangkalan ? 'selected' : '' }}>
                                                {{ $pang->nama_pangkalan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <textarea class="form-control" id="ulasan_location_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_location]" rows="2"
                                    {{ $isDisabled || ($selectedChange && $selectedChange !== 'base') ? 'disabled' : '' }}>{{ $vessel->new_location_reason }}</textarea>
                            </div>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input tukar-radio" type="radio"
                                name="vessels[{{ $index }}][change_option]" id="eqp_{{ $index }}"
                                value="eqp" {{ $selectedChange === 'eqp' ? 'checked' : '' }}
                                {{ $isDisabled || ($selectedChange && $selectedChange !== 'eqp') ? 'disabled' : '' }}>
                            <label class="form-check-label" for="eqp_{{ $index }}">Peralatan</label>
                            <div class="change-field mt-2" id="change_eqp_{{ $index }}"
                                style="{{ $selectedChange === 'eqp' ? '' : 'display:none;' }}">
                                <div class="mb-2">
                                    <select class="form-select" id="new_request_equipment_group_{{ $index }}"
                                        name="vessels[{{ $index }}][new_request_equipment_group]"
                                        {{ $isDisabled || ($selectedChange && $selectedChange !== 'eqp') ? 'disabled' : '' }}>
                                        <option selected disabled>Pilih Jenis Peralatan</option>
                                        @foreach ($peralatan as $id => $name)
                                            <option value="{{ $name }}"
                                                {{ $vessel->new_equipment === $name ? 'selected' : '' }}>
                                                {{ $name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <textarea class="form-control" id="ulasan_equipment_{{ $index }}"
                                    name="vessels[{{ $index }}][ulasan_equipment]" rows="2"
                                    {{ $isDisabled || ($selectedChange && $selectedChange !== 'eqp') ? 'disabled' : '' }}>{{ $vessel->new_equipment_reason }}</textarea>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{-- UNTUK PPT KALAU DIA TOLAK --}}
@if($application->status == '15' && $application->ppt_change_approved == '0')
<div class="mb-3">
    <label for="review" class="form-label">Ulasan Ditolak</label>
    <textarea id="support_review" name="support_review" class="form-control" rows="7" disabled>{{ old('support_review', $application->ppt_change_remarks ?? '') }}</textarea>
    <div class="invalid-feedback d-block"></div>
</div>
@endif

@if($application->status == '17')
<div class="mb-3">
    <label for="review" class="form-label">Ulasan Ditolak</label>
    <textarea id="support_review" name="support_review" class="form-control" rows="7" disabled>{{ old('support_review', $reviewKCT->review ?? '') }}</textarea>
    <div class="invalid-feedback d-block"></div>
</div>
@endif

@if($application->status == '18')
<div class="mb-3">
    <label for="review" class="form-label">Ulasan Ditolak</label>
    <textarea id="support_review" name="support_review" class="form-control" rows="7" disabled>{{ old('support_review', $reviewKCT2->review ?? '') }}</textarea>
    <div class="invalid-feedback d-block"></div>
</div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.decision-radio');
        const rejectionDetails = document.getElementById('rejection-details');

        function toggleRejectionTable() {
            const selected = document.querySelector('input[name="check_is_accepted"]:checked');
            rejectionDetails.style.display = selected && selected.value === '0' ? 'block' : 'none';
        }

        toggleRejectionTable();
        radios.forEach(radio => {
            radio.addEventListener('change', toggleRejectionTable);
        });

        const tukarRadios = document.querySelectorAll('.tukar-radio');
        tukarRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                const index = this.name.match(/\d+/)[0];
                ['acq', 'base', 'eqp'].forEach(type => {
                    const section = document.querySelector(`#change_${type}_${index}`);
                    const inputs = section.querySelectorAll('select, textarea');
                    section.style.display = 'none';
                    inputs.forEach(el => el.disabled = true);
                });
                const selectedSection = document.querySelector(`#change_${this.value}_${index}`);
                const selectedInputs = selectedSection.querySelectorAll('select, textarea');
                selectedSection.style.display = 'block';
                selectedInputs.forEach(el => el.disabled = false);
            });
        });
    });
</script>
