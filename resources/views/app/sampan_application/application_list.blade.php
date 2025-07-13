@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container my-5 pt-10 text-center">
      <div class="row justify-content-center">
        <div class="col-12 col-md-12">
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-center">
              <h3 class="mb-0 text-white">Senarai Permohonan Sampan</h3>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                  <thead class="table-primary">
                    <tr>
                      <th>Bil</th>
                      <th>Nama Limbungan</th>
                      <th>Status</th>
                      <th>Tarikh Permohonan</th>
                      <th>Applicant</th>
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
                        <td>{{ $application->status ?? '-' }}</td>
                        <td>{{ $application->created_at->format('d/m/Y') }}</td>

                        <td>
                          <a href="{{ $application->fad_approval == 1 ? route('sampan-application.pemohon.letter_of_undertaking.view', ['id' => $application->id]) : '#' }}"
                            class="btn btn-sm btn-primary mb-1 {{ $application->fad_approval == 1 ? '' : 'disabled' }}">
                            Akujanji
                          </a>
                          <a href="{{ route('sampan-application.pemohon.vessel_no_agreement.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary">No Vesel</a>
                        </td>

                        <td>
                          <a href="{{ route('sampan-application.fad.review_comment.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary mb-1">Semak Dokumen</a><br>
                          <a href="{{ route('sampan-application.fad.payment_receipt_no.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary">Resit Bayaran</a><br>
                          <a href="{{ route('sampan-application.fad_kdp.lpi_form.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary mt-1">Borang LPI</a>
                        </td>

                        <td>
                          <a href="{{ route('sampan-application.kdp.review_support.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary mb-1">Semakan Sokongan</a><br>
                          <a href="{{ route('sampan-application.kdp.ssd_number.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary mb-1">Serahan SSD</a><br>
                          <a href="{{ route('sampan-application.kdp.payment_verification.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary mb-1">Pengesahan Bayaran</a><br>
                          <a href="{{ route('sampan-application.kdp.card_print.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary">Cetakan Kad</a>
                        </td>

                        <td>
                          <a href="{{ route('sampan-application.ppn.generate_decision_letter.view', ['id' => $application->id]) }}"
                             class="btn btn-sm btn-primary">Surat Keputusan</a>
                        </td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="8">Tiada rekod permohonan.</td>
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
