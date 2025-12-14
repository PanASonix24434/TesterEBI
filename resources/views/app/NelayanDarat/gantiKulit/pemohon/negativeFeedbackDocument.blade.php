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
                                        href="http://127.0.0.1:8000/gantiKulit/permohonan-06">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</a></li>
                                {{-- <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li> --}}

                            </ol>
                        </nav>
                    </div>
                </div>
                <div>

                    <div class="card card-primary">
                        <div class="card-header">Ulasan Pegawai</div>
                        <div class="card-body">

                            <textarea class="form-control" disabled>{{ $applicationLogs->remarks ?? 'Sila lengkapkan bahagian yang bertanda (*) .' }}</textarea>
                        </div>
                    </div>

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
                                    <a class="nav-link custom-nav-link" id="tab7-link" aria-disabled="true">Pelupusan</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link custom-nav-link" id="tab8-link" aria-disabled="true">Perakuan</a>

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
                                                                    onclick="window.open('{{ route('gantiKulit.permohonan-06.viewEquipment', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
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

                                    {{-- SECTION: Maklumat Pemilikan Vesel --}}
                                    <div class="mb-3">
                                        <h5 class="fw-bold mb-0">Maklumat Pemilikan Vesel</h5>

                                        <small class="text-muted">Bahagian ini menunjukkan maklumat pemilikan sedia ada yang
                                            telah direkodkan.</small>
                                        <hr>
                                    </div>

                                    <section class="mb-4">
                                        @if (!empty($vessel->transport_type))
                                            <div class="mb-3">
                                                <label class="form-label">Jenis Pengangkutan Digunakan</label>
                                                <input type="text" class="form-control" value="{{ $vessel->transport_type ?? '-' }}" readonly>
                                            </div>
                                        @endif

                                        <div class="mb-3">
                                            <label class="form-label">Nombor Pendaftaran Vesel</label>
                                            <input type="text" class="form-control" value="{{ $vessel->registration_number ?? 'TIADA' }}" readonly>
                                        </div>
                                    </section>

                                    {{-- SECTION: Maklumat Kulit Vesel --}}
                                    @if (($vessel->own_vessel ?? null) == 1)
                                        <section class="mb-4">
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Kulit Vesel</h5>
                                                <small class="text-muted">Bahagian ini menunjukkan maklumat vesel sedia ada yang
                                                    telah direkodkan.</small>
                                                <hr>
                                            </div>

                                            @if ($hull = $user->hull ?? null)
                                                <div class="row">
                                                    <div class="col-md-3 mb-3">
                                                        <label class="form-label">Jenis Kulit</label>
                                                        <input type="text" class="form-control" value="{{ $hull->hull_type ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="form-label">Panjang (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->length ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="form-label">Lebar (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->width ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-3 mb-3">
                                                        <label class="form-label">Dalam (m)</label>
                                                        <input type="text" class="form-control" value="{{ $hull->depth ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert alert-warning text-center">MAKLUMAT TIDAK DIKETAHUI.</div>
                                            @endif
                                        </section>

                                        {{-- SECTION: Maklumat Enjin Vesel --}}
                                        <section class="mb-4">
                                            <div class="mb-3">
                                                <h5 class="fw-bold mb-0">Maklumat Enjin Vesel</h5>
                                                <small class="text-muted">Bahagian ini menunjukkan maklumat enjin sedia ada yang
                                                    telah direkodkan.</small>
                                                <hr>
                                            </div>

                                            @if ($engine = $user->engine ?? null)
                                                <div class="row mb-4">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Jenama Enjin </label>
                                                        <input type="text" class="form-control" value="{{ $engine->brand ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Model Enjin </label>
                                                        <input type="text" class="form-control" value="{{ $engine->model ?? '-' }}" readonly>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Kuasa Kuda (KK) </label>
                                                        <input type="text" class="form-control" value="{{ $engine->horsepower ?? '-' }}" readonly>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="alert alert-warning text-center">MAKLUMAT TIDAK DIKETAHUI.</div>
                                            @endif
                                        </section>
                                    @endif

                                </div>

                                @php

                                    $oldVesselDoc = collect($documentsTemp)->firstWhere('title', 'Gambar Vesel Asal');
                                    $newVesselDoc = collect($documentsTemp)->firstWhere('title', 'Gambar Vesel Baharu');
                                @endphp

                                <div class="tab-pane fade" id="content-tab6" role="tabpanel" aria-labelledby="tab6-link">

                                    <form method="POST" id="store_tab6"
                                        action="{{ route('gantiKulit.permohonan-06.store_tab6', ['applicationType' => 'PELUPUSAN', 'applicationID' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <section>
                                            <div class="mb-3">
                                                <h5 class="fw-bold m-0">Muat Naik Dokumen Permohonan</h5>
                                                <small class="text-muted d-block mb-3">Sila muat naik gambar vesel asal dan
                                                    gambar vesel baharu.</small>
                                                <hr>
                                            </div>

                                            {{-- Gambar Vesel Asal --}}
                                            <div class="mb-4">
                                                <label for="vesselOld" class="form-label">Gambar Vesel Asal <span class="text-danger">*</span></label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="flex-grow: 1;">
                                                        <div class="custom-file">
                                                            <input type="file" class="custom-file-input" id="vesselOld" name="vesselOld"
                                                                accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                                                            <label class="custom-file-label" for="vesselOld">
                                                                {{ isset($oldVesselDoc['file_path']) ? basename($oldVesselDoc['file_path']) : 'Pilih Fail' }}
                                                            </label>
                                                        </div>
                                                        @error('vesselOld')
                                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    @if (!empty($oldVesselDoc['file_path']))
                                                        <button type="button" class="btn btn-primary"
                                                            onclick="openPopup('{{ route('gantiKulit.permohonan-06.viewTempDocument', [
                                                                'type' => 'required',
                                                                'index' => array_search($oldVesselDoc, $documentsTemp),
                                                                'title' => 'Gambar Vesel Asal',
                                                            ]) }}')">
                                                            <i class="fa fa-search p-1"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                                <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF. Saiz
                                                    maksimum: 5MB.</small>
                                            </div>

                                        </section>
                                    </form>
                                </div>

                                @push('scripts')
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            ['vesselOld', 'vesselNew'].forEach(function(id) {
                                                const input = document.getElementById(id);
                                                const label = input?.nextElementSibling;
                                                if (input && label) {
                                                    input.addEventListener('change', function() {
                                                        label.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih Fail';
                                                    });
                                                }
                                            });
                                        });

                                        function openPopup(url) {
                                            window.open(
                                                url,
                                                'popupWindow',
                                                'width=900,height=600,scrollbars=yes,resizable=yes'
                                            );
                                        }
                                    </script>
                                @endpush

                                @php
                                    $proofSalesDoc = collect($documentsTemp)->firstWhere('title', 'Bukti Jualan');
                                @endphp

                                <div class="tab-pane fade" id="content-tab7" role="tabpanel" aria-labelledby="tab7-link">
                                    <form method="POST" id="store_tab7"
                                        action="{{ route('gantiKulit.permohonan-06.store_tab7', ['applicationType' => 'PELUPUSAN', 'applicationID' => $application->id]) }}"
                                        enctype="multipart/form-data">
                                        @csrf

                                        <section>
                                            <h4 class="fw-bold mb-2">Maklumat Pelupusan Vesel</h4>
                                            <small class="text-muted">
                                                Sila isi maklumat yang diperlukan bagi tujuan pelupusan vesel.
                                            </small>

                                            <hr>
                                            <label class="d-block mb-3">
                                                Sila pilih sama ada anda ingin menjual vesel ini kepada pemilik baharu atau
                                                melupuskan (menamatkan lesen) vesel tersebut. <span class="text-danger">*</span>
                                            </label>

                                            <!-- Hidden inputs to preserve values -->
                                            <input type="hidden" name="main_disposal_action"
                                                value="{{ old('main_disposal_action', $disposeTemp['main_disposal_action'] ?? '') }}">
                                            <input type="hidden" name="disposal_type"
                                                value="{{ old('disposal_type', $disposeTemp['disposal_type'] ?? '') }}">
                                            <input type="hidden" name="new_owner_name"
                                                value="{{ old('new_owner_name', $disposeTemp['new_owner_name'] ?? '') }}">
                                            <input type="hidden" name="new_owner_phone"
                                                value="{{ old('new_owner_phone', $disposeTemp['new_owner_phone'] ?? '') }}">
                                            <input type="hidden" name="new_owner_ic"
                                                value="{{ old('new_owner_ic', $disposeTemp['new_owner_ic'] ?? '') }}">

                                            <!-- Main Disposal Choice (Disabled) -->
                                            <div class="row mb-4">
                                                <div class="col-md-6">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="main_disposal_action_display"
                                                            id="action_jual" value="jual"
                                                            {{ old('main_disposal_action', $disposeTemp['main_disposal_action'] ?? '') === 'jual' ? 'checked' : '' }}
                                                            disabled>
                                                        <label class="form-check-label" for="action_jual">Jual Vesel Lama</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="radio" name="main_disposal_action_display"
                                                            id="action_lupus" value="lupus"
                                                            {{ old('main_disposal_action', $disposeTemp['main_disposal_action'] ?? '') === 'lupus' ? 'checked' : '' }}
                                                            disabled>
                                                        <label class="form-check-label" for="action_lupus">Lupus & Tamat Lesen</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Jual Fields -->
                                            <div id="jualFields" style="display: none;">
                                                <h5 class="fw-bold mb-2">Jenis Jualan</h5>
                                                <label class="d-block mb-3">
                                                    Sila pilih sama ada jualan dibuat dalam industri atau luar industri.
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="disposal_type_display"
                                                                id="jual_dalam" value="dalam_industri"
                                                                {{ old('disposal_type', $disposeTemp['disposal_type'] ?? '') === 'dalam_industri' ? 'checked' : '' }}
                                                                disabled>
                                                            <label class="form-check-label" for="jual_dalam">Jualan Dalam Industri</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="disposal_type_display" id="jual_luar"
                                                                value="luar_industri"
                                                                {{ old('disposal_type', $disposeTemp['disposal_type'] ?? '') === 'luar_industri' ? 'checked' : '' }}
                                                                disabled>
                                                            <label class="form-check-label" for="jual_luar">Jualan Luar Industri</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- ✅ File Upload - Still Editable -->
                                                <div class="mb-4">
                                                    <label for="proofSales" class="form-label">Muat Naik Dokumen Jual Beli <span
                                                            class="text-danger">*</span></label>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div style="flex-grow: 1;">
                                                            <div class="custom-file">
                                                                <input type="file" class="custom-file-input" id="proofSales" name="sales_proof"
                                                                    accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required>
                                                                <label class="custom-file-label" for="proofSales">
                                                                    {{ isset($proofSalesDoc['file_path']) ? basename($proofSalesDoc['file_path']) : 'Pilih Fail' }}
                                                                </label>
                                                            </div>
                                                            @error('sales_proof')
                                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                        @if (!empty($proofSalesDoc['file_path']))
                                                            <button type="button" class="btn btn-primary"
                                                                onclick="openPopup('{{ route('gantiKulit.permohonan-06.viewTempDocument', [
                                                                    'type' => 'required',
                                                                    'index' => array_search($proofSalesDoc, $documentsTemp),
                                                                    'title' => 'Bukti Jualan',
                                                                ]) }}')">
                                                                <i class="fa fa-search p-1"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                    <small class="text-muted">Format dibenarkan: JPG, JPEG, PNG, PDF, DOC, DOCX. Saiz maksimum:
                                                        5MB.</small>
                                                </div>

                                                <hr>

                                                <h5 class="fw-bold mb-2">Maklumat Pemilik Baharu</h5>
                                                <small class="text-muted d-block mb-3">Sila isikan maklumat pemilik baharu vesel ini.</small>

                                                <div class="mb-3">
                                                    <label class="form-label">Nama Pemilik Baharu <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        value="{{ old('new_owner_name', $disposeTemp['new_owner_name'] ?? '') }}" disabled>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">No. Telefon Pemilik Baharu <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        value="{{ old('new_owner_phone', $disposeTemp['new_owner_phone'] ?? '') }}" disabled>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label">No. Kad Pengenalan Pemilik Baharu <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" class="form-control"
                                                        value="{{ old('new_owner_ic', $disposeTemp['new_owner_ic'] ?? '') }}" disabled>
                                                </div>
                                            </div>
                                    </form>
                                    </section>

                                    @push('scripts')
                                        <script>
                                            function openPopup(url) {
                                                window.open(url, 'popupWindow', 'width=900,height=600,scrollbars=yes,resizable=yes');
                                            }

                                            document.addEventListener("DOMContentLoaded", function() {
                                                // Show jual fields if "jual" is selected
                                                const isJual = "{{ old('main_disposal_action', $disposeTemp['main_disposal_action'] ?? '') }}" === 'jual';
                                                if (isJual) {
                                                    $('#jualFields').slideDown();
                                                }

                                                // File input label change
                                                const input = document.getElementById('proofSales');
                                                const label = input?.nextElementSibling;
                                                if (input && label) {
                                                    input.addEventListener('change', function() {
                                                        label.textContent = this.files.length > 0 ? this.files[0].name : 'Pilih Fail';
                                                    });
                                                }
                                            });
                                        </script>
                                    @endpush

                                </div>

                                <div class="tab-pane fade" id="content-tab8" role="tabpanel" aria-labelledby="tab8-link">
                                    <form id="submitPermohonan" method="POST" enctype="multipart/form-data"
                                        action="{{ route('gantiKulit.permohonan-06.store', ['applicationType' => 'PELUPUSAN', 'applicationID' => $application->id]) }}"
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
                                        <div class="mb-3 text-center">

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
                                            <button id="backTabBtn" type="button" class="btn btn-dark" style="width: 120px;"><i class="fa fa-arrow-left"></i> Kembali</button>

                                            {{-- <button id="saveBtn5" type="submit" form="store_tab5"
                                                class="btn btn-primary" style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button> --}}

                                            <button id="saveBtn6" type="submit" form="store_tab6" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>

                                            <button id="saveBtn7" type="submit" form="store_tab7" class="btn btn-primary"
                                                style="width: 120px; display: none;"><i class="fa fa-save"></i> Simpan</button>

                                            <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i class="fa fa-arrow-right"></i></button>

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
                                var msgSuccess = @json(Session::get('success'));
                                if (msgSuccess) {
                                    alert(msgSuccess);
                                }

                                var msgError = @json(Session::get('error'));
                                if (msgError) {
                                    alert(msgError);
                                }
                            });
                        </script>

                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                let currentTab = parseInt(sessionStorage.getItem("lastTab"), 10) || 1;
                                const totalTabs = 8;
                                const tabsWithSaveRequirement = [6, 7];

                                const nextBtn = document.getElementById("nextTabBtn");
                                const backBtn = document.getElementById("backTabBtn");

                                activateTab(currentTab);
                                updateButtons();

                                // Next & Back Button Event Listeners
                                nextBtn?.addEventListener("click", handleNext);
                                backBtn?.addEventListener("click", handleBack);

                                // Setup "Simpan" buttons
                                tabsWithSaveRequirement.forEach(tabNum => {
                                    const saveBtn = document.getElementById(`saveBtn${tabNum}`);
                                    if (saveBtn) {
                                        saveBtn.addEventListener("click", () => {
                                            // No more forced submitForm here
                                            sessionStorage.setItem(`tab${tabNum}_saved`, "true");
                                            sessionStorage.setItem("lastTab", tabNum);
                                            updateButtons();
                                        });
                                    }
                                });

                                function handleNext() {
                                    if (tabsWithSaveRequirement.includes(currentTab)) {
                                        const isSaved = sessionStorage.getItem(`tab${currentTab}_saved`);
                                        if (isSaved !== "true") {
                                            alert("Sila klik butang Simpan sebelum meneruskan.");
                                            return;
                                        }
                                    }

                                    if (currentTab < totalTabs) {
                                        currentTab++;
                                        sessionStorage.setItem("lastTab", currentTab);
                                        activateTab(currentTab);
                                        updateButtons();
                                    }
                                }

                                function handleBack() {
                                    if (currentTab > 1) {
                                        currentTab--;
                                        sessionStorage.setItem("lastTab", currentTab);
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
                                        if (content) {
                                            content.classList.toggle("show", isActive);
                                            content.classList.toggle("active", isActive);
                                        }
                                    }
                                }

                                function updateButtons() {
                                    if (nextBtn) nextBtn.style.display = currentTab === totalTabs ? "none" : "inline-block";
                                    if (backBtn) backBtn.style.display = currentTab === 1 ? "none" : "inline-block";

                                    for (let i = 1; i <= totalTabs; i++) {
                                        const simpanBtn = document.getElementById(`saveBtn${i}`);
                                        if (simpanBtn) {
                                            simpanBtn.style.display = (tabsWithSaveRequirement.includes(i) && currentTab === i) ?
                                                "inline-block" :
                                                "none";
                                        }
                                    }
                                }

                            });
                        </script>

                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    @endpush
