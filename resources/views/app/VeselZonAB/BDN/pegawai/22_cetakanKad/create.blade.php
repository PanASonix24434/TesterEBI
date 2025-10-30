@extends('layouts.app')

@push('styles')
<style>
.applicant-info-item {
    margin-bottom: 15px;
}
.info-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}
.info-value {
    color: #212529;
    margin-bottom: 0;
}
.nav-tabs .nav-link.disabled {
    color: #6c757d;
    pointer-events: none;
    cursor: default;
    background-color: transparent;
    border-color: transparent;
}
.form-control-static {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    min-height: 38px;
    display: flex;
    align-items: center;
}
</style>
@endpush

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-5">
                        <h3 class="mb-0">Cetakan Kad</h3>
                        <small>Permohonan Vesel Zon A/B (Bina Baru Dalam Negara) - FA(D)</small>
                    </div>
                </div>
            </div>

            <!-- Applicant Information Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary">
                    <h5 class="mb-0" style="color:white;">Maklumat Pemohon</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Nama Pemohon/ Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->name ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Kad Pengenalan / No Syarikat:</p>
                            <p class="info-value"><b>{{ $application->user->username ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Vessel:</p>
                            <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">Zon Tangkapan:</p>
                            <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                        </div>
                        <div class="col-md-6 applicant-info-item">
                            <p class="info-label">No Perolehan:</p>
                            <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Card with Tabs -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="maklumat-permohonan-tab" data-bs-toggle="tab" data-bs-target="#maklumat-permohonan" type="button" role="tab">Maklumat Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-akhir-tab" data-bs-toggle="tab" data-bs-target="#laporan-akhir" type="button" role="tab">Laporan Akhir Pembinaan Vesel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="laporan-lpi-tab" data-bs-toggle="tab" data-bs-target="#laporan-lpi" type="button" role="tab">Laporan LPI</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="status-permohonan-tab" data-bs-toggle="tab" data-bs-target="#status-permohonan" type="button" role="tab">Status Permohonan</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link disabled" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab">Tindakan</button>
                        </li>
                    </ul>
                    <div class="tab-content p-4 border border-top-0" id="myTabContent">
                        <!-- Maklumat Permohonan Tab -->
                        <div class="tab-pane fade show active" id="maklumat-permohonan" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel</td>
                                            <td>
                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                    @php $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->general_arrangement_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                @else
                                                    <input class="form-control" value="Tiada fail" readonly>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Dokumen Surat Tempahan Limbungan</td>
                                            <td>
                                                @if(isset($application->appointment_shipyard_letter_path) && $application->appointment_shipyard_letter_path)
                                                    @php $ext = pathinfo($application->appointment_shipyard_letter_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->appointment_shipyard_letter_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                @else
                                                    <input class="form-control" value="Tiada fail" readonly>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Cadangan Limbungan</td>
                                            <td><input class="form-control" value="{{ $application->shipyard ?? '-' }}" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Nombor Pengesahan Pelan Lakaran Vesel</td>
                                            <td><input class="form-control" value="{{ $application->approval_ga_no ?? '-' }}" readonly></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end mt-4">
                                <button type="button" class="btn btn-dark" data-nav-to="laporan-akhir">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan Akhir Tab -->
                        <div class="tab-pane fade" id="laporan-akhir" role="tabpanel">
                            @if($laporan)
                            <!-- Maklumat Pemeriksa -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Pemeriksa</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Tarikh</td>
                                                    <td><input type="date" class="form-control" value="{{ $laporan->date_meeting ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Masa</td>
                                                    <td><input type="time" class="form-control" value="{{ $laporan->time_meeting ? \Carbon\Carbon::parse($laporan->time_meeting)->format('H:i') : '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lokasi</td>
                                                    <td><input class="form-control" value="{{ $laporan->location ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Pangkalan</td>
                                                    <td><input class="form-control" value="{{ $laporan->base ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                                    <td><input class="form-control" value="{{ $laporan->officer_incharge ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tempat Bertugas</td>
                                                    <td><input class="form-control" value="{{ $laporan->place_incharge ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Jawatan</td>
                                                    <td><input class="form-control" value="{{ $laporan->officer_position ?? '-' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Vesel</h6>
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
                                                        <td><input class="form-control" value="{{ $laporan->udv_length ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Lebar (m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->udv_width ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Dalam (m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->udv_depth ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Tanan (GRT)</td>
                                                        <td><input class="form-control" value="{{ $laporan->udv_tonnage ?? '-' }}" readonly></td>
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
                                                        <td><input class="form-control" value="{{ $laporan->ugv_a ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">B(m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->ugv_b ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">C(m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->ugv_c ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">D(m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->ugv_d ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">E(m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->ugv_e ?? '-' }}" readonly></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">F(m)</td>
                                                        <td><input class="form-control" value="{{ $laporan->ugv_f ?? '-' }}" readonly></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Enjin -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Jenama</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_brand ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_model ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                    <td><input class="form-control" value="{{ $laporan->horsepower ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td><input class="form-control" value="{{ $laporan->has_turbo == '1' ? 'Ada' : ($laporan->has_turbo == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Keadaan Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporan->is_brand_new == '1' ? 'Baru' : ($laporan->is_brand_new == '0' ? 'Terpakai' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_pev == '1' ? 'Ada' : ($laporan->engine_pev == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. PEV</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_pev_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tangki Minyak</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->fueltank_unit ?? '-' }}" readonly placeholder="Unit"></div>
                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->fueltank_capacity ?? '-' }}" readonly placeholder="Liter"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Generator</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->generator_hp ?? '-' }}" readonly placeholder="k.k"></div>
                                                            <div class="col-md-6"><input class="form-control" value="{{ $laporan->generator_power ?? '-' }}" readonly placeholder="kW"></div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">Tiada laporan pembinaan vesel ditemui.</div>
                            @endif

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" data-nav-to="maklumat-permohonan"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-dark" data-nav-to="laporan-lpi">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Laporan LPI Tab -->
                        <div class="tab-pane fade" id="laporan-lpi" role="tabpanel">
                            @if($lpi)
                            <!-- Maklumat Penanda Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Penanda Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Penanda Lebar (Marker Nail)</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->width_marker_nail ? 'Ada' : 'Tiada' }}" readonly>
                                                        @if($lpi->width_marker_nail_comment)
                                                        <small class="text-muted">{{ $lpi->width_marker_nail_comment }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Rumah Pandu - Cat Putih</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->pilot_house_paint_true ? 'Ada' : 'Tiada' }}" readonly>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Rumah Pandu - Cat Terang</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->pilot_house_paint_bright ? 'Ya' : 'Tidak' }}" readonly>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kod Zon pada Rumah Pandu</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->pilot_house_has_zone_code ? 'Ada' : 'Tiada' }}" readonly>
                                                        @if($lpi->pilot_house_alphabet)
                                                        <small class="text-muted">Huruf: {{ $lpi->pilot_house_alphabet }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penanda Besi (Iron Hammer)</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->iron_hammer_marker ? 'Ada' : 'Tiada' }}" readonly>
                                                        @if($lpi->iron_hammer_alphabet)
                                                        <small class="text-muted">Huruf: {{ $lpi->iron_hammer_alphabet }}</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Nombor Pendaftaran - Punch</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->registration_number_is_punch ? 'Ya' : 'Tidak' }}" readonly>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Nombor Pendaftaran - Cat</td>
                                                    <td>
                                                        <input class="form-control" value="{{ $lpi->registration_number_is_paint ? 'Ya' : 'Tidak' }}" readonly>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kod QR</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->has_qr_code ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->qr_code_is_working ? 'Berfungsi' : 'Tidak Berfungsi' }}" readonly>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Dimensi Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Dimensi Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Panjang UDV (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->length_udv ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lebar UDV (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->width_udv ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Dalam UDV (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->depth_udv ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Jumlah GRT</td>
                                                    <td><input class="form-control" value="{{ $lpi->grt_total ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV A (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_a ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV B (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_b ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV C (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_c ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV D (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_d ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV E (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_e ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">UGV F (m)</td>
                                                    <td><input class="form-control" value="{{ $lpi->ugv_f ?? '-' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Maklumat Enjin -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Jenama Enjin</td>
                                                    <td><input class="form-control" value="{{ $lpi->engine_brand ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model Enjin</td>
                                                    <td><input class="form-control" value="{{ $lpi->engine_model ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" value="{{ $lpi->engine_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->engine_has_turbo ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->turbo_hp ? $lpi->turbo_hp . ' HP' : '-' }}" readonly placeholder="HP">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">PEV</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->has_pev ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input class="form-control" value="{{ $lpi->pev_no ?? '-' }}" readonly placeholder="No. PEV">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Peralatan Pelayaran -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Peralatan Pelayaran</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Lampu Pelayaran</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->shipping_lights_status ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->shipping_lights_quantity ?? '-' }}" readonly placeholder="Kuantiti">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->shipping_lights_condition ? 'Baik' : 'Rosak' }}" readonly placeholder="Keadaan">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">MTU</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->mtu_status ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->mtu_quantity ?? '-' }}" readonly placeholder="Kuantiti">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->mtu_condition ? 'Baik' : 'Rosak' }}" readonly placeholder="Keadaan">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">AIS</td>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->ais_status ? 'Ada' : 'Tiada' }}" readonly>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->ais_quantity ?? '-' }}" readonly placeholder="Kuantiti">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input class="form-control" value="{{ $lpi->ais_condition ? 'Baik' : 'Rosak' }}" readonly placeholder="Keadaan">
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Butiran Pemeriksaan -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Butiran Pemeriksaan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Tarikh Pemeriksaan</td>
                                                    <td><input type="date" class="form-control" value="{{ $lpi->inspection_date ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lokasi Pemeriksaan</td>
                                                    <td><input class="form-control" value="{{ $lpi->inspection_location ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Keadaan Vesel</td>
                                                    <td><input class="form-control" value="{{ $lpi->vessel_condition ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kesucian Vesel</td>
                                                    <td><input class="form-control" value="{{ $lpi->vessel_purity ? 'Bersih' : 'Tidak Bersih' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Jenis Kulit Vesel</td>
                                                    <td><input class="form-control" value="{{ $lpi->vessel_skin_type ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Status Kulit Vesel</td>
                                                    <td><input class="form-control" value="{{ $lpi->vessel_skin_status ?? '-' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">Tiada laporan LPI ditemui.</div>
                            @endif

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" data-nav-to="laporan-akhir"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-dark" data-nav-to="status-permohonan">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Status Permohonan Tab -->
                        <div class="tab-pane fade" id="status-permohonan" role="tabpanel">
                            <div class="card card-body shadow-sm bg-light">
                            <h5>Status Permohonan</h5>
                                @if(isset($logs) && $logs->count())
                                @foreach($logs as $logEntry)
                                <div class="mb-4">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th colspan="2" class="bg-light">
                                                {{ $logEntry->applicationStatus->name ?? '-' }}
                                                <span class="float-end text-muted" style="font-weight:normal;">
                                                    {{ $logEntry->created_at ? $logEntry->created_at->format('d/m/Y H:i') : '' }}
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
                                                if (!is_null($logEntry->review_flag)) {
                                                $status = $logEntry->review_flag;
                                                $label = 'Semakan';
                                                $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                } elseif (!is_null($logEntry->confirmation_flag)) {
                                                $status = $logEntry->confirmation_flag;
                                                $label = 'Pengesahan';
                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                } elseif (!is_null($logEntry->support_flag)) {
                                                $status = $logEntry->support_flag;
                                                $label = 'Sokongan';
                                                $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                } elseif (!is_null($logEntry->decision_flag)) {
                                                $status = $logEntry->decision_flag;
                                                $label = 'Keputusan';
                                                $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                } elseif (!is_null($logEntry->payment_flag)) {
                                                $status = $logEntry->payment_flag;
                                                $label = 'Bayaran';
                                                $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                }
                                                @endphp
                                                @if($label)
                                                <span class="badge {{ $status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $label }}: {{ $value }}
                                                </span>
                                                @else
                                                <span class="badge bg-secondary">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Ulasan:</strong></td>
                                            <td>
                                                <div class="border rounded p-2 bg-light">{{ $logEntry->remarks ?? '-' }}</div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Nama Pegawai:</strong></td>
                                            <td>{{ $logEntry->creator->name ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                @endforeach
                                @else
                                <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                                @endif
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark" data-nav-to="laporan-lpi"><i class="fa fa-arrow-left"></i> Kembali</button>
                                <button type="button" class="btn btn-dark" data-nav-to="tindakan">Seterusnya <i class="fa fa-arrow-right"></i></button>
                            </div>
                        </div>

                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel">
                            <h5 class="text-primary">Cetakan Kad</h5>
                            <hr class="border-primary">
                            
                            <form id="card-generation-form" method="POST" action="{{ route('mppi-vessel-application-veselzonab.generate-card.submit', $application->id) }}">
                                @csrf
                                
                                <!-- PIN Verification Section -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fa fa-lock me-2"></i>Pengesahan PIN</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info d-flex align-items-center" role="alert">
                                            <i class="fa fa-info-circle me-2"></i>
                                            <div>Sila masukkan PIN untuk membuka akses cetakan kad. PIN ini adalah untuk keselamatan proses cetakan.</div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <label for="pin_no" class="form-label fw-bold">No PIN <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="password" class="form-control" id="pin_no" name="pin_no" placeholder="Masukkan PIN" required>
                                                    <button class="btn btn-outline-secondary" type="button" id="verify-pin-btn">
                                                        <i class="fa fa-check me-1"></i> Sahkan Pin
                                                    </button>
                                                </div>
                                                <div id="pin-error" class="text-danger mt-1" style="display: none;">
                                                    <i class="fa fa-exclamation-circle me-1"></i>Pin tidak sah.
                                                </div>
                                                <div id="pin-success" class="text-success mt-1" style="display: none;">
                                                    <i class="fa fa-check-circle me-1"></i>Pin disahkan. Sila teruskan dengan cetakan kad.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Printing Section (Hidden until PIN verified) -->
                                <div id="card-printing-section" style="display: none;">
                                    @php
                                        $wrapId = '1';
                                        $licenseNo = $application->vessel->no_pendaftaran ?? 'N/A';
                                    @endphp
                                    
                                    @include('app.VeselZonAB.BDN.pegawai.22_cetakanKad.partial.skrin_cetak_lesen', [
                                        'wrapId' => $wrapId,
                                        'licenseNo' => $licenseNo
                                    ])
                                    
                                    <!-- Form Submit Buttons -->
                                    <div class="d-flex justify-content-end gap-2 mt-4">
                                        <button type="button" class="btn btn-dark" data-nav-to="status-permohonan">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </button>
                                        <button type="submit" class="btn btn-success" id="submit-btn" disabled>
                                            <i class="fa fa-paper-plane"></i> Hantar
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Tab navigation
    function switchTab(targetTabId) {
        const targetTabButton = document.getElementById(targetTabId + '-tab');
        if (targetTabButton) {
            targetTabButton.classList.remove('disabled');
            const tab = new bootstrap.Tab(targetTabButton);
            tab.show();
        }
    }

    const navButtons = document.querySelectorAll('[data-nav-to]');
    navButtons.forEach(button => {
        button.addEventListener('click', function () {
            const targetTabId = this.getAttribute('data-nav-to');
            switchTab(targetTabId);
        });
    });

    // PIN Verification Logic
    const verifyPinBtn = document.getElementById('verify-pin-btn');
    const pinInput = document.getElementById('pin_no');
    const cardPrintingSection = document.getElementById('card-printing-section');
    const pinError = document.getElementById('pin-error');
    const pinSuccess = document.getElementById('pin-success');
    const form = document.getElementById('card-generation-form');

    if (verifyPinBtn) {
        verifyPinBtn.addEventListener('click', function() {
            const pin = pinInput.value;
            if (!pin) {
                alert('Sila masukkan No Pin.');
                return;
            }

            verifyPinBtn.disabled = true;
            verifyPinBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Mengesahkan...';

            fetch('{{ route("mppi-vessel-application-veselzonab.generate-card.verify-pin", $application->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    pin: pin,
                    application_id: '{{ $application->id }}'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Hide error, show success
                    pinError.style.display = 'none';
                    pinSuccess.style.display = 'block';
                    
                    // Show card printing section
                    cardPrintingSection.style.display = 'block';
                    
                    // Update button state
                    pinInput.readOnly = true;
                    verifyPinBtn.innerHTML = '<i class="fa fa-check-circle me-1"></i> Disahkan';
                    verifyPinBtn.classList.remove('btn-outline-secondary');
                    verifyPinBtn.classList.add('btn-success');
                    
                    // Unlock the cetakan partial using its public API
                    if (window.Cetakan && window.Cetakan.unlock) {
                        window.Cetakan.unlock('1');
                    }
                } else {
                    // Show error
                    pinError.style.display = 'block';
                    pinSuccess.style.display = 'none';
                    verifyPinBtn.disabled = false;
                    verifyPinBtn.innerHTML = '<i class="fa fa-check me-1"></i> Sahkan Pin';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                pinError.innerHTML = '<i class="fa fa-exclamation-circle me-1"></i>Ralat berlaku. Sila cuba lagi.';
                pinError.style.display = 'block';
                pinSuccess.style.display = 'none';
                verifyPinBtn.disabled = false;
                verifyPinBtn.innerHTML = '<i class="fa fa-check me-1"></i> Sahkan Pin';
            });
        });
    }

    // Form submission validation
    if (form) {
        form.addEventListener('submit', function(e) {
            // Check if PIN is verified
            if (!pinInput.readOnly) {
                e.preventDefault();
                alert('Sila sahkan PIN terlebih dahulu.');
                return false;
            }

            // Add confirmation
            if (!confirm('Adakah anda pasti untuk menghantar dan merekod cetakan kad ini?')) {
                e.preventDefault();
                return false;
            }
        });
    }

    // File Preview Modal functionality
    const filePreviewModal = document.getElementById('filePreviewModal');
    const filePreviewModalBody = document.getElementById('filePreviewModalBody');

    if (filePreviewModal) {
        filePreviewModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const url = button.getAttribute('data-url');
            const ext = (button.getAttribute('data-ext') || '').toLowerCase();
            let content = '';

            if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                content = `<div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;overflow:auto;"><img src="${url}" alt="Pratonton Gambar" style="max-width:none;max-height:none;width:auto;height:auto;object-fit:contain;" /></div>`;
            } else if (ext === 'pdf') {
                content = `<iframe src="${url}" width="100%" height="100%" style="border:none;display:block;"></iframe>`;
            } else {
                content = `<div class="d-flex align-items-center justify-content-center" style="height:100%;"><a href="${url}" target="_blank" class="btn btn-primary">Muat turun fail</a></div>`;
            }
            filePreviewModalBody.innerHTML = content;
        });

        filePreviewModal.addEventListener('hidden.bs.modal', function() {
            filePreviewModalBody.innerHTML = '';
        });
    }
});
</script>

<!-- File Preview Modal -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
        <div class="modal-content" style="border: none; box-shadow: none;">
            <div class="modal-header" style="border: none; background: #f8f9fa;">
                <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0" id="filePreviewModalBody" style="height: calc(100vh - 120px); background: #f8f9fa;"></div>
        </div>
    </div>
</div>
@endpush
