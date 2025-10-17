@extends('layouts.app')

@push('styles')
    <style>
        textarea { text-transform: uppercase; }
    </style>
@endpush

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <div class="mb-5">
                            <h3 class="mb-0">
                                PERMOHONAN MESYUARAT 50% PEMBINAAN VESEL Zon A/B
                            </h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="{{ route('administration.announcement.index') }}">Pengumuman</a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page">
                                        Tambah Pengumuman
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="col-form-label m-0 p-0">Senarai Permohonan</div>
                                    <div class="ms-auto">
                                        <!-- Updated button URL as requested -->
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!-- Permohonan Table -->
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Bil.</th>
                                                <th scope="col">Nama Pemohon</th>
                                                <th scope="col">No. Rujukan</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($applications as $index => $application)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $application->user->name ?? '-' }}</td>
                                                    <td>{{ $application->id }}</td>
                                                    <td>{{ $application->applicationStatus->name ?? '-' }}</td>
                                                    <td>
                                                        <a href="{{ url('vessel-application-veselzonab-bic/50-vessel-construction-meeting/create/' . $application->id) }}"
                                                           class="btn btn-info btn-sm">
                                                            Lihat
                                                        </a>
                                                        {{-- Add more actions (Edit/Delete) as needed --}}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">Tiada permohonan.</td>
                                                </tr>
                                            @endforelse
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
@endpush
