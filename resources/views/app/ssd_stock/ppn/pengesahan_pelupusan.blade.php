@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Pengesahan Pelupusan SSD</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-check-double me-2"></i> Pengesahan Pelupusan SSD
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Sila semak dan sahkan senarai pelupusan SSD yang diterima dari KCSPT(N).
                            </div>

                            <!-- Tabs navigation -->
                            <ul class="nav nav-tabs mb-3" id="statusTab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="senarai-pelupusan-tab" data-bs-toggle="tab" data-bs-target="#senarai-pelupusan" type="button" role="tab" aria-controls="senarai-pelupusan" aria-selected="true">Senarai Pelupusan</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="maklumat-tab" data-bs-toggle="tab" data-bs-target="#maklumat" type="button" role="tab" aria-controls="maklumat" aria-selected="false">Maklumat</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                                </li>
                            </ul>

                            <div class="tab-content" id="statusTabContent">
                                <!-- Tab 1: Senarai Pelupusan -->
                                <div class="tab-pane fade show active" id="senarai-pelupusan" role="tabpanel" aria-labelledby="senarai-pelupusan-tab">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead style="background-color: #3C2387; color: white;">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>Kumpulan Ikan</th>
                                                    <th>FMA</th>
                                                    <th>Bilangan Stok</th>
                                                    <th>Tarikh Pelupusan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">Tiada senarai pelupusan untuk disahkan pada masa ini.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab 2: Maklumat -->
                                <div class="tab-pane fade" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <p class="text-muted">Maklumat pengesahan pelupusan akan dipaparkan di sini.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab 3: Tindakan -->
                                <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Pengesahan <span class="text-danger">*</span></label>
                                                <div class="d-flex gap-4">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="pengesahan" id="sahkan" value="sahkan">
                                                        <label class="form-check-label fw-bold" for="sahkan" style="color: #28a745;">Sahkan</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="pengesahan" id="tolak" value="tolak">
                                                        <label class="form-check-label fw-bold" for="tolak" style="color: #dc3545;">Tolak</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="ulasan" class="form-label fw-bold">Ulasan <span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="ulasan" name="ulasan" rows="3" placeholder="Masukkan ulasan" required></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </button>
                                <button type="button" class="btn text-white" style="background-color: #198754;" id="btnHantar">
                                    <i class="fas fa-check me-2"></i> Hantar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('app.ssd_stock.partials.confirmation_modal')
<script>
$(document).ready(function() {
    $('#btnHantar').on('click', function() {
        const pengesahan = $('input[name="pengesahan"]:checked').val();
        const ulasan = $('#ulasan').val();
        
        if (!pengesahan) {
            showErrorModal('Sila pilih pengesahan (Sahkan atau Tolak)');
            return;
        }
        
        if (!ulasan) {
            showErrorModal('Sila masukkan ulasan');
            return;
        }
        
        showConfirmationModal(
            '<p>Anda akan menghantar pengesahan pelupusan ini</p>',
            function() {
                showSuccessModal('Pengesahan pelupusan telah berjaya dihantar', function() {
                    window.history.back();
                });
            }
        );
    });
});
</script>
@endpush
