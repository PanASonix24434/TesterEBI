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
                                <li class="breadcrumb-item"><a
                                        href="http://127.0.0.1:8000/tukarPeralatan/resitBayaran-04">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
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
                                                                        value="{{ strtoupper($userDetail->name ?? 'TIDAK DIKETAHUI') }}" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>No. Kad Pengenalan</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $userDetail->icno ?? 'TIDAK DIKETAHUI' }}" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Pangkalan</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $jetty->jetty_name ?? 'TIDAK DIKETAHUI' }}" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>No. Pendaftaran Vesel</td>
                                                                <td>:</td>
                                                                <td>
                                                                    <input type="text" class="form-control"
                                                                        value="{{ $vessel->registration_number ?? 'TIADA NO. PENDAFTARAN' }}" readonly>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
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
                                                                        value="{{ $application->no_rujukan ?? 'TIDAK DIKETAHUI' }}" readonly>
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
                                                        <a class="nav-link custom-nav-link" id="tab1-link" aria-disabled="true"> Pemohon</a>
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
                                                        <a class="nav-link custom-nav-link" id="tab5-link" aria-disabled="true">Dokumen </a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a class="nav-link custom-nav-link" id="tab6-link" aria-disabled="true">Rekod Kesalahan </a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a class="nav-link custom-nav-link" id="tab7-link" aria-disabled="true">Pendaratan </a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a class="nav-link custom-nav-link" id="tab8-link" aria-disabled="true">Status </a>
                                                    </li>

                                                    <li class="nav-item">
                                                        <a class="nav-link custom-nav-link" id="tab9-link" aria-disabled="true">Tindakan </a>
                                                    </li>
                                                </ul>

                                            </div>
                                            <div class="card-body">
                                                <div class="tab-content" id="pills-tabContent">
                                                    <!-- -->
                                                    <div class="tab-pane fade p-4 pt-0" id="content-tab1" role="tabpanel" aria-labelledby="tab1-link">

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
                                                                    <td>{{ $userDetail->icno ?? 'TIDAK DIKETAHUI' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>No. Telefon</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ $userDetail->no_phone ?? 'TIDAK DIKETAHUI' }}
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
                                                                    <td>
                                                                        {{ strtoupper(
                                                                            collect([$userDetail->address1 ?? null, $userDetail->address2 ?? null, $userDetail->address3 ?? null])->filter()->implode(', '),
                                                                        ) ?:
                                                                            'TIDAK DIKETAHUI' }}
                                                                    </td>

                                                                </tr>

                                                                <tr>
                                                                    <td>Poskod</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ $userDetail->poskod ?? 'TIDAK DIKETAHUI' }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Daerah</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ strtoupper($userDetail->district_name ?? 'TIDAK DIKETAHUI') }}</td>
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
                                                                    <td class="col-md-4">Alamat Surat-Menyurat</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>
                                                                        {{ strtoupper(
                                                                            collect([$userDetail->secondary_address_1 ?? null, $userDetail->secondary_address_2 ?? null, $userDetail->secondary_address_3 ?? null])->filter()->implode(', '),
                                                                        ) ?:
                                                                            'TIDAK DIKETAHUI' }}
                                                                    </td>

                                                                </tr>

                                                                <tr>
                                                                    <td>Poskod</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ strtoupper($userDetail->secondary_postcode ?? 'TIDAK DIKETAHUI') }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Daerah</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ strtoupper($userDetail->secondary_district_name ?? 'TIDAK DIKETAHUI') }}</td>

                                                                </tr>
                                                                <tr>
                                                                    <td>Negeri</td>
                                                                    <td class="text-center">:</td>
                                                                    <td>{{ strtoupper($userDetail->secondary_state_name ?? 'TIDAK DIKETAHUI') }}</td>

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
                                                                    <td>{{ $useOff ? $fishermanInfoOff->year_become_fisherman ?? 'TIDAK DIKETAHUI' : $fishermanInfo['year_become_fisherman'] ?? 'TIDAK DIKETAHUI' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Tempoh Menjadi Nelayan</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ $useOff
                                                                        ? $fishermanInfoOff->becoming_fisherman_duration ?? 'TIDAK DIKETAHUI'
                                                                        : $fishermanInfo['becoming_fisherman_duration'] ?? 'TIDAK DIKETAHUI' }}
                                                                        TAHUN</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Hari Bekerja Menangkap Ikan Sebulan
                                                                    </td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ $useOff
                                                                        ? $fishermanInfoOff->working_days_fishing_per_month ?? 'TIDAK DIKETAHUI'
                                                                        : $fishermanInfo['working_days_fishing_per_month'] ?? 'TIDAK DIKETAHUI' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Pendapatan Tahunan Dari Menangkap Ikan
                                                                    </td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>RM
                                                                        {{ number_format(
                                                                            $useOff ? $fishermanInfoOff->estimated_income_yearly_fishing ?? 0 : $fishermanInfo['estimated_income_yearly_fishing'] ?? 0,
                                                                            2,
                                                                        ) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Pendapatan Dari Pekerjaan Lain</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>RM
                                                                        {{ number_format($useOff ? $fishermanInfoOff->estimated_income_other_job ?? 0 : $fishermanInfo['estimated_income_other_job'] ?? 0, 2) }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Hari Bekerja Di Pekerjaan Lain</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ $useOff ? $fishermanInfoOff->days_working_other_job_per_month ?? '-' : $fishermanInfo['days_working_other_job_per_month'] ?? '-' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Menerima Pencen</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ ($useOff ? $fishermanInfoOff->receive_pension ?? 0 : $fishermanInfo['receive_pension'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Menerima Bantuan Kewangan</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ ($useOff ? $fishermanInfoOff->receive_financial_aid ?? 0 : $fishermanInfo['receive_financial_aid'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Pencarum KWSP</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ ($useOff ? $fishermanInfoOff->epf_contributor ?? 0 : $fishermanInfo['epf_contributor'] ?? 0) == 1 ? 'YA' : 'TIDAK' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Agensi Memberi Bantuan</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>
                                                                        @php
                                                                            $agencies = $useOff
                                                                                ? optional($aidAgencyOff)->pluck('agency_name')->toArray()
                                                                                : $fishermanInfo['financial_aid_agency'] ?? [];
                                                                            $agencies = is_array($agencies)
                                                                                ? $agencies
                                                                                : json_decode($agencies, true);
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

                                                    <div class="tab-pane fade" id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">

                                                        @php
                                                            $useJettyOff = empty($jettyInfo) || !is_array($jettyInfo);
                                                        @endphp

                                                        <h5 class="fw-bold mb-0">Maklumat Pangkalan / Jeti</h5>
                                                        <small class="text-muted">
                                                            Bahagian ini memaparkan maklumat berkaitan lokasi pangkalan
                                                            pendaratan atau jeti yang digunakan oleh pemohon, termasuk tempat
                                                            penyimpanan vesel.
                                                        </small>
                                                        <hr>

                                                        <table class="table-borderless table">
                                                            <tbody>
                                                                <tr>
                                                                    <td class="col-md-4">Negeri</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ strtoupper($jettyOff->state->name ?? 'TIDAK DIKETAHUI') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Daerah</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ strtoupper($jettyOff->district->name ?? 'TIDAK DIKETAHUI') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Nama Sungai/Tasik</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ strtoupper($jettyOff->river->name ?? 'TIDAK DIKETAHUI') }}</td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="col-md-4">Pangkalan</td>
                                                                    <td class="col-md-1 text-center">:</td>
                                                                    <td>{{ strtoupper($jettyOff->jetty->name ?? 'TIDAK DIKETAHUI') }}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>

                                                        <br>
                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab3" role="tabpanel" aria-labelledby="tab3-link">

                                                        <section class="bg-light rounded border p-4">
                                                            <div class="mb-3">
                                                                <!--  New Equipment -->
                                                                <h5 class="fw-bold mb-0">Peralatan Menangkap Ikan (Baharu)</h5>
                                                                <small class="text-muted">
                                                                    Bahagian ini memaparkan senarai peralatan menangkap ikan yang
                                                                    dimohon oleh pemohon seperti yang dinyatakan dalam resitBayaran
                                                                    semasa.
                                                                </small>
                                                                <hr>
                                                            </div>
                                                            <section>
                                                                <div class="mb-3">
                                                                    <h6 class="fw-bold mb-0">Peralatan Utama</h6>
                                                                    <small class="text-muted">Senarai peralatan utama yang dimohon.</small>

                                                                </div>

                                                                @if ($mainTempt && count($mainTempt))
                                                                    <div class="table-responsive">
                                                                        <table class="table table-light">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th style="width: 5%;">Bil</th> <!-- Set width of 'Bil' column -->
                                                                                    <th style="width: 40%;">Nama Peralatan</th>
                                                                                    <!-- Set width of 'Nama Peralatan' column -->
                                                                                    <th style="width: 20%;">Kuantiti</th>
                                                                                    <!-- Set width of 'Kuantiti' column -->

                                                                                    <th style="width: 15%;">Tindakan</th>
                                                                                    <!-- Set width of 'Tindakan' column -->
                                                                                </tr>
                                                                            </thead>

                                                                            <tbody>
                                                                                @foreach ($mainTempt as $index => $item)
                                                                                    <tr>
                                                                                        <td>{{ $index + 1 }}</td>
                                                                                        <td>{{ $item['name'] ?? '-' }}</td>
                                                                                        <td>{{ $item['quantity'] ?? '-' }}</td>

                                                                                        {{-- <td>{{ \Carbon\Carbon::parse($item['uploaded_at'])->format('d/m/Y H:i') ?? '-' }}</td> --}}
                                                                                        <td>
                                                                                            @if (!empty($item['file_path']))
                                                                                                <a href="{{ route('tukarPeralatan.resitBayaran-04.viewTempEquipment', ['type' => 'UTAMA', 'index' => $index, 'application_id' => $application->id]) }}  "
                                                                                                    onclick="window.open(this.href, '_blank', 'width=800,height=800,noopener,noreferrer'); return false;"
                                                                                                    class="btn btn-primary">
                                                                                                    <i class="fa fa-search"></i>
                                                                                                </a>
                                                                                            @else
                                                                                                -
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @else
                                                                    <p class="text-muted">Tiada peralatan utama dimuat naik.</p>
                                                                @endif
                                                            </section>
                                                            <br>

                                                            <section>
                                                                <div class="mb-3">
                                                                    <h6 class="fw-bold mb-0">Peralatan Tambahan</h6>
                                                                    <small class="text-muted">Senarai peralatan tambahan yang telah dimuat naik (jika
                                                                        ada).</small>

                                                                </div>

                                                                @if (!empty($additionalTempt) && count($additionalTempt))
                                                                    <div class="table-responsive">
                                                                        <table class="table align-middle">
                                                                            <thead class="table-light">
                                                                                <tr>
                                                                                    <th style="width: 5%;">Bil</th> <!-- Set width of 'Bil' column -->
                                                                                    <th style="width: 40%;">Nama Peralatan</th>
                                                                                    <!-- Set width of 'Nama Peralatan' column -->
                                                                                    <th style="width: 20%;">Kuantiti</th>
                                                                                    <!-- Set width of 'Kuantiti' column -->

                                                                                    <th style="width: 15%;">Tindakan</th>
                                                                                    <!-- Set width of 'Tindakan' column -->
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($additionalTempt as $index => $item)
                                                                                    <tr>
                                                                                        <td>{{ $index + 1 }}</td>
                                                                                        <td>{{ $item['name'] ?? '-' }}</td>
                                                                                        <td>{{ $item['quantity'] ?? '-' }}</td>

                                                                                        {{-- <td>{{ \Carbon\Carbon::parse($item['uploaded_at'])->format('d/m/Y H:i') ?? '-' }}</td> --}}
                                                                                        <td>
                                                                                            @if (!empty($item['file_path']))
                                                                                                <a href="{{ route('tukarPeralatan.resitBayaran-04.viewTempEquipment', ['type' => 'TAMBAHAN', 'index' => $index, 'application_id' => $application->id]) }}  "
                                                                                                    onclick="window.open(this.href, '_blank', 'width=800,height=800,noopener,noreferrer'); return false;"
                                                                                                    class="btn btn-primary">
                                                                                                    <i class="fa fa-search"></i>
                                                                                                </a>
                                                                                            @else
                                                                                                -
                                                                                            @endif
                                                                                        </td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                @else
                                                                    <p class="text-muted">Tiada peralatan tambahan dimuat naik.</p>
                                                                @endif
                                                            </section>

                                                        </section>
                                                        <br>

                                                        <section class="rounded border p-4">
                                                            <div class="mb-3">
                                                                <!-- Section 1: Main Equipment -->
                                                                <h5 class="fw-bold mb-0">Peralatan Menangkap Ikan (Semasa)</h5>
                                                                <small class="text-muted">
                                                                    Bahagian ini memaparkan senarai peralatan menangkap ikan semasa yang digunakan oleh
                                                                    pemohon.
                                                                </small>
                                                                <hr>
                                                            </div>

                                                            <div class="mb-3">
                                                                <h6 class="fw-bold mb-0">Peralatan Utama</h6>
                                                                <small class="text-muted">Senarai peralatan utama semasa yang digunakan oleh
                                                                    pemohon.</small>
                                                            </div>
                                                            @if (!empty($mainEquipments) && $mainEquipments->isNotEmpty())
                                                                <div class="table-responsive mb-4">
                                                                    <table class="table-borderless mb-0 table align-middle">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th style="width: 5%;">Bil</th> <!-- Set width of 'Bil' column -->
                                                                                <th style="width: 40%;">Nama Peralatan</th>
                                                                                <!-- Set width of 'Nama Peralatan' column -->
                                                                                <th style="width: 20%;">Kuantiti</th>
                                                                                <!-- Set width of 'Kuantiti' column -->

                                                                                <th style="width: 15%;">Tindakan</th>
                                                                                <!-- Set width of 'Tindakan' column -->
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($mainEquipments as $index => $equipment)
                                                                                <tr>
                                                                                    <td>{{ $index + 1 }}</td>
                                                                                    <td>{{ $equipment->name ?? '-' }}</td>

                                                                                    <td>{{ $equipment->quantity ?? 1 }}</td>
                                                                                    <td>
                                                                                        @if (!empty($equipment->file_path))
                                                                                            <a href="#" class="btn btn-primary"
                                                                                                onclick="window.open('{{ route('tukarPeralatan.resitBayaran-04.viewEquipment', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                                                                <i class="fa fa-search"></i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span class="text-muted">TIADA FAIL</span>
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <p class="text-muted">Tiada peralatan jenis UTAMA digunakan buat masa ini.</p>
                                                            @endif

                                                            <div class="mb-3">
                                                                <!-- Section 2: Additional Equipment -->
                                                                <div class="mb-3">
                                                                    <h6 class="fw-bold mb-0">Peralatan Tambahan</h6>
                                                                    <small class="text-muted">Senarai peralatan tambahan semasa yang digunakan oleh
                                                                        pemohon.</small>

                                                                </div>
                                                            </div>

                                                            @if (!empty($additionalEquipments) && $additionalEquipments->isNotEmpty())
                                                                <div class="table-responsive mb-4">
                                                                    <table class="table-borderless mb-0 table align-middle">
                                                                        <thead class="table-light">
                                                                            <tr>
                                                                                <th style="width: 5%;">Bil</th> <!-- Set width of 'Bil' column -->
                                                                                <th style="width: 40%;">Nama Peralatan</th>
                                                                                <!-- Set width of 'Nama Peralatan' column -->
                                                                                <th style="width: 20%;">Kuantiti</th>
                                                                                <!-- Set width of 'Kuantiti' column -->

                                                                                <th style="width: 15%;">Tindakan</th>
                                                                                <!-- Set width of 'Tindakan' column -->
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @foreach ($additionalEquipments as $index => $equipment)
                                                                                <tr>
                                                                                    <td>{{ $index + 1 }}</td>
                                                                                    <td>{{ $equipment->name ?? '-' }}</td>

                                                                                    <td>{{ $equipment->quantity ?? 1 }}</td>
                                                                                    <td>
                                                                                        @if (!empty($equipment->file_path))
                                                                                            <a href="#" class="btn btn-primary"
                                                                                                onclick="window.open('{{ route('tukarPeralatan.resitBayaran-04.viewEquipment', ['id' => $equipment->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                                                                <i class="fa fa-search"></i>
                                                                                            </a>
                                                                                        @else
                                                                                            <span class="text-muted">TIADA FAIL</span>
                                                                                        @endif
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            @else
                                                                <p class="text-muted">Tiada peralatan jenis TAMBAHAN digunakan buat masa ini.</p>
                                                            @endif
                                                        </section>

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab4" role="tabpanel" aria-labelledby="tab4-link">

                                                        <div class="mb-4">
                                                            <h5 class="fw-bold mb-0">Maklumat Enjin Dan Vesel Semasa</h5>
                                                            <small class="text-muted">
                                                                Bahagian ini memaparkan maklumat berkaitan enjin dan vesel yang
                                                                dimiliki atau digunakan oleh pemohon, seperti dinyatakan dalam
                                                                resitBayaran semasa.
                                                            </small>
                                                            <hr>

                                                            <table class="table-borderless table">
                                                                <tbody>
                                                                    @php
                                                                        $hasVessel = $vessel->own_vessel ?? 0;
                                                                    @endphp

                                                                    {{-- Section 1: Maklumat Vesel --}}
                                                                    <tr class="fw-bold">
                                                                        <th class="table-light" colspan="3">Maklumat Vesel</th>
                                                                    </tr>

                                                                    @if (!$hasVessel)
                                                                        <tr>
                                                                            <td class="col-md-4">Jenis Pengangkutan Digunakan</td>
                                                                            <td class="col-md-1 text-center">:</td>
                                                                            <td>{{ $vessel->transport_type ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                        </tr>
                                                                    @else
                                                                        <tr>
                                                                            <td class="col-md-4">Nombor Pendaftaran Vesel</td>
                                                                            <td class="col-md-1 text-center">:</td>
                                                                            <td>{{ $vessel->registration_number ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                        </tr>
                                                                    @endif

                                                                    @if ($hasVessel)
                                                                        {{-- Section 2: Maklumat Kulit Vesel --}}
                                                                        <tr class="fw-bold">
                                                                            <th class="table-light" colspan="3">Maklumat Kulit Vesel</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Jenis Kulit Vesel</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ strtoupper($hull->hull_type ?? 'MAKLUMAT TIDAK DIKETAHUI') }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Panjang (m)</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ strtoupper($hull->length ?? 'MAKLUMAT TIDAK DIKETAHUI') }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Lebar (m)</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ $hull->width ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Kedalaman (m)</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ $hull->depth ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                        </tr>

                                                                        {{-- Section 3: Maklumat Enjin --}}
                                                                        <tr class="fw-bold">
                                                                            <th class="table-light" colspan="3">Maklumat Enjin</th>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Model Enjin</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ $engine->model ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Kuasa Kuda (KK)</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ $engine->horsepower ?? 'MAKLUMAT TIDAK DIKETAHUI' }}
                                                                            </td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>Jenama Enjin</td>
                                                                            <td class="text-center">:</td>
                                                                            <td>{{ strtoupper($engine->brand ?? 'MAKLUMAT TIDAK DIKETAHUI') }}</td>
                                                                        </tr>
                                                                    @endif
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab5" role="tabpanel" aria-labelledby="tab5-link">
                                                        <h5 class="fw-bold mb-0">Dokumen resitBayaran</h5>
                                                        <small class="text-muted">
                                                            Bahagian ini memaparkan senarai dokumen yang telah dimuat naik sebagai
                                                            sokongan kepada resitBayaran ini.
                                                        </small>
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
                                                                                    <a href="{{ route('tukarPeralatan.resitBayaran-04.viewTempDocument', [
                                                                                        'index' => $index,
                                                                                        'application_id' => $application->id,
                                                                                    ]) }}"
                                                                                        onclick="window.open(this.href, 'documentPopup', 'width=800,height=800,scrollbars=yes,noopener,noreferrer'); return false;"
                                                                                        class="btn btn-primary">
                                                                                        <i class="fa fa-search p-1"></i>
                                                                                    </a>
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

                                                        <h5 class="fw-bold mb-0">Rekod Laporan LPI</h5>
                                                        <small class="text-muted">
                                                            Senarai Laporan Pemeriksaan LPI (Lesen Perikanan Individu) yang telah
                                                            direkodkan bagi vesel ini.
                                                        </small>
                                                        <hr>

                                                        <div class="table-responsive">
                                                            <div class="table-responsive">
                                                                <table class="table-borderless table">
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
                                                                                <td>{{ \Carbon\Carbon::parse($item->inspection_date)->format('d-m-Y') ?? '-' }}
                                                                                </td>
                                                                                <td>{{ \Carbon\Carbon::parse($item->valid_date)->format('d-m-Y') ?? '-' }}
                                                                                </td>
                                                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y
                                                                                                                                            H:i') ?? '-' }}
                                                                                </td>
                                                                                <td>
                                                                                    <button type="button" class="btn btn-primary"
                                                                                        data-bs-toggle="modal"
                                                                                        data-bs-target="#modalInspectionDetail{{ $index }}">
                                                                                        <i class="fa fa-search"></i>
                                                                                    </button>

                                                                                    @foreach ($inspection as $index => $ins)
                                                                                        <div class="modal fade"
                                                                                            id="modalInspectionDetail{{ $index }}"
                                                                                            tabindex="-1"
                                                                                            aria-labelledby="inspectionModalLabel{{ $index }}"
                                                                                            aria-hidden="true">
                                                                                            <div class="modal-dialog modal-xl modal-dialog-scrollable">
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
                                                                                                        <table class="table-borderless table">
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Tarikh
                                                                                                                    Pemeriksaan</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ \Carbon\Carbon::parse($ins->inspection_date)->format('d-m-Y') }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Tarikh Sah
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ \Carbon\Carbon::parse($ins->valid_date)->format('d-m-Y') }}
                                                                                                                </td>
                                                                                                            </tr>

                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Ringkasan
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->inspection_summary ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </table>

                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Maklumat Vesel</h5>
                                                                                                        <table class="table-borderless table">
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Keadaan Vesel</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->vessel_condition ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Status Vesel</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->vessel_origin ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Jenis
                                                                                                                    Kulit</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->hull_type ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">No. Pendaftaran
                                                                                                                    Ditebuk?
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->drilled ? 'YA' : 'TIDAK' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">No. Pendaftaran
                                                                                                                    Dicat Terang?</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->brightly_painted ? 'YA' : 'TIDAK' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Ulasan Pegawai</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->vessel_registration_remarks ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </table>

                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Dimensi Vesel</h5>
                                                                                                        <table class="table-borderless table">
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
                                                                                                        <table class="table-borderless table">
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Model</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->engine_model ?? '-' }}</td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Jenama</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->engine_brand ?? '-' }}</td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Kuasa Kuda
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->horsepower ?? '-' }}</td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">No. Enjin
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->engine_number ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </table>

                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Maklumat Jaket
                                                                                                            Keselamatan</h5>
                                                                                                        <table class="table-borderless table">
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Status</td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->safety_jacket_status ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Kuantiti
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->safety_jacket_quantity ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                            <tr>
                                                                                                                <td class="col-md-4">Keadaan
                                                                                                                </td>
                                                                                                                <td class="col-md-2">:</td>
                                                                                                                <td>{{ $ins->safety_jacket_condition ?? '-' }}
                                                                                                                </td>
                                                                                                            </tr>
                                                                                                        </table>

                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Peralatan Diperiksa</h5>

                                                                                                        <table class="table-borderless table">
                                                                                                            <thead class="table-light">
                                                                                                                <tr>
                                                                                                                    <th style="width: 5%">Bil</th>
                                                                                                                    <th>Nama Peralatan</th>
                                                                                                                    <th>Jenis</th>
                                                                                                                    <th>Kuantiti</th>

                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                @php
                                                                                                                    $equipmentList =
                                                                                                                        $item->inspection_equipments ??
                                                                                                                        collect();
                                                                                                                @endphp

                                                                                                                @forelse ($equipmentList as $eqIndex => $equipment)
                                                                                                                    <tr>
                                                                                                                        <td>{{ $eqIndex + 1 }}</td>
                                                                                                                        <td>{{ e($equipment->name ?? '-') }}
                                                                                                                        </td>
                                                                                                                        <td>{{ e($equipment->type ?? '-') }}
                                                                                                                        </td>
                                                                                                                        <td>{{ $equipment->quantity ?? '-' }}
                                                                                                                        </td>

                                                                                                                    </tr>
                                                                                                                @empty
                                                                                                                    <tr>
                                                                                                                        <td colspan="5"
                                                                                                                            class="text-muted text-center">
                                                                                                                            Tiada peralatan direkodkan.
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                @endforelse
                                                                                                            </tbody>
                                                                                                        </table>
                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Peralatan Dijumpai</h5>

                                                                                                        <table class="table-borderless table">
                                                                                                            <thead class="table-light">
                                                                                                                <tr>
                                                                                                                    <th style="width: 5%">Bil</th>
                                                                                                                    <th>Nama Barang</th>
                                                                                                                    <th>Kuantiti</th>

                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                @php
                                                                                                                    $foundItems =
                                                                                                                        $item->foundItem ?? collect();
                                                                                                                @endphp

                                                                                                                @forelse ($foundItems as $fiIndex => $found)
                                                                                                                    <tr>
                                                                                                                        <td>{{ $fiIndex + 1 }}</td>
                                                                                                                        <td>{{ e($found->item ?? '-') }}
                                                                                                                        </td>
                                                                                                                        <td>{{ $found->quantity ?? '-' }}
                                                                                                                        </td>

                                                                                                                    </tr>
                                                                                                                @empty
                                                                                                                    <tr>
                                                                                                                        <td colspan="4"
                                                                                                                            class="text-muted text-center">
                                                                                                                            Tiada barang dijumpai
                                                                                                                            direkodkan.</td>
                                                                                                                    </tr>
                                                                                                                @endforelse
                                                                                                            </tbody>
                                                                                                        </table>

                                                                                                        <hr>
                                                                                                        <h5 class="fw-bold">Lampiran Gambar</h5>
                                                                                                        <div class="row g-3">
                                                                                                            @foreach ([
            'attendance_form_path' => 'Borang
                                                                                    Kehadiran',
            'vessel_image_path' => 'Vesel',
            'inspector_owner_image_path' => 'Pemeriksa & Pemilik',
            'overall_image_path' => 'Gambar
                                                                                    Menyeluruh',
            'safety_jacket_image_path' => 'Jaket
                                                                                    Keselamatan',
            'engine_image_path' => 'Enjin',
            'engine_number_image_path' => 'No
                                                                                    Enjin',
        ] as $field => $label)
                                                                                                                @if (!empty($ins->$field))
                                                                                                                    <div class="col-12">
                                                                                                                        <label
                                                                                                                            class="form-label d-block fw-bold">{{ $label }}</label>

                                                                                                                        <div
                                                                                                                            class="bg-light border p-2 text-center">
                                                                                                                            <img src="{{ route('tukarPeralatan.resitBayaran-04.viewInspection', ['id' => $ins->id, 'field' => $field]) }}"
                                                                                                                                alt="{{ $label }}"
                                                                                                                                class="img-fluid"
                                                                                                                                style="max-height: 500px; object-fit: contain; display: block; margin: auto;">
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
                                                                                <td colspan="5" class="text-muted text-center">Tiada rekod
                                                                                    pemeriksaan tersedia.</td>
                                                                            </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab6" role="tabpanel" aria-labelledby="tab6-link">
                                                        <div class="w-100 d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h5 class="fw-bold mb-0">Rekod Kesalahan</h5>
                                                                <small class="text-muted">
                                                                    Senarai kesalahan yang telah direkodkan melibatkan pengguna ini
                                                                    berdasarkan rekod terdahulu.
                                                                </small>
                                                            </div>

                                                            <div>

                                                                <!-- Trigger modal button -->
                                                                {{-- <button type="button" class="btn btn-primary"
                                                        data-bs-toggle="modal" data-bs-target="#rekodKesalahanModal">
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
                                                        action="{{ route('tukarPeralatan.resitBayaran-04.createFaultRecord', ['application_id' => $application->id]) }}"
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
                                                                <input type="text" name="case_number" id="case_number"
                                                                    class="form-control">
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
                                                                    <option value="Mengganggu habitat semula jadi ikan">
                                                                        Mengganggu habitat semula jadi ikan</option>
                                                                    <option value="Tidak melaporkan hasil tangkapan">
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
                                                                <label for="method_section" class="form-label">Seksyen
                                                                    Kaedah</label>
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
                                                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div> --}}

                                                        <div class="table-responsive mt-3">
                                                            <table class="table-borderless table">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th style="width: 5%">Bil</th>
                                                                        <th style="width: 15%;">No. Kes</th>
                                                                        <th style="width: 15%;">Jenis Kesalahan</th>
                                                                        <th style="width: 10%;">Tarikh Kesalahan</th>
                                                                        <th style="width: 10%;">Kaedah</th>
                                                                        <th style="width: 15%;">Seksyen Kaedah</th>
                                                                        <th style="width: 20%;">Perintah Mahkamah</th>
                                                                        <th style="width: 10%;">Dokumen</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($faultRecord as $index => $rekod)
                                                                        <tr>
                                                                            <td>{{ $index + 1 }}</td>
                                                                            <td>{{ $rekod->case_number ?? '-' }}</td>
                                                                            <td>{{ strtoupper($rekod->fault_type ?? '-') }}</td>
                                                                            <td>
                                                                                {{ $rekod->fault_date ? \Carbon\Carbon::parse($rekod->fault_date)->format('d/m/Y') : '-' }}
                                                                            </td>
                                                                            <td>{{ $rekod->method ?? '-' }}</td>
                                                                            <td>{{ strtoupper($rekod->method_section ?? '-') }}</td>
                                                                            <td>{{ strtoupper($rekod->decision ?? '-') }}</td>
                                                                            <td>
                                                                                @if (!empty($rekod->document_path))
                                                                                    <a href="#" class="btn btn-primary"
                                                                                        onclick="window.open('{{ route('tukarPeralatan.resitBayaran-04.viewFaultRecord', ['id' => $rekod->id]) }}', 'popupWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                                                        <i class="fa fa-search p-1"></i>
                                                                                    </a>
                                                                                @else
                                                                                    <span class="text-muted">TIADA FAIL</span>
                                                                                @endif
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td class="text-center" colspan="8">TIADA REKOD KESALAHAN DIREKODKAN.
                                                                            </td>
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

                                                    <div class="tab-pane fade" id="content-tab8" role="tabpanel" aria-labelledby="tab8-link">
  <h5>Status Permohonan</h5>
  <small class="text-muted">
    Status semasa permohonan , termasuk tarikh penghantaran, semakan, dan kelulusan.
  </small>

  <hr>
  <div class="row">
    <div class="col-md-12">
      <div class="timeline">
        @if ($applicationLogs->isEmpty())
          <div class="text-muted text-center">
            <p class="mt-4">Tiada Rekod</p>
          </div>
        @else
          @php $prevDate = null; @endphp

          @foreach ($applicationLogs as $log)
            {{-- Group by date --}}
            @if ($log->created_at->format('d/m/Y') !== $prevDate)
              @php $prevDate = $log->created_at->format('d/m/Y'); @endphp
              <div class="time-label">
                <span class="bg-white">{{ $prevDate }}</span>
              </div>
            @endif

            @php
              // Unique key for this row group (for toggling details rows)
              $rowKey = 'details_' . ($log->id ?? $loop->iteration);

              // Build badges for STATUS (hide row if none)
              $badgeMap = [
                'review_flag'       => ['LENGKAP', 'TIDAK LENGKAP'],
                'support_flag'      => ['DISOKONG', 'TIDAK DISOKONG'],
                'decision_flag'     => ['LULUS', 'TIDAK LULUS'],
                'confirmation_flag' => ['DISAHKAN', 'TIDAK DISAHKAN'],
              ];

              $statusBadges = collect($badgeMap)->map(function($labels, $flag) use ($log) {
                if (!isset($log->$flag) || is_null($log->$flag)) return null;
                $ok = (bool) $log->$flag;
                return '<span class="badge '.($ok ? 'bg-success' : 'bg-danger').'">'
                        .($ok ? $labels[0] : $labels[1]).'</span>';
              })->filter()->values();

              $hasRemarks = !empty($log->remarks);
            @endphp

            <div>
              <div class="timeline-item">
                <table class="table mb-0 w-100" style="border:1px solid #dee2e6;">
                  <thead>
                    <tr>
                      <th colspan="3">
                        <div class="d-flex justify-content-between align-items-center">
                          <span>{{ $log->applicationStatus->name_ms ?? 'Tidak Diketahui' }}</span>

                          <div class="d-flex align-items-center gap-3">
                            {{-- Toggle details (Pelaku & Peranan) --}}
                            <button type="button"
                                    class="btn btn-link p-0"
                                    onclick="toggleDetailsRows('{{ $rowKey }}', this)"
                                    aria-controls="{{ $rowKey }}"
                                    aria-expanded="false"
                                    title="Tunjuk/Sembunyi butiran">
                              <i class="fas fa-angle-down"></i>
                            </button>

                            <span class="text-muted">
                              <i class="fas fa-clock"></i>
                              {{ $log->created_at->format('h:i:s A') }}
                            </span>
                          </div>
                        </div>
                      </th>
                    </tr>
                  </thead>

                  <tbody>
                    {{-- STATUS (only if badges exist) --}}
                    @if ($statusBadges->isNotEmpty())
                      <tr>
                        <td style="width: 150px;" class="fw-bold text-uppercase">STATUS</td>
                        <td style="width: 30px;">:</td>
                        <td>{!! $statusBadges->implode(' <span>/</span> ') !!}</td>
                      </tr>
                    @endif

                    {{-- ULASAN (only if remarks not empty) --}}
                    @if ($hasRemarks)
                      <tr>
                        <td style="width: 150px;" class="fw-bold text-uppercase">ULASAN</td>
                        <td style="width: 30px;">:</td>
                        <td>{{ $log->remarks }}</td>
                      </tr>
                    @endif

                    {{-- PELAKU (hidden by default) --}}
                    <tr class="{{ $rowKey }}" style="display:none;">
                      <td style="width: 150px;" class="fw-bold text-uppercase">PELAKU</td>
                      <td style="width: 30px;">:</td>
                      <td>{{ strtoupper($log->creator->name ?? 'TIDAK DIKETAHUI') }}</td>
                    </tr>

                    {{-- PERANAN (hidden by default) --}}
                    <tr class="{{ $rowKey }}" style="display:none;">
                      <td style="width: 150px;" class="fw-bold text-uppercase">PERANAN</td>
                      <td style="width: 30px;">:</td>
                      <td>
                        @if ($log->creator && $log->creator->userRoles->isNotEmpty())
                          {{ $log->creator->userRoles->pluck('name')->join(', ') }}
                        @else
                          Tidak Diketahui
                        @endif
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          @endforeach
        @endif

        {{-- End Icon --}}
        <div>
          <i class="fas fa-clock bg-gray"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleDetailsRows(groupClass, btn) {
    const rows = document.querySelectorAll('tr.' + groupClass);
    if (!rows.length) return;

    // detect if currently visible (by checking computed style)
    const isVisible = window.getComputedStyle(rows[0]).display !== 'none';

    rows.forEach(r => {
      r.style.display = isVisible ? 'none' : 'table-row';
    });

    // toggle arrow
    const icon = btn.querySelector('i');
    if (icon) {
      icon.classList.toggle('fa-angle-down', isVisible);
      icon.classList.toggle('fa-angle-up', !isVisible);
    }

    btn.setAttribute('aria-expanded', String(!isVisible));
  }
