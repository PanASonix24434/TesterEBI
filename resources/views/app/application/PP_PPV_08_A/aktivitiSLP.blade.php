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
.form-check-inline {
    margin-right: 20px;
}
.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Aktiviti Sijil Laluan Pelayaran (SLP) Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                        <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - Pemohon</small>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Borang Aktiviti SLP</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Ralat pengesahan input:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @php
                        $perluSlpValue = old('perlu_SLP');
                        if ($perluSlpValue === null && isset($slp)) {
                            if (!is_null($slp->need_slp)) {
                                $perluSlpValue = $slp->need_slp ? 'Perlu' : 'Tidak Perlu';
                            }
                        }
                    @endphp

                    {{-- <form method="POST" action="{{ route('special-vessel-application-new.borang-aktiviti.submit') }}" enctype="multipart/form-data" id="slpForm"> --}}
                    <form method="POST" action="{{ route('special-vessel-application-new.permohonan.register_SLP.submit', $application->id) }}" enctype="multipart/form-data" id="slpForm">
                        @csrf
                        <input type="hidden" name="uuid" value="{{ $application->id }}">

                        <!-- Sijil Laluan Pelayaran (SLP) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Perlu Sijil Laluan Pelayaran (SLP)? <span class="text-danger">*</span></label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="perlu_SLP" id="perlu" value="Perlu"
                                        {{ $perluSlpValue === 'Perlu' ? 'checked' : '' }} onclick="toggleFormFields()" required>
                                    <label class="form-check-label" for="perlu">Perlu</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="perlu_SLP" id="tidakperlu" value="Tidak Perlu"
                                        {{ $perluSlpValue === 'Tidak Perlu' ? 'checked' : '' }} onclick="toggleFormFields()" required>
                                    <label class="form-check-label" for="tidakperlu">Tidak Perlu</label>
                                </div>
                            </div>
                            @error('perlu_SLP')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tujuan Aktiviti -->
                        <div class="form-group mb-4" id="tujuanAktivitiDiv" style="display: none;">
                            <label for="tujuan_aktiviti" class="form-label fw-bold">1. Tujuan Aktiviti</label>
                            <input type="text" class="form-control @error('tujuan_aktiviti') is-invalid @enderror"
                                id="tujuan_aktiviti" name="tujuan_aktiviti"
                                value="{{ old('tujuan_aktiviti', optional($slp)->activity_name) }}"
                                placeholder="Masukkan tujuan aktiviti">
                            @error('tujuan_aktiviti')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Destinasi -->
                        <div class="mb-4" id="destinasiDiv" style="display: none;">
                            <h5 class="fw-bold mb-3">2. Destinasi</h5>
                            <div class="row" id="destinasiFields">
                                <!-- Dari -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="destinasi_dari" class="form-label fw-bold">Dari</label>
                                        <input type="text" class="form-control @error('destinasi_dari') is-invalid @enderror"
                                            id="destinasi_dari" name="destinasi_dari"
                                            value="{{ old('destinasi_dari', optional($slp)->place_from) }}"
                                            placeholder="Masukkan lokasi asal">
                                        @error('destinasi_dari')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Ke -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="destinasi_ke" class="form-label fw-bold">Ke</label>
                                        <input type="text" class="form-control @error('destinasi_ke') is-invalid @enderror"
                                            id="destinasi_ke" name="destinasi_ke"
                                            value="{{ old('destinasi_ke', optional($slp)->place_to) }}"
                                            placeholder="Masukkan lokasi destinasi">
                                        @error('destinasi_ke')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                Hantar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleFormFields() {
    const tujuanAktivitiDiv = document.getElementById('tujuanAktivitiDiv');
    const destinasiDiv = document.getElementById('destinasiDiv');

    const perlu = document.getElementById('perlu')?.checked;

    if (perlu) {
        if (tujuanAktivitiDiv) tujuanAktivitiDiv.style.display = 'block';
        if (destinasiDiv) destinasiDiv.style.display = 'block';

        document.getElementById('tujuan_aktiviti')?.setAttribute('required', 'required');
        document.getElementById('destinasi_dari')?.setAttribute('required', 'required');
        document.getElementById('destinasi_ke')?.setAttribute('required', 'required');
    } else {
        if (tujuanAktivitiDiv) tujuanAktivitiDiv.style.display = 'none';
        if (destinasiDiv) destinasiDiv.style.display = 'none';

        document.getElementById('tujuan_aktiviti')?.removeAttribute('required');
        document.getElementById('destinasi_dari')?.removeAttribute('required');
        document.getElementById('destinasi_ke')?.removeAttribute('required');

        const clearValue = (id) => {
            const element = document.getElementById(id);
            if (element) {
                element.value = '';
            }
        };

        clearValue('tujuan_aktiviti');
        clearValue('destinasi_dari');
        clearValue('destinasi_ke');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleFormFields();

    const form = document.getElementById('slpForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const keperluanSLP = document.querySelector('input[name="perlu_SLP"]:checked');
            if (!keperluanSLP) {
                e.preventDefault();
                alert('Sila pilih sama ada perlu atau tidak perlu Sijil Laluan Pelayaran (SLP).');
                return false;
            }

            if (keperluanSLP.value === 'Perlu') {
                const tujuanAktiviti = document.getElementById('tujuan_aktiviti')?.value.trim();
                const destinasiDari = document.getElementById('destinasi_dari')?.value.trim();
                const destinasiKe = document.getElementById('destinasi_ke')?.value.trim();

                if (!tujuanAktiviti || !destinasiDari || !destinasiKe) {
                    e.preventDefault();
                    alert('Sila isi semua maklumat yang diperlukan untuk aktiviti SLP.');
                    return false;
                }
            }
        });
    }
});
</script>
@endpush
