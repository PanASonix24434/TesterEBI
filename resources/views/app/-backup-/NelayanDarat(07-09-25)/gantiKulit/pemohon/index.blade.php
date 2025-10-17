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
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                        </div>
                        <!-- MOHON Button (Vessel Hull) -->
                        <div class="btn-group col-md-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mohonModal">
                                MOHON
                            </button>
                        </div>

                        <!-- MOHON Modal -->
                        <div class="modal fade" id="mohonModal" tabindex="-1" aria-labelledby="mohonModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="mohonModalLabel">Pilih Jenis Permohonan (Vesel)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">

                                        <div class="accordion" id="accordionVesel">

                                            <!-- Ganti Kulit (Vessel Hull Replacement) -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingGantiVesel">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapseGantiVesel" aria-expanded="false" aria-controls="collapseGantiVesel">
                                                        Ganti Kulit (Termasuk Pelupusan)
                                                    </button>
                                                </h2>
                                                <div id="collapseGantiVesel" class="accordion-collapse collapse" aria-labelledby="headingGantiVesel"
                                                    data-bs-parent="#accordionVesel">
                                                    <div class="accordion-body">
                                                        <p>Permohonan untuk menggantikan vesel sedia ada yang jual, rosak
                                                            atau hilang, termasuk proses pelupusan jika diperlukan.</p>
                                                        <a href="{{ route('gantiKulit.permohonan-06.create2', ['GANTI KULIT']) }}"
                                                            class="btn btn-primary w-100">Mohon Ganti Kulit</a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pelupusan (Vessel Hull Only) -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingPelupusanVesel">
                                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapsePelupusanVesel" aria-expanded="false"
                                                        aria-controls="collapsePelupusanVesel">
                                                        Pelupusan Sahaja
                                                    </button>
                                                </h2>
                                                <div id="collapsePelupusanVesel" class="accordion-collapse collapse"
                                                    aria-labelledby="headingPelupusanVesel" data-bs-parent="#accordionVesel">
                                                    <div class="accordion-body">
                                                        <p>Permohonan untuk pelupusan vesel yang dijual, tidak lagi
                                                            digunakan atau rosak teruk.</p>
                                                        <a href="{{ route('gantiKulit.permohonan-06.create', ['LUPUS']) }}"
                                                            class="btn btn-primary w-100">Mohon Pelupusan</a>
                                                    </div>
                                                </div>
                                            </div>

                                        </div> <!-- End accordion -->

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
                                        <table class="table-borderless table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 5%" scope="col">Bil.</th>
                                                    <th scope="col">Tarikh Permohonan</th>
                                                    <th scope="col">Jenis Permohonan</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">No. Rujukan</th>
                                                    <th scope="col">No. Pin</th>
                                                    <th scope="col">Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($applications->count())
                                                    @foreach ($applications as $key => $application)
                                                        <tr>
                                                            <th scope="row">{{ $loop->iteration }}</th>
                                                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                                                            <!-- Updated Date Format -->
                                                            <td>{{ $application->applicationType->name ?? 'TIDAK DIKETAHUI' }}</td>
                                                            <td>
                                                                <span
                                                                    class="btn col-md @if (in_array($application->applicationStatus->code, $appealFeedback)) bg-danger
                                                                        @elseif (in_array($application->applicationStatus->code, $draftFeedback)) btn-warning
                                                                        @elseif (in_array($application->applicationStatus->code, $negativeFeedback)) btn-warning
                                                                        @else bg-success @endif"
                                                                    style="pointer-events: none; cursor: default;">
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
                                                                @php
                                                                    if (
                                                                        $disposeType === 'PELUPUSAN' &&
                                                                        $application->applicationStatus->code === '604-1'
                                                                    ) {
                                                                        $routeName = 'gantiKulit.permohonan-06.negativeFeedbackDocument2';
                                                                    } elseif ($disposeType === 'PELUPUSAN') {
                                                                        $routeName = 'gantiKulit.permohonan-06.negativeFeedback2';
                                                                    } elseif ($application->applicationStatus->code === '604-1') {
                                                                        $routeName = 'gantiKulit.permohonan-06.negativeFeedbackDocument';
                                                                    } else {
                                                                        $routeName = 'gantiKulit.permohonan-06.negativeFeedback';
                                                                    }
                                                                @endphp

                                                                @if (in_array($application->applicationStatus->code, $negativeFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route($routeName, $application->id) }}'">
                                                                        <i class="far fa-edit pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $draftFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route('gantiKulit.permohonan-06.negativeFeedback', $application->id) }}'">
                                                                        <i class="fa fa-search pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $appealFeedback))
                                                                    <button class="btn btn-danger col-md"
                                                                        onclick="window.location.href='{{ route('gantiKulit.permohonan-06.appealFeedback', $application->id) }}'">
                                                                        <i class="fas fa-redo pr-1"></i>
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

        @endsection

        @push('scripts')
            <script type="text/javascript">
                $(document).ready(function() {
                    // Convert all prefilled input and textarea values to uppercase
                    $("input[type=text], textarea").each(function() {
                        const currentVal = $(this).val();
                        if (currentVal && typeof currentVal === "string") {
                            $(this).val(currentVal.toUpperCase());
                        }
                    });

                    // Dynamic input conversion as the user types
                    $(document).on('input', "input[type=text], textarea", function() {
                        $(this).val(function(_, val) {
                            return val.toUpperCase();
                        });
                    });
                });
            </script>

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
