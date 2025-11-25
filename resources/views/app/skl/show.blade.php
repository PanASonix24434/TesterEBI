@extends('layouts.app')

@push('styles')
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
            align-items: center;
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

        /* Icon spacing */
        .btn i {
            font-size: 0.9rem;
        }

        /* Read-only field styling */
        .form-control[readonly] {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }

        .info-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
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
                        <h3 class="mb-0">Permohonan Perolehan Vesel SKL (Bina Baru)</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-right">
                        <!-- Breadcrumb -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                              <li class="breadcrumb-item"><a href="{{ url('/permohonanperolehanveselskl/permohonan/senarai') }}">Senarai Permohonan</a></li>
                              <li class="breadcrumb-item active" aria-current="page">Maklumat Permohonan</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <div>
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                      <!-- Error/Success Messages -->
                      @if(session('error'))
                          <div class="alert alert-danger alert-dismissible fade show" role="alert">
                              <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>
                      @endif
                      @if(session('success'))
                          <div class="alert alert-success alert-dismissible fade show" role="alert">
                              <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                          </div>
                      @endif

                      <!-- Card with Purple Header -->
                      <div class="card mb-10">
                        <!-- Purple Header -->
                        <div class="card-header text-white" style="background-color: #3b2287 !important;">
                            <h5 class="mb-0 text-white">Maklumat Permohonan: {{ $application->no_rujukan }}</h5>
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
                                    @php
                                        $showPemeriksaan = $application->lpi_1_status === 'confirmed' && $application->kdp_status === 'officer_assigned';
                                    @endphp
                                    @if($showPemeriksaan)
                                    <li class="nav-item">
                                        <a class="nav-link" id="pemeriksaan-tab" data-bs-toggle="tab" href="#pemeriksaan" role="tab"
                                        aria-controls="pemeriksaan" aria-selected="false">Pemeriksaan Vesel</a>
                                    </li>
                                    @endif
                                    @php
                                        $showKeputusan = $application->pk_spt_status === 'disokong' || $application->pk_spt_status === 'tidak_disokong';
                                    @endphp
                                    @if($showKeputusan)
                                    <li class="nav-item">
                                        <a class="nav-link" id="keputusan-tab" data-bs-toggle="tab" href="#keputusan" role="tab"
                                        aria-controls="keputusan" aria-selected="false">Keputusan</a>
                                    </li>
                                    @endif
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content" id="myTabContent">

                                    <!-- Maklumat Pemohon Tab -->
                                    <div class="tab-pane fade show active" id="maklumat-pemohon" role="tabpanel" aria-labelledby="maklumat-pemohon-tab">

                                        <h5 class="mb-3">Maklumat Pemohon</h5>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Jenis Pemilikan</label>
                                                <input type="text" class="form-control" value="{{ ucfirst($application->jenis_pemilikan ?? '-') }}" readonly>
                                            </div>

                                            @if($application->jenis_pemilikan === 'individu')
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Nama</label>
                                                    <input type="text" class="form-control" value="{{ $application->applicant_name ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">No. Kad Pengenalan</label>
                                                    <input type="text" class="form-control" value="{{ $application->ic ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Bangsa</label>
                                                    <input type="text" class="form-control" value="{{ $application->race ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Agama</label>
                                                    <input type="text" class="form-control" value="{{ $application->religion ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Telefon Bimbit</label>
                                                    <input type="text" class="form-control" value="{{ $application->phone ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Alamat Emel</label>
                                                    <input type="text" class="form-control" value="{{ $application->email ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="info-label">Alamat</label>
                                                    <textarea class="form-control" rows="5" readonly style="resize: none; overflow: hidden;">{{ $application->alamat_1 ?? '' }}
{{ $application->alamat_2 ?? '' }}
{{ $application->poskod }} {{ $application->daerah }}
{{ $application->negeri }}</textarea>
                                                </div>
                                            @else
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Nama Syarikat</label>
                                                    <input type="text" class="form-control" value="{{ $application->nama_syarikat ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">No. Pendaftaran Syarikat</label>
                                                    <input type="text" class="form-control" value="{{ $application->no_pendaftaran_syarikat ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Tarikh Pendaftaran</label>
                                                    <input type="text" class="form-control" value="{{ $application->tarikh_daftar_syarikat ? \Carbon\Carbon::parse($application->tarikh_daftar_syarikat)->format('d/m/Y') : '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Telefon</label>
                                                    <input type="text" class="form-control" value="{{ $application->telefon_syarikat ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="info-label">Email</label>
                                                    <input type="text" class="form-control" value="{{ $application->email_syarikat ?? '-' }}" readonly>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="info-label">Alamat</label>
                                                    <textarea class="form-control" rows="5" readonly style="resize: none; overflow: hidden;">{{ $application->alamat_semasa_syarikat ?? '' }}
{{ $application->poskod_syarikat }} {{ $application->daerah_syarikat }}
{{ $application->negeri_syarikat }}</textarea>
                                                </div>
                                            @endif
                                        </div>

                                    </div>

                                    <!-- Maklumat Permohonan Tab -->
                                    <div class="tab-pane fade" id="maklumat-permohonan" role="tabpanel" aria-labelledby="maklumat-permohonan-tab">

                                        <h5 class="mb-3">Maklumat Permohonan</h5>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">No. Lesen SKL</label>
                                                <input type="text" class="form-control" value="{{ $application->no_lesen_skl ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Anggaran Kos Projek (RM)</label>
                                                <input type="text" class="form-control" value="RM {{ number_format($application->anggaran_kos_projek ?? 0, 2) }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Punca Kewangan</label>
                                                <input type="text" class="form-control" value="{{ $application->punca_kewangan ?? '-' }}" readonly>
                                            </div>
                                        </div>

                                        <h5 class="mb-3 mt-4">Maklumat Vesel</h5>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">No. Pendaftaran Asal</label>
                                                <input type="text" class="form-control" value="{{ $application->no_pendaftaran_asal ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Zon</label>
                                                <input type="text" class="form-control" value="{{ $application->zon ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Negeri Asal Vesel</label>
                                                <input type="text" class="form-control" value="{{ $application->negeri_asal_vesel_1 ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Jenis Vesel</label>
                                                <input type="text" class="form-control" value="{{ $application->jenis_vesel_1 ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Panjang Keseluruhan (meter)</label>
                                                <input type="text" class="form-control" value="{{ $application->panjang_keseluruhan_1 ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Tonaj Bersih (tan)</label>
                                                <input type="text" class="form-control" value="{{ $application->tonaj_bersih_1 ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Kuasa Enjin (hp)</label>
                                                <input type="text" class="form-control" value="{{ $application->kuasa_enjin_1 ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="info-label">Bahan Binaan</label>
                                                <input type="text" class="form-control" value="{{ $application->bahan_binaan_1 ?? '-' }}" readonly>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Dokumen Permohonan Tab -->
                                    <div class="tab-pane fade" id="dokumen-permohonan" role="tabpanel" aria-labelledby="dokumen-permohonan-tab">

                                        <!-- Senarai Dokumen Yang Perlu Pemohon Muatnaik Section -->
                                        <div class="card mb-4">
                                            <div class="card-header">
                                                <h6 class="mb-0 text-primary">Senarai Dokumen Yang Perlu Pemohon Muatnaik</h6>
                                            </div>
                                            <div class="card-body">

                                                <!-- Surat Jual Beli Vesel Terpakai & Enjin/Akuan Sumpah -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label"><strong>Surat Jual Beli Vesel Terpakai & Enjin/Akuan Sumpah <span class="text-danger">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        @if($application->dokumen_surat_jual_beli)
                                                            <div class="d-flex align-items-center">
                                                                <small class="text-success me-2">
                                                                    <i class="fa fa-check-circle"></i> {{ basename($application->dokumen_surat_jual_beli) }}
                                                                </small>
                                                                <a href="{{ asset('storage/' . $application->dokumen_surat_jual_beli) }}" target="_blank" class="btn btn-sm btn-primary">
                                                                    <i class="fas fa-eye"></i> Lihat
                                                                </a>
                                                            </div>
                                                        @else
                                                            <small class="text-muted">Belum dimuat naik</small>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Salinan lesen untuk mengendalikan Sistem Kultur Laut -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label"><strong>Salinan lesen untuk mengendalikan Sistem Kultur Laut <span class="text-danger">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        @if($application->dokumen_salinan_lesen_skl)
                                                            <div class="d-flex align-items-center">
                                                                <small class="text-success me-2">
                                                                    <i class="fa fa-check-circle"></i> {{ basename($application->dokumen_salinan_lesen_skl) }}
                                                                </small>
                                                                <a href="{{ asset('storage/' . $application->dokumen_salinan_lesen_skl) }}" target="_blank" class="btn btn-sm btn-primary">
                                                                    <i class="fas fa-eye"></i> Lihat
                                                                </a>
                                                            </div>
                                                        @else
                                                            <small class="text-muted">Belum dimuat naik</small>
                                                        @endif
                                                    </div>
                                                </div>

                                                <!-- Buku Lesen/Geran Vesel -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label"><strong>Buku Lesen/Geran Vesel <span class="text-danger">*</span></strong></label>
                                                    </div>
                                                    <div class="col-md-6">
                                                        @if($application->dokumen_buku_lesen_geran)
                                                            <div class="d-flex align-items-center">
                                                                <small class="text-success me-2">
                                                                    <i class="fa fa-check-circle"></i> {{ basename($application->dokumen_buku_lesen_geran) }}
                                                                </small>
                                                                <a href="{{ asset('storage/' . $application->dokumen_buku_lesen_geran) }}" target="_blank" class="btn btn-sm btn-primary">
                                                                    <i class="fas fa-eye"></i> Lihat
                                                                </a>
                                                            </div>
                                                        @else
                                                            <small class="text-muted">Belum dimuat naik</small>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <!-- Perakuan Tab -->
                                    <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">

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
                                                            <input class="form-check-input" type="checkbox" id="perakuan_checkbox" checked disabled>
                                                            <label class="form-check-label" for="perakuan_checkbox">
                                                                <strong>Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang diberikan oleh saya adalah benar. Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh menolak permohonan saya dan tindakan undang-undang boleh dikenakan ke atas saya.</strong>
                                                            </label>
                                                        </div>
                                                        @if($application->submitted_at)
                                                        <small class="text-muted d-block mt-2">
                                                            <i class="fas fa-clock"></i> Disahkan pada: {{ $application->submitted_at->format('d/m/Y H:i') }}
                                                        </small>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>

                                    <!-- Pemeriksaan Vesel Tab -->
                                    @if($showPemeriksaan)
                                    <div class="tab-pane fade" id="pemeriksaan" role="tabpanel" aria-labelledby="pemeriksaan-tab">

                                        <h5 class="text-primary mb-4">Tawaran Sesi Pemeriksaan</h5>

                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <p style="font-size: 15px; line-height: 1.8;">
                                                    Dengan sukacitanya dimaklumkan bahawa anda ditawarkan <strong>(1) SATU</strong> sesi pemeriksaan bagi
                                                    <strong>Permohonan Pendaftaran Vesel SKL Terpakai</strong>. Kehadiran anda adalah penting bagi proses penilaian lanjut terhadap permohonan yang telah dibuat.
                                                </p>

                                                <p style="font-size: 15px; line-height: 1.8;">
                                                    Sila ambil perhatian bahawa anda perlu membuat keputusan sama ada untuk menerima atau menolak tawaran sesi pemeriksaan ini.
                                                    Butiran sesi pemeriksaan adalah seperti berikut:
                                                </p>

                                                <div class="inspection-details mt-4 mb-4">
                                                    <table class="table table-borderless" style="font-size: 15px;">
                                                        <tr>
                                                            <td style="width: 120px;"><strong>Tempat</strong></td>
                                                            <td style="width: 20px;">:</td>
                                                            <td>{{ $application->inspection_location ?? 'Tidak ditetapkan' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Tarikh</strong></td>
                                                            <td>:</td>
                                                            <td>{{ $application->lpi_1_inspection_date ? $application->lpi_1_inspection_date->format('d-m-Y') : '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Masa</strong></td>
                                                            <td>:</td>
                                                            <td>{{ $application->lpi_1_inspection_date ? $application->lpi_1_inspection_date->format('h:i A') : '-' }}</td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <p style="font-size: 15px; line-height: 1.8;">
                                                    Untuk butiran dan maklumat lanjut, sila muat turun surat tawaran pemeriksaan melalui pautan di bawah:
                                                </p>

                                                <div class="mt-3">
                                                    <a href="{{ route('terpakai.download-inspection-invitation', $application->id) }}"
                                                        target="_blank">
                                                        <i class="fas fa-download"></i> Muat turun surat tawaran pemeriksaan
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        

                                    </div>
                                    @endif

                                    <!-- Keputusan Tab -->
                                    @if($showKeputusan)
                                    <div class="tab-pane fade" id="keputusan" role="tabpanel" aria-labelledby="keputusan-tab">

                                        @php
                                            $isApproved = $application->pk_spt_status === 'disokong';
                                            $isRejected = $application->pk_spt_status === 'tidak_disokong';
                                        @endphp

                                        <h5 class="mb-3">Keputusan Permohonan</h5>

                                        <div class="card" style="border: 2px solid {{ $isApproved ? '#198754' : '#DC3545' }};">
                                            <div class="card-body">
                                                <p style="font-size: 16px; line-height: 1.8;">
                                                    Dengan sukacita dimaklumkan bahawa status permohonan anda bagi
                                                    <strong>Permohonan Pendaftaran Vesel SKL Terpakai ({{ $application->no_rujukan }})</strong>
                                                    telah
                                                    <strong style="color: {{ $isApproved ? '#198754' : '#DC3545' }}; font-size: 18px;">
                                                        {{ $isApproved ? 'DILULUSKAN' : 'DITOLAK' }}
                                                    </strong>
                                                    mengikut syarat yang telah ditetapkan. Untuk butiran dan maklumat lanjut, sila rujuk:
                                                </p>

                                                <p class="mb-2"></p>
                                                <a href="{{ route('pk-spt-terpakai.download-surat-keputusan-pemohon', $application->id) }}"
                                                   class="text-decoration-none"
                                                   style="color: #3b2287; font-weight: 600;"
                                                   target="_blank">
                                                    <i class="fas fa-file-alt me-2"></i>Surat Keputusan Permohonan
                                                </a>

                                                @if($isRejected)
                                                    <a href="{{ route('terpakai.appeal-form', $application->id) }}" class="btn btn-warning ms-2">
                                                        <i class="fas fa-gavel me-1"></i> Hantar Rayuan
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                    @endif

                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-center gap-2 mt-4">
                                    <a href="{{ url('/permohonanperolehanveselskl/terpakai/senarai') }}" class="btn btn-kembali">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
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
    // Bootstrap tab activation
    $(document).ready(function() {
        // No additional JavaScript needed for read-only tabs
    });
</script>
@endpush
