@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color: #0d6efd !important;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">

      <!-- Card 1: Borang Maklumat Semakan Dokumen dan Ulasan -->
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
          <h3 class="mb-0 text-white">Borang Maklumat Semakan Dokumen dan Ulasan</h3>
        </div>
        <div class="card-body">
          
          <h5>Maklumat Permohonan</h5>
          <ul>
            <li>Panjang: {{ $application->panjang ?? '-' }}</li>
            <li>Lebar: {{ $application->lebar ?? '-' }}</li>
            <li>Dalam: {{ $application->dalam ?? '-' }}</li>
            <li>Tanan: {{ $application->tanan ?? '-' }}</li>
            <li>Jenama: {{ $application->jenama ?? '-' }}</li>
            <li>Model: {{ $application->model ?? '-' }}</li>
            <li>Kuasa Kuda: {{ $application->kuasa_kuda ?? '-' }}</li>
            <li>No Enjin: {{ $application->no_enjin ?? '-' }}</li>
            <li>Turbo: {{ $application->turbo ?? '-' }}</li>
            <li>Keadaan Enjin: {{ $application->keadaan_enjin ?? '-' }}</li>
            <li>Penandaan PEV: {{ $application->penandaan_pev ?? '-' }}</li>
            <li>No PEV: {{ $application->no_pev ?? '-' }}</li>
            <li>Tangki Minyak (Unit): {{ $application->tangki_minyak_unit ?? '-' }}</li>
            <li>Tangki Minyak (Liter): {{ $application->tangki_minyak_liter ?? '-' }}</li>
            <li>Generator (KK): {{ $application->generator_kk ?? '-' }}</li>
            <li>Generator (KW): {{ $application->generator_kw ?? '-' }}</li>
          </ul>

          <h5>Dokumen Dimuat Naik</h5>
          <ul>
            @if ($application->resit_pembelian_enjin)
              <li>
                <a href="{{ Storage::url($application->resit_pembelian_enjin) }}" target="_blank">
                  Resit Pembelian Enjin
                </a>
              </li>
            @endif

            @if ($application->resit_pembelian_bot)
              <li>
                <a href="{{ Storage::url($application->resit_pembelian_bot) }}" target="_blank">
                  Resit Pembelian Bot
                </a>
              </li>
            @endif

            @if ($application->dokumen_jual_beli)
              <li>
                <a href="{{ Storage::url($application->dokumen_jual_beli) }}" target="_blank">
                  Dokumen Jual Beli
                </a>
              </li>
            @endif
          </ul>

        </div>
      </div>

      <!-- Card 2: Ulasan Pengawai -->
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white text-center">
          <h3 class="mb-0 text-white">Ulasan Pengawai</h3>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ route('sampan-application.fad.review_comment.store') }}">
            @csrf

            <!-- Hidden Application ID -->
            <input type="hidden" name="application_id" value="{{ $application->id }}">

            <div class="mb-3">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="fad_approval" id="lengkap" value="1" required>
                <label class="form-check-label" for="lengkap">Lengkap</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="fad_approval" id="tidak_lengkap" value="0">
                <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
              </div>
            </div>

            <div class="mb-3">
              <label for="fad_comment" class="form-label">Ulasan</label>
              <textarea class="form-control" id="fad_comment" name="fad_comment" rows="4" placeholder="Ulasan"></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">Hantar</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
</div></div>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
