@extends('layouts.app_new_ui')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2/sweetalert2.min.css') }}">
    <style>
        .status-box__header h6 {
        font-weight: 600;
        }

        .status-box__body .kv-row {
            display: grid;
            grid-template-columns: 180px 16px 1fr;
            /* Label · : · Value */
            gap: .5rem;
            padding: .35rem 0;
            align-items: start;
            border-bottom: 1px solid var(--bs-border-color);
        }

        .status-box__body .kv-row:last-child {
            border-bottom: 0;
        }

        /* ROTATE arrow when expanded */
        .status-toggle .chev {
            transition: transform .2s ease;
        }

        .status-toggle:not(.collapsed) .chev {
            transform: rotate(90deg);
        }

        /* >>> ALL CAPS for title, date, and ALL values <<< */
        .status-box--caps .status-box__header h6,
        .status-box--caps .status-box__header small,
        .status-box--caps .kv-value {
            text-transform: uppercase;
        }

        /* Responsif: kecilkan label di skrin kecil */
        @media (max-width: 576px) {
            .status-box__body .kv-row {
                grid-template-columns: 130px 16px 1fr;
            }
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
                    <div class="d-flex justify-content-between align-items-center mb-5">
                        <!-- Page header -->
                        <div>
                            <h3 class="mb-0">
                                Semakan Permohonan Tukar Peralatan Menangkap Ikan Utama 
                                @if($applications->jenis_peralatan == 1)
                                    Tradisi
                                @elseif($applications->jenis_peralatan == 2)
                                    Moden
                                @else
                                    {{ $applications->jenis_peralatan ?? '' }}
                                @endif      

                            </h3>
                        </div>
                    </div>
                </div>
                    
                <div class="row">
                    <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai
                                </div>  
                                <div class="card-body">
                                    <div class="tab-pane tab-example-design fade show active" id="pills-javascript-behavior-design"
                                        role="tabpanel" aria-labelledby="pills-javascript-behavior-design-tab">
                                        <div class="tab-content p-4" id="myTabContent">
                                            <div class="row">
                                                    <div class="row mb-3">
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vessel" class="form-label fw-bold">No. Pendaftaran Vesel</label>
                                                            <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control fs-5 fw-bold" value="{{ $applications->vessel_no ?? '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="vessel_owner" class="form-label">Di Mohon Oleh</label>
                                                            <input type="text" id="vessel_owner" name="vessel_owner" class="form-control fs-5" value="{{ trim((($role ?? '') . ' - ' . ($applications->user_name ?? ''))) }}" readonly>
                                                        </div>
                                                    </div>

                                                    <div class="row mb-3">
                                                        <div class="col-6 mb-2">
                                                            <label for="no_pendaftaran_vessel" class="form-label fw-bold">Nama Pemilik</label>
                                                            <input type="text" id="no_pendaftaran_vessel" name="no_pendaftaran_vessel" class="form-control fs-5" value="{{ $applications->user_name ?? '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="no_kp_pemilik_vessel" class="form-label">No. Kad Pengenalan / No. Pendaftaran Syarikat</label>
                                                            <input type="text" id="no_kp_pemilik_vessel" name="no_kp_pemilik_vessel" class="form-control fs-5" value="{{ $applications->nokp ?? '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-3">
                                                        
                                                        <div class="col-6 mb-2">
                                                            <label for="no_rujukan_permohonan" class="form-label">No. Rujukan</label>
                                                            <input type="text" id="no_rujukan_permohonan" name="no_rujukan_permohonan" class="form-control fs-5" value="{{ $applications->no_rujukan ?? '' }}" readonly>
                                                        </div>
                                                        <div class="col-6 mb-2">
                                                            <label for="tarikh_permohonan" class="form-label">Tarikh Permohonan</label>
                                                            <input type="text" id="tarikh_permohonan" name="tarikh_permohonan" class="form-control fs-5" value="{{ $applications->created_at ? \Carbon\Carbon::parse($applications->created_at)->format('d-m-Y h:i:s a') : '' }}" readonly>
                                                        </div>
                                                    </div>
                                                    
                                            </div> 

                                            <br>

                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="pemohon-tab" data-bs-toggle="tab" href="#pemohon" role="tab"
                                                                aria-controls="pemohon" aria-selected="true">Pemohon</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="vessel_info-tab" data-bs-toggle="tab" href="#vessel_info" role="tab"
                                                            aria-controls="vessel_info" aria-selected="false">Vesel</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="permohonan-tab" data-bs-toggle="tab" href="#permohonan" role="tab"
                                                            aria-controls="user" aria-selected="true">Permohonan</a>
                                                        </li>

                                                        <li class="nav-item">
                                                            <a class="nav-link" id="dokumen-tab" data-bs-toggle="tab" href="#dokumen" role="tab"
                                                                aria-controls="dokumen" aria-selected="false">Dokumen</a>
                                                        </li>
                                                        
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="status_tab" data-bs-toggle="tab" href="#status" role="tab"
                                                            aria-controls="status" aria-selected="false">Status Permohonan</a>
                                                        </li>
                                                        
                                                        @if($rayuan != null)
                                                            <li class="nav-item">
                                                                <a class="nav-link" id="rayuan-tab" data-bs-toggle="tab" href="#rayuan" role="tab"
                                                                    aria-controls="rayuan" aria-selected="false">Dokumen Rayuan Pemohon</a>
                                                            </li>
                                                        @endif
                                                        

                                                        <li class="nav-item">
                                                            <a class="nav-link" id="tindakan_tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                            aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                                        </li>
                                                    </ul>


                                                    <div class="tab-content p-4" id="myTabContent">
                                                        <div class="tab-pane fade show active" id="pemohon" role="tabpanel" aria-labelledby="pemohon-tab">
                                                            @include('app.pptpu.partial.pemilik',[])
                                                        </div>

                                                        <div class="tab-pane fade" id="vessel_info" role="tabpanel" aria-labelledby="vessel_info_tab">
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <h5 class="fw-bold mb-0">Maklumat Vesel</h5>
                                                                    <small class="text-muted">Vesel yang dimiliki oleh pemohon untuk permohonan ini</small>
                                                                    <hr>
                                                                </div>    
                                                            </div>            

                                                            <div class=" p-1 border rounded">
                                                                <div class="row">
                                                                    <div class="col-md-3 d-flex align-items-center justify-content-center">
                                                                        <!-- User Profile Image -->
                                                                        <img src="{{ asset('images/avatar.png') }}" alt="Profile Image" class="img-fluid rounded-circle" style="max-width: 120px;">
                                                                    </div>
                                                                    <div class="col-md-9">
                                                                        <table class="table table-borderless mb-0">
                                                                            <tbody>
                                                                                <tr>
                                                                                    <th class="table-primary" style="width: 40%;">No. Pendaftaran Vesel</th>
                                                                                    <td>{{ optional($applications)->vessel_no ?? '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th class="table-primary">GRT Vesel</th>
                                                                                    <td>{{ optional($applications)->grt ?? '-' }}</td>
                                                                                </tr>    
                                                                                <tr>
                                                                                    <th class="table-primary">Negeri</th>
                                                                                    <td>{{ optional($applications)->negeri ?? '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th class="table-primary">Daerah</th>
                                                                                    <td>{{ optional($applications)->daerah ?? '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th class="table-primary">Pangkalan</th>
                                                                                    <td>{{ optional($applications)->pangkalan ?? '-' }}</td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <th class="table-primary">Zon</th>
                                                                                    <td>{{ optional($applications)->zon ?? '-' }}</td>
                                                                                </tr>
                                                                            </tbody>
                                                                        </table>
                                                                    </div>
                                                                </div>
                                                            </div>   
                                                            
                                                            <div class="row">
                                                                    <div class="col-12 mb-2 mt-4">
                                                                        <label class="form-label text-primary">Ukuran Vesel</label>
                                                                        <hr class="mt-0 text-primary" style="border-top: 2px solid;">

                                                                        <div class="border rounded p-1">
                                                                            <table class="table table-borderless">
                                                                                <thead class="table-primary">
                                                                                    <tr>
                                                                                        <th>Saiz</th>
                                                                                        <th>Semasa Diperiksa</th>
                                                                                    </tr>
                                                                                </thead>
                                                                                <tbody>
                                                                                    <tr>
                                                                                        <td>Panjang (m)</td>
                                                                                        <td>
                                                                                            <input type="text" name="panjang" id="panjang" class="form-control" value="{{ optional($vesselSpec)->length_udv ?? '' }}" readonly>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Lebar (m)</td>
                                                                                        <td>
                                                                                            <input type="text" name="lebar" id="lebar" class="form-control" value="{{ optional($vesselSpec)->width_udv ?? '' }}" readonly>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Dalam (m)</td>
                                                                                        <td>
                                                                                            <input type="text" name="dalam" id="dalam" class="form-control" value="{{ optional($vesselSpec)->depth_udv ?? '' }}" readonly>
                                                                                        </td>
                                                                                    </tr>
                                                                                    <tr>
                                                                                        <td>Muatan (GRT)</td>
                                                                                        <td>
                                                                                            <input type="text" name="muatan" id="muatan" class="form-control" value="{{ optional($vesselSpec)->grt_total ?? '' }}" readonly>
                                                                                        </td>
                                                                                    </tr>
                                                                                </tbody>
                                                                            </table>
                                                                        </div> 
                                                                        
                                                                        <br>

                                                                        <div class="col-12 mb-2">
                                                                            <label class="form-label text-primary">Ukuran Geometri Vesel (UGV)</label>
                                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                        </div>

                                                                        <div class="border rounded p-1">
                                                                            <table class="table table-borderless">
                                                                                <thead class="table-primary">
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
                                                                        
                                                                        <div class="col-12 mb-2 mt-4">
                                                                            <label class="form-label text-primary">Maklumat Enjin</label>
                                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                        </div>

                                                                        <div class="rounded border p-1">
                                                                            <table class="table table-borderless">
                                                                                <thead class="table-primary">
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
                                                                </div>
                                                        </div>

                                                        <div class="tab-pane fade" id="permohonan" role="tabpanel" aria-labelledby="permohonan-tab">
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <h5 class="fw-bold mb-0">Maklumat Permohonan</h5>
                                                                        <small class="text-muted">Butiran Permohonan Pertukaran Peralatan Menangkap Ikan Utama</small>
                                                                        <hr>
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
                                                                        @php
                                                                            $selectedVessel = null;
                                                                            if (!empty($vessels) && is_array($vessels)) {
                                                                                foreach ($vessels as $vessel) {
                                                                                    if (($applications->no_pendaftaran_vesel ?? null) == ($vessel['id'] ?? null)) {
                                                                                        $selectedVessel = $vessel;
                                                                                        break;
                                                                                    }
                                                                                }
                                                                            }
                                                                        @endphp

                                                                        <input type="text" id="Vesel" name="Vesel" class="form-control" 
                                                                            value="{{ $selectedVessel ? ($selectedVessel['no_pendaftaran'] . ' - ' . $selectedVessel['peralatan_utama_name']) : '' }}" 
                                                                            readonly disabled>
                                                                    </div>
                                                                    <div class="col-6 mb-2">
                                                                        <label for="peralatan" class="form-label">2. Peralatan</label>
                                                                        @php
                                                                            $selectedTool = null;
                                                                            if (!empty($vessel_tools) && is_array($vessel_tools)) {
                                                                                foreach ($vessel_tools as $tool) {
                                                                                    if (($applications->peralatan_ditukar ?? null) == ($tool['id'] ?? null)) {
                                                                                        $selectedTool = $tool;
                                                                                        break;
                                                                                    }
                                                                                }
                                                                            }
                                                                        @endphp

                                                                        <input type="text" id="peralatan_display" class="form-control" value="{{ $selectedTool ? $selectedTool['name'] : '' }}" readonly disabled>
                                                                        <input type="hidden" id="peralatan" name="peralatan" value="{{ $selectedTool['id'] ?? '' }}">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 mb-4">
                                                                        <label for="alasan_penukaran" class="form-label">Alasan Penukaran Peralatan Utama</label>
                                                                        <textarea id="alasan_penukaran" name="alasan_penukaran" class="form-control" rows="5" placeholder="Sila nyatakan alasan penukaran peralatan utama" style="margin-bottom: 10px;" readOnly>{{ $applications->alasan_tukar }}</textarea>
                                                                    </div>
                                                                </div>

                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <label class="form-label text-primary">Sejarah Permohonan Tukar Peralatan Menangkap Ikan Utama</label>
                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="border rounded p-1">
                                                                <table class="table table-borderless">
                                                                    <thead class="table-primary">
                                                                        <tr>
                                                                            <th>Bil.</th>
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
                                                                            <td>{{ $loop->iteration }}</td>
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

                                                        </div>

                                                        <div class="tab-pane fade" id="dokumen" role="tabpanel" aria-labelledby="dokumen-tab">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    @include('app.pptpu.partial.dokumen', ['document' => $document, 'applications' => $applications])
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="tab-pane fade" id="status" role="tabpanel" aria-labelledby="status_tab">
                                                            <div class="col-12 mb-2">
                                                                <div class="w-100 d-flex justify-content-between align-items-start">
                                                                    <div>
                                                                        <h5 class="fw-bold mb-0">Status Permohonan</h5>
                                                                        <small class="text-muted">
                                                                        Perjalanan status permohonan dari mula dihantar sehingga keputusan dibuat
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                                <hr class="mt-2">
                                                                @if ($approvalHistory->count() > 0)
                                                                    @php
                                                                        $isRayuan = !empty($applications->rayuan_at);
                                                                        $rayuanLabel = $isRayuan ? 'Permohonan Rayuan oleh Pemohon' : 'Hantar Permohonan oleh Pemohon';
                                                                        $rayuanTxt = $isRayuan ? '(Rayuan) ' : '';

                                                                        // List of semakan roles
                                                                        $semakanList = [
                                                                            0  => $rayuanLabel,
                                                                            1  => 'Semakan Fishery Assistant (Daerah)',
                                                                            2  => 'Sokongan Ketua Daerah Perikanan',
                                                                            3  => 'Semakan Pejabat Perikanan Wilayah',
                                                                            4  => 'Semakan Fishery Assistant Negeri',
                                                                            5  => 'Semakan Ketua Cawangan Negeri',
                                                                            6  => 'Semakan Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                                            8  => 'Semakan Peg. PL / PPPLD / PT (HQ)',
                                                                            9  => 'Semakan KC PL / PLD / PT (HQ)',
                                                                            14 => 'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan',
                                                                        ];

                                                                        // Status mapping for cleaner display
                                                                        $statusMap = [
                                                                            0 => 'Dihantar',
                                                                            1 => 'Lengkap',
                                                                            2 => 'Tidak Lengkap',
                                                                            3 => 'Disokong',
                                                                            4 => 'Tidak Disokong',
                                                                            5 => 'Diluluskan',
                                                                            6 => 'Tidak Diluluskan',
                                                                        ];
                                                                    @endphp

                                                                    @foreach ($approvalHistory as $history)
                                                                        @php
                                                                            $semakanTitle = $semakanList[$history->id_log_pegawai] ?? 'Semakan Tidak Dikenali';
                                                                            $statusText   = $statusMap[$history->status_semakan_pegawai] ?? '-';
                                                                        @endphp

                                                                        <div class="status-box status-box--caps rounded-3 mb-3 border">
                                                                            <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                                                                                <h6 class="mb-0">
                                                                                    {{ $rayuanTxt }}{{ $semakanTitle }}
                                                                                    <small class="text-muted">
                                                                                        oleh - {{ $history->pegawai_name ?? 'Tidak Diketahui' }}
                                                                                    </small>
                                                                                </h6>

                                                                                <div class="d-flex align-items-center gap-3">
                                                                                    <small class="text-muted">
                                                                                        {{ \Carbon\Carbon::parse($history->created_at)->format('d M Y') }}
                                                                                    </small>
                                                                                    <button class="btn btn-sm btn-outline-secondary status-toggle collapsed"
                                                                                            type="button"
                                                                                            data-bs-toggle="collapse"
                                                                                            data-bs-target="#history-{{ $history->id }}"
                                                                                            aria-expanded="false"
                                                                                            aria-controls="history-{{ $history->id }}">
                                                                                        <i class="fa fa-chevron-right chev"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>

                                                                            <div class="status-box__body p-3">
                                                                                <div class="kv-row">
                                                                                    <div class="kv-label">Status</div>
                                                                                    <div class="kv-colon">:</div>
                                                                                    <div class="kv-value">{{ $statusText }}</div>
                                                                                </div>

                                                                                <div class="kv-row">
                                                                                    <div class="kv-label">Ulasan</div>
                                                                                    <div class="kv-colon">:</div>
                                                                                    <div class="kv-value">{{ $history->ulasan_pegawai_penggesahan ?? '-' }}</div>
                                                                                </div>

                                                                                <div id="history-{{ $history->id }}" class="collapse mt-1">
                                                                                    <div class="kv-row">
                                                                                        <div class="kv-label">Nama</div>
                                                                                        <div class="kv-colon">:</div>
                                                                                        <div class="kv-value">{{ $history->pegawai_name ?? '-' }}</div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    <div class="text-center">Tiada ulasan bagi permohonan ini.</div>
                                                                @endif

                                                            </div>
                                                        </div>

                                                        @if($rayuan != null)
                                                        <div class="tab-pane fade" id="rayuan" role="tabpanel" aria-labelledby="rayuan-tab">

                                                            <h5 class="fw-bold mb-0">Alasan Rayuan Pemohon</h5>
                                                                <p>{{ $applications->rayuan_detail }}</p>
                                                            <hr>

                                                            <h5 class="fw-bold mb-0">Maklumat Dokumen</h5>
                                                            <small class="text-muted">Senarai dokumen sokongan yang dimuat naik oleh pemohon untuk proses rayuan</small>
                                                            <hr>

                                                            <div class="rounded border p-1">
                                                                <table class="table-borderless table">
                                                                    <thead class="table-primary">
                                                                        <tr>
                                                                            <th scope="col">Bil.</th>
                                                                            <th scope="col">Dokumen</th>
                                                                            <th scope="col">Nama Fail</th>
                                                                            <th scope="col">Tarikh Muat Naik</th>
                                                                            <th scope="col">Tindakan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($rayuan as $dokumen)
                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ $dokumen->rayuan_doc }}</td>
                                                                            <td>{{ $dokumen->rayuan_doc_details }}</td>
                                                                            <td>{{ $dokumen->created_at }}</td>
                                                                            <td>
                                                                                @if(!empty($dokumen->rayuan_doc))
                                                                                    <a href="{{ asset('rayuan/' . $dokumen->rayuan_doc) }}" target="_blank" class="btn btn-primary ms-1" title="Lihat Fail">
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
                                                        </div>
                                                        @endif

                                                        <div class="tab-pane fade" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <h5 class="fw-bold mb-0">Tindakan: Semakan Ulasan</h5>
                                                                    <small class="text-muted">Bahagian ini membolehkan anda memilih dan mengemaskini status semakan dokumen permohonan yang telah diterima.</small>
                                                                    <hr>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-12 mb-2">
                                                                    <div class="mb-3 pl-0">
                                                                        <label class="fw-bold mb-0">Semakan <span class="text-danger">*</span></label><br>
                                                                        <small class="text-muted">Sila pilih semakan untuk permohonan ini</small>
                                                                    </div>
                                                                    <form id="ulasan_fda">
                                                                        @csrf
                                                                        <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                        <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">
                                                                                
                                                                                @if($applications->jenis_peralatan == 2)
                                                                                    <p class="text-danger">* bagi Tukar Peralatan <strong>Komersil ke Komersil</strong>, jika diluluskan permohonan ini akan menjadi <strong>kelulusan bersyarat</strong> iaitu <strong>pemohon perlu membuat permohonan ubah suai vesel / ganti kulit</strong></p>
                                                                                @endif

                                                                            
                                                                                @if(auth()->user()->hasRole('FA (D)'))
                                                                                    @php $idPegawai = 2; @endphp
                                                                                    <p class="text-muted">Maklumat dan Dokumen Permohonan :</p>
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_1">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                    </div>
                                                                                    
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('KDP'))
                                                                                    @php $idPegawai = 3; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                            <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="vesel_id" value="{{ $applications->no_pendaftaran_vesel }}">
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PPW'))
                                                                                    @php $idPegawai = 4; @endphp
                                                                                        <div class="d-flex mb-4 gap-4">
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                                <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                                <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                                <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="mb-3">
                                                                                            <div class="mb-3 pl-0">
                                                                                                <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                                <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                            </div>
                                                                                            <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('FA (N)'))
                                                                                    @php $idPegawai = 5; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_1">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('KC (N)'))
                                                                                    @php $idPegawai = 6; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                            <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PPN'))
                                                                                    @php $idPegawai = 7; @endphp
                                                                                    @if($applications->jenis_peralatan == 1)
                                                                                    
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="5" required>
                                                                                            <label class="form-check-label" for="semakan_1">Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="6" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">
                                                                                    </div>
                                                                                    @else 
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">            
                                                                                    </div>
                                                                                    
                                                                                    @endif
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('JPLS'))
                                                                                    @php $idPegawai = 8; @endphp
                                                                                    @if($applications->jenis_peralatan == 1)
                                                                                    
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="5" required>
                                                                                            <label class="form-check-label" for="semakan_1">Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="6" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">
                                                                                    </div>
                                                                                    @else 
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">            
                                                                                    </div>
                                                                                    
                                                                                    @endif
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PL (HQ)'))
                                                                                    @php $idPegawai = 9; @endphp
                                                                                    @if($applications->jenis_peralatan == 1)
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>

                                                                                    @else
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                            <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">
                                                                                    </div>
                                                                                    @endif
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PPPLD (HQ)'))
                                                                                    @php $idPegawai = 10; @endphp
                                                                                    @if($applications->jenis_peralatan == 1)
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>

                                                                                    @else
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                            <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">
                                                                                    </div>
                                                                                    @endif
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PT (HQ)'))
                                                                                    @php $idPegawai = 11; @endphp
                                                                                    @if($applications->jenis_peralatan == 1)
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>

                                                                                    @else
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="3" required>
                                                                                            <label class="form-check-label" for="semakan_1">Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="4" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Disokong</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="jenis_peralatan" value="{{ $applications->jenis_peralatan }}">
                                                                                    </div>
                                                                                    @endif
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('KCPL (HQ)'))
                                                                                    @php $idPegawai = 12; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PLD (HQ)'))
                                                                                    @php $idPegawai = 13; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('KC PT (HQ)'))
                                                                                    @php $idPegawai = 14; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="1" required>
                                                                                            <label class="form-check-label" for="semakan_2">Lengkap</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                                
                                                                                    </div>
                                                                                @endif
                                                                                @if(auth()->user()->hasRole('PKBSPT'))
                                                                                    @php $idPegawai = 15; @endphp
                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="5" required>
                                                                                            <label class="form-check-label" for="semakan_1">Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="6" required>
                                                                                            <label class="form-check-label" for="semakan_1">Tidak Diluluskan</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="status_semakan_pegawai" value="2" required>
                                                                                            <label class="form-check-label" for="semakan_2">Tidak Lengkap</label>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        <input type="hidden" name="vesel_grt" value="{{ $applications->grt }}">          
                                                                                    </div>
                                                                                @endif
                                                                                
                                                                            <input type="hidden" name="status_permohonan_checker" value="{{ $applications->status_permohonan }}"> 
                                                                    </form>
                                                                </div>    
                                                            </div>      
                                                        </div>
                                                    </div>

                                                    <div class="card-footer bg-white">
                                                        <div class="d-flex justify-content-end gap-2">
                                                            <button type="button" id="btnPrevTab" class="btn btn-dark d-none">
                                                                <i class="fa fa-arrow-left me-1"></i> Kembali
                                                            </button>
                                                            <button type="button" id="btnNextTab" class="btn btn-light">
                                                                Seterusnya <i class="fa fa-arrow-right ms-1"></i>
                                                            </button>
                                                            <button type="button" id="saveBtn" class="btn btn-success d-none">
                                                                <i class="fa fa-paper-plane me-1"></i> Hantar
                                                            </button>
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
                <a href="{{ route('menu_PertukaranPeralatanUtama') }}">
                    <button type="button" class="btn btn-dark">
                        <i class="fa fa-arrow-left"></i> Kembali ke Halaman Utama
                    </button>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')     
<script src="{{ asset('plugins/bootstrap-datepicker/dist/js/bootstrap-datepicker.js') }}"></script>     
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">  

$(document).ready(function() {
        // Add new dokumen input
        $(document).on('click', '.btn-add-dokumen', function() {
            let newItem = $('.dokumen-item:first').clone(); // clone the first one
            newItem.find('input').val(''); // clear file input
            newItem.find('.btn-remove-dokumen').show(); // show remove button
            $('#dokumen-container').append(newItem); // add to container
        });

        // Remove dokumen input
        $(document).on('click', '.btn-remove-dokumen', function() {
            $(this).closest('.dokumen-item').remove();
        });
    });

document.addEventListener('DOMContentLoaded', function() {
    // ====== Controller messages ======
    const msgSuccess = @json(Session::get('success'));
    const msgError = @json(Session::get('error'));

    // ====== TAB NAV CORE ======
    const TAB_ID = 'myTab';
    const tabContainer = document.getElementById(TAB_ID);
    if (!tabContainer) return;

    const btnPrev = document.getElementById('btnPrevTab'); // Kembali
    const btnNext = document.getElementById('btnNextTab'); // Seterusnya
    const btnSend = document.getElementById('saveBtn'); // Hantar

    // sessionStorage keys (namespaced)
    const ACTIVE_KEY = `tabs:${TAB_ID}:active`;
    const VISITED_KEY = `tabs:${TAB_ID}:visited`;
    const UNLOCK_KEY = `tabs:${TAB_ID}:unlocked`;

    const getTarget = (el) => el.getAttribute('data-bs-target') || el.getAttribute('href');
    const getTabs = () => Array.from(tabContainer.querySelectorAll('.nav-link'));

    let visited = new Set(JSON.parse(sessionStorage.getItem(VISITED_KEY) || '[]'));
    let unlocked = sessionStorage.getItem(UNLOCK_KEY) === '1';

    function activeIndex() {
        return getTabs().findIndex(t => t.classList.contains('active'));
    }

    function showIndex(i) {
        const tabs = getTabs();
        if (i < 0 || i >= tabs.length) return;
        new bootstrap.Tab(tabs[i]).show();
    }

    function toggleHeaderClicks(lock) {
        // Kunci semua header kecuali tab aktif
        getTabs().forEach((t) => {
            const isActive = t.classList.contains('active');
            if (lock && !isActive) {
                t.classList.add('disabled');
                t.setAttribute('aria-disabled', 'true');
            } else {
                t.classList.remove('disabled');
                t.setAttribute('aria-disabled', 'false');
            }
        });
    }

    function updateButtons() {
        const tabs = getTabs();
        const i = activeIndex();
        const isFirst = i <= 0;
        const isLast = i >= tabs.length - 1;

        if (btnPrev) {
            btnPrev.classList.toggle('d-none', isFirst); // sembunyi di tab pertama
            btnPrev.disabled = isFirst;
        }
        if (btnNext) {
            btnNext.classList.toggle('d-none', isLast); // sembunyi di tab terakhir
            btnNext.disabled = isLast;
        }
        if (btnSend) {
            btnSend.classList.toggle('d-none', !isLast); // Hantar hanya di tab terakhir
        }

        if (tabs.length === 1) {
            btnPrev && btnPrev.classList.add('d-none');
            btnNext && btnNext.classList.add('d-none');
            btnSend && btnSend.classList.remove('d-none');
        }
    }

    // Halang klik pada header tab jika disabled
    tabContainer.addEventListener('click', (e) => {
        const link = e.target.closest('.nav-link');
        if (link && link.classList.contains('disabled')) {
            e.preventDefault();
            e.stopPropagation();
        }
    });

    // ====== Keep current tab across submissions (CRITICAL) ======
    // Save active tab right before any form submit (extra safety on validation error)
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', () => {
            const tabs = getTabs();
            const idx = activeIndex();
            const tgt = idx >= 0 ? getTarget(tabs[idx]) : null;
            if (tgt) sessionStorage.setItem(ACTIVE_KEY, tgt);
        }, {
            capture: true
        });
    });

    // ====== Restore active tab (from storage or URL hash), else default to first ======
    (function restoreOrDefault() {
        let restored = false;

        // 1) sessionStorage (preferred)
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        if (saved) {
            const savedTab = tabContainer.querySelector(`.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
            if (savedTab) {
                new bootstrap.Tab(savedTab).show();
                restored = true;
            }
        }

        // 2) URL hash fallback (e.g., /page#permohonan)
        if (!restored && location.hash) {
            const hashTab = tabContainer.querySelector(
                `.nav-link[href="${location.hash}"], .nav-link[data-bs-target="${location.hash}"]`);
            if (hashTab) {
                new bootstrap.Tab(hashTab).show();
                sessionStorage.setItem(ACTIVE_KEY, location.hash);
                restored = true;
            }
        }

        // 3) Otherwise default to first tab
        if (!restored) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }
    })();

    // Lock/Unlock header ikut state sedia ada
    toggleHeaderClicks(!unlocked);
    updateButtons();

    // ====== On tab change ======
    tabContainer.addEventListener('shown.bs.tab', (e) => {
        const target = getTarget(e.target);
        if (target) {
            sessionStorage.setItem(ACTIVE_KEY, target);
            visited.add(target);
            sessionStorage.setItem(VISITED_KEY, JSON.stringify(Array.from(visited)));
        }

        const totalTabs = getTabs().length;
        if (!unlocked && visited.size >= totalTabs) {
            unlocked = true;
            sessionStorage.setItem(UNLOCK_KEY, '1');
            toggleHeaderClicks(false);
        } else if (!unlocked) {
            toggleHeaderClicks(true);
        }

        updateButtons();
    });

    // ====== Prev/Next/Hantar ======
    btnPrev && btnPrev.addEventListener('click', () => showIndex(activeIndex() - 1));
    btnNext && btnNext.addEventListener('click', () => showIndex(activeIndex() + 1));
    btnSend && btnSend.addEventListener('click', () => {
        // TIP: jika butang ini submit form, pastikan type="submit" pada butang di dalam <form>
        // Atau: document.getElementById('yourFormId')?.submit();
        console.log('Hantar ditekan');
    });

    // ====== Observe tab DOM changes (add/remove) ======
    const mo = new MutationObserver(() => {
        const saved = sessionStorage.getItem(ACTIVE_KEY);
        const stillExists = saved && tabContainer.querySelector(
            `.nav-link[href="${saved}"], .nav-link[data-bs-target="${saved}"]`);
        if (!stillExists) {
            const tabs = getTabs();
            if (tabs.length > 0) {
                new bootstrap.Tab(tabs[0]).show();
                const target0 = getTarget(tabs[0]);
                if (target0) sessionStorage.setItem(ACTIVE_KEY, target0);
            }
        }

        const total = getTabs().length;
        if (visited.size < total) {
            unlocked = false;
            sessionStorage.removeItem(UNLOCK_KEY);
            toggleHeaderClicks(true);
        }

        updateButtons();
    });
    mo.observe(tabContainer, {
        childList: true,
        subtree: true
    });

    // ====== Finally, show messages (AFTER tab is restored) ======
    if (msgSuccess) alert(msgSuccess);
    if (msgError) alert(msgError); // On error, we did not reset the tab; it stays where it was.
});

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
    
    if (!ulasan_pegawai_penggesahan) {             
        showAlert('error', 'Sila masukkan ulasan pegawai pengesahan.', 'Ralat');             
        return;         
    }  

    if (status_permohonan == '0' && ulasan_pegawai_penggesahan === '') {             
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

$("#saveDokumenBtn").on('click', function() {
    let dokumen_tambahan_pegawai = [];
    let valid = true;

    // Reset validation state before checking
    $('input[name="dokumen_sokongan_pegawai[]"]').removeClass('is-invalid');

    $('input[name="dokumen_sokongan_pegawai[]"]').each(function(index) {
        const file = this.files[0];
        const input = $(this);

        // 1️⃣ Check if file is selected
        if (!file) {
            valid = false;
            input.addClass('is-invalid');
            showAlert('error', `Sila muat naik dokumen pada baris ke-${index + 1}.`, 'Ralat');
            return false; // Stop further validation
        }

        // 2️⃣ Check file type
        if (file.type !== 'application/pdf') {
            valid = false;
            input.addClass('is-invalid');
            showAlert('error', `Fail "${file.name}" mesti dalam format PDF.`, 'Ralat');
            return false;
        }

        // 3️⃣ Check file size (max 10MB)
        if (file.size > 10 * 1024 * 1024) {
            valid = false;
            input.addClass('is-invalid');
            showAlert('error', `Fail "${file.name}" melebihi had 10MB.`, 'Ralat');
            return false;
        }

        // 4️⃣ If valid, push into array
        dokumen_tambahan_pegawai.push(file);
    });

    // 5️⃣ Ensure at least one file uploaded
    if (dokumen_tambahan_pegawai.length === 0) {
        valid = false;
        showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
        return false;
    }

    // 6️⃣ Final check before submit
    if (valid) {
        console.log("✅ Semua fail sah:", dokumen_tambahan_pegawai);
        // proceed with form submit / AJAX here
    } else {
        console.warn("❌ Terdapat ralat pada input fail");
        showAlert('error', 'Sila muat naik sekurang-kurangnya satu dokumen sokongan.', 'Ralat');
        return false;
    }

    var formData = new FormData($("#form_pptpu")[0]);
        
    // Append each file individually
    dokumen_tambahan_pegawai.forEach(function(file, index) {
        formData.append('dokumen_sokongan_pegawai[]', file);
    });

    formData.append('id_application', $('input[name="id_application"]').val());
    formData.append('type_upload', $('input[name="type_upload"]').val());

    $.ajax({
        url: "{{ route('pptpu.saveDokumen') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        headers: {                     
            "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
            "Accept": "application/json"                 
        },                 
        success: function(response) {                     
            showAlert("success", "Dokumen Berjaya Disimpan!", "Berjaya");
            console.log(response);  
            window.location.reload();
        },                 
        error: function(response) {  
            showAlert("error", response.responseJSON.message, "Ralat");        
            console.log(response);  
        }             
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
