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
                                <li class="breadcrumb-item"><a href="#">Semakan</a></li>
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
        <div class="mb-6">
            <label for="shell_quota" class="form-label">Kuota Benih Kerang Dikira (kg Per Hektar):</label>         
            <input 
                type="text" 
                class="form-control" 
                value="{{ number_format($totalShell, 2) }}" 
                name="shell_quota" 
                id="shell_quota" 
                readonly
            >
        </div>    
    </div>

    <div class="col-6">
        <div class="mb-6">
            <label for="jumlah_baki_kerang" class="form-label">Jumlah Baki Kerang (Kg):</label>         
            <input 
                type="text" 
                class="form-control" 
                value="{{ number_format($jumlah_baki_kerang ?? 0, 2) }}" 
                name="jumlah_baki_kerang" 
                id="jumlah_baki_kerang" 
                readonly
            >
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

                                                       {{-- Perakuan Statement --}}
                                                    <div class="row">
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
                                                    </div>
                                                       {{-- Status Semakan --}}
                                                    <div class="col-6">
                                                        <div class="mb-3">
                                                            <label class="form-label">Status Semakan <span class="text-danger">*</span></label>
                                                            <select name="status_semakan" id="status_semakan" class="form-control" required onchange="toggleUlasanSection(this.value)">
                                                                <option value="">-- Sila Pilih --</option>
                                                                <option value="lengkap" {{ $permohonan->status_semakan === 'lengkap' ? 'selected' : '' }}>Lengkap</option>
                                                                <option value="tidak_lengkap" {{ $permohonan->status_semakan === 'tidak_lengkap' ? 'selected' : '' }}>Tidak Lengkap</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    {{-- Ulasan --}}
                                                    <div class="mb-3" id="ulasan-section" style="{{ in_array($permohonan->status_semakan, ['lengkap', 'tidak_lengkap']) ? '' : 'display: none;' }}">
                                                        <label class="form-label">Ulasan <span class="text-danger">*</span></label>
                                                        <textarea name="ulasan" id="ulasan" class="form-control" rows="4" required>{{ old('ulasan', $permohonan->ulasan) }}</textarea>
                                                    </div>

                                                        {{-- Action Button --}}
                                                            <div class="d-flex justify-content-center gap-3 mt-4">
                                                               
                                                                <a href="{{ route('application-kerang.semakan-daerah-kebun.indexSemakan') }}" class="btn btn-secondary btn-sm">Kembali</a>
                                                                <button type="button" class="btn btn-success btn-sm" onclick="submitForm(event)">Hantar</button>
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
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>

<script type="text/javascript">
    // Flash messages
    var msg = '{{ Session::get('alert') }}';
    var exist = '{{ Session::has('alert') }}';
    if (exist) {
        alert(msg);
    }

    var msg2 = '{{ Session::get('alert2') }}';
    var exist2 = '{{ Session::has('alert2') }}';
    if (exist2) {
        alert(msg2);
    }

    function nextTab(tabId) {
        document.getElementById(tabId).click();
    }

    // Initialize datepicker
    $('.datepicker').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });

    // Show alert helper
    function showAlert(icon, text, title) {
        return Swal.fire({
            icon: icon,
            title: title || '',
            text: text,
            confirmButtonText: 'OK',
        });
    }

    // Toggle ulasan section based on selection
    function toggleUlasanSection(value) {
        const ulasanSection = document.getElementById('ulasan-section');
        const ulasanInput = document.getElementById('ulasan');

        if (value === 'lengkap' || value === 'tidak_lengkap') {
            ulasanSection.style.display = 'block';
            if (ulasanInput) {
                ulasanInput.setAttribute('required', 'required');
            }
        } else {
            ulasanSection.style.display = 'none';
            if (ulasanInput) {
                ulasanInput.removeAttribute('required');
                ulasanInput.value = '';
            }
        }
    }

    // Preload on page load
    document.addEventListener('DOMContentLoaded', function () {
        const currentStatus = document.getElementById('status_semakan')?.value;
        toggleUlasanSection(currentStatus);
    });

    // Submit form with confirmation
    function submitForm(event, actionType = 'submit') {
        event.preventDefault();

        const statusEl = document.getElementById('status_semakan');
        const ulasanEl = document.getElementById('ulasan');

        if (!statusEl || !statusEl.value) {
            Swal.fire('Ralat', 'Sila pilih Status Semakan.', 'error');
            return;
        }

        if (!ulasanEl || ulasanEl.value.trim() === '') {
            Swal.fire('Ralat', 'Sila isi ruangan Ulasan.', 'error');
            return;
        }

        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: "Adakah Anda ingin Hantar Semakan ini?",
            showCancelButton: true,
            confirmButtonText: "Hantar!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#28a745",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                let form = $('#formPermohonan')[0];
                let formData = new FormData(form);
                formData.append('actionType', actionType);

                $.ajax({
                    url: "{{ route('application-kerang.semakan-daerah-kebun.update-semakan', $permohonan->id) }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('input[name="_token"]').val(),
                        "Accept": "application/json"
                    },
                    success: function (response) {
                        Swal.fire({
                            icon: "success",
                            title: "Semakan Berjaya Dihantar!",
                            confirmButtonText: "OK"
                        }).then(() => {
                            if (response.redirect_url) {
                                window.location.href = response.redirect_url;
                            } else {
                                window.location.reload();
                            }
                        });
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $(".text-danger").text("");
                            $.each(errors, function (key, value) {
                                $("#" + key + "_error").html("<strong>" + value[0] + "</strong>");
                            });
                            showAlert("error", "Sila semak borang untuk kesilapan.", "Ralat Pengesahan");
                        } else {
                            showAlert("error", "Ralat tidak dijangka berlaku.", "Error");
                        }
                    }
                });
            }
        });
    }
</script>
@endpush
