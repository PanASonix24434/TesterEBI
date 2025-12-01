@extends('layouts.app_new_ui')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Edit Module</h4>
                    <a href="{{ route('modules.index') }}" class="btn btn-sm btn-secondary">
                        Back
                    </a>
                </div>

                <div class="card-body">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Flash Error --}}
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('modules.update', $module) }}">
                        @csrf
                        @method('PUT')

                        @include('systems.modules._form', [
                            'module' => $module,
                            'selectedParent' => null
                        ])
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