</script>
                                                    <!---->

                                                    <div class="tab-pane fade" id="content-tab9" role="tabpanel" aria-labelledby="tab10-link">

                                                        <form method="POST" id="storeresitBayaran"
                                                            action="{{ route('tukarPeralatan.resitBayaran-04.store', $application->id) }}"
                                                            enctype="multipart/form-data">
                                                            @csrf

                                                            <!-- Header -->
                                                            <div class="card-header mb-3 pl-0">
                                                                <h4 class="fw-bold mb-0">Maklumat Resit Pembayaran</h4>
                                                                <small class="text-muted">Sila isi maklumat resit pembayaran dan
                                                                    muat naik fail jika ada.</small>
                                                            </div>

                                                            <!-- Receipt Fields -->
                                                            <div class="row">
                                                                <div class="col-md-4 mb-3">
                                                                    <label for="receipt_number" class="form-label">No.
                                                                        Rujukan</label>
                                                                    <input type="text" class="form-control" name="receipt_number"
                                                                        id="receipt_number"
                                                                        value="{{ old('receipt_number', $receipt->receipt_number ?? '') }}"
                                                                        placeholder="Contoh: RPT123456" required>
                                                                </div>

                                                                <div class="col-md-4 mb-3">
                                                                    <label for="date" class="form-label">Tarikh
                                                                        Pembayaran</label>
                                                                    <input type="date" class="form-control" name="date" id="date"
                                                                        max="{{ \Carbon\Carbon::today()->format('Y-m-d') }}"
                                                                        value="{{ old('date', isset($receipt->payment_date) ? \Carbon\Carbon::parse($receipt->payment_date)->format('Y-m-d') : '') }}"
                                                                        required>

                                                                </div>

                                                                <div class="col-md-4 mb-3">
                                                                    <label for="total_amount" class="form-label">Jumlah Bayaran
                                                                        (RM)</label>
                                                                    <input type="number" step="0.01" class="form-control" name="total_amount"
                                                                        id="total_amount" value="{{ old('total_amount', $receipt->amount ?? '') }}"
                                                                        required>
                                                                </div>
                                                            </div>

                                                            <!-- File Upload with Preview -->
                                                            <div class="mb-4">
                                                                <label for="receipt_file" class="form-label">Muat Naik Resit</label>
                                                                <div class="d-flex align-items-center gap-2">
                                                                    <!-- File Input -->
                                                                    <div class="custom-file">
                                                                        <input type="file" class="custom-file-input" name="receipt_file"
                                                                            id="receipt_file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                                                        <label class="custom-file-label" for="receipt_file">
                                                                            {{ !empty($receipt->uploaded_file_path) ? basename($receipt->uploaded_file_path) : 'Pilih Fail' }}
                                                                        </label>
                                                                    </div>

                                                                    <!-- View Button as new window -->
                                                                    @if (!empty($receipt->uploaded_file_path))
                                                                        <a href="#" class="btn btn-primary"
                                                                            onclick="window.open('{{ route('tukarPeralatan.resitBayaran-04.viewReceipt', ['receipt_id' => $receipt->id]) }}', 'resitWindow', 'width=800,height=800,scrollbars=yes'); return false;">
                                                                            <i class="fa fa-search"></i>
                                                                        </a>
                                                                    @endif
                                                                </div>

                                                                <small class="form-text text-muted">
                                                                    Format dibenarkan: PDF,JPG, JPEG, PNG, DOC, DOCX. Saiz maksimum: 5MB.
                                                                </small>
                                                            </div>

                                                            <!-- Update file input label on change -->
                                                            <script>
                                                                document.addEventListener('DOMContentLoaded', function() {
                                                                    const input = document.getElementById('receipt_file');
                                                                    const label = input.nextElementSibling;

                                                                    input.addEventListener('change', function() {
                                                                        const fileName = this.files.length > 0 ? this.files[0].name : 'Pilih Fail';
                                                                        label.textContent = fileName;
                                                                    });
                                                                });
                                                            </script>

                                                            <!-- Receipt Items -->
                                                            <div class="card-header mb-3 pl-0">
                                                                <h4 class="fw-bold mb-0">Item Dalam Resit</h4>
                                                                <small class="text-muted">Masukkan butiran item dan harga setiap
                                                                    item</small>
                                                            </div>

                                                            <table class="table" id="receiptItemTable">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Perkara</th>
                                                                        <th>Harga (RM)</th>
                                                                        <th style="width: 5%">Tindakan</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @forelse ($receiptItems as $item)
                                                                        <tr>
                                                                            <td>
                                                                                <input type="text" name="item_name[]" class="form-control"
                                                                                    value="{{ old('item_name[]', $item->item_name) }}"
                                                                                    placeholder="Contoh: Yuran Permit" required>
                                                                            </td>
                                                                            <td>
                                                                                <input type="number" name="price[]" step="0.01"
                                                                                    class="form-control"
                                                                                    value="{{ old('price[]', number_format($item->price, 2, '.', '')) }}"
                                                                                    placeholder="0.00" required>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <button type="button" class="btn btn-danger remove-item-btn">
                                                                                    <i class="fa fa-trash"></i>
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    @empty
                                                                        <tr>
                                                                            <td>
                                                                                <input type="text" name="item_name[]" class="form-control"
                                                                                    placeholder="Contoh: Yuran Permit" required>
                                                                            </td>
                                                                            <td>
                                                                                <input type="number" name="price[]" step="0.01"
                                                                                    class="form-control" placeholder="0.00" required>
                                                                            </td>
                                                                            <td class="text-center">
                                                                                <button type="button" class="btn btn-danger remove-item-btn d-none">
                                                                                    <i class="fa fa-trash"></i>
                                                                                </button>
                                                                            </td>
                                                                        </tr>
                                                                    @endforelse
                                                                </tbody>

                                                            </table>

                                                            <!-- Add Row Button -->
                                                            <div class="mb-4">
                                                                <button type="button" class="btn btn-secondary" id="addItemRowBtn"> <i class="fa fa-plus"></i> Tambah Item </button>


                                                            </div>

                                                            @push('scripts')
                                                                <script>
                                                                    document.getElementById('addItemRowBtn').addEventListener('click', function() {
                                                                        const table = document.querySelector('#receiptItemTable tbody');
                                                                        const row = document.createElement('tr');
                                                                        row.innerHTML = `
                                                            <td><input type="text" name="item_name[]" class="form-control" placeholder="Contoh: Yuran Permit" required></td>
                                                            <td><input type="number" name="price[]" step="0.01" class="form-control" placeholder="0.00" required></td>
                                                            <td class="text-center">
                                                                <button type="button" class="btn btn-danger remove-item-btn">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </td>
                                                        `;
                                                                        table.appendChild(row);
                                                                    });

                                                                    document.querySelector('#receiptItemTable tbody').addEventListener('click', function(e) {
                                                                        if (e.target.closest('.remove-item-btn')) {
                                                                            e.target.closest('tr').remove();
                                                                        }
                                                                    });
                                                                </script>
                                                            @endpush
                                                        </form>

                                                    </div>

                                                </div>

                                                <!-- Hidden Submit Form -->
                                                <form method="POST" id="submitSemakan" onsubmit="sessionStorage.removeItem('hasSaved')"
                                                    action="{{ route('tukarPeralatan.resitBayaran-04.submit', $application->id) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                </form>

                                                <div class="card-footer ml-0 mr-0 pl-0 pr-0">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <!-- Left Side: Langkau (Skip) Button -->
                                                        <div>
                                                            {{-- <button id="skipTabBtn" type="submit" form="submitSemakan"
                                                        class="btn btn-warning" style="width:120px; display:none;">
                                                        Langkau
                                                    </button> --}}
                                                        </div>

                                                        <!-- Right Side: Navigation & Submit Buttons -->
                                                        <div class="d-flex justify-content-end">
                                                            <!-- Back, Save, and Next Buttons -->
                                                            <div class="d-flex gap-3">
                                                                <button id="backTabBtn" type="button" class="btn btn-dark" style="width:120px"><i class="fa fa-arrow-left"></i> Kembali</button>

                                                                <!-- Simpan Button (shown only on last tab) -->
                                                                <button id="saveBtn" type="submit" form="storeresitBayaran" class="btn btn-warning"
                                                                    style="width:120px; display:none;">
                                                                    Simpan
                                                                </button>

                                                                <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i class="fa fa-arrow-right"></i></button>
                                                            </div>

                                                            <!-- Hantar Button -->
                                                            <div class="d-flex">
                                                                <button id="submitBtn" type="submit" form="submitSemakan" class="btn btn-success ml-3" style="width:120px; display:none;"><i class="fa fa-paper-plane"></i> Hantar </button>


                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>
                            </div>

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
    const storageKeys = { last: 'currentTab', unlocked: 'tabsUnlocked' };

    const updateButtonVisibility = () => {
        const submitBtn = document.getElementById('submitBtn');
        const saveBtn   = document.getElementById('saveBtn');
        const backBtn   = document.getElementById('backTabBtn');
        const nextBtn   = document.getElementById('nextTabBtn');

        if (submitBtn) submitBtn.style.display = (currentTab === totalTabs) ? 'inline-block' : 'none';
        if (saveBtn)   saveBtn.style.display   = (currentTab === totalTabs) ? 'inline-block' : 'none';
        if (backBtn)   backBtn.style.display   = (currentTab === 1) ? 'none' : 'inline-block';
        if (nextBtn)   nextBtn.style.display   = (currentTab === totalTabs) ? 'none' : 'inline-block';
    };

    const setActive = (tabNumber) => {
        // deactivate all
        for (let i = 1; i <= totalTabs; i++) {
            document.getElementById(`tab${i}-link`)?.classList.remove("active");
            document.getElementById(`content-tab${i}`)?.classList.remove("show", "active");
        }
        // activate current
        currentTab = tabNumber;
        document.getElementById(`tab${currentTab}-link`)?.classList.add("active");
        document.getElementById(`content-tab${currentTab}`)?.classList.add("show", "active");

        sessionStorage.setItem(storageKeys.last, String(currentTab));
        updateButtonVisibility();

        // unlock headers if reached last tab
        if (currentTab === totalTabs) unlockHeaders();
    };

    const switchTab = (direction) => {
        const newTab = currentTab + direction;
        if (newTab < 1 || newTab > totalTabs) return;
        setActive(newTab);
    };

    const initHeaders = () => {
        const unlocked = sessionStorage.getItem(storageKeys.unlocked) === '1';
        for (let i = 1; i <= totalTabs; i++) {
            const link = document.getElementById(`tab${i}-link`);
            if (!link) continue;

            // ensure safe attributes
            link.setAttribute('href', `#content-tab${i}`);
            link.setAttribute('role', 'tab');
            link.setAttribute('data-bs-toggle', 'tab');
            link.onclick = null;

            link.addEventListener('click', (e) => {
                e.preventDefault();
                if (sessionStorage.getItem(storageKeys.unlocked) === '1') {
                    setActive(i);
                }
            });

            // visual lock state
            if (!unlocked) {
                link.setAttribute('aria-disabled', 'true');
                link.style.pointerEvents = 'none';
                link.style.cursor = 'not-allowed';
                link.style.opacity = '0.65';
            } else {
                link.removeAttribute('aria-disabled');
                link.style.pointerEvents = 'auto';
                link.style.cursor = '';
                link.style.opacity = '';
            }
        }
    };

    const unlockHeaders = () => {
        if (sessionStorage.getItem(storageKeys.unlocked) === '1') return;
        sessionStorage.setItem(storageKeys.unlocked, '1');
        initHeaders();
    };

    document.addEventListener("DOMContentLoaded", () => {
        initHeaders();

        // Restore last tab if exists
        const savedTab = parseInt(sessionStorage.getItem(storageKeys.last));
        if (!isNaN(savedTab) && savedTab >= 1 && savedTab <= totalTabs) {
            setActive(savedTab);
        } else {
            setActive(1);
        }

        document.getElementById("nextTabBtn")?.addEventListener("click", () => switchTab(1));
        document.getElementById("backTabBtn")?.addEventListener("click", () => switchTab(-1));

        // Clear memory on form submit
        document.getElementById("submitSemakan")?.addEventListener("submit", () => {
            sessionStorage.removeItem(storageKeys.last);
            sessionStorage.removeItem(storageKeys.unlocked);
        });
    });
</script>


                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            @endpush
