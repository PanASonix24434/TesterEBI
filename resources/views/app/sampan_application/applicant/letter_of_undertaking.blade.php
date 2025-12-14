@extends('layouts.app')

@section('content')
<style>
  .bg-primary {
    background-color:  #3C2387 !important;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card shadow mb-4">
            <div class="card-header bg-primary text-center">
              <h3 class="mb-0 text-white">Permohonan Pemeriksaan Pendaftaran</h3>
            </div>
            <div class="card-body">
              <h4 class="text-center mb-4">AKUJANJI PEMILIK VESEL</h4>
              <form method="POST" action="{{ route('sampan-application.pemohon.letter_of_undertaking.store', ['id' => request()->query('id')]) }}">
                @csrf
                <p>Saya ______________ memohon pemeriksaan pendaftaran bagi pelepasan untuk layak layar. Bersama ini saya berjanji untuk mematuhi peraturan dan garis panduan yang telah dan akan diberikan.</p>

                <div class="form-check mb-4">
                  <input class="form-check-input" type="checkbox" id="akuan" name="akuan" required>
                  <label class="form-check-label fw-bold" for="akuan">
                    Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.
                  </label>
                </div>

                <div class="text-center">
                  <button type="submit" class="btn btn-success mt-2" id="submitBtn" style="background-color: #198754; border-color: #198754;" disabled>Hantar</button>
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

  checkbox.addEventListener('change', function() {
    submitBtn.disabled = !this.checked;
  });
</script>

@endsection

@push('scripts')
    @include('inc.sweetalert')
@endpush
