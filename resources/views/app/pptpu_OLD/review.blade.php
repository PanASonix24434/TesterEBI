@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        ul.timeline {
            list-style-type: none;
            position: relative;
        }
        ul.timeline:before {
            content: ' ';
            background: #d4d9df;
            display: inline-block;
            position: absolute;
            left: 29px;
            width: 2px;
            height: 100%;
            z-index: 400;
        }
        ul.timeline > li {
            margin: 20px 0;
            padding-left: 50px;
        }
        ul.timeline > li:before {
            content: ' ';
            background: white;
            display: inline-block;
            position: absolute;
            border-radius: 50%;
            border: 3px solid #22c0e8;
            left: 20px;
            width: 20px;
            height: 20px;
            z-index: 400;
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
                    <div class="col-md-9">
                        <!-- Page header -->
                        <div class="mb-5">
                            <h3 class="mb-0">Semakan</h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-right">
                            <!-- Breadcrumb -->
                            <!-- <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Semakan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Permohonan Tukar Peralatan Menangkap Ikan Utama - Tradisi</li>
                                </ol>
                            </nav> -->
                        </div>
                    </div>
                </div>
                <div>       
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <!-- Card -->
                            <div class="card mb-10">                                      
                                <!-- Tab content -->
                                <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="row">
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <label class="form-label text-primary">
                                                                Semakan Permohonan Tukar Peralatan Menangkap Ikan Utama 
                                                                @if($applications->jenis_peralatan == 1)
                                                                    Tradisi
                                                                @elseif($applications->jenis_peralatan == 2)
                                                                    Moden
                                                                @else
                                                                    {{ $applications->jenis_peralatan ?? '' }}
                                                                @endif
                                                            </label>
                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="vessel_owner" class="form-label">Nama Pemilik Vessel</label>
                                                            <input type="text" id="vessel_owner" name="vessel_owner" class="form-control" value="{{ $applications->user_name ?? '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_kp_pemilik_vessel" class="form-label">No. Kad Pengenalan</label>
                                                            <input type="text" id="no_kp_pemilik_vessel" name="no_kp_pemilik_vessel" class="form-control" value="{{ $applications->nokp ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="tarikh_permohonan" class="form-label">Tarikh Permohonan</label>
                                                            <input type="text" id="tarikh_permohonan" name="tarikh_permohonan" class="form-control" value="{{ $applications->created_at ? \Carbon\Carbon::parse($applications->created_at)->format('d-m-Y h:i:a') : '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_rujukan_permohonan" class="form-label">No. Rujukan Permohonan</label>
                                                            <input type="text" id="no_rujukan_permohonan" name="no_rujukan_permohonan" class="form-control" value="{{ $applications->no_rujukan ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vessel" class="form-label">No. Pendaftaran Vessel</label>
                                                            <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control" value="{{ $applications->vessel_no ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                            </div> 

                                            <br>

                                            <div class="row">
                                                <div class="col-12">
                                                    @if($applications->status_permohonan == 13 )
                                                        <div class="alert alert-info" role="alert">
                                                            <h4 class="alert-heading">Rayuan telah di hantar oleh Pemohon</h4>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                                
                                            <br>

                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="user-tab" data-bs-toggle="tab" href="#user" role="tab"
                                                            aria-controls="user" aria-selected="true">Butiran Permohonan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="vessel_info-tab" data-bs-toggle="tab" href="#vessel_info" role="tab"
                                                            aria-controls="vessel_info" aria-selected="false">Profil Vessel</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="ukuran_vessel_tab" data-bs-toggle="tab" href="#ukuran_vessel" role="tab"
                                                            aria-controls="ukuran_vessel" aria-selected="false">Ukuran Vesel</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="enjin_tab" data-bs-toggle="tab" href="#enjin" role="tab"
                                                            aria-controls="enjin" aria-selected="false">Maklumat Enjin</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="status_tab" data-bs-toggle="tab" href="#status" role="tab"
                                                            aria-controls="status" aria-selected="false">Status Permohonan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="tindakan_tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                            aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                                        </li>
                                                    </ul>


                                                    <div class="tab-content p-4" id="myTabContent">
                                                        <div class="tab-pane fade show active" id="user" role="tabpanel" aria-labelledby="user-tab">
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <label class="form-label text-primary">Tukar Peralatan Menangkap Ikan Utama</label>
                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <label for="status_mohon">Status Permohonan</label>
                                                                        @php
                                                                            $statusList = [
                                                                                0 => 'Belum Dihantar',
                                                                                1 => 'Dihantar',
                                                                                2 => 'Tidak Lengkap',
                                                                                5 => 'Lulus',
                                                                                6 => 'Tidak Lulus',
                                                                                13 => 'Rayuan',
                                                                                14 => 'Lulus Rayuan',
                                                                                15 => 'Tidak Lulus Rayuan',
                                                                            ];
                                                                        @endphp
                                                                        <br>
                                                                        <span class="badge bg-info" style="font-size: 1.3em; padding: 0.5em 1em;">
                                                                            {{ $statusList[$applications->status_permohonan] ?? '-' }}
                                                                        </span>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <label for="tempoh_sah_lesen" class="form-label">Tempoh Sah Lesen</label>
                                                                        @if($applications->tarikh_tamat_lesen_vesel && \Carbon\Carbon::parse($applications->tarikh_tamat_lesen_vesel)->lt(\Carbon\Carbon::today()))
                                                                            <input type="text" id="tempoh_sah_lesen" name="tempoh_sah_lesen" class="form-control text-danger" value="Tamat Tempoh ({{ $applications->tarikh_tamat_lesen_vesel ? \Carbon\Carbon::parse($applications->tarikh_tamat_lesen_vesel)->format('d-m-Y') : '' }})" readonly>
                                                                        @else
                                                                            <input type="text" id="tempoh_sah_lesen" name="tempoh_sah_lesen" class="form-control" value="{{ $applications->tarikh_tamat_lesen_vesel ? \Carbon\Carbon::parse($applications->tarikh_tamat_lesen_vesel)->format('d-m-Y') : '' }}" readonly>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6 mb-2">
                                                                        <label for="peralatan" class="form-label">1. Vesel</label>
                                                                        <select id="Vesel" name="Vesel" class="form-control" disabled>
                                                                            @foreach ($vessels as $vessel)
                                                                                <option value="{{ $vessel['id'] }}"
                                                                                    {{ $applications->no_pendaftaran_vesel == $vessel['id'] ? 'selected' : '' }}>
                                                                                    {{ $vessel['no_pendaftaran'] }} - {{ $vessel['peralatan_utama_name'] }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label for="peralatan" class="form-label">2. Peralatan</label>
                                                                        <select id="peralatan" name="peralatan" class="form-control" disabled>
                                                                            @foreach ($vessel_tools as $tool)
                                                                                <option value="{{ $tool['id'] }}" {{ $applications->peralatan_ditukar == $tool['id'] ? 'selected' : '' }}>
                                                                                    {{ $tool['name'] }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 mb-4">
                                                                        <label for="alasan_penukaran" class="form-label">Alasan Penukaran Peralatan Utama</label>
                                                                        <textarea id="alasan_penukaran" name="alasan_penukaran" class="form-control" rows="3" placeholder="Sila nyatakan alasan penukaran peralatan utama" style="margin-bottom: 10px;" readOnly>{{ $applications->alasan_tukar }}</textarea>
                                                                    </div>
                                                                </div>

                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <label class="form-label text-primary">Sejarah Permohonan Tukar Peralatan Menangkap Ikan Utama</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                </div>
                                                            </div>

                                                            <table class="table table-bordered">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Tarikh Permohonan</th>
                                                                        <th>Tarikh Kelulusan Permohonan</th>
                                                                        @if($applications->status_permohonan == 13)  
                                                                            <th>Tarikh Rayuan Permohonan</th>
                                                                        @endif
                                                                        <th>Peralatan Asal</th>
                                                                        <th>Tukar Peralatan</th>
                                                                    </tr>
                                                                </thead>
                                                                
                                                                <tbody>
                                                                    @foreach($historyApplication as $sejarah)
                                                                    <tr>
                                                                        <td>{{ \Carbon\Carbon::parse($sejarah['tarikh_permohonan'])->format('d-m-Y H:i:s a') }}</td>
                                                                        <td>
                                                                            {{ $sejarah['tarikh_kelulusan'] ? \Carbon\Carbon::parse($sejarah['tarikh_kelulusan'])->format('d-m-Y H:i:s a') : '-' }}
                                                                        </td>
                                                                        @if($applications->status_permohonan == 13)  
                                                                            <td>
                                                                                {{ $applications->rayuan_at ? \Carbon\Carbon::parse($applications->rayuan_at)->format('d-m-Y H:i:s a') : '-' }}
                                                                            </td>
                                                                        @endif
                                                                        <td>{{ $sejarah['peralatan_asal_name'] }}</td>
                                                                        <td>{{ $sejarah['peralatan_ditukar_name'] }}</td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>

                                                        </div>

                                                        <div class="tab-pane fade" id="vessel_info" role="tabpanel" aria-labelledby="vessel_info_tab">
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <label class="form-label text-primary">Butiran Profil Vesel</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                </div>    
                                                            </div>            

                                                            <div class="row">
                                                                <div class="col-md-3 d-flex align-items-center justify-content-center">
                                                                    <!-- User Profile Image -->
                                                                    <img src="{{ asset('images/default-profile.png') }}" alt="Profile Image" class="img-fluid rounded-circle" style="max-width: 120px;">
                                                                </div>
                                                                <div class="col-md-9">
                                                                    <table class="table table-bordered mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <th style="width: 40%;">No. Pendaftaran Vesel</th>
                                                                                <td>{{ $applications->vessel_no }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>GRT Vesel</th>
                                                                                <td>{{ $applications->grt }}</td>
                                                                            </tr>    
                                                                            <tr>
                                                                                <th>Negeri</th>
                                                                                <td>{{ $applications->negeri }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>Daerah</th>
                                                                                <td>{{ $applications->daerah }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>Pangkalan</th>
                                                                                <td>{{ $applications->pangkalan }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <th>Zon</th>
                                                                                <td>{{ $applications->zon }}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane fade" id="ukuran_vessel" role="tabpanel" aria-labelledby="ukuran_vessel_tab">
                                                            <div class="row">
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <label class="form-label text-primary">Ukuran Vesel</label>
                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">

                                                                        <table class="table table-bordered">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Saiz</th>
                                                                                    <th>Semasa Diperiksa</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>Panjang (m)</td>
                                                                                    <td>
                                                                                        <input type="text" name="panjang" id="panjang" class="form-control" value="{{ $vesselSpec->length_udv ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Lebar (m)</td>
                                                                                    <td>
                                                                                        <input type="text" name="lebar" id="lebar" class="form-control" value="{{ $vesselSpec->width_udv ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Dalam (m)</td>
                                                                                    <td>
                                                                                        <input type="text" name="dalam" id="dalam" class="form-control" value="{{ $vesselSpec->depth_udv ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>Muatan (GRT)</td>
                                                                                    <td>
                                                                                        <input type="text" name="muatan" id="muatan" class="form-control" value="{{ $vesselSpec->grt_total ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>

                                                                        <div class="col-12 mb-2">
                                                                            <label class="form-label text-primary">Ukuran Geometri Vesel (UGV)</label>
                                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                        </div>

                                                                        <table class="table table-bordered">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Saiz</th>
                                                                                    <th>Semasa Diperiksa</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                <tr>
                                                                                    <td>A</td>
                                                                                    <td>
                                                                                        <input type="text" name="a" id="a" class="form-control" value="{{ $vesselSpec->ugv_a ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>B</td>
                                                                                    <td>
                                                                                        <input type="text" name="b" id="b" class="form-control" value="{{ $vesselSpec->ugv_b ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>C</td>
                                                                                    <td>
                                                                                        <input type="text" name="c" id="c" class="form-control" value="{{ $vesselSpec->ugv_c ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>D</td>
                                                                                    <td>
                                                                                        <input type="text" name="d" id="d" class="form-control" value="{{ $vesselSpec->ugv_d ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>E</td>
                                                                                    <td>
                                                                                        <input type="text" name="e" id="e" class="form-control" value="{{ $vesselSpec->ugv_e ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td>F</td>
                                                                                    <td>
                                                                                        <input type="text" name="f" id="f" class="form-control" value="{{ $vesselSpec->ugv_f ?? '' }}" readonly>
                                                                                    </td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>    
                                                                </div>
                                                            </div>    
                                                        </div>

                                                        <div class="tab-pane fade" id="enjin" role="tabpanel" aria-labelledby="enjin-tab">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Maklumat Enjin</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                <table class="table table-bordered">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Spesifikasi</th>
                                                                            <th>Semasa Diperiksa</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                            <tr>
                                                                                <td>Jenama</td>
                                                                                <td>
                                                                                    <input type="text" name="jenama" id="jenama" class="form-control" value="{{ $vesselSpec->brand ?? '' }}" readonly>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Model</td>
                                                                                <td>
                                                                                    <input type="text" name="model" id="model" class="form-control" value="{{ $vesselSpec->model ?? '' }}" readonly>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Turbo</td>
                                                                                <td>
                                                                                    <input type="text" name="turbo" id="turbo" class="form-control" value="{{ isset($vesselSpec->turbo) ? ($vesselSpec->turbo ? 'Ya' : 'Tidak') : '' }}" readonly>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>Kuasa Kuda (hp)</td>
                                                                                <td>
                                                                                    <input type="text" name="kuasa_kuda" id="kuasa_kuda" class="form-control" value="{{ $vesselSpec->power_hp ?? '' }}" readonly>
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td>No. Enjin</td>
                                                                                <td>
                                                                                    <input type="text" name="no_enjin" id="no_enjin" class="form-control" value="{{ $vesselSpec->engine_number ?? '' }}" readonly>
                                                                                </td>
                                                                            </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>    
                                                        </div>

                                                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status_tab">
                                                            <div class="col-12 mb-2">
                                                                <label class="form-label text-primary">Status Terkini Permohonan</label>
                                                                <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                @if(count($approvalHistory) > 0)
                                                                
                                                                <ul class="timeline">
                                                                   
                                                                        @foreach($approvalHistory as $history)
                                                                            <li>
                                                                                <a href="#" class="float-left">{{ \Carbon\Carbon::parse($history->created_at)->format('d M Y') }}</a> <br><br>
                                                                                <table class="table table-bordered">
                                                                                    <tr>
                                                                                        <th colspan="2">
                                                                                            @php
                                                                                                $badgeClass = 'bg-success';
                                                                                                if ($history->status_semakan_pegawai == 1) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 3) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 2) {
                                                                                                    $badgeClass = 'bg-warning';
                                                                                                } elseif ($history->status_semakan_pegawai == 4) {
                                                                                                    $badgeClass = 'bg-danger';
                                                                                                } elseif ($history->status_semakan_pegawai == 5) {
                                                                                                    $badgeClass = 'bg-success';
                                                                                                } elseif ($history->status_semakan_pegawai == 6) {
                                                                                                    $badgeClass = 'bg-danger';
                                                                                                }
                                                                                                
                                                                                            @endphp
                                                                                            <span class="badge {{ $badgeClass }}">
                                                                                                Status : 
                                                                                                @if($history->status_semakan_pegawai == 1)
                                                                                                    Lengkap
                                                                                                @elseif($history->status_semakan_pegawai == 2)
                                                                                                    Tidak Lengkap
                                                                                                @elseif($history->status_semakan_pegawai == 3)
                                                                                                    Disokong
                                                                                                @elseif($history->status_semakan_pegawai == 4)
                                                                                                    Tidak Disokong
                                                                                                @elseif($history->status_semakan_pegawai == 5)
                                                                                                    Diluluskan
                                                                                                @elseif($history->status_semakan_pegawai == 6)
                                                                                                    Tidak Diluluskan
                                                                                                @endif
                                                                                            </span>
                                                                                            <span class="float-right">{{ \Carbon\Carbon::parse($history->created_at)->format('H:i') }}</span>
                                                                                        </th>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="2">
                                                                                            Ulasan : <br><br> {{ $history->ulasan_pegawai_penggesahan ?? '-' }}
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td colspan="2" class="text-end">
                                                                                            <p id="pegawai_name" class="text-left hidden">{{ $history->pegawai_name }}</p>
                                                                                            <p id="reveal_name" class="text-decoration-none" style="cursor: pointer;">Lihat Lagi</p>
                                                                                        </td>
                                                                                    </tr>
                                                                                </table>
                                                                            </li>
                                                                        @endforeach
                                                                    
                                                                </ul>
                                                                @else  
                                                                    <div class="text-center">Tiada ulasan bagi permohonan ini.</div>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">
                                                            <form id="ulasan_fda">
                                                                @csrf
                                                                <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
                                                                    <div class="col-12 mb-2">
                                                                        <label class="form-label text-primary">Semakan Permohonan</label>
                                                                        
                                                                        @if($applications->jenis_peralatan == 2)
                                                                            <p class="text-danger">* bagi Tukar Peralatan <strong>Komersil ke Komersil</strong>, jika diluluskan permohonan ini akan menjadi <strong>kelulusan bersyarat</strong> iaitu <strong>pemohon perlu membuat permohonan ubah suai vesel / ganti kulit</strong></p>
                                                                        @endif

                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                    
                                                                        @if(auth()->user()->hasRole('FA (D)'))
                                                                            @php $idPegawai = 2; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('KDP'))
                                                                            @php $idPegawai = 3; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="vesel_id" value="{{ $applications->no_pendaftaran_vesel }}">
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PPW'))
                                                                            @php $idPegawai = 4; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('FA (N)'))
                                                                            @php $idPegawai = 5; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('KC (N)'))
                                                                            @php $idPegawai = 6; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PPN'))
                                                                            @php $idPegawai = 7; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            @if($applications->jenis_peralatan == 1)
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="diluluskan" name="status_semakan_pegawai" value="5">
                                                                                <label for="diluluskan">Diluluskan</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_dilukuskan" name="status_semakan_pegawai" value="6">
                                                                                <label for="tidak_disokong">Tidak Diluluskan</label>
                                                                                @if($applications->grt > 40)
                                                                                    <br>
                                                                                    <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                    <label for="lengkap">Lengkap (GRT: {{ $applications->grt }})</label>
                                                                                @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">
                                                                                
                                                                            </div>
                                                                            @else 
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">                
                                                                            </div>
                                                                            
                                                                            @endif
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('JPLS'))
                                                                            @php $idPegawai = 8; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="diluluskan" name="status_semakan_pegawai" value="5">
                                                                                <label for="diluluskan">Diluluskan</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_dilukuskan" name="status_semakan_pegawai" value="6">
                                                                                <label for="tidak_disokong">Tidak Diluluskan</label>
                                                                                @if($applications->grt > 40)
                                                                                    <br>
                                                                                    <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                    <label for="lengkap">Lengkap (GRT: {{ $applications->grt }})</label>
                                                                                @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">                
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PL (HQ)'))
                                                                            @php $idPegawai = 9; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            @if($applications->jenis_peralatan == 1)
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                            @else
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">                    
                                                                            </div>
                                                                            @endif
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PPPLD (HQ)'))
                                                                            @php $idPegawai = 10; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            @if($applications->jenis_peralatan == 1)
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                            @else
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">                    
                                                                            </div>
                                                                            @endif
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PT (HQ)'))
                                                                            @php $idPegawai = 11; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            @if($applications->jenis_peralatan == 1)
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                            @else
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="disokong" name="status_semakan_pegawai" value="3">
                                                                                <label for="disokong">Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_disokong" name="status_semakan_pegawai" value="4">
                                                                                <label for="tidak_disokong">Tidak Disokong</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">                    
                                                                            </div>
                                                                            @endif
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('KCPL (HQ)'))
                                                                            @php $idPegawai = 12; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PLD (HQ)'))
                                                                            @php $idPegawai = 13; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('KC PT (HQ)'))
                                                                            @php $idPegawai = 14; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="lengkap" name="status_semakan_pegawai" value="1">
                                                                                <label for="lengkap">Lengkap</label>
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label>
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                            </div>
                                                                        @endif
                                                                        @if(auth()->user()->hasRole('PKBSPT'))
                                                                            @php $idPegawai = 15; @endphp
                                                                            <p class="form-label text-primary mb-2">Maklumat dan Dokumen Permohonan :</p>
                                                                            <div class="mb-3">
                                                                                <input type="radio" id="diluluskan" name="status_semakan_pegawai" value="5">
                                                                                <label for="diluluskan">Diluluskan</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_dilukuskan" name="status_semakan_pegawai" value="6">
                                                                                <label for="tidak_disokong">Tidak Diluluskan</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br>
                                                                                <input type="radio" id="tidak_lengkap" name="status_semakan_pegawai" value="2">
                                                                                <label for="tidak_lengkap">Tidak Lengkap</label> @if($applications->status_permohonan == 13) (Permohonan Rayuan) @endif
                                                                                <br><br>
                                                                                <label class="ulasan_semakan-label" for="ulasan_pegawai_penggesahan">
                                                                                    Ulasan Semakan:
                                                                                </label>
                                                                                <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="3" placeholder="Sila ulasan anda" style="margin-bottom: 10px;"></textarea>
                                                                                <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">                
                                                                            </div>
                                                                        @endif
                                                                        
                                                                    </div>

                                                                    <div class="row">
                                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                                            <button type="button" class="btn btn-success btn-sm" id="saveBtn">
                                                                                <i class="fas fa-save"></i> Simpan & Hantar
                                                                            </button>
                                                                        </div>
                                                                    </div>  
                                                                    <input type="hidden" name="status_permohonan_checker" value="{{ $applications->status_permohonan }}"> 
                                                            </form>        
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
    </div>
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">   

$('#reveal_name').on('click', function() {
    var name = $('#pegawai_name').text();
    Swal.fire({
        title: 'Pegawai Pengesahan',
        text: name,
        icon: 'info',
        confirmButtonText: 'Tutup'
    });
});

$("#saveBtn").on('click', function() {         
    let status_permohonan = $('input[name="status_semakan_pegawai"]:checked').val();         
    let ulasan_pegawai_penggesahan = $('#ulasan_pegawai_penggesahan').val().trim();          

    if (!status_permohonan) {             
        showAlert('error', 'Sila pilih status permohonan.', 'Ralat');             
        return;         
    }          

    if (status_permohonan == '0' && ulasan_semakan === '') {             
        showAlert('error', 'Sila berikan ulasan semakan untuk permohonan yang tidak lengkap.', 'Ralat');             
        return;         
    }          

    showAlert('warning', 'Adakah anda pasti untuk menghantar semakan ini?', 'Sahkan Tindakan', function() {             
        var formData = $("#ulasan_fda").serialize();            

        $.ajax({                 
            url: "{{ route('pptpu.reviewSubmit') }}",                 
            method: "POST",                 
            data: formData,               
            headers: {                     
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                "Accept": "application/json"                 
            },                
            beforeSend: function() {                     
                $('#saveBtn').prop('disabled', true).text('Menyimpan...');                 
            },                 
            success: function(response) {                     
                if (response.status == 'success') {                         
                    showAlert('success', response.message || 'Semakan permohonan berjaya disimpan.', 'Berjaya', function() {                             
                        window.location.href = "{{ route('pptpu.fad_list') }}";                         
                    });                     
                } else {                         
                    showAlert('error', response.message || 'Terdapat ralat semasa menyimpan semakan.', 'Ralat');                     
                }                 
            },                 
            error: function(xhr, status, error) {                     
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terdapat ralat semasa menyimpan semakan.';                     
                showAlert('error', errorMessage, 'Ralat');                 
            },                 
            complete: function() {                     
                $('#saveBtn').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan & Hantar');                 
            }
        });
    });
});

function showAlert(type, message, title = "", callback = null) {             
    let options = {                 
        icon: type, // "success", "error", "warning", "info", "question"                 
        title: title || (type === "warning" ? "Adakah Anda Pasti?" : ""),                 
        text: message,             
    };              
    if (callback) {                 
        options.showCancelButton = true;                 
        options.confirmButtonText = "Ya";                 
        options.cancelButtonText = "Tidak";                 
        options.confirmButtonColor = "#28a745";                 
        options.cancelButtonColor = "#dc3545";             
    }              
    Swal.fire(options).then((result) => {                 
        if (callback && result.isConfirmed) {                     
            callback();                  
        }             
    });         
}      
</script>              
@endpush
