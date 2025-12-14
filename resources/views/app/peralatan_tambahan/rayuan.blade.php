@extends('layouts.app')

@push('styles')
<style>
</style>
@endpush

@section('content')
<div id="app-content">
  <div class="app-content-area">
    <div class="container-fluid">
      <div class="row">
        <div class="d-flex justify-content-between align-items-center mb-5">
          <div>
            <h3 class="mb-0">Permohonan Lesen Peralatan Menangkap Ikan Tambahan</h3>
            <small>Rayuan</small>
          </div>
        </div>
      </div>

      <div>
        <div class="row">
          <div class="col-12">
            <form id="rayuan-form" action="{{ route('peralatan-tambahan.rayuan.submit') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="application_id" value="{{ $application->id }}">

              <div class="card mb-4">
                <div class="card-header bg-primary">
                  Tindakan: Rayuan Permohonan
                </div>

                <div class="card-body">
                  {{-- Ulasan Pegawai --}}
                  <h5 class="fw-bold mb-1">Ulasan Pegawai</h5>
                  <small class="text-muted">Semak ulasan pegawai dan nyatakan sebab rayuan anda.</small>
                  <hr class="mb-3 mt-2">

                  @if($latestReview && $latestReview->remarks)
                    <div class="alert alert-warning mb-3">
                      <div class="small mb-1">
                        <i class="fa fa-user-shield me-1"></i>
                        {{ $latestReview->reviewer_name ?? 'Pegawai Semakan' }}
                        @if($latestReview->reviewed_at)
                          • {{ \Carbon\Carbon::parse($latestReview->reviewed_at)->format('d/m/Y H:i') }}
                        @endif
                      </div>
                      <div>{{ $latestReview->remarks }}</div>
                    </div>
                  @endif

                  <br>

                  {{-- Ulasan Rayuan --}}
                  <h5 class="fw-bold mb-1">Ulasan Rayuan <span class="text-danger">*</span></h5>
                  <small class="text-muted">Nyatakan sebab rayuan anda.</small>
                  <hr class="mb-3 mt-2">

                  <div class="rounded border p-3">
                    <div class="mb-3">
                      <textarea
                        class="form-control @error('justification') is-invalid @enderror"
                        id="justification"
                        name="justification"
                        rows="5"
                        placeholder="Ringkaskan sebab rayuan anda..."
                        required>{{ old('justification') }}</textarea>
                      @error('justification')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>

                    {{-- Lampiran Table --}}
                    <div class="mb-3">
                      <label class="form-label fw-bold">Lampiran</label>

                      <div class="table-responsive">
                        <table class="table-borderless table align-middle" id="fileTable">
                          <thead class="table-primary">
                            <tr>
                              <th style="width:50px;">Bil</th>
                              <th>Nama / Deskripsi Fail</th>
                              <th style="width:250px;">Muat Naik Fail</th>
                              <th style="width:80px;">Tindakan</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="text-center">1</td>
                              <td>
                                <input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Fail Sokongan 1">
                              </td>
                              <td>
                                <input type="file" name="lampiran[]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                              </td>
                              <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger remove-row">
                                  <i class="fa fa-trash"></i>
                                </button>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                        <hr>
                      </div>

                      <button type="button" class="btn btn-sm btn-primary" id="addRowBtn">
                        <i class="fa fa-plus me-1"></i> Tambah Lampiran
                      </button>

                      <small class="text-muted d-block mt-2">
                        Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                      </small>
                      @error('lampiran.*')
                        <div class="text-danger mt-2">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="card-footer">
                  <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('peralatan-tambahan.result', ['application' => $application->id]) }}" class="btn" style="background-color: #1E293B; border-color: #1E293B; color: white;">
                      <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="button" class="btn btn-success btn-submit-rayuan">
                      <i class="fa fa-paper-plane me-1"></i> Hantar Rayuan
                    </button>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<x-form-action-modals formId="rayuan-form" />
@endsection

@push('scripts')
<script type="text/javascript">
  $(document).ready(function() {
    $("input[type=text], textarea").each(function() {
      const currentVal = $(this).val();
      if (currentVal && typeof currentVal === "string") {
        $(this).val(currentVal.toUpperCase());
      }
    });

    $(document).on('input', "input[type=text], textarea", function() {
      $(this).val(function(_, val) {
        return val.toUpperCase();
      });
    });
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const tableBody = document.querySelector('#fileTable tbody');
    const addRowBtn = document.getElementById('addRowBtn');

    // Add row
    addRowBtn.addEventListener('click', () => {
      const rowCount = tableBody.rows.length + 1;
      const newRow = document.createElement('tr');
      newRow.innerHTML = `
        <td class="text-center">${rowCount}</td>
        <td><input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Fail Sokongan ${rowCount}"></td>
        <td><input type="file" name="lampiran[]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"></td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button>
        </td>
      `;
      tableBody.appendChild(newRow);
    });

    // Remove row (event delegation)
    tableBody.addEventListener('click', (e) => {
      if (e.target.closest('.remove-row')) {
        const row = e.target.closest('tr');
        row.remove();

        // re-number rows
        [...tableBody.rows].forEach((r, i) => {
          r.cells[0].textContent = i + 1;
        });
      }
    });

    // Submit button
    const form = document.getElementById('rayuan-form');
    const submitBtn = document.querySelector('.btn-submit-rayuan');
    const submitModal = new bootstrap.Modal(document.getElementById('rayuan-form-submit-modal'));
    const confirmBtn = document.querySelector('#rayuan-form-submit-modal .modal-confirm-submit');

    if (submitBtn) {
      submitBtn.addEventListener('click', function(e) {
        e.preventDefault();

        if (!form.checkValidity()) {
          form.reportValidity();
          return;
        }

        submitModal.show();
      });
    }

    if (confirmBtn) {
      confirmBtn.addEventListener('click', function() {
        submitModal.hide();
        form.submit();
      });
    }
  });
</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@endpush

<x-form-action-modals formId="rayuan-form" />
