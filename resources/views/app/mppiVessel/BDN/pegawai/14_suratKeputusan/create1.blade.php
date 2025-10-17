@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Keputusan</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - PK(SPT)</small>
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

        <!-- Main Review Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary">
                <h4 class="mb-0" style="color:white;">Keputusan</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs unclickable-tabs" id="reviewTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="dokumen-tab" data-bs-toggle="tab" data-bs-target="#dokumen" type="button" role="tab" tabindex="-1">Dokumen Permohonan</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="mesyuarat-tab" data-bs-toggle="tab" data-bs-target="#mesyuarat" type="button" role="tab" tabindex="-1">Minit Mesyuarat Kick Off</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="laporan50-tab" data-bs-toggle="tab" data-bs-target="#laporan50" type="button" role="tab" tabindex="-1">Laporan 50%</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="laporan100-tab" data-bs-toggle="tab" data-bs-target="#laporan100" type="button" role="tab" tabindex="-1">Laporan Akhir</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="status-tab" data-bs-toggle="tab" data-bs-target="#status" type="button" role="tab" tabindex="-1">Status</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tindakan-tab" data-bs-toggle="tab" data-bs-target="#tindakan" type="button" role="tab" tabindex="-1">Tindakan</button>
                    </li>
                </ul>
                <form id="reviewForm" method="POST" action="{{ route('mppi-vessel-application-bdn.result-letter-generation.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tab-content mt-3" id="reviewTabContent">
                        <!-- Dokumen Permohonan Tab -->
                        <div class="tab-pane fade show active" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Dokumen Pelan Lakaran Vesel</td>
                                            <td>
                                                @if(isset($application->general_arrangement_path) && $application->general_arrangement_path)
                                                    @php $ext = pathinfo($application->general_arrangement_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->general_arrangement_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($application->appointment_shipyard_letter_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-primary" id="toMesyuaratBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Minit Mesyuarat Kick Off Tab -->
                        <div class="tab-pane fade" id="mesyuarat" role="tabpanel" aria-labelledby="mesyuarat-tab">
                            @if($mesyuarat)
                            <!-- Maklumat Pendahuluan -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Pendahuluan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Tajuk Mesyuarat</td>
                                                    <td><input class="form-control" value="{{ $mesyuarat->meeting_title ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tarikh</td>
                                                    <td><input type="date" class="form-control" value="{{ $mesyuarat->meeting_date ?? '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Masa</td>
                                                    <td><input type="time" class="form-control" value="{{ $mesyuarat->meeting_time ? \Carbon\Carbon::parse($mesyuarat->meeting_time)->format('H:i') : '' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tempat</td>
                                                    <td><input class="form-control" value="{{ $mesyuarat->meeting_location ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Pengerusi</td>
                                                    <td><input class="form-control" value="{{ $mesyuarat->chairperson_name ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Pencatit Minit</td>
                                                    <td><input class="form-control" value="{{ $mesyuarat->secretary_name ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Rujukan Minit</td>
                                                    <td><input class="form-control" value="{{ $mesyuarat->reference_number ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kehadiran</td>
                                                    <td><textarea class="form-control" rows="3" readonly>{{ $mesyuarat->attendance ?? '-' }}</textarea></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Tidak Hadir dengan Maaf</td>
                                                    <td><textarea class="form-control" rows="3" readonly>{{ $mesyuarat->absentees ?? '-' }}</textarea></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Ucapan Pengerusi -->
                            @if(isset($message) && $message->count() > 0)
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">1.0 Ucapan Pengerusi</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                @foreach($message as $index => $msg)
                                                <tr>
                                                    <td class="fw-bold" style="width: 50px;">1.{{ $index + 1 }}</td>
                                                    <td class="fw-bold" style="width: 300px;">Perkara</td>
                                                    <td><input class="form-control" value="{{ $msg->issue ?? '-' }}" readonly></td>
                                                    <td class="fw-bold" style="width: 100px;">Tindakan</td>
                                                    <td><input class="form-control" value="{{ $msg->action ?? '-' }}" readonly></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Perbincangan -->
                            @if(isset($discussion) && $discussion->count() > 0)
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">2.0 Perbincangan</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                @foreach($discussion as $index => $disc)
                                                <tr>
                                                    <td class="fw-bold" style="width: 50px;">2.{{ $index + 1 }}</td>
                                                    <td class="fw-bold" style="width: 300px;">Perkara</td>
                                                    <td><input class="form-control" value="{{ $disc->issue ?? '-' }}" readonly></td>
                                                    <td class="fw-bold" style="width: 100px;">Tindakan</td>
                                                    <td><input class="form-control" value="{{ $disc->action ?? '-' }}" readonly></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Hal-Hal Lain -->
                            @if(isset($otherMatters) && $otherMatters->count() > 0)
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">3.0 Hal-Hal Lain</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                @foreach($otherMatters as $index => $other)
                                                <tr>
                                                    <td class="fw-bold" style="width: 50px;">3.{{ $index + 1 }}</td>
                                                    <td class="fw-bold" style="width: 300px;">Perkara</td>
                                                    <td><input class="form-control" value="{{ $other->issue ?? '-' }}" readonly></td>
                                                    <td class="fw-bold" style="width: 100px;">Tindakan</td>
                                                    <td><input class="form-control" value="{{ $other->action ?? '-' }}" readonly></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Penutup -->
                            @if(isset($postponement) && $postponement->count() > 0)
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">4.0 Penutup</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                @foreach($postponement as $index => $post)
                                                <tr>
                                                    <td class="fw-bold" style="width: 50px;">4.{{ $index + 1 }}</td>
                                                    <td class="fw-bold" style="width: 300px;">Perkara</td>
                                                    <td><input class="form-control" value="{{ $post->issue ?? '-' }}" readonly></td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @else
                            <div class="alert alert-info">
                                Tiada data minit mesyuarat kick off
                            </div>
                            @endif
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toDokumenBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" id="toLaporan50Btn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Laporan 50% Tab -->
                        <div class="tab-pane fade" id="laporan50" role="tabpanel" aria-labelledby="laporan50-tab">
                            @if($pemantauan)
                            <!-- Maklumat Vesel -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Maklumat Vesel</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Jenama Enjin</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->engine_brand ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Model Enjin</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->engine_model ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Kuasa Kuda</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->horsepower ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. Enjin</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->engine_no ?? '-' }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Turbo</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->has_turbo == '1' ? 'Ada' : ($pemantauan->has_turbo == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->engine_pev == '1' ? 'Ada' : ($pemantauan->engine_pev == '0' ? 'Tiada' : '-') }}" readonly></td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">No. PEV</td>
                                                    <td><input class="form-control" value="{{ $pemantauan->engine_pev_no ?? '-' }}" readonly></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Gambar -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-borderless align-middle mb-0">
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold" style="width: 350px;">Gambar Semasa Vesel (1)</td>
                                                    <td>
                                                        @if($pemantauan->vessel_picture_1_path)
                                                            @php $ext = pathinfo($pemantauan->vessel_picture_1_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_1_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Semasa Vesel (2)</td>
                                                    <td>
                                                        @if($pemantauan->vessel_picture_2_path)
                                                            @php $ext = pathinfo($pemantauan->vessel_picture_2_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_2_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Semasa Vesel (3)</td>
                                                    <td>
                                                        @if($pemantauan->vessel_picture_3_path)
                                                            @php $ext = pathinfo($pemantauan->vessel_picture_3_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_3_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Enjin</td>
                                                    <td>
                                                        @if($pemantauan->engine_pic_path)
                                                            @php $ext = pathinfo($pemantauan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar No. Enjin</td>
                                                    <td>
                                                        @if($pemantauan->engine_no_pic_path)
                                                            @php $ext = pathinfo($pemantauan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                                    <td>
                                                        @if($pemantauan->engine_pev_no_pic_path)
                                                            @php $ext = pathinfo($pemantauan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Turbo</td>
                                                    <td>
                                                        @if($pemantauan->engine_turbo_pic_path)
                                                            @php $ext = pathinfo($pemantauan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                        @else
                                                            <input class="form-control" value="Tiada fail" readonly>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">Gambar Generator</td>
                                                    <td>
                                                        @if($pemantauan->engine_generator_pic_path)
                                                            @php $ext = pathinfo($pemantauan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                            @else
                            <div class="alert alert-info">
                                Tiada data laporan 50%
                            </div>
                            @endif
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toMesyuaratBackBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" id="toLaporan100Btn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Laporan 100% Tab -->
                        <div class="tab-pane fade" id="laporan100" role="tabpanel" aria-labelledby="laporan100-tab">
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
                                        <h6 class="fw-bold">Ukuran Dimensi Vesel (UDV)</h6>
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
                                        <h6 class="fw-bold">Ukuran Geometri Vesel (UGV)</h6>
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

                            <!-- Gambar -->
                            <div class="card mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0 text-white">Gambar</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Gambar Vesel -->
                                    <div class="mb-3">
                                        <h6 class="fw-bold">Gambar Vesel</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Gambar Sisi Kanan</td>
                                                        <td>
                                                            @if($laporan->vessel_picture_right_path)
                                                                @php $ext = pathinfo($laporan->vessel_picture_right_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_right_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                            @else
                                                                <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Sisi Kiri</td>
                                                        <td>
                                                            @if($laporan->vessel_picture_left_path)
                                                                @php $ext = pathinfo($laporan->vessel_picture_left_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_left_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                            @else
                                                                <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Hadapan</td>
                                                        <td>
                                                            @if($laporan->vessel_picture_front_path)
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
                                                            @if($laporan->vessel_picture_back_path)
                                                                @php $ext = pathinfo($laporan->vessel_picture_back_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_back_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
                                                            @else
                                                                <input class="form-control" value="Tiada fail" readonly>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar Keseluruhan</td>
                                                        <td>
                                                            @if($laporan->vessel_picture_overall_path)
                                                                @php $ext = pathinfo($laporan->vessel_picture_overall_path, PATHINFO_EXTENSION); @endphp
                                                                <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($laporan->vessel_picture_overall_path) }}" data-ext="{{ $ext }}">Lihat Dokumen</button>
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
                                        <h6 class="fw-bold">Gambar Enjin</h6>
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Gambar Enjin</td>
                                                        <td>
                                                            @if($laporan->engine_pic_path)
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
                                                            @if($laporan->engine_no_pic_path)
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
                                                            @if($laporan->engine_pev_no_pic_path)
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
                                                            @if($laporan->engine_turbo_pic_path)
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
                                                            @if($laporan->engine_generator_pic_path)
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
                            </div>
                            @else
                            <div class="alert alert-info">
                                Tiada data laporan 100%
                            </div>
                            @endif
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toLaporan50BackBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" id="toStatusBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Status Tab -->
                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status-tab">
                            <div class="card card-body shadow-sm bg-light">
                            <h5>Status Permohonan</h5>
                            @if(isset($logs) && $logs->count())
                                @foreach($logs as $log)
                                    <div class="mb-4">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th colspan="2" class="bg-light">
                                                    {{ $log->applicationStatus->name ?? '-' }}
                                                    <span class="float-end text-muted" style="font-weight:normal;">
                                                        {{ $log->created_at ? $log->created_at->format('d/m/Y H:i') : '' }}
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
                                                        if (!is_null($log->review_flag)) {
                                                            $status = $log->review_flag;
                                                            $label = 'Semakan';
                                                            $value = $status == 1 ? 'Lengkap' : 'Tidak Lengkap';
                                                        } elseif (!is_null($log->confirmation_flag)) {
                                                            $status = $log->confirmation_flag;
                                                            $label = 'Pengesahan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
                                                        } elseif (!is_null($log->support_flag)) {
                                                            $status = $log->support_flag;
                                                            $label = 'Sokongan';
                                                            $value = $status == 1 ? 'Sokong' : 'Tidak Sokong';
                                                        } elseif (!is_null($log->decision_flag)) {
                                                            $status = $log->decision_flag;
                                                            $label = 'Keputusan';
                                                            $value = $status == 1 ? 'Sah' : 'Tidak Sah';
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
                                                    <div class="border rounded p-2 bg-light">{{ $log->remarks ?? '-' }}</div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td><strong>Nama Pegawai:</strong></td>
                                                <td>{{ $log->creator->name ?? '-' }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">Tiada log permohonan ditemui.</div>
                            @endif
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toLaporan100BackBtn">
                                    <i class="fa fa-arrow-left"></i> Kembali
                                </button>
                                <button type="button" class="btn btn-primary" id="toTindakanBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Tindakan Tab -->
                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan-tab">
                            <div class="card-body">
                                <!-- Requirements Check -->
                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0 text-white">Keperluan Kelayakan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="requirement-item d-flex align-items-center mb-3">
                                                    <div class="requirement-icon me-3">
                                                        @php
                                                            $grt = $laporan->udv_tonnage ?? 0;
                                                            $grtMet = is_numeric($grt) && $grt < 40;
                                                        @endphp
                                                        @if($grtMet)
                                                            <i class="fas fa-check-circle text-success" style="font-size: 24px;"></i>
                                                        @else
                                                            <i class="fas fa-times-circle text-danger" style="font-size: 24px;"></i>
                                                        @endif
                                                    </div>
                                                    <div class="requirement-content">
                                                        <div class="requirement-title fw-bold">GRT < 40</div>
                                                        <div class="requirement-value text-muted">
                                                            Nilai semasa: {{ $grt }} GRT
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="requirement-item d-flex align-items-center mb-3">
                                                    <div class="requirement-icon me-3">
                                                        @php
                                                            $hp = $laporan->horsepower ?? 0;
                                                            $hpMet = is_numeric($hp) && $hp > 0 && $hp < 250;
                                                        @endphp
                                                        @if($hpMet)
                                                            <i class="fas fa-check-circle text-success" style="font-size: 24px;"></i>
                                                        @else
                                                            <i class="fas fa-times-circle text-danger" style="font-size: 24px;"></i>
                                                        @endif
                                                    </div>
                                                    <div class="requirement-content">
                                                        <div class="requirement-title fw-bold">Kuasa Kuda Enjin 0 < HP < 250</div>
                                                        <div class="requirement-value text-muted">
                                                            Nilai semasa: {{ $hp }} HP
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="alert {{ ($grtMet && $hpMet) ? 'alert-success' : 'alert-warning' }} mb-0">
                                                <i class="fas {{ ($grtMet && $hpMet) ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-2"></i>
                                                @if($grtMet && $hpMet)
                                                    Semua keperluan kelayakan telah dipenuhi.
                                                @else
                                                    Beberapa keperluan kelayakan tidak dipenuhi. Sila semak semula.
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Decision Status -->
                                <div class="mb-3 mt-3">
                                    <label class="form-label fw-bold">Keputusan:</label>
                                    <div class="mt-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_approved" value="1" {{ old('decision_flag', $newlog->decision_flag ?? '') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="decision_approved">
                                                Diluluskan
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_rejected" value="0" {{ old('decision_flag', $newlog->decision_flag ?? '') == '0' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="decision_rejected">
                                                Tidak Diluluskan
                                            </label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="decision_status" id="decision_incomplete" value="-1" {{ old('decision_flag', $newlog->decision_flag ?? '') == '2' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="decision_incomplete">
                                                Tidak Lengkap
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark btn-primary" id="toStatusBackBtn">
                                        <i class="fa fa-arrow-left"></i> Kembali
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

.requirement-item {
    padding: 15px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
}

.requirement-item:hover {
    background-color: #e9ecef;
    border-color: #dee2e6;
}

.requirement-icon {
    flex-shrink: 0;
}

.requirement-content {
    flex-grow: 1;
}

.requirement-title {
    margin-bottom: 5px;
    color: #495057;
}

.requirement-value {
    font-size: 0.9em;
}
</style>
@endpush
@push('scripts')
<script>
// Form submission logic
function submitFinal() {
    const form = document.getElementById('reviewForm');
    form.action = "{{ route('mppi-vessel-application-bdn.result-letter-generation.submit', $application->id) }}";
    form.submit();
}

// Tab navigation
document.addEventListener('DOMContentLoaded', function () {
    // Tab navigation buttons
    const toMesyuaratBtn = document.getElementById('toMesyuaratBtn');
    const toDokumenBtn = document.getElementById('toDokumenBtn');
    const toLaporan50Btn = document.getElementById('toLaporan50Btn');
    const toMesyuaratBackBtn = document.getElementById('toMesyuaratBackBtn');
    const toLaporan100Btn = document.getElementById('toLaporan100Btn');
    const toLaporan50BackBtn = document.getElementById('toLaporan50BackBtn');
    const toStatusBtn = document.getElementById('toStatusBtn');
    const toLaporan100BackBtn = document.getElementById('toLaporan100BackBtn');
    const toTindakanBtn = document.getElementById('toTindakanBtn');
    const toStatusBackBtn = document.getElementById('toStatusBackBtn');

    // Set up tab navigation event listeners
    if (toMesyuaratBtn) {
        toMesyuaratBtn.addEventListener('click', function() {
            var mesyuaratTab = new bootstrap.Tab(document.querySelector('#mesyuarat-tab'));
            mesyuaratTab.show();
        });
    }
    
    if (toDokumenBtn) {
        toDokumenBtn.addEventListener('click', function() {
            var dokumenTab = new bootstrap.Tab(document.querySelector('#dokumen-tab'));
            dokumenTab.show();
        });
    }
    
    if (toLaporan50Btn) {
        toLaporan50Btn.addEventListener('click', function() {
            var laporan50Tab = new bootstrap.Tab(document.querySelector('#laporan50-tab'));
            laporan50Tab.show();
        });
    }
    
    if (toMesyuaratBackBtn) {
        toMesyuaratBackBtn.addEventListener('click', function() {
            var mesyuaratTab = new bootstrap.Tab(document.querySelector('#mesyuarat-tab'));
            mesyuaratTab.show();
        });
    }
    
    if (toLaporan100Btn) {
        toLaporan100Btn.addEventListener('click', function() {
            var laporan100Tab = new bootstrap.Tab(document.querySelector('#laporan100-tab'));
            laporan100Tab.show();
        });
    }
    
    if (toLaporan50BackBtn) {
        toLaporan50BackBtn.addEventListener('click', function() {
            var laporan50Tab = new bootstrap.Tab(document.querySelector('#laporan50-tab'));
            laporan50Tab.show();
        });
    }
    
    if (toStatusBtn) {
        toStatusBtn.addEventListener('click', function() {
            var statusTab = new bootstrap.Tab(document.querySelector('#status-tab'));
            statusTab.show();
        });
    }
    
    if (toLaporan100BackBtn) {
        toLaporan100BackBtn.addEventListener('click', function() {
            var laporan100Tab = new bootstrap.Tab(document.querySelector('#laporan100-tab'));
            laporan100Tab.show();
        });
    }
    
    if (toTindakanBtn) {
        toTindakanBtn.addEventListener('click', function() {
            var tindakanTab = new bootstrap.Tab(document.querySelector('#tindakan-tab'));
            tindakanTab.show();
        });
    }
    
    if (toStatusBackBtn) {
        toStatusBackBtn.addEventListener('click', function() {
            var statusTab = new bootstrap.Tab(document.querySelector('#status-tab'));
            statusTab.show();
        });
    }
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

// Toggle details function for status timeline
function toggleDetails(elementId, button) {
    const detailsElement = document.getElementById(elementId);
    const icon = button.querySelector('i');
    
    if (detailsElement.style.display === 'none') {
        detailsElement.style.display = 'block';
        icon.className = 'fas fa-angle-up';
    } else {
        detailsElement.style.display = 'none';
        icon.className = 'fas fa-angle-down';
    }
}
</script>
@endpush
