@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                        <small>{{$moduleName->name}} - {{$roleName}}</small>
                    </div>
                </div>
                <div class="col-md-6 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item active">
                                {{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}
                            </li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-primary card-tabs mb-4">
                                <div class="card-header">
                                    Senarai Permohonan - Semakan ATF (Authorization To Fish)
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 5%" scope="col">Bil.</th>
                                                <th scope="col">Tarikh Permohonan</th>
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
                                                <td>{{ $application->applicationType->name_ms ?? 'TIDAK DIKETAHUI' }}</td>
                                                <td>
                                                    <span class="btn col-md bg-warning" style="pointer-events: none; cursor: default;">
                                                        {{ $application->applicationStatus->name_ms ?? 'TIDAK DIKETAHUI' }}
                                                    </span>
                                                </td>
                                                <td>{{ $application->no_rujukan }}</td>
                                                <td>
                                                    <button class="btn btn-primary col-md" onclick="window.location.href='{{ route('pindahMilik.atf.semakan-01.create', $application->id) }}'">
                                                        <i class="fa fa-search pr-1"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @else
                                            <tr>
                                                <td class="text-center" colspan="6">TIADA PERMOHONAN DITEMUI.</td>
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
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var msgSuccess = @json(Session::get('success'));
        if (msgSuccess) { alert(msgSuccess); }
        var msgError = @json(Session::get('error'));
        if (msgError) { alert(msgError); }
    });
</script>
@endpush
