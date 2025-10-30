@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@push('styles')
<style type="text/css">
</style>
@endpush

@section('content')
<!-- Page Content -->
<div id="app-content">

    <!-- Container fluid -->
    <div class="app-content-area">

        <div class="container-fluid">
            <div class="row">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <!-- Page header -->
                    <div>
                        <h3 class="mb-0">Semakan Permohonan Pendaftaran Vesel Zon A/B (Bina Baru dalam Negara)</h3>
                        <small>Semakan Permohonan Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>

                </div>

            </div>
            <!-- row -->
            <div class="row">
                <div class="col-12">
                    <!-- Card 1: Maklumat Pemohon -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                        </div>
                        <div class="card-body">
                            @include('app.VeselZonAB.BDN.pegawai.basicInfo', [])
                        </div>
                    </div>

                    <!-- Card 2: Resit Bayaran with Tabs -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary">
                            <h5 class="mb-0" style="color:white;">Resit Bayaran</h5>
                        </div>
                        <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-3" id="resitTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumat-tab" data-bs-toggle="tab" data-bs-target="#maklumat" type="button" role="tab" aria-controls="maklumat" aria-selected="true">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-akhir-tab" data-bs-toggle="tab" data-bs-target="#laporan-akhir" type="button" role="tab" aria-controls="laporan-akhir" aria-selected="false">Laporan Akhir</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="lpi-tab" data-bs-toggle="tab" data-bs-target="#lpi" type="button" role="tab" aria-controls="lpi" aria-selected="false">Laporan LPI</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" aria-controls="status" aria-selected="false">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" aria-controls="tindakan" aria-selected="false">Tindakan</button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content p-4 border border-top-0 bg-white" id="resitTabsContent">
                        <!-- Maklumat Permohonan Tab -->
                        <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                            <h5 class="mb-4">Dokumen Permohonan</h5>
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel (SGA)</td>
                                            <td>
                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                @php $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION); @endphp
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->general_arrangement_path) }}" data-ext="{{ $ext }}">
                                                    <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                </button>
                                                @else
                                                <span class="text-muted">Tiada fail dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                                            <td>
                                                @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                @php $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION); @endphp
                                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->appointment_shipyard_letter_path) }}" data-ext="{{ $ext }}">
                                                    <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                </button>
                                                @else
                                                <span class="text-muted">Tiada fail dimuatnaik</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Cadangan Limbungan</td>
                                            <td>
                                                <span>{{ $application->shipyard ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" onclick="goToNextTab('maklumat', 'laporan-akhir')">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        

                        <!-- Laporan Akhir Tab -->
                        <div class="tab-pane fade" id="laporan-akhir" role="tabpanel" aria-labelledby="laporan-akhir-tab">
                            @php
                                $laporanAkhir = $laporan->last(); // Get the last/final report
                            @endphp
                            @if($laporanAkhir)
                            <!-- Maklumat Pemeriksa -->
                            <div class="card mb-3">
                                <div class="card-header bg-light text-dark">
                                    <h6 class="mb-0 text-dark">Maklumat Pemeriksa</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Tarikh</td>
                                                    <td><input type="date" class="form-control" value="{{ $laporanAkhir->date_meeting ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Masa</td>
                                                    <td><input type="time" class="form-control" value="{{ $laporanAkhir->time_meeting ? \Carbon\Carbon::parse($laporanAkhir->time_meeting)->format('H:i') : '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lokasi</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->location ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Pangkalan</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->base ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->officer_incharge ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tempat Bertugas</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->place_incharge ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Jawatan</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->officer_position ?? '-' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-light text-dark">
                                    <h6 class="mb-0 text-dark">Maklumat Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Ukuran Dimensi Vesel (UDV) -->
                                    <div class="mb-3">
                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Ukuran Dimensi Vesel (UDV)</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Panjang (m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->udv_length ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Lebar (m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->udv_width ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Dalam (m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->udv_depth ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Tanan (GRT)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->udv_tonnage ?? '-' }}" readonly></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Ukuran Geometri Vesel (UGV) -->
                                    <div class="mb-3">
                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Ukuran Geometri Vesel (UGV)</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">A(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_a ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">B(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_b ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">C(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_c ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">D(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_d ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">E(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_e ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">F(m)</td>
                                                        <td><input class="form-control" value="{{ $laporanAkhir->ugv_f ?? '-' }}" readonly></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Enjin -->
                            <div class="card mb-3">
                                <div class="card-header bg-light text-dark">
                                    <h6 class="mb-0 text-dark">Maklumat Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Jenama</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->engine_brand ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->engine_model ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->horsepower ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->engine_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->has_turbo == '1' ? 'Ada' : ($laporanAkhir->has_turbo == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Keadaan Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->is_brand_new == '1' ? 'Baru' : ($laporanAkhir->is_brand_new == '0' ? 'Terpakai' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->engine_pev == '1' ? 'Ada' : ($laporanAkhir->engine_pev == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. PEV</td>
                                                    <td><input class="form-control" value="{{ $laporanAkhir->engine_pev_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tangki Minyak</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $laporanAkhir->fueltank_unit ?? '-' }}" readonly placeholder="Unit">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $laporanAkhir->fueltank_capacity ?? '-' }}" readonly placeholder="Liter">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Generator</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $laporanAkhir->generator_hp ?? '-' }}" readonly placeholder="k.k">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $laporanAkhir->generator_power ?? '-' }}" readonly placeholder="kW">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Gambar -->
                            <div class="card mb-3">
                                <div class="card-header bg-light text-dark">
                                    <h6 class="mb-0 text-dark">Gambar</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Gambar Vesel -->
                                    <div class="mb-3">
                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Gambar Vesel</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Gambar Keseluruhan</td>
                                                        <td>
                                                            @if($laporanAkhir->vessel_picture_overall_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Sisi Kiri</td>
                                                        <td>
                                                            @if($laporanAkhir->vessel_picture_left_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->vessel_picture_left_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Sisi Kanan</td>
                                                        <td>
                                                            @if($laporanAkhir->vessel_picture_right_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->vessel_picture_right_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Hadapan</td>
                                                        <td>
                                                            @if($laporanAkhir->vessel_picture_front_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->vessel_picture_front_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Belakang</td>
                                                        <td>
                                                            @if($laporanAkhir->vessel_picture_back_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->vessel_picture_back_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Gambar Enjin -->
                                    <div class="mb-3">
                                        <h6 class="fw-bold" style="font-size: 15px; text-decoration: underline;">Gambar Enjin</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Gambar Enjin</td>
                                                        <td>
                                                            @if($laporanAkhir->engine_pic_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->engine_pic_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar No. Enjin</td>
                                                        <td>
                                                            @if($laporanAkhir->engine_no_pic_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->engine_no_pic_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar PEV</td>
                                                        <td>
                                                            @if($laporanAkhir->engine_pev_no_pic_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Turbo</td>
                                                        <td>
                                                            @if($laporanAkhir->engine_turbo_pic_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Generator</td>
                                                        <td>
                                                            @if($laporanAkhir->engine_generator_pic_path ?? false)
                                                            @php $ext = pathinfo($laporanAkhir->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporanAkhir->engine_generator_pic_path) }}" data-ext="{{ $ext }}">
                                                                <i class="fa fa-eye me-1"></i> Lihat Dokumen
                                                            </button>
                                                            @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @else
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle me-2"></i> Tiada laporan akhir dijumpai.
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" onclick="goToPrevTab('laporan-akhir', 'maklumat')">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-dark" onclick="goToNextTab('laporan-akhir', 'lpi')">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Laporan LPI Tab -->
                        <div class="tab-pane fade" id="lpi" role="tabpanel" aria-labelledby="lpi-tab">
                            @if(isset($lpi) && $lpi)
                            <h5 class="mb-4">Borang Laporan Pemeriksaan (LPI)</h5>
                            <!-- Accordion for LPI Sections -->
                            <div class="accordion" id="lpiAccordion">
                                <!-- 1. Maklumat Vesel -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingMaklumatVesel">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMaklumatVesel" aria-expanded="true">
                                            <strong>1. Maklumat Vesel</strong>
                                        </button>
                                    </h2>
                                    <div id="collapseMaklumatVesel" class="accordion-collapse collapse show" data-bs-parent="#lpiAccordion">
                                        <div class="accordion-body">
                                            <!-- Paku Penanda Lebar -->
                                            <h6 class="fw-bold mb-2">Paku Penanda Lebar</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Paku Penanda Lebar</td>
                                                        <td>{{ $lpi->width_marker_nail == 1 ? 'Ada' : ($lpi->width_marker_nail == 0 ? 'Tiada' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><small class="text-muted">{{ $lpi->width_marker_nail_comment ?? '-' }}</small></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Rumah Kemudi -->
                                            <h6 class="fw-bold mb-2 mt-3">Rumah Kemudi</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Dicat dengan betul</td>
                                                        <td>{{ $lpi->pilot_house_paint_true == 1 ? 'Ya' : ($lpi->pilot_house_paint_true == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Dicat dengan terang</td>
                                                        <td>{{ $lpi->pilot_house_paint_bright == 1 ? 'Ya' : ($lpi->pilot_house_paint_bright == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Kod Zon</td>
                                                        <td>{{ $lpi->pilot_house_has_zone_code == 1 ? 'Ada' : ($lpi->pilot_house_has_zone_code == 0 ? 'Tiada' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Huruf Kod Zon</td>
                                                        <td>{{ $lpi->pilot_house_alphabet ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Di atas bumbung</td>
                                                        <td>{{ $lpi->pilot_house_on_roof == 1 ? 'Ada' : ($lpi->pilot_house_on_roof == 0 ? 'Tiada' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><small class="text-muted">{{ $lpi->pilot_house_comment ?? '-' }}</small></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Tanda Penukul Besi -->
                                            <h6 class="fw-bold mb-2 mt-3">Tanda Penukul Besi</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Tanda di Bahagian Laluan</td>
                                                        <td>{{ $lpi->iron_hammer_marker == 1 ? 'Ya' : ($lpi->iron_hammer_marker == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Huruf Kod Tanda</td>
                                                        <td>{{ $lpi->iron_hammer_alphabet ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><small class="text-muted">{{ $lpi->iron_hammer_comment ?? '-' }}</small></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- No. Pendaftaran Vesel -->
                                            <h6 class="fw-bold mb-2 mt-3">No. Pendaftaran Vesel</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Ditebuk</td>
                                                        <td>{{ $lpi->registration_number_is_punch == 1 ? 'Ya' : ($lpi->registration_number_is_punch == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Dicat Dengan Terang</td>
                                                        <td>{{ $lpi->registration_number_is_paint == 1 ? 'Ya' : ($lpi->registration_number_is_paint == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="2"><small class="text-muted">{{ $lpi->registration_number_comment ?? '-' }}</small></td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Quick Response (QR) Code -->
                                            <h6 class="fw-bold mb-2 mt-3">Quick Response (QR) Code</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Dipasang</td>
                                                        <td>{{ $lpi->has_qr_code == 1 ? 'Ya' : ($lpi->has_qr_code == 0 ? 'Tidak' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Imbasan</td>
                                                        <td>{{ $lpi->qr_code_is_working == 1 ? 'Berfungsi' : ($lpi->qr_code_is_working == 0 ? 'Tidak Berfungsi' : '-') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Kod QR</td>
                                                        <td>
                                                            @if($lpi->qr_picture_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->qr_picture_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat Gambar
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Ukuran Dimensi Vesel (UDV) -->
                                            <h6 class="fw-bold mb-2 mt-3">Ukuran Dimensi Vesel (UDV)</h6>
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 30%;">Saiz</th>
                                                        <th>Semasa Diperiksa</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Panjang (m)</td>
                                                        <td>{{ $lpi->length_udv ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lebar (m)</td>
                                                        <td>{{ $lpi->width_udv ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Dalam (m)</td>
                                                        <td>{{ $lpi->depth_udv ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Muatan (GRT)</td>
                                                        <td>{{ $lpi->grt_total ?? '-' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Ukuran Geometri Vesel (UGV) -->
                                            <h6 class="fw-bold mb-2 mt-3">Ukuran Geometri Vesel (UGV)</h6>
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 30%;">Saiz</th>
                                                        <th>Semasa Diperiksa</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td>A (m)</td><td>{{ $lpi->ugv_a ?? '-' }}</td></tr>
                                                    <tr><td>B (m)</td><td>{{ $lpi->ugv_b ?? '-' }}</td></tr>
                                                    <tr><td>C (m)</td><td>{{ $lpi->ugv_c ?? '-' }}</td></tr>
                                                    <tr><td>D (m)</td><td>{{ $lpi->ugv_d ?? '-' }}</td></tr>
                                                    <tr><td>E (m)</td><td>{{ $lpi->ugv_e ?? '-' }}</td></tr>
                                                    <tr><td>F (m)</td><td>{{ $lpi->ugv_f ?? '-' }}</td></tr>
                                                </tbody>
                                            </table>

                                            <!-- Gambar Vesel -->
                                            <h6 class="fw-bold mb-2 mt-3">Gambar Vesel</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Gambar Sisi Kiri</td>
                                                        <td>
                                                            @if($lpi->vessel_picture_left_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->vessel_picture_left_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Sisi Kanan</td>
                                                        <td>
                                                            @if($lpi->vessel_picture_right_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->vessel_picture_right_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Hadapan</td>
                                                        <td>
                                                            @if($lpi->vessel_picture_front_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->vessel_picture_front_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Belakang</td>
                                                        <td>
                                                            @if($lpi->vessel_picture_back_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->vessel_picture_back_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Keseluruhan</td>
                                                        <td>
                                                            @if($lpi->vessel_picture_overall_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->vessel_picture_overall_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Maklumat Enjin -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingMaklumatEnjin">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMaklumatEnjin">
                                            <strong>2. Maklumat Enjin</strong>
                                        </button>
                                    </h2>
                                    <div id="collapseMaklumatEnjin" class="accordion-collapse collapse" data-bs-parent="#lpiAccordion">
                                        <div class="accordion-body">
                                            <table class="table table-bordered table-sm">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 30%;">Spesifikasi</th>
                                                        <th>Semasa Diperiksa</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr><td>Jenama</td><td>{{ $lpi->engine_brand ?? '-' }}</td></tr>
                                                    <tr><td>Model</td><td>{{ $lpi->engine_model ?? '-' }}</td></tr>
                                                    <tr><td>Kuasa Kuda</td><td>{{ $lpi->horsepower ?? '-' }}</td></tr>
                                                    <tr><td>No. Enjin</td><td>{{ $lpi->engine_no ?? '-' }}</td></tr>
                                                    <tr><td>Turbo</td><td>{{ $lpi->has_turbo == 1 ? 'Ada' : ($lpi->has_turbo == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Keadaan Enjin</td><td>{{ $lpi->is_brand_new == 1 ? 'Baru' : ($lpi->is_brand_new == 0 ? 'Terpakai' : '-') }}</td></tr>
                                                    <tr><td>Penandaan Enjin Vesel (PEV)</td><td>{{ $lpi->engine_pev == 1 ? 'Ada' : ($lpi->engine_pev == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>No. PEV</td><td>{{ $lpi->engine_pev_no ?? '-' }}</td></tr>
                                                </tbody>
                                            </table>

                                            <!-- Gambar Enjin -->
                                            <h6 class="fw-bold mb-2 mt-3">Gambar Enjin</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Gambar Enjin</td>
                                                        <td>
                                                            @if($lpi->engine_pic_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->engine_pic_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar No. Enjin</td>
                                                        <td>
                                                            @if($lpi->engine_no_pic_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->engine_no_pic_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar PEV</td>
                                                        <td>
                                                            @if($lpi->engine_pev_no_pic_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->engine_pev_no_pic_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Turbo</td>
                                                        <td>
                                                            @if($lpi->engine_turbo_pic_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->engine_turbo_pic_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Gambar Generator</td>
                                                        <td>
                                                            @if($lpi->engine_generator_pic_path ?? false)
                                                            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($lpi->engine_generator_pic_path) }}" data-ext="jpg">
                                                                <i class="fa fa-image me-1"></i> Lihat
                                                            </button>
                                                            @else
                                                            <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Peralatan & Equipment -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingPeralatan">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePeralatan">
                                            <strong>3. Peralatan Pelayaran & Keselamatan</strong>
                                        </button>
                                    </h2>
                                    <div id="collapsePeralatan" class="accordion-collapse collapse" data-bs-parent="#lpiAccordion">
                                        <div class="accordion-body">
                                            <h6 class="fw-bold mb-2">Peralatan Pelayaran</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr><td style="width: 30%;">Kompas</td><td>{{ $lpi->has_compass == 1 ? 'Ada' : ($lpi->has_compass == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>GPS</td><td>{{ $lpi->has_gps == 1 ? 'Ada' : ($lpi->has_gps == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Radio</td><td>{{ $lpi->has_radio == 1 ? 'Ada' : ($lpi->has_radio == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Radar</td><td>{{ $lpi->has_radar == 1 ? 'Ada' : ($lpi->has_radar == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Echo Sounder</td><td>{{ $lpi->has_echo_sounder == 1 ? 'Ada' : ($lpi->has_echo_sounder == 0 ? 'Tiada' : '-') }}</td></tr>
                                                </tbody>
                                            </table>

                                            <h6 class="fw-bold mb-2 mt-3">Peralatan Keselamatan</h6>
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr><td style="width: 30%;">Jaket Keselamatan</td><td>{{ $lpi->has_life_jacket == 1 ? 'Ada' : ($lpi->has_life_jacket == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Pelampung</td><td>{{ $lpi->has_lifebuoy == 1 ? 'Ada' : ($lpi->has_lifebuoy == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Alat Pemadam Api</td><td>{{ $lpi->has_fire_extinguisher == 1 ? 'Ada' : ($lpi->has_fire_extinguisher == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Loceng/Siren</td><td>{{ $lpi->has_bell_siren == 1 ? 'Ada' : ($lpi->has_bell_siren == 0 ? 'Tiada' : '-') }}</td></tr>
                                                    <tr><td>Lampu Isyarat</td><td>{{ $lpi->has_signal_light == 1 ? 'Ada' : ($lpi->has_signal_light == 0 ? 'Tiada' : '-') }}</td></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. Butiran Pemeriksaan -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingButiran">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseButiran">
                                            <strong>4. Butiran Pemeriksaan</strong>
                                        </button>
                                    </h2>
                                    <div id="collapseButiran" class="accordion-collapse collapse" data-bs-parent="#lpiAccordion">
                                        <div class="accordion-body">
                                            <table class="table table-bordered table-sm">
                                                <tbody>
                                                    <tr>
                                                        <td style="width: 30%;">Tarikh Pemeriksaan</td>
                                                        <td>{{ $lpi->inspection_date ? \Carbon\Carbon::parse($lpi->inspection_date)->format('d/m/Y') : '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Lokasi</td>
                                                        <td>{{ $lpi->inspection_location ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pegawai Pemeriksa</td>
                                                        <td>{{ $lpi->inspector_name ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Status</td>
                                                        <td>
                                                            @if($lpi->status == 'LULUS')
                                                            <span class="badge bg-success">LULUS</span>
                                                            @elseif($lpi->status == 'GAGAL')
                                                            <span class="badge bg-danger">GAGAL</span>
                                                            @else
                                                            <span class="badge bg-warning">{{ $lpi->status ?? 'Dalam Proses' }}</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Catatan</td>
                                                        <td>{{ $lpi->remarks ?? '-' }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @else
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle me-2"></i> Tiada laporan LPI dijumpai.
                            </div>
                            @endif
                            
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" onclick="goToPrevTab('lpi', 'laporan-akhir')">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-dark" onclick="goToNextTab('lpi', 'status')">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div class="card card-body shadow-sm bg-light">
                                <h5 class="mb-4">Status Permohonan</h5>
                                @if(isset($logs) && $logs->count())
                                @foreach($logs as $log)
                                <div class="mb-4">
                                    <table class="table table-bordered bg-white">
                                        <tr>
                                            <th colspan="2" class="bg-light">
                                                {{ $log->applicationStatus->name ?? $log->status ?? 'Status Tidak Diketahui' }}
                                                <span class="float-end text-muted" style="font-weight:normal;">
                                                    {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '-' }}
                                                </span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td style="width: 20%;"><strong>Status:</strong></td>
                                            <td>
                                                @php
                                                $status = null;
                                                $label = null;
                                                $value = null;
                                                if (!is_null($log->review_flag ?? null)) {
                                                    $status = $log->review_flag;
                                                    $label = 'Semakan';
                                                    $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                } elseif (!is_null($log->confirmation_flag ?? null)) {
                                                    $status = $log->confirmation_flag;
                                                    $label = 'Pengesahan';
                                                    $value = $status == 1 ? 'Sah' : ($status == -1 ? 'Tidak Sah' : 'Tidak Lengkap');
                                                } elseif (!is_null($log->support_flag ?? null)) {
                                                    $status = $log->support_flag;
                                                    $label = 'Sokongan';
                                                    $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                } elseif (!is_null($log->decision_flag ?? null)) {
                                                    $status = $log->decision_flag;
                                                    $label = 'Keputusan';
                                                    $value = $status == 1 ? 'Lulus' : 'Tidak Lulus';
                                                } elseif (!is_null($log->sequence_no ?? null)) {
                                                    $label = 'Sequence';
                                                    $value = $log->sequence_no;
                                                }
                                                @endphp
                                                @if($label)
                                                <span class="badge {{ ($status == 1 || $status > 0) ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                                    {{ $label }}: {{ $value }}
                                                </span>
                                                @else
                                                <span class="badge bg-secondary px-3 py-2">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Ulasan:</strong></td>
                                            <td>
                                                <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nama Pegawai:</strong></td>
                                            <td>{{ $log->creator->name ?? ($log->created_by_name ?? '-') }}</td>
                                        </tr>
                                    </table>
                                </div>
                                @endforeach
                                @else
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle me-2"></i> Tiada log permohonan ditemui.
                                </div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" onclick="goToPrevTab('status', 'lpi')">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-dark" onclick="goToNextTab('status', 'tindakan')">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <form id="receiptForm" method="POST" enctype="multipart/form-data" action="{{ route('mppi-vessel-application-veselzonab.payment-filling.save', $application->id) }}">
                                @csrf
                                <input type="hidden" name="current_tab" value="RESIT BAYARAN">
                                
                                <div id="receiptSection">
                                    <div class="d-flex align-items-end mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-0">Tindakan: Rekod Resit</h5>
                                            <small class="text-muted">Rekod nombor resit, tarikh, jumlah dan senarai item.</small>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm ms-auto" id="btnAddReceipt">
                                            <i class="fa fa-plus me-1"></i> Tambah Resit
                                        </button>
                                    </div>

                                    <div id="rcp_receipts_wrap"></div>

                                    <hr class="my-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="text-start">
                                                <div class="fw-bold mb-2">Jumlah Semua Resit (RM)</div>
                                                <input type="text" id="grand_total" name="grand_total" class="form-control text-end fw-bold" readonly value="0.00" style="font-size: 1.2rem;">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">
                                <div class="d-flex justify-content-between gap-2">
                                    <button type="button" class="btn btn-dark" onclick="goToPrevTab('tindakan', 'status')">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('mppi-vessel-application-veselzonab.payment-filling.index') }}" class="btn btn-secondary">
                                            <i class="fa fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-success" onclick="return confirm('Hantar maklumat resit bayaran?')">
                                            <i class="fa fa-paper-plane me-1"></i> Hantar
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

<!-- MODAL: Tambah Item -->
<div class="modal fade" id="rcp_modal" tabindex="-1" aria-labelledby="rcp_modal_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title" id="rcp_modal_label">Tambah Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold mb-1">Item / Perihal</label>
                    <input type="text" id="rcp_item_desc" class="form-control" placeholder="Contoh: ENJIN 4 STROKE MODEL F115">
                </div>
                <div class="mb-0">
                    <label class="form-label fw-bold mb-1">Amaun (RM)</label>
                    <input type="number" id="rcp_item_amt" class="form-control" min="0" step="0.01" placeholder="0.00">
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="rcp_btn_insert" data-bs-dismiss="modal">
                    <i class="fa fa-check me-1"></i> Masukkan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: File Preview -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" style="border: none; box-shadow: none;">
            <div class="modal-header" style="border: none; background: #f8f9fa;">
                <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0" id="filePreviewModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Dokumen Kelulusan Ganti Kulit -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" style="border: none; box-shadow: none;">
            <div class="modal-header" style="border: none; background: #f8f9fa;">
                <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Ganti Kulit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
                <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                    <div>
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endsection

@push('scripts')
<script src="{{ asset('template/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('template/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
<script>
    function switchTab(fromTabId, toTabId) {
        // Hide the current tab
        const fromTab = document.getElementById(`${fromTabId}-tab`);
        const fromContent = document.getElementById(fromTabId);
        if (fromTab) fromTab.classList.remove('active');
        if (fromContent) fromContent.classList.remove('show', 'active');

        // Show the new tab and enable it
        const toTab = document.getElementById(`${toTabId}-tab`);
        const toContent = document.getElementById(toTabId);
        if (toTab) {
            toTab.classList.remove('disabled');
            toTab.classList.add('active');
        }
        if (toContent) toContent.classList.add('show', 'active');

        // Trigger Bootstrap's tab show event manually if needed for other plugins
        const tab = new bootstrap.Tab(toTab);
        tab.show();
    }

    function goToNextTab(currentTabId, nextTabId) {
        switchTab(currentTabId, nextTabId);
    }

    function goToPrevTab(currentTabId, prevTabId) {
        switchTab(currentTabId, prevTabId);
    }
</script>
<script type="text/javascript">
        // Session alerts
        var msg = '{{Session::get('alert')}}';
        var exist = '{{Session::has('alert')}}';
        if(exist){
            alert(msg);
        }

        var msg2 = '{{Session::get('alert2')}}';
        var exist2 = '{{Session::has('alert2')}}';
        if(exist2){
            alert(msg2);
        }
    </script>
    <script>
        (function() {
            const container = document.getElementById('rcp_receipts_wrap');
            const btnAdd = document.getElementById('btnAddReceipt');
            const modalEl = document.getElementById('rcp_modal');
            const descInput = document.getElementById('rcp_item_desc');
            const amtInput = document.getElementById('rcp_item_amt');
            const insBtn = document.getElementById('rcp_btn_insert');
            const grandTotal = document.getElementById('grand_total');
    
            let receipts = []; // [{id, no, date, fileName, items:[{desc, amount}]}]
            let activeReceiptId = null;
    
            const toFixed2 = n => (Math.round((Number(n) || 0) * 100) / 100).toFixed(2);
            const uid = () => 'r' + Math.random().toString(36).slice(2, 9);
            const sumItems = items => items.reduce((s, it) => s + (Number(it.amount) || 0), 0);
    
            // Build one receipt card (used only when creating a new receipt)
            function buildReceiptCard(r, index) {
                const card = document.createElement('div');
                card.className = 'card mb-3';
                card.dataset.receiptId = r.id;
    
                card.innerHTML = `
          <div class="card-header d-flex align-items-center">
            <div><strong>Resit #<span data-field="idx">${index+1}</span></strong></div>
            <div class="d-flex gap-2 ms-auto">
              <button type="button" class="btn btn-outline-primary btn-sm" data-action="add-item" data-receipt="${r.id}">
                <i class="fa fa-plus me-1"></i> Item
              </button>
              <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-receipt" data-receipt="${r.id}">
                <i class="fa fa-trash"></i>
              </button>
            </div>
          </div>
          <div class="card-body">
            <div class="rounded border p-2 mb-3">
              <table class="table table-borderless mb-0">
                <tbody>
                  <tr>
                    <td class="col-md-3 table-primary">No. Resit <span class="text-danger">*</span></td>
                    <td>
                      <input type="text" class="form-control" data-field="no" name="receipts[${index}][no]" value="${r.no || ''}" placeholder="Contoh: R-2025-000123" required>
                    </td>
                  </tr>
                  <tr>
                    <td class="table-primary">Tarikh Resit <span class="text-danger">*</span></td>
                    <td>
                      <input type="date" class="form-control" data-field="date" name="receipts[${index}][date]" value="${r.date || ''}" required>
                    </td>
                  </tr>
                  <tr>
                    <td class="table-primary">Lampiran Resit <span class="text-danger">*</span></td>
                    <td>
                      <input type="file" class="form-control" data-field="file" name="receipts[${index}][file]" accept=".jpg,.jpeg,.png,.pdf" required>
                      <div class="form-text text-muted mt-1">Format: JPG, JPEG, PNG, PDF. Maks 10MB.</div>
                     </td>
                  </tr>
                  <tr>
                    <td class="table-primary">Jumlah (RM) <span class="text-danger">*</span></td>
                    <td>
                      <input type="number" class="form-control text-end" data-field="total" name="receipts[${index}][total]" readonly required value="${toFixed2(sumItems(r.items))}">
                      <small class="text-muted">Jumlah dikira daripada senarai item.</small>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
    
            <div class="rounded border p-2">
              <table class="table table-borderless align-middle mb-0">
                <thead class="table-primary">
                  <tr>
                    <th style="width:60px;">Bil.</th>
                    <th>Item / Perihal</th>
                    <th style="width:200px;" class="text-end">Amaun (RM)</th>
                    <th style="width:120px;">Tindakan</th>
                  </tr>
                </thead>
                <tbody data-field="tbody"></tbody>
              </table>
            </div>
          </div>
        `;
                refreshReceiptTable(r, card, index);
                return card;
            }
    
            // Refresh only the items table + total for a specific card
            function refreshReceiptTable(r, card, receiptIndex) {
                const tbody = card.querySelector('tbody[data-field="tbody"]');
                tbody.innerHTML = r.items.map((it, i) => `
          <tr>
            <td class="text-center">${i+1}</td>
            <td>
              ${(it.desc||'').toString().toUpperCase()}
              <input type="hidden" name="receipts[${receiptIndex}][items][${i}][desc]" value="${(it.desc||'').toString().toUpperCase()}">
            </td>
            <td class="text-end">
              ${toFixed2(it.amount)}
              <input type="hidden" name="receipts[${receiptIndex}][items][${i}][amount]" value="${toFixed2(it.amount)}">
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-outline-danger btn-sm" data-action="remove-item" data-receipt="${r.id}" data-index="${i}">
                <i class="fa fa-trash"></i>
              </button>
            </td>
          </tr>
        `).join('');
                card.querySelector('input[data-field="total"]').value = toFixed2(sumItems(r.items));
            }
    
            // Update the global grand total
            function updateGrandTotal() {
                const g = receipts.reduce((s, r) => s + sumItems(r.items), 0);
                grandTotal.value = toFixed2(g);
            }
    
            // Reindex names WITHOUT replacing inputs (preserves chosen file)
            function reindexNames() {
                const cards = [...container.querySelectorAll('.card')];
                cards.forEach((card, newIdx) => {
                    card.querySelector('[data-field="idx"]').textContent = String(newIdx + 1);
    
                    // Update header inputs' name attributes
                    const noEl = card.querySelector('input[data-field="no"]');
                    const dateEl = card.querySelector('input[data-field="date"]');
                    const fileEl = card.querySelector('input[data-field="file"]');
                    const totalEl = card.querySelector('input[data-field="total"]');
    
                    if (noEl) noEl.name = `receipts[${newIdx}][no]`;
                    if (dateEl) dateEl.name = `receipts[${newIdx}][date]`;
                    if (fileEl) fileEl.name = `receipts[${newIdx}][file]`;
                    if (totalEl) totalEl.name = `receipts[${newIdx}][total]`;
    
                    // Rebuild tbody rows' hidden input names for this receipt
                    const rid = card.dataset.receiptId;
                    const r = receipts.find(x => x.id === rid);
                    if (r) refreshReceiptTable(r, card, newIdx);
                });
                updateGrandTotal();
            }
    
            // --- Events ---
            btnAdd.addEventListener('click', () => {
                const r = {
                    id: uid(),
                    no: '',
                    date: '',
                    fileName: '',
                    items: []
                };
                receipts.push(r);
                const card = buildReceiptCard(r, receipts.length - 1);
                container.appendChild(card);
                updateGrandTotal();
            });
    
            container.addEventListener('click', (e) => {
                const btn = e.target.closest('button');
                if (!btn) return;
    
                const action = btn.dataset.action;
                const rid = btn.dataset.receipt;
    
                if (action === 'remove-receipt') {
                    const idx = receipts.findIndex(x => x.id === rid);
                    if (idx >= 0) {
                        receipts.splice(idx, 1);
                        const card = container.querySelector(`.card[data-receipt-id="${rid}"]`);
                        if (card) card.remove();
                        reindexNames(); // keep file inputs intact on remaining cards
                    }
                }
    
                if (action === 'add-item') {
                    activeReceiptId = rid;
                    bootstrap.Modal.getOrCreateInstance(modalEl).show();
                    setTimeout(() => descInput.focus(), 120);
                }
    
                if (action === 'remove-item') {
                    const index = Number(btn.dataset.index);
                    const r = receipts.find(x => x.id === rid);
                    if (!r || !Number.isInteger(index)) return;
    
                    r.items.splice(index, 1);
    
                    // Partial update for this card only
                    const card = btn.closest('.card');
                    const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
                    refreshReceiptTable(r, card, receiptIndex);
                    updateGrandTotal();
                }
            });
    
            // Keep state in JS (no storage) and do not re-render file inputs
            container.addEventListener('input', (e) => {
                const el = e.target;
                const card = el.closest('.card');
                if (!card) return;
                const rid = card.dataset.receiptId;
                const r = receipts.find(x => x.id === rid);
                if (!r) return;
    
                const field = el.dataset.field;
                if (field === 'no') r.no = el.value;
                if (field === 'date') r.date = el.value;
            });
    
            container.addEventListener('change', (e) => {
                const el = e.target;
                if (el.type !== 'file') return;
                const card = el.closest('.card');
                const rid = card?.dataset.receiptId;
                const r = receipts.find(x => x.id === rid);
                if (!r) return;
    
                const f = el.files && el.files[0];
                if (!f) {
                    r.fileName = '';
                    card.querySelector('[data-field="fileName"]').textContent = '-';
                    return;
                }
    
                const okType = /pdf|png|jpg|jpeg/i.test(f.type) || /\.(pdf|png|jpe?g)$/i.test(f.name);
                const okSize = f.size <= (10 * 1024 * 1024);
                if (!okType || !okSize) {
                    alert('Fail tidak sah. Hanya PDF/JPG/PNG dan maks 10MB.');
                    el.value = '';
                    return;
                }
                r.fileName = f.name;
                card.querySelector('[data-field="fileName"]').textContent = f.name;
            });
    
            // Modal "Masukkan" — allow blanks (no required or blocking)
            insBtn.addEventListener('click', () => {
                const desc = (descInput.value || '').trim();
                const amtRaw = amtInput.value;
                const amt = amtRaw === '' ? 0 : Number(amtRaw);
    
                const r = receipts.find(x => x.id === activeReceiptId);
                if (!r) return;
    
                // If both empty, do nothing (quietly)
                if (!desc && (amtRaw === '')) return;
    
                r.items.push({
                    desc: desc.toUpperCase(),
                    amount: toFixed2(amt)
                });
    
                // Partial update for the active card only
                const card = container.querySelector(`.card[data-receipt-id="${r.id}"]`);
                const receiptIndex = [...container.querySelectorAll('.card')].indexOf(card);
                refreshReceiptTable(r, card, receiptIndex);
                updateGrandTotal();
    
                // Reset modal fields
                descInput.value = '';
                amtInput.value = '';
            });
    
            // Init with one blank receipt
            const first = {
                id: uid(),
                no: '',
                date: '',
                fileName: '',
                items: []
            };
            receipts.push(first);
            container.appendChild(buildReceiptCard(first, 0));
            updateGrandTotal();
        })();
    </script>

    <script>
        // File Preview Modal functionality
        document.addEventListener('DOMContentLoaded', function() {
            const filePreviewModal = document.getElementById('filePreviewModal');
            const filePreviewModalBody = document.getElementById('filePreviewModalBody');

            filePreviewModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const url = button.getAttribute('data-url');
                const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                let content = '';

                if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                    content = `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;overflow:auto;">
                                   <img src="${url}" alt="Pratonton Gambar" style="max-width:none;max-height:none;width:auto;height:auto;object-fit:contain;" />
                               </div>`;
                } else if (ext === 'pdf') {
                    content = `<iframe src="${url}" width="100%" height="100%" style="border:none;display:block;"></iframe>`;
                } else {
                    content = `<div class="d-flex align-items-center justify-content-center" style="height:100%;">
                                   <a href="${url}" target="_blank" class="btn btn-primary">
                                       <i class="fa fa-download me-2"></i> Muat turun fail
                                   </a>
                               </div>`;
                }
                filePreviewModalBody.innerHTML = content;
            });

            filePreviewModal.addEventListener('hidden.bs.modal', function() {
                filePreviewModalBody.innerHTML = `
                    <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                    </div>
                `;
            });

            // Approval Modal functionality for No Kelulusan Ganti Kulit
            const approvalModal = document.getElementById('approvalModal');
            const approvalModalBody = document.getElementById('approvalModalBody');
            const approvalNoLinks = document.querySelectorAll('.approval-no-link');

            approvalNoLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const documentUrl = this.getAttribute('data-document-url');

                    if (documentUrl && documentUrl !== '') {
                        // Show loading spinner
                        approvalModalBody.innerHTML = `
                            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                                <div>
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mt-2">Memuatkan dokumen...</p>
                                </div>
                            </div>
                        `;

                        // Load PDF document
                        setTimeout(() => {
                            approvalModalBody.innerHTML = `
                                <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Ganti Kulit"></iframe>
                            `;
                        }, 500);
                    } else {
                        // Show no document message
                        approvalModalBody.innerHTML = `
                            <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                                <div>
                                    <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                                </div>
                            </div>
                        `;
                    }
                });
            });

            // Reset modal content when closed
            approvalModal.addEventListener('hidden.bs.modal', function() {
                approvalModalBody.innerHTML = `
                    <div class="text-center d-flex align-items-center justify-content-center" style="height: 100%;">
                        <div>
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 ms-2">Memuatkan dokumen...</p>
                        </div>
                    </div>
                `;
            });
        });
    </script>
@endpush
