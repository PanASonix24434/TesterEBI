@extends('layouts.app_new_ui')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Modules</h3>
        <a class="btn btn-primary" href="{{ route('modules.create') }}">New Module</a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Centered Wrapper --}}
    <div class="row justify-content-center">
        {{-- <div class="col-lg-10 col-xl-9"> --}}

            @foreach($modules->whereNull('parent_id') as $parent)
                @php
                    $collapseId = 'collapseParent_' . $parent->id;
                @endphp

                {{-- Parent Card --}}
                <div class="card shadow-sm mb-3 border-0">
                    
                    {{-- Parent Header (click to toggle children) --}}
                    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3"
                         role="button"
                         data-bs-toggle="collapse"
                         data-bs-target="#{{ $collapseId }}"
                         aria-expanded="false"
                         aria-controls="{{ $collapseId }}">

                        {{-- Parent Info --}}
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="mb-0 fw-bold">
                                    {{ $parent->name }}
                                </h5>
                                @if($parent->icon)
                                    <i class="{{ $parent->icon }}"></i>
                                @endif
                            </div>

                            <div class="text-muted small mt-1">
                                <span><strong>Order:</strong> {{ $parent->order }}</span> |
                                <span><strong>Slug:</strong> {{ $parent->slug }}</span> |
                                <span><strong>URL:</strong> {{ $parent->url }}</span>
                            </div>

                            <div class="mt-2 d-flex gap-2 flex-wrap">
                                <span class="badge {{ $parent->is_menu ? 'bg-success' : 'bg-secondary' }}">
                                    Menu: {{ $parent->is_menu ? 'Yes' : 'No' }}
                                </span>
                                <span class="badge {{ $parent->is_parent_menu ? 'bg-info' : 'bg-secondary' }}">
                                    Parent Menu: {{ $parent->is_parent_menu ? 'Yes' : 'No' }}
                                </span>
                                <span class="badge {{ $parent->is_active ? 'bg-primary' : 'bg-danger' }}">
                                    Active: {{ $parent->is_active ? 'Yes' : 'No' }}
                                </span>
                            </div>
                        </div>

                        {{-- Right side: actions + chevron --}}
                        <div class="d-flex align-items-center gap-2">

                            {{-- Actions (stop collapse trigger on click) --}}
                            <div class="text-end" onclick="event.stopPropagation();">
                                <a class="btn btn-sm btn-primary mb-1"
                                   href="{{ route('modules.create', ['parent_id' => $parent->id]) }}">
                                    Add Child
                                </a>

                                <a class="btn btn-sm btn-warning mb-1"
                                   href="{{ route('modules.edit', $parent) }}">
                                    Edit
                                </a>

                                <form class="d-inline" method="POST" action="{{ route('modules.destroy', $parent) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger mb-1"
                                            onclick="return confirm('Delete?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                            {{-- Chevron --}}
                            <span class="text-muted fs-4 ms-1">
                                ▾
                            </span>
                        </div>
                    </div>

                    {{-- Collapsible Children --}}
                    <div id="{{ $collapseId }}" class="collapse">
                        @if($parent->childs->count())
                            <div class="list-group list-group-flush">
                                @foreach($parent->childs as $child)
                                    <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">

                                        <div>
                                            <div class="fw-semibold">
                                                ↳ {{ $child->name }}
                                                @if($child->icon)
                                                    <i class="{{ $child->icon }} ms-1"></i>
                                                @endif
                                            </div>

                                            <div class="text-muted small">
                                                <span><strong>Order:</strong> {{ $child->order }}</span> |
                                                <span><strong>Slug:</strong> {{ $child->slug }}</span> |
                                                <span><strong>URL:</strong> {{ $child->url }}</span>
                                            </div>

                                            <div class="mt-1 d-flex gap-2 flex-wrap">
                                                <span class="badge {{ $child->is_menu ? 'bg-success' : 'bg-secondary' }}">
                                                    Menu: {{ $child->is_menu ? 'Yes' : 'No' }}
                                                </span>
                                                <span class="badge {{ $child->is_parent_menu ? 'bg-info' : 'bg-secondary' }}">
                                                    Parent Menu: {{ $child->is_parent_menu ? 'Yes' : 'No' }}
                                                </span>
                                                <span class="badge {{ $child->is_active ? 'bg-primary' : 'bg-danger' }}">
                                                    Active: {{ $child->is_active ? 'Yes' : 'No' }}
                                                </span>
                                            </div>
                                        </div>

                                        {{-- Child Actions --}}
                                        <div class="text-end">
                                            <a class="btn btn-sm btn-warning mb-1"
                                               href="{{ route('modules.edit', $child) }}">
                                                Edit
                                            </a>

                                            <form class="d-inline" method="POST" action="{{ route('modules.destroy', $child) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger mb-1"
                                                        onclick="return confirm('Delete?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-3 text-muted small">
                                No child modules.
                            </div>
                        @endif
                    </div>

                </div>
            @endforeach

        {{-- </div> --}}
    </div>
</div>
@endsection
