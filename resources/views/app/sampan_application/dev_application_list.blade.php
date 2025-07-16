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
                                                    <td>
                                                        @php
                                                            $status = $application->status;
                                                        @endphp

                                                        @switch($status)
                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::DIBUAT_PEMOHON)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::DISEMAK_FAD)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Dokumen {{$application->fad_approval == 1 ? 'Lengkap' : 'Tidak Lengkap'}}</li>
                                                                    <li>Komen: <i>{{$application->fad_comment}}</i></li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Borang Akujanji Diisi</li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DITETAPKAN)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Tarikh LPI Ditentukan: {{ $application->lpi_set_date ?? '-' }}</li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DISAHKAN)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Tarikh LPI Disahkan: {{ $application->lpi_set_date ?? '-' }}</li>
                                                                    <li>Disahkan oleh: {{ $application->assignedFad?->name ?? '-' }}</li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::LAPORAN_LPI_DIISI)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Laporan LPI telah diisi</li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::DISEMAK_KDP)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Dokumen {{$application->kdp_review == 1 ? 'Lengkap' : 'Tidak Lengkap'}}</li>
                                                                    <li>Permohonan {{$application->kdp_support == 1 ? 'Disokong' : 'Tidak Disokong'}}</li>
                                                                    <li>Komen: <i>{{$application->kdp_comment}}</i></li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::PERS_KAPAL_NO_VESEL_PEMOHON)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>No Vesel {{!$application->applicant_agree_vessel_no ? 'Tidak' : ''}} Dipersetujui</li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::KEPUTUSAN_PPN)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>
                                                                        @switch($application->ppn_decision)
                                                                            @case(1)
                                                                                Permohonan Lulus
                                                                                @break
                                                                            @case(0)
                                                                                Permohonan Tidak Lulus
                                                                                @break
                                                                            @case(-1)
                                                                                Permohonan Tidak Lengkap
                                                                                @break
                                                                            @default
                                                                        @endswitch
                                                                    </li>
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::NO_SSD_DISERAH_KDP)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                </ul>
                                                                @break

                                                            @case(\App\Enums\SampanApplication\ApplicationStatus::RESIT_BAYARAN_FAD)
                                                                {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                <ul class="mb-0">
                                                                    <li>Resit Bayaran diisi oleh FAD</li>
                                                                    <ol>
                                                                        @foreach ($application->paymentReceiptItems as $item)
                                                                            <li>{{ $item->item_name }} — RM {{ number_format($item->item_cost, 2) }}</li>
                                                                        @endforeach
                                                                    </ol>
                                                                </ul>
                                                                @break

                                                                @case(\App\Enums\SampanApplication\ApplicationStatus::BAYARAN_DISAHKAN_KDP)
                                                                    {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                    <ul class="mb-0">
                                                                        <li>Status Resit Bayaran: {{ $application->payment_receipt_complete_status ? 'Lengkap' : 'Tidak Lengkap' }}</li>
                                                                    </ul>
                                                                    @break

                                                                @case(\App\Enums\SampanApplication\ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP)
                                                                    {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                    <ul class="mb-0">
                                                                        <li>No SSD Baharu: {{ $application->new_ssd_license_no ?? '-' }}</li>
                                                                    </ul>
                                                                    @break

                                                                @case(\App\Enums\SampanApplication\ApplicationStatus::KAD_DICETAK_KDP)
                                                                    {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                    <ul class="mb-0">
                                                                        <!-- <li>Kad telah dicetak</li> -->
                                                                    </ul>
                                                                    @break

                                                                @case(\App\Enums\SampanApplication\ApplicationStatus::PERMOHONAN_SELESAI)
                                                                    {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                    <ul class="mb-0">
                                                                        <!-- <li>Permohonan telah selesai</li> -->
                                                                    </ul>
                                                                    @break

                                                                @default
                                                                    {{ \App\Enums\SampanApplication\ApplicationStatus::toString($status) }}
                                                                    <ul class="mb-0">
                                                                        <li>Status Tidak Diketahui</li>
                                                                    </ul>
                                                            @endswitch

                                                    </td>


                                                    <td>{{ $application->created_at->format('d/m/Y') }}</td>

                                                    <!-- Pemohon actions -->
                                                    <td>
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_FAD && $application->fad_approval && $application->lpi_date == null)
                                                            <a href="{{ route('sampan-application.pemohon.letter_of_undertaking.view', ['id' => $application->id]) }}"
                                                               class="btn btn-sm btn-primary mb-1">Akujanji</a><br>
                                                        @endif
                                                        
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_KDP && $application->kdp_review && $application->kdp_support )
                                                        <a href="{{ route('sampan-application.pemohon.vessel_no_agreement.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">No Vesel</a>
                                                        @endif
                                                    </td>

                                                    <!-- FAD actions -->
                                                    <td>
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DIBUAT_PEMOHON || ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_KDP && (!$application->kdp_review || !$application->kdp_support)))
                                                        <a href="{{ route('sampan-application.fad.review_comment.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Semak Dokumen</a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::PEMERIKSAAN_PENDAFTARAN_DIMOHON_PEMOHON)
                                                        <a href="{{ route('sampan-application.fad.lpi_date.view', ['id' => $application->id]) }}"
                                                            class="btn btn-sm btn-primary mb-1">
                                                            Tetapkan Tarikh LPI
                                                            </a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DITETAPKAN)
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_date_verification.view', ['id' => $application->id]) }}"
                                                            class="btn btn-sm btn-primary mb-1">
                                                            Pengesahan Tarikh LPI
                                                            </a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DISAHKAN)
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_form.view', ['id' => $application->id]) }}"
                                                            class="btn btn-sm btn-primary mb-1">Borang LPI</a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::NO_SSD_DISERAH_KDP)
                                                        <a href="{{ route('sampan-application.fad.payment_receipt_no.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mt-1">Resit Bayaran</a><br>
                                                        @endif
                                                    </td>

                                                    <!-- KDP actions -->
                                                    <td>
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DITETAPKAN)
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_date_verification.view', ['id' => $application->id]) }}"
                                                        class="btn btn-sm btn-primary mb-1">
                                                        Pengesahan Tarikh LPI
                                                        </a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::TARIKH_LPI_DISAHKAN)
                                                        <a href="{{ route('sampan-application.fad_kdp.lpi_form.view', ['id' => $application->id]) }}"
                                                            class="btn btn-sm btn-primary mb-1">Borang LPI</a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::LAPORAN_LPI_DIISI || ($application->status == \App\Enums\SampanApplication\ApplicationStatus::DISEMAK_FAD && $application->lpi_date !== null))
                                                        <a href="{{ route('sampan-application.kdp.review_support.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Semakan Sokongan</a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::SURAT_KEPUTUSAN_DIHANTAR_PPN && $application->ppn_decision == 1)
                                                        <a href="{{ route('sampan-application.kdp.ssd_number.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Serahan SSD</a><br>
                                                        @endif  
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::RESIT_BAYARAN_FAD)
                                                        <a href="{{ route('sampan-application.kdp.payment_verification.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary mb-1">Pengesahan Bayaran</a><br>
                                                        @endif
                                                        @if ($application->status == \App\Enums\SampanApplication\ApplicationStatus::BAYARAN_DISAHKAN_KDP ||$application->status == \App\Enums\SampanApplication\ApplicationStatus::NO_SSD_BARU_DISIMPAN_KDP || $application->status == \App\Enums\SampanApplication\ApplicationStatus::KAD_DICETAK_KDP)
                                                        <a href="{{ route('sampan-application.kdp.card_print.view', ['id' => $application->id]) }}"
                                                           class="btn btn-sm btn-primary">Cetakan Kad</a>
                                                        @endif
                                                    </td>

                                                    <!-- PPN actions -->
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
