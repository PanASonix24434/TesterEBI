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
                        <h3 class="mb-0">Cetakan Kad</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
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
                            <h5 class="text-primary">Cetakan Kad</h5>
                            <hr class="border-primary">
                            <form id="card-generation-form" method="POST" action="{{ route('mppi-vessel-application-veselzonab.generate-card.submit', $application->id) }}">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="pin_no" class="form-label">No Pin</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="pin_no" name="pin_no" required>
                                            <button class="btn btn-outline-secondary" type="button" id="verify-pin-btn">Sahkan Pin</button>
                                        </div>
                                        <div id="pin-error" class="text-danger mt-1" style="display: none;">Pin tidak sah.</div>
                                    </div>
                                </div>

                                <div class="row" id="ssd-field-container" style="display: none;">
                                    <div class="col-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Bil</th>
                                                        <th>No Kad Pengenalan</th>
                                                        <th>Nama</th>
                                                        <th>No SSD Baru</th>
                                                        <th>Cetak</th>
                                                        <th class="hasil-cetakan-cell">Hasil Cetakan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1</td>
                                                        <td>{{ $application->user->username ?? '-' }}</td>
                                                        <td>{{ $application->user->name ?? '-' }}</td>
                                                        <td>
                                                             <input type="text" class="form-control" name="ssd_attempts[0][ssd_no]" required>
                                                             <input type="hidden" name="ssd_attempts[0][status]" value="pending">
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-primary print-card-btn">Cetak</button>
                                                        </td>
                                                         <td class="hasil-cetakan-cell">
                                                             <!-- Placeholder for print result -->
                                                             -
                                                         </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-secondary" data-nav-to="status-permohonan"><i class="fas fa-arrow-left"></i> Kembali</button>
                                    <button type="submit" class="btn btn-primary" id="submit-btn" disabled>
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

    // PIN Verification Logic
    const verifyPinBtn = document.getElementById('verify-pin-btn');
    const pinInput = document.getElementById('pin_no');
    const ssdFieldContainer = document.getElementById('ssd-field-container');
    const submitBtn = document.getElementById('submit-btn');
    const pinError = document.getElementById('pin-error');
    const form = document.getElementById('card-generation-form');

    if(verifyPinBtn) {
        verifyPinBtn.addEventListener('click', function() {
            const pin = pinInput.value;
            if (!pin) {
                alert('Sila masukkan No Pin.');
                return;
            }

            verifyPinBtn.disabled = true;
            verifyPinBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengesahkan...';

            fetch('{{ route("mppi-vessel-application-veselzonab.generate-card.verify-pin", $application->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    pin: pin,
                    application_id: '{{ $application->id }}'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    pinError.style.display = 'none';
                    ssdFieldContainer.style.display = 'block';
                    // Keep submit disabled until a print is successful
                    // submitBtn.disabled = false; 
                    pinInput.readOnly = true;
                    verifyPinBtn.innerHTML = 'Disahkan';
                    verifyPinBtn.classList.remove('btn-outline-secondary');
                    verifyPinBtn.classList.add('btn-success');
                } else {
                    pinError.style.display = 'block';
                    verifyPinBtn.disabled = false;
                    verifyPinBtn.innerHTML = 'Sahkan Pin';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                pinError.innerText = 'Ralat berlaku. Sila cuba lagi.';
                pinError.style.display = 'block';
                verifyPinBtn.disabled = false;
                verifyPinBtn.innerHTML = 'Sahkan Pin';
            });
        });
    }

    if(form){
        form.addEventListener('submit', function(e) {
            if (submitBtn.disabled) {
                e.preventDefault();
                alert('Sila sahkan No Pin dan selesaikan proses cetakan kad.');
            }
        });
    }

    // Print Card Logic - Use event delegation for dynamically added buttons
    const tableBody = document.querySelector('#ssd-field-container tbody');
    if (tableBody) {
        tableBody.addEventListener('click', function(event) {
            const target = event.target;

            // Handle Print Button Click
            if (target.classList.contains('print-card-btn')) {
                const row = target.closest('tr');
                const ssdInput = row.querySelector('input[name^="ssd_attempts"]');
                if (!ssdInput || !ssdInput.value) {
                    alert('Sila masukkan No SSD Baru terlebih dahulu.');
                    return;
                }

                let printUrl = '{{ route("mppi-vessel-application-veselzonab.generate-card.print-card", $application->id) }}';
                printUrl += '?ssd_no_baru=' + encodeURIComponent(ssdInput.value);

                const printWindow = window.open(printUrl, '_blank', 'height=600,width=800');

                ssdInput.readOnly = true;
                target.disabled = true;

                const resultCell = row.querySelector('.hasil-cetakan-cell');
                resultCell.innerHTML = `
                    <button type="button" class="btn btn-sm btn-success print-success-btn">Cetakan Sempurna</button>
                    <button type="button" class="btn btn-sm btn-danger print-fail-btn">Cetakan Rosak</button>
                `;

                if (!printWindow) {
                    alert('Tidak dapat membuka tetingkap cetakan. Sila pastikan tiada sekatan pop-up pada pelayar anda.');
                }
            }

            // Handle Print Success Button
            if (target.classList.contains('print-success-btn')) {
                const row = target.closest('tr');
                const resultCell = row.querySelector('.hasil-cetakan-cell');
                resultCell.innerHTML = '<span class="badge bg-success">Cetakan Sempurna</span>';
                
                // Set status for this attempt
                const statusInput = row.querySelector('input[name$="[status]"]');
                if(statusInput) statusInput.value = 'success';

                document.getElementById('submit-btn').disabled = false; // Enable final submission
            }

            // Handle Print Fail Button
            if (target.classList.contains('print-fail-btn')) {
                const currentRow = target.closest('tr');
                const resultCell = currentRow.querySelector('.hasil-cetakan-cell');
                const ssdInput = currentRow.querySelector('input[name^="ssd_attempts"]');

                // Mark current attempt as failed
                resultCell.innerHTML = '<span class="badge bg-danger">Cetakan Rosak</span>';
                ssdInput.style.textDecoration = 'line-through';

                // Set status for this attempt
                const statusInput = currentRow.querySelector('input[name$="[status]"]');
                if(statusInput) statusInput.value = 'failed';

                // Add a new row for the next attempt
                const newRow = document.createElement('tr');
                const newIndex = tableBody.rows.length;
                newRow.innerHTML = `
                    <td>${newIndex + 1}</td>
                    <td>{{ $application->user->username ?? '-' }}</td>
                    <td>{{ $application->user->name ?? '-' }}</td>
                    <td>
                        <input type="text" class="form-control" name="ssd_attempts[${newIndex}][ssd_no]" required>
                        <input type="hidden" name="ssd_attempts[${newIndex}][status]" value="pending">
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-primary print-card-btn">Cetak</button>
                    </td>
                    <td class="hasil-cetakan-cell">-</td>
                `;
                tableBody.appendChild(newRow);
            }
        });
    }
});
</script>
@endpush
