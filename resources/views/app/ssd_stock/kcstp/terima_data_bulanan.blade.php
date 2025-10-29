@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Terima Data Bulanan</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-calendar-check me-2"></i> Terima Data Bulanan dari KDP
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Key-in data stok SSD bulanan yang diterima dari KDP.
                            </div>

                            <!-- Filter by month -->
                            <div class="mb-3">
                                <label for="bulan" class="form-label">Bulan/Tahun:</label>
                                <input type="month" class="form-control" id="bulan" name="bulan" value="{{ request('bulan', date('Y-m')) }}" onchange="window.location.href='?bulan=' + this.value;">
                            </div>

                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <span class="fw-bold">Senarai Data Bulanan</span>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead style="background-color: #3C2387; color: white;">
                                                <tr>
                                                    <th>Bil</th>
                                                    <th>Bulan/Tahun</th>
                                                    <th>Kumpulan Ikan</th>
                                                    <th>Bilangan Stok</th>
                                                    <th>Status</th>
                                                    <th>Tindakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">Tiada data bulanan untuk diproses pada masa ini.</td>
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
