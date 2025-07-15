@extends('layouts.app_new')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Senarai Permohonan Vesel Sampan Pengguna</h3>
                        <a href="{{ route('sampan-application.pemohon.application_form.view') }}" class="btn btn-secondary">
                            + Permohonan Baru
                        </a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0 text-white">Senarai Permohonan</h4>
                            </div>

                            <div class="card-body p-4">
                                <div class="table-responsive">
                                <table class="table table-bordered table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Pemohon</td>
                                            <th>Jenis Permohonan</th>
                                            <th>Status</th>
                                            <th>Tarikh Permohonan</th>
                                            <th>Tindakan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($applications as $index => $application)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $application->applicant->name}}</td>
                                                <td>
                                                    @if ($application->resit_pembelian_enjin && $application->resit_pembelian_bot && $application->nama_limbungan)
                                                        Bina Baru
                                                    @else
                                                        Terpakai
                                                    @endif
                                                </td>
                                                    <td>{{ \App\Enums\SampanApplication\ApplicationStatus::toString($application->status) }}</td>
                                                    <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                                    <td>
                                                        <a href="#" class="btn btn-sm btn-primary">Lihat</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center">Tiada rekod permohonan.</td>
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
    @include('inc.sweetalert')
@endpush
