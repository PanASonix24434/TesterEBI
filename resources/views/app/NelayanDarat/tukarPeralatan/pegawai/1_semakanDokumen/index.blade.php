@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{$moduleName->name}} - {{$roleName}}</small>
                        </div>

                    </div>
                    <div class="col-md-6 align-content-center">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb" class="d-flex   justify-content-end">
                            <ol class="breadcrumb text-center">
                                {{-- <li class="breadcrumb-item">
                                    <a href="http://127.0.0.1:8000/tukarPeralatan/semakanDokumen-04">{{
                                        \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li> --}}
                                <li class="breadcrumb-item active">
                                    {{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}
                                </li>
                                {{-- <li class="breadcrumb-item active" aria-current="page">{{$moduleName->name}}</a></li>
                                --}}
                                {{-- <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li> --}}

                            </ol>
                        </nav>
                    </div>
                    <div>
                        <!-- row -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card card-primary card-tabs mb-4">

                                    <div class="card-header">
                                        Senarai Permohonan
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-borderless">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 5%" scope="col">Bil.</th>
                                                        <th scope="col">Tarikh Permohonan</th>
                                                        <th scope="col">No. Kad Pengenalan</th>
                                                        <th scope="col">Jenis Permohonan</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">No. Rujukan</th>
                                                        <th scope="col">Tindakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($applications->count())
                                                        @foreach ($applications as $application)
                                                            <tr>
                                                                <th scope="row">{{ $loop->iteration }}</th>
                                                                <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                                                <td>{{ $application->user->username }}</td>
                                                                <td>{{ $application->applicationType->name ?? 'TIDAK DIKETAHUI' }}
                                                                </td>
                                                                <td>
                                                                    <span class="btn col-md
                                                                        @if (in_array($application->applicationStatus->code, $positiveFeedback)) bg-success
                                                                        @elseif (in_array($application->applicationStatus->code, $negativeFeedback)) btn-warning
                                                                        @else bg-secondary @endif
                                                                    " style="pointer-events: none; cursor: default;">
                                                                        {{ $application->applicationStatus->name_ms ?? 'TIDAK DIKETAHUI' }}
                                                                    </span>
                                                                </td>
                                                                <td>{{ $application->no_rujukan }}</td>
                                                                <td>
                                                                    @php
                                                                        $statusCode = $application->applicationStatus->code ?? '404-3';
                                                                    @endphp

                                                                    @if (in_array($statusCode, $negativeFeedback))
                                                                                                                <button class="btn btn-warning col-md" onclick="window.location.href='{{ $statusCode == '404-3'
                                                                        ? route('tukarPeralatan.semakanDokumen-04.create2', $application->id)
                                                                        : route('tukarPeralatan.semakanDokumen-04.create', $application->id) }}'">
                                                                                                                    <i class="far fa-edit pr-1"></i>
                                                                                                                </button>
                                                                    @elseif (in_array($statusCode, $positiveFeedback))
                                                                        <button class="btn btn-primary col-md"
                                                                            onclick="window.location.href='{{ route('tukarPeralatan.semakanDokumen-04.create', $application->id) }}'">
                                                                            <i class="fa fa-search pr-1"></i>
                                                                        </button>
                                                                    @endif
                                                                </td>

                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td class="text-center" colspan="7">TIADA PERMOHONAN DITEMUI.</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endsection

        @push('scripts')
            <script type="text/javascript">
                $(document).ready(function () {
                    // Convert all prefilled input and textarea values to uppercase
                    $("input[type=text], textarea").each(function () {
                        const currentVal = $(this).val();
                        if (currentVal && typeof currentVal === "string") {
                            $(this).val(currentVal.toUpperCase());
                        }
                    });

                    // Dynamic input conversion as the user types
                    $(document).on('input', "input[type=text], textarea", function () {
                        $(this).val(function (_, val) {
                            return val.toUpperCase();
                        });
                    });
                });

            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    // Display success message from Laravel session
                    var msgSuccess = @json(Session::get('success'));
                    if (msgSuccess) {
                        alert(msgSuccess);
                    }

                    // Display error message from Laravel session
                    var msgError = @json(Session::get('error'));
                    if (msgError) {
                        alert(msgError);
                    }
                });

            </script>
        @endpush
