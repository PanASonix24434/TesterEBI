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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">{{ $applicationType->name }}</h3>
                            <small>{{$moduleName->name}} - {{$roleName}}</small>
                        </div>

                        <!-- MOHON Button -->
                        <div class="btn-group col-md-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                data-bs-target="#mohonModal">
                                MOHON
                            </button>
                        </div>

                        <!-- MOHON Modal -->
                        <div class="modal fade" id="mohonModal" tabindex="-1" aria-labelledby="mohonModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="mohonModalLabel">Pilih Jenis Permohonan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">

                                        <!-- Accordion Info -->
                                        <div class="accordion" id="accordionJenis">
                                            <!-- Tulen -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingTulen">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseTulen"
                                                        aria-expanded="false" aria-controls="collapseTulen">
                                                        Nelayan Tulen
                                                    </button>
                                                </h2>
                                                <div id="collapseTulen" class="accordion-collapse collapse"
                                                    aria-labelledby="headingTulen" data-bs-parent="#accordionJenis">
                                                    <div class="accordion-body">
                                                        <ul class="mb-4">
                                                            <li>Warganegara Malaysia berumur tidak kurang daripada 18 tahun
                                                                yang terlibat dalam aktiviti penangkapan ikan di perairan
                                                                sungai (termasuk tasik, bekas lombong, empangan dan
                                                                lain-lain perairan umum);</li>
                                                            <li>Menjalankan aktiviti penangkapan ikan tidak kurang daripada
                                                                25 hari setiap bulan;</li>
                                                            <li>Sekurang-kurangnya 75% pendapatan purata tahunan adalah
                                                                daripada penangkapan ikan;</li>
                                                            <li>Tiada pekerjaan yang memberikan pendapatan tetap;</li>
                                                            <li>Mempunyai sama ada lesen perkakas atau vesel menangkap ikan
                                                                ATAU berdaftar secara pentadbiran dengan Jabatan Perikanan
                                                                Malaysia bagi Semenanjung Malaysia, Jabatan Pertanian
                                                                Sarawak bagi negeri Sarawak dan Jabatan Perikanan Sabah bagi
                                                                negeri Sabah.</li>
                                                        </ul>
                                                        <a href="{{ route('kadPendaftaran.permohonan-08.create', ['type' => 'tulen']) }}"
                                                            class="btn btn-primary w-100">Mohon Tulen</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Sambilan -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingSambilan">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseSambilan"
                                                        aria-expanded="false" aria-controls="collapseSambilan">
                                                        Nelayan Sambilan
                                                    </button>
                                                </h2>
                                                <div id="collapseSambilan" class="accordion-collapse collapse"
                                                    aria-labelledby="headingSambilan" data-bs-parent="#accordionJenis">
                                                    <div class="accordion-body">
                                                        <ul class="mb-4">
                                                            <li>Warganegara Malaysia berumur tidak kurang daripada 18 tahun
                                                                yang terlibat dalam aktiviti penangkapan ikan di perairan
                                                                sungai (termasuk tasik, bekas lombong, empangan dan
                                                                lain-lain perairan umum);</li>
                                                            <li>Mempunyai sama ada lesen perkakas atau vesel menangkap ikan
                                                                ATAU berdaftar secara pentadbiran dengan Jabatan Perikanan
                                                                Malaysia bagi Semenanjung Malaysia, Jabatan Pertanian
                                                                Sarawak bagi negeri Sarawak dan Jabatan Perikanan Sabah bagi
                                                                negeri Sabah.</li>
                                                        </ul>
                                                        <a href="{{ route('kadPendaftaran.permohonan-08.create', ['type' => 'sambilan']) }}"
                                                            class="btn btn-secondary w-100">Mohon Sambilan</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- End accordion -->

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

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
                                                    <th scope="col">No. Pin</th>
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
                                                            <td>{{ $application->applicationType->name ?? 'TIDAK DIKETAHUI' }}</td>
                                                            <td>
                                                                <span class="btn col-md
                                                                        @if (in_array($application->applicationStatus->code, $appealFeedback)) bg-danger
                                                                        @elseif (in_array($application->applicationStatus->code, $draftFeedback)) btn-warning
                                                                        @elseif (in_array($application->applicationStatus->code, $negativeFeedback)) btn-warning
                                                                        @else bg-success @endif
                                                                    " style="pointer-events: none; cursor: default;">
                                                                    {{ $application->applicationStatus->name ?? 'TIDAK DIKETAHUI' }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $application->no_rujukan }}</td>
                                                            <td>
                                                                @if (!empty($application->fetchPin) && !empty($application->fetchPin->pin_number))
                                                                    {{ $application->fetchPin->pin_number }}
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if (in_array($application->applicationStatus->code, $negativeFeedback))
                                                                                                            <button class="btn btn-warning col-md" onclick="window.location.href='{{ route(
                                                                        $application->applicationStatus->code == '804-1'
                                                                        ? 'kadPendaftaran.permohonan-08.negativeFeedbackDocument'
                                                                        : 'kadPendaftaran.permohonan-08.negativeFeedback',
                                                                        $application->id
                                                                    ) }}'">
                                                                                                                <i class="far fa-edit pr-1"></i>
                                                                                                            </button>
                                                                @elseif (in_array($application->applicationStatus->code, $draftFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route('kadPendaftaran.permohonan-08.negativeFeedback', $application->id) }}'">
                                                                        <i class="fa fa-search pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $appealFeedback))
                                                                    <button class="btn btn-danger col-md"
                                                                        onclick="window.location.href='{{ route('kadPendaftaran.permohonan-08.appealFeedback', $application->id) }}'">
                                                                        <i class="fas fa-redo pr-1"></i>
                                                                    </button>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="text-center" colspan="8">TIADA PERMOHONAN DITEMUI.</td>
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

                // Dynamic input convers ion as the user types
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
