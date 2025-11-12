@extends('layouts.app')

@push('styles')
<style type="text/css">
    .btn-custom {
        background-color: #0077ff;
        color: white;
    }

    .btn-custom:hover {
        background-color: #0077ff;
    }

    .form-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 20px;
    }

    .form-group {
        flex: 1;
    }

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table textarea {
        resize: vertical;
        min-height: 80px;
    }

    .nav-link {
        border-bottom: none !important;
    }

    .nav-link.active {
        background-color: white !important;
    }

    /* Sequential tab flow - disable direct tab clicks initially */
    .nav-tabs .nav-link {
        cursor: pointer;
    }
    
    .nav-tabs .nav-link.locked {
        pointer-events: none;
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .nav-tabs .nav-link.locked:hover {
        background-color: #f8f9fa !important;
        border-color: #dee2e6 !important;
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
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Borang LPI 1B/95</h3>
                        <small>Permohonan Pendaftaran Vesel MPPI (Terpakai Tempatan) - KDP</small>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
            @php
            $today = \Carbon\Carbon::now()->toDateString();
            @endphp


            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-header bg-primary">
                            Maklumat Pemohon
                        </div>

                        <div class="card-body">

                            @include('app.VeselMppi.TT.pegawai.basicInfo', [])

                        </div>

            
                <div class="card-header bg-primary">
                    <h4 class="mb-0" style="color:white;">Borang Laporan LPI</h4>
                </div>

                <div class="card-body">

                    <!-- Tab headers -->
                    <ul class="nav nav-tabs" id="LPITab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumatveselLPI-tab" data-bs-toggle="tab" data-bs-target="#maklumatveselLPI" type="button" role="tab">Maklumat Vesel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="maklumatenjin-tab" data-bs-toggle="tab" data-bs-target="#maklumatenjin" type="button" role="tab">Maklumat Enjin</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="alatpelayaran-tab" data-bs-toggle="tab" data-bs-target="#alatpelayaran" type="button" role="tab">Peralatan Pelayaran</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="alatkeselamatan-tab" data-bs-toggle="tab" data-bs-target="#alatkeselamatan" type="button" role="tab">Peralatan Keselamatan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="kelengkapan-tab" data-bs-toggle="tab" data-bs-target="#kelengkapan" type="button" role="tab">Kelengkapan Menangkap Ikan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="butiranpemeriksaan-tab" data-bs-toggle="tab" data-bs-target="#butiranpemeriksaan" type="button" role="tab">Butiran Pemeriksaan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="semakan-tab" data-bs-toggle="tab" data-bs-target="#semakan" type="button" role="tab">Semakan</button>
                        </li>
                    </ul>


                    <!-- Tab Content -->
                    <div class="tab-content mt-3" id="LPITabContent">




                        <!-- 2.Maklumat Vesel Tab-->
                        <div class="tab-pane fade show active" id="maklumatveselLPI" role="tabpanel" aria-labelledby="maklumatveselLPI-tab">

                            <div class="card-body">

                                <!-- Paku Penanda Lebar -->
                                <h5>1. Paku Penanda Lebar</h5>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Paku Penanda Lebar</td>
                                            <td>
                                                <span>
                                                    {{ $lpiData->width_marker_nail == 1 ? 'Ada' : ($lpiData->width_marker_nail == 0 ? 'Tiada' : '-') }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->width_marker_nail_comment ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Rumah Kemudi -->
                                <div class="mt-8">
                                    <h5>2. Rumah Kemudi</h5>
                                </div>


                                <table class="table table-bordered mt-3">
                                    <tbody>

                                        <tr>
                                            <td style="width: 23%;">Dicat dengan betul <span class="text-danger">*</span></td>
                                            <td>
                                                <span>
                                                    {{ $lpiData->pilot_house_paint_true == 1 ? 'Ya' : ($lpiData->pilot_house_paint_true == 0 ? 'Tidak' : '-') }}
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat dengan terang <span class="text-danger">*</span></td>
                                            <td>
                                                <span>
                                                    {{ $lpiData->pilot_house_paint_bright == 1 ? 'Ya' : ($lpiData->pilot_house_paint_bright == 0 ? 'Tidak' : '-') }}
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Kod Zon <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <span>
                                                    {{ $lpiData->pilot_house_has_zone_code == 1 ? 'Ada' : ($lpiData->pilot_house_has_zone_code == 0 ? 'Tiada' : '-') }}
                                                </span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Huruf Kod Zon <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->pilot_house_alphabet ?? '-' }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Di atas bumbung <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <span>
                                                    {{ $lpiData->pilot_house_on_roof == 1 ? 'Ada' : ($lpiData->pilot_house_on_roof == 0 ? 'Tiada' : '-') }}
                                                </span>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->pilot_house_comment ?? '-' }}</span>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>


                                <!-- Tanda Penukul Besi -->
                                <div class="mt-8">
                                    <h5>3. Tanda Penukul Besi</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Tanda di Bahagian Laluan <span class="text-danger">*</span></td>
                                            <td>
                                                <span>{{ $lpiData->iron_hammer_marker == 1 ? 'Ya' : ($lpiData->iron_hammer_marker == 0 ? 'Tidak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Huruf Kod Tanda <span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->iron_hammer_alphabet ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->iron_hammer_comment ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- No. Pendaftaran Vesel -->
                                <div class="mt-8">
                                    <h5>4. No. Pendaftaran Vesel</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Ditebuk <span class="text-danger">*</span></td>
                                            <td>
                                                <span>{{ $lpiData->registration_number_is_punch == 1 ? 'Ya' : ($lpiData->registration_number_is_punch == 0 ? 'Tidak' : '-') }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat Dengan Terang <span class="text-danger">*</span></td>
                                            <td>
                                                <span>{{ $lpiData->registration_number_is_paint == 1 ? 'Ya' : ($lpiData->registration_number_is_paint == 0 ? 'Tidak' : '-') }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->registration_number_comment ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Quick Response (QR) Code -->
                                <div class="mt-8">
                                    <h5>5. Quick Response(QR) Code</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Dipasang</td>
                                            <td>
                                                <span>{{ $lpiData->has_qr_code == 1 ? 'Ya' : ($lpiData->has_qr_code == 0 ? 'Tidak' : '-') }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Imbasan</td>
                                            <td>
                                                <span>{{ $lpiData->qr_code_is_working == 1 ? 'Berfungsi' : ($lpiData->qr_code_is_working == 0 ? 'Tidak Berfungsi' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Kod QR</td>
                                            <td>
                                                @if(!empty($lpiData->qr_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->qr_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->qr_picture_comment ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Untuk vesel pukat tunda berlesen sahaja -->
                                <div class="mt-8">
                                    <h5>6. (Untuk vesel pukat tunda berlesen sahaja)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Jalur Putih di rumah kemudi</td>
                                            <td>
                                                <span>{{ $lpiData->has_white_stripes == 1 ? 'Ya' : ($lpiData->has_white_stripes == 0 ? 'Tidak' : '-') }}</span </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Dicat Dengan Terang</td>
                                            <td>
                                                <span>{{ $lpiData->white_stripes_is_bright == 1 ? 'Ya' : ($lpiData->white_stripes_is_bright == 0 ? 'Tidak' : '-') }}</span>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 23%;">Bilangan <em>Net Drum</em></td>
                                            <td>
                                                <span>{{ $lpiData->net_drum_quantity ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <span>{{ $lpiData->pukat_tunda_comment ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>


                                <!-- Ukuran Dimensi Vesel (UDV) -->
                                <div class="mt-8">
                                    <h5>7. Ukuran Dimensi Vesel (UDV)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Saiz</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td> Panjang (m)<span class="text-danger">*</span></td>
                                            <td><span>{{ $lpiData->length_udv ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> Lebar (m)<span class="text-danger">*</span> </td>
                                            <td><span>{{ $lpiData->width_udv ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> Dalam (m)<span class="text-danger">*</span> </td>
                                            <td><span>{{ $lpiData->depth_udv ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> Muatan (GRT)<span class="text-danger">*</span> </td>
                                            <td><span>{{ $lpiData->grt_total ?? '-' }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Ukuran Geometri Vesel (UGV) -->
                                <div class="mt-8">
                                    <h5>8. Ukuran Geometri Vesel (UGV)</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Saiz</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td> A </td>
                                            <td><span>{{ $lpiData->ugv_a ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> B </td>
                                            <td><span>{{ $lpiData->ugv_b ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> C </td>
                                            <td><span>{{ $lpiData->ugv_c ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> D </td>
                                            <td><span>{{ $lpiData->ugv_d ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> E </td>
                                            <td><span>{{ $lpiData->ugv_e ?? '-' }}</span></td>
                                        </tr>
                                        <tr>
                                            <td> F </td>
                                            <td><span>{{ $lpiData->ugv_f ?? '-' }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- Gambar Vesel -->
                                <div class="mt-8">
                                    <h5>9. Gambar Vesel</h5>
                                </div>

                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar Sisi Kiri<span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_left_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_left_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Sisi Kanan<span class="text-danger">*</span>
                                            </td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_right_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_right_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Hadapan</td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_front_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_front_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Belakang</td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_back_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_back_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Keseluruhan</td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_overall_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_overall_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>

                                <!-- Action Button-->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>

                            </div>
                        </div>

                        <!-- Maklumat Enjin Tab (Read-Only) -->
                        <div class="tab-pane fade" id="maklumatenjin" role="tabpanel" aria-labelledby="maklumatenjin-tab">
                            <div class="card-body">
                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Spesifikasi</td>
                                            <td>Semasa Diperiksa</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> Jenama<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->engine_brand ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Model<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->engine_model ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Turbo<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->engine_has_turbo == 1 ? 'Ada' : ($lpiData->engine_has_turbo == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Kuasa Kuda (hp)<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->turbo_hp ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> No. Enjin<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->engine_no ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> Penandaan Enjin Vesel (PEV) </td>
                                            <td>
                                                <span>{{ $lpiData->has_pev == 1 ? 'Ada' : ($lpiData->has_pev == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> No. PEV<span class="text-danger">*</span> </td>
                                            <td>
                                                <span>{{ $lpiData->pev_no ?? '-' }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- Gambar Enjin -->
                                <div class="mt-8">
                                    <h5 class="mt-5">Gambar Enjin</h5>
                                </div>
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar Enjin <span class="text-danger">*</span></td>
                                            <td>
                                                @if(!empty($lpiData->engine_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->engine_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar No. Enjin <span class="text-danger">*</span></td>
                                            <td>
                                                @if(!empty($lpiData->engine_no_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->engine_no_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Penanda Enjin Vesel (PEV)</td>
                                            <td>
                                                @if(!empty($lpiData->pev_no_picture_comment))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->pev_no_picture_comment) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Turbo</td>
                                            <td>
                                                @if(!empty($lpiData->turbo_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->turbo_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Generator</td>
                                            <td>
                                                @if(!empty($lpiData->generator_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->generator_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <!-- Add navigation buttons to Maklumat Enjin tab -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Peralatan Pelayaran Tab (Read-Only) -->
                        <div class="tab-pane fade" id="alatpelayaran" role="tabpanel" aria-labelledby="alatpelayaran-tab">
                            <div class="card-body">
                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 8.95%;">Alatan</td>
                                            <td style="width: 10%;">Status</td>
                                            <td style="width: 10%;">Kuantiti</td>
                                            <td style="width: 10%;">Keadaan</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Lampu Pelayaran (hijau/merah)</td>
                                            <td>
                                                <span>{{ $lpiData->shipping_lights_status == 1 ? 'Ada' : ($lpiData->shipping_lights_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->shipping_lights_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->shipping_lights_condition == 1 ? 'Baik' : ($lpiData->shipping_lights_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>MTU</td>
                                            <td>
                                                <span>{{ $lpiData->mtu_status == 1 ? 'Ada' : ($lpiData->mtu_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->mtu_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->mtu_condition == 1 ? 'Baik' : ($lpiData->mtu_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>AIS</td>
                                            <td>
                                                <span>{{ $lpiData->ais_status == 1 ? 'Ada' : ($lpiData->ais_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->ais_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->ais_condition == 1 ? 'Baik' : ($lpiData->ais_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>GPS</td>
                                            <td>
                                                <span>{{ $lpiData->gps_status == 1 ? 'Ada' : ($lpiData->gps_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->gps_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->gps_condition == 1 ? 'Baik' : ($lpiData->gps_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>CCTV/EMS</td>
                                            <td>
                                                <span>{{ $lpiData->cctv_status == 1 ? 'Ada' : ($lpiData->cctv_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->cctv_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->cctv_condition == 1 ? 'Baik' : ($lpiData->cctv_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar MTU/AIS</td>
                                            <td>
                                                @if(!empty($lpiData->mtu_ais_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->mtu_ais_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Lampu Pelayaran</td>
                                            <td>
                                                @if(!empty($lpiData->shipping_lights_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->shipping_lights_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar CCTV/EMS</td>
                                            <td>
                                                @if(!empty($lpiData->cctv_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->cctv_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Peralatan Keselamatan Tab (Read-Only) -->
                        <div class="tab-pane fade" id="alatkeselamatan" role="tabpanel" aria-labelledby="alatkeselamatan-tab">
                            <div class="card-body">
                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 8.95%;">Alatan</td>
                                            <td style="width: 10%;">Status</td>
                                            <td style="width: 10%;">Kuantiti</td>
                                            <td style="width: 10%;">Keadaan</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Jaket keselamatan</td>
                                            <td>
                                                <span>{{ $lpiData->jacket_status == 1 ? 'Ada' : ($lpiData->jacket_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->jacket_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->jacket_condition == 1 ? 'Baik' : ($lpiData->jacket_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Boya keselamatan</td>
                                            <td>
                                                <span>{{ $lpiData->bouya_status == 1 ? 'Ada' : ($lpiData->bouya_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->bouya_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->bouya_condition == 1 ? 'Baik' : ($lpiData->bouya_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Alat pemadam api</td>
                                            <td>
                                                <span>{{ $lpiData->fire_extinguisher_status == 1 ? 'Ada' : ($lpiData->fire_extinguisher_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->fire_extinguisher_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->fire_extinguisher_condition == 1 ? 'Baik' : ($lpiData->fire_extinguisher_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Rakit Keselamatan</td>
                                            <td>
                                                <span>{{ $lpiData->life_raft_status == 1 ? 'Ada' : ($lpiData->life_raft_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->life_raft_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->life_raft_condition == 1 ? 'Baik' : ($lpiData->life_raft_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Radio Wireless</td>
                                            <td>
                                                <span>{{ $lpiData->wireless_radio_status == 1 ? 'Ada' : ($lpiData->wireless_radio_status == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->wireless_radio_quantity ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $lpiData->wireless_radio_condition == 1 ? 'Baik' : ($lpiData->wireless_radio_condition == 0 ? 'Rosak' : '-') }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td style="width: 23%;">Gambar Jaket Keselamatan</td>
                                            <td>
                                                @if(!empty($lpiData->jacket_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->jacket_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 23%;">Gambar Alat Pemadam Api</td>
                                            <td>
                                                @if(!empty($lpiData->fire_extinguisher_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->fire_extinguisher_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Kelengkapan Menangkap Ikan Tab (Read-Only) -->
                        <div class="tab-pane fade" id="kelengkapan" role="tabpanel" aria-labelledby="kelengkapan-tab">
                            <div class="card-body">
                                <table class="table table-bordered mt-3">
                                    <thead class="table-primary">
                                        <tr>
                                            <td style="width: 23%;">Alatan</td>
                                            <td>Status</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Echo Sounder</td>
                                            <td>
                                                <span>{{ $lpiData->has_echo_sounder == 1 ? 'Ada' : ($lpiData->has_echo_sounder == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Sonar</td>
                                            <td>
                                                <span>{{ $lpiData->has_sonar == 1 ? 'Ada' : ($lpiData->has_sonar == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Net Hauler</td>
                                            <td>
                                                <span>{{ $lpiData->has_net_hauler == 1 ? 'Ada' : ($lpiData->has_net_hauler == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Power Block</td>
                                            <td>
                                                <span>{{ $lpiData->has_power_block == 1 ? 'Ada' : ($lpiData->has_power_block == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Bilangan Petak Ikan</td>
                                            <td>
                                                <span>{{ $lpiData->fish_compartment_quantity ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>RSW</td>
                                            <td>
                                                <span>{{ $lpiData->has_rsw == 1 ? 'Ada' : ($lpiData->has_rsw == 0 ? 'Tiada' : '-') }}</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Butiran Pemeriksaan Tab (Read-Only) -->
                        <div class="tab-pane fade" id="butiranpemeriksaan" role="tabpanel" aria-labelledby="butiranpemeriksaan-tab">
                            <div class="card-body">
                                <table class="table table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">Keadaan vesel</td>
                                            <td>
                                                <span>
                                                    @if($lpiData->vessel_condition == 'baik') Baik
                                                    @elseif($lpiData->vessel_condition == 'sederhana') Sederhana
                                                    @elseif($lpiData->vessel_condition == 'buruk') Buruk
                                                    @else -
                                                    @endif
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Ketulienan Vesel</td>
                                            <td>
                                                <span>
                                                    @if($lpiData->vessel_purity == 'asal') Asal
                                                    @elseif($lpiData->vessel_purity == 'bukanasal') Bukan Asal
                                                    @else -
                                                    @endif
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Jenis kulit</td>
                                            <td>
                                                <span>
                                                    @if($lpiData->vessel_skin_type == 'kayu') Kayu
                                                    @elseif($lpiData->vessel_skin_type == 'keluli') Keluli
                                                    @elseif($lpiData->vessel_skin_type == 'gentiankaca') Gentian Kaca
                                                    @else -
                                                    @endif
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Status Kulit</td>
                                            <td>
                                                <span>
                                                    @if($lpiData->vessel_skin_status == 'binabarutempatan') Bina Baru Tempatan
                                                    @elseif($lpiData->vessel_skin_status == 'binabaruluar') Bina Baru Luar Negara
                                                    @elseif($lpiData->vessel_skin_status == 'terpakaitempatan') Terpakai Tempatan
                                                    @elseif($lpiData->vessel_skin_status == 'terpakailuar') Terpakai Luar Negara
                                                    @else -
                                                    @endif
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Tarikh pemeriksaan</td>
                                            <td>
                                                <span>{{ $lpiData->inspection_date ? \Carbon\Carbon::parse($lpiData->inspection_date)->format('d/m/Y') : '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Lokasi Pemeriksaan Vesel</td>
                                            <td>
                                                <span>{{ $lpiData->inspection_location ?? '-' }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Borang kehadiran</td>
                                            <td>
                                                @if(!empty($lpiData->inspection_form_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->inspection_form_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Gambar Vesel Semasa Pemeriksaan</td>
                                            <td>
                                                @if(!empty($lpiData->vessel_picture_during_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->vessel_picture_during_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">Gambar Pemeriksa dan Pemilik</td>
                                            <td>
                                                @if(!empty($lpiData->inspector_owner_picture_path))
                                                <a href="#" onclick="showImageModal('{{ asset('storage/' . $lpiData->inspector_owner_picture_path) }}'); return false;">Lihat Gambar</a>
                                                @else
                                                <span>-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <hr>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-dark" onclick="navigateToNextTab()">
                                        Seterusnya <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 7.Semakan Tab-->
                        <div class="tab-pane fade" id="semakan" role="tabpanel" aria-labelledby="semakan-tab">
                            <div class="card-body">
                                <form method="POST" action="{{ route('ppv-mppi-tt.lpi-review.submit', $application->id) }}" enctype="multipart/form-data">
                                    @csrf

                            <!-- Comments -->
                                <div class="card-body">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold d-block">Semakan</label>
                                        <div class="mt-2">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="review_status" id="lulus" value="1" {{ old('review_flag', $log->review_flag ?? '') == '1' ? 'checked' : '' }} onclick="toggleUlasan()" required>
                                                <label class="form-check-label" for="lulus">
                                                    Lengkap
                                                </label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="review_status" id="tidak_lulus" value="0" {{ old('review_flag', $log->review_flag ?? '') == '0' ? 'checked' : '' }} onclick="toggleUlasan()" required>
                                                <label class="form-check-label" for="tidak_lulus">
                                                    Tidak Lengkap
                                                </label>
                                            </div>
                                        </div>
                                        @error('review_status')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-0" id="ulasanDiv">
                                        <label for="ulasan" class="form-label fw-bold d-block" id="ulasanLabel">Ulasan</label>
                                        <textarea class="form-control @error('ulasan') is-invalid @enderror" id="ulasan" name="ulasan" rows="4" placeholder="Masukkan ulasan">{{ old('remarks', $log->remarks ?? '') }}</textarea>
                                        @error('ulasan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            
                            @error('review_status')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <hr>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" onclick="navigateToPreviousTab()">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" onclick="handleSaveDraft(event)">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-paper-plane"></i> Hantar
                                </button>
                            </div>
                            </form>
                        </div>

                        <!-- Hidden form for save draft -->
                        <form id="saveForm" method="POST" action="{{ route('ppv-mppi-tt.lpi-review.save', $application->id) }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="review_status" id="save_review_status">
                            <input type="hidden" name="ulasan" id="save_ulasan">
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
</div>
</div>
<!-- Image Preview Modal -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewModalLabel">Lihat Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imagePreviewModalImg" src="" alt="Gambar" class="img-fluid" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>

<!-- Approval Document Modal -->
<div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" style="border: none; box-shadow: none;">
            <div class="modal-header" style="border: none; background: #f8f9fa;">
                <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Ganti Kulit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0" id="approvalModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;">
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
@endsection


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tab order with tab IDs
        const tabOrder = [
            'maklumatveselLPI-tab',
            'maklumatenjin-tab',
            'alatpelayaran-tab',
            'alatkeselamatan-tab',
            'kelengkapan-tab',
            'butiranpemeriksaan-tab',
            'semakan-tab'
        ];
        
        let currentTabIndex = 0;
        let allTabsUnlocked = false;
        
        // Initialize tab locking
        function initializeTabLocking() {
            const tabButtons = document.querySelectorAll('#LPITab .nav-link');
            
            // Lock ALL tabs initially
            tabButtons.forEach((btn, index) => {
                btn.classList.add('locked');
            });
            
            // Unlock only the first tab to start
            if (tabButtons.length > 0) {
                tabButtons[0].classList.remove('locked');
            }
            
            // Prevent direct tab clicks initially
            tabButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (!allTabsUnlocked && this.classList.contains('locked')) {
                        e.preventDefault();
                        return false;
                    }
                });
            });
        }
        
        // Function to show a specific tab
        function showTab(tabId) {
            const tabButtons = document.querySelectorAll('#LPITab .nav-link');
            
            // Remove active from all tabs
            tabButtons.forEach(tab => {
                tab.classList.remove('active');
                tab.setAttribute('aria-selected', 'false');
            });
            
            // Lock all tabs (unless all tabs are unlocked)
            if (!allTabsUnlocked) {
                tabButtons.forEach(tab => {
                    tab.classList.add('locked');
                });
            }
            
            // Hide all tab content
            document.querySelectorAll('.tab-pane').forEach(content => {
                content.classList.remove('show', 'active');
            });
            
            // Activate selected tab
            const targetTab = document.getElementById(tabId);
            if (targetTab) {
                targetTab.classList.add('active');
                targetTab.setAttribute('aria-selected', 'true');
                
                // Unlock only the current tab
                if (!allTabsUnlocked) {
                    targetTab.classList.remove('locked');
                }
                
                // Show corresponding content
                const targetId = targetTab.getAttribute('data-bs-target');
                const targetContent = document.querySelector(targetId);
                if (targetContent) {
                    targetContent.classList.add('show', 'active');
                }
                
                // Update current tab index
                currentTabIndex = tabOrder.indexOf(tabId);
            }
        }
        
        // Function to unlock all tabs (when reaching the last tab)
        function unlockAllTabs() {
            allTabsUnlocked = true;
            document.querySelectorAll('.nav-link').forEach(tab => {
                tab.classList.remove('locked');
            });
        }
        
        // Global function to handle tab navigation (for buttons)
        window.navigateToTab = function(tabId) {
            // Only allow navigation if all tabs are unlocked
            if (allTabsUnlocked) {
                showTab(tabId);
            }
        };

        // Function to navigate to next tab
        window.navigateToNextTab = function() {
            if (currentTabIndex < tabOrder.length - 1) {
                const nextTabId = tabOrder[currentTabIndex + 1];
                showTab(nextTabId);
                
                // Only unlock all tabs when reaching the LAST tab
                if (currentTabIndex === tabOrder.length - 1) {
                    unlockAllTabs();
                }
            }
        };
        
        // Global function for "Kembali" button navigation
        window.navigateToPreviousTab = function() {
            if (currentTabIndex > 0) {
                const prevTabId = tabOrder[currentTabIndex - 1];
                showTab(prevTabId);
            }
        };
        
        // Initialize the tab locking system
        initializeTabLocking();
    });

    function showImageModal(imageUrl) {
        var modalImg = document.getElementById('imagePreviewModalImg');
        modalImg.src = imageUrl;
        var modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
        modal.show();
    }

    function toggleUlasan() {
        const ulasanDiv = document.getElementById('ulasanDiv');
        const ulasanLabel = document.getElementById('ulasanLabel');
        const ulasanHint = document.getElementById('ulasanHint');
        const tidakLengkap = document.getElementById('tidak_lulus');
        const textarea = document.getElementById('ulasan');

        if (tidakLengkap && tidakLengkap.checked) {
            ulasanDiv.style.display = '';
            if (ulasanLabel) {
                ulasanLabel.innerHTML = 'Ulasan <span class="text-danger">*</span>';
            }
            if (ulasanHint) {
                ulasanHint.textContent = 'Wajib diisi apabila semakan tidak lengkap.';
            }
            if (textarea) {
                textarea.setAttribute('required', 'required');
            }
        } else {
            ulasanDiv.style.display = '';
            if (ulasanLabel) {
                ulasanLabel.textContent = 'Ulasan';
            }
            if (ulasanHint) {
                ulasanHint.textContent = 'Opsyenal jika semakan lengkap.';
            }
            if (textarea) {
                textarea.removeAttribute('required');
            }
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        toggleUlasan();
        const radios = document.querySelectorAll('input[name="review_status"]');
        radios.forEach(function(radio) {
            radio.addEventListener('change', toggleUlasan);
        });
    });

    function handleSaveDraft(e) {
        e.preventDefault();
        // Get values from visible form
        var reviewStatus = document.querySelector('input[name="review_status"]:checked');
        var ulasan = document.getElementById('ulasan');
        // Set values in hidden form
        document.getElementById('save_review_status').value = reviewStatus ? reviewStatus.value : '';
        document.getElementById('save_ulasan').value = ulasan ? ulasan.value : '';
        // Submit hidden form
        document.getElementById('saveForm').submit();
    }

    // Approval Modal functionality
    document.addEventListener('DOMContentLoaded', function() {
        const approvalModal = document.getElementById('approvalModal');
        const approvalModalBody = document.getElementById('approvalModalBody');
        const approvalNoLinks = document.querySelectorAll('.approval-no-link');

        approvalNoLinks.forEach(link => {
            link.addEventListener('click', function() {
                const documentUrl = this.getAttribute('data-document-url');
                
                if (documentUrl && documentUrl !== '') {
                    // Show loading spinner
                    approvalModalBody.innerHTML = `
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuatkan dokumen...</p>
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
                        <div class="text-center">
                            <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tiada dokumen kelulusan ganti kulit tersedia</p>
                        </div>
                    `;
                }
            });
        });

        // Reset modal content when closed
        approvalModal.addEventListener('hidden.bs.modal', function() {
            approvalModalBody.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuatkan dokumen...</p>
                </div>
            `;
        });
    });

</script>
@endpush
