@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <style>
        .nav-link.disabled {
            color: #6c757d !important;
            pointer-events: none;
            cursor: not-allowed;
            opacity: 0.5;
        }
        .form-section {
            min-height: 400px;
        }
        .btn {
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 20px;
            display: flex;
            align-items: cente  r;
            gap: 6px;
            border: none;
            transition: all 0.2s ease-in-out;
        }

        /* Kembali Button */
        .btn-kembali {
            background-color: #1E293B;
            color: #fff;
        }
        .btn-kembali:hover {
            background-color: #0f172a;
        }

        /* Simpan Button */
        .btn-simpan {
            background-color: #007BFF;
            color: #fff;
        }
        .btn-simpan:hover {
            background-color: #006ae0;
        }

        /* Hantar Button */
        .btn-hantar {
            background-color: #007B5F;
            color: #fff;
        }
        .btn-hantar:hover {
            background-color: #00664d;
        }

        /* Icon spacing */
        .btn i {
            font-size: 0.9rem;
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
                        <h3 class="mb-0">Permohonan Perolehan Vesel SKL (Bina Baru Dalam Negara)</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="{{ url('/permohonanperolehanveselskl/permohonan') }}">Permohonan Perolehan Vesel SKL</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Permohonan</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                      <!-- Card with Blue Header -->
                      <div class="card mb-10">
                        <!-- Blue Header -->
                        <div class="card-header text-white" style="background-color: #3b2287 !important;">
                            <h5 class="mb-0 text-white">Permohonan</h5>
                        </div>
                        
                        <!-- Tab content -->
                        <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                            <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                
                                <!-- Tab Navigation -->
                                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="maklumat-pemohon-tab" data-bs-toggle="tab" href="#maklumat-pemohon" role="tab"
                                        aria-controls="maklumat-pemohon" aria-selected="true">Maklumat Pemohon</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="maklumat-permohonan-tab" data-bs-toggle="tab" href="#maklumat-permohonan" role="tab"
                                        aria-controls="maklumat-permohonan" aria-selected="false">Maklumat Permohonan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="dokumen-permohonan-tab" data-bs-toggle="tab" href="#dokumen-permohonan" role="tab"
                                        aria-controls="dokumen-permohonan" aria-selected="false">Dokumen Permohonan</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="perakuan-tab" data-bs-toggle="tab" href="#perakuan" role="tab"
                                        aria-controls="perakuan" aria-selected="false">Perakuan</a>
                                    </li>
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content" id="myTabContent">

                                    <!-- Maklumat Pemohon Tab -->
                                    <div class="tab-pane fade show active" id="maklumat-pemohon" role="tabpanel" aria-labelledby="maklumat-pemohon-tab">
                                        <form id="form-maklumat-pemohon" method="POST" enctype="multipart/form-data" action="{{ route('skl.store') }}">
                                            @csrf
                                            <input type="hidden" name="step" value="maklumat_pemohon">
                                            
                                            <!-- Butiran Am Pemohon Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Butiran Am Pemohon</h6>
                                                </div>
                                                <div class="card-body">
                                                    
                                                    <!-- Jenis Pemilikan -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label"><strong>Jenis Pemilikan <span class="text-danger">*</span></strong></label>
                                                            <div class="mt-2">
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="radio" name="jenis_pemilikan" id="pemilikan_individu" value="individu" checked>
                                                                    <label class="form-check-label" for="pemilikan_individu">
                                                                        Individu
                                                                    </label>
                                                                </div>
                                                                <div class="form-check form-check-inline">
                                                                    <input class="form-check-input" type="radio" name="jenis_pemilikan" id="pemilikan_syarikat" value="syarikat">
                                                                    <label class="form-check-label" for="pemilikan_syarikat">
                                                                        Syarikat
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    

                                                    <!-- Individu Form Fields -->
                                                    <div id="individu-form" class="form-section">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Nama Pemilik Vesel <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="nama_pemilik_individu" value="{{ $user_profile->name ?? $user->name ?? '' }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>No. Kad Pengenalan <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="no_kad_pengenalan" value="{{ $user_profile->icno ?? '' }}">
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Alamat Semasa <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control mb-2" name="alamat_1" placeholder="No Lot/Unit/Rumah" value="{{ $user_profile->address1 ?? '' }}">
                                                                <input type="text" class="form-control" name="alamat_2" placeholder="Nama/No. Jalan" value="{{ $user_profile->address2 ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Umur <span class="text-danger">*</span></strong></label>
                                                                <input type="number" class="form-control" name="umur" value="{{ $user_profile->age ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Jantina <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="jantina">
                                                                    <option value="">Pilih Jantina</option>
                                                                    <option value="LELAKI" {{ ($user_profile->gender ?? '') == 'LELAKI' ? 'selected' : '' }}>LELAKI</option>
                                                                    <option value="PEREMPUAN" {{ ($user_profile->gender ?? '') == 'PEREMPUAN' ? 'selected' : '' }}>PEREMPUAN</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Poskod <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="poskod" value="{{ $user_profile->poskod ?? '' }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label"><strong>No. Telefon Bimbit <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="telefon_bimbit" value="{{ $user_profile->no_phone ?? '' }}">
                                                            </div>
                                                            <div class="col-md-5">
                                                                <label class="form-label"><strong>No. Telefon (Pejabat)</strong></label>
                                                                <input type="text" class="form-control" name="telefon_pejabat" value="{{ $user_profile->no_phone_office ?? '' }}">
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-3">
                                                                <label class="form-label">
                                                                    <strong>Daerah <span class="text-danger">*</span></strong>
                                                                </label>
                                                                <input type="text" class="form-control" name="daerah" value="{{ $user_profile->district ?? '' }}" placeholder="Masukkan Daerah">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Status Bumiputera <span class="text-danger">*</span></strong></label>
                                                                <div class="mt-2">
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" name="status_bumiputera" id="bumiputera_ya" value="ya" checked>
                                                                        <label class="form-check-label" for="bumiputera_ya">Ya</label>
                                                                    </div>
                                                                    <div class="form-check form-check-inline">
                                                                        <input class="form-check-input" type="radio" name="status_bumiputera" id="bumiputera_tidak" value="tidak">
                                                                        <label class="form-check-label" for="bumiputera_tidak">Tidak</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Bangsa <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="bangsa">
                                                                    <option value="">Pilih Bangsa</option>
                                                                    @foreach($race as $r)
                                                                        <option value="{{ $r->id }}" {{ ($user_profile->race_id ?? '') == $r->id ? 'selected' : '' }}>{{ strtoupper($r->name_ms) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Negeri <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="negeri">
                                                                    <option value="">Pilih Negeri</option>
                                                                    @foreach($state as $s)
                                                                        <option value="{{ strtoupper($s->name_ms) }}" {{ ($user_profile->state ?? '') == strtoupper($s->name_ms) ? 'selected' : '' }}>{{ strtoupper($s->name_ms) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Agama <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="agama">
                                                                    <option value="">Pilih Agama</option>
                                                                    @foreach($religion as $r)
                                                                        <option value="{{ $r->id }}" {{ ($user_profile->religion_id ?? '') == $r->id ? 'selected' : '' }}>{{ strtoupper($r->name_ms) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Alamat Emel <span class="text-danger">*</span></strong></label>
                                                                <input type="email" class="form-control" name="alamat_emel_individu" value="{{ $user_profile->email ?? $user->email ?? '' }}">
                                                                <small class="text-danger">Emel ini akan digunakan untuk semua urusan pelaksanaan. Sila pastikan emel ini sentiasa aktif. Sebarang perubahan emel perlu dimaklumkan di bahagian profil syarikat.</small>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Syarikat Form Fields (hidden by default) -->
                                                    <div id="syarikat-form" class="form-section" style="display: none;">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Nama Pemilik Vesel (Syarikat/Koperasi/Persatuan) <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="nama_pemilik_vesel_syarikat" value="{{ $company_profile->company_name ?? $company_maklumat->nama_syarikat ?? '' }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Kategori Pemilikan <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="kategori_pemilikan">
                                                                    <option value="">Pilih Kategori Pemilikan</option>
                                                                    <option value="pemilikan_tunggal">Pemilikan Tunggal (Enterprise)</option>
                                                                    <option value="perkongsian">Perkongsian (Enterprise)</option>
                                                                    <option value="sdn_bhd">Syarikat Sendirian Berhad (Sdn Bhd)</option>
                                                                    <option value="plt">Perkongsian Liabiti Terhad (PLT)</option>
                                                                    <option value="individu">Individu</option>
                                                                    <option value="persatuan">Persatuan</option>
                                                                    <option value="koperasi">Koperasi</option>
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Alamat Semasa <span class="text-danger">*</span></strong></label>
                                                                <textarea class="form-control" name="alamat_semasa_syarikat" rows="4" placeholder="Masukkan alamat lengkap">{{ $company_profile->company_address ?? $company_maklumat->alamat_syarikat ?? '' }}</textarea>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Status Bumiputera <span class="text-danger">*</span></strong></label>
                                                                <div class="mt-2">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="status_bumiputera_syarikat" id="bumiputera_syarikat_ya" value="ya">
                                                                        <label class="form-check-label" for="bumiputera_syarikat_ya">Ya</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="status_bumiputera_syarikat" id="bumiputera_syarikat_tidak" value="tidak">
                                                                        <label class="form-check-label" for="bumiputera_syarikat_tidak">Tidak</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>No. Telefon (Bimbit) <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="no_telefon_bimbit_syarikat" value="{{ $company_profile->company_phone ?? $company_maklumat->no_telefon ?? '' }}">
                                                                
                                                                <label class="form-label mt-3"><strong>No. Telefon (Pejabat) <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="no_telefon_pejabat_syarikat" value="{{ $company_profile->company_phone_office ?? $company_maklumat->no_telefon_pejabat ?? '' }}">
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>Poskod <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="poskod_syarikat" value="{{ $company_profile->company_postcode ?? $company_maklumat->poskod ?? '' }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label class="form-label"><strong>No. Faks</strong></label>
                                                                <input type="text" class="form-control" name="no_faks_syarikat" value="{{ $company_profile->company_fax ?? $company_maklumat->no_faks ?? '' }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label"><strong>Alamat Emel (Pejabat) <span class="text-danger">*</span></strong></label>
                                                                <input type="email" class="form-control" name="alamat_emel_pejabat_syarikat" value="{{ $company_profile->company_email ?? $company_maklumat->alamat_emel ?? '' }}">
                                                                <small class="text-danger">Emel ini akan digunakan untuk semua urusan pelaksanaan. Sila pastikan emel ini sentiasa aktif. Sebarang perubahan emel perlu dimaklumkan di bahagian profil syarikat.</small>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-md-4">
                                                                <label class="form-label"><strong>Daerah <span class="text-danger">*</span></strong></label>
                                                                <input type="text" class="form-control" name="daerah_syarikat" placeholder="Masukkan Daerah" value="{{ $company_profile->company_district ?? $company_maklumat->daerah ?? '' }}">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label class="form-label"><strong>Negeri <span class="text-danger">*</span></strong></label>
                                                                <select class="form-select" name="negeri_syarikat">
                                                                    <option value="">Pilih Negeri</option>
                                                                    @foreach($state as $s)
                                                                        <option value="{{ strtoupper($s->name_ms) }}" {{ ($company_profile->company_state ?? $company_maklumat->negeri ?? '') == strtoupper($s->name_ms) ? 'selected' : '' }}>{{ strtoupper($s->name_ms) }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>

                                                        <!-- Additional sections for Syarikat -->
                                                        
                                                        <!-- Section 1: Sijil Pendaftaran Perniagaan/Syarikat -->
                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Sijil Pendaftaran Perniagaan/Syarikat</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row mb-3">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label"><strong>No. Pendaftaran Perniagaan/Syarikat <span class="text-danger">*</span></strong></label>
                                                                        <input type="text" class="form-control" name="no_pendaftaran_perniagaan_syarikat" value="">
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label"><strong>Tarikh Pendaftaran Syarikat <span class="text-danger">*</span></strong></label>
                                                                        <input type="date" class="form-control" name="tarikh_pendaftaran_syarikat" value="">
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label"><strong>Tarikh Luput Pendaftaran <span class="text-danger">*</span></strong></label>
                                                                        <input type="date" class="form-control" name="tarikh_luput_pendaftaran" value="">
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label"><strong>Status Perniagaan Semasa <span class="text-danger">*</span></strong></label>
                                                                        <div class="mt-2">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio" name="status_perniagaan_semasa" id="status_aktif" value="aktif">
                                                                                <label class="form-check-label" for="status_aktif">Aktif</label>
                                                                            </div>
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio" name="status_perniagaan_semasa" id="status_tidak_aktif" value="tidak_aktif">
                                                                                <label class="form-check-label" for="status_tidak_aktif">Tidak Aktif</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Section 2: Pemegang Saham, Pengarah Syarikat & Pemunya Benefisial -->
                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Pemegang Saham, Pengarah Syarikat & Pemunya Benefisial</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <p class="text-muted mb-4">Sila lengkapkan maklumat untuk semua senarai di bawah:</p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Senarai Pemegang Saham</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered" id="pemegang-saham-table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="5%">Bil.</th>
                                                                                <th width="35%">Nama <span class="text-danger">*</span></th>
                                                                                <th width="25%">No. Kad Pengenalan <span class="text-danger">*</span></th>
                                                                                <th width="15%">Peratusan Saham (%)</th>
                                                                                <th width="10%">Tindakan</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1.</td>
                                                                                <td><input type="text" class="form-control" name="pemegang_saham[0][nama]" value=""></td>
                                                                                <td><input type="text" class="form-control" name="pemegang_saham[0][no_kad]" value=""></td>
                                                                                <td><input type="text" class="form-control" name="pemegang_saham[0][peratus]" value="" placeholder="%"></td>
                                                                                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="addPemegangSaham()">
                                                                    <i class="fas fa-plus"></i> Tambah Pemegang Saham
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Senarai Pengarah Syarikat</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered" id="pengarah-syarikat-table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="5%">Bil.</th>
                                                                                <th width="45%">Nama <span class="text-danger">*</span></th>
                                                                                <th width="35%">No. Kad Pengenalan <span class="text-danger">*</span></th>
                                                                                <th width="15%">Tindakan</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1.</td>
                                                                                <td><input type="text" class="form-control" name="pengarah_syarikat[0][nama]" value=""></td>
                                                                                <td><input type="text" class="form-control" name="pengarah_syarikat[0][no_kad]" value=""></td>
                                                                                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="addPengarahSyarikat()">
                                                                    <i class="fas fa-plus"></i> Tambah Pengarah Syarikat
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Senarai Pemilik Benefisial (Ultimate Beneficial Owner)</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="table-responsive">
                                                                    <table class="table table-bordered" id="pemunya-benefisial-table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th width="5%">Bil.</th>
                                                                                <th width="45%">Nama <span class="text-danger">*</span></th>
                                                                                <th width="35%">No. Kad Pengenalan <span class="text-danger">*</span></th>
                                                                                <th width="15%">Tindakan</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>1.</td>
                                                                                <td><input type="text" class="form-control" name="pemunya_benefisial[0][nama]" value=""></td>
                                                                                <td><input type="text" class="form-control" name="pemunya_benefisial[0][no_kad]" value=""></td>
                                                                                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                                <button type="button" class="btn btn-success btn-sm mt-2" onclick="addPemunyaBenefisial()">
                                                                    <i class="fas fa-plus"></i> Tambah Pemilik Benefisial
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <!-- Section 3: Butiran Kewangan -->
                                                        <div class="card mt-4">
                                                            <div class="card-header">
                                                                <h6 class="mb-0 text-primary">Butiran Kewangan</h6>
                                                            </div>
                                                            <div class="card-body">
                                                                <div class="row mb-3">
                                                                    <div class="col-md-6">
                                                                        <label class="form-label"><strong>Nama Bank <span class="text-danger">*</span></strong></label>
                                                                        <input type="text" class="form-control" name="nama_bank" value="">
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="form-label"><strong>Penyata Untung/Rugi Akaun Yang Diaudit <span class="text-danger">*</span></strong></label>
                                                                        <input type="text" class="form-control" name="penyata_untung_rugi" value="">
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-md-12">
                                                                        <button type="button" class="btn btn-primary" onclick="addBank()">
                                                                            <i class="fas fa-plus"></i> Tambah Bank
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label"><strong>Aset Syarikat (RM) <span class="text-danger">*</span></strong></label>
                                                                        <input type="number" class="form-control" name="aset_syarikat" value="" placeholder="Masukkan jumlah dalam RM">
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-4">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label"><strong>Penyata Akaun Semasa - 3 Bulan (RM) <span class="text-danger">*</span></strong></label>
                                                                    </div>
                                                                </div>

                                                                <!-- 3 Months Bank Statements -->
                                                                <div class="row mb-3" id="bank-statements-container">
                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label"><strong>Bulan (1) <span class="text-danger">*</span></strong></label>
                                                                        <select class="form-select" name="bulan_1">
                                                                            <option value="">Pilih Bulan</option>
                                                                            <option value="januari">Januari</option>
                                                                            <option value="februari">Februari</option>
                                                                            <option value="mac">Mac</option>
                                                                            <option value="april">April</option>
                                                                            <option value="mei">Mei</option>
                                                                            <option value="jun">Jun</option>
                                                                            <option value="julai">Julai</option>
                                                                            <option value="ogos">Ogos</option>
                                                                            <option value="september">September</option>
                                                                            <option value="oktober">Oktober</option>
                                                                            <option value="november">November</option>
                                                                            <option value="disember">Disember</option>
                                                                        </select>
                                                                        <label class="form-label mt-2"><strong>Penyata Akaun (RM) <span class="text-danger">*</span></strong></label>
                                                                        <input type="number" class="form-control" name="penyata_akaun_1" value="" placeholder="Masukkan jumlah dalam RM">
                                                                    </div>

                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label"><strong>Bulan (2) <span class="text-danger">*</span></strong></label>
                                                                        <select class="form-select" name="bulan_2">
                                                                            <option value="">Pilih Bulan</option>
                                                                            <option value="januari">Januari</option>
                                                                            <option value="februari">Februari</option>
                                                                            <option value="mac">Mac</option>
                                                                            <option value="april">April</option>
                                                                            <option value="mei">Mei</option>
                                                                            <option value="jun">Jun</option>
                                                                            <option value="julai">Julai</option>
                                                                            <option value="ogos">Ogos</option>
                                                                            <option value="september">September</option>
                                                                            <option value="oktober">Oktober</option>
                                                                            <option value="november">November</option>
                                                                            <option value="disember">Disember</option>
                                                                        </select>
                                                                        <label class="form-label mt-2"><strong>Penyata Akaun (RM) <span class="text-danger">*</span></strong></label>
                                                                        <input type="number" class="form-control" name="penyata_akaun_2" value="" placeholder="Masukkan jumlah dalam RM">
                                                                    </div>

                                                                    <div class="col-md-4 mb-3">
                                                                        <label class="form-label"><strong>Bulan (3) <span class="text-danger">*</span></strong></label>
                                                                        <select class="form-select" name="bulan_3">
                                                                            <option value="">Pilih Bulan</option>
                                                                            <option value="januari">Januari</option>
                                                                            <option value="februari">Februari</option>
                                                                            <option value="mac">Mac</option>
                                                                            <option value="april">April</option>
                                                                            <option value="mei">Mei</option>
                                                                            <option value="jun">Jun</option>
                                                                            <option value="julai">Julai</option>
                                                                            <option value="ogos">Ogos</option>
                                                                            <option value="september">September</option>
                                                                            <option value="oktober">Oktober</option>
                                                                            <option value="november">November</option>
                                                                            <option value="disember">Disember</option>
                                                                        </select>
                                                                        <label class="form-label mt-2"><strong>Penyata Akaun (RM) <span class="text-danger">*</span></strong></label>
                                                                        <input type="number" class="form-control" name="penyata_akaun_3" value="" placeholder="Masukkan jumlah dalam RM">
                                                                    </div>
                                                                </div>

                                                                <div class="row mb-3">
                                                                    <div class="col-md-12">
                                                                        <label class="form-label"><strong>Rekod Transaksi Bulanan <span class="text-danger">*</span></strong></label>
                                                                        <div class="mt-2">
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio" name="rekod_transaksi_bulanan" id="rekod_aktif" value="aktif">
                                                                                <label class="form-check-label" for="rekod_aktif">Aktif</label>
                                                                            </div>
                                                                            <div class="form-check">
                                                                                <input class="form-check-input" type="radio" name="rekod_transaksi_bulanan" id="rekod_tidak_aktif" value="tidak_aktif">
                                                                                <label class="form-check-label" for="rekod_tidak_aktif">Tidak Aktif</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="d-flex justify-content-center gap-2 mt-4">
                                                <button type="button" class="btn btn-kembali" id="kembali-tab-1">
                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="submit" class="btn btn-simpan">
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>

                                        </form>
                                    </div>

                                    <!-- Maklumat Permohonan Tab -->
                                    <div class="tab-pane fade" id="maklumat-permohonan" role="tabpanel" aria-labelledby="maklumat-permohonan-tab">
                                        <form id="form-maklumat-permohonan" method="POST" enctype="multipart/form-data" action="{{ route('skl.store') }}">
                                            @csrf
                                            <input type="hidden" name="step" value="maklumat_permohonan">
                                            <input type="hidden" name="jenis_pemilikan" id="hidden_jenis_pemilikan_permohonan" value="individu">
                                            
                                            <!-- Butiran Projek & Vesel Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Butiran Projek & Vesel</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label"><strong>No. Lesen SKL <span class="text-danger">*</span></strong></label>
                                                            <input type="text" class="form-control" name="no_lesen_skl" value="{{ $selected_skl->no_lesen_skl ?? '' }}">
                                                            <!-- Hidden field to store selected SKL ID -->
                                                            <input type="hidden" name="selected_skl_id" value="{{ $selected_skl->id ?? '' }}">
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label"><strong>Anggaran Jumlah Kos Projek Perolehan Vesel (RM) <span class="text-danger">*</span></strong></label>
                                                            <input type="number" step="0.01" class="form-control" name="anggaran_kos_projek" value="">
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label"><strong>Punca Kewangan Untuk Membiayai Projek: <span class="text-danger">*</span></strong></label>
                                                            <div class="mt-2">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="punca_kewangan" id="pinjaman" value="pinjaman">
                                                                    <label class="form-check-label" for="pinjaman">
                                                                        Pinjaman
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="punca_kewangan" id="sendiri" value="sendiri">
                                                                    <label class="form-check-label" for="sendiri">
                                                                        Sendiri
                                                                    </label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="punca_kewangan" id="pinjaman_sendiri" value="pinjaman_sendiri" checked>
                                                                    <label class="form-check-label" for="pinjaman_sendiri">
                                                                        Pinjaman & Sendiri
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Vesel Bina Baru Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Vesel Bina Baru</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label"><strong>Negeri Limbungan <span class="text-danger">*</span></strong></label>
                                                            <select class="form-select" name="negeri_limbungan">
                                                                <option value="">Pilih Negeri</option>
                                                                @foreach($state as $s)
                                                                    <option value="{{ strtoupper($s->name_ms) }}">{{ strtoupper($s->name_ms) }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label"><strong>Nama Limbungan <span class="text-danger">*</span></strong></label>
                                                            <input type="text" class="form-control" name="nama_limbungan" placeholder="Masukkan nama limbungan">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label"><strong>Daerah <span class="text-danger">*</span></strong></label>
                                                            <input type="text" class="form-control" name="daerah_limbungan" placeholder="Masukkan daerah">
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label"><strong>Alamat Limbungan <span class="text-danger">*</span></strong></label>
                                                            <textarea class="form-control" name="alamat_limbungan" rows="4"></textarea>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label"><strong>Poskod <span class="text-danger">*</span></strong></label>
                                                            <input type="text" class="form-control" name="poskod_limbungan" value="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Butir-butir Vesel Dipohon Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Butir-butir Vesel Dipohon</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <label class="form-label"><strong>Jenis Kulit <span class="text-danger">*</span></strong></label>
                                                            <select class="form-select" name="jenis_kulit">
                                                                <option value="">Pilih Jenis Kulit</option>
                                                                <option value="besi">Besi</option>
                                                                <option value="gentian_kaca">Gentian Kaca</option>
                                                                <option value="kayu">Kayu</option>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <!-- Ukuran Vesel -->
                                                            <h6 class="text-secondary mb-3">Ukuran Vesel</h6>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Panjang (m) :</label>
                                                                <input type="number" step="0.01" class="form-control" name="panjang_vesel" value="">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Lebar (m) :</label>
                                                                <input type="number" step="0.01" class="form-control" name="lebar_vesel" value="">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Dalam (m) :</label>
                                                                <input type="number" step="0.01" class="form-control" name="dalam_vesel" value="">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Muatan (GRT) :</label>
                                                                <input type="number" step="0.01" class="form-control" name="muatan_vesel" value="" max="40">
                                                                <small class="text-muted">Hendaklah tidak melebihi 40 GRT</small>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <!-- Maklumat Enjin -->
                                                            <h6 class="text-secondary mb-3">Maklumat Enjin</h6>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Jenama Enjin :</label>
                                                                <select class="form-select" name="jenama_enjin">
                                                                    <option value="">Pilih Jenama Enjin</option>
                                                                    @if(isset($engine_brands) && count($engine_brands) > 0)
                                                                        @foreach($engine_brands as $engine)
                                                                            <option value="{{ $engine->jenama }}">{{ $engine->jenama }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Jenis Enjin :</label>
                                                                <select class="form-select" name="jenis_enjin">
                                                                    <option value="">Pilih Jenis Enjin</option>
                                                                    @if(isset($engine_types) && count($engine_types) > 0)
                                                                        @foreach($engine_types as $type)
                                                                            <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Model Enjin :</label>
                                                                <input type="text" class="form-control" name="model_enjin" value="">
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">Kuasa Kuda (KK) :</label>
                                                                <input type="number" step="0.01" class="form-control" name="kuasa_kuda" value="" max="250">
                                                                <small class="text-muted">Hendaklah tidak melebihi 250 KK</small>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">No. Enjin :</label>
                                                                <input type="text" class="form-control" name="no_enjin" value="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="d-flex justify-content-center gap-2 mt-4">
                                                 <button type="button" class="btn btn-kembali" id="kembali-tab-2">
                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="submit" class="btn btn-simpan">
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                                </div>
                                            </div>

                                        </form>
                                    </div>

                                    <!-- Dokumen Permohonan Tab -->
                                    <div class="tab-pane fade" id="dokumen-permohonan" role="tabpanel" aria-labelledby="dokumen-permohonan-tab">
                                        <form id="form-dokumen-permohonan" method="POST" enctype="multipart/form-data" action="{{ route('skl.store') }}">
                                            @csrf
                                            <input type="hidden" name="step" value="dokumen_permohonan">
                                            <input type="hidden" name="jenis_pemilikan" id="hidden_jenis_pemilikan_dokumen" value="individu">
                                            
                                            <!-- Senarai Dokumen Yang Perlu Pemohon Muatnaik Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Senarai Dokumen Yang Perlu Pemohon Muatnaik</h6>
                                                </div>
                                                <div class="card-body">
                                                    
                                                    <!-- Surat Pengesahan Pembinaan Limbungan -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Surat Pengesahan Pembinaan Limbungan <span class="text-danger">*</span></strong></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="input-group">
                                                                <input type="file" class="form-control" name="dokumen_surat_pengesahan_pembinaan" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Salinan Lesen Pendudukan Sementara -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Salinan Lesen Pendudukan Sementara (Kanun Tanah Negara - Borang 4A) <span class="text-danger">*</span></strong></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="input-group">
                                                                <input type="file" class="form-control" name="dokumen_lesen_pendudukan_sementara" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Lesen SKL -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Lesen SKL <span class="text-danger">*</span></strong></label>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="input-group">
                                                                <input type="file" class="form-control" name="dokumen_lesen_skl" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="d-flex justify-content-center gap-2 mt-4">
                                                <button type="button" class="btn btn-kembali" id="kembali-tab-3">
                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="submit" class="btn btn-simpan">
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>

                                        </form>
                                    </div>

                                    <!-- Perakuan Tab -->
                                    <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                        <form id="form-perakuan" method="POST" enctype="multipart/form-data" action="{{ route('skl.store') }}">
                                            @csrf
                                            <input type="hidden" name="step" value="perakuan">
                                            <input type="hidden" name="jenis_pemilikan" id="hidden_jenis_pemilikan_perakuan" value="individu">
                                            
                                            <!-- Perakuan Pemohon Section -->
                                            <div class="card mb-4">
                                                <div class="card-header">
                                                    <h6 class="mb-0 text-primary">Perakuan Pemohon</h6>
                                                </div>
                                                <div class="card-body">
                                                    
                                                    <!-- Declaration Text -->
                                                    <div class="row mb-4">
                                                        <div class="col-md-12">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="perakuan_checkbox" name="perakuan_agreement" value="1" required>
                                                                <label class="form-check-label" for="perakuan_checkbox">
                                                                    <strong>Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.</strong>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                            
                                            <!-- Action Buttons -->
                                            <div class="d-flex justify-content-center gap-2 mt-4">
                                                <button type="button" class="btn btn-kembali"  id="kembali-tab-4">
                                                    <i class="fas fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="submit" class="btn btn-hantar">
                                                    <i class="fas fa-save"></i> Hantar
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
            </div>
        </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Smart Kembali Button Navigation
        $('#kembali-tab-1').click(function() {
            // Tab 1: Go back to previous page (senarai permohonan)
            window.location.href = '{{ url('/skl/permohonan') }}';
        });

        $('#kembali-tab-2').click(function() {
            // Tab 2: Go back to Tab 1 (Maklumat Pemohon)
            $('#maklumat-pemohon-tab').tab('show');
        });

        $('#kembali-tab-3').click(function() {
            // Tab 3: Go back to Tab 2 (Maklumat Permohonan)
            $('#maklumat-permohonan-tab').tab('show');
        });

        $('#kembali-tab-4').click(function() {
            // Tab 4: Go back to Tab 3 (Dokumen Permohonan)
            $('#dokumen-permohonan-tab').tab('show');
        });
    });

    $(document).ready(function() {
        // Function to update form visibility based on selection
        function updateFormVisibility() {
            var selectedValue = $('input[name="jenis_pemilikan"]:checked').val();
            
            if (selectedValue === 'individu') {
                $('#individu-form').show();
                $('#syarikat-form').hide();
            } else if (selectedValue === 'syarikat') {
                $('#individu-form').hide();
                $('#syarikat-form').show();
            }
        }

        // Handle radio button changes for Jenis Pemilikan
        $('input[name="jenis_pemilikan"]').change(function() {
            updateFormVisibility();
            // Update hidden fields in other forms
            var selectedValue = $(this).val();
            $('#hidden_jenis_pemilikan_permohonan').val(selectedValue);
            $('#hidden_jenis_pemilikan_dokumen').val(selectedValue);
            $('#hidden_jenis_pemilikan_perakuan').val(selectedValue);
        });

        // Initialize form visibility when Maklumat Pemohon tab is shown
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            var targetTab = $(e.target).attr('href');
            
            // If switching to Maklumat Pemohon tab, initialize form visibility
            if (targetTab === '#maklumat-pemohon') {
                updateFormVisibility();
            }
        });

        // Initialize form visibility on page load (in case user navigates directly to the tab)
        if ($('.tab-pane.active').attr('id') === 'maklumat-pemohon') {
            updateFormVisibility();
        }

        // Text uppercase functionality
        $(document).on('input', "input[type=text]", function () {
            $(this).val(function (_, val) {
                return val.toUpperCase();
            });
        });

        // Handle state change to update districts
        $('select[name="negeri"]').change(function() {
            var stateId = $(this).val();
            if (stateId) {
                // You can add AJAX call here to load districts based on state
                console.log('Selected state: ' + stateId);
            }
        });

        // Handle remove row buttons
        $(document).on('click', '.remove-row', function() {
            $(this).closest('tr').remove();
            updateRowNumbers();
        });

        // Handle remove bank row buttons
        $(document).on('click', '.remove-bank-row', function() {
            $(this).closest('.nama-bank-row').remove();
        });
    });

    // Function to add new Pemegang Saham row
    function addPemegangSaham() {
        var table = $('#pemegang-saham-table tbody');
        var rowCount = table.find('tr').length;
        var newRow = `
            <tr>
                <td>${rowCount + 1}.</td>
                <td><input type="text" class="form-control" name="pemegang_saham[${rowCount}][nama]" value=""></td>
                <td><input type="text" class="form-control" name="pemegang_saham[${rowCount}][no_kad]" value=""></td>
                <td><input type="text" class="form-control" name="pemegang_saham[${rowCount}][peratus]" value="" placeholder="%"></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        table.append(newRow);
    }

    // Function to add new Pengarah Syarikat row
    function addPengarahSyarikat() {
        var table = $('#pengarah-syarikat-table tbody');
        var rowCount = table.find('tr').length;
        var newRow = `
            <tr>
                <td>${rowCount + 1}.</td>
                <td><input type="text" class="form-control" name="pengarah_syarikat[${rowCount}][nama]" value=""></td>
                <td><input type="text" class="form-control" name="pengarah_syarikat[${rowCount}][no_kad]" value=""></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        table.append(newRow);
    }

    // Function to add new Pemunya Benefisial row
    function addPemunyaBenefisial() {
        var table = $('#pemunya-benefisial-table tbody');
        var rowCount = table.find('tr').length;
        var newRow = `
            <tr>
                <td>${rowCount + 1}.</td>
                <td><input type="text" class="form-control" name="pemunya_benefisial[${rowCount}][nama]" value=""></td>
                <td><input type="text" class="form-control" name="pemunya_benefisial[${rowCount}][no_kad]" value=""></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row"><i class="fas fa-trash"></i></button></td>
            </tr>
        `;
        table.append(newRow);
    }

    // Function to add new Bank row
    function addBank() {
        var bankContainer = $('#bank-statements-container');
        var bankCount = bankContainer.find('.nama-bank-row').length;
        var newBankRow = `
            <div class="row mb-3 nama-bank-row">
                <div class="col-md-6">
                    <label class="form-label"><strong>Nama Bank <span class="text-danger">*</span></strong></label>
                    <input type="text" class="form-control" name="nama_bank[]" value="">
                </div>
                <div class="col-md-5">
                    <label class="form-label"><strong>Penyata Untung/Rugi Akaun Yang Diaudit <span class="text-danger">*</span></strong></label>
                    <input type="text" class="form-control" name="penyata_untung_rugi[]" value="">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm remove-bank-row d-block">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        bankContainer.before(newBankRow);
    }

    // Function to update row numbers after deletion
    function updateRowNumbers() {
        // Update Pemegang Saham numbers
        $('#pemegang-saham-table tbody tr').each(function(index) {
            $(this).find('td:first').text((index + 1) + '.');
        });

        // Update Pengarah Syarikat numbers
        $('#pengarah-syarikat-table tbody tr').each(function(index) {
            $(this).find('td:first').text((index + 1) + '.');
        });

        // Update Pemunya Benefisial numbers
        $('#pemunya-benefisial-table tbody tr').each(function(index) {
            $(this).find('td:first').text((index + 1) + '.');
        });
    }

    // Form submission handling
    $('#form-maklumat-pemohon').on('submit', function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        
        // Remove unnecessary fields based on jenis_pemilikan
        var jenisPemilikan = $('input[name="jenis_pemilikan"]:checked').val();
        
        if (jenisPemilikan === 'individu') {
            // Remove all syarikat fields from FormData
            var fieldsToRemove = [
                'nama_pemilik_vesel_syarikat', 'kategori_pemilikan', 'alamat_semasa_syarikat',
                'no_telefon_bimbit_syarikat', 'no_telefon_pejabat_syarikat', 'poskod_syarikat',
                'no_faks_syarikat', 'alamat_emel_pejabat_syarikat', 'daerah_syarikat', 'negeri_syarikat',
                'status_bumiputera_syarikat', 'no_pendaftaran_perniagaan_syarikat', 
                'tarikh_pendaftaran_syarikat', 'tarikh_luput_pendaftaran'
            ];
            
            fieldsToRemove.forEach(function(field) {
                formData.delete(field);
            });
        }
        
        // Show loading state
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...').prop('disabled', true);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    // Store application ID for future use
                    window.applicationId = response.application_id;
                    
                    // Show success message
                    alert(response.message);
                    
                    // Move to next tab (Maklumat Permohonan)
                    $('#maklumat-permohonan-tab').tab('show');
                    
                    // Enable the next tab
                    $('#maklumat-permohonan-tab').removeClass('disabled');
                } else {
                    alert('Ralat: ' + response.message);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = [];
                    $.each(errors, function(field, messages) {
                        errorMessages = errorMessages.concat(messages);
                    });
                    alert('Ralat validasi:\n' + errorMessages.join('\n'));
                } else {
                    alert('Ralat berlaku. Sila cuba lagi.');
                }
            },
            complete: function() {
                // Restore button state
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Handle Maklumat Permohonan form submission
    $('#form-maklumat-permohonan').on('submit', function(e) {
        e.preventDefault();
        
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...').prop('disabled', true);
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    
                    // Move to next tab (Dokumen Permohonan)
                    $('#dokumen-permohonan-tab').tab('show');
                    $('#dokumen-permohonan-tab').removeClass('disabled');
                } else {
                    alert('Ralat: ' + response.message);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = [];
                    $.each(errors, function(field, messages) {
                        errorMessages = errorMessages.concat(messages);
                    });
                    alert('Ralat validasi:\\n' + errorMessages.join('\\n'));
                } else {
                    alert('Ralat berlaku. Sila cuba lagi.');
                }
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Handle Dokumen Permohonan form submission
    $('#form-dokumen-permohonan').on('submit', function(e) {
        e.preventDefault();
        
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...').prop('disabled', true);
        
        var formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    
                    // Move to next tab (Perakuan)
                    $('#perakuan-tab').tab('show');
                    $('#perakuan-tab').removeClass('disabled');
                } else {
                    alert('Ralat: ' + response.message);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = [];
                    $.each(errors, function(field, messages) {
                        errorMessages = errorMessages.concat(messages);
                    });
                    alert('Ralat validasi:\\n' + errorMessages.join('\\n'));
                } else {
                    alert('Ralat berlaku. Sila cuba lagi.');
                }
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Handle Perakuan form submission (final step)
    $('#form-perakuan').on('submit', function(e) {
        e.preventDefault();
        
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menghantar...').prop('disabled', true);
        
        var formData = new FormData(this);
        // Change status to submitted for final step
        formData.append('status', 'submitted');
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert('Permohonan berjaya dihantar untuk semakan!');
                    
                    // Redirect to applications list
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    }
                } else {
                    alert('Ralat: ' + response.message);
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                if (errors) {
                    var errorMessages = [];
                    $.each(errors, function(field, messages) {
                        errorMessages = errorMessages.concat(messages);
                    });
                    alert('Ralat validasi:\\n' + errorMessages.join('\\n'));
                } else {
                    alert('Ralat berlaku. Sila cuba lagi.');
                }
            },
            complete: function() {
                submitBtn.html(originalText).prop('disabled', false);
            }
        });
    });

    // Initialize tab navigation
    $(document).ready(function() {
        // Disable tabs initially except the first one
        $('#maklumat-permohonan-tab, #dokumen-permohonan-tab, #perakuan-tab').addClass('disabled');
        
        // Prevent clicking on disabled tabs
        $('.nav-link.disabled').on('click', function(e) {
            e.preventDefault();
            return false;
        });
    });
</script>
@endpush