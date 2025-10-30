@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('plugins/jstree/dist/themes/default/style.min.css') }}">
    <link rel="stylesheet" href="{{asset('plugins/bootstrap-datepicker/dist/css/bootstrap-datepicker3.css')}}">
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
                                Semakan ATF (Authorisation to Fish)
                            </h3>
                        </div>
                    </div>
                </div>
                <div>       
                    <div class="row">
                        <div class="col-12">
                            <div class="card mb-4">
                                <div class="card-header bg-primary">
                                    Semakan Pegawai
                                </div>                                      
                                <!-- Tab content -->
                                <div class="card-body"> 
                                    <div class="tab-content p-4" id="pills-tabContent-javascript-behavior">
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

                                                <div class="row">
                                                        
                                                        
                                                        <div class="row">
                                                            <div class="col-6 mb-2">
                                                                <label for="kawasan_tangkapan_asal" class="form-label">Kawasan Tangkapan Asal</label>
                                                                <input type="text" id="kawasan_tangkapan_asal" name="kawasan_tangkapan_asal" class="form-control" value="{{ $atf->place_original_fishing ?? '' }}" readonly>
                                                            </div>
                                                            <div class="col-6 mb-2">
                                                                <label for="kawasan_tangkapan_dimohon" class="form-label">Kawasan Tangkapan yang Dimohon</label>
                                                                <input type="text" id="kawasan_tangkapan_dimohon" name="kawasan_tangkapan_dimohon" class="form-control" value="{{ $atf->place_change_fishing ?? '' }}" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-6 mb-2">
                                                                <label for="spesis_ikan_asal" class="form-label">Spesis Ikan Asal</label>
                                                                <input type="text" id="spesis_ikan_asal" name="spesis_ikan_asal" class="form-control" value="{{ $atf->fish_species_origin ?? '' }}" readonly>
                                                            </div>
                                                            <div class="col-6 mb-2">
                                                                <label for="spesis_ikan_dimohon" class="form-label">Spesis Ikan yang Dimohon</label>
                                                                <input type="text" id="spesis_ikan_dimohon" name="spesis_ikan_dimohon" class="form-control" value="{{ $atf->fish_species_fishing_request ?? '' }}" readonly>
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
                                                                @php
                                                                    $statusActive = auth()->user()->hasRole('FAT (HQ)') ? 'active' : '';
                                                                    $tindakanActive = !auth()->user()->hasRole('FAT (HQ)') ? 'active' : '';
                                                                @endphp
                                                                <a class="nav-link {{ $statusActive }}" id="status_tab" data-bs-toggle="tab" href="#status" role="tab"
                                                                aria-controls="status" aria-selected="{{ $statusActive ? 'true' : 'false' }}">Status Permohonan</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link {{ $tindakanActive }}" id="tindakan_tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                                aria-controls="tindakan" aria-selected="{{ $tindakanActive ? 'true' : 'false' }}">Tindakan</a>
                                                            </li>
                                                        </ul>


                                                        <div class="tab-content p-4" id="myTabContent">
                                                            @php
                                                                $statusActive2 = auth()->user()->hasRole('FAT (HQ)') ? 'show active' : '';
                                                                $tindakanActive2 = !auth()->user()->hasRole('FAT (HQ)') ? 'show active' : '';
                                                            @endphp
                                                            <div class="tab-pane fade {{ $statusActive2 }}" id="status" role="tabpanel" aria-labelledby="status_tab">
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
                                                                    @if(count($approvalHistory) > 0)
                                                                        @php
                                                                            $rayuanLabel = (!empty($applications->rayuan_at)) ? 'Permohonan Rayuan oleh Pemohon' : 'Hantar Permohonan oleh Pemohon';
                                                                            $rayuanTxt = (!empty($applications->rayuan_at)) ? '(Rayuan) ' : '';
                                                                            if($applications->jenis_peralatan == 2) {
                                                                                $labelATF = 'Semakan syarat ATF oleh PT / KCT (HQ) ';
                                                                                $labelATF2 = 'Syarat ATF ';
                                                                            } else {
                                                                                $labelATF = 'Semakan PEG. PL / PPPLD / PT (HQ)';
                                                                                $labelATF2 = '';
                                                                            };
                                                                        @endphp
                                                                        
                                                                            @foreach($approvalHistory as $history)
                                                                                    @php
                                                                                    
                                                                                        $semakanList = [
                                                                                            0 => $rayuanLabel,
                                                                                            1 => 'Semakan Fishery Assistant (Daerah)',
                                                                                            2 => 'Semakan Ketua Daerah Perikanan',
                                                                                            3 => 'Semakan Pejabat Perikanan Wilayah',
                                                                                            4 => 'Semakan Fishery Assistant Negeri',
                                                                                            5 => 'Semakan Ketua Cawangan Negeri',
                                                                                            6 => 'Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                                                            8 =>  $labelATF,
                                                                                            9 => 'Semakan KC PL / PLD / PT (HQ)',
                                                                                            14 => $labelATF2 .'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan ',
                                                                                            15 => $labelATF2 .'Semakan Ketua Pengarah Perikanan',
                                                                                        ];
                                                                                    @endphp
                                                                                    <div class="status-box status-box--caps rounded-3 mb-3 border">
                                                                                
                                                                                        <div class="status-box__header d-flex justify-content-between align-items-center border-bottom px-3 py-2">
                                                                                            <h6 class="mb-0">
                                                                                                {{ $rayuanTxt }}{{ $semakanList[$history->id_log_pegawai] ?? '-' }}
                                                                                                <small class="text-muted">
                                                                                                    oleh - {{ $history->pegawai_name }}
                                                                                                </small>
                                                                                            </h6>

                                                                                            <div class="d-flex align-items-center gap-3">
                                                                                                <small class="text-muted">{{ \Carbon\Carbon::parse($history->created_at)->format('d M Y') }}</small>
                                                                                                <button class="btn btn-sm btn-outline-secondary status-toggle collapsed" type="button" data-bs-toggle="collapse"
                                                                                                    data-bs-target="#{{ $history->id }}" aria-expanded="false" aria-controls="{{ $history->id }}">
                                                                                                    <i class="fa fa-chevron-right chev"></i>
                                                                                                </button>
                                                                                            </div>
                                                                                             
                                                                                        </div>

                                                                                        <div class="status-box__body p-3">
                                                                                            <div class="kv-row">
                                                                                                <div class="kv-label">Status</div>
                                                                                                <div class="kv-colon">:</div>
                                                                                                <div class="kv-value">
                                                                                                    @if($history->status_semakan_pegawai == 0 && !$atf)
                                                                                                        Dihantar
                                                                                                    @elseif($history->status_semakan_pegawai == 0 && $atf && $atf->terms_change == 0)
                                                                                                        Kekal Syarat Asal ATF
                                                                                                    @elseif($history->status_semakan_pegawai == 1 && $atf && $atf->terms_change == 1)
                                                                                                        Penukaran Syarat ATF
                                                                                                    @elseif($history->status_semakan_pegawai == 1 && $atf && $atf->terms_change == 0)
                                                                                                        Kekal Syarat Asal ATF      
                                                                                                    @elseif($history->status_semakan_pegawai == 1)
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
                                                                                                    
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="kv-row">
                                                                                                <div class="kv-label">Ulasan</div>
                                                                                                <div class="kv-colon">:</div>
                                                                                                <div class="kv-value">{{ $history->ulasan_pegawai_penggesahan ?? '-' }}</div>

                                                                                                @if($history->jenis_peralatan == 2 && $history->status_semakan_pegawai == 5 && $history->id_log_pegawai == 15)

                                                                                                    <div class="kv-label">Cetak Sijil ATF</div>
                                                                                                    <div class="kv-colon">:</div>
                                                                                                    <div class="kv-value">
                                                                                                        <a href="{{ route('pptpu.atf', ['id' => $applications->id]) }}" class="btn btn-primary " target="_blank">
                                                                                                            <i class="fa fa-print"></i>
                                                                                                        </a>
                                                                                                    </div>

                                                                                                    <div class="kv-label">No. Rujukan Sijil ATF</div>
                                                                                                    <div class="kv-colon">:</div>
                                                                                                    <div class="kv-value">
                                                                                                        {{ $applications->no_rujukan ?? '' }}
                                                                                                    </div>
                                                                                                @endif
                                                                                            </div>

                                                                                            <div id="{{ $history->id }}" class="collapse mt-1">
                                                                                                <div class="kv-row">
                                                                                                    <div class="kv-label">Nama</div>
                                                                                                    <div class="kv-colon">:</div>
                                                                                                    <div class="kv-value">{{ $history->pegawai_name }}</div>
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

                                                            <div class="tab-pane fade {{ $tindakanActive2 }}" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">
                                                                <form id="ulasan_atf">
                                                                    @csrf
                                                                    <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                    <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">
                                                                        
                                                                        <div class="col-12 mb-2">
                                                                            @if(auth()->user()->hasRole('PT (HQ)') || auth()->user()->hasRole('PKBSPT') || auth()->user()->hasRole('KP'))
                                                                            <label class="text-muted">Semakan Syarat ATF</label>

                                                                            <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                            
                                                                                <div class="mb-3">
                                                                                    

                                                                                    <div class="d-flex mb-4 gap-4">
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="kekal" value="0" {{ $atf->terms_change == 0 ? 'checked' : '' }} {{ (auth()->user()->hasRole('PKBSPT') || auth()->user()->hasRole('KP')) ? 'disabled' : '' }}>
                                                                                            <label class="form-check-label" for="kekal">Kekal Syarat Asal ATF</label>
                                                                                        </div>
                                                                                        <div class="form-check">
                                                                                            <input class="form-check-input" type="radio" name="status_semakan_pegawai" id="tukar_syarat" value="1" {{ $atf->terms_change == 1 ? 'checked' : '' }} {{ (auth()->user()->hasRole('PKBSPT') || auth()->user()->hasRole('KP')) ? 'disabled' : '' }}>
                                                                                            <label class="form-check-label" for="tukar_syarat">Penukaran Syarat ATF</label>
                                                                                        </div>
                                                                                    </div>

                                                                                    <br>
                                                                            @endif      
                                                                                    <div id="tukar_syarat_div" style="display: none;">
                                                                                        @if($atf->terms_change == 1)
                                                                                        <div class="row">
                                                                                            <div class="col-6 mb-2">
                                                                                                <label for="kwsn_ikan">Kawasan Penangkapan Ikan</label>
                                                                                                <input type="text" id="kwsn_ikan" name="kawasan_ikan" class="form-control" value="{{ $atf->place_change_fishing ?? '' }}">
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="row">
                                                                                            <div class="col-6 mb-2">
                                                                                                <label for="spesis_ikan">Spesis Ikan</label>
                                                                                                <input type="text" id="spesis_ikan" name="spesis_ikan" class="form-control" value="{{ $atf->fish_species_fishing_request ?? '' }}">
                                                                                            </div>
                                                                                        </div> 
                                                                                        @else 
                                                                                        <div class="row">
                                                                                            <div class="col-6 mb-2">
                                                                                                <label for="kwsn_ikan">Kawasan Penangkapan Ikan</label>
                                                                                                <input type="text" id="kwsn_ikan" name="kawasan_ikan" class="form-control" value="{{ $atf->place_original_fishing ?? '' }}">
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="row">
                                                                                            <div class="col-6 mb-2">
                                                                                                <label for="spesis_ikan">Spesis Ikan</label>
                                                                                                <input type="text" id="spesis_ikan" name="spesis_ikan" class="form-control" value="{{ $atf->fish_species_origin ?? '' }}">
                                                                                            </div>
                                                                                        </div> 
                                                                                        
                                                                                        @endif
                                                                                    </div> 
                                                                                    
                                                                                        <script>
                                                                                            document.getElementById('tukar_syarat_div').style.display = 'block';
                                                                                        </script>
                                                                                    @if(auth()->user()->hasRole('PT (HQ)')) 
                                                                                    <div class="mb-3">
                                                                                        <div class="mb-3 pl-0">
                                                                                            <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                            <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                        </div>
                                                                                        
                                                                                        <textarea id="ulasan_pegawai_penggesahan" name="ulasan_pegawai_penggesahan" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                    </div>

                                                                                    @endif
                                                                                </div>

                                                                                @if(auth()->user()->hasRole('PKBSPT'))
                                                                                    <label class="text-muted">Sokongan ATF</label> <span class="text-danger">*</span>

                                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                                    @php $idPegawai = 14; @endphp
                                                                                    <p class="text-muted">Sokongan bagi syarat ATF :</p>
                                                                                    <div class="mb-3">
                                                                                        <div class="d-flex mb-4 gap-4">
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="disokong" value="3">
                                                                                                <label class="form-check-label" for="disokong">Disokong</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="tidak_disokong" value="4">
                                                                                                <label class="form-check-label" for="tidak_disokong">Tidak Disokong</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="tidak_lengkap" value="2">
                                                                                                <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="mb-3">
                                                                                            <div class="mb-3 pl-0">
                                                                                                <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                                <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                            </div>
                                                                                            
                                                                                            <textarea id="ulasan_pegawai_penggesahan_atf" name="ulasan_pegawai_penggesahan_atf" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        </div>            
                                                                                    </div>
                                                                                @endif

                                                                                @if(auth()->user()->hasRole('KP'))
                                                                                    <label class="text-muted">Kelulusan ATF</label>

                                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                                    @php $idPegawai = 15; @endphp
                                                                                    <p class="text-muted">Keputusan bagi permohonan ini adalah : <span class="text-danger">*</span></p>
                                                                                    <div class="mb-3">

                                                                                        <div class="d-flex mb-4 gap-4">
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="diluluskan" value="5">
                                                                                                <label class="form-check-label" for="diluluskan">Diluluskan</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="tidak_diluluskan" value="6">
                                                                                                <label class="form-check-label" for="tidak_diluluskan">Tidak Diluluskan</label>
                                                                                            </div>
                                                                                            <div class="form-check">
                                                                                                <input class="form-check-input" type="radio" name="status_semakan_pegawai_atf" id="tidak_lengkap" value="2">
                                                                                                <label class="form-check-label" for="tidak_lengkap">Tidak Lengkap</label>
                                                                                            </div>
                                                                                        </div>
                                                                                        
                                                                                        <div class="mb-3">
                                                                                            <div class="mb-3 pl-0">
                                                                                                <label class="fw-bold mb-0">Ulasan <span class="text-danger">*</span></label><br>
                                                                                                <small class="text-muted">Sila nyatakan ulasan berkaitan dengan semakan ini</small>
                                                                                            </div>
                                                                                            
                                                                                            <textarea id="ulasan_pegawai_penggesahan_atf" name="ulasan_pegawai_penggesahan_atf" class="form-control" rows="5" placeholder="Masukkan ulasan" style="margin-bottom: 10px; text-transform:uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                                                                        </div>              
                                                                                    </div>
                                                                                @endif

                                                                                @if(auth()->user()->hasRole('FAT (HQ)'))
                                                                                    <label class="form-label text-primary">Sijil ATF yang ditandatangani oleh KP</label>

                                                                                    <hr class="mt-0 text-primary" style="border-top: 2px solid;">
                                                                                    <div class="mb-3">
                                                                                            @if($atf->document_atf != "")
                                                                                                <a href="{{ asset($atf->document_atf) }}" target="_blank" class="btn btn-info btn-sm mt-2">
                                                                                                    <i class="fas fa-file-pdf"></i> Lihat Sijil ATF
                                                                                                </a>
                                                                                            @else
                                                                                                <input type="file" id="sijil_atf" name="sijil_atf" class="form-control" accept="application/pdf">
                                                                                            @endif
                                                                                    </div>
                                                                                    
                                                                                @endif
                                                                                
                                                                            
                                                                        </div>

                                                                        
                                                                        

                                                                        <input type="hidden" name="atf" value="1">
                                                                        <input type="hidden" name="status_permohonan_checker" value="{{ $applications->status_permohonan }}"> 
                                                                </form>        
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
                                                                <!-- <button type="button" id="saveBtn" class="btn btn-success d-none">
                                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                                </button> -->
                                                                @if(!auth()->user()->hasRole('FAT (HQ)'))
                                                                <button type="button" class="btn btn-success btn-sm" id="saveBtnAtf">
                                                                    <i class="fa fa-paper-plane me-1"></i> Hantar
                                                                </button>
                                                                @endif
                                                                @if(auth()->user()->hasRole('FAT (HQ)'))
                                                                <button type="button" class="btn btn-success btn-sm" id="uploadSijilAtf">
                                                                    <i class="fa fa-paper-plane me-1"></i> Muat Naik Sijil ATF
                                                                </button>
                                                                @endif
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

