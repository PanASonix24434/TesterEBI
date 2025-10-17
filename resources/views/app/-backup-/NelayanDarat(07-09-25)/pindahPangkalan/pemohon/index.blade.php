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

                        <!-- Empty div or content can be added here for spacing -->
                        <!-- Trigger Modal -->
<div class="btn-group col-md-2">
  <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pangkalanModal">
    MOHON
  </button>
</div>

<!-- Modal -->
<div class="modal fade" id="pangkalanModal" tabindex="-1" aria-labelledby="pangkalanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 shadow">

      <div class="modal-header">
        <h5 class="modal-title" id="pangkalanModalLabel">Pilih Jenis Permohonan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body">
        <!-- Accordion -->
        <div class="accordion" id="accordionPangkalan">

          <!-- Dalam Daerah -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingDalam">
              <button class="accordion-button collapsed" type="button"
                      data-bs-toggle="collapse" data-bs-target="#collapseDalam"
                      aria-expanded="false" aria-controls="collapseDalam">
                Dalam Daerah
              </button>
            </h2>
            <div id="collapseDalam" class="accordion-collapse collapse"
                 aria-labelledby="headingDalam" data-bs-parent="#accordionPangkalan">
              <div class="accordion-body">
                <ul class="mb-4">
                  <li>Menukar <strong>jeti</strong> dan <strong>sungai</strong> sahaja dalam daerah yang sama.</li>
                  <li>Pemeriksaan dan kelulusan dibuat oleh <strong>daerah yang sama</strong>.</li>
                  <li><strong>Wajib:</strong> Surat pengesahan daripada <strong>lokasi asal</strong> dan <strong>lokasi baharu</strong>.</li>
                </ul>
                <a href="{{ route('pindahPangkalan.permohonan-03.create', ['jenis' => 'DALAM DAERAH']) }}"
                   class="btn btn-primary w-100">
                  Mohon Dalam Daerah
                </a>
              </div>
            </div>
          </div>

          <!-- Antara Daerah -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingAntara">
              <button class="accordion-button collapsed" type="button"
                      data-bs-toggle="collapse" data-bs-target="#collapseAntara"
                      aria-expanded="false" aria-controls="collapseAntara">
                Antara Daerah
              </button>
            </h2>
            <div id="collapseAntara" class="accordion-collapse collapse"
                 aria-labelledby="headingAntara" data-bs-parent="#accordionPangkalan">
              <div class="accordion-body">
                <ul class="mb-4">
                  <li>Menukar <strong>daerah</strong>, <strong>sungai</strong> dan <strong>jeti</strong>.</li>
                  <li>Pemeriksaan dan kelulusan dibuat oleh <strong>kedua-dua daerah</strong>.</li>
                  <li><strong>Wajib:</strong> Surat pengesahan daripada <strong>lokasi asal</strong> dan <strong>lokasi baharu</strong>.</li>
                </ul>
                <a href="{{ route('pindahPangkalan.permohonan-03.create2', ['jenis' => 'ANTARA DAERAH']) }}"
                   class="btn btn-secondary w-100">
                  Mohon Antara Daerah
                </a>
              </div>
            </div>
          </div>

        </div>
        <!-- End Accordion -->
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
                                                                @if (in_array($application->applicationStatus->code, $negativeFeedback))
                                                                    @php
                                                                        // Check if status is specifically 304-1
                                                                        if ($application->applicationStatus->code === '304-1') {
                                                                            $routeName = 'pindahPangkalan.permohonan-03.negativeFeedbackDocument';
                                                                        } else {
                                                                            $routeName = 'pindahPangkalan.permohonan-03.negativeFeedback';
                                                                        }
                                                                    @endphp
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route($routeName, $application->id) }}'">
                                                                        <i class="far fa-edit pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $draftFeedback))
                                                                    <button class="btn btn-primary col-md"
                                                                        onclick="window.location.href='{{ route('pindahPangkalan.permohonan-03.negativeFeedback', $application->id) }}'">
                                                                        <i class="fa fa-search pr-1"></i>
                                                                    </button>
                                                                @elseif (in_array($application->applicationStatus->code, $appealFeedback))
                                                                    <button class="btn btn-danger col-md"
                                                                        onclick="window.location.href='{{ route('pindahPangkalan.permohonan-03.appealFeedback', $application->id) }}'">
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
