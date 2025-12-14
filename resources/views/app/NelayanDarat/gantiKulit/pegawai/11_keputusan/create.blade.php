@extends('layouts.app')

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
                        <h3 class="mb-0">{{ $applicationType->name_ms }}</h3>
                        <small>{{ $moduleName->name }} - {{ $roleName }}</small>
                    </div>
                </div>
                <div class="col-md-6 align-content-center">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="d-flex justify-content-end">
                        <ol class="breadcrumb text-center">
                            <li class="breadcrumb-item"><a href="http://127.0.0.1:8000/gantiKulit/keputusanBaru-06">{{
                                    \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</a></li>
                            {{-- <li class="breadcrumb-item active" aria-current="page">resitBayaran</a></li> --}}

                        </ol>
                    </nav>
                </div>

            </div>
            <div>
                <div class="row">
                    <div class="col-12">

                        <div class="card card-primary card-tabs">
                            <div class="card-header"></div>
                            <div class="card-body">

                               <div>
                                    <div class="row">
                                        <!-- Left Column -->
                                       <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Nama Pemohon</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ strtoupper($userDetail->name ?? 'TIDAK DIKETAHUI') }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Kad Pengenalan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $userDetail->identity_card_number ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Pangkalan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $jetty->jetty_name ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Pendaftaran Vesel</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $vessel->vessel_registration_number ?? 'Tiada Vesel' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Right Column -->
                                       <div class="col-md-6">
                                            <div class="table-responsive">
                                            <table class="table-borderless table">
                                                <tbody>
                                                    <tr>
                                                        <td class="col-md-3">Jenis resitBayaran</td>
                                                        <td class="col-md-1">:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->applicationType->name_ms ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>No. Rujukan</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->no_rujukan ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Tarikh resitBayaran</td>
                                                        <td>:</td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                value="{{ $application->created_at?->format('d-m-Y') ?? 'TIDAK DIKETAHUI' }}"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <br>

                                <div class="card card-primary">
                                    <div class="card-header pb-0">
                                        <ul class="nav nav-tabs" id="pills-tab" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link active" id="tab1-link"
                                                    aria-disabled="true"> Pemohon</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab2-link" aria-disabled="true">
                                                    Pangkalan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab3-link" aria-disabled="true">
                                                    Peralatan</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab4-link" aria-disabled="true">
                                                    Vesel</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab5-link"
                                                    aria-disabled="true">Dokumen </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab6-link"
                                                    aria-disabled="true">Rekod Kesalahan </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab7-link"
                                                    aria-disabled="true">Pendaratan </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab8-link"
                                                    aria-disabled="true">Status </a>
                                            </li>

                                            <li class="nav-item">
                                                <a class="nav-link custom-nav-link" id="tab9-link"
                                                    aria-disabled="true">Tindakan </a>
                                            </li>
                                        </ul>

                                    </div>
                                    <div class="card-body">
                                        <div class="tab-content" id="pills-tabContent">
                                            <!-- -->
                                            <div class="tab-pane fade show active p-4 pt-0" id="content-tab1"
                                                role="tabpanel" aria-labelledby="tab1-link">

                                                <h5 class="fw-bold mb-0">Maklumat Peribadi</h5>
                                                <small class="text-muted">Maklumat peribadi pemohon</small>
                                                <hr>

                                                <table class="table-borderless table">
                                                    <tbody>
                                                        <tr>
                                                            <td class="col-md-4">Nama</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ strtoupper($userDetail->name ?? 'TIDAK DIKETAHUI') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>No. I/C</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->identity_card_number ?? 'TIDAK DIKETAHUI' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>No. Telefon</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->phone_number ?? 'TIDAK DIKETAHUI' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>No. Telefon (Kedua)</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->secondary_phone_number ?? '-' }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br>

                                                <h5 class="fw-bold mb-0">Alamat Kediaman</h5>
                                                <small class="text-muted">Alamat lengkap tempat tinggal</small>
                                                <hr>

                                                <table class="table-borderless table">
                                                    <tbody>
                                                        <tr>
                                                            <td class="col-md-4">Alamat</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $userDetail->address ?? 'TIDAK DIKETAHUI' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Poskod</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->postcode ?? 'TIDAK DIKETAHUI' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Daerah</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ strtoupper($userDetail->district_name ?? 'TIDAK DIKETAHUI')  }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Negeri</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ strtoupper($userDetail->state_name ?? 'TIDAK DIKETAHUI') }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br>

                                                <h5 class="fw-bold mb-0">Alamat Surat-Menyurat</h5>
                                                <small class="text-muted">Alamat untuk tujuan surat-menyurat</small>
                                                <hr>

                                                <table class="table-borderless table">
                                                    <tbody>
                                                        <tr>
                                                            <td class="col-md-4">Alamat</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $userDetail->mailing_address ?? 'TIDAK DIKETAHUI' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Poskod</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->mailing_postcode ?? 'TIDAK DIKETAHUI' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Daerah</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->mailing_district ?? 'TIDAK DIKETAHUI' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Negeri</td>
                                                            <td class="text-center">:</td>
                                                            <td>{{ $userDetail->mailing_state ?? 'TIDAK DIKETAHUI' }}
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <br>

                                                <h5 class="fw-bold mb-0">Maklumat Sebagai Nelayan</h5>
                                                <small class="text-muted">Maklumat berkaitan pengalaman dan aktiviti
                                                    sebagai nelayan</small>
                                                <hr>

                                                @php
                                                $useOff = empty($fishermanInfo) || !is_array($fishermanInfo);
                                                @endphp

                                                <table class="table-borderless table">
                                                    <tbody>
                                                        <tr>
                                                            <td class="col-md-4">Tahun Menjadi Nelayan</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $useOff ? ($fishermanInfoOff->year_become_fisherman
                                                                ?? 'TIDAK DIKETAHUI') :
                                                                ($fishermanInfo['year_become_fisherman'] ?? 'TIDAK DIKETAHUI') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Tempoh Menjadi Nelayan</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $useOff ?
                                                                ($fishermanInfoOff->becoming_fisherman_duration ??
                                                                'TIDAK DIKETAHUI') :
                                                                ($fishermanInfo['becoming_fisherman_duration'] ?? 'TIDAK DIKETAHUI') }} TAHUN</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Hari Bekerja Menangkap Ikan Sebulan
                                                            </td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $useOff ?
                                                                ($fishermanInfoOff->working_days_fishing_per_month ??
                                                                'TIDAK DIKETAHUI') :
                                                                ($fishermanInfo['working_days_fishing_per_month'] ??
                                                                'TIDAK DIKETAHUI') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Pendapatan Tahunan Dari Menangkap Ikan
                                                            </td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>RM {{ number_format($useOff ?
                                                                ($fishermanInfoOff->estimated_income_yearly_fishing ??
                                                                0) : ($fishermanInfo['estimated_income_yearly_fishing']
                                                                ?? 0), 2) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Pendapatan Dari Pekerjaan Lain</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>RM {{ number_format($useOff ?
                                                                ($fishermanInfoOff->estimated_income_other_job ?? 0) :
                                                                ($fishermanInfo['estimated_income_other_job'] ?? 0), 2)
                                                                }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Hari Bekerja Di Pekerjaan Lain</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ $useOff ?
                                                                ($fishermanInfoOff->days_working_other_job_per_month ??
                                                                '-') :
                                                                ($fishermanInfo['days_working_other_job_per_month'] ??
                                                                '-') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Menerima Pencen</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ ($useOff ? ($fishermanInfoOff->receive_pension ?? 0)
                                                                : ($fishermanInfo['receive_pension'] ?? 0)) == 1 ? 'YA': 'TIDAK' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Menerima Bantuan Kewangan</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ ($useOff ? ($fishermanInfoOff->receive_financial_aid
                                                                ?? 0) : ($fishermanInfo['receive_financial_aid'] ?? 0))
                                                                == 1 ? 'YA' : 'TIDAK' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Pencarum KWSP</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>{{ ($useOff ? ($fishermanInfoOff->epf_contributor ?? 0)
                                                                : ($fishermanInfo['epf_contributor'] ?? 0)) == 1 ? 'YA': 'TIDAK' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="col-md-4">Agensi Memberi Bantuan</td>
                                                            <td class="col-md-1 text-center">:</td>
                                                            <td>
                                                                @php
                                                                $agencies = $useOff
                                                                ?
                                                                optional($aidAgencyOff)->pluck('agency_name')->toArray()
                                                                : ($fishermanInfo['financial_aid_agency'] ?? []);
                                                                $agencies = is_array($agencies) ? $agencies :
                                                                json_decode($agencies, true);
                                                                @endphp

                                                                @if (!empty($agencies))
                                                                <ul class="mb-0 ps-3">
                                                                    @foreach ($agencies as $agency)
                                                                    <li>{{ $agency }}</li>
                                                                    @endforeach
                                                                </ul>
                                                                @else
                                                                -
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>

                                           <div class="tab-pane fade " id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">

                                                <section>
                                                    @php
                                                    $useJettyOff = empty($jettyInfo) || !is_array($jettyInfo);
                                                    @endphp

                                                   <div class="mb-3">
                                            <h4 class="fw-bold">Maklumat Jeti / Pangkalan Baharu</h4>
                                            <small class="text-muted m-0">Sila pilih daerah dan jeti baharu tempat
                                                nelayan akan beroperasi.</small>
                                            <hr>
                                        </div>

                                                    <table class="table table-borderless">
                                                    <tbody>
                                                            <tr>
                                                                <td class="col-md-4">Negeri</td>
                                                                <td class="col-md-1 text-center">:</td>
                                                                <td>{{ $stateName }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="col-md-4">Daerah</td>
                                                                <td class="col-md-1 text-center">:</td>
                                                                <td>{{ $districtName }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="col-md-4">Nama Sungai/Tasik</td>
                                                                <td class="col-md-1 text-center">:</td>
                                                                <td>{{ $riverName }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="col-md-4">Pangkalan</td>
                                                                <td class="col-md-1 text-center">:</td>
                                                                <td>{{ $jettyName }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>


                                                </section>



                                            </div>

                                            @php
                                            $latestEquipmentGroup = $latestEquipmentGroup ?? collect();
                                            $equipmentGrouped = $equipmentGrouped ?? collect();
                                            @endphp

                                            <div class="tab-pane fade " id="content-tab3" role="tabpanel"
                                                aria-labelledby="tab3-link">

                                                <!-- Section 1: Current Equipment -->
                                                <h4 class="fw-bold mb-0">Peralatan Menangkap Ikan Semasa</h4>
                                                <small class="text-muted">Senarai peralatan dari permohonan semasa</small>
                                                <hr>

                                                @if ($latestEquipmentGroup->isEmpty())
                                                <p class="text-muted">Tiada peralatan digunakan buat masa ini.</p>
                                                @else
                                                <div class="mb-4 border rounded p-3">
                                                    <div class="table-responsive mb-4">
                                                        <table class="table table-borderless align-middle mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th style="width: 5%;">Bil.</th>
                                                                    <th>Nama Peralatan</th>
                                                                    <th>Jenis</th>
                                                                    <th style="width: 15%;">Kuantiti</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($latestEquipmentGroup as $index => $equipment)
                                                                <tr>
                                                                    <td>{{ $index + 1 }}</td>
                                                                    <td>{{ $equipment->name ?? '-' }}</td>
                                                                    <td>
                                                                        {{ $equipment->type === 'main' ? 'UTAMA' :
                                                                        ($equipment->type === 'additional' ? 'TAMBAHAN'
                                                                        : '-') }}
                                                                    </td>

                                                                    <td>{{ $equipment->quantity ?? 1 }}</td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    @endif
                                                </div>

                                                <br>

                                                <!-- Section 2: Equipment History -->
                                                <h4 class="fw-bold mb-0">Rekod Peralatan Menangkap Ikan</h4>
                                                <small class="text-muted">Senarai peralatan dari permohonan
                                                    terdahulu</small>
                                                <hr>

                                                @if ($equipmentGrouped->isEmpty())
                                                <p class="text-muted">Tiada rekod peralatan sebelumnya.</p>
                                                @else
                                                @foreach ($equipmentGrouped as $applicationId => $equipmentList)
                                                <div class="mb-4 border rounded p-3">
                                                    @php
                                                    $createdAt = optional($equipmentList->first())->created_at;
                                                    @endphp

                                                    <h6 class="text-secondary">
                                                        {{
                                                        \Carbon\Carbon::parse($createdAt)->format('d/m/Y') }}
                                                    </h6>

                                                    <div class="table-responsive">
                                                        <table class="table  table-borderless align-middle mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th style="width: 5%;">Bil.</th>
                                                                    <th>Nama Peralatan</th>
                                                                    <th>Jenis</th>
                                                                    <th style="width: 15%;">Kuantiti</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                @foreach ($equipmentList as $index => $equipment)
                                                                <tr>
                                                                    <td>{{ $index + 1 }}</td>
                                                                    <td>{{ $equipment->name ?? '-' }}</td>
                                                                    <td>
                                                                        {{ $equipment->type === 'main' ? 'UTAMA' :
                                                                        ($equipment->type === 'additional' ? 'TAMBAHAN'
                                                                        : '-') }}
                                                                    </td>
                                                                    <td>{{ $equipment->quantity ?? 1 }}</td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                @endforeach
                                                @endif

                                            </div>

                                            @php
                                            $useVesselOff = empty($vesselInfo) || !is_array($vesselInfo);
                                            @endphp

                                            <div class="tab-pane fade " id="content-tab4" role="tabpanel"
                                                aria-labelledby="tab4-link">
                                                <div class="mb-4">

                                                    <!-- Section: Maklumat Pemilikan Vesel -->

                                                    <h5 class="fw-bold mb-0">Maklumat Enjin Dan Vesel Semasa</h5>
                                                    <small class="text-muted">Maklumat ini memaparkan butiran pemilikan
                                                        vesel.</small>
                                                    <hr>

                                                    <table class="table table-borderless">
                                                        <tbody>
                                                            @if (($useVesselOff ? ($vesselInfoOff?->own_vessel ?? 'no')
                                                            : ($vesselInfo['has_vessel'] ?? '')) == 'no')
                                                            <tr>
                                                                <td class="col-md-4">Jenis Pengangkutan Digunakan</td>
                                                                <td class="col-md-1 text-center">:</td>
                                                                <td>
                                                                    {{ $useVesselOff
                                                                    ? ($vesselInfoOff?->transportation ?? '-')
                                                                    : ($vesselInfo['transport_type'] ?? '-') }}
                                                                </td>
                                                            </tr>
                                                            @else
                                                            <!-- Subsection: Maklumat Vesel -->
                                                            <tr class="  fw-bold">
                                                                <td colspan="3">Maklumat Vesel</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="col-md-4">No. Pendaftaran Vesel</td>
                                                                <td class=" col-md-1 text-center">:</td>
                                                                <td>{{ $vesselInfoOff?->vessel_registration_number ??
                                                                    'TIDAK DIKETAHUI' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Jenis Kulit Vesel</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff?->hull?->hull_type ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Panjang (m)</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff?->hull?->length ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Lebar (m)</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff?->hull?->width ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Kedalaman (m)</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff?->hull?->depth ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>

                                                            <!-- Subsection: Maklumat Enjin Tambahan -->
                                                            @if (!empty($vesselInfoOff?->engine))
                                                            <tr class="  fw-bold">
                                                                <td colspan="3">Maklumat Enjin Tambahan</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Model Enjin</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff->engine->model ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>Kuasa Kuda (KK)</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff->engine->horsepower ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td>No. Enjin</td>
                                                                <td class="text-center">:</td>
                                                                <td>{{ $vesselInfoOff->engine->engine_number ?? 'Tidak
                                                                    Diketahui' }}</td>
                                                            </tr>
                                                            @endif
                                                            @endif
                                                        </tbody>
                                                    </table>

                                                </div>
                                            </div>

                                            <div class="tab-pane fade " id="content-tab5" role="tabpanel"
                                                aria-labelledby="tab5-link">
                                                <h4 class="fw-bold mb-0">Dokumen Permohonan</h4>
                                                <small class="text-muted">Senarai dokumen berkaitan permohonan
                                                    ini</small>
                                                <hr>

                                                @if (!empty($documents) && is_array($documents))
                                                <table class="table-borderless table">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th style="width: 5%">Bil</th>
                                                            <th>Nama Dokumen</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($documents as $index => $doc)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td> {{ strtoupper($doc['title'] ?? 'TIDAK DIKETAHUI') }}</td>
                                                            <td>
                                                                @if (!empty($doc['file_path']))
                                                                <!-- Button to trigger modal -->
                                                                <button type="button" class="btn btn-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#documentModal{{ $index }}">
                                                                    <i class="fa fa-search p-1"></i>
                                                                </button>

                                                                <!-- Modal -->
                                                                <div class="modal fade" id="documentModal{{ $index }}"
                                                                    tabindex="-1"
                                                                    aria-labelledby="documentModalLabel{{ $index }}"
                                                                    aria-hidden="true">
                                                                    <div
                                                                        class="modal-dialog modal-xl modal-dialog-centered">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title"
                                                                                    id="documentModalLabel{{ $index }}">
                                                                                    Paparan Dokumen
                                                                                </h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"
                                                                                    aria-label="Tutup"></button>
                                                                            </div>
                                                                            <div class="modal-body"
                                                                                style="height: 80vh;">
                                                                                <iframe src="{{ route('gantiKulit.keputusanBaru-06.viewDocument', [
                                                                                                    'index' => $index,
                                                                                                    'application_id' => $application->id,
                                                                                                ]) }}"
                                                                                    style="width: 100%; height: 100%;"
                                                                                    frameborder="0">
                                                                                </iframe>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @else
                                                                <span class="text-muted">TIADA FAIL</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @else
                                                <p class="text-muted">TIADA DOKUMEN DIMUAT NAIK.</p>
                                                @endif

                                                <br>

                                                <h4 class="fw-bold mb-0">Rekod Laporan LPI</h4>
                                                <small class="text-muted">Laporan LPI yang telah direkodkan</small>
                                                <hr>

                                                <table class="table table-borderless">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Bil</th>
                                                            <th>Tarikh Pemeriksaan</th>
                                                            <th>Tarikh Sah Laku</th>
                                                            <th>Tarikh Cipta</th>
                                                            <th>Tindakan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse ($inspection as $index => $item)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{
                                                                \Carbon\Carbon::parse($item->inspection_date)->format('d-m-Y')
                                                                ?? '-' }}</td>
                                                            <td>{{
                                                                \Carbon\Carbon::parse($item->valid_date)->format('d-m-Y')
                                                                ?? '-' }}</td>
                                                            <td>{{
                                                                \Carbon\Carbon::parse($item->created_at)->format('d-m-Y
                                                                H:i') ?? '-' }}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-primary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#modalInspectionDetail{{ $index }}">
                                                                    <i class="fa fa-search"></i>
                                                                </button>

                                                                @foreach ($inspection as $index => $ins)
                                                                <div class="modal fade"
                                                                    id="modalInspectionDetail{{ $index }}" tabindex="-1"
                                                                    aria-labelledby="inspectionModalLabel{{ $index }}"
                                                                    aria-hidden="true">
                                                                    <div
                                                                        class="modal-dialog modal-xl modal-dialog-scrollable">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title">Butiran
                                                                                    Pemeriksaan #{{ $loop->iteration }}
                                                                                </h5>
                                                                                <button type="button" class="btn-close"
                                                                                    data-bs-dismiss="modal"
                                                                                    aria-label="Tutup"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <h5 class="fw-bold">Maklumat Umum</h5>
                                                                                <table class="table table-borderless">
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Tarikh
                                                                                            Pemeriksaan</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            \Carbon\Carbon::parse($ins->inspection_date)->format('d-m-Y')
                                                                                            }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Tarikh Sah
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            \Carbon\Carbon::parse($ins->valid_date)->format('d-m-Y')
                                                                                            }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Oleh</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->inspector?->name ??
                                                                                            '-' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Ringkasan
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->inspection_summary
                                                                                            ?? '-' }}</td>
                                                                                    </tr>
                                                                                </table>

                                                                                <hr>
                                                                                <h5 class="fw-bold">Maklumat Vesel</h5>
                                                                                <table class="table table-borderless">
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Keadaan
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->vessel_condition ??
                                                                                            '-' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Status Vesel</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->vessel_origin ??
                                                                                            '-' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Jenis
                                                                                            Kulit</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->hull_type ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">No. Pendaftaran Ditebuk?
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->drilled ? 'YA' :
                                                                                            'TIDAK' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Dicat
                                                                                            Cerah?</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->brightly_painted ?
                                                                                            'YA' : 'TIDAK' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4 ">Ulasan
                                                                                            Pendaftaran</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            $ins->vessel_registration_remarks
                                                                                            ?? '-' }}</td>
                                                                                    </tr>
                                                                                </table>

                                                                                <hr>
                                                                                <h5 class="fw-bold">Dimensi Vesel</h5>
                                                                                <table class="table table-borderless">
                                                                                    <tr>
                                                                                        <td class="col-md-4">Panjang
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->length }} m</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Lebar</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->width }} m</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Kedalaman
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->depth }} m</td>
                                                                                    </tr>
                                                                                </table>

                                                                                <hr>
                                                                                <h5 class="fw-bold">Maklumat Enjin</h5>
                                                                                <table class="table table-borderless">
                                                                                    <tr>
                                                                                        <td class="col-md-4">Model</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->engine_model ?? '-'
                                                                                            }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Jenama</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->engine_brand ?? '-'
                                                                                            }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Kuasa Kuda
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->horsepower ?? '-'
                                                                                            }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">No. Enjin
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{ $ins->engine_number ??
                                                                                            '-' }}</td>
                                                                                    </tr>
                                                                                </table>

                                                                                <hr>
                                                                                <h5 class="fw-bold">Maklumat Jaket
                                                                                    Keselamatan</h5>
                                                                                <table class="table table-borderless">
                                                                                    <tr>
                                                                                        <td class="col-md-4">Status</td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            $ins->safety_jacket_status
                                                                                            ?? '-' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Kuantiti
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            $ins->safety_jacket_quantity
                                                                                            ?? '-' }}</td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td class="col-md-4">Keadaan
                                                                                        </td>
                                                                                        <td class="col-md-2">:</td>
                                                                                        <td>{{
                                                                                            $ins->safety_jacket_condition
                                                                                            ?? '-' }}</td>
                                                                                    </tr>
                                                                                </table>

                                                                                <hr>
                                                                                <h5 class="fw-bold">Lampiran Gambar</h5>
                                                                                <div class="row g-3">
                                                                                    @foreach ([
                                                                                    'attendance_form_path' => 'Borang
                                                                                    Kehadiran',
                                                                                    'vessel_image_path' => 'Vesel',
                                                                                    'inspector_owner_image_path' =>
                                                                                    'Pemeriksa & Pemilik',
                                                                                    'overall_image_path' => 'Gambar
                                                                                    Menyeluruh',
                                                                                    'safety_jacket_image_path' => 'Jaket
                                                                                    Keselamatan',
                                                                                    'engine_image_path' => 'Enjin',
                                                                                    'engine_number_image_path' => 'No
                                                                                    Enjin',
                                                                                    ] as $field => $label)
                                                                                    @if (! empty($ins->$field))
                                                                                    <div class="col-12">

                                                                                        <label
                                                                                            class="form-label d-block fw-bold">{{
                                                                                            $label }}</label>

                                                                                        <div class="border p-2 bg-light"
                                                                                            style="height: 400px; overflow: hidden;">

                                                                                            <iframe
                                                                                                src="{{ route('gantiKulit.keputusanBaru-06.viewInspectionDocument',['id' => $ins->id, 'field' => $field]) }}"
                                                                                                style="width: 100%; height: 100%; object-fit: contain; border: none;"></iframe>

                                                                                        </div>
                                                                                    </div>
                                                                                    @endif
                                                                                    @endforeach
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                @endforeach

                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted">Tiada rekod
                                                                pemeriksaan tersedia.</td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="tab-pane fade " id="content-tab6" role="tabpanel"
                                                aria-labelledby="tab6-link">
                                                <div class="w-100 d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h4 class="fw-bold mb-0">Rekod Kesalahan</h4>
                                                        <small class="text-muted">Berikut merupakan senarai kesalahan
                                                            yang pernah direkodkan oleh pengguna</small>
                                                    </div>
                                                    <div>

                                                          <!-- Trigger modal button -->
                                                        {{-- <button type="button" class="btn btn-primary"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#rekodKesalahanModal">
                                                            Kemaskini
                                                        </button> --}}


                                                    </div>
                                                </div>
                                                <hr>

                                                <!-- Rekod Kesalahan Modal (Extra Large & Centered) -->
                                                {{-- <div class="modal fade" id="rekodKesalahanModal" tabindex="-1"
                                                    aria-labelledby="rekodKesalahanModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-xl modal-dialog-centered">
                                                        <form method="POST"
                                                            action="{{ route('gantiKulit.keputusanBaru-06.updateFault', ['application_id' => $application->id]) }}"
                                                            enctype="multipart/form-data" class="modal-content">
                                                            @csrf

                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="rekodKesalahanModalLabel">
                                                                    Kemaskini Rekod Kesalahan</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                            </div>

                                                            <div class="modal-body">
                                                                <div class="mb-3">
                                                                    <label for="case_number" class="form-label">Nombor
                                                                        Kes</label>
                                                                    <input type="text" name="case_number"
                                                                        id="case_number" class="form-control">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="fault_type" class="form-label">Jenis
                                                                        Kesalahan</label>
                                                                    <select name="fault_type" id="fault_type"
                                                                        class="form-select" required>
                                                                        <option value="">Pilih Jenis Kesalahan
                                                                        </option>
                                                                        <option value="Menangkap ikan tanpa lesen">
                                                                            Menangkap ikan tanpa lesen</option>
                                                                        <option
                                                                            value="Menggunakan peralatan tangkapan yang dilarang">
                                                                            Menggunakan peralatan tangkapan yang
                                                                            dilarang</option>
                                                                        <option value="Menjala di kawasan larangan">
                                                                            Menjala di kawasan larangan</option>
                                                                        <option
                                                                            value="Menangkap spesies ikan yang dilindungi">
                                                                            Menangkap spesies ikan yang dilindungi
                                                                        </option>
                                                                        <option
                                                                            value="Menggunakan racun atau bahan letupan">
                                                                            Menggunakan racun atau bahan letupan
                                                                        </option>
                                                                        <option value="Menangkap ikan melebihi kuota">
                                                                            Menangkap ikan melebihi kuota</option>
                                                                        <option
                                                                            value="Mengganggu habitat semula jadi ikan">
                                                                            Mengganggu habitat semula jadi ikan</option>
                                                                        <option
                                                                            value="Tidak melaporkan hasil tangkapan">
                                                                            Tidak melaporkan hasil tangkapan</option>
                                                                        <option value="Menjual ikan tanpa kebenaran">
                                                                            Menjual ikan tanpa kebenaran</option>
                                                                        <option
                                                                            value="Menggunakan bot atau enjin yang tidak didaftarkan">
                                                                            Menggunakan bot atau enjin yang tidak
                                                                            didaftarkan</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="fault_date" class="form-label">Tarikh
                                                                        Kesalahan</label>
                                                                    <input type="date" name="fault_date" id="fault_date"
                                                                        class="form-control" required>
                                                                </div>
                                                                <label for="method" class="form-label">Kaedah</label>
                                                            <select name="method" id="method" class="form-select">
                                                                <option value="" disabled>Sila Pilih Kaedah</option>
                                                                @foreach($kaedahSungai as $name)
                                                                    <option value="{{ $name }}">{{ $name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                                <div class="mb-3">
                                                                    <label for="method_section"
                                                                        class="form-label">Seksyen Kaedah</label>
                                                                    <input type="text" name="method_section"
                                                                        id="method_section" class="form-control">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="decision" class="form-label">Perintah
                                                                        Mahkamah</label>
                                                                    <textarea class="form-control" name="decision"
                                                                        id="decision" rows="5"></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="case_document" class="form-label">Muat
                                                                        Naik Dokumen Kes</label>
                                                                    <input type="file" name="case_document"
                                                                        id="case_document" class="form-control"
                                                                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                                                    <small class="text-muted">Format dibenarkan: PDF,
                                                                        JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum:
                                                                        5MB.</small>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit"
                                                                    class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div> --}}

                                                <div class="table-responsive mt-3">
                                                    <table class="table-borderless table">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th style="width: 5%">Bil</th>
                                                                <th>No. Kes</th>
                                                                <th>Jenis Kesalahan</th>
                                                                <th>Tarikh Kesalahan</th>
                                                                <th>Kaedah</th>
                                                                <th>Seksyen Kaedah</th>
                                                                <th>Perintah Mahkamah</th>
                                                                <th>Dokumen</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @forelse ($faultRecord as $index => $rekod)
                                                            <tr>
                                                                <td>{{ $index + 1 }}</td>
                                                                <td>{{ $rekod->case_number ?? '-' }}</td>
                                                                <td>{{ strtoupper($rekod->fault_type ?? '-') }}</td>
                                                                <td>{{ $rekod->fault_date ?
                                                                    \Carbon\Carbon::parse($rekod->fault_date)->format('d/m/Y')
                                                                    : '-' }}
                                                                </td>
                                                                <td>{{ $rekod->method ?? '-' }}</td>
                                                                <td>{{ strtoupper($rekod->method_section ?? '-') }}</td>
                                                                <td>{{ strtoupper($rekod->decision ?? '-') }}</td>
                                                                <td>
                                                                    @if (!empty($rekod->document_path))
                                                                    <button class="btn btn-primary"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#viewDocumentModal{{ $rekod->id }}">
                                                                        <i class="fa fa-search p-1"></i>
                                                                    </button>

                                                                    <!-- Modal -->
                                                                    <div class="modal fade"
                                                                        id="viewDocumentModal{{ $rekod->id }}"
                                                                        tabindex="-1"
                                                                        aria-labelledby="viewDocumentLabel{{ $rekod->id }}"
                                                                        aria-hidden="true">
                                                                        <div
                                                                            class="modal-dialog modal-xl modal-dialog-centered">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title"
                                                                                        id="viewDocumentLabel{{ $rekod->id }}">
                                                                                        Paparan Dokumen Kes</h5>
                                                                                    <button type="button"
                                                                                        class="btn-close"
                                                                                        data-bs-dismiss="modal"
                                                                                        aria-label="Tutup"></button>
                                                                                </div>
                                                                                <div class="modal-body"
                                                                                    style="height: 80vh;">
                                                                                    <iframe
                                                                                        src="{{ route('gantiKulit.keputusanBaru-06.viewFaultDocument', ['application_id' => $application->id, 'record_id' => $rekod->id]) }}"
                                                                                        style="width: 100%; height: 100%;"
                                                                                        frameborder="0"></iframe>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    @else
                                                                    <span class="text-muted">TIADA FAIL</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @empty
                                                            <tr>
                                                                <td class="text-center" colspan="8">Tiada rekod
                                                                    kesalahan direkodkan.</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>

                                             <div class="tab-pane fade" id="content-tab7" role="tabpanel" aria-labelledby="tab7-link">

                                                        <h5>Maklumat Pendaratan</h5>
                                                        <small class="text-muted">
                                                            Bahagian ini memaparkan maklumat berkaitan hasil tangkapan serta
                                                            lokasi dan kuantiti pendaratan ikan yang telah direkodkan.
                                                        </small>
                                                        <hr>

                                                         <section>
                                                            <form id="landingSearchForm" method="POST">
                                                                @csrf
                                                                <input type="hidden" id="landingUserId" name="landingUserId"
                                                                    value="{{ $application->user_id }}">
                                                                <input type="hidden" id="landingYearSearch" name="landingYearSearch" value="">

                                                                <div class="row align-items-end">
                                                                    <div class="col-md-8">
                                                                        <label class="col-form-label" for="landingMonthSearch">Pendaratan :</label>
                                                                        <select class="form-select" id="landingMonthSearch" name="landingMonthSearch"
                                                                            autocomplete="off" required>
                                                                            <option value="">{{ __('app.please_select') }}</option>
                                                                            @foreach ($landings as $landing)
                                                                                <option value="{{ $landing->month }}"
                                                                                    data-year="{{ $landing->year }}">
                                                                                    {{ $landing->year }} / {{ (int) $landing->month }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>

                                                                    </div>

                                                                    <div class="col-md-4">
                                                                        <button type="submit" id="btnlandingsearch" class="btn btn-primary w-100">
                                                                            <i class="fas fa-search"></i> Cari
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </form>

                                                            <!-- Warning for no data -->
                                                            <div id="landingNoData" class="alert alert-warning d-none mt-3">
                                                                Tiada rekod pendaratan ditemui untuk pilihan ini.
                                                            </div>

                                                            <!-- Search results (hidden until search) -->
                                                            <div id="landingSummary" class="d-none mt-3">
                                                                <hr>
                                                                <div class="row">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">Tahun</label>
                                                                        <input type="text" class="form-control" id="searchedYear" disabled>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">Bulan</label>
                                                                        <input type="text" class="form-control" id="searchedMonth" disabled>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">Hari Beroperasi</label>
                                                                        <input type="text" class="form-control" id="searchedOperatedDays" disabled>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="form-label">JumlahPendaratan (KG)</label>
                                                                        <input type="text" class="form-control" id="searchedTotalLanding" disabled>
                                                                    </div>
                                                                </div>

                                                                <div id="searchedSpeciesList" class="mt-3"></div>
                                                            </div>

                                                            @push('scripts')
                                                                <script>
                                                                    $(function() {
                                                                        $('#landingMonthSearch').on('change', function() {
                                                                            const year = $(this).find(':selected').data('year') || '';
                                                                            $('#landingYearSearch').val(year);
                                                                            // Hide previous results when changing selection
                                                                            $('#landingSummary, #landingNoData').addClass('d-none');
                                                                            $('#searchedSpeciesList').empty();
                                                                        });

                                                                        $('#landingSearchForm').on('submit', function(e) {
                                                                            e.preventDefault();
                                                                            const form = $(this);

                                                                            $.ajax({
                                                                                url: '{{ route('subsistenceallowancehelper.getLandingSummary') }}',
                                                                                type: 'POST',
                                                                                data: form.serialize(),
                                                                                success: function(response) {
                                                                                    const hasData = response && response.data && response.data.length > 0;

                                                                                    if (!hasData) {
                                                                                        $('#landingSummary').addClass('d-none');
                                                                                        $('#landingNoData').removeClass('d-none');
                                                                                        return;
                                                                                    }

                                                                                    // Fill top fields
                                                                                    $('#searchedYear').val(response.year || '');
                                                                                    $('#searchedMonth').val(response.month || '');
                                                                                    $('#searchedOperatedDays').val(response.operatedDays || '');
                                                                                    $('#searchedTotalLanding').val(response.totalLanding || '');

                                                                                    // Build species tables
                                                                                    const $list = $('#searchedSpeciesList').empty();
                                                                                    $.each(response.data, function(i, block) {
                                                                                        let html = `

                        <div class="row">
                            <div class="col-md-12">
                               <label class="col-form-label">
    Senarai Spesies:
    <span class="text-uppercase">${block.location || '-'}, ${block.district || '-'}</span>
</label>

                            </div>
                            <div class="col-md-12 table-responsive">
                                <table class="table ">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Spesies</th>
                                            <th>Jumlah Berat (KG)</th>
                                            <th>Jumlah Harga (RM)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                    `;
                                                                                        if (block.species && block.species.length) {
                                                                                            $.each(block.species, function(j, s) {
                                                                                                html += `
                                <tr>
                                    <td>${s.speciesName ?? '-'}</td>
                                    <td>${s.totalWeight ?? '-'}</td>
                                    <td>${s.totalPrice ?? '-'}</td>
                                </tr>
                            `;
                                                                                            });
                                                                                        } else {
                                                                                            html += `<tr><td colspan="3" class="text-center">Tiada spesies direkodkan</td></tr>`;
                                                                                        }
                                                                                        html += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                                                                                        $list.append(html);
                                                                                    });

                                                                                    // Show results
                                                                                    $('#landingNoData').addClass('d-none');
                                                                                    $('#landingSummary').removeClass('d-none');
                                                                                },
                                                                                error: function() {
                                                                                    $('#landingSummary').addClass('d-none');
                                                                                    $('#landingNoData').removeClass('d-none').text('Ralat berlaku. Sila cuba lagi.');
                                                                                }
                                                                            });
                                                                        });
                                                                    });
                                                                </script>
                                                            @endpush

                                                        </section>

                                                    </div>

                                            <div class="tab-pane fade" id="content-tab8" role="tabpanel"
                                                aria-labelledby="tab8-link">
                                                <h4>Status resitBayaran</h4>
                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="timeline">
                                                            @if ($applicationLogs->isEmpty())
                                                            <div class="text-muted text-center">
                                                                <p class="mt-4">Tiada Rekod</p>
                                                            </div>
                                                            @else
                                                            @php
                                                            $prevDate = null;
                                                            $count = 0;
                                                            @endphp
                                                            @foreach ($applicationLogs as $log)
                                                            @php $count++; @endphp

                                                            {{-- Group by date --}}
                                                            @if ($log->created_at->format('d/m/Y') !== $prevDate)
                                                            @php
                                                            $prevDate = $log->created_at->format('d/m/Y');
                                                            @endphp
                                                            <div class="time-label">
                                                                <span class="bg-white">{{ $prevDate }}</span>
                                                            </div>
                                                            @endif

                                                            <div>
                                                                <div class="timeline-item">
                                                                    <span class="time"><i class="fas fa-clock"></i>
                                                                        {{ $log->created_at->format('h:i:s A') }}</span>

                                                                    <!-- Status -->
                                                                    <h3 class="timeline-header"
                                                                        style="color: black; font-weight: bold; border-bottom: 1px solid #D3D3D3; font-size: 100%; padding-top: 1%; padding-bottom: 1%;">
                                                                        Status&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        {{ $log->applicationStatus->name_ms ?? 'Tidak
                                                                        Diketahui' }}
                                                                    </h3>

                                                                    @php
                                                                    $flagBadges = [];

                                                                    if (!is_null($log->review_flag)) {
                                                                    $flagBadges[] =
                                                                    '<span class="badge ' .
                                                                                            ($log->review_flag ? 'bg-success' : 'bg-danger') .
                                                                                            '">' .
                                                                        ($log->review_flag
                                                                        ? 'LENGKAP'
                                                                        : 'TIDAK
                                                                        LENGKAP') .
                                                                        '</span>';
                                                                    }

                                                                    if (!is_null($log->support_flag)) {
                                                                    $flagBadges[] =
                                                                    '<span class="badge ' .
                                                                                            ($log->support_flag ? 'bg-success' : 'bg-danger') .
                                                                                            '">' .
                                                                        ($log->support_flag
                                                                        ? 'DISOKONG'
                                                                        : 'TIDAK
                                                                        DISOKONG') .
                                                                        '</span>';
                                                                    }

                                                                    if (!is_null($log->decision_flag)) {
                                                                    $flagBadges[] =
                                                                    '<span class="badge ' .
                                                                                            ($log->decision_flag ? 'bg-success' : 'bg-danger') .
                                                                                            '">' .
                                                                        ($log->decision_flag
                                                                        ? 'LULUS'
                                                                        : 'TIDAK
                                                                        LULUS') .
                                                                        '</span>';
                                                                    }

                                                                    if (!is_null($log->confirmation_flag)) {
                                                                    $flagBadges[] =
                                                                    '<span class="badge ' .
                                                                                            ($log->confirmation_flag ? 'bg-success' : 'bg-danger') .
                                                                                            '">' .
                                                                        ($log->confirmation_flag
                                                                        ? 'DISAHKAN'
                                                                        : 'TIDAK DISAHKAN') .
                                                                        '</span>';
                                                                    }
                                                                    @endphp

                                                                    @if (count($flagBadges))
                                                                    <h3 class="timeline-header d-flex align-items-center flex-wrap gap-2"
                                                                        style="color: black; font-weight: bold; border-bottom: 1px solid #D3D3D3;
                                                                               font-size: 100%; padding-top: 1%; padding-bottom: 1%;">
                                                                        Label&nbsp;&nbsp;&nbsp;:
                                                                        <div class="d-flex flex-wrap gap-2">
                                                                            {!! implode(' <span>/</span> ', $flagBadges)
                                                                            !!}
                                                                        </div>
                                                                    </h3>
                                                                    @endif

                                                                    <!-- Ulasan -->
                                                                    @if (!empty($log->remarks))
                                                                    <h3 class="timeline-header"
                                                                        style="color: black; font-weight: bold; border-bottom: 1px solid #D3D3D3; font-size: 100%; padding-top: 1%; padding-bottom: 1%;">
                                                                        Ulasan&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        :
                                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                        <br><br>
                                                                        <span
                                                                            style="color: black; font-weight: normal; text-align: justify; line-height: 1.6; font-size: 105%;">
                                                                            {{ $log->remarks }}
                                                                        </span>
                                                                    </h3>
                                                                    @endif

                                                                    <!-- Hidden Detail Section -->
                                                                    <div id="details{{ $count }}"
                                                                        style="display: none;">
                                                                        <!-- Pelaku -->
                                                                        <h3 class="timeline-header"
                                                                            style="color: black; font-weight: bold; border-bottom: 1px solid #D3D3D3; font-size: 100%; padding-top: 1%; padding-bottom: 1%;">
                                                                            &nbsp;&nbsp;&nbsp;Pelaku&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                            :
                                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                            <a href="#"
                                                                                style="color: black; font-weight: normal;"
                                                                                onmouseover="this.style.color='blue';"
                                                                                onmouseout="this.style.color='black';">
                                                                                {{ strtoupper($log->creator->name ??
                                                                                'TIDAK DIKETAHUI') }}
                                                                            </a>
                                                                        </h3>

                                                                        <!-- Jawatan -->
                                                                        <h3 class="timeline-header"
                                                                            style="color: black; font-weight: bold; border-bottom: 1px solid #D3D3D3; font-size: 100%; padding-top: 1%; padding-bottom: 1%;">
                                                                            &nbsp;&nbsp;&nbsp;Jawatan&nbsp;&nbsp;&nbsp;
                                                                            : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                                                            <a href="#"
                                                                                style="color: black; font-weight: normal;">
                                                                                @if ($log->creator &&
                                                                                $log->creator->userRoles->isNotEmpty())
                                                                                {{
                                                                                $log->creator->userRoles->pluck('name')->join(',
                                                                                ') }}
                                                                                @else
                                                                                Tidak Diketahui
                                                                                @endif
                                                                            </a>
                                                                        </h3>
                                                                    </div>

                                                                    <!-- Toggle Button -->
                                                                    <div style="text-align: right;">
                                                                        <button type="button"
                                                                            onclick="toggleDetails('details{{ $count }}', this)"
                                                                            class="btn btn-link"
                                                                            style="text-decoration: none;">
                                                                            <i class="fas fa-angle-down"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                            @endif

                                                            <!-- Timeline End Icon -->
                                                            <div>

                                                                <i class="fas fa-clock bg-gray"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <script>
                                                function toggleDetails(detailsId, button) {
                                                        const details = document.getElementById(detailsId);
                                                        if (details.style.display === "none") {
                                                            details.style.display = "block";
                                                            button.innerHTML = '<i class="fas fa-angle-up"></i>';
                                                        } else {
                                                            details.style.display = "none";
                                                            button.innerHTML = '<i class="fas fa-angle-down"></i>';
                                                        }
                                                    }
                                            </script>
                                            <!---->


                                            <div class="tab-pane fade" id="content-tab9" role="tabpanel"
                                                aria-labelledby="tab10-link">

                                                <form method="POST" id="submitPermohonan"
                                                    action="{{ route('gantiKulit.keputusan-06.store', $application->id) }}">
                                                    @csrf


                                                   <div class="  mb-3 ">
                                                  <h5 class="fw-bold mb-0">Tindakan</h5>
                                                    <small class="text-muted">
                                                        Bahagian ini membolehkan pegawai membuat semakan ke atas borang dengan menandakan status sama ada lengkap atau tidak lengkap, memberi keputusan lulus atau tidak lulus, serta menambah ulasan bagi tindakan lanjut.
                                                    </small>
                                                    <hr>
                                                </div>

                                                    <!-- Semakan -->
                                                    <div class="  mb-3 pl-0">
                                                        <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label> <br>
                                                        <small class="text-muted">Sila pilih status semakan borang
                                                            ini</small>
                                                    </div>
                                                    <div class="d-flex gap-4 mb-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="review_flag" id="lengkap" value="1">
                                                            <label class="form-check-label"
                                                                for="lengkap">Lengkap</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="review_flag" id="tidak_lengkap" value="0">
                                                            <label class="form-check-label" for="tidak_lengkap">Tidak
                                                                Lengkap</label>
                                                        </div>
                                                    </div>

                                                    <!-- Keputusan (conditional) -->
                                                    <div id="keputusanSection" style="display: none;">
                                                        <div class=" mb-3 pl-0">
                                                            <label class="fw-bold mb-0">Keputusan <span class="text-danger">*</span></label> <br>
                                                            <small class="text-muted">Sila nyatakan keputusan terhadap
                                                                permohonan ini</small>
                                                        </div>
                                                        <div class="d-flex gap-4 mb-4">
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="decision_flag" id="lulus" value="1">
                                                                <label class="form-check-label"
                                                                    for="lulus">Lulus</label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="radio"
                                                                    name="decision_flag" id="tidak_lulus" value="0">
                                                                <label class="form-check-label" for="tidak_lulus">Tidak
                                                                    Lulus</label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Ulasan -->
                                                    <div class=" mb-3 pl-0">
                                                        <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                        <small class="text-muted">Sila berikan ulasan terhadap semakan
                                                            dan
                                                            keputusan ini</small>
                                                    </div>
                                                    <textarea name="remarks" class="form-control mb-4" rows="4"
                                                        placeholder="Masukkan ulasan..."></textarea>

                                            </div>

                                            @push('scripts')
                                            <script>
                                                $(document).ready(function() {
                                                        $('input[name="review_flag"]').on('change', function() {
                                                            if ($(this).val() === '1') {
                                                                $('#keputusanSection').slideDown();
                                                            } else {
                                                                $('#keputusanSection').slideUp();
                                                                $('input[name="decision_flag"]').prop('checked', false);
                                                            }
                                                        });
                                                    });

                                            </script>
                                            @endpush

                                        </div>
                                    </div>

                                    <div class="card-footer">

                                        <div class="d-flex justify-content-end gap-3">
                                            <!-- Back and Next Buttons -->
                                            <div class="d-flex gap-3">
                                               <button id="backTabBtn" type="button" class="btn btn-dark" style="width: 120px;"><i class="fa fa-arrow-left"></i> Kembali</button>
                                                <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i class="fa fa-arrow-right"></i></button>
                                            </div>

                                            <!-- Submit Buttons -->
                                            <div class="d-flex gap-3">

                                                <!-- Hantar Button -->
                                                <button id="submitBtn" type="submit" form="submitPermohonan"
                                                    class="btn btn-success" style="width:120px; display:none;" ><i class="fa fa-paper-plane"></i> Hantar
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    @endsection

    @push('scripts')

    {{-- Convert Data --}}
    <script type="text/javascript">
        $(document).ready(function() {
        // Convert all prefilled input and textarea values to uppercase
        $("input[type=text], textarea").each(function() {
            const currentVal = $(this).val();
            if (currentVal && typeof currentVal === "string") {
                $(this).val(currentVal.toUpperCase());
            }
        });

        // Dynamic input conversion as the user types
        $(document).on('input', "input[type=text], textarea", function() {
            $(this).val(function(_, val) {
                return val.toUpperCase();
            });
        });
    });

    </script>

    {{-- pop up alert --}}
    <script>
        // Display success message from Laravel session
    var msgSuccess = @json(Session::get('success'));
    var existSuccess = @json(Session::has('success'));

    if (existSuccess) {
        alert(msgSuccess);
    }

    // Display error message from Laravel session
    var msgError = @json(Session::get('error'));
    var existError = @json(Session::has('error'));

    if (existError) {
        alert(msgError);
    }

    </script>

    <script>
        let currentTab = 1;
    const totalTabs = 9;

    const switchTab = (direction) => {
        const newTab = currentTab + direction;
        if (newTab < 1 || newTab > totalTabs) {
            alert(`Ini adalah tab ${newTab < 1 ? 'pertama' : 'terakhir'}.`);
            return;
        }

        document.getElementById(`tab${currentTab}-link`).classList.remove("active");
        document.getElementById(`content-tab${currentTab}`).classList.remove("show", "active");

        currentTab = newTab;

        document.getElementById(`tab${currentTab}-link`).classList.add("active");
        document.getElementById(`content-tab${currentTab}`).classList.add("show", "active");

        document.getElementById('submitBtn').style.display = (currentTab === totalTabs) ? 'inline-block' : 'none';
    };

    document.addEventListener("DOMContentLoaded", () => {
        document.getElementById("nextTabBtn").onclick = () => switchTab(1);
        document.getElementById("backTabBtn").onclick = () => switchTab(-1);

        // Hide initially
        document.getElementById('submitBtn').style.display = 'none';
    });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
        const cadangTarikhContainer = $('#cadangTarikhContainer');
        const cadangTarikhInput = $('#dateCadang');

        function toggleCadangTarikh() {
            if ($('#semakan_1').is(':checked')) {
                cadangTarikhContainer.slideDown();
                cadangTarikhInput.prop('required', true);
            } else {
                cadangTarikhContainer.slideUp();
                cadangTarikhInput.prop('required', false).val('');
            }
        }

        // Event listeners
        $('#semakan_1, #semakan_2').on('change', toggleCadangTarikh);

        // Initial check on page load
        toggleCadangTarikh();
    });

    </script>

    {{-- LPI --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
        const validDateSpan = document.getElementById("validDate");
        const lpiStatus = document.getElementById("lpiStatus");

        // Get the LPI date as a string
        let validDateStr = validDateSpan.textContent.trim();
        let validDate = (validDateStr !== "Tiada rekod" && validDateStr !== "") ? new Date(validDateStr) : null;
        let today = new Date();
        today.setHours(0, 0, 0, 0); // Normalize today's date for comparison

        // Check if LPI is valid
        function isLpiDateValid() {
            return validDate && validDate >= today;
        }

        // Display the appropriate message based on LPI status
        if (isLpiDateValid()) {
            lpiStatus.textContent = "(Masih sah)";
            lpiStatus.classList.add("text-success");
            lpiStatus.style.display = "inline"; // Show the message
        } else {
            lpiStatus.textContent = "(Tamat tempoh)";
            lpiStatus.classList.add("text-danger");
            lpiStatus.style.display = "inline"; // Show the message
        }
    });

    </script>

    {{-- Pendaratan --}}
    <script>
        console.log('Year:', year);
    console.log('Month:', month);

    $(document).ready(function() {
        $('#searchButton').click(function(e) {
            e.preventDefault(); // Prevent the default form submission

            var year = $('#year').val();
            var month = $('#month').val();
            var applicationId =
                '{{ $application->id }}'; // Application ID passed from Blade

            console.log('Sending data - Year:', year, 'Month:', month);

            // Check if both year and month are selected
            if (year && month) {
                $.ajax({
                    url: '{{ route('gantiKulit.keputusanBaru-06.fetchData', ['id'=> $application->id]) }}'
                    , method: 'GET'
                    , data: {
                        year: year
                        , month: month
                    }
                    , success: function(response) {
                        console.log(response);
                        var logData = `
    <div class="card-header mb-3 pl-0">
        <h4>Data Log Pendaratan ${response.year} - ${response.month}</h4>
    </div>
    <div class="row">
        <div class="col-md">
            <h5>Bilangan Hari Beroperasi: <input type="text" class="form-control" value="${response.daysOfOperation}"></h5>
        </div>
        <div class="col-md">
            <h5>Negeri Didaftarkan: <input type="text" class="form-control" value="${response.pangkalan.state.name || 'TIDAK DIKETAHUI'}"></h5>
        </div>
    </div>

    <div class="card-header mb-3 pl-0">
        <h4>Kawasan Menangkap Ikan</h4>
    </div>
    <table class="table table-borderless">
        <thead class="table-light">
            <tr>
                <th style="width: 5%">Bil.</th>
                <th>Daerah</th>
                <th>Sungai</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            ${response.catchingLocations.length === 0
            ? `<tr>
                <td colspan="4" class="text-center">Tiada aktiviti memancing direkodkan.</td>
            </tr>`
            : response.catchingLocations.map((location, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${location.district_name}</td>
                <td>${location.river_name}</td>
                <td>${location.total}</td>
            </tr>`).join('')
            }
        </tbody>
    </table>

    <div class="card-header mb-3 pl-0">
        <h4>Spesies Ikan Yang Ditangkap</h4>
    </div>
    <table class="table table-borderless">
        <thead class="table-light">
            <tr>
                <th style="width: 5%">Bil.</th>
                <th>Jenis Spesies</th>
                <th>Jumlah Berat (KG)</th>
            </tr>
        </thead>
        <tbody>
            ${response.fishType.length === 0
            ? `<tr>
                <td colspan="3" class="text-center">Tiada pendaratan ikan direkodkan.</td>
            </tr>`
            : response.fishType.map((landing, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${landing.species_name}</td>
                <td>${landing.total_weight}</td>
            </tr>`).join('')
            }
        </tbody>
    </table>

    <div class="card-header mb-3 pl-0">
        <h4>Harga Jualan Ikan Mengikut Spesies</h4>
    </div>
    <div class="table-responsive">
    <table class="table table-borderless">
        <thead class="table-light">
            <tr>
                <th style="width: 5%">Bil.</th>
                <th>Jenis Spesies</th>
                <th>Jumlah Berat Dijual (KG)</th>
                <th>Purata Harga per KG (RM)</th>
                <th>Jumlah Dijual (RM)</th>
            </tr>
        </thead>
        <tbody>
            ${response.salesData.length === 0
            ? `<tr>
                <td colspan="5" class="text-center">Tiada jualan ikan direkodkan.</td>
            </tr>`
            : response.salesData.map((sale, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${sale.species_name}</td>
                <td>${sale.total_sold_weight}</td>
                <td>${sale.avg_price_per_kg}</td>
                <td>${sale.total_sales}</td>
            </tr>`).join('')
            }
        </tbody>
    </table>
     </div>
    `;
                        // Dynamically update the content inside the logDataContent div
                        $('#logDataContent').html(logData);
                    },

                    error: function() {
                        alert('Error fetching data.');
                    }
                });
            } else {
                alert('Please select both year and month.');
            }
        });
    });

    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @endpush
