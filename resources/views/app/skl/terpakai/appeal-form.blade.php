@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .full-width-card {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .full-width-container {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .form-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .appeal-form {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 30px;
        }
        .action-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
        }
        .application-info {
            background-color: #e9f7ff;
            border: 1px solid #007bff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
    </style>
@endpush

@section('content')
<form id="appeal-form" method="POST" action="{{ route('terpakai.submit-appeal', $application->id) }}" enctype="multipart/form-data">
    @csrf
    <div id="app-content">
        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid full-width-container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Success/Error Messages -->
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Page header -->
                        <div class="mb-4">
                            <h3 class="text-primary">Rayuan Permohonan Perolehan Vesel SKL (Terpakai)</h3>
                            <p class="text-muted">Sila lengkapkan maklumat rayuan di bawah untuk permohonan ID: {{ $application->id }}</p>
                        </div>
                    </div>
                </div>

                <!-- Application Information -->
                <div class="row">
                    <div class="col-12">
                        <div class="application-info">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-info-circle me-2"></i>Maklumat Permohonan
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>No. Rujukan:</strong> {{ $application->no_rujukan ?? 'SKL-TPK-' . $application->id }}</p>
                                    <p><strong>Nama Pemohon:</strong> {{ $application->applicant_name ?? $application->nama_syarikat ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Jenis Permohonan:</strong> Perolehan Vesel SKL (Terpakai)</p>
                                    <p><strong>Status Semasa:</strong> <span class="badge bg-danger">Tidak Diluluskan</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appeal Form -->
                <div class="row">
                    <div class="col-12">
                        <div class="card full-width-card">
                            <div class="card-body appeal-form">
                                <h5 class="card-title text-primary mb-4">
                                    <i class="fas fa-gavel me-2"></i>Borang Rayuan
                                </h5>

                                <div class="mb-4">
                                    <label for="rayuan_justification" class="form-label">
                                        <i class="fas fa-edit me-2"></i>Justifikasi Rayuan <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        class="form-control @error('rayuan_justification') is-invalid @enderror"
                                        id="rayuan_justification"
                                        name="rayuan_justification"
                                        rows="8"
                                        placeholder="Sila nyatakan alasan/justifikasi untuk rayuan ini. Terangkan mengapa permohonan ini patut dipertimbangkan semula."
                                        required>{{ old('rayuan_justification') }}</textarea>
                                    @error('rayuan_justification')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        Maksimum 2000 aksara. Sila berikan justifikasi yang jelas dan terperinci.
                                    </div>
                                </div>

                                <div class="alert alert-info" role="alert">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Makluman:</strong> Setelah rayuan diserahkan, sistem akan menyemak kesahihan LPI. Jika LPI sah, permohonan akan terus ke semakan PPW (untuk vesel Sarawak) atau PPL (untuk vesel bukan Sarawak). Jika LPI tidak sah, anda perlu mengisi borang permohonan semula.
                                </div>

                                <!-- Action Buttons -->
                                <div class="action-buttons">
                                    <div class="d-flex gap-3">
                                        <a href="{{ route('terpakai.senarai.show', $application->id) }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i>Hantar Rayuan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Character counter for textarea
        $('#rayuan_justification').on('input', function() {
            var maxLength = 2000;
            var currentLength = $(this).val().length;
            var remaining = maxLength - currentLength;

            // Update character count display (if you want to add it)
            if (remaining < 100) {
                $(this).addClass('text-warning');
            } else {
                $(this).removeClass('text-warning');
            }
        });

        // Form validation
        $('#appeal-form').on('submit', function(e) {
            var justification = $('#rayuan_justification').val().trim();

            if (justification.length < 50) {
                e.preventDefault();
                alert('Justifikasi rayuan mestilah sekurang-kurangnya 50 aksara.');
                $('#rayuan_justification').focus();
                return false;
            }

            if (!confirm('Adakah anda pasti untuk mengemukakan rayuan ini? Rayuan yang telah diserahkan tidak boleh dibatalkan.')) {
                e.preventDefault();
                return false;
            }
        });
    });
</script>
@endpush