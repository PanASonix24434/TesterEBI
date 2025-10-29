@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Key-Out Bulanan ke KCSPT(N)</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-calendar-alt me-2"></i> Key-Out Bulanan
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Key-out data stok SSD bulanan kepada KCSPT(N).
                            </div>

                            <form id="keyOutBulananForm" method="POST" action="{{ route('ssd-stock.kdp.key-out-bulanan.store') }}">
                                @csrf
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <span class="fw-bold">Maklumat Bulanan</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="bulan" class="form-label">
                                                    Bulan/Tahun <span class="text-danger">*</span>
                                                </label>
                                                <input type="month" class="form-control" id="bulan" name="bulan" required value="{{ old('bulan') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="fish_type_id" class="form-label">
                                                    Kumpulan Ikan <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" id="fish_type_id" name="fish_type_id" required>
                                                    <option value="">-- Pilih Kumpulan Ikan --</option>
                                                    @foreach($fishTypes as $fishType)
                                                        <option value="{{ $fishType->id }}" {{ old('fish_type_id') == $fishType->id ? 'selected' : '' }}>{{ $fishType->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="bilangan_stok" class="form-label">
                                                    Bilangan Stok SSD <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" id="bilangan_stok" name="bilangan_stok" required min="1" placeholder="Masukkan bilangan stok" value="{{ old('bilangan_stok') }}">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="catatan" class="form-label">Catatan</label>
                                                <input type="text" class="form-control" id="catatan" name="catatan" placeholder="Masukkan catatan tambahan" value="{{ old('catatan') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center gap-2 mt-4 mb-3">
                                    <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                        <i class="fas fa-arrow-left me-2"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn text-white" style="background-color: #198754;" id="hantarBtn">
                                        <i class="fas fa-paper-plane me-2"></i> Hantar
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
@include('app.ssd_stock.partials.confirmation_modal')
<script>
$(document).ready(function() {
    // Form submission with confirmation
    $('#keyOutBulananForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        // Show confirmation modal
        showConfirmationModal(
            '<p>Adakah anda pasti ingin menghantar data key-out bulanan ini kepada KCSPT(N)?</p>',
            function() {
                $.ajax({
                    url: '{{ route("ssd-stock.kdp.key-out-bulanan.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        showSuccessModal('Data key-out bulanan telah berjaya dihantar', function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menghantar data';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        showErrorModal(errorMessage);
                    }
                });
            }
        );
    });
});
</script>
@endpush
