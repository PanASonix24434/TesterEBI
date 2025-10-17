`@extends('layouts.app')

@push('styles')
    <style type="text/css">
    </style>

    <style>
        .nav-link {
            border-bottom: none !important;
        }

        .nav.nav-tabs {
            border-bottom: none !important;
        }

        .nav-link.active {
            background-color: white !important;
        }

        /* Disable hover effect and interaction for custom nav links */
        .custom-nav-link:hover {
            background-color: white !important;
            /* Keep the background color as is during hover */
        }

        /* Disable all interactions with custom nav links */
        .custom-nav-link {
            pointer-events: none;
            /* Disable all interactions with the nav link */
        }

        /* Override the default btn-primary color */
        .btn-primary {
            background-color: #007bff !important;
            /* Set background color to #007bff */
            border-color: #007bff !important;
            /* Set border color to #007bff */
            color: white !important;
            /* Ensure text is white */
        }

        /* Optional: Change hover effect */
        .btn-primary:hover {
            background-color: #0036b3 !important;
            /* Darker blue on hover */
            border-color: #0036b3 !important;
            /* Darker border on hover */
        }
    </style>

    </style>
@endpush

@section('content')
    <!-- Page Content -->
    <div id="app-content">

        <!-- Container fluid -->
        <div class="app-content-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md">

                        <div class="mb-5">
                            <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                            <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                        </div>

                    </div>
                    <div class="col-md-3 align-content-center">
                        <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                            <ol class="breadcrumb text-center">
                                <li class="breadcrumb-item">
                                    <a
                                        href="http://127.0.0.1:8000/pindahPangkalan/permohonan-03">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</a></li>
                                {{-- <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li> --}}

                            </ol>
                        </nav>
                    </div>
                </div>
                <div>

                    <div class="card card-primary card-tabs">

                        <div class="card-header pb-0">
                            <ul class="nav nav-tabs" id="pills-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab1-link" aria-disabled="true">Maklumat
                                        Pemohon</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab2-link" aria-disabled="true">Maklumat
                                        Tambahan</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab3-link" aria-disabled="true">Maklumat
                                        Pangkalan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab4-link" aria-disabled="true">Maklumat
                                        Peralatan</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab5-link" aria-disabled="true">Maklumat
                                        Vesel</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab6-link" aria-disabled="true">Dokumen
                                        Sokongan</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab7-link" aria-disabled="true">Perakuan</a>

                                </li>
                            </ul>

                        </div>

                        <div class="card-body">

                            <div class="tab-content" id="pills-tabContent">

                                <div class="tab-pane fade" id="content-tab1" role="tabpanel" aria-labelledby="tab1-link">

                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
                                            <small class="text-muted">Maklumat peribadi yang telah direkodkan dipaparkan
                                                untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label">Nama</label>
                                                <input type="text" class="form-control" id="name" name="name"
                                                    value="{{ old('name', $userDetail->name ?? '') }}" placeholder="Masukkan Nama Penuh" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="icno" class="form-label">Nombor Kad
                                                    Pengenalan</label>
                                                <input type="text" class="form-control" id="icno" name="icno"
                                                    value="{{ old('icno', $userDetail->icno ?? '') }}" placeholder="Masukkan Nombor Kad Pengenalan"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6 mb-3">
                                                <label for="phone_number" class="form-label">Nombor Telefon</label>
                                                <input type="text" class="form-control" id="phone_number" name="phone_number"
                                                    value="{{ old('phone_number', $userDetail->no_phone ?? '') }}" placeholder="Masukkan Nombor Telefon"
                                                    readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="secondary_phone_number" class="form-label">Nombor Telefon
                                                    (Kedua)</label>
                                                <input type="text" class="form-control" id="secondary_phone_number" name="secondary_phone_number"
                                                    value="{{ old('secondary_phone_number', $userDetail->secondary_phone_number ?? '') }}"
                                                    placeholder="Masukkan Nombor Telefon Kedua" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Alamat Kediaman</h5>
                                            <small class="text-muted">Maklumat alamat kediaman yang telah direkodkan
                                                dipaparkan untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md mb-3">
                                                <label for="address" class="form-label">Alamat</label>
                                                <input type="text" class="form-control" id="address" name="address"
                                                    value="{{ old('address', trim(($userDetail->secondary_address_1 ?? '') . ' ' . ($userDetail->secondary_address_2 ?? '') . ' ' . ($userDetail->secondary_address_3 ?? ''))) }}"
                                                    placeholder="Masukkan Alamat Anda" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="poskod" class="form-label">Poskod</label>
                                                <input type="text" class="form-control" id="poskod" name="poskod"
                                                    value="{{ old('poskod', $userDetail->secondary_postcode ?? '') }}" placeholder="Masukkan Poskod"
                                                    readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="district" class="form-label">Daerah</label>
                                                <input type="text" class="form-control" id="district" name="district"
                                                    value="{{ old('district', $userDetail->secondary_district_name ?? '') }}"
                                                    placeholder="Masukkan Daerah" readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="state" class="form-label">Negeri</label>
                                                <input type="text" class="form-control" id="state" name="state"
                                                    value="{{ old('state', strtoupper($userDetail->secondary_state_name ?? '')) }}"
                                                    placeholder="Masukkan Negeri" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
                                            <small class="text-muted">Maklumat alamat surat-menyurat yang telah direkodkan
                                                dipaparkan untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md mb-3">
                                                <label for="mailing_address" class="form-label">Alamat</label>
                                                <input type="text" class="form-control" id="address" name="address"
                                                    value="{{ old('address', trim(($userDetail->address1 ?? '') . ' ' . ($userDetail->address2 ?? '') . ' ' . ($userDetail->address3 ?? ''))) }}"
                                                    placeholder="Masukkan Alamat Anda" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="secondary_postcode " class="form-label">Poskod</label>
                                                <input type="text" class="form-control" id="secondary_postcode " name="secondary_postcode "
                                                    value="{{ old('secondary_postcode ', $userDetail->poskod ?? '') }}" placeholder="Masukkan Poskod"
                                                    readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="secondary_district" class="form-label">Daerah</label>
                                                <input type="text" class="form-control" id="secondary_district" name="secondary_district"
                                                    value="{{ old('secondary_district', $userDetail->district_name ?? '') }}"
                                                    placeholder="Masukkan Daerah" readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="secondary_state  " class="form-label">Negeri</label>
                                                <input type="text" class="form-control" id="secondary_state  " name="secondary_state  "
                                                    value="{{ old('secondary_state  ', $userDetail->state_name ?? '') }}" placeholder="Masukkan Negeri"
                                                    readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <br>

                                </div>
                                <div class="tab-pane fade" id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">
                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Sebagai Nelayan</h5>
                                            <small class="text-muted">Maklumat berkaitan pengalaman dan aktiviti sebagai
                                                nelayan yang telah direkodkan dipaparkan untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Tahun Menjadi Nelayan</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->year_become_fisherman ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Tempoh Menjadi Nelayan (Tahun)</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->becoming_fisherman_duration ?? '-' }}" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Hari Bekerja Menangkap Ikan Sebulan</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->working_days_fishing_per_month ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pendapatan Tahunan Dari Menangkap Ikan
                                                    (RM)</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->estimated_income_yearly_fishing ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Pekerjaan Lain</h5>
                                            <small class="text-muted">Maklumat berkaitan pekerjaan lain (jika ada) yang
                                                telah direkodkan dipaparkan untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Pendapatan Dari Pekerjaan Lain (RM)</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->estimated_income_other_job ?? '-' }}" readonly>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Hari Bekerja Di Pekerjaan Lain Sebulan</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->days_working_other_job_per_month ?? '-' }}" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <br>

                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Kewangan</h5>
                                            <small class="text-muted">Maklumat bantuan dan pencen yang telah direkodkan
                                                dipaparkan untuk semakan sahaja.</small>
                                            <hr>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Menerima Pencen</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->receive_pension == 1 ? 'YA' : 'TIDAK' }}" readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Pencarum KWSP</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->epf_contributor == 1 ? 'YA' : 'TIDAK' }}" readonly>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Jenis Caruman KWSP</label>
                                                <input type="text" class="form-control" value="{{ $fishermanDetail->epf_type ?? '-' }}" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Menerima Bantuan Kewangan</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $fishermanDetail->receive_financial_aid == 1 ? 'YA' : 'TIDAK' }}" readonly>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md mb-3">
                                                <label class="form-label">Agensi Memberi Bantuan Kewangan</label>
                                                @forelse ($aidAgencies as $agency)
                                                    <input type="text" class="form-control mb-2" value="{{ $agency->agency_name ?? '-' }}"
                                                        readonly>
                                                @empty
                                                    <input type="text" class="form-control" value="Tiada agensi direkodkan" readonly>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="content-tab3" role="tabpanel" aria-labelledby="tab3-link">
                                    <div class="mb-3">
                                        <h5 class="fw-bold mb-0">Maklumat Jeti / Pangkalan</h5>
                                        <small class="text-muted">Maklumat lokasi atau kawasan jeti tempat beroperasi yang
                                            telah direkodkan dipaparkan untuk semakan sahaja.</small>
                                        <hr>
                                    </div>

                                    <section>

                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-0">Maklumat Jeti / Pangkalan (Semasa)</h5>
                                            <small class="text-muted">Maklumat lokasi atau kawasan jeti semasa tempat
                                                beroperasi.</small>

                                        </div>

                                        <div class="mt-3">
                                            <!-- Negeri -->
                                            <div class="mb-3">
                                                <label class="form-label">Negeri</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $baseDetail?->state?->name ?? 'Tiada Maklumat' }}" readonly>
                                            </div>

                                            <!-- Daerah -->
                                            <div class="mb-3">
                                                <label class="form-label">Daerah</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $baseDetail?->district?->name ?? 'Tiada Maklumat' }}" readonly>
                                            </div>

                                            <!-- Jeti -->
                                            <div class="mb-3">
                                                <label class="form-label">Jeti / Pangkalan</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $baseDetail?->jetty?->name ?? 'Tiada Maklumat' }}" readonly>
                                            </div>

                                            <!-- Sungai -->
                                            <div class="mb-3">
                                                <label class="form-label">Sungai</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $baseDetail?->river?->name ?? 'Tiada Maklumat' }}" readonly>
                                            </div>
                                        </div>
                                    </section>
                                    <hr><br>

                                    {{-- <section>
                                        <form id="store_tab3" method="POST"
                                            action="{{ route('pindahPangkalan.permohonan-03.store_tab3') }}">
                                            @csrf

                                            <input type="hidden" name="jenis_pindah" value="DALAM">

                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Jeti / Pangkalan (Baharu)</h5>
                                                <small class="text-muted">Maklumat lokasi atau kawasan jeti baharu tempat
                                                    beroperasi.</small>

                                            </div>

                                            <!-- Negeri (hidden) -->
                                            <input type="hidden" name="state_id" value="{{ $baseDetail?->state_id }}">

                                            <!-- Daerah (hidden) -->
                                            <input type="hidden" name="district_id" id="district_id"
                                                value="{{ $baseDetail?->district_id }}">

                                            <!-- Jeti (editable) -->
                                            <div class="mb-3">
                                                <label for="jetty_id" class="form-label">Jeti / Pangkalan <span
                                                        class="text-danger">*</span></label>
                                                <select id="jetty_id" name="jetty_id" class="form-select" required>
                                                    <option value="">-- Pilih Jeti --</option>
                                                </select>
                                            </div>

                                            <!-- Sungai (editable) -->
                                            <div class="mb-3">
                                                <label for="river_id" class="form-label">Sungai <span
                                                        class="text-danger">*</span></label>
                                                <select id="river_id" name="river_id" class="form-select" required>
                                                    <option value="">-- Pilih Sungai --</option>
                                                </select>
                                            </div>

                                        </form>

                                        @push('scripts')
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function () {
                                                const districtId = document.getElementById('district_id')?.value;
                                                const jettySelect = document.getElementById('jetty_id');
                                                const riverSelect = document.getElementById('river_id');

                                                const selectedJettyId = "{{ old('jetty_id', $jettyData['jetty_id'] ?? '') }}";
                                                const selectedRiverId = "{{ old('river_id', $jettyData['river_id'] ?? '') }}";

                                                const routeJetties = '{{ route('pindahPangkalan.permohonan-03.getJetties', ':id') }}'.replace(':id', districtId);
                                                const routeRivers = '{{ route('pindahPangkalan.permohonan-03.getRivers', ':id') }}'.replace(':id', districtId);

                                                // Fetch jetties
                                                fetch(routeJetties)
                                                    .then(res => res.json())
                                                    .then(data => {
                                                        jettySelect.innerHTML = '<option value="">-- PILIH JETI --</option>';
                                                        for (const [id, name] of Object.entries(data)) {
                                                            const selected = id === selectedJettyId ? 'selected' : '';
                                                            jettySelect.innerHTML += `<option value="${id}" ${selected}>${name.toUpperCase()}</option>`;
                                                        }
                                                    });

                                                // Fetch rivers
                                                fetch(routeRivers)
                                                    .then(res => res.json())
                                                    .then(data => {
                                                        riverSelect.innerHTML = '<option value="">-- PILIH SUNGAI --</option>';
                                                        for (const [id, name] of Object.entries(data)) {
                                                            const selected = id === selectedRiverId ? 'selected' : '';
                                                            riverSelect.innerHTML += `<option value="${id}" ${selected}>${name.toUpperCase()}</option>`;
                                                        }
                                                    });
                                            });
                                        </script>
                                        @endpush

                                    </section> --}}

                                    <section>
                                        <form id="store_tab3" method="POST" action="{{ route('pindahPangkalan.permohonan-03.store_tab3') }}">
                                            @csrf

                                            <input type="hidden" name="jenis_pindah" value="LUAR">

                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Jeti / Pangkalan (Baharu)</h5>
                                                <small class="text-muted">Maklumat lokasi atau kawasan jeti baharu tempat
                                                    beroperasi.</small>
                                            </div>

                                            <!-- Negeri (hidden) -->
                                            <input type="hidden" name="state_id" id="state_id" value="{{ $baseDetail?->state_id }}">

                                            <!-- Daerah -->
                                            <div class="mb-3">
                                                <label for="district_id" class="form-label">Daerah <span class="text-danger">*</span></label>
                                                <select id="district_id" name="district_id" class="form-select" required>
                                                    <option value="">-- Pilih Daerah --</option>
                                                    {{-- Filled dynamically --}}
                                                </select>
                                            </div>

                                            <!-- Jeti -->
                                            <div class="mb-3">
                                                <label for="jetty_id" class="form-label">Jeti / Pangkalan <span class="text-danger">*</span></label>
                                                <select id="jetty_id" name="jetty_id" class="form-select" required>
                                                    <option value="">-- Pilih Jeti --</option>
                                                    {{-- Filled dynamically --}}
                                                </select>
                                            </div>

                                            <!-- Sungai -->
                                            <div class="mb-3">
                                                <label for="river_id" class="form-label">Sungai <span class="text-danger">*</span></label>
                                                <select id="river_id" name="river_id" class="form-select" required>
                                                    <option value="">-- Pilih Sungai --</option>
                                                    {{-- Filled dynamically --}}
                                                </select>
                                            </div>
                                        </form>

                                        @push('scripts')
                                            <script>
                                                document.addEventListener('DOMContentLoaded', function() {
                                                    const stateId = document.getElementById('state_id').value;
                                                    const districtSelect = document.getElementById('district_id');
                                                    const jettySelect = document.getElementById('jetty_id');
                                                    const riverSelect = document.getElementById('river_id');

                                                    const selectedDistrictId = "{{ old('district_id') ?? ($jettyData['district_id'] ?? '') }}";
                                                    const selectedJettyId = "{{ old('jetty_id') ?? ($jettyData['jetty_id'] ?? '') }}";
                                                    const selectedRiverId = "{{ old('river_id') ?? ($jettyData['river_id'] ?? '') }}";

                                                    // Load districts
                                                    fetch(`{{ route('pindahPangkalan.permohonan-03.getDistricts', ':state_id') }}`.replace(':state_id', stateId))
                                                        .then(res => res.json())
                                                        .then(data => {
                                                            for (const [id, name] of Object.entries(data)) {
                                                                const selected = id == selectedDistrictId ? 'selected' : '';
                                                                districtSelect.innerHTML += `<option value="${id}" ${selected}>${name.toUpperCase()}</option>`;
                                                            }

                                                            // If stored district exists, auto-load jetty & river
                                                            if (selectedDistrictId) {
                                                                loadJettyAndRiver(selectedDistrictId);
                                                            }
                                                        });

                                                    // On district change
                                                    districtSelect.addEventListener('change', function() {
                                                        loadJettyAndRiver(this.value);
                                                    });

                                                    function loadJettyAndRiver(districtId) {
                                                        jettySelect.innerHTML = '<option value="">-- PILIH JETI --</option>';
                                                        riverSelect.innerHTML = '<option value="">-- PILIH SUNGAI --</option>';

                                                        // Load jetties
                                                        fetch(`{{ route('pindahPangkalan.permohonan-03.getJetties', ':id') }}`.replace(':id', districtId))
                                                            .then(res => res.json())
                                                            .then(data => {
                                                                for (const [id, name] of Object.entries(data)) {
                                                                    const selected = id == selectedJettyId ? 'selected' : '';
                                                                    jettySelect.innerHTML += `<option value="${id}" ${selected}>${name.toUpperCase()}</option>`;
                                                                }
                                                            });

                                                        // Load rivers
                                                        fetch(`{{ route('pindahPangkalan.permohonan-03.getRivers', ':id') }}`.replace(':id', districtId))
                                                            .then(res => res.json())
                                                            .then(data => {
                                                                for (const [id, name] of Object.entries(data)) {
                                                                    const selected = id == selectedRiverId ? 'selected' : '';
                                                                    riverSelect.innerHTML += `<option value="${id}" ${selected}>${name.toUpperCase()}</option>`;
                                                                }
                                                            });
                                                    }
                                                });
                                            </script>
                                        @endpush
                                    </section>

                                </div>

                                <div class="tab-pane fade" id="content-tab4" role="tabpanel" aria-labelledby="tab4-link">

                                    <section>
                                        @if ($equipmentGroupLatest)
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Peralatan Menangkap Ikan</h5>
                                                <small class="text-muted">Berikut adalah senarai peralatan yang telah direkodkan
                                                    di bawah permohonan terkini anda.</small>
                                                <hr>
                                            </div>

                                            <table class="table-borderless table">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 5%">Bil</th>
                                                        <th class="col-md-7">Nama Peralatan</th>
                                                        <th class="col-md-2">Jenis</th>
                                                        <th class="col-md-1">Kuantiti</th>
                                                        <th class="col-md-1">Paparan</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($equipmentGroupLatest as $index => $equipment)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>
                                                                <input type="text" class="form-control" value="{{ $equipment->name ?? '-' }}"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" value="{{ $equipment->type ?? '-' }}"
                                                                    readonly>
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" value="{{ $equipment->quantity ?? '-' }}"
                                                                    readonly>
                                                            </td>

                                                            <td>
                                                                <button href="#" class="btn btn-primary"
                                                                    onclick="window.open('{{ route('pindahPangkalan.permohonan-03.viewEquipment', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                                    <i class="fa fa-search"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @else
                                            <div class="alert alert-info">
                                                Tiada data peralatan untuk dipaparkan.
                                            </div>
                                        @endif

                                    </section>

                                </div>

                                <div class="tab-pane fade" id="content-tab5" role="tabpanel" aria-labelledby="tab5-link">
                                    <div class="mb-3">
                                        <h5 class="fw-bold mb-0">Maklumat Pemilikan Vesel</h5>
                                        <small class="text-muted">Maklumat pemilikan vesel yang telah direkodkan dipaparkan
                                            untuk semakan sahaja.</small>
                                        <hr>
                                    </div>

                                    <section class="mb-4">
                                        <div class="mb-4">
                                            <label class="form-label">Adakah anda mempunyai vesel?</label>
                                            <select class="form-select" disabled>
                                                <option value="1" {{ ($vessel->own_vessel ?? null) == 1 ? 'selected' : '' }}>
                                                    YA</option>
                                                <option value="0" {{ ($vessel->own_vessel ?? null) == 0 ? 'selected' : '' }}>
                                                    TIDAK</option>
                                            </select>
                                        </div>

                                        @if (($vessel->own_vessel ?? null) == 0 || !empty($vessel->transport_type))
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Pengangkutan Digunakan</label>
                                                <input type="text" class="form-control" value="{{ $vessel->transport_type ?? '-' }}" readonly>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label class="form-label">Nombor Pendaftaran Vesel</label>
                                            <input type="text" class="form-control" value="{{ $vessel->registration_number ?? '-' }}" readonly>
                                        </div>
                                    </section>

                                    @if (($vessel->own_vessel ?? null) == 1)
                                        <section class="mb-4">
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Kulit Vesel</h5>
                                                <small class="text-muted">Maklumat berkaitan jenis dan dimensi kulit vesel yang
                                                    telah direkodkan dipaparkan untuk semakan sahaja.</small>
                                                <hr>
                                            </div>

                                            @if ($hull = $user->hull ?? null)
                                                <div class="mb-3">
                                                    <label class="form-label">Jenis Kulit</label>
                                                    <input type="text" class="form-control" value="{{ $hull->hull_type ?? '-' }}" readonly>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Panjang (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->length ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Lebar (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->width ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Dalam (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->depth ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert text-center">Maklumat tidak diketahui.</div>
                                            @endif
                                        </section>

                                        <section class="mb-4">
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Enjin Vesel</h5>
                                                <small class="text-muted">Maklumat berkaitan enjin vesel yang telah direkodkan
                                                    dipaparkan untuk semakan sahaja.</small>
                                                <hr>
                                            </div>

                                            @if ($engine = $user->engine ?? null)
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Jenama Enjin</label>
                                                        <input type="text" class="form-control" value="{{ $engine->brand ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Model Enjin</label>
                                                        <input type="text" class="form-control" value="{{ $engine->model ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Kuasa Kuda (KK)</label>
                                                        <input type="text" class="form-control" value="{{ $engine->horsepower ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert text-center">Maklumat tidak diketahui.</div>
                                            @endif
                                        </section>
                                    @endif
                                </div>

                                @php
                                    $newBaseDoc = collect($documentsTemp)->firstWhere('title', 'Surat Pengesahan Pangkalan Baharu');
                                    $oldBaseDoc = collect($documentsTemp)->firstWhere('title', 'Surat Pengesahan Pangkalan Asal');
                                @endphp

                                <div class="tab-pane fade" id="content-tab6" role="tabpanel" aria-labelledby="tab6-link">
                                    <form method="POST" id="store_tab6" action="{{ route('pindahPangkalan.permohonan-03.store_tab6') }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <section>
                                            <div class="mb-3">
                                                <h5 class="fw-bold m-0">Muat Naik Dokumen Permohonan</h5>
                                                <small class="text-muted d-block mb-3">
                                                    Sila muat naik surat pengesahan daripada pangkalan asal dan baharu.
                                                </small>
                                                <hr>
                                            </div>

                                            {{-- Surat Pengesahan Pangkalan Baharu --}}
                                            <div class="mb-4">
                                                <label for="new_base_letter" class="form-label">
                                                    Surat Pengesahan Pangkalan Baharu <span class="text-danger">*</span>
                                                </label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="flex-grow: 1;">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="new_base_letter"
                                                                name="new_base_letter" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                                                                {{ empty($newBaseDoc) ? 'required' : '' }} required>
                                                            <label class="custom-file-label" for="new_base_letter">
                                                                {{ isset($newBaseDoc['file_path']) ? basename($newBaseDoc['file_path']) : 'Pilih Fail' }}
                                                            </label>
                                                        </div>
                                                    </div>

                                                    @if (!empty($newBaseDoc['file_path']))
                                                        <a class="btn btn-primary" href="#"
                                                            onclick="window.open('{{ route('pindahPangkalan.permohonan-03.viewTempDocument', [
                                                                'title' => 'Surat Pengesahan Pangkalan Baharu',
                                                            ]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                            <i class="fa fa-search p-1"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <small class="text-muted">
                                                    Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.
                                                </small>
                                            </div>

                                            {{-- Surat Pengesahan Pangkalan Asal --}}
                                            <div class="mb-4">
                                                <label for="old_base_letter" class="form-label">
                                                    Surat Pengesahan Pangkalan Asal <span class="text-danger">*</span>
                                                </label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="flex-grow: 1;">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="old_base_letter"
                                                                name="old_base_letter" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx"
                                                                {{ empty($oldBaseDoc) ? 'required' : '' }} required>
                                                            <label class="custom-file-label" for="old_base_letter">
                                                                {{ isset($oldBaseDoc['file_path']) ? basename($oldBaseDoc['file_path']) : 'Pilih Fail' }}
                                                            </label>
                                                        </div>
                                                    </div>

                                                    @if (!empty($oldBaseDoc['file_path']))
                                                        <a class="btn btn-primary" href="#"
                                                            onclick="window.open('{{ route('pindahPangkalan.permohonan-03.viewTempDocument', [
                                                                'title' => 'Surat Pengesahan Pangkalan Asal',
                                                            ]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                            <i class="fa fa-search p-1"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <small class="text-muted">
                                                    Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.
                                                </small>
                                            </div>
                                        </section>
                                    </form>

                                    @push('scripts')
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                ['new_base_letter', 'old_base_letter'].forEach(function(id) {
                                                    const input = document.getElementById(id);
                                                    const label = input?.nextElementSibling;
                                                    if (input && label) {
                                                        input.addEventListener('change', function() {
                                                            label.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih Fail';
                                                        });
                                                    }
                                                });
                                            });
                                        </script>
                                    @endpush
                                </div>

                                <div class="tab-pane fade" id="content-tab7" role="tabpanel" aria-labelledby="tab7-link">
                                    <form id="submitSemakan" method="POST" enctype="multipart/form-data"
                                        action="{{ route('pindahPangkalan.permohonan-03.store', ['applicationType' => 'LUAR']) }}"
                                        onsubmit="sessionStorage.clear();">
                                        @csrf

                                        <!-- Perakuan Checkbox -->
                                        <div class="form-check mb-4 mt-4 text-center">
                                            <input class="form-check-input" type="checkbox" id="declarationCheckbox" name="declaration">
                                            <label class="form-check-label fw-semibold text-secondary" for="declarationCheckbox">
                                                Saya dengan ini mengakui dan mengesahkan bahawa semua maklumat yang
                                                diberikan oleh saya adalah benar.
                                                Sekiranya terdapat maklumat yang tidak benar, pihak Jabatan boleh
                                                menolak
                                                permohonan saya dan tindakan
                                                undang-undang boleh dikenakan ke atas saya.
                                            </label>
                                        </div>

                                        <!-- Button Row -->
                                        <div class="text-center">

                                            <button type="submit" id="hantarBtn" class="btn btn-success" disabled>
                                                <i class="fa fa-paper-plane"></i> Hantar Permohonan
                                            </button>
                                        </div>
                                    </form>

                                    @push('scripts')
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                const checkbox = document.getElementById('declarationCheckbox');
                                                const hantarBtn = document.getElementById('hantarBtn');

                                                checkbox.addEventListener('change', function() {
                                                    hantarBtn.disabled = !this.checked;
                                                });
                                            });
                                        </script>
                                    @endpush
                                </div>

                                <div class="card-footer pl-0 pr-0">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                                        <!-- Left: Print Button (if any) -->
                                        <div class="m-0 mb-2"></div>

                                        <!-- Right: Navigation Buttons -->
                                        <div class="d-flex justify-content-end mb-2 flex-wrap gap-2">
                                            <button id="backTabBtn" type="button" class="btn btn-dark" style="width:120px"><i class="fa fa-arrow-left"></i> Kembali</button>
                                            <button id="saveBtn3" type="submit" form="store_tab3" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>
                                            <button id="saveBtn6" type="submit" form="store_tab6" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>
                                            <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i class="fa fa-arrow-right"></i></button>
                                            <button id="submitBtn" type="button" class="btn btn-success" style="display: none; width: 120px;"><i
                                                    class="fa fa-paper-plane"></i> Hantar</button>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    @endsection

                    @push('scripts')
                        <script type="text/javascript">
                            $(document).ready(function() {
                                $("input[type=text], textarea").each(function() {
                                    const currentVal = $(this).val();
                                    if (currentVal && typeof currentVal === "string") {
                                        $(this).val(currentVal.toUpperCase());
                                    }
                                });

                                $(document).on('input', "input[type=text], textarea", function() {
                                    $(this).val(function(_, val) {
                                        return val.toUpperCase();
                                    });
                                });
                            });
                        </script>

                        <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                // Keep these keys in sync with your main tab script
                                const SK = {
                                    last: 'lastTab',
                                    pendingSubmitTab: 'pendingSubmitTab',
                                    pendingNextTab: 'pendingNextTab',
                                    advanceAfterPost: 'advanceAfterPost',
                                    savedPrefix: 'tab_saved_' // e.g. tab_saved_3 -> 'true'
                                };

                                var msgSuccess = @json(Session::get('success'));
                                if (msgSuccess) {
                                    alert(msgSuccess);

                                    // On success: mark the just-submitted tab as saved
                                    const pendingTab = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                    if (!isNaN(pendingTab)) {
                                        sessionStorage.setItem(`${SK.savedPrefix}${pendingTab}`, 'true');
                                        // Leave advanceAfterPost intact so main script can auto-advance if applicable
                                    }
                                }

                                var msgError = @json(Session::get('error'));
                                if (msgError) {
                                    alert(msgError);

                                    // On error: stay on the submitted tab and block auto-advance
                                    const pendingTab = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                    if (!isNaN(pendingTab)) {
                                        sessionStorage.setItem(SK.last, String(pendingTab)); // restore same tab
                                        sessionStorage.removeItem(SK.advanceAfterPost); // prevent auto-advance
                                        sessionStorage.removeItem(`${SK.savedPrefix}${pendingTab}`); // ensure not marked saved
                                    }
                                }
                            });
                        </script>

                        <script>
                            let currentTab = 1;
                            const totalTabs = 7;
                            const tabsWithSaveRequirement = [3, 6]; // Tabs that require "Simpan"

                            // sessionStorage keys
                            const SK = {
                                last: 'lastTab',
                                pendingSubmitTab: 'pendingSubmitTab',
                                pendingNextTab: 'pendingNextTab',
                                advanceAfterPost: 'advanceAfterPost',
                                savedPrefix: 'tab_saved_' // e.g. tab_saved_3 -> 'true'
                            };

                            document.addEventListener("DOMContentLoaded", () => {
                                const lastTab = parseInt(sessionStorage.getItem(SK.last), 10);
                                if (!isNaN(lastTab) && lastTab >= 1 && lastTab <= totalTabs) {
                                    currentTab = lastTab;
                                }

                                activateTab(currentTab);
                                updateButtons();

                                // Assign Next & Back
                                document.getElementById("nextTabBtn").onclick = handleNext;
                                document.getElementById("backTabBtn").onclick = handleBack;

                                // --- Simpan (native submit; do NOT override form.submit) ---
                                tabsWithSaveRequirement.forEach(tabNum => {
                                    const btn = document.getElementById(`saveBtn${tabNum}`);
                                    if (!btn) return;

                                    // Ensure native submit (button is inside the form or has form="store_tabX")
                                    btn.type = 'submit';

                                    // On click, just record intent; let the browser submit naturally
                                    btn.addEventListener('click', () => {
                                        sessionStorage.setItem(SK.pendingSubmitTab, String(tabNum));
                                        sessionStorage.setItem(SK.pendingNextTab, String(Math.min(tabNum + 1, totalTabs)));
                                        sessionStorage.setItem(SK.advanceAfterPost, '1');
                                        sessionStorage.setItem(SK.last, String(tabNum));
                                    });

                                    // Also catch Enter-key or other submissions on the form itself
                                    const formId = btn.getAttribute('form') || `store_tab${tabNum}`;
                                    const form = document.getElementById(formId);
                                    if (form) {
                                        form.addEventListener('submit', () => {
                                            if (!sessionStorage.getItem(SK.pendingSubmitTab)) {
                                                sessionStorage.setItem(SK.pendingSubmitTab, String(tabNum));
                                                sessionStorage.setItem(SK.pendingNextTab, String(Math.min(tabNum + 1, totalTabs)));
                                                sessionStorage.setItem(SK.advanceAfterPost, '1');
                                            }
                                            sessionStorage.setItem(SK.last, String(tabNum));
                                            // No preventDefault here — keep native validation & submission
                                        });
                                    }
                                });

                                // After POST/redirect: decide whether to advance or stay
                                const shouldAdvance = sessionStorage.getItem(SK.advanceAfterPost) === '1';
                                const pendingSubmit = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                const pendingNext = parseInt(sessionStorage.getItem(SK.pendingNextTab), 10);

                                if (shouldAdvance && !isNaN(pendingSubmit)) {
                                    if (!hasValidationErrors()) {
                                        // SUCCESS — mark saved and (optionally) go next
                                        sessionStorage.setItem(`${SK.savedPrefix}${pendingSubmit}`, 'true');
                                        const target = (!isNaN(pendingNext) && pendingNext >= 1 && pendingNext <= totalTabs) ?
                                            pendingNext :
                                            Math.min(pendingSubmit + 1, totalTabs);
                                        currentTab = target;
                                    } else {
                                        // FAILED — stay on the same tab and ensure not marked as saved
                                        currentTab = pendingSubmit;
                                        sessionStorage.removeItem(`${SK.savedPrefix}${pendingSubmit}`);
                                    }

                                    // Persist and clear one-time flags
                                    sessionStorage.setItem(SK.last, String(currentTab));
                                    sessionStorage.removeItem(SK.pendingSubmitTab);
                                    sessionStorage.removeItem(SK.pendingNextTab);
                                    sessionStorage.removeItem(SK.advanceAfterPost);

                                    activateTab(currentTab);
                                    updateButtons();
                                }
                            });

                            function handleNext() {
                                if (tabsWithSaveRequirement.includes(currentTab)) {
                                    const saved = sessionStorage.getItem(`${SK.savedPrefix}${currentTab}`) === 'true';
                                    if (!saved) {
                                        alert("Sila klik butang Simpan sebelum meneruskan.");
                                        return;
                                    }
                                }

                                if (currentTab < totalTabs) {
                                    currentTab++;
                                    sessionStorage.setItem(SK.last, String(currentTab));
                                    activateTab(currentTab);
                                    updateButtons();
                                }
                            }

                            function handleBack() {
                                if (currentTab > 1) {
                                    currentTab--;
                                    sessionStorage.setItem(SK.last, String(currentTab));
                                    activateTab(currentTab);
                                    updateButtons();
                                }
                            }

                            function activateTab(tabNumber) {
                                for (let i = 1; i <= totalTabs; i++) {
                                    const link = document.getElementById(`tab${i}-link`);
                                    const content = document.getElementById(`content-tab${i}`);
                                    const isActive = (i === tabNumber);

                                    link?.classList.toggle("active", isActive);
                                    content?.classList.toggle("show", isActive);
                                    content?.classList.toggle("active", isActive);
                                }
                            }

                            function updateButtons() {
                                const nextBtn = document.getElementById("nextTabBtn");
                                const backBtn = document.getElementById("backTabBtn");

                                nextBtn.style.display = (currentTab === totalTabs) ? 'none' : 'inline-block';
                                backBtn.style.display = (currentTab === 1) ? 'none' : 'inline-block';

                                for (let i = 1; i <= totalTabs; i++) {
                                    const simpanBtn = document.getElementById(`saveBtn${i}`);
                                    if (simpanBtn) {
                                        simpanBtn.style.display = (tabsWithSaveRequirement.includes(i) && currentTab === i) ?
                                            'inline-block' :
                                            'none';
                                    }
                                }
                            }

                            // Minimal validation-error detector (Blade-friendly)
                            function hasValidationErrors() {
                                if (document.querySelector('.is-invalid')) return true;
                                if (document.querySelector('.invalid-feedback.d-block, .invalid-feedback:not(.d-none)')) return true;
                                if (document.querySelector('.alert-danger')) return true;

                                // Optional: server marker
                                // <div id="validationState" data-has-errors="{{ $errors->any() ? 1 : 0 }}"></div>
                                const marker = document.getElementById('validationState');
                                if (marker && marker.getAttribute('data-has-errors') === '1') return true;

                                return false;
                            }

                            // Restore last tab on page reload
                            window.addEventListener("load", () => {
                                const lastTab = parseInt(sessionStorage.getItem(SK.last), 10);
                                currentTab = (lastTab >= 1 && lastTab <= totalTabs) ? lastTab : 1;
                                activateTab(currentTab);
                                updateButtons();
                            });
                        </script>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const hasVesselSelect = document.getElementById('has_vessel');
                                const hasEngineSelect = document.getElementById('has_engine');

                                const vesselSection = document.getElementById('vessel_section');
                                const noVesselSection = document.getElementById('no_vessel_transport_section');
                                const engineSection = document.getElementById('engine_section');

                                function toggleVesselSections() {
                                    const value = hasVesselSelect.value;
                                    vesselSection.classList.toggle('d-none', value !== 'yes');
                                    noVesselSection.classList.toggle('d-none', value !== 'no');
                                    if (value !== 'yes') engineSection.classList.add('d-none');
                                }

                                function toggleEngineSection() {
                                    const value = hasEngineSelect.value;
                                    engineSection.classList.toggle('d-none', value !== 'yes');
                                }

                                hasVesselSelect.addEventListener('change', toggleVesselSections);
                                hasEngineSelect.addEventListener('change', toggleEngineSection);

                                toggleVesselSections();
                                toggleEngineSection();
                            });
                        </script>

                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    @endpush
