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
                            <li class="breadcrumb-item active">
                                {{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}
                            </li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <!-- row -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card card-primary card-tabs mb-4">

                                <div class="card-header">
                                    Senarai Permohonan - Laporan LPI
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                    <table class="table table-borderless">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 5%" scope="col">Bil.</th>
                                                <th scope="col">Tarikh Permohonan</th>
                                                <th scope="col">Tarikh Pemeriksaan</th>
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
                                                <td>{{ $application->inspection_date ? \Carbon\Carbon::parse($application->inspection_date)->format('d/m/Y') : 'BELUM DITETAPKAN' }}</td>
                                                <td>{{ $application->applicationType->name_ms ?? 'TIDAK DIKETAHUI' }}</td>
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
                                                    @if (in_array($application->applicationStatus->code, $positiveFeedback))
                                                    <button class="btn btn-primary col-md" onclick="window.location.href='{{ route('pindahMilik.laporanLpi-01.create', $application->id) }}'">
                                                        <i class="fa fa-clipboard pr-1"></i>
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
        <script>
            document.addEventListener("DOMContentLoaded", function() {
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
