@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Key-Out Pelupusan</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-trash-alt me-2"></i> Key-Out Pelupusan SSD kepada PPN
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Key-out senarai pelupusan kepada PPN untuk pengesahan.
                            </div>

                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <span class="fw-bold">Senarai Pelupusan untuk Key-Out</span>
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
                                                    <th>Tarikh Pelupusan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">Tiada senarai pelupusan untuk di key-out pada masa ini.</td>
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
                                <button type="button" class="btn text-white" style="background-color: #198754;" onclick="alert('Fungsi key-out akan diimplementasi')">
                                    <i class="fas fa-paper-plane me-2"></i> Key-Out kepada PPN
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
