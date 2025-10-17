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
                                        href="http://127.0.0.1:8000/tukarEnjin/keputusan-05">{{ \Illuminate\Support\Str::ucfirst(strtolower($applicationType->name)) }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $moduleName->name }}</a></li>
                                {{-- <li class="breadcrumb-item active" aria-current="page">Permohonan</a></li> --}}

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

                                    <div class="" style="border-radius: 20px">

                                        @include('partials.applicant_overview', [
                                            'userDetail' => $userDetail,
                                            'jetty' => $jetty,
                                            'vessel' => $vessel,
                                            'application' => $application,
                                        ])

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

                                                        @include('partials.personal_information', [
                                                            'userDetail' => $userDetail,
                                                            'fishermanInfo' => $fishermanInfo ?? null,
                                                            'fishermanInfoOff' => $fishermanInfoOff ?? null,
                                                            'aidAgencyOff' => $aidAgencyOff ?? null,
                                                        ])

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab2" role="tabpanel" aria-labelledby="tab2-link">

                                                        @include('partials.jetty_information', [
                                                            'jettyOff' => $jettyOff ?? null,
                                                        ])

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab3" role="tabpanel" aria-labelledby="tab3-link">

                                                        @include('partials.current_equipment', [
                                                            'latestEquipmentGroup' => $latestEquipmentGroup,
                                                            'equipmentRoute' => 'tukarEnjin.keputusan-05.viewEquipment',
                                                        ])

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab4" role="tabpanel" aria-labelledby="tab4-link">

                                                        <!-- ====================== Section: Maklumat Enjin Baharu ====================== -->
                                                        <section class="bg-light mb-3 rounded border p-4">
                                                            <div class="mb-3">
                                                                <h5>Maklumat Enjin (Baharu)</h5>
                                                                <small>Bahagian ini memaparkan maklumat enjin baharu yang ingin dikemaskini.</small>
                                                                <hr>
                                                            </div>

                                                            <table class="table-borderless table-light table">
                                                                <tbody>
                                                                    <tr>
                                                                        <td class="col-md-4">Jenama Enjin</td>
                                                                        <td class="col-md-1 text-center">:</td>
                                                                        <td>{{ strtoupper($vesselTemp['new_brand'] ?? 'MAKLUMAT TIDAK DIKETAHUI') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Model Enjin</td>
                                                                        <td class="text-center">:</td>
                                                                        <td>{{ strtoupper($vesselTemp['new_model'] ?? 'MAKLUMAT TIDAK DIKETAHUI') }}</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Kuasa Kuda (KK)</td>
                                                                        <td class="text-center">:</td>
                                                                        <td>{{ $vesselTemp['new_horsepower'] ?? 'MAKLUMAT TIDAK DIKETAHUI' }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </section>
                                                        <br>

                                                        @include('partials.engine_vessel_current', [
                                                            'vessel' => $vessel,
                                                            'hull' => $hull ?? null,
                                                            'engine' => $engine ?? null,
                                                        ])
                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab5" role="tabpanel" aria-labelledby="tab5-link">
                                                        @include('partials.documents_list', [
                                                            'documents' => $documents,
                                                            'docRoute' => 'tukarEnjin.keputusan-05.viewTempDocument',
                                                            'routeExtra' => ['application_id' => $application->id],
                                                        ])
                                                        <br>

                                                        <h5>Rekod Laporan LPI</h5> <small class="text-muted"> Senarai Laporan Pemeriksaan LPI (Lesen
                                                            Perikanan Individu) yang telah direkodkan bagi vesel ini. </small>
                                                        <hr>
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
                                                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i') ?? '-' }}
                                                                            </td>
                                                                            <td> <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                                                    data-bs-target="#modalInspectionDetail{{ $index }}"> <i
                                                                                        class="fa fa-search"></i> </button>
                                                                                @foreach ($inspection as $index => $ins)
                                                                                    <div class="modal fade"
                                                                                        id="modalInspectionDetail{{ $index }}" tabindex="-1"
                                                                                        aria-labelledby="inspectionModalLabel{{ $index }}"
                                                                                        aria-hidden="true">
                                                                                        <div class="modal-dialog modal-xl modal-dialog-scrollable">
                                                                                            <div class="modal-content">
                                                                                                <div class="modal-header">
                                                                                                    <h5 class="modal-title">Butiran Pemeriksaan
                                                                                                        #{{ $loop->iteration }} </h5> <button
                                                                                                        type="button" class="btn-close"
                                                                                                        data-bs-dismiss="modal"
                                                                                                        aria-label="Tutup"></button>
                                                                                                </div>
                                                                                                <div class="modal-body">
                                                                                                    <h5 class="fw-bold">Maklumat Umum</h5>
                                                                                                    <table class="table-borderless table">
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Tarikh Pemeriksaan</td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($ins->inspection_date)->format('d-m-Y') }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Tarikh Sah </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ \Carbon\Carbon::parse($ins->valid_date)->format('d-m-Y') }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Ringkasan </td>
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
                                                                                                            <td>{{ $ins->vessel_condition ?? '-' }} </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Status Vesel</td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->vessel_origin ?? '-' }} </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Jenis Kulit</td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->hull_type ?? '-' }} </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">No. Pendaftaran Ditebuk?
                                                                                                            </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->drilled ? 'YA' : 'TIDAK' }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">No. Pendaftaran Dicat
                                                                                                                Terang?</td>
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
                                                                                                            <td class="col-md-4">Panjang </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->length }} m</td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Lebar</td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->width }} m</td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Kedalaman </td>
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
                                                                                                            <td class="col-md-4">Kuasa Kuda </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->horsepower ?? '-' }}</td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">No. Enjin </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->engine_number ?? '-' }} </td>
                                                                                                        </tr>
                                                                                                    </table>
                                                                                                    <hr>
                                                                                                    <h5 class="fw-bold">Maklumat Jaket Keselamatan</h5>
                                                                                                    <table class="table-borderless table">
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Status</td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->safety_jacket_status ?? '-' }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Kuantiti </td>
                                                                                                            <td class="col-md-2">:</td>
                                                                                                            <td>{{ $ins->safety_jacket_quantity ?? '-' }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                        <tr>
                                                                                                            <td class="col-md-4">Keadaan </td>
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
                                                                                                        <tbody> @php $equipmentList = $item->inspection_equipments ?? collect(); @endphp @forelse ($equipmentList as $eqIndex => $equipment)
                                                                                                                <tr>
                                                                                                                    <td>{{ $eqIndex + 1 }}</td>
                                                                                                                    <td>{{ e($equipment->name ?? '-') }}
                                                                                                                    </td>
                                                                                                                    <td>{{ e($equipment->type ?? '-') }}
                                                                                                                    </td>
                                                                                                                    <td>{{ $equipment->quantity ?? '-' }}
                                                                                                                    </td>
                                                                                                            </tr> @empty <tr>
                                                                                                                    <td colspan="5"
                                                                                                                        class="text-muted text-center">
                                                                                                                        Tiada peralatan direkodkan.</td>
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
                                                                                                        <tbody> @php $foundItems = $item->foundItem ?? collect(); @endphp @forelse ($foundItems as $fiIndex => $found)
                                                                                                                <tr>
                                                                                                                    <td>{{ $fiIndex + 1 }}</td>
                                                                                                                    <td>{{ e($found->item ?? '-') }}</td>
                                                                                                                    <td>{{ $found->quantity ?? '-' }}
                                                                                                                    </td>
                                                                                                            </tr> @empty <tr>
                                                                                                                    <td colspan="4"
                                                                                                                        class="text-muted text-center">
                                                                                                                        Tiada barang dijumpai direkodkan.
                                                                                                                    </td>
                                                                                                                </tr>
                                                                                                            @endforelse
                                                                                                        </tbody>
                                                                                                    </table>
                                                                                                    <hr>
                                                                                                    <h5 class="fw-bold">Lampiran Gambar</h5>
                                                                                                    <div class="row g-3">
                                                                                                        @foreach (['attendance_form_path' => 'Borang Kehadiran', 'vessel_image_path' => 'Vesel', 'inspector_owner_image_path' => 'Pemeriksa & Pemilik', 'overall_image_path' => 'Gambar Menyeluruh', 'safety_jacket_image_path' => 'Jaket Keselamatan', 'engine_image_path' => 'Enjin', 'engine_number_image_path' => 'No Enjin'] as $field => $label)
                                                                                                            @if (!empty($ins->$field))
                                                                                                                <div class="col-12"> <label
                                                                                                                        class="form-label d-block fw-bold">{{ $label }}</label>
                                                                                                                    <div
                                                                                                                        class="bg-light border p-2 text-center">
                                                                                                                        <img src="{{ route('tukarEnjin.keputusan-05.viewInspection', ['id' => $ins->id, 'field' => $field]) }}"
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
                                                                    </tr> @empty <tr>
                                                                            <td colspan="5" class="text-muted text-center">Tiada rekod pemeriksaan
                                                                                tersedia.</td>
                                                                        </tr>
                                                                    @endforelse
                                                                </tbody>
                                                            </table>
                                                        </div>

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab6" role="tabpanel" aria-labelledby="tab6-link">

                                                        @include('partials.fault_records_table', [
                                                            'faultRecord' => $faultRecord,
                                                            'viewRoute' => 'tukarEnjin.keputusan-05.viewFaultRecord',
                                                        ])

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab7" role="tabpanel" aria-labelledby="tab7-link">

                                                        <h5>Maklumat Pendaratan</h5>
                                                        <small class="text-muted">
                                                            Bahagian ini memaparkan maklumat berkaitan hasil tangkapan serta
                                                            lokasi dan kuantiti pendaratan ikan yang telah direkodkan.
                                                        </small>
                                                        <hr>

                                                        @include('partials.landing_search', [
                                                            'userId' => $application->user_id,
                                                            'landings' => $landings,
                                                        ])

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab8" role="tabpanel" aria-labelledby="tab8-link">
                                                        <h5>Status Permohonan</h5>
                                                        <small class="text-muted">
                                                            Status semasa permohonan , termasuk tarikh penghantaran, semakan, dan kelulusan.
                                                        </small>

                                                        <hr>
                                                        @if ($applicationLogs->isEmpty())
                                                            <p class="text-muted text-center">Tiada Rekod</p>
                                                        @else
                                                            @foreach ($applicationLogs as $log)
                                                                @include('partials.application_log_box', ['log' => $log])
                                                            @endforeach
                                                        @endif

                                                    </div>

                                                    <div class="tab-pane fade" id="content-tab9" role="tabpanel" aria-labelledby="tab10-link">
                                                        <form method="POST" id="submitSemakan"
                                                            action="{{ route('tukarEnjin.keputusan-05.store', $application->id) }}">
                                                            @csrf

                                                            <div class="mb-3">
                                                                <h5>Tindakan</h5>
                                                                <small class="text-muted">
                                                                    Bahagian ini membolehkan pegawai membuat semakan ke atas borang dengan menandakan
                                                                    status sama ada lengkap atau tidak lengkap, memberi keputusan lulus atau tidak lulus,
                                                                    serta menambah ulasan bagi tindakan lanjut.
                                                                </small>
                                                                <hr>
                                                            </div>

                                                            <!-- Semakan -->
                                                            <div class="mb-3">
                                                                <label>Semakan <span class="text-danger">*</span></label><br>
                                                                <small class="text-muted">Sila pilih status semakan borang ini</small>
                                                            </div>
                                                            <div class="d-flex mb-4 gap-4">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="review_flag" id="lengkap"
                                                                        value="1" required>
                                                                    <label class="form-check-label" for="lengkap">Lengkap</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="review_flag"
                                                                        id="tidak_lengkap" value="0">
                                                                    <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                                                                </div>
                                                            </div>

                                                            <!-- Jenis Tidak Lengkap -->
                                                            <div id="jenisTidakLengkapSection" style="display: none;">
                                                                <div class="mb-3">
                                                                    <label>Jenis Tidak Lengkap <span class="text-danger">*</span></label><br>
                                                                    <small class="text-muted">Sila pilih jenis tidak lengkap.</small>
                                                                </div>
                                                                <div class="d-flex mb-4 gap-4">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="incomplete"
                                                                            id="incomplete_document" value="document">
                                                                        <label class="form-check-label" for="incomplete_document">Dokumen</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="incomplete"
                                                                            id="incomplete_lpi" value="lpi">
                                                                        <label class="form-check-label" for="incomplete_lpi">Laporan LPI</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Keputusan -->
                                                            <div id="keputusanSection" style="display: none;">
                                                                <div class="mb-3">
                                                                    <label>Keputusan <span class="text-danger">*</span></label><br>
                                                                    <small class="text-muted">Sila nyatakan keputusan terhadap permohonan ini</small>
                                                                </div>
                                                                <div class="d-flex mb-4 gap-4">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="decision_flag"
                                                                            id="lulus" value="1">
                                                                        <label class="form-check-label" for="lulus">Lulus</label>
                                                                    </div>
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="radio" name="decision_flag"
                                                                            id="tidak_lulus" value="0">
                                                                        <label class="form-check-label" for="tidak_lulus">Tidak Lulus</label>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Ulasan -->
                                                            <div class="mb-3">
                                                                <label>Ulasan <span class="text-danger">*</span></label><br>
                                                                <small class="text-muted">Sila berikan ulasan terhadap semakan dan keputusan ini</small>
                                                            </div>
                                                            <textarea name="remarks" class="form-control mb-4" rows="4" placeholder="Masukkan ulasan..." required></textarea>

                                                        </form>
                                                    </div>

                                                    @push('scripts')
                                                        <script>
                                                            $(document).ready(function() {
                                                                function toggleSections() {
                                                                    const reviewFlag = $('input[name="review_flag"]:checked').val();

                                                                    if (reviewFlag === '1') {
                                                                        $('#keputusanSection').slideDown();
                                                                        $('#jenisTidakLengkapSection').slideUp();
                                                                        $('input[name="incomplete"]').prop('required', false).prop('checked', false);
                                                                        $('input[name="decision_flag"]').prop('required', true);
                                                                    } else if (reviewFlag === '0') {
                                                                        $('#jenisTidakLengkapSection').slideDown();
                                                                        $('#keputusanSection').slideUp();
                                                                        $('input[name="incomplete"]').prop('required', true);
                                                                        $('input[name="decision_flag"]').prop('required', false).prop('checked', false);
                                                                    } else {
                                                                        $('#jenisTidakLengkapSection').slideUp();
                                                                        $('#keputusanSection').slideUp();
                                                                        $('input[name="incomplete"], input[name="decision_flag"]').prop('required', false);
                                                                    }
                                                                }
                                                                $('input[name="review_flag"]').on('change', toggleSections);
                                                                toggleSections();
                                                            });
                                                        </script>
                                                    @endpush

                                                </div>
                                            </div>

                                            <div class="card-footer">

                                                <div class="d-flex justify-content-end gap-3">
                                                    <!-- Back and Next Buttons -->
                                                    <div class="d-flex gap-3">
                                                        <button id="backTabBtn" type="button" class="btn btn-dark" style="width: 120px;"><i
                                                                class="fa fa-arrow-left"></i> Kembali</button>
                                                        <button id="nextTabBtn" type="button" class="btn btn-light" style="width:130px">Seterusnya <i
                                                                class="fa fa-arrow-right"></i></button>
                                                    </div>

                                                    <!-- Submit Buttons -->
                                                    <div class="d-flex gap-3">

                                                        <!-- Hantar Button -->
                                                        <button id="submitBtn" type="submit" form="submitSemakan" class="btn btn-success"
                                                            style="width:120px; display:none;"><i class="fa fa-paper-plane"></i> Hantar </button>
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

                const NAV_SCOPE = '#pills-tab .nav-link';
                const LOCK_CLASS = 'tabs-locked'; // visual cue

                function getLink(n) {
                    return document.getElementById(`tab${n}-link`);
                }

                function getPane(n) {
                    return document.getElementById(`content-tab${n}`);
                }

                function setActive(n) {
                    // deactivate all
                    document.querySelectorAll(NAV_SCOPE).forEach(el => el.classList.remove('active'));
                    document.querySelectorAll('.tab-pane').forEach(el => el.classList.remove('show', 'active'));

                    // activate n
                    const link = getLink(n);
                    const pane = getPane(n);
                    if (link && pane) {
                        link.classList.add('active');
                        pane.classList.add('show', 'active');
                        currentTab = n;
                        sessionStorage.setItem('lastTab', String(n));
                        toggleButtons();
                    }
                }

                function toggleButtons() {
                    const backBtn = document.getElementById('backTabBtn');
                    const nextBtn = document.getElementById('nextTabBtn');
                    const submitBtn = document.getElementById('submitBtn');

                    if (backBtn) backBtn.style.display = currentTab === 1 ? 'none' : 'inline-block';
                    if (nextBtn) nextBtn.style.display = currentTab === totalTabs ? 'none' : 'inline-block';
                    if (submitBtn) submitBtn.style.display = currentTab === totalTabs ? 'inline-block' : 'none';
                }

                function switchTab(dir) {
                    const n = currentTab + dir;
                    if (n < 1 || n > totalTabs) return;
                    setActive(n);
                    if (n === totalTabs) unlockHeaders(); // unlock once reached last tab
                }

                function initHeaders() {
                    const links = Array.from(document.querySelectorAll(NAV_SCOPE));

                    // ensure all have href + data-bs-toggle and a click handler
                    links.forEach((link, idx) => {
                        const n = idx + 1;
                        link.setAttribute('href', `#content-tab${n}`);
                        link.setAttribute('role', 'tab');
                        link.setAttribute('data-bs-toggle', 'tab');

                        // Remove any previous handler to avoid duplicates (in SPA reloads)
                        link.onclick = null;

                        link.addEventListener('click', (e) => {
                            const unlocked = sessionStorage.getItem('tabsUnlocked') === '1';
                            if (!unlocked) {
                                // If not unlocked yet, block manual jumps
                                e.preventDefault();
                                return false;
                            }
                            // If unlocked, allow manual navigation via our state
                            e.preventDefault();
                            setActive(n);
                        });
                    });

                    // Visual lock state
                    updateLockVisual();
                }

                function unlockHeaders() {
                    if (sessionStorage.getItem('tabsUnlocked') === '1') return;
                    sessionStorage.setItem('tabsUnlocked', '1');
                    updateLockVisual();
                }

                function updateLockVisual() {
                    const unlocked = sessionStorage.getItem('tabsUnlocked') === '1';
                    const links = document.querySelectorAll(NAV_SCOPE);
                    links.forEach(link => {
                        if (unlocked) {
                            link.classList.remove(LOCK_CLASS);
                            link.removeAttribute('aria-disabled');
                            link.style.pointerEvents = 'auto';
                            link.style.cursor = '';
                            link.style.opacity = '';
                        } else {
                            link.classList.add(LOCK_CLASS);
                            link.setAttribute('aria-disabled', 'true');
                            link.style.pointerEvents = 'none';
                            link.style.cursor = 'not-allowed';
                            link.style.opacity = '0.65';
                        }
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    initHeaders();

                    // restore last visited tab
                    const last = parseInt(sessionStorage.getItem('lastTab'), 10);
                    if (!isNaN(last) && last >= 1 && last <= totalTabs) {
                        setActive(last);
                    } else {
                        setActive(1);
                    }

                    // if previously unlocked, keep them usable after refresh
                    if (sessionStorage.getItem('tabsUnlocked') === '1') {
                        updateLockVisual();
                    }

                    const nextBtn = document.getElementById('nextTabBtn');
                    const backBtn = document.getElementById('backTabBtn');
                    if (nextBtn) nextBtn.onclick = () => switchTab(1);
                    if (backBtn) backBtn.onclick = () => switchTab(-1);

                    // Clear memory on submit if needed
                    const form = document.getElementById('submitSemakan');
                    if (form) {
                        form.addEventListener('submit', () => {
                            sessionStorage.removeItem('lastTab');
                            sessionStorage.removeItem('tabsUnlocked');
                        });
                    }
                });
            </script>

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        @endpush
