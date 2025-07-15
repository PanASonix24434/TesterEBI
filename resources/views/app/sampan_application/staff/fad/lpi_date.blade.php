@extends('layouts.app')

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

          <!-- Card 1: Borang Tetapan Tarikh LPI -->
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white text-center">
              <h3 class="mb-0 text-white">Borang Tetapan Tarikh LPI</h3>
            </div>
            <div class="card-body">
              <ul>
                <li><strong>Nama Pemohon:</strong> {{ $application->applicant->name ?? '-' }}</li>
                <li>
                  <strong>Jenis Permohonan:</strong>
                  @if ($application->resit_pembelian_enjin && $application->resit_pembelian_bot && $application->nama_limbungan)
                    Bina Baru
                  @else
                    Terpakai
                  @endif
                </li>
              </ul>

              <form method="POST" action="{{ route('sampan-application.fad.lpi_date.store') }}">
                @csrf

                <!-- Hidden Application ID -->
                <input type="hidden" name="application_id" value="{{ $application->id }}">

                <div class="mb-3">
                  <label for="lpi_date" class="form-label">Tarikh LPI</label>
                  <input type="date" class="form-control" id="lpi_date" name="lpi_date" min="{{ \Carbon\Carbon::today()->toDateString() }}" required>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Simpan Tarikh</button>
                </div>
              </form>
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
