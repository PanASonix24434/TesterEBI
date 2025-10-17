{{-- resources/views/form-review/review.blade.php --}}
@extends('layouts.app') {{-- Or your specific admin layout --}}

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md">
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Permohonan Pendaftaran Vessel Zon A/B</h3>
                    </div>
                </div>
                <div class="col-md-3 align-content-center">
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item">
                                <a>Semakan & Ulasan</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">FA (D)</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="col-form-label m-0 p-0">
                            Semakan Permohonan
                        </div>
                        <div class="ms-auto"></div>
                    </div>
                    <div class="card-body">

            <!-- NAV TABS -->
            <ul class="nav nav-tabs mb-3" id="reviewTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" data-bs-target="#pemohon-tab-pane" type="button" role="tab" aria-controls="pemohon-tab-pane" aria-selected="true">
                        Maklumat Pemohon
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="semakan-tab" data-bs-toggle="tab" data-bs-target="#semakan-tab-pane" type="button" role="tab" aria-controls="semakan-tab-pane" aria-selected="false">
                        Semakan Dokumen & Ulasan Pegawai
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT -->
            <div class="tab-content" id="reviewTabContent">

                <!-- TAB 1: Maklumat Pemohon & Kapal -->
                <div class="tab-pane fade show active"
                        id="pemohon-tab-pane"
                        role="tabpanel"
                        aria-labelledby="pills-maklumat-pemohon-tab">
                    <div class="mb-3">
                        <label class="form-label fw-normal" for="nama">Nama</label>
                        <input class="form-control" id="nama" type="text" value="{{ $application->user->name ?? 'Autofilled' }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-normal" for="no_ic">No. K/P</label>
                        <input class="form-control" id="no_ic" type="text" value="{{ $application->user->username ?? 'Autofilled' }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-normal" for="alamat">Alamat Surat Menyurat</label>
                        <textarea class="form-control" id="address1" rows="1" disabled>{{ $application->user->address1 ?? 'Autofilled' }}</textarea>
                        <textarea class="form-control" id="address2" rows="1" disabled>{{ $application->user->address2 ?? '' }}</textarea>
                        <textarea class="form-control" id="address3" rows="1" disabled>{{ $application->user->postcode ?? '' }}, {{ $application->user->district ?? ''}}, {{ $application->user->state ?? ''}}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-normal" for="no_telefon">No. Telefon</label>
                        <input class="form-control" id="no_telefon" type="text" value="{{ $application->user->mobile_contact_number ?? 'Autofilled' }}" disabled>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-primary" id="btnNextTab">Seterusnya →</button>
                    </div>  
                </div>

                <!-- TAB 2: Semakan Dokumen & Ulasan Pegawai -->
                <div class="tab-pane fade" id="semakan-tab-pane" role="tabpanel" aria-labelledby="semakan-tab">
                {{-- Blue Section Header --}}
                    <div class="card mb-3 shadow-sm">
                        <div class="card mb-3">
                            <h4 class="mb-0 text-center">Borang Maklumat Semakan Dokumen dan Ulasan</h4>
                        </div>
                                <div class="mb-4">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Dokumen Pelan Lakaran Vesel</label>
                    <div class="input-group">
                    </div>
                    @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                        <a href="{{ Storage::url($application->general_arrangement_path) }}" target="_blank">
                            Lihat Dokumen
                        </a>
                    @else
                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                    @endif
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label fw-bold">Dokumen Tempahan Limbungan</label>
                    <div class="input-group">
                    </div>
                    @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                        <a href="{{ Storage::url($application->appointment_shipyard_letter_path) }}" target="_blank" >
                            Lihat Dokumen Tempahan
                        </a>
                    @else
                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                    @endif
                </div>
                <div class="col-md-6 mt-3">
                    <label class="form-label fw-bold">Cadangan Limbungan</label>
                    <div class="input-group">
                    </div>
                    @if(isset($application->ship_builder_path) && $application->ship_builder_path)
                        <a href="{{ Storage::url($application->ship_builder_path) }}" target="_blank" >
                            Lihat Cadangan Shipyard
                        </a>
                    @else
                        <input type="text" class="form-control bg-light" value="Tiada file dimuatnaik" readonly>
                    @endif
                    </div>
                    <div class="col-md-6 mt-3">
                    </div>

                    {{-- Ulasan Pegawai Section --}}
                    <div class="card shadow-sm mb-4">
                        <div class="card mb-3">
                            <h4 class="mb-0 text-center">Ulasan Pegawai</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('vessel-application-veselzonab-bic.form-review.submit', $application->id) }}" method="POST" autocomplete="off">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Status Semakan:</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusLengkap" value="1" {{ old('review_status', $application->review_flag ?? '') == '1' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusLengkap">Lengkap</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="review_status" id="statusTidakLengkap" value="0" {{ old('review_status', $application->review_flag ?? '') == '0' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="statusTidakLengkap">Tidak Lengkap</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="ulasanPegawai">Ulasan</label>
                                <textarea name="ulasan" id="ulasanPegawai" class="form-control" rows="4" placeholder="Ulasan ...">{{ old('ulasan', $application->ulasan ?? '') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-secondary" id="btnPrevTab">← Kembali</button>
                                <button class="btn btn-primary" type="submit">Hantar</button>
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
    // Next Button (Go to Tab 2)
    let btnNext = document.getElementById('btnNextTab');
    if (btnNext) {
        btnNext.addEventListener('click', function () {
            let tabTrigger = new bootstrap.Tab(document.querySelector('#semakan-tab'));
            tabTrigger.show();
        });
    }

    // Kembali/Prev Button (Go to Tab 1)
    let btnPrev = document.getElementById('btnPrevTab');
    if (btnPrev) {
        btnPrev.addEventListener('click', function () {
            let tabTrigger = new bootstrap.Tab(document.querySelector('#pemohon-tab'));
            tabTrigger.show();
        });
    }

    // If there are errors related to the review form, show the second tab.
    @if ($errors->has('review_status') || $errors->has('ulasan'))
        var semakanTab = document.querySelector('#semakan-tab');
        if (semakanTab) {
            var tab = new bootstrap.Tab(semakanTab);
            tab.show();
        }
    @endif
});
</script>
@endpush
