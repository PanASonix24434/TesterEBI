@extends('layouts.app')

@push('styles')
<style>
    .bg-primary {
        background-color: #3b258b !important;
    }
    .text-primary, .nav-tabs .nav-link.active {
        color: #3b258b !important;
    }
    .nav-tabs .nav-link.active,
    .nav-tabs .nav-item.show .nav-link {
        background-color: #3b258b !important;
        color: #fff !important;
        border-color: #3b258b #3b258b #fff;
    }
    .nav-tabs .nav-link {
        color: #3b258b !important;
    }
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="card mb-4">
                <div class="card-header text-center bg-primary">
                    <h3 class="mb-0 text-white" style="font-size:2rem;">
                        Semakan dan Sokongan
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Tabs Main -->
                    <ul class="nav nav-tabs mb-3" id="mainTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="permohonan-tab" data-bs-toggle="tab" data-bs-target="#permohonan-pane" type="button" role="tab">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status-pane" type="button" role="tab">Status</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan-pane" type="button" role="tab">Tindakan</button>
                        </li>
                    </ul>
                    <form method="POST" action="{{ route('vessel-application-bic.review-and-support.submit', $applications->id) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="tab-content" id="mainTabContent" style="padding-top: 1.5rem;">
                            {{-- Maklumat Permohonan Tab --}}
                            <div class="tab-pane fade show active" id="permohonan-pane" role="tabpanel" aria-labelledby="permohonan-tab">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Maklumat Pemohon</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="mb-3">
                                            <label class="form-label fw-normal" for="nama">Nama</label>
                                            <input class="form-control" id="nama" type="text" value="{{ $applications->user->name ?? 'Autofilled' }}" disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-normal" for="no_ic">No. K/P</label>
                                            <input class="form-control" id="no_ic" type="text" value="{{ $applications->user->username ?? 'Autofilled' }}" disabled>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-normal" for="alamat">Alamat Surat Menyurat</label>
                                            <textarea class="form-control" id="address1" rows="1" disabled>{{ $applications->user->address1 ?? 'Autofilled' }}</textarea>
                                            <textarea class="form-control" id="address2" rows="1" disabled>{{ $applications->user->address2 ?? '' }}</textarea>
                                            <textarea class="form-control" id="address3" rows="1" disabled>{{ $applications->user->postcode ?? '' }}, {{ $applications->user->district ?? ''}}, {{ $applications->user->state ?? ''}}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-normal" for="no_telefon">No. Telefon</label>
                                            <input class="form-control" id="no_telefon" type="text" value="{{ $applications->user->mobile_contact_number ?? 'Autofilled' }}" disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Status Tab --}}
                            <div class="tab-pane fade" id="status-pane" role="tabpanel" aria-labelledby="status-tab">
                                {{-- Put status content here --}}
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="laporan100" name="laporan100">
                                        <label class="form-check-label" for="laporan100">
                                            <a href="{{ route('vessel-application-bic.review-and-support.viewReport', $applications->id) }}" target="_blank" class="text-primary">Laporan 100% Pembinaan Vesel</a>
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="laporanhob" name="laporanhob">
                                        <label class="form-check-label" for="laporanhob">
                                            <a href="" target="_blank" class="text-primary">Laporan Hygiene on Board (HOB)</a>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- Tindakan Tab --}}
                            <div class="tab-pane fade" id="tindakan-pane" role="tabpanel" aria-labelledby="tindakan-tab">
                                <div class="card mb-3">
                                    <div class="card-header bg-primary text-white">Tindakan</div>
                                    <div class="card-body" style="background: #f6f8fa;">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Semakan</label>
                                            <div class="form-check mb-2">
                                                <input type="radio" id="review_flag1" name="review_flag" value="1" class="form-check-input">
                                                <label for="review_flag1" class="form-check-label">Lengkap</label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input type="radio" id="review_flag0" name="review_flag" value="0" class="form-check-input">
                                                <label for="review_flag0" class="form-check-label">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Sokongan</label>
                                            <div class="form-check mb-2">
                                                <input type="radio" id="support_flag1" name="support_flag" value="1" class="form-check-input">
                                                <label for="support_flag1" class="form-check-label">Sokong</label>
                                            </div>
                                            <div class="form-check mb-2">
                                                <input type="radio" id="support_flag0" name="support_flag" value="0" class="form-check-input">
                                                <label for="support_flag0" class="form-check-label">Tidak Sokong</label>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold" for="remarks">Ulasan</label>
                                            <textarea name="remarks" id="ulasan" class="form-control" rows="4" placeholder="Ulasan ..."></textarea>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary">Hantar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- End Tabs --}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection