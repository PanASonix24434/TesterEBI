@csrf

<div class="mb-3">
    <label class="form-label">Parent Module</label>
    <select name="parent_id" class="form-select">
        <option value="">-- None (Top Level) --</option>
        @foreach($parents as $p)
            <option value="{{ $p->id }}"
                @selected(old('parent_id', $module->parent_id ?? null) == $p->id)>
                {{ $p->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Name (BM)</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name', $module->name ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Name (ENG)</label>
        <input type="text" name="name_eng" class="form-control"
            value="{{ old('name_eng', $module->name_eng ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control"
            value="{{ old('slug', $module->slug ?? '') }}" required>
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">URL</label>
        <input type="text" name="url" class="form-control"
            value="{{ old('url', $module->url ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Icon (class)</label>
        <input type="text" name="icon" class="form-control"
            value="{{ old('icon', $module->icon ?? '') }}"
            placeholder="fas fa-home">
    </div>
    <div class="col-md-2 mb-3">
        <label class="form-label">Order</label>
        <input type="number" name="order" class="form-control"
            value="{{ old('order', $module->order ?? 0) }}" required>
    </div>
</div>

<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="is_active" value="1"
        @checked(old('is_active', $module->is_active ?? true))>
    <label class="form-check-label">Active</label>
</div>

<div class="form-check mb-2">
    <input class="form-check-input" type="checkbox" name="is_menu" value="1"
        @checked(old('is_menu', $module->is_menu ?? true))>
    <label class="form-check-label">Show as Menu</label>
</div>

<div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="is_parent_menu" value="1"
        @checked(old('is_parent_menu', $module->is_parent_menu ?? false))>
    <label class="form-check-label">Is Parent Menu (no direct link)</label>
</div>

<button class="btn btn-success">Save</button>
<a href="{{ route('modules.index') }}" class="btn btn-secondary">Cancel</a>