// Show/hide #tukar_syarat_div based on radio selection
function toggleSyaratDiv() {
    if ($("#tukar_syarat").is(":checked")) {
        $("#tukar_syarat_div").show();
    } else {
        $("#tukar_syarat_div").hide();
    }
}

// Initial state on page load
$(document).ready(function() {
    toggleSyaratDiv();
    $("input[name='status_semakan_pegawai']").on("change", toggleSyaratDiv);
});


$("#uploadSijilAtf").on('click', function() {         
    showAlert('warning', 'Adakah anda pasti untuk memuat naik sijil ATF?', 'Sahkan Tindakan', function() {             
        var formData = new FormData();             
        formData.append('sijil_atf', $('#sijil_atf')[0].files[0]);             
        formData.append('id_application', '{{ $applications->id }}');             
        formData.append('_token', $('input[name="_token"]').val());             

        $.ajax({                 
            url: "{{ route('pptpu.uploadSijilAtf') }}",                 
            method: "POST",                 
            data: formData,                 
            processData: false,                 
            contentType: false,                 
            headers: {                     
                "X-CSRF-TOKEN": $('input[name="_token"]').val(),                     
                "Accept": "application/json"                 
            },                
            beforeSend: function() {                     
                $('#uploadSijilAtf').prop('disabled', true).text('Muat Naik...');                 
            },                 
            success: function(response) {                     
                if (response.status == 'success') {                         
                    showAlert('success', response.message || 'Sijil ATF berjaya dimuat naik.', 'Berjaya', function() {                             
                        window.location.reload();                         
                    });                     
                } else {                         
                    showAlert('error', response.message || 'Terdapat ralat semasa memuat naik sijil ATF.', 'Ralat');                     
                }                 
            },                 
            error: function(xhr, status, error) {                     
                let errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terdapat ralat semasa memuat naik sijil ATF.';                     
                showAlert('error', errorMessage, 'Ralat');                 
            },                 
            complete: function() {                     
                $('#uploadSijilAtf').prop('disabled', false).html('<i class="fas fa-save"></i> Muat Naik Sijil ATF');                 
            }             
        });         
    });     
});

