<div class="row mt-3">
    <div class="col-12 mb-2">
        <label class="form-label text-primary">Penglibatan Dalam industri Perikanan Sedia Ada</label>
        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
    </div>
</div>
<div class="mt-3">
    <label class="form-label d-block mb-2">Pernah Terlibat Dalam industri Perikanan ? :</label>

    <div class="form-check form-check-inline mb-0">
        <input class="form-check-input terlibat-radio" type="radio" name="involvement_status" id="involvement_status_ya" value="1" data-form="{{ $formId }}" 
            {{ old('involvement_status', $form?->involvement_status) == '1' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
        <label class="form-check-label" for="involvement_status_ya">Ya</label>
    </div>
    <div class="form-check form-check-inline mb-0">
        <input class="form-check-input terlibat-radio" type="radio" name="involvement_status" id="involvement_status_tidak" value="0" data-form="{{ $formId }}" 
            {{ old('involvement_status', $form?->involvement_status ?? '0') == '0' ? 'checked' : '' }} @if(!empty($readonly)) disabled @endif>
        <label class="form-check-label" for="involvement_status_tidak">Tidak</label>
    </div>
    <span id="involvement_status_error" class="text-danger" role="alert">
        @error('involvement_status')
            <strong>{{ $message }}</strong>
        @enderror
    </span>
</div>
<div id="additionalFields" class="additional-fields" data-form="{{ $formId }}" style="display:none;">
    <div >
        <label class="form-label d-block mb-2">Bilangan Vesel Mendaftar :</label>
        <input type="number" class="form-control" name="quantity_vessel" value="{{$form?->quantity_vessel}}" @if(!empty($readonly)) disabled @endif>
        <span id="quantity_vessel_error" class="text-danger" role="alert">
            @error('quantity_vessel')
                <strong>{{ $message }}</strong>
            @enderror
        </span>
    </div>
    <div>
        <label class="form-label d-block mb-2">Industri Huluan/Hiliran Perikanan :</label>

        <div class="row">
            @php
                $selectedIndustries = $form?->industry ?? [];
                if (is_string($selectedIndustries)) {
                    $selectedIndustries = explode(',', $selectedIndustries); // just in case it's a comma-separated string
                }
            @endphp

            <div class="col-md-6">
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Pemprosesan" id="industry1"
                        {{ in_array('Pemprosesan', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry1">Pemprosesan</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Limbungan" id="industry2"
                        {{ in_array('Limbungan', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry2">Limbungan</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Kilang Ais" id="industry3"
                        {{ in_array('Kilang Ais', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry3">Kilang Ais</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Bilik Sejuk" id="industry4"
                        {{ in_array('Bilik Sejuk', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry4">Bilik Sejuk</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Pemborong Perikanan" id="industry5"
                        {{ in_array('Pemborong Perikanan', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry5">Pemborong Perikanan</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" name="industry[]" value="Peruncitan Perikanan" id="industry6"
                        {{ in_array('Peruncitan Perikanan', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry6">Peruncitan Perikanan</label>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input lain-checkbox" type="checkbox" name="industry[]" value="Lain-lain" id="industry7"
                        data-form="{{ $formId }}" {{ in_array('Lain-lain', $selectedIndustries) ? 'checked' : '' }}
                        @if(!empty($readonly)) disabled @endif>
                    <label class="form-check-label" for="industry7">Lain-lain</label>
                </div>
                <div id="otherIndustryInput" class="mt-2 lain-input"
                    style="{{ in_array('Lain-lain', $selectedIndustries) ? '' : 'display: none;' }}"
                    data-form="{{ $formId }}" @if(!empty($readonly)) disabled @endif>
                    <input type="text" name="industry_other" class="form-control" placeholder="Sila Nyatakan"
                        value="{{ old('industry_other', $form?->industry_other) }}">
                </div>
            </div>

        </div>

        <span id="industry_error" class="text-danger" role="alert"> 
            @error('industry') 
                <strong>{{ $message }}</strong>
            @enderror
        </span>
    </div>

</div>

