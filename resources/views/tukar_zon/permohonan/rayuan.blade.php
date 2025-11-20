@extends('layouts.app_new_ui')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0">Permohonan Tukar Zon</h3>
                <small>Rayuan</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <form id="rayuan-form" action="{{ route('tukar_zon.permohonan.rayuan.submit', $permohonan) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-header bg-primary">
                    Tindakan: Rayuan Permohonan
                </div>

                <div class="card-body">
                    <h5 class="fw-bold mb-1">Ulasan Pegawai</h5>
                    <small class="text-muted">Semak ulasan pegawai dan nyatakan sebab rayuan anda.</small>
                    <hr class="mb-3 mt-2">

                    @if($latestReview)
                        <div class="alert alert-warning mb-3">
                            <div class="small mb-1">
                                <i class="fa fa-user-shield me-1"></i>
                                {{ $latestReview->pelaku ?? 'Pegawai Semakan' }}
                                @if($latestReview->happened_at)
                                    • {{ optional($latestReview->happened_at)->format('d/m/Y H:i') }}
                                @endif
                            </div>
                            <div>{{ $latestReview->ulasan ?? 'Tiada ulasan disediakan.' }}</div>
                        </div>
                    @endif

                    <br>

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
                                                <input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Fail Sokongan 1" value="{{ old('file_descriptions.0') }}">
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
                                Format dibenarkan: PDF, DOC, DOCX, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.
                            </small>
                            @error('lampiran.*')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('tukar_zon.permohonan.show', $permohonan) }}" class="btn" style="background-color: #1E293B; border-color: #1E293B; color: white;">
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

<div class="modal fade" id="rayuan-submit-modal" tabindex="-1" aria-labelledby="rayuan-submit-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rayuan-submit-modal-label">Hantar Rayuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Adakah anda pasti mahu menghantar rayuan ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary modal-confirm-submit">Hantar</button>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('rayuan-form');
        const submitBtn = document.querySelector('.btn-submit-rayuan');
        const confirmBtn = document.querySelector('#rayuan-submit-modal .modal-confirm-submit');
        const modalEl = document.getElementById('rayuan-submit-modal');
        const modalInstance = modalEl && window.bootstrap ? new window.bootstrap.Modal(modalEl) : null;

        const tableBody = document.querySelector('#fileTable tbody');
        const addRowBtn = document.getElementById('addRowBtn');

        const renumberRows = () => {
            [...tableBody.rows].forEach((row, index) => {
                row.cells[0].textContent = index + 1;
            });
        };

        if (addRowBtn) {
            addRowBtn.addEventListener('click', () => {
                const rowCount = tableBody.rows.length + 1;
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td class="text-center">${rowCount}</td>
                    <td><input type="text" name="file_descriptions[]" class="form-control" placeholder="Contoh: Fail Sokongan ${rowCount}"></td>
                    <td><input type="file" name="lampiran[]" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-danger remove-row">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(newRow);
            });
        }

        tableBody.addEventListener('click', (event) => {
            if (event.target.closest('.remove-row')) {
                const rows = tableBody.rows;
                if (rows.length === 1) {
                    rows[0].querySelector('input[type="text"]').value = '';
                    rows[0].querySelector('input[type="file"]').value = '';
                    return;
                }

                event.target.closest('tr').remove();
                renumberRows();
            }
        });

        document.querySelectorAll('input[type="text"], textarea').forEach((input) => {
            input.addEventListener('input', (event) => {
                event.target.value = event.target.value.toUpperCase();
            });
            input.dispatchEvent(new Event('input'));
        });

        if (submitBtn && modalInstance) {
            submitBtn.addEventListener('click', (e) => {
                e.preventDefault();

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                modalInstance.show();
            });
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => {
                modalInstance?.hide();
                form.submit();
            });
        }
    });
</script>
@endpush

