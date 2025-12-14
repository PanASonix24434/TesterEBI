@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h2 class="mt-3 mb-4">Terima Penyerahan Nelayan</h2>
                    <div class="card">
                        <div class="card-header text-white" style="background-color: #3C2387;">
                            <i class="fas fa-users me-2"></i> Terima Stok Penyerahan dari Nelayan
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5><i class="fas fa-info-circle me-2"></i> Maklumat</h5>
                                Key-in maklumat stok penyerahan yang diterima dari nelayan.
                            </div>

                            <form id="terimaPenyerahanForm" method="POST" action="{{ route('ssd-stock.kdp.terima-penyerahan.store') }}">
                                @csrf
                                
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <span class="fw-bold">Maklumat Penyerahan</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="tahun" class="form-label">
                                                    Tahun <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-control" id="tahun" name="tahun" required>
                                                    <option value="">-- Pilih Tahun --</option>
                                                    @for ($y = date('Y'); $y >= 2010; $y--)
                                                        <option value="{{ $y }}" {{ old('tahun') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                    @endfor
                                                </select>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="tarikh_terima" class="form-label">
                                                    Tarikh Terima <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" class="form-control" id="tarikh_terima" name="tarikh_terima" required value="{{ old('tarikh_terima', date('Y-m-d')) }}">
                                            </div>
                                        </div>

                                        <div class="row">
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

                                            <div class="col-md-6 mb-3">
                                                <label for="bilangan_stok" class="form-label">
                                                    Bilangan Stok SSD <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control" id="bilangan_stok" name="bilangan_stok" required min="1" placeholder="Masukkan bilangan stok" value="{{ old('bilangan_stok') }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label for="nama_nelayan" class="form-label">Nama Nelayan</label>
                                                <input type="text" class="form-control" id="nama_nelayan" name="nama_nelayan" placeholder="Masukkan nama nelayan" value="{{ old('nama_nelayan') }}">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label for="catatan" class="form-label">Catatan</label>
                                                <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Masukkan catatan tambahan">{{ old('catatan') }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center gap-2 mt-4 mb-3">
                                    <button type="button" class="btn text-white" style="background-color: #1E293B;" onclick="window.history.back()">
                                        <i class="fas fa-arrow-left me-2"></i> Kembali
                                    </button>
                                    <button type="submit" class="btn text-white" style="background-color: #007BFF;" id="simpanBtn">
                                        <i class="fas fa-save me-2"></i> Simpan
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
    $('#terimaPenyerahanForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();
        
        // Show confirmation modal
        showConfirmationModal(
            '<p>Adakah anda pasti ingin menyimpan maklumat penyerahan ini?</p>',
            function() {
                $.ajax({
                    url: '{{ route("ssd-stock.kdp.terima-penyerahan.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        showSuccessModal('Maklumat penyerahan telah berjaya disimpan', function() {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terdapat masalah semasa menyimpan maklumat';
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
