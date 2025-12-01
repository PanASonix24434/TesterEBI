@extends('layouts.app_new_ui')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Code Masters</h3>
        <a class="btn btn-primary" href="{{ route('code-masters.create') }}">New CodeMaster</a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Search Card --}}
    <form method="GET" action="{{ route('code-masters.index') }}"
          class="card card-body mb-3 shadow-sm border-0">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="">-- All Types --</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" @selected(request('type') == $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Code</label>
                <input type="text" name="code" class="form-control"
                       value="{{ request('code') }}" placeholder="Search code...">
            </div>

            <div class="col-md-4">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control"
                       value="{{ request('name') }}" placeholder="Search name...">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Search</button>
                <a href="{{ route('code-masters.index') }}"
                   class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </div>
    </form>

    {{-- List Card --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Type</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Name (MS)</th>
                        <th>Order</th>
                        <th>Active</th>
                        <th class="text-end" style="width:160px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($codeMasters as $cm)
                        <tr>
                            <td>{{ $cm->type }}</td>
                            <td>{{ $cm->code }}</td>
                            <td>{{ $cm->name }}</td>
                            <td>{{ $cm->name_ms }}</td>
                            <td>{{ $cm->order }}</td>
                            <td>
                                <span class="badge {{ $cm->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $cm->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-warning"
                                   href="{{ route('code-masters.edit', $cm) }}">
                                    Edit
                                </a>

                                <form class="d-inline" method="POST"
                                      action="{{ route('code-masters.destroy', $cm) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this CodeMaster?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white">
            {{ $codeMasters->links() }}
        </div>
    </div>

</div>
@endsection
