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
              <h3 class="mb-0 text-white">Permohonan Rayuan</h3>
            </div>
            <div class="card-body">
              <h4 class="text-center mb-4">PERAKUAN RAYUAN PEMOHON</h4>
              <form method="POST" action="{{ route('sampan-application.pemohon.appeal.store', ['id' => request()->query('id')]) }}">
                @csrf
                <p>Saya ______________ ingin mengemukakan rayuan berkenaan keputusan permohonan vesel sampan saya yang telah ditolak. Saya dengan ini memohon agar permohonan saya dipertimbangkan semula dengan sewajarnya.</p>

                <div class="form-check mb-4">
                  <input class="form-check-input" type="checkbox" id="akuan" name="akuan" required>
                  <label class="form-check-label fw-bold" for="akuan">
                    Saya mengaku bahawa maklumat dan rayuan ini dibuat secara sukarela dan semua maklumat yang diberikan adalah benar. Saya faham bahawa keputusan rayuan adalah muktamad.
                  </label>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-primary mt-2" id="submitBtn" disabled>Hantar Rayuan</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const checkbox = document.getElementById('akuan');
  const submitBtn = document.getElementById('submitBtn');

  checkbox.addEventListener('change', function () {
    submitBtn.disabled = !this.checked;
  });
</script>

@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
