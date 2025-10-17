@extends('layouts.app')

@section('content')
<div id="app-content">
    <div class="app-content-area">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                    <!-- Page header -->
                    <div class="mb-5">
                        <h3 class="mb-0">Laporan Pemantauan Kemajuan 50% Pembinaan Vesel MPPI</h3>
                        <small>Permohonan Vesel MPPI (Bina Baru Dalam Negara) - P(KEJ)</small>
                    </div>
                </div>
                <div class="col-md-6"></div>
            </div>
            @php
                $today = \Carbon\Carbon::now()->toDateString();
            @endphp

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
                <h4 class="mb-0" style="color:white;">Laporan Pemantauan Kemajuan</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs unclickable-tabs" id="laporanTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="maklumat-tab" data-bs-toggle="tab" data-bs-target="#maklumat" type="button" role="tab" tabindex="-1">Maklumat Vesel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="gambar-tab" data-bs-toggle="tab" data-bs-target="#gambar" type="button" role="tab" tabindex="-1">Gambar</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="perakuan-tab" data-bs-toggle="tab" data-bs-target="#perakuan" type="button" role="tab" tabindex="-1">Perakuan</button>
                    </li>
                </ul>
                <form id="laporanForm" method="POST" action="{{ route('mppi-vessel-application-bdn.50-vessel-construction-report.submit', $application->id) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tab-content mt-3" id="laporanTabContent">
                        <!-- Maklumat Vesel Tab -->
                        <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold" style="width: 350px;">Jenama Enjin</td>
                                            <td>
                                                <select name="engine_brand" class="form-control" placeholder="Jenama">
                                                    <option selected disabled>Sila pilih</option>
                                                    <option value="jenama_Cummins" >CUMMINS</option>
                                                    <option value="jenama_Nissan">NISSAN</option>
                                                    <option value="jenama_Hino">HINO</option>
                                                    <option value="jenama_Mitsubishi">MITSUBISHI</option>
                                                    <option value="jenama_Weichai">WEICHAI</option>
                                                    <option value="jenama_Yanmar">YANMAR</option>
                                                    <option value='Honda' {{ old('engine_brand', $pemantauan->engine_brand ?? '') == 'Honda' ? 'selected' : '' }}>Honda</option>
                                                    <option value='Yamaha' {{ old('engine_brand', $pemantauan->engine_brand ?? '') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Model Enjin</td>
                                            <td><input name="engine_model" class="form-control" placeholder="Model" value="{{ old('engine_model', $pemantauan->engine_model ?? '') }}"></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Kuasa Kuda</td>
                                            <td><input name="horsepower" class="form-control" placeholder="Kuasa Kuda" value="{{ old('horsepower', $pemantauan->horsepower ?? '') }}"></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">No. Enjin</td>
                                            <td><input name="engine_no" class="form-control" placeholder="No. Enjin" value="{{ old('engine_no', $pemantauan->engine_no ?? '') }}"></td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Turbo</td>
                                            <td>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="has_turbo" value="1" id="turbo_ada" {{ old('has_turbo', $pemantauan->has_turbo ?? '') == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="turbo_ada">Ada</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="has_turbo" value="0" id="turbo_tiada" {{ old('has_turbo', $pemantauan->has_turbo ?? '') == '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="turbo_tiada">Tiada</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Penandaan Enjin Vesel (PEV)</td>
                                            <td>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="engine_pev" value="1" id="pev_ada" {{ old('engine_pev', $pemantauan->engine_pev ?? '') == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="pev_ada">Ada</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="engine_pev" value="0" id="pev_tiada" {{ old('engine_pev', $pemantauan->engine_pev ?? '') == '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="pev_tiada">Tiada</label>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">No. PEV</td>
                                            <td><input name="engine_pev_no" id="engine_pev_no" class="form-control" placeholder="No. PEV" value="{{ old('engine_pev_no', $pemantauan->engine_pev_no ?? '') }}" {{ old('engine_pev', $pemantauan->engine_pev ?? '') == '1' ? '' : 'disabled' }}></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-secondary" onclick="submitDraft()">
                                    <i class="fa fa-save"></i> Simpan
                                </button>
                                <button type="button" class="btn btn-primary" id="toGambarBtn">
                                    Seterusnya <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Gambar Tab -->
                        <div class="tab-pane fade" id="gambar" role="tabpanel" aria-labelledby="gambar-tab">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold">Gambar Semasa Vesel (1)<span class="text-danger">*</span></td>
                                            <td>
                                                <input type="file" name="vessel_picture_1_path" class="form-control">
                                                @if(!empty($pemantauan->vessel_picture_1_path))
                                                    @php $ext = pathinfo($pemantauan->vessel_picture_1_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_1_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar Semasa Vesel (2)<span class="text-danger">*</span></td>
                                            <td>
                                                <input type="file" name="vessel_picture_2_path" class="form-control">
                                                @if(!empty($pemantauan->vessel_picture_2_path))
                                                    @php $ext = pathinfo($pemantauan->vessel_picture_2_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_2_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar Semasa Vesel (3)<span class="text-danger">*</span></td>
                                            <td>
                                                <input type="file" name="vessel_picture_3_path" class="form-control">
                                                @if(!empty($pemantauan->vessel_picture_3_path))
                                                    @php $ext = pathinfo($pemantauan->vessel_picture_3_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->vessel_picture_3_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar Enjin</td>
                                            <td>
                                                <input type="file" name="engine_pic_path" class="form-control">
                                                @if(!empty($pemantauan->engine_pic_path))
                                                    @php $ext = pathinfo($pemantauan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar No. Enjin</td>
                                            <td>
                                                <input type="file" name="engine_no_pic_path" class="form-control">
                                                @if(!empty($pemantauan->engine_no_pic_path))
                                                    @php $ext = pathinfo($pemantauan->engine_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar Penanda Enjin Vesel (PEV)</td>
                                            <td>
                                                <input type="file" name="engine_pev_no_pic_path" id="engine_pev_no_pic_path" class="form-control">
                                                @if(!empty($pemantauan->engine_pev_no_pic_path))
                                                    @php $ext = pathinfo($pemantauan->engine_pev_no_pic_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pev_no_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar Turbo</td>
                                            <td>
                                                <input type="file" name="engine_turbo_pic_path" id="engine_turbo_pic_path" class="form-control">
                                                @if(!empty($pemantauan->engine_turbo_pic_path))
                                                    @php $ext = pathinfo($pemantauan->engine_turbo_pic_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_turbo_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Gambar <i>Generator</i></td>
                                            <td>
                                                <input type="file" name="engine_generator_pic_path" class="form-control">
                                                @if(!empty($pemantauan->engine_generator_pic_path))
                                                    @php $ext = pathinfo($pemantauan->engine_generator_pic_path, PATHINFO_EXTENSION); @endphp
                                                    <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_generator_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <button type="button" class="btn btn-dark btn-primary" id="toMaklumatBtn">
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
                                <!-- Ulasan -->
                                <div class="mb-3 mt-3" id="ulasanDiv">
                                    <label for="ulasan" class="form-label fw-bold">Ulasan</label>
                                    <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Sila berikan ulasan">{{ old('ulasan', $pemantauan->ulasan ?? '') }}</textarea>
                                </div>

                                <!-- Declaration Checkbox -->
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="checkbox" value="1" id="confirmation_flag" name="confirmation_flag" {{ old('confirmation_flag') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="confirmation_flag">
                                        Saya dengan ini mengesahkan bahawa semua maklumat yang dikemukakan dalam laporan adalah seperti pemantauan yang dijalankan.
                                    </label>
                                </div>
                                <!-- Action Buttons -->
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-dark btn-primary" id="toGambarBackBtn">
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
// Tab navigation
const toGambarBtn = document.getElementById('toGambarBtn');
const toMaklumatBtn = document.getElementById('toMaklumatBtn');
const toPerakuanBtn = document.getElementById('toPerakuanBtn');
const toGambarBackBtn = document.getElementById('toGambarBackBtn');
if (toGambarBtn && toMaklumatBtn && toPerakuanBtn && toGambarBackBtn) {
    toGambarBtn.addEventListener('click', function() {
        var gambarTab = new bootstrap.Tab(document.querySelector('#gambar-tab'));
        gambarTab.show();
    });
    toMaklumatBtn.addEventListener('click', function() {
        var maklumatTab = new bootstrap.Tab(document.querySelector('#maklumat-tab'));
        maklumatTab.show();
    });
    toPerakuanBtn.addEventListener('click', function() {
        var perakuanTab = new bootstrap.Tab(document.querySelector('#perakuan-tab'));
        perakuanTab.show();
    });
    toGambarBackBtn.addEventListener('click', function() {
        var gambarTab = new bootstrap.Tab(document.querySelector('#gambar-tab'));
        gambarTab.show();
    });
}
// Form submission logic
function submitDraft() {
    const form = document.getElementById('laporanForm');
    form.action = "{{ route('mppi-vessel-application-bdn.50-vessel-construction-report.save', $application->id) }}";
    form.submit();
}
function submitFinal() {
    const form = document.getElementById('laporanForm');
    form.action = "{{ route('mppi-vessel-application-bdn.50-vessel-construction-report.submit', $application->id) }}";
    form.submit();
}
// Enable/disable fields logic (PEV, Turbo)
document.addEventListener('DOMContentLoaded', function () {
    function togglePEVNo() {
        var isPEVAda = document.getElementById('pev_ada').checked;
        document.getElementById('engine_pev_no').disabled = !isPEVAda;
        document.getElementById('engine_pev_no_pic_path').disabled = !isPEVAda;
        if (!isPEVAda) {
            document.getElementById('engine_pev_no').value = "";
            document.getElementById('engine_pev_no_pic_path').value = "";
        }
        var isTurboAda = document.getElementById('turbo_ada').checked;
        document.getElementById('engine_turbo_pic_path').disabled = !isTurboAda;
        if (!isTurboAda) {
            document.getElementById('engine_turbo_pic_path').value = "";
        }
    }
    togglePEVNo();
    document.getElementById('pev_ada').addEventListener('change', togglePEVNo);
    document.getElementById('pev_tiada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_ada').addEventListener('change', togglePEVNo);
    document.getElementById('turbo_tiada').addEventListener('change', togglePEVNo);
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
