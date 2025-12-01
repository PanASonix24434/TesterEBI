@extends('layouts.app_new_ui')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">

                <div class="card border-0 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center border-0 bg-white">
                        <h4 class="mb-0">Create CodeMaster</h4>
                        <a href="{{ route('code-masters.index') }}" class="btn btn-sm btn-secondary">Back</a>
                    </div>

                    <div class="card-body">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form method="POST" action="{{ route('code-masters.store') }}">
                            @include('systems.code_masters._form', [
                                'codeMaster' => new \App\Models\CodeMaster(),
                                'types' => $types,
                            ])

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
