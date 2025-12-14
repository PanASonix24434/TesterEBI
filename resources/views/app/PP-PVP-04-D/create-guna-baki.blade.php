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
                                <li class="breadcrumb-item"><a href="#">Permohonan</a></li>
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
                                                    <input type="hidden" name="id" value="{{ $form?->id }}">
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
                                                                                    value="{{ auth()->user()->name }}" 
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
                                                                    value="{{ auth()->user()->username }}" 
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
                                                                        class="form-control datepicker bg-light text-muted" 
                                                                        id="tariktamat" 
                                                                        placeholder="DD/MM/YYYY" 
                                                                        value="{{ $sklExpiryDate ? $sklExpiryDate->format('d/m/Y') : '' }}" 
                                                                        disabled
                                                                    >
                                                                    {{-- ✅ Add the missing hidden input with the correct ID --}}
                                                                    <input 
                                                                        type="hidden" 
                                                                        name="skl_expiry_date" 
                                                                        id="skl_expiry_date" 
                                                                        value="{{ $sklExpiryDate ? $sklExpiryDate->format('d/m/Y') : '' }}"
                                                                    >
                                                                    <label class="input-group-text" for="tariktamat"><i class="bi bi-calendar"></i></label>
                                                                </div>
                                                                <span id="tariktamat_error" class="text-danger" role="alert">
                                                                    @error('tariktamat')
                                                                        <strong>{{ $message }}</strong>
                                                                    @enderror  
                                                                </span>                                                             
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
                                                                <label for="bakiKerang" class="form-label">Baki Kerang (kg):</label>         
                                                                <input 
                                                                    type="text" 
                                                                    class="form-control" 
                                                                    value="{{ number_format($latestBakiKerang ?? 0, 2) }}" 
                                                                    name="bakiKerang" 
                                                                    id="shell_quota" 
                                                                    readonly
                                                                >
                                                                <input type="hidden" id="totalShell" name="totalShell" value="">
                                                            </div>    
                                                        </div>
                                                    </div>



                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="saizbenih" class="form-label">Saiz Benih (mm)</label>
                                                                        <input 
                                                                            type="number" 
                                                                            id="saizbenih" 
                                                                            name="saizbenih" 
                                                                            class="form-control bg-light text-dark" 
                                                                            value="{{ $seeds_size }}" 
                                                                            readonly
                                                                        />
                                                                    </div>
                                                                </div>

                                                                <div class="col-6">
                                                                    <div class="mb-3">
                                                                        <label for="kuantiti" class="form-label">Kuantiti (kg) <span class="text-danger">*</span></label>
                                                                        <input 
                                                                            type="number" 
                                                                            id="kuantiti" 
                                                                            name="kuantiti" 
                                                                            class="form-control" 
                                                                            value="{{ old('kuantiti', $form?->kuantiti ?? '') }}" 
                                                                            min="0" 
                                                                            step="any"
                                                                            {{ $completed ? 'disabled' : 'required' }}
                                                                        />
                                                                        <span id="kuantiti_error" class="text-danger" role="alert">
                                                                            @error('kuantiti')
                                                                                <strong>{{ $message }}</strong>
                                                                            @enderror  
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>


                                                   <div class="row">
                                                        <div class="row">
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="state" class="form-label fw-semibold">Negeri <span class="text-danger">*</span></label>
                                                                <select name="state" id="state" class="form-select" required>
                                                                    <option value="">Pilih Negeri</option>
                                                                    @foreach ($states as $state)
                                                                        <option value="{{ $state->id }}" {{ old('state') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-6">
                                                            <div class="mb-3">
                                                                <label for="daerah" class="form-label fw-semibold">Daerah <span class="text-danger">*</span></label>
                                                                <select name="daerah" id="daerah" class="form-select" required>
                                                                    <option value="">Pilih Daerah</option>
                                                                </select>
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

                                                    
                                                        {{-- Tickbox --}}
                                                            <div class="col-12 mb-2">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" id="perakuan" name="perakuan" value="1"
                                                                        {{ optional($form)->acknowledgment == '1' ? 'checked' : '' }}
                                                                        {{ $completed ? 'disabled' : '' }} required>
                                                                    <label class="form-check-label" for="perakuan">
                                                                        Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar.
                                                                        Sekiranya terdapat maklumat yang tidak benar, pihak jabatan boleh menolak permohonan saya dan tindakan
                                                                        undang-undang boleh dikenakan ke atas saya.
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            {{-- Action Buttons --}}
                                                            <div class="d-flex justify-content-center gap-3 mt-4">
                                                                <button type="button" class="btn btn-info btn-sm" onclick="window.history.back()">
                                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                                </button>

                                                                @if(!$completed)
                                                                    <button type="button" class="btn btn-success btn-sm" id="btn-submit-hantar" onclick="submitForm(event)">
                                                                        <i class="fas fa-save"></i> Simpan & Hantar
                                                                    </button>
                                                                @endif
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

<script>
    $('.datepicker').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });

    function showAlert(icon, text, title) {
        return Swal.fire({
            icon: icon,
            title: title || '',
            text: text,
            confirmButtonText: 'OK',
        });
    }

    function submitForm(event, actionType = 'submit') {
        event.preventDefault();

        const saizEl = document.getElementById('saizbenih');
        const kuantitiEl = document.getElementById('kuantiti');
        const quotaEl = document.getElementById('shell_quota'); // This is Baki Kerang input
        const tamatSklEl = document.getElementById('skl_expiry_date');
        const setujuBox = document.getElementById('perakuan');

        if (!setujuBox || !setujuBox.checked) {
            Swal.fire('Ralat', 'Anda mesti bersetuju dengan perakuan sebelum menghantar permohonan.', 'error');
            return;
        }

        if (!saizEl || !kuantitiEl || !quotaEl || !tamatSklEl) {
            console.error("Missing element(s):", {
                saizbenih: saizEl,
                kuantiti: kuantitiEl,
                shell_quota: quotaEl,
                skl_expiry_date: tamatSklEl
            });
            Swal.fire('Ralat', 'Elemen penting tidak ditemui pada borang.', 'error');
            return;
        }

        const saiz = parseFloat(saizEl.value.trim());
        const kuantiti = parseFloat(kuantitiEl.value.trim());
        const quota = parseFloat(quotaEl.value.replace(/,/g, '')); // Remove commas if any
        const tamatSkl = tamatSklEl.value.trim();

        if (!tamatSkl) {
            Swal.fire('Ralat', 'Tarikh Tamat SKL tidak diisi.', 'error');
            return;
        }

        // Check if SKL is expired
        const parts = tamatSkl.split('/');
        const tamatDate = new Date(parts[2], parts[1] - 1, parts[0]);
        const today = new Date();
        if (tamatDate < today) {
            Swal.fire('Ralat', 'Tarikh Tamat SKL telah luput. Sila kemaskini lesen.', 'error');
            return;
        }

        if (isNaN(saiz) || saiz < 4) {
            Swal.fire('Ralat', 'Saiz Benih mestilah nombor sekurang-kurangnya 4mm.', 'error');
            return;
        }

        if (isNaN(kuantiti) || kuantiti <= 0) {
            Swal.fire('Ralat', 'Kuantiti mestilah nombor dan lebih dari 0.', 'error');
            return;
        }

        
        const total = kuantiti;
        document.getElementById('totalShell').value = total.toFixed(2);

        if (total > quota) {
            Swal.fire('Ralat', `Jumlah kuantiti x kg/ha (${total.toFixed(2)}) melebihi Baki Kerang (${quota}). Tidak boleh memohon.`, 'error');
            return;
        }

        // Confirmation Dialog
        Swal.fire({
            icon: "question",
            title: "Adakah Anda Pasti?",
            text: "Adakah Anda ingin Hantar Permohonan ini?",
            showCancelButton: true,
            confirmButtonText: "Hantar!",
            cancelButtonText: "Batal",
            confirmButtonColor: "#432889",
            cancelButtonColor: "#dc3545"
        }).then((result) => {
            if (result.isConfirmed) {
                let form = $('#formPermohonan')[0];
                let formData = new FormData(form);
                formData.append('actionType', actionType);

                $.ajax({
                    url: "{{ route('application-kerang.form-kerang.store-baki') }}",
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
                            title: "Permohonan Berjaya Dihantar!",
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
                            showAlert("error", "Ralat tidak dijangka berlaku.", "Ralat Server");
                        }
                    }
                });
            }
        });
    }

     // AJAX for district loading
    $(document).ready(function () {
        var oldState = '{{ old("state") }}';
        var oldDaerah = '{{ old("daerah") }}';

        if (oldState) {
            loadDistricts(oldState, oldDaerah);
        }

        $('#state').on('change', function () {
            var stateId = $(this).val();
            loadDistricts(stateId, null);
        });

        function loadDistricts(stateId, selectedDistrictId) {
            if (!stateId) {
                $('#daerah').html('<option value="">Pilih Daerah</option>');
                return;
            }

            $.ajax({
                url: '{{ route('application-kerang.form-kerang.getDistricts') }}',
                method: 'GET',
                data: { state_id: stateId },
                success: function (data) {
                    var options = '<option value="">Pilih Daerah</option>';
                    data.districts.forEach(function (district) {
                        var selected = (district.id == selectedDistrictId) ? 'selected' : '';
                        options += `<option value="${district.id}" ${selected}>${district.name}</option>`;
                    });
                    $('#daerah').html(options);
                },
                error: function () {
                    $('#daerah').html('<option value="">Pilih Daerah</option>');
                }
            });
        }
    });
</script>
@endpush

