@extends('layouts.app_new')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Senarai Permohonan Vesel Sampan Pengguna</h3>
                        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#applicationTypeModal">
                            + Permohonan
                        </button>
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
                                                    <td>@include('partials.sampan_application_status', ['application' => $application])</td>
                                                    <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                                    <td>
                                                    @if (
                                                        ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_FAD && 
                                                        $application->fad_approval && 
                                                        $application->lpi_date == null) ||

                                                        ($application->status == \App\Enums\SampanApplication\ApplicationStatus::RAYUAN_DIBUAT_PEMOHON &&
                                                        $application->lpi_date && 
                                                        \Carbon\Carbon::parse($application->lpi_date)->lessThan(now()->subMonths(6)))
                                                    )
                                                        <a href="{{ route('sampan-application.pemohon.letter_of_undertaking.view', ['id' => $application->id]) }}"
                                                        class="btn btn-sm btn-primary mb-1">Akujanji</a><br>
                                                    @endif

                                                        
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_KDP && $application->kdp_review && $application->kdp_support )
                                                        <a href="{{ route('sampan-application.pemohon.vessel_no_agreement.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">No Vesel</a>
                                                        @endif

                                                        @if (
                                                            in_array($application->status, [
                                                                // \App\Enums\SampanApplication\ApplicationStatus::KEPUTUSAN_PPN,
                                                                \App\Enums\SampanApplication\ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN
                                                            ]) && $application->ppn_decision === 0
                                                        )
                                                        <a href="{{ route('sampan-application.pemohon.appeal.view', ['id' => $application->id]) }}" class="btn btn-sm btn-warning mt-1">Buat Rayuan</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center">Tiada rekod permohonan.</td>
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

    <!-- Application Type Selection Modal -->
    <div class="modal fade" id="applicationTypeModal" tabindex="-1" aria-labelledby="applicationTypeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="applicationTypeModalLabel">Pilih Jenis Permohonan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-ship fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title">Bina Baru</h5>
                                    <p class="card-text">Permohonan untuk vesel sampan yang dibina baru</p>
                                    <a href="{{ route('sampan-application.pemohon.application_form.view') }}?type=bina_baru" class="btn btn-primary">Pilih Bina Baru</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-exchange-alt fa-3x text-success mb-3"></i>
                                    <h5 class="card-title">Terpakai Tempatan</h5>
                                    <p class="card-text">Permohonan untuk vesel sampan terpakai tempatan</p>
                                    <a href="{{ route('sampan-application.pemohon.application_form.view') }}?type=terpakai_tempatan" class="btn btn-success">Pilih Terpakai Tempatan</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
