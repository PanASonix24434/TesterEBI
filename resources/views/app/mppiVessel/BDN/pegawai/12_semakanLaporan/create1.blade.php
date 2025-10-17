@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Semakan Laporan Akhir Pembinaan Vesel MPPI</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - PPL/PPLD</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>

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
                        <p class="info-label">Vesel:</p>
                        <p class="info-value"><b>{{ $application->vessel->no_pendaftaran ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">No Perolehan:</p>
                        <p class="info-value"><b>{{ $application->approval_no ?? '-' }}</b></p>
                    </div>
                    <div class="col-md-6 applicant-info-item">
                        <p class="info-label">Zon Tangkapan:</p>
                        <p class="info-value"><b>{{ $application->vessel->zon ?? '-' }}</b></p>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Laporan Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary">
                <h4 class="mb-0" style="color:white;">Laporan Akhir Pembinaan Vesel</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs unclickable-tabs" id="laporanTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pemeriksa-tab" data-bs-toggle="tab" data-bs-target="#pemeriksa" type="button" role="tab" tabindex="-1">Maklumat Pemeriksa</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="vesel-tab" data-bs-toggle="tab" data-bs-target="#vesel" type="button" role="tab" tabindex="-1">Maklumat Vesel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="enjin-tab" data-bs-toggle="tab" data-bs-target="#enjin" type="button" role="tab" tabindex="-1">Maklumat Enjin</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perakuan-tab" data-bs-toggle="tab" data-bs-target="#perakuan" type="button" role="tab" tabindex="-1">Perakuan</button>
                    </li>
                </ul>
                <form id="laporanForm" method="POST" action="{{ route('mppi-vessel-application-bdn.100-vessel-construction-report-review.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tab-content mt-3" id="laporanTabContent">
                        <!-- Maklumat Pemeriksa Tab -->
                        <div class="tab-pane fade show active" id="pemeriksa" role="tabpanel" aria-labelledby="pemeriksa-tab">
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
                                            <td><input type="text" class="form-control" value="{{ $laporan->location ?? '' }}" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Pangkalan</td>
                                            <td><input type="text" class="form-control" value="{{ $laporan->base ?? '' }}" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Nama Pegawai Pemeriksa</td>
                                            <td><input type="text" class="form-control" value="{{ $laporan->officer_incharge ?? '' }}" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Tempat Bertugas</td>
                                            <td><input type="text" class="form-control" value="{{ $laporan->place_incharge ?? '' }}" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Jawatan</td>
                                            <td><input type="text" class="form-control" value="{{ $laporan->officer_position ?? '' }}" readonly></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toVeselBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Maklumat Vesel Tab -->
                        <div class="tab-pane fade" id="vesel" role="tabpanel" aria-labelledby="vesel-tab">
                            <!-- Ukuran Dimensi Vesel (UDV) -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Ukuran Dimensi Vesel (UDV)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Panjang (m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->udv_length ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Lebar (m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->udv_width ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Dalam (m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->udv_depth ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tanan (GRT)</td>
                                                    <td><input class="form-control" value="{{ $laporan->udv_tonnage ?? '' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Ukuran Geometri Vesel (UGV) -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Ukuran Geometri Vesel (UGV)</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">A(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_a ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">B(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_b ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">C(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_c ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">D(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_d ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">E(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_e ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">F(m)</td>
                                                    <td><input class="form-control" value="{{ $laporan->ugv_f ?? '' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Gambar Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                            <tr>
                                                <td class="fw-bold">Gambar Keseluruhan</td>
                                                    <td>
                                                        @if($laporan && $laporan->vessel_picture_overall_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Sisi Kiri</td>
                                                    <td>
                                                        @if($laporan && $laporan->vessel_picture_left_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Gambar Sisi Kanan</td>
                                                    <td>
                                                        @if($laporan && $laporan->vessel_picture_right_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Hadapan</td>
                                                    <td>
                                                        @if($laporan && $laporan->vessel_picture_front_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_front_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_front_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Belakang</td>
                                                    <td>
                                                        @if($laporan && $laporan->vessel_picture_back_path)
                                                            @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toPemeriksaBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toEnjinBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Maklumat Enjin Tab -->
                        <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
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
                                                    <td><input class="form-control" value="{{ $laporan->engine_brand ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_model ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                    <td><input class="form-control" value="{{ $laporan->horsepower ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_no ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td><input class="form-control" value="{{ $laporan->has_turbo == '1' ? 'Ada' : ($laporan->has_turbo == '0' ? 'Tiada' : '') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Keadaan Enjin</td>
                                                    <td><input class="form-control" value="{{ $laporan->is_brand_new == '1' ? 'Baru' : ($laporan->is_brand_new == '0' ? 'Terpakai' : '') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_pev == '1' ? 'Ada' : ($laporan->engine_pev == '0' ? 'Tiada' : '') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. PEV</td>
                                                    <td><input class="form-control" value="{{ $laporan->engine_pev_no ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tangki Minyak</td>
                                                    <td><input class="form-control" value="{{ $laporan->fueltank_unit ?? '' }} unit, {{ $laporan->fueltank_capacity ?? '' }} liter" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Generator</td>
                                                    <td><input class="form-control" value="{{ $laporan->generator_hp ?? '' }} k.k, {{ $laporan->generator_power ?? '' }} kW" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Gambar Enjin -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar Enjin</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Gambar Enjin</td>
                                                    <td>
                                                        @if($laporan && $laporan->engine_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar No. Enjin</td>
                                                    <td>
                                                        @if($laporan && $laporan->engine_no_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                                    <td>
                                                        @if($laporan && $laporan->engine_pev_no_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Turbo</td>
                                                    <td>
                                                        @if($laporan && $laporan->engine_turbo_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Generator</td>
                                                    <td>
                                                        @if($laporan && $laporan->engine_generator_pic_path)
                                                            @php $ext = pathinfo($laporan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toVeselBackBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toPerakuanBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Perakuan Tab -->
                        <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                            <div class="card-body">
                                <!-- Review Status -->
                                <div class="mb-3 mt-3">
                                    <label class="form-label fw-bold">Status Semakan</label>
                                    <div class="mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="review_approved" value="1" {{ old('review_status', $log->review_status ?? '') == 'approved' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="review_approved">
                                                Lengkap
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="review_status" id="review_rejected" value="0" {{ old('review_status', $log->review_status ?? '') == 'rejected' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="review_rejected">
                                                Tidak Lengkap
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Ulasan -->
                                <div class="mb-3" id="ulasanDiv">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                    <textarea class="form-control" id="ulasan" name="remarks" rows="4" placeholder="Sila berikan ulasan">{{ old('remarks', $log->remarks ?? '') }}</textarea>
                                </div>
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark btn-primary" id="toEnjinBackBtn2">
                                        <i class="fa fa-arrow-left"></i> Kembali
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                    <button type="button" class="btn btn-primary" onclick="submitFinal()">
                                        <i class="fa fa-paper-plane"></i> Hantar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- File Preview Modal -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="filePreviewModalLabel">Pratonton Fail</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="filePreviewModalBody" style="min-height:500px; display:flex; align-items:center; justify-content:center;"></div>
    </div>
  </div>
</div>
@endsection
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
.unclickable-tabs .nav-link {
    pointer-events: none;
    user-select: none;
    opacity: 0.7;
}
.unclickable-tabs .nav-link.active {
    pointer-events: auto;
    user-select: auto;
    opacity: 1;
}
</style>
@endpush
@push('scripts')
<script>
// Form submission logic
function submitDraft() {
    const form = document.getElementById('laporanForm');
    form.action = "{{ route('mppi-vessel-application-bdn.100-vessel-construction-report-review.save', $application->id) }}";
    form.submit();
}

function submitFinal() {
    const form = document.getElementById('laporanForm');
    form.action = "{{ route('mppi-vessel-application-bdn.100-vessel-construction-report-review.submit', $application->id) }}";
    form.submit();
}

// Show/hide ulasan based on review status
document.addEventListener('DOMContentLoaded', function () {
    // Tab navigation
    const toVeselBtn = document.getElementById('toVeselBtn');
    const toPemeriksaBtn = document.getElementById('toPemeriksaBtn');
    const toEnjinBtn = document.getElementById('toEnjinBtn');
    const toPerakuanBtn = document.getElementById('toPerakuanBtn');
    const toEnjinBackBtn = document.getElementById('toEnjinBackBtn');
    const toVeselBackBtn = document.getElementById('toVeselBackBtn');
    const toEnjinBackBtn2 = document.getElementById('toEnjinBackBtn2');

    // Set up tab navigation event listeners
    if (toVeselBtn) {
        toVeselBtn.addEventListener('click', function() {
            var veselTab = new bootstrap.Tab(document.querySelector('#vesel-tab'));
            veselTab.show();
        });
    }
    
    if (toPemeriksaBtn) {
        toPemeriksaBtn.addEventListener('click', function() {
            var pemeriksaTab = new bootstrap.Tab(document.querySelector('#pemeriksa-tab'));
            pemeriksaTab.show();
        });
    }
    
    if (toEnjinBtn) {
        toEnjinBtn.addEventListener('click', function() {
            var enjinTab = new bootstrap.Tab(document.querySelector('#enjin-tab'));
            enjinTab.show();
        });
    }
    
    if (toPerakuanBtn) {
        toPerakuanBtn.addEventListener('click', function() {
            var perakuanTab = new bootstrap.Tab(document.querySelector('#perakuan-tab'));
            perakuanTab.show();
        });
    }
    
    if (toEnjinBackBtn) {
        toEnjinBackBtn.addEventListener('click', function() {
            var enjinTab = new bootstrap.Tab(document.querySelector('#enjin-tab'));
            enjinTab.show();
        });
    }
    
    if (toVeselBackBtn) {
        toVeselBackBtn.addEventListener('click', function() {
            var veselTab = new bootstrap.Tab(document.querySelector('#vesel-tab'));
            veselTab.show();
        });
    }
    
    if (toEnjinBackBtn2) {
        toEnjinBackBtn2.addEventListener('click', function() {
            var enjinTab = new bootstrap.Tab(document.querySelector('#enjin-tab'));
            enjinTab.show();
        });
    }

    const reviewApproved = document.getElementById('review_approved');
    const reviewRejected = document.getElementById('review_rejected');
    const ulasanDiv = document.getElementById('ulasanDiv');

    function toggleUlasan() {
        if (reviewRejected.checked) {
            ulasanDiv.style.display = 'block';
        } else {
            ulasanDiv.style.display = 'none';
        }
    }

    reviewApproved.addEventListener('change', toggleUlasan);
    reviewRejected.addEventListener('change', toggleUlasan);
    toggleUlasan(); // Initial call to set default state
});

// File preview modal logic
const filePreviewModal = document.getElementById('filePreviewModal');
const filePreviewModalBody = document.getElementById('filePreviewModalBody');

filePreviewModal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const url = button.getAttribute('data-url');
    const ext = (button.getAttribute('data-ext') || '').toLowerCase();
    let content = '';
    
    if(['jpg','jpeg','png','gif','bmp','webp'].includes(ext)) {
        content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
    } else if(ext === 'pdf') {
        content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
    } else {
        content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
    }
    filePreviewModalBody.innerHTML = content;
});

filePreviewModal.addEventListener('hidden.bs.modal', function () {
    filePreviewModalBody.innerHTML = '';
});
</script>
@endpush