$("#saveBtnAtf").on('click', function() {         
    
    let selected = $('input[name="status_semakan_pegawai_atf"]:checked').val();
    let ulasan_pegawai_penggesahan = '';

    if (!selected && !($('input[name="status_semakan_pegawai"]:checked').val())) {
        showAlert('error', 'Sila pilih status sokongan.', 'Ralat');             
        return;
    }

    if ($('textarea[name="ulasan_pegawai_penggesahan_atf"]').length == 0) {
        ulasan_pegawai_penggesahan = $('#ulasan_pegawai_penggesahan').val();
    } else {
        ulasan_pegawai_penggesahan = $('#ulasan_pegawai_penggesahan_atf').val();
    }

    if($('input[name="status_semakan_pegawai"]:checked').val() == "") {
        var status_ulasan = $('input[name="status_semakan_pegawai_atf"]:checked').val();
    }
    else {
        var status_ulasan = $('input[name="status_semakan_pegawai"]:checked').val();
    } 

    if (!status_ulasan) {             
        showAlert('error', 'Sila pilih status permohonan.', 'Ralat');             
        return;         
    }    
    
    if (!ulasan_pegawai_penggesahan) {             
        showAlert('error', 'Sila masukkan ulasan permohonan.', 'Ralat');             
        return;         
    }  

    if (!status_ulasan && !ulasan_pegawai_penggesahan) {             
        showAlert('error', 'Sila berikan ulasan semakan untuk permohonan yang tidak lengkap.', 'Ralat');             
        return;         
    }          

    showAlert('warning', 'Adakah anda pasti untuk menghantar semakan ini?', 'Sahkan Tindakan', function() {             
        var formData = $("#ulasan_atf").serialize();            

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
                        window.location.reload();                         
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
        } else if (!callback && result.isConfirmed) {
            // window.location.reload();
        }
    });
}         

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
    const btnSend = document.getElementById('saveBtnAtf'); // Hantar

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

</script>              
@endpush
