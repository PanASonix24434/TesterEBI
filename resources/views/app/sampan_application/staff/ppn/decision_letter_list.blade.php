@extends('layouts.app_new')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 mb-4">
                        <h3 class="mb-0">Senarai Surat Keputusan Permohonan Vesel Sampan</h3>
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
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON && $application->applicant_agree_vessel_no)
                                                        <a href="{{ route('sampan-application.ppn.generate_decision_letter.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">Surat Keputusan</a>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::KEPUTUSAN_PPN && $application->ppn_decision !== null)
                                                        <form method="POST" action="{{ route('sampan-application.ppn.decision_letter.send') }}">
                                                        @csrf
                                                        <input type="hidden" name="application_id" value="{{ $application->id }}">
                                                        <button type="submit" class="btn btn-primary">Hantar Surat Keputusan</button>
                                                        </form>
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
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
