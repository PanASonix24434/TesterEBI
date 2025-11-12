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
                                    (Tradisi)
                                @elseif($applications->jenis_peralatan == 2)
                                    (Moden)
                                @else
                                    {{ $applications->jenis_peralatan ?? '' }}
                                @endif
                                - Serahan SSD
                                      

                            </h3>
                        </div>
                    </div>
                <div>       
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header bg-primary">
                                Semakan Pegawai
                            </div>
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

                                        <br>
                                                
                                            <br>

                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="status_tab" data-bs-toggle="tab" href="#status" role="tab"
                                                            aria-controls="status" aria-selected="false">Status Permohonan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link active" id="tindakan_tab" data-bs-toggle="tab" href="#tindakan" role="tab"
                                                            aria-controls="tindakan" aria-selected="false">Tindakan</a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" id="tindakan_cetak_ssd" data-bs-toggle="tab" href="#cetak_ssd" role="tab"
                                                            aria-controls="tindakan_cetak_ssd" aria-selected="false">Pulang / Cetak SSD</a>
                                                        </li>
                                                    </ul>


                                                    <div class="tab-content p-4" id="myTabContent">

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
                                                                @if(count($approvalHistory) > 0)
                                                                    @php
                                                                        $rayuanLabel = (!empty($applications->rayuan_at)) ? 'Permohonan Rayuan oleh Pemohon' : 'Hantar Permohonan oleh Pemohon';
                                                                        $rayuanTxt = (!empty($applications->rayuan_at)) ? '(Rayuan) ' : '';
                                                                    @endphp
                                                                        @foreach($approvalHistory as $history)
                                                                            
                                                                                @php
                                                                                    $semakanList = [
                                                                                        0 => 'Hantar Permohonan oleh Pemohon',
                                                                                        1 => 'Semakan Fishery Assistant (Daerah)',
                                                                                        2 => 'Semakan Ketua Daerah Perikanan',
                                                                                        3 => 'Semakan Pejabat Perikanan Wilayah',
                                                                                        4 => 'Semakan Fishery Assistant Negeri',
                                                                                        5 => 'Semakan Ketua Cawangan Negeri',
                                                                                        6 => 'Semakan Pusat Perikanan Negeri / Jabatan Perikanan Laut Sarawak',
                                                                                        8 => 'Semakan Semakan PEG. PL / PPPLD / PT (HQ)',
                                                                                        9 => 'Semakan KC PL / PLD / PT (HQ)',
                                                                                        14 => 'Semakan Pegawai Kanan Bahagian Sumber Perikanan Tangkapan ',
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
                                                                                                @if($history->status_semakan_pegawai == 0)
                                                                                                    Dihantar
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

                                                        <div class="tab-pane fade show active" id="tindakan" role="tabpanel" aria-labelledby="tindakan_tab">

                                                            <div class="row" id="ruang_senarai_bayaran">
                                                                
                                                                <div class="col-12">
                                                                    <h5 class="fw-bold mb-0">Maklumat Bayaran</h5>
                                                                    <small class="text-muted">Senarai butiran pembayaran oleh pemohon</small>
                                                                    <hr>

                                                                    <div class="rounded border p-1">
                                                                        <table class="table-borderless table">
                                                                            <thead class="table-primary">
                                                                                <tr>
                                                                                    <th style="width: 5%;">Bil</th>
                                                                                    <th style="width: 25%;">No. Resit</th>
                                                                                    <th style="width: 25%;">Tarikh Resit</th>
                                                                                    <th style="width: 55%;">Item</th>
                                                                                    <th style="width: 55%;">RM</th>
                                                                                    <th style="width: 20%;">Bukti Bayaran</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach($appPayment as $payment)
                                                                                    <tr>
                                                                                        <td>{{ $loop->iteration }}</td>
                                                                                        <td>{{ $payment['receipt_no'] ?? '-' }}</td>
                                                                                        <td>{{ $payment['receipt_date'] ? \Carbon\Carbon::parse($payment['receipt_date'])->format('d-m-Y') : '-' }}</td>
                                                                                        <td>@php
                                                                                             
                                                                                                echo '<ul class="mb-0 ps-3">';
                                                                                                foreach($payment['items'] as $it) {
                                                                                                        echo '<li>' . $it['description'] . ' - RM ' . number_format($it['amount'], 2) . '</li>';
                                                                                                }
                                                                                                echo '</ul>';
                                                                                            
                                                                                            @endphp
                                                                                        </td>
                                                                                        <td>{{ number_format($payment['total_amount'] ?? 0, 2) }}</td>
                                                                                        <td>
                                                                                            @if($payment['attachment_path'])
                                                                                                <a href="{{ asset('storage/receipts/' . $payment['attachment_path']) }}" target="_blank" class="btn btn-sm btn-primary ms-1" title="Lihat Fail">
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

                                                                <div>
                                                                    <br>
                                                                </div>

                                                                <div id="ruang_ulasan_bayaran" class="mb-4">
                                                                    <form id="sahPembayaran">
                                                                        @csrf
                                                                        <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                        <input type="hidden" name="user_id_pegawai" value="{{ auth()->user()->id }}">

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
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="row">
                                                                        <div class="col-lg-12 text-lg-center mt-3 mt-lg-0" style="margin-top:-10px;">
                                                                            <button type="button" class="btn btn-success btn-sm" id="saveSahBayaranBtn">
                                                                                <i class="fas fa-save"></i> Simpan & Hantar
                                                                            </button>
                                                                        </div>
                                                                    </div>  -->
                                                                    <div class="card-footer bg-white">
                                                                        <div class="d-flex justify-content-end gap-2">
                                                                            <button id="saveSahBayaranBtn" type="button" class="btn btn-primary">Simpan</button>
                                                                        </div>
                                                                    </div>
                                                                    </form>
                                                                    </div>
                                                            </div>

                                                            <!-- Maklumat Dokumen -->
                                                            

                                                            
                                                        </div>

                                                        <div class="tab-pane fade" id="cetak_ssd" role="tabpanel" aria-labelledby="cetak_ssd">
                                                            @if($ssd_lama_baru)
                                                                @foreach($ssd_lama_baru as $ssd)
                                                                    <div class="row mb-3">
                                                                        <div class="col-6">
                                                                            <label for="no_ssd_kpn_lama" class="form-label">No SSD Lama</label>
                                                                            <input type="text" id="no_ssd_kpn_lama" name="no_ssd_kpn_lama" class="form-control" value="{{ $ssd->no_ssd_kpn_lama ?? '' }}" readonly>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <label for="no_ssd_geran_lama" class="form-label">No SSD Baru</label>
                                                                            <input type="text" id="no_ssd_geran_lama" name="no_ssd_geran_lama" class="form-control" value="{{ $ssd->no_ssd_baru ?? '' }}" readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12">
                                                                            @if($ssd->status_ambil == 1)
                                                                                <div class="alert alert-success" role="alert">
                                                                                    <strong>Perhatian!</strong> <br>
                                                                                    *No SSD lama telah dipulangkan oleh pemohon.
                                                                                </div>
                                                                            @endif
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <button class="btn btn-success" onclick="window.open('{{ route('pptpu.cetak_ssd', [$applications->id]) }}', '_blank')">
                                                                                <i class="bi bi-printer"></i> Cetak SSD
                                                                            </button>
                                                                        </div>
                                                                    </div>

                                                                    <br><br>
                                                                @endforeach
                                                            @else
                                                                <h5 class="fw-bold mb-0">Tindakan: Cetak Lesen</h5>
                                                                <small class="text-muted">
                                                                    Sahkan PIN, masukkan Siri Kertas Lesen, dan cetak. Rekod keputusan (Lulus/Rosak); jika rosak, nyatakan sebab dan cetak semula dengan siri baharu.
                                                                </small>
                                                                <hr class="mb-3">
                                                                    
                                                                <!-- <div class="row">
                                                                    <div class="col-6">
                                                                        <label for="pin" class="form-label">Nombor PIN</label>
                                                                        <input type="text" class="form-control" id="pin" name="pin" placeholder="Masukkan nombor PIN" value="">
                                                                        <br>
                                                                        <button type="button" class="btn btn-primary" id="semak_ssd_btn">Semak</button>
                                                                    </div>
                                                                </div> -->

                                                                <div class="row g-2 align-items-end mb-2">
                                                                    <div class="col-md-6">
                                                                        <label for="pin_no" class="form-label fw-bold">No. PIN</label>
                                                                        <div class="input-group">
                                                                            <input id="pin" type="password" name="pin" class="form-control" placeholder="Masukkan PIN" required>
                                                                            <button id="semak_ssd_btn" type="button" class="btn btn-primary">Sahkan PIN</button>
                                                                        </div>
                                                                        <div id="pin-msg" class="text-danger d-none mt-2"></div>
                                                                    </div>
                                                                </div>
                                                                <hr class="my-5">
                                                                
                                                                <div id="cetak_ssd_noty" class="alert alert-warning mt-4" role="alert" style="display: none;">
                                                                    <strong>Perhatian!</strong> <br>
                                                                    *Pastikan cetakan berjaya dahulu sebelum memasukkan no SSD
                                                                </div>

                                                                <div id="cetak_ssd_baru" class="mb-3" style="display: none;">
                                                                    <button class="btn btn-success" onclick="window.open('{{ route('pptpu.cetak_ssd', [$applications->id]) }}', '_blank')">
                                                                        <i class="bi bi-printer"></i> Cetak SSD
                                                                    </button>
                                                                </div>
                                                                <form id="ssd_baru_form" style="display: none;">
                                                                    <input type="hidden" name="id_application" value="{{ $applications->id }}">
                                                                    @csrf
                                                                    <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                            <label for="no_ssd_lama" class="form-label">No SSD Lama</label>
                                                                            <input type="text" id="no_ssd_lama" name="no_ssd_lama" class="form-control" placeholder="Masukkan no SSD Lama">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="no_ssd_baru" class="form-label">No SSD Baru</label>
                                                                            <input type="text" id="no_ssd_baru" name="no_ssd_baru" class="form-control" placeholder="Masukkan no SSD baru">
                                                                        </div>
                                                                    </div>
                                                                </form>
                                                                <div class="card-footer bg-white">
                                                                    <div class="d-flex justify-content-end gap-2">
                                                                        <button id="store_ssd_baru" type="button" class="btn btn-primary">Simpan</button>
                                                                    </div>
                                                                </div>
                                                                
                                                            @endif
                                                            
                                                            </div>
                                                            
                                                        </div>    
                                                    </div>
                                                    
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
                                    <!-- <button type="button" id="saveBtn" class="btn btn-success d-none">
                                        <i class="fa fa-paper-plane me-1"></i> Hantar
                                    </button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('pelesenan2.perikanan_marin') }}">
                    <button type="button" class="btn btn-dark">
                        <i class="fa fa-arrow-left"></i> Kembali ke Halaman Utama
                    </button>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')   
