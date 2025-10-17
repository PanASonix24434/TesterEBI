@extends('layouts.app')

@push('styles')
<style>
.applicant-info-item {
    margin-bottom: 15px;
}
.info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}
.info-value {
    color: #212529;
    margin-bottom: 0;
}
.nav-tabs .nav-link.disabled {
    color: #6c757d;
    pointer-events: none;
    cursor: default;
    background-color: transparent;
    border-color: transparent;
}
.form-control-static {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Bayaran</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>
                </div>
            </div>

            <!-- Applicant Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Card with Tabs -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumat-permohonan-tab" data-bs-toggle="tab" data-bs-target="#maklumat-permohonan" type="button" role="tab">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-akhir-tab" data-bs-toggle="tab" data-bs-target="#laporan-akhir" type="button" role="tab">Laporan Akhir Pembinaan Vesel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-lpi-tab" data-bs-toggle="tab" data-bs-target="#laporan-lpi" type="button" role="tab">Laporan LPI</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="status-permohonan-tab" data-bs-toggle="tab" data-bs-target="#status-permohonan" type="button" role="tab">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">Tindakan</button>
                        </li>
                    </ul>
                    <div class="tab-content p-4 border border-top-0" id="myTabContent">
                        <!-- Maklumat Permohonan Tab -->
                        <div class="tab-pane fade show active" id="maklumat-permohonan" role="tabpanel">
                            <h5>Maklumat Permohonan</h5>
                            <p>Details about the application will be displayed here.</p>
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-primary" data-nav-to="laporan-akhir">Seterusnya <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan Akhir Tab -->
                        <div class="tab-pane fade" id="laporan-akhir" role="tabpanel">
                            <h5>Laporan Akhir Pembinaan Vesel</h5>
                            <p>Final construction report content goes here.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="maklumat-permohonan"><i class="fas fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" data-nav-to="laporan-lpi">Seterusnya <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan LPI Tab -->
                        <div class="tab-pane fade" id="laporan-lpi" role="tabpanel">
                            <h5>Laporan LPI</h5>
                            <p>LPI report content goes here.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="laporan-akhir"><i class="fas fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" data-nav-to="status-permohonan">Seterusnya <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade" id="status-permohonan" role="tabpanel">
                            <h5>Status Permohonan</h5>
                            <p>Application status history goes here.</p>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" data-nav-to="laporan-lpi"><i class="fas fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-primary" data-nav-to="tindakan">Seterusnya <i class="fas fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel">
                            <h5 class="text-primary">Semakan Bayaran</h5>
                            <hr class="border-primary">
                            <form method="POST" action="{{ route('mppi-vessel-application-bdn.payment-confirm.submit', $application->id) }}">
                                @csrf
                                <table class="table table-bordered mb-4">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Item Bayaran</th>
                                            <th>Amaun (RM)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($paymentInfo as $item)
                                            <tr>
                                                <td>{{ $item->items }}</td>
                                                <td>{{ number_format($item->amount, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center">Tiada maklumat bayaran.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nama Penerima Bayaran:</label>
                                        <p class="form-control-static">{{ $payment->creator->name ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Nombor Resit:</label>
                                        <p class="form-control-static">{{ $payment->resit_no ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold">Semakan <span class="text-danger">*</span></label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="lengkap" value="1" required>
                                            <label class="form-check-label" for="lengkap">Lengkap</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="tidak-lengkap" value="0">
                                            <label class="form-check-label" for="tidak-lengkap">Tidak Lengkap</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4" id="ulasan-container" style="display: none;">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="ulasan" name="ulasan" rows="3"></textarea>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-secondary" data-nav-to="status-permohonan"><i class="fas fa-arrow-left"></i> Kembali</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-check"></i> Hantar
                                    </button>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tab navigation
    function switchTab(targetTabId) {
        const targetTabButton = document.getElementById(targetTabId + '-tab');
        if (targetTabButton) {
            targetTabButton.classList.remove('disabled');
            const tab = new bootstrap.Tab(targetTabButton);
            tab.show();
        }
    }

    const navButtons = document.querySelectorAll('[data-nav-to]');
    navButtons.forEach(button => {
        button.addEventListener('click', function () {
            const targetTabId = this.getAttribute('data-nav-to');
            switchTab(targetTabId);
        });
    });

    // Ulasan field visibility
    const ulasanContainer = document.getElementById('ulasan-container');
    const ulasanTextarea = document.getElementById('ulasan');
    const radioLengkap = document.getElementById('lengkap');
    const radioTidakLengkap = document.getElementById('tidak-lengkap');

    function toggleUlasan() {
        if (radioTidakLengkap.checked) {
            ulasanContainer.style.display = 'block';
            ulasanTextarea.required = true;
        } else {
            ulasanContainer.style.display = 'none';
            ulasanTextarea.required = false;
        }
    }

    radioLengkap.addEventListener('change', toggleUlasan);
    radioTidakLengkap.addEventListener('change', toggleUlasan);
});
</script>
@endpush
