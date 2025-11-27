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

                        <!-- Apply Button -->
                        <div class="btn-group col-md-2">
                            <a href="{{ route('pindahMilik.permohonan-01.create', ['new' => 1]) }}" class="btn btn-success">
                                MOHON
                            </a>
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
                                        <table class="table-borderless table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 5%" scope="col">Bil.</th>
                                                    <th scope="col">Tarikh Permohonan</th>
                                                    <th scope="col">Pemilik Asal</th>
                                                    <th scope="col">Pemilik Baharu</th>
                                                    <th scope="col">No. Pendaftaran Kapal</th>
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
                                                            <td>{{ $application->pindahMilikOwnership->old_owner_name ?? '-' }}</td>
                                                            <td>
                                                                {{ $application->pindahMilikOwnership->new_owner_name ?? '-' }}
                                                                @if($application->pindahMilikOwnership && $application->pindahMilikOwnership->requires_hebahan)
                                                                    <span class="badge bg-info text-white">HEBAHAN</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $application->pindahMilikOwnership->vessel_no_pendaftaran ?? '-' }}</td>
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
                                                                @if (in_array($application->applicationStatus->code, $negativeFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route('pindahMilik.permohonan-01.negative-feedback', $application->id) }}'">
                                                                        <i class="far fa-edit pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $draftFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route('pindahMilik.permohonan-01.status', $application->id) }}'">
                                                                        <i class="fa fa-search pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $appealFeedback))
                                                                    <button class="btn btn-danger col-md"
                                                                        onclick="window.location.href='{{ route('pindahMilik.permohonan-01.appeal-feedback', $application->id) }}'">
                                                                        <i class="fas fa-redo pr-1"></i>
                                                                    </button>
                                                                @else
                                                                    <button class="btn btn-info col-md"
                                                                        onclick="window.location.href='{{ route('pindahMilik.permohonan-01.status', $application->id) }}'">
                                                                        <i class="fa fa-eye pr-1"></i>
                                                                    </button>
                                                                @endif
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td class="text-center" colspan="9">TIADA PERMOHONAN DITEMUI.</td>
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
