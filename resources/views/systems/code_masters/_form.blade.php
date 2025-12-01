@csrf

@php
    $currentType = old('type', $codeMaster->type ?? '');
    $hasExistingTypes = isset($types) && $types->count() > 0;
@endphp

{{-- Type chooser --}}
<div class="mb-3">
    <label class="form-label d-block">Type</label>

    <div class="d-flex gap-3 mb-2">
        <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="type_mode"
                   id="type_mode_existing"
                   value="existing"
                   {{ $hasExistingTypes && in_array($currentType, $types->toArray()) ? 'checked' : '' }}>
            <label class="form-check-label" for="type_mode_existing">
                Existing Type
            </label>
        </div>

        <div class="form-check">
            <input class="form-check-input"
                   type="radio"
                   name="type_mode"
                   id="type_mode_new"
                   value="new"
                   {{ !$hasExistingTypes || !in_array($currentType, $types->toArray()) ? 'checked' : '' }}>
            <label class="form-check-label" for="type_mode_new">
                New Type
            </label>
        </div>
    </div>

    {{-- Existing types dropdown --}}
    <div id="existing_type_wrapper" class="mb-2" style="display:none;">
        <select id="existing_type_select" class="form-select">
            <option value="">-- Select Type --</option>
            @foreach($types ?? [] as $type)
                <option value="{{ $type }}" @selected($currentType == $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        <small class="text-muted">Pick from existing types.</small>
    </div>

    {{-- New type input --}}
    <div id="new_type_wrapper" style="display:none;">
        <input id="new_type_input"
               type="text"
               class="form-control"
               placeholder="Enter new type..."
               value="{{ $currentType }}">
        <small class="text-muted">Create a brand new type.</small>
    </div>

    {{-- Real field that will be submitted --}}
    <input type="hidden" name="type" id="type_hidden" value="{{ $currentType }}">
</div>

<div class="mb-3">
    <label class="form-label">Code</label>
    <input type="text" name="code" class="form-control"
           value="{{ old('code', $codeMaster->code ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control"
           value="{{ old('name', $codeMaster->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Name (MS)</label>
    <input type="text" name="name_ms" class="form-control"
           value="{{ old('name_ms', $codeMaster->name_ms ?? '') }}">
</div>

<div class="mb-3">
    <label class="form-label">Order</label>
    <input type="number" name="order" class="form-control"
           value="{{ old('order', $codeMaster->order ?? '') }}" min="0">
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_active" value="1"
           @checked(old('is_active', $codeMaster->is_active ?? true))>
    <label class="form-check-label">Active</label>
</div>

<button class="btn btn-success">Save</button>
<a href="{{ route('code-masters.index') }}" class="btn btn-secondary">Cancel</a>

{{-- Simple JS toggle --}}
<script>
    (function () {
        const existingRadio = document.getElementById('type_mode_existing');
        const newRadio = document.getElementById('type_mode_new');

        const existingWrap = document.getElementById('existing_type_wrapper');
        const newWrap = document.getElementById('new_type_wrapper');

        const existingSelect = document.getElementById('existing_type_select');
        const newInput = document.getElementById('new_type_input');
        const hiddenType = document.getElementById('type_hidden');

        function syncHidden(value) {
            hiddenType.value = value || '';
        }

        function updateMode() {
            if (existingRadio.checked) {
                existingWrap.style.display = 'block';
                newWrap.style.display = 'none';
                syncHidden(existingSelect.value);
            } else {
                existingWrap.style.display = 'none';
                newWrap.style.display = 'block';
                syncHidden(newInput.value);
            }
        }

        existingRadio.addEventListener('change', updateMode);
        newRadio.addEventListener('change', updateMode);

        existingSelect?.addEventListener('change', e => syncHidden(e.target.value));
        newInput?.addEventListener('input', e => syncHidden(e.target.value));

        // init
        updateMode();
    })();
</script>
