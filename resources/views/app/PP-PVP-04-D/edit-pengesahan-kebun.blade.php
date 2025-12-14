@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
@endpush

@section('content')

    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Permohonan Lesen Membeli Benih Kerang Semulajadi</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Pengesahan (Kebun)</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Lesen Membeli Benih Kerang Semulajadi</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>       
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <!-- Card -->
                            <div class="card mb-10">                                      
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <ul class="nav nav-tabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="user-tab" data-bs-toggle="tab" href="#user" role="tab">Maklumat</a>
                                            </li>

                                        </ul>

                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
                                               <form id="formPermohonan" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                   <input type="hidden" name="id" value="{{ $permohonan?->id }}">
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">Butiran Am Individu</label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>
                                                  <div class="row">
                                                                    {{-- Vessel Field --}}
                                                                    <div class="col-md-6">
                                                                        <div class="mb-3">
                                                                            <label for="vessel" class="form-label">Vessel:</label>
                                                                            <input 
                                                                                type="text" 
                                                                                id="vessel" 
                                                                                name="vessel" 
                                                                                class="form-control bg-light text-muted" 
                                                                                value="{{ $vesselNo }}" 
                                                                                disabled
                                                                            >
                                                                            <input type="hidden" name="vessel" value="{{ $vesselNo }}">
                                                                        </div>
                                                                    </div>

                                                                    {{-- Nombor Lesen SKL --}}
                                                                    <div class="col-md-6">
                                                                        <div class="mb-3">
                                                                            <label for="nomborlesen" class="form-label">3. Nombor Lesen SKL:</label>
                                                                            <input 
                                                                                type="text" 
                                                                                id="nomborlesen" 
                                                                                name="nomborlesen" 
                                                                                class="form-control bg-light text-muted" 
                                                                                style="text-transform: uppercase;" 
                                                                                value="{{ $sklLicenseNo }}" 
                                                                                disabled
                                                                            >
                                                                            <input type="hidden" name="nomborlesen" value="{{ $sklLicenseNo }}">
                                                                            <span id="nomborlesen_error" class="text-danger" role="alert">
                                                                                @error('nomborlesen')
                                                                                    <strong>{{ $message }}</strong>
                                                                                @enderror  
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                    <div class="row">
                                                                        {{-- Nama Pemilik SKL --}}
                                                                        <div class="col-md-6">
                                                                            <div class="mb-3">
                                                                                <label for="name" class="form-label">1. Nama Pemilik Sistem Kultur Laut (SKL) :</label>
                                                                                <input 
                                                                                    type="text" 
                                                                                    id="name" 
                                                                                    name="name" 
                                                                                    class="form-control" 
                                                                                    style="text-transform: uppercase" 
                                                                                    value="{{ $permohonan->user->name ?? '' }}" 
                                                                                    readonly
                                                                                >
                                                                                <span id="name_error" class="text-danger" role="alert">
                                                                                    @error('name')
                                                                                        <strong>{{ $message }}</strong>
                                                                                    @enderror   
                                                                                </span>
                                                                            </div>
                                                                        </div>

                                                                        {{-- Tarikh Lesen Dikeluarkan --}}
                                                                        <div class="col-md-6">
                                                                            <div class="mb-3">
                                                                                <label for="tarikhlesen" class="form-label">4. Tarikh Lesen Dikeluarkan :</label>
                                                                                <div class="input-group">
                                                                                    <input 
                                                                                        type="text" 
                                                                                        name="tarikhlesen" 
                                                                                        class="form-control datepicker bg-light text-muted" 
                                                                                        id="tarikhlesen" 
                                                                                        value="{{ $sklLicenseDate ? $sklLicenseDate->format('d/m/Y') : '' }}" 
                                                                                        placeholder="DD/MM/YYYY" 
                                                                                        disabled
                                                                                    >
                                                                                    <input type="hidden" name="tarikhlesen" value="{{ $sklLicenseDate ? $sklLicenseDate->format('Y-m-d') : '' }}">
                                                                                    <label class="input-group-text" for="tarikhlesen"><i class="bi bi-calendar"></i></label>
                                                                                </div>
                                                                                <span id="tarikhlesen_error" class="text-danger" role="alert">
                                                                                    @error('tarikhlesen')
                                                                                        <strong>{{ $message }}</strong>
                                                                                    @enderror  
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>


                                                                                             
                                                      <div class="row">
                                                        {{-- Nombor KP / Pendaftaran Syarikat --}}
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="nomborkp" class="form-label">2. Nombor KP / Pendaftaran Syarikat :</label>
                                                                <input 
                                                                    type="text" 
                                                                    id="nomborkp" 
                                                                    name="nomborkp" 
                                                                    class="form-control" 
                                                                    style="text-transform: uppercase" 
                                                                    value="{{ $permohonan->user->username ?? '' }}"   
                                                                    readonly
                                                                >
                                                                <span id="nomborkp_error" class="text-danger" role="alert">
                                                                    @error('nomborkp')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror  
                                                                </span>
                                                            </div>
                                                        </div>

                                                        {{-- Tarikh Tamat SKL --}}
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="tariktamat" class="form-label">5. Tarikh Tamat SKL :</label>
                                                                <div class="input-group">
                                                                    <input 
                                                                        type="text" 
                                                                        name="tariktamat" 
                                                                        class="form-control datepicker bg-light text-muted" 
                                                                        id="tariktamat" 
                                                                        placeholder="DD/MM/YYYY" 
                                                                        value="{{ $sklExpiryDate ? $sklExpiryDate->format('d/m/Y') : '' }}" 
                                                                        disabled
                                                                    >
                                                                    <input type="hidden" name="tariktamat" value="{{ $sklExpiryDate ? $sklExpiryDate->format('Y-m-d') : '' }}">
                                                                    <label class="input-group-text" for="tariktamat"><i class="bi bi-calendar"></i></label>
                                                                </div>
                                                                <span id="tariktamat_error" class="text-danger" role="alert">
                                                                    @error('tariktamat')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror  
                                                                </span>                                                             
                                                            </div>
                                                        </div>
                                                    </div>


