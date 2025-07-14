@extends('layouts.app_new')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Senarai Permohonan Vesel Sampan</h3>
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
                                                <th>Nama Limbungan</th>
                                                <th>Status</th>
                                                <th>Tarikh Permohonan</th>
                                                <th>Pemohon</th>
                                                <th>FAD</th>
                                                <th>KDP</th>
                                                <th>PPN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($applications as $index => $application)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $application->nama_limbungan }}</td>
                                                    <td>{{ \App\Enums\SampanApplication\ApplicationStatus::toString($application->status) }}</td>

                                                    <td>{{ $application->created_at->format('d/m/Y') }}</td>

                                                    <!-- Pemohon actions -->
                                                    <td>
                                                        @if ($application->fad_approval == 1)
                                                            <a href="{{ route('sampan-application.pemohon.letter_of_undertaking.view', ['id' => $application->id]) }}"
                                                               class="btn btn-sm btn-primary mb-1">Akujanji</a><br>
                                                        @endif
                                                        <a href="{{ route('sampan-application.pemohon.vessel_no_agreement.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">No Vesel</a>
                                                    </td>

                                                    <!-- FAD actions -->
                                                    <td>
                                                        <a href="{{ route('sampan-application.fad.review_comment.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Semak Dokumen</a><br>
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_form.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Borang LPI</a><br>
                                                        <a href="{{ route('sampan-application.fad.payment_receipt_no.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mt-1">Resit Bayaran</a>
                                                    </td>

                                                    <!-- KDP actions -->
                                                    <td>
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_form.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Borang LPI</a><br>
                                                        <a href="{{ route('sampan-application.kdp.review_support.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Semakan Sokongan</a><br>
                                                        <a href="{{ route('sampan-application.kdp.ssd_number.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Serahan SSD</a><br>
                                                        <a href="{{ route('sampan-application.kdp.payment_verification.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Pengesahan Bayaran</a><br>
                                                        <a href="{{ route('sampan-application.kdp.card_print.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">Cetakan Kad</a>
                                                    </td>

                                                    <!-- PPN actions -->
                                                    <td>
                                                        <a href="{{ route('sampan-application.ppn.generate_decision_letter.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">Surat Keputusan</a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center">Tiada rekod permohonan.</td>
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
