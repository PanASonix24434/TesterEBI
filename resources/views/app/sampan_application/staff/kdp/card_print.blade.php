@extends('layouts.app')

@section('content')
<style>
  .btn-block {
    display: block;
    width: 100%;
  }
  .alert-warning {
    background-color: #fff3cd;
    border-color: #ffeeba;
    color: #856404;
  }
  hr.hr-blue {
    border: 2px solid #0d6efd;
  }
</style>

<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12 col-md-12">
          <div class="card shadow mb-4">

            <div class="card-body text-start">

              <h5 class="fw-bold text-blue">Cetakan</h5>
              <hr class="hr-blue">

              <!-- Nombor Pin -->
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">Nombor Pin</label>
                  <input type="text" class="form-control" id="pinInput" placeholder="Masukkan Nombor Pin">
                </div>
              </div>

              <!-- Semak Button -->
              <button type="button" id="checkPinBtn" class="btn btn-primary mb-3">Semak</button>

              <!-- Verified Section (hidden by default) -->
              <div id="verifiedSection" style="display: none;">

                <!-- Cetak Button -->
                <a href="{{ route('sampan-application.kdp.card_print.print_card', ['id' => $permohonanId]) }}"
                   target="_blank"
                   class="btn btn-primary btn-block mb-3">
                   Cetak
                </a>

                <!-- Alert / Notice -->
                <div class="alert alert-warning">
                  <h3><i class="fas fa-exclamation-triangle"></i> Perhatian!</h3>
                  <p>*Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD</p>
                </div>

                <!-- Input No SSD Baru -->
                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">No. SSD Baru</label>
                    <input type="text" id="newSsdInput" class="form-control" required>
                  </div>
                </div>

                <!-- Save SSD Button -->
                <button type="button" id="saveSsdBtn" class="btn btn-primary mb-4">Simpan</button>

                <!-- Kembali & Selesai Permohonan Buttons -->
                <form method="POST" action="{{ route('sampan-application.kdp.card_print.finish_application') }}">
                  @csrf
                  <input type="hidden" name="permohonan_id" value="{{ $permohonanId }}">
                  <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light">Kembali</button>
                    <button type="submit" class="btn btn-primary">Selesai Permohonan</button>
                  </div>
                </form>

              </div> <!-- verifiedSection -->

            </div> <!-- card-body -->
          </div> <!-- card -->
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('checkPinBtn').addEventListener('click', function() {
    const pin = document.getElementById('pinInput').value;
    const permohonanId = '{{ $permohonanId }}';

    fetch("{{ route('sampan-application.kdp.card_print.check_pin') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
      },
      body: JSON.stringify({
        permohonan_id: permohonanId,
        pin: pin
      })
    })
    .then(response => {
      if (response.ok) {
        // Show verified section
        document.getElementById('verifiedSection').style.display = 'block';
      } else {
        alert('Nombor PIN tidak sah!');
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
  });

  document.getElementById('saveSsdBtn').addEventListener('click', function() {
    const newSsd = document.getElementById('newSsdInput').value;
    const permohonanId = '{{ $permohonanId }}';

    fetch("{{ route('sampan-application.kdp.card_print.ssd.save') }}", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
      },
      body: JSON.stringify({
        permohonan_id: permohonanId,
        new_ssd_no: newSsd
      })
    })
    .then(response => {
      if (response.ok) {
        alert('No SSD berjaya disimpan!');
      } else {
        alert('Gagal simpan No SSD!');
      }
    })
    .catch(error => {
      console.error('Error:', error);
    });
  });
</script>

@endsection
