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
            background-color: #0056b3 !important;
            /* Darker blue on hover */
            border-color: #0056b3 !important;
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
                                        href="http://127.0.0.1:8000/tukarEnjin/permohonan-05">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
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
                                            <h5>Maklumat Peribadi</h5>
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
                                            <h5>Alamat Kediaman</h5>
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
                                            <h5>Alamat Surat-Menyurat</h5>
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
                                            <h5>Maklumat Sebagai Nelayan</h5>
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
                                            <h5>Maklumat Pekerjaan Lain</h5>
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
                                            <h5>Maklumat Kewangan</h5>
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
                                        <h5>Maklumat Jeti / Pangkalan</h5>
                                        <small class="text-muted">Maklumat lokasi atau kawasan jeti tempat beroperasi yang
                                            telah direkodkan dipaparkan untuk semakan sahaja.</small>
                                        <hr>
                                    </div>

                                    <div class="mt-3">
                                        <!-- Negeri -->
                                        <div class="mb-3">
                                            <label class="form-label">Negeri</label>
                                            <input type="text" class="form-control" value="{{ $baseDetail?->state?->name ?? 'Tiada Maklumat' }}"
                                                readonly>
                                        </div>

                                        <!-- Daerah -->
                                        <div class="mb-3">
                                            <label class="form-label">Daerah</label>
                                            <input type="text" class="form-control" value="{{ $baseDetail?->district?->name ?? 'Tiada Maklumat' }}"
                                                readonly>
                                        </div>

                                        <!-- Jeti -->
                                        <div class="mb-3">
                                            <label class="form-label">Jeti / Pangkalan</label>
                                            <input type="text" class="form-control" value="{{ $baseDetail?->jetty?->name ?? 'Tiada Maklumat' }}"
                                                readonly>
                                        </div>

                                        <!-- Sungai -->
                                        <div class="mb-3">
                                            <label class="form-label">Sungai</label>
                                            <input type="text" class="form-control" value="{{ $baseDetail?->river?->name ?? 'Tiada Maklumat' }}"
                                                readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="content-tab4" role="tabpanel" aria-labelledby="tab4-link">

                                    <section>
                                        @if ($equipmentGroupLatest)
                                            <div class="mb-3">
                                                <h5>Peralatan Menangkap Ikan</h5>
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
                                                                    onclick="window.open('{{ route('tukarEnjin.permohonan-05.viewEquipment', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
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
                                        <h5>Maklumat Pemilikan Vesel</h5>
                                        <small class="text-muted">Maklumat pemilikan vesel yang telah direkodkan dipaparkan
                                            untuk semakan sahaja.</small>
                                        <hr>
                                    </div>

                                    <section class="mb-4">
                                        <div class="mb-4">
                                            <label class="form-label">Adakah anda mempunyai vesel?</label>
                                            <select class="form-select" disabled>
                                                <option value="1" {{ ($vessel->own_vessel ?? null) == 1 ? 'selected' : '' }}>YA</option>
                                                <option value="0" {{ ($vessel->own_vessel ?? null) == 0 ? 'selected' : '' }}>TIDAK</option>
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
                                                <h5>Maklumat Kulit Vesel</h5>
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
                                                <h5>Maklumat Enjin Vesel</h5>
                                                <small class="text-muted">Maklumat enjin sedia ada dipaparkan di bawah.
                                                    Sekiranya anda ingin mengemaskini maklumat enjin, sila isikan maklumat baru
                                                    dalam ruangan yang disediakan.</small>
                                                <hr>
                                            </div>

                                            @if ($engine = $user->engine ?? null)
                                                <!-- Display-only engine info -->

                                                <div class="mb-3">
                                                    <h5>Maklumat Enjin Semasa</h5>
                                                    <small>Bahagian ini memaparkan maklumat enjin yang sedang digunakan oleh
                                                        pemohon.</small>
                                                </div>

                                                <div class="row mb-4">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Jenama Enjin (Asal)</label>
                                                        <input type="text" class="form-control bg-light" value="{{ $engine->brand ?? '-' }}"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Model Enjin (Asal)</label>
                                                        <input type="text" class="form-control bg-light" value="{{ $engine->model ?? '-' }}"
                                                            readonly>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Kuasa Kuda (KK) (Asal)</label>
                                                        <input type="text" class="form-control bg-light" value="{{ $engine->horsepower ?? '-' }}"
                                                            readonly>
                                                    </div>
                                                </div>
                                                <br>

                                                <!-- Editable engine update form -->
                                                <form id="store_tab5" method="POST" enctype="multipart/form-data"
                                                    action="{{ route('tukarEnjin.permohonan-05.store_tab5') }}">
                                                    @csrf

                                                    <div class="mb-3">
                                                        <h5>Maklumat Enjin Baharu</h5>
                                                        <small>Sila lengkapkan semua medan yang disediakan dan bertanda (<span
                                                                class="text-danger">*</span>) sebagai wajib diisi.</small>
                                                    </div>

                                                    <div class="bg-light rounded border p-2">

                                                        <div class="row">
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Jenama Enjin <span class="text-danger">*</span></label>
                                                                <select name="new_brand" class="form-select" required>
                                                                    <option value="">Sila Pilih Jenama</option>
                                                                    @foreach ($engineBrandList as $id => $name)
                                                                        <option value="{{ $name }}"
                                                                            {{ old('new_brand', $vesselTemp['new_brand'] ?? '') == $name ? 'selected' : '' }}>
                                                                            {{ $name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Model Enjin <span class="text-danger">*</span></label>
                                                                <input type="text" name="new_model" class="form-control"
                                                                    placeholder="Contoh: 15FMH"
                                                                    value="{{ old('new_model', $vesselTemp['new_model'] ?? '') }}" required>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <label class="form-label">Kuasa Kuda (KK) <span class="text-danger">*</span></label>
                                                                <input type="number" name="new_horsepower" class="form-control"
                                                                    placeholder="Contoh: 30"
                                                                    value="{{ old('new_horsepower', $vesselTemp['new_horsepower'] ?? '') }}" required>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </form>
                                            @else
                                                <div class="alert alert-warning text-center">Maklumat tidak diketahui. </div>
                                            @endif
                                        </section>

                                    @endif
                                </div>

                                @php
                                    $engineDoc = collect($documentsTemp)->firstWhere('title', 'Gambar Enjin');
                                    $receiptDoc = collect($documentsTemp)->firstWhere('title', 'Resit Pembayaran Enjin');
                                @endphp

                                <div class="tab-pane fade" id="content-tab6" role="tabpanel" aria-labelledby="tab6-link">
                                    <form method="POST" id="store_tab6" action="{{ route('tukarEnjin.permohonan-05.store_tab6') }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <section>
                                            <div class="mb-3">
                                                <h5 class="fw-bold m-0">Muat Naik Dokumen Permohonan</h5>
                                                <small class="text-muted d-block mb-3">Sila muat naik gambar enjin dan resit pembelian enjin.</small>
                                                <hr>
                                            </div>

                                            {{-- Gambar Enjin --}}
                                            <div class="mb-4">
                                                <label for="engine_picture" class="form-label">Gambar Enjin <span class="text-danger">*</span></label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="flex-grow: 1;">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="engine_picture" name="engine_picture"
                                                                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                                                            <label class="custom-file-label" for="engine_picture">
                                                                {{ isset($engineDoc['file_path']) ? basename($engineDoc['file_path']) : 'Pilih Fail' }}
                                                            </label>
                                                            <input type="hidden" name="engine_picture_title" value="Gambar Enjin">
                                                        </div>
                                                    </div>

                                                    @if (!empty($engineDoc['file_path']))
                                                        <a class="btn btn-primary" href="#"
                                                            onclick="window.open('{{ route('tukarEnjin.permohonan-05.viewTempDocument', ['title' => 'Gambar Enjin']) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                            <i class="fa fa-search p-1"></i>
                                                        </a>
                                                    @endif

                                                </div>
                                                <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                                            </div>

                                            {{-- Resit Pembayaran Enjin --}}
                                            <div class="mb-4">
                                                <label for="payment_receipt" class="form-label">Resit Pembelian Enjin <span
                                                        class="text-danger">*</span></label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="flex-grow: 1;">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="payment_receipt"
                                                                name="payment_receipt" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                                                            <label class="custom-file-label" for="payment_receipt">
                                                                {{ isset($receiptDoc['file_path']) ? basename($receiptDoc['file_path']) : 'Pilih Fail' }}
                                                            </label>
                                                            <input type="hidden" name="payment_receipt_title" value="Resit Pembayaran Enjin">
                                                        </div>
                                                    </div>

                                                    @if (!empty($receiptDoc['file_path']))
                                                        <a class="btn btn-primary" href="#"
                                                            onclick="window.open('{{ route('tukarEnjin.permohonan-05.viewTempDocument', ['title' => 'Resit Pembayaran Enjin']) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                            <i class="fa fa-search p-1"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz maksimum: 5MB.</small>
                                            </div>
                                        </section>
                                    </form>

                                    @push('scripts')
                                        <script>
                                            document.addEventListener('DOMContentLoaded', function() {
                                                ['engine_picture', 'payment_receipt'].forEach(function(id) {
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
                                        action="{{ route('tukarEnjin.permohonan-05.store') }}" onsubmit="sessionStorage.clear();">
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
                                            <button id="saveBtn5" type="submit" form="store_tab5" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>
                                            <button id="saveBtn6" type="submit" form="store_tab6" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>
                                            <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i class="fa fa-arrow-right"></i></button>
                                            {{-- <button id="submitBtn" type="button" class="btn btn-success"
                                            style="display: none; width: 120px;" ><i class="fa fa-paper-plane"></i> Hantar</button> --}}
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
                                // Keep keys in one place (match your main tab script)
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

                                    // Mark the submitted tab as saved so "Next" is allowed
                                    const pendingTab = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                    if (!isNaN(pendingTab)) {
                                        sessionStorage.setItem(`${SK.savedPrefix}${pendingTab}`, 'true');
                                        // Keep advanceAfterPost intact so your main script can auto-advance if needed
                                    }
                                }

                                var msgError = @json(Session::get('error'));
                                if (msgError) {
                                    alert(msgError);

                                    // On failure: stay on the tab that was submitted and prevent auto-advance
                                    const pendingTab = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                    if (!isNaN(pendingTab)) {
                                        sessionStorage.setItem(SK.last, String(pendingTab)); // restore same tab
                                        sessionStorage.removeItem(SK.advanceAfterPost); // block auto-advance
                                        sessionStorage.removeItem(`${SK.savedPrefix}${pendingTab}`); // ensure not marked saved
                                    }
                                }
                            });
                        </script>

                        <script>
                            let currentTab = 1;
                            const totalTabs = 7;
                            const tabsWithSaveRequirement = [5, 6]; // Tabs that require "Simpan" before proceeding

                            // Map tab -> form id (must match your form="..." or element id)
                            const formIdsByTab = {
                                5: 'store_tab5',
                                6: 'store_tab6'
                            };

                            // sessionStorage keys
                            const SK = {
                                last: 'lastTab',
                                pendingSubmitTab: 'pendingSubmitTab',
                                pendingNextTab: 'pendingNextTab',
                                advanceAfterPost: 'advanceAfterPost',
                                savedPrefix: 'tab_saved_' // e.g. tab_saved_5 -> 'true'
                            };

                            // ---- helpers: saved-state (supports new & legacy flags) ----
                            function isTabSaved(tab) {
                                return sessionStorage.getItem(`${SK.savedPrefix}${tab}`) === 'true' ||
                                    sessionStorage.getItem(`tab${tab}_saved`) === 'true'; // legacy
                            }

                            function markTabSaved(tab) {
                                sessionStorage.setItem(`${SK.savedPrefix}${tab}`, 'true'); // new
                                sessionStorage.setItem(`tab${tab}_saved`, 'true'); // legacy
                            }

                            document.addEventListener("DOMContentLoaded", () => {
                                const lastTab = parseInt(sessionStorage.getItem(SK.last), 10);
                                if (!isNaN(lastTab) && lastTab >= 1 && lastTab <= totalTabs) currentTab = lastTab;

                                activateTab(currentTab);
                                updateButtons();

                                // Assign button listeners (null-safe)
                                document.getElementById("nextTabBtn")?.addEventListener('click', handleNext);
                                document.getElementById("backTabBtn")?.addEventListener('click', handleBack);

                                // Setup "Simpan" buttons for tab 5 & 6 — record intent BEFORE native submit
                                tabsWithSaveRequirement.forEach(tabNum => {
                                    const btn = document.getElementById(`saveBtn${tabNum}`);
                                    const form = document.getElementById(formIdsByTab[tabNum] || '');
                                    if (!btn || !form) return;

                                    // Ensure native submit (no JS override)
                                    btn.setAttribute('type', 'submit');

                                    // Clicking Simpan: set intent flags only; let browser submit + validate
                                    btn.addEventListener('click', () => {
                                        sessionStorage.setItem(SK.pendingSubmitTab, String(tabNum));
                                        sessionStorage.setItem(SK.pendingNextTab, String(Math.min(tabNum + 1, totalTabs)));
                                        sessionStorage.setItem(SK.advanceAfterPost, '1');
                                        sessionStorage.setItem(SK.last, String(tabNum));
                                    });

                                    // Also handle Enter/implicit form submissions
                                    form.addEventListener('submit', () => {
                                        if (!sessionStorage.getItem(SK.pendingSubmitTab)) {
                                            sessionStorage.setItem(SK.pendingSubmitTab, String(tabNum));
                                            sessionStorage.setItem(SK.pendingNextTab, String(Math.min(tabNum + 1, totalTabs)));
                                            sessionStorage.setItem(SK.advanceAfterPost, '1');
                                        }
                                        sessionStorage.setItem(SK.last, String(tabNum));
                                        // Do NOT preventDefault — keep native validation + submit
                                    });
                                });

                                // After POST/redirect: auto-advance iff intended and no validation errors
                                const shouldAdvance = sessionStorage.getItem(SK.advanceAfterPost) === '1';
                                const pendingTab = parseInt(sessionStorage.getItem(SK.pendingSubmitTab), 10);
                                const nextPlanned = parseInt(sessionStorage.getItem(SK.pendingNextTab), 10);

                                if (shouldAdvance && !isNaN(pendingTab)) {
                                    if (!hasValidationErrors()) {
                                        // success — mark saved and jump
                                        markTabSaved(pendingTab);
                                        const target = (!isNaN(nextPlanned) && nextPlanned >= 1 && nextPlanned <= totalTabs) ?
                                            nextPlanned :
                                            Math.min(pendingTab + 1, totalTabs);
                                        currentTab = target;
                                    } else {
                                        // failure — stay on same tab to fix errors
                                        currentTab = pendingTab;
                                        // ensure not accidentally considered saved
                                        sessionStorage.removeItem(`${SK.savedPrefix}${pendingTab}`);
                                    }

                                    // clear one-time flags & persist current tab
                                    sessionStorage.setItem(SK.last, String(currentTab));
                                    sessionStorage.removeItem(SK.pendingSubmitTab);
                                    sessionStorage.removeItem(SK.pendingNextTab);
                                    sessionStorage.removeItem(SK.advanceAfterPost);

                                    activateTab(currentTab);
                                    updateButtons();
                                }
                            });

                            function handleNext() {
                                if (tabsWithSaveRequirement.includes(currentTab) && !isTabSaved(currentTab)) {
                                    alert("Sila klik butang Simpan sebelum meneruskan.");
                                    return;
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

                                if (nextBtn) nextBtn.style.display = (currentTab === totalTabs) ? 'none' : 'inline-block';
                                if (backBtn) backBtn.style.display = (currentTab === 1) ? 'none' : 'inline-block';

                                // Show Simpan only on the active tab (5 or 6)
                                for (let i = 1; i <= totalTabs; i++) {
                                    const simpanBtn = document.getElementById(`saveBtn${i}`);
                                    if (simpanBtn) {
                                        simpanBtn.style.display = (tabsWithSaveRequirement.includes(i) && currentTab === i) ?
                                            'inline-block' : 'none';
                                    }
                                }
                            }

                            // Optional: server-side error marker improves reliability
                            // <div id="validationState" data-has-errors="{{ $errors->any() ? 1 : 0 }}"></div>
                            function hasValidationErrors() {
                                if (document.querySelector('.is-invalid')) return true;
                                if (document.querySelector('.invalid-feedback.d-block, .invalid-feedback:not(.d-none)')) return true;
                                if (document.querySelector('.alert-danger')) return true;
                                const marker = document.getElementById('validationState');
                                if (marker && marker.getAttribute('data-has-errors') === '1') return true;
                                return false;
                            }

                            // On page load (second pass)
                            window.addEventListener("load", () => {
                                const lastTab = parseInt(sessionStorage.getItem(SK.last), 10);
                                currentTab = (!isNaN(lastTab) && lastTab >= 1 && lastTab <= totalTabs) ? lastTab : 1;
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
