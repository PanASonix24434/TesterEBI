@extends('layouts.app')
@include('layouts.page_title')

@section('content')
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="card mb-4">
                    <div class="card-header bg-primary">
                        <h4 class="mb-0" style="color:white;">Semakan & Ulasan</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><b>No. Pendaftaran Vesel</b></label>
                                <input type="text" class="form-control" value="{{ $application->no_pendaftaran_vesel }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><b>No. Vesel Baru</b></label>
                                <input type="text" class="form-control" value="{{ $application->no_vesel }}" readonly>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><b>Nama Pemilik Vesel</b></label>
                                <input type="text" class="form-control" value="{{ $application->nama_pemilik }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><b>No. Kad Pengenalan / No. Pendaftaran Syarikat</b></label>
                                <input type="text" class="form-control" value="{{ $application->no_kp }}" readonly>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label"><b>No. Rujukan</b></label>
                                <input type="text" class="form-control" value="{{ $application->no_rujukan }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><b>Tarikh Permohonan</b></label>
                                <input type="text" class="form-control" value="{{ $application->created_at->format('d/m/Y') }}" readonly>
                            </div>
                        </div>
                        <ul class="nav nav-tabs mb-3" id="lpiTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="maklumat-tab" data-bs-toggle="tab" href="#maklumat" role="tab" aria-controls="maklumat" aria-selected="true">Maklumat Permohonan</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen" aria-selected="false">Dokumen</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="rekod-tab" data-bs-toggle="tab" href="#rekod" role="tab" aria-controls="rekod" aria-selected="false">Rekod Kesalahan</a>
                            </li>
                            @if(in_array($application->workflow_step, ['laporan_lpi','review_lpi']))
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="laporan-lpi-tab" data-bs-toggle="tab" href="#laporan-lpi" role="tab" aria-controls="laporan-lpi" aria-selected="false">Laporan LPI</a>
                            </li>
                            @endif
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="status-tab" data-bs-toggle="tab" href="#status" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</a>
                            </li>
                            @php
                                $roleName = $role->name ?? '';
                                $roleStepsMap = [
                                    'Pemohon'=> ['set_tarikh_lpi'],
                                    'PPL'    => ['reviewed_by_ppl'],
                                    'PPT'    => ['reviewed_by_ppl'],
                                    'PPLD'  => ['reviewed_by_ppl'],
                                    'KCL'    => ['reviewed_by_kcl'],
                                    'KCLD'   => ['reviewed_by_kcl'],
                                    'KCT'    => ['reviewed_by_kcl'],
                                    'PK(SPT)'=> ['reviewed_by_pk'],
                                    'KDP'    => ['tarikh_periksa_lpi', 'review_lpi', 'input_ssd_lama', 'input_review_ssd', 'input_ssd_cetak_lesen'],
                                    'FA (D)' => ['sahkan_tarikh_lpi','laporan_lpi', 'input_resit'],
                                ];
                                $stepsForRole = $roleStepsMap[$roleName] ?? [];
                                $canShowTindakan = in_array($application->workflow_step, $stepsForRole, true);
                            @endphp
                            @if($canShowTindakan)
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="tindakan-tab" data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</a>
                            </li>
                            @endif
                        </ul>
                        <div class="tab-content" id="lpiTabsContent">
                            <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><b>Pangkalan</b></label>
                                        <input type="text" class="form-control" value="{{ $application->pangkalan }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><b>No. Pendaftaran Vesel</b></label>
                                        <input type="text" class="form-control" value="{{ $application->no_pendaftaran_vesel }}" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><b>Justifikasi</b></label>
                                        <input type="text" class="form-control" value="{{ $application->justifikasi == 'beli' ? 'Beli Nombor Baharu' : 'Keselamatan' }}" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <label class="form-label"><b>Ulasan</b></label>
                                        <textarea class="form-control" rows="5" readonly>{{ $application->ulasan }}</textarea>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center mt-4">
                                    <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                    </a>
                                    <button type="button" class="btn btn-primary me-2" disabled title="Simpan">
                                        <i class="fa fa-save me-1"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary next-tab-btn" title="Seterusnya">
                                        <i class="fa fa-arrow-right me-1"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                @if(true)
                                <form method="POST" action="{{ route('vessel.vessel-change-request.upload-document', $application->id) }}" enctype="multipart/form-data" id="supportDocsForm" class="mt-2">
                                    @csrf
                                <div class="table-responsive">
                                        <table class="table table-bordered align-middle" id="supportDocsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width:80px;">Bil</th>
                                                    <th>Nama / Deskripsi Fail</th>
                                                    <th style="width:280px;">Muat Naik Fail</th>
                                                    <th style="width:120px;">Tindakan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                                @php
                                                    $supportDocs = [];
                                                    if (!empty($application->support_documents)) {
                                                        $decoded = json_decode($application->support_documents, true);
                                                        if (is_array($decoded)) { $supportDocs = $decoded; }
                                                    }
                                                @endphp
                                                @forelse($supportDocs as $i => $doc)
                                                    <tr>
                                                        <td class="text-center">{{ $i + 1 }}</td>
                                                        <td>
                                                            <input type="text" class="form-control" value="{{ $doc['name'] ?? '' }}" readonly>
                                                </td>
                                                <td>
                                                            <a href="{{ asset('storage/'.($doc['path'] ?? '')) }}" target="_blank" class="btn btn-secondary btn-sm">
                                                                <i class="fa fa-download me-1"></i> Muat Turun
                                                            </a>
                                                </td>
                                                <td class="text-center">
                                                            <a href="{{ asset('storage/'.($doc['path'] ?? '')) }}" target="_blank" class="btn btn-primary btn-sm me-1" title="Lihat">
                                                                <i class="fa fa-search"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-danger btn-sm btn-delete-doc" data-url="{{ route('vessel.vessel-change-request.delete-document', ['id' => $application->id, 'index' => $i]) }}" title="Padam"><i class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                                @empty
                                                    <tr class="docs-empty"><td colspan="4" class="text-center text-muted">Tiada dokumen.</td></tr>
                                                @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                    <div class="d-flex justify-content-start">
                                        <button type="button" id="btnAddSupportDoc" class="btn btn-secondary btn-sm">
                                            <i class="fa fa-plus me-1"></i> Tambah Dokumen
                                        </button>
                                </div>
                                    <div id="supportDocsInputs" class="mt-2 d-none"></div>
                                    <div class="small text-muted mt-2">Format dibenarkan: PDF, JPG, JPEG, PNG. Saiz maksimum: 5MB setiap fail.</div>
                                    <div class="d-flex justify-content-center mt-3">
                                        <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                            <i class="fa fa-arrow-left me-1"></i> Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary" title="Muat Naik">
                                            <i class="fa fa-save me-1"></i> Muat Naik
                                        </button>
                                        <button type="button" class="btn btn-primary next-tab-btn ms-2" title="Seterusnya">
                                            <i class="fa fa-arrow-right me-1"></i> Seterusnya
                                        </button>
                                    </div>
                                </form>
                                @endif
                            </div>
                            <div class="tab-pane fade" id="rekod" role="tabpanel" aria-labelledby="rekod-tab">
                                <!-- Rekod Kesalahan content here -->
                                <div class="d-flex justify-content-center mt-4">
                                    <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                    </a>
                                    <button type="button" class="btn btn-primary me-2" disabled title="Simpan">
                                        <i class="fa fa-save me-1"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary next-tab-btn" title="Seterusnya">
                                        <i class="fa fa-arrow-right me-1"></i> Seterusnya
                                    </button>
                                </div>
                            </div>
                            @if(in_array($application->workflow_step, ['laporan_lpi','review_lpi']))
                            <div class="tab-pane fade" id="laporan-lpi" role="tabpanel" aria-labelledby="laporan-lpi-tab">
                                <div class="card mb-4">
                                    @php
                                        $isEdit = isset($lpiReport);
                                        $isReadOnlyLpi = $application->workflow_step === 'review_lpi';
                                    @endphp
                                    <form id="lpiForm" method="POST" action="{{ $isEdit ? route('vessel.vessel-lpi-report.update', $lpiReport->id) : route('vessel.vessel-lpi-report.store', $application->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @if($isEdit)
                                            @method('PUT')
                                        @endif
                                        <div class="card-body">
                                            <ul class="nav nav-tabs mb-3" id="lpiInnerTabs" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link active" id="maklumat-pemilik-tab" data-bs-toggle="tab" href="#maklumat-pemilik" role="tab" aria-controls="maklumat-pemilik" aria-selected="true">Maklumat Pemilik</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="maklumat-vesel-tab" data-bs-toggle="tab" href="#maklumat-vesel" role="tab" aria-controls="maklumat-vesel" aria-selected="false">Maklumat Vesel</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="maklumat-enjin-tab" data-bs-toggle="tab" href="#maklumat-enjin" role="tab" aria-controls="maklumat-enjin" aria-selected="false">Maklumat Enjin</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="peralatan-tab" data-bs-toggle="tab" href="#peralatan" role="tab" aria-controls="peralatan" aria-selected="false">Peralatan</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="butiran-pemeriksaan-tab" data-bs-toggle="tab" href="#butiran-pemeriksaan" role="tab" aria-controls="butiran-pemeriksaan" aria-selected="false">Butiran Pemeriksaan</a>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <a class="nav-link" id="gambar-pemeriksaan-tab" data-bs-toggle="tab" href="#gambar-pemeriksaan" role="tab" aria-controls="gambar-pemeriksaan" aria-selected="false">Gambar Pemeriksaan</a>
                                                </li>
                                            </ul>
                                            <div class="tab-content" id="lpiInnerTabsContent">
                                                <div class="tab-pane fade show active" id="maklumat-pemilik" role="tabpanel" aria-labelledby="maklumat-pemilik-tab">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label"><b>No. Pendaftaran Vesel</b></label>
                                                            <input type="text" class="form-control" name="no_pendaftaran_vesel" value="{{ old('no_pendaftaran_vesel', $lpiReport->no_pendaftaran_vesel ?? $application->no_pendaftaran_vesel ?? '') }}" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label"><b>Pangkalan</b></label>
                                                            <input type="text" class="form-control" name="pangkalan" value="{{ old('pangkalan', $lpiReport->pangkalan ?? $application->pangkalan ?? '') }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label"><b>Nama Empunya Vesel</b></label>
                                                            <input type="text" class="form-control" name="nama_pemilik" value="{{ old('nama_pemilik', $lpiReport->nama_pemilik ?? $application->nama_pemilik ?? '') }}" readonly>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label"><b>No. K/P / No. Pendaftaran Syarikat</b></label>
                                                            <input type="text" class="form-control" name="no_kp" value="{{ old('no_kp', $lpiReport->no_kp ?? $application->no_kp ?? '') }}" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="maklumat-vesel" role="tabpanel" aria-labelledby="maklumat-vesel-tab">
                                                    <div>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Paku Penanda Lebar</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Paku Penanda Lebar</td>
                                                                    <td>
                                                                        <select class="form-select" name="paku_penanda_lebar">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('paku_penanda_lebar', $lpiReport->paku_penanda_lebar ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('paku_penanda_lebar', $lpiReport->paku_penanda_lebar ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Paku Penanda Lebar: Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="paku_penanda_lebar_ulasan" placeholder="Enter ...">{{ old('paku_penanda_lebar_ulasan', $lpiReport->paku_penanda_lebar_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Rumah Kemudi</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Dicat dengan betul</td>
                                                                    <td>
                                                                        <select class="form-select" name="rumah_kemudi_dicat_betul">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('rumah_kemudi_dicat_betul', $lpiReport->rumah_kemudi_dicat_betul ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('rumah_kemudi_dicat_betul', $lpiReport->rumah_kemudi_dicat_betul ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Dicat dengan terang</td>
                                                                    <td>
                                                                        <select class="form-select" name="rumah_kemudi_dicat_terang">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="ya" {{ old('rumah_kemudi_dicat_terang', $lpiReport->rumah_kemudi_dicat_terang ?? '')=='ya'?'selected':'' }}>Ya</option>
                                                                            <option value="tidak" {{ old('rumah_kemudi_dicat_terang', $lpiReport->rumah_kemudi_dicat_terang ?? '')=='tidak'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Kod Zon</td>
                                                                    <td>
                                                                        <select class="form-select" name="rumah_kemudi_kod_zon">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="a" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='a'?'selected':'' }}>A</option>
                                                                            <option value="b" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='b'?'selected':'' }}>B</option>
                                                                            <option value="c" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='c'?'selected':'' }}>C</option>
                                                                            <option value="c2" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='c2'?'selected':'' }}>C2</option>
                                                                            <option value="c3" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='c3'?'selected':'' }}>C3</option>
                                                                            <option value="skl" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='skl'?'selected':'' }}>SKL</option>
                                                                            <option value="p" {{ old('rumah_kemudi_kod_zon', $lpiReport->rumah_kemudi_kod_zon ?? '')=='p'?'selected':'' }}>P</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Di atas Bumbung</td>
                                                                    <td>
                                                                        <select class="form-select" name="rumah_kemudi_di_atas_bumbung">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('rumah_kemudi_di_atas_bumbung', $lpiReport->rumah_kemudi_di_atas_bumbung ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('rumah_kemudi_di_atas_bumbung', $lpiReport->rumah_kemudi_di_atas_bumbung ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Rumah Kemudi: Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="rumah_kemudi_ulasan" placeholder="Enter ...">{{ old('rumah_kemudi_ulasan', $lpiReport->rumah_kemudi_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Tanda Penukul Besi</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Tanda di Bahagian Laluan</td>
                                                                    <td>
                                                                        <select class="form-select" name="tanda_penukul_besi_laluan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('tanda_penukul_besi_laluan', $lpiReport->tanda_penukul_besi_laluan ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('tanda_penukul_besi_laluan', $lpiReport->tanda_penukul_besi_laluan ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Huruf Kod Tanda</td>
                                                                    <td><input type="text" class="form-control" name="tanda_penukul_besi_huruf_kod" value="{{ old('tanda_penukul_besi_huruf_kod', $lpiReport->tanda_penukul_besi_huruf_kod ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Tanda Penukul Besi: Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="tanda_penukul_besi_ulasan" placeholder="Enter ...">{{ old('tanda_penukul_besi_ulasan', $lpiReport->tanda_penukul_besi_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>No. Pendaftaran Vesel</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Ditebuk</td>
                                                                    <td>
                                                                        <select class="form-select" name="no_pendaftaran_ditebuk">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('no_pendaftaran_ditebuk', $lpiReport->no_pendaftaran_ditebuk ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('no_pendaftaran_ditebuk', $lpiReport->no_pendaftaran_ditebuk ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Dicat Dengan Terang</td>
                                                                    <td>
                                                                        <select class="form-select" name="no_pendaftaran_dicat_terang">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('no_pendaftaran_dicat_terang', $lpiReport->no_pendaftaran_dicat_terang ?? '')=='1'?'selected':'' }}>Ya</option>
                                                    <select class="form-select">
                                                        <option>Sila pilih</option>
                                                        <option value="1">Ya</option>
                                                        <option value="0">Tidak</option>
                                                    </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="no_pendaftaran_ulasan" placeholder="Enter ...">{{ old('no_pendaftaran_ulasan', $lpiReport->no_pendaftaran_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Quick Response(QR) Code</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Dipasang</td>
                                                                    <td>
                                                                        <select class="form-select" name="qr_code_dipasang">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('qr_code_dipasang', $lpiReport->qr_code_dipasang ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('qr_code_dipasang', $lpiReport->qr_code_dipasang ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Imbasan</td>
                                                                    <td>
                                                                        <select class="form-select" name="qr_code_imbasan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('qr_code_imbasan', $lpiReport->qr_code_imbasan ?? '')=='1'?'selected':'' }}>Berfungsi</option>
                                                                            <option value="0" {{ old('qr_code_imbasan', $lpiReport->qr_code_imbasan ?? '')=='0'?'selected':'' }}>Tidak Berfungsi</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="qr_code_ulasan" placeholder="Enter ...">{{ old('qr_code_ulasan', $lpiReport->qr_code_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>(Untuk vesel pukat tunda berlesen sahaja)</b></th></tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%">Jalur putih di rumah kemudi</td>
                                                                    <td>
                                                                        <select class="form-select" name="jalur_putih_rumah_kemudi">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('jalur_putih_rumah_kemudi', $lpiReport->jalur_putih_rumah_kemudi ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('jalur_putih_rumah_kemudi', $lpiReport->jalur_putih_rumah_kemudi ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Dicat Dengan Terang</td>
                                                                    <td>
                                                                        <select class="form-select" name="jalur_putih_dicat_terang">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('jalur_putih_dicat_terang', $lpiReport->jalur_putih_dicat_terang ?? '')=='1'?'selected':'' }}>Ya</option>
                                                                            <option value="0" {{ old('jalur_putih_dicat_terang', $lpiReport->jalur_putih_dicat_terang ?? '')=='0'?'selected':'' }}>Tidak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Petak Ikan</td>
                                                                    <td><input type="text" class="form-control" name="jalur_putih_petak_ikan" value="{{ old('jalur_putih_petak_ikan', $lpiReport->jalur_putih_petak_ikan ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ulasan</td>
                                                                    <td><textarea class="form-control" rows="2" name="jalur_putih_ulasan" placeholder="Enter ...">{{ old('jalur_putih_ulasan', $lpiReport->jalur_putih_ulasan ?? '') }}</textarea></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Ukuran Vesel</b></th></tr>
                                                                <tr>
                                                                    <th>Saiz</th>
                                                                    <th>Semasa Diperiksa</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Panjang (m)</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ukuran_panjang" value="{{ old('ukuran_panjang', $lpiReport->ukuran_panjang ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Lebar (m)</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ukuran_lebar" value="{{ old('ukuran_lebar', $lpiReport->ukuran_lebar ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Dalam (m)</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ukuran_dalam" value="{{ old('ukuran_dalam', $lpiReport->ukuran_dalam ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Muatan (GRT)</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ukuran_muatan" value="{{ old('ukuran_muatan', $lpiReport->ukuran_muatan ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr><th colspan="2"><b>Ukuran Geometri Vesel (UGV)</b></th></tr>
                                                                <tr>
                                                                    <th>Saiz</th>
                                                                    <th>Semasa Diperiksa</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>A</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_a" value="{{ old('ugv_a', $lpiReport->ugv_a ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>B</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_b" value="{{ old('ugv_b', $lpiReport->ugv_b ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>C</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_c" value="{{ old('ugv_c', $lpiReport->ugv_c ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>D</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_d" value="{{ old('ugv_d', $lpiReport->ugv_d ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>E</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_e" value="{{ old('ugv_e', $lpiReport->ugv_e ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>F</td>
                                                                    <td><input type="number" step="any" class="form-control" name="ugv_f" value="{{ old('ugv_f', $lpiReport->ugv_f ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="maklumat-enjin" role="tabpanel" aria-labelledby="maklumat-enjin-tab">
                                                    <div>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Spesifikasi</th>
                                                                    <th>Semasa Diperiksa</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Jenama</td>
                                                                    <td>
                                                                        <select class="form-select" name="enjin_jenama">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="yamaha" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='yamaha'?'selected':'' }}>Yamaha</option>
                                                                            <option value="honda" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='honda'?'selected':'' }}>Honda</option>
                                                                            <option value="suzuki" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='suzuki'?'selected':'' }}>Suzuki</option>
                                                                            <option value="perkins" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='perkins'?'selected':'' }}>Perkins</option>
                                                                            <option value="cummins" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='cummins'?'selected':'' }}>Cummins</option>
                                                                            <option value="lain" {{ old('enjin_jenama', $lpiReport->enjin_jenama ?? '')=='lain'?'selected':'' }}>Lain-lain</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Model</td>
                                                                    <td><input type="text" class="form-control" name="enjin_model" value="{{ old('enjin_model', $lpiReport->enjin_model ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Turbo</td>
                                                                    <td>
                                                                        <select class="form-select" name="enjin_turbo">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('enjin_turbo', $lpiReport->enjin_turbo ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('enjin_turbo', $lpiReport->enjin_turbo ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Kuasa Kuda (hp)</td>
                                                                    <td><input type="text" class="form-control" name="enjin_kuasa_kuda" value="{{ old('enjin_kuasa_kuda', $lpiReport->enjin_kuasa_kuda ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>No. Enjin</td>
                                                                    <td><input type="text" class="form-control" name="enjin_no" value="{{ old('enjin_no', $lpiReport->enjin_no ?? '') }}" placeholder="Enter ..."></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Penandaan Enjin Vesel (PEV) / Cetakan Enjin</td>
                                                                    <td>
                                                                        <select class="form-select" name="enjin_pev">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('enjin_pev', $lpiReport->enjin_pev ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('enjin_pev', $lpiReport->enjin_pev ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="peralatan" role="tabpanel" aria-labelledby="peralatan-tab">
                                                    <div>
                                                        <h5 class="mb-3"><b>Pelayaran</b></h5>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Alatan</th>
                                                                    <th>Status</th>
                                                                    <th>Kuantiti</th>
                                                                    <th>Keadaan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Lampu Pelayaran (hijau/merah)</td>
                                                                    <td>
                                                                        <select class="form-select" name="lampu_pelayaran_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('lampu_pelayaran_status', $lpiReport->lampu_pelayaran_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('lampu_pelayaran_status', $lpiReport->lampu_pelayaran_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="lampu_pelayaran_kuantiti" min="0" value="{{ old('lampu_pelayaran_kuantiti', $lpiReport->lampu_pelayaran_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="lampu_pelayaran_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('lampu_pelayaran_keadaan', $lpiReport->lampu_pelayaran_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('lampu_pelayaran_keadaan', $lpiReport->lampu_pelayaran_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>MTU</td>
                                                                    <td>
                                                                        <select class="form-select" name="mtu_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('mtu_status', $lpiReport->mtu_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('mtu_status', $lpiReport->mtu_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="mtu_kuantiti" min="0" value="{{ old('mtu_kuantiti', $lpiReport->mtu_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="mtu_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('mtu_keadaan', $lpiReport->mtu_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('mtu_keadaan', $lpiReport->mtu_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>AIS</td>
                                                                    <td>
                                                                        <select class="form-select" name="ais_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('ais_status', $lpiReport->ais_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('ais_status', $lpiReport->ais_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="ais_kuantiti" min="0" value="{{ old('ais_kuantiti', $lpiReport->ais_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="ais_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('ais_keadaan', $lpiReport->ais_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('ais_keadaan', $lpiReport->ais_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>GPS</td>
                                                                    <td>
                                                                        <select class="form-select" name="gps_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('gps_status', $lpiReport->gps_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('gps_status', $lpiReport->gps_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="gps_kuantiti" min="0" value="{{ old('gps_kuantiti', $lpiReport->gps_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="gps_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('gps_keadaan', $lpiReport->gps_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('gps_keadaan', $lpiReport->gps_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                        <h5 class="mb-3"><b>Dan Keselamatan</b></h5>
                                                        <table class="table table-bordered mb-4">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Alatan</th>
                                                                    <th>Status</th>
                                                                    <th>Kuantiti</th>
                                                                    <th>Keadaan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Pelampung keselamatan</td>
                                                                    <td>
                                                                        <select class="form-select" name="pelampung_keselamatan_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('pelampung_keselamatan_status', $lpiReport->pelampung_keselamatan_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('pelampung_keselamatan_status', $lpiReport->pelampung_keselamatan_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="pelampung_keselamatan_kuantiti" min="0" value="{{ old('pelampung_keselamatan_kuantiti', $lpiReport->pelampung_keselamatan_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="pelampung_keselamatan_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('pelampung_keselamatan_keadaan', $lpiReport->pelampung_keselamatan_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('pelampung_keselamatan_keadaan', $lpiReport->pelampung_keselamatan_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Boya keselamatan</td>
                                                                    <td>
                                                                        <select class="form-select" name="boya_keselamatan_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('boya_keselamatan_status', $lpiReport->boya_keselamatan_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('boya_keselamatan_status', $lpiReport->boya_keselamatan_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="boya_keselamatan_kuantiti" min="0" value="{{ old('boya_keselamatan_kuantiti', $lpiReport->boya_keselamatan_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="boya_keselamatan_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('boya_keselamatan_keadaan', $lpiReport->boya_keselamatan_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('boya_keselamatan_keadaan', $lpiReport->boya_keselamatan_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Alat pemadam api</td>
                                                                    <td>
                                                                        <select class="form-select" name="alat_pemadam_api_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('alat_pemadam_api_status', $lpiReport->alat_pemadam_api_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('alat_pemadam_api_status', $lpiReport->alat_pemadam_api_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="alat_pemadam_api_kuantiti" min="0" value="{{ old('alat_pemadam_api_kuantiti', $lpiReport->alat_pemadam_api_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="alat_pemadam_api_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('alat_pemadam_api_keadaan', $lpiReport->alat_pemadam_api_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('alat_pemadam_api_keadaan', $lpiReport->alat_pemadam_api_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Rakit keselamatan</td>
                                                                    <td>
                                                                        <select class="form-select" name="rakit_keselamatan_status">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="1" {{ old('rakit_keselamatan_status', $lpiReport->rakit_keselamatan_status ?? '')=='1'?'selected':'' }}>Ada</option>
                                                                            <option value="0" {{ old('rakit_keselamatan_status', $lpiReport->rakit_keselamatan_status ?? '')=='0'?'selected':'' }}>Tiada</option>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="number" class="form-control" name="rakit_keselamatan_kuantiti" min="0" value="{{ old('rakit_keselamatan_kuantiti', $lpiReport->rakit_keselamatan_kuantiti ?? '') }}"></td>
                                                                    <td>
                                                                        <select class="form-select" name="rakit_keselamatan_keadaan">
                                                                            <option value="">Sila pilih</option>
                                                                            <option value="baik" {{ old('rakit_keselamatan_keadaan', $lpiReport->rakit_keselamatan_keadaan ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                            <option value="rosak" {{ old('rakit_keselamatan_keadaan', $lpiReport->rakit_keselamatan_keadaan ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                        </select>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="butiran-pemeriksaan" role="tabpanel" aria-labelledby="butiran-pemeriksaan-tab">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <table class="table table-bordered mb-4">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th style="width:40%">Item Pemeriksaan</th>
                                                                        <th style="width:20%">Status</th>
                                                                        <th>Catatan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr>
                                                                        <td>Keadaan vesel</td>
                                                                        <td>
                                                                            <select class="form-select" name="keadaan_vesel">
                                                                                <option>Sila pilih</option>
                                                                                <option value="baik" {{ old('keadaan_vesel', $lpiReport->keadaan_vesel ?? '')=='baik'?'selected':'' }}>Baik</option>
                                                                                <option value="rosak" {{ old('keadaan_vesel', $lpiReport->keadaan_vesel ?? '')=='rosak'?'selected':'' }}>Rosak</option>
                                                                                <option value="lain" {{ old('keadaan_vesel', $lpiReport->keadaan_vesel ?? '')=='lain'?'selected':'' }}>Lain-lain</option>
                                                                            </select>
                                                                        </td>
                                                                        <td><input type="text" class="form-control" name="keadaan_vesel_catatan" value="{{ old('keadaan_vesel_catatan', $lpiReport->keadaan_vesel_catatan ?? '') }}" placeholder="Catatan ..."></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Asal vesel</td>
                                                                        <td>
                                                                            <select class="form-select" name="asal_vesel">
                                                                                <option>Sila pilih</option>
                                                                                <option value="tempatan" {{ old('asal_vesel', $lpiReport->asal_vesel ?? '')=='tempatan'?'selected':'' }}>Tempatan</option>
                                                                                <option value="import" {{ old('asal_vesel', $lpiReport->asal_vesel ?? '')=='import'?'selected':'' }}>Import</option>
                                                                            </select>
                                                                        </td>
                                                                        <td><input type="text" class="form-control" name="asal_vesel_catatan" value="{{ old('asal_vesel_catatan', $lpiReport->asal_vesel_catatan ?? '') }}" placeholder="Catatan ..."></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Jenis kulit</td>
                                                                        <td>
                                                                            <select class="form-select" name="jenis_kulit">
                                                                                <option>Sila pilih</option>
                                                                                <option value="kayu" {{ old('jenis_kulit', $lpiReport->jenis_kulit ?? '')=='kayu'?'selected':'' }}>Kayu</option>
                                                                                <option value="fiber" {{ old('jenis_kulit', $lpiReport->jenis_kulit ?? '')=='fiber'?'selected':'' }}>Fiber</option>
                                                                                <option value="besi" {{ old('jenis_kulit', $lpiReport->jenis_kulit ?? '')=='besi'?'selected':'' }}>Besi</option>
                                                                            </select>
                                                                        </td>
                                                                        <td><input type="text" class="form-control" name="jenis_kulit_catatan" value="{{ old('jenis_kulit_catatan', $lpiReport->jenis_kulit_catatan ?? '') }}" placeholder="Catatan ..."></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Tarikh pemeriksaan</td>
                                                                        <td colspan="2"><input type="date" class="form-control" name="tarikh_pemeriksaan" value="{{ old('tarikh_pemeriksaan', $lpiReport->tarikh_pemeriksaan ?? '') }}"></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Lokasi</td>
                                                                        <td colspan="2"><input type="text" class="form-control" name="lokasi" value="{{ old('lokasi', $lpiReport->lokasi ?? '') }}" placeholder="Lokasi ..."></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Borang kehadiran</td>
                                                                        <td colspan="2">
                                                                            @if(!empty($lpiReport->borang_kehadiran))
                                                                                <a href="{{ asset('storage/'.$lpiReport->borang_kehadiran) }}" target="_blank">Lihat Fail</a><br>
                                                                            @endif
                                                                            <input type="file" class="form-control" name="borang_kehadiran">
                                                                        </td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="tab-pane fade" id="gambar-pemeriksaan" role="tabpanel" aria-labelledby="gambar-pemeriksaan-tab">
                                                    <div class="row mb-3">
                                                        <div class="col-12">
                                                            <!-- Gambar Vessel -->
                                                            <div class="mb-3">
                                                                <div class="bg-primary p-2 mb-2" style="color:white;"><b>Gambar Vessel</b></div>
                                                                <table class="table table-bordered">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>Gambar Sisi Kiri<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_sisi_kiri))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_sisi_kiri) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_sisi_kiri">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Keseluruhan<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_keseluruhan))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_keseluruhan) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_keseluruhan">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Sisi Kanan</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_sisi_kanan))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_sisi_kanan) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_sisi_kanan">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Hadapan</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_hadapan))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_hadapan) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_hadapan">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Belakang</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_belakang))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_belakang) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_belakang">
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <!-- Gambar Enjin -->
                                                            <div class="mb-3">
                                                                <div class="bg-primary p-2 mb-2" style="color:white;"><b>Gambar Enjin</b></div>
                                                                <table class="table table-bordered">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>Gambar Enjin<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_enjin))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_enjin) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_enjin">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar No. Enjin<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_no_enjin))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_no_enjin) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_no_enjin">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Penanda Enjin Vesel (PEV)</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_pev))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_pev) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_pev">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar Turbo</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_turbo))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_turbo) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_turbo">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar <i>Generator</i></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_generator))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_generator) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_generator">
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            <!-- Gambar Alat Keselamatan -->
                                                            <div class="mb-3">
                                                                <div class="bg-primary p-2 mb-2" style="color:white;"><b>Gambar Alat Keselamatan</b></div>
                                                                <table class="table table-bordered">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>Gambar Alat Keselamatan<span class="text-danger">*</span><br><span class="text-danger" style="font-size:0.9em;">Kumpul alat setempat dan tangkap gambar</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_alat_keselamatan))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_alat_keselamatan) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_alat_keselamatan">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar MTU</td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_mtu))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_mtu) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_mtu">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar AIS<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_ais))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_ais) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_ais">
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Gambar QR Code<span class="text-danger">*</span></td>
                                                                            <td>
                                                                                @if(!empty($lpiReport->gambar_qr_code))
                                                                                    <a href="{{ asset('storage/'.$lpiReport->gambar_qr_code) }}" target="_blank">Lihat Fail</a><br>
                                                                                @endif
                                                                                <input type="file" class="form-control" name="gambar_qr_code">
                                                                            </td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end mt-4">
                                                @unless(!isset($isReadOnlyLpi) || $isReadOnlyLpi)
                                                <button type="submit" class="btn btn-primary me-2" title="Simpan">
                                                    <i class="fa fa-save me-1"></i> Simpan
                                                </button>
                                                <button id="btnHantarLPI" type="submit" name="action" value="hantar" class="btn btn-success me-2 d-none" title="Hantar">
                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                </button>
                                                @endunless
                                                <button type="button" class="btn btn-primary laporan-next-tab-btn" title="Seterusnya">
                                                    <i class="fa fa-arrow-right me-1"></i> Seterusnya
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            @endif
                            <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <h4 class="mb-1">Status Permohonan</h4>
                                        <p class="text-muted mb-0">Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat</p>
                                    </div>
                                    <a href="{{ route('vessel.vessel-change-request.print-status', $application->id) }}" class="btn btn-primary" title="Cetak Status Permohonan">
                                        <i class="fa fa-print me-1"></i> Cetak
                                    </a>
                                </div>
                                
                                @php
                                    $statusLabels = [
                                        'submitted' => 'HANTAR PERMOHONAN',
                                        'reviewed_by_ppl' => 'SEMAKAN DOKUMEN',
                                        'reviewed_by_kcl' => 'SEMAKAN DOKUMEN',
                                        'reviewed_by_pk' => 'SEMAKAN DOKUMEN',
                                        'set_tarikh_lpi' => 'TETAPKAN TARIKH PEMERIKSAAN LPI',
                                        'sahkan_tarikh_lpi' => 'SAHKAN TARIKH PEMERIKSAAN LPI',
                                        'tarikh_periksa_lpi' => 'JADUAL PEMERIKSAAN',
                                        'laporan_lpi' => 'LAPORAN PEMERIKSAAN LPI',
                                        'review_lpi' => 'SEMAKAN LAPORAN LPI',
                                        'input_ssd_lama' => 'INPUT MAKLUMAT LESEN & GERAN (LAMA)',
                                        'input_resit' => 'TERIMAAN BAYARAN',
                                        'input_ssd_cetak_lesen' => 'PENGESAHAN BAYARAN',
                                        'selesai' => 'SELESAI PERMOHONAN',
                                    ];
                                    
                                    $roleLabels = [
                                        'submitted' => 'OLEH PEMOHON',
                                        'reviewed_by_ppl' => 'OLEH PPL/PPT/PPLD',
                                        'reviewed_by_kcl' => 'OLEH KCL/KCLD/KCT',
                                        'reviewed_by_pk' => 'OLEH PK(SPT)',
                                        'set_tarikh_lpi' => 'OLEH PEMOHON',
                                        'sahkan_tarikh_lpi' => 'OLEH FA (D)',
                                        'tarikh_periksa_lpi' => 'OLEH KDP',
                                        'laporan_lpi' => 'OLEH FA (D)',
                                        'review_lpi' => 'OLEH KDP',
                                        'input_ssd_lama' => 'OLEH KDP',
                                        'input_resit' => 'OLEH FA (D)',
                                        'input_ssd_cetak_lesen' => 'OLEH KDP',
                                        'selesai' => 'OLEH SISTEM',
                                    ];
                                @endphp
                                
                                @php $statusIndex = 0; @endphp
                                @foreach($statuses as $status)
                                    @php $statusIndex++; @endphp
                                                    @php
                                                        $statusKey = is_string($status->keputusan)
                                                            ? strtolower(class_basename($status->keputusan))
                                                            : $status->keputusan;
                                        $statusLabel = $statusLabels[$statusKey] ?? strtoupper(str_replace('_', ' ', $statusKey));
                                        $roleLabel = $roleLabels[$statusKey] ?? '';
                                        $isLast = $statusIndex === count($statuses);
                                        $collapseId = 'statusCollapse' . $statusIndex;
                                                    @endphp
                                    
                                    <div class="card mb-3 border">
                                        <div class="card-header bg-white border-bottom" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $statusIndex === 1 ? 'true' : 'false' }}">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        <strong style="font-size: 1.1em;">{{ $statusLabel }}</strong>
                                                        @if($roleLabel)
                                                            <span style="font-size: 0.9em; color: #666; font-weight: normal; margin-left: 8px;">
                                                                {{ $roleLabel }}
                                                            </span>
                                                        @endif
                                                </div>
                                            </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="text-muted me-3" style="font-size: 0.9em;">
                                                        {{ \Carbon\Carbon::parse($status->created_at)->format('d M Y, H:i A') }}
                                                    </div>
                                                    <div class="border rounded d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                                        <i class="fa fa-chevron-down" style="font-size: 12px;"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="collapse {{ $statusIndex === 1 ? 'show' : '' }}" id="{{ $collapseId }}">
                                            <div class="card-body">
                                            <div class="row mb-2">
                                                    <div class="col-md-2"><strong>Status</strong></div>
                                                    <div class="col-md-10">
                                                        <!-- <span class="badge bg-success" style="font-size: 1em;"> -->
                                                            : {{ $statusLabel }}
                                                        <!-- </span> -->
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-2"><strong>Ulasan</strong></div>
                                                <div class="col-md-10">: {{ $status->ulasan ?: '-' }}</div>
                                            </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-2"><strong>Nama</strong></div>
                                                    <div class="col-md-10">: {{ $status->user->name ?? '-' }}</div>
                                            </div>
                                            <div class="text-end">
                                                    <!-- <a href="#" class="btn btn-secondary btn-sm" title="Lihat Lagi">
                                                        <i class="fa fa-search me-1"></i> Lihat Lagi
                                                    </a> -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                <div class="d-flex justify-content-center mt-4">
                                    <a href="{{ route('vessel.vessel-change-request') }}" class="btn btn-dark me-2" title="Kembali">
                                        <i class="fa fa-arrow-left me-1"></i> Kembali
                                    </a>
                                    <button type="button" class="btn btn-primary me-2" disabled title="Simpan">
                                        <i class="fa fa-save me-1"></i> Simpan
                                    </button>
                                    @if(($role->name ?? '') === 'Pemohon' && (int)($application->workflow_negative ?? 0) === 1 && ($application->workflow_step ?? 'submitted') === 'submitted')
                                        <form method="POST" action="{{ route('vessel.vessel-change-request.resubmit', $application->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success" title="Hantar Semula">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar Semula
                                            </button>
                                        </form>
                                    @else
                                    <button type="button" class="btn btn-primary next-tab-btn" title="Seterusnya">
                                        <i class="fa fa-arrow-right me-1"></i> Seterusnya
                                    </button>
                                    @endif
                                </div>
                            </div>
                            @if($canShowTindakan)
                            <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                                @if($role->name === 'Pemohon' && $application->workflow_step === 'set_tarikh_lpi')
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.settarikhlpi', $application->id) }}">
                                    @csrf
                                    <div class="mb-3">
                                            <label class="form-label"><b>Cadangan Tarikh Pemeriksaan</b></label>
                                            <input type="date" name="tarikh_cadangan" class="form-control" value="{{ old('tarikh_cadangan', $application->tarikh_periksa_lpi ? $application->tarikh_periksa_lpi->format('Y-m-d') : '') }}" required>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                @elseif($application->workflow_step === 'reviewed_by_ppl' && in_array($role->name, ['PPL','PPT','PPLD']))
                                <form method="POST" action="{{ route('vessel.vessel-change-request.updatetindakan', $application->id) }}">
                                    @csrf
                                    <div class="mb-3">
                                            <label class="form-label"><b>Semakan Permohonan (PPL/PPT/PPLD)</b></label><br>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="ppl_lengkap" value="lengkap" required>
                                                <label class="form-check-label" for="ppl_lengkap">Lengkap</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="ppl_tidak_lengkap" value="tidak_lengkap" required>
                                                <label class="form-check-label" for="ppl_tidak_lengkap">Tidak Lengkap</label>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                @elseif($application->workflow_step === 'reviewed_by_kcl' && in_array($role->name, ['KCL','KCLD','KCT']))
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatetindakan', $application->id) }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label"><b>Semakan Permohonan (KCL/KCLD/KCT)</b></label><br>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="kcl_lengkap" value="lengkap" required>
                                                <label class="form-check-label" for="kcl_lengkap">Lengkap</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="kcl_tidak_lengkap" value="tidak_lengkap" required>
                                                <label class="form-check-label" for="kcl_tidak_lengkap">Tidak Lengkap</label>
                                        </div>
                                    </div>
                                        <div class="mb-3">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                                        </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                @elseif($application->workflow_step === 'reviewed_by_pk' && ($role->name === 'PK(SPT)'))
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatetindakan', $application->id) }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label"><b>Semakan Permohonan (PK/SPT)</b></label><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="pk_lengkap" value="lengkap" required onchange="toggleKeputusan()">
                                                <label class="form-check-label" for="pk_lengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="pk_tidak_lengkap" value="tidak_lengkap" required onchange="toggleKeputusan()">
                                                <label class="form-check-label" for="pk_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                        <div class="mb-3" id="keputusan-section" style="display: none;">
                                            <label class="form-label"><b>Keputusan</b></label><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="pk_lulus" value="1">
                                                <label class="form-check-label" for="pk_lulus">Lulus</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="pk_tidak_lulus" value="0">
                                                <label class="form-check-label" for="pk_tidak_lulus">Tidak Lulus</label>
                                            </div>
                                        </div>
                                    <div class="mb-3">
                                        <label class="form-label"><b>Ulasan</b></label>
                                        <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                                    </div>
                                    <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                    </div>
                                </form>
                                @elseif($role->name === 'FA (D)' && $application->workflow_step === 'sahkan_tarikh_lpi')
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.sahkantarikhlpi', $application->id) }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label"><b>Tarikh Dipilih Pemohon</b></label>
                                            <input type="date" name="tarikh_pemeriksaan" class="form-control" value="{{ $application->tarikh_periksa_lpi ? $application->tarikh_periksa_lpi->format('Y-m-d') : '' }}" required>
                            </div>
                                        <div class="mb-3">
                                            <label class="form-label"><b>Keputusan</b></label><br>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="tarikh_lulus" value="lulus">
                                                <label class="form-check-label" for="tarikh_lulus">Sahkan</label>
                        </div>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="tarikh_tidak" value="tidak_lulus">
                                                <label class="form-check-label" for="tarikh_tidak">Hantar Balik</label>
                            </div>
                    </div>
                                    <div class="mb-3">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                    </div>
                                    </form>
                                @elseif($application->workflow_step === 'tarikh_periksa_lpi' && in_array($role->name, ['KDP','FA (D)']))
                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatetarikhpemeriksaan', $application->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <div class="col-md-6">
                                                <label class="form-label"><b>Tarikh Pemeriksaan</b></label>
                                                <input type="date" class="form-control" name="tarikh_pemeriksaan" value="{{ $application->tarikh_periksa_lpi ? $application->tarikh_periksa_lpi->format('Y-m-d') : '' }}" required>
                            </div>
                        </div>
                                        <div class="mb-3">
                                            <label class="form-label"><b>Keputusan</b></label><br>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="tarikh_sahkan" value="lulus">
                                                <label class="form-check-label" for="tarikh_sahkan">Sahkan</label>
                            </div>
                                        <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="keputusan" id="tarikh_hantar_semula" value="tidak_lulus">
                                                <label class="form-check-label" for="tarikh_hantar_semula">Hantar Semula</label>
                                        </div>
                                    </div>
                                        <div class="mb-3">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                        </div>
                                    </form>
                                @elseif($role->name === 'KDP' && in_array($application->workflow_step, ['set_tarikh_lpi','sahkan_tarikh_lpi']))
                                    <div class="alert alert-info">Tarikh pemeriksaan (cadangan): <b>{{ $application->tarikh_periksa_lpi ? $application->tarikh_periksa_lpi->format('d/m/Y') : 'Tiada tarikh dipilih' }}</b></div>
                                @elseif($application->workflow_step === 'laporan_lpi' && $role->name === 'FA (D)')
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatetindakan', $application->id) }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label"><b>Semakan Laporan LPI</b></label><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="lpi_lengkap" value="lengkap">
                                                <label class="form-check-label" for="lpi_lengkap">Lengkap</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="lpi_tidak_lengkap" value="tidak_lengkap">
                                                <label class="form-check-label" for="lpi_tidak_lengkap">Tidak Lengkap</label>
                                            </div>
                                        </div>
                                    <div class="mb-3">
                                        <label class="form-label"><b>Ulasan</b></label>
                                        <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                                    </div>
                                    <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                        </div>
                    </form>
                                @elseif($application->workflow_step === 'review_lpi' && $role->name === 'KDP')
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatetindakan', $application->id) }}">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label"><b>Semakan Laporan LPI</b></label><br>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="kdp_lengkap" value="lengkap">
                                                <label class="form-check-label" for="kdp_lengkap">Lengkap</label>
                </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="kdp_tidak_lengkap" value="tidak_lengkap">
                                                <label class="form-check-label" for="kdp_tidak_lengkap">Tidak Lengkap</label>
                        </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="semakan" id="kdp_bukan_asal" value="bukan_asal">
                                                <label class="form-check-label" for="kdp_bukan_asal">Bukan Vesel Asal</label>
                            </div>
                    </div>
                                        <div class="mb-3">
                                            <label class="form-label"><b>Ulasan</b></label>
                                            <textarea class="form-control" name="ulasan" rows="4" placeholder="Enter..."></textarea>
                </div>
                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                    </div>
                                    </form>
                                @elseif($application->workflow_step === 'input_resit' && $role->name === 'FA (D)')
                                    <div class="mb-4">
                                        <h4 class="mb-1">Tindakan: Rekod Resit</h4>
                                        <p class="text-muted mb-0">Rekod nombor resit, tarikh, jumlah dan senarai item (draf, belum simpan ke pelayan).</p>
                                    </div>
                                    <hr>
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updateresit', $application->id) }}" enctype="multipart/form-data" id="resitForm">
                                        @csrf
                                        
                                        <div class="mb-4">
                                            <h5 class="fw-bold">Butiran Resit</h5>
                                            <hr>
                                            <table class="table table-bordered mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 30%; background-color: #e6e6ff; color: #333;">
                                                            No. Resit <span class="text-danger">*</span>
                                                        </td>
                                                        <td style="background-color: white;">
                                                            <input type="text" class="form-control" name="resit_no" value="{{ old('resit_no', $application->resit_no ?? '') }}" required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold" style="background-color: #e6e6ff; color: #333;">
                                                            Tarikh Resit <span class="text-danger">*</span>
                                                        </td>
                                                        <td style="background-color: white;">
                                                            <input type="date" class="form-control" name="resit_date" value="{{ old('resit_date', $application->resit_date ?? '') }}" required>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold" style="background-color: #e6e6ff; color: #333;">
                                                            Lampiran Resit <span class="text-danger">*</span>
                                                        </td>
                                                        <td style="background-color: white;">
                                                            <input type="file" class="form-control" name="resit_file" accept=".jpg,.jpeg,.png,.pdf" {{ empty($application->resit_file) ? 'required' : '' }}>
                                                            <div class="form-text mt-2">
                                                                JPG, JPEG, PNG atau PDF. Saiz maksimum: 10MB<br>
                                                                Nota: Fail tidak disimpan ke pelayan dalam mod draf dan tidak dipulihkan selepas refresh.
                                                            </div>
                                                            @if(!empty($application->resit_file))
                                                                <a href="{{ asset('storage/'.$application->resit_file) }}" target="_blank" class="d-inline-block mt-2">Lihat Fail</a>
                @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold" style="background-color: #e6e6ff; color: #333;">
                                                            Jumlah (RM) <span class="text-danger">*</span>
                                                        </td>
                                                        <td style="background-color: white;">
                                                            <input type="text" class="form-control" id="totalAmount" readonly value="0.00">
                                                            <div class="form-text">Jumlah dikira daripada senarai item di bawah.</div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h5 class="fw-bold mb-1">Senarai Item</h5>
                                                    <small class="text-muted">Tambah setiap item resit bersama amaun (RM). Anda boleh padam item jika tersalah.</small>
                                                    <hr>
                    </div>
                                                <button id="btnAddItem" class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#addItemModal">
                                                    <i class="fa fa-plus"></i> Tambah Item
                                                </button>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered mb-0" id="resitItemsTable">
                                                    <thead>
                                                        <tr>
                                                            <th class="fw-bold" style="width:80px; background-color: #e6e6ff; color: #333;">Bil.</th>
                                                            <th class="fw-bold" style="background-color: #e6e6ff; color: #333;">Item / Perihal</th>
                                                            <th class="fw-bold" style="width:180px; background-color: #e6e6ff; color: #333;">Amaun (RM)</th>
                                                            <th class="fw-bold" style="width:140px; background-color: #e6e6ff; color: #333;">Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                        <tbody>
                                                            @php
                                                                $items = old('items');
                                                                if ($items === null) {
                                                                    $items = [];
                                                                    if (!empty($application->resit_items)) {
                                                                        $decoded = json_decode($application->resit_items, true);
                                                                        if (is_array($decoded) && !empty($decoded)) { $items = $decoded; }
                                                                    }
                                                                }
                                                                $options = ['Geran','Lesen','Lain-lain'];
                                                            @endphp
                                                            @forelse($items as $index => $item)
                                                                <tr>
                                                                    <td class="text-center">{{ $index + 1 }}</td>
                                                                    <td>
                                                                        <input type="text" class="form-control" name="items[{{ $index }}][name]" value="{{ $item['name'] ?? '' }}" required>
                                                                    </td>
                                                                    <td>
                                                                        <input type="number" step="0.01" min="0" class="form-control amount-input" name="items[{{ $index }}][amount]" value="{{ isset($item['amount']) ? number_format((float)$item['amount'], 2, '.', '') : '' }}" required>
                                                                    </td>
                                                                    <td class="text-center">
                                                                        <button type="button" class="btn btn-sm btn-danger" onclick="removeItemRow(this)"><i class="fa fa-trash"></i></button>
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                                <tr class="resit-items-empty"><td colspan="4" class="text-center text-muted">Tiada item ditambah.</td></tr>
                                                            @endforelse
                                                        </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-primary me-2" title="Simpan">
                                                <i class="fa fa-save me-1"></i> Simpan
                                            </button>
                                            <button type="submit" name="action" value="hantar" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                                        </div>
                                    </form>
                                    
                                    <!-- Add Item Modal -->
                                    <div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="addItemModalLabel">Tambah Item</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form id="addItemForm">
                                                        <div class="mb-3">
                                                            <label for="itemName" class="form-label">Item / Perihal <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="itemName" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="itemAmount" class="form-label">Amaun (RM) <span class="text-danger">*</span></label>
                                                            <input type="number" step="0.01" min="0" class="form-control" id="itemAmount" required>
                                                        </div>
                                                    </form>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="button" class="btn btn-primary" id="confirmAddItem">Tambah</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($application->workflow_step === 'input_ssd_lama')
                                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatessdlama', $application->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title mb-3">Maklumat Vesel</h6>
                                        <hr class="mt-0">
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <strong>No. Vesel:</strong><br>
                                                {{ $application->no_pendaftaran_vesel ?? 'N/A' }}
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <strong>Nama Pemilik:</strong><br>
                                                {{ $application->nama_pemilik ?? 'N/A' }}
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <strong>Jenis Permohonan:</strong><br>
                                                {{ $application->jenis_permohonan ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                                <label class="form-label"><b>No. Siri SSD Lesen</b></label>
                                                <input type="text" class="form-control" name="ssd_lesen_lama" value="{{ old('ssd_lesen_lama', $application->ssd_lesen_lama ?? '') }}" placeholder="Enter...">
                            </div>
                            <div class="col-md-6">
                                                <label class="form-label"><b>No. Siri SSD Geran</b></label>
                                                <input type="text" class="form-control" name="ssd_geran_lama" value="{{ old('ssd_geran_lama', $application->ssd_geran_lama ?? '') }}" placeholder="Enter...">
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mt-4">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success" title="Hantar">
                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                            </button>
                        </div>
                    </form>
                                @elseif($application->workflow_step === 'input_ssd_cetak_lesen' && $role->name === 'KDP')
                    <form method="POST" action="{{ route('vessel.vessel-change-request.updatepengesahanbayaran', $application->id) }}">
                        @csrf
                            <div class="mb-3"><b>Senarai Bayaran Diterima:</b></div>
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th style="width:80px;">Bil</th>
                                            <th>No Resit</th>
                                            <th>Item Bayaran</th>
                                            <th style="width:160px;">RM</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $items = [];
                                            if (!empty($application->resit_items)) {
                                                $decoded = json_decode($application->resit_items, true);
                                                if (is_array($decoded)) { $items = $decoded; }
                                            }
                                            $total = 0;
                                        @endphp
                                        @forelse($items as $i => $item)
                                            @php $total += (float)($item['amount'] ?? 0); @endphp
                                            <tr>
                                                <td class="text-center">{{ $i + 1 }}</td>
                                                <td>
                                                    @if(!empty($application->resit_no))
                                                        <a href="#">{{ $application->resit_no }}</a>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ strtoupper($item['name'] ?? '-') }}</td>
                                                <td>{{ number_format((float)($item['amount'] ?? 0), 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted">Tiada bayaran direkodkan.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label"><b>Nama Pembayar</b></label>
                                    <input type="text" class="form-control" value="{{ $application->nama_pemilik }}" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><b>Jumlah Bayaran (RM)</b></label>
                                    <input type="text" class="form-control" value="{{ number_format($total, 2) }}" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><b>Pengesahan Bayaran:</b></label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pengesahan" id="pengesahan_lengkap" value="lengkap">
                                    <label class="form-check-label" for="pengesahan_lengkap">Lengkap</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="pengesahan" id="pengesahan_tidak" value="tidak_lengkap">
                                    <label class="form-check-label" for="pengesahan_tidak">Tidak Lengkap</label>
                                </div>
                            </div>

                            <div id="sectionBaru" class="d-none">
                                <hr>
                                <div class="mb-2"><b>Input Maklumat Lesen & Geran (Baru)</b></div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><b>No. Siri SSD Lesen</b></label>
                                        <input type="text" class="form-control" name="ssd_lesen_baru" value="{{ old('ssd_lesen_baru', $application->ssd_lesen_baru ?? '') }}" placeholder="Enter...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><b>No. Siri SSD Geran</b></label>
                                        <input type="text" class="form-control" name="ssd_geran_baru" value="{{ old('ssd_geran_baru', $application->ssd_geran_baru ?? '') }}" placeholder="Enter...">
                                    </div>
                                </div>
                                <div class="mb-2"><b>Cetakan</b></div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label"><b>Nombor PIN</b></label>
                                        <input type="text" class="form-control" name="cetakan_pin" value="{{ old('cetakan_pin', $application->cetakan_pin ?? '') }}" placeholder="000000" maxlength="6" pattern="\d{6}" title="Masukkan 6 digit PIN">
                                    </div>
                                </div>
                                <div class="alert alert-warning"><b>Perhatian!</b> Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD</div>
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <label class="form-label"><b>No. SSD Kad Pendaftaran Nelayan Baru</b></label>
                                        <input type="text" class="form-control" name="ssd_kad_nelayan_baru" value="{{ old('ssd_kad_nelayan_baru', $application->ssd_kad_nelayan_baru ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><b>Ulasan</b></label>
                                <textarea name="ulasan" class="form-control" rows="4" placeholder="Enter..."></textarea>
                            </div>

                            <div class="d-flex justify-content-center">
                                            <a href="{{ route('vessel.vessel-change-request.view', $application->id) }}" class="btn btn-dark me-2" title="Kembali">
                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                            </a>
                                            <button type="submit" class="btn btn-success">Hantar</button>
                        </div>
                    </form>
                @endif
                    </div>
                                    @endif
                                </div>
                        <!-- <div class="row mt-4">
                            <div class="col-12 d-flex justify-content-center">
                                <a href="{{ route('vessel.vessel-change-request') }}" class="btn btn-secondary me-2">Kembali</a>
                                <button class="btn btn-light me-2" disabled>Simpan</button>
                                <button class="btn btn-primary">Seterusnya</button>
                            </div>
                        </div> -->
                            </div>
                            </div>
                @if(false)
                @endif


                
            </div>
        </div>
    </div>
@endsection
@push('scripts')
<script>
    const isReadOnlyLpi = {{ $application->workflow_step === 'review_lpi' ? 'true' : 'false' }};
    document.addEventListener('DOMContentLoaded', function () {
        // Next tab button logic for main nav-tabs (scoped to #lpiTabs)
        document.querySelectorAll('.next-tab-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var activeTab = document.querySelector('#lpiTabs .nav-link.active');
                if (activeTab) {
                    var nextTab = activeTab.parentElement.nextElementSibling;
                    if (nextTab && nextTab.querySelector('.nav-link')) {
                        nextTab.querySelector('.nav-link').click();
                    }
                }
            });
        });

        // Next tab button logic for Laporan Pemeriksaan LPI inner tabs
        document.querySelectorAll('.laporan-next-tab-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                // Only target the Laporan Pemeriksaan LPI tab group
                var laporanTabs = document.querySelectorAll('#lpiInnerTabs .nav-link');
                var activeTab = null;
                laporanTabs.forEach(function(tab) {
                    if (tab.classList.contains('active')) {
                        activeTab = tab;
                    }
                });
                if (activeTab) {
                    var nextTab = activeTab.parentElement.nextElementSibling;
                    if (nextTab && nextTab.querySelector('.nav-link')) {
                        nextTab.querySelector('.nav-link').click();
                    }
                }
            });
        });

        // Activate tab based on URL hash (try inner LPI tabs first, then main tabs)
        if (window.location.hash) {
            const innerTab = document.querySelector(`#lpiInnerTabs a[href="${window.location.hash}"]`);
            if (innerTab) {
                const bsInnerTab = new bootstrap.Tab(innerTab);
                bsInnerTab.show();
            } else {
                const mainTab = document.querySelector(`#lpiTabs a[href="${window.location.hash}"]`);
                if (mainTab) {
                    const bsMainTab = new bootstrap.Tab(mainTab);
                    bsMainTab.show();
                }
            }
        }

        // Toggle visibility of Hantar button based on active laporan tab (only when not read-only)
        function toggleHantarButton() {
            const hantarBtn = document.getElementById('btnHantarLPI');
            if (!hantarBtn) return;
            if (isReadOnlyLpi) {
                hantarBtn.classList.add('d-none');
                return;
            }
            const activePane = document.querySelector('#lpiInnerTabsContent .tab-pane.show.active');
            if (activePane && activePane.id === 'gambar-pemeriksaan') {
                hantarBtn.classList.remove('d-none');
            } else {
                hantarBtn.classList.add('d-none');
            }
        }
        // initial call
        toggleHantarButton();
        // listen for tab changes
        const laporanTabs = document.querySelectorAll('#lpiInnerTabs a[data-bs-toggle="tab"]');
        laporanTabs.forEach(tab => {
            tab.addEventListener('shown.bs.tab', toggleHantarButton);
        });

        // If read-only, disable all fields inside the Laporan LPI form but keep tab navigation and next button usable
        if (isReadOnlyLpi) {
            const lpiForm = document.getElementById('lpiForm');
            if (lpiForm) {
                const controls = lpiForm.querySelectorAll('input, select, textarea, button');
                controls.forEach(ctrl => {
                    if (ctrl.classList.contains('laporan-next-tab-btn')) return;
                    if (ctrl.type === 'button' || ctrl.type === 'submit') {
                        ctrl.disabled = true;
                        return;
                    }
                    if (ctrl.matches('select') || ctrl.type === 'file' || ctrl.type === 'checkbox' || ctrl.type === 'radio') {
                        ctrl.disabled = true;
                    } else if (ctrl.matches('input, textarea')) {
                        ctrl.readOnly = true;
                    }
                });
            }
        }

        // Show/hide new SSD + Cetakan section when pengesahan is lengkap
        const lengkapRadio = document.getElementById('pengesahan_lengkap');
        const tidakRadio = document.getElementById('pengesahan_tidak');
        const sectionBaru = document.getElementById('sectionBaru');
        function toggleSectionBaru() {
            if (!sectionBaru) return;
            if (lengkapRadio && lengkapRadio.checked) {
                sectionBaru.classList.remove('d-none');
            } else {
                sectionBaru.classList.add('d-none');
            }
        }
        if (lengkapRadio && tidakRadio) {
            lengkapRadio.addEventListener('change', toggleSectionBaru);
            tidakRadio.addEventListener('change', toggleSectionBaru);
            toggleSectionBaru();
        }
    });

    // Dynamic add rows for Support Documents (Pemohon)
    (function() {
        const btn = document.getElementById('btnAddSupportDoc');
        const container = document.getElementById('supportDocsInputs');
        const table = document.getElementById('supportDocsTable');
        const tbody = table ? table.querySelector('tbody') : null;
        if (!btn || !container) return;
        btn.addEventListener('click', function() {
            if (!tbody) return;
            const isEmpty = tbody.querySelector('.docs-empty');
            if (isEmpty) isEmpty.remove();
            const idx = tbody.querySelectorAll('tr').length;
            const tr = document.createElement('tr');
            tr.className = 'doc-input-row';
            tr.innerHTML = `
                <td class="text-center"></td>
                <td><input type="text" name="docs[${idx}][name]" class="form-control" placeholder="Contoh: Fail Sokongan ${idx+1}" required></td>
                <td><input type="file" name="docs[${idx}][file]" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm" title="Buang"><i class="fa fa-trash"></i></button></td>`;
            tr.querySelector('button').addEventListener('click', function(){ tr.remove(); renumber(); });
            tbody.appendChild(tr);
            renumber();
        });
        function renumber(){
            if (!tbody) return;
            Array.from(tbody.children).forEach((row, i) => {
                const first = row.querySelector('td');
                if (first) first.textContent = String(i + 1);
            });
        }
        // Delegate delete for saved rows (uses fetch DELETE)
        if (tbody) {
            tbody.addEventListener('click', async function(e){
                const btn = e.target.closest('.btn-delete-doc');
                if (!btn) return;
                if (!confirm('Padam dokumen ini?')) return;
                const url = btn.getAttribute('data-url');
                try {
                    const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }, body: new URLSearchParams({_method:'DELETE'}) });
                    if (res.ok) { window.location.reload(); }
                } catch (err) { console.error(err); }
            });
        }
    })();

    // Helpers for input_resit section
    function removeItemRow(btn) {
        const row = btn.closest('tr');
        const tbody = row.parentElement;
        row.remove();
        if (tbody.children.length === 0) {
            const empty = document.createElement('tr');
            empty.className = 'resit-items-empty';
            empty.innerHTML = '<td colspan="4" class="text-center text-muted">Tiada item ditambah.</td>';
            tbody.appendChild(empty);
        } else {
            Array.from(tbody.children).forEach((tr, idx) => {
                const cell = tr.querySelector('td');
                if (cell) cell.textContent = String(idx + 1);
            });
        }
    }

    // Modal functionality for adding items
    const confirmAddItemBtn = document.getElementById('confirmAddItem');
    if (confirmAddItemBtn) {
        confirmAddItemBtn.addEventListener('click', function() {
            const itemName = document.getElementById('itemName').value.trim();
            const itemAmount = document.getElementById('itemAmount').value;
            
            if (!itemName || !itemAmount) {
                alert('Sila isi semua medan yang diperlukan.');
                return;
            }
            
            // Add item to table
            const table = document.getElementById('resitItemsTable');
            const tbody = table.querySelector('tbody');
            const isEmpty = tbody.querySelector('.resit-items-empty');
            if (isEmpty) isEmpty.remove();
            
            const currentIndex = tbody.querySelectorAll('tr').length;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="text-center"></td>
                <td>
                    <input type="text" class="form-control" name="items[${currentIndex}][name]" value="${itemName}" required>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" class="form-control amount-input" name="items[${currentIndex}][amount]" value="${itemAmount}" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeItemRow(this)"><i class="fa fa-trash"></i></button>
                </td>`;
            tbody.appendChild(tr);
            
            // Clear modal form
            document.getElementById('itemName').value = '';
            document.getElementById('itemAmount').value = '';
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('addItemModal'));
            modal.hide();
            
            // Update numbering and total
            renumberItems();
            calculateTotal();
        });
    }

    // Calculate total amount
    function calculateTotal() {
        const amountInputs = document.querySelectorAll('.amount-input');
        let total = 0;
        amountInputs.forEach(input => {
            const value = parseFloat(input.value) || 0;
            total += value;
        });
        const totalInput = document.getElementById('totalAmount');
        if (totalInput) {
            totalInput.value = total.toFixed(2);
        }
    }

    // Renumber items
    function renumberItems() {
        const tbody = document.querySelector('#resitItemsTable tbody');
        if (tbody) {
            Array.from(tbody.children).forEach((row, idx) => {
                const cell = row.querySelector('td');
                if (cell) cell.textContent = String(idx + 1);
            });
        }
    }

    // Add event listeners for amount calculation
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('resitItemsTable');
        if (table) {
            table.addEventListener('input', function(e) {
                if (e.target.classList.contains('amount-input')) {
                    calculateTotal();
                }
            });
            // Initial calculation
            calculateTotal();
        }
    });

    // Remove item row function
    window.removeItemRow = function(button) {
        const row = button.closest('tr');
        row.remove();
        renumberItems();
        calculateTotal();
    }

    // Toggle Keputusan section based on Semakan Permohonan selection
    function toggleKeputusan() {
        const lengkapRadio = document.getElementById('pk_lengkap');
        const tidakLengkapRadio = document.getElementById('pk_tidak_lengkap');
        const keputusanSection = document.getElementById('keputusan-section');
        
        if (!keputusanSection) return;
        
        if (lengkapRadio && lengkapRadio.checked) {
            keputusanSection.style.display = 'block';
        } else if (tidakLengkapRadio && tidakLengkapRadio.checked) {
            keputusanSection.style.display = 'none';
            // Clear any selected keputusan values when hidden
            const keputusanInputs = keputusanSection.querySelectorAll('input[name="keputusan"]');
            keputusanInputs.forEach(input => input.checked = false);
        }
    }
</script>
@endpush 