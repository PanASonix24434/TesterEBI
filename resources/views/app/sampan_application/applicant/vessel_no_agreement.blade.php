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
      <div class="card shadow mb-4">
        <div class="card-header bg-primary text-center">
          <h3 class="mb-0 text-white">Persetujuan Nombor Vesel</h3>
        </div>
        <div class="card-body text-start">
        <form method="POST" action="{{ route('sampan-application.pemohon.vessel_no_agreement.store') }}">
          @csrf
          <input type="hidden" name="application_id" value="{{ $application->id }}">


            <!-- Nombor Vesel -->
            <div class="mb-3">
              <label class="form-label fw-bold">Nombor vesel yang dijana</label>
              <input type="text" class="form-control" readonly placeholder="{{ $application->generated_vessel_no }}">
            </div>

        <!-- Persetujuan Pemilik -->
        <div class="mb-3">
        <label class="form-label fw-bold">Persetujuan Pemilik</label>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="persetujuan" id="setuju" value="1" required>
            <label class="form-check-label" for="setuju">Setuju</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="persetujuan" id="tidak_setuju" value="0" required>
            <label class="form-check-label" for="tidak_setuju">Tidak Setuju</label>
        </div>
        </div>


            <!-- Akuan -->
            <div class="form-check mb-4 text-center">
              <input class="form-check-input" type="checkbox" id="akuan" name="akuan">
              <label class="form-check-label fw-bold" for="akuan">
                Saya mengaku dan mengesahkan maklumat yang diberikan adalah benar.
              </label>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary mt-2" id="submitBtn" disabled>Hantar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
  const akuanCheckbox = document.getElementById('akuan');
  const submitBtn = document.getElementById('submitBtn');

  akuanCheckbox.addEventListener('change', function () {
    submitBtn.disabled = !this.checked;
  });
</script>
@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