<script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>     
<script src="https://cdn.jsdelivr.net/npm/@turf/turf@6/turf.min.js"></script>     

<script type="text/javascript">   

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

$(document).ready(function() {
    let storedRows = JSON.parse(getCookie('paymentRows') || "[]");

    storedRows.forEach((row, index) => {
        let fileCell = row.fileName ? row.fileName : '-';
        let newRow = `
            <tr>
                <td>${index + 1}</td>
                <td>${row.item}</td>
                <td>${parseFloat(row.jumlah).toFixed(2)}</td>
                <td>${fileCell}</td>
            </tr>
        `;
        $('#itemsTable tbody').append(newRow);

        $('#ulasan_section').show();
    });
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

$("#semak_ssd_btn").on('click', function() {
    let pin = $('#pin').val().trim();

    if (!pin) {
        showAlert('error', 'Sila masukkan nombor PIN.', 'Ralat');
        return;
    }
    var formData = { no_pin : pin };
    // Simulate PIN verification (replace with actual verification logic)
    $.ajax({                 
        url: "{{ route('pptpu.checkPinApp') }}",                 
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
                
                    $('#cetak_ssd_baru').show();
                    $('#cetak_ssd_noty').show();
                    $('#ruang_cetak_lesen').show();
                    $('#ssd_baru_form').show();
            } else {
                showAlert('error', response.message || 'Terdapat ralat semasa semakan no pin.', 'Ralat');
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

$("#store_ssd_baru").on('click', function() {
    let no_ssd_baru = $('#no_ssd_baru').val();
    let no_ssd_kpn_lama = $('#no_ssd_lama').val();
    if (!no_ssd_baru) {
        showAlert('error', 'Sila masukkan nombor SSD baru.', 'Ralat');
        return;
    }
    if (!no_ssd_kpn_lama) {
        showAlert('error', 'Sila masukkan nombor SSD lama.', 'Ralat');
        return;
    }
    var formData = $("#ssd_baru_form").serialize();  
    // Simulate PIN verification (replace with actual verification logic)
    $.ajax({                 
        url: "{{ route('pptpu.ssdBaru') }}",                 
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
                showAlert('success', response.message || 'No SSD baru berjaya disimpan.', 'Berjaya');                         
                    
            } else {
                showAlert('error', response.message || 'Terdapat ralat semasa semakan no pin.', 'Ralat');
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


$("#saveBtn").on('click', function() {         
    let no_ssd_kpn = $('#no_ssd_kpn_lama').val().trim();     
    let no_ssd_geran = $('#no_ssd_geran_lama').val().trim();          

    if (!no_ssd_kpn) {
        showAlert('error', 'Sila masukkan no SSD lama.', 'Ralat');
        return;
    }

    if (!no_ssd_geran) {
        showAlert('error', 'Sila masukkan no SSD geran.', 'Ralat');
        return;
    }

    if (no_ssd_kpn == '0' && no_ssd_geran === '') {             
        showAlert('error', 'Sila masukkan no SSD lama dan no SSD geran.', 'Ralat');             
        return;         
    }          

    showAlert('warning', 'Adakah anda pasti untuk menghantar semakan ini?', 'Sahkan Tindakan', function() {             
        var formData = $("#ssd_lama_form").serialize();            

        $.ajax({                 
            url: "{{ route('pptpu.serahSsdLama') }}",                 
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

$("#saveSahBayaranBtn").on('click', function() {         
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
        var formData = $("#sahPembayaran").serialize();            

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
            Swal.close();
            window.location.reload();
        }
    });
}        

</script>              
@endpush
