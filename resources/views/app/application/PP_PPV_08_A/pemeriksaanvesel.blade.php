@extends('layouts.app')

@push('styles')
    <style type="text/css">
        .form-control {
            border-radius: 5px;
        }

        .form-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .form-group {
            flex: 1;
        }

        .download-link {
            color: #007bff;
            text-decoration: none;
        }

        .download-link:hover {
            text-decoration: underline;
        }
    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md">
                        <div class="mb-5">
                            <h3 class="mb-0">Penetapan Pemeriksaan Vesel Dan Peralatan Menangkap Ikan Khas</h3>
                            <small>Permohonan Pendaftaran Vesel Dan Peralatan Menangkap Ikan (Khas) - Bina Baru Dalam Negara - KDP</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                    </div>
                </div>
                @php
                    $today = \Carbon\Carbon::now()->toDateString();
                @endphp

                @include('app.application.PP_PPV_08_A.partials.basicInfo', [])

                @php
                    $activeTab = old('active_tab', 'dokumen');
                @endphp

                <div class="card mb-4">
                    <div class="card-header">
                        <ul class="nav nav-tabs card-header-tabs" id="pengesahanGATabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'pemohon' ? 'active' : '' }}" id="pemohon-tab"
                                    data-bs-toggle="tab" href="#pemohon" role="tab" aria-controls="pemohon"
                                    aria-selected="{{ $activeTab === 'pemohon' ? 'true' : 'false' }}">Pemohon</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'vesel' ? 'active' : '' }}" id="vesel-tab"
                                    data-bs-toggle="tab" href="#vesel" role="tab" aria-controls="vesel"
                                    aria-selected="{{ $activeTab === 'vesel' ? 'true' : 'false' }}">Vesel</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'permohonan' ? 'active' : '' }}" id="permohonan-tab"
                                    data-bs-toggle="tab" href="#permohonan" role="tab" aria-controls="permohonan"
                                    aria-selected="{{ $activeTab === 'permohonan' ? 'true' : 'false' }}">Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'dokumen' ? 'active' : '' }}" id="dokumen-tab"
                                    data-bs-toggle="tab" href="#dokumen" role="tab" aria-controls="dokumen"
                                    aria-selected="{{ $activeTab === 'dokumen' ? 'true' : 'false' }}">Dokumen</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'kesalahan' ? 'active' : '' }}" id="kesalahan-tab"
                                    data-bs-toggle="tab" href="#kesalahan" role="tab" aria-controls="kesalahan"
                                    aria-selected="{{ $activeTab === 'kesalahan' ? 'true' : 'false' }}">Rekod Kesalahan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'lpi' ? 'active' : '' }}" id="lpi-tab"
                                    data-bs-toggle="tab" href="#lpi" role="tab" aria-controls="lpi"
                                    aria-selected="{{ $activeTab === 'lpi' ? 'true' : 'false' }}">Laporan LPI</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'laporanKejuruteraan' ? 'active' : '' }}"
                                    id="laporanKejuruteraan-tab" data-bs-toggle="tab" href="#laporanKejuruteraan" role="tab"
                                    aria-controls="laporanKejuruteraan"
                                    aria-selected="{{ $activeTab === 'laporanKejuruteraan' ? 'true' : 'false' }}">Laporan
                                    Kejuruteraan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'status' ? 'active' : '' }}" id="status-tab"
                                    data-bs-toggle="tab" href="#status" role="tab" aria-controls="status"
                                    aria-selected="{{ $activeTab === 'status' ? 'true' : 'false' }}">Status Permohonan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ $activeTab === 'tindakan' ? 'active' : '' }}" id="tindakan-tab"
                                    data-bs-toggle="tab" href="#tindakan" role="tab" aria-controls="tindakan"
                                    aria-selected="{{ $activeTab === 'tindakan' ? 'true' : 'false' }}">Tindakan</a>
                            </li>
                        </ul>
                    </div>

                    <form id="reviewForm" method="POST"
                        action="{{ route('special-vessel-application-new.tarikh-hadir-pemeriksaan.save', $application->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="active_tab" id="activeTabInput" value="{{ $activeTab }}">

                        <div class="tab-content mt-3" id="pengesahanGATabContent">
                            <div class="tab-pane fade {{ $activeTab === 'pemohon' ? 'show active' : '' }}" id="pemohon"
                                role="tabpanel" aria-labelledby="pemohon-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.pemilik.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'vesel' ? 'show active' : '' }}" id="vesel"
                                role="tabpanel" aria-labelledby="vesel-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.vesel.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'permohonan' ? 'show active' : '' }}"
                                id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.permohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'dokumen' ? 'show active' : '' }}" id="dokumen"
                                role="tabpanel" aria-labelledby="dokumen-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.dokumen.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'kesalahan' ? 'show active' : '' }}" id="kesalahan"
                                role="tabpanel" aria-labelledby="kesalahan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodKesalahan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'lpi' ? 'show active' : '' }}" id="lpi"
                                role="tabpanel" aria-labelledby="lpi-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodLPI.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'laporanKejuruteraan' ? 'show active' : '' }}"
                                id="laporanKejuruteraan" role="tabpanel" aria-labelledby="laporanKejuruteraan-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.rekodGA.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'status' ? 'show active' : '' }}" id="status"
                                role="tabpanel" aria-labelledby="status-tab">
                                <div class="card-body">
                                    @include('app.application.PP_PPV_08_A.partials.tab.statusPermohonan.skrin_1')
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'tindakan' ? 'show active' : '' }}" id="tindakan"
                                role="tabpanel" aria-labelledby="tindakan-tab">
                                <div class="card-body bg-primary">
                                    <h4 class="mb-0" style="color:white;">Pengesahan Tarikh</h4>
                                </div>
                                <div class="card-body" style="margin-left:10px; margin-right:10px;">
                                    <!-- Meeting Details Section -->
                                    <div class="mb-3">
                                        <label for="current_meeting_date" class="form-label fw-bold">Cadangan Tarikh</label>
                                        <input type="text" class="form-control" id="current_meeting_date"
                                            name="current_meeting_date"
                                            value="{{ isset($kickoff->suggested_date) ? \Carbon\Carbon::parse($kickoff->suggested_date)->format('d/m/Y') : '-' }}"
                                            readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="meeting_time" class="form-label fw-bold">Cadangan Masa</label>
                                        <input type="text" class="form-control" id="meeting_time" name="meeting_time"
                                            value="{{ isset($kickoff->meeting_time) ? \Carbon\Carbon::parse($kickoff->meeting_time)->format('h:i A') : '-' }}"
                                            readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="shipyard" class="form-label fw-bold">Lokasi Pemeriksaan</label>
                                        <input type="text" class="form-control" id="shipyard" name="shipyard"
                                            value="{{ $kickoff->shipyard_suggestion ?? '-' }}" readonly>
                                    </div>
                                    <!-- Persetujuan Section -->
                                    <div class="form-group mb-3">
                                        <label class="form-label fw-bold">Persetujuan <span
                                                class="text-danger">*</span></label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="persetujuan" id="ya"
                                                value="ya" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'ya' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="ya">Ya</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="persetujuan" id="tidak"
                                                value="tidak" {{ old('persetujuan', $kickoff->persetujuan ?? '') == 'tidak' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tidak">Tidak</label>
                                        </div>
                                    </div>
                                    <!-- New Date/Time/Shipyard Fields (hidden by default, shown if 'tidak' is selected) -->
                                    <div id="newDateFields" style="display: none;">
                                        <div class="mb-3">
                                            <label for="newdate" class="form-label fw-bold">Tarikh Baru</label>
                                            <input type="date" class="form-control" id="newdate" name="newdate"
                                                value="{{ old('newdate', isset($kickoff->new_date) ? \Carbon\Carbon::parse($kickoff->new_date)->format('Y-m-d') : '') }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_meeting_time" class="form-label fw-bold">Masa Baru</label>
                                            <input type="time" class="form-control" id="new_meeting_time"
                                                name="new_meeting_time"
                                                value="{{ old('new_meeting_time', isset($kickoff->new_meeting_time) ? \Carbon\Carbon::parse($kickoff->new_meeting_time)->format('H:i') : '') }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="new_shipyard_suggestion" class="form-label fw-bold">Lokasi
                                                Pemeriksaan</label>
                                            <input type="text" class="form-control" id="new_shipyard_suggestion"
                                                name="new_shipyard_suggestion"
                                                value="{{ old('new_shipyard_suggestion', $kickoff->new_shipyard_suggestion ?? '') }}">
                                        </div>
                                    </div>
                                    <!-- Nama Pegawai Pemeriksa -->
                                    <div class="form-group mb-4">
                                        <label for="nama_pengerusi" class="form-label fw-bold">Nama Pegawai Pemeriksa 1<span
                                                class="text-danger">*</span></label>
                                        <select name="nama_pemeriksa_satu" id="nama_pengerusi"
                                            class="form-control @error('nama_pemeriksa_satu') is-invalid @enderror"
                                            required>
                                            <option value="">Pilihan Nama</option>
                                            {{-- @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('nama_pemeriksa_satu', $kickoff->
                                                inspector_one_id ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                            @endforeach --}}
                                            @forelse($kcpkej as $user)
                                                <option value="{{ $user->id }}" @selected (old('nama_pemeriksa_satu', $kickoff->inspector_one_id ?? '') == $user->id)>{{ $user->name }}
                                                </option>
                                            @empty
                                                <option disabled>Tiada pemohon ditemui</option>
                                            @endforelse
                                        </select>
                                        @error('nama_pemeriksa_satu')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label for="nama_pengerusi_2" class="form-label fw-bold">Nama Pegawai Pemeriksa
                                            2<span class="text-danger">*</span></label>
                                        <select name="nama_pemeriksa_dua" id="nama_pengerusi_2"
                                            class="form-control @error('nama_pemeriksa_dua') is-invalid @enderror" required>
                                            <option value="">Pilihan Nama</option>
                                            {{-- @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('nama_pemeriksa_dua', $kickoff->
                                                inspector_two_id ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                            @endforeach --}}
                                            @forelse($kdpfa as $user)
                                                <option value="{{ $user->id }}" @selected (old('nama_pemeriksa_dua', $kickoff->inspector_two_id ?? '') == $user->id)>{{ $user->name }}
                                                </option>
                                            @empty
                                                <option disabled>Tiada pemohon ditemui</option>
                                            @endforelse
                                        </select>
                                        @error('nama_pemeriksa_dua')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label for="nama_pengerusi_3" class="form-label fw-bold">Pemohon</label>
                                        <select name="nama_pengerusi_3" id="nama_pengerusi_3"
                                            class="form-control @error('nama_pengerusi_3') is-invalid @enderror">
                                            <option value="">Pilihan Nama</option>
                                            {{-- @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('nama_pengerusi_3', $kickoff->
                                                inspector_three_id ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }}
                                            </option>
                                            @endforeach --}}
                                            @forelse ($pemohon as $user)
                                                <option value="{{ $user->id }}" @selected (old('nama_pengerusi_3', $kickoff->inspector_three_id ?? '') == $user->id)>{{ $user->name }}
                                                </option>
                                            @empty
                                                <option disabled>Tiada pemohon ditemui</option>
                                            @endforelse
                                        </select>
                                        @error('nama_pengerusi_3')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-dark d-none" id="btnPrevTab">
                                <i class="fa fa-arrow-left me-1"></i> Kembali
                            </button>
                            <button type="button" class="btn btn-light" id="btnNextTab">
                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                            </button>
                            <button type="button" class="btn btn-primary d-none" id="btnSubmitFinal">
                                <i class="fa fa-paper-plane me-1"></i> Hantar
                            </button>
                        </div>
                    </form>
                </div>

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
                <div class="modal-body p-0" id="approvalModalBody"
                    style="height: calc(100vh - 120px); background: #f8f9fa;">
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
        document.addEventListener('DOMContentLoaded', function () {
            const ya = document.getElementById('ya');
            const tidak = document.getElementById('tidak');
            const newDateFields = document.getElementById('newDateFields');
            const newdate = document.getElementById('newdate');
            const new_meeting_time = document.getElementById('new_meeting_time');
            const new_shipyard_suggestion = document.getElementById('new_shipyard_suggestion');

            const reviewForm = document.getElementById('reviewForm');
            const submitUrl = "{{ route('special-vessel-application-new.tarikh-hadir-pemeriksaan.submit', $application->id) }}";

            const prevButton = document.getElementById('btnPrevTab');
            const nextButton = document.getElementById('btnNextTab');
            const submitButton = document.getElementById('btnSubmitFinal');
            const activeTabInput = document.getElementById('activeTabInput');
            const tabLinks = Array.from(document.querySelectorAll('#pengesahanGATabs .nav-link'));

            if (ya && tidak && newDateFields) {
                function toggleNewFields() {
                    if (tidak.checked) {
                        newDateFields.style.display = 'block';
                        if (newdate) newdate.required = true;
                        if (new_meeting_time) new_meeting_time.required = true;
                        if (new_shipyard_suggestion) new_shipyard_suggestion.required = true;
                    } else {
                        newDateFields.style.display = 'none';
                        if (newdate) newdate.required = false;
                        if (new_meeting_time) new_meeting_time.required = false;
                        if (new_shipyard_suggestion) new_shipyard_suggestion.required = false;
                    }
                }

                ya.addEventListener('change', toggleNewFields);
                tidak.addEventListener('change', toggleNewFields);
                toggleNewFields();
            }

            function updateTabButtons() {
                const activeTab = document.querySelector('#pengesahanGATabs .nav-link.active');
                const activeIndex = tabLinks.indexOf(activeTab);

                if (activeTabInput && activeTab) {
                    const target = activeTab.getAttribute('href');
                    activeTabInput.value = target ? target.replace('#', '') : '';
                }

                if (prevButton) {
                    prevButton.classList.toggle('d-none', activeIndex <= 0);
                }

                if (nextButton) {
                    nextButton.classList.toggle('d-none', activeIndex === tabLinks.length - 1);
                }

                if (submitButton) {
                    submitButton.classList.toggle('d-none', !(activeTab && activeTab.id === 'tindakan-tab'));
                }
            }

            function showAdjacentTab(direction) {
                const activeTab = document.querySelector('#pengesahanGATabs .nav-link.active');
                const currentIndex = tabLinks.indexOf(activeTab);
                const targetTab = tabLinks[currentIndex + direction];

                if (targetTab) {
                    const instance = bootstrap.Tab.getOrCreateInstance(targetTab);
                    instance.show();
                }
            }

            if (nextButton) {
                nextButton.addEventListener('click', function () {
                    showAdjacentTab(1);
                });
            }

            if (prevButton) {
                prevButton.addEventListener('click', function () {
                    showAdjacentTab(-1);
                });
            }

            tabLinks.forEach(function (tabLink) {
                tabLink.addEventListener('shown.bs.tab', updateTabButtons);
            });

            updateTabButtons();

            if (submitButton && reviewForm) {
                submitButton.addEventListener('click', function () {
                    reviewForm.setAttribute('action', submitUrl);
                    reviewForm.submit();
                });
            }
        });

        // Approval Modal functionality
        document.addEventListener('DOMContentLoaded', function () {
            const approvalModal = document.getElementById('approvalModal');
            const approvalModalBody = document.getElementById('approvalModalBody');
            const approvalNoLinks = document.querySelectorAll('.approval-no-link');

            if (!approvalModal || !approvalModalBody || approvalNoLinks.length === 0) {
                return;
            }

            approvalNoLinks.forEach(link => {
                link.addEventListener('click', function () {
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
            approvalModal.addEventListener('hidden.bs.modal', function () {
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