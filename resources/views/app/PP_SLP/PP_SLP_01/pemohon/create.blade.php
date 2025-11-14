@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        .required {
            color: #dc3545;
        }
        .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
        }
        .nav-tabs .nav-link.active {
            color: #495057;
            background-color: #f8f9fa;
            border-color: #dee2e6 #dee2e6 #f8f9fa;
        }
        .tab-content {
            border: 1px solid #dee2e6;
            border-top: none;
            padding: 1.5rem;
            background-color: #fff;
        }
        .btn-calendar {
            border-left: none;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            cursor: pointer;
        }
        .btn-calendar:hover {
            background-color: #e9ecef;
            border-color: #adb5bd;
        }
        .btn-calendar:focus {
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .form-select {
            height: 38px;
            
        }
        .select2-container .select2-selection--single {
            height: 38px !important;
            padding: 0.1rem 0.75rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            height: 38px !important;
            line-height: 38px !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            overflow: visible !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: -4px;
            right: 5px;
        }
    </style>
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
                            <h3 class="mb-0">Permohonan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('slp-domestik.permohonan.index') }}">SLP Domestik</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Permohonan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-10">
                                <form id="form" method="POST" action="{{ route('slp-domestik.permohonan.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="action" id="form_action" value="save">
                                    <input type="hidden" name="negeri_pangkalan_mula" id="negeri_pangkalan_mula" value="">
                                    <input type="hidden" name="negeri_pangkalan_akhir" id="negeri_pangkalan_akhir" value="">
                                    
                                    <!-- Navigation Tabs -->
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link active" id="maklumat-permohonan-tab" data-bs-toggle="tab" href="#maklumat-permohonan" role="tab" aria-controls="maklumat-permohonan" aria-selected="true">
                                                Maklumat Permohonan
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="maklumat-pemilik-tab" data-bs-toggle="tab" href="#maklumat-pemilik" role="tab" aria-controls="maklumat-pemilik" aria-selected="false">
                                                Maklumat Pemilik
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="maklumat-vesel-tab" data-bs-toggle="tab" href="#maklumat-vesel" role="tab" aria-controls="maklumat-vesel" aria-selected="false">
                                                Maklumat Vesel / Peralatan
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="maklumat-tekong-tab" data-bs-toggle="tab" href="#maklumat-tekong" role="tab" aria-controls="maklumat-tekong" aria-selected="false">
                                                Maklumat Tekong
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="senarai-kru-tab" data-bs-toggle="tab" href="#senarai-kru" role="tab" aria-controls="senarai-kru" aria-selected="false">
                                                Senarai Kru
                                            </a>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <a class="nav-link" id="perakuan-tab" data-bs-toggle="tab" href="#perakuan" role="tab" aria-controls="perakuan" aria-selected="false">
                                                Perakuan
                                            </a>
                                        </li>
                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="myTabContent">
                                        <!-- Maklumat Permohonan Tab -->
                                        <div class="tab-pane fade show active" id="maklumat-permohonan" role="tabpanel" aria-labelledby="maklumat-permohonan-tab">
                                            <div class="row">
                                                <!-- Left Column -->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="reason">
                                                            Tujuan Permohonan <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="reason" name="reason" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            <option value="Pendaftaran / Melesen" {{ old('reason') == 'Pendaftaran / Melesen' ? 'selected' : '' }}>1- Pendaftaran / Melesen</option>
                                                            <option value="Ganti Kulit" {{ old('reason') == 'Ganti Kulit' ? 'selected' : '' }}>2- Ganti Kulit</option>
                                                            <option value="Ubah Suai" {{ old('reason') == 'Ubah Suai' ? 'selected' : '' }}>3- Ubah Suai</option>
                                                            <option value="Penyelengaraan" {{ old('reason') == 'Penyelengaraan' ? 'selected' : '' }}>4- Penyelengaraan</option>
                                                            <option value="Pemasangan Kelengkapan Kapal" {{ old('reason') == 'Pemasangan Kelengkapan Kapal' ? 'selected' : '' }}>5- Pemasangan Kelengkapan Kapal</option>
                                                        </select>
                                                        @error('reason')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="vesel">
                                                            Vesel <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="vesel" name="vesel" required onchange="loadVesselData(this.value)">
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach ($vessels as $vessel)
                                                                <option value="{{ $vessel->id }}" {{ old('vesel') == $vessel->id ? 'selected' : '' }}>
                                                                    {{ $vessel->vessel_no }} - {{ $vessel->no_pendaftaran ?: 'N/A' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('vesel')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="daerah_pangkalan_mula">
                                                            Daerah Pangkalan Mula <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="daerah_pangkalan_mula" name="daerah_pangkalan_mula" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach($districtsWithJetties as $district)
                                                                <option value="{{ $district->id }}" {{ old('daerah_pangkalan_mula') == $district->id ? 'selected' : '' }}>
                                                                    {{ $district->state->name ?? '' }} - {{ $district->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('daerah_pangkalan_mula')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="pangkalan_mula">
                                                            Pangkalan Mula <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="pangkalan_mula" name="pangkalan_mula" required>
                                                            <option value="">- Sila Pilih Daerah Dahulu -</option>
                                                        </select>
                                                        @error('pangkalan_mula')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Right Column -->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="tarikh_dijangka_tiba">
                                                            Tarikh Dijangka Tiba <span class="required">*</span>
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="date" class="form-control" id="tarikh_dijangka_tiba" name="tarikh_dijangka_tiba" value="{{ old('tarikh_dijangka_tiba') }}" required>
                                                            <button class="btn btn-outline-secondary btn-calendar" type="button" id="calendar-btn-tarikh">
                                                                <i class="fas fa-calendar-alt"></i>
                                                            </button>
                                                        </div>
                                                        @error('tarikh_dijangka_tiba')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="nombor_siri_permit">
                                                            Nombor Siri Permit
                                                        </label>
                                                        <input type="text" class="form-control" id="nombor_siri_permit" name="nombor_siri_permit" value="{{ old('nombor_siri_permit') }}" readonly style="background-color: #f8f9fa;">
                                                        <small class="form-text text-muted">Nombor siri permit akan dijana secara automatik</small>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="daerah_pangkalan_akhir">
                                                            Daerah Pangkalan Akhir <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="daerah_pangkalan_akhir" name="daerah_pangkalan_akhir" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach($districtsWithJetties as $district)
                                                                <option value="{{ $district->id }}" {{ old('daerah_pangkalan_akhir') == $district->id ? 'selected' : '' }}>
                                                                    {{ $district->state->name ?? '' }} - {{ $district->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('daerah_pangkalan_akhir')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="pangkalan_akhir">
                                                            Pangkalan Akhir <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="pangkalan_akhir" name="pangkalan_akhir" required>
                                                            <option value="">- Sila Pilih Daerah Dahulu -</option>
                                                        </select>
                                                        @error('pangkalan_akhir')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Maklumat Pemilik Tab -->
                                        <div class="tab-pane fade" id="maklumat-pemilik" role="tabpanel" aria-labelledby="maklumat-pemilik-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="pemilik_vesel_syarikat">
                                                                    Pemilik Vesel / Syarikat
                                                                </label>
                                                                <input type="text" class="form-control" id="pemilik_vesel_syarikat" name="pemilik_vesel_syarikat" value="{{ old('pemilik_vesel_syarikat', auth()->user()->name) }}" readonly style="background-color: #f8f9fa;">
                                                                @error('pemilik_vesel_syarikat')
                                                                    <span class="text-danger" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="warganegara">
                                                                    Warganegara
                                                                </label>
                                                                <input type="text" class="form-control" id="warganegara" name="warganegara" value="{{ old('warganegara', 'MALAYSIA') }}" readonly style="background-color: #f8f9fa;">
                                                                @error('warganegara')
                                                                    <span class="text-danger" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Maklumat Vesel / Peralatan Tab -->
                                        <div class="tab-pane fade" id="maklumat-vesel" role="tabpanel" aria-labelledby="maklumat-vesel-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h5>Maklumat Vesel</h5>
                                                    <p class="text-muted">Maklumat vesel akan dipaparkan berdasarkan pilihan vesel anda.</p>

                                                    <div id="vessel-details-container">
                                                        <div class="alert alert-info" id="vessel-details-placeholder">Sila pilih vesel di tab "Maklumat Permohonan" untuk melihat butiran vesel.</div>
                                                        <div id="vessel-details-content" style="display: none;">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="vesel_origin_country" class="form-label">Negara Asal Vesel</label>
                                                                        <input type="text" class="form-control" id="vesel_origin_country" name="vesel_origin_country" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="vessel_body_type" class="form-label">Jenis Kulit Vesel</label>
                                                                        <input type="text" class="form-control" id="vessel_body_type" name="vessel_body_type" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="length" class="form-label">Panjang (m)</label>
                                                                        <input type="number" step="0.01" class="form-control" id="length" name="length" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="width" class="form-label">Lebar (m)</label>
                                                                        <input type="number" step="0.01" class="form-control" id="width" name="width" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="depth" class="form-label">Dalam (m)</label>
                                                                        <input type="number" step="0.01" class="form-control" id="depth" name="depth" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="grt" class="form-label">Muatan (grt)</label>
                                                                        <input type="number" step="0.01" class="form-control" id="grt" name="grt" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="mb-3">
                                                                        <label for="vesel_origin_base" class="form-label">Pangkalan Asal Vesel</label>
                                                                        <input type="text" class="form-control" id="vesel_origin_base" name="vesel_origin_base" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="engine_brand" class="form-label">Jenama</label>
                                                                        <input type="text" class="form-control" id="engine_brand" name="engine_brand" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="engine_model" class="form-label">Model</label>
                                                                        <input type="text" class="form-control" id="engine_model" name="engine_model" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="horsepower" class="form-label">Kuasa Kuda Enjin (kk)</label>
                                                                        <input type="number" step="0.01" class="form-control" id="horsepower" name="horsepower" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="engine_no" class="form-label">No Enjin</label>
                                                                        <input type="number" class="form-control" id="engine_no" name="engine_no" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label for="fish_storage" class="form-label">Bilangan Petak Ikan</label>
                                                                        <input type="number" class="form-control" id="fish_storage" name="fish_storage" value="" readonly style="background-color: #f8f9fa;">
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <h5 class="mt-4">Senarai Peralatan:</h5>
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered table-striped">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Bil</th>
                                                                            <th>Peralatan</th>
                                                                            <th>Bilangan Peralatan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="equipment-list-body">
                                                                        <tr>
                                                                            <td colspan="3" class="text-center">Tiada peralatan direkodkan.</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Maklumat Tekong Tab -->
                                        <div class="tab-pane fade" id="maklumat-tekong" role="tabpanel" aria-labelledby="maklumat-tekong-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <h5>Maklumat Tekong</h5>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_name">Nama Tekong <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_name" name="tekong_name" value="{{ old('tekong_name') }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_passport_ic">No. Kad Pengenalan / No. Passport<span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_passport_ic" name="tekong_passport_ic" value="{{ old('tekong_passport_ic') }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_nationality">Warganegara <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_nationality" name="tekong_nationality" value="{{ old('tekong_nationality') }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_address1">Alamat <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_address1" name="tekong_address1" value="{{ old('tekong_address1') }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_postcode">Poskod <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_postcode" name="tekong_postcode" value="{{ old('tekong_postcode') }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_city">Bandar <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_city" name="tekong_city" value="{{ old('tekong_city') }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_country">Negara</label>
                                                                <input type="text" class="form-control" id="tekong_country" name="tekong_country" value="Malaysia" readonly style="background-color: #f8f9fa;">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_state">Negeri <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="tekong_state" name="tekong_state" required>
                                                                    <option value="">- Sila Pilih -</option>
                                                                    @foreach($states as $state)
                                                                        <option value="{{ $state->id }}" {{ old('tekong_state') == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_district">Daerah <span class="text-danger">*</span></label>
                                                                <select class="form-select" id="tekong_district" name="tekong_district" required>
                                                                    <option value="">- Sila Pilih Negeri Dahulu -</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_document">Dokumen KP / Passport <span class="text-danger">*</span></label>
                                                                <input type="file" class="form-control" id="tekong_document" name="tekong_document" accept=".pdf,.jpg,.jpeg,.png" required>
                                                                <small class="form-text text-muted">Format yang diterima: PDF, JPG, JPEG, PNG (Maksimum: 10MB)</small>
                                                                @error('tekong_document')
                                                                    <span class="text-danger" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Senarai Kru Tab -->
                                        <div class="tab-pane fade" id="senarai-kru" role="tabpanel" aria-labelledby="senarai-kru-tab">
                                            <div class="row">
                                                <div class="col-md-12">                                                    
                                                    <!-- Bilangan Kru -->
                                                    <div class="row mb-4">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="bilangan_kru">Bilangan Kru:</label>
                                                                <input type="number" class="form-control" id="bilangan_kru" name="bilangan_kru" value="{{ old('bilangan_kru', 3) }}" readonly style="background-color: #f8f9fa;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Senarai Kru Table -->
                                                    <div class="mb-3">
                                                        <h6>Senarai Kru:</h6>
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th width="5%">Bil</th>
                                                                        <th width="15%">Nama Kru</th>
                                                                        <th width="12%">Warganegara</th>
                                                                        <th width="12%">Tarikh Lahir</th>
                                                                        <th width="10%">Jantina</th>
                                                                        <th width="20%">Nombor Kad Pengenalan / Nombor Pasport</th>
                                                                        <th width="10%">Jawatan</th>
                                                                        <th width="8%">Pilihan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="crew-table-body">
                                                                    <!-- Crew rows will be generated here -->
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Document Sokongan -->
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="kru_document">Dokumen Sokongan <span class="text-danger">*</span></label>
                                                                <input type="file" class="form-control" id="kru_document" name="kru_document" accept=".pdf,.jpg,.jpeg,.png" required>
                                                                <small class="form-text text-muted">Format yang diterima: PDF, JPG, JPEG, PNG (Maksimum: 10MB)</small>
                                                                @error('kru_document')
                                                                    <span class="text-danger" role="alert">
                                                                        <strong>{{ $message }}</strong>
                                                                    </span>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Perakuan Tab -->
                                        <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-4">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" id="perakuan_checkbox" name="perakuan" value="setuju" {{ old('perakuan') == 'setuju' ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="perakuan_checkbox">
                                                                <strong>Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.</strong>
                                                            </label>
                                                        </div>
                                                        
                                                        @error('perakuan')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="row mt-4 mb-4">
                                        <div class="col-12 text-center">
                                            <a href="{{ route('slp-domestik.permohonan.index') }}" class="btn btn-light me-3" style="border: 1px solid #dee2e6;">
                                                Kembali
                                            </a>
                                            <button type="button" class="btn btn-primary" onclick="submitForm('submit')">
                                                Hantar
                                            </button>
                                        </div>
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
    <script type="text/javascript">
        function submitForm(action) {
            // Set the action
            $('#form_action').val(action);
            
            // Validate form based on action
            var isValid = true;
            
            if (action === 'submit') {
                // Full validation for submit action
                var requiredFields = [
                    'reason',
                    'vesel',
                    'daerah_pangkalan_mula',
                    'pangkalan_mula',
                    'tarikh_dijangka_tiba',
                    'daerah_pangkalan_akhir',
                    'pangkalan_akhir'
                ];
                
                requiredFields.forEach(function(fieldName) {
                    var field = $('#' + fieldName);
                    if (!field.val()) {
                        field.addClass('is-invalid');
                        isValid = false;
                    } else {
                        field.removeClass('is-invalid');
                    }
                });
                
                // Check if perakuan is selected
                if (!$('input[name="perakuan"]:checked').val()) {
                    $('input[name="perakuan"]').closest('.mb-3').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('input[name="perakuan"]').closest('.mb-3').removeClass('is-invalid');
                }
                
                if (!isValid) {
                    alert('Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar permohonan.');
                    return;
                }
            } else {
                // No validation for save action - just clear any existing validation errors
                $('.is-invalid').removeClass('is-invalid');
            }
            
            // Show confirmation based on action
            var message = '';
            if (action === 'save') {
                message = 'Simpan maklumat permohonan?';
            } else if (action === 'submit') {
                message = 'Hantar permohonan? Permohonan akan dihantar untuk semakan.';
            }
            
            if (confirm(message)) {
                // Debug: Log form data before submission
                console.log('Form data being submitted:');
                var formData = new FormData(document.getElementById('form'));
                for (var pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }
                
                // Submit form - use vanilla JS for compatibility
                document.getElementById('form').submit();
            }
        }
        
        // Simple function to load vessel data - called from onchange
        function loadVesselData(vesselId) {
            console.log('Loading vessel:', vesselId);
            
            if (!vesselId) {
                document.getElementById('vessel-details-placeholder').style.display = 'block';
                document.getElementById('vessel-details-content').style.display = 'none';
                return;
            }
            
            // Call API
            fetch('/slp-domestik/get-vessel-details/' + vesselId)
                .then(response => response.json())
                .then(data => {
                    console.log('Data received:', data);
                    
                    if (data.success) {
                        // Show content, hide placeholder
                        document.getElementById('vessel-details-placeholder').style.display = 'none';
                        document.getElementById('vessel-details-content').style.display = 'block';
                        
                        // Fill in the fields
                        document.getElementById('vesel_origin_country').value = data.vessel.vesel_origin_country || '';
                        document.getElementById('vessel_body_type').value = data.vessel.vessel_body_type || '';
                        document.getElementById('length').value = data.vessel.length || '';
                        document.getElementById('width').value = data.vessel.width || '';
                        document.getElementById('depth').value = data.vessel.depth || '';
                        document.getElementById('grt').value = data.vessel.grt || '';
                        document.getElementById('vesel_origin_base').value = data.vessel.vesel_origin_base || '';
                        document.getElementById('engine_brand').value = data.vessel.jenama_enjin || '';
                        document.getElementById('engine_model').value = data.vessel.model_enjin || '';
                        document.getElementById('horsepower').value = data.vessel.kuasa_kuda_enjin || '';
                        document.getElementById('engine_no').value = data.vessel.nombor_enjin || '';
                        document.getElementById('fish_storage').value = data.vessel.bilangan_petak_ikan || '';
                        
                        // Fill equipment table
                        var tbody = document.getElementById('equipment-list-body');
                        tbody.innerHTML = '';
                        if (data.equipment && data.equipment.length > 0) {
                            data.equipment.forEach((item, index) => {
                                tbody.innerHTML += '<tr><td>' + (index + 1) + '</td><td>' + item.name + '</td><td>' + item.quantity + '</td></tr>';
                            });
                        } else {
                            tbody.innerHTML = '<tr><td colspan="3" class="text-center">Tiada peralatan direkodkan.</td></tr>';
                        }
                        
                        console.log('Vessel details loaded successfully!');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Ralat berlaku semasa memuatkan maklumat vesel.');
                });
        }
        
        // Auto-load on page load if vessel already selected
        window.addEventListener('DOMContentLoaded', function() {
            var selectedVessel = document.getElementById('vesel').value;
            if (selectedVessel) {
                loadVesselData(selectedVessel);
            }
            
            // Initialize crew table
            updateCrewTable();
        });

        // Real crew data from database
        var crewData = @json($crewData ?? []);

        // Function to update crew table and count selected crew
        function updateCrewTable() {
            var tbody = document.getElementById('crew-table-body');
            tbody.innerHTML = '';

            for (var i = 0; i < crewData.length; i++) {
                var crew = crewData[i];
                
                var row = '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_name[]" value="' + crew.name + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_nationality[]" value="' + crew.nationality + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_birthdate[]" value="' + crew.birthdate + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_gender[]" value="' + crew.gender + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_id[]" value="' + crew.ic + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td><input type="text" class="form-control form-control-sm" name="crew_position[]" value="' + crew.position + '" readonly style="background-color: #f8f9fa;"></td>' +
                    '<td class="text-center"><input type="checkbox" class="form-check-input crew-checkbox" name="crew_selected[]" value="' + i + '" ' + (crew.selected ? 'checked' : '') + ' onchange="updateCrewCount()"></td>' +
                    '</tr>';
                
                tbody.innerHTML += row;
            }
            
            // Update crew count
            updateCrewCount();
        }

        // Function to count selected crew members
        function updateCrewCount() {
            var checkboxes = document.querySelectorAll('.crew-checkbox:checked');
            var count = checkboxes.length;
            document.getElementById('bilangan_kru').value = count;
        }
        
        // Calendar button
        document.addEventListener('DOMContentLoaded', function() {
            var calendarBtn = document.getElementById('calendar-btn-tarikh');
            if (calendarBtn) {
                calendarBtn.addEventListener('click', function() {
                    var dateInput = document.getElementById('tarikh_dijangka_tiba');
                    if (dateInput.showPicker) {
                        dateInput.showPicker();
                    } else {
                        dateInput.focus();
                        dateInput.click();
                    }
                });
            }
            
            // Add crew button
            var addCrewBtn = document.getElementById('add-crew-member');
            if (addCrewBtn) {
                var crewCount = 0;
                addCrewBtn.addEventListener('click', function() {
                    crewCount++;
                    var crewList = document.getElementById('crew-list');
                    var html = '<div class="row mb-3" id="crew-' + crewCount + '">' +
                        '<div class="col-md-4"><input type="text" class="form-control" name="crew_name[]" placeholder="Nama Kru"></div>' +
                        '<div class="col-md-3"><input type="text" class="form-control" name="crew_ic[]" placeholder="No. IC"></div>' +
                        '<div class="col-md-3"><input type="text" class="form-control" name="crew_position[]" placeholder="Jawatan"></div>' +
                        '<div class="col-md-2"><button type="button" class="btn btn-outline-danger btn-sm" onclick="removeCrew(' + crewCount + ')"><i class="fas fa-trash"></i></button></div>' +
                        '</div>';
                    crewList.insertAdjacentHTML('beforeend', html);
                });
            }
        });
        
        function removeCrew(id) {
            if (typeof $ !== 'undefined') {
                $('#crew-' + id).remove();
            } else {
                document.getElementById('crew-' + id).remove();
            }
        }

        // Dynamic district loading based on selected state
        document.addEventListener('DOMContentLoaded', function() {
            const tekongStateSelect = document.getElementById('tekong_state');
            const tekongDistrictSelect = document.getElementById('tekong_district');
            const oldDistrict = '{{ old("tekong_district") }}';

            if (tekongStateSelect) {
                // Using jQuery for Select2 compatibility
                $('#tekong_state').on('change', function() {
                    const stateId = $(this).val();
                    
                    console.log('State selected:', stateId); // Debug log
                    
                    // Clear district dropdown
                    tekongDistrictSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                    
                    if (stateId) {
                        // Fetch districts from API
                        const url = '{{ route("helper.getDistricts") }}?state_id=' + stateId;
                        console.log('Fetching districts from:', url); // Debug log
                        
                        fetch(url)
                            .then(response => {
                                console.log('Response status:', response.status); // Debug log
                                return response.json();
                            })
                            .then(data => {
                                console.log('Districts received:', data); // Debug log
                                
                                if (Object.keys(data).length === 0) {
                                    console.warn('No districts found for state:', stateId);
                                    tekongDistrictSelect.innerHTML = '<option value="">- Tiada daerah dijumpai -</option>';
                                    return;
                                }
                                
                                // Populate district dropdown
                                for (const [id, name] of Object.entries(data)) {
                                    const option = document.createElement('option');
                                    option.value = id;
                                    option.textContent = name;
                                    tekongDistrictSelect.appendChild(option);
                                }
                            })
                            .catch(error => {
                                console.error('Error loading districts:', error);
                                tekongDistrictSelect.innerHTML = '<option value="">- Error loading districts -</option>';
                            });
                    }
                });

                // Load districts if there's an old state value (validation error scenario)
                const oldState = '{{ old("tekong_state") }}';
                if (oldState) {
                    console.log('Loading old state districts:', oldState); // Debug log
                    fetch('{{ route("helper.getDistricts") }}?state_id=' + oldState)
                        .then(response => response.json())
                        .then(data => {
                            console.log('Old state districts received:', data); // Debug log
                            tekongDistrictSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                            for (const [id, name] of Object.entries(data)) {
                                const option = document.createElement('option');
                                option.value = id;
                                option.textContent = name;
                                if (id == oldDistrict) {
                                    option.selected = true;
                                }
                                tekongDistrictSelect.appendChild(option);
                            }
                        })
                        .catch(error => console.error('Error loading old districts:', error));
                }
            }

            // Dynamic pangkalan loading - MULA (Daerah → Pangkalan)
            const daerahMulaSelect = document.getElementById('daerah_pangkalan_mula');
            const pangkalanMulaSelect = document.getElementById('pangkalan_mula');

            if (daerahMulaSelect && pangkalanMulaSelect) {
                console.log('Pangkalan Mula dropdowns initialized');
                
                // Load jetties when district changes
                $('#daerah_pangkalan_mula').on('change', function() {
                    const districtId = $(this).val();
                    console.log('Daerah Mula selected:', districtId);
                    
                    // Get the state ID from the selected option's data-state-id or from option text
                    const selectedOption = this.options[this.selectedIndex];
                    const optionText = selectedOption ? selectedOption.textContent : '';
                    
                    // Extract state from the option text which is in format "STATE - DISTRICT"
                    // We need to get the state ID by matching the state name
                    if (districtId && optionText.includes(' - ')) {
                        const stateName = optionText.split(' - ')[0].trim();
                        // Find the state ID from the districts data
                        @json($districtsWithJetties).forEach(function(district) {
                            if (district.id == districtId && district.state) {
                                document.getElementById('negeri_pangkalan_mula').value = district.state.id;
                                console.log('Set negeri_pangkalan_mula to:', district.state.id);
                            }
                        });
                    }
                    
                    pangkalanMulaSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                    
                    if (districtId) {
                        const url = '{{ route("helper.getJetties") }}?district_id=' + districtId;
                        console.log('Fetching jetties from:', url);
                        
                        fetch(url)
                            .then(response => {
                                console.log('Jetties response status:', response.status);
                                return response.json();
                            })
                            .then(data => {
                                console.log('Jetties received (mula):', data);
                                
                                if (Object.keys(data).length === 0) {
                                    console.warn('No jetties found for district:', districtId);
                                    pangkalanMulaSelect.innerHTML = '<option value="">- Tiada pangkalan dijumpai -</option>';
                                    return;
                                }
                                
                                for (const [id, name] of Object.entries(data)) {
                                    const option = document.createElement('option');
                                    option.value = id;
                                    option.textContent = name;
                                    pangkalanMulaSelect.appendChild(option);
                                }
                            })
                            .catch(error => {
                                console.error('Error loading jetties (mula):', error);
                                pangkalanMulaSelect.innerHTML = '<option value="">- Error loading jetties -</option>';
                            });
                    }
                });
            }

            // Dynamic pangkalan loading - AKHIR (Daerah → Pangkalan)
            const daerahAkhirSelect = document.getElementById('daerah_pangkalan_akhir');
            const pangkalanAkhirSelect = document.getElementById('pangkalan_akhir');

            if (daerahAkhirSelect && pangkalanAkhirSelect) {
                console.log('Pangkalan Akhir dropdowns initialized');
                
                // Load jetties when district changes
                $('#daerah_pangkalan_akhir').on('change', function() {
                    const districtId = $(this).val();
                    console.log('Daerah Akhir selected:', districtId);
                    
                    // Get the state ID from the selected option's data-state-id or from option text
                    const selectedOption = this.options[this.selectedIndex];
                    const optionText = selectedOption ? selectedOption.textContent : '';
                    
                    // Extract state from the option text which is in format "STATE - DISTRICT"
                    // We need to get the state ID by matching the state name
                    if (districtId && optionText.includes(' - ')) {
                        const stateName = optionText.split(' - ')[0].trim();
                        // Find the state ID from the districts data
                        @json($districtsWithJetties).forEach(function(district) {
                            if (district.id == districtId && district.state) {
                                document.getElementById('negeri_pangkalan_akhir').value = district.state.id;
                                console.log('Set negeri_pangkalan_akhir to:', district.state.id);
                            }
                        });
                    }
                    
                    pangkalanAkhirSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                    
                    if (districtId) {
                        const url = '{{ route("helper.getJetties") }}?district_id=' + districtId;
                        console.log('Fetching jetties from:', url);
                        
                        fetch(url)
                            .then(response => {
                                console.log('Jetties response status:', response.status);
                                return response.json();
                            })
                            .then(data => {
                                console.log('Jetties received (akhir):', data);
                                
                                if (Object.keys(data).length === 0) {
                                    console.warn('No jetties found for district:', districtId);
                                    pangkalanAkhirSelect.innerHTML = '<option value="">- Tiada pangkalan dijumpai -</option>';
                                    return;
                                }
                                
                                for (const [id, name] of Object.entries(data)) {
                                    const option = document.createElement('option');
                                    option.value = id;
                                    option.textContent = name;
                                    pangkalanAkhirSelect.appendChild(option);
                                }
                            })
                            .catch(error => {
                                console.error('Error loading jetties (akhir):', error);
                                pangkalanAkhirSelect.innerHTML = '<option value="">- Error loading jetties -</option>';
                            });
                    }
                });
            }
        });
    </script>
@endpush