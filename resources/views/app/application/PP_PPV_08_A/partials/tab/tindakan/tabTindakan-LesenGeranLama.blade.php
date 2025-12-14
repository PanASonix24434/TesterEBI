@php
    $heading = $heading ?? 'Tindakan: Lesen & Geran Lama';
    $headingClass = $headingClass ?? 'fw-bold mb-0';
    $description = $description ?? 'Sila masukkan nombor lesen lama dan nombor geran lama untuk tujuan rujukan dan pengesahan.';
    $descriptionClass = $descriptionClass ?? 'text-muted';
    $rowClass = $rowClass ?? 'row mb-3';
    $dividerClass = $dividerClass ?? null;

    $licenseWrapperClass = $licenseWrapperClass ?? 'col-md-6';
    $grantWrapperClass = $grantWrapperClass ?? 'col-md-6';

    $licenseFieldName = $licenseFieldName ?? 'old_license_no';
    $licenseFieldId = $licenseFieldId ?? $licenseFieldName;
    $licenseLabel = $licenseLabel ?? 'No. Lesen Lama';
    $licensePlaceholder = $licensePlaceholder ?? 'Masukkan nombor lesen lama';
    $licenseHelper = $licenseHelper ?? 'Sila masukkan nombor lesen lama yang sah.';
    $licenseRequired = $licenseRequired ?? true;
    $licenseValue = old($licenseFieldName, $licenseValue ?? '');

    $grantFieldName = $grantFieldName ?? 'old_grant_no';
    $grantFieldId = $grantFieldId ?? $grantFieldName;
    $grantLabel = $grantLabel ?? 'No. Geran Lama';
    $grantPlaceholder = $grantPlaceholder ?? 'Masukkan nombor geran lama';
    $grantHelper = $grantHelper ?? 'Sila masukkan nombor geran lama yang sah.';
    $grantRequired = $grantRequired ?? true;
    $grantValue = old($grantFieldName, $grantValue ?? '');
@endphp

@if(!empty($heading))
    <h5 class="{{ $headingClass }}">{{ $heading }}</h5>
@endif

@if(!empty($description))
    <small class="{{ $descriptionClass }}">{{ $description }}</small>
@endif

@if(!is_null($dividerClass))
    <hr class="{{ $dividerClass }}">
@else
    <hr>
@endif

<div class="{{ $rowClass }}">
    <!-- No. Lesen -->
    <div class="{{ $licenseWrapperClass }}">
        <label for="{{ $licenseFieldId }}" class="form-label fw-bold">
            {{ $licenseLabel }} @if($licenseRequired)<span class="text-danger">*</span>@endif
        </label>
        <input
            type="text"
            class="form-control"
            id="{{ $licenseFieldId }}"
            name="{{ $licenseFieldName }}"
            placeholder="{{ $licensePlaceholder }}"
            value="{{ $licenseValue }}"
            @if($licenseRequired) required @endif
        >
        @if(!empty($licenseHelper))
            <small class="text-muted">{{ $licenseHelper }}</small>
        @endif
    </div>

    <!-- No. Geran -->
    <div class="{{ $grantWrapperClass ?? 'col-md-6' }}">
        <label for="{{ $grantFieldId }}" class="form-label fw-bold">
            {{ $grantLabel }} @if($grantRequired)<span class="text-danger">*</span>@endif
        </label>
        <input
            type="text"
            class="form-control"
            id="{{ $grantFieldId }}"
            name="{{ $grantFieldName }}"
            placeholder="{{ $grantPlaceholder }}"
            value="{{ $grantValue }}"
            @if($grantRequired) required @endif
        >
        @if(!empty($grantHelper))
            <small class="text-muted">{{ $grantHelper }}</small>
        @endif
    </div>
</div>
