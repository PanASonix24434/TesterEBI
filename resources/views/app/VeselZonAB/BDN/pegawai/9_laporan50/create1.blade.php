@extends('layouts.app')

@push('styles')
<style type="text/css">
    /* You can add custom styles here if needed */
    /* Example: .some-custom-class { color: red; } */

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
                        <h3 class="mb-0">Pengesahan Tarikh Mesyuarat 50% Pembinaan Vesel</h3>
                        <small>Permohonan Pendaftaran Vesel Zon A/B (Bina Baru Dalam Negara) - P(KEJ)</small>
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

                            @include('app.VeselZonAB.BDN.pegawai.basicInfo', [])

                        </div>

                        <!-- Laporan Card -->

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
                            <form id="laporanForm" method="POST" action="{{ route('mppi-vessel-application-veselzonab.50-vessel-construction-report.submit', $application->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="tab-content mt-3" id="laporanTabContent">
                                    <!-- Maklumat Vesel Tab -->
                                    <div class="tab-pane fade show active" id="maklumat" role="tabpanel" aria-labelledby="maklumat-tab">
                                        <div class="table-responsive">
                                            <table class="table table-borderless align-middle mb-0">
                                                <tbody>
                                                    <tr>
                                                        <td class="fw-bold" style="width: 350px;">Jenama Enjin<span class="text-danger">*</span></td>
                                                        <td>
                                                            <select name="engine_brand" class="form-control" placeholder="Jenama">
                                                                <option selected disabled>Sila pilih</option>
                                                                <option value="jenama_Cummins">CUMMINS</option>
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
                                                        <td class="fw-bold">Model Enjin<span class="text-danger">*</span></td>
                                                        <td><input name="engine_model" class="form-control" placeholder="Model" value="{{ old('engine_model', $pemantauan->engine_model ?? '') }}"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Kuasa Kuda<span class="text-danger">*</span></td>
                                                        <td><input name="horsepower" class="form-control" placeholder="Kuasa Kuda" value="{{ old('horsepower', $pemantauan->horsepower ?? '') }}"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">No. Enjin<span class="text-danger">*</span></td>
                                                        <td><input name="engine_no" class="form-control" placeholder="No. Enjin" value="{{ old('engine_no', $pemantauan->engine_no ?? '') }}"></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Turbo<span class="text-danger">*</span></td>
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
                                                        <td class="fw-bold">Penandaan Enjin Vesel (PEV)<span class="text-danger">*</span></td>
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
                                        <hr>
                                        <div class="d-flex justify-content-end gap-2 mt-4">
                                            <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                <i class="fa fa-save"></i> Simpan
                                            </button>
                                            <button type="button" class="btn btn-dark" id="toGambarBtn">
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
                                                        <td class="fw-bold">Gambar Enjin<span class="text-danger">*</span></td>
                                                        <td>
                                                            <input type="file" name="engine_pic_path" class="form-control">
                                                            @if(!empty($pemantauan->engine_pic_path))
                                                            @php $ext = pathinfo($pemantauan->engine_pic_path, PATHINFO_EXTENSION); @endphp
                                                            <button type="button" class="btn btn-link ms-2 p-0" data-bs-toggle="modal" data-bs-target="#filePreviewModal" data-url="{{ Storage::url($pemantauan->engine_pic_path) }}" data-ext="{{ $ext }}">Lihat Fail</button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="fw-bold">Gambar No. Enjin<span class="text-danger">*</span></td>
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
                                                        <td class="fw-bold">Gambar <i>Generator</i><span class="text-danger">*</span></td>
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
                                        <hr>
                                        <div class="d-flex justify-content-end gap-2 mt-4">
                                            <button type="button" class="btn btn-dark" id="toMaklumatBtn">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </button>
                                            <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                <i class="fa fa-save"></i> Simpan
                                            </button>
                                            <button type="button" class="btn btn-dark" id="toPerakuanBtn">
                                                Seterusnya <i class="fa fa-arrow-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Perakuan Tab -->
                                    <div class="tab-pane fade" id="perakuan" role="tabpanel" aria-labelledby="perakuan-tab">
                                        <div class="card-body">
                                            <!-- Ulasan -->
                                            <div class="mb-3 mt-3" id="ulasanDiv">
                                                <label for="ulasan" class="form-label fw-bold">Ulasan<span class="text-danger">*</span></label>
                                                <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Sila berikan ulasan">{{ old('ulasan', $pemantauan->ulasan ?? '') }}</textarea>
                                            </div>

                                            <!-- Declaration Checkbox -->
                                            <div class="form-check mt-3">
                                                <input class="form-check-input" type="checkbox" value="1" id="confirmation_flag" name="confirmation_flag" {{ old('confirmation_flag') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="confirmation_flag">
                                                    Saya dengan ini mengesahkan bahawa semua maklumat yang dikemukakan dalam laporan adalah seperti pemantauan yang dijalankan.<span class="text-danger">*</span>
                                                </label>
                                            </div>
                                            <hr>
                                            <!-- Action Buttons -->
                                            <div class="d-flex justify-content-end gap-2 mt-4">
                                                <button type="button" class="btn btn-dark" id="toGambarBackBtn">
                                                    <i class="fa fa-arrow-left"></i> Kembali
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="submitDraft()">
                                                    <i class="fa fa-save"></i> Simpan
                                                </button>
                                                <button type="button" class="btn btn-success" onclick="submitFinal()">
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

            <!-- Approval Document Modal -->
            <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-fullscreen-lg-down">
                    <div class="modal-content" style="border: none; box-shadow: none;">
                        <div class="modal-header" style="border: none; background: #f8f9fa;">
                            <h5 class="modal-title" id="approvalModalLabel">Dokumen Kelulusan Perolehan</h5>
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

            <!-- Validation Modal -->
            <div class="modal fade" id="validationModal" tabindex="-1" aria-labelledby="validationModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary">
                            <h5 class="modal-title text-white" id="validationModalLabel">
                                <i class="fas fa-exclamation-triangle"></i> Maklumat Tidak Lengkap
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">Sila lengkapkan semua maklumat yang diperlukan sebelum menghantar laporan:</p>
                            <ul id="validationErrors" class="list-unstyled mb-0">
                                <!-- Validation errors will be populated here -->
                            </ul>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                        </div>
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

                // Tab unlocking functionality
                document.addEventListener('DOMContentLoaded', function() {
                    const tabContainer = document.getElementById('laporanTab');
                    const tabLinks = tabContainer.querySelectorAll('.nav-link');

                    // Listen for tab changes
                    tabContainer.addEventListener('shown.bs.tab', function(event) {
                        const activeTabId = event.target.getAttribute('data-bs-target');

                        // Check if the Perakuan tab is now active
                        if (activeTabId === '#perakuan') {
                            // Unlock all tabs by removing the unclickable-tabs class
                            tabContainer.classList.remove('unclickable-tabs');

                            // Add visual indication that tabs are now clickable
                            tabLinks.forEach(link => {
                                link.style.opacity = '1';
                                link.style.pointerEvents = 'auto';
                                link.style.userSelect = 'auto';
                                link.style.cursor = 'pointer';
                            });

                            // Optional: Add a subtle animation or indicator
                            tabLinks.forEach(link => {
                                link.style.transition = 'opacity 0.3s ease';
                            });
                        }
                    });
                });
                // Form validation function
                function validateForm() {
                    const errors = [];
                    const fieldMappings = {
                        'engine_brand': 'Jenama Enjin'
                        , 'engine_model': 'Model Enjin'
                        , 'horsepower': 'Kuasa Kuda'
                        , 'engine_no': 'No. Enjin'
                        , 'has_turbo': 'Turbo'
                        , 'engine_pev': 'Penandaan Enjin Vesel (PEV)'
                        , 'vessel_picture_1_path': 'Gambar Semasa Vesel (1)'
                        , 'vessel_picture_2_path': 'Gambar Semasa Vesel (2)'
                        , 'vessel_picture_3_path': 'Gambar Semasa Vesel (3)'
                        , 'engine_pic_path': 'Gambar Enjin'
                        , 'engine_no_pic_path': 'Gambar No. Enjin'
                        , 'engine_generator_pic_path': 'Gambar Generator'
                        , 'ulasan': 'Ulasan'
                        , 'confirmation_flag': 'Pengesahan'
                    };

                    // Check text inputs and selects
                    Object.keys(fieldMappings).forEach(fieldName => {
                        if (fieldName === 'confirmation_flag') {
                            const checkbox = document.querySelector(`input[name="${fieldName}"]`);
                            if (!checkbox || !checkbox.checked) {
                                errors.push(fieldMappings[fieldName]);
                            }
                        } else if (fieldName.startsWith('vessel_picture_') || fieldName.startsWith('engine_') && fieldName.endsWith('_path')) {
                            // Check file inputs
                            const fileInput = document.querySelector(`input[name="${fieldName}"]`);
                            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                                errors.push(fieldMappings[fieldName]);
                            }
                        } else {
                            // Check text inputs, selects, and textareas
                            const input = document.querySelector(`input[name="${fieldName}"], select[name="${fieldName}"], textarea[name="${fieldName}"]`);
                            if (!input || !input.value || input.value.trim() === '') {
                                errors.push(fieldMappings[fieldName]);
                            }
                        }
                    });

                    return errors;
                }

                // Show validation modal
                function showValidationModal(errors) {
                    const validationErrors = document.getElementById('validationErrors');
                    validationErrors.innerHTML = '';

                    errors.forEach(error => {
                        const li = document.createElement('li');
                        li.innerHTML = `<i class="fas fa-times-circle text-danger me-2"></i>${error}`;
                        li.className = 'mb-2';
                        validationErrors.appendChild(li);
                    });

                    const validationModal = new bootstrap.Modal(document.getElementById('validationModal'));
                    validationModal.show();
                }


                // Form submission logic with validation
                function submitDraft() {
                    const errors = validateForm();
                    if (errors.length > 0) {
                        showValidationModal(errors);
                        return;
                    }

                    const form = document.getElementById('laporanForm');
                    form.action = "{{ route('mppi-vessel-application-veselzonab.50-vessel-construction-report.save', $application->id) }}";
                    form.submit();
                }

                function submitFinal() {
                    const errors = validateForm();
                    if (errors.length > 0) {
                        showValidationModal(errors);
                        return;
                    }

                    const form = document.getElementById('laporanForm');
                    form.action = "{{ route('mppi-vessel-application-veselzonab.50-vessel-construction-report.submit', $application->id) }}";
                    form.submit();
                }
                // Enable/disable fields logic (PEV, Turbo)
                document.addEventListener('DOMContentLoaded', function() {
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
                filePreviewModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const url = button.getAttribute('data-url');
                    const ext = (button.getAttribute('data-ext') || '').toLowerCase();
                    let content = '';
                    if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'].includes(ext)) {
                        content = `<img src="${url}" alt="Pratonton Gambar" style="max-width:100%;max-height:80vh;display:block;margin:auto;" />`;
                    } else if (ext === 'pdf') {
                        content = `<iframe src="${url}" width="100%" height="600px" style="border:none;"></iframe>`;
                    } else {
                        content = `<a href="${url}" target="_blank">Muat turun fail</a>`;
                    }
                    filePreviewModalBody.innerHTML = content;
                });
                filePreviewModal.addEventListener('hidden.bs.modal', function() {
                    filePreviewModalBody.innerHTML = '';
                });

                // Approval Modal functionality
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
                    <iframe src="${documentUrl}" width="100%" height="100%" style="border:none;display:block;" title="Dokumen Kelulusan Perolehan"></iframe>
                `;
                            }, 500);
                        } else {
                            // Show no document message
                            approvalModalBody.innerHTML = `
                <div class="text-center">
                    <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tiada dokumen kelulusan perolehan tersedia</p>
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

            </script>
            @endpush
