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
                            <h3 class="mb-0">Kemaskini Permohonan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('slp-luar-negara.permohonan.index') }}">SLP Luar Negara</a></li>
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
                                <form id="form" method="POST" action="{{ route('slp-luar-negara.permohonan.update', $application->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" id="form_action" value="save">
                                    
                                    <!-- Error Display -->
                                    @if ($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                                            <h5 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Ralat!</h5>
                                            <ul class="mb-0">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('error'))
                                        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                                            {{ session('error') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    @if (session('success'))
                                        <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif
                                    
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
                                            <a class="nav-link" id="maklumat-dokumen-tab" data-bs-toggle="tab" href="#maklumat-dokumen" role="tab" aria-controls="maklumat-dokumen" aria-selected="false">
                                                Maklumat Dokumen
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
                                            <!-- First Row: No Vesel and Tujuan Permohonan -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="vesel">
                                                            No Vesel <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="vesel" name="vesel" required onchange="loadVesselData(this.value)">
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach ($vessels as $vessel)
                                                                <option value="{{ $vessel->id }}" {{ old('vesel', $application->vessel_id) == $vessel->id ? 'selected' : '' }}>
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
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="reason">
                                                            Tujuan Permohonan <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="reason" name="reason" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            <option value="Pendaftaran / Melesen" {{ old('reason', $application->application_type) == 'Pendaftaran / Melesen' ? 'selected' : '' }}>1- Pendaftaran / Melesen</option>
                                                            <option value="Ubah Suai" {{ old('reason', $application->application_type) == 'Ubah Suai' ? 'selected' : '' }}>2- Ubah Suai</option>
                                                            <option value="Penyelengaraan" {{ old('reason', $application->application_type) == 'Penyelengaraan' ? 'selected' : '' }}>3- Penyelengaraan</option>
                                                        </select>
                                                        @error('reason')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Second Row: Tarikh Dijangka Tiba (Half Width) -->
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="tarikh_dijangka_tiba">
                                                            Tarikh Dijangka Tiba <span class="required">*</span>
                                                        </label>
                                                        <div class="input-group">
                                                            <input type="date" class="form-control" id="tarikh_dijangka_tiba" name="tarikh_dijangka_tiba" value="{{ old('tarikh_dijangka_tiba', optional($application->tarikh_dijangka_tiba)->format('Y-m-d')) }}" required>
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
                                                </div>
                                            </div>

                                            <!-- Horizontal Divider -->
                                            <hr style="border-top: 2px solid #dee2e6; margin: 25px 0;">

                                            <!-- Third Section: Remaining 5 Fields with Vertical Divider -->
                                            <div class="row">
                                                <!-- Left Column -->
                                                <div class="col-md-6" style="border-right: 2px solid #dee2e6; padding-right: 20px;">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="negeri_pangkalan_mula">
                                                            Negara Pangkalan Mula <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="negeri_pangkalan_mula" name="negeri_pangkalan_mula" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach($countries as $country)
                                                                <option value="{{ $country->id }}" {{ old('negeri_pangkalan_mula', $application->negeri_pangkalan_mula) == $country->id ? 'selected' : '' }}>
                                                                    {{ $country->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('negeri_pangkalan_mula')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="pangkalan_mula">
                                                            Pangkalan Mula <span class="required">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" id="pangkalan_mula" name="pangkalan_mula" value="{{ old('pangkalan_mula', $application->pangkalan_mula) }}" required>
                                                        @error('pangkalan_mula')
                                                            <span class="text-danger" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Right Column -->
                                                <div class="col-md-6" style="padding-left: 20px;">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="negeri_pangkalan_akhir_display">
                                                            Negara Pangkalan Akhir
                                                        </label>
                                                        <input type="text" class="form-control" id="negeri_pangkalan_akhir_display" value="MALAYSIA" readonly style="background-color: #f8f9fa;">
                                                        @php
                                                            $malaysiaId = $countries->where('name', 'Malaysia')->first()->id ?? '';
                                                        @endphp
                                                        <input type="hidden" id="negeri_pangkalan_akhir" name="negeri_pangkalan_akhir" value="{{ old('negeri_pangkalan_akhir', $application->negeri_pangkalan_akhir ?? $malaysiaId) }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label" for="daerah_pangkalan_akhir">
                                                            Daerah Pangkalan Akhir <span class="required">*</span>
                                                        </label>
                                                        <select class="form-select" id="daerah_pangkalan_akhir" name="daerah_pangkalan_akhir" required>
                                                            <option value="">- Sila Pilih -</option>
                                                            @foreach($districtsWithJetties as $district)
                                                                <option value="{{ $district->id }}" {{ old('daerah_pangkalan_akhir', $application->daerah_pangkalan_akhir) == $district->id ? 'selected' : '' }}>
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
                                                                <input type="text" class="form-control" id="tekong_name" name="tekong_name" value="{{ old('tekong_name', $application->tekong_name) }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_passport_ic">No. Kad Pengenalan / No. Passport<span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_passport_ic" name="tekong_passport_ic" value="{{ old('tekong_passport_ic', $application->tekong_passport_ic) }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_nationality">Warganegara <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_nationality" name="tekong_nationality" value="{{ old('tekong_nationality', $application->tekong_nationality) }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_address1">Alamat <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_address1" name="tekong_address1" value="{{ old('tekong_address1', $application->tekong_address1) }}" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_postcode">Poskod <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_postcode" name="tekong_postcode" value="{{ old('tekong_postcode', $application->tekong_postcode) }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label" for="tekong_city">Bandar <span class="text-danger">*</span></label>
                                                                <input type="text" class="form-control" id="tekong_city" name="tekong_city" value="{{ old('tekong_city', $application->tekong_city) }}" required>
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
                                                                        <option value="{{ $state->id }}" {{ old('tekong_state', $application->tekong_state) == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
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
                                                                <label class="form-label" for="tekong_document">Dokumen KP / Passport</label>
                                                                @if($application->tekong_document_path)
                                                                    <div class="mb-2">
                                                                        <a href="{{ asset('storage/' . $application->tekong_document_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                            <i class="fas fa-file"></i> Lihat Dokumen Sedia Ada
                                                                        </a>
                                                                    </div>
                                                                @endif
                                                                <input type="file" class="form-control" id="tekong_document" name="tekong_document" accept=".pdf,.jpg,.jpeg,.png">
                                                                <small class="form-text text-muted">Format yang diterima: PDF, JPG, JPEG, PNG (Maksimum: 10MB)
                                                                    @if($application->tekong_document_path)
                                                                        <br>*Kosongkan jika tidak mahu menukar dokumen
                                                                    @endif
                                                                </small>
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
                                                                <label class="form-label" for="kru_document">Dokumen Sokongan</label>
                                                                @if($application->kru_document_path)
                                                                    <div class="mb-2">
                                                                        <a href="{{ asset('storage/' . $application->kru_document_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                            <i class="fas fa-file"></i> Lihat Dokumen Sedia Ada
                                                                        </a>
                                                                    </div>
                                                                @endif
                                                                <input type="file" class="form-control" id="kru_document" name="kru_document" accept=".pdf,.jpg,.jpeg,.png">
                                                                <small class="form-text text-muted">Format yang diterima: PDF, JPG, JPEG, PNG (Maksimum: 10MB)
                                                                    @if($application->kru_document_path)
                                                                        <br>*Kosongkan jika tidak mahu menukar dokumen
                                                                    @endif
                                                                </small>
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

                                        <!-- Maklumat Dokumen Tab -->
                                        <div class="tab-pane fade" id="maklumat-dokumen" role="tabpanel" aria-labelledby="maklumat-dokumen-tab">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                                        <h5 class="mb-0">Senarai Dokumen:</h5>
                                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDocumentModal">
                                                            <i class="fas fa-plus"></i> Tambah
                                                        </button>
                                                    </div>

                                                    <div class="table-responsive">
                                                        <table class="table table-bordered" id="documentsTable">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width: 5%;">Bil</th>
                                                                    <th style="width: 50%;">Dokumen</th>
                                                                    <th style="width: 30%;">Keterangan</th>
                                                                    <th style="width: 15%;">Tindakan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="documentsTableBody">
                                                                <tr id="emptyRow">
                                                                    <td colspan="4" class="text-center">- Tiada -</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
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
                                            <a href="{{ route('slp-luar-negara.permohonan.index') }}" class="btn btn-light me-3" style="border: 1px solid #dee2e6;">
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

    <!-- Add Document Modal -->
    <div class="modal fade" id="addDocumentModal" tabindex="-1" aria-labelledby="addDocumentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #3498db; color: white;">
                    <h5 class="modal-title" id="addDocumentModalLabel">Permohonan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="documentForm">
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Surat Pengesahan Vesel Bebas Dari Aktiviti IUU Fishing (dari pihak berkuasa negara asal vesel)</label>
                                    <input type="file" class="form-control" id="doc_iuu_fishing" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_iuu_fishing_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Port Clearance Pelabuhan Sebelumnya</label>
                                    <input type="file" class="form-control" id="doc_port_clearance" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_port_clearance_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Pas Pelaut / Pasport Bagi Setiap Kru Yang Akan Berada Diatas Vesel Semasa Vesel Belayar</label>
                                    <input type="file" class="form-control" id="doc_passport" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_passport_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Dokumen Tambahan</label>
                                    <input type="file" class="form-control" id="doc_additional" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_additional_name"></small>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Sijil Kelulusan Permit Peralatan Menangkap Ikan Laut Dalam / Tuna</label>
                                    <input type="file" class="form-control" id="doc_permit_sijil" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_permit_sijil_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Senarai Kru</label>
                                    <input type="file" class="form-control" id="doc_crew_list" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_crew_list_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Semakan Dokumen Vesel Adalah Lebih Daripada 70 GRT/GT</label>
                                    <input type="file" class="form-control" id="doc_grt_check" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted" id="doc_grt_check_name"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Keterangan bagi Dokumen Tambahan</label>
                                    <textarea class="form-control" id="doc_additional_remarks" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button>
                    <button type="button" class="btn btn-primary" onclick="saveDocuments()">Simpan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="text/javascript">
        // Global variables for document management
        let documentsList = [];
        
        // Load existing documents from database
        @if(isset($documents) && $documents->count() > 0)
            @foreach($documents as $doc)
                documentsList.push({
                    key: '{{ $doc->document_type }}',
                    fileName: '{{ $doc->file_name }}',
                    label: '{{ $doc->document_label }}',
                    keterangan: '{{ $doc->keterangan }}',
                    filePath: '{{ $doc->file_path }}',
                    existingId: '{{ $doc->id }}',
                    file: null // Existing files don't have File object
                });
            @endforeach
            
            // Update table on load
            document.addEventListener('DOMContentLoaded', function() {
                updateDocumentsTable();
            });
        @endif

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
                    'negeri_pangkalan_mula',
                    'pangkalan_mula',
                    'tarikh_dijangka_tiba',
                    'daerah_pangkalan_akhir',
                    'pangkalan_akhir',
                    'tekong_name',
                    'tekong_passport_ic',
                    'tekong_nationality',
                    'tekong_address1',
                    'tekong_postcode',
                    'tekong_city',
                    'tekong_state',
                    'tekong_district'
                ];
                
                var missingFields = [];
                requiredFields.forEach(function(fieldName) {
                    var field = $('#' + fieldName);
                    if (!field.val()) {
                        field.addClass('is-invalid');
                        isValid = false;
                        missingFields.push(fieldName);
                        console.log('Missing field: ' + fieldName); // Debug log
                    } else {
                        field.removeClass('is-invalid');
                    }
                });
                
                // File uploads are optional - no validation needed
                
                // Check if perakuan is selected
                if (!$('input[name="perakuan"]:checked').val()) {
                    $('input[name="perakuan"]').closest('.mb-3').addClass('is-invalid');
                    isValid = false;
                    missingFields.push('perakuan');
                } else {
                    $('input[name="perakuan"]').closest('.mb-3').removeClass('is-invalid');
                }
                
                if (!isValid) {
                    console.log('Missing fields:', missingFields);
                    alert('Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar permohonan.\n\nMedan yang belum lengkap: ' + missingFields.join(', '));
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
                // Append document files to form before submission
                const form = document.getElementById('form');
                
                // Remove any existing hidden document inputs
                form.querySelectorAll('input[data-doc-file]').forEach(el => el.remove());
                
                // Add each document from documentsList to the form
                documentsList.forEach(function(doc) {
                    if (doc.file) {
                        const fileInput = document.createElement('input');
                        fileInput.type = 'file';
                        fileInput.name = doc.key;
                        fileInput.style.display = 'none';
                        fileInput.setAttribute('data-doc-file', 'true');
                        
                        // Create a DataTransfer to set the file
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(doc.file);
                        fileInput.files = dataTransfer.files;
                        
                        form.appendChild(fileInput);
                    }
                    
                    // Add remarks for additional document
                    if (doc.key === 'doc_additional' && doc.remarks) {
                        const remarksInput = document.createElement('input');
                        remarksInput.type = 'hidden';
                        remarksInput.name = 'doc_additional_remarks';
                        remarksInput.value = doc.remarks;
                        remarksInput.setAttribute('data-doc-file', 'true');
                        form.appendChild(remarksInput);
                    }
                });
                
                // Debug: Log form data before submission
                console.log('Form data being submitted:');
                var formData = new FormData(form);
                for (var pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }
                
                // Submit form - use vanilla JS for compatibility
                form.submit();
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
            fetch('/slp-luar-negara/get-vessel-details/' + vesselId)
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
                        
                        // Load crew data for this vessel
                        if (data.crew) {
                            // Preserve previously selected crew when reloading
                            const previouslySelected = crewData.filter(c => c.selected).map(c => c.ic);
                            
                            crewData = data.crew.map(crew => {
                                if (previouslySelected.includes(crew.ic)) {
                                    crew.selected = true;
                                }
                                return crew;
                            });
                            
                            updateCrewTable();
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

                // Load districts on page load if tekong_state has value
                const initialState = '{{ old("tekong_state", $application->tekong_state ?? "") }}';
                const initialDistrict = '{{ old("tekong_district", $application->tekong_district ?? "") }}';
                
                if (initialState) {
                    console.log('Loading initial state districts:', initialState);
                    fetch('{{ route("helper.getDistricts") }}?state_id=' + initialState)
                        .then(response => response.json())
                        .then(data => {
                            console.log('Initial state districts received:', data);
                            tekongDistrictSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                            for (const [id, name] of Object.entries(data)) {
                                const option = document.createElement('option');
                                option.value = id;
                                option.textContent = name;
                                if (id == initialDistrict) {
                                    option.selected = true;
                                }
                                tekongDistrictSelect.appendChild(option);
                            }
                        })
                        .catch(error => console.error('Error loading initial districts:', error));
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
                
                // Load jetties on page load if daerah has value
                const initialDaerahAkhir = '{{ old("daerah_pangkalan_akhir", $application->daerah_pangkalan_akhir ?? "") }}';
                const initialPangkalanAkhir = '{{ old("pangkalan_akhir", $application->pangkalan_akhir ?? "") }}';
                
                if (initialDaerahAkhir) {
                    console.log('Loading initial jetties for daerah akhir:', initialDaerahAkhir);
                    fetch('{{ route("helper.getJetties") }}?district_id=' + initialDaerahAkhir)
                        .then(response => response.json())
                        .then(data => {
                            console.log('Initial jetties received (akhir):', data);
                            pangkalanAkhirSelect.innerHTML = '<option value="">- Sila Pilih -</option>';
                            for (const [id, name] of Object.entries(data)) {
                                const option = document.createElement('option');
                                option.value = id;
                                option.textContent = name;
                                if (id == initialPangkalanAkhir) {
                                    option.selected = true;
                                }
                                pangkalanAkhirSelect.appendChild(option);
                            }
                        })
                        .catch(error => console.error('Error loading initial jetties (akhir):', error));
                }
            }

            // Document Management - Load existing documents when modal opens
            $('#addDocumentModal').on('show.bs.modal', function() {
                // Display existing file names
                documentsList.forEach(function(doc) {
                    const docKey = doc.key;
                    const fileNameElement = document.getElementById(docKey + '_name');
                    if (fileNameElement && doc.file) {
                        fileNameElement.textContent = 'File: ' + doc.file.name;
                        fileNameElement.style.color = '#28a745';
                    }
                });
            });

            // Update file name display when file is selected
            document.querySelectorAll('#documentForm input[type="file"]').forEach(function(input) {
                input.addEventListener('change', function() {
                    const fileNameElement = document.getElementById(this.id + '_name');
                    if (this.files.length > 0) {
                        fileNameElement.textContent = 'File: ' + this.files[0].name;
                        fileNameElement.style.color = '#28a745';
                    } else {
                        fileNameElement.textContent = '';
                    }
                });
            });
        });

        function saveDocuments() {
            const documentFields = [
                { id: 'doc_iuu_fishing', label: 'Surat Pengesahan Vesel Bebas Dari Aktiviti IUU Fishing' },
                { id: 'doc_port_clearance', label: 'Port Clearance Pelabuhan Sebelumnya' },
                { id: 'doc_passport', label: 'Pas Pelaut / Pasport Bagi Setiap Kru' },
                { id: 'doc_additional', label: 'Dokumen Tambahan' },
                { id: 'doc_permit_sijil', label: 'Sijil Kelulusan Permit Peralatan Menangkap Ikan' },
                { id: 'doc_crew_list', label: 'Senarai Kru' },
                { id: 'doc_grt_check', label: 'Semakan Dokumen Vesel Lebih Daripada 70 GRT/GT' }
            ];

            let hasNewDocs = false;

            documentFields.forEach(function(field) {
                const fileInput = document.getElementById(field.id);
                const file = fileInput.files[0];
                
                if (file) {
                    // Check if this document already exists
                    const existingIndex = documentsList.findIndex(doc => doc.key === field.id);
                    
                    if (existingIndex !== -1) {
                        // Update existing document
                        documentsList[existingIndex].file = file;
                        documentsList[existingIndex].fileName = file.name;
                    } else {
                        // Add new document
                        documentsList.push({
                            key: field.id,
                            fileName: file.name,
                            label: field.label,
                            file: file
                        });
                    }
                    hasNewDocs = true;
                }
            });

            // Get additional document remarks
            const additionalRemarks = document.getElementById('doc_additional_remarks').value;
            if (additionalRemarks) {
                const additionalDocIndex = documentsList.findIndex(doc => doc.key === 'doc_additional');
                if (additionalDocIndex !== -1) {
                    documentsList[additionalDocIndex].remarks = additionalRemarks;
                }
            }

            if (hasNewDocs || documentsList.length > 0) {
                updateDocumentsTable();
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('addDocumentModal'));
                modal.hide();
            } else {
                alert('Sila pilih sekurang-kurangnya satu dokumen.');
            }
        }

        function updateDocumentsTable() {
            const tbody = document.getElementById('documentsTableBody');
            tbody.innerHTML = '';

            if (documentsList.length === 0) {
                tbody.innerHTML = '<tr id="emptyRow"><td colspan="4" class="text-center">- Tiada -</td></tr>';
                return;
            }

            documentsList.forEach(function(doc, index) {
                const row = document.createElement('tr');
                const keterangan = doc.keterangan || doc.label || '';
                const remarksDisplay = doc.remarks ? '<br><small class="text-muted">Keterangan: ' + doc.remarks + '</small>' : '';
                
                // For existing documents, show Lihat button
                const actionButtons = doc.existingId 
                    ? `<a href="/storage/${doc.filePath}" target="_blank" class="btn btn-sm btn-outline-primary me-1" title="Lihat">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-warning me-1" onclick="changeDocument('${doc.key}')" title="Tukar">
                            <i class="fas fa-exchange-alt"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteDocument('${doc.key}')" title="Padam">
                            <i class="fas fa-trash"></i>
                        </button>`
                    : `<button type="button" class="btn btn-sm btn-warning me-1" onclick="changeDocument('${doc.key}')" title="Tukar">
                            <i class="fas fa-exchange-alt"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteDocument('${doc.key}')" title="Padam">
                            <i class="fas fa-trash"></i>
                        </button>`;
                
                row.innerHTML = `
                    <td class="text-center">${index + 1}</td>
                    <td>${doc.fileName}</td>
                    <td>${keterangan}${remarksDisplay}</td>
                    <td class="text-center">${actionButtons}</td>
                `;
                tbody.appendChild(row);
            });
        }

        function changeDocument(docKey) {
            // Open modal and focus on the specific file input
            const modal = new bootstrap.Modal(document.getElementById('addDocumentModal'));
            modal.show();
            
            // Scroll to the file input after modal is shown
            setTimeout(function() {
                const fileInput = document.getElementById(docKey);
                if (fileInput) {
                    fileInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    fileInput.focus();
                }
            }, 500);
        }

        function deleteDocument(docKey) {
            if (confirm('Adakah anda pasti ingin memadam dokumen ini?')) {
                documentsList = documentsList.filter(doc => doc.key !== docKey);
                
                // Clear the file input
                const fileInput = document.getElementById(docKey);
                if (fileInput) {
                    fileInput.value = '';
                    const fileNameElement = document.getElementById(docKey + '_name');
                    if (fileNameElement) {
                        fileNameElement.textContent = '';
                    }
                }
                
                updateDocumentsTable();
            }
        }
    </script>
@endpush