{{-- ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------    --}}

                                                        <div class="row">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Butiran Maklumat  Lesen Membeli Benih Kerang Semulajadi</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="shell_quota" class="form-label">Kuota Benih Kerang Dikira (kg Per Hektar):</label>         
                                                                <input 
                                                                    type="text" 
                                                                    class="form-control" 
                                                                    value="{{ $totalShell }}" 
                                                                    name="shell_quota" 
                                                                    id="shell_quota" 
                                                                    readonly
                                                                >
                                                            </div>    
                                                        </div>

                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="jumlah_baki_kerang" class="form-label">Jumlah Baki Kerang (kg):</label>         
                                                                <input 
                                                                    type="text" 
                                                                    class="form-control bg-light text-dark" 
                                                                   value="{{ $bakiKerang }}" 
                                                                    id="jumlah_baki_kerang" 
                                                                    name="jumlah_baki_kerang" 
                                                                    readonly 
                                                                    disabled
                                                                >
                                                            </div>    
                                                        </div>
                                                    </div>



                                                            <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Saiz Benih (mm)</label>
                                                                            <input 
                                                                                type="text" 
                                                                                class="form-control-plaintext text-muted bg-light border rounded px-2"
                                                                                value="{{ $permohonan?->saiz ?? '-' }}" 
                                                                                readonly
                                                                            >
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Kuantiti (kg)</label>
                                                                            <input 
                                                                                type="text" 
                                                                                class="form-control-plaintext text-muted bg-light border rounded px-2"
                                                                                value="{{ $permohonan?->kuantiti ?? '-' }}" 
                                                                                readonly
                                                                            >
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-semibold">Negeri</label>
                                                                            <input 
                                                                                type="text" 
                                                                                class="form-control-plaintext text-muted bg-light border rounded px-2"
                                                                                value="{{ $permohonan?->negeri ?? '-' }}" 
                                                                                readonly
                                                                            >
                                                                        </div>
                                                                    </div>

                                                                    <div class="col-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-semibold">Daerah</label>
                                                                            <input 
                                                                                type="text" 
                                                                                class="form-control-plaintext text-muted bg-light border rounded px-2"
                                                                                value="{{ $permohonan?->daerah ?? '-' }}" 
                                                                                readonly
                                                                            >
                                                                        </div>
                                                                    </div>
                                                                </div>


                                                 <form id="form2">
                                                                @csrf

                                                                {{-- Perakuan Title --}}
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <label class="form-label text-primary">Perakuan</label>
                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    </div>
                                                                </div>

                                                                

                                                               {{-- Tickbox (Disabled & Pre-Selected) --}}
                                                                <div class="col-12 mb-2">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" id="perakuan" name="perakuan" value="1" checked disabled>
                                                                        <label class="form-check-label" for="perakuan">
                                                                            Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                            Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                                                                            undang-undang boleh dikenakan ke atas saya.
                                                                        </label>
                                                                    </div>
                                                                </div>

                                                    </form>
                                        <form id="form3" method="POST" action="{{ route('application-kerang.pengesahan-daerah-kebun.update', $permohonan->id) }}">
                                            @csrf

                                            {{-- Tarikh Pergerakan --}}
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Tarikh Pergerakan Dari</label>
                                                    <input type="text" class="form-control bg-light text-muted"
                                                        value="{{ \Carbon\Carbon::parse($permohonan->pengesahan->tarikh_pergerakan_dari ?? '')->format('d/m/Y') }}" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Tarikh Pergerakan Hingga</label>
                                                    <input type="text" class="form-control bg-light text-muted"
                                                        value="{{ \Carbon\Carbon::parse($permohonan->pengesahan->tarikh_pergerakan_hingga ?? '')->format('d/m/Y') }}" readonly>
                                                </div>
                                            </div>

                                           {{-- Jenis Kenderaan and No. Pendaftaran Kenderaan --}}
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Jenis Kenderaan</label>
                                                    <input type="text" class="form-control bg-light text-muted"
                                                        value="{{ $permohonan->pengesahan->jenis_kenderaan ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">No. Pendaftaran Kenderaan</label>
                                                    <input type="text" class="form-control bg-light text-muted"
                                                        value="{{ $permohonan->pengesahan->no_pendaftaran_kenderaan ?? '-' }}" readonly>
                                                </div>
                                            </div>


                                            {{-- No Pin + Status --}}
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">No Pin <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" id="no_pin" name="no_pin" class="form-control" value="{{ old('no_pin') }}" required>
                                                        <button type="button" class="btn btn-outline-primary" id="btn-semakan-pin">Pengesahan</button>
                                                    </div>
                                                    <div id="pin-result" class="mt-2" style="display: none;"></div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Status Pengesahan Kebun <span class="text-danger">*</span></label>
                                                    <select name="status_pengesahan_kebun" class="form-control" required>
                                                        <option value="">-- Sila Pilih --</option>
                                                        <option value="lulus" {{ old('status_pengesahan_kebun', $permohonan->pengesahan->status_pengesahan_kebun ?? '') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                                                        <option value="tidak lulus" {{ old('status_pengesahan_kebun', $permohonan->pengesahan->status_pengesahan_kebun ?? '') === 'tidak lulus' ? 'selected' : '' }}>Tidak Lulus</option>
                                                    </select>
                                                </div>
                                            </div>

                                            {{-- Buttons --}}
                                            <div class="row">
                                                <div class="col-12 d-flex justify-content-center gap-3 mt-4">
                                                    <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
                                                        <i class="fas fa-arrow-left"></i> Kembali
                                                    </button>
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fas fa-check"></i> Hantar
                                                    </button>
                                                </div>
                                            </div>
                                        </form>

                                                    {{-- DO NOT REMOVE THE PART BELOW --}}
                                                    </div>
                                                    </div>
                                                    </div>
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
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let isPinValid = false;

    document.getElementById('btn-semakan-pin').addEventListener('click', function () {
        const pin = document.getElementById('no_pin').value.trim();
        const resultDiv = document.getElementById('pin-result');

        if (!pin) {
            Swal.fire('Ralat', 'Sila masukkan No Pin terlebih dahulu.', 'warning');
            return;
        }

        fetch('{{ route("application-kerang.pengesahan-daerah-kebun.verify-pin") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ no_pin: pin })
        })
        .then(response => response.json())
        .then(data => {
            resultDiv.style.display = 'block';
            if (data.status === 'valid') {
                isPinValid = true;
                resultDiv.innerHTML = '<span class="text-success">Pin ini adalah SAH.</span>';
            } else {
                isPinValid = false;
                resultDiv.innerHTML = '<span class="text-danger">Pin ini TIDAK SAH.</span>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Ralat', 'Gagal semak pin. Sila cuba lagi.', 'error');
        });
    });

    document.getElementById('form3').addEventListener('submit', function (e) {
        e.preventDefault();

        const pin = document.getElementById('no_pin').value.trim();
        const status = document.querySelector('[name="status_pengesahan_kebun"]').value;

        if (!pin || !status) {
            Swal.fire('Ralat', 'Sila lengkapkan semua maklumat yang diperlukan.', 'error');
            return;
        }

        if (!isPinValid) {
            Swal.fire('Ralat', 'Sila sahkan No Pin terlebih dahulu.', 'error');
            return;
        }

        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: "Adakah Anda ingin Hantar Pengesahan ini?",
            showCancelButton: true,
            confirmButtonText: "Ya, Hantar!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit();
            }
        });
    });
});
</script>
@endpush
