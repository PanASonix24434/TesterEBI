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
        .status-badge-approved {
            background-color: #28a745 !important;
            color: white !important;
            font-weight: bold;
            padding: 8px 16px;
            border-radius: 4px;
            display: inline-block;
        }
        .status-badge-rejected {
            background-color: #dc3545 !important;
            color: white !important;
            font-weight: bold;
            padding: 8px 16px;
            border-radius: 4px;
            display: inline-block;
        }
        .info-row {
            border-bottom: 1px solid #eee;
            padding: 12px 0;
        }
        .info-label {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .info-value {
            color: #666;
        }
        .action-buttons {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
    </style>
@endpush

@section('content')
<div id="app-content">
    <!-- Container fluid -->
    <div class="app-content-area">
        <div class="container-fluid full-width-container">
            <div class="row">
                <div class="col-md-12">
                    <!-- Page header -->
                    <div class="mb-4">
                        <h3 class="">Skrin Penerimaan Surat Keputusan Permohonan</h3>
                        <p class="text-muted">Maklumat keputusan permohonan untuk ID: {{ $application->application_id }}</p>
                    </div>
                </div>
            </div>

            <!-- Status Information Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card full-width-card">
                        <div class="card-body" style="padding: 30px;">
                            
                            <!-- Application Details -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-row">
                                        <div class="info-label">Nama:</div>
                                        <div class="info-value">{{ $application->nama ?? 'N/A' }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">{{ now()->format('d M Y') }}</small>
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Peranan:</div>
                                <div class="info-value">{{ $application->peranan ?? 'TIMBALAN PENGARAH B. SUMBER PERIKANAN TANGKAPAN (HQ)' }}</div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Status:</div>
                                <div class="info-value">
                                    @if($isApproved)
                                        <span class="status-badge-approved">KEPUTUSAN PERMOHONAN - DILULUSKAN</span>
                                    @else
                                        <span class="status-badge-rejected">KEPUTUSAN PERMOHONAN - TIDAK DILULUSKAN</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Ulasan KPP section - Hidden from applicant view
                            <div class="info-row">
                                <div class="info-label">Ulasan KPP:</div>
                                <div class="info-value">{{ $application->pk_spt_notes ?? '-' }}</div>
                            </div>
                            --}}

                            <!-- Decision Message -->
                            <div class="info-row">
                                <div class="info-value">
                                    @if($isApproved)
                                        Permohonan ini telah disemak dan memenuhi semua kriteria yang ditetapkan. Kami mengesyorkan agar ia diteruskan ke peringkat seterusnya. Semua dokumen yang diperlukan telah diserahkan dengan lengkap dan teratur. Jika ada sebarang pertanyaan atau keperluan untuk penjelasan lanjut, sila hubungi pihak kami.
                                    @else
                                        Permohonan ini telah disemak dan memenuhi semua kriteria yang ditetapkan. Kami mengesyorkan agar ia diteruskan ke peringkat seterusnya. Semua dokumen yang diperlukan telah diserahkan dengan lengkap dan teratur. Jika ada sebarang pertanyaan atau keperluan untuk penjelasan lanjut, sila hubungi pihak kami.
                                    @endif
                                </div>
                            </div>

                            <!-- Surat Keputusan KPP Section -->
                            <div class="info-row">
                                <div class="info-label">Surat Keputusan KPP:</div>
                                <div class="info-value">
                                    @if($application->kpp_file)
                                        <div class="input-group" style="max-width: 400px;">
                                            <input type="text" class="form-control" value="{{ basename($application->kpp_file) }}" readonly>
                                            <a href="{{ asset('storage/' . $application->kpp_file) }}" target="_blank" class="btn btn-primary" type="button">
                                                <i class="fas fa-eye"></i> Lihat
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-muted">Surat keputusan belum dimuat naik</span>
                                    @endif
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">No. Rujukan Surat Kelulusan ATF:</div>
                                <div class="info-value">
                                    <input type="text" class="form-control" value="{{ $application->surat_keputusan_number }}" readonly style="max-width: 300px;">
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Tarikh Kelulusan KPP:</div>
                                <div class="info-value">
                                    <input type="date" class="form-control" value="{{ $application->pk_spt_reviewed_at ? $application->pk_spt_reviewed_at->format('Y-m-d') : '' }}" readonly style="max-width: 200px;">
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <div class="d-flex gap-2">
                                    @if($isApproved)
                                        <!-- Approved Application Actions -->
                                        <button type="button" class="btn btn-secondary" onclick="goBack()">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="saveStatus()">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        @if($application->kpp_file)
                                            <a href="{{ asset('storage/' . $application->kpp_file) }}" target="_blank" class="btn btn-primary">
                                                <i class="fas fa-eye"></i> Lihat Surat Keputusan KPP
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-secondary" disabled>
                                                <i class="fas fa-clock"></i> Surat Keputusan Belum Tersedia
                                            </button>
                                        @endif
                                    @else
                                        <!-- Rejected Application Actions -->
                                        <button type="button" class="btn btn-secondary" onclick="goBack()">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="saveStatus()">
                                            <i class="fas fa-save"></i> Simpan
                                        </button>
                                        @if($application->kpp_file)
                                            <a href="{{ asset('storage/' . $application->kpp_file) }}" target="_blank" class="btn btn-primary">
                                                <i class="fas fa-eye"></i> Lihat Surat Keputusan KPP
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-secondary" disabled>
                                                <i class="fas fa-clock"></i> Surat Keputusan Belum Tersedia
                                            </button>
                                        @endif
                                        <a href="{{ url('/skl/appeal-form/' . $application->application_id) }}" class="btn btn-warning">
                                            <i class="fas fa-gavel"></i> Rayuan
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            @if($isApproved)
            <!-- Application Table (for approved applications) -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card full-width-card">
                        <div class="card-body" style="padding: 0;">
                            <div class="table-responsive">
                                <table class="table mb-0 table-centered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th><b>Bil</b></th>
                                            <th><b>No. Rujukan</b></th>
                                            <th><b>Jenis</b></th>
                                            <th><b>Tajuk</b></th>
                                            <th><b>Status</b></th>
                                            <th><b>Tarikh</b></th>
                                            <th><b>Tindakan</b></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>{{ $application->surat_keputusan_number }}</td>
                                            <td>C2</td>
                                            <td>Permohonan Kelulusan Perolehan Vesel SKL (Bina Baru Dalam Negara)</td>
                                            <td>
                                                <span class="badge bg-success">PERMOHONAN - DILULUSKAN</span>
                                            </td>
                                            <td>{{ $application->pk_spt_reviewed_at ? $application->pk_spt_reviewed_at->format('Y-m-d H:i:s') : 'N/A' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="viewDetails()">
                                                        <i class="fas fa-search"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="downloadSuratKeputusanPemohon('{{ $application->id }}')">
                                                        <i class="fas fa-print"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteApplication()">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Go back to previous page
    function goBack() {
        window.history.back();
    }

    // Save status (placeholder function)
    function saveStatus() {
        alert('Status telah disimpan.');
    }

    // Download Surat Keputusan function for Pemohon (Bina Baru)
    function downloadSuratKeputusanPemohon(applicationId) {
        @if($application->kpp_file)
            // Open the KPP file directly
            window.open('{{ asset('storage/' . $application->kpp_file) }}', '_blank');
        @else
            alert('Surat keputusan belum dimuat naik.');
        @endif
    }

    // Appeal Application function (reused from previous implementation)
    function appealApplication(applicationId) {
        if (confirm('Adakah anda ingin membuat rayuan untuk permohonan ini? Rayuan akan dikaji semula oleh pihak berwajib.')) {
            // Show loading state
            const button = event.target.closest('button');
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            button.disabled = true;
            
            // Create a form to submit the appeal request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/skl/appeal/' + applicationId;
            
            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = csrfToken.getAttribute('content');
                form.appendChild(csrfInput);
            }
            
            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
    }

    // Placeholder functions for table actions
    function viewDetails() {
        alert('Viewing application details...');
    }

    function deleteApplication() {
        if (confirm('Adakah anda pasti ingin memadam permohonan ini?')) {
            alert('Permohonan telah dipadam.');
        }
    }
</script>
@endpush