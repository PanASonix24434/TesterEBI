@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Senarai Pelupusan</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-list me-2"></i> Senarai Pelupusan SSD
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Sila isi dan jana senarai pelupusan SSD.
                            </div>

                            <div class="card mb-3">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">Senarai Stok untuk Pelupusan</span>
                                    <button type="button" class="btn btn-sm text-white" style="background-color: #007BFF;" onclick="alert('Fungsi jana senarai akan diimplementasi')">
                                        <i class="fas fa-plus me-2"></i> Jana Senarai
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead style="background-color: #3C2387; color: white;">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>Kumpulan Ikan</th>
                                                    <th>FMA</th>
                                                    <th>Bilangan Stok</th>
                                                    <th>Alasan Pelupusan</th>
                                                    <th>Tarikh</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">Tiada senarai pelupusan pada masa ini.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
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
@endpush